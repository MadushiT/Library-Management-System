<?php

use App\Models\User;
use App\Repositories\UserRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);  //get an instance of the user repository

test('it can create a user', function () {      //prepare the data for creating a new user 
    $repository = app(UserRepository::class);

    $userData = [
        'name' => 'Alice',
        'email' => 'alice@example.com',
        'password' => 'secret123',
    ];

    $user = $repository->create($userData);     //user using the repository

    expect($user)->toBeInstanceOf(User::class)
        ->and($user->name)->toBe('Alice')
        ->and($user->email)->toBe('alice@example.com');

    $this->assertDatabaseHas('users', [
        'id' => $user->id,
        'email' => 'alice@example.com',
    ]);
});

test('it can find a user by id', function () {
    $repository = app(UserRepository::class);
    $user = User::factory()->create();

    $foundUser = $repository->find($user->id);

    expect($foundUser->id)->toBe($user->id)
        ->and($foundUser->email)->toBe($user->email);
});

test('it can update a user', function () {
    $repository = app(UserRepository::class);
    $user = User::factory()->create([
        'name' => 'Original Name',
    ]);

    $updatedUser = $repository->update([
        'name' => 'New Name',
    ], $user->id);

    expect($updatedUser->name)->toBe('New Name');

    $this->assertDatabaseHas('users', [
        'id' => $user->id,
        'name' => 'New Name',
    ]);
});

test('it can delete a user', function () {
    $repository = app(UserRepository::class);
    $user = User::factory()->create();

    $result = $repository->delete($user->id);

    expect($result)->toBe(1);

    $this->assertDatabaseMissing('users', [
        'id' => $user->id,
    ]);
});

test('it can retrieve all users', function () {
    $repository = app(UserRepository::class);
    User::factory()->count(3)->create();

    $users = $repository->all();

    expect($users)->toHaveCount(3);
});
