<h1>Verify your email</h1>
<p>{{ session('status') }}</p>
<p>{{ $errors->first() }}</p>
<form method="POST" action="/verify-otp">
    @csrf
    <label>Six-digit code
        <input name="otp" inputmode="numeric" maxlength="6"
               autocomplete="one-time-code" required>
    </label>
    <button>Verify email</button>
</form>
<form method="POST" action="/resend-otp">
    @csrf
    <button>Resend code</button>
</form>
<a href="/login">Return to sign in</a>
