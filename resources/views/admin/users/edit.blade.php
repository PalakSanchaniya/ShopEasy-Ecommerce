<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Customer - ShopEasy</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
            color: #222;
            font-family: Arial, sans-serif;
        }

        .page-wrapper {
            padding: 35px 0 55px;
        }

        .page-heading {
            font-size: 29px;
            font-weight: 800;
        }

        .subtitle {
            color: #777;
            font-size: 14px;
        }

        .form-card {
            background: #fff;
            border: 1px solid #e8e8e8;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0, 0, 0, .05);
        }

        .form-card-header {
            padding: 22px;
            background: #fffdf6;
            border-bottom: 1px solid #eee7d2;
        }

        .form-card-body {
            padding: 25px;
        }

        .section-title {
            font-size: 16px;
            font-weight: 800;
            margin-bottom: 20px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 7px;
        }

        .form-control {
            padding: 11px 13px;
            border-radius: 8px;
            border: 1px solid #ddd;
            font-size: 14px;
        }

        .form-control:focus {
            border-color: #d4af37;
            box-shadow: 0 0 0 3px rgba(212, 175, 55, .14);
        }

        .btn-save {
            padding: 11px 20px;
            border: 1px solid #202124;
            border-radius: 8px;
            background: #202124;
            color: white;
            font-weight: 700;
        }

        .btn-save:hover {
            background: #d4af37;
            border-color: #d4af37;
            color: #111;
        }

        .btn-cancel {
            display: inline-block;
            padding: 11px 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
            color: #333;
            text-decoration: none;
            font-weight: 700;
            background: white;
        }

        .btn-cancel:hover {
            background: #f2f2f2;
        }

        .required-note {
            color: #777;
            font-size: 12px;
        }

        @media (max-width: 767px) {
            .page-heading {
                font-size: 24px;
            }

            .form-card-body {
                padding: 18px;
            }
        }
    </style>
</head>

<body>
<div class="container page-wrapper">

    <div class="mb-4">
        <div class="small fw-bold text-uppercase mb-2"
             style="color:#a17a08;letter-spacing:1.3px;">
            ShopEasy Admin
        </div>

        <h1 class="page-heading mb-2">Edit Customer</h1>

        <p class="subtitle mb-0">
            Update the customer's contact and address information.
        </p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please correct the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="form-card">

        <div class="form-card-header">
            <h5 class="fw-bold mb-1">{{ $user->name }}</h5>
            <div class="text-muted small">Customer ID: #{{ $user->id }}</div>
        </div>

        <div class="form-card-body">

            <form action="{{ route('admin.users.update', $user) }}"
                  method="POST">
                @csrf
                @method('PUT')

                <h6 class="section-title">Basic Information</h6>

                <div class="row g-3 mb-4">

                    <div class="col-12 col-md-6">
                        <label for="name" class="form-label">
                            Full Name <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               id="name"
                               name="name"
                               class="form-control"
                               value="{{ old('name', $user->name) }}"
                               maxlength="255"
                               required>
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="email" class="form-label">
                            Email Address <span class="text-danger">*</span>
                        </label>

                        <input type="email"
                               id="email"
                               name="email"
                               class="form-control"
                               value="{{ old('email', $user->email) }}"
                               maxlength="255"
                               required>
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="customer_phone" class="form-label">
                            Phone Number
                        </label>

                        <input type="text"
                               id="customer_phone"
                               name="customer_phone"
                               class="form-control"
                               value="{{ old('customer_phone', $user->customer_phone) }}"
                               maxlength="20">
                    </div>

                </div>

                <h6 class="section-title">Address Information</h6>

                <div class="row g-3">

                    <div class="col-12">
                        <label for="address_line" class="form-label">
                            Address
                        </label>

                        <input type="text"
                               id="address_line"
                               name="address_line"
                               class="form-control"
                               value="{{ old('address_line', $user->address_line) }}"
                               maxlength="255">
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="city" class="form-label">City</label>

                        <input type="text"
                               id="city"
                               name="city"
                               class="form-control"
                               value="{{ old('city', $user->city) }}"
                               maxlength="100">
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="state" class="form-label">State</label>

                        <input type="text"
                               id="state"
                               name="state"
                               class="form-control"
                               value="{{ old('state', $user->state) }}"
                               maxlength="100">
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="postal_code" class="form-label">
                            Postal Code
                        </label>

                        <input type="text"
                               id="postal_code"
                               name="postal_code"
                               class="form-control"
                               value="{{ old('postal_code', $user->postal_code) }}"
                               maxlength="20">
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="country" class="form-label">Country</label>

                        <input type="text"
                               id="country"
                               name="country"
                               class="form-control"
                               value="{{ old('country', $user->country) }}"
                               maxlength="100">
                    </div>

                </div>

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mt-4 pt-3 border-top">

                    <span class="required-note">
                        * Required fields
                    </span>

                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('admin.users.show', $user) }}"
                           class="btn-cancel">
                            Cancel
                        </a>

                        <button type="submit" class="btn-save">
                            Save Changes
                        </button>
                    </div>

                </div>

            </form>

        </div>
    </div>

</div>
</body>
</html>
