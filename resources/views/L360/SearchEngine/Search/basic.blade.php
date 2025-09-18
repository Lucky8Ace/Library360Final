<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple Search | FEU Library</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
      <link rel="stylesheet" href="/css/simplesearch.css">
    <style>

    </style>
</head>
<body>
    <div class="container">
        <header>
            <div class="logo">
                <i class="fas fa-book-reader logo-icon"></i>
                <h1>FEU Library Search</h1>
            </div>
            <p class="description">Find books, articles, and other resources in the FEU Library collection</p>
        </header>

        <div class="search-box">
            <form class="search-form">
                <div class="search-row">
                    <div class="search-input">
                        <input type="text" placeholder="Enter keywords, title, author, or ISBN..." id="search-query">
                        <div class="search-icon">
                            <i class="fas fa-search"></i>
                        </div>
                        <div class="suggestions">
                            <div class="suggestion-item">Introduction to Psychology</div>
                            <div class="suggestion-item">History of the Philippines</div>
                            <div class="suggestion-item">Java Programming</div>
                            <div class="suggestion-item">Mathematics for Engineering</div>
                            <div class="suggestion-item">Contemporary Art</div>
                        </div>
                    </div>
                    <select id="search-type">
                        <option value="keyword">Keyword</option>
                        <option value="title">Title</option>
                        <option value="author">Author</option>
                        <option value="subject">Subject</option>
                        <option value="isbn">ISBN/ISSN</option>
                    </select>
                    <button type="submit" class="search-btn">
                        <i class="fas fa-search"></i> Search
                    </button>
                </div>
            </form>

            <div class="advanced-toggle">
                <a href="#" class="advanced-link">
                    <i class="fas fa-cog"></i> Advanced Search Options
                </a>
            </div>
        </div>

        <div class="quick-links">
            <div class="quick-link-card">
                <div class="quick-link-icon">
                    <i class="fas fa-fire"></i>
                </div>
                <div class="quick-link-title">Popular Titles</div>
                <div class="quick-link-desc">Most borrowed books this month</div>
            </div>

            <div class="quick-link-card">
                <div class="quick-link-icon">
                    <i class="fas fa-star"></i>
                </div>
                <div class="quick-link-title">New Arrivals</div>
                <div class="quick-link-desc">Recently added to our collection</div>
            </div>

            <div class="quick-link-card">
                <div class="quick-link-icon">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <div class="quick-link-title">Research Help</div>
                <div class="quick-link-desc">Resources for your academic work</div>
            </div>

            <div class="quick-link-card">
                <div class="quick-link-icon">
                    <i class="fas fa-desktop"></i>
                </div>
                <div class="quick-link-title">E-Resources</div>
                <div class="quick-link-desc">Access online databases and journals</div>
            </div>
        </div>
    </div>

    <footer>
        <div class="footer-content">
            <div>© 2023 FEU Library Management System</div>
            <div class="footer-links">
                <a href="#">Help</a>
                <a href="#">Contact</a>
                <a href="#">Privacy</a>
                <a href="#">Terms</a>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form');
            const searchInput = document.getElementById('search-query');
            const suggestions = document.querySelector('.suggestions');
            const suggestionItems = document.querySelectorAll('.suggestion-item');

            // Form submission handler
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                const query = searchInput.value.trim();
                const searchType = document.getElementById('search-type').value;

                if (query === '') {
                    alert('Please enter a search term');
                    searchInput.focus();
                    return;
                }

                // In a real application, this would submit the search
                alert(`Searching for: ${query} in ${searchType} field`);
            });

            // Suggestion selection
            suggestionItems.forEach(item => {
                item.addEventListener('click', function() {
                    searchInput.value = this.textContent;
                    suggestions.style.display = 'none';
                });
            });

            // Show suggestions when input is focused
            searchInput.addEventListener('focus', function() {
                if (this.value.length >= 2) {
                    suggestions.style.display = 'block';
                }
            });

            // Hide suggestions when clicking outside
            document.addEventListener('click', function(e) {
                if (!searchInput.contains(e.target) && !suggestions.contains(e.target)) {
                    suggestions.style.display = 'none';
                }
            });

            // Show suggestions as user types
            searchInput.addEventListener('input', function() {
                if (this.value.length >= 2) {
                    suggestions.style.display = 'block';
                } else {
                    suggestions.style.display = 'none';
                }
            });
        });
    </script>
</body>
</html>
