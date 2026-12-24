<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Authentication | Root & Harvest</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="{{ asset('frontend/css/bootstrap.min.css') }}">


    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('backend/plugins/fontawesome-free/css/all.min.css') }}">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('backend/dist/css/custom.css') }}">
</head>

<body class="admin-auth-page">

    <div class="auth-wrapper">

        <div class="auth-card">

            <!-- Branding -->
            <div class="auth-brand text-center">

                <div class="auth-icon">
                    <i class="fas fa-leaf"></i>
                </div>

                <h3>Root & Harvest</h3>

                <p>Administrator Portal</p>

            </div>



            <ul class="nav nav-pills nav-fill auth-tabs mb-4" role="tablist">

                <li class="nav-item">
                    <button class="nav-link active" data-toggle="pill" data-target="#login" type="button">

                        Login

                    </button>
                </li>

            </ul>



            <div class="tab-content">

                <!-- LOGIN -->
                <div class="tab-pane fade show active" id="login">
                    
                    <h5 class="auth-heading">Welcome Back!</h5>
                    
                    <p class="auth-subheading">
                        Login to access your admin dashboard.
                    </p>

                    @if(session('auth_required'))
                        <div class="alert alert-warning">
                            {{ session('auth_required') }}
                        </div>
                    @endif

                    @if($errors->has('login_error'))
                        <div class="alert alert-danger">
                            {{ $errors->first('login_error') }}
                        </div>
                    @endif

                    <form action="{{ route('admin.login') }}" method="POST">

                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Admin ID*</label>

                            <input type="text" name="admin_id" class="form-control" placeholder="Enter your Admin ID"
                                value="{{ old('admin_id') }}" required>
                            @error('admin_id')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Password*</label>

                            <input type="password" name="password" class="form-control"
                                placeholder="Enter your password" required>
                            @error('password')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <button type="submit" class="btn auth-submit-btn w-100">

                            Login to Dashboard
                            <i class="fas fa-arrow-right ms-2"></i>

                        </button>

                    </form>

                </div>


                <!-- REGISTER -->
                <div class="tab-pane fade" id="register">

                    <h5 class="auth-heading">Create Account</h5>

                    <p class="auth-subheading">
                        Register a new administrator account.
                    </p>

                    @if($errors->any() && !$errors->has('login_error'))
                        <div class="alert alert-danger">
                            Please check the registration details.
                        </div>
                    @endif

                    <form action="{{ route('admin.register') }}" method="POST">

                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Full Name</label>

                            <input type="text" name="name" class="form-control" placeholder="Enter your name"
                                value="{{ old('name') }}" required>
                            @error('name')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Admin ID</label>

                            <input type="text" name="admin_id" class="form-control" placeholder="Create Admin ID"
                                value="{{ old('admin_id') }}" required>
                            @error('admin_id')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>

                            <input type="password" name="password" class="form-control" placeholder="Create password"
                                required>
                            @error('password')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label">
                                Confirm Password
                            </label>

                            <input type="password" name="password_confirmation" class="form-control"
                                placeholder="Confirm password" required>
                            @error('admin_id')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <button type="submit" class="btn auth-submit-btn w-100">

                            Create Account
                            <i class="fas fa-user-plus ms-2"></i>

                        </button>

                    </form>

                </div>

            </div>


            <!-- Footer -->
            <div class="auth-footer">
                <i class="fas fa-shield-alt me-1"></i>
                Root & Harvest Admin Portal
            </div>

        </div>

    </div>


    <!-- Bootstrap JS -->

    <script src="{{ asset('backend/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            @if(
                    $errors->has('name') ||
                    $errors->has('admin_id') ||
                    $errors->has('password')
                )

                const registerTab = document.querySelector(
                    '[data-bs-target="#register"]'
                );

                bootstrap.Tab.getOrCreateInstance(registerTab).show();

            @endif

        });
    </script>

</body>

</html>