<h1>Choose a new password</h1>
<p>{{ $errors->first() }}</p>
<form method="POST" action="{{ route('password.update') }}">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">
    <label>Email
        <input type="email" name="email" required
               value="{{ old('email', request('email')) }}">
    </label><br>
    <label>New password (at least 12 characters)
        <input type="password" name="password" required
               autocomplete="new-password">
    </label><br>
    <label>Repeat new password
        <input type="password" name="password_confirmation" required
               autocomplete="new-password">
    </label><br>
    <button>Save new password</button>
</form>
<a href="{{ route('password.request') }}">Request a fresh link</a>
