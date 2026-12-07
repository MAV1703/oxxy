<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\File;
use Illuminate\Support\Facades\Image;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;

class AddProduct extends Component
{
    public $showDeleteModal = false;

    public $categoryToDelete = null;

    public $categoryToDeleteName = '';

    public $categories;

    public $name;

    public $price;

    public $category_id = 1;

    public array $preview = [];

    public array $file = [];

    protected $listeners = ['refresh' => 'refreshCategories'];

    public function refreshCategories()
    {
        $this->categories = Category::all();
    }

    // Открытие модалки
    public function confirmDeleteCategory($id)
    {
        if ($id == 1) {
            session()->flash('error', 'Эту категорию удалить нельзя.');

            return;
        }

        $category = Category::find($id);
        if ($category) {
            $this->categoryToDelete = $id;
            $this->categoryToDeleteName = $category->name;
            $this->showDeleteModal = true;
        }
    }

    // Удаление
    public function deleteCategory()
    {
        if ($this->categoryToDelete) {
            // Обнуляем категорию у продуктов
            Product::where('category_id', $this->categoryToDelete)->update(['category_id' => null]);

            // Удаляем
            Category::find($this->categoryToDelete)?->delete();

            // Сбрасываем выбор, если удалили текущую
            if ($this->category_id == $this->categoryToDelete) {
                $this->category_id = Category::first()?->id;
            }

            // Обновляем список и закрываем
            $this->categories = Category::all();
            $this->showDeleteModal = false;
            $this->categoryToDelete = null;
            $this->categoryToDeleteName = '';

            $this->dispatch('refreshCategories');
        }
    }

    public function saveProduct(): void
    {
        $this->validate([
            'preview' => 'required|array|min:1|max:5', // разрешаем от 1 до 5 превью
            'file' => 'required|array|size:1',      // файл макета — пока один
            'name' => 'required|max:100',
            'price' => 'required|integer',
            'category_id' => 'required',
        ]);

        $previewPaths = [];
        if (! empty($this->preview)) {
            foreach ($this->preview as $previewItem) {
                $storedPath = Image::fromPath($previewItem['path'])
                    ->scale(width: 800)
                    ->quality(80)
                    ->storePublicly('products/previews', 'public');

                if ($storedPath !== false) {
                    $previewPaths[] = $storedPath;
                }
            }
        }

        $filePath = null;
        if (! empty($this->file)) {
            $filePath = Storage::disk('local')->putFile(
                'products/files',
                new File($this->file[0]['path'])
            );
        }

        // Сохранение в БД:
        Product::create([
            'preview_path' => $previewPaths, // массив сохранится как JSON благодаря касту
            'file_path' => $filePath,
            'name' => $this->name,
            'price' => $this->price,
            'category_id' => $this->category_id,
        ]);

        // Очистка полей после сохранения
        $this->reset('preview', 'file', 'name', 'price');
        $this->dispatch('upload')->to('ProductCatalog');
    }

    public function render()
    {
        $this->categories = Category::all();

        return view('livewire.add-product');
    }
}
