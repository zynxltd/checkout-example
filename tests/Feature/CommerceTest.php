<?php

namespace Tests\Feature;

use App\Commerce\Ledger;
use App\Services\DemoCart;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class CommerceTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_pages_and_scope(): void
    {
        $this->withoutExceptionHandling();
        Ledger::examples();
        $this->get('/admin/store')->assertRedirect('/admin?login');
        foreach (['home', 'analytics', 'products', 'inventory', 'orders', 'customers', 'returns', 'activity', 'discounts', 'orders/1', 'customers/1', 'products/'.DB::table('shop_stock')->value('sku')] as $path) {
            $this->get('/admin/demo/'.$path)->assertOk()->assertSee('Sample data');
        }
        $this->get('/admin/demo/orders')->assertSee('Select eligible orders')->assertSee('Start packing');
        $this->post('/admin/demo/status', ['id' => 1, 'status' => 'Packing', 'from' => 'Unfulfilled'])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('shop_orders', ['id' => 1, 'status' => 'Packing']);
    }

    public function test_store(): void
    {
        $this->withoutExceptionHandling();
        DB::table('shop_staff')->insert(['email' => 'shop@example.org', 'password' => bcrypt('secret'), 'name' => 'Owner', 'role' => 'Owner']);
        $this->post('/admin/login', ['email' => 'shop@example.org', 'password' => 'secret'])->assertRedirect('/admin/store');
        $this->get('/admin/store/team')->assertOk();
        $this->post('/admin/store/offer', ['code' => 'green', 'kind' => 'Percent', 'amount' => '10', 'starts' => today()->toDateString(), 'ends' => today()->addDay()->toDateString()])->assertSessionHasNoErrors();
        $this->assertEquals(2, DemoCart::offerCodeDiscount('GREEN', 20));
        DemoCart::seed();
        DemoCart::addItem(DemoCart::PDP_SKU, 1);
        $order = DemoCart::placeOrder(['email' => 'buyer@example.org']);
        Ledger::capture($order);
        $this->assertDatabaseCount('shop_orders', 1);
        $this->get('/admin/store/orders/1')->assertOk()->assertSee('buyer@example.org');
        $this->get('/admin/demo/orders')->assertDontSee('buyer@example.org');
    }

    public function test_roles_and_limits(): void
    {
        Ledger::examples();
        $id = DB::table('shop_orders')->where('status','Unfulfilled')->value('id');
        $this->post('/admin/demo/status', ['id' => $id, 'from' => 'Unfulfilled', 'status' => 'Delivered'])->assertSessionHasErrors('status');
        $this->post('/admin/demo/credit', ['id' => $id, 'amount' => 999999, 'reason' => 'test'])->assertSessionHasErrors('amount');
        $this->post('/admin/demo/credit', ['id' => $id, 'amount' => '1.25', 'reason' => 'test'])->assertRedirect();
        $this->assertDatabaseHas('shop_orders', ['id' => $id, 'credited' => 125]);
        $this->post('/admin/store/note', ['id' => $id, 'reason' => 'blocked'])->assertForbidden();
        $staff = DB::table('shop_staff')->insertGetId(['name' => 'Staff', 'role' => 'Analyst', 'password' => bcrypt('secret'), 'email' => 'staff@example.org']);
        $this->withSession(['staff' => $staff])->post('/admin/store/stock')->assertForbidden();
        $this->get('/admin/store/team')->assertForbidden();
        $this->get('/admin/store/orders/'.$id)->assertNotFound();
        $this->get('/admin/demo/orders?csv=1')->assertDownload();
        $this->get('/admin/demo/inventory?filter=Low')->assertOk();
    }

    public function test_debit_and_cancel(): void
    {
        $staff = DB::table('shop_staff')->insertGetId(['name' => 'Staff', 'role' => 'Fulfilment', 'password' => bcrypt('secret'), 'email' => 'staff@example.org']);
        $sku = DemoCart::PDP_SKU;
        DB::table('shop_stock')->insert(['sample' => false, 'sku' => $sku, 'quantity' => 20]);
        DemoCart::seed();
        DemoCart::addItem($sku, 1);
        DemoCart::placeOrder(['email' => 'buyer@example.org']);
        $this->assertLessThan(20, DB::table('shop_stock')->value('quantity'));
        $this->withSession(['staff' => $staff])->post('/admin/store/status', ['id' => 1, 'from' => 'Unfulfilled', 'status' => 'Cancelled'])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('shop_stock', ['sku' => $sku, 'quantity' => 20]);
    }
}
