<!DOCTYPE html>
<html lang="en">
<head>
    <title>Reset Password | Library360</title>
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        /* Base Styles */
        :root {
            --primary-color: #006633; /* FEU Green */
            --background-color: #f8f9fa;
            --surface-color: #ffffff;
            --text-color: #333333;
            --text-secondary: #666666;
            --border-color: #e0e0e0;
            --error-color: #dc3545;
            --success-color: #28a745;
            --warning-color: #ffc107;
            --shadow: 0 5px 15px rgba(0,0,0,0.08);
            --transition: all 0.3s ease;
        }

        .dark-mode {
            --primary-color: #006633; /* Same FEU Green in dark mode */
            --background-color: #121212;
            --surface-color: #1e1e1e;
            --text-color: #e0e0e0;
            --text-secondary: #aaaaaa;
            --border-color: #333333;
            --error-color: #f44336;
            --success-color: #4CAF50;
            --warning-color: #FF9800;
            --shadow: 0 5px 15px rgba(0,0,0,0.3);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: var(--background-color);
            color: var(--text-color);
            line-height: 1.6;
            transition: var(--transition);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        /* Theme Toggle */
        .theme-toggle-container {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 100;
        }

        .theme-toggle {
            background: var(--surface-color);
            border: 1px solid var(--border-color);
            color: var(--text-color);
            font-size: 16px;
            cursor: pointer;
            padding: 10px;
            border-radius: 50%;
            width: 44px;
            height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
            box-shadow: var(--shadow);
        }

        .theme-toggle:hover {
            transform: translateY(-2px);
            box-shadow: 0 7px 15px rgba(0,0,0,0.1);
        }

        /* Main Content */
        .password-reset-container {
            width: 100%;
            max-width: 500px;
            background: var(--surface-color);
            border-radius: 12px;
            box-shadow: var(--shadow);
            overflow: hidden;
            transition: var(--transition);
        }

        .password-reset-header {
            background: var(--primary-color);
            color: white;
            padding: 30px;
            text-align: center;
            position: relative;
        }

        .password-reset-title {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .password-reset-subtitle {
            font-size: 16px;
            opacity: 0.9;
        }

        .password-reset-body {
            padding: 30px;
        }

        /* Tab Styles */
        .tab-container {
            display: flex;
            margin-bottom: 25px;
            border-bottom: 1px solid var(--border-color);
        }

        .tab {
            flex: 1;
            padding: 12px;
            text-align: center;
            background: none;
            border: none;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            color: var(--text-secondary);
            transition: var(--transition);
            border-bottom: 2px solid transparent;
        }

        .tab.active {
            color: var(--primary-color);
            border-bottom: 2px solid var(--primary-color);
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        /* Form Styles */
        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--text-color);
        }

        .form-input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            font-size: 16px;
            transition: var(--transition);
            background-color: var(--surface-color);
            color: var(--text-color);
        }

        .form-input:focus {
            border-color: var(--primary-color);
            outline: none;
            box-shadow: 0 0 0 2px rgba(0, 102, 51, 0.2);
        }

        .password-input-container {
            position: relative;
        }

        .password-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: var(--text-secondary);
            display: flex;
            align-items: center;
            justify-content: center;
            width: 24px;
            height: 24px;
            transition: var(--transition);
            border-radius: 4px;
        }

        .password-toggle:hover {
            background-color: rgba(0,0,0,0.05);
        }

        .dark-mode .password-toggle:hover {
            background-color: rgba(255,255,255,0.05);
        }

        .password-toggle svg {
            width: 18px;
            height: 18px;
            fill: var(--text-secondary);
        }

        .button-group {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }

        .button {
            flex: 1;
            padding: 14px;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
        }

        .button-primary {
            background: var(--primary-color);
            color: white;
        }

        .button-primary:hover {
            opacity: 0.9;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        .button-secondary {
            background: var(--surface-color);
            color: var(--text-color);
            border: 1px solid var(--border-color);
        }

        .button-secondary:hover {
            background: var(--border-color);
        }

        /* Alert Styles */
        .alert {
            padding: 12px 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            display: none;
            transition: var(--transition);
        }

        .alert-success {
            background: rgba(40, 167, 69, 0.1);
            color: var(--success-color);
            border: 1px solid rgba(40, 167, 69, 0.2);
        }

        .alert-error {
            background: rgba(220, 53, 69, 0.1);
            color: var(--error-color);
            border: 1px solid rgba(220, 53, 69, 0.2);
        }

        /* Librarian Request Info */
        .librarian-request-info {
            background: rgba(0, 102, 51, 0.05);
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 14px;
            color: var(--text-secondary);
            border-left: 4px solid var(--primary-color);
            transition: var(--transition);
        }

        .dark-mode .librarian-request-info {
            background: rgba(0, 102, 51, 0.1);
        }

        /* Password Strength */
        .password-strength {
            height: 6px;
            margin-top: 5px;
            border-radius: 3px;
            background: var(--border-color);
            overflow: hidden;
            transition: var(--transition);
        }

        .password-strength-bar {
            height: 100%;
            width: 0;
            transition: var(--transition);
        }

        .password-requirements {
            margin-top: 10px;
            font-size: 13px;
            color: var(--text-secondary);
            transition: var(--transition);
        }

        .requirement {
            margin-bottom: 5px;
            display: flex;
            align-items: center;
            transition: var(--transition);
        }

        .requirement:before {
            content: "";
            display: inline-block;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            margin-right: 8px;
            transition: var(--transition);
        }

        .requirement.valid {
            color: var(--success-color);
        }

        .requirement.valid:before {
            background-color: var(--success-color);
            box-shadow: 0 0 4px var(--success-color);
        }

        .requirement.invalid {
            color: var(--text-secondary);
        }

        .requirement.invalid:before {
            background-color: var(--border-color);
        }

        .password-match {
            margin-top: 5px;
            font-size: 13px;
            display: none;
            transition: var(--transition);
        }

        /* Responsive Styles */
        @media (max-width: 768px) {
            .password-reset-body {
                padding: 20px;
            }

            .button-group {
                flex-direction: column;
            }

            .theme-toggle {
                width: 42px;
                height: 42px;
                font-size: 15px;
            }
        }

        @media (max-width: 480px) {
            .password-reset-header {
                padding: 20px;
            }

            .password-reset-title {
                font-size: 24px;
            }

            .tab {
                padding: 10px;
                font-size: 14px;
            }
        }
    </style>
</head>

<body class="light-mode">
    <!-- Main Content -->
    <div class="password-reset-container">
        <div class="password-reset-header">
            <h1 class="password-reset-title">Reset Your Password</h1>
            <p class="password-reset-subtitle">Secure your account with a new password</p>
        </div>

        <div class="password-reset-body">
            <div class="alert alert-success" id="successAlert">
                Your password has been successfully reset!
            </div>

            <div class="alert alert-error" id="errorAlert">
                There was an error resetting your password. Please try again.
            </div>

            <div class="tab-container">
                <button class="tab active" data-tab="reset">Reset Password</button>
                <button class="tab" data-tab="request">Request Librarian Help</button>
            </div>

            <!-- Reset Password Tab -->
            <div class="tab-content active" id="resetTab">
                <form id="resetPasswordForm">
                    <!-- Added Email Field -->
                    <div class="form-group">
                        <label class="form-label" for="userEmail">Email Address</label>
                        <input class="form-input" id="userEmail" type="email" name="userEmail" required placeholder="Enter your email address" />
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="currentPassword">Current Password</label>
                        <div class="password-input-container">
                            <input class="form-input" id="currentPassword" type="password" name="currentPassword" required />
                            <button type="button" class="password-toggle" data-target="currentPassword">
                                <svg viewBox="0 0 24 24">
                                    <path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="newPassword">New Password</label>
                        <div class="password-input-container">
                            <input class="form-input" id="newPassword" type="password" name="newPassword" required />
                            <button type="button" class="password-toggle" data-target="newPassword">
                                <svg viewBox="0 0 24 24">
                                    <path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/>
                                </svg>
                            </button>
                        </div>
                        <div class="password-strength">
                            <div class="password-strength-bar" id="passwordStrengthBar"></div>
                        </div>
                        <div class="password-requirements" id="passwordRequirements">
                            <div class="requirement invalid" id="lengthReq"> At least 8 characters</div>
                            <div class="requirement invalid" id="uppercaseReq"> One uppercase letter</div>
                            <div class="requirement invalid" id="lowercaseReq"> One lowercase letter</div>
                            <div class="requirement invalid" id="numberReq"> One number</div>
                            <div class="requirement invalid" id="specialReq"> One special character</div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="confirmPassword">Confirm New Password</label>
                        <div class="password-input-container">
                            <input class="form-input" id="confirmPassword" type="password" name="confirmPassword" required />
                            <button type="button" class="password-toggle" data-target="confirmPassword">
                                <svg viewBox="0 0 24 24">
                                    <path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/>
                                </svg>
                            </button>
                        </div>
                        <div class="password-match" id="passwordMatch"></div>
                    </div>

                    <div class="button-group">
                        <button type="button" class="button button-secondary" onclick="window.history.back()">Cancel</button>
                        <button type="submit" class="button button-primary">Reset Password</button>
                    </div>
                </form>
            </div>

            <!-- Request Librarian Help Tab -->
            <div class="tab-content" id="requestTab">
                <div class="librarian-request-info">
                    <p>If you've forgotten your password and cannot reset it yourself, you can request assistance from our library staff.</p>
                    <p>Please note: This process may take 24-48 hours as it requires manual verification.</p>
                </div>

                <form id="librarianRequestForm">
                    <div class="form-group">
                        <label class="form-label" for="requestUserEmail">Your Email Address</label>
                        <input class="form-input" id="requestUserEmail" type="email" name="requestUserEmail" required />
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="requestReason">Reason for Request</label>
                        <textarea class="form-input" id="requestReason" name="requestReason" rows="4" placeholder="Please explain why you need assistance resetting your password..."></textarea>
                    </div>

                    <div class="button-group">
                        <button type="button" class="button button-secondary" onclick="window.history.back()">Cancel</button>
                        <button type="submit" class="button button-primary">Submit Request</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Theme Toggle -->
    <div class="theme-toggle-container">
        <button class="theme-toggle" id="themeToggle" title="Toggle dark mode">
            <span id="themeIcon">🌙</span>
        </button>
    </div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Theme toggle functionality
        const themeToggle = document.getElementById('themeToggle');
        const themeIcon = document.getElementById('themeIcon');
        const body = document.body;

        // Check for saved theme preference or default to light
        const savedTheme = localStorage.getItem('theme') || 'light';
        if (savedTheme === 'dark') {
            body.classList.add('dark-mode');
            themeIcon.textContent = '☀️';
        } else {
            body.classList.remove('dark-mode');
            themeIcon.textContent = '🌙';
        }

        themeToggle.addEventListener('click', function() {
            if (body.classList.contains('dark-mode')) {
                body.classList.remove('dark-mode');
                localStorage.setItem('theme', 'light');
                themeIcon.textContent = '🌙';
            } else {
                body.classList.add('dark-mode');
                localStorage.setItem('theme', 'dark');
                themeIcon.textContent = '☀️';
            }
        });

        // Tab switching functionality
        const tabs = document.querySelectorAll('.tab');
        const tabContents = document.querySelectorAll('.tab-content');

        tabs.forEach(tab => {
            tab.addEventListener('click', function() {
                const tabId = this.getAttribute('data-tab');

                // Update active tab
                tabs.forEach(t => t.classList.remove('active'));
                this.classList.add('active');

                // Update active tab content
                tabContents.forEach(content => content.classList.remove('active'));
                document.getElementById(tabId + 'Tab').classList.add('active');
            });
        });

        // Password toggle functionality
        const passwordToggles = document.querySelectorAll('.password-toggle');
        passwordToggles.forEach(toggle => {
            toggle.addEventListener('click', function() {
                const targetId = this.getAttribute('data-target');
                const passwordInput = document.getElementById(targetId);
                const icon = this.querySelector('svg path');

                if (passwordInput.type === 'password') {
                    passwordInput.type = 'text';
                    icon.setAttribute('d', 'M12 7c2.76 0 5 2.24 5 5 0 .65-.13 1.26-.36 1.83l2.92 2.92c1.51-1.26 2.7-2.89 3.43-4.75-1.73-4.39-6-7.5-11-7.5-1.4 0-2.74.25-3.98.7l2.16 2.16C10.74 7.13 11.35 7 12 7zM2 4.27l2.28 2.28.46.46C3.08 8.3 1.78 10.02 1 12c1.73 4.39 6 7.5 11 7.5 1.55 0 3.03-.3 4.38-.84l.42.42L19.73 22 21 20.73 3.27 3 2 4.27zM7.53 9.8l1.55 1.55c-.05.21-.08.43-.08.65 0 1.66 1.34 3 3 3 .22 0 .44-.03.65-.08l1.55 1.55c-.67.33-1.41.53-2.2.53-2.76 0-5-2.24-5-5 0-.79.2-1.53.53-2.2zm4.31-.78l3.15 3.15.02-.16c0-1.66-1.34-3-3-3l-.17.01z');
                } else {
                    passwordInput.type = 'password';
                    icon.setAttribute('d', 'M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z');
                }
            });
        });

        // Password strength checker
        const newPasswordInput = document.getElementById('newPassword');
        const strengthBar = document.getElementById('passwordStrengthBar');
        const requirements = {
            length: document.getElementById('lengthReq'),
            uppercase: document.getElementById('uppercaseReq'),
            lowercase: document.getElementById('lowercaseReq'),
            number: document.getElementById('numberReq'),
            special: document.getElementById('specialReq')
        };

        newPasswordInput.addEventListener('input', function() {
            const password = this.value;
            let strength = 0;

            // Check length
            if (password.length >= 8) {
                requirements.length.classList.remove('invalid');
                requirements.length.classList.add('valid');
                strength += 20;
            } else {
                requirements.length.classList.remove('valid');
                requirements.length.classList.add('invalid');
            }

            // Check uppercase
            if (/[A-Z]/.test(password)) {
                requirements.uppercase.classList.remove('invalid');
                requirements.uppercase.classList.add('valid');
                strength += 20;
            } else {
                requirements.uppercase.classList.remove('valid');
                requirements.uppercase.classList.add('invalid');
            }

            // Check lowercase
            if (/[a-z]/.test(password)) {
                requirements.lowercase.classList.remove('invalid');
                requirements.lowercase.classList.add('valid');
                strength += 20;
            } else {
                requirements.lowercase.classList.remove('valid');
                requirements.lowercase.classList.add('invalid');
            }

            // Check number
            if (/[0-9]/.test(password)) {
                requirements.number.classList.remove('invalid');
                requirements.number.classList.add('valid');
                strength += 20;
            } else {
                requirements.number.classList.remove('valid');
                requirements.number.classList.add('invalid');
            }

            // Check special character
            if (/[^A-Za-z0-9]/.test(password)) {
                requirements.special.classList.remove('invalid');
                requirements.special.classList.add('valid');
                strength += 20;
            } else {
                requirements.special.classList.remove('valid');
                requirements.special.classList.add('invalid');
            }

            // Update strength bar
            strengthBar.style.width = strength + '%';

            if (strength < 40) {
                strengthBar.style.backgroundColor = 'var(--error-color)';
            } else if (strength < 80) {
                strengthBar.style.backgroundColor = 'var(--warning-color)';
            } else {
                strengthBar.style.backgroundColor = 'var(--success-color)';
            }
        });

        // Password confirmation check
        const confirmPasswordInput = document.getElementById('confirmPassword');
        const passwordMatch = document.getElementById('passwordMatch');

        confirmPasswordInput.addEventListener('input', function() {
            const newPassword = newPasswordInput.value;
            const confirmPassword = this.value;

            if (confirmPassword === '') {
                passwordMatch.style.display = 'none';
            } else if (newPassword === confirmPassword) {
                passwordMatch.style.display = 'block';
                passwordMatch.textContent = 'Passwords match';
                passwordMatch.style.color = 'var(--success-color)';
            } else {
                passwordMatch.style.display = 'block';
                passwordMatch.textContent = 'Passwords do not match';
                passwordMatch.style.color = 'var(--error-color)';
            }
        });

        // Form submission handlers - SINGLE VERSION
        document.getElementById('resetPasswordForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            // Get form values
            const userEmail = document.getElementById('userEmail').value;
            const currentPassword = document.getElementById('currentPassword').value;
            const newPassword = document.getElementById('newPassword').value;
            const confirmPassword = document.getElementById('confirmPassword').value;

            // Basic validation
            if (!userEmail) {
                showAlert('errorAlert', 'Please enter your email address.');
                return;
            }

            if (newPassword !== confirmPassword) {
                showAlert('errorAlert', 'New passwords do not match.');
                return;
            }

            // Check password strength
            const strength = calculatePasswordStrength(newPassword);
            if (strength < 80) {
                showAlert('errorAlert', 'Please choose a stronger password that meets all requirements.');
                return;
            }

            // Show loading state
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.textContent;
            submitBtn.textContent = 'Resetting...';
            submitBtn.disabled = true;

            try {
                console.log('Sending reset request...');

                const response = await fetch('/reset-password/verify', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        email: userEmail,
                        current_password: currentPassword,
                        new_password: newPassword,
                        new_password_confirmation: confirmPassword
                    })
                });

                console.log('Response status:', response.status);

                const data = await response.json();
                console.log('Response data:', data);

                if (data.success) {
                    showAlert('successAlert', data.message);
                    document.getElementById('resetPasswordForm').reset();
                    document.getElementById('passwordStrengthBar').style.width = '0';

                    // Reset requirements display
                    const requirements = document.querySelectorAll('.requirement');
                    requirements.forEach(req => {
                        req.classList.remove('valid');
                        req.classList.add('invalid');
                    });
                    document.getElementById('passwordMatch').style.display = 'none';
                } else {
                    const errorMessage = data.message || (data.errors ? Object.values(data.errors).flat().join(' ') : 'There was an error resetting your password.');
                    showAlert('errorAlert', errorMessage);
                }
            } catch (error) {
                console.error('Network error:', error);
                showAlert('errorAlert', 'Cannot connect to server. Please check if the backend is running and try again.');
            } finally {
                submitBtn.textContent = originalText;
                submitBtn.disabled = false;
            }
        });

        // Librarian request form submission
        document.getElementById('librarianRequestForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            // Get form values
            const userEmail = document.getElementById('requestUserEmail').value;
            const requestReason = document.getElementById('requestReason').value;

            // Show loading state
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.textContent;
            submitBtn.textContent = 'Submitting...';
            submitBtn.disabled = true;

            try {
                const response = await fetch('/reset-password/librarian-request', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        email: userEmail,
                        reason: requestReason
                    })
                });

                const data = await response.json();

                if (data.success) {
                    showAlert('successAlert', data.message);
                    document.getElementById('librarianRequestForm').reset();
                } else {
                    const errorMessage = data.message || (data.errors ? Object.values(data.errors).flat().join(' ') : 'There was an error submitting your request.');
                    showAlert('errorAlert', errorMessage);
                }
            } catch (error) {
                console.error('Network error:', error);
                showAlert('errorAlert', 'Cannot connect to server. Please check if the backend is running and try again.');
            } finally {
                submitBtn.textContent = originalText;
                submitBtn.disabled = false;
            }
        });
    });

    function calculatePasswordStrength(password) {
        let strength = 0;

        if (password.length >= 8) strength += 20;
        if (/[A-Z]/.test(password)) strength += 20;
        if (/[a-z]/.test(password)) strength += 20;
        if (/[0-9]/.test(password)) strength += 20;
        if (/[^A-Za-z0-9]/.test(password)) strength += 20;

        return strength;
    }

    function showAlert(alertId, message) {
        // Hide all alerts first
        document.querySelectorAll('.alert').forEach(alert => {
            alert.style.display = 'none';
        });

        // Show the specified alert
        const alert = document.getElementById(alertId);
        alert.textContent = message;
        alert.style.display = 'block';

        // Auto-hide after 5 seconds only for success messages
        if (alertId === 'successAlert') {
            setTimeout(function() {
                alert.style.display = 'none';
            }, 5000);
        }
    }
</script>

</body>
</html>
