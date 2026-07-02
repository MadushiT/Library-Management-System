<?php

use App\Models\User;
use App\Models\category;
use App\Models\Book;
use App\Models\BookLoan;
use Database\Seeders\RoleSeeder;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\RolePermissionSeeder;


beforeEach(function () {

    //run the required seeders before run
    $this->seed([
        RoleSeeder::class,
        PermissionSeeder::class,
        RolePermissionSeeder::class,
    ]);
});


test('guests cannot borrow a book and are redirected', function () {
    $category = category::factory()->create();  //create a sample category
    $book = Book::factory()->create([          //create a sample book
        'category_id' => $category->id,
        'quantity' => 5,
    ]);

    //send a borrow request without logging 
    $response = $this->post(route('category.collection.collect', [$category, $book]));

    //verify that the guest is redirected to the login page
    $response->assertRedirect(route('login'));
});


test('admin cannot borrow a book because role is not user', function () {

    //create a admin user and assign the admin role
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    //create a sample category and book
    $category = category::factory()->create();
    $book = Book::factory()->create([
        'category_id' => $category->id,
        'quantity' => 5,
    ]);

    //login as the admin user
    $this->actingAs($admin);

    //send the borrow request
    $response = $this->post(route('category.collection.collect', [$category, $book]));

    //verify 
    $response->assertStatus(403); //client error
});

test('user role can borrow a book successfully', function () {
    $user = User::factory()->create();  //create a normal user and assign the user role
    $user->assignRole('user');

    //create sample category and book
    $category = category::factory()->create();
    $book = Book::factory()->create([
        'category_id' => $category->id,
        'quantity' => 5,
    ]);

    $this->actingAs($user); //login as the user

    //send the borrow request
    $response = $this->post(route('category.collection.collect', [$category, $book]));

    //verify the user is redirected and recieves a success msg
    $response->assertRedirect(route('borrowed-book'));
    $response->assertSessionHas('message', '"' . $book->title . '" added to your borrowed books.');

    //verify that the loan record was created
    $this->assertDatabaseHas('book_loans', [
        'user_id' => $user->id,
        'book_id' => $book->id,
        'returned_at' => null,
    ]);

    //refresh the book and verify that the quantity decreased
    $book->refresh();
    expect($book->quantity)->toBe(4);
});

test('cannot borrow a book if category id does not match book category id', function () {
    $user = User::factory()->create();  //create a user with the user role
    $user->assignRole('user');

    
    $category1 = category::factory()->create();
    $category2 = category::factory()->create();
    $book = Book::factory()->create([       
        'category_id' => $category1->id,
        'quantity' => 5,
    ]);

    $this->actingAs($user);

    $response = $this->post(route('category.collection.collect', [$category2, $book]));

    $response->assertStatus(404);
});

test('cannot borrow a book if already borrowed and not returned', function () {
    $user = User::factory()->create();
    $user->assignRole('user');

    $category = category::factory()->create();
    $book = Book::factory()->create([
        'category_id' => $category->id,
        'quantity' => 5,
    ]);

    BookLoan::factory()->create([
        'user_id' => $user->id,
        'book_id' => $book->id,
        'returned_at' => null,
    ]);

    $this->actingAs($user);

    $response = $this->post(route('category.collection.collect', [$category, $book]));

    $response->assertRedirect(route('borrowed-book'));
    $response->assertSessionHas('message', 'You already collected this book.');

    $book->refresh();
    expect($book->quantity)->toBe(5);
});

test('cannot borrow a book if quantity is zero', function () {
    $user = User::factory()->create();
    $user->assignRole('user');

    $category = category::factory()->create();
    $book = Book::factory()->create([
        'category_id' => $category->id,
        'quantity' => 0,
    ]);

    $this->actingAs($user);

    $response = $this->post(route('category.collection.collect', [$category, $book]));

    $response->assertRedirect(route('category.collection', $category));
    $response->assertSessionHas('message', 'This book is not available right now.');

    $this->assertDatabaseMissing('book_loans', [
        'user_id' => $user->id,
        'book_id' => $book->id,
       
    ]);
});
