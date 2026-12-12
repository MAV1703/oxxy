<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductPurchase;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;

class AllProductsFilter extends Component
{
    public $categories;

    public $selectedCategory_id;

    public $productsToShow;

    public $purchasedProductIds = [];

    public function deleteProduct($product_id)
    {
        $product = Product::findOrFail($product_id);

        if ($product->preview_path) {
            Storage::disk('public')->delete($product->preview_path);
        }
        if ($product->file_path) {
            Storage::disk('local')->delete($product->file_path);
        }

        $product->delete();
    }

    public function updateProduct($id, $name, $price, $categoryId)
    {
        $product = Product::findOrFail($id);
        $price = is_numeric($price) ? (int) $price : 0;
        $categoryId = (int) $categoryId;
        $product->update([
            'name' => $name,
            'price' => $price,
            'category_id' => $categoryId,
        ]);

        $this->dispatch('$refresh');
    }

    public function render()
    {
        $this->productsToShow = Product::all();
        if ($this->selectedCategory_id != 0) {
            $this->productsToShow = Product::where('category_id', $this->selectedCategory_id)->get();
        }
        $this->categories = Category::all();
        $this->purchasedProductIds = auth()->check()
            ? ProductPurchase::where('user_id', auth()->id())->where('status', 'succeeded')->pluck('product_id')->all()
            : [];

        return view('livewire.all-products-filter', ['categories' => $this->categories, 'productsToShow' => $this->productsToShow]);
    }
}
