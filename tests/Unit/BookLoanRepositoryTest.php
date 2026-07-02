<?php

use App\Models\BookLoan;
use App\Models\Book;
use App\Models\User;
use App\Repositories\BookLoanRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

test('it can create a book loan', function () {
    $repository = app(BookLoanRepository::class);  //Get an instance of the BookLoanRepository
    $user = User::factory()->create();  //create a test user and a test book using factories
    $book = Book::factory()->create();

    //prepare the data saved as a new book loan
    $loanData = [
        'user_id' => $user->id,
        'book_id' => $book->id,
        'borrowed_at' => now()->toDateString(),  //YYYY-MM-DD now()=>gets current date and time
        'due_date' => now()->addDays(14)->toDateString(),  
        
    ];

    //save book loan using repository
    $bookLoan = $repository->create($loanData);

    //verify that bookloan model and contains the correct user and book id
    expect($bookLoan)->toBeInstanceOf(BookLoan::class)
        ->and($bookLoan->user_id)->toBe($user->id)
        ->and($bookLoan->book_id)->toBe($book->id);

        //confirm records in the exists database
    $this->assertDatabaseHas('book_loans', [
        'id' => $bookLoan->id,
        'user_id' => $user->id,
        'book_id' => $book->id,
    ]);
});

//find test
test('it can find a book loan by using its id', function () {
    $repository = app(BookLoanRepository::class);   //get the repository instance
    $bookLoan = BookLoan::factory()->create();      //create the sample book loan record

    $foundLoan = $repository->find($bookLoan->id);  //retrieve the loan using its id

    //verify the retrieved loan matches the original record
    expect($foundLoan->id)->toBe($bookLoan->id)
        ->and($foundLoan->user_id)->toBe($bookLoan->user_id);
});

//update test
test('it can update/return a book loan', function () {
    $repository = app(BookLoanRepository::class);   //get the repository instance
    $bookLoan = BookLoan::factory()->create([      //create a book loan , has not then returned
        'returned_at' => null,
    ]);

    $returnedAt = now()->startOfDay();  //set return data

    $updatedLoan = $repository->update([    //update returned_at column using repository
        'returned_at' => $returnedAt,
    ], $bookLoan->id);

    //verify returned date updated correctly
    expect($updatedLoan->returned_at->toDateString())->toBe($returnedAt->toDateString());

    //confirm updated in the exists database
    $this->assertDatabaseHas('book_loans', [
        'id' => $bookLoan->id,
        'returned_at' => $returnedAt->toDateTimeString(),
    ]);
});

//delete test
test('it can delete a book loan', function () {
    $repository = app(BookLoanRepository::class);
    $bookLoan = BookLoan::factory()->create();      //create sample book loan

    $result = $repository->delete($bookLoan->id);   //delete the loan using its id


    $this->assertDatabaseMissing('book_loans', [
        'id' => $bookLoan->id,
    ]);
});

//retrieve all test
test('it can retrieve all book loans', function () {
    $repository = app(BookLoanRepository::class);
    BookLoan::factory()->count(3)->create();    //create 3 sample records

    $loans = $repository->all();    //retrieve all book loan from repository

    expect($loans)->toHaveCount(3);     //verify
});
