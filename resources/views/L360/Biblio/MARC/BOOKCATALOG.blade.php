<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library360 MARC21 Book Cataloging Template</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/BookCatalog.css') }}">
    <style>
        .message {
            padding: 10px;
            margin: 10px 0;
            border-radius: 4px;
            display: none;
        }
        .success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .marc-field-info {
            font-size: 0.85em;
            color: #666;
            margin-top: 4px;
            font-style: italic;
        }


/* Success Modal Styles - MATCHING UI */
.success-modal {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.9); /* Solid dark overlay */
}

.modal-content {
    background: var(--card-bg);
    margin: 15% auto;
    padding: 30px;
    border-radius: var(--border-radius);
    width: 90%;
    max-width: 500px;
    box-shadow: var(--shadow-lg);
    border: 1px solid var(--border-color);
    text-align: center;
    color: var(--text-primary);
    position: relative;
}

.modal-content h3 {
    color: var(--text-primary);
    margin-bottom: 15px;
    font-size: 1.5rem;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
}

.modal-content h3 i {
    color: var(--success);
}

.modal-content p {
    color: var(--text-secondary);
    margin-bottom: 25px;
    line-height: 1.5;
    font-size: 1.1rem;
}

.modal-buttons {
    display: flex;
    gap: 15px;
    justify-content: center;
    flex-wrap: wrap;
}

.modal-btn {
    padding: 12px 24px;
    border: none;
    border-radius: var(--border-radius);
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-width: 180px;
}

.modal-btn-primary {
    background: linear-gradient(90deg, var(--accent), var(--accent-2));
    color: white;
}

.modal-btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow);
    background: linear-gradient(90deg, var(--accent-2), var(--accent));
}

.modal-btn-secondary {
    background: var(--card-bg-secondary);
    color: var(--text-primary);
    border: 1px solid var(--border-color);
}

.modal-btn-secondary:hover {
    background: var(--card-bg);
    transform: translateY(-2px);
    border-color: var(--accent);
}


.home-btn {
    position: absolute;
    top: 20px;
    right: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: var(--card-bg-secondary);
    color: var(--text-secondary);
    border: 1px solid var(--border-color);
    text-decoration: none;
    transition: all 0.3s ease;
    cursor: pointer;
}

.home-btn:hover {
    background: var(--accent);
    color: white;
    border-color: var(--accent);
    transform: scale(1.1);
    box-shadow: var(--shadow);
}

.home-btn i {
    font-size: 1.1rem;
}

/* Make sure header has relative positioning */
header {
    position: relative;
    text-align: center;
    padding: 20px 0;
}


/* Book to Live Button */
.book-live-section {
    margin: 40px 0 20px 0;
    text-align: center;
}

.book-live-btn {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 12px 24px;
    border: 1px solid var(--border-color);
    border-radius: var(--border-radius);
    background: var(--card-bg-secondary);
    color: var(--text-primary);
    font-size: 0.95rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s ease;
}

.book-live-btn:hover {
    background: var(--accent);
    color: white;
    border-color: var(--accent);
    transform: translateY(-2px);
    box-shadow: var(--shadow);
}

