
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Patron Management Module</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <script>
        const PATRON_UPDATE_URL = "{{ url('patrons') }}";
        const CSRF_TOKEN = "{{ csrf_token() }}";
  </script>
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
      --bg-gradient: linear-gradient(180deg, #071126 0%, #071b2a 100%);
      --card-gradient: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.015));
      font-family: Inter, ui-sans-serif, system-ui, Arial, Helvetica, sans-serif;
    }



    /* Light / day theme overrides */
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
      --border-color: rgba(0,0,0,0.15);
    }

    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      background: var(--bg-gradient);
      color: var(--text-primary);
      min-height: 100vh;
    }

    .container {
      max-width: 1400px;
      margin: 28px auto;
      padding: 20px;
    }

    header {
      display: flex;
      gap: 16px;
      align-items: center;
    }

    header h1 {
      margin: 0;
      font-size: 20px;
    }

    .tabs {
      display: flex;
      margin-top: 18px;
      gap: 8px;
      flex-wrap: wrap;
    }

    .tab {
      background: var(--glass);
      padding: 10px 14px;
      border-radius: 10px;
      cursor: pointer;
      border: 1px solid rgba(255,255,255,0.04);
      white-space: nowrap;
    }

    .tab.active {
      background: linear-gradient(90deg, var(--accent), var(--accent-2));
      box-shadow: var(--shadow);
      color: white;
    }

    .card {
      background: var(--card-gradient);
      padding: 18px;
      border-radius: 12px;
      margin-top: 16px;
      border: 1px solid rgba(255,255,255,0.03);
      box-shadow: var(--shadow);
    }

    .grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 20px;
    }

    label {
      display: block;
      font-size: 13px;
      color: var(--muted);
      margin-bottom: 6px;
    }

    input[type=text], select, input[type=number], textarea, input[type=email], input[type=date], input[type=tel] {
      width: 100%;
      padding: 10px;
      border-radius: 8px;
      border: 1px solid rgba(255,255,255,0.04);
      background: var(--card);
      color: var(--text-primary);
    }

    button {
      background: var(--accent);
      color: white;
      border: none;
      padding: 10px 12px;
      border-radius: 8px;
      cursor: pointer;
      font-weight: 500;
    }

    .muted {
      color: var(--muted);
      font-size: 13px;
    }

    .small {
      font-size: 13px;
    }

    footer {
      margin-top: 22px;
      color: var(--muted);
      font-size: 13px;
      text-align: center;
    }

    /* Patron management specific styles */
    .search-container {
      position: relative;
      margin-bottom: 15px;
    }

    .search-bar {
      display: flex;
      gap: 10px;
    }

    .search-bar input {
      flex: 1;
      padding-left: 40px;
    }

    .search-icon {
      position: absolute;
      left: 15px;
      top: 50%;
      transform: translateY(-50%);
      color: var(--muted);
    }

    .patron-list {
      max-height: 500px;
      overflow-y: auto;
    }

    .patron-item {
      display: flex;
      justify-content: space-between;
      padding: 12px;
      border-bottom: 1px solid rgba(255,255,255,0.05);
      align-items: center;
    }

    .patron-item:hover {
      background: var(--glass);
    }

    .patron-info {
      flex: 1;
    }

    .patron-actions {
      display: flex;
      gap: 8px;
    }

    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
      gap: 15px;
      margin-top: 20px;
    }

    .stat-card {
      background: var(--glass);
      padding: 15px;
      border-radius: 8px;
      text-align: center;
    }

    .stat-value {
      font-size: 24px;
      font-weight: bold;
      color: var(--accent-2);
    }

    .required::after {
      content: " *";
      color: var(--danger);
    }

    .error {
      color: var(--danger);
      font-size: 13px;
      margin-top: 4px;
      display: none;
    }

    input.error-field, select.error-field {
      border-color: var(--danger) !important;
    }

    .form-section {
      margin-bottom: 20px;
    }

    .form-section h3 {
      border-bottom: 1px solid var(--muted);
      padding-bottom: 8px;
      margin-top: 0;
    }

    /* Theme toggle */
    .theme-toggle {
      position: fixed;
      right: 18px;
      bottom: 80px;
      width: 44px;
      height: 44px;
      border-radius: 999px;
      background: var(--glass);
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: var(--shadow);
      cursor: pointer;
      z-index: 100;
    }

    /* FEU badge */
    .feu-badge {
      position: absolute;
      right: 12px;
      top: 12px;
      background: linear-gradient(90deg, var(--accent), var(--accent-2));
      color: #fff;
      padding: 4px 8px;
      border-radius: 6px;
      font-size: 12px;
    }

    /* Sort controls */
    .sort-controls {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 15px;
      flex-wrap: wrap;
      gap: 10px;
    }

    .sort-select {
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .sort-select label {
      margin-bottom: 0;
      white-space: nowrap;
    }

    .sort-select select {
      width: auto;
      min-width: 180px;
    }

    /* Modal for category editing */
    .modal {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.6);
      z-index: 1000;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }

    .modal-content {
      background: var(--card);
      border-radius: 12px;
      padding: 20px;
      width: 90%;
      max-width: 800px;
      box-shadow: var(--shadow);
      border: 1px solid rgba(255,255,255,0.05);
      max-height: 90vh;
      overflow-y: auto;
    }

    .modal-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 15px;
    }

    .modal-close {
      background: none;
      border: none;
      color: var(--muted);
      font-size: 18px;
      cursor: pointer;
    }

    .modal-actions {
      display: flex;
      gap: 10px;
      margin-top: 15px;
      justify-content: flex-end;
    }

    /* Edit patron modal specific styles */
    .edit-patron-modal .modal-content {
      max-width: 700px;
    }

    @media (max-width: 900px) {
      .grid {
        grid-template-columns: 1fr;
      }

      .container {
        padding: 12px;
      }

      .sort-controls {
        flex-direction: column;
        align-items: flex-start;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="feu-badge">FEU Library</div>

    <header>
      <div style="width:48px;height:48px;border-radius:10px;background:linear-gradient(135deg,var(--accent),var(--accent-2));display:flex;align-items:center;justify-content:center;font-weight:700;color:white">
        <i class="fas fa-users"></i>
      </div>
      <div>
        <h1>LIBRARY360 | Patron Management</h1>
        <div class="muted">Librarian Dashboard — Manage library patrons, accounts, and membership information</div>
      </div>
    </header>

    <div class="tabs" role="tablist">
      <div class="tab active" data-tab="search">Search Patrons</div>
      <div class="tab" data-tab="add">Add New Patron</div>
      <div class="tab" data-tab="categories">Patron Categories</div>
      <div class="tab" data-tab="reports">Reports</div>
    </div>

    <!-- Search Patrons Section -->
    <section id="search" class="card" role="tabpanel">
      <h2>Search Patrons</h2>

      <div class="sort-controls">
        <div class="search-container" style="flex: 1;">
          <div class="search-bar">
            <i class="fas fa-search search-icon"></i>
            <input type="text" id="search-input" placeholder="Search by ID, name, email, phone, course, or year level">
          </div>
        </div>

        <div class="sort-select">
          <label for="sort-by">Sort by:</label>
          <select id="sort-by">
            <option value="name-asc">Name (A-Z)</option>
            <option value="name-desc">Name (Z-A)</option>
            <option value="id-asc">ID (Ascending)</option>
            <option value="id-desc">ID (Descending)</option>
            <option value="date-newest">Newest First</option>
            <option value="date-oldest">Oldest First</option>
            <option value="fines-high">Fines (High to Low)</option>
            <option value="fines-low">Fines (Low to High)</option>
          </select>
        </div>
      </div>

      <div class="patron-list" id="patron-list">
        <!-- Patron items will be dynamically inserted here -->
      </div>

      <div class="stats-grid">
        <div class="stat-card">
          <div class="stat-value" id="total-patrons">0</div>
          <div class="muted">Total Patrons</div>
        </div>
        <div class="stat-card">
          <div class="stat-value" id="active-patrons">0</div>
          <div class="muted">Active Patrons</div>
        </div>
        <div class="stat-card">
          <div class="stat-value" id="fines-owed">₱0</div>
          <div class="muted">Total Fines Owed</div>
        </div>
        <div class="stat-card">
          <div class="stat-value" id="new-this-month">0</div>
          <div class="muted">New This Month</div>
        </div>
      </div>
    </section>

    <!-- Add New Patron Section -->
<section id="add" class="card" style="display:none" role="tabpanel">
  <h2>Add New Patron</h2>
  <form id="patron-form">
    <div class="grid">
      <div>
        <div class="form-section">
          <h3>Personal Information</h3>

          <label for="patron-id" class="required">Patron ID</label>
          <input type="text" id="patron-id" required>
          <div id="patron-id-error" class="error">Please enter a patron ID</div>

          <label for="firstname" class="required">First Name</label>
          <input type="text" id="firstname" required>
          <div id="firstname-error" class="error">Please enter a first name</div>

          <label for="surname" class="required">Surname</label>
          <input type="text" id="surname" required>
          <div id="surname-error" class="error">Please enter a surname</div>

          <label for="email" class="required">Email Address</label>
          <input type="email" id="email" required>
          <div id="email-error" class="error">Please enter a valid email address</div>

          <label for="phone">Phone Number</label>
          <input type="tel" id="phone">
        </div>
      </div>

      <div>
        <div class="form-section">
          <h3>Membership Details</h3>

          <label for="category" class="required">Patron Category</label>
          <select id="category" required>
            <option value="">Select a category</option>
            <!-- Categories will be dynamically populated -->
          </select>
          <div id="category-error" class="error">Please select a category</div>

          <label for="year-level" class="required">Year Level</label>
          <select id="year-level" required>
            <option value="">Select year level</option>
            <optgroup label="Basic Education">
              <option value="Elementary">Elementary</option>
              <option value="Junior High School">Junior High School</option>
              <option value="Senior High School">Senior High School</option>
            </optgroup>
            <optgroup label="College">
              <option value="1st Year">1st Year</option>
              <option value="2nd Year">2nd Year</option>
              <option value="3rd Year">3rd Year</option>
              <option value="4th Year">4th Year</option>
              <option value="5th Year">5th Year</option>
            </optgroup>
            <optgroup label="Postgraduate">
              <option value="Graduate">Graduate</option>
            </optgroup>
            <option value="Not a Student">Not a Student</option>
          </select>

          <label for="course" class="required">Course/Program</label>
          <select id="course" required>
            <option value="">Select course/program</option>

            <optgroup label="College of Engineering and Technology">
              <option value="BS Computer Science">BS Computer Science</option>
              <option value="BS Information Technology">BS Information Technology</option>
              <option value="BS Computer Engineering">BS Computer Engineering</option>
            </optgroup>

            <optgroup label="College of Business and Accountancy">
              <option value="BS Business Administration">BS Business Administration</option>
              <option value="BS Accountancy">BS Accountancy</option>
              <option value="BS Management Accounting">BS Management Accounting</option>
            </optgroup>

            <optgroup label="College of Education">
              <option value="BSEd English">BSEd English</option>
              <option value="BSEd Mathematics">BSEd Mathematics</option>
              <option value="BEEd">BEEd (Bachelor of Elementary Education)</option>
            </optgroup>

            <optgroup label="College of Arts and Sciences">
              <option value="BA Communication">BA Communication</option>
              <option value="BA Psychology">BA Psychology</option>
            </optgroup>

            <option value="Other">Other (Not Listed)</option>
          </select>

        <!-- PASSWORD FIELD -->
        <label for="password" class="required">Password</label>
        <div class="password-wrapper" style="display:flex;align-items:center;gap:6px;position:relative;">
        <input type="password" id="password" required
            pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d{5,})(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$"
            title="Must contain at least 8 characters, including uppercase, lowercase, at least 5 numbers, and one special character"
            style="flex:1;padding-right:70px;">

        <!-- Minimalist Icons -->
        <button type="button" id="toggle-password" title="Show/Hide Password"
            style="position:absolute; right:36px; background:none; border:none; cursor:pointer; color:black;">
            <i class="fas fa-eye" style="color:rgb(29, 158, 61);"></i>
        </button>

        <button type="button" id="generate-password" title="Generate New Password"
            style="position:absolute;right:6px;background:none;border:none;cursor:pointer;">
            <i class="fas fa-rotate"></i>
        </button>
        </div>
        <small class="muted">Auto-generated password meets all security requirements.</small>


        </div>
      </div>
    </div>

    <div class="form-section">
      <h3>Additional Information</h3>
      <label for="notes">Notes</label>
      <textarea id="notes" rows="2"></textarea>
    </div>

    <div style="margin-top:20px;display:flex;gap:10px;">
      <button type="submit" id="save-patron"><i class="fas fa-save"></i> Save Patron</button>
      <button type="button" id="clear-form" style="background:var(--danger)"><i class="fas fa-times"></i> Clear Form</button>
    </div>
    <div id="form-message" class="muted" style="margin-top:12px;"></div>
  </form>
</section>

    <!-- Patron Categories Section -->
    <section id="categories" class="card" style="display:none" role="tabpanel">
      <h2>Patron Categories</h2>
      <p class="muted">Manage different patron types and their borrowing privileges</p>

      <div class="grid">
        <div>
          <h3>Category List</h3>
          <div class="patron-list" id="category-list">
            <!-- Category items will be dynamically inserted here -->
          </div>
        </div>

        <div>
          <h3 id="category-form-title">Add New Category</h3>
          <form id="category-form">
            <label for="category-name" class="required">Category Name</label>
            <input type="text" id="category-name" required>
            <div id="category-name-error" class="error">Please enter a category name</div>

            <label for="loan-period" class="required">Loan Period (days)</label>
            <input type="number" id="loan-period" value="14" min="1" required>
            <div id="loan-period-error" class="error">Please enter a valid loan period</div>

            <label for="max-items" class="required">Maximum Items</label>
            <input type="number" id="max-items" value="5" min="1" required>
            <div id="max-items-error" class="error">Please enter a valid maximum items value</div>

            <label for="fee-rate">Annual Fee (₱)</label>
            <input type="number" id="fee-rate" value="0" min="0">

            <div class="modal-actions" style="margin-top:15px;">
              <button type="submit" id="save-category"><i class="fas fa-save"></i> Save Category</button>
              <button type="button" id="cancel-category" style="background:var(--danger);display:none"><i class="fas fa-times"></i> Cancel</button>
            </div>
          </form>
          <div id="category-form-message" class="muted" style="margin-top:12px;"></div>
        </div>
      </div>
    </section>

    <!-- Reports Section -->
    <section id="reports" class="card" style="display:none" role="tabpanel">
      <h2>Patron Reports</h2>
      <p class="muted">Generate reports on patron activity and membership</p>

      <div class="grid">
        <div class="stat-card">
          <h3><i class="fas fa-chart-bar"></i> Membership Statistics</h3>
          <p>Generate reports on patron categories and registration trends.</p>
          <button style="margin-top:10px;"><i class="fas fa-download"></i> Generate Report</button>
        </div>

        <div class="stat-card">
          <h3><i class="fas fa-money-bill-wave"></i> Fines & Fees Report</h3>
          <p>View outstanding fines, payment history, and fee collection statistics.</p>
          <button style="margin-top:10px;"><i class="fas fa-download"></i> Generate Report</button>
        </div>

        <div class="stat-card">
          <h3><i class="fas fa-book"></i> Circulation Activity</h3>
          <p>Analyze borrowing patterns, popular items, and patron engagement.</p>
          <button style="margin-top:10px;"><i class="fas fa-download"></i> Generate Report</button>
        </div>

        <div class="stat-card">
          <h3><i class="fas fa-user-plus"></i> New Registrations</h3>
          <p>List of new patrons registered in a specific time period.</p>
          <button style="margin-top:10px;"><i class="fas fa-download"></i> Generate Report</button>
        </div>
      </div>
    </section>

    <footer>
      Koha Patron Management Module — Data is stored in your browser's localStorage
    </footer>
  </div>


      <!-- EDIT MODAL Section -->
<div class="modal edit-patron-modal" id="edit-patron-modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Edit Patron</h3>
            <button type="button" class="modal-close" id="close-edit-patron-modal">&times;</button>
        </div>
        <form id="edit-patron-form" data-url="{{ route('patrons.update', ['id' => 0]) }}">


            @csrf
            @method('PUT')
            <!-- Hidden MongoDB ID -->
            <input type="hidden" name="id" id="edit-db-id" value="">



            <div class="grid">
                <div>
                    <div class="form-section">
                        <h3>Personal Information</h3>
                        <label for="edit-patron-id" class="required">Patron ID</label>
                        <input type="text" id="edit-patron-id" name="patron_id" readonly>

                        <label for="edit-firstname" class="required">First Name</label>
                        <input type="text" id="edit-firstname" name="firstname" required>
                        <div id="edit-firstname-error" class="error" style="display:none;">Please enter a first name</div>

                        <label for="edit-surname" class="required">Surname</label>
                        <input type="text" id="edit-surname" name="surname" required>
                        <div id="edit-surname-error" class="error" style="display:none;">Please enter a surname</div>

                        <label for="edit-email" class="required">Email Address</label>
                        <input type="email" id="edit-email" name="email" required>
                        <div id="edit-email-error" class="error" style="display:none;">Please enter a valid email address</div>

                        <label for="edit-phone">Phone Number</label>
                        <input type="tel" id="edit-phone" name="phone">
                    </div>
                </div>

                <div>
                    <div class="form-section">
                        <h3>Membership Details</h3>
                        <label for="edit-category" class="required">Patron Category</label>
                        <select id="edit-category" name="category" required>
                            <option value="">Select a category</option>
                            <!-- dynamically populate categories -->
                        </select>
                        <div id="edit-category-error" class="error" style="display:none;">Please select a category</div>

                        <label for="edit-year-level" class="required">Year Level</label>
                        <select id="edit-year-level" name="year_level" required>
                            <option value="">Select year level</option>
                            <optgroup label="Basic Education">
                                <option value="Elementary">Elementary</option>
                                <option value="Junior High School">Junior High School</option>
                                <option value="Senior High School">Senior High School</option>
                            </optgroup>
                            <optgroup label="College">
                                <option value="1st Year">1st Year</option>
                                <option value="2nd Year">2nd Year</option>
                                <option value="3rd Year">3rd Year</option>
                                <option value="4th Year">4th Year</option>
                                <option value="5th Year">5th Year</option>
                            </optgroup>
                            <optgroup label="Postgraduate">
                                <option value="Graduate">Graduate</option>
                            </optgroup>
                            <option value="Not a Student">Not a Student</option>
                        </select>
                        <div id="edit-year-level-error" class="error" style="display:none;">Please select a year level</div>

                        <label for="edit-course" class="required">Course/Program</label>
                        <select id="edit-course" name="course" required>
                            <option value="">Select course/program</option>
                            <optgroup label="College of Engineering and Technology">
                                <option value="BS Computer Science">BS Computer Science</option>
                                <option value="BS Information Technology">BS Information Technology</option>
                                <option value="BS Computer Engineering">BS Computer Engineering</option>
                            </optgroup>
                            <optgroup label="College of Business and Accountancy">
                                <option value="BS Business Administration">BS Business Administration</option>
                                <option value="BS Accountancy">BS Accountancy</option>
                                <option value="BS Management Accounting">BS Management Accounting</option>
                            </optgroup>
                            <optgroup label="College of Education">
                                <option value="BSEd English">BSEd English</option>
                                <option value="BSEd Mathematics">BSEd Mathematics</option>
                                <option value="BEEd">BEEd (Bachelor of Elementary Education)</option>
                            </optgroup>
                            <optgroup label="College of Arts and Sciences">
                                <option value="BA Communication">BA Communication</option>
                                <option value="BA Psychology">BA Psychology</option>
                            </optgroup>
                            <option value="Other">Other (Not Listed)</option>
                        </select>
                        <div id="edit-course-error" class="error" style="display:none;">Please select a course/program</div>

                        <!-- PASSWORD FIELD -->
                        <label for="edit-password">Password</label>
                        <div class="password-wrapper" style="display:flex;align-items:center;gap:6px;position:relative;">
                            <input type="password" id="edit-password" name="password"
                                pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d{5,})(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$"
                                title="Must contain at least 8 characters, including uppercase, lowercase, at least 5 numbers, and one special character"
                                style="flex:1;padding-right:70px;">

                            <button type="button" id="edit-toggle-password" title="Show/Hide Password"
                                style="position:absolute; right:36px; background:none; border:none; cursor:pointer; color:black;">
                                <i class="fas fa-eye" style="color:rgb(29, 158, 61);"></i>
                            </button>

                            <button type="button" id="edit-generate-password" title="Generate New Password"
                                style="position:absolute;right:6px;background:none;border:none;cursor:pointer;">
                                <i class="fas fa-rotate"></i>
                            </button>
                        </div>
                        <small class="muted">Leave blank to keep current password. Auto-generated password meets all security requirements.</small>
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h3>Additional Information</h3>
                <label for="edit-notes">Notes</label>
                <textarea id="edit-notes" name="notes" rows="2"></textarea>
            </div>

            <div class="modal-actions">
                <button type="submit" id="update-patron"><i class="fas fa-save"></i> Update Patron</button>
                <button type="button" id="cancel-edit-patron" style="background:var(--danger)"><i class="fas fa-times"></i> Cancel</button>
            </div>
            <div id="edit-form-message" class="muted" style="margin-top:12px;"></div>
        </form>
    </div>
</div>



  <!-- Delete Confirmation Modal -->
  <div class="modal" id="delete-modal">
    <div class="modal-content">
      <div class="modal-header">
        <h3>Delete Category</h3>
        <button class="modal-close" id="close-delete-modal">&times;</button>
      </div>
      <p>Are you sure you want to delete this category? This action cannot be undone.</p>
      <p id="delete-message" class="muted" style="margin-top:10px;"></p>
      <div class="modal-actions">
        <button id="confirm-delete" style="background:var(--danger)">Delete</button>
        <button id="cancel-delete">Cancel</button>
      </div>
    </div>
  </div>

  <button class="theme-toggle" id="themeToggle" title="Toggle light/dark" aria-label="Toggle theme">
    <i class="fas fa-moon"></i>
  </button>


<script>

document.addEventListener('DOMContentLoaded', () => {
    const editForm = document.getElementById('edit-patron-form');
    const editModal = document.getElementById('edit-patron-modal');
    const closeBtn = document.getElementById('close-edit-patron-modal');
    const cancelBtn = document.getElementById('cancel-edit-patron');
    const messageBox = document.getElementById('edit-form-message');
    const passwordInput = document.getElementById('edit-password');
    const toggleBtn = document.getElementById('edit-toggle-password');
    const generateBtn = document.getElementById('edit-generate-password');

    // CSRF and URL constants
    const PATRON_UPDATE_URL = editForm.dataset.url; // safer way to pass URL
    const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    // -------------------------
    // Close modal handlers
    // -------------------------
    const closeModal = () => editModal.style.display = 'none';
    closeBtn.addEventListener('click', closeModal);
    cancelBtn.addEventListener('click', closeModal);

    // -------------------------
    // Eye icon toggle functionality
    // -------------------------
    if (passwordInput && toggleBtn) {
        const icon = toggleBtn.querySelector('i');
        toggleBtn.addEventListener('click', () => {
            const isHidden = passwordInput.type === 'password';
            passwordInput.type = isHidden ? 'text' : 'password';
            icon.classList.toggle('fa-eye');
            icon.classList.toggle('fa-eye-slash');
            icon.style.color = isHidden ? 'rgb(29, 158, 61)' : 'black';
        });
    }

    // -------------------------
    // Generate password functionality
    // -------------------------
    if (generateBtn) {
        generateBtn.addEventListener('click', () => {
            passwordInput.value = generatePassword(12);
        });
    }

    function generatePassword(length = 12) {
        const charset = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789@$!%*?&";
        let pwd = "";
        for (let i = 0; i < length; i++) {
            pwd += charset.charAt(Math.floor(Math.random() * charset.length));
        }
        return pwd;
    }

    // -------------------------
    // Form submission via AJAX with method spoofing
    // -------------------------
    if (editForm) {
        editForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            messageBox.textContent = 'Updating...';
            messageBox.style.color = 'black';

            const submitBtn = editForm.querySelector('#update-patron');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Updating...';

            const formData = new FormData(editForm);
            const patronId = formData.get('patron_id'); // now this is patron_id


            formData.append('_method', 'PUT');


            try {
                const updateUrl = PATRON_UPDATE_URL.replace(/0$/, patronId);
                const response = await fetch(updateUrl, {
                    method: 'POST', // Use PUT directly, no spoofing
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                const data = await response.json();

                if (response.ok) {
                    messageBox.style.color = 'green';
                    messageBox.textContent = data.message;
                    setTimeout(() => closeModal(), 800);
                    if (typeof renderPatronList === 'function') renderPatronList();
                } else if (response.status === 422) {
                    messageBox.style.color = 'red';
                    messageBox.textContent = 'Please fix the highlighted errors.';
                    document.querySelectorAll('.error').forEach(el => el.style.display = 'none');
                    for (const [key, messages] of Object.entries(data.errors)) {
                        const errorDiv = document.getElementById(`edit-${key}-error`);
                        if (errorDiv) {
                            errorDiv.textContent = messages[0];
                            errorDiv.style.display = 'block';
                        }
                    }
                } else {
                    messageBox.style.color = 'red';
                    messageBox.textContent = data.message || 'An error occurred';
                }
            } catch (err) {
                console.error(err);
                messageBox.style.color = 'red';
                messageBox.textContent = 'Network error. Please try again.';
            } finally {
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fas fa-save"></i> Update Patron';
            }
        });
    }
});

// -------------------------
// Function to open modal and populate fields
// -------------------------
function openEditModal(patron) {
    const modal = document.getElementById('edit-patron-modal');
    modal.style.display = 'block';

    document.getElementById('edit-db-id').value = patron.patron_id; // send patron_id
    document.getElementById('edit-patron-id').value = patron.patron_id;
    document.getElementById('edit-firstname').value = patron.firstname;
    document.getElementById('edit-surname').value = patron.surname;
    document.getElementById('edit-email').value = patron.email;
    document.getElementById('edit-phone').value = patron.phone || '';
    document.getElementById('edit-category').value = patron.category;
    document.getElementById('edit-year-level').value = patron.year_level;
    document.getElementById('edit-course').value = patron.course;
    document.getElementById('edit-notes').value = patron.notes || '';
    document.getElementById('edit-password').value = '';
    document.getElementById('edit-form-message').innerHTML = '';
}

const qs = (s, el = document) => el.querySelector(s);
const qsa = (s, el = document) => Array.from(el.querySelectorAll(s));
const nowISO = () => new Date().toISOString();

// Storage keys
const S = {
  PATRONS: 'koha_demo_patrons',
  CATEGORIES: 'koha_demo_categories'
};



// ____________________________________________________________________________________________
// Load/save helpers
const load = k => JSON.parse(localStorage.getItem(k) || '[]');
const save = (k, v) => localStorage.setItem(k, JSON.stringify(v));

// Initialize sample patron data if empty
function ensureSamplePatrons() {
  if (!localStorage.getItem(S.PATRONS)) {
    const samplePatrons = [
      {
        id: 'PATRON001',
        firstname: 'Juan',
        surname: 'Dela Cruz',
        email: 'juan.delacruz@example.com',
        phone: '+63 912 345 6789',
        category: 'student',
        yearLevel: '2nd Year',
        course: 'BS Computer Science',
        notes: 'Science department student',
        registered: '2023-01-15',
        fines: 250,
        status: 'active'
      },
      {
        id: 'PATRON002',
        firstname: 'Maria',
        surname: 'Santos',
        email: 'maria.santos@example.com',
        phone: '+63 917 890 1234',
        category: 'faculty',
        yearLevel: 'Not a Student',
        course: 'Faculty',
        notes: 'Mathematics professor',
        registered: '2023-02-20',
        fines: 0,
        status: 'active'
      },
      {
        id: 'PATRON003',
        firstname: 'Antonio',
        surname: 'Reyes',
        email: 'antonio.reyes@example.com',
        phone: '+63 918 567 8901',
        category: 'staff',
        yearLevel: 'Not a Student',
        course: 'Staff',
        notes: 'Library staff member',
        registered: '2023-03-10',
        fines: 75,
        status: 'active'
      },
      {
        id: 'PATRON004',
        firstname: 'Sofia',
        surname: 'Garcia',
        email: 'sofia.garcia@example.com',
        phone: '+63 920 123 4567',
        category: 'student',
        yearLevel: '3rd Year',
        course: 'BS Information Technology',
        notes: 'Dean\'s lister',
        registered: '2023-04-05',
        fines: 120,
        status: 'active'
      },
      {
        id: 'PATRON005',
        firstname: 'Miguel',
        surname: 'Tan',
        email: 'miguel.tan@example.com',
        phone: '+63 921 987 6543',
        category: 'student',
        yearLevel: '1st Year',
        course: 'BS Business Administration',
        notes: 'New student',
        registered: '2023-05-15',
        fines: 0,
        status: 'active'
      }
    ];
    save(S.PATRONS, samplePatrons);
  }
}

// Initialize sample category data if empty
function ensureSampleCategories() {
  if (!localStorage.getItem(S.CATEGORIES)) {
    const sampleCategories = [
      {
        id: 'student',
        name: 'Student',
        loanPeriod: 14,
        maxItems: 10,
        feeRate: 0
      },
      {
        id: 'faculty',
        name: 'Faculty',
        loanPeriod: 30,
        maxItems: 20,
        feeRate: 0
      },
      {
        id: 'staff',
        name: 'Staff',
        loanPeriod: 21,
        maxItems: 15,
        feeRate: 0
      },
      {
        id: 'community',
        name: 'Community Member',
        loanPeriod: 14,
        maxItems: 5,
        feeRate: 500
      }
    ];
    save(S.CATEGORIES, sampleCategories);
  }
}

// Tab functionality
function setupTabs() {
  qsa('.tab').forEach(t => {
    t.addEventListener('click', () => {
      qsa('.tab').forEach(x => x.classList.remove('active'));
      t.classList.add('active');
      const tab = t.dataset.tab;
      qsa('section.card').forEach(s => s.style.display = 'none');
      qs(`#${tab}`).style.display = 'block';
      if (tab === 'search') {
        renderPatronList();
        updateStats();
      } else if (tab === 'categories') {
        renderCategoryList();
      }
    });
  });
}

// Email validation function
function isValidEmail(email) {
  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  return emailRegex.test(email);
}

// Check if email already exists in local storage
function isEmailTaken(email, currentPatronId = null) {
  const patrons = load(S.PATRONS);
  return patrons.some(patron =>
    patron.email.toLowerCase() === email.toLowerCase() &&
    patron.id !== currentPatronId
  );
}

// Check if patron ID already exists in local storage
function isPatronIdTaken(patronId, currentPatronId = null) {
  const patrons = load(S.PATRONS);
  return patrons.some(patron =>
    patron.id === patronId &&
    patron.id !== currentPatronId
  );
}

// Client-side form validation
function validatePatronForm(formData, isEdit = false, currentPatronId = null) {
  const errors = {};

  // Required fields validation
  if (!formData.patron_id?.trim()) errors.patron_id = ['Patron ID is required'];
  if (!formData.firstname?.trim()) errors.firstname = ['First name is required'];
  if (!formData.surname?.trim()) errors.surname = ['Surname is required'];
  if (!formData.email?.trim()) errors.email = ['Email is required'];
  if (!formData.category?.trim()) errors.category = ['Category is required'];
  if (!formData.password?.trim()) errors.password = ['Password is required'];

  // Patron ID uniqueness validation
  if (formData.patron_id && formData.patron_id.trim()) {
    if (isPatronIdTaken(formData.patron_id, currentPatronId)) {
      errors.patron_id = ['Patron ID has already been taken'];
    }
  }

  // Email format validation
  if (formData.email && !isValidEmail(formData.email)) {
    errors.email = ['Please enter a valid email address'];
  }

  // Email uniqueness validation
  if (formData.email && isValidEmail(formData.email)) {
    if (isEmailTaken(formData.email, currentPatronId)) {
      errors.email = ['Email has already been taken'];
    }
  }

  // Password length validation
  if (formData.password && formData.password.length < 6) {
    errors.password = ['Password must be at least 6 characters'];
  }

  return {
    isValid: Object.keys(errors).length === 0,
    errors
  };
}

// Field ID mapping for error display
const fieldIdMap = {
  patron_id: 'patron-id',
  firstname: 'firstname',
  surname: 'surname',
  email: 'email',
  phone: 'phone',
  category: 'category',
  year_level: 'year-level',
  course: 'course',
  notes: 'notes',
  password: 'password'
};

// Display validation errors
function displayValidationErrors(errors) {
  // Clear previous field errors and styling
  document.querySelectorAll('.field-error').forEach(el => el.remove());
  document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));

  // Display new errors
  Object.entries(errors).forEach(([field, messages]) => {
    const fieldKey = fieldIdMap[field] || field;
    const fieldElement = document.getElementById(fieldKey);
    if (fieldElement) {
      fieldElement.classList.add('is-invalid');

      // Add error message below field with better styling
      const errorElement = document.createElement('div');
      errorElement.className = 'field-error';
      errorElement.style.cssText = `
        color: #dc2626;
        font-size: 0.875rem;
        margin-top: 0.5rem;
        padding: 0.25rem 0.5rem;
        background: #fef2f2;
        border: 1px solid #fecaca;
        border-radius: 0.375rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
      `;

      // Add warning icon
      const icon = document.createElement('i');
      icon.className = 'fas fa-exclamation-circle';
      icon.style.fontSize = '0.75rem';

      errorElement.appendChild(icon);
      errorElement.appendChild(document.createTextNode(messages[0]));
      fieldElement.parentNode.appendChild(errorElement);
    }
  });
}

