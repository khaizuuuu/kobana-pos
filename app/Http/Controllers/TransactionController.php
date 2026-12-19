<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Menu;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TransactionController extends Controller
{
    /**
     * Show POS transaction input UI.
     */
    public function create(Request $request): View
    {
        $this->resolveBranchFilter($request);

        // Only active menus are allowed for POS
        $menus = Menu::where('is_active', true)->orderBy('name')->get();
        $branches = Branch::where('is_active', true)->orderBy('name')->get();

        $user = $request->user();
        $userBranch = $user?->effectiveBranch();

        return view('transactions.create', compact('menus', 'branches', 'userBranch'));
    }

    /**
     * Store a new transaction.
     */
    public function store(Request $request): RedirectResponse
    {
        // Determine branch before validation: cashier is locked to their active shift branch (403 if unassigned)
        $user = $request->user();
        $branchId = $this->resolveBranchFilter($request, $user?->effectiveBranchId() ?: Branch::first()?->id);

        $validated = $request->validate([
            'cart' => ['required', 'json'],
            'branch_id' => ['nullable', 'exists:branches,id'],
            'payment_method' => ['required', 'string', 'in:cash,qris,transfer,split'],
            'cash_amount' => ['nullable', 'numeric', 'min:0'],
            'split_cash_amount' => ['nullable', 'numeric', 'min:0'],
            'split_qris_amount' => ['nullable', 'numeric', 'min:0'],
            'split_transfer_amount' => ['nullable', 'numeric', 'min:0'],
            'payment_note' => ['nullable', 'string', 'max:255'],
            'payment_proof_file' => ['nullable', 'image', 'max:5120'],
            'payment_proof_camera' => ['nullable', 'string'],
        ]);

        $prepared = $this->prepareCartAndPayment($request, $validated['cart'], $validated['payment_method']);
        if (isset($prepared['error'])) {
            return back()->withInput()->with('error', $prepared['error']);
        }

        $paymentMethod = $validated['payment_method'];
        $paymentNote = $request->input('payment_note');
        $paymentProof = $this->handlePaymentProof($request);

        $transaction = null;

        // Begin atomic DB transaction
        DB::transaction(function () use ($prepared, $request, $branchId, $paymentMethod, $paymentNote, $paymentProof, &$transaction) {
            // Generate unique transaction code atomically
            $today = Carbon::now()->format('Y-m-d');
            $seqRow = DB::table('transaction_sequences')
                ->where('date', $today)
                ->lockForUpdate()
                ->first();
            if ($seqRow) {
                $next = $seqRow->next_seq + 1;
                DB::table('transaction_sequences')
                    ->where('date', $today)
                    ->update(['next_seq' => $next]);
            } else {
                $next = 1;
                DB::table('transaction_sequences')->insert([
                    'date' => $today,
                    'next_seq' => $next,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
            $code = 'TRX'.Carbon::now()->format('Ymd').sprintf('%05d', $next);

            $transaction = Transaction::create([
                'transaction_code' => $code,
                'transaction_date' => Carbon::now()->toDateString(),
                'transaction_time' => Carbon::now()->toTimeString(),
                'total_items' => 0,
                'total_amount' => 0,
                'branch_id' => $branchId,
                'payment_method' => $paymentMethod,
                'cash_amount' => 0,
                'change_amount' => 0,
                'payment_note' => $paymentNote,
                'payment_proof' => $paymentProof,
                'created_by' => $request->user()->id,
            ]);

            $this->persistItemsAndTotals($transaction, $prepared);
        });

        return redirect()->route('transactions.show', $transaction)
            ->with('success', 'Transaksi '.$transaction->transaction_code.' berhasil disimpan!');
    }

    /**
     * List transactions (accessible to all authenticated users).
     */
    public function index(Request $request): View
    {
        $query = Transaction::with(['creator', 'branch']);
        $branchId = $this->resolveBranchFilter($request);

        if ($branchId) {
            $query->where('branch_id', $branchId);
        }

        // Payment Method filter
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->input('payment_method'));
        }

        // Date & Search Filters
        if ($request->filled('date_from')) {
            $query->where('transaction_date', '>=', $request->input('date_from'));
        }
        if ($request->filled('date_to')) {
            $query->where('transaction_date', '<=', $request->input('date_to'));
        }
        if ($request->filled('code')) {
            $query->where('transaction_code', 'like', "%{$request->input('code')}%");
        }
        if ($request->filled('menu')) {
            $query->whereHas('items.menu', function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->input('menu')}%");
            });
        }

        $transactions = $query->orderByDesc('transaction_date')
            ->orderByDesc('transaction_time')
            ->paginate(12)
            ->withQueryString();

        $branches = Branch::where('is_active', true)->orderBy('name')->get();

        return view('transactions.index', compact('transactions', 'branches'));
    }

    /**
     * Show transaction detail.
     */
    public function show(Request $request, Transaction $transaction): View
    {
        $this->authorizeBranchRecord($request, $transaction->branch_id);

        $transaction->load(['items.menu', 'branch', 'creator']);

        return view('transactions.show', compact('transaction'));
    }

    /**
     * Show edit form (admin only).
     */
    public function edit(Transaction $transaction): View
    {
        Gate::authorize('admin');
        $transaction->load(['items.menu', 'branch']);
        $menus = Menu::withTrashed()->orderBy('name')->get();
        $branches = Branch::where('is_active', true)->orderBy('name')->get();

        $existingItems = $transaction->items->map(function ($i) {
            return [
                'menu_id' => $i->menu_id,
                'name' => $i->menu->name ?? 'Menu #'.$i->menu_id,
                'qty' => (int) $i->qty,
                'price' => (int) $i->price,
                'discount' => (int) $i->discount,
                'subtotal' => (int) $i->subtotal,
            ];
        })->values()->all();

        return view('transactions.edit', compact('transaction', 'menus', 'branches', 'existingItems'));
    }

    /**
     * Update transaction (admin only).
     */
    public function update(Request $request, Transaction $transaction): RedirectResponse
    {
        Gate::authorize('admin');

        $validated = $request->validate([
            'cart' => ['required', 'json'],
            'branch_id' => ['nullable', 'exists:branches,id'],
            'payment_method' => ['required', 'string', 'in:cash,qris,transfer,split'],
            'cash_amount' => ['nullable', 'numeric', 'min:0'],
            'split_cash_amount' => ['nullable', 'numeric', 'min:0'],
            'split_qris_amount' => ['nullable', 'numeric', 'min:0'],
            'split_transfer_amount' => ['nullable', 'numeric', 'min:0'],
            'payment_note' => ['nullable', 'string', 'max:255'],
            'payment_proof_file' => ['nullable', 'image', 'max:5120'],
            'payment_proof_camera' => ['nullable', 'string'],
            'remove_payment_proof' => ['nullable', 'boolean'],
        ]);

        $prepared = $this->prepareCartAndPayment($request, $validated['cart'], $validated['payment_method']);
        if (isset($prepared['error'])) {
            return back()->withInput()->with('error', $prepared['error']);
        }

        $paymentMethod = $validated['payment_method'];
        $paymentNote = $request->input('payment_note');
        $branchId = $request->input('branch_id') ?: $transaction->branch_id;
        $paymentProof = $this->handlePaymentProof($request, $transaction->payment_proof);

        DB::transaction(function () use ($prepared, $transaction, $branchId, $paymentMethod, $paymentNote, $paymentProof) {
            $transaction->items()->delete();

            $this->persistItemsAndTotals($transaction, $prepared, [
                'branch_id' => $branchId,
                'payment_method' => $paymentMethod,
                'payment_note' => $paymentNote,
                'payment_proof' => $paymentProof,
            ]);
        });

        return redirect()->route('transactions.show', $transaction)
            ->with('success', 'Transaksi berhasil diperbarui.');
    }

    /**
     * Delete transaction (admin only).
     */
    public function destroy(Transaction $transaction): RedirectResponse
    {
        Gate::authorize('admin');
        if ($transaction->payment_proof && Storage::disk('public')->exists($transaction->payment_proof)) {
            Storage::disk('public')->delete($transaction->payment_proof);
        }
        $transaction->items()->delete();
        $transaction->delete();

        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi berhasil dihapus.');
    }

    /**
     * Delete all transaction history and reset menu sold counts (admin only).
     */
    public function destroyAll(): RedirectResponse
    {
        Gate::authorize('admin');

        $proofs = Transaction::whereNotNull('payment_proof')->pluck('payment_proof')->all();
        if (! empty($proofs)) {
            Storage::disk('public')->delete($proofs);
        }

        DB::transaction(function () {
            TransactionItem::query()->delete();
            Transaction::query()->delete();
            DB::table('transaction_sequences')->delete();
        });

        return redirect()->route('transactions.index')
            ->with('success', 'Semua riwayat transaksi dan total terjual di Master Menu berhasil dihapus.');
    }

    /**
     * Validate cart items against server menu prices and compute payment breakdown.
     */
    protected function prepareCartAndPayment(Request $request, string $cartJson, string $paymentMethod): array
    {
        $cart = json_decode($cartJson, true);
        if (empty($cart) || ! is_array($cart)) {
            return ['error' => 'Keranjang belanja kosong.'];
        }

        $lineItems = [];
        $totalItems = 0;
        $totalAmount = 0;

        foreach ($cart as $item) {
            if (! isset($item['menu_id'], $item['qty'])) {
                return ['error' => 'Data item tidak lengkap.'];
            }
            $qty = (int) $item['qty'];
            if ($qty <= 0) {
                return ['error' => 'Kuantitas harus lebih dari 0.'];
            }

            $menu = Menu::where('id', $item['menu_id'])->where('is_active', true)->firstOrFail();
            $price = $menu->price;
            $discount = min(max(0, (int) ($item['discount'] ?? 0)), $price * $qty);
            $subtotal = ($price * $qty) - $discount;

            $lineItems[] = [
                'menu_id' => $menu->id,
                'qty' => $qty,
                'price' => $price,
                'discount' => $discount,
                'subtotal' => $subtotal,
            ];
            $totalItems += $qty;
            $totalAmount += $subtotal;
        }

        $splitCash = 0;
        $splitQris = 0;
        $splitTransfer = 0;

        if ($paymentMethod === 'split') {
            $splitQris = max(0, (int) $request->input('split_qris_amount', 0));
            $splitTransfer = max(0, (int) $request->input('split_transfer_amount', 0));
            $rawSplitCash = max(0, (int) $request->input('split_cash_amount', 0));

            if ($splitQris + $splitTransfer > $totalAmount) {
                return ['error' => 'Total pembayaran QRIS + Transfer melebihi total tagihan.'];
            }

            $splitCash = $totalAmount - $splitQris - $splitTransfer;
            if ($rawSplitCash < $splitCash) {
                return ['error' => 'Nominal Split Bill belum mencukupi total tagihan.'];
            }

            $activeChannels = ($splitCash > 0 ? 1 : 0) + ($splitQris > 0 ? 1 : 0) + ($splitTransfer > 0 ? 1 : 0);
            if ($activeChannels < 2) {
                return ['error' => 'Isi minimal 2 metode pembayaran yang berbeda untuk Split Bill.'];
            }

            $cashAmount = $rawSplitCash;
            $changeAmount = $splitCash > 0 ? max(0, $rawSplitCash - $splitCash) : 0;
        } elseif ($paymentMethod === 'cash') {
            $inputCash = max(0, (int) $request->input('cash_amount', 0));
            $cashAmount = $inputCash > 0 ? $inputCash : $totalAmount;
            $changeAmount = max(0, $cashAmount - $totalAmount);
        } else {
            $cashAmount = $totalAmount;
            $changeAmount = 0;
        }

        return [
            'items' => $lineItems,
            'totals' => [
                'total_items' => $totalItems,
                'total_amount' => $totalAmount,
                'cash_amount' => $cashAmount,
                'change_amount' => $changeAmount,
                'split_cash_amount' => $splitCash,
                'split_qris_amount' => $splitQris,
                'split_transfer_amount' => $splitTransfer,
            ],
        ];
    }

    /**
     * Persist validated cart line items and update transaction totals/payment amounts.
     */
    protected function persistItemsAndTotals(Transaction $transaction, array $prepared, array $extraFields = []): void
    {
        foreach ($prepared['items'] as $line) {
            TransactionItem::create(array_merge($line, ['transaction_id' => $transaction->id]));
        }

        $transaction->update(array_merge($prepared['totals'], $extraFields));
    }

    /**
     * Handle payment proof upload from file or base64 webcam/camera capture.
     */
    protected function handlePaymentProof(Request $request, ?string $currentProof = null): ?string
    {
        if ($request->boolean('remove_payment_proof')) {
            if ($currentProof && Storage::disk('public')->exists($currentProof)) {
                Storage::disk('public')->delete($currentProof);
            }
            $currentProof = null;
        }

        if ($request->hasFile('payment_proof_file')) {
            if ($currentProof && Storage::disk('public')->exists($currentProof)) {
                Storage::disk('public')->delete($currentProof);
            }

            return $request->file('payment_proof_file')->store('payment_proofs', 'public');
        }

        $cameraData = $request->input('payment_proof_camera');
        if ($cameraData && is_string($cameraData) && str_starts_with($cameraData, 'data:image/')) {
            if (preg_match('/^data:image\/(\w+);base64,(.+)$/', $cameraData, $matches)) {
                $ext = strtolower($matches[1]) === 'png' ? 'png' : 'jpg';
                $decoded = base64_decode($matches[2]);
                if ($decoded !== false) {
                    if ($currentProof && Storage::disk('public')->exists($currentProof)) {
                        Storage::disk('public')->delete($currentProof);
                    }
                    $path = 'payment_proofs/qris_'.Str::random(20).'.'.$ext;
                    Storage::disk('public')->put($path, $decoded);

                    return $path;
                }
            }
        }

        return $currentProof;
    }
}
