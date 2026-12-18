@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')

<h3 class="mb-4">Administration Dashboard</h3>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card stat-card shadow-sm">
            <div class="card-body">
                <h6 class="text-muted">Total Users</h6>
                <h2>{{ $totalUsers }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card stat-card shadow-sm">
            <div class="card-body">
                <h6 class="text-muted">Administrators</h6>
                <h2>{{ $totalAdmins }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card stat-card shadow-sm">
            <div class="card-body">
                <h6 class="text-muted">Normal Users</h6>
                <h2>{{ $normalUsers }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="card mt-4 shadow-sm">
    <div class="card-body">
        <h5>Welcome to the Admin Panel</h5>

        <p>
            Manage application users and their roles
            from this administration panel.
        </p>

        <a href="{{ route('admin.users.index') }}" class="btn btn-primary">
            Manage Users
        </a>
    </div>
</div>

@endsection