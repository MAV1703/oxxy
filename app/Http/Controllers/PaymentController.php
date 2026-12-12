<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductPurchase;
use App\Models\User;
use App\Services\YooKassaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function __construct(private YooKassaService $yookassa) {}

    public function checkout(Request $request, Product $product)
    {
        if (! $product->price || $product->price <= 0) {
            return redirect()
                ->route('payment.return')
                ->with('payment_error', 'У товара не указана цена.');
        }

        $user = auth()->user();

        if (! $user) {
            $user = User::create([
                'name' => 'Гость',
                'email' => 'guest_'.Str::random(10).'@example.com',
                'password' => Str::random(16),
                'phone' => '79'.random_int(100000000, 999999999),
                'status' => 'client',
            ]);

            Auth::login($user);
        }

        $payment = $this->yookassa->createRedirectPayment([
            'amount' => [
                'value' => number_format((float) $product->price, 2, '.', ''),
                'currency' => 'RUB',
            ],
            'capture' => true,
            'confirmation' => [
                'type' => 'redirect',
                'return_url' => $this->returnUrl($request),
            ],
            'description' => Str::limit('Макет «'.$product->name.'»', 128, ''),
            'metadata' => [
                'product_id' => (string) $product->id,
                'user_id' => (string) $user->id,
            ],
        ], 'buy-'.$user->id.'-'.$product->id.'-'.Str::lower(Str::random(8)));

        $confirmationUrl = $payment['confirmation']['confirmation_url'] ?? null;

        if (blank($confirmationUrl)) {
            return redirect()
                ->route('payment.return')
                ->with('payment_error', 'Не удалось создать счёт на оплату. Попробуйте ещё раз.');
        }

        ProductPurchase::updateOrCreate(
            ['yookassa_payment_id' => $payment['id']],
            [
                'user_id' => $user->id,
                'product_id' => $product->id,
                'status' => $payment['status'] ?? 'pending',
                'amount' => $product->price,
            ]
        );

        session(['yookassa_payment_id' => $payment['id']]);

        return redirect()->away($confirmationUrl);
    }

    public function checkoutOrder(Request $request, string $token)
    {
        $order = Order::where('token', $token)->firstOrFail();

        abort_unless(
            auth()->check() && (auth()->id() === $order->user_id || auth()->user()->status === 'admin'),
            403
        );

        if ($order->is_cancelled || $order->status_id == 3) {
            return redirect()->route('order.show', $order->token);
        }

        if (! $order->price || $order->price <= 0) {
            return redirect()
                ->route('order.show', $order->token)
                ->with('payment_error', 'У заказа не указана цена.');
        }

        $payment = $this->yookassa->createRedirectPayment([
            'amount' => [
                'value' => number_format((float) $order->price, 2, '.', ''),
                'currency' => 'RUB',
            ],
            'capture' => true,
            'confirmation' => [
                'type' => 'redirect',
                'return_url' => route('order.show', $order->token),
            ],
            'description' => Str::limit('Заказ №'.substr($order->token, 0, 8), 128, ''),
            'metadata' => [
                'order_id' => (string) $order->id,
                'user_id' => (string) $order->user_id,
            ],
        ], 'order-'.$order->id.'-'.Str::lower(Str::random(8)));

        $confirmationUrl = $payment['confirmation']['confirmation_url'] ?? null;

        if (blank($confirmationUrl)) {
            return redirect()
                ->route('order.show', $order->token)
                ->with('payment_error', 'Не удалось создать счёт на оплату. Попробуйте ещё раз.');
        }

        $order->update(['yookassa_payment_id' => $payment['id']]);

        session(['yookassa_order_payment_id' => $payment['id']]);

        return redirect()->away($confirmationUrl);
    }

    public function result(Request $request)
    {
        $paymentId = $request->query('payment_id') ?? session('yookassa_payment_id');

        $payment = $paymentId ? $this->yookassa->findPayment($paymentId) : null;

        return view('payment-result', [
            'title' => 'Сочный арбуз: Оплата',
            'payment' => $payment,
            'status' => $payment['status'] ?? null,
            'error' => session('payment_error'),
        ]);
    }

    public function webhook(Request $request)
    {
        $paymentId = $request->input('id');

        if ($paymentId) {
            $payment = $this->yookassa->findPayment($paymentId);

            if ($payment && isset($payment['status'])) {
                ProductPurchase::where('yookassa_payment_id', $paymentId)
                    ->update(['status' => $payment['status']]);

                $orderId = $payment['metadata']['order_id'] ?? null;

                if ($orderId) {
                    $orderUpdate = ['yookassa_payment_id' => $paymentId];

                    if ($payment['status'] === 'succeeded') {
                        $orderUpdate['status_id'] = 3;
                    }

                    Order::whereKey($orderId)->update($orderUpdate);
                }
            }
        }

        return response()->json(['ok' => true]);
    }

    private function returnUrl(Request $request): string
    {
        $referer = $request->headers->get('referer');

        if ($referer && parse_url($referer, PHP_URL_HOST) === $request->getHost()) {
            return $referer;
        }

        return route('main');
    }
}
