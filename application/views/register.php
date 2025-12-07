<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Modern Auth</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            position: relative;
            overflow-x: hidden;
        }

        /* Animated background elements */
        .bg-shapes {
            position: absolute;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 0;
        }

        .shape {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
        }

        .shape:nth-child(1) {
            width: 300px;
            height: 300px;
            top: -150px;
            right: -100px;
        }

        .shape:nth-child(2) {
            width: 200px;
            height: 200px;
            bottom: -80px;
            left: -80px;
        }

        .shape:nth-child(3) {
            width: 150px;
            height: 150px;
            top: 50%;
            right: 20%;
        }

        .registration-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            padding: 48px 40px;
            width: 100%;
            max-width: 480px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            z-index: 1;
            position: relative;
            border: 1px solid rgba(255, 255, 255, 0.2);
            animation: fadeIn 0.8s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .logo {
            text-align: center;
            margin-bottom: 36px;
        }

        .logo-icon {
            font-size: 42px;
            color: #667eea;
            margin-bottom: 12px;
        }

        h2 {
            font-size: 32px;
            font-weight: 700;
            color: #1a202c;
            margin-bottom: 8px;
            text-align: center;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .subtitle {
            color: #718096;
            text-align: center;
            margin-bottom: 36px;
            font-size: 15px;
        }

        .input-group {
            position: relative;
            margin-bottom: 24px;
        }

        .input-icon {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #a0aec0;
            font-size: 18px;
            transition: color 0.3s;
            z-index: 2;
        }

        input {
            width: 100%;
            padding: 18px 18px 18px 52px;
            border: 2px solid #e2e8f0;
            border-radius: 14px;
            font-size: 16px;
            background: #f8fafc;
            transition: all 0.3s ease;
            color: #2d3748;
        }

        input:focus {
            outline: none;
            border-color: #667eea;
            background: white;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        }

        input:focus + .input-icon {
            color: #667eea;
        }

        .password-container {
            position: relative;
            width: 100%;
        }

        .password-container input {
            padding-right: 52px;
            padding-left: 52px;
            width: 100%;
        }

        .password-toggle {
            position: absolute;
            right: 18px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #a0aec0;
            cursor: pointer;
            font-size: 18px;
            transition: color 0.3s;
            padding: 0;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 2;
        }

        .password-toggle:hover {
            color: #667eea;
            background: none;
        }

        .terms-checkbox {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin: 24px 0;
            font-size: 14px;
            color: #4a5568;
            line-height: 1.5;
        }

        .terms-checkbox input[type="checkbox"] {
            width: 18px;
            height: 18px;
            accent-color: #667eea;
            margin-top: 2px;
            cursor: pointer;
        }

        .terms-checkbox label {
            cursor: pointer;
        }

        .terms-link {
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
        }

        .terms-link:hover {
            text-decoration: underline;
        }

        .submit-btn {
            width: 100%;
            padding: 18px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 14px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            margin-bottom: 28px;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
        }

        .submit-btn:active {
            transform: translateY(0);
        }

        .login-link {
            text-align: center;
            color: #718096;
            font-size: 15px;
        }

        .login-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s;
        }

        .login-link a:hover {
            color: #764ba2;
            text-decoration: underline;
        }

        .form-footer {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-top: 24px;
            padding-top: 24px;
            border-top: 1px solid #e2e8f0;
        }

        #error {
            background: linear-gradient(135deg, #fed7d7 0%, #feb2b2 100%);
            color: #9b2c2c;
            padding: 14px 18px;
            border-radius: 12px;
            margin-bottom: 24px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: shake 0.5s ease-in-out;
            border-left: 4px solid #fc8181;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            20%, 60% { transform: translateX(-5px); }
            40%, 80% { transform: translateX(5px); }
        }

        #error i {
            font-size: 18px;
        }

        .loading-spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Password strength indicator */
        .password-strength {
            margin-top: 8px;
            height: 6px;
            background: #e2e8f0;
            border-radius: 3px;
            overflow: hidden;
            position: relative;
        }

        .strength-meter {
            height: 100%;
            width: 0;
            border-radius: 3px;
            transition: all 0.3s ease;
        }

        .strength-0 { width: 20%; background: #f56565; }
        .strength-1 { width: 40%; background: #ed8936; }
        .strength-2 { width: 60%; background: #ecc94b; }
        .strength-3 { width: 80%; background: #48bb78; }
        .strength-4 { width: 100%; background: #38a169; }

        .strength-text {
            font-size: 12px;
            color: #718096;
            margin-top: 4px;
            text-align: right;
        }

        /* Toast Notification Styles */
        .toast-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
        }

        .toast {
            background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
            color: white;
            padding: 16px 24px;
            border-radius: 12px;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 12px;
            box-shadow: 0 10px 25px rgba(72, 187, 120, 0.4);
            transform: translateX(150%);
            transition: transform 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            max-width: 350px;
        }

        .toast.show {
            transform: translateX(0);
        }

        .toast.hide {
            transform: translateX(150%);
        }

        .toast-icon {
            font-size: 22px;
        }

        .toast-content {
            flex: 1;
        }

        .toast-title {
            font-weight: 600;
            font-size: 16px;
            margin-bottom: 4px;
        }

        .toast-message {
            font-size: 14px;
            opacity: 0.9;
        }

        .toast-close {
            background: none;
            border: none;
            color: white;
            font-size: 18px;
            cursor: pointer;
            padding: 4px;
            opacity: 0.7;
            transition: opacity 0.3s;
        }

        .toast-close:hover {
            opacity: 1;
        }

        /* Error toast */
        .toast.error {
            background: linear-gradient(135deg, #f56565 0%, #e53e3e 100%);
            box-shadow: 0 10px 25px rgba(245, 101, 101, 0.4);
        }

        /* Warning toast */
        .toast.warning {
            background: linear-gradient(135deg, #ed8936 0%, #dd6b20 100%);
            box-shadow: 0 10px 25px rgba(237, 137, 54, 0.4);
        }

        /* Info toast */
        .toast.info {
            background: linear-gradient(135deg, #4299e1 0%, #3182ce 100%);
            box-shadow: 0 10px 25px rgba(66, 153, 225, 0.4);
        }

        /* Responsive design */
        @media (max-width: 480px) {
            .registration-container {
                padding: 36px 24px;
                border-radius: 20px;
            }
            
            h2 {
                font-size: 28px;
            }
            
            .toast {
                max-width: 280px;
                padding: 14px 20px;
            }
            
            .toast-container {
                top: 10px;
                right: 10px;
            }
        }
    </style>
</head>
<body>
    <!-- Toast Container -->
    <div class="toast-container" id="toastContainer"></div>

    <!-- Background Shapes -->
    <div class="bg-shapes">
        <div class="shape"></div>
        <div class="shape"></div>
        <div class="shape"></div>
    </div>

    <!-- Registration Form Container -->
    <div class="registration-container">
        <div class="logo">
            <div class="logo-icon">
                <i class="fas fa-user-plus"></i>
            </div>
            <h2>Create Account</h2>
            <p class="subtitle">Join our community and get started</p>
        </div>

        <?php if(isset($error) && !empty($error)): ?>
            <div id="error">
                <i class="fas fa-exclamation-circle"></i>
                <span><?= $error ?></span>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?= site_url('auth/registerUser') ?>" id="registrationForm">
            <div class="input-group">
                <i class="fas fa-user input-icon"></i>
                <input type="text" name="username" id="username" placeholder="Enter your username" required>
            </div>
            
            <div class="input-group">
                <i class="fas fa-envelope input-icon"></i>
                <input type="email" name="email" id="email" placeholder="Enter your email" required>
            </div>
            
            <div class="input-group">
                <div class="password-container">
                    <i class="fas fa-lock input-icon"></i>
                    <input type="password" name="password" id="password" placeholder="Create a password" required>
                    <button type="button" class="password-toggle" id="togglePassword">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                <div class="password-strength">
                    <div class="strength-meter" id="strengthMeter"></div>
                </div>
                <div class="strength-text" id="strengthText">Password strength: Weak</div>
            </div>

            <div class="terms-checkbox">
                <input type="checkbox" id="terms" name="terms" required>
                <label for="terms">
                    I agree to the <a href="#" class="terms-link">Terms of Service</a> and <a href="#" class="terms-link">Privacy Policy</a>
                </label>
            </div>

            <button type="submit" class="submit-btn" id="submitBtn">
                <i class="fas fa-user-plus"></i>
                Create Account
            </button>
        </form>

        <div class="form-footer">
            <p class="login-link">
                Already have an account? 
                <a href="<?= site_url('auth/login_view') ?>">Sign in here</a>
            </p>
        </div>
    </div>

    <script>
        const togglePassword = document.getElementById('togglePassword');
        const password = document.getElementById('password');
        const form = document.getElementById('registrationForm');
        const submitBtn = document.getElementById('submitBtn');
        const strengthMeter = document.getElementById('strengthMeter');
        const strengthText = document.getElementById('strengthText');
        const toastContainer = document.getElementById('toastContainer');
        const username = document.getElementById('username');
        const email = document.getElementById('email');

        togglePassword.addEventListener('click', function() {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            
            const eyeIcon = this.querySelector('i');
            eyeIcon.classList.toggle('fa-eye');
            eyeIcon.classList.toggle('fa-eye-slash');
            password.focus();
        });

        function checkPasswordStrength(password) {
            let strength = 0;
            
            if (password.length >= 8) strength++;
            if (password.length >= 12) strength++;
            
            if (/[a-z]/.test(password)) strength++;
            if (/[A-Z]/.test(password)) strength++;
            if (/[0-9]/.test(password)) strength++;
            if (/[^A-Za-z0-9]/.test(password)) strength++;
            
            strength = Math.min(strength, 4);
            
            return strength;
        }

        function updateStrengthIndicator() {
            const passwordValue = password.value;
            const strength = checkPasswordStrength(passwordValue);
            
            strengthMeter.className = 'strength-meter';
            strengthMeter.classList.add(`strength-${strength}`);
            
            const strengthLabels = ['Very Weak', 'Weak', 'Fair', 'Good', 'Strong'];
            strengthText.textContent = `Password strength: ${strengthLabels[strength]}`;
            strengthText.style.color = strength === 0 ? '#f56565' : 
                                      strength === 1 ? '#ed8936' : 
                                      strength === 2 ? '#ecc94b' : 
                                      strength === 3 ? '#48bb78' : '#38a169';
        }

        function showToast(title, message, type = 'success', duration = 5000) {
            const toast = document.createElement('div');
            toast.className = `toast ${type}`;
            toast.innerHTML = `
                <div class="toast-icon">
                    <i class="fas ${type === 'success' ? 'fa-check-circle' : type === 'error' ? 'fa-exclamation-circle' : type === 'warning' ? 'fa-info-circle' : 'fa-info-circle'}"></i>
                </div>
                <div class="toast-content">
                    <div class="toast-title">${title}</div>
                    <div class="toast-message">${message}</div>
                </div>
                <button class="toast-close">
                    <i class="fas fa-times"></i>
                </button>
            `;

            toastContainer.appendChild(toast);

            setTimeout(() => {
                toast.classList.add('show');
            }, 10);

            const closeBtn = toast.querySelector('.toast-close');
            closeBtn.addEventListener('click', () => {
                hideToast(toast);
            });

            if (duration > 0) {
                setTimeout(() => {
                    hideToast(toast);
                }, duration);
            }

            return toast;
        }

        function hideToast(toast) {
            toast.classList.remove('show');
            toast.classList.add('hide');
            
            setTimeout(() => {
                if (toast.parentNode === toastContainer) {
                    toastContainer.removeChild(toast);
                }
            }, 500);
        }

        password.addEventListener('input', updateStrengthIndicator);

        function validateEmail(email) {
            const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return re.test(email);
        }

        function validateUsername(username) {
            const re = /^[a-zA-Z0-9_]{3,20}$/;
            return re.test(username);
        }

        function validatePassword(password) {
            return password.length >= 8;
        }

        function showError(message) {
            const existingError = document.getElementById('error');
            if (existingError) {
                existingError.remove();
            }
            
            const errorDiv = document.createElement('div');
            errorDiv.id = 'error';
            errorDiv.innerHTML = `
                <i class="fas fa-exclamation-circle"></i>
                <span>${message}</span>
            `;
            
            const logo = document.querySelector('.logo');
            logo.parentNode.insertBefore(errorDiv, logo.nextSibling);
            
            submitBtn.innerHTML = '<i class="fas fa-user-plus"></i> Create Account';
            submitBtn.disabled = false;
            
            errorDiv.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }

        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const usernameValue = username.value.trim();
            const emailValue = email.value.trim();
            const passwordValue = password.value;
            const termsChecked = document.getElementById('terms').checked;
            
            const existingError = document.getElementById('error');
            if (existingError) {
                existingError.remove();
            }
            
            if (!usernameValue || !emailValue || !passwordValue) {
                showError('Please fill in all fields');
                showToast('Missing Information', 'Please fill in all required fields', 'error', 3000);
                return;
            }
            
            if (!validateUsername(usernameValue)) {
                showError('Username must be 3-20 characters and can only contain letters, numbers, and underscores');
                showToast('Invalid Username', 'Username must be 3-20 characters (letters, numbers, underscores only)', 'error', 3000);
                return;
            }
            
            if (!validateEmail(emailValue)) {
                showError('Please enter a valid email address');
                showToast('Invalid Email', 'Please enter a valid email address', 'error', 3000);
                return;
            }
            
            if (!validatePassword(passwordValue)) {
                showError('Password must be at least 8 characters');
                showToast('Weak Password', 'Password must be at least 8 characters', 'warning', 3000);
                return;
            }
            
            if (!termsChecked) {
                showError('You must agree to the Terms of Service and Privacy Policy');
                showToast('Terms Required', 'Please agree to the Terms of Service and Privacy Policy', 'warning', 3000);
                return;
            }
            
            submitBtn.innerHTML = '<div class="loading-spinner"></div> Creating Account...';
            submitBtn.disabled = true;
            
            showToast('Creating Account', 'Please wait while we create your account...', 'info', 3000);
            
            setTimeout(() => {
                this.submit();
            }, 1000);
        });

        document.addEventListener('mousemove', (e) => {
            const shapes = document.querySelectorAll('.shape');
            const mouseX = e.clientX / window.innerWidth;
            const mouseY = e.clientY / window.innerHeight;
            
            shapes.forEach((shape, index) => {
                const speed = (index + 1) * 0.5;
                const x = (mouseX * speed * 20) - 10;
                const y = (mouseY * speed * 20) - 10;
                shape.style.transform = `translate(${x}px, ${y}px)`;
            });
        });

        togglePassword.addEventListener('mousedown', function(e) {
            e.preventDefault();
        });

        document.addEventListener('DOMContentLoaded', function() {
            <?php if(isset($error) && !empty($error)): ?>
                showToast('Registration Failed', '<?= addslashes($error) ?>', 'error', 5000);
            <?php endif; ?>
            
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.has('test_toast')) {
                showToast('Test Notification', 'This is a test toast notification!', 'success', 5000);
            }
        });
    </script>
</body>
</html>