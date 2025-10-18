<!DOCTYPE html>
<html>
<head>
    <title>Add Recipe</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h2 class="mb-4 text-center">Add New Recipe</h2>

            {{-- Show Validation Errors --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Success Message --}}
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Create Form --}}
            <form method="POST" action="{{ route('recipes.store') }}" enctype="multipart/form-data" class="card p-4 shadow-sm bg-white rounded">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Name:</label>
                    <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description:</label>
                    <textarea name="description" class="form-control" rows="2" required>{{ old('description') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Type:</label>
                    <select name="type" class="form-select">
                        @foreach(['French', 'Italian', 'Chinese', 'Indian', 'Mexican', 'Others'] as $type)
                            <option value="{{ $type }}" {{ old('type') == $type ? 'selected' : '' }}>{{ $type }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Cooking Time (minutes):</label>
                    <input type="number" name="Cookingtime" value="{{ old('Cookingtime') }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Ingredients:</label>
                    <textarea name="ingredients" class="form-control" rows="3" required>{{ old('ingredients') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Instructions:</label>
                    <textarea name="instructions" class="form-control" rows="3" required>{{ old('instructions') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Upload Image:</label>
                    <input type="file" name="image" class="form-control">
                </div>

                <button type="submit" class="btn btn-success w-100">Add Recipe</button>
            </form>

            <div class="mt-4 text-center">
                <a href="{{ route('recipes.index') }}" class="btn btn-secondary">Back to All Recipes</a>
            </div>
        </div>
    </div>
</div>
</body>
</html>
