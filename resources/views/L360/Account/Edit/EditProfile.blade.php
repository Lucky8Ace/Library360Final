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
            <a href="index.html" class="logo">Library|360</a>
            <a href="index.html" class="back-btn">← Back to Home</a>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Profile Section -->
            <div class="profile-section">
                <h2 class="section-title">Edit Profile</h2>

                <!-- Profile Picture -->
                <div class="profile-picture-container">
                    <div class="profile-picture" id="profilePicturePreview">
                        <span id="profileInitial">J</span>
                    </div>
                    <input type="file" id="profilePictureInput" class="file-input" accept="image/*">
                    <button type="button" class="change-photo-btn" onclick="document.getElementById('profilePictureInput').click()">
                        Change Profile Photo
                    </button>
                </div>

                <!-- Profile Form -->
                <form id="editProfileForm">
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="firstName">First Name</label>
                            <input type="text" id="firstName" class="form-input" value="John" required>
                        </div>

                        <div class="form-group">
                            <label for="lastName">Last Name</label>
                            <input type="text" id="lastName" class="form-input" value="Doe" required>
                        </div>

                        <div class="form-group">
                            <label for="username">Username</label>
                            <input type="text" id="username" class="form-input" value="johndoe" required>
                        </div>

                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" class="form-input readonly-field" value="john.doe@example.com" readonly>
                            <span class="field-hint">Email cannot be changed</span>
                        </div>

                        <div class="form-group full-width">
                            <label for="bio">Bio</label>
                            <textarea id="bio" class="form-input form-textarea">Avid reader with a passion for science fiction and historical novels.</textarea>
                            <span class="field-hint">Tell others about your reading interests</span>
                        </div>

                        <!-- Password Section -->
                        <div class="password-section full-width">
                            <h3 class="password-title">Change Password</h3>
                            <p class="password-note">Leave these fields blank if you don't want to change your password</p>

                            <div class="form-grid">
                                <div class="form-group">
                                    <label for="currentPassword">Current Password</label>
                                    <input type="password" id="currentPassword" class="form-input">
                                </div>

                                <div class="form-group">
                                    <label for="newPassword">New Password</label>
                                    <input type="password" id="newPassword" class="form-input">
                                </div>

                                <div class="form-group">
                                    <label for="confirmPassword">Confirm New Password</label>
                                    <input type="password" id="confirmPassword" class="form-input">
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
        document.getElementById('firstName').addEventListener('input', updateProfileInitial);
        document.getElementById('lastName').addEventListener('input', updateProfileInitial);

        function updateProfileInitial() {
            const firstName = document.getElementById('firstName').value;
            const lastName = document.getElementById('lastName').value;
            const initial = (firstName.charAt(0) + lastName.charAt(0)).toUpperCase();
            document.getElementById('profileInitial').textContent = initial;
        }

        // Form submission
        document.getElementById('editProfileForm').addEventListener('submit', function(e) {
            e.preventDefault();

            // Validate password match
            const newPassword = document.getElementById('newPassword').value;
            const confirmPassword = document.getElementById('confirmPassword').value;

            if (newPassword && newPassword !== confirmPassword) {
                alert('New passwords do not match!');
                return;
            }

            // Simulate form submission
            alert('Profile updated successfully!');
            // In a real application, you would submit the form data to the server here
        });
    </script>
</body>
</html>