.book-live-btn i {
    font-size: 1rem;
}

    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>Library360 Book Cataloging Template</h1>
            <a href="/librarian-dashboard" class="home-btn" title="Go to Dashboard">
                <i class="fas fa-home"></i>
            </a>
        </header>

        <div class="message" id="message"></div>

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


                <div class="book-live-section">
                    <button type="button" class="book-live-btn" id="bookToLiveBtn">
                        <i class="fas fa-broadcast-tower"></i>
                        Book to Live
                    </button>
                </div>

            </div>

            <div class="form-content">
                <form id="cataloging-form" action="/catalog" method="POST">
                    @csrf
                    <!-- Fixed Fields Section -->
                    <div class="form-section active" id="fixed-fields">
                        <h2><i class="fas fa-code"></i>Fixed Fields (Leader & 008)</h2>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="recordType" class="required">Type of Record</label>
                                <select id="recordType" name="fixed_fields[record_type]" required>
                                    <option value="">-- Select Type --</option>
                                    <option value="Language Material">Language Material</option>
                                    <option value="Cartographic Material<">Cartographic Material</option>
                                    <option value="Manuscript Language Material">Manuscript Language Material</option>
                                </select>
                                <div class="field-info">Leader/06</div>
                            </div>

                            <div class="form-group">
                                <label for="bibLevel" class="required">Bibliographic Level</label>
                                <select id="bibLevel" name="fixed_fields[bibliographic_level]" required>
                                    <option value="">-- Select Level --</option>
                                    <option value="Monograph">Monograph/Item</option>
                                    <option value="Serial">Serial</option>
                                    <option value="Monographic Part">Monographic Part</option>
                                </select>
                                <div class="field-info">Leader/07</div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="pubCountry" class="required">Country of Publication</label>
                            <input type="text" id="pubCountry" name="fixed_fields[pub_country]" placeholder="e.g., enk, cau" maxlength="3" required>
                            <div class="field-info">008/15-17: 3-character code</div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="pubDate" class="required">Publication Date</label>
                                <input type="number" id="pubDate" name="fixed_fields[pub_date]" min="1000" max="2100" required>
                                <div class="field-info">008/07-10: Year</div>
                            </div>

                            <div class="form-group">
                                <label for="language" class="required">Language</label>
                                <input type="text" id="language" name="fixed_fields[language]" placeholder="e.g., eng, fre" maxlength="3" required>
                                <div class="field-info">008/35-37: 3-character code</div>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="targetAudience" class="required">Target Audience</label>
                                <select id="targetAudience" name="fixed_fields[target_audience]" required>
                                    <option value="">-- Select Audience --</option>
                                    <option value="Preschool">Preschool</option>
                                    <option value="Primary">Primary</option>
                                    <option value="Pre-adolescent">Pre-adolescent</option>
                                    <option value="Adolescent">Adolescent</option>
                                    <option value="Adult">Adult</option>
                                    <option value="Specialized">Specialized</option>
                                    <option value="General">General</option>
                                    <option value="Juvenile">Juvenile</option>
                                </select>
                                <div class="field-info">008/22: Audience code</div>
                            </div>

                            <div class="form-group">
                                <label for="illustrations">Illustrations</label>
                                <select id="illustrations" name="fixed_fields[illustrations]">
                                    <option value="">-- Select if applicable --</option>
                                    <option value="Illustrations">Illustrations</option>
                                    <option value="Maps">Maps</option>
                                    <option value="Portraits">Portraits</option>
                                    <option value="Charts">Charts</option>
                                    <option value="Plans">Plans</option>
                                    <option value="Plans">Plans</option>
                                    <option value="Music">Music</option>
                                    <option value="Facsimiles">Facsimiles</option>
                                    <option value="Coats of arms">Coats of arms</option>
                                    <option value="Genealogical tables">Genealogical tables</option>
                                    <option value="Forms">Forms</option>
                                    <option value="Samples">Samples</option>
                                    <option value="Phonodisc, phonowire, etc">Phonodisc, phonowire, etc.</option>
                                    <option value="Photographs">Photographs</option>
                                    <option value="Illuminations">Illuminations</option>
                                </select>
                                <div class="field-info">008/18-21: Illustration codes</div>
                            </div>
                        </div>
                    </div>

                    <!-- Descriptive Fields Section -->
                    <div class="form-section" id="descriptive">
                        <h2><i class="fas fa-book"></i>Descriptive Fields</h2>

                        <!-- Control Number (001) -->
                        <div class="form-group">
                            <label for="controlNumber">Control Number (001)</label>
                            <input type="text" id="controlNumber" name="descriptive_fields[control_number]" placeholder="Auto-generated by system" readonly>
                            <div class="marc-field-info">Auto-generated control number</div>
                        </div>

                        <div class="form-group">
                            <label for="title" class="required">Title Statement (245)</label>
                            <input type="text" id="title" name="descriptive_fields[title]" placeholder="Main title" required>
                            <div class="field-info">Subfield $a: Main title</div>
                        </div>

                        <div class="form-group">
                            <label for="remainderTitle">Remainder of Title (245 $b)</label>
                            <input type="text" id="remainderTitle" name="descriptive_fields[remainder_title]" placeholder="Remainder of title">
                            <div class="field-info">Subfield $b: Remainder of title</div>
                        </div>

                        <div class="form-group">
                            <label for="statementOfResponsibility" class="required">Statement of Responsibility/Authors (245 $c)</label>
                            <input type="text" id="statementOfResponsibility" name="descriptive_fields[statement_of_responsibility]" placeholder="Author/creator information" required>
                            <div class="field-info">Subfield $c: Statement of responsibility</div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="edition">Edition Statement (250)</label>
                                <input type="text" id="edition" name="descriptive_fields[edition]" placeholder="e.g., First edition, 2nd Edition">
                                <div class="marc-field-info">Edition information</div>
                            </div>

                            <div class="form-group">
                                <label for="isbn" class="required">ISBN (020)</label>
                                <input type="text" id="isbn" name="descriptive_fields[isbn]" placeholder="10 or 13-digit ISBN" required>
                                <div class="marc-field-info">International Standard Book Number</div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="publicationInfo" class="required">Publication Information (264)</label>
                            <input type="text" id="publicationInfo" name="descriptive_fields[publication_info]" placeholder="Place : Publisher, Year" required>
                            <div class="field-info">Format: Place : Publisher, Year</div>
                        </div>

                        <div class="form-group">
                            <label for="physicalDescription" class="required">Physical Description (300)</label>
                            <input type="text" id="physicalDescription" name="descriptive_fields[physical_description]" placeholder="e.g., 300 pages : illustrations ; 24 cm" required>
                            <div class="field-info">Extent, dimensions, illustrations</div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="classificationNumber">Classification Number (082)</label>
                                <input type="text" id="classificationNumber" name="descriptive_fields[classification_number]" placeholder="e.g., 005.73">
                                <div class="marc-field-info">Dewey Decimal Classification number</div>
                            </div>

                            <div class="form-group">
                                <label for="languageCode">Language Code (041)</label>
                                <input type="text" id="languageCode" name="descriptive_fields[language_code]" placeholder="e.g., eng" maxlength="3">
                                <div class="marc-field-info">3-character language code</div>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="contentType">Content Type (336)</label>
                                <input type="text" id="contentType" name="descriptive_fields[content_type]" placeholder="e.g., text">
                                <div class="field-info">RDA Content Type</div>
                            </div>

                            <div class="form-group">
                                <label for="mediaType">Media Type (337)</label>
                                <input type="text" id="mediaType" name="descriptive_fields[media_type]" placeholder="e.g., unmediated">
                                <div class="field-info">RDA Media Type</div>
                            </div>

                            <div class="form-group">
                                <label for="carrierType">Carrier Type (338)</label>
                                <input type="text" id="carrierType" name="descriptive_fields[carrier_type]" placeholder="e.g., volume">
                                <div class="field-info">RDA Carrier Type</div>
                            </div>
                        </div>
                    </div>

                    <!-- Access Points Section -->
                    <div class="form-section" id="access-points">
                        <h2><i class="fas fa-key"></i>Access Points</h2>

                        <div class="form-group">
                            <label for="mainEntry" class="required">Main Entry - Personal Name (100)</label>
                            <input type="text" id="mainEntry" name="access_points[main_entry]" placeholder="Primary author/creator" required>
                            <div class="field-info">Personal name main entry</div>
                        </div>

                        <div class="form-group">
                            <label for="subjects">Subject Headings (6XX)</label>
                            <textarea id="subjects" name="access_points[subjects]" placeholder="Enter one subject per line"></textarea>
                            <div class="field-info">One subject per line. Use authorized headings.</div>
                        </div>

                        <div class="form-group">
                            <label for="subjectAddedEntries">Subject Added Entries (650)</label>
                            <textarea id="subjectAddedEntries" name="access_points[subject_added_entries]" placeholder="Topical subject headings"></textarea>
                            <div class="marc-field-info">Topical subject headings - one per line</div>
                        </div>

                        <div class="form-group">
                            <label for="addedEntries">Added Entries (7XX)</label>
                            <textarea id="addedEntries" name="access_points[added_entries]" placeholder="Other contributors"></textarea>
                            <div class="field-info">Editors, illustrators, translators, etc.</div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="seriesTitle">Series Title (490)</label>
                                <input type="text" id="seriesTitle" name="access_points[series_title]" placeholder="Series title">
                            </div>

                            <div class="form-group">
                                <label for="seriesStatement">Series Statement (830)</label>
                                <input type="text" id="seriesStatement" name="access_points[series_statement]" placeholder="Series added entry">
                            </div>
                        </div>
                    </div>

                    <!-- Notes Section -->
                    <div class="form-section" id="notes">
                        <h2><i class="fas fa-sticky-note"></i>Notes</h2>

                        <div class="form-group">
                            <label for="summary">Summary/Abstract (520)</label>
                            <textarea id="summary" name="notes[summary]" placeholder="Brief description of content"></textarea>
                            <div class="marc-field-info">Summary or abstract of the content</div>
                        </div>

                        <div class="form-group">
                            <label for="generalNotes">General Notes (500)</label>
                            <textarea id="generalNotes" name="notes[general_notes]" placeholder="Any additional notes"></textarea>
                        </div>

                        <div class="form-group">
                            <label for="bibliographyNote">Bibliography Note (504)</label>
                            <textarea id="bibliographyNote" name="notes[bibliography_note]" placeholder="Bibliography information"></textarea>
                        </div>

                        <div class="form-group">
                            <label for="contentsNote">Contents Note (505)</label>
                            <textarea id="contentsNote" name="notes[contents_note]" placeholder="Table of contents"></textarea>
                        </div>
                    </div>

                    <!-- Holdings Section -->
                    <div class="form-section" id="holdings">
                        <h2><i class="fas fa-barcode"></i>Holdings Information</h2>

                        <div class="form-group">
                            <label for="cover_upload">Book Cover Image</label>

                            <!-- URL Input Field (optional) -->
                                <div class="form-group" style="margin-bottom: 15px;">
                                    <div class="form-group" style="margin-bottom: 15px;">
                                        <label for="cover_image">Book Cover Image URL</label>
                                        <input type="text" id="cover_image" name="cover_image" placeholder="https://example.com/book-cover.jpg" style="width: 100%; padding: 10px; border: 1px solid rgba(255,255,255,0.1); border-radius: 6px; font-size: 0.95rem; background: rgba(255,255,255,0.03); color: var(--text-primary);">
                                        <div class="field-info">Enter the URL of the book cover image (optional)</div>
                                    </div>

                                    <!-- File Upload Section -->
                                    <div class="upload-container" style="display: flex; align-items: center; justify-content: center; gap: 10px; margin-bottom: 15px;">
                                        <label class="upload-btn" style="display: inline-flex; align-items: center; padding: 10px 20px; background: linear-gradient(90deg, var(--accent), var(--accent-2)); color: white; border-radius: 6px; cursor: pointer; font-size: 0.9rem; font-weight: 500; transition: all 0.3s ease; box-shadow: var(--shadow);">
                                            <i class="fas fa-upload" style="margin-right: 8px;"></i>
                                            Upload Cover Image
                                            <input type="file" id="cover_upload" name="cover_upload" accept="image/*" style="display: none;">
                                        </label>
                                        <button type="button" class="clear-btn" id="clear-image" title="Clear image" style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.1); border-radius: 50%; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; cursor: pointer; color: var(--muted); font-size: 12px; transition: all 0.3s ease;">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>

                                    <!-- Cover preview -->
                                    <div class="cover-preview-container" style="text-align: center; margin: 20px 0;">
                                        <div class="cover-preview" style="display: inline-block; position: relative;">
                                            <img id="coverPreview" src="" alt="Cover preview" style="display: none; max-width: 150px; max-height: 200px; border-radius: 6px; box-shadow: var(--shadow); border: 1px solid rgba(255,255,255,0.1);">
                                            <i class="fas fa-book cover-placeholder" id="coverPlaceholder" style="font-size: 100px; color: var(--muted); display: block; opacity: 0.5;"></i>
                                        </div>
                                        <small class="field-info" style="display: block; margin-top: 8px; color: var(--muted);">Preview of book cover</small>
                                    </div>
                            </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="accessionNumber" class="required">Accession Number</label>
                                <input type="text" id="accessionNumber" name="holdings[accession_number]" placeholder="e.g., A-000234" required>
                                <div class="marc-field-info">Unique accession identifier</div>
                            </div>

                            <div class="form-group">
                                <label for="barcode" class="required">Barcode</label>
                                <input type="text" id="barcode" name="holdings[barcode]" placeholder="e.g., 202410260001" required>
                                <div class="marc-field-info">Item barcode number</div>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="itemType" class="required">Item Type</label>
                                <select id="itemType" name="holdings[item_type]" required>
                                    <option value="">-- Select Item Type --</option>
                                    <option value="BOOK">Book</option>
                                    <option value="REFERENCE">Reference</option>
                                    <option value="LARGE_PRINT">Large Print</option>
                                    <option value="SPECIAL_COLLECTION">Special Collection</option>
                                    <option value="PERIODICAL">Periodical</option>
                                </select>
                                <div class="marc-field-info">Type of library item</div>
                            </div>

                            <div class="form-group">
                                <label for="location" class="required">Location</label>
                                <select id="location" name="holdings[location]" required>
                                    <option value="">-- Select Location --</option>
                                    <option value="CIRC">CIRC (Circulation)</option>
                                    <option value="REF">REF (Reference)</option>
                                    <option value="ARC">ARC (Archive)</option>
                                    <option value="RES">RES (Reserve)</option>
                                    <option value="SPEC">SPEC (Special Collections)</option>
                                </select>
                                <div class="marc-field-info">Location code</div>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="homeLibrary" class="required">Home Library</label>
                                <input type="text" id="homeLibrary" name="holdings[home_library]" placeholder="e.g., FEU Cavite Library" required>
                                <div class="marc-field-info">Owning library</div>
                            </div>

                            <div class="form-group">
                                <label for="holdingBranch" class="required">Holding Branch</label>
                                <input type="text" id="holdingBranch" name="holdings[holding_branch]" placeholder="e.g., FEU Cavite" required>
                                <div class="marc-field-info">Specific branch location</div>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="shelvingLocation" class="required">Shelving Location</label>
                                <input type="text" id="shelvingLocation" name="holdings[shelving_location]" placeholder="e.g., General Collection" required>
                                <div class="marc-field-info">Physical shelving location</div>
                            </div>

                            <div class="form-group">
                                <label for="callNumber" class="required">Call Number</label>
                                <input type="text" id="callNumber" name="holdings[call_number]" placeholder="Classification + Cutter" required>
                                <div class="marc-field-info">Call number for shelving</div>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="dateAcquired" class="required">Date Acquired</label>
                                <input type="date" id="dateAcquired" name="holdings[date_acquired]" required>
                                <div class="marc-field-info">Acquisition date</div>
                            </div>

                            <div class="form-group">
                                <label for="sourceOfAcquisition" class="required">Source of Acquisition</label>
                                <select id="sourceOfAcquisition" name="holdings[source_of_acquisition]" required>
                                    <option value="">-- Select Source --</option>
                                    <option value="Donation">Donation</option>
                                    <option value="Purchase">Purchase</option>
                                    <option value="Exchange">Exchange</option>
                                    <option value="Gift">Gift</option>
                                    <option value="Legal Deposit">Legal Deposit</option>
                                    <option value="Transfer">Transfer</option>
                                </select>
                                <div class="marc-field-info">How item was acquired</div>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="cost">Cost</label>
                                <input type="text" id="cost" name="holdings[cost]" placeholder="e.g., ₱500.00">
                                <div class="marc-field-info">Acquisition cost</div>
                            </div>

                            <div class="form-group">
                                <div class="form-group">
                                    <label for="copies">Copies</label>
                                    <input type="number" id="copies" name="holdings[copies]" placeholder="Enter number of copies" min="0">
                                    <div class="marc-field-info">Number of available copies</div>
                                </div>
                                <div class="marc-field-info">Circulation policy</div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="collection" class="required">Availability</label>
                            <input  type="text" id="collection" name="holdings[collection]" placeholder="Available, Out of Stock, Not Available" required>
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


