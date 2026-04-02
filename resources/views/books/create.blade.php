@extends('layouts.app')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">Create Book</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('books.store') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" name="title" value="{{ old('title') }}" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Author</label>
                            <input type="text" name="author" value="{{ old('author') }}" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">ISBN</label>
                            <input type="text" name="isbn" value="{{ old('isbn') }}" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Copies</label>
                            <input type="number" min="0" name="copies" value="{{ old('copies', 0) }}" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Save</button>
                        <a href="{{ route('books.index') }}" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
