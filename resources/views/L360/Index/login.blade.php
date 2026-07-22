<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library 360 Login</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    <style>
        .password-container {
            position: relative;
            width: 100%;
        }

        .password-container input {
            width: 100%;
            padding-right: 45px; /* space for the icon */
        }

        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #555;
            opacity: 0.7;
            transition: opacity 0.3s ease, color 0.3s ease;
        }

        .toggle-password:hover {
            opacity: 1;
            color: #007a33; /* FEU green accent */
        }

        .toggle-password svg {
            width: 20px;
            height: 20px;
            stroke-width: 1.8;
        }

        .alert {
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 4px;
            font-size: 14px;
        }

        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .alert-success {
            background-color: #d1edff;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
    </style>
</head>
<body>
    <div class="container">
        <video autoplay loop muted plays-inline class="background-clip">
            <source src="{{ asset('video/bgvid.mp4') }}" type="video/mp4">
        </video>

        <div class="logo">
            <div>
                <img src="{{ asset('images/main_logo.png') }}" alt="Company logo" width="400" height="400">
            </div>
        </div>

        <div class="form-container">
            <h1>Welcome Back</h1>

            <!-- Error Messages -->
            @if ($errors->any())
                <div class="alert alert-error">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.authenticate') }}">
                @csrf

                <input type="email" name="email" placeholder="Email Address" value="{{ old('email') }}" required autofocus>

                <div class="password-container">
                    <input id="password" name="password" type="password" placeholder="Password"
                        pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$"
                        title="Password must contain at least 8 characters, including uppercase, lowercase, number and special character"
                        required>
                    <span class="toggle-password" onclick="togglePassword()" id="toggleIcon">
                        <!-- Minimalist eye icon (outlined SVG) -->
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M2.458 12C3.732 7.943 7.522 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.478 0-8.268-2.943-9.542-7z" />
                            <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="2" />
                        </svg>
                    </span>
                </div>

                <button type="submit">Sign In</button>
            </form>

            <div class="links">
                <a href="{{ route('password.reset.custom') }}">Forgot Password?</a>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordField = document.getElementById("password");
            const toggleIcon = document.getElementById("toggleIcon");

            const eyeOpen = `
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M2.458 12C3.732 7.943 7.522 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.478 0-8.268-2.943-9.542-7z" />
                    <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="2" />
                </svg>`;

            const eyeClosed = `
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M3 3l18 18M10.477 10.477A3 3 0 0112 9c1.657 0 3 1.343 3 3 0 .523-.133 1.016-.369 1.447M6.94 6.94C4.776 8.312 3.307 10.036 2.458 12c1.274 4.057 5.064 7 9.542 7 1.848 0 3.587-.507 5.084-1.391M17.06 17.06A9.974 9.974 0 0021.542 12" />
                </svg>`;

            if (passwordField.type === "password") {
                passwordField.type = "text";
                toggleIcon.innerHTML = eyeClosed;
            } else {
                passwordField.type = "password";
                toggleIcon.innerHTML = eyeOpen;
            }
        }



        // Enhanced showAlert function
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

// Password strength calculation (keep your existing one)
function calculatePasswordStrength(password) {
    let strength = 0;

    if (password.length >= 8) strength += 20;
    if (/[A-Z]/.test(password)) strength += 20;
    if (/[a-z]/.test(password)) strength += 20;
    if (/[0-9]/.test(password)) strength += 20;
    if (/[^A-Za-z0-9]/.test(password)) strength += 20;

    return strength;
}
    </script>
</body>
</html>
