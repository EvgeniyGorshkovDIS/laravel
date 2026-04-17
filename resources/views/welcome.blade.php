@extends('layouts.app')

@section('title', 'Поиск рецептов')

@section('content')

<div class="row">
    <!-- Левая колонка: Фильтр -->
    <div class="col-md-4 mb-4">
        <div class="card p-3">
            <h4 class="mb-3 text-white">Ингредиенты</h4>
            <p class="text-muted small mb-3">Отметьте продукты, которые у вас есть</p>
            <form action="{{ route('home') }}" method="GET">
                <div class="d-flex flex-wrap gap-2 mb-3">
                    @foreach($allIngredients as $ingredient)
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="ingredients[]" value="{{ $ingredient->id }}" id="ing_{{ $ingredient->id }}"
                                @if(in_array($ingredient->id, $selectedIds)) checked @endif>
                            <label class="form-check-label" for="ing_{{ $ingredient->id }}">
                                {{ $ingredient->name }}
                            </label>
                        </div>
                    @endforeach
                </div>
                <button type="submit" class="btn btn-light w-100 mb-2">Найти рецепты</button>
                @if(!empty($selectedIds))
                    <a href="{{ route('home') }}" class="btn btn-outline-secondary w-100">Сбросить фильтр</a>
                @endif
            </form>
        </div>
    </div>

    <!-- Правая колонка: Рецепты -->
    <div class="col-md-8">
        <h3 class="mb-3 text-white">
            @if(!empty($selectedIds))
                Найдено: {{ $foundRecipes->count() }}
            @else
                Все рецепты
            @endif
        </h3>

        <div class="row g-3">
            @foreach($foundRecipes as $recipe)
                <div class="col-md-6">
                    <div class="card h-100">
                        <img src="{{ $recipe->image }}" class="card-img-top recipe-img" alt="{{ $recipe->title }}">
                        <div class="card-body">
                            <h5 class="card-title">{{ $recipe->title }}</h5>
                            
                            @if(!empty($selectedIds) && isset($recipe->ingredients_count))
                                <span class="badge bg-success mb-2">
                                    Совпадений: {{ $recipe->ingredients_count }}/{{ $recipe->ingredients->count() }}
                                </span>
                            @endif

                            <p class="card-text text-muted small">{{ Str::limit($recipe->description, 80) }}</p>
                            
                            <div class="mb-3">
                                @foreach($recipe->ingredients->take(3) as $ing)
                                    <span class="badge bg-secondary me-1">{{ $ing->name }}</span>
                                @endforeach
                                @if($recipe->ingredients->count() > 3)
                                    <span class="badge bg-dark">+{{ $recipe->ingredients->count() - 3 }}</span>
                                @endif
                            </div>

                            <a href="{{ route('recipe.show', $recipe) }}" class="btn btn-outline-light btn-sm">Подробнее</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        
        @if($foundRecipes->isEmpty())
            <div class="alert alert-secondary mt-4">Рецепты не найдены. Попробуйте другие ингредиенты.</div>
        @endif
    </div>
</div>

@endsection