<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Author extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = ['author_name', 'image'];

    public function books()
    {
        return $this->hasMany(Book::class);
    }
}