<div class="success-modal" id="successModal">
    <div class="modal-content">
        <h3><i class="fas fa-check-circle"></i> Success!</h3>
        <p>Book catalog record has been saved successfully! Would you like to make this book available online?</p>
        <div class="modal-buttons">
            <button class="modal-btn modal-btn-primary" id="makeAvailableOnline">
                <i class="fas fa-globe"></i> Make Available Online
            </button>
            <button class="modal-btn modal-btn-secondary" id="backToCataloging">
                <i class="fas fa-arrow-left"></i> Back to Cataloging
            </button>
        </div>
    </div>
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

        // Auto-generate control number when form loads
        document.addEventListener('DOMContentLoaded', function() {
            const controlNumber = 'BK' + Date.now();
            document.getElementById('controlNumber').value = controlNumber;

            // Set default date acquired to today
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('dateAcquired').value = today;
        });

        // Form submission
      // Form submission - FIXED VERSION
// Form submission - UPDATED VERSION with modal
document.getElementById('cataloging-form').addEventListener('submit', async function(e) {
    e.preventDefault();

    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
    submitBtn.disabled = true;

    try {
        // Use FormData to handle file uploads
        const formData = new FormData();

        // Add all form data
        formData.append('book_id', document.getElementById('controlNumber').value);

        // Fixed fields
        formData.append('fixed_fields[record_type]', document.getElementById('recordType').value);
        formData.append('fixed_fields[bibliographic_level]', document.getElementById('bibLevel').value);
        formData.append('fixed_fields[pub_country]', document.getElementById('pubCountry')?.value || '');
        formData.append('fixed_fields[pub_date]', document.getElementById('pubDate')?.value || '');
        formData.append('fixed_fields[language]', document.getElementById('language').value);
        formData.append('fixed_fields[target_audience]', document.getElementById('targetAudience')?.value || '');
        formData.append('fixed_fields[illustrations]', document.getElementById('illustrations')?.value || '');

        // Descriptive fields
        formData.append('descriptive_fields[control_number]', document.getElementById('controlNumber').value);
        formData.append('descriptive_fields[title]', document.getElementById('title').value);
        formData.append('descriptive_fields[remainder_title]', document.getElementById('remainderTitle')?.value || '');
        formData.append('descriptive_fields[statement_of_responsibility]', document.getElementById('statementOfResponsibility')?.value || '');
        formData.append('descriptive_fields[edition]', document.getElementById('edition')?.value || '');
        formData.append('descriptive_fields[isbn]', document.getElementById('isbn')?.value || '');
        formData.append('descriptive_fields[publication_info]', document.getElementById('publicationInfo')?.value || '');
        formData.append('descriptive_fields[physical_description]', document.getElementById('physicalDescription')?.value || '');
        formData.append('descriptive_fields[classification_number]', document.getElementById('classificationNumber')?.value || '');
        formData.append('descriptive_fields[language_code]', document.getElementById('languageCode')?.value || '');
        formData.append('descriptive_fields[content_type]', document.getElementById('contentType')?.value || '');
        formData.append('descriptive_fields[media_type]', document.getElementById('mediaType')?.value || '');
        formData.append('descriptive_fields[carrier_type]', document.getElementById('carrierType')?.value || '');

        // Access points
        formData.append('access_points[main_entry]', document.getElementById('mainEntry')?.value || '');
        const subjects = document.getElementById('subjects')?.value.split('\n').filter(s => s.trim()) || [];
        subjects.forEach((subject, index) => {
            formData.append(`access_points[subjects][${index}]`, subject);
        });
        const subjectEntries = document.getElementById('subjectAddedEntries')?.value.split('\n').filter(s => s.trim()) || [];
        subjectEntries.forEach((entry, index) => {
            formData.append(`access_points[subject_added_entries][${index}]`, entry);
        });
        const addedEntries = document.getElementById('addedEntries')?.value.split('\n').filter(s => s.trim()) || [];
        addedEntries.forEach((entry, index) => {
            formData.append(`access_points[added_entries][${index}]`, entry);
        });
        formData.append('access_points[series_title]', document.getElementById('seriesTitle')?.value || '');
        formData.append('access_points[series_statement]', document.getElementById('seriesStatement')?.value || '');

        // Notes
        formData.append('notes[summary]', document.getElementById('summary')?.value || '');
        formData.append('notes[general_notes]', document.getElementById('generalNotes')?.value || '');
        formData.append('notes[bibliography_note]', document.getElementById('bibliographyNote')?.value || '');
        formData.append('notes[contents_note]', document.getElementById('contentsNote')?.value || '');

        // Holdings
        formData.append('holdings[accession_number]', document.getElementById('accessionNumber').value);
        formData.append('holdings[barcode]', document.getElementById('barcode').value);
        formData.append('holdings[item_type]', document.getElementById('itemType').value);
        formData.append('holdings[location]', document.getElementById('location').value);
        formData.append('holdings[home_library]', document.getElementById('homeLibrary').value);
        formData.append('holdings[holding_branch]', document.getElementById('holdingBranch').value);
        formData.append('holdings[shelving_location]', document.getElementById('shelvingLocation').value);
        formData.append('holdings[call_number]', document.getElementById('callNumber').value);
        formData.append('holdings[date_acquired]', document.getElementById('dateAcquired').value);
        formData.append('holdings[source_of_acquisition]', document.getElementById('sourceOfAcquisition').value);
        formData.append('holdings[cost]', document.getElementById('cost')?.value || '');
        formData.append('holdings[copies]', document.getElementById('copies')?.value || '');
        formData.append('holdings[collection]', document.getElementById('collection').value);

        // Cover Image
        const coverImageUrl = document.getElementById('cover_image')?.value || '';
        if (coverImageUrl) {
            formData.append('cover_image', coverImageUrl);
        }

        const coverUploadFile = document.getElementById('cover_upload')?.files[0];
        if (coverUploadFile) {
            formData.append('cover_upload', coverUploadFile);
        }

        const response = await fetch('/catalog', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: formData
        });

        const data = await response.json();

        if (data.success) {
            // Show modal instead of message
            const modal = document.getElementById('successModal');
            modal.style.display = 'block';
            // Store the book ID for redirection
            modal.setAttribute('data-book-id', document.getElementById('controlNumber').value);
        } else {
            showMessage('Error saving record: ' + (data.message || 'Unknown error'), 'error');
        }

    } catch (err) {
        console.error(err);
        showMessage('Error saving record. Please try again.', 'error');
    } finally {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    }
});


        function showMessage(message, type) {
            const messageEl = document.getElementById('message');
            messageEl.textContent = message;
            messageEl.className = `message ${type}`;
            messageEl.style.display = 'block';

            setTimeout(() => {
                messageEl.style.display = 'none';
            }, 5000);
        }


        //COVERUP
