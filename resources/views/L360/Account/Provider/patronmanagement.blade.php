<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Patron Management Module</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="{{ asset('css/PatronManagement.css') }}">

  <style>
  </style>
</head>
<body>
  <div class="container">
    <header>
      <div style="width:48px;height:48px;border-radius:10px;background:linear-gradient(135deg,var(--accent),var(--accent-2));display:flex;align-items:center;justify-content:center;font-weight:700;color:white">
        <i class="fas fa-users"></i>
      </div>
      <div>
        <h1>Library360| Patron Management</h1>
        <div class="muted">Manage library patrons, accounts, and membership information</div>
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
      <div class="search-bar">
        <input type="text" id="search-input" placeholder="Search by name, ID, email, or phone number">
        <select id="search-category">
          <option value="all">All Categories</option>
          <option value="student">Student</option>
          <option value="faculty">Faculty</option>
          <option value="staff">Staff</option>
          <option value="community">Community Member</option>
        </select>
        <button id="search-btn"><i class="fas fa-search"></i> Search</button>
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

              <label for="email">Email Address</label>
              <input type="email" id="email">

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
                <option value="student">Student</option>
                <option value="faculty">Faculty</option>
                <option value="staff">Staff</option>
                <option value="community">Community Member</option>
              </select>
              <div id="category-error" class="error">Please select a category</div>

              <label for="branch" class="required">Home Library</label>
              <select id="branch" required>
                <option value="">Select a branch</option>
                <option value="main">Main Library</option>
                <option value="north">North Branch</option>
                <option value="south">South Branch</option>
                <option value="east">East Branch</option>
                <option value="west">West Branch</option>
              </select>
              <div id="branch-error" class="error">Please select a branch</div>
            </div>
          </div>
        </div>

        <div class="form-section">
          <h3>Additional Information</h3>
          <label for="address">Address</label>
          <textarea id="address" rows="3"></textarea>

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
          <div class="detail-card">
            <h3>Category List</h3>
            <div class="patron-list">
              <div class="patron-item">
                <div class="patron-info">
                  <strong>Student</strong>
                  <div class="muted">Loan period: 14 days • Max items: 10</div>
                </div>
                <div class="patron-actions">
                  <button class="edit-btn" style="background:#3b82f6"><i class="fas fa-edit"></i></button>
                </div>
              </div>
              <div class="patron-item">
                <div class="patron-info">
                  <strong>Faculty</strong>
                  <div class="muted">Loan period: 30 days • Max items: 20</div>
                </div>
                <div class="patron-actions">
                  <button class="edit-btn" style="background:#3b82f6"><i class="fas fa-edit"></i></button>
                </div>
              </div>
              <div class="patron-item">
                <div class="patron-info">
                  <strong>Staff</strong>
                  <div class="muted">Loan period: 21 days • Max items: 15</div>
                </div>
                <div class="patron-actions">
                  <button class="edit-btn" style="background:#3b82f6"><i class="fas fa-edit"></i></button>
                </div>
              </div>
              <div class="patron-item">
                <div class="patron-info">
                  <strong>Community Member</strong>
                  <div class="muted">Loan period: 14 days • Max items: 5</div>
                </div>
                <div class="patron-actions">
                  <button class="edit-btn" style="background:#3b82f6"><i class="fas fa-edit"></i></button>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div>
          <div class="detail-card">
            <h3>Add New Category</h3>
            <label for="category-name">Category Name</label>
            <input type="text" id="category-name">

            <label for="loan-period">Loan Period (days)</label>
            <input type="number" id="loan-period" value="14" min="1">

            <label for="max-items">Maximum Items</label>
            <input type="number" id="max-items" value="5" min="1">

            <label for="fee-rate">Annual Fee (₱)</label>
            <input type="number" id="fee-rate" value="0" min="0">

            <button style="margin-top:15px;"><i class="fas fa-plus"></i> Add Category</button>
          </div>
        </div>
      </div>
    </section>

    <!-- Reports Section -->
    <section id="reports" class="card" style="display:none" role="tabpanel">
      <h2>Patron Reports</h2>
      <p class="muted">Generate reports on patron activity and membership</p>

      <div class="grid">
        <div class="detail-card">
          <h3><i class="fas fa-chart-bar"></i> Membership Statistics</h3>
          <p>Generate reports on patron categories and registration trends.</p>
          <button style="margin-top:10px;"><i class="fas fa-download"></i> Generate Report</button>
        </div>

        <div class="detail-card">
          <h3><i class="fas fa-money-bill-wave"></i> Fines & Fees Report</h3>
          <p>View outstanding fines, payment history, and fee collection statistics.</p>
          <button style="margin-top:10px;"><i class="fas fa-download"></i> Generate Report</button>
        </div>

        <div class="detail-card">
          <h3><i class="fas fa-book"></i> Circulation Activity</h3>
          <p>Analyze borrowing patterns, popular items, and patron engagement.</p>
          <button style="margin-top:10px;"><i class="fas fa-download"></i> Generate Report</button>
        </div>

        <div class="detail-card">
          <h3><i class="fas fa-user-plus"></i> New Registrations</h3>
          <p>List of new patrons registered in a specific time period.</p>
          <button style="margin-top:10px;"><i class="fas fa-download"></i> Generate Report</button>
        </div>
      </div>
    </section>

    <footer>
    </footer>
  </div>

  <button class="theme-toggle" id="themeToggle" title="Toggle light/dark" aria-label="Toggle theme">
    <i class="fas fa-moon"></i>
  </button>

  <script>
    // Utility functions
    const qs = (s, el=document) => el.querySelector(s);
    const qsa = (s, el=document) => Array.from(el.querySelectorAll(s));
    const nowISO = () => new Date().toISOString();

    // Storage keys
    const S = {
      PATRONS: 'koha_demo_patrons'
    }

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
            email: 'juan@example.com',
            phone: '+63 912 345 6789',
            category: 'student',
            branch: 'main',
            address: '123 Main Street, Manila',
            notes: 'Science department student',
            registered: '2023-01-15',
            fines: 250,
            status: 'active'
          },
          {
            id: 'PATRON002',
            firstname: 'Maria',
            surname: 'Santos',
            email: 'maria@example.com',
            phone: '+63 917 890 1234',
            category: 'faculty',
            branch: 'north',
            address: '456 Oak Avenue, Quezon City',
            notes: 'Mathematics professor',
            registered: '2023-02-20',
            fines: 0,
            status: 'active'
          },
          {
            id: 'PATRON003',
            firstname: 'Antonio',
            surname: 'Reyes',
            email: 'antonio@example.com',
            phone: '+63 918 567 8901',
            category: 'staff',
            branch: 'south',
            address: '789 Pine Road, Makati',
            notes: 'Library staff member',
            registered: '2023-03-10',
            fines: 75,
            status: 'active'
          }
        ];
        save(S.PATRONS, samplePatrons);
      }
    }

    // Tab functionality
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
        }
      });
    });

    // Render patron list
    function renderPatronList() {
      const patrons = load(S.PATRONS);
      const listEl = qs('#patron-list');
      listEl.innerHTML = '';

      if (patrons.length === 0) {
        listEl.innerHTML = '<div class="muted" style="text-align:center;padding:20px;">No patrons found</div>';
        return;
      }

      patrons.forEach(patron => {
        const item = document.createElement('div');
        item.className = 'patron-item';
        item.innerHTML = `
          <div class="patron-info">
            <strong>${patron.firstname} ${patron.surname}</strong> (${patron.id})
            <div class="muted">${patron.category} • ${patron.branch} branch • Registered: ${new Date(patron.registered).toLocaleDateString()}</div>
          </div>
          <div class="patron-actions">
            <button class="edit-btn" data-id="${patron.id}" style="background:#3b82f6"><i class="fas fa-edit"></i></button>
            <button class="delete-btn" data-id="${patron.id}" style="background:var(--danger)"><i class="fas fa-trash"></i></button>
          </div>
        `;
        listEl.appendChild(item);
      });

      // Add event listeners to buttons
      qsa('.edit-btn').forEach(btn => {
        btn.addEventListener('click', () => {
          const id = btn.dataset.id;
          const patron = patrons.find(p => p.id === id);
          if (patron) {
            // Switch to add tab and populate form
            qsa('.tab').forEach(t => t.classList.remove('active'));
            qs('[data-tab="add"]').classList.add('active');
            qsa('section.card').forEach(s => s.style.display = 'none');
            qs('#add').style.display = 'block';

            // Populate form
            qs('#patron-id').value = patron.id;
            qs('#firstname').value = patron.firstname;
            qs('#surname').value = patron.surname;
            qs('#email').value = patron.email || '';
            qs('#phone').value = patron.phone || '';
            qs('#category').value = patron.category;
            qs('#branch').value = patron.branch;
            qs('#address').value = patron.address || '';
            qs('#notes').value = patron.notes || '';

            qs('#patron-id').setAttribute('readonly', true);
          }
        });
      });

      qsa('.delete-btn').forEach(btn => {
        btn.addEventListener('click', () => {
          const id = btn.dataset.id;
          if (confirm('Are you sure you want to delete this patron?')) {
            const patrons = load(S.PATRONS);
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

    // Form validation
    function validateForm() {
      let isValid = true;
      const requiredFields = [
        {id: 'patron-id', error: 'patron-id-error'},
        {id: 'firstname', error: 'firstname-error'},
        {id: 'surname', error: 'surname-error'},
        {id: 'category', error: 'category-error'},
        {id: 'branch', error: 'branch-error'}
      ];

      // Clear previous errors
      qsa('.error').forEach(el => el.style.display = 'none');
      qsa('.error-field').forEach(el => el.classList.remove('error-field'));

      // Check required fields
      requiredFields.forEach(field => {
        const element = qs(`#${field.id}`);
        if (!element.value.trim()) {
          element.classList.add('error-field');
          qs(`#${field.error}`).style.display = 'block';
          isValid = false;
        }
      });

      // Check if patron ID already exists (for new patrons)
      const patronId = qs('#patron-id').value;
      const patrons = load(S.PATRONS);
      const isEditMode = qs('#patron-id').hasAttribute('readonly');

      if (!isEditMode && patrons.some(p => p.id === patronId)) {
        qs('#patron-id').classList.add('error-field');
        qs('#patron-id-error').textContent = 'Patron ID already exists';
        qs('#patron-id-error').style.display = 'block';
        isValid = false;
      }

      return isValid;
    }

    // Save patron
    function savePatron() {
      if (!validateForm()) return false;

      const patrons = load(S.PATRONS);
      const patronId = qs('#patron-id').value;
      const isEditMode = qs('#patron-id').hasAttribute('readonly');

      const patronData = {
        id: patronId,
        firstname: qs('#firstname').value,
        surname: qs('#surname').value,
        email: qs('#email').value,
        phone: qs('#phone').value,
        category: qs('#category').value,
        branch: qs('#branch').value,
        address: qs('#address').value,
        notes: qs('#notes').value,
        registered: isEditMode ? patrons.find(p => p.id === patronId).registered : new Date().toISOString().split('T')[0],
        fines: isEditMode ? patrons.find(p => p.id === patronId).fines : 0,
        status: 'active'
      };

      let updatedPatrons;
      if (isEditMode) {
        updatedPatrons = patrons.map(p => p.id === patronId ? patronData : p);
      } else {
        updatedPatrons = [...patrons, patronData];
      }

      save(S.PATRONS, updatedPatrons);

      // Show success message
      const msgEl = qs('#form-message');
      msgEl.textContent = `Patron ${isEditMode ? 'updated' : 'added'} successfully`;
      msgEl.style.color = 'var(--accent)';

      setTimeout(() => {
        msgEl.textContent = '';
        if (!isEditMode) {
          qs('#patron-form').reset();
        }
      }, 2000);

      renderPatronList();
      updateStats();
      return true;
    }

    // Clear form
    function clearForm() {
      qs('#patron-form').reset();
      qs('#patron-id').removeAttribute('readonly');
      qsa('.error').forEach(el => el.style.display = 'none');
      qsa('.error-field').forEach(el => el.classList.remove('error-field'));
      qs('#form-message').textContent = '';
    }

    // Search functionality
    function searchPatrons() {
      const query = qs('#search-input').value.toLowerCase();
      const category = qs('#search-category').value;

      const patrons = load(S.PATRONS);
      let results = patrons;

      if (query) {
        results = results.filter(p =>
          p.id.toLowerCase().includes(query) ||
          p.firstname.toLowerCase().includes(query) ||
          p.surname.toLowerCase().includes(query) ||
          (p.email && p.email.toLowerCase().includes(query)) ||
          (p.phone && p.phone.toLowerCase().includes(query))
        );
      }

      if (category !== 'all') {
        results = results.filter(p => p.category === category);
      }

      const listEl = qs('#patron-list');
      listEl.innerHTML = '';

      if (results.length === 0) {
        listEl.innerHTML = '<div class="muted" style="text-align:center;padding:20px;">No patrons match your search</div>';
        return;
      }

      results.forEach(patron => {
        const item = document.createElement('div');
        item.className = 'patron-item';
        item.innerHTML = `
          <div class="patron-info">
            <strong>${patron.firstname} ${patron.surname}</strong> (${patron.id})
            <div class="muted">${patron.category} • ${patron.branch} branch • Registered: ${new Date(patron.registered).toLocaleDateString()}</div>
          </div>
          <div class="patron-actions">
            <button class="edit-btn" data-id="${patron.id}" style="background:#3b82f6"><i class="fas fa-edit"></i></button>
            <button class="delete-btn" data-id="${patron.id}" style="background:var(--danger)"><i class="fas fa-trash"></i></button>
          </div>
        `;
        listEl.appendChild(item);
      });

      // Add event listeners to buttons
      qsa('.edit-btn').forEach(btn => {
        btn.addEventListener('click', () => {
          const id = btn.dataset.id;
          const patron = patrons.find(p => p.id === id);
          if (patron) {
            // Switch to add tab and populate form
            qsa('.tab').forEach(t => t.classList.remove('active'));
            qs('[data-tab="add"]').classList.add('active');
            qsa('section.card').forEach(s => s.style.display = 'none');
            qs('#add').style.display = 'block';

            // Populate form
            qs('#patron-id').value = patron.id;
            qs('#firstname').value = patron.firstname;
            qs('#surname').value = patron.surname;
            qs('#email').value = patron.email || '';
            qs('#phone').value = patron.phone || '';
            qs('#category').value = patron.category;
            qs('#branch').value = patron.branch;
            qs('#address').value = patron.address || '';
            qs('#notes').value = patron.notes || '';

            qs('#patron-id').setAttribute('readonly', true);
          }
        });
      });

      qsa('.delete-btn').forEach(btn => {
        btn.addEventListener('click', () => {
          const id = btn.dataset.id;
          if (confirm('Are you sure you want to delete this patron?')) {
            const updatedPatrons = patrons.filter(p => p.id !== id);
            save(S.PATRONS, updatedPatrons);
            searchPatrons(); // Refresh search results
            updateStats();
          }
        });
      });
    }

    // Theme toggle functionality
    function setThemeIcon() {
      const isDay = document.documentElement.classList.contains('day-mode');
      themeToggle.innerHTML = isDay ? '<i class="fas fa-sun" style="color:var(--accent-2)"></i>' : '<i class="fas fa-moon" style="color:var(--accent-2)"></i>';
    }

    // Initialize
    function init() {
      ensureSamplePatrons();
      renderPatronList();
      updateStats();

      // Event listeners
      qs('#patron-form').addEventListener('submit', e => {
        e.preventDefault();
        savePatron();
      });

      qs('#clear-form').addEventListener('click', clearForm);
      qs('#search-btn').addEventListener('click', searchPatrons);
      qs('#search-input').addEventListener('keyup', e => {
        if (e.key === 'Enter') searchPatrons();
      });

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
