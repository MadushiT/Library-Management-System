<?php

namespace App\Actions\Category;

use App\Models\Category;

class GetCategoryAction
{
    public function execute(string $id): Category
    {
        return Category::findOrFail($id);
    }
}