// Cover preview functionality
const coverImageInput = document.getElementById('cover_image');
const coverUpload = document.getElementById('cover_upload');
const coverPreview = document.getElementById('coverPreview');
const coverPlaceholder = document.getElementById('coverPlaceholder');
const clearImageBtn = document.getElementById('clear-image');

// URL input preview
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

// File upload preview
coverUpload.addEventListener('change', () => {
    if (coverUpload.files && coverUpload.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            coverPreview.src = e.target.result;
            coverPreview.style.display = 'block';
            coverPlaceholder.style.display = 'none';
        };
        reader.readAsDataURL(coverUpload.files[0]);
        coverImageInput.value = ''; // Clear URL input when uploading file
    }
});

// Clear image button
clearImageBtn.addEventListener('click', () => {
    coverImageInput.value = '';
    coverUpload.value = '';
    coverPreview.style.display = 'none';
    coverPlaceholder.style.display = 'block';
});


//AUTOGENERATEASSES
// Sequential accession number generator (simulates database sequence)
let accessionCounter = 1;

function generateSequentialAccessionNumber() {
    const currentYear = new Date().getFullYear();
    const sequentialNumber = String(accessionCounter).padStart(5, '0');
    const accessionNumber = `${currentYear}-${sequentialNumber}`;
    accessionCounter++; // In real system, this would be database auto-increment
    return accessionNumber;
}

