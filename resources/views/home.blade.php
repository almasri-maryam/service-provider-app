@extends('layouts.app')

@section('title', 'Home - Laravel CRUD')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 text-center">
        <div class="jumbotron bg-light p-5 rounded">
            <h1 class="display-4">Welcome to Laravel CRUD</h1>
            <p class="lead">A simple and elegant CRUD application built with Laravel and Blade templating.</p>
            <hr class="my-4">
            <p>This application demonstrates the use of Laravel Blade templates with:</p>
            <ul class="list-unstyled">
                <li><code>@extends</code> - Template inheritance</li>
                <li><code>@yield</code> - Content sections</li>
                <li><code>@include</code> - Partial views</li>
                <li><code>@section</code> - Content blocks</li>
            </ul>
            <div class="mt-4">
                <a href="{{ route('posts.index') }}" class="btn btn-primary btn-lg me-3">
                    <i class="bi bi-list"></i> View Posts
                </a>
                <a href="{{ route('posts.create') }}" class="btn btn-success btn-lg">
                    <i class="bi bi-plus-circle"></i> Create Post
                </a>
            </div>
        </div>
        
        <div class="row mt-5">
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="bi bi-database display-4 text-primary"></i>
                        <h5 class="card-title">Database</h5>
                        <p class="card-text">Efficient database operations with Eloquent ORM</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="bi bi-layout-text-window display-4 text-success"></i>
                        <h5 class="card-title">Templates</h5>
                        <p class="card-text">Clean and reusable Blade templates</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="bi bi-shield-check display-4 text-warning"></i>
                        <h5 class="card-title">Security</h5>
                        <p class="card-text">Built-in security features and validation</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
