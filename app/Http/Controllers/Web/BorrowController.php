<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class BorrowController extends Controller
{
    public function store(Book $book): RedirectResponse
    {
        Gate::authorize('borrow-books');

        if ($book->copies < 1) {
            return back()->with('error', 'Book Currently Unavailable');
        }

        DB::transaction(function () use ($book): void {
            Borrowing::create([
                'user_id' => Auth::id(),
                'book_id' => $book->id,
                'created_at' => now(),
            ]);

            $book->decrement('copies');
        });

        return redirect()->route('profile')->with('success', 'Book borrowed successfully.');
    }
}