// Barcode can be more unique/random
function generateBarcode() {
    return 'BC-' + Date.now();
}

// Update the DOMContentLoaded event with sequential numbering
document.addEventListener('DOMContentLoaded', function() {
    // Generate control number
    const controlNumber = 'BK' + Date.now();
    document.getElementById('controlNumber').value = controlNumber;

    // Generate sequential accession number
    document.getElementById('accessionNumber').value = generateSequentialAccessionNumber();

    // Generate barcode
    document.getElementById('barcode').value = generateBarcode();

    // Set default date acquired to today
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('dateAcquired').value = today;
});

// Add refresh functionality (but warn about sequential nature)
document.addEventListener('DOMContentLoaded', function() {
    // Add refresh button for accession number with warning
    const accessionGroup = document.querySelector('input[name="holdings[accession_number]"]').parentNode;
    accessionGroup.classList.add('input-with-button');
    const refreshAccessionBtn = document.createElement('button');
    refreshAccessionBtn.type = 'button';
    refreshAccessionBtn.className = 'generate-btn';
    refreshAccessionBtn.innerHTML = '<i class="fas fa-sync-alt"></i>';
    refreshAccessionBtn.title = 'Generate next sequential accession number';
    refreshAccessionBtn.addEventListener('click', function() {
        if(confirm('Generate next sequential accession number? This should follow the previous number in sequence.')) {
            document.getElementById('accessionNumber').value = generateSequentialAccessionNumber();
        }
    });
    accessionGroup.appendChild(refreshAccessionBtn);

    // Add refresh button for barcode
    const barcodeGroup = document.querySelector('input[name="holdings[barcode]"]').parentNode;
    barcodeGroup.classList.add('input-with-button');
    const refreshBarcodeBtn = document.createElement('button');
    refreshBarcodeBtn.type = 'button';
    refreshBarcodeBtn.className = 'generate-btn';
    refreshBarcodeBtn.innerHTML = '<i class="fas fa-sync-alt"></i>';
    refreshBarcodeBtn.title = 'Generate new barcode';
    refreshBarcodeBtn.addEventListener('click', function() {
        document.getElementById('barcode').value = generateBarcode();
    });
    barcodeGroup.appendChild(refreshBarcodeBtn);
});

