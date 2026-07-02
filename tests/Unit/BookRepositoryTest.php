<?php

use App\Models\Book;
use App\Models\category;
use App\Repositories\BookRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

test('it can create a book', function () {
    $repository = app(BookRepository::class);
    $category = category::factory()->create();      //create a sample category

    //prepare data for creating a new book 
    $bookData = [
        'title' => 'Test Book',
        'auther_name' => 'John Doe',
        'price' => 29.99,
        'description' => 'A nice test book.',
        'quantity' => 10,
        'category_id' => $category->id,
    ];

    $book = $repository->create($bookData);

    expect($book)->toBeInstanceOf(Book::class)
        ->and($book->title)->toBe('Test Book')
        ->and($book->auther_name)->toBe('John Doe')
        ->and($book->price)->toBe(29.99)
        ->and($book->quantity)->toBe(10)
        ->and($book->category_id)->toBe($category->id);

            // Confirm the book record exists in the database
    $this->assertDatabaseHas('books', [
        'id' => $book->id,
        'title' => 'Test Book',
    ]);
});

test('it can find a book by id', function () {
    $repository = app(BookRepository::class);
    $book = Book::factory()->create();

    $foundBook = $repository->find($book->id);

    expect($foundBook->id)->toBe($book->id)
        ->and($foundBook->title)->toBe($book->title);
});

test('it can update a book', function () {
    $repository = app(BookRepository::class);
    $book = Book::factory()->create([
        'title' => 'Original Title',
    ]);

    $updatedBook = $repository->update([
        'title' => 'Updated Title',
    ], $book->id);

    expect($updatedBook->title)->toBe('Updated Title');

    $this->assertDatabaseHas('books', [
        'id' => $book->id,
        'title' => 'Updated Title',
    ]);
});

test('it can delete a book', function () {
    $repository = app(BookRepository::class);
    $book = Book::factory()->create();

    $result = $repository->delete($book->id);

    expect($result)->toBe(1);

    $this->assertDatabaseMissing('books', [
        'id' => $book->id,
    ]);
});

test('it can retrieve all books', function () {
    $repository = app(BookRepository::class);
    Book::factory()->count(3)->create();

    $books = $repository->all();

    expect($books)->toHaveCount(3);
});