// Main form submission handler
document.getElementById('patron-form').addEventListener('submit', async function(e) {
    e.preventDefault();

    // Get fresh DOM elements each time
    const formMessage = document.getElementById('form-message');
    const submitButton = this.querySelector('button[type="submit"]');

    // Clear and reset message
    formMessage.innerText = '';
    formMessage.className = 'form-message';
    formMessage.style.color = '';

    const formData = {
        patron_id: document.getElementById('patron-id').value,
        firstname: document.getElementById('firstname').value,
        surname: document.getElementById('surname').value,
        email: document.getElementById('email').value,
        phone: document.getElementById('phone').value,
        category: document.getElementById('category').value,
        year_level: document.getElementById('year-level').value,
        course: document.getElementById('course').value,
        notes: document.getElementById('notes').value,
        password: document.getElementById('password').value
    };



    // Get fresh CSRF token
    let csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
    if (!csrfToken) {
        const csrfInput = document.querySelector('input[name="_token"]');
        csrfToken = csrfInput ? csrfInput.value : "{{ csrf_token() }}";
    }

    // Store original button state
    const originalButtonText = submitButton.innerHTML;

    // Update UI state
    submitButton.innerHTML = 'Adding...';
    submitButton.disabled = true;

    try {
        const response = await fetch("{{ route('add.patron') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": csrfToken,
                "Accept": "application/json"
            },
            body: JSON.stringify(formData)
        });

        const contentType = response.headers.get("content-type");
        let data;

        if (contentType && contentType.includes("application/json")) {
            data = await response.json();
        } else {
            throw new Error("Server returned non-JSON response");
        }

        if (response.ok && data.success) {
            formMessage.innerText = data.message;
            formMessage.style.cssText = `
              color: #059669;
              background: #f0fdf4;
              border: 1px solid #bbf7d0;
              border-radius: 0.375rem;
              padding: 0.75rem;
              margin: 1rem 0;
              font-weight: 500;
            `;

            // ONLY reset form on success
            this.reset();

            // Clear validation classes
            const inputs = this.querySelectorAll('input, select, textarea');
            inputs.forEach(input => {
                input.classList.remove('is-invalid', 'is-valid');
            });

            // Also save to local storage for demo consistency
            const patrons = load(S.PATRONS);
            const newPatron = {
                id: formData.patron_id,
                firstname: formData.firstname,
                surname: formData.surname,
                email: formData.email,
                phone: formData.phone,
                category: formData.category,
                yearLevel: formData.year_level,
                course: formData.course,
                notes: formData.notes,
                registered: new Date().toISOString().split('T')[0],
                fines: 0,
                status: 'active'
            };

            if (!patrons.some(p => p.id === newPatron.id)) {
                patrons.push(newPatron);
                save(S.PATRONS, patrons);
            }

            // Update UI
            renderPatronList();
            updateStats();

            setTimeout(() => {
                formMessage.innerText = '';
                formMessage.style.cssText = '';
            }, 4000);

        } else {
            // Handle validation errors or other server errors
            if (data.errors) {
                // Display validation errors but DON'T reset form
                displayValidationErrors(data.errors);
                formMessage.innerText = "";
                formMessage.style.cssText = `

                `;
            } else {
                formMessage.innerText = data.message || "Error adding patron.";
                formMessage.style.cssText = `
                  color: #dc2626;
                  background: #fef2f2;
                  border: 1px solid #fecaca;
                  border-radius: 0.375rem;
                  padding: 0.75rem;
                  margin: 1rem 0;
                  font-weight: 500;
                `;
            }
        }

    } catch (error) {
        console.error('Submission error:', error);

        if (error.name === 'TypeError' && error.message.includes('fetch')) {
            formMessage.innerText = "Network error: Failed to connect to server. Please check your connection.";
        } else if (error.message.includes('JSON')) {
            formMessage.innerText = "Server error: Invalid response received.";
        } else {
            formMessage.innerText = "An unexpected error occurred. Please try again.";
        }
        formMessage.style.cssText = `
          color: #dc2626;
          background: #fef2f2;
          border: 1px solid #fecaca;
          border-radius: 0.375rem;
          padding: 0.75rem;
          margin: 1rem 0;
          font-weight: 500;
        `;
    } finally {
        // Always restore button state
        submitButton.innerHTML = originalButtonText;
        submitButton.disabled = false;
    }
});

