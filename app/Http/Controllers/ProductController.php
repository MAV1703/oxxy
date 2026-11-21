<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function showProducts()
	{
		return view('main', ['title'=>"Сочный арбуз. Макеты для кондитеров"]);
	}
	
	public function allProducts()
	{
		$allProducts = Product::all();
		return view('allProducts', ['title'=>"Сочный арбуз. Все макеты", 'allProducts'=>$allProducts]);
	}
}
