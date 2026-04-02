@extends('layouts.app')

@section('content')
    <div class="mb-4">
        <h1 class="h3 mb-1">Roles and Permissions</h1>
        <p class="text-muted mb-0">System authorization overview.</p>
    </div>

    <div class="row g-4">
        @foreach ($roles as $role => $permissions)
            <div class="col-md-4">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-dark text-white">{{ $role }}</div>
                    <div class="card-body">
                        <ul class="mb-0">
                            @foreach ($permissions as $permission)
                                <li>{{ $permission }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