// Clear error styling when user starts typing in any field
document.querySelectorAll('#patron-form input, #patron-form select, #patron-form textarea').forEach(input => {
    input.addEventListener('input', function() {
        this.classList.remove('is-invalid');

        // Remove individual field error message
        const fieldError = this.parentNode.querySelector('.field-error');
        if (fieldError) {
            fieldError.remove();
        }

        // Also clear the main message if it's an error
        const formMessage = document.getElementById('form-message');
        if (formMessage.style.color === 'rgb(220, 38, 38)') {
            formMessage.innerText = '';
            formMessage.style.cssText = '';
        }
    });
});

// Manual reset function
window.resetPatronForm = function() {
    const form = document.getElementById('patron-form');
    form.reset();
    const formMessage = document.getElementById('form-message');
    formMessage.innerText = '';
    formMessage.className = 'form-message';
    formMessage.style.cssText = '';

    // Clear validation classes and error messages
    document.querySelectorAll('.field-error').forEach(el => el.remove());
    document.querySelectorAll('.is-invalid, .is-valid').forEach(el => {
        el.classList.remove('is-invalid', 'is-valid');
    });
};

// Sort patrons based on selected criteria
function sortPatrons(patrons, sortBy) {
  const sortedPatrons = [...patrons];

  switch(sortBy) {
    case 'name-asc':
      return sortedPatrons.sort((a, b) =>
        `${a.firstname} ${a.surname}`.localeCompare(`${b.firstname} ${b.surname}`)
      );
    case 'name-desc':
      return sortedPatrons.sort((a, b) =>
        `${b.firstname} ${b.surname}`.localeCompare(`${a.firstname} ${a.surname}`)
      );
    case 'id-asc':
      return sortedPatrons.sort((a, b) => a.id.localeCompare(b.id));
    case 'id-desc':
      return sortedPatrons.sort((a, b) => b.id.localeCompare(a.id));
    case 'date-newest':
      return sortedPatrons.sort((a, b) =>
        new Date(b.registered) - new Date(a.registered)
      );
    case 'date-oldest':
      return sortedPatrons.sort((a, b) =>
        new Date(a.registered) - new Date(b.registered)
      );
    case 'fines-high':
      return sortedPatrons.sort((a, b) => (b.fines || 0) - (a.fines || 0));
    case 'fines-low':
      return sortedPatrons.sort((a, b) => (a.fines || 0) - (b.fines || 0));
    default:
      return sortedPatrons;
  }
}

