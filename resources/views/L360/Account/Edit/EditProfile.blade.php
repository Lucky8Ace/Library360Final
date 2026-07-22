<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Edit Profile | Library360</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --bg: #0f1724;
            --card: #0b1220;
            --muted: #9aa4b2;
            --accent: #0c4b33;
            --danger: #ef4444;
            --glass: rgba(255,255,255,0.03);
            --accent-2: #d4af37;
            --shadow: 0 6px 20px rgba(2,6,23,0.6);
            --text-primary: #e6eef6;
            --bg-gradient: linear-gradient(180deg, #1a1a1a 50%, #071b2a 100%);
            --card-gradient: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.015));
            font-family: Inter, ui-sans-serif, system-ui, Arial, Helvetica, sans-serif;
        }
        :root.day-mode {
            --bg: #e8eff7;
            --card: #e2e8f0;
            --muted: #6b7280;
            --accent: #0c4b33;
            --glass: rgba(0,0,0,0.03);
            --text-primary: #1f2937;
            --bg-gradient: linear-gradient(180deg, #d9e3f0 0%, #cdd9eb 100%);
            --card-gradient: linear-gradient(180deg, rgba(0,0,0,0.05), rgba(0,0,0,0.02));
            --shadow: 0 8px 30px rgba(0, 0, 0, 0.25), 0 12px 60px rgba(0, 0, 0, 0.15);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { background: var(--bg-gradient); color: var(--text-primary); min-height: 100vh; }

        .container { max-width: 1200px; margin: 28px auto; padding: 20px; }

        header {
            display: flex;
            gap: 16px;
            align-items: center;
            margin-bottom: 30px;
            padding: 20px;
            background: var(--card-gradient);
            border-radius: 12px;
            border: 1px solid rgba(255,255,255,0.03);
            box-shadow: var(--shadow);
        }

        .header-icon {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--accent), var(--accent-2));
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: white;
        }

        header h1 { margin: 0; font-size: 24px; font-weight: 600; }
        .subtitle { color: var(--muted); margin-top: 4px; }

        .form-content {
            background: var(--card-gradient);
            padding: 30px;
            border-radius: 12px;
            border: 1px solid rgba(255,255,255,0.03);
            box-shadow: var(--shadow);
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }

        .form-section {
            margin-bottom: 30px;
        }

        .form-section h2 {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            font-size: 18px;
            font-weight: 600;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 14px;
            color: var(--muted);
            margin-bottom: 8px;
            font-weight: 500;
        }

        .required::after {
            content: " *";
            color: var(--danger);
        }

        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="number"],
        input[type="url"],
        select {
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            border: 1px solid rgba(255,255,255,0.1);
            background: var(--card);
            color: var(--text-primary);
            font-size: 14px;
            transition: all 0.3s ease;
        }

        input:focus, select:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(12, 75, 51, 0.1);
        }

        .readonly-field {
            background: rgba(255,255,255,0.05);
            color: var(--muted);
            cursor: not-allowed;
        }

        .field-info {
            font-size: 12px;
            color: var(--muted);
            margin-top: 6px;
            font-style: italic;
        }

        /* Profile Picture Section */
        .profile-picture-container {
            text-align: center;
            padding: 20px;
            background: rgba(255,255,255,0.02);
            border-radius: 12px;
            border: 2px dashed rgba(255,255,255,0.1);
        }

        .profile-preview {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            margin: 0 auto 20px;
            background: linear-gradient(135deg, var(--accent), var(--accent-2));
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border: 4px solid rgba(255,255,255,0.1);
        }

        .profile-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .profile-initials {
            font-size: 48px;
            font-weight: bold;
            color: white;
        }

        .upload-container {
            display: flex;
            gap: 10px;
            justify-content: center;
            align-items: center;
            margin-bottom: 15px;
        }

        .upload-btn {
            background: var(--accent);
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .upload-btn:hover {
            background: #0a3d28;
        }

        .upload-btn input {
            display: none;
        }

        .clear-btn {
            background: var(--glass);
            border: 1px solid rgba(255,255,255,0.1);
            color: var(--text-primary);
            padding: 10px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .clear-btn:hover {
            background: rgba(239, 68, 68, 0.1);
            border-color: var(--danger);
        }

        /* Password Section */
        .password-input-wrapper {
            position: relative;
        }

        .password-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--muted);
            cursor: pointer;
        }

        .password-requirements {
            background: var(--glass);
            padding: 15px;
            border-radius: 8px;
            margin-top: 15px;
        }

        .password-requirements h4 {
            margin-bottom: 10px;
            font-size: 14px;
        }

        .password-requirements ul {
            margin: 0;
            padding-left: 20px;
            font-size: 13px;
            color: var(--muted);
        }

        .password-requirements li {
            margin-bottom: 5px;
        }

        /* Buttons */
        .btn-container {
            grid-column: 1 / -1;
            display: flex;
            gap: 15px;
            justify-content: flex-end;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid rgba(255,255,255,0.1);
        }

        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .btn-primary {
            background: var(--accent);
            color: white;
        }

        .btn-primary:hover {
            background: #0a3d28;
            transform: translateY(-2px);
        }

        .btn-secondary {
            background: var(--glass);
            color: var(--text-primary);
            border: 1px solid rgba(255,255,255,0.1);
        }

        .btn-secondary:hover {
            background: rgba(255,255,255,0.05);
        }

        /* Toast */
        .toast {
            position: fixed;
            top: 20px;
            right: 20px;
            background: var(--accent);
            color: white;
            padding: 15px 20px;
            border-radius: 8px;
            box-shadow: var(--shadow);
            transform: translateX(150%);
            transition: transform 0.3s ease;
            z-index: 1000;
        }

        .toast.show {
            transform: translateX(0);
        }

        /* Theme Toggle */
        .theme-toggle {
            position: fixed;
            right: 20px;
            bottom: 20px;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: var(--glass);
            border: 1px solid rgba(255,255,255,0.1);
            color: var(--text-primary);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: var(--shadow);
            z-index: 100;
            transition: all 0.3s ease;
        }

        .theme-toggle:hover {
            transform: scale(1.1);
        }

        .feu-badge {
            position: absolute;
            right: 20px;
            top: 20px;
            background: linear-gradient(90deg, var(--accent), var(--accent-2));
            color: #fff;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
        }

        @media (max-width: 900px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .container {
                padding: 15px;
            }

            .btn-container {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="feu-badge">FEU Library</div>

        <header>
            <div class="header-icon">
                <i class="fas fa-user-edit"></i>
            </div>
            <div>
                <h1>LIBRARY360 | Edit Profile</h1>
                <p class="subtitle">Update your personal information and profile picture</p>
            </div>

                <a href="{{ route('dashboard') }}"
       style="background: var(--glass); border: 1px solid rgba(255,255,255,0.1); color: var(--text-primary); padding: 10px 16px; border-radius: 8px; display: flex; align-items: center; justify-content: center; text-decoration: none; transition: all 0.3s ease; font-size: 14px; font-weight: 500; white-space: nowrap; margin-left: auto;"
       onmouseover="this.style.background='rgba(255,255,255,0.05)'; this.style.transform='translateY(-2px)'; this.style.borderColor='var(--accent)'"
       onmouseout="this.style.background='var(--glass)'; this.style.transform='translateY(0)'; this.style.borderColor='rgba(255,255,255,0.1)'"
       title="Go to Home">
        Home
    </a>
        </header>

        <div class="form-content">
            <form id="edit-profile-form" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="form-grid">
                    <!-- Personal Information -->
                    <div class="form-section">
                        <h2><i class="fas fa-user"></i> Personal Information</h2>

                        <div class="form-group">
                            <label for="firstname" class="required">First Name</label>
                            <input type="text" id="firstname" name="firstname" value="{{ old('firstname', auth()->user()->firstname) }}" required>
                        </div>

                        <div class="form-group">
                            <label for="surname" class="required">Last Name</label>
                            <input type="text" id="surname" name="surname" value="{{ old('surname', auth()->user()->surname) }}" required>
                        </div>

                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" class="readonly-field" value="{{ auth()->user()->email }}" readonly>
                            <div class="field-info">Email cannot be changed</div>
                        </div>

                        <div class="form-group">
                            <label for="patron_id">Patron ID</label>
                            <input type="text" id="patron_id" class="readonly-field" value="{{ auth()->user()->patron_id }}" readonly>
                            <div class="field-info">Your unique library identifier</div>
                        </div>
                    </div>

                    <!-- Profile Picture -->
                    <div class="form-section">
                        <h2><i class="fas fa-image"></i> Profile Picture</h2>

                        <div class="profile-picture-container">
                            <div class="profile-preview" id="profilePreview">
                                @if(auth()->user()->profile_picture)
                                    <img src="{{ auth()->user()->profile_picture }}" alt="Profile Picture" id="profileImage">
                                @else
                                    <div class="profile-initials" id="profileInitials">
                                        {{ strtoupper(substr(auth()->user()->firstname, 0, 1) . substr(auth()->user()->surname, 0, 1)) }}
                                    </div>
                                @endif
                            </div>

                            <div class="form-group">
                                <label for="profile_picture_url">Profile Picture URL</label>
                                <input type="url" id="profile_picture_url" name="profile_picture_url" placeholder="https://example.com/profile.jpg">
                                <div class="field-info">Enter URL of your profile picture (optional)</div>
                            </div>

                            <div class="upload-container">
                                <label class="upload-btn">
                                    <i class="fas fa-upload"></i>
                                    Upload Image
                                    <input type="file" id="profile_picture_upload" name="profile_picture_upload" accept="image/*">
                                </label>
                                <button type="button" class="clear-btn" id="clear-profile-image" title="Clear image">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                            <div class="field-info">Supported formats: JPEG, PNG, GIF | Max size: 2MB</div>
                        </div>
                    </div>

                    <!-- Password Section -->
                    <div class="form-section" style="grid-column: 1 / -1;">
                        <h2><i class="fas fa-lock"></i> Change Password</h2>
                        <div class="field-info" style="margin-bottom: 20px;">Leave these fields blank if you don't want to change your password</div>

                        <div class="form-grid" style="gap: 20px;">
                            <div class="form-group">
                                <label for="current_password">Current Password</label>
                                <div class="password-input-wrapper">
                                    <input type="password" id="current_password" name="current_password">
                                    <button type="button" class="password-toggle" onclick="togglePasswordVisibility('current_password', this)">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="password">New Password</label>
                                <div class="password-input-wrapper">
                                    <input type="password" id="password" name="password"
                                           pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&]).{8,}$">
                                    <button type="button" class="password-toggle" onclick="togglePasswordVisibility('password', this)">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="password_confirmation">Confirm New Password</label>
                                <div class="password-input-wrapper">
                                    <input type="password" id="password_confirmation" name="password_confirmation">
                                    <button type="button" class="password-toggle" onclick="togglePasswordVisibility('password_confirmation', this)">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="password-requirements">
                            <h4>Password Requirements:</h4>
                            <ul>
                                <li>At least 8 characters long</li>
                                <li>Contains at least one uppercase letter</li>
                                <li>Contains at least one lowercase letter</li>
                                <li>Contains at least one number</li>
                                <li>Contains at least one special character (@$!%*?&)</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="btn-container">
                    <a href="{{ url()->previous() }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Cancel
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>

        <div class="toast" id="toast"></div>
        <button class="theme-toggle" id="theme-toggle">
            <i class="fas fa-moon"></i>
        </button>
    </div>

    <script>
        // Theme Toggle
        const themeToggle = document.getElementById('theme-toggle');
        const themeIcon = themeToggle.querySelector('i');
        themeToggle.addEventListener('click', () => {
            document.documentElement.classList.toggle('day-mode');
            themeIcon.classList.toggle('fa-sun');
            themeIcon.classList.toggle('fa-moon');
            localStorage.setItem('library360_theme', document.documentElement.classList.contains('day-mode') ? 'light' : 'dark');
        });

        // Set initial theme
        if (localStorage.getItem('library360_theme') === 'light') {
            document.documentElement.classList.add('day-mode');
            themeIcon.classList.add('fa-sun');
            themeIcon.classList.remove('fa-moon');
        }

        // Toast Notification
        const toast = document.getElementById('toast');
        let toastTimer = null;

        function showToast(message, duration = 3000) {
            toast.textContent = message;
            toast.classList.add('show');

            if (toastTimer) clearTimeout(toastTimer);
            toastTimer = setTimeout(() => {
                toast.classList.remove('show');
            }, duration);
        }

        // Profile Picture Preview
        const profileUrlInput = document.getElementById('profile_picture_url');
        const profileUploadInput = document.getElementById('profile_picture_upload');
        const profilePreview = document.getElementById('profilePreview');
        const profileImage = document.getElementById('profileImage');
        const profileInitials = document.getElementById('profileInitials');
        const clearProfileBtn = document.getElementById('clear-profile-image');

        // Update initials when name changes
        function updateProfileInitials() {
            const firstname = document.getElementById('firstname').value;
            const surname = document.getElementById('surname').value;
            const initials = (firstname.charAt(0) + surname.charAt(0)).toUpperCase();

            if (profileInitials) {
                profileInitials.textContent = initials;
            }
        }

        document.getElementById('firstname').addEventListener('input', updateProfileInitials);
        document.getElementById('surname').addEventListener('input', updateProfileInitials);

        // URL input for profile picture
        profileUrlInput.addEventListener('input', function() {
            const url = this.value.trim();
            if (url) {
                if (profileImage) {
                    profileImage.src = url;
                } else {
                    const img = document.createElement('img');
                    img.src = url;
                    img.alt = 'Profile Picture';
                    img.id = 'profileImage';
                    profilePreview.innerHTML = '';
                    profilePreview.appendChild(img);
                }
                if (profileInitials) profileInitials.style.display = 'none';
            }
        });

        // File upload for profile picture
        profileUploadInput.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    if (profileImage) {
                        profileImage.src = e.target.result;
                    } else {
                        const img = document.createElement('img');
                        img.src = e.target.result;
                        img.alt = 'Profile Picture';
                        img.id = 'profileImage';
                        profilePreview.innerHTML = '';
                        profilePreview.appendChild(img);
                    }
                    if (profileInitials) profileInitials.style.display = 'none';
                    profileUrlInput.value = ''; // Clear URL input when uploading file
                };
                reader.readAsDataURL(this.files[0]);
            }
        });

        // Clear profile image
        clearProfileBtn.addEventListener('click', function() {
            profileUrlInput.value = '';
            profileUploadInput.value = '';
            profilePreview.innerHTML = '';

            const initialsDiv = document.createElement('div');
            initialsDiv.className = 'profile-initials';
            initialsDiv.id = 'profileInitials';
            initialsDiv.textContent = document.getElementById('firstname').value.charAt(0).toUpperCase() +
                                    document.getElementById('surname').value.charAt(0).toUpperCase();
            profilePreview.appendChild(initialsDiv);
        });

        // Password visibility toggle
        function togglePasswordVisibility(inputId, button) {
            const input = document.getElementById(inputId);
            const icon = button.querySelector('i');

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        // Form Submission
        document.getElementById('edit-profile-form').addEventListener('submit', async function(e) {
            e.preventDefault();

            const form = e.target;
            const formData = new FormData(form);

            // Password validation
            const password = document.getElementById('password').value;
            const passwordConfirmation = document.getElementById('password_confirmation').value;
            const currentPassword = document.getElementById('current_password').value;

            if (password && password !== passwordConfirmation) {
                showToast('New passwords do not match!', 3000);
                return;
            }

            if (password && !currentPassword) {
                showToast('Current password is required to set a new password!', 3000);
                return;
            }

            try {
                const response = await fetch('{{ route("profile.update") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: formData
                });

                const data = await response.json();

                if (data.success) {
                    showToast(data.message, 3000);

                    // Update profile picture if changed
                    if (data.profile_picture) {
                        profilePreview.innerHTML = '';
                        const img = document.createElement('img');
                        img.src = data.profile_picture;
                        img.alt = 'Profile Picture';
                        img.id = 'profileImage';
                        profilePreview.appendChild(img);
                    }

                    // Clear password fields
                    document.getElementById('password').value = '';
                    document.getElementById('password_confirmation').value = '';
                    document.getElementById('current_password').value = '';

                } else {
                    showToast(data.message || 'Error updating profile!', 3000);
                }
            } catch (error) {
                console.error('Error:', error);
                showToast('An error occurred while updating your profile!', 3000);
            }
        });
    </script>
</body>
</html>
