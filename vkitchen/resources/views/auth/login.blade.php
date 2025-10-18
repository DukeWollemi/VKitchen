<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <h2 class="mb-4 text-center">Login</h2>

            @if ($errors->has('login_error'))
                <div class="alert alert-danger">
                   {{ $errors->first('login_error') }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" class="card p-4 shadow-sm bg-white rounded">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Email:</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="form-control" required>
                </div>

                <div class="mb-4">
                    <label class="form-label">Password:</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary w-100">Login</button>
            </form>
                <div class="text-center mt-3">
                    <p>Don't have an account?</p>
                    <a href="{{ route('register') }}" class="btn btn-outline-secondary">Register</a>
                </div>
        </div>
    </div>
</div>
</body>
</html>
