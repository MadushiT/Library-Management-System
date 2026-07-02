<?php

namespace App\Actions\Category;

use App\Models\Category;

class ListCategoriesAction
{
    public function execute(): \Illuminate\Database\Eloquent\Collection
    {
        return Category::orderBy('name')->get();
    }
}
