@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Dashboard</h1>
            <p class="text-muted mb-0">Welcome back, {{ $user->name }}.</p>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h2 class="h6 text-muted">Your Role</h2>
                    <p class="display-6 mb-0">{{ ucfirst($user->role) }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h2 class="h6 text-muted">Books</h2>
                    <p class="display-6 mb-0">{{ $booksCount }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h2 class="h6 text-muted">Borrowings</h2>
                    <p class="display-6 mb-0">{{ $borrowingsCount }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h2 class="h6 text-muted">My Borrowings</h2>
                    <p class="display-6 mb-0">{{ $myBorrowingsCount }}</p>
                </div>
            </div>
        </div>
    </div>

    @can('view-users')
        <div class="card shadow-sm">
            <div class="card-body">
                <h2 class="h5">Management Overview</h2>
                <p class="mb-2">Registered users: <strong>{{ $usersCount }}</strong></p>
                <p class="mb-3">Use the navigation bar to manage books, users, roles, and librarian accounts.</p>
                <a href="{{ route('users.index') }}" class="btn btn-outline-primary">View Users</a>
            </div>
        </div>
    @else
        <div class="card shadow-sm">
            <div class="card-body">
                <h2 class="h5">Member Access</h2>
                <p class="mb-3">You can browse the catalog, borrow available books, and review your borrowing status from your profile page.</p>
                <a href="{{ route('books.index') }}" class="btn btn-primary">Browse Books</a>
            </div>
        </div>
    @endcan
@endsection
