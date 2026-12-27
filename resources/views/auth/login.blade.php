<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - ShopEasy</title>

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
                radial-gradient(circle at 10% 20%, rgba(37, 99, 235, 0.15), transparent 30%),
                radial-gradient(circle at 90% 80%, rgba(99, 102, 241, 0.14), transparent 30%),
                #f8fafc;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 20px;
        }

        .auth-wrapper {
            width: 100%;
            max-width: 1050px;
            min-height: 650px;
            background: rgba(255, 255, 255, 0.92);
            border: 1px solid rgba(226, 232, 240, 0.9);
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 25px 70px rgba(15, 23, 42, 0.12);
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        /* LEFT SIDE */

        .auth-banner {
            position: relative;
            overflow: hidden;
            padding: 55px;
            color: white;
            background:
                linear-gradient(145deg, rgba(15, 23, 42, 0.96), rgba(37, 99, 235, 0.92));
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .auth-banner::before {
            content: "";
            position: absolute;
            width: 330px;
            height: 330px;
            border-radius: 50%;
            background: rgba(255,255,255,0.08);
            top: -100px;
            right: -100px;
        }

        .auth-banner::after {
            content: "";
            position: absolute;
            width: 250px;
            height: 250px;
            border-radius: 50%;
            background: rgba(255,255,255,0.06);
            bottom: -100px;
            left: -80px;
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
            background: rgba(255,255,255,0.12);
            border: 1px solid rgba(255,255,255,0.15);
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

        .features {
            position: relative;
            z-index: 2;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .feature {
            padding: 10px 13px;
            border-radius: 10px;
            background: rgba(255,255,255,0.09);
            border: 1px solid rgba(255,255,255,0.1);
            font-size: 12px;
            color: rgba(255,255,255,0.85);
        }

        /* RIGHT SIDE */

        .auth-form-area {
            padding: 55px;
            display: flex;
            align-items: center;
        }

        .form-container {
            width: 100%;
            max-width: 420px;
            margin: auto;
        }

        .form-header {
            margin-bottom: 35px;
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

        .form-group {
            margin-bottom: 21px;
        }

        .form-group label {
            display: block;
            color: #334155;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 17px;
        }

        .form-control {
            width: 100%;
            height: 52px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            background: #f8fafc;
            padding: 0 15px 0 45px;
            font-family: inherit;
            font-size: 14px;
            color: #0f172a;
            outline: none;
            transition: 0.25s ease;
        }

        .form-control:focus {
            border-color: #2563eb;
            background: white;
            box-shadow: 0 0 0 4px rgba(37,99,235,0.1);
        }

        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 5px 0 25px;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #64748b;
            font-size: 13px;
        }

        .remember input {
            accent-color: #2563eb;
        }

        .forgot {
            color: #2563eb;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }

        .forgot:hover {
            text-decoration: underline;
        }

        .btn-login {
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

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 30px rgba(37,99,235,0.28);
        }

        .register-text {
            text-align: center;
            margin-top: 28px;
            color: #64748b;
            font-size: 13px;
        }

        .register-text a {
            color: #2563eb;
            font-weight: 700;
            text-decoration: none;
        }

        .register-text a:hover {
            text-decoration: underline;
        }

        .error-message {
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #fecaca;
            border-radius: 10px;
            padding: 11px 13px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        @media (max-width: 850px) {
            .auth-wrapper {
                grid-template-columns: 1fr;
                max-width: 560px;
            }

            .auth-banner {
                min-height: 300px;
                padding: 35px;
            }

            .banner-content h1 {
                font-size: 32px;
            }

            .auth-form-area {
                padding: 40px 30px;
            }
        }

        @media (max-width: 480px) {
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
                padding: 32px 22px;
            }

            .form-options {
                gap: 10px;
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

            <span class="tag">WELCOME BACK</span>

            <h1>
                Your shopping,
                <span>made easy.</span>
            </h1>

            <p>
                Sign in to your ShopEasy account and continue
                exploring quality products, amazing deals and
                a smooth shopping experience.
            </p>

        </div>

        <div class="features">
            <div class="feature">✓ Secure Shopping</div>
            <div class="feature">✓ Best Deals</div>
            <div class="feature">✓ Easy Checkout</div>
        </div>

    </div>


    <div class="auth-form-area">

        <div class="form-container">

            <div class="form-header">
                <h2>Welcome back 👋</h2>
                <p>Enter your details to access your ShopEasy account.</p>
            </div>

            @if ($errors->any())
                <div class="error-message">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="form-group">
                    <label for="email">Email Address</label>

                    <div class="input-wrapper">
                        <span class="input-icon">✉</span>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="form-control"
                            value="{{ old('email') }}"
                            placeholder="Enter your email address"
                            required
                            autofocus
                        >
                    </div>
                </div>


                <div class="form-group">
                    <label for="password">Password</label>

                    <div class="input-wrapper">
                        <span class="input-icon">🔒</span>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control"
                            placeholder="Enter your password"
                            required
                        >
                    </div>
                </div>


                <div class="form-options">

                    <label class="remember">
                        <input type="checkbox" name="remember">
                        Remember me
                    </label>

                    <a href="#" class="forgot">
                        Forgot password?
                    </a>

                </div>


                <button type="submit" class="btn-login">
                    Sign In →
                </button>

            </form>


            <div class="register-text">
                Don't have an account?
                <a href="{{ route('register') }}">Create an account</a>
            </div>

        </div>

    </div>

</div>

</body>
</html>