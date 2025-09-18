<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Advanced Search | FEU Library System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/css/advanceSearch.css">
    <style>

    </style>
</head>
<body>
    <div class="container">
        <header>
            <div class="header-content">
                <div class="logo">
                    <i class="fas fa-book-reader logo-icon"></i>
                    <div>
                        <h1>FEU Library Advanced Search</h1>
                        <p class="description">Find resources with precision using our advanced search tools</p>
                    </div>
                </div>
            </div>
        </header>

        <form class="search-form">
            <div class="form-grid">
                <!-- Basic Information -->
                <div class="form-section">
                    <h3 class="section-title"><i class="fas fa-info-circle"></i> Basic Information</h3>

                    <div class="search-field">
                        <label for="keywords">Keywords</label>
                        <input type="text" id="keywords" placeholder="Enter search terms">
                    </div>

                    <div class="search-field">
                        <label for="title">Title</label>
                        <input type="text" id="title" placeholder="Book title">
                    </div>

                    <div class="search-field">
                        <label for="author">Author</label>
                        <input type="text" id="author" placeholder="Author name">
                    </div>
                </div>

                <!-- Publication Details -->
                <div class="form-section">
                    <h3 class="section-title"><i class="fas fa-book"></i> Publication Details</h3>

                    <div class="search-field">
                        <label for="isbn">ISBN/ISSN</label>
                        <input type="text" id="isbn" placeholder="ISBN or ISSN">
                    </div>

                    <div class="search-field">
                        <label for="publisher">Publisher</label>
                        <input type="text" id="publisher" placeholder="Publisher name">
                    </div>

                    <div class="search-field">
                        <label for="publication-year">Publication Year</label>
                        <div style="display: flex; gap: 10px;">
                            <input type="number" id="year-from" placeholder="From" min="1800" max="2030">
                            <input type="number" id="year-to" placeholder="To" min="1800" max="2030">
                        </div>
                    </div>
                </div>

                <!-- Physical Attributes -->
                <div class="form-section">
                    <h3 class="section-title"><i class="fas fa-cube"></i> Physical Attributes</h3>

                    <div class="search-field">
                        <label for="item-type">Item Type</label>
                        <select id="item-type">
                            <option value="">Any type</option>
                            <option value="book">Book</option>
                            <option value="journal">Journal</option>
                            <option value="magazine">Magazine</option>
                            <option value="audiobook">Audiobook</option>
                            <option value="ebook">eBook</option>
                            <option value="thesis">Thesis</option>
                            <option value="dvd">DVD</option>
                        </select>
                    </div>

                    <div class="search-field">
                        <label for="language">Language</label>
                        <select id="language">
                            <option value="">Any language</option>
                            <option value="english">English</option>
                            <option value="filipino">Filipino</option>
                            <option value="spanish">Spanish</option>
                            <option value="chinese">Chinese</option>
                        </select>
                    </div>
                </div>

                <!-- Availability & Location -->
                <div class="form-section">
                    <h3 class="section-title"><i class="fas fa-map-marker-alt"></i> Availability & Location</h3>

                    <div class="search-field">
                        <label for="location">Collection/Location</label>
                        <select id="location">
                            <option value="">Any location</option>
                            <option value="reference">Reference Section</option>
                            <option value="circulation">Circulation Collection</option>
                            <option value="children">Children's Section</option>
                            <option value="periodicals">Periodicals Section</option>
                            <option value="thesis">Thesis Section</option>
                        </select>
                    </div>

                    <div class="search-field">
                        <label>Availability</label>
                        <div class="checkbox-group">
                            <div class="checkbox-item">
                                <input type="checkbox" id="available">
                                <label for="available" style="font-weight: normal;">Currently available</label>
                            </div>
                            <div class="checkbox-item">
                                <input type="checkbox" id="new">
                                <label for="new" style="font-weight: normal;">New arrivals</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Toggle for advanced options -->
            <input type="checkbox" id="toggle-advanced">
            <label for="toggle-advanced" class="toggle-advanced">
                Show Advanced Options <i class="fas fa-chevron-down"></i>
            </label>

            <!-- Advanced Options -->
            <div class="advanced-options">
                <div class="form-grid">
                    <div class="form-section">
                        <h3 class="section-title"><i class="fas fa-cog"></i> Search Options</h3>

                        <div class="search-field">
                            <label for="search-mode">Search Mode</label>
                            <select id="search-mode">
                                <option value="and">All terms (AND)</option>
                                <option value="or">Any term (OR)</option>
                                <option value="phrase">As phrase</option>
                            </select>
                        </div>

                        <div class="search-field">
                            <label for="results-sort">Sort Results By</label>
                            <select id="results-sort">
                                <option value="relevance">Relevance</option>
                                <option value="title">Title</option>
                                <option value="author">Author</option>
                                <option value="date-new">Publication Date (newest first)</option>
                                <option value="date-old">Publication Date (oldest first)</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-section">
                        <h3 class="section-title"><i class="fas fa-filter"></i> Additional Filters</h3>

                        <div class="search-field">
                            <label for="subject">Subject</label>
                            <input type="text" id="subject" placeholder="Subject terms">
                        </div>

                        <div class="search-field">
                            <label for="call-number">Call Number</label>
                            <input type="text" id="call-number" placeholder="Call number">
                        </div>
                    </div>
                </div>
            </div>

            <div class="buttons">
                <button type="submit" class="search-btn">
                    <i class="fas fa-search"></i> Search
                </button>
                <button type="reset" class="reset-btn">
                    <i class="fas fa-redo"></i> Reset
                </button>
            </div>
        </form>

        <div class="footer">
            <p>© 2023 FEU Library Management System | Providing access to knowledge since 1928</p>
        </div>
    </div>

    <script>
        // Simple JavaScript to enhance form functionality
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form');

            // Form submission handler
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                alert('Searching library resources...');
                // In a real application, this would submit the search to the server
            });

            // Reset form handler
            form.addEventListener('reset', function() {
                setTimeout(() => {
                    alert('Form has been reset');
                }, 100);
            });

            // Advanced options toggle
            const toggle = document.getElementById('toggle-advanced');
            toggle.addEventListener('change', function() {
                const label = document.querySelector('.toggle-advanced i');
                if (this.checked) {
                    label.style.transform = 'rotate(180deg)';
                } else {
                    label.style.transform = 'rotate(0deg)';
                }
            });
        });
    </script>
</body>
</html>
