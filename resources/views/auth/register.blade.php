<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>RoomIQ - Create Account</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('images/favicon.ico') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/apple-touch-icon.png') }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: url('https://images.unsplash.com/photo-1564501049412-61c2a3083791?q=80&w=1032&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .register-wrapper {
            display: flex;
            max-width: 1000px;
            width: 100%;
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
            overflow: hidden;
            max-height: 600px;
        }

        .image-section {
            flex: 1;
            background: 
                linear-gradient(rgba(44, 62, 80, 0.9), rgba(52, 152, 219, 0.85)),
                url('https://images.unsplash.com/photo-1582719508461-905c673771fd?q=80&w=1025&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 30px 25px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow-y: auto;
        }

        .register-section {
            flex: 1;
            padding: 30px 25px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            overflow-y: auto;
        }

        .hotel-logo {
            text-align: center;
            margin-bottom: 20px;
        }

        .hotel-logo h1 {
            color: #2c3e50;
            font-size: 24px;
            margin: 0;
            font-weight: 700;
        }

        .hotel-logo p {
            color: #7f8c8d;
            font-size: 14px;
            margin: 6px 0 0 0;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #2c3e50;
            font-weight: 500;
            font-size: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        input[type="text"], input[type="email"], input[type="password"] {
            width: 100%;
            padding: 12px 15px;
            border-radius: 10px;
            border: 1px solid #ddd;
            outline: none;
            font-size: 14px;
            transition: all 0.3s;
            box-sizing: border-box;
        }

        input[type="text"]:focus, input[type="email"]:focus, input[type="password"]:focus {
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }

        .error-message {
            color: #e74c3c;
            font-size: 12px;
            margin-top: 4px;
            display: none;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #3498db;
            color: #fff;
            font-size: 15px;
            font-weight: 600;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 8px;
        }

        button:hover {
            background: #2980b9;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(52, 152, 219, 0.3);
        }

        button:disabled {
            background: #bdc3c7;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        p {
            text-align: center;
            margin-top: 15px;
            color: #7f8c8d;
            font-size: 13px;
        }

        a {
            color: #3498db;
            text-decoration: none;
            font-weight: 500;
        }

        a:hover {
            text-decoration: underline;
        }

        .alert-success {
            color: #27ae60;
            text-align: center;
            margin-bottom: 15px;
            padding: 10px;
            background: #d5f4e6;
            border-radius: 8px;
            border-left: 4px solid #27ae60;
            font-size: 13px;
        }

        .alert-error {
            color: #e74c3c;
            text-align: center;
            margin-bottom: 15px;
            padding: 10px;
            background: #fadbd8;
            border-radius: 8px;
            border-left: 4px solid #e74c3c;
            font-size: 13px;
        }

        .features {
            text-align: center;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid #ecf0f1;
        }

        .features small {
            color: #95a5a6;
            font-size: 11px;
            line-height: 1.4;
        }

        .image-content h3 {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 12px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
        }

        .image-content p {
            font-size: 14px;
            line-height: 1.4;
            margin-bottom: 15px;
            text-shadow: 0 1px 2px rgba(0,0,0,0.2);
            text-align: left;
            color: rgba(255,255,255,0.95);
        }

        .features-list {
            list-style: none;
            padding: 0;
            margin: 15px 0;
        }

        .features-list li {
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            font-weight: 500;
            text-shadow: 0 1px 2px rgba(0,0,0,0.2);
            font-size: 13px;
            line-height: 1.3;
        }

        .features-list li i {
            margin-right: 10px;
            color: #f39c12;
            font-size: 14px;
            width: 16px;
            text-align: center;
            flex-shrink: 0;
        }

        .contact-info {
            margin-top: 20px;
            padding: 15px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 10px;
            backdrop-filter: blur(5px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .contact-info h5 {
            color: #fff;
            margin-bottom: 12px;
            font-weight: 700;
            font-size: 14px;
            text-align: center;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .contact-item {
            display: flex;
            align-items: center;
            margin-bottom: 8px;
            color: #fff;
            font-size: 13px;
            font-weight: 500;
        }

        .contact-item i {
            margin-right: 8px;
            color: #f39c12;
            width: 14px;
            text-align: center;
            font-size: 13px;
            flex-shrink: 0;
        }

        /* Mobile Responsive Styles */
        @media (max-width: 768px) {
            .register-wrapper {
                flex-direction: column;
                max-width: 100%;
                max-height: none;
                border-radius: 15px;
            }

            .image-section {
                padding: 25px 20px;
                order: 2;
            }

            .register-section {
                padding: 25px 20px;
                order: 1;
            }

            .image-content h3 {
                font-size: 20px;
                text-align: center;
            }

            .image-content p {
                text-align: center;
                font-size: 13px;
            }

            .features-list {
                margin: 12px 0;
            }

            .features-list li {
                font-size: 12px;
                margin-bottom: 6px;
            }

            .contact-info {
                margin-top: 15px;
                padding: 12px;
            }

            .hotel-logo h1 {
                font-size: 20px;
            }

            h2 {
                font-size: 18px;
            }

            input[type="text"], input[type="email"], input[type="password"] {
                padding: 10px 12px;
                font-size: 13px;
            }

            button {
                padding: 11px;
                font-size: 14px;
            }
        }

        @media (max-width: 480px) {
            .image-section, .register-section {
                padding: 20px 15px;
            }

            .image-content h3 {
                font-size: 18px;
            }

            .hotel-logo h1 {
                font-size: 18px;
            }

            h2 {
                font-size: 16px;
            }

            .contact-info {
                padding: 10px;
            }

            .contact-item {
                font-size: 12px;
            }
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<div class="register-wrapper">
    <!-- Left Side - Image and Hotel Info -->
    <div class="image-section">
        <div class="image-content">
            <h3>Join RoomIQ Today</h3>
            <p>Become part of the future of hotel management. RoomIQ provides everything you need to manage your hotel efficiently while delivering exceptional guest experiences.</p>
            
            <ul class="features-list">
                <li><i class="fas fa-rocket"></i> Quick Setup & Easy Onboarding</li>
                <li><i class="fas fa-shield-alt"></i> Secure & Reliable Platform</li>
                <li><i class="fas fa-mobile-alt"></i> Mobile-Friendly Interface</li>
                <li><i class="fas fa-headset"></i> 24/7 Customer Support</li>
                <li><i class="fas fa-sync"></i> Regular Updates & Improvements</li>
                <li><i class="fas fa-chart-bar"></i> Comprehensive Training Materials</li>
            </ul>
        </div>
        
        <div class="contact-info">
            <h5>Contact Support</h5>
            <div class="contact-item">
                <i class="fas fa-envelope"></i>
                <span>info@apkwebtech.com</span>
            </div>
            <div class="contact-item">
                <i class="fas fa-phone"></i>
                <span>+91 9555019146</span>
            </div>
            <div class="contact-item">
                <i class="fas fa-map-marker-alt"></i>
                <span>310, ABC Complex Nirmaan Vihar, Delhi</span>
            </div>
            <div class="contact-item">
                <i class="fas fa-globe"></i>
                <span>www.apkwebtech.com</span>
            </div>
        </div>
    </div>
    
    <!-- Right Side - Registration Form -->
    <div class="register-section">
        <div class="hotel-logo">
            <h1><i class="fas fa-brain"></i> RoomIQ</h1>
            <p>Create Your Account</p>
        </div>

        <h2>Join Our Hotel Network</h2>

        <!-- Display Messages -->
        <div id="message-container">
            @if($errors->any())
                @foreach($errors->all() as $error)
                    <div class="alert-error">{{ $error }}</div>
                @endforeach
            @endif
        </div>

        <form method="POST" action="{{ route('register') }}" id="registerForm">
            @csrf
            
            <div class="form-group">
                <input type="text" name="name" id="name" placeholder="Full Name" value="{{ old('name') }}" required>
                <div class="error-message" id="name-error">Please enter your full name</div>
            </div>
            
            <div class="form-group">
                <input type="email" name="email" id="email" placeholder="Email Address" value="{{ old('email') }}" required>
                <div class="error-message" id="email-error">Please enter a valid email address</div>
            </div>
            
            <div class="form-group">
                <input type="password" name="password" id="password" placeholder="Password" required>
                <div class="error-message" id="password-error">Password must be at least 8 characters</div>
            </div>
            
            <div class="form-group">
                <input type="password" name="password_confirmation" id="password_confirmation" placeholder="Confirm Password" required>
                <div class="error-message" id="password-confirm-error">Passwords must match</div>
            </div>
            
            <button type="submit" id="register-btn">
                <i class="fas fa-user-plus"></i> Create Account
            </button>
        </form>

        <p>Already have an account? <a href="{{ route('login') }}">Sign In</a></p>
        
        <div class="features">
            <small>By creating an account, you agree to our Terms of Service and Privacy Policy</small>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const registerForm = document.getElementById('registerForm');
        const nameInput = document.getElementById('name');
        const emailInput = document.getElementById('email');
        const passwordInput = document.getElementById('password');
        const passwordConfirmInput = document.getElementById('password_confirmation');
        const nameError = document.getElementById('name-error');
        const emailError = document.getElementById('email-error');
        const passwordError = document.getElementById('password-error');
        const passwordConfirmError = document.getElementById('password-confirm-error');

        // Form validation
        registerForm.addEventListener('submit', function(e) {
            let isValid = true;
            
            // Reset error messages
            nameError.style.display = 'none';
            emailError.style.display = 'none';
            passwordError.style.display = 'none';
            passwordConfirmError.style.display = 'none';
            
            // Name validation
            if (!nameInput.value.trim()) {
                nameError.textContent = 'Please enter your full name';
                nameError.style.display = 'block';
                isValid = false;
            }
            
            // Email validation
            if (!emailInput.value.trim()) {
                emailError.textContent = 'Please enter your email address';
                emailError.style.display = 'block';
                isValid = false;
            } else if (!isValidEmail(emailInput.value)) {
                emailError.textContent = 'Please enter a valid email address';
                emailError.style.display = 'block';
                isValid = false;
            }
            
            // Password validation
            if (!passwordInput.value.trim()) {
                passwordError.textContent = 'Please enter your password';
                passwordError.style.display = 'block';
                isValid = false;
            } else if (passwordInput.value.length < 8) {
                passwordError.textContent = 'Password must be at least 8 characters';
                passwordError.style.display = 'block';
                isValid = false;
            }
            
            // Password confirmation validation
            if (!passwordConfirmInput.value.trim()) {
                passwordConfirmError.textContent = 'Please confirm your password';
                passwordConfirmError.style.display = 'block';
                isValid = false;
            } else if (passwordInput.value !== passwordConfirmInput.value) {
                passwordConfirmError.textContent = 'Passwords do not match';
                passwordConfirmError.style.display = 'block';
                isValid = false;
            }
            
            if (!isValid) {
                e.preventDefault();
            }
        });

        // Real-time validation
        nameInput.addEventListener('blur', validateName);
        emailInput.addEventListener('blur', validateEmail);
        passwordInput.addEventListener('blur', validatePassword);
        passwordConfirmInput.addEventListener('blur', validatePasswordConfirm);

        function validateName() {
            if (!nameInput.value.trim()) {
                nameError.textContent = 'Please enter your full name';
                nameError.style.display = 'block';
                return false;
            } else {
                nameError.style.display = 'none';
                return true;
            }
        }

        function validateEmail() {
            if (!emailInput.value.trim()) {
                emailError.textContent = 'Please enter your email address';
                emailError.style.display = 'block';
                return false;
            } else if (!isValidEmail(emailInput.value)) {
                emailError.textContent = 'Please enter a valid email address';
                emailError.style.display = 'block';
                return false;
            } else {
                emailError.style.display = 'none';
                return true;
            }
        }

        function validatePassword() {
            if (!passwordInput.value.trim()) {
                passwordError.textContent = 'Please enter your password';
                passwordError.style.display = 'block';
                return false;
            } else if (passwordInput.value.length < 8) {
                passwordError.textContent = 'Password must be at least 8 characters';
                passwordError.style.display = 'block';
                return false;
            } else {
                passwordError.style.display = 'none';
                return true;
            }
        }

        function validatePasswordConfirm() {
            if (!passwordConfirmInput.value.trim()) {
                passwordConfirmError.textContent = 'Please confirm your password';
                passwordConfirmError.style.display = 'block';
                return false;
            } else if (passwordInput.value !== passwordConfirmInput.value) {
                passwordConfirmError.textContent = 'Passwords do not match';
                passwordConfirmError.style.display = 'block';
                return false;
            } else {
                passwordConfirmError.style.display = 'none';
                return true;
            }
        }

        // Email validation function
        function isValidEmail(email) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return emailRegex.test(email);
        }

        // Add loading state to button
        registerForm.addEventListener('submit', function() {
            const btn = this.querySelector('button[type="submit"]');
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Creating Account...';
            btn.disabled = true;
        });
    });
</script>

</body>
</html>