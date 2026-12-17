<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>New User Registration</title>
</head>
<body style="margin:0; padding:20px; background:#f3f4f6;
             font-family:Arial,sans-serif; color:#333;">

    <div style="max-width:600px; margin:auto; background:#fff;
                border-radius:8px; overflow:hidden;">

        <!-- Header -->
        <div style="background:#2563eb; color:#fff;
                    padding:20px; text-align:center;">
            <h2 style="margin:0;">New User Registration</h2>
        </div>

        <!-- Email Content -->
        <div style="padding:25px;">

            <h3>Hello Admin,</h3>

            <p>A new user has successfully registered
               on your application.</p>

            <!-- User Details -->
            <div style="background:#f8fafc; padding:15px;
                        border-radius:6px;">

                <p><strong>Name:</strong> {{ $name }}</p>

                <p><strong>Email:</strong> {{ $email }}</p>

                <p>
                    <strong>Registered At:</strong>
                    {{ $created_at->format('d M Y, h:i A') }}
                </p>

            </div>

            <!-- Button -->
            <div style="text-align:center; margin:25px 0;">
                <a href="{{ url('/dashboard') }}"
                   style="background:#2563eb; color:#fff;
                          padding:12px 24px; border-radius:5px;
                          text-decoration:none; display:inline-block;">
                    View Dashboard
                </a>
            </div>

            <p>
                Thank you,<br>
                <strong>{{ config('app.name') }} Team</strong>
            </p>

        </div>

        <!-- Footer -->
        <div style="background:#f8fafc; padding:15px;
                    text-align:center; font-size:12px; color:#777;">
            This is an automatically generated email.
        </div>

    </div>

</body>
</html>