<!DOCTYPE html>
<html>
<head>
    <title>Recipe List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        {{-- AUTH STATUS & NAV --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            @if (Auth::check())
                <div>
                    <strong>Welcome, {{ Auth::user()->username }}</strong>
                    <a href="{{ route('logout') }}" class="btn btn-outline-danger btn-sm ms-2">Logout</a>
                </div>
            @else
                <div>
                    <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-outline-secondary btn-sm ms-2">Register</a>
                </div>
            @endif
        </div>

        <h1 class="mb-4">All Recipes</h1>

        {{-- SEARCH BAR --}}
        <form action="{{ route('recipes.search') }}" method="GET" class="mb-4 d-flex gap-2">
            <input type="text" name="search" class="form-control" placeholder="Search recipes" value="{{ request('search') }}">
            <button type="submit" class="btn btn-primary">Search</button>
        </form>

        {{-- RECIPE LIST --}}
        @if (isset($recipes) && count($recipes) > 0)
            <div class="list-group mb-4">
                @foreach ($recipes as $recipe)
                    <a href="{{ route('recipes.show', ['id' => $recipe->rid]) }}" class="list-group-item list-group-item-action">
                        <strong>{{ $recipe->name }}</strong> <span class="text-muted">({{ $recipe->type }})</span>
                    </a>
                @endforeach
            </div>
        @else
            <div class="alert alert-warning">No recipes found.</div>
        @endif

        {{-- ADD RECIPE BUTTON --}}
        @auth
            <a href="{{ route('recipes.create') }}" class="btn btn-success">+ Add New Recipe</a>
        @else
            <p>Please <a href="{{ route('login') }}">log in</a> to add a recipe.</p>
        @endauth
    </div>
</body>
</html>
