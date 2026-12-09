
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register | Expense Tracker</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f1f4fb;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px;
        }

        /* Main Container */

        .login-container {
            width: 100%;
            max-width: 1250px;
            min-height: 680px;
            background: #fff;
            border-radius: 18px;
            overflow: hidden;
            display: grid;
            grid-template-columns: 1fr 1fr;
            box-shadow: 0 15px 50px rgba(31, 65, 130, 0.10);
        }

        /* Left Illustration Panel */

        .illustration-panel {
            background: linear-gradient(145deg, #1749b8, #2864db);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            padding: 45px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .illustration-panel::before {
            content: "";
            position: absolute;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: rgba(255,255,255,0.06);
            top: -130px;
            left: -120px;
        }

        .illustration-panel::after {
            content: "";
            position: absolute;
            width: 280px;
            height: 280px;
            border-radius: 50%;
            background: rgba(255,255,255,0.06);
            bottom: -160px;
            right: -100px;
        }

        .illustration-content {
            position: relative;
            z-index: 1;
            max-width: 480px;
        }

        .illustration-image {
            width: 100%;
            max-width: 420px;
            height: 340px;
            object-fit: contain;
            margin-bottom: 25px;
        }

        .illustration-panel h2 {
            font-size: 30px;
            font-weight: 700;
            line-height: 1.4;
            margin-bottom: 12px;
        }

        .illustration-panel p {
            font-size: 14px;
            line-height: 1.8;
            color: rgba(255,255,255,0.85);
            max-width: 370px;
            margin: auto;
        }

        .slider-dots {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 35px;
        }

        .slider-dots span {
            width: 9px;
            height: 9px;
            background: rgba(255,255,255,0.35);
            border-radius: 50%;
        }

        .slider-dots span.active {
            background: white;
        }

        /* Right Register Panel */

        .login-panel {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 65px;
        }

        .login-content {
            width: 100%;
            max-width: 400px;
        }

        .brand-logo {
            text-align: center;
            margin-bottom: 18px;
        }

        .brand-logo i {
            font-size: 35px;
            color: #2864db;
        }

        .login-heading {
            text-align: center;
            margin-bottom: 25px;
        }

        .login-heading h1 {
            font-size: 27px;
            font-weight: 700;
            color: #202a3b;
            margin-bottom: 10px;
        }

        .login-heading p {
            font-size: 13px;
            color: #929aaa;
            line-height: 1.6;
        }

        /* Form Fields */

        .form-label {
            font-size: 13px;
            font-weight: 600;
            color: #4a5568;
            margin-bottom: 8px;
        }

        .input-wrapper {
            position: relative;
            margin-bottom: 17px;
        }

        .input-wrapper i {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #a4adbc;
            font-size: 16px;
        }

        .form-control {
            height: 46px;
            border: 1px solid #e8ebf1;
            border-radius: 8px;
            padding: 10px 42px 10px 15px;
            font-size: 13px;
            background: #fafbfc;
            box-shadow: none !important;
        }

        .form-control:focus {
            border-color: #2864db;
            background: white;
        }

        .form-control::placeholder {
            color: #b2bac7;
        }

        /* Register Button */

        .login-btn {
            width: 100%;
            height: 48px;
            background: #285ac4;
            border: none;
            border-radius: 8px;
            color: white;
            font-size: 14px;
            font-weight: 600;
            transition: 0.3s;
            margin-top: 5px;
        }

        .login-btn:hover {
            background: #1949aa;
            transform: translateY(-1px);
        }

        /* Login Link */

        .register-text {
            text-align: center;
            margin-top: 30px;
            font-size: 12px;
            color: #929aaa;
        }

        .register-text a {
            color: #285ac4;
            font-weight: 600;
            text-decoration: none;
            margin-left: 4px;
        }

        /* Responsive */

        @media (max-width: 991px) {
            body {
                padding: 20px;
            }

            .login-container {
                max-width: 650px;
                grid-template-columns: 1fr;
            }

            .illustration-panel {
                min-height: 350px;
                padding: 30px;
            }

            .illustration-image {
                height: 180px;
                margin-bottom: 15px;
            }

            .illustration-panel h2 {
                font-size: 23px;
            }

            .slider-dots {
                margin-top: 20px;
            }

            .login-panel {
                padding: 40px 35px;
            }
        }

        @media (max-width: 576px) {
            body {
                padding: 15px;
            }

            .login-container {
                border-radius: 12px;
            }

            .illustration-panel {
                min-height: 290px;
                padding: 25px 20px;
            }

            .illustration-image {
                height: 135px;
            }

            .illustration-panel h2 {
                font-size: 21px;
            }

            .illustration-panel p {
                font-size: 12px;
            }

            .login-panel {
                padding: 35px 25px;
            }

            .login-heading h1 {
                font-size: 24px;
            }
        }
    </style>
</head>

<body>

    <div class="login-container">

        <!-- LEFT ILLUSTRATION PANEL -->

        <div class="illustration-panel">

            <div class="illustration-content">

                <img
                    src="{{ asset('images/login-image.png') }}"
                    class="illustration-image"
                    alt="Expense Management Illustration"
                >

                <h2>Start Managing Your Money</h2>

                <p>
                    Create your account and take control of your
                    expenses. Track spending, manage your budget
                    and build better financial habits.
                </p>

                <div class="slider-dots">
                    <span></span>
                    <span class="active"></span>
                </div>

            </div>

        </div>


        <!-- RIGHT REGISTER PANEL -->

        <div class="login-panel">

            <div class="login-content">

                <div class="brand-logo">
                    <i class="bi bi-wallet2"></i>
                </div>

                <div class="login-heading">
                    <h1>Create Account!</h1>
                    <p>
                        Join us today and start managing
                        your finances smarter.
                    </p>
                </div>

                <!-- Validation Errors -->

                @if ($errors->any())
                    <div class="alert alert-danger small">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Register Form -->

                <form method="POST" action="{{ route('register_user') }}">

                    @csrf

                    <!-- Name -->

                    <label for="name" class="form-label">
                        Full Name
                    </label>

                    <div class="input-wrapper">
                        <input
                            id="name"
                            name="name"
                            type="text"
                            class="form-control"
                            placeholder="Enter your full name"
                            value="{{ old('name') }}"
                            maxlength="255"
                            autocomplete="name"
                            required
                        >
                        <i class="bi bi-person"></i>
                    </div>

                    <!-- Email -->

                    <label for="email" class="form-label">
                        Email Address
                    </label>

                    <div class="input-wrapper">
                        <input
                            id="email"
                            name="email"
                            type="email"
                            class="form-control"
                            placeholder="Enter your email"
                            value="{{ old('email') }}"
                            autocomplete="email"
                            required
                        >
                        <i class="bi bi-envelope"></i>
                    </div>

                    <!-- Password -->

                    <label for="password" class="form-label">
                        Password
                    </label>

                    <div class="input-wrapper">
                        <input
                            id="password"
                            name="password"
                            type="password"
                            class="form-control"
                            placeholder="Create a password"
                            minlength="8"
                            maxlength="72"
                            autocomplete="new-password"
                            required
                        >
                        <i class="bi bi-lock"></i>
                    </div>

                    <!-- Confirm Password -->

                    <label for="confirmation" class="form-label">
                        Confirm Password
                    </label>

                    <div class="input-wrapper">
                        <input
                            id="confirmation"
                            name="password_confirmation"
                            type="password"
                            class="form-control"
                            placeholder="Confirm your password"
                            autocomplete="new-password"
                            required
                        >
                        <i class="bi bi-shield-lock"></i>
                    </div>

                    <button type="submit" class="login-btn">
                        Create Account
                    </button>

                </form>

                <p class="register-text">
                    Already have an account?
                    <a href="{{ route('show_login_form') }}">
                        Login
                    </a>
                </p>

            </div>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
