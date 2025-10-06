@extends('layouts.app')

@section('title', 'Dashboard - Laravel CRUD')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-0">Welcome, {{ Auth::user()->name }}!</h4>
                    <p class="text-muted mb-0">You are logged in as {{ Auth::user()->email }}</p>
                    <p class="text-muted mb-0">
                        Role: 
                        <span class="badge bg-{{ Auth::user()->role === 'admin' ? 'danger' : (Auth::user()->role === 'moderator' ? 'warning' : 'info') }}">
                            {{ ucfirst(Auth::user()->role) }}
                        </span>
                    </p>
                    @if(Auth::user()->birthday)
                        <p class="text-muted mb-0">Age: {{ Auth::user()->age }} years old</p>
                    @endif
                </div>
                <div>
                    <a href="{{ route('home') }}" class="btn btn-primary me-2">
                        <i class="bi bi-house"></i> Go to Home
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- User Posts Section -->
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0">Your Posts</h5>
            </div>
            <div class="card-body">
                @if(Auth::user()->posts->count() > 0)
                    <div class="row">
                        @foreach(Auth::user()->posts as $post)
                            <div class="col-md-6 mb-3">
                                <div class="card border">
                                    <div class="card-body">
                                        <h6 class="card-title">{{ $post->title }}</h6>
                                        <p class="card-text">{{ Str::limit($post->content, 150) }}</p>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <small class="text-muted">
                                                Created: {{ $post->created_at->format('M d, Y') }}
                                            </small>
                                            <a href="{{ route('posts.show', $post) }}" 
                                               class="btn btn-sm btn-outline-primary">
                                                View Post
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted">You haven't created any posts yet.</p>
                    <a href="{{ route('posts.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Create Your First Post
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