// Render patron list with optional filtering and sorting
function renderPatronList() {
  const searchTerm = qs('#search-input').value.toLowerCase();
  const sortBy = qs('#sort-by').value;
  const patrons = load(S.PATRONS);
  const listEl = qs('#patron-list');
  listEl.innerHTML = '';

  // Filter patrons based on search input
  let filteredPatrons = patrons;

  if (searchTerm) {
    filteredPatrons = filteredPatrons.filter(p =>
      p.id.toLowerCase().includes(searchTerm) ||
      p.firstname.toLowerCase().includes(searchTerm) ||
      p.surname.toLowerCase().includes(searchTerm) ||
      (p.email && p.email.toLowerCase().includes(searchTerm)) ||
      (p.phone && p.phone.toLowerCase().includes(searchTerm)) ||
      (p.course && p.course.toLowerCase().includes(searchTerm)) ||
      (p.yearLevel && p.yearLevel.toLowerCase().includes(searchTerm))
    );
  }

  // Sort patrons
  filteredPatrons = sortPatrons(filteredPatrons, sortBy);

  if (filteredPatrons.length === 0) {
    listEl.innerHTML = '<div class="muted" style="text-align:center;padding:20px;">No patrons found</div>';
    return;
  }

  filteredPatrons.forEach(patron => {
    // Get category name
    const categories = load(S.CATEGORIES);
    const category = categories.find(c => c.id === patron.category);
    const categoryName = category ? category.name : patron.category;

    // Format display values
    const yearLevelDisplay = patron.yearLevel || 'N/A';
    const courseDisplay = patron.course || 'N/A';

    const item = document.createElement('div');
    item.className = 'patron-item';
    item.innerHTML = `
      <div class="patron-info">
        <strong>${patron.firstname} ${patron.surname}</strong> (${patron.id})
        <div class="muted">${categoryName} • ${yearLevelDisplay} • ${courseDisplay} • ${patron.email}</div>
        <div class="muted small">Registered: ${new Date(patron.registered).toLocaleDateString()} • Fines: ₱${patron.fines || 0}</div>
      </div>
      <div class="patron-actions">
        <button class="edit-patron-btn" data-id="${patron.id}" style="background:#3b82f6"><i class="fas fa-edit"></i></button>
        <button class="delete-btn" data-id="${patron.id}" style="background:var(--danger)"><i class="fas fa-trash"></i></button>
      </div>
    `;
    listEl.appendChild(item);
  });

  // Add event listeners to buttons
  qsa('.edit-patron-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      const id = btn.dataset.id;
      const patron = patrons.find(p => p.id === id);
      if (patron) {
        openEditPatronModal(patron);
      }
    });
  });

  qsa('.delete-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      const id = btn.dataset.id;
      if (confirm('Are you sure you want to delete this patron?')) {
        const updatedPatrons = patrons.filter(p => p.id !== id);
        save(S.PATRONS, updatedPatrons);
        renderPatronList();
        updateStats();
      }
    });
  });
}

// Update statistics
function updateStats() {
  const patrons = load(S.PATRONS);
  const now = new Date();
  const thisMonth = now.getMonth();
  const thisYear = now.getFullYear();

  qs('#total-patrons').textContent = patrons.length;
  qs('#active-patrons').textContent = patrons.filter(p => p.status === 'active').length;

  const totalFines = patrons.reduce((sum, p) => sum + (p.fines || 0), 0);
  qs('#fines-owed').textContent = `₱${totalFines}`;

  // Count new patrons this month
  const newThisMonth = patrons.filter(p => {
    const regDate = new Date(p.registered);
    return regDate.getMonth() === thisMonth && regDate.getFullYear() === thisYear;
  }).length;

  qs('#new-this-month').textContent = newThisMonth;
}

// Open edit patron modal
function openEditPatronModal(patron) {
  // Populate the modal form with patron data
  qs('#edit-patron-id').value = patron.id;
  qs('#edit-firstname').value = patron.firstname;
  qs('#edit-surname').value = patron.surname;
  qs('#edit-email').value = patron.email || '';
  qs('#edit-phone').value = patron.phone || '';
  qs('#edit-category').value = patron.category;
  qs('#edit-year-level').value = patron.yearLevel || '';
  qs('#edit-course').value = patron.course || '';
  qs('#edit-notes').value = patron.notes || '';

  // Populate category dropdown in edit modal
  populateCategoryDropdown('edit-category');

  // Clear any previous error messages
  qsa('#edit-patron-form .field-error').forEach(el => el.remove());
  qsa('#edit-patron-form .is-invalid').forEach(el => el.classList.remove('is-invalid'));
  qs('#edit-form-message').textContent = '';
  qs('#edit-form-message').style.cssText = '';

  // Show the modal
  qs('#edit-patron-modal').style.display = 'flex';
}

