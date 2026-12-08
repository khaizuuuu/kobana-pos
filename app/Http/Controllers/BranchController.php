<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BranchController extends Controller
{
    public function index(Request $request): View
    {
        $query = Branch::withCount(['users', 'transactions']);

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            });
        }

        $branches = $query->orderBy('code')->paginate(10)->withQueryString();

        return view('branches.index', compact('branches'));
    }

    public function create(): View
    {
        $lastBranch = Branch::orderByDesc('id')->first();
        $suggestedCode = 'KBN01';
        if ($lastBranch && preg_match('/KBN(\d+)/i', $lastBranch->code, $matches)) {
            $suggestedCode = sprintf('KBN%02d', (int) $matches[1] + 1);
        }

        return view('branches.create', compact('suggestedCode'));
    }

    public function store(Request $request): RedirectResponse
    {
        Branch::create($this->validatedData($request));

        return redirect()->route('branches.index')->with('success', 'Cabang baru berhasil ditambahkan!');
    }

    public function edit(Branch $branch): View
    {
        return view('branches.edit', compact('branch'));
    }

    public function update(Request $request, Branch $branch): RedirectResponse
    {
        $branch->update($this->validatedData($request, $branch));

        return redirect()->route('branches.index')->with('success', 'Data cabang berhasil diperbarui!');
    }

    public function toggleStatus(Branch $branch): RedirectResponse
    {
        $branch->update(['is_active' => ! $branch->is_active]);

        $statusText = $branch->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->route('branches.index')->with('success', "Cabang {$branch->name} berhasil {$statusText}!");
    }

    public function destroy(Branch $branch): RedirectResponse
    {
        if ($branch->users()->exists() || $branch->transactions()->exists() || $branch->operationalCashes()->exists()) {
            return back()->with('error', "Cabang {$branch->name} tidak dapat dihapus karena masih memiliki data pengguna, transaksi, atau kas terkait. Gunakan tombol Nonaktifkan jika cabang sudah tidak beroperasi.");
        }

        $name = $branch->name;
        $branch->delete();

        return redirect()->route('branches.index')->with('success', "Cabang {$name} berhasil dihapus!");
    }

    private function validatedData(Request $request, ?Branch $branch = null): array
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', Rule::unique('branches', 'code')->ignore($branch?->id)],
            'name' => ['required', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'code.required' => 'Kode cabang wajib diisi.',
            'code.unique' => 'Kode cabang sudah digunakan cabang lain.',
            'name.required' => 'Nama cabang wajib diisi.',
        ]);

        return [
            'code' => strtoupper(trim($validated['code'])),
            'name' => trim($validated['name']),
            'address' => isset($validated['address']) ? trim($validated['address']) : null,
            'phone' => isset($validated['phone']) ? trim($validated['phone']) : null,
            'is_active' => $request->has('is_active'),
        ];
    }
}
