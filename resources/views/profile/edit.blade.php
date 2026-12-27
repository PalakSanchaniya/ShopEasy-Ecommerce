
@extends('layouts.app')

@section('title', 'My Account - ShopEasy')

@section('content')
<style>
    .profile-page {
        max-width: 1050px;
        margin: 0 auto;
        padding: 45px 20px 60px;
        color: #1e293b;
    }

    .profile-heading {
        margin-bottom: 28px;
    }

    .profile-heading h2 {
        font-size: 30px;
        font-weight: 800;
        margin-bottom: 8px;
        color: #172554;
    }

    .profile-heading p {
        color: #64748b;
        margin: 0;
        font-size: 15px;
    }

    .profile-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        padding: 30px;
        margin-bottom: 22px;
        box-shadow: 0 8px 28px rgba(15, 23, 42, 0.06);
    }

    .profile-card h3 {
        font-size: 19px;
        font-weight: 750;
        margin: 0 0 8px;
        color: #172554;
    }

    .profile-description {
        font-size: 14px;
        color: #64748b;
        margin-bottom: 25px;
    }

    .profile-field {
        margin-bottom: 22px;
    }

    .profile-field label {
        display: block;
        font-weight: 650;
        font-size: 14px;
        margin-bottom: 9px;
        color: #334155;
    }

    .profile-input {
        display: block;
        width: 100%;
        box-sizing: border-box;
        min-height: 48px;
        padding: 12px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        background: #fff;
        color: #0f172a;
        font: inherit;
        font-size: 15px;
        outline: none;
        transition: border-color .2s, box-shadow .2s;
    }

    .profile-input:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .12);
    }

    .profile-divider {
        border: 0;
        border-top: 1px solid #e2e8f0;
        margin: 28px 0;
    }

    .profile-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 26px;
    }

    .profile-btn {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        padding: 12px 20px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        border: 1px solid transparent;
        transition: transform .2s, background .2s;
    }

    .profile-btn-primary {
        background: #2563eb;
        color: #fff;
    }

    .profile-btn-primary:hover {
        background: #1d4ed8;
        color: #fff;
    }

    .profile-btn-secondary {
        background: #fff;
        color: #334155;
        border-color: #cbd5e1;
    }

    .profile-btn-secondary:hover {
        background: #f8fafc;
    }

    .profile-btn-danger {
        background: #fff;
        color: #dc2626;
        border-color: #fecaca;
    }

    .profile-btn-danger:hover {
        background: #fef2f2;
    }

    .profile-alert {
        padding: 14px 17px;
        border-radius: 10px;
        margin-bottom: 20px;
        font-size: 14px;
    }

    .profile-alert-success {
        background: #f0fdf4;
        color: #166534;
        border: 1px solid #bbf7d0;
    }

    .profile-alert-error {
        background: #fef2f2;
        color: #991b1b;
        border: 1px solid #fecaca;
    }

    .profile-alert ul {
        margin: 0;
        padding-left: 20px;
    }

    .profile-logout {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 18px;
    }

    .profile-logout p {
        color: #64748b;
        font-size: 14px;
        margin: 7px 0 0;
    }

    @media (max-width: 600px) {
        .profile-page {
            padding: 28px 15px 40px;
        }

        .profile-card {
            padding: 22px 18px;
        }

        .profile-heading h2 {
            font-size: 26px;
        }

        .profile-actions .profile-btn {
            width: 100%;
            box-sizing: border-box;
        }
    }
</style>

<div class="profile-page">

    <div class="profile-heading">
        <h2>My Account</h2>
        <p>Manage your ShopEasy account details and security settings.</p>
    </div>

    @if(session('success'))
        <div class="profile-alert profile-alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="profile-alert profile-alert-error">
            <strong>Please fix the following:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Personal information and password --}}
    <div class="profile-card">
        <h3>Personal Information</h3>
        <p class="profile-description">
            Keep your name and email address up to date.
        </p>

        <form action="{{ route('profile.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="profile-field">
                <label for="name">Full Name</label>
                <input
                    class="profile-input"
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', auth()->user()->name) }}"
                    maxlength="255"
                    autocomplete="name"
                    required
                >
            </div>

            <div class="profile-field">
                <label for="email">Email Address</label>
                <input
                    class="profile-input"
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email', auth()->user()->email) }}"
                    maxlength="255"
                    autocomplete="email"
                    required
                >
            </div>

            <hr class="profile-divider">

            <h3>Change Password</h3>
            <p class="profile-description">
                Leave both password fields blank if you want to keep your current password.
            </p>

            <div class="profile-field">
                <label for="password">New Password</label>
                <input
                    class="profile-input"
                    type="password"
                    id="password"
                    name="password"
                    minlength="8"
                    autocomplete="new-password"
                >
                <small style="display:block;color:#64748b;margin-top:7px;">
                    Use at least 8 characters.
                </small>
            </div>

            <div class="profile-field">
                <label for="password_confirmation">Confirm New Password</label>
                <input
                    class="profile-input"
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    minlength="8"
                    autocomplete="new-password"
                >
            </div>

            <div class="profile-actions">
                <button type="submit" class="profile-btn profile-btn-primary">
                    Save Changes
                </button>

                <a href="{{ route('home') }}"
                   class="profile-btn profile-btn-secondary">
                    Back to Home
                </a>
            </div>
        </form>
    </div>

    {{-- Logout is outside the profile update form --}}
    <div class="profile-card">
        <div class="profile-logout">
            <div>
                <h3>Logout</h3>
                <p>Sign out of your ShopEasy account on this device.</p>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="profile-btn profile-btn-danger">
                    Logout
                </button>
            </form>
        </div>
    </div>

</div>
@endsection
