<?php

namespace Tests\Feature;

use App\Notifications\OrderStatusChanged;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class ProductionReadyRoutesTest extends TestCase
{
    public function test_required_admin_crud_routes_exist(): void
    {
        $this->assertTrue(Route::has('home.index'));
        $this->assertTrue(Route::has('admin.products.update'));
        $this->assertTrue(Route::has('admin.categories.store'));
        $this->assertTrue(Route::has('admin.categories.update'));
        $this->assertTrue(Route::has('admin.coupons.store'));
        $this->assertTrue(Route::has('admin.coupons.update'));
        $this->assertTrue(Route::has('admin.customers.store'));
        $this->assertTrue(Route::has('admin.customers.toggle-status'));
        $this->assertTrue(Route::has('admin.customers.reset-password'));
        $this->assertTrue(Route::has('admin.customers.export'));
        $this->assertTrue(Route::has('admin.api-logs.show'));
        $this->assertTrue(Route::has('admin.api-logs.export'));
        $this->assertTrue(Route::has('admin.users.create'));
        $this->assertTrue(Route::has('admin.settings.update'));
        $this->assertTrue(Route::has('orders.pay'));
        $this->assertTrue(Route::has('health.ready'));
        $this->assertTrue(Route::has('stripe.webhook'));
        $this->assertTrue(Route::has('super_admin.database.index'));
    }

    public function test_stripe_webhook_rejects_unsigned_payload_in_production(): void
    {
        $this->withoutMiddleware();
        config(['app.env' => 'production']);

        $response = $this->postJson('/stripe/webhook', [
            'type' => 'payment_intent.succeeded',
            'data' => [
                'object' => [
                    'id' => 'pi_test',
                    'metadata' => [],
                ],
            ],
        ]);

        $response->assertStatus(401);
    }

    public function test_stripe_webhook_accepts_unsigned_json_in_local_environment(): void
    {
        $this->withoutMiddleware();
        config(['app.env' => 'local', 'services.stripe.webhook_secret' => null]);

        $response = $this->postJson('/stripe/webhook', [
            'type' => 'payment_intent.succeeded',
            'data' => [
                'object' => [
                    'id' => 'pi_test',
                    'metadata' => [],
                ],
            ],
        ]);

        $response->assertOk();
        $response->assertJson(['received' => true]);
    }

    public function test_order_status_changed_notification_builds_mail(): void
    {
        $order = new \App\Models\Order([
            'id' => 1,
            'order_number' => 'ORD-TEST',
            'status' => 'processing',
        ]);
        $user = new \App\Models\User(['name' => 'Test User', 'email' => 'test@example.com']);

        $mail = (new OrderStatusChanged($order, 'pending', 'processing'))
            ->toMail($user);

        $this->assertStringContainsString('status has changed', $mail->subject);
        $this->assertStringContainsString('ORD-TEST', implode("\n", $mail->introLines));
    }
}
