<?php

use App\Models\category;
use App\Repositories\CategoryRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

test('it can create a category and auto-generate slug', function () {
    $repository = app(CategoryRepository::class);   //get category Repository instance

        //preparing the data for creating a new category
    $categoryData = [
        'name' => 'Fiction Books',
        'description' => 'Fiction genre books',
    ];

    $category = $repository->create($categoryData);     //create the category using the repository

    expect($category)->toBeInstanceOf(category::class)  //check that category was created successfully 
        ->and($category->name)->toBe('Fiction Books')
        ->and($category->slug)->toBe('fiction-books')
        ->and($category->description)->toBe('Fiction genre books');

    $this->assertDatabaseHas('categories', [
        'id' => $category->id,
        'name' => 'Fiction Books',
        'slug' => 'fiction-books',
    ]);
});

test('it can find a category by id', function () {
    $repository = app(CategoryRepository::class);
    $category = category::factory()->create();

    $foundCategory = $repository->find($category->id);

    expect($foundCategory->id)->toBe($category->id)
        ->and($foundCategory->name)->toBe($category->name);
});

test('it can update a category and update its slug', function () {
    $repository = app(CategoryRepository::class);
    $category = category::factory()->create([
        'name' => 'Old Name',
    ]);

    $updatedCategory = $repository->update([
        'name' => 'New Name',
        'description' => 'Updated Description',
    ], $category->id);

    expect($updatedCategory->name)->toBe('New Name')
        ->and($updatedCategory->slug)->toBe('new-name')
        ->and($updatedCategory->description)->toBe('Updated Description');

        // Verify the updated data in the database
    $this->assertDatabaseHas('categories', [
        'id' => $category->id,
        'name' => 'New Name',
        'slug' => 'new-name',
    ]);
});

test('it can delete a category', function () {
    $repository = app(CategoryRepository::class);
    $category = category::factory()->create();

    $result = $repository->delete($category->id);

    expect($result)->toBe(1);

    $this->assertDatabaseMissing('categories', [
        'id' => $category->id,
    ]);
});

test('it can retrieve all categories', function () {
    $repository = app(CategoryRepository::class);
    category::factory()->count(3)->create();

    $categories = $repository->all();

    expect($categories)->toHaveCount(3);
});
