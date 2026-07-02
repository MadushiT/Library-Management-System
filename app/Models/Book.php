<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Book extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'title',
        'auther_name',
        'price',
        'description',
        'quantity',
        'book_img',
        'auther_img',
        'category_id',
    ];
}
