<?php

use App\Models\Author;
use App\Repositories\AuthorRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

test('it can create an author', function () {
    $repository = app(AuthorRepository::class); //get an instance author repository

    $authorData = [     //preparing data for new author
        'author_name' => 'Jane Doe',
    ];

    $author = $repository->create($authorData);  //create a new author using repository

    expect($author)->toBeInstanceOf(Author::class)      //verify that returned author model
        ->and($author->author_name)->toBe('Jane Doe');

        //confirm author records
    $this->assertDatabaseHas('authors', [   
        'id' => $author->id,
        'author_name' => 'Jane Doe',
    ]);
});


test('it can find an author by id', function () {
    $repository = app(AuthorRepository::class);
    $author = Author::factory()->create();      //create sample author record

    $foundAuthor = $repository->find($author->id);  //find author using its id

    //verify the retrieved author match the original records 
    expect($foundAuthor->id)->toBe($author->id)
        ->and($foundAuthor->author_name)->toBe($author->author_name);
});

test('it can update an author', function () {
    $repository = app(AuthorRepository::class);
    $author = Author::factory()->create([   //create an author with name
        'author_name' => 'Original Name',
    ]);

    $updatedAuthor = $repository->update([  //update the authors name using repository
        'author_name' => 'New Name',
    ], $author->id);

    //verify the authors name updated
    expect($updatedAuthor->author_name)->toBe('New Name');

    //confirm the updated name in the existing db
    $this->assertDatabaseHas('authors', [
        'id' => $author->id,
        'author_name' => 'New Name',
    ]);
});

test('it can delete an author', function () {
    $repository = app(AuthorRepository::class);
    $author = Author::factory()->create();

    $result = $repository->delete($author->id);

    expect($result)->toBe(1);

    $this->assertDatabaseMissing('authors', [
        'id' => $author->id,
    ]);
});

test('it can retrieve all authors', function () {
    $repository = app(AuthorRepository::class);
    Author::factory()->count(3)->create();

    $authors = $repository->all();

    expect($authors)->toHaveCount(3);
});
