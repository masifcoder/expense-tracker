<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | Expense Tracker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet">
</head>
<body class="bg-light">
<main class="container py-5" style="max-width: 560px">
<div class="card shadow-sm"><div class="card-body p-4">
<h1 class="h3 mb-4">Log in to your account</h1>
@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if ($errors->any())
    <div class="alert alert-danger"><ul class="mb-0">
        @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
    </ul></div>
@endif
<form method="POST" action="{{ route('login_user') }}">
    @csrf
    <label for="email" class="form-label">Email</label>
    <input id="email" name="email" type="email" autocomplete="email"
           class="form-control mb-3" value="{{ old('email') }}" required>
    <label for="password" class="form-label">Password</label>
    <input id="password" name="password" type="password"
           class="form-control mb-3" autocomplete="current-password" required>
    <button class="btn btn-primary">Login</button>
</form>
<p class="mt-3">Do not have an account? <a href="{{ route('show_register_form') }}">Register
    here</a>.</p>
    </div></div>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
