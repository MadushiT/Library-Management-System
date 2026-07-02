<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\CategoryManager;
use App\Models\Book;
use App\Models\BookLoan;
use App\Models\category;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
    Route::view('category', 'category')->name('category');
    Route::get('category/{category}/collection', function (category $category) {
        return view('category-collection', [
            'category' => $category->load(['books' => fn ($query) => $query->orderBy('title')]),
        ]);
    })->middleware('can:view books')->name('category.collection');
    Route::post('category/{category}/collection/{book}/collect', function (category $category, Book $book) {
        abort_unless(auth()->user()?->hasRole('user'), 403);
        abort_unless((string) $book->category_id === (string) $category->id, 404);

        $result = DB::transaction(function () use ($book): array {
            $alreadyCollected = BookLoan::where('user_id', auth()->id())
                ->where('book_id', $book->id)
                ->whereNull('returned_at')
                ->exists();

            if ($alreadyCollected) {
                return ['status' => 'already_collected'];
            }

            $lockedBook = Book::whereKey($book->id)->lockForUpdate()->firstOrFail();

            if ($lockedBook->quantity <= 0) {
                return ['status' => 'not_available'];
            }

            BookLoan::create([
                'user_id' => auth()->id(),
                'book_id' => $lockedBook->id,
                'borrowed_at' => Carbon::today(),
                'due_date' => Carbon::today()->addDays(14),
                'returned_at' => null,
            ]);

            $lockedBook->decrement('quantity');

            return ['status' => 'collected', 'title' => $lockedBook->title];
        });

        if ($result['status'] === 'already_collected') {
            return redirect()->route('borrowed-book')->with('message', 'You already collected this book.');
        }

        if ($result['status'] === 'not_available') {
            return redirect()->route('category.collection', $category)->with('message', 'This book is not available right now.');
        }

        return redirect()->route('borrowed-book')->with('message', '"' . $result['title'] . '" added to your borrowed books.');
    })->middleware('can:view own book loans')->name('category.collection.collect');
    Route::get('collect-book', function () {
        abort_if(auth()->user()?->hasRole('user'), 403);

        return view('collect-book');
    })->middleware('can:view book loans')->name('collect-book');
    Route::view('borrowed-book', 'borrowed-book')->middleware('can:view own book loans')->name('borrowed-book');
    Route::redirect('borrowed-books', 'borrowed-book')->name('borrowed-books');
    Route::redirect('borrowing-books', 'borrowed-book')->name('borrowing-books');
    Route::view('borrower', 'borrower')->middleware('can:view users')->name('borrower');
});

require __DIR__ . '/settings.php';
