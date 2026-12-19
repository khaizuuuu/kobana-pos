<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\Category;
use App\Models\Menu;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BranchAndPaymentTest extends TestCase
{
    use RefreshDatabase;

    private Branch $branch1;

    private Branch $branch2;

    private User $admin;

    private User $kasirCabang1;

    private User $kasirCabang2;

    private Menu $menu;

    protected function setUp(): void
    {
        parent::setUp();

        $this->branch1 = Branch::create([
            'code' => 'KBN01',
            'name' => 'Kobana Pusat',
            'address' => 'Jl. Soekarno Hatta No. 12',
            'phone' => '081234567890',
            'is_active' => true,
        ]);

        $this->branch2 = Branch::create([
            'code' => 'KBN02',
            'name' => 'Kobana Sukun',
            'address' => 'Jl. S. Supriadi No. 45',
            'phone' => '081234567891',
            'is_active' => true,
        ]);

        $this->admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->kasirCabang1 = User::factory()->create([
            'name' => 'Kasir Pusat',
            'role' => 'kasir',
            'branch_id' => $this->branch1->id,
            'is_active' => true,
        ]);

        $this->kasirCabang2 = User::factory()->create([
            'name' => 'Kasir Sukun',
            'role' => 'kasir',
            'branch_id' => $this->branch2->id,
            'is_active' => true,
        ]);

        $category = Category::create(['name' => 'Paket Ayam']);
        $this->menu = Menu::create([
            'code' => 'M01',
            'name' => 'Paket Geprek Kobana',
            'category_id' => $category->id,
            'price' => 18000,
            'is_active' => true,
        ]);
    }

    public function test_cashier_transaction_is_automatically_assigned_to_their_branch(): void
    {
        $cart = [
            [
                'menu_id' => $this->menu->id,
                'name' => $this->menu->name,
                'price' => 18000,
                'qty' => 2,
                'discount' => 0,
                'subtotal' => 36000,
            ],
        ];

        $response = $this->actingAs($this->kasirCabang1)->post(route('transactions.store'), [
            'cart' => json_encode($cart),
            'payment_method' => 'cash',
            'cash_amount' => 50000,
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('transactions', [
            'branch_id' => $this->branch1->id,
            'created_by' => $this->kasirCabang1->id,
            'payment_method' => 'cash',
            'cash_amount' => 50000,
            'change_amount' => 14000,
            'total_amount' => 36000,
        ]);
    }

    public function test_cashier_can_pay_using_qris(): void
    {
        $cart = [
            [
                'menu_id' => $this->menu->id,
                'name' => $this->menu->name,
                'price' => 18000,
                'qty' => 1,
                'discount' => 0,
                'subtotal' => 18000,
            ],
        ];

        $response = $this->actingAs($this->kasirCabang1)->post(route('transactions.store'), [
            'cart' => json_encode($cart),
            'payment_method' => 'qris',
            'payment_note' => 'QRIS-REF-998877',
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('transactions', [
            'branch_id' => $this->branch1->id,
            'payment_method' => 'qris',
            'payment_note' => 'QRIS-REF-998877',
            'total_amount' => 18000,
            'change_amount' => 0,
        ]);
    }

    public function test_cashier_is_scoped_to_their_own_branch_transactions(): void
    {
        // Transaction in Branch 1
        $trx1 = Transaction::create([
            'transaction_code' => 'TRX001',
            'transaction_date' => now()->toDateString(),
            'transaction_time' => '10:00:00',
            'total_items' => 1,
            'total_amount' => 18000,
            'payment_method' => 'cash',
            'branch_id' => $this->branch1->id,
            'created_by' => $this->kasirCabang1->id,
        ]);

        // Transaction in Branch 2
        $trx2 = Transaction::create([
            'transaction_code' => 'TRX002',
            'transaction_date' => now()->toDateString(),
            'transaction_time' => '11:00:00',
            'total_items' => 1,
            'total_amount' => 18000,
            'payment_method' => 'qris',
            'branch_id' => $this->branch2->id,
            'created_by' => $this->kasirCabang2->id,
        ]);

        // Kasir 1 should see TRX001 but not TRX002
        $response1 = $this->actingAs($this->kasirCabang1)->get(route('transactions.index'));
        $response1->assertOk();
        $response1->assertSee('TRX001');
        $response1->assertDontSee('TRX002');

        // Admin should see both
        $responseAdmin = $this->actingAs($this->admin)->get(route('transactions.index'));
        $responseAdmin->assertOk();
        $responseAdmin->assertSee('TRX001');
        $responseAdmin->assertSee('TRX002');
    }

    public function test_admin_can_filter_transactions_by_payment_method_and_branch(): void
    {
        Transaction::create([
            'transaction_code' => 'TRX-CASH-B1',
            'transaction_date' => now()->toDateString(),
            'transaction_time' => '10:00:00',
            'total_items' => 1,
            'total_amount' => 18000,
            'payment_method' => 'cash',
            'branch_id' => $this->branch1->id,
            'created_by' => $this->admin->id,
        ]);

        Transaction::create([
            'transaction_code' => 'TRX-QRIS-B2',
            'transaction_date' => now()->toDateString(),
            'transaction_time' => '11:00:00',
            'total_items' => 1,
            'total_amount' => 18000,
            'payment_method' => 'qris',
            'branch_id' => $this->branch2->id,
            'created_by' => $this->admin->id,
        ]);

        $response = $this->actingAs($this->admin)->get(route('transactions.index', [
            'payment_method' => 'qris',
            'branch_id' => $this->branch2->id,
        ]));

        $response->assertOk();
        $response->assertSee('TRX-QRIS-B2');
        $response->assertDontSee('TRX-CASH-B1');
    }

    public function test_dashboard_displays_payment_breakdown_and_branch_filter(): void
    {
        Transaction::create([
            'transaction_code' => 'TRX-DASH-1',
            'transaction_date' => now()->toDateString(),
            'transaction_time' => '10:00:00',
            'total_items' => 1,
            'total_amount' => 20000,
            'payment_method' => 'cash',
            'branch_id' => $this->branch1->id,
            'created_by' => $this->admin->id,
        ]);

        Transaction::create([
            'transaction_code' => 'TRX-DASH-2',
            'transaction_date' => now()->toDateString(),
            'transaction_time' => '11:00:00',
            'total_items' => 1,
            'total_amount' => 30000,
            'payment_method' => 'qris',
            'branch_id' => $this->branch1->id,
            'created_by' => $this->admin->id,
        ]);

        $response = $this->actingAs($this->admin)->get(route('dashboard'));
        $response->assertOk();
        $response->assertSee('Cash (Tunai)');
        $response->assertSee('QRIS');
        $response->assertSee('Transfer Bank');
        $response->assertSee('Kobana Pusat');
    }

    public function test_cashier_can_store_qris_transaction_with_camera_proof(): void
    {
        Storage::fake('public');

        // Simple 1x1 base64 transparent gif or jpeg
        $base64Image = 'data:image/jpeg;base64,'.base64_encode('fake-binary-image-data-from-camera');

        $cart = [
            [
                'menu_id' => $this->menu->id,
                'name' => $this->menu->name,
                'price' => 18000,
                'qty' => 1,
                'discount' => 0,
                'subtotal' => 18000,
            ],
        ];

        $response = $this->actingAs($this->kasirCabang1)->post(route('transactions.store'), [
            'cart' => json_encode($cart),
            'payment_method' => 'qris',
            'payment_note' => 'RRN-998877',
            'payment_proof_camera' => $base64Image,
        ]);

        $response->assertRedirect();

        $transaction = Transaction::where('payment_method', 'qris')->latest('id')->first();
        $this->assertNotNull($transaction);
        $this->assertNotNull($transaction->payment_proof);
        $this->assertStringStartsWith('payment_proofs/qris_', $transaction->payment_proof);
        Storage::disk('public')->assertExists($transaction->payment_proof);

        // Test show view contains proof image
        $showRes = $this->actingAs($this->kasirCabang1)->get(route('transactions.show', $transaction));
        $showRes->assertOk();
        $showRes->assertSee($transaction->payment_proof_url);
        $showRes->assertSee('NEO KOBANA');
        $showRes->assertSee('Struk Pembelian');
    }

    public function test_cashier_can_store_qris_transaction_with_uploaded_file(): void
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->image('bukti_struk.jpg', 600, 800);

        $cart = [
            [
                'menu_id' => $this->menu->id,
                'name' => $this->menu->name,
                'price' => 18000,
                'qty' => 1,
                'discount' => 0,
                'subtotal' => 18000,
            ],
        ];

        $response = $this->actingAs($this->kasirCabang2)->post(route('transactions.store'), [
            'cart' => json_encode($cart),
            'payment_method' => 'qris',
            'payment_proof_file' => $file,
        ]);

        $response->assertRedirect();

        $transaction = Transaction::where('branch_id', $this->branch2->id)->latest('id')->first();
        $this->assertNotNull($transaction);
        $this->assertNotNull($transaction->payment_proof);
        Storage::disk('public')->assertExists($transaction->payment_proof);
    }

    public function test_admin_can_update_and_remove_payment_proof(): void
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->image('bukti_awal.jpg');
        $storedPath = $file->store('payment_proofs', 'public');

        $transaction = Transaction::create([
            'transaction_code' => 'TRX-EDIT-PROOF',
            'transaction_date' => now()->toDateString(),
            'transaction_time' => '12:00:00',
            'total_items' => 1,
            'total_amount' => 18000,
            'payment_method' => 'qris',
            'payment_proof' => $storedPath,
            'branch_id' => $this->branch1->id,
            'created_by' => $this->admin->id,
        ]);

        Storage::disk('public')->assertExists($storedPath);

        $cart = [
            [
                'menu_id' => $this->menu->id,
                'name' => $this->menu->name,
                'price' => 18000,
                'qty' => 1,
                'discount' => 0,
                'subtotal' => 18000,
            ],
        ];

        $response = $this->actingAs($this->admin)->put(route('transactions.update', $transaction), [
            'cart' => json_encode($cart),
            'payment_method' => 'cash',
            'cash_amount' => 20000,
            'remove_payment_proof' => 1,
        ]);

        $response->assertRedirect();

        $transaction->refresh();
        $this->assertNull($transaction->payment_proof);
        Storage::disk('public')->assertMissing($storedPath);
    }

    public function test_admin_can_delete_all_transactions_and_reset_menu_sold_count(): void
    {
        Storage::fake('public');
        $storedPath = UploadedFile::fake()->image('bukti.jpg')->store('payment_proofs', 'public');

        $transaction = Transaction::create([
            'transaction_code' => 'TRX-BULK-01',
            'transaction_date' => now()->toDateString(),
            'transaction_time' => '12:00:00',
            'total_items' => 2,
            'total_amount' => 36000,
            'payment_method' => 'qris',
            'payment_proof' => $storedPath,
            'branch_id' => $this->branch1->id,
            'created_by' => $this->admin->id,
        ]);

        $transaction->items()->create([
            'menu_id' => $this->menu->id,
            'qty' => 2,
            'price' => 18000,
            'discount' => 0,
            'subtotal' => 36000,
        ]);

        $this->actingAs($this->kasirCabang1)->delete(route('transactions.destroy-all'))->assertForbidden();

        $this->actingAs($this->admin)->delete(route('transactions.destroy-all'))->assertRedirect(route('transactions.index'));

        $this->assertDatabaseCount('transactions', 0);
        $this->assertDatabaseCount('transaction_items', 0);
        Storage::disk('public')->assertMissing($storedPath);
        $this->assertSame(0, $this->menu->transactionItems()->count());
    }

    public function test_cashier_can_pay_with_transfer_and_owner_and_admin_can_manage_branches(): void
    {
        $cart = [['menu_id' => $this->menu->id, 'qty' => 2, 'discount' => 0]];

        $this->actingAs($this->kasirCabang1)->post(route('transactions.store'), [
            'cart' => json_encode($cart),
            'payment_method' => 'transfer',
            'payment_note' => 'BCA a/n Budi',
        ])->assertRedirect();

        $trx = Transaction::latest('id')->first();
        $this->assertSame('transfer', $trx->payment_method);
        $this->actingAs($this->kasirCabang1)->get(route('transactions.show', $trx))
            ->assertOk()
            ->assertSee('Transfer Bank');

        // Owner can create and edit branch
        $owner = User::factory()->create(['role' => 'owner', 'is_active' => true]);
        $this->actingAs($owner)->post(route('branches.store'), [
            'code' => 'kbn04',
            'name' => 'Kobana Blimbing',
            'address' => 'Jl. Ahmad Yani',
            'phone' => '081234567899',
            'is_active' => '1',
        ])->assertRedirect(route('branches.index'));

        $branch = Branch::where('code', 'KBN04')->firstOrFail();

        $this->actingAs($this->admin)->put(route('branches.update', $branch), [
            'code' => 'KBN04',
            'name' => 'Kobana Blimbing Baru',
            'address' => 'Jl. Ahmad Yani No. 2',
            'phone' => '081234567899',
            'is_active' => '1',
        ])->assertRedirect(route('branches.index'));

        $this->assertDatabaseHas('branches', ['id' => $branch->id, 'name' => 'Kobana Blimbing Baru']);
        $this->actingAs($this->kasirCabang1)->get(route('branches.index'))->assertForbidden();
        $this->actingAs($this->kasirCabang1)->post(route('branches.store'), [])->assertForbidden();
    }

    public function test_rolling_kasir_can_select_branch_at_login_and_switch_in_session(): void
    {
        $branch3 = Branch::create([
            'code' => 'KBN03',
            'name' => 'Kobana Dinoyo',
            'is_active' => true,
        ]);

        // Kasir default cabang 1, namun hari ini di-rolling ke cabang 2 saat login
        $this->post(route('login.post'), [
            'email' => $this->kasirCabang1->email,
            'password' => 'password',
            'login_branch_id' => $this->branch2->id,
        ])->assertRedirect(route('dashboard'));

        $this->assertSame($this->branch2->id, session('active_branch_id'));

        $this->post(route('transactions.store'), [
            'cart' => json_encode([
                ['menu_id' => $this->menu->id, 'qty' => 1],
            ]),
            'payment_method' => 'cash',
            'cash_amount' => 20000,
        ])->assertRedirect();

        $this->assertDatabaseHas('transactions', [
            'created_by' => $this->kasirCabang1->id,
            'branch_id' => $this->branch2->id,
            'total_amount' => 18000,
        ]);

        // Pindah shift ke cabang 3 di tengah sesi tanpa relogin
        $this->post(route('profile.switch-branch'), [
            'branch_id' => $branch3->id,
        ])->assertRedirect();

        $this->assertSame($branch3->id, session('active_branch_id'));

        $this->post(route('transactions.store'), [
            'cart' => json_encode([
                ['menu_id' => $this->menu->id, 'qty' => 2],
            ]),
            'payment_method' => 'transfer',
            'payment_note' => 'TRF-ROLLING-03',
        ])->assertRedirect();

        $this->assertDatabaseHas('transactions', [
            'created_by' => $this->kasirCabang1->id,
            'branch_id' => $branch3->id,
            'total_amount' => 36000,
            'payment_method' => 'transfer',
        ]);
    }

    public function test_split_bill_payment_validates_stores_allocations_and_aggregates_dashboard(): void
    {
        // Tolak jika non-tunai melebihi total tagihan (1 menu = 18000)
        $this->actingAs($this->kasirCabang1)->post(route('transactions.store'), [
            'cart' => json_encode([
                ['menu_id' => $this->menu->id, 'qty' => 1],
            ]),
            'payment_method' => 'split',
            'split_qris_amount' => 15000,
            'split_transfer_amount' => 10000,
            'split_cash_amount' => 0,
        ])->assertSessionHas('error');

        // Tolak jika hanya 1 channel diisi
        $this->actingAs($this->kasirCabang1)->post(route('transactions.store'), [
            'cart' => json_encode([
                ['menu_id' => $this->menu->id, 'qty' => 1],
            ]),
            'payment_method' => 'split',
            'split_qris_amount' => 18000,
            'split_transfer_amount' => 0,
            'split_cash_amount' => 0,
        ])->assertSessionHas('error');

        // Sukses Split Bill: 2 menu = 36000 -> Transfer 18000 + Cash bayar 20000 (kembalian 2000, net cash 18000)
        $this->actingAs($this->kasirCabang1)->post(route('transactions.store'), [
            'cart' => json_encode([
                ['menu_id' => $this->menu->id, 'qty' => 2],
            ]),
            'payment_method' => 'split',
            'split_qris_amount' => 0,
            'split_transfer_amount' => 18000,
            'split_cash_amount' => 20000,
            'payment_note' => 'BCA 18rb + Tunai 20rb',
        ])->assertRedirect();

        $trx = Transaction::latest('id')->firstOrFail();
        $this->assertSame('split', $trx->payment_method);
        $this->assertSame(36000, $trx->total_amount);
        $this->assertSame(18000, $trx->split_transfer_amount);
        $this->assertSame(0, $trx->split_qris_amount);
        $this->assertSame(18000, $trx->split_cash_amount);
        $this->assertSame(20000, $trx->cash_amount);
        $this->assertSame(2000, $trx->change_amount);

        $this->actingAs($this->kasirCabang1)->get(route('transactions.show', $trx))
            ->assertOk()
            ->assertSee('Split Bill')
            ->assertSee('BCA 18rb + Tunai 20rb');

        $dashboard = $this->actingAs($this->admin)->get(route('dashboard', ['period' => 'all']));
        $dashboard->assertOk();
        $stats = $dashboard->viewData('stats');
        $this->assertSame(18000, $stats['omzet_transfer']);
        $this->assertSame(18000, $stats['omzet_cash']);
        $this->assertSame(0, $stats['omzet_qris']);
        $this->assertSame(1, $stats['count_split']);
    }

    public function test_rolling_kasir_respects_active_branch_isolation_and_operational_cash(): void
    {
        $inactiveBranch = Branch::create([
            'code' => 'KBN99',
            'name' => 'Kobana Nonaktif',
            'is_active' => false,
        ]);

        $trxBranch1 = Transaction::create([
            'transaction_code' => 'TRX-B1-ISO',
            'transaction_date' => now()->toDateString(),
            'transaction_time' => '09:00:00',
            'total_items' => 1,
            'total_amount' => 18000,
            'payment_method' => 'cash',
            'branch_id' => $this->branch1->id,
            'created_by' => $this->admin->id,
        ]);

        // Admin tidak diperbolehkan memakai switcher kasir
        $this->actingAs($this->admin)->post(route('profile.switch-branch'), [
            'branch_id' => $this->branch2->id,
        ])->assertForbidden();

        // Logout admin sebelum uji login sebagai kasir rolling
        $this->post(route('logout'))->assertRedirect(route('login'));

        // Kasir cabang 1 login sebagai shift aktif di cabang 2
        $this->post(route('login.post'), [
            'email' => $this->kasirCabang1->email,
            'password' => 'password',
            'login_branch_id' => $this->branch2->id,
        ])->assertRedirect(route('dashboard'));

        // Tidak boleh switch ke cabang nonaktif
        $this->post(route('profile.switch-branch'), [
            'branch_id' => $inactiveBranch->id,
        ])->assertSessionHasErrors('branch_id');

        // Karena sedang shift aktif di cabang 2, detail transaksi cabang 1 ditolak
        $this->get(route('transactions.show', $trxBranch1))->assertForbidden();

        // Catat kas operasional mengikuti cabang shift aktif (cabang 2)
        $this->post(route('operational-cash.store'), [
            'date' => now()->toDateString(),
            'type' => 'pengeluaran',
            'name' => 'Beli Es Batu',
            'amount' => 15000,
        ])->assertRedirect(route('operational-cash.index'));

        $this->assertDatabaseHas('operational_cashes', [
            'branch_id' => $this->branch2->id,
            'name' => 'Beli Es Batu',
            'amount' => 15000,
        ]);
    }

    public function test_admin_can_update_to_split_bill_and_reset_split_columns_when_reverted(): void
    {
        $trx = Transaction::create([
            'transaction_code' => 'TRX-EDIT-SPLIT',
            'transaction_date' => now()->toDateString(),
            'transaction_time' => '10:30:00',
            'total_items' => 1,
            'total_amount' => 18000,
            'payment_method' => 'cash',
            'cash_amount' => 20000,
            'change_amount' => 2000,
            'branch_id' => $this->branch1->id,
            'created_by' => $this->admin->id,
        ]);

        $this->actingAs($this->admin)->get(route('transactions.edit', $trx))
            ->assertOk()
            ->assertSee('Split Bill');

        // Ubah menjadi Split Bill non-tunai (QRIS 10rb + Transfer 8rb)
        $this->actingAs($this->admin)->put(route('transactions.update', $trx), [
            'cart' => json_encode([
                ['menu_id' => $this->menu->id, 'qty' => 1],
            ]),
            'branch_id' => $this->branch1->id,
            'payment_method' => 'split',
            'split_qris_amount' => 10000,
            'split_transfer_amount' => 8000,
            'split_cash_amount' => 0,
            'payment_note' => 'QRIS 10k + BCA 8k',
        ])->assertRedirect(route('transactions.show', $trx));

        $trx->refresh();
        $this->assertSame('split', $trx->payment_method);
        $this->assertSame(10000, $trx->split_qris_amount);
        $this->assertSame(8000, $trx->split_transfer_amount);
        $this->assertSame(0, $trx->split_cash_amount);
        $this->assertSame(0, $trx->change_amount);

        // Kembalikan ke QRIS tunggal -> kolom split_* harus di-reset ke 0
        $this->actingAs($this->admin)->put(route('transactions.update', $trx), [
            'cart' => json_encode([
                ['menu_id' => $this->menu->id, 'qty' => 1],
            ]),
            'branch_id' => $this->branch1->id,
            'payment_method' => 'qris',
        ])->assertRedirect(route('transactions.show', $trx));

        $trx->refresh();
        $this->assertSame('qris', $trx->payment_method);
        $this->assertSame(0, $trx->split_qris_amount);
        $this->assertSame(0, $trx->split_transfer_amount);
        $this->assertSame(0, $trx->split_cash_amount);
    }

    public function test_transactions_index_and_reports_filter_split_bill(): void
    {
        Transaction::create([
            'transaction_code' => 'TRX-ONLY-CASH',
            'transaction_date' => now()->toDateString(),
            'transaction_time' => '11:00:00',
            'total_items' => 1,
            'total_amount' => 18000,
            'payment_method' => 'cash',
            'branch_id' => $this->branch1->id,
            'created_by' => $this->admin->id,
        ]);

        Transaction::create([
            'transaction_code' => 'TRX-ONLY-SPLIT',
            'transaction_date' => now()->toDateString(),
            'transaction_time' => '11:05:00',
            'total_items' => 2,
            'total_amount' => 36000,
            'payment_method' => 'split',
            'split_cash_amount' => 16000,
            'split_qris_amount' => 20000,
            'split_transfer_amount' => 0,
            'branch_id' => $this->branch1->id,
            'created_by' => $this->admin->id,
        ]);

        $this->actingAs($this->admin)->get(route('transactions.index', ['payment_method' => 'split']))
            ->assertOk()
            ->assertSee('TRX-ONLY-SPLIT')
            ->assertDontSee('TRX-ONLY-CASH');

        $this->actingAs($this->admin)->get(route('reports.index', ['payment_method' => 'split']))
            ->assertOk()
            ->assertSee('Split Bill');
    }
}
