<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register | Expense Tracker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <main class="container py-5" style="max-width: 560px">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h1 class="h3 mb-4">Create an account</h1>
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form method="POST" action="{{ route('register_user') }}">
                    @csrf
                    <label for="name" class="form-label">Name</label>
                    <input id="name" name="name" class="form-control mb-3" value="{{ old('name') }}"
                        maxlength="255" required>
                    <label for="email" class="form-label">Email</label>
                    <input id="email" name="email" type="email" autocomplete="email" class="form-control mb-3"
                        value="{{ old('email') }}" required>
                    <label for="password" class="form-label">Password</label>
                    <input id="password" name="password" type="password" class="form-control mb-3" minlength="8"
                        maxlength="72" autocomplete="new-password" required>
                    <label for="confirmation" class="form-label">Confirm password</label>
                    <input id="confirmation" name="password_confirmation" type="password" class="form-control mb-3"
                        autocomplete="new-password" required>
                    <button class="btn btn-primary">Register</button>
                </form>
                <p class="mt-3 mb-0">Already registered? <a href="{{ route('show_login_form') }}">Log in</a>.</p>
            </div>
        </div>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
