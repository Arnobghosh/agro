<?php
    $settings = \App\Models\Setting::first();
?>

<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo e($settings->company_name); ?> - Login</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            min-height: 100vh;
            margin: 0;
            padding: 0;
        }

        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            padding: 50px 40px;
            max-width: 450px;
            width: 100%;
            text-align: center;
        }

        .logo-container {
            margin-bottom: 30px;
        }

        .brand-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            color: white;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
            overflow: hidden;
        }

        .brand-icon img {
            width: 60px;
            height: 60px;
            object-fit: contain;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
        }

        .brand-title {
            font-size: 28px;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 8px;
        }

        .brand-subtitle {
            color: #718096;
            font-size: 14px;
            margin-bottom: 0;
        }

        .form-section {
            text-align: left;
            margin-top: 40px;
        }

        .welcome-text {
            text-align: center;
            margin-bottom: 30px;
        }

        .welcome-title {
            font-size: 24px;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 8px;
        }

        .welcome-subtitle {
            color: #718096;
            font-size: 15px;
        }

        .form-control {
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 15px 20px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: #f8fafc;
        }

        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
            background: white;
        }

        .form-control.is-invalid {
            border-color: #dc3545;
            background: #fff5f5;
        }

        .form-control.is-invalid:focus {
            border-color: #dc3545;
            box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
        }

        .invalid-feedback {
            display: block;
            color: #dc3545;
            font-size: 14px;
            margin-top: 5px;
            padding: 5px 0;
        }

        .btn-login {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 12px;
            padding: 15px 30px;
            font-weight: 600;
            font-size: 16px;
            color: white;
            width: 100%;
            transition: all 0.3s ease;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
            color: white;
        }

        .input-group {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #a0aec0;
            z-index: 10;
        }

        .input-group .form-control {
            padding-left: 50px;
        }

        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #a0aec0;
            cursor: pointer;
            z-index: 10;
        }

        .password-toggle:hover {
            color: #667eea;
        }

        .alert {
            border-radius: 12px;
            border: none;
            font-size: 14px;
            padding: 15px 20px;
        }

        .alert-danger {
            background: linear-gradient(135deg, #fed7d7 0%, #feb2b2 100%);
            color: #742a2a;
            border-left: 4px solid #e53e3e;
        }

        .alert-success {
            background: linear-gradient(135deg, #c6f6d5 0%, #9ae6b4 100%);
            color: #276749;
            border-left: 4px solid #38a169;
        }

        .form-check-input:checked {
            background-color: #667eea;
            border-color: #667eea;
        }

        .form-check-input {
            width: 1.2em;
            height: 1.2em;
            border-radius: 6px;
            border: 2px solid #e2e8f0;
            transition: all 0.3s ease;
        }

        .form-check-input:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .form-check-label {
            font-size: 14px;
            cursor: pointer;
            transition: color 0.3s ease;
        }

        .form-check-label:hover {
            color: #667eea !important;
        }

        .form-check {
            transition: transform 0.3s ease;
        }

        .forgot-password-link {
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .forgot-password-link:hover {
            color: #5a67d8;
            text-decoration: underline;
            transform: translateX(2px);
        }

        .security-note {
            background: #f0f4ff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 15px;
            margin-top: 30px;
            color: #4a5568;
            font-size: 14px;
        }

        .security-info {
            background: #f8fffe;
            border: 1px solid #d4edda;
            border-radius: 8px;
            padding: 8px 12px;
            text-align: center;
        }

        .security-info small {
            color: #155724;
            font-size: 12px;
        }

        @media (max-width: 768px) {
            .brand-icon {
                width: 75px;
                height: 75px;
                border-radius: 18px;
            }

            .brand-icon img {
                width: 55px;
                height: 55px;
                border-radius: 11px;
            }

            .brand-title {
                font-size: 26px;
            }
        }

        @media (max-width: 576px) {
            .login-card {
                padding: 40px 30px;
                margin: 10px;
            }

            .brand-icon {
                width: 70px;
                height: 70px;
                border-radius: 16px;
            }

            .brand-icon img {
                width: 50px;
                height: 50px;
                border-radius: 10px;
            }

            .brand-title {
                font-size: 24px;
            }

            .welcome-title {
                font-size: 20px;
            }
        }

        @media (max-width: 480px) {
            .brand-icon {
                width: 65px;
                height: 65px;
                border-radius: 14px;
            }

            .brand-icon img {
                width: 45px;
                height: 45px;
                border-radius: 8px;
            }

            .brand-title {
                font-size: 22px;
            }

            .welcome-title {
                font-size: 18px;
            }
        }
    </style>
</head>
<body>


    <div class="login-container">
        <div class="login-card">
            <!-- Logo and Branding -->
            <div class="logo-container">
                <div class="brand-icon">
                    <img src="<?php echo e(asset('public/images/'.$settings->logo)); ?>" alt="<?php echo e($settings->company_name); ?>">
                </div>
                <h1 class="brand-title"><?php echo e($settings->company_name); ?></h1>
            </div>

            <!-- Welcome Section -->
            <div class="welcome-text">
                <p class="welcome-subtitle">Please sign in to your account to continue</p>
            </div>

            <!-- Session Status -->
            <?php if(session('status')): ?>
                <div class="alert alert-success mb-4">
                    <i class="fas fa-check-circle me-2"></i><?php echo e(session('status')); ?>

                </div>
            <?php endif; ?>

            <!-- Validation Errors -->
            <?php if($errors->any()): ?>
                <div class="alert alert-danger mb-4">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <?php if($errors->has('email')): ?>
                        <strong><?php echo e($errors->first('email')); ?></strong>
                    <?php else: ?>
                        <strong>Please fix the following errors:</strong>
                        <ul class="mb-0 mt-2">
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($error); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <!-- Login Form -->
            <div class="form-section">
                <form method="POST" action="<?php echo e(route('login')); ?>">
                    <?php echo csrf_field(); ?>

                    <!-- Email -->
                    <div class="mb-4">
                        <label for="email" class="form-label fw-semibold text-dark">
                            Email Address
                        </label>
                        <div class="input-group">
                            <i class="fas fa-envelope input-icon"></i>
                            <input id="email"
                                   name="email"
                                   type="email"
                                   class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                   value="<?php echo e(old('email')); ?>"
                                   placeholder="Enter your email address"
                                   autocomplete="username email"
                                   required
                                   autofocus>
                        </div>
                        <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="invalid-feedback d-block">
                                <i class="fas fa-exclamation-circle me-1"></i><?php echo e($message); ?>

                            </div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <!-- Password -->
                    <div class="mb-4">
                        <label for="password" class="form-label fw-semibold text-dark">Password</label>
                        <div class="input-group">
                            <i class="fas fa-lock input-icon"></i>
                            <input id="password"
                                   name="password"
                                   type="password"
                                   class="form-control <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                   placeholder="Enter your password"
                                   autocomplete="current-password"
                                   required>
                            <button type="button" class="password-toggle" onclick="togglePassword()">
                                <i id="password-icon" class="fas fa-eye"></i>
                            </button>
                        </div>
                        <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="invalid-feedback d-block">
                                <i class="fas fa-exclamation-circle me-1"></i><?php echo e($message); ?>

                            </div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <!-- Remember Me & Security Info -->
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember_me"
                                   <?php echo e(old('remember') ? 'checked' : ''); ?>>
                            <label class="form-check-label text-muted" for="remember_me">
                                Remember me for 2 weeks
                            </label>
                        </div>
                    </div>

                    <!-- Security Notice -->
                    <div class="security-info mb-4">
                        <small class="text-muted">
                            <i class="fas fa-shield-alt me-1"></i>
                            Your password is never stored. Use your browser's password manager for secure credential storage.
                        </small>
                    </div>

                    <!-- Login Button -->
                    <button type="submit" class="btn btn-login">
                        <i class="fas fa-sign-in-alt me-2"></i>Sign In to Dashboard
                    </button>
                </form>


            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const passwordIcon = document.getElementById('password-icon');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                passwordIcon.classList.remove('fa-eye');
                passwordIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                passwordIcon.classList.remove('fa-eye-slash');
                passwordIcon.classList.add('fa-eye');
            }
        }

        // Enhanced Remember Me functionality
        document.addEventListener('DOMContentLoaded', function() {
            const rememberCheckbox = document.getElementById('remember_me');
            const loginForm = document.querySelector('form');
            const emailInput = document.getElementById('email');

            // Auto-fill email if previously saved (separate from Laravel's remember functionality)
            const savedEmail = localStorage.getItem('saved_login_email');
            if (savedEmail && !emailInput.value) {
                emailInput.value = savedEmail;
                rememberCheckbox.checked = true;

                // Show auto-filled indicator
                const emailIndicator = document.getElementById('email-indicator');
                emailIndicator.style.display = 'inline';

                // Visual indication that email was auto-filled
                emailInput.style.borderColor = '#48bb78';
                emailInput.style.backgroundColor = '#f0fff4';
                setTimeout(() => {
                    emailInput.style.borderColor = '#e2e8f0';
                    emailInput.style.backgroundColor = '#f8fafc';
                }, 3000);
            }

            // Add visual feedback when checkbox is clicked
            rememberCheckbox.addEventListener('change', function() {
                if (this.checked) {
                    // Add a subtle animation
                    this.parentElement.style.transform = 'scale(1.05)';
                    setTimeout(() => {
                        this.parentElement.style.transform = 'scale(1)';
                    }, 150);


                } else {
                    // Clear saved email when unchecked
                    localStorage.removeItem('saved_login_email');

                }
            });

            // Save email when form is submitted and remember me is checked
            loginForm.addEventListener('submit', function() {
                if (rememberCheckbox.checked && emailInput.value.trim()) {
                    localStorage.setItem('saved_login_email', emailInput.value.trim());
                } else if (!rememberCheckbox.checked) {
                    localStorage.removeItem('saved_login_email');
                }
            });

            // Auto-check remember me if user types the saved email
            emailInput.addEventListener('input', function() {
                const emailIndicator = document.getElementById('email-indicator');

                // Hide auto-filled indicator when user starts typing
                if (emailIndicator.style.display !== 'none') {
                    emailIndicator.style.display = 'none';
                }

                const savedEmail = localStorage.getItem('saved_login_email');
                if (savedEmail && this.value.toLowerCase() === savedEmail.toLowerCase() && !rememberCheckbox.checked) {
                    rememberCheckbox.checked = true;
                }
            });

            // Clear saved email if user manually clears the email field
            emailInput.addEventListener('input', function() {
                if (!this.value.trim() && rememberCheckbox.checked) {
                    const savedEmail = localStorage.getItem('saved_login_email');
                    if (savedEmail) {
                        // Don't auto-uncheck, but notify user
                    }
                }
            });

            // Add keyboard shortcut (Ctrl/Cmd + R) to toggle remember me
            document.addEventListener('keydown', function(e) {
                if ((e.ctrlKey || e.metaKey) && e.key === 'r') {
                    e.preventDefault();
                    rememberCheckbox.checked = !rememberCheckbox.checked;
                    rememberCheckbox.dispatchEvent(new Event('change'));
                }
            });
        });        // Enhanced tooltip function
        function showTooltip(message) {
            // Remove existing tooltip
            const existingTooltip = document.querySelector('.custom-tooltip');
            if (existingTooltip) {
                existingTooltip.remove();
            }

            // Create tooltip
            const tooltip = document.createElement('div');
            tooltip.className = 'custom-tooltip';
            tooltip.innerHTML = message;
            tooltip.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white;
                padding: 12px 20px;
                border-radius: 12px;
                font-size: 13px;
                font-weight: 500;
                z-index: 1000;
                box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
                animation: slideInTooltip 0.3s ease-out;
                max-width: 250px;
                border: 1px solid rgba(255, 255, 255, 0.2);
            `;

            // Add CSS animation if not exists
            if (!document.querySelector('#tooltip-styles')) {
                const style = document.createElement('style');
                style.id = 'tooltip-styles';
                style.textContent = `
                    @keyframes  slideInTooltip {
                        0% {
                            opacity: 0;
                            transform: translateX(100px) scale(0.8);
                        }
                        100% {
                            opacity: 1;
                            transform: translateX(0) scale(1);
                        }
                    }
                    @keyframes  slideOutTooltip {
                        0% {
                            opacity: 1;
                            transform: translateX(0) scale(1);
                        }
                        100% {
                            opacity: 0;
                            transform: translateX(100px) scale(0.8);
                        }
                    }
                `;
                document.head.appendChild(style);
            }

            document.body.appendChild(tooltip);

            // Remove tooltip after delay with slide out animation
            setTimeout(() => {
                tooltip.style.animation = 'slideOutTooltip 0.3s ease-in';
                setTimeout(() => {
                    if (tooltip.parentNode) {
                        tooltip.remove();
                    }
                }, 300);
            }, 3000);
        }

        // Add loading state when form is submitted
        document.querySelector('form').addEventListener('submit', function(e) {
            const submitBtn = document.querySelector('.btn-login');
            const originalText = submitBtn.innerHTML;

            // Don't show loading if there are obvious validation errors
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');

            if (!emailInput.value.trim() || !passwordInput.value.trim()) {
                return; // Let browser validation handle it
            }

            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Signing in...';
            submitBtn.disabled = true;

            // Re-enable if form validation fails (after a brief delay)
            setTimeout(() => {
                if (document.querySelector('.alert-danger') || document.querySelector('.is-invalid')) {
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                }
            }, 1000);
        });
    </script>
</body>
</html>
<?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/msparents/resources/views/auth/login.blade.php ENDPATH**/ ?>