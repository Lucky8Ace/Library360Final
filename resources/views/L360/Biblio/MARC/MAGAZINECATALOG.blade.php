<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library360 Magazine Cataloging Template</title>
    <link rel="stylesheet" href="{{ asset('css/MagazineCatalog.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>

    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>Library360 Magazine Cataloging Template</h1>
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
                <div class="nav-item" data-target="identification">
                    <i class="fas fa-fingerprint"></i>Identification
                </div>
                <div class="nav-item" data-target="publication">
                    <i class="fas fa-newspaper"></i>Publication Info
                </div>
                <div class="nav-item" data-target="description">
                    <i class="fas fa-book-open"></i>Physical Description
                </div>
                <div class="nav-item" data-target="notes-subjects">
                    <i class="fas fa-sticky-note"></i>Notes & Subjects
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
                                    <option value="a" selected>Language Material</option>
                                    <option value="e">Cartographic Material</option>
                                </select>
                                <div class="field-info">Leader/06</div>
                            </div>

                            <div class="form-group">
                                <label for="bibLevel" class="required">Bibliographic Level</label>
                                <select id="bibLevel" required>
                                    <option value="">-- Select Level --</option>
                                    <option value="s" selected>Serial</option>
                                    <option value="m">Monograph/Item</option>
                                </select>
                                <div class="field-info">Leader/07: Must be 's' for serials</div>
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
                                <div class="field-info">008/07-10: Start year</div>
                            </div>

                            <div class="form-group">
                                <label for="frequency" class="required">Frequency</label>
                                <select id="frequency" required>
                                    <option value="">-- Select Frequency --</option>
                                    <option value="a">Annual</option>
                                    <option value="b">Bimonthly</option>
                                    <option value="c">Semiweekly</option>
                                    <option value="d">Daily</option>
                                    <option value="e">Biweekly</option>
                                    <option value="f">Semiannual</option>
                                    <option value="g">Biennial</option>
                                    <option value="h">Triennial</option>
                                    <option value="i">Three times a week</option>
                                    <option value="j">Three times a month</option>
                                    <option value="k">Continuously updated</option>
                                    <option value="m">Monthly</option>
                                    <option value="q">Quarterly</option>
                                    <option value="s">Semimonthly</option>
                                    <option value="t">Three times a year</option>
                                    <option value="u">Unknown</option>
                                    <option value="w">Weekly</option>
                                </select>
                                <div class="field-info">008/18: Frequency code</div>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="regularity" class="required">Regularity</label>
                                <select id="regularity" required>
                                    <option value="">-- Select Regularity --</option>
                                    <option value="a">Regular</option>
                                    <option value="b">Normalized irregular</option>
                                    <option value="c">Irregular</option>
                                    <option value="u">Unknown</option>
                                </select>
                                <div class="field-info">008/19: Regularity code</div>
                            </div>

                            <div class="form-group">
                                <label for="formOfItem" class="required">Form of Item</label>
                                <select id="formOfItem" required>
                                    <option value="">-- Select Form --</option>
                                    <option value="a">Microfilm</option>
                                    <option value="b">Microfiche</option>
                                    <option value="c">Microopaque</option>
                                    <option value="d">Large print</option>
                                    <option value="f">Braille</option>
                                    <option value="o">Online</option>
                                    <option value="q" selected>Direct electronic</option>
                                    <option value="r">Regular print reproduction</option>
                                    <option value="s">Electronic</option>
                                    <option value="|">No specified type</option>
                                </select>
                                <div class="field-info">008/23: Form of item code</div>
                            </div>
                        </div>
                    </div>

                    <!-- Identification Fields Section -->
                    <div class="form-section" id="identification">
                        <h2><i class="fas fa-fingerprint"></i>Identification Fields</h2>

                        <div class="form-group">
                            <label for="issn" class="required">ISSN (022)</label>
                            <input type="text" id="issn" placeholder="e.g., 1234-5678" required>
                            <div class="field-info">International Standard Serial Number</div>
                        </div>

                        <div class="form-group">
                            <label for="keyTitle" class="required">Key Title (222)</label>
                            <input type="text" id="keyTitle" placeholder="Key title as assigned by ISSN Center" required>
                            <div class="field-info">Must match the title in field 245</div>
                        </div>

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
                            <input type="text" id="statementOfResponsibility" placeholder="Corporate author, editor, etc.">
                            <div class="field-info">Subfield $c: Statement of responsibility</div>
                        </div>

                        <div class="form-group">
                            <label for="variantTitles">Varying Form of Title (246)</label>
                            <textarea id="variantTitles" placeholder="Different forms of title (one per line)"></textarea>
                            <div class="field-info">Cover titles, spine titles, earlier titles, etc.</div>
                        </div>
                    </div>

                    <!-- Publication Information Section -->
                    <div class="form-section" id="publication">
                        <h2><i class="fas fa-newspaper"></i>Publication Information</h2>

                        <div class="form-group">
                            <label for="publicationInfo" class="required">Publication Information (264)</label>
                            <input type="text" id="publicationInfo" placeholder="Place : Publisher, Year" required>
                            <div class="field-info">Format: Place : Publisher, Year</div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="currentFrequency" class="required">Current Frequency (310)</label>
                                <input type="text" id="currentFrequency" placeholder="e.g., Monthly" required>
                                <div class="field-info">Current publication frequency</div>
                            </div>

                            <div class="form-group">
                                <label for="formerFrequency">Former Frequency (321)</label>
                                <input type="text" id="formerFrequency" placeholder="e.g., Weekly, 1990-1999">
                                <div class="field-info">Former publication frequency with dates</div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="numbering" class="required">Numbering (362)</label>
                            <input type="text" id="numbering" placeholder="e.g., Vol. 1, no. 1 (Feb. 1925)-" required>
                            <div class="field-info">Dates of publication and/or volume designation</div>
                        </div>
                    </div>

                    <!-- Physical Description Section -->
                    <div class="form-section" id="description">
                        <h2><i class="fas fa-book-open"></i>Physical Description</h2>

                        <div class="form-group">
                            <label for="physicalDescription" class="required">Physical Description (300)</label>
                            <input type="text" id="physicalDescription" placeholder="e.g., volumes : illustrations ; 28 cm" required>
                            <div class="field-info">Extent, dimensions, illustrations</div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="contentType">Content Type (336)</label>
                                <input type="text" id="contentType" value="text" readonly>
                                <div class="field-info">RDA Content Type</div>
                            </div>

                            <div class="form-group">
                                <label for="mediaType">Media Type (337)</label>
                                <input type="text" id="mediaType" value="unmediated" readonly>
                                <div class="field-info">RDA Media Type</div>
                            </div>

                            <div class="form-group">
                                <label for="carrierType">Carrier Type (338)</label>
                                <input type="text" id="carrierType" value="volume" readonly>
                                <div class="field-info">RDA Carrier Type</div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="illustrations">Illustrations (008/18-21)</label>
                            <select id="illustrations" multiple>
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
                            <div class="field-info">Hold Ctrl/Cmd to select multiple options</div>
                        </div>
                    </div>

                    <!-- Notes & Subjects Section -->
                    <div class="form-section" id="notes-subjects">
                        <h2><i class="fas fa-sticky-note"></i>Notes & Subjects</h2>

                        <div class="form-group">
                            <label for="summary">Summary/Abstract (520)</label>
                            <textarea id="summary" placeholder="Brief description of magazine content"></textarea>
                        </div>

                        <div class="form-group">
                            <label for="generalNotes">General Notes (500)</label>
                            <textarea id="generalNotes" placeholder="Any additional notes about the magazine"></textarea>
                        </div>

                        <div class="form-group">
                            <label for="numberingPeculiarities">Numbering Peculiarities Note (515)</label>
                            <textarea id="numberingPeculiarities" placeholder="e.g., Some issues lack numbering"></textarea>
                        </div>

                        <div class="form-group">
                            <label for="subjects">Subject Headings (6XX)</label>
                            <textarea id="subjects" placeholder="Enter one subject per line (LCSH format)"></textarea>
                            <div class="field-info">One subject per line. Use authorized Library of Congress Subject Headings.</div>
                        </div>

                        <div class="form-group">
                            <label for="genreForm">Genre/Form Heading (655)</label>
                            <input type="text" id="genreForm" value="Periodicals" readonly>
                            <div class="field-info">Standard genre term for magazines</div>
                        </div>

                        <div class="form-group">
                            <label for="precedingEntry">Preceding Entry (780)</label>
                            <input type="text" id="precedingEntry" placeholder="Title this magazine continued from">
                            <div class="field-info">Title and ISSN of immediately preceding entry</div>
                        </div>

                        <div class="form-group">
                            <label for="succeedingEntry">Succeeding Entry (785)</label>
                            <input type="text" id="succeedingEntry" placeholder="Title this magazine continued as">
                            <div class="field-info">Title and ISSN of immediately succeeding entry</div>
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
                            <i class="fas fa-save"></i> Save Magazine Record
                        </button>
                        <button type="reset" class="btn btn-reset">
                            <i class="fas fa-times"></i> Clear Form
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
                'identification': 2,
                'publication': 3,
                'description': 4,
                'notes-subjects': 5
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
            alert('Magazine catalog record saved successfully!');
            // Here you would typically collect the form data and send it to your backend
        });

        // Set default values for serial-specific fields
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('recordType').value = 'a';
            document.getElementById('bibLevel').value = 's';
            document.getElementById('formOfItem').value = 'q';
        });
    </script>
</body>
</html>
