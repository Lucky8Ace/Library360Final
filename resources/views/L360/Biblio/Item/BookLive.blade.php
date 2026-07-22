<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>L.I.B.R.A - Add New Book</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/BookLiv.css') }}">
</head>
<body>
<div class="container">
    <header>
        <h1>Library360 - Book To Live</h1>
        <p class="subtitle">Complete the form below to make the book viewable online</p>
    </header>

    <div class="form-content">
        <form id="add-book-form" enctype="multipart/form-data">
            @csrf
            <div class="form-grid">

                <!-- Book Information -->
                <div class="form-section">
                    <h2><i class="fas fa-book"></i> Book Information</h2>
                    <div class="form-group">
                        <label for="title" class="required">Title</label>
                        <input type="text" id="title" name="title" placeholder="The Silent Patient" required>
                    </div>

                    <div class="form-group">
                        <label for="author" class="required">Author</label>
                        <input type="text" id="author" name="author" placeholder="Alex Michaelides" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="year" class="required">Publication Year</label>
                            <input type="number" id="year" name="year" min="1000" max="2100" placeholder="2019" required>
                        </div>

                        <div class="form-group">
                            <label for="language" class="required">Language</label>
                            <select id="language" name="language" required>
                                <option value="">Select Language</option>
                                <option value="english">English</option>
                                <option value="filipino">Filipino</option>
                                <option value="spanish">Spanish</option>
                                <option value="chinese">Chinese</option>
                                <option value="portuguese">Portuguese</option>
                                <option value="french">French</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="genre" class="required">Genre / Category</label>
                        <select id="genre" name="genre[]" multiple required>
                            <option value="">Select Genre (Max 3)</option>
                            <option value="Dystopian">Dystopian</option>
                            <option value="Fantasy">Fantasy</option>
                            <option value="Non-Fiction">Non-Fiction</option>
                            <option value="Mystery">Mystery</option>
                            <option value="Sci-Fi">Sci-Fi</option>
                            <option value="Biography">Biography</option>
                            <option value="Thriller">Thriller</option>
                            <option value="Fiction">Fiction</option>
                            <option value="Memoir">Memoir</option>
                            <option value="Adventure">Adventure</option>
                            <option value="Historical Mystery">Historical Mystery</option>
                            <option value="Post-Apocalyptic">Post-Apocalyptic</option>
                            <option value="Science">Science</option>
                            <option value="Romance">Romance</option>
                            <option value="Classic">Classic</option>
                            <option value="Survival">Survival</option>
                            <option value="Business">Business</option>
                            <option value="Literary Fiction">Literary Fiction</option>
                            <option value="Educational">Educational</option>
                            <!-- Added college-focused genres -->
                            <option value="Engineering">Engineering</option>
                            <option value="Economics">Economics</option>
                            <option value="Law">Law</option>
                            <option value="Medicine">Medicine</option>
                            <option value="Psychology">Psychology</option>
                            <option value="Political Science">Political Science</option>
                            <option value="Sociology">Sociology</option>
                            <option value="Philosophy">Philosophy</option>
                            <option value="Mathematics">Mathematics</option>
                            <option value="History">History</option>
                            <option value="Environmental Science">Environmental Science</option>
                            <option value="Computer Science">Computer Science</option>
                            <option value="Education">Education</option>
                            <option value="Art">Art</option>
                            <option value="Music">Music</option>
                            <option value="Communication">Communication</option>
                            <option value="Library Science">Library Science</option>
                            <option value="Technology">Technology</option>

                        </select>
                        <div class="field-info">Hold Ctrl/Cmd to select multiple genres (maximum 3)</div>
                    </div>

                    <div class="form-group">
                        <label for="description" class="required">Description / Summary</label>
                        <textarea id="description" name="description" placeholder="A psychological thriller about a silent patient." required></textarea>
                    </div>

                    <!-- New Field: Number of Copies -->
                    <div class="form-group">
                        <label for="copies" class="required">Number of Copies</label>
                        <input type="number" id="copies" name="copies" min="1" value="1" required>
                    </div>
                </div>

                <!-- Book Cover -->
                <div class="form-section">
                    <h2><i class="fas fa-image"></i> Book Cover</h2>

                    <div class="form-group">
                        <label for="cover_image">Book Cover Image URL</label>
                        <input type="text" id="cover_image" name="cover_image" placeholder="https://example.com/book-cover.jpg">
                        <div class="field-info">Enter the URL of the book cover image (optional)</div>

                        <div class="upload-container">
                            <label class="upload-btn">
                                <i class="fas fa-upload"></i>
                                Upload Image
                                <input type="file" id="cover_upload" name="cover_upload" accept="image/*">
                            </label>
                            <button type="button" class="clear-btn" id="clear-image" title="Clear image">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>

                        <!-- Cover preview -->
                        <div class="cover-preview-container">
                            <div class="cover-preview">
                                <img id="coverPreview" src="" alt="Cover preview" style="display: none; max-width: 150px; max-height: 200px;">
                                <i class="fas fa-book cover-placeholder" id="coverPlaceholder" style="font-size: 100px; color: #ccc;"></i>
                            </div>
                            <small class="field-info">Preview of book cover</small>
                        </div>
                    </div>

                    <!-- Availability & Format -->
                    <h2><i class="fas fa-info-circle"></i> Availability & Format</h2>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="availability" class="required">Availability Status</label>
                            <select id="availability" name="availability" required>
                                <option value="">Select Availability</option>
                                <option value="available">Available</option>
                                <option value="checked-out">Not Available</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="format" class="required">Format / Type</label>
                            <select id="format" name="format" required>
                                <option value="">Select Format</option>
                                <option value="books">Book</option>
                                <option value="ebooks">eBook</option>
                                <option value="audiobooks">Audiobook</option>
                                <option value="videos">Video</option>
                                <option value="dvd">DVD</option>
                                <option value="thesis">Thesis</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Buttons -->
                <div class="btn-container">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-plus-circle"></i> Add Book
                    </button>
                    <button type="reset" class="btn btn-reset">
                        <i class="fas fa-times"></i> Clear Form
                    </button>
                   <a href="{{ route('L360.Biblio.MARC.BOOKCATALOG') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Cataloging
                    </a>
                </div>
            </div>
        </form>
    </div>

    <div class="toast" id="toast"></div>
    <button class="theme-toggle" id="theme-toggle">
        <i class="fas fa-moon"></i>
    </button>
