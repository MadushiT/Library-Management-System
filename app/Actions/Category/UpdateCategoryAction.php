<?php

namespace App\\Actions\\Category;

use App\Models\category;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationData;

class UpdateCategoryAction
{
    public function execute(string $id, array $data): category
    {
        $data = $this->validate($data);

        $category = category::findOrFail($id);
        $category->update([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'slug' => Str::slug($data['name']),
        ]);

        return $category;
    }

    protected function validate(array $data):array
    {
        return Validator::make($data,[
            'name' => ['required', 'string', 'min:2', 'max:15'],
            'description' => ['nullable' ,'string','max:500'],
        ])->validate();
    }


    
}
