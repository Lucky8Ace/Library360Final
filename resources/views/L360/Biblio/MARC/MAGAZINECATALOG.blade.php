<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library360 Magazine Cataloging Template</title>
    <link rel="stylesheet" href="{{ asset('css/MagazineCatalog.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <meta name="csrf-token" content="{{ csrf_token() }}">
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
            <div class="progress-step" id="step-6">6</div>
            <div class="progress-step" id="step-7">7</div>
        </div>

        <div class="form-sections">
            <div class="section-nav">
                <h3>Cataloging Sections</h3>
                <div class="nav-item active" data-target="control-fields">
                    <i class="fas fa-cog"></i>Control Fields
                </div>
                <div class="nav-item" data-target="identification">
                    <i class="fas fa-fingerprint"></i>Identification
                </div>
                <div class="nav-item" data-target="title-responsibility">
                    <i class="fas fa-heading"></i>Title & Responsibility
                </div>
                <div class="nav-item" data-target="description">
                    <i class="fas fa-book-open"></i>Physical Description
                </div>
                <div class="nav-item" data-target="notes">
                    <i class="fas fa-sticky-note"></i>Notes
                </div>
                <div class="nav-item" data-target="subjects">
                    <i class="fas fa-tags"></i>Subjects
                </div>
                <div class="nav-item" data-target="holdings">
                    <i class="fas fa-archive"></i>Holdings
                </div>
            </div>

            <div class="form-content">
                <form id="cataloging-form" action="{{ route('magazine.store') }}" method="POST">
                    @csrf

                    <!-- Control Fields Section -->
                    <div class="form-section active" id="control-fields">
                        <h2><i class="fas fa-cog"></i>Control Fields</h2>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="controlNumber" class="required">001 - Control Number</label>
                                <input type="text" id="controlNumber" name="control_number" placeholder="e.g., 000012345" required>
                                <div class="field-info">Unique identifier for this record</div>
                            </div>

                            <div class="form-group">
                                <label for="controlNumberIdentifier" class="required">003 - Control Number Identifier</label>
                                <input type="text" id="controlNumberIdentifier" name="control_number_identifier" placeholder="e.g., PH-FEU" required>
                                <div class="field-info">MARC code for the organization creating the record</div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="transactionDatetime" class="required">005 - Date/Time of Latest Transaction</label>
                            <input type="datetime-local" id="transactionDatetime" name="transaction_datetime" required>
                            <div class="field-info">When this record was last modified</div>
                        </div>

                        <div class="form-group">
                            <label for="leader" class="required">Leader</label>
                            <input type="text" id="leader" name="leader" value="00000nas a2200000 a 4500" required>
                            <div class="field-info">MARC record leader - auto-generated</div>
                        </div>

                        <div class="form-group">
                            <label for="fixedLengthData" class="required">008 - Fixed-Length Data Elements</label>
                            <input type="text" id="fixedLengthData" name="fixed_length_data" placeholder="e.g., 750101c2020----ph------p------0---0eng-d" required>
                            <div class="field-info">40-character fixed field with coded information</div>
                        </div>

                        <div class="section-divider"></div>

                        <h3>Fixed Fields (Detailed)</h3>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="recordType" class="required">Type of Record</label>
                                <select id="recordType" name="record_type" required>
                                    <option value="">-- Select Type --</option>
                                    <option value="Language Material" selected>Language Material</option>
                                    <option value="Cartographic Material">Cartographic Material</option>
                                    <option value="Visual Material">Visual Material</option>
                                    <option value="Continuing Resource">Continuing Resource</option>
                                </select>
                                <div class="field-info">Leader/06</div>
                            </div>

                            <div class="form-group">
                                <label for="bibLevel" class="required">Bibliographic Level</label>
                                <select id="bibLevel" name="bib_level" required>
                                    <option value="">-- Select Level --</option>
                                    <option value="Serial" selected>Serial</option>
                                    <option value="Monograph/Item<">Monograph/Item</option>
                                </select>
                                <div class="field-info">Leader/07: Must be 's' for serials</div>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="recordStatus" class="required">Record Status</label>
                                <select id="recordStatus" name="record_status" required>
                                    <option value="New" selected>New</option>
                                    <option value="Corrected">Corrected</option>
                                    <option value="Deleted">Deleted</option>
                                </select>
                                <div class="field-info">Leader/05: Status of the record</div>
                            </div>

                            <div class="form-group">
                                <label for="typeOfSerial" class="required">Type of Serial (008/21)</label>
                                <select id="typeOfSerial" name="type_of_serial" required>
                                    <option value="">-- Select Type --</option>
                                    <option value=" ">None of the following</option>
                                    <option value="Updating database">Updating database</option>
                                    <option value="Updating loose-leaf">Updating loose-leaf</option>
                                    <option value="Monographic series">Monographic series</option>
                                    <option value="Newspaper">Newspaper</option>
                                    <option value="Periodical" selected>Periodical</option>
                                    <option value="Updating website">Updating website</option>
                                </select>
                                <div class="field-info">008/21: Type of serial code</div>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="encodingLevel" class="required">Encoding Level</label>
                                <select id="encodingLevel" name="encoding_level" required>
                                    <option value="Full-level">Full-level</option>
                                    <option value="Full level, material not examined">Full level, material not examined</option>
                                    <option value="Less-than-full level, material not examined">Less-than-full level, material not examined</option>
                                    <option value="Abbreviated level">Abbreviated level</option>
                                    <option value="Core level">Core level</option>
                                    <option value="Partial (preliminary) level">Partial (preliminary) level</option>
                                    <option value="Minimal level">Minimal level</option>
                                    <option value="Prepublication level">Prepublication level</option>
                                </select>
                                <div class="field-info">Leader/17: Record completeness</div>
                            </div>

                            <div class="form-group">
                                <label for="catalogingForm" class="required">Descriptive Cataloging Form</label>
                                <select id="catalogingForm" name="cataloging_form" required>
                                    <option value="RDA" selected>RDA</option>
                                    <option value="ISBD">ISBD</option>
                                </select>
                                <div class="field-info">Leader/18: Cataloging rules used</div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="pubCountry" class="required">Country of Publication</label>
                            <input type="text" id="pubCountry" name="pub_country" placeholder="e.g., enk, cau" maxlength="3" required>
                            <div class="field-info">008/15-17: 3-character code</div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="pubDate" class="required">Publication Date</label>
                                <input type="number" id="pubDate" name="pub_date" min="1000" max="2100" required>
                                <div class="field-info">008/07-10: Start year</div>
                            </div>

                            <div class="form-group">
                                <label for="frequency" class="required">Frequency</label>
                                <select id="frequency" name="frequency" required>
                                    <option value="">-- Select Frequency --</option>
                                    <option value="Annual">Annual</option>
                                    <option value="Bimonthly">Bimonthly</option>
                                    <option value="Semiweekly">Semiweekly</option>
                                    <option value="Daily">Daily</option>
                                    <option value="Biweekly">Biweekly</option>
                                    <option value="Semiannual">Semiannual</option>
                                    <option value="Biennial">Biennial</option>
                                    <option value="Triennial">Triennial</option>
                                    <option value="Three times a week">Three times a week</option>
                                    <option value="Three times a month">Three times a month</option>
                                    <option value="Continuously updated">Continuously updated</option>
                                    <option value="Monthly">Monthly</option>
                                    <option value="Quarterly">Quarterly</option>
                                    <option value="Semimonthly">Semimonthly</option>
                                    <option value="Three times a year">Three times a year</option>
                                    <option value="Unknown">Unknown</option>
                                    <option value="Weekly">Weekly</option>
                                </select>
                                <div class="field-info">008/18: Frequency code</div>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="regularity" class="required">Regularity</label>
                                <select id="regularity" name="regularity" required>
                                    <option value="">-- Select Regularity --</option>
                                    <option value="Regular">Regular</option>
                                    <option value="Normalized irregular">Normalized irregular</option>
                                    <option value="Irregular">Irregular</option>
                                    <option value="Unknown">Unknown</option>
                                </select>
                                <div class="field-info">008/19: Regularity code</div>
                            </div>

                            <div class="form-group">
                                <label for="formOfItem" class="required">Form of Item</label>
                                <select id="formOfItem" name="form_of_item" required>
                                    <option value="">-- Select Form --</option>
                                    <option value="Microfilm">Microfilm</option>
                                    <option value="Microfiche">Microfiche</option>
                                    <option value="Microopaque">Microopaque</option>
                                    <option value="Large print">Large print</option>
                                    <option value="Braille">Braille</option>
                                    <option value="Online">Online</option>
                                    <option value="Direct electronic" selected>Direct electronic</option>
                                    <option value="Regular print reproduction">Regular print reproduction</option>
                                    <option value="Electronic">Electronic</option>
                                    <option value="No specified type">No specified type</option>
                                </select>
                                <div class="field-info">008/23: Form of item code</div>
                            </div>
                        </div>
                    </div>

                    <!-- Identification Fields Section -->
                    <div class="form-section" id="identification">
                        <h2><i class="fas fa-fingerprint"></i>Identification Fields</h2>

                        <div class="form-group">
                            <label for="isbn">020 - ISBN</label>
                            <input type="text" id="isbn" name="isbn" placeholder="International Standard Book Number">
                            <div class="field-info">International Standard Book Number (if applicable)</div>
                        </div>

                        <div class="form-group">
                            <label for="issn" class="required">022 - ISSN</label>
                            <input type="text" id="issn" name="issn" placeholder="e.g., 1234-5678" required>
                            <div class="field-info">International Standard Serial Number</div>
                        </div>

                        <div class="form-group">
                            <label for="catalogingSource" class="required">040 - Cataloging Source</label>
                            <input type="text" id="catalogingSource" name="cataloging_source" placeholder="e.g., PH-FEU" required>
                            <div class="field-info">Organization that created the original cataloging</div>
                        </div>

                        <div class="form-group">
                            <label for="languageCode" class="required">041 - Language Code</label>
                            <input type="text" id="languageCode" name="language_code" placeholder="e.g., eng" required>
                            <div class="field-info">3-character language codes</div>
                        </div>

                        <div class="form-group">
                            <label for="classificationNumber" class="required">050 / 082 - Classification Number</label>
                            <input type="text" id="classificationNumber" name="classification_number" placeholder="e.g., 050 $a AP60" required>
                            <div class="field-info">Library of Congress or Dewey classification</div>
                        </div>

                        <div class="form-group">
                            <label for="localCallNumber" class="required">090 - Local Call Number</label>
                            <input type="text" id="localCallNumber" name="local_call_number" placeholder="e.g., MAG FEU-CAV 2024" required>
                            <div class="field-info">Local classification/call number</div>
                        </div>

                        <div class="section-divider"></div>

                        <div class="form-group">
                            <label for="keyTitle" class="required">Key Title (222)</label>
                            <input type="text" id="keyTitle" name="key_title" placeholder="Key title as assigned by ISSN Center" required>
                            <div class="field-info">Must match the title in field 245</div>
                        </div>

                        <div class="form-group">
                            <label for="variantTitles">Varying Form of Title (246)</label>
                            <textarea id="variantTitles" name="variant_titles" placeholder="Different forms of title (one per line)"></textarea>
                            <div class="field-info">Cover titles, spine titles, earlier titles, etc.</div>
                        </div>
                    </div>

                    <!-- Title & Responsibility Section -->
                    <div class="form-section" id="title-responsibility">
                        <h2><i class="fas fa-heading"></i>Title and Responsibility</h2>

                        <div class="form-group">
                            <label for="mainEntry" class="required">1XX - Main Entry</label>
                            <input type="text" id="mainEntry" name="main_entry" placeholder="e.g., Far Eastern University. Research Office" required>
                            <div class="field-info">Primary author/creator responsible for the work</div>
                        </div>

                        <div class="form-group">
                            <label for="title" class="required">245 - Title Statement</label>
                            <textarea id="title" name="title_statement" placeholder="e.g., FEU Journal of Research : a publication of the Far Eastern University." required></textarea>
                            <div class="field-info">Main title with subtitle and statement of responsibility</div>
                        </div>

                        <div class="form-group">
                            <label for="remainderTitle">Remainder of Title</label>
                            <input type="text" id="remainderTitle" name="remainder_title" placeholder="Remainder of title">
                            <div class="field-info">Subfield $b: Remainder of title</div>
                        </div>

                        <div class="form-group">
                            <label for="statementOfResponsibility">Statement of Responsibility</label>
                            <input type="text" id="statementOfResponsibility" name="statement_of_responsibility" placeholder="Corporate author, editor, etc.">
                            <div class="field-info">Subfield $c: Statement of responsibility</div>
                        </div>

                        <div class="form-group">
                            <label for="publicationInfo" class="required">264 - Publication Information</label>
                            <textarea id="publicationInfo" name="publication_info" placeholder="e.g., Cavite : FEU Press, 2024-" required></textarea>
                            <div class="field-info">Place of publication, publisher, and date</div>
                        </div>
                    </div>

                    <!-- Physical Description Section -->
                    <div class="form-section" id="description">
                        <h2><i class="fas fa-book-open"></i>Physical Description</h2>

                        <div class="form-group">
                            <label for="physicalDescription" class="required">300 - Physical Description</label>
                            <input type="text" id="physicalDescription" name="physical_description" placeholder="e.g., volumes : illustrations ; 28 cm" required>
                            <div class="field-info">Extent, dimensions, illustrations</div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="currentFrequency" class="required">310 - Current Frequency</label>
                                <input type="text" id="currentFrequency" name="current_frequency" placeholder="e.g., Monthly" required>
                                <div class="field-info">Current publication frequency</div>
                            </div>

                            <div class="form-group">
                                <label for="formerFrequency">321 - Former Frequency</label>
                                <input type="text" id="formerFrequency" name="former_frequency" placeholder="e.g., Weekly, 1990-1999">
                                <div class="field-info">Former publication frequency with dates</div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="numbering" class="required">362 - Dates of Publication / Sequential Designation</label>
                            <input type="text" id="numbering" name="numbering" placeholder="e.g., Began in 2020." required>
                            <div class="field-info">Dates of publication and/or volume designation</div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="contentType">Content Type (336)</label>
                                <input type="text" id="contentType" name="content_type" value="text" readonly>
                                <div class="field-info">RDA Content Type</div>
                            </div>

                            <div class="form-group">
                                <label for="mediaType">Media Type (337)</label>
                                <input type="text" id="mediaType" name="media_type" value="unmediated" readonly>
                                <div class="field-info">RDA Media Type</div>
                            </div>

                            <div class="form-group">
                                <label for="carrierType">Carrier Type (338)</label>
                                <input type="text" id="carrierType" name="carrier_type" value="volume" readonly>
                                <div class="field-info">RDA Carrier Type</div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="illustrations">Illustrations (008/18-21)</label>
                            <select id="illustrations" name="illustrations[]" multiple>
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

                    <!-- Notes Section -->
                    <div class="form-section" id="notes">
                        <h2><i class="fas fa-sticky-note"></i>Notes</h2>

                        <div class="form-group">
                            <label for="summary">Summary/Abstract (520)</label>
                            <textarea id="summary" name="summary" placeholder="Brief description of magazine content"></textarea>
                        </div>

                        <div class="form-group">
                            <label for="generalNotes">500 - General Note</label>
                            <textarea id="generalNotes" name="general_notes" placeholder="e.g., Includes bibliographical references."></textarea>
                        </div>

                        <div class="form-group">
                            <label for="numberingPeculiarities">515 - Numbering Peculiarities Note</label>
                            <textarea id="numberingPeculiarities" name="numbering_peculiarities" placeholder="e.g., Issue numbering irregular."></textarea>
                        </div>

                        <div class="form-group">
                            <label for="issuingBody">550 - Issuing Body Note</label>
                            <input type="text" id="issuingBody" name="issuing_body" placeholder="e.g., Published by the Research Office, FEU Cavite.">
                            <div class="field-info">Information about the issuing body</div>
                        </div>

                        <div class="form-group">
                            <label for="sourceDescription">588 - Source of Description</label>
                            <input type="text" id="sourceDescription" name="source_description" placeholder="e.g., Description based on: Vol. 1, no. 1 (Jan. 2020); title from cover.">
                            <div class="field-info">Note on the source used for cataloging</div>
                        </div>

                        <div class="form-group">
                            <label for="staffNotes">Staff Only Notes (590)</label>
                            <textarea id="staffNotes" name="staff_notes" placeholder="Internal notes not visible to public"></textarea>
                            <div class="field-info">Internal administrative notes</div>
                        </div>
                    </div>

                    <!-- Subjects Section -->
                    <div class="form-section" id="subjects">
                        <h2><i class="fas fa-tags"></i>Subjects</h2>

                        <div class="form-group">
                            <label for="personalName">600 - Personal Name</label>
                            <input type="text" id="personalName" name="personal_name" placeholder="e.g., Santos, Maria L., editor.">
                            <div class="field-info">Personal name as subject</div>
                        </div>

                        <div class="form-group">
                            <label for="corporateName">610 - Corporate Name</label>
                            <input type="text" id="corporateName" name="corporate_name" placeholder="e.g., Far Eastern University (Cavite)">
                            <div class="field-info">Corporate name as subject</div>
                        </div>

                        <div class="form-group">
                            <label for="topicalSubject">650 - Topical Subject</label>
                            <input type="text" id="topicalSubject" name="topical_subject" placeholder="e.g., Research - Periodicals.">
                            <div class="field-info">Topical subject heading</div>
                        </div>

                        <div class="form-group">
                            <label for="geographicSubject">651 - Geographic Subject</label>
                            <input type="text" id="geographicSubject" name="geographic_subject" placeholder="e.g., Philippines - Periodicals.">
                            <div class="field-info">Geographic subject heading</div>
                        </div>

                        <div class="form-group">
                            <label for="additionalSubjects">Additional Subject Headings (6XX)</label>
                            <textarea id="additionalSubjects" name="additional_subjects" placeholder="Enter one subject per line (LCSH format)"></textarea>
                            <div class="field-info">One subject per line. Use authorized Library of Congress Subject Headings.</div>
                        </div>

                        <div class="form-group">
                            <label for="genreForm">Genre/Form Heading (655)</label>
                            <input type="text" id="genreForm" name="genre_form" value="Periodicals" readonly>
                            <div class="field-info">Standard genre term for magazines</div>
                        </div>

                        <div class="section-divider"></div>

                        <h3>Added Entries</h3>

                        <div class="form-group">
                            <label for="addedEntryPersonal">700 - Added Entry (Personal)</label>
                            <input type="text" id="addedEntryPersonal" name="added_entry_personal" placeholder="e.g., Dela Cruz, Juan, editor.">
                            <div class="field-info">Personal name added entry</div>
                        </div>

                        <div class="form-group">
                            <label for="addedEntryCorporate">710 - Added Entry (Corporate)</label>
                            <input type="text" id="addedEntryCorporate" name="added_entry_corporate" placeholder="e.g., Far Eastern University (Cavite). Research Office.">
                            <div class="field-info">Corporate name added entry</div>
                        </div>

                        <div class="form-group">
                            <label for="otherEdition">775 / 776 - Other Edition Entry</label>
                            <input type="text" id="otherEdition" name="other_edition" placeholder="e.g., FEU Journal of Research (Online)">
                            <div class="field-info">Link to other editions/versions</div>
                        </div>

                        <div class="form-group">
                            <label for="precedingEntry">Preceding Entry (780)</label>
                            <input type="text" id="precedingEntry" name="preceding_entry" placeholder="Title this magazine continued from">
                            <div class="field-info">Title and ISSN of immediately preceding entry</div>
                        </div>

                        <div class="form-group">
                            <label for="succeedingEntry">Succeeding Entry (785)</label>
                            <input type="text" id="succeedingEntry" name="succeeding_entry" placeholder="Title this magazine continued as">
                            <div class="field-info">Title and ISSN of immediately succeeding entry</div>
                        </div>
                    </div>

                    <!-- Holdings Section -->
                    <div class="form-section" id="holdings">
                        <h2><i class="fas fa-archive"></i>Holdings</h2>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="volumeNumber">Volume Number</label>
                                <input type="text" id="volumeNumber" name="volume_number" placeholder="e.g., 12">
                                <div class="field-info">Volume number for this specific issue</div>
                            </div>

                            <div class="form-group">
                                <label for="issueNumber" class="required">Issue Number</label>
                                <input type="text" id="issueNumber" name="issue_number" placeholder="e.g., 3" required>
                                <div class="field-info">Issue number for this specific magazine</div>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="issueDate">Issue Date</label>
                                <input type="month" id="issueDate" name="issue_date">
                                <div class="field-info">Publication date for this specific issue</div>
                            </div>

                            <div class="form-group">
                                <label for="season">Season/Period</label>
                                <input type="text" id="season" name="season" placeholder="e.g., Spring, Summer, Fall, Winter">
                                <div class="field-info">Seasonal designation if applicable</div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="barcode">Barcode</label>
                            <input type="text" id="barcode" name="barcode" placeholder="e.g., 3901234567890">
                            <div class="field-info">Unique barcode for this item</div>
                        </div>

                        <div class="form-group">
                            <label for="price">Price Information</label>
                            <input type="text" id="price" name="price" placeholder="e.g., $5.00 per issue">
                            <div class="field-info">Cost or price of the magazine</div>
                        </div>

                        <div class="form-group">
                            <label for="location">852 - Location</label>
                            <input type="text" id="location" name="location" placeholder="e.g., FEU Cavite Library, Periodicals Section">
                            <div class="field-info">Library location information</div>
                        </div>

                        <div class="form-group">
                            <label for="enumeration">863 - Enumeration and Chronology</label>
                            <input type="text" id="enumeration" name="enumeration" placeholder="e.g., v.1:no.1 (2020:Jan.)">
                            <div class="field-info">Holdings enumeration and chronology</div>
                        </div>

                        <div class="form-group">
                            <label for="itemInfo">876 - Item Information</label>
                            <input type="text" id="itemInfo" name="item_info" placeholder="e.g., MAG20241027 Available">
                            <div class="field-info">Specific item information</div>
                        </div>

                        <div class="form-group">
                            <label for="accessionNumber">952$p - Accession Number</label>
                            <input type="text" id="accessionNumber" name="accession_number" placeholder="e.g., MAG20241027001">
                            <div class="field-info">Unique accession number for this item</div>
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
                'control-fields': 1,
                'identification': 2,
                'title-responsibility': 3,
                'description': 4,
                'notes': 5,
                'subjects': 6,
                'holdings': 7
            };

            const currentStep = steps[sectionId];

            // Update progress steps
            for (let i = 1; i <= 7; i++) {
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
            const currentNavItem = document.querySelector('.nav-item.active');
            const nextNavItem = currentNavItem.nextElementSibling;

            if (nextNavItem && nextNavItem.classList.contains('nav-item')) {
                nextNavItem.click();
            }
        });

        prevBtn.addEventListener('click', () => {
            const currentNavItem = document.querySelector('.nav-item.active');
            const prevNavItem = currentNavItem.previousElementSibling;

            if (prevNavItem && prevNavItem.classList.contains('nav-item')) {
                prevNavItem.click();
            }
        });

        // Form submission handler
    document.getElementById('cataloging-form').addEventListener('submit', async function(e) {
    e.preventDefault();

    // Auto-generate unique magazine ID
    const magazineId = 'MAG' + Date.now();

    // Collect and structure all form data
    const formData = {
        magazine_id: magazineId,

        // === CONTROL FIELDS ===
        control_fields: {
            control_number: document.getElementById('controlNumber').value,
            control_number_identifier: document.getElementById('controlNumberIdentifier').value,
            transaction_datetime: document.getElementById('transactionDatetime').value,
            leader: document.getElementById('leader').value,
            fixed_length_data: document.getElementById('fixedLengthData').value,
            record_type: document.getElementById('recordType').value,
            bib_level: document.getElementById('bibLevel').value,
            record_status: document.getElementById('recordStatus').value,
            type_of_serial: document.getElementById('typeOfSerial').value,
            encoding_level: document.getElementById('encodingLevel').value,
            cataloging_form: document.getElementById('catalogingForm').value,
            pub_country: document.getElementById('pubCountry').value,
            pub_date: parseInt(document.getElementById('pubDate').value),
            frequency: document.getElementById('frequency').value,
            regularity: document.getElementById('regularity').value,
            form_of_item: document.getElementById('formOfItem').value
        },

        // === IDENTIFICATION FIELDS ===
        identification_fields: {
            isbn: document.getElementById('isbn').value,
            issn: document.getElementById('issn').value,
            cataloging_source: document.getElementById('catalogingSource').value,
            language_code: document.getElementById('languageCode').value,
            classification_number: document.getElementById('classificationNumber').value,
            local_call_number: document.getElementById('localCallNumber').value,
            key_title: document.getElementById('keyTitle').value,
            variant_titles: document.getElementById('variantTitles').value
        },

        // === TITLE & RESPONSIBILITY FIELDS ===
        title_fields: {
            main_entry: document.getElementById('mainEntry').value,
            title_statement: document.getElementById('title').value,
            remainder_title: document.getElementById('remainderTitle').value,
            statement_of_responsibility: document.getElementById('statementOfResponsibility').value,
            publication_info: document.getElementById('publicationInfo').value
        },

        // === PHYSICAL DESCRIPTION ===
        physical_fields: {
            physical_description: document.getElementById('physicalDescription').value,
            current_frequency: document.getElementById('currentFrequency').value,
            former_frequency: document.getElementById('formerFrequency').value,
            numbering: document.getElementById('numbering').value,
            illustrations: Array.from(document.getElementById('illustrations').selectedOptions).map(option => option.value),
            content_type: document.getElementById('contentType') ? document.getElementById('contentType').value : '',
            media_type: document.getElementById('mediaType') ? document.getElementById('mediaType').value : '',
            carrier_type: document.getElementById('carrierType') ? document.getElementById('carrierType').value : ''
        },

        // === NOTES ===
        notes: {
            summary: document.getElementById('summary').value,
            general_notes: document.getElementById('generalNotes').value,
            numbering_peculiarities: document.getElementById('numberingPeculiarities').value,
            issuing_body: document.getElementById('issuingBody').value,
            source_description: document.getElementById('sourceDescription').value,
            staff_notes: document.getElementById('staffNotes').value
        },

        // === SUBJECTS & ACCESS POINTS ===
        subjects: {
            personal_name: document.getElementById('personalName').value,
            corporate_name: document.getElementById('corporateName').value,
            topical_subject: document.getElementById('topicalSubject').value,
            geographic_subject: document.getElementById('geographicSubject').value,
            additional_subjects: document.getElementById('additionalSubjects').value,
            genre_form: document.getElementById('genreForm').value,
            added_entry_personal: document.getElementById('addedEntryPersonal').value,
            added_entry_corporate: document.getElementById('addedEntryCorporate').value,
            other_edition: document.getElementById('otherEdition').value,
            preceding_entry: document.getElementById('precedingEntry').value,
            succeeding_entry: document.getElementById('succeedingEntry').value
        },

        // === HOLDINGS ===
        holdings: {
            volume_number: document.getElementById('volumeNumber').value,
            issue_number: document.getElementById('issueNumber').value,
            issue_date: document.getElementById('issueDate').value,
            season: document.getElementById('season').value,
            barcode: document.getElementById('barcode').value,
            price: document.getElementById('price').value,
            location: document.getElementById('location').value,
            enumeration: document.getElementById('enumeration').value,
            item_info: document.getElementById('itemInfo').value,
            accession_number: document.getElementById('accessionNumber').value
        }
    };

    try {
        // Show loading state
        const submitBtn = document.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
        submitBtn.disabled = true;

        // ✅ Flatten and send the data properly
        const response = await fetch('/catalog/magazine', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                magazine_id: formData.magazine_id,
                // CONTROL FIELDS
                ...formData.control_fields,
                // IDENTIFICATION
                ...formData.identification_fields,
                // TITLE
                ...formData.title_fields,
                // PHYSICAL
                ...formData.physical_fields,
                // NOTES
                ...formData.notes,
                // SUBJECTS
                ...formData.subjects,
                // HOLDINGS
                ...formData.holdings
            })
        });

        const result = await response.json();

        if (response.ok && result.success) {
            alert('✅ Magazine catalog record saved successfully!');
            // document.getElementById('cataloging-form').reset(); // Optional
        } else {
            console.error('Server error:', result);
            alert('⚠️ Error saving record: ' + (result.message || 'Unknown error.'));
        }
    } catch (error) {
        console.error('Error:', error);
        alert('❌ An unexpected error occurred while saving the record.');
    } finally {
        // Restore button state
        const submitBtn = document.querySelector('button[type="submit"]');
        submitBtn.innerHTML = '<i class="fas fa-save"></i> Save Magazine Record';
        submitBtn.disabled = false;
    }
});

// ==========================
// ===== LEADER SECTION =====
// ==========================

function generateLeader() {
    const recordStatus = document.getElementById('recordStatus').value;
    const recordType = document.getElementById('recordType').value;
    const bibLevel = document.getElementById('bibLevel').value;
    const encodingLevel = document.getElementById('encodingLevel').value;
    const catalogingForm = document.getElementById('catalogingForm').value;

    const recordLength = '00000';
    const typeOfControl = ' ';
    const characterCoding = 'a';
    const indicatorCount = '2';
    const subfieldCount = '2';
    const baseAddress = '00000';
    const multipartLevel = ' ';
    const lengthOfLength = '4';
    const lengthOfStart = '5';
    const implementationLength = '0';
    const undefinedChar = '0';

    return (
        recordLength +
        recordStatus +
        recordType +
        bibLevel +
        typeOfControl +
        characterCoding +
        indicatorCount +
        subfieldCount +
        baseAddress +
        encodingLevel +
        catalogingForm +
        multipartLevel +
        lengthOfLength +
        lengthOfStart +
        implementationLength +
        undefinedChar
    );
}

function updateLeader() {
    document.getElementById('leader').value = generateLeader();
}

document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('recordType').value = 'a';
    document.getElementById('bibLevel').value = 's';
    document.getElementById('formOfItem').value = 'q';
    document.getElementById('typeOfSerial').value = 'p';
    document.getElementById('recordStatus').value = 'n';
    document.getElementById('encodingLevel').value = ' ';
    document.getElementById('catalogingForm').value = 'c';

    const now = new Date();
    now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
    document.getElementById('transactionDatetime').value = now.toISOString().slice(0, 16);

    updateLeader();

    ['recordStatus', 'recordType', 'bibLevel', 'encodingLevel', 'catalogingForm'].forEach(id => {
        document.getElementById(id).addEventListener('change', updateLeader);
    });
});


    </script>
</body>
</html>
