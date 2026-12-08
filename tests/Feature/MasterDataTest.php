<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MasterDataTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_view_menus_and_categories(): void
    {
        $kasir = User::factory()->create(['role' => 'kasir', 'is_active' => true]);
        $category = Category::create(['name' => 'Ayam']);
        $menu = Menu::create([
            'code' => 'M01',
            'name' => 'Paket Dada',
            'category_id' => $category->id,
            'price' => 25000,
            'is_active' => true,
        ]);

        $response = $this->actingAs($kasir)->get('/menus');
        $response->assertStatus(200);
        $response->assertSee('Paket Dada');

        $responseCat = $this->actingAs($kasir)->get('/categories');
        $responseCat->assertStatus(200);
        $responseCat->assertSee('Ayam');
    }

    public function test_admin_can_create_menu(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $category = Category::create(['name' => 'Minuman']);

        $response = $this->actingAs($admin)->post('/menus', [
            'code' => 'M99',
            'name' => 'Jus Alpukat',
            'category_id' => $category->id,
            'price' => '15.000',
            'is_active' => '1',
        ]);

        $response->assertRedirect('/menus');
        $this->assertDatabaseHas('menus', [
            'code' => 'M99',
            'name' => 'Jus Alpukat',
            'price' => 15000,
        ]);
    }

    public function test_kasir_cannot_create_or_delete_menu(): void
    {
        $kasir = User::factory()->create(['role' => 'kasir', 'is_active' => true]);
        $category = Category::create(['name' => 'Minuman']);
        $menu = Menu::create([
            'code' => 'M01',
            'name' => 'Paket Dada',
            'category_id' => $category->id,
            'price' => 25000,
            'is_active' => true,
        ]);

        $response = $this->actingAs($kasir)->post('/menus', [
            'code' => 'M99',
            'name' => 'Jus Alpukat',
            'category_id' => $category->id,
            'price' => 15000,
        ]);
        $response->assertStatus(403);

        $responseDel = $this->actingAs($kasir)->delete("/menus/{$menu->id}");
        $responseDel->assertStatus(403);
    }

    public function test_menu_with_transactions_is_soft_deleted_not_purged(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $category = Category::create(['name' => 'Makanan']);
        $menu = Menu::create([
            'code' => 'M01',
            'name' => 'Paket Dada',
            'category_id' => $category->id,
            'price' => 25000,
            'is_active' => true,
        ]);

        $transaction = Transaction::create([
            'transaction_code' => 'TRX2026040100001',
            'transaction_date' => '2026-04-01',
            'transaction_time' => '12:00:00',
            'total_items' => 1,
            'total_amount' => 25000,
        ]);

        TransactionItem::create([
            'transaction_id' => $transaction->id,
            'menu_id' => $menu->id,
            'qty' => 1,
            'price' => 25000,
            'discount' => 0,
            'subtotal' => 25000,
        ]);

        $response = $this->actingAs($admin)->delete("/menus/{$menu->id}");
        $response->assertRedirect('/menus');

        // Verify soft deleted
        $this->assertSoftDeleted('menus', ['id' => $menu->id]);
        $this->assertDatabaseHas('transaction_items', ['menu_id' => $menu->id]);
    }

    public function test_owner_can_create_and_update_menus_and_categories(): void
    {
        $owner = User::factory()->create(['role' => 'owner', 'is_active' => true]);
        $category = Category::create(['name' => 'Paket']);

        $this->actingAs($owner)->post('/categories', ['name' => 'Minuman Segar'])->assertRedirect('/categories');
        $this->assertDatabaseHas('categories', ['name' => 'Minuman Segar']);

        $menu = Menu::create([
            'code' => 'M10',
            'name' => 'Ayam Ori',
            'category_id' => $category->id,
            'price' => 14000,
            'is_active' => true,
        ]);

        $this->actingAs($owner)->put("/menus/{$menu->id}", [
            'code' => 'M10',
            'name' => 'Ayam Ori Jumbo',
            'category_id' => $category->id,
            'price' => 18000,
            'is_active' => '1',
        ])->assertRedirect('/menus');

        $this->assertDatabaseHas('menus', ['id' => $menu->id, 'name' => 'Ayam Ori Jumbo', 'price' => 18000]);
    }

    public function test_admin_and_owner_can_delete_unused_branch_but_keep_referenced_branch(): void
    {
        $owner = User::factory()->create(['role' => 'owner', 'is_active' => true]);
        $unusedByOwner = \App\Models\Branch::create(['code' => 'KBN91', 'name' => 'Cabang Uji Owner', 'is_active' => true]);
        $unusedByAdmin = \App\Models\Branch::create(['code' => 'KBN92', 'name' => 'Cabang Uji Admin', 'is_active' => true]);
        $usedBranch = \App\Models\Branch::create(['code' => 'KBN93', 'name' => 'Cabang Terpakai', 'is_active' => true]);
        User::factory()->create(['role' => 'kasir', 'branch_id' => $usedBranch->id, 'is_active' => true]);

        $this->actingAs($owner)->delete(route('branches.destroy', $unusedByOwner))->assertRedirect(route('branches.index'));
        $this->assertDatabaseMissing('branches', ['id' => $unusedByOwner->id]);

        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $this->actingAs($admin)->delete(route('branches.destroy', $unusedByAdmin))->assertRedirect(route('branches.index'));
        $this->assertDatabaseMissing('branches', ['id' => $unusedByAdmin->id]);

        $this->actingAs($owner)->from(route('branches.index'))->delete(route('branches.destroy', $usedBranch))->assertRedirect(route('branches.index'));
        $this->assertDatabaseHas('branches', ['id' => $usedBranch->id]);
    }

    public function test_owner_and_admin_can_reassign_or_detach_branch_users(): void
    {
        $owner = User::factory()->create(['role' => 'owner', 'is_active' => true]);
        $branchA = \App\Models\Branch::create(['code' => 'KBN94', 'name' => 'Cabang Alpha', 'is_active' => true]);
        $branchB = \App\Models\Branch::create(['code' => 'KBN95', 'name' => 'Cabang Beta', 'is_active' => true]);
        $kasirA = User::factory()->create(['name' => 'Kasir Alpha', 'role' => 'kasir', 'branch_id' => $branchA->id, 'is_active' => true]);
        $kasirB = User::factory()->create(['name' => 'Kasir Beta', 'role' => 'kasir', 'branch_id' => $branchB->id, 'is_active' => true]);

        // Owner memindahkan Kasir Beta ke Cabang Alpha dan mempertahankan Kasir Alpha
        $this->actingAs($owner)->put(route('branches.update', $branchA), [
            'code' => 'KBN94',
            'name' => 'Cabang Alpha',
            'is_active' => '1',
            'sync_users' => '1',
            'user_ids' => [$kasirA->id, $kasirB->id],
        ])->assertRedirect(route('branches.index'));

        $this->assertDatabaseHas('users', ['id' => $kasirA->id, 'branch_id' => $branchA->id]);
        $this->assertDatabaseHas('users', ['id' => $kasirB->id, 'branch_id' => $branchA->id]);

        // Owner melepas semua user dari Cabang Alpha sehingga jumlah user menjadi 0
        $this->actingAs($owner)->put(route('branches.update', $branchA), [
            'code' => 'KBN94',
            'name' => 'Cabang Alpha',
            'is_active' => '1',
            'sync_users' => '1',
        ])->assertRedirect(route('branches.index'));

        $this->assertDatabaseHas('users', ['id' => $kasirA->id, 'branch_id' => null]);
        $this->assertDatabaseHas('users', ['id' => $kasirB->id, 'branch_id' => null]);
    }
}
