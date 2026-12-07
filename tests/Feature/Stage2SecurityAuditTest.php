<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\Category;
use App\Models\Menu;
use App\Models\OperationalCash;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class Stage2SecurityAuditTest extends TestCase
{
    use RefreshDatabase;

    private Branch $branch1;

    private Branch $branch2;

    private User $admin;

    private User $owner;

    private User $kasir1;

    private User $kasirUnassigned;

    private Menu $menu;

    protected function setUp(): void
    {
        parent::setUp();

        $this->branch1 = Branch::create(['code' => 'KBN01', 'name' => 'Kobana Pusat', 'is_active' => true]);
        $this->branch2 = Branch::create(['code' => 'KBN02', 'name' => 'Kobana Sukun', 'is_active' => true]);

        $this->admin = User::factory()->create([
            'email' => 'admin@kobana.test',
            'password' => Hash::make('secret123'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->owner = User::factory()->create([
            'email' => 'owner@kobana.test',
            'password' => Hash::make('secret123'),
            'role' => 'owner',
            'is_active' => true,
        ]);

        $this->kasir1 = User::factory()->create([
            'email' => 'kasir1@kobana.test',
            'password' => Hash::make('secret123'),
            'role' => 'kasir',
            'branch_id' => $this->branch1->id,
            'is_active' => true,
        ]);

        $this->kasirUnassigned = User::factory()->create([
            'email' => 'kasir0@kobana.test',
            'password' => Hash::make('secret123'),
            'role' => 'kasir',
            'branch_id' => null,
            'is_active' => true,
        ]);

        $category = Category::create(['name' => 'Ayam']);
        $this->menu = Menu::create([
            'code' => 'M01',
            'name' => 'Ayam Geprek',
            'category_id' => $category->id,
            'price' => 15000,
            'is_active' => true,
        ]);
    }

    public function test_active_user_can_login_and_inactive_user_cannot_login(): void
    {
        $this->post('/login', ['email' => 'kasir1@kobana.test', 'password' => 'secret123'])
            ->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($this->kasir1);

        $this->post('/logout');
        $this->assertGuest();

        $this->kasir1->update(['is_active' => false]);

        $this->post('/login', ['email' => 'kasir1@kobana.test', 'password' => 'secret123'])
            ->assertSessionHas('error');
        $this->assertGuest();
    }

    public function test_deactivated_user_with_active_session_is_logged_out_on_auth_routes(): void
    {
        $this->actingAs($this->kasir1)->get(route('dashboard'))->assertOk();

        $this->kasir1->update(['is_active' => false]);

        $this->actingAs($this->kasir1)->get(route('dashboard'))->assertRedirect(route('login'));
        $this->assertGuest();

        $this->actingAs($this->kasir1)->get(route('transactions.index'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_owner_cannot_access_pos_or_mutate_operational_cash(): void
    {
        $cash = OperationalCash::create([
            'date' => now()->toDateString(),
            'branch_id' => $this->branch1->id,
            'user_id' => $this->kasir1->id,
            'type' => 'pengeluaran',
            'name' => 'Gas LPG',
            'amount' => 21000,
        ]);

        $this->actingAs($this->owner)->get(route('transactions.create'))->assertForbidden();
        $this->actingAs($this->owner)->post(route('transactions.store'), [])->assertForbidden();

        $this->actingAs($this->owner)->get(route('operational-cash.create'))->assertForbidden();
        $this->actingAs($this->owner)->post(route('operational-cash.store'), [])->assertForbidden();
        $this->actingAs($this->owner)->get(route('operational-cash.edit', $cash))->assertForbidden();
        $this->actingAs($this->owner)->put(route('operational-cash.update', $cash), [])->assertForbidden();
        $this->actingAs($this->owner)->delete(route('operational-cash.destroy', $cash))->assertForbidden();

        // Owner still can view index/reports/dashboard
        $this->actingAs($this->owner)->get(route('operational-cash.index'))->assertOk();
    }

    public function test_admin_can_access_operational_features(): void
    {
        $this->actingAs($this->admin)->get(route('dashboard'))->assertOk();
        $this->actingAs($this->admin)->get(route('transactions.create'))->assertOk();
        $this->actingAs($this->admin)->get(route('operational-cash.create'))->assertOk();
    }

    public function test_kasir_branch_isolation_on_transactions_and_request_manipulation(): void
    {
        $trxOwn = Transaction::create([
            'transaction_code' => 'TRX-OWN-01',
            'transaction_date' => now()->toDateString(),
            'transaction_time' => '10:00:00',
            'total_items' => 1,
            'total_amount' => 15000,
            'branch_id' => $this->branch1->id,
            'created_by' => $this->kasir1->id,
        ]);

        $trxOther = Transaction::create([
            'transaction_code' => 'TRX-OTHER-02',
            'transaction_date' => now()->toDateString(),
            'transaction_time' => '11:00:00',
            'total_items' => 1,
            'total_amount' => 15000,
            'branch_id' => $this->branch2->id,
            'created_by' => $this->admin->id,
        ]);

        // Own branch detail allowed, other branch forbidden via URL ID manipulation
        $this->actingAs($this->kasir1)->get(route('transactions.show', $trxOwn))->assertOk();
        $this->actingAs($this->kasir1)->get(route('transactions.show', $trxOther))->assertForbidden();

        // Index ignores manipulated branch_id query param
        $this->actingAs($this->kasir1)->get(route('transactions.index', ['branch_id' => $this->branch2->id]))
            ->assertOk()
            ->assertSee('TRX-OWN-01')
            ->assertDontSee('TRX-OTHER-02');

        // Store ignores manipulated branch_id in POST payload
        $this->actingAs($this->kasir1)->post(route('transactions.store'), [
            'cart' => json_encode([['menu_id' => $this->menu->id, 'qty' => 1, 'discount' => 0]]),
            'branch_id' => $this->branch2->id,
            'payment_method' => 'cash',
            'cash_amount' => 20000,
        ])->assertRedirect();

        $latest = Transaction::latest('id')->first();
        $this->assertSame($this->branch1->id, (int) $latest->branch_id);
    }

    public function test_unassigned_kasir_is_rejected_with_403(): void
    {
        $this->actingAs($this->kasirUnassigned)->get(route('dashboard'))->assertForbidden();
        $this->actingAs($this->kasirUnassigned)->get(route('transactions.index'))->assertForbidden();
        $this->actingAs($this->kasirUnassigned)->get(route('transactions.create'))->assertForbidden();
        $this->actingAs($this->kasirUnassigned)->post(route('transactions.store'), [])->assertForbidden();
        $this->actingAs($this->kasirUnassigned)->get(route('operational-cash.index'))->assertForbidden();
        $this->actingAs($this->kasirUnassigned)->get(route('operational-cash.create'))->assertForbidden();
        $this->actingAs($this->kasirUnassigned)->post(route('operational-cash.store'), [])->assertForbidden();
    }

    public function test_kasir_cannot_mutate_other_branch_or_null_branch_operational_cash(): void
    {
        $cashOther = OperationalCash::create([
            'date' => now()->toDateString(),
            'branch_id' => $this->branch2->id,
            'user_id' => $this->admin->id,
            'type' => 'pengeluaran',
            'name' => 'Beras Cabang 2',
            'amount' => 100000,
        ]);

        $cashNull = OperationalCash::create([
            'date' => now()->toDateString(),
            'branch_id' => null,
            'user_id' => $this->admin->id,
            'type' => 'pengeluaran',
            'name' => 'Belanja Tanpa Cabang',
            'amount' => 50000,
        ]);

        foreach ([$cashOther, $cashNull] as $record) {
            $this->actingAs($this->kasir1)->get(route('operational-cash.edit', $record))->assertForbidden();
            $this->actingAs($this->kasir1)->put(route('operational-cash.update', $record), [
                'date' => now()->toDateString(),
                'type' => 'pengeluaran',
                'name' => 'Manipulasi',
                'amount' => 1000,
            ])->assertForbidden();
            $this->actingAs($this->kasir1)->delete(route('operational-cash.destroy', $record))->assertForbidden();
        }

        // Request manipulation on store forces kasir's own branch
        $this->actingAs($this->kasir1)->post(route('operational-cash.store'), [
            'date' => now()->toDateString(),
            'type' => 'pengeluaran',
            'name' => 'Minyak Goreng',
            'amount' => 30000,
            'branch_id' => $this->branch2->id,
        ])->assertRedirect(route('operational-cash.index'));

        $this->assertDatabaseHas('operational_cashes', [
            'name' => 'Minyak Goreng',
            'branch_id' => $this->branch1->id,
        ]);
    }
}
