@extends('layouts.app')

@section('title', 'User Dashboard')

@section('content')

<h3>Welcome, {{ auth()->user()->name }}</h3>

<div class="card shadow-sm mt-4">
    <div class="card-body">
        <h5>User Dashboard</h5>
        <p>You are successfully logged in.</p>

        <p>
            Your role:
            <span class="badge bg-success">
                {{ auth()->user()->role }}
            </span>
        </p>
    </div>
</div>

@endsection