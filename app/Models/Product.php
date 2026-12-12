<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $casts = [
        'preview_path' => 'array',
    ];

    protected $fillable = ['name', 'price', 'category_id', 'preview_path', 'file_path'];
}
