<!DOCTYPE html>
<html>
<head>
    <title>Edit Recipe</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h2 class="mb-4 text-center">Edit Recipe</h2>

            {{-- Error Display --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Edit Form --}}
            <form method="POST" action="{{ route('recipes.update', $recipe->rid) }}" enctype="multipart/form-data" class="card p-4 shadow-sm bg-white rounded">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Name:</label>
                    <input type="text" name="name" value="{{ old('name', $recipe->name) }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description:</label>
                    <textarea name="description" class="form-control" rows="2" required>{{ old('description', $recipe->description) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Type:</label>
                    <select name="type" class="form-select">
                        @foreach(['French', 'Italian', 'Chinese', 'Indian', 'Mexican', 'Others'] as $type)
                            <option value="{{ $type }}" {{ $recipe->type === $type ? 'selected' : '' }}>{{ $type }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Cooking Time (minutes):</label>
                    <input type="number" name="Cookingtime" value="{{ old('Cookingtime', $recipe->Cookingtime) }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Ingredients:</label>
                    <textarea name="ingredients" class="form-control" rows="3" required>{{ old('ingredients', $recipe->ingredients) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Instructions:</label>
                    <textarea name="instructions" class="form-control" rows="3" required>{{ old('instructions', $recipe->instructions) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Replace Image:</label>
                    <input type="file" name="image" class="form-control">
                </div>

                @if ($recipe->image)
                    <div class="mb-3">
                        <p>Current Image:</p>
                        <img src="{{ asset('storage/' . $recipe->image) }}" alt="Recipe Image" class="img-fluid rounded" style="max-width: 300px;">
                    </div>
                @endif

                <button type="submit" class="btn btn-success w-100">Update Recipe</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