// Also update the form submission to reset counter on successful save
// Add this to your existing form submission success handler:
function showMessage(message, type) {
    const messageEl = document.getElementById('message');
    messageEl.textContent = message;
    messageEl.className = `message ${type}`;
    messageEl.style.display = 'block';

    // Reset accession counter only on successful save
    if (type === 'success') {
        // In a real system, the counter would be managed by the database
        // This is just for demo purposes
        accessionCounter = 1; // Reset for next session
    }

    setTimeout(() => {
        messageEl.style.display = 'none';
    }, 5000);
}


//REDIRECTMODAL
// Modal event handlers
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('successModal');
    const makeAvailableBtn = document.getElementById('makeAvailableOnline');
    const backToCatalogBtn = document.getElementById('backToCataloging');

    // Make available online - redirect to BookLive page
    makeAvailableBtn.addEventListener('click', function() {
        const bookId = modal.getAttribute('data-book-id');

        // Use the route name - if it doesn't work, try the alternative below
        window.location.href = "{{ route('L360.Biblio.Item.BookLive') }}" + `?book_id=${encodeURIComponent(bookId)}`;

        // Alternative if route doesn't work:
        // window.location.href = "/book-live?book_id=" + encodeURIComponent(bookId);
    });

    // Back to cataloging - close modal and reset form
    backToCatalogBtn.addEventListener('click', function() {
        closeModalAndReset();
    });

    // Close modal when clicking outside
    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            closeModalAndReset();
        }
    });

    function closeModalAndReset() {
        modal.style.display = 'none';
        // Reset the form for new entry
        document.getElementById('cataloging-form').reset();

        // Generate new numbers
        document.getElementById('controlNumber').value = 'BK' + Date.now();
        document.getElementById('accessionNumber').value = generateSequentialAccessionNumber();
        document.getElementById('barcode').value = generateBarcode();
        document.getElementById('dateAcquired').value = new Date().toISOString().split('T')[0];

        // Reset cover preview
        coverPreview.style.display = 'none';
        coverPlaceholder.style.display = 'block';

        // Reset to first section
        document.querySelector('.nav-item[data-target="fixed-fields"]').click();
    }
});

// Keep your existing helper functions
function generateSequentialAccessionNumber() {
    const currentYear = new Date().getFullYear();
    const sequentialNumber = String(accessionCounter).padStart(5, '0');
    const accessionNumber = `${currentYear}-${sequentialNumber}`;
    accessionCounter++;
    return accessionNumber;
}

function generateBarcode() {
    return 'BC-' + Date.now();
}

function showMessage(message, type) {
    const messageEl = document.getElementById('message');
    messageEl.textContent = message;
    messageEl.className = `message ${type}`;
    messageEl.style.display = 'block';

    setTimeout(() => {
        messageEl.style.display = 'none';
    }, 5000);
}

//DIRECTOBOOKLIV
// Book to Live button functionality - Simple redirect
document.addEventListener('DOMContentLoaded', function() {
    const bookToLiveBtn = document.getElementById('bookToLiveBtn');

    bookToLiveBtn.addEventListener('click', function() {
        // Simply redirect to Book Live page
        window.location.href = "{{ route('L360.Biblio.Item.BookLive') }}";
    });
});

    </script>
</body>
</html>
