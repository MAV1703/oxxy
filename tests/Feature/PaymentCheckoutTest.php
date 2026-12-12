<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\ProductPurchase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PaymentCheckoutTest extends TestCase
{
    use RefreshDatabase;

    private function fakeYooKassaPayment(): void
    {
        Http::fake([
            'api.yookassa.ru/v3/payments' => Http::response([
                'id' => 'payment-id-1',
                'status' => 'pending',
                'confirmation' => [
                    'type' => 'redirect',
                    'confirmation_url' => 'https://yookassa.ru/checkout/abc',
                ],
            ]),
        ]);
    }

    public function test_guest_is_created_logged_in_and_redirected_to_yookassa(): void
    {
        $this->fakeYooKassaPayment();
        $product = Product::factory()->create(['price' => 1500]);

        $response = $this->get(route('payment.checkout', $product));

        $response->assertRedirect('https://yookassa.ru/checkout/abc')
            ->assertSessionHas('yookassa_payment_id', 'payment-id-1');

        $this->assertAuthenticated();

        $user = User::latest('id')->first();
        $this->assertSame('Гость', $user->name);
        $this->assertSame('client', $user->status);
        $this->assertMatchesRegularExpression('/^79\d{9}$/', $user->phone);

        $purchase = ProductPurchase::sole();
        $this->assertSame($user->id, $purchase->user_id);
        $this->assertSame($product->id, $purchase->product_id);
        $this->assertSame('payment-id-1', $purchase->yookassa_payment_id);
        $this->assertSame('pending', $purchase->status);
        $this->assertSame(1500, $purchase->amount);

        Http::assertSent(function ($request) use ($product, $user) {
            return $request->url() === 'https://api.yookassa.ru/v3/payments'
                && $request['amount']['value'] === '1500.00'
                && $request['amount']['currency'] === 'RUB'
                && $request['metadata']['product_id'] === (string) $product->id
                && $request['metadata']['user_id'] === (string) $user->id
                && str_starts_with($request->header('Idempotence-Key')[0] ?? '', 'buy-'.$user->id.'-'.$product->id.'-');
        });
    }

    public function test_return_url_uses_referer_page(): void
    {
        $this->fakeYooKassaPayment();
        $product = Product::factory()->create(['price' => 100]);

        $this->withHeader('referer', 'http://localhost/allproducts')
            ->get(route('payment.checkout', $product));

        Http::assertSent(fn ($request) => $request['confirmation']['return_url'] === 'http://localhost/allproducts');
    }

    public function test_return_url_falls_back_to_main_for_foreign_referer(): void
    {
        $this->fakeYooKassaPayment();
        $product = Product::factory()->create(['price' => 100]);

        $this->withHeader('referer', 'https://evil.example.com/phish')
            ->get(route('payment.checkout', $product));

        Http::assertSent(fn ($request) => $request['confirmation']['return_url'] === route('main'));
    }

    public function test_authenticated_user_does_not_create_new_user(): void
    {
        $this->fakeYooKassaPayment();
        $user = User::factory()->create(['status' => 'client']);
        $product = Product::factory()->create(['price' => 500]);

        $this->actingAs($user)
            ->get(route('payment.checkout', $product))
            ->assertRedirect('https://yookassa.ru/checkout/abc');

        $this->assertSame(1, User::count());
        $this->assertSame($user->id, ProductPurchase::sole()->user_id);
    }

    public function test_failed_yookassa_response_redirects_to_result_with_error(): void
    {
        Http::fake([
            'api.yookassa.ru/*' => Http::response(['code' => 'invalid_credentials'], 401),
        ]);
        $product = Product::factory()->create(['price' => 100]);

        $this->get(route('payment.checkout', $product))
            ->assertRedirect(route('payment.return'));

        $this->assertAuthenticated();
        $this->assertSame(0, ProductPurchase::count());
    }

    public function test_product_without_price_is_not_sent_to_yookassa(): void
    {
        Http::preventStrayRequests();
        $product = Product::factory()->create(['price' => null]);

        $this->get(route('payment.checkout', $product))
            ->assertRedirect(route('payment.return'));

        Http::assertNothingSent();
        $this->assertSame(0, ProductPurchase::count());
    }

    public function test_payment_result_page_shows_payment_status(): void
    {
        Http::fake([
            'api.yookassa.ru/v3/payments/payment-id-1' => Http::response([
                'id' => 'payment-id-1',
                'status' => 'succeeded',
                'amount' => ['value' => '1500.00', 'currency' => 'RUB'],
            ]),
        ]);

        $this->withSession(['yookassa_payment_id' => 'payment-id-1'])
            ->get(route('payment.return'))
            ->assertOk()
            ->assertSee('Оплата прошла успешно');
    }

    public function test_catalog_page_confirms_pending_payment(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create();
        $purchase = ProductPurchase::factory()->create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'yookassa_payment_id' => 'payment-id-1',
            'status' => 'pending',
        ]);

        Http::fake([
            'api.yookassa.ru/v3/payments/payment-id-1' => Http::response([
                'id' => 'payment-id-1',
                'status' => 'succeeded',
            ]),
        ]);

        $this->actingAs($user)
            ->withSession(['yookassa_payment_id' => 'payment-id-1'])
            ->get(route('main'))
            ->assertOk();

        $this->assertSame('succeeded', $purchase->fresh()->status);
        $this->assertFalse(session()->has('yookassa_payment_id'));
    }

    public function test_webhook_updates_purchase_status(): void
    {
        $purchase = ProductPurchase::factory()->create([
            'yookassa_payment_id' => 'payment-id-1',
            'status' => 'pending',
        ]);

        Http::fake([
            'api.yookassa.ru/v3/payments/payment-id-1' => Http::response([
                'id' => 'payment-id-1',
                'status' => 'succeeded',
            ]),
        ]);

        $this->postJson(route('payment.webhook'), ['id' => 'payment-id-1', 'status' => 'succeeded'])
            ->assertOk()
            ->assertJson(['ok' => true]);

        $this->assertSame('succeeded', $purchase->fresh()->status);
    }

    public function test_download_is_forbidden_without_purchase(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['file_path' => 'products/files/x.jpg']);

        $this->actingAs($user)
            ->get(route('product.download', $product))
            ->assertForbidden();
    }

    public function test_download_returns_file_for_paid_product(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('products/files/x.jpg', 'file-content');

        $user = User::factory()->create();
        $product = Product::factory()->create([
            'name' => 'Макет',
            'file_path' => 'products/files/x.jpg',
        ]);
        ProductPurchase::factory()->create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'status' => 'succeeded',
        ]);

        $response = $this->actingAs($user)->get(route('product.download', $product));

        $response->assertOk();
        $this->assertStringContainsString('attachment', $response->headers->get('content-disposition'));
    }
}
