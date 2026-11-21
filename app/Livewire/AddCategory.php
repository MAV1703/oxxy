<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Category;
use Illuminate\Support\Facades\DB;

class AddCategory extends Component
{
	public $category_name;
	
	public function addCategory()
	{
		$this->validate(['category_name'=>'required|max:100|unique:categories,name']);
		Category::create(['name'=>$this->category_name]);
		$this->dispatch('refresh')->to('AddProduct');
		$this->reset('category_name');
	}
	
    public function render()
    {
        return view('livewire.add-category');
    }
}
