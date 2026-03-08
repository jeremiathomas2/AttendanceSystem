<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Time Attendance System</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        
        .float-animation {
            animation: float 6s ease-in-out infinite;
        }
        
        .gradient-bg {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 50%, #cbd5e1 100%);
        }
        
        .glass-effect {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }
        
        .input-focus {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            background-color: #ffffff !important;
            border: 2px solid #e5e7eb !important;
            color: #1f2937 !important;
            font-weight: 500 !important;
        }
        
        .input-focus:focus {
            border-color: #4f46e5 !important;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1) !important;
            background-color: #ffffff !important;
            color: #1f2937 !important;
            outline: none !important;
        }
        
        .btn-gradient {
            background: linear-gradient(135deg, #4f46e5, #6366f1);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: none;
            font-weight: 600;
            box-shadow: 0 10px 25px -5px rgba(79, 70, 229, 0.3);
        }
        
        .btn-gradient:hover {
            background: linear-gradient(135deg, #4338ca, #4f46e5);
            transform: translateY(-2px);
            box-shadow: 0 20px 35px -5px rgba(79, 70, 229, 0.4);
        }
        
        .fingerprint-icon {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
        
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
        
        /* Enhanced Text Colors */
        .text-primary-custom {
            color: #4f46e5 !important;
        }
        
        .text-secondary-custom {
            color: #6b7280 !important;
        }
        
        .text-muted-custom {
            color: #9ca3af !important;
        }
        
        /* Enhanced Form Labels */
        .form-label-custom {
            color: #374151 !important;
            font-weight: 600 !important;
            margin-bottom: 0.5rem !important;
        }
        
        /* Enhanced Background Elements */
        .bg-element {
            background: rgba(79, 70, 229, 0.1);
            border-radius: 50%;
        }
        
        /* Enhanced Error States */
        .border-error {
            border-color: #ef4444 !important;
            box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1) !important;
        }
        
        /* Enhanced Success States */
        .border-success {
            border-color: #10b981 !important;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1) !important;
        }
    </style>
</head>
<body class="gradient-bg min-h-screen flex items-center justify-center p-4">
    <!-- Background Elements -->
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute -top-10 -left-10 w-40 h-40 bg-element opacity-30 float-animation"></div>
        <div class="absolute -bottom-10 -right-10 w-60 h-60 bg-element opacity-25 float-animation" style="animation-delay: 2s;"></div>
        <div class="absolute top-1/2 left-1/4 w-32 h-32 bg-element opacity-20 float-animation" style="animation-delay: 4s;"></div>
        <div class="absolute top-1/4 right-1/4 w-24 h-24 bg-element opacity-15 float-animation" style="animation-delay: 1s;"></div>
    </div>

    <!-- Login Container -->
    <div class="relative z-10 w-full max-w-md">
        <!-- Logo Section -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-white rounded-full shadow-lg mb-4">
                <i class="fas fa-fingerprint text-3xl text-primary-custom fingerprint-icon"></i>
            </div>
            <h1 class="text-3xl font-bold text-secondary-custom mb-2">Time Attendance</h1>
            <p class="text-muted-custom text-sm">Admin Portal</p>
        </div>

        <!-- Login Form -->
        <div class="glass-effect rounded-2xl shadow-2xl p-8">
            <!-- Welcome Message -->
            <div class="text-center mb-6">
                <h2 class="text-2xl font-bold text-secondary-custom mb-2">Welcome Back</h2>
                <p class="text-secondary-custom text-sm">Sign in to access your attendance dashboard</p>
            </div>

            <!-- Login Form -->
            <form id="loginForm" method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf
                <!-- Email Field -->
                <div>
                    <label for="email" class="block text-sm font-medium form-label-custom">
                        <i class="fas fa-envelope mr-2 text-primary-custom"></i>Email Address
                    </label>
                    <div class="relative">
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            value="admin"
                            required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg input-focus outline-none pl-12 @error('email') border-red-500 @enderror"
                            placeholder="admin@attendance.com"
                        >
                        <i class="fas fa-envelope absolute left-4 top-1/2 transform -translate-y-1/2 text-muted-custom"></i>
                    @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    </div>
                </div>

                <!-- Password Field -->
                <div>
                    <label for="password" class="block text-sm font-medium form-label-custom">
                        <i class="fas fa-lock mr-2 text-primary-custom"></i>Password
                    </label>
                    <div class="relative">
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            value="Sudosu"
                            required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg input-focus outline-none pl-12 pr-12 @error('password') border-red-500 @enderror"
                            placeholder="Enter your password"
                        >
                        <i class="fas fa-lock absolute left-4 top-1/2 transform -translate-y-1/2 text-muted-custom"></i>
                        <button 
                            type="button" 
                            id="togglePassword"
                            class="absolute right-4 top-1/2 transform -translate-y-1/2 text-muted-custom hover:text-primary-custom transition-colors"
                        >
                            <i class="fas fa-eye" id="eyeIcon"></i>
                        </button>
                    </div>
                    @error('password')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Remember Me & Forgot Password -->
                <div class="flex items-center justify-between">
                    <label class="flex items-center">
                        <input type="checkbox" name="remember" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500 mr-2">
                        <span class="text-sm text-secondary-custom">Remember me</span>
                    </label>
                    <a href="#" class="text-sm text-primary-custom hover:text-primary-custom transition-colors">
                        Forgot password?
                    </a>
                </div>

                <!-- Submit Button -->
                <button 
                    type="submit" 
                    id="loginBtn"
                    class="w-full btn-gradient text-white font-semibold py-3 px-4 rounded-lg flex items-center justify-center space-x-2"
                >
                    <i class="fas fa-sign-in-alt"></i>
                    <span>Sign In</span>
                </button>
            </form>

            <!-- Loading Spinner -->
            <div id="loadingSpinner" class="hidden text-center mt-4">
                <div class="inline-flex items-center space-x-2">
                    <div class="animate-spin rounded-full h-5 w-5 border-b-2 border-white"></div>
                    <span class="text-white text-sm">Authenticating...</span>
                </div>
            </div>

            <!-- Error Message -->
            <div id="errorMessage" class="hidden mt-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                <div class="flex items-center">
                    <i class="fas fa-exclamation-triangle text-red-500 mr-3"></i>
                    <div>
                        <h4 class="text-red-800 font-medium">Login Failed</h4>
                        <p class="text-red-600 text-sm mt-1" id="errorText"></p>
                    </div>
                </div>
            </div>

            <!-- Success Message -->
            <div id="successMessage" class="hidden mt-4 p-4 bg-green-50 border border-green-200 rounded-lg">
                <div class="flex items-center">
                    <i class="fas fa-check-circle text-green-500 mr-3"></i>
                    <div>
                        <h4 class="text-green-800 font-medium">Login Successful</h4>
                        <p class="text-green-600 text-sm mt-1">Redirecting to dashboard...</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="text-center mt-8">
            <p class="text-secondary-custom text-sm">
                <i class="fas fa-shield-alt mr-2"></i>
                Secure Login - 256-bit Encryption
            </p>
            <p class="text-muted-custom text-xs mt-2">
                © 2024 Time Attendance System. All rights reserved.
            </p>
        </div>
    </div>

    <script>
        // Toggle password visibility
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');

        togglePassword.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            if (type === 'text') {
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            } else {
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            }
        });

        // Handle form submission
        const loginForm = document.getElementById('loginForm');
        const loginBtn = document.getElementById('loginBtn');
        const loadingSpinner = document.getElementById('loadingSpinner');
        const errorMessage = document.getElementById('errorMessage');
        const successMessage = document.getElementById('successMessage');
        const errorText = document.getElementById('errorText');

        loginForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Hide messages
            errorMessage.classList.add('hidden');
            successMessage.classList.add('hidden');
            
            // Show loading
            loginBtn.disabled = true;
            loginBtn.classList.add('opacity-50', 'cursor-not-allowed');
            loadingSpinner.classList.remove('hidden');
            
            // Submit form normally (let Laravel handle it)
            loginForm.submit();
        });

        // Auto-focus on email field
        document.getElementById('email').focus();
        
        // Add enter key support for password field
        passwordInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                loginForm.dispatchEvent(new Event('submit'));
            }
        });

        // Add some interactive effects
        document.addEventListener('DOMContentLoaded', function() {
            // Add ripple effect to button
            loginBtn.addEventListener('click', function(e) {
                const ripple = document.createElement('span');
                const rect = this.getBoundingClientRect();
                const size = Math.max(rect.width, rect.height);
                const x = e.clientX - rect.left - size / 2;
                const y = e.clientY - rect.top - size / 2;
                
                ripple.style.width = ripple.style.height = size + 'px';
                ripple.style.left = x + 'px';
                ripple.style.top = y + 'px';
                ripple.classList.add('ripple');
                
                this.appendChild(ripple);
                
                setTimeout(() => {
                    ripple.remove();
                }, 600);
            });
        });
    </script>

    <style>
        .ripple {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.5);
            transform: scale(0);
            animation: ripple-animation 0.6s ease-out;
        }
        
        @keyframes ripple-animation {
            to {
                transform: scale(4);
                opacity: 0;
            }
        }
    </style>
</body>
</html>
