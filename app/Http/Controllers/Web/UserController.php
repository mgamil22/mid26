<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Borrowing;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class UserController extends Controller
{
    public function dashboard(): View
    {
        $user = Auth::user();

        return view('dashboard', [
            'user' => $user,
            'usersCount' => User::count(),
            'booksCount' => Book::count(),
            'borrowingsCount' => Borrowing::count(),
            'myBorrowingsCount' => $user->borrowings()->count(),
        ]);
    }

    public function index(): View
    {
        Gate::authorize('view-users');

        return view('users.index', [
            'users' => User::orderBy('name')->get(),
        ]);
    }

    public function roles(): View
    {
        Gate::authorize('view-roles');

        $roles = [
            'Admin' => [
                'Create librarians',
                'View users',
                'Create, edit, and delete books',
                'View roles and permissions',
                'View dashboard and profile',
            ],
            'Librarian' => [
                'View users',
                'Create, edit, and delete books',
                'View roles and permissions',
                'View dashboard and profile',
            ],
            'Member' => [
                'Register and login',
                'View books',
                'Borrow available books',
                'View profile and borrowing status',
            ],
        ];

        return view('roles.index', compact('roles'));
    }

    public function createLibrarian(): View
    {
        Gate::authorize('create-librarian');

        return view('users.create-librarian');
    }

    public function storeLibrarian(Request $request): RedirectResponse
    {
        Gate::authorize('create-librarian');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
            'role' => 'librarian',
        ]);

        return redirect()->route('users.index')->with('success', 'Librarian created successfully.');
    }

    public function profile(): View
    {
        $user = Auth::user();
        $borrowings = $user->borrowings()->with('book')->latest('created_at')->get();

        return view('profile', [
            'user' => $user,
            'borrowings' => $borrowings,
        ]);
    }
}
