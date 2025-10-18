<!DOCTYPE html>
<html>
<head>
    <title>{{ $recipe->name }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            {{-- Recipe Card --}}
            <div class="card p-4 shadow-sm bg-white rounded">
                <h2 class="mb-4 text-center">{{ $recipe->name }}</h2>

                {{-- Recipe Description --}}
                <p class="text-muted">{{ $recipe->description }}</p>

                {{-- Recipe Details --}}
                <ul class="list-group mb-4">
                    <li class="list-group-item"><strong>Type:</strong> {{ $recipe->type }}</li>
                    <li class="list-group-item"><strong>Cooking Time:</strong> {{ $recipe->Cookingtime }} minutes</li>
                    <li class="list-group-item"><strong>Ingredients:</strong> {{ $recipe->ingredients }}</li>
                    <li class="list-group-item"><strong>Instructions:</strong> {{ $recipe->instructions }}</li>

                    {{-- Debug Info --}}
                    <li class="list-group-item"><strong>Posted by user ID:</strong> {{ $recipe->uid }}</li>
                </ul>

                {{-- Recipe Image --}}
                @if ($recipe->image)
                    <div class="mb-4 text-center">
                        <img src="{{ asset('storage/' . $recipe->image) }}" class="img-fluid rounded shadow-sm" style="max-width: 500px;">
                    </div>
                @endif

                {{-- Owner Controls --}}
                @if(Auth::check() && Auth::user()->uid === $recipe->uid)
                    <div class="mb-4 d-flex gap-2">
                        <a href="{{ route('recipes.edit', $recipe->rid) }}" class="btn btn-warning">Edit</a>

                        <form action="{{ route('recipes.delete', $recipe->rid) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this recipe?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Delete</button>
                        </form>
                    </div>
                @endif

                {{-- Back Button --}}
                <a href="{{ route('recipes.index') }}" class="btn btn-secondary w-100">Back to All Recipes</a>
            </div>
        </div>
    </div>
</div>
</body>
</html>