</div>

<script>
    // Theme toggle
    const themeToggle = document.getElementById('theme-toggle');
    const themeIcon = themeToggle.querySelector('i');
    themeToggle.addEventListener('click', () => {
        document.documentElement.classList.toggle('day-mode');
        themeIcon.classList.toggle('fa-sun');
        themeIcon.classList.toggle('fa-moon');
    });

    // Toast
    const toast = document.getElementById('toast');
    let toastTimer = null;
    function showToast(msg, ms = 3000) {
        toast.textContent = msg;
        toast.classList.add('show');
        if (toastTimer) clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toast.classList.remove('show'), ms);
    }

    // Cover preview
    const coverImageInput = document.getElementById('cover_image');
    const coverUpload = document.getElementById('cover_upload');
    const coverPreview = document.getElementById('coverPreview');
    const coverPlaceholder = document.getElementById('coverPlaceholder');
    const clearImageBtn = document.getElementById('clear-image');

    // URL input
    coverImageInput.addEventListener('input', () => {
        const url = coverImageInput.value.trim();
        if (url) {
            coverPreview.src = url;
            coverPreview.style.display = 'block';
            coverPlaceholder.style.display = 'none';
        } else {
            coverPreview.style.display = 'none';
            coverPlaceholder.style.display = 'block';
        }
    });

    // File upload
    coverUpload.addEventListener('change', () => {
        if (coverUpload.files && coverUpload.files[0]) {
            const reader = new FileReader();
            reader.onload = e => {
                coverPreview.src = e.target.result;
                coverPreview.style.display = 'block';
                coverPlaceholder.style.display = 'none';
            };
            reader.readAsDataURL(coverUpload.files[0]);
            coverImageInput.value = ''; // clear URL if uploading file
        }
    });

    // Clear image button
    clearImageBtn.addEventListener('click', () => {
        coverImageInput.value = '';
        coverUpload.value = '';
        coverPreview.style.display = 'none';
        coverPlaceholder.style.display = 'block';
    });

    // Genre selection limit
    const genreSelect = document.getElementById('genre');
    genreSelect.addEventListener('change', function() {
        const selectedOptions = Array.from(this.selectedOptions);
        if (selectedOptions.length > 3) {
            showToast('Maximum 3 genres allowed', 3000);
            // Remove the extra selected option
            selectedOptions[selectedOptions.length - 1].selected = false;
        }
    });

    // Form submission (supports file upload)
   // Form submission (updated to handle multiple genres)
document.getElementById('add-book-form').addEventListener('submit', async e => {
    e.preventDefault();
    const form = e.target;
    const formData = new FormData(form);

    // Validate genre selection
    const selectedGenres = Array.from(genreSelect.selectedOptions).map(option => option.value);
    if (selectedGenres.length === 0 || selectedGenres.includes('')) {
        showToast('Please select at least one genre', 3000);
        return;
    }
    if (selectedGenres.length > 3) {
        showToast('Maximum 3 genres allowed', 3000);
        return;
    }

    // Append number of copies
    formData.append('copies', document.getElementById('copies').value);

    try {
        const response = await fetch('/books', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: formData
        });
        const data = await response.json();
        if (data.success) {
            showToast(data.message, 3000);
            form.reset();
            coverPreview.style.display = 'none';
            coverPlaceholder.style.display = 'block';
            // Reset multiple select
            genreSelect.selectedIndex = 0;
        } else {
            showToast(data.message || 'Book Catalog not Found!', 3000);
        }
    } catch (err) {
        console.error(err);
        showToast('Error submitting form', 3000);
    }
});

// Reset form - update to handle multiple select
document.querySelector('button[type="reset"]').addEventListener('click', () => {
    coverPreview.style.display = 'none';
    coverPlaceholder.style.display = 'block';
    genreSelect.selectedIndex = 0; // Reset multiple select
    showToast('Form cleared', 1500);
});
</script>
</body>
</html>
