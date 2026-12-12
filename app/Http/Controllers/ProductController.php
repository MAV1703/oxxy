<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductPurchase;
use App\Services\YooKassaService;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function __construct(private YooKassaService $yookassa) {}

    public function showProducts()
    {
        $this->confirmPendingPayment();

        return view('main', ['title' => 'Сочный арбуз. Макеты для кондитеров']);
    }

    public function allProducts()
    {
        $this->confirmPendingPayment();

        $allProducts = Product::all();

        return view('allProducts', ['title' => 'Сочный арбуз. Все макеты', 'allProducts' => $allProducts]);
    }

    public function download(Product $product)
    {
        $hasAccess = ProductPurchase::where('product_id', $product->id)
            ->where('user_id', auth()->id())
            ->where('status', 'succeeded')
            ->exists();

        abort_unless($hasAccess, 403);
        abort_unless($product->file_path && Storage::disk('local')->exists($product->file_path), 404);

        $extension = pathinfo($product->file_path, PATHINFO_EXTENSION);

        return Storage::disk('local')->download(
            $product->file_path,
            $product->name.($extension !== '' ? '.'.$extension : '')
        );
    }

    private function confirmPendingPayment(): void
    {
        $paymentId = session('yookassa_payment_id');

        if (! $paymentId) {
            return;
        }

        if (session('yookassa_payment_next_check', 0) > now()->timestamp) {
            return;
        }

        session(['yookassa_payment_next_check' => now()->addMinute()->timestamp]);

        $payment = $this->yookassa->findPayment($paymentId);

        if (! $payment || ! isset($payment['status'])) {
            return;
        }

        session()->forget(['yookassa_payment_id', 'yookassa_payment_next_check']);

        ProductPurchase::where('yookassa_payment_id', $paymentId)
            ->update(['status' => $payment['status']]);
    }
}
