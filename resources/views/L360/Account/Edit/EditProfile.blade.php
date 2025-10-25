<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/Edit.css') }}">
    <title>Edit Profile | Library|360</title>
    <style>

    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <a href="{{ route('home') }}" class="logo">Library|360</a>
            <a href="{{ route('home') }}" class="back-btn">← Back to Home</a>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Profile Section -->
            <div class="profile-section">
                <h2 class="section-title">Edit Profile</h2>

                <!-- Profile Picture -->
                <div class="profile-picture-container">
                    <div class="profile-picture" id="profilePicturePreview">
                        @if(auth()->user()->profile_picture)
                            <img src="{{ asset('storage/' . auth()->user()->profile_picture) }}" alt="Profile Picture">
                        @else
                            <span id="profileInitial">{{ substr(auth()->user()->name, 0, 1) }}</span>
                        @endif
                    </div>
                    <input type="file" id="profilePictureInput" name="profile_picture" class="file-input" accept="image/*">
                    <button type="button" class="change-photo-btn" onclick="document.getElementById('profilePictureInput').click()">
                        Change Profile Photo
                    </button>
                </div>

                <!-- Profile Form -->
                <form id="editProfileForm" action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="form-grid">
                        <div class="form-group">
                            <label for="name">Full Name</label>
                            <input type="text" id="name" name="name" class="form-input @error('name') error @enderror" value="{{ old('name', auth()->user()->name) }}" required>
                            @error('name')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" class="form-input readonly-field" value="{{ auth()->user()->email }}" readonly>
                            <span class="field-hint">Email cannot be changed</span>
                        </div>

                        <!-- Password Section with Wider Fields -->
                        <div class="password-section full-width">
                            <h3 class="password-title">Change Password</h3>
                            <p class="password-note">Leave these fields blank if you don't want to change your password</p>

                            <div class="form-grid">
                                <div class="form-group">
                                    <label for="current_password">Current Password</label>
                                    <div class="password-input-wrapper">
                                        <input type="password" id="current_password" name="current_password" class="form-input @error('current_password') error @enderror">
                                        <button type="button" class="password-toggle" onclick="togglePasswordVisibility('current_password', this)">
                                            <svg class="toggle-icon" viewBox="0 0 24 24">
                                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                                <circle cx="12" cy="12" r="3"></circle>
                                            </svg>
                                        </button>
                                    </div>
                                    @error('current_password')
                                        <span class="error-message">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="password">New Password</label>
                                    <div class="password-input-wrapper">
                                        <input type="password" id="password" name="password"
                                               class="form-input @error('password') error @enderror"
                                               pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$"
                                               title="Password must contain at least 8 characters, including uppercase, lowercase, number and special character">
                                        <button type="button" class="password-toggle" onclick="togglePasswordVisibility('password', this)">
                                            <svg class="toggle-icon" viewBox="0 0 24 24">
                                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                                <circle cx="12" cy="12" r="3"></circle>
                                            </svg>
                                        </button>
                                    </div>
                                    @error('password')
                                        <span class="error-message">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="password_confirmation">Confirm New Password</label>
                                    <div class="password-input-wrapper">
                                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-input">
                                        <button type="button" class="password-toggle" onclick="togglePasswordVisibility('password_confirmation', this)">
                                            <svg class="toggle-icon" viewBox="0 0 24 24">
                                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                                <circle cx="12" cy="12" r="3"></circle>
                                            </svg>
                                        </button>
                                    </div>
                                </div>

                                <!-- Password Requirements -->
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
                    </div>

                    <!-- Form Actions -->
                    <div class="form-actions">
                        <button type="button" class="btn btn-cancel" onclick="window.history.back()">Cancel</button>
                        <button type="submit" class="btn btn-save">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>&copy; 2023 Library|360. All rights reserved.</p>
        </div>
    </div>

    <script>
        // Profile picture preview functionality
        document.getElementById('profilePictureInput').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('profilePicturePreview');
                    preview.innerHTML = '';
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.alt = 'Profile Picture';
                    preview.appendChild(img);
                }
                reader.readAsDataURL(file);
            }
        });

        // Update profile initial when name changes
        document.getElementById('name').addEventListener('input', updateProfileInitial);

        function updateProfileInitial() {
            const name = document.getElementById('name').value;
            const initial = name.charAt(0).toUpperCase();
            const profilePicturePreview = document.getElementById('profilePicturePreview');

            // Only update if we're showing the initial (not a profile picture)
            if (profilePicturePreview.querySelector('img') === null) {
                // Check if we already have an initial span
                let profileInitial = document.getElementById('profileInitial');

                if (!profileInitial) {
                    // Create the initial span if it doesn't exist
                    profileInitial = document.createElement('span');
                    profileInitial.id = 'profileInitial';
                    profilePicturePreview.innerHTML = '';
                    profilePicturePreview.appendChild(profileInitial);
                }

                profileInitial.textContent = initial;
            }
        }

        // Toggle password visibility
        function togglePasswordVisibility(inputId, button) {
            const input = document.getElementById(inputId);
            const icon = button.querySelector('.toggle-icon');

            if (input.type === 'password') {
                input.type = 'text';
                // Change to closed eye icon
                icon.innerHTML = '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line>';
            } else {
                input.type = 'password';
                // Change back to open eye icon
                icon.innerHTML = '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle>';
            }
        }

        // Form submission with fetch API for better UX
        document.getElementById('editProfileForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            // Validate password match
            const password = document.getElementById('password').value;
            const passwordConfirmation = document.getElementById('password_confirmation').value;

            if (password && password !== passwordConfirmation) {
                alert('New passwords do not match!');
                return;
            }

            // Validate password pattern if password is provided
            if (password) {
                const passwordPattern = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/;
                if (!passwordPattern.test(password)) {
                    alert('Password does not meet the requirements. Please check the password requirements below the field.');
                    return;
                }
            }

            const formData = new FormData(this);

            try {
                const response = await fetch('{{ route('profile.update') }}', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                const result = await response.json();

                if (response.ok) {
                    alert('Profile updated successfully!');
                    window.location.reload();
                } else {
                    // Handle validation errors
                    if (result.errors) {
                        let errorMessage = 'Please fix the following errors:\n';
                        for (const [field, errors] of Object.entries(result.errors)) {
                            errorMessage += `- ${errors.join(', ')}\n`;
                        }
                        alert(errorMessage);
                    } else {
                        alert('Error: ' + result.message);
                    }
                }
            } catch (error) {
                console.error('Error:', error);
                alert('An error occurred while updating the profile.');
            }
        });

        // Initialize the profile initial on page load
        document.addEventListener('DOMContentLoaded', function() {
            // Make sure the initial is set correctly based on the current name
            updateProfileInitial();
        });
    </script>
</body>
</html>