// Validate edit patron form
function validateEditPatronForm() {
  const originalPatronId = qs('#edit-patron-id').value;
  const formData = {
    patron_id: originalPatronId,
    firstname: qs('#edit-firstname').value,
    surname: qs('#edit-surname').value,
    email: qs('#edit-email').value,
    phone: qs('#edit-phone').value,
    category: qs('#edit-category').value,
    year_level: qs('#edit-year-level').value,
    course: qs('#edit-course').value,
    notes: qs('#edit-notes').value,
    password: 'dummy-password' // Not needed for edit, but required by validation function
  };

  const validation = validatePatronForm(formData, true, originalPatronId);

  if (!validation.isValid) {
    // Clear previous errors
    qsa('#edit-patron-form .field-error').forEach(el => el.remove());
    qsa('#edit-patron-form .is-invalid').forEach(el => el.classList.remove('is-invalid'));

    // Display new errors with enhanced styling
    Object.entries(validation.errors).forEach(([field, messages]) => {
      const fieldKey = field === 'patron_id' ? 'edit-patron-id' : `edit-${fieldIdMap[field] || field}`;
      const fieldElement = document.getElementById(fieldKey);
      if (fieldElement) {
        fieldElement.classList.add('is-invalid');

        // Add error message below field with enhanced styling
        const errorElement = document.createElement('div');
        errorElement.className = 'field-error';
        errorElement.style.cssText = `
          color: #dc2626;
          font-size: 0.875rem;
          margin-top: 0.5rem;
          padding: 0.25rem 0.5rem;
          background: #fef2f2;
          border: 1px solid #fecaca;
          border-radius: 0.375rem;
          display: flex;
          align-items: center;
          gap: 0.5rem;
        `;

        // Add warning icon
        const icon = document.createElement('i');
        icon.className = 'fas fa-exclamation-circle';
        icon.style.fontSize = '0.75rem';

        errorElement.appendChild(icon);
        errorElement.appendChild(document.createTextNode(messages[0]));
        fieldElement.parentNode.appendChild(errorElement);
      }
    });
  }

  return validation.isValid;
}

