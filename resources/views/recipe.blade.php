@extends('layouts.app')

@section('title', $recipe->title)

@section('content')
    <a href="{{ route('home') }}" class="btn btn-secondary mb-3">← Назад</a>

    <div class="card">
        <div class="row g-0">
            <div class="col-md-6">
                <img src="{{ $recipe->image }}" class="img-fluid rounded-start h-100" style="object-fit: cover;" alt="{{ $recipe->title }}">
            </div>
            <div class="col-md-6">
                <div class="card-body p-4">
                    <h1 class="card-title text-white mb-4">{{ $recipe->title }}</h1>
                    
                    <h5 class="text-white mb-3">Ингредиенты:</h5>
                    <ul class="list-group list-group-flush mb-4 bg-transparent">
                        @foreach($recipe->ingredients as $ingredient)
                            <li class="list-group-item bg-transparent text-light border-secondary">{{ $ingredient->name }}</li>
                        @endforeach
                    </ul>
                    
                    <h5 class="text-white mb-3">Приготовление:</h5>
                    <div class="bg-dark p-3 rounded border border-secondary">
                        <p class="text-light" style="line-height: 1.8; color: #e0e0e0 !important;">
                            {{ $recipe->steps ?? $recipe->description }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection