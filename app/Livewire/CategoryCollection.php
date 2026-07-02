<?php

namespace App\Livewire;

use App\Models\category;
use App\Models\Book;
use App\Models\BookLoan;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Livewire\Component;
use Flux;

class CategoryCollection extends Component
{
    public category $category;
    public array $cart = [];
    public bool $showCart = false;

    public function mount(category $category): void
    {
        $this->category = $category->load(['books' => fn ($query) => $query->orderBy('title')]);
        
        // Load cart from session
        $this->cart = session()->get('book_cart', []);
    }

    public function addToCart(string $bookId): void
    {
        $book = Book::find($bookId);
        if (!$book || $book->quantity <= 0) {
            Flux::toast(
                variant: 'danger',
                heading: __('Not Available'),
                text: __('This book is out of stock.')
            );
            return;
        }

        if (in_array($bookId, $this->cart)) {
            return;
        }

        $this->cart[] = $bookId;
        session()->put('book_cart', $this->cart);

        Flux::toast(
            variant: 'success',
            heading: __('Added to Cart'),
            text: __('":title" has been added to your borrow cart.', ['title' => $book->title])
        );
    }

    public function removeFromCart(string $bookId): void
    {
        $this->cart = array_values(array_filter($this->cart, fn($id) => $id !== $bookId));
        session()->put('book_cart', $this->cart);

        Flux::toast(
            variant: 'info',
            heading: __('Removed from Cart'),
            text: __('Book removed from your borrow cart.')
        );
    }

    public function toggleCart(): void
    {
        $this->showCart = !$this->showCart;
    }

    public function getCartBooksProperty()
    {
        return Book::whereIn('id', $this->cart)->get();
    }

    public function borrowCartBooks(): void
    {
        if (empty($this->cart)) {
            return;
        }

        $userId = auth()->id();
        if (!$userId) {
            return;
        }

        $borrowedTitles = [];
        $failedTitles = [];

        DB::transaction(function () use ($userId, &$borrowedTitles, &$failedTitles) {
            foreach ($this->cart as $bookId) {
                $book = Book::whereKey($bookId)->lockForUpdate()->first();
                if (!$book) {
                    continue;
                }

                $alreadyCollected = BookLoan::where('user_id', $userId)
                    ->where('book_id', $book->id)
                    ->whereNull('returned_at')
                    ->exists();

                if ($alreadyCollected) {
                    $failedTitles[] = $book->title . ' (already borrowed)';
                    continue;
                }

                if ($book->quantity <= 0) {
                    $failedTitles[] = $book->title . ' (out of stock)';
                    continue;
                }

                BookLoan::create([
                    'user_id' => $userId,
                    'book_id' => $book->id,
                    'borrowed_at' => Carbon::today(),
                    'due_date' => Carbon::today()->addDays(14),
                    'returned_at' => null,
                ]);

                $book->decrement('quantity');
                $borrowedTitles[] = '"' . $book->title . '"';
            }
        });

        // Clear cart
        $this->cart = [];
        session()->forget('book_cart');
        $this->showCart = false;

        if (!empty($borrowedTitles)) {
            $msg = implode(', ', $borrowedTitles) . ' added to your borrowed books.';
            session()->flash('message', $msg);
        }

        if (!empty($failedTitles)) {
            $errorMsg = 'Failed to borrow: ' . implode(', ', $failedTitles);
            session()->flash('error', $errorMsg);
        }

        $this->redirect(route('borrowed-book'), navigate: true);
    }

    public function render()
    {
        return view('livewire.category-collection-view');
    }
}