// Update patron from modal form
function updatePatron() {
  if (!validateEditPatronForm()) {
    // Show error message in modal
    const msgEl = qs('#edit-form-message');
    msgEl.textContent = 'Please fix the validation errors above.';
    msgEl.style.cssText = `
      color: #dc2626;
      background: #fef2f2;
      border: 1px solid #fecaca;
      border-radius: 0.375rem;
      padding: 0.75rem;
      margin: 1rem 0;
      font-weight: 500;
    `;
    return false;
  }

  const patrons = load(S.PATRONS);
  const patronId = qs('#edit-patron-id').value;

  const patronData = {
    id: patronId,
    firstname: qs('#edit-firstname').value,
    surname: qs('#edit-surname').value,
    email: qs('#edit-email').value,
    phone: qs('#edit-phone').value,
    category: qs('#edit-category').value,
    yearLevel: qs('#edit-year-level').value,
    course: qs('#edit-course').value,
    notes: qs('#edit-notes').value,
    registered: patrons.find(p => p.id === patronId).registered,
    fines: patrons.find(p => p.id === patronId).fines,
    status: 'active'
  };

  const updatedPatrons = patrons.map(p => p.id === patronId ? patronData : p);
  save(S.PATRONS, updatedPatrons);

  // Show success message
  const msgEl = qs('#edit-form-message');
  msgEl.textContent = 'Patron updated successfully';
  msgEl.style.cssText = `
    color: #059669;
    background: #f0fdf4;
    border: 1px solid #bbf7d0;
    border-radius: 0.375rem;
    padding: 0.75rem;
    margin: 1rem 0;
    font-weight: 500;
  `;

  setTimeout(() => {
    qs('#edit-patron-modal').style.display = 'none';
    renderPatronList();
    updateStats();
  }, 1500);

  return true;
}

// Render category list
function renderCategoryList() {
  const categories = load(S.CATEGORIES);
  const listEl = qs('#category-list');
  listEl.innerHTML = '';

  if (categories.length === 0) {
    listEl.innerHTML = '<div class="muted" style="text-align:center;padding:20px;">No categories found</div>';
    return;
  }

  categories.forEach(category => {
    const item = document.createElement('div');
    item.className = 'patron-item';
    item.innerHTML = `
      <div class="patron-info">
        <strong>${category.name}</strong>
        <div class="muted">Loan period: ${category.loanPeriod} days • Max items: ${category.maxItems} • Annual fee: ₱${category.feeRate}</div>
      </div>
      <div class="patron-actions">
        <button class="edit-category-btn" data-id="${category.id}" style="background:#3b82f6"><i class="fas fa-edit"></i></button>
        <button class="delete-category-btn" data-id="${category.id}" style="background:var(--danger)"><i class="fas fa-trash"></i></button>
      </div>
    `;
    listEl.appendChild(item);
  });

  // Add event listeners to buttons
  qsa('.edit-category-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      const id = btn.dataset.id;
      const category = categories.find(c => c.id === id);
      if (category) {
        // Populate form for editing
        qs('#category-name').value = category.name;
        qs('#loan-period').value = category.loanPeriod;
        qs('#max-items').value = category.maxItems;
        qs('#fee-rate').value = category.feeRate;

        // Change form to edit mode
        qs('#category-form-title').textContent = 'Edit Category';
        qs('#save-category').innerHTML = '<i class="fas fa-save"></i> Update Category';
        qs('#cancel-category').style.display = 'block';
        qs('#category-form').dataset.editId = id;
      }
    });
  });

  qsa('.delete-category-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      const id = btn.dataset.id;
      const category = categories.find(c => c.id === id);
      if (category) {
        // Check if category is in use
        const patrons = load(S.PATRONS);
        const categoryInUse = patrons.some(p => p.category === id);

        if (categoryInUse) {
          qs('#delete-message').textContent = 'This category is currently in use by patrons and cannot be deleted.';
        } else {
          qs('#delete-message').textContent = '';
        }

        // Show delete confirmation modal
        qs('#delete-modal').style.display = 'flex';
        qs('#confirm-delete').dataset.deleteId = id;
      }
    });
  });
}

// Populate category dropdown in patron form
function populateCategoryDropdown(selectId = 'category') {
  const categories = load(S.CATEGORIES);
  const selectEl = qs(`#${selectId}`);
  selectEl.innerHTML = '<option value="">Select a category</option>';

  categories.forEach(category => {
    const option = document.createElement('option');
    option.value = category.id;
    option.textContent = category.name;
    selectEl.appendChild(option);
  });
}

