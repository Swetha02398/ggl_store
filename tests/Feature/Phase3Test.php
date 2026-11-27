<?php

namespace Tests\Feature;

use App\Models\Admin\Admin;
use App\Models\Shared\Category;
use App\Models\Shared\Coupon;
use App\Models\Shared\Order;
use App\Models\Shared\Payment;
use App\Models\Shared\Product;
use App\Models\Shared\ProductVariant;
use App\Models\Shared\User;
use Database\Seeders\AdminSeeder;
use Database\Seeders\CategorySeeder;
use Database\Seeders\CouponSeeder;
use Database\Seeders\ProductSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Phase3Test extends TestCase
{
    use RefreshDatabase;

    protected Admin $admin;
    protected User $user;
    protected ProductVariant $variant;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(AdminSeeder::class);
        $this->seed(CategorySeeder::class);
        $this->seed(ProductSeeder::class);
        $this->seed(CouponSeeder::class);

        $this->admin = Admin::where('email', 'admin@gglproducts.com')->first();
        $this->user = User::factory()->create([
            'email' => 'customer@example.com',
            'phone' => '9876543210',
        ]);

        $this->variant = ProductVariant::first();
    }

    public function test_customer_can_add_item_to_cart_and_view_cart_page(): void
    {
        $response = $this->actingAs($this->user, 'web')->postJson('/cart/add', [
            'variant_id' => $this->variant->id,
            'quantity' => 2,
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'cart_count' => 2,
        ]);

        // Visit cart page
        $cartPage = $this->actingAs($this->user, 'web')->get('/cart');
        $cartPage->assertStatus(200);
        $cartPage->assertSee($this->variant->product->name);
        $cartPage->assertSee('Order Summary');
    }

    public function test_cart_quantity_update_and_stock_limits(): void
    {
        // Add item
        $this->actingAs($this->user, 'web')->postJson('/cart/add', [
            'variant_id' => $this->variant->id,
            'quantity' => 1,
        ]);

        $cartData = $this->actingAs($this->user, 'web')->getJson('/cart/data')->json();
        $this->assertNotEmpty($cartData['items']);
        $itemId = $cartData['items'][0]['id'];

        // Update quantity
        $response = $this->actingAs($this->user, 'web')->postJson('/cart/update', [
            'item_id' => $itemId,
            'quantity' => 3,
        ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        // Attempt to exceed stock limit (e.g. 999999)
        $exceedResponse = $this->actingAs($this->user, 'web')->postJson('/cart/update', [
            'item_id' => $itemId,
            'quantity' => 999999,
        ]);
        $exceedResponse->assertStatus(422);
    }

    public function test_apply_and_remove_coupon_in_cart(): void
    {
        // Add items to exceed ₹499 minimum order limit
        $this->actingAs($this->user, 'web')->postJson('/cart/add', [
            'variant_id' => $this->variant->id,
            'quantity' => 5,
        ]);

        // Apply WELCOME10 coupon (10% off)
        $couponRes = $this->actingAs($this->user, 'web')->postJson('/cart/coupon', [
            'code' => 'WELCOME10',
        ]);

        $couponRes->assertStatus(200);
        $couponRes->assertJson([
            'success' => true,
        ]);

        $cartData = $this->actingAs($this->user, 'web')->getJson('/cart/data')->json();
        $this->assertNotNull($cartData['coupon']);
        $this->assertTrue((float)$cartData['discount'] > 0);

        // Remove coupon
        $removeRes = $this->actingAs($this->user, 'web')->postJson('/cart/coupon/remove');
        $removeRes->assertRedirect();

        $cartDataAfter = $this->actingAs($this->user, 'web')->getJson('/cart/data')->json();
        $this->assertNull($cartDataAfter['coupon']);
        $this->assertEquals(0, (float)$cartDataAfter['discount']);
    }

    public function test_admin_coupon_crud(): void
    {
        // 1. List coupons
        $res = $this->actingAs($this->admin, 'admin')->get('/admin/coupons');
        $res->assertStatus(200);
        $res->assertSee('WELCOME10');

        // 2. Create coupon
        $createRes = $this->actingAs($this->admin, 'admin')->post('/admin/coupons', [
            'code' => 'DIWALI50',
            'type' => 'flat',
            'value' => 50,
            'min_order_amount' => 500,
            'is_active' => 1,
        ]);
        $createRes->assertRedirect(route('admin.coupons.index'));
        $this->assertDatabaseHas('coupons', ['code' => 'DIWALI50']);

        // 3. Update coupon
        $coupon = Coupon::where('code', 'DIWALI50')->first();
        $updateRes = $this->actingAs($this->admin, 'admin')->put('/admin/coupons/' . $coupon->id, [
            'code' => 'DIWALI75',
            'type' => 'flat',
            'value' => 75,
            'min_order_amount' => 600,
            'is_active' => 1,
        ]);
        $updateRes->assertRedirect(route('admin.coupons.index'));
        $this->assertDatabaseHas('coupons', ['code' => 'DIWALI75']);

        // 4. Delete coupon
        $delRes = $this->actingAs($this->admin, 'admin')->delete('/admin/coupons/' . $coupon->id);
        $delRes->assertRedirect(route('admin.coupons.index'));
        $this->assertDatabaseMissing('coupons', ['code' => 'DIWALI75']);
    }

    public function test_checkout_and_razorpay_order_placement(): void
    {
        // Customer adds item
        $this->actingAs($this->user, 'web')->postJson('/cart/add', [
            'variant_id' => $this->variant->id,
            'quantity' => 2,
        ]);

        $initialStock = $this->variant->stock;

        // Process checkout
        $checkoutData = [
            'name' => 'Subha Karkuvel',
            'email' => 'customer@example.com',
            'phone' => '8089881225',
            'address_line1' => '63/31, Kamarajapuram 8th Street',
            'city' => 'Pudukkottai',
            'state' => 'Tamil Nadu',
            'pincode' => '622001',
            'notes' => 'Deliver in morning',
        ];

        $res = $this->actingAs($this->user, 'web')->postJson('/checkout/process', $checkoutData);
        $res->assertStatus(200);
        $res->assertJsonStructure([
            'success',
            'order_id',
            'order_number',
            'razorpay_order_id',
            'amount',
            'currency',
            'key',
        ]);

        $orderNumber = $res->json('order_number');
        $rzpOrderId = $res->json('razorpay_order_id');

        // Verify stock decremented atomically
        $this->variant->refresh();
        $this->assertEquals($initialStock - 2, $this->variant->stock);

        // Verify order created with GGL-YYYYMMDD-XXXX format
        $order = Order::where('order_number', $orderNumber)->first();
        $this->assertNotNull($order);
        $this->assertMatchesRegularExpression('/^GGL-\d{8}-[A-Z0-9]{4}$/', $order->order_number);
        $this->assertEquals('Confirmed', $order->status);
        $this->assertCount(1, $order->items);

        // Verify pending payment record created
        $payment = $order->payments()->first();
        $this->assertNotNull($payment);
        $this->assertEquals('pending', $payment->status);

        // Verify Razorpay payment verification
        $verifyRes = $this->actingAs($this->user, 'web')->postJson('/payment/verify', [
            'order_number' => $order->order_number,
            'razorpay_order_id' => $rzpOrderId,
            'razorpay_payment_id' => 'pay_test_' . uniqid(),
            'razorpay_signature' => 'valid_sig_mock',
        ]);

        $verifyRes->assertStatus(200);
        $verifyRes->assertJsonStructure(['success', 'redirect_url']);

        // Verify payment is marked paid
        $payment->refresh();
        $this->assertEquals('paid', $payment->status);

        // Verify Thank-You page loads
        $thankYouPage = $this->actingAs($this->user, 'web')->get('/checkout/thank-you/' . $order->order_number);
        $thankYouPage->assertStatus(200);
        $thankYouPage->assertSee($order->order_number);
        $thankYouPage->assertSee('Thank You for Your Order!');
    }

    public function test_customer_order_history_and_stepper_details(): void
    {
        // Create an order for the user
        $order = Order::create([
            'order_number' => Order::generateOrderNumber(),
            'user_id' => $this->user->id,
            'is_guest' => false,
            'customer_name' => $this->user->name,
            'customer_email' => $this->user->email,
            'customer_phone' => $this->user->phone,
            'shipping_address_line1' => '63/31, Kamarajapuram',
            'shipping_city' => 'Pudukkottai',
            'shipping_state' => 'Tamil Nadu',
            'shipping_pincode' => '622001',
            'subtotal' => 500,
            'discount' => 0,
            'shipping_fee' => 0,
            'total' => 500,
            'status' => 'Shipped',
            'courier_name' => 'ST Courier',
            'tracking_number' => 'STC998877',
        ]);

        $order->items()->create([
            'product_id' => $this->variant->product_id,
            'variant_id' => $this->variant->id,
            'product_name' => $this->variant->product->name,
            'variant_label' => $this->variant->label,
            'sku' => $this->variant->sku,
            'price' => $this->variant->price,
            'quantity' => 1,
            'total' => $this->variant->price,
        ]);

        // Customer views order history
        $historyRes = $this->actingAs($this->user, 'web')->get('/account/orders');
        $historyRes->assertStatus(200);
        $historyRes->assertSee($order->order_number);

        // Customer views order tracking page
        $showRes = $this->actingAs($this->user, 'web')->get('/account/orders/' . $order->order_number);
        $showRes->assertStatus(200);
        $showRes->assertSee('Shipment Stepper');
        $showRes->assertSee('ST Courier');
        $showRes->assertSee('STC998877');
    }

    public function test_admin_orders_management_status_update_and_tracking(): void
    {
        $order = Order::create([
            'order_number' => Order::generateOrderNumber(),
            'user_id' => null,
            'is_guest' => true,
            'customer_name' => 'Kannan P',
            'customer_email' => 'kannan@example.com',
            'customer_phone' => '9988776655',
            'shipping_address_line1' => 'Main Road',
            'shipping_city' => 'Pudukkottai',
            'shipping_state' => 'Tamil Nadu',
            'shipping_pincode' => '622001',
            'subtotal' => 750,
            'discount' => 0,
            'shipping_fee' => 0,
            'total' => 750,
            'status' => 'Confirmed',
        ]);

        $order->items()->create([
            'product_id' => $this->variant->product_id,
            'variant_id' => $this->variant->id,
            'product_name' => $this->variant->product->name,
            'variant_label' => $this->variant->label,
            'sku' => $this->variant->sku,
            'price' => $this->variant->price,
            'quantity' => 1,
            'total' => 750,
        ]);

        // 1. Admin lists orders
        $listRes = $this->actingAs($this->admin, 'admin')->get('/admin/orders');
        $listRes->assertStatus(200);
        $listRes->assertSee($order->order_number);

        // 2. Admin views order detail
        $showRes = $this->actingAs($this->admin, 'admin')->get('/admin/orders/' . $order->id);
        $showRes->assertStatus(200);
        $showRes->assertSee($order->customer_name);

        // 3. Admin updates status
        $statusRes = $this->actingAs($this->admin, 'admin')->put('/admin/orders/' . $order->id . '/status', [
            'status' => 'Packed',
            'comment' => 'Quality verified & sealed',
        ]);
        $statusRes->assertSessionHas('success');
        $order->refresh();
        $this->assertEquals('Packed', $order->status);

        // 4. Admin enters courier tracking info
        $trackRes = $this->actingAs($this->admin, 'admin')->post('/admin/orders/' . $order->id . '/tracking', [
            'courier_name' => 'Delhivery Express',
            'tracking_number' => 'DEL12345678',
            'tracking_url' => 'https://delhivery.com/track',
            'mark_as_shipped' => 1,
        ]);
        $trackRes->assertSessionHas('success');
        $order->refresh();
        $this->assertEquals('Shipped', $order->status);
        $this->assertEquals('Delhivery Express', $order->courier_name);
        $this->assertEquals('DEL12345678', $order->tracking_number);

        // 5. Admin print slip loads cleanly
        $printRes = $this->actingAs($this->admin, 'admin')->get('/admin/orders/' . $order->id . '/print');
        $printRes->assertStatus(200);
        $printRes->assertSee('PACKING SLIP');
        $printRes->assertSee('Sree Karkuvel Agencies');
        $printRes->assertSee('33FWSPS1961M1ZN');
    }
}
