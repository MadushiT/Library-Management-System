<?php

use App\Models\User;
use App\Models\category;
use App\Models\Book;
use App\Models\BookLoan;
use App\Livewire\CategoryCollection;
use Livewire\Livewire;
use Carbon\Carbon;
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

test('it loads the category and its books', function () {
    $category = category::factory()->create();
    $book = Book::factory()->create(['category_id' => $category->id]);

    Livewire::test(CategoryCollection::class, ['category' => $category])
        ->assertSet('category.id', $category->id)
        ->assertOk();
});

test('it can add and remove books from cart', function () {
    $category = category::factory()->create();
    $book = Book::factory()->create(['category_id' => $category->id, 'quantity' => 5]);

    Livewire::test(CategoryCollection::class, ['category' => $category])
        ->assertSet('cart', [])
        ->call('addToCart', $book->id)
        ->assertSet('cart', [$book->id])
        // Verify session has the cart
        ->assertSessionHas('book_cart', [$book->id])
        // Try adding again, should not duplicate
        ->call('addToCart', $book->id)
        ->assertSet('cart', [$book->id])
        // Remove from cart
        ->call('removeFromCart', $book->id)
        ->assertSet('cart', [])
        ->assertSessionHas('book_cart', []);
});

test('it does not add out of stock books to cart', function () {
    $category = category::factory()->create();
    $book = Book::factory()->create(['category_id' => $category->id, 'quantity' => 0]);

    Livewire::test(CategoryCollection::class, ['category' => $category])
        ->call('addToCart', $book->id)
        ->assertSet('cart', []);
});



test('it can borrow books in cart successfully', function () {
    $user = User::factory()->create();
    $user->assignRole('user');

    $category = category::factory()->create();
    $book = Book::factory()->create(['category_id' => $category->id, 'quantity' => 5]);

    Livewire::actingAs($user)
        ->test(CategoryCollection::class, ['category' => $category])
        ->call('addToCart', $book->id)
        ->call('borrowCartBooks')
        ->assertSessionHas('message', '"' . $book->title . '" added to your borrowed books.')
        ->assertRedirect(route('borrowed-book'));

    $this->assertDatabaseHas('book_loans', [
        'user_id' => $user->id,
        'book_id' => $book->id,
        'returned_at' => null,
        
    ]);

    $book->refresh();
    expect($book->quantity)->toBe(4);
});

test('it fails to borrow if book is already borrowed by same user', function () {
    $user = User::factory()->create();
    $user->assignRole('user');

    $category = category::factory()->create();
    $book = Book::factory()->create(['category_id' => $category->id, 'quantity' => 5]);

    BookLoan::factory()->create([
        'user_id' => $user->id,
        'book_id' => $book->id,
        'returned_at' => null,
    ]);

    Livewire::actingAs($user)
        ->test(CategoryCollection::class, ['category' => $category])
        ->call('addToCart', $book->id)
        ->call('borrowCartBooks')
        ->assertSessionHas('error', 'Failed to borrow: ' . $book->title . ' (already borrowed)')
        ->assertRedirect(route('borrowed-book'));

    $book->refresh();
    expect($book->quantity)->toBe(5); // should not decrement
});