// Validate category form
function validateCategoryForm() {
  let isValid = true;
  const requiredFields = [
    {id: 'category-name', error: 'category-name-error'},
    {id: 'loan-period', error: 'loan-period-error'},
    {id: 'max-items', error: 'max-items-error'}
  ];

  // Clear previous errors
  qsa('.error').forEach(el => el.style.display = 'none');
  qsa('.error-field').forEach(el => el.classList.remove('error-field'));

  // Check required fields
  requiredFields.forEach(field => {
    const element = qs(`#${field.id}`);
    if (!element.value.trim() || (element.type === 'number' && element.value < 1)) {
      element.classList.add('error-field');
      qs(`#${field.error}`).style.display = 'block';
      isValid = false;
    }
  });

  // Check if category name already exists (for new categories)
  const categoryName = qs('#category-name').value;
  const categories = load(S.CATEGORIES);
  const isEditMode = qs('#category-form').dataset.editId;

  if (!isEditMode && categories.some(c => c.name.toLowerCase() === categoryName.toLowerCase())) {
    qs('#category-name').classList.add('error-field');
    qs('#category-name-error').textContent = 'Category name already exists';
    qs('#category-name-error').style.display = 'block';
    isValid = false;
  }

  return isValid;
}

// Save category
function saveCategory() {
  if (!validateCategoryForm()) return false;

  const categories = load(S.CATEGORIES);
  const isEditMode = qs('#category-form').dataset.editId;

  const categoryData = {
    id: isEditMode || generateCategoryId(qs('#category-name').value),
    name: qs('#category-name').value,
    loanPeriod: parseInt(qs('#loan-period').value),
    maxItems: parseInt(qs('#max-items').value),
    feeRate: parseInt(qs('#fee-rate').value) || 0
  };

  let updatedCategories;
  if (isEditMode) {
    updatedCategories = categories.map(c => c.id === isEditMode ? categoryData : c);
  } else {
    updatedCategories = [...categories, categoryData];
  }

  save(S.CATEGORIES, updatedCategories);

  // Show success message
  const msgEl = qs('#category-form-message');
  msgEl.textContent = `Category ${isEditMode ? 'updated' : 'added'} successfully`;
  msgEl.style.cssText = `
    color: #059669;
    background: #f0fdf4;
    border: 1px solid #bbf7d0;
    border-radius: 0.375rem;
    padding: 0.75rem;
    margin: 1rem 0;
    font-weight: 500;
  `;

  // Reset form
  setTimeout(() => {
    msgEl.textContent = '';
    msgEl.style.cssText = '';
    resetCategoryForm();
    renderCategoryList();
    populateCategoryDropdown();
    populateCategoryDropdown('edit-category');
  }, 2000);

  return true;
}

// Generate category ID from name
function generateCategoryId(name) {
  return name.toLowerCase().replace(/\s+/g, '-');
}

// Reset category form
function resetCategoryForm() {
  qs('#category-form').reset();
  qs('#category-form-title').textContent = 'Add New Category';
  qs('#save-category').innerHTML = '<i class="fas fa-save"></i> Save Category';
  qs('#cancel-category').style.display = 'none';
  delete qs('#category-form').dataset.editId;
  qsa('.error').forEach(el => el.style.display = 'none');
  qsa('.error-field').forEach(el => el.classList.remove('error-field'));
}

// Delete category
function deleteCategory(id) {
  const categories = load(S.CATEGORIES);
  const updatedCategories = categories.filter(c => c.id !== id);
  save(S.CATEGORIES, updatedCategories);
  renderCategoryList();
  populateCategoryDropdown();
  populateCategoryDropdown('edit-category');
  qs('#delete-modal').style.display = 'none';
}

// Theme toggle functionality
function setThemeIcon() {
  const themeToggle = qs('#themeToggle');
  const isDay = document.documentElement.classList.contains('day-mode');
  themeToggle.innerHTML = isDay ? '<i class="fas fa-sun" style="color:var(--accent-2)"></i>' : '<i class="fas fa-moon" style="color:var(--accent-2)"></i>';
}

// Generate a strong random password
function generatePassword(length = 12) {
  const upper = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
  const lower = "abcdefghijklmnopqrstuvwxyz";
  const numbers = "0123456789";
  const symbols = "@$!%*?&";

  const allChars = upper + lower + numbers + symbols;

  let password = "";

  // Add 5–6 random numbers first
  const numCount = Math.floor(Math.random() * 2) + 5; // 5 or 6 numbers
  for (let i = 0; i < numCount; i++) {
    password += numbers.charAt(Math.floor(Math.random() * numbers.length));
  }

  // Fill the rest randomly
  for (let i = password.length; i < length; i++) {
    password += allChars.charAt(Math.floor(Math.random() * allChars.length));
  }

  // Shuffle to randomize positions
  password = password.split('').sort(() => Math.random() - 0.5).join('');

  return password;
}


// Initialize
function init() {
  ensureSamplePatrons();
  ensureSampleCategories();
  setupTabs();
  renderPatronList();
  updateStats();
  renderCategoryList();
  populateCategoryDropdown();
  populateCategoryDropdown('edit-category');

  // Event listeners
  qs('#clear-form').addEventListener('click', resetPatronForm);

  // Real-time search functionality
  qs('#search-input').addEventListener('input', () => {
    renderPatronList();
  });

  // Sort functionality
  qs('#sort-by').addEventListener('change', () => {
    renderPatronList();
  });

  // Category form functionality
  qs('#category-form').addEventListener('submit', e => {
    e.preventDefault();
    saveCategory();
  });

  qs('#cancel-category').addEventListener('click', resetCategoryForm);

  // Edit patron modal functionality
  qs('#edit-patron-form').addEventListener('submit', e => {
    e.preventDefault();
    updatePatron();
  });

  qs('#close-edit-patron-modal').addEventListener('click', () => {
    qs('#edit-patron-modal').style.display = 'none';
  });

  qs('#cancel-edit-patron').addEventListener('click', () => {
    qs('#edit-patron-modal').style.display = 'none';
  });

  // Delete modal functionality
  qs('#close-delete-modal').addEventListener('click', () => {
    qs('#delete-modal').style.display = 'none';
  });

  qs('#cancel-delete').addEventListener('click', () => {
    qs('#delete-modal').style.display = 'none';
  });

  qs('#confirm-delete').addEventListener('click', () => {
    const id = qs('#confirm-delete').dataset.deleteId;
    deleteCategory(id);
  });



  // Password functionality
  const passwordInput = document.getElementById("password");
  const toggleBtn = document.getElementById("toggle-password");
  const generateBtn = document.getElementById("generate-password");

  if (passwordInput && toggleBtn && generateBtn) {
    const eyeIcon = toggleBtn.querySelector("i");

    // Auto-generate password on load
    passwordInput.value = generatePassword();

    // Toggle password visibility
    toggleBtn.addEventListener("click", () => {
      const isHidden = passwordInput.type === "password";
      passwordInput.type = isHidden ? "text" : "password";
      eyeIcon.classList.toggle("fa-eye");
      eyeIcon.classList.toggle("fa-eye-slash");
    });

    // Regenerate password
    generateBtn.addEventListener("click", () => {
      passwordInput.value = generatePassword();
      passwordInput.type = "password";
      eyeIcon.classList.remove("fa-eye-slash");
      eyeIcon.classList.add("fa-eye");
    });
  }

  // Initialize theme from localStorage or system preference
  const saved = localStorage.getItem('koha_theme');
  if (saved === 'light') {
    document.documentElement.classList.add('day-mode');
  } else if (saved === 'dark') {
    document.documentElement.classList.remove('day-mode');
  } else {
    const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
    if (!prefersDark) document.documentElement.classList.add('day-mode');
  }
  setThemeIcon();
}

// Theme toggle event
qs('#themeToggle').addEventListener('click', () => {
  const isNowDay = document.documentElement.classList.toggle('day-mode');
  localStorage.setItem('koha_theme', isNowDay ? 'light' : 'dark');
  setThemeIcon();
});

// Initialize the application
init();





  </script>
</body>
</html>
