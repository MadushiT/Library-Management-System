<?php

namespace App\\Actions\\Category;

use App\Models\category;

class DeleteCategoryAction
{
    public function execute(string $id): void
    {
        $category = category::findOrFail($id);
        $category->delete();
    }
}
