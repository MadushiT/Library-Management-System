<?php

use App\Models\User;
use App\Models\category;
use Livewire\Livewire;
use App\Livewire\CategoryManager;
use Database\Seeders\RoleSeeder;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\RolePermissionSeeder;

beforeEach(function () {
    $this->seed([
        RoleSeeder::class,
        PermissionSeeder::class,
        RolePermissionSeeder::class,
    ]);
});

test('guests are redirected to the login page when visiting category page', function () {
    $this->get(route('category'))
        ->assertRedirect(route('login'));
});

test('unauthorized users cannot perform category manager administrative actions', function () {
    $user = User::factory()->create();
    $user->assignRole('user');

    $this->actingAs($user);

    $this->get(route('category'))
        ->assertOk()
        ->assertSeeLivewire(CategoryManager::class);

    Livewire::actingAs($user)
        ->test(CategoryManager::class)
        ->call('openCreateModal')
        ->assertStatus(403);
});

test('admin can see the category manager and open the create modal', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    Livewire::actingAs($admin)
        ->test(CategoryManager::class)
        ->call('openCreateModal')
        ->assertSet('showModal', true)
        ->assertSet('isEditing', false)
        ->assertHasNoErrors();
});

test('admin can create a category successfully', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    Livewire::actingAs($admin)
        ->test(CategoryManager::class)
        ->set('name', 'Sci-Fi')
        ->set('description', 'Science Fiction books')
        ->call('save')
        ->assertSet('showModal', false)
        ->assertSet('flashMessage', 'Category created successfully!');

    $this->assertDatabaseHas('categories', [
        'name' => 'Sci-Fi',
        'slug' => 'sci-fi',
        'description' => 'Science Fiction books',
    ]);
});

test('category name validation works as expected', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    Livewire::actingAs($admin)
        ->test(CategoryManager::class)
        ->set('name', '')
        ->call('save')
        ->assertHasErrors(['name' => 'required']);

    Livewire::actingAs($admin)
        ->test(CategoryManager::class)
        ->set('name', 'A')
        ->call('save')
        ->assertHasErrors(['name' => 'min']);

    Livewire::actingAs($admin)
        ->test(CategoryManager::class)
        ->set('name', 'A very long category name exceeding fifteen characters')
        ->call('save')
        ->assertHasErrors(['name' => 'max']);
});

test('admin can edit an existing category', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    $category = category::factory()->create([
        'name' => 'Original',
        'description' => 'Old desc',
    ]);

    Livewire::actingAs($admin)
        ->test(CategoryManager::class)
        ->call('openEditModal', $category->id)
        ->assertSet('editingId', $category->id)
        ->assertSet('name', 'Original')
        ->assertSet('description', 'Old desc')
        ->set('name', 'Modified')
        ->set('description', 'New desc')
        ->call('save')
        ->assertSet('showModal', false)
        ->assertSet('flashMessage', 'Category updated successfully!');

    $this->assertDatabaseHas('categories', [
        'id' => $category->id,
        'name' => 'Modified',
        'slug' => 'modified',
        'description' => 'New desc',
    ]);
});

test('admin can delete a category', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    $category = category::factory()->create();

    Livewire::actingAs($admin)
        ->test(CategoryManager::class)
        ->call('confirmDelete', $category->id)
        ->assertSet('deletingId', $category->id)
        ->assertSet('showDeleteConfirm', true)
        ->call('deleteCategory')
        ->assertSet('showDeleteConfirm', false)
        ->assertSet('deletingId', null)
        ->assertSet('flashMessage', 'Category deleted successfully!');

    $this->assertDatabaseMissing('categories', [
        'id' => $category->id,
    ]);
});
