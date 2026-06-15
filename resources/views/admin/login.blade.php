@extends('layouts.app')

@section('title', 'Admin Login')

@section('content')

<!-- Admin Login Section -->
<section class="admin-login-section py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="card shadow-lg border-0 rounded-4">
                    <div class="card-header bg-primary text-white text-center rounded-top-4 py-4">
                        <h3 class="mb-0">
                            <i class="fas fa-lock me-2"></i>Admin Access
                        </h3>
                        <p class="mb-0 mt-2">Please enter your credentials to access the dashboard</p>
                    </div>
                    <div class="card-body p-5">
                        <!-- Display Success Message -->
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <!-- Display Error Message -->
                        @if(session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <form action="#" method="POST" id="adminLoginForm">
                            @csrf
                            
                            <!-- Email Field -->
                            <div class="mb-4">
                                <label for="email" class="form-label fw-semibold">
                                    <i class="fas fa-envelope me-2 text-primary"></i>Email Address
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0">
                                        <i class="fas fa-user text-primary"></i>
                                    </span>
                                    <input type="email" 
                                           class="form-control border-start-0" 
                                           id="email" 
                                           name="email" 
                                           placeholder="admin@example.com"
                                           required 
                                           autofocus>
                                </div>
                                <div class="invalid-feedback d-none" id="emailError"></div>
                            </div>

                            <!-- Password Field -->
                            <div class="mb-4">
                                <label for="password" class="form-label fw-semibold">
                                    <i class="fas fa-key me-2 text-primary"></i>Password
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0">
                                        <i class="fas fa-lock text-primary"></i>
                                    </span>
                                    <input type="password" 
                                           class="form-control border-start-0" 
                                           id="password" 
                                           name="password"
                                           placeholder="Enter your password"
                                           required>
                                    <button class="btn btn-outline-secondary border-start-0" type="button" id="togglePassword">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                <div class="invalid-feedback d-none" id="passwordError"></div>
                            </div>

                            <!-- Remember Me Checkbox -->
                            <div class="mb-4 form-check">
                                <input type="checkbox" class="form-check-input" id="remember" name="remember">
                                <label class="form-check-label" for="remember">
                                    <i class="fas fa-check-square me-1"></i>Remember Me
                                </label>
                            </div>

                            <!-- Submit Button -->
                            <div class="d-grid gap-2 mb-4">
                                <button type="submit" class="btn btn-primary btn-lg py-3" id="loginBtn">
                                    <i class="fas fa-sign-in-alt me-2"></i>Login to Dashboard
                                </button>
                            </div>

                            <!-- Additional Links -->
                            <div class="text-center">
                                <a href="#" class="text-decoration-none me-3" id="forgotPasswordLink">
                                    <i class="fas fa-question-circle me-1"></i>Forgot Password?
                                </a>
                                <a href="{{ url('/') }}" class="text-decoration-none">
                                    <i class="fas fa-home me-1"></i>Back to Home
                                </a>
                            </div>
                        </form>
                    </div>
                    <div class="card-footer bg-light text-center rounded-bottom-4 py-3">
                        <small class="text-muted">
                            <i class="fas fa-shield-alt me-1"></i>Secure Admin Access | Hotel Management System
                        </small>
                    </div>
                </div>

                <!-- Security Notice -->
                <div class="alert alert-info mt-4 text-center">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Demo Info:</strong> Any email and password will work! (min 6 characters for password)
                </div>
            </div>
        </div>
    </div>
</section>

@push('styles')
<style>
    .admin-login-section {
        min-height: calc(100vh - 400px);
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    }
    
    .card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(0,0,0,0.15) !important;
    }
    
    .card-header {
        border-bottom: none;
    }
    
    .form-control:focus {
        border-color: #dc3545;
        box-shadow: 0 0 0 0.2rem rgba(220,53,69,0.25);
    }
    
    .input-group-text {
        border-radius: 0.375rem 0 0 0.375rem;
    }
    
    .btn-primary {
        background-color: #dc3545;
        border-color: #dc3545;
        transition: all 0.3s ease;
    }
    
    .btn-primary:hover {
        background-color: #c82333;
        border-color: #bd2130;
        transform: translateY(-2px);
    }
    
    .form-check-input:checked {
        background-color: #dc3545;
        border-color: #dc3545;
    }
    
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .card {
        animation: fadeIn 0.6s ease-out;
    }
    
    .form-control.is-invalid {
        border-color: #dc3545;
    }
