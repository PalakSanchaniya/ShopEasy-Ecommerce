<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Create Account - ShopEasy</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background:
                radial-gradient(circle at 85% 15%, rgba(37, 99, 235, 0.15), transparent 30%),
                radial-gradient(circle at 15% 85%, rgba(99, 102, 241, 0.13), transparent 30%),
                #f8fafc;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 20px;
        }

        .auth-wrapper {
            width: 100%;
            max-width: 1050px;
            min-height: 680px;
            background: rgba(255, 255, 255, 0.94);
            border: 1px solid rgba(226, 232, 240, 0.9);
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 25px 70px rgba(15, 23, 42, 0.12);
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        /* LEFT */

        .auth-banner {
            position: relative;
            overflow: hidden;
            padding: 55px;
            color: white;
            background:
                linear-gradient(145deg, #0f172a, #1d4ed8);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .auth-banner::before {
            content: "";
            position: absolute;
            width: 350px;
            height: 350px;
            border-radius: 50%;
            background: rgba(255,255,255,0.07);
            top: -130px;
            right: -100px;
        }

        .auth-banner::after {
            content: "";
            position: absolute;
            width: 280px;
            height: 280px;
            border-radius: 50%;
            background: rgba(255,255,255,0.06);
            bottom: -120px;
            left: -100px;
        }

        .brand {
            position: relative;
            z-index: 2;
            font-size: 25px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .brand span {
            color: #93c5fd;
        }

        .banner-content {
            position: relative;
            z-index: 2;
        }

        .banner-content .tag {
            display: inline-block;
            padding: 8px 14px;
            border-radius: 50px;
            background: rgba(255,255,255,0.11);
            border: 1px solid rgba(255,255,255,0.14);
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 22px;
        }

        .banner-content h1 {
            font-size: 42px;
            line-height: 1.15;
            letter-spacing: -1.8px;
            margin-bottom: 18px;
        }

        .banner-content h1 span {
            color: #93c5fd;
        }

        .banner-content p {
            max-width: 430px;
            color: rgba(255,255,255,0.75);
            font-size: 15px;
            line-height: 1.8;
        }

        .benefits {
            position: relative;
            z-index: 2;
        }

        .benefit {
            display: flex;
            align-items: center;
            gap: 11px;
            margin-top: 12px;
            color: rgba(255,255,255,0.85);
            font-size: 13px;
        }

        .check {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: rgba(255,255,255,0.12);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
        }

        /* RIGHT */

        .auth-form-area {
            padding: 50px 55px;
            display: flex;
            align-items: center;
        }

        .form-container {
            width: 100%;
            max-width: 430px;
            margin: auto;
        }

        .form-header {
            margin-bottom: 28px;
        }

        .form-header h2 {
            font-size: 30px;
            color: #0f172a;
            letter-spacing: -1px;
            margin-bottom: 9px;
        }

        .form-header p {
            color: #64748b;
            font-size: 14px;
            line-height: 1.6;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .form-group {
            margin-bottom: 17px;
        }

        .form-group label {
            display: block;
            color: #334155;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 16px;
        }

        .form-control {
            width: 100%;
            height: 50px;
            border: 1px solid #e2e8f0;
            border-radius: 11px;
            background: #f8fafc;
            padding: 0 14px 0 43px;
            font-family: inherit;
            font-size: 13px;
            color: #0f172a;
            outline: none;
            transition: 0.25s ease;
        }

        .form-control:focus {
            border-color: #2563eb;
            background: white;
            box-shadow: 0 0 0 4px rgba(37,99,235,0.1);
        }

        .password-note {
            color: #94a3b8;
            font-size: 11px;
            margin-top: 7px;
        }

        .terms {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            color: #64748b;
            font-size: 12px;
            line-height: 1.5;
            margin: 8px 0 22px;
        }

        .terms input {
            margin-top: 2px;
            accent-color: #2563eb;
        }

        .terms a {
            color: #2563eb;
            text-decoration: none;
            font-weight: 600;
        }

        .btn-register {
            width: 100%;
            height: 52px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: white;
            font-family: inherit;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 10px 25px rgba(37,99,235,0.2);
            transition: 0.25s ease;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 30px rgba(37,99,235,0.28);
        }

        .login-text {
            text-align: center;
            margin-top: 24px;
            color: #64748b;
            font-size: 13px;
        }

        .login-text a {
            color: #2563eb;
            font-weight: 700;
            text-decoration: none;
        }

        .login-text a:hover {
            text-decoration: underline;
        }

        .error-message {
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #fecaca;
            border-radius: 10px;
            padding: 10px 13px;
            margin-bottom: 18px;
            font-size: 12px;
        }

        .error-list {
            margin: 0;
            padding-left: 17px;
        }

        @media (max-width: 850px) {

            .auth-wrapper {
                grid-template-columns: 1fr;
                max-width: 560px;
            }

            .auth-banner {
                min-height: 310px;
                padding: 35px;
            }

            .banner-content h1 {
                font-size: 32px;
            }

            .auth-form-area {
                padding: 40px 30px;
            }
        }

        @media (max-width: 500px) {

            body {
                padding: 15px;
            }

            .auth-wrapper {
                border-radius: 20px;
            }

            .auth-banner {
                padding: 28px;
            }

            .auth-form-area {
                padding: 30px 22px;
            }

            .form-row {
                grid-template-columns: 1fr;
                gap: 0;
            }
        }
    </style>
</head>

<body>

<div class="auth-wrapper">

    <div class="auth-banner">

        <div class="brand">
            Shop<span>Easy.</span>
        </div>

        <div class="banner-content">

            <span class="tag">JOIN SHOPEASY</span>

            <h1>
                Start your
                <span>shopping journey.</span>
            </h1>

            <p>
                Create your ShopEasy account and discover
                quality products, exciting offers and a
                simple online shopping experience.
            </p>

        </div>

        <div class="benefits">

            <div class="benefit">
                <span class="check">✓</span>
                Easy and secure account
            </div>

            <div class="benefit">
                <span class="check">✓</span>
                Save your favourite products
            </div>

            <div class="benefit">
                <span class="check">✓</span>
                Faster and easier checkout
            </div>

        </div>

    </div>


    <div class="auth-form-area">

        <div class="form-container">

            <div class="form-header">

                <h2>Create your account</h2>

                <p>
                    Fill in your details below to get started with ShopEasy.
                </p>

            </div>


            @if ($errors->any())
                <div class="error-message">

                    <ul class="error-list">

                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach

                    </ul>

                </div>
            @endif


            <form method="POST" action="{{ route('register') }}">

                @csrf


                <div class="form-row">

                    <div class="form-group">

                        <label for="name">
                            Full Name
                        </label>

                        <div class="input-wrapper">

                            <span class="input-icon">👤</span>

                            <input
                                type="text"
                                id="name"
                                name="name"
                                class="form-control"
                                value="{{ old('name') }}"
                                placeholder="Your name"
                                required
                                autofocus
                            >

                        </div>

                    </div>


                    <div class="form-group">

                        <label for="email">
                            Email Address
                        </label>

                        <div class="input-wrapper">

                            <span class="input-icon">✉</span>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                class="form-control"
                                value="{{ old('email') }}"
                                placeholder="Your email"
                                required
                            >

                        </div>

                    </div>

                </div>


                <div class="form-group">

                    <label for="password">
                        Password
                    </label>

                    <div class="input-wrapper">

                        <span class="input-icon">🔒</span>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control"
                            placeholder="Create a password"
                            required
                        >

                    </div>

                    <div class="password-note">
                        Use a strong password with at least 8 characters.
                    </div>

                </div>


                <div class="form-group">

                    <label for="password_confirmation">
                        Confirm Password
                    </label>

                    <div class="input-wrapper">

                        <span class="input-icon">✓</span>

                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            class="form-control"
                            placeholder="Confirm your password"
                            required
                        >

                    </div>

                </div>


                <label class="terms">

                    <input
                        type="checkbox"
                        required
                    >

                    <span>
                        I agree to the ShopEasy
                        <a href="#">Terms & Conditions</a>
                        and understand the account policies.
                    </span>

                </label>


                <button type="submit" class="btn-register">
                    Create Account →
                </button>

            </form>


            <div class="login-text">

                Already have an account?

                <a href="{{ route('login') }}">
                    Sign in
                </a>

            </div>

        </div>

    </div>

</div>

</body>
</html>