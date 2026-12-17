<h1>Forgot your password?</h1>
<p>Enter the email you used when you registered.</p>
<p>{{ session('status') }}</p>
<p>{{ $errors->first() }}</p>
<form method="POST" action="{{ route('password.email') }}">
    @csrf
    <label>Email
        <input type="email" name="email" autocomplete="email" required>
    </label>
    <button>Email me a reset link</button>
</form>
<a href="/login">Back to sign in</a>