</style>
@endpush

@push('scripts')
<script>
    // Toggle password visibility
    document.getElementById('togglePassword').addEventListener('click', function() {
        const passwordInput = document.getElementById('password');
        const icon = this.querySelector('i');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            passwordInput.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    });
    
    // Remove alerts after 5 seconds
    setTimeout(function() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(function(alert) {
            const bsAlert = new bootstrap.Alert(alert);
            setTimeout(function() {
                bsAlert.close();
            }, 3000);
        });
    }, 5000);
    
    // Login form handler - frontend only
    document.getElementById('adminLoginForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const email = document.getElementById('email').value.trim();
        const password = document.getElementById('password').value;
        const emailInput = document.getElementById('email');
        const passwordInput = document.getElementById('password');
        const emailError = document.getElementById('emailError');
        const passwordError = document.getElementById('passwordError');
        const loginBtn = document.getElementById('loginBtn');
        
        // Reset validation
        emailInput.classList.remove('is-invalid');
        passwordInput.classList.remove('is-invalid');
        emailError.classList.add('d-none');
        passwordError.classList.add('d-none');
        
        let isValid = true;
        
        // Validate email
        if (!email) {
            emailInput.classList.add('is-invalid');
            emailError.textContent = 'Email address is required.';
            emailError.classList.remove('d-none');
            isValid = false;
        } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            emailInput.classList.add('is-invalid');
            emailError.textContent = 'Please enter a valid email address.';
            emailError.classList.remove('d-none');
            isValid = false;
        }
        
        // Validate password
        if (!password) {
            passwordInput.classList.add('is-invalid');
            passwordError.textContent = 'Password is required.';
            passwordError.classList.remove('d-none');
            isValid = false;
        } else if (password.length < 6) {
            passwordInput.classList.add('is-invalid');
            passwordError.textContent = 'Password must be at least 6 characters.';
            passwordError.classList.remove('d-none');
            isValid = false;
        }
        
        if (isValid) {
            // Show loading state
            loginBtn.disabled = true;
            loginBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Logging in...';
            
            // Store login info in localStorage for demo
            const rememberMe = document.getElementById('remember').checked;
            if (rememberMe) {
                localStorage.setItem('adminEmail', email);
                localStorage.setItem('adminLoggedIn', 'true');
            } else {
                sessionStorage.setItem('adminEmail', email);
                sessionStorage.setItem('adminLoggedIn', 'true');
            }
            
            // Redirect to dashboard after short delay
            setTimeout(function() {
                window.location.href = "{{ url('/admin/dashboard') }}";
            }, 1000);
        }
    });
    
    // Check if already logged in (demo frontend)
    function checkExistingLogin() {
        if (localStorage.getItem('adminLoggedIn') === 'true' || sessionStorage.getItem('adminLoggedIn') === 'true') {
            window.location.href = "{{ url('/admin/dashboard') }}";
        }
    }
    
    // Load saved email if "Remember Me" was checked
    function loadSavedEmail() {
        const savedEmail = localStorage.getItem('adminEmail');
        if (savedEmail) {
            document.getElementById('email').value = savedEmail;
            document.getElementById('remember').checked = true;
        }
    }
    
    // Forgot password handler
    document.getElementById('forgotPasswordLink').addEventListener('click', function(e) {
        e.preventDefault();
        alert('This is a demo version. Any email and password (min 6 characters) will work!\n\nExample:\nEmail: anything@example.com\nPassword: anypassword123');
    });
    
    // Check existing login and load saved email
    checkExistingLogin();
    loadSavedEmail();
</script>
@endpush
@endsection