<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library360 MARC21 Book Cataloging Template</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/BookCatalog.css') }}">
    <style>
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>Library360 Book Cataloging Template</h1>
        </header>

        <div class="progress-bar">
            <div class="progress-step completed" id="step-1">1</div>
            <div class="progress-step active" id="step-2">2</div>
            <div class="progress-step" id="step-3">3</div>
            <div class="progress-step" id="step-4">4</div>
            <div class="progress-step" id="step-5">5</div>
        </div>

        <div class="form-sections">
            <div class="section-nav">
                <h3>Cataloging Sections</h3>
                <div class="nav-item active" data-target="fixed-fields">
                    <i class="fas fa-code"></i>Fixed Fields
                </div>
                <div class="nav-item" data-target="descriptive">
                    <i class="fas fa-book"></i>Descriptive Fields
                </div>
                <div class="nav-item" data-target="access-points">
                    <i class="fas fa-key"></i>Access Points
                </div>
                <div class="nav-item" data-target="notes">
                    <i class="fas fa-sticky-note"></i>Notes
                </div>
                <div class="nav-item" data-target="holdings">
                    <i class="fas fa-barcode"></i>Holdings
                </div>
            </div>

            <div class="form-content">
                <form id="cataloging-form">
                    <!-- Fixed Fields Section -->
                    <div class="form-section active" id="fixed-fields">
                        <h2><i class="fas fa-code"></i>Fixed Fields (Leader & 008)</h2>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="recordType" class="required">Type of Record</label>
                                <select id="recordType" required>
                                    <option value="">-- Select Type --</option>
                                    <option value="a">Language Material</option>
                                    <option value="e">Cartographic Material</option>
                                    <option value="t">Manuscript Language Material</option>
                                </select>
                                <div class="field-info">Leader/06</div>
                            </div>

                            <div class="form-group">
                                <label for="bibLevel" class="required">Bibliographic Level</label>
                                <select id="bibLevel" required>
                                    <option value="">-- Select Level --</option>
                                    <option value="m">Monograph/Item</option>
                                    <option value="s">Serial</option>
                                    <option value="a">Monographic Part</option>
                                </select>
                                <div class="field-info">Leader/07</div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="pubCountry" class="required">Country of Publication</label>
                            <input type="text" id="pubCountry" placeholder="e.g., enk, cau" maxlength="3" required>
                            <div class="field-info">008/15-17: 3-character code</div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="pubDate" class="required">Publication Date</label>
                                <input type="number" id="pubDate" min="1000" max="2100" required>
                                <div class="field-info">008/07-10: Year</div>
                            </div>

                            <div class="form-group">
                                <label for="language" class="required">Language</label>
                                <input type="text" id="language" placeholder="e.g., eng, fre" maxlength="3" required>
                                <div class="field-info">008/35-37: 3-character code</div>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="targetAudience" class="required">Target Audience</label>
                                <select id="targetAudience" required>
                                    <option value="">-- Select Audience --</option>
                                    <option value="a">Preschool</option>
                                    <option value="b">Primary</option>
                                    <option value="c">Pre-adolescent</option>
                                    <option value="d">Adolescent</option>
                                    <option value="e">Adult</option>
                                    <option value="f">Specialized</option>
                                    <option value="g">General</option>
                                    <option value="j">Juvenile</option>
                                </select>
                                <div class="field-info">008/22: Audience code</div>
                            </div>

                            <div class="form-group">
                                <label for="illustrations">Illustrations</label>
                                <select id="illustrations">
                                    <option value="">-- Select if applicable --</option>
                                    <option value="a">Illustrations</option>
                                    <option value="b">Maps</option>
                                    <option value="c">Portraits</option>
                                    <option value="d">Charts</option>
                                    <option value="e">Plans</option>
                                    <option value="f">Plates</option>
                                    <option value="g">Music</option>
                                    <option value="h">Facsimiles</option>
                                    <option value="i">Coats of arms</option>
                                    <option value="j">Genealogical tables</option>
                                    <option value="k">Forms</option>
                                    <option value="l">Samples</option>
                                    <option value="m">Phonodisc, phonowire, etc.</option>
                                    <option value="o">Photographs</option>
                                    <option value="p">Illuminations</option>
                                </select>
                                <div class="field-info">008/18-21: Illustration codes</div>
                            </div>
                        </div>
                    </div>

                    <!-- Descriptive Fields Section -->
                    <div class="form-section" id="descriptive">
                        <h2><i class="fas fa-book"></i>Descriptive Fields</h2>

                        <div class="form-group">
                            <label for="title" class="required">Title Statement (245)</label>
                            <input type="text" id="title" placeholder="Main title" required>
                            <div class="field-info">Subfield $a: Main title</div>
                        </div>

                        <div class="form-group">
                            <label for="remainderTitle">Remainder of Title</label>
                            <input type="text" id="remainderTitle" placeholder="Remainder of title">
                            <div class="field-info">Subfield $b: Remainder of title</div>
                        </div>

                        <div class="form-group">
                            <label for="statementOfResponsibility">Statement of Responsibility</label>
                            <input type="text" id="statementOfResponsibility" placeholder="Author/creator information">
                            <div class="field-info">Subfield $c: Statement of responsibility</div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="edition">Edition Statement (250)</label>
                                <input type="text" id="edition" placeholder="e.g., First edition">
                            </div>

                            <div class="form-group">
                                <label for="isbn" class="required">ISBN (020)</label>
                                <input type="text" id="isbn" placeholder="10 or 13-digit ISBN" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="publicationInfo" class="required">Publication Information (264)</label>
                            <input type="text" id="publicationInfo" placeholder="Place : Publisher, Year" required>
                            <div class="field-info">Format: Place : Publisher, Year</div>
                        </div>

                        <div class="form-group">
                            <label for="physicalDescription" class="required">Physical Description (300)</label>
                            <input type="text" id="physicalDescription" placeholder="e.g., 300 pages : illustrations ; 24 cm" required>
                            <div class="field-info">Extent, dimensions, illustrations</div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="contentType">Content Type (336)</label>
                                <input type="text" id="contentType" placeholder="e.g., text">
                                <div class="field-info">RDA Content Type</div>
                            </div>

                            <div class="form-group">
                                <label for="mediaType">Media Type (337)</label>
                                <input type="text" id="mediaType" placeholder="e.g., unmediated">
                                <div class="field-info">RDA Media Type</div>
                            </div>

                            <div class="form-group">
                                <label for="carrierType">Carrier Type (338)</label>
                                <input type="text" id="carrierType" placeholder="e.g., volume">
                                <div class="field-info">RDA Carrier Type</div>
                            </div>
                        </div>
                    </div>

                    <!-- Access Points Section -->
                    <div class="form-section" id="access-points">
                        <h2><i class="fas fa-key"></i>Access Points</h2>

                        <div class="form-group">
                            <label for="mainEntry" class="required">Main Entry (1XX)</label>
                            <input type="text" id="mainEntry" placeholder="Primary author/creator" required>
                            <div class="field-info">Personal (100) or corporate (110) name</div>
                        </div>

                        <div class="form-group">
                            <label for="subjects">Subject Headings (6XX)</label>
                            <textarea id="subjects" placeholder="Enter one subject per line"></textarea>
                            <div class="field-info">One subject per line. Use authorized headings.</div>
                        </div>

                        <div class="form-group">
                            <label for="addedEntries">Added Entries (7XX)</label>
                            <textarea id="addedEntries" placeholder="Other contributors"></textarea>
                            <div class="field-info">Editors, illustrators, translators, etc.</div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="seriesTitle">Series Title (490)</label>
                                <input type="text" id="seriesTitle" placeholder="Series title">
                            </div>

                            <div class="form-group">
                                <label for="seriesStatement">Series Statement (830)</label>
                                <input type="text" id="seriesStatement" placeholder="Series added entry">
                            </div>
                        </div>
                    </div>

                    <!-- Notes Section -->
                    <div class="form-section" id="notes">
                        <h2><i class="fas fa-sticky-note"></i>Notes</h2>

                        <div class="form-group">
                            <label for="summary">Summary/Abstract (520)</label>
                            <textarea id="summary" placeholder="Brief description of content"></textarea>
                        </div>

                        <div class="form-group">
                            <label for="generalNotes">General Notes (500)</label>
                            <textarea id="generalNotes" placeholder="Any additional notes"></textarea>
                        </div>

                        <div class="form-group">
                            <label for="bibliographyNote">Bibliography Note (504)</label>
                            <textarea id="bibliographyNote" placeholder="Bibliography information"></textarea>
                        </div>

                        <div class="form-group">
                            <label for="contentsNote">Contents Note (505)</label>
                            <textarea id="contentsNote" placeholder="Table of contents"></textarea>
                        </div>
                    </div>

                    <!-- Holdings Section -->
                    <div class="form-section" id="holdings">
                        <h2><i class="fas fa-barcode"></i>Holdings Information</h2>

                        <div class="form-group">
                            <label for="barcode" class="required">Barcode</label>
                            <input type="text" id="barcode" placeholder="Item barcode" required>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="callNumber" class="required">Call Number</label>
                                <input type="text" id="callNumber" placeholder="Classification + Cutter" required>
                            </div>

                            <div class="form-group">
                                <label for="shelvingLocation" class="required">Shelving Location</label>
                                <input type="text" id="shelvingLocation" placeholder="e.g., Stacks, Reference" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="library" class="required">Library</label>
                                <input type="text" id="library" placeholder="Owning library" required>
                            </div>

                            <div class="form-group">
                                <label for="collection" class="required">Collection</label>
                                <input type="text" id="collection" placeholder="Collection code" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="itemType" class="required">Item Type</label>
                                <select id="itemType" required>
                                    <option value="">-- Select Item Type --</option>
                                    <option value="book">Book</option>
                                    <option value="reference">Reference</option>
                                    <option value="large-print">Large Print</option>
                                    <option value="special-collection">Special Collection</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="circulationRule">Circulation Rule</label>
                                <select id="circulationRule">
                                    <option value="">-- Select Rule --</option>
                                    <option value="standard">Standard Loan</option>
                                    <option value="short">Short Loan</option>
                                    <option value="non-circulating">Non-Circulating</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="btn-container">
                        <button type="button" class="btn btn-secondary" id="prev-btn">
                            <i class="fas fa-arrow-left"></i> Previous
                        </button>
                        <button type="button" class="btn btn-secondary" id="next-btn">
                            Next <i class="fas fa-arrow-right"></i>
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Save
                        </button>
                        <button type="reset" class="btn btn-reset">
                            <i class="fas fa-times"></i> Clear
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <button class="theme-toggle" id="theme-toggle">
            <i class="fas fa-moon"></i>
        </button>
    </div>

    <script>
        // Theme toggle functionality
        const themeToggle = document.getElementById('theme-toggle');
        const themeIcon = themeToggle.querySelector('i');

        themeToggle.addEventListener('click', () => {
            document.documentElement.classList.toggle('day-mode');
            if (document.documentElement.classList.contains('day-mode')) {
                themeIcon.classList.remove('fa-moon');
                themeIcon.classList.add('fa-sun');
                localStorage.setItem('theme', 'light');
            } else {
                themeIcon.classList.remove('fa-sun');
                themeIcon.classList.add('fa-moon');
                localStorage.setItem('theme', 'dark');
            }
        });

        // Check for saved theme preference
        if (localStorage.getItem('theme') === 'light') {
            document.documentElement.classList.add('day-mode');
            themeIcon.classList.remove('fa-moon');
            themeIcon.classList.add('fa-sun');
        }

        // Section navigation
        const navItems = document.querySelectorAll('.nav-item');
        const formSections = document.querySelectorAll('.form-section');

        navItems.forEach(item => {
            item.addEventListener('click', () => {
                const target = item.getAttribute('data-target');

                // Update active nav item
                navItems.forEach(navItem => navItem.classList.remove('active'));
                item.classList.add('active');

                // Show corresponding section
                formSections.forEach(section => {
                    section.classList.remove('active');
                    if (section.id === target) {
                        section.classList.add('active');
                    }
                });

                // Update progress bar
                updateProgressBar(target);
            });
        });

        // Progress bar update
        function updateProgressBar(sectionId) {
            const steps = {
                'fixed-fields': 1,
                'descriptive': 2,
                'access-points': 3,
                'notes': 4,
                'holdings': 5
            };

            const currentStep = steps[sectionId];

            // Update progress steps
            for (let i = 1; i <= 5; i++) {
                const step = document.getElementById(`step-${i}`);
                if (i < currentStep) {
                    step.classList.add('completed');
                    step.classList.remove('active');
                } else if (i === currentStep) {
                    step.classList.add('active');
                    step.classList.remove('completed');
                } else {
                    step.classList.remove('active', 'completed');
                }
            }
        }

        // Next/Previous buttons
        const nextBtn = document.getElementById('next-btn');
        const prevBtn = document.getElementById('prev-btn');

        nextBtn.addEventListener('click', () => {
            const currentSection = document.querySelector('.form-section.active');
            const currentNavItem = document.querySelector('.nav-item.active');
            const nextNavItem = currentNavItem.nextElementSibling;

            if (nextNavItem && nextNavItem.classList.contains('nav-item')) {
                nextNavItem.click();
            }
        });

        prevBtn.addEventListener('click', () => {
            const currentSection = document.querySelector('.form-section.active');
            const currentNavItem = document.querySelector('.nav-item.active');
            const prevNavItem = currentNavItem.previousElementSibling;

            if (prevNavItem && prevNavItem.classList.contains('nav-item')) {
                prevNavItem.click();
            }
        });

        // Form submission
        document.getElementById('cataloging-form').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Catalog record saved successfully!');
            // Here you would typically collect the form data and send it to your backend
        });
    </script>
</body>
</html>
