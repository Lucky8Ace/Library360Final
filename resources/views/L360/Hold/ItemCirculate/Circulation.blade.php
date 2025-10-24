<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Library Circulation System</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="{{ asset('css/circulate.css') }}">
  <style>

  </style>
</head>
<body>
  <div class="container">
    <div class="feu-badge">FEU Library</div>

    <header>
      <div style="width:48px;height:48px;border-radius:10px;background:linear-gradient(135deg,var(--accent),var(--accent-2));display:flex;align-items:center;justify-content:center;font-weight:700;color:white">
        <i class="fas fa-book"></i>
      </div>
      <div>
        <h1>LIBRARY360</h1>
        <div class="muted">Librarian Dashboard —> Circulation.</div>
      </div>
    </header>

    <div class="tabs" role="tablist">
      <div class="tab active" data-tab="checkout">Check Out</div>
      <div class="tab" data-tab="checkin">Check In</div>
      <div class="tab" data-tab="renewal">Renewal</div>
      <div class="tab" data-tab="reservations">Reservations</div>
      <div class="tab" data-tab="patrons">Patrons</div>

      <div class="tab" data-tab="logs">Circulation Logs</div>
    </div>

    <div id="views">
      <!-- CHECKOUT -->
      <section id="checkout" class="card" role="tabpanel">
        <div>
          <h3>Check Out — Scan/Enter Data</h3>

          <div class="loan-period-container">
            <div>
              <label for="checkout-patron" class="required-field">Patron (ID or Barcode)</label>
              <input id="checkout-patron" placeholder="e.g. PATRON001 or scan barcode" />
              <div id="patron-error" class="error">Please enter a patron ID</div>
            </div>
            <div>
              <label for="loan-period" class="required-field">Default Loan Period (days)</label>
              <input id="loan-period" type="number" value="7" min="1" />
            </div>
          </div>

          <!-- Fine settings section -->
          <div class="fine-settings">
            <div>
              <label for="fine-amount" class="required-field">Fine Amount Per Day</label>
              <input id="fine-amount" type="number" value="5" min="0" step="0.01" />
            </div>
            <div>
              <label for="fine-currency" class="required-field">Currency</label>
              <select id="fine-currency" class="currency-select">
                <option value="USD">USD ($)</option>
                <option value="EUR">EUR (€)</option>
                <option value="GBP">GBP (£)</option>
                <option value="JPY">JPY (¥)</option>
                <option value="PHP" selected>PHP (₱)</option>
                <option value="INR">INR (₹)</option>
                <option value="AUD">AUD (A$)</option>
                <option value="CAD">CAD (C$)</option>
              </select>
            </div>
          </div>

          <div style="margin-top:12px">
            <label for="checkout-barcode" class="required-field">Item Barcode</label>
            <div style="display:flex;gap:8px;align-items:center">
              <input id="checkout-barcode" placeholder="Scan or type item barcode" />
              <button id="btn-add-item">Add</button>
            </div>
            <div id="barcode-error" class="error">Please enter an item barcode</div>
            <div class="muted small" style="margin-top:6px">Added items will display below. You can change due date before confirming.</div>
          </div>

          <div style="margin-top:14px;display:flex;gap:8px;align-items:center">
            <button id="btn-confirm-checkout">Confirm Check Out</button>
          </div>

          <div id="checkout-msg" class="muted" style="margin-top:12px"></div>
        </div>

        <!-- Moved Items to Check Out section below the input fields -->
        <aside style="margin-top: 20px;">
          <h4>Items to Check Out</h4>
          <div class="list" id="checkout-items-list">
            <!-- item rows -->
          </div>
          <div style="margin-top:10px;display:flex;justify-content:space-between;align-items:center">
          <div class="muted">Total items: <span id="checkout-total">0</span></div>

          </div>
        </aside>
      </section>

      <!-- CHECKIN -->
      <section id="checkin" class="card" style="display:none">
        <h3>Check In — Scan Item</h3>
        <div style="display:flex;gap:8px;align-items:center;margin-top:8px">
          <input id="checkin-barcode" placeholder="Scan or type barcode to check in" />
          <button id="btn-checkin">Check In</button>
        </div>
        <div id="checkin-result" class="muted" style="margin-top:12px"></div>

        <div style="margin-top:14px">
          <h4>Quick Returns Batch</h4>
          <div style="display:flex;gap:8px;align-items:center">
            <input id="batch-barcode" placeholder="comma-separated barcodes or scan many then paste" />
            <button id="btn-batch-return">Batch Return</button>
          </div>
          <div id="batch-result" class="muted" style="margin-top:8px"></div>
        </div>
      </section>

      <!-- RENEWAL - SIMPLIFIED TAB -->
      <section id="renewal" class="card" style="display:none">
        <h3>Renew Items</h3>
        <div>
          <label for="renewal-search" class="required-field">Search by Item Barcode or Patron ID</label>
          <div style="display:flex;gap:8px;align-items:center">
            <input id="renewal-search" placeholder="Enter item barcode or patron ID" />
            <button id="btn-search-renewal">Search</button>
          </div>
          <div class="muted small" style="margin-top:6px">Search for items currently checked out to renew them.</div>
        </div>

        <div id="renewal-results" style="margin-top:20px">
          <h4>Active Loans</h4>
          <div class="list" id="active-loans-list">
            <!-- Active loans will be listed here -->
          </div>
        </div>

        <div id="renewal-msg" class="muted" style="margin-top:12px"></div>
      </section>

      <!-- RESERVATIONS -->
      <section id="reservations" class="card" style="display:none">
        <h3>Reservations — Place Holds</h3>

        <div class="loan-period-container">
          <div>
            <label for="reservation-patron" class="required-field">Patron (ID or Barcode)</label>
            <input id="reservation-patron" placeholder="e.g. PATRON001 or scan barcode" />
            <div id="reservation-patron-error" class="error">Please enter a patron ID</div>
          </div>
          <div>
            <label for="claim-date" class="required-field">Claim By Date</label>
            <input id="claim-date" type="date" />
          </div>
        </div>

        <div style="margin-top:12px">
          <label for="reservation-barcode" class="required-field">Item Barcode</label>
          <div style="display:flex;gap:8px;align-items:center">
            <input id="reservation-barcode" placeholder="Scan or type item barcode" />
            <button id="btn-add-reservation">Add</button>
          </div>
          <div id="reservation-barcode-error" class="error">Please enter an item barcode</div>
          <div class="muted small" style="margin-top:6px">Added items will display below. You can change claim date before confirming.</div>
        </div>

        <div id="reservation-msg" class="muted" style="margin-top:12px"></div>

        <!-- Items to Reserve (Temporary) -->
        <div style="margin-top: 20px;">
          <h4>Items to Reserve</h4>
          <div class="list" id="reservation-temp-list">
            <!-- Temporary reservation items will appear here -->
          </div>
          <div style="margin-top:10px;display:flex;justify-content:space-between;align-items:center">
            <div class="muted">Total items to reserve: <span id="reservation-temp-total">0</span></div>
          </div>
        </div>

        <!-- Active Reservations List -->
        <div style="margin-top: 20px;">
          <h4>Active Reservations</h4>
          <div class="sort-controls">
            <label for="reservation-sort">Sort by:</label>
            <select id="reservation-sort">
              <option value="date">Reservation Date</option>
              <option value="claim">Claim Date</option>
              <option value="patron">Patron</option>
              <option value="item">Item</option>
            </select>
            <button id="btn-apply-reservation-sort">Apply Sort</button>
          </div>
          <div class="list" id="reservations-list">
            <!-- Active reservations will appear here -->
          </div>
          <div style="margin-top:10px;display:flex;justify-content:space-between;align-items:center">
            <div class="muted">Total active reservations: <span id="reservations-total">0</span></div>
          </div>
        </div>
      </section>

      <!-- PATRONS -->
      <section id="patrons" class="card" style="display:none">
        <h3>Patrons</h3>
        <button id="btn-open-modal" style="margin-bottom: 16px;">
          <i class="fas fa-plus"></i> Add New Patron
        </button>

        <h4>Existing Patrons</h4>
        <div class="list" id="patron-list"></div>
      </section>

      <!-- ITEMS -->
      <section id="items" class="card" style="display:none">
        <h3>Items (Catalog)</h3>
        <div style="display:flex;gap:12px">
          <div style="flex:1">
            <label for="item-barcode" class="required-field">Barcode</label>
            <input id="item-barcode" placeholder="ITEM0001" />
            <label for="item-title" style="margin-top:8px" class="required-field">Title</label>
            <input id="item-title" placeholder="Book Title" />
            <label for="item-author" style="margin-top:8px">Author</label>
            <input id="item-author" placeholder="Author" />
            <label for="item-copy" style="margin-top:8px">Copy No.</label>
            <input id="item-copy" type="number" value="1" min="1" />
            <div style="margin-top:8px;display:flex;gap:8px">
              <button id="btn-add-item-catalog">Add/Update Item</button>
              <button id="btn-clear-item" style="background:var(--danger)">Clear</button>
            </div>
            <div id="item-msg" class="muted" style="margin-top:8px"></div>
          </div>

          <div style="width:360px">
            <h4>Catalog</h4>
            <div class="list" id="item-list"></div>
          </div>
        </div>
      </section>

      <!-- LOGS -->
      <section id="logs" class="card" style="display:none">
        <h3>Circulation Logs</h3>
        <div class="sort-controls">
          <label for="sort-field">Sort by:</label>
          <select id="sort-field">
            <option value="date">Date</option>
            <option value="patron">Patron ID</option>
            <option value="barcode">Item Barcode</option>
            <option value="type">Transaction Type</option>
          </select>

          <label for="sort-order">Order:</label>
          <select id="sort-order">
            <option value="desc">Newest/Descending</option>
            <option value="asc">Oldest/Ascending</option>
          </select>

          <button id="btn-apply-sort">Apply Sort</button>
          <button id="btn-export-csv">Export CSV</button>
        </div>

        <div style="display:flex;gap:12px;align-items:center;margin-top:8px">
          <div class="muted">Total logs: <span id="logs-count">0</span></div>
        </div>
        <div class="list" id="logs-list" style="margin-top:8px"></div>
      </section>
    </div>

    <footer></footer>
  </div>

  <!-- Patron Modal -->
  <div id="patron-modal" class="modal">
    <div class="modal-content">
      <div class="modal-header">
        <h2>Add New Patron</h2>
        <button class="close-modal">&times;</button>
      </div>
      <form id="patron-form">
        <div class="grid">
          <div>
            <div class="form-section">
              <h3>Personal Information</h3>
              <label for="patron-id" class="required-field">Patron ID</label>
              <input type="text" id="patron-id">
              <div id="patron-id-error" class="error">Please enter a patron ID</div>

              <label for="firstname" class="required-field">First Name</label>
              <input type="text" id="firstname">
              <div id="firstname-error" class="error">Please enter a first name</div>

              <label for="surname" class="required-field">Surname</label>
              <input type="text" id="surname">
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
              <label for="category" class="required-field">Patron Category</label>
              <select id="category">
                <option value="">Select a category</option>
                <option value="student">Student</option>
                <option value="faculty">Faculty</option>
                <option value="staff">Staff</option>
                <option value="community">Community Member</option>
              </select>
              <div id="category-error" class="error">Please select a category</div>

              <label for="branch" class="required-field">Home Library</label>
              <select id="branch">
                <option value="">Select a branch</option>
                <option value="main">Main Library</option>
                <option value="north">North Branch</option>
                <option value="south">South Branch</option>
                <option value="east">East Branch</option>
                <option value="west">West Branch</option>
              </select>
              <div id="branch-error" class="error">Please select a branch</div>

              <!-- New fields: Year Level and Course -->
              <label for="year-level">Year Level</label>
              <select id="year-level">
                <option value="">Select year level</option>
                <option value="1st Year">1st Year</option>
                <option value="2nd Year">2nd Year</option>
                <option value="3rd Year">3rd Year</option>
                <option value="4th Year">4th Year</option>
                <option value="5th Year">5th Year</option>
                <option value="Graduate">Graduate</option>
              </select>

              <label for="course">Course/Program</label>
              <input type="text" id="course" placeholder="e.g. BS Computer Science">
            </div>
          </div>
        </div>

        <div class="form-section">
          <h3>Additional Information</h3>
          <!-- Address field has been removed -->
          <label for="notes">Notes</label>
          <textarea id="notes" rows="2"></textarea>
        </div>

        <div style="margin-top:20px;display:flex;gap:10px;">
          <button type="submit" id="save-patron"><i class="fas fa-save"></i> Save Patron</button>
          <button type="button" id="clear-form" style="background:var(--danger)"><i class="fas fa-times"></i> Clear Form</button>
        </div>
        <div id="form-message" class="muted" style="margin-top:12px;"></div>
      </form>
    </div>
  </div>

  <button class="theme-toggle" id="themeToggle" title="Toggle light/dark" aria-label="Toggle theme">
    <i class="fas fa-moon"></i>
  </button>

  <script>
    // Utility helpers
    const qs = (s, el=document)=>el.querySelector(s);
    const qsa = (s, el=document)=>Array.from(el.querySelectorAll(s));
    const nowISO = ()=>new Date().toISOString();
    const formatDate = d=> new Date(d).toLocaleString();
    const daysBetween = (a,b)=> Math.ceil((new Date(b)-new Date(a))/(1000*60*60*24));

    // default fine per day (will be overridden by user input)
    let FINE_PER_DAY = 5;
    let CURRENCY = 'PHP';

    // Storage keys
    const S = {
      PATRONS:'koha_demo_patrons',
      ITEMS:'koha_demo_items',
      TRANSACTIONS:'koha_demo_transactions',
      RENEWALS:'koha_demo_renewals',
      RESERVATIONS:'koha_demo_reservations' // New key
    }

    // load/save helpers
    const load = k => JSON.parse(localStorage.getItem(k) || '[]');
    const save = (k,v) => localStorage.setItem(k, JSON.stringify(v));

    // initialize sample data if empty
    function ensureSampleData(){
      if(!localStorage.getItem(S.PATRONS)){
        save(S.PATRONS,[
          {id:'PATRON001',name:'Juan Dela Cruz',email:'juan@example.com', category:'student', yearLevel:'2nd Year', course:'BS Computer Science'},
          {id:'PATRON002',name:'Maria Santos',email:'maria@example.com', category:'faculty', yearLevel:'', course:'Department of Mathematics'},
          {id:'PATRON003',name:'Carlos Reyes',email:'carlos@example.com', category:'student', yearLevel:'4th Year', course:'BS Information Technology'}
        ]);
      }
      if(!localStorage.getItem(S.ITEMS)){
        save(S.ITEMS,[
          {barcode:'ITEM0001',title:'Introduction to Programming',author:'A. Author',copy:1,available:true},
          {barcode:'ITEM0002',title:'Web Development Basics',author:'B. Builder',copy:1,available:true},
          {barcode:'ITEM0003',title:'Data Structures',author:'C. Coder',copy:1,available:true},
          {barcode:'ITEM0004',title:'Algorithms',author:'D. Developer',copy:1,available:true}
        ]);
      }
      if(!localStorage.getItem(S.TRANSACTIONS)) {
        // Add sample transactions with some checked out items
        const sampleTransactions = [
          {
            type:'checkout',
            barcode:'ITEM0001',
            patron:'PATRON001',
            patronName:'Juan Dela Cruz',
            due:new Date(Date.now() + 7*24*60*60*1000).toISOString(),
            ts:new Date(Date.now() - 2*24*60*60*1000).toISOString()
          },
          {
            type:'checkout',
            barcode:'ITEM0002',
            patron:'PATRON002',
            patronName:'Maria Santos',
            due:new Date(Date.now() + 5*24*60*60*1000).toISOString(),
            ts:new Date(Date.now() - 1*24*60*60*1000).toISOString()
          },
          {
            type:'checkin',
            barcode:'ITEM0003',
            patron:'PATRON001',
            patronName:'Juan Dela Cruz',
            ts:new Date(Date.now() - 3*24*60*60*1000).toISOString()
          },
          {
            type:'renewal',
            barcode:'ITEM0004',
            patron:'PATRON003',
            patronName:'Carlos Reyes',
            extensionDays: 7,
            ts:new Date(Date.now() - 4*24*60*60*1000).toISOString()
          }
        ];
        save(S.TRANSACTIONS, sampleTransactions);
      }
      if(!localStorage.getItem(S.RENEWALS)) save(S.RENEWALS,[]);
      if(!localStorage.getItem(S.RESERVATIONS)) {
        // Add sample reservations
        const sampleReservations = [
          {
            id: 'RES001',
            barcode: 'ITEM0001',
            patron: 'PATRON001',
            patronName: 'Juan Dela Cruz',
            reservedDate: new Date(Date.now() - 2*24*60*60*1000).toISOString(),
            claimByDate: new Date(Date.now() + 5*24*60*60*1000).toISOString(),
            status: 'active'
          },
          {
            id: 'RES002',
            barcode: 'ITEM0003',
            patron: 'PATRON002',
            patronName: 'Maria Santos',
            reservedDate: new Date(Date.now() - 1*24*60*60*1000).toISOString(),
            claimByDate: new Date(Date.now() + 3*24*60*60*1000).toISOString(),
            status: 'active'
          }
        ];
        save(S.RESERVATIONS, sampleReservations);
      }
    }

    ensureSampleData();

    // App state
    const state = {
      checkoutItems:[],
      reservationItems:[],
      loanPeriod:7,
      currentEditingPatron: null,
      currentRenewalItem: null,
      sortField: 'date',
      sortOrder: 'desc',
      reservationSort: 'date'
    }

    // ---------- Tabs ----------
    function setupTabs() {
      qsa('.tab').forEach(tab => {
        tab.addEventListener('click', () => {
          // Remove active class from all tabs
          qsa('.tab').forEach(t => t.classList.remove('active'));

          // Add active class to clicked tab
          tab.classList.add('active');

          // Hide all sections
          qsa('#views > section').forEach(section => {
            section.style.display = 'none';
          });

          // Show the selected section
          const tabId = tab.dataset.tab;
          const section = qs(`#${tabId}`);
          if (section) {
            section.style.display = 'block';
          }

          // Render content for the active tab
          renderAll();
        });
      });
    }

    // Initialize tabs
    setupTabs();

    // ---------- Patrons Modal ----------
    const modal = qs('#patron-modal');
    const openModalBtn = qs('#btn-open-modal');
    const closeModalBtn = qs('.close-modal');
    const patronForm = qs('#patron-form');
    const clearFormBtn = qs('#clear-form');

    // Open modal
    openModalBtn.addEventListener('click', () => {
      state.currentEditingPatron = null;
      clearForm();
      modal.style.display = 'flex';
    });

    // Close modal
    closeModalBtn.addEventListener('click', () => {
      modal.style.display = 'none';
    });

    // Click outside modal to close
    window.addEventListener('click', (e) => {
      if (e.target === modal) {
        modal.style.display = 'none';
      }
    });

    // Clear form
    clearFormBtn.addEventListener('click', clearForm);

    function clearForm() {
      patronForm.reset();
      qs('#form-message').textContent = '';
      state.currentEditingPatron = null;
    }

    // Save patron function
    patronForm.addEventListener('submit', function(e) {
      e.preventDefault();

      const patronId = qs('#patron-id').value.trim();
      const firstname = qs('#firstname').value.trim();
      const surname = qs('#surname').value.trim();
      const category = qs('#category').value;
      const branch = qs('#branch').value;
      const yearLevel = qs('#year-level').value;
      const course = qs('#course').value.trim();
      const email = qs('#email').value.trim();
      const phone = qs('#phone').value.trim();
      const notes = qs('#notes').value.trim();

      // Basic validation
      if (!patronId || !firstname || !surname || !category || !branch) {
        qs('#form-message').textContent = 'Please fill in all required fields';
        qs('#form-message').style.color = 'var(--danger)';
        return;
      }

      const patrons = load(S.PATRONS);

      // Check if patron ID already exists (unless we're editing)
      if (!state.currentEditingPatron && patrons.some(p => p.id === patronId)) {
        qs('#form-message').textContent = 'Patron ID already exists';
        qs('#form-message').style.color = 'var(--danger)';
        return;
      }

      const patronData = {
        id: patronId,
        name: `${firstname} ${surname}`,
        firstname,
        surname,
        email,
        phone,
        category,
        branch,
        yearLevel,
        course,
        notes,
        joined: nowISO()
      };

      if (state.currentEditingPatron) {
        // Update existing patron
        const index = patrons.findIndex(p => p.id === state.currentEditingPatron);
        if (index !== -1) {
          patrons[index] = {...patrons[index], ...patronData};
        }
      } else {
        // Add new patron
        patrons.push(patronData);
      }

      save(S.PATRONS, patrons);
      qs('#form-message').textContent = `Patron ${state.currentEditingPatron ? 'updated' : 'added'} successfully`;
      qs('#form-message').style.color = 'var(--accent)';

      setTimeout(() => {
        modal.style.display = 'none';
        renderPatrons();
      }, 1500);
    });

    // ---------- Patrons List ----------
    function renderPatrons(){
      const list = load(S.PATRONS);
      const el = qs('#patron-list'); el.innerHTML='';

      if (list.length === 0) {
        el.innerHTML = '<div class="muted" style="text-align: center; padding: 20px;">No patrons found. Add a new patron to get started.</div>';
        return;
      }

      list.forEach(p=>{
        const r = document.createElement('div'); r.className='row';
        r.innerHTML = `<div style="flex: 1;">
                         <div><strong>${p.id}</strong> - ${p.name}</div>
                         <div class="muted small">${p.category} ${p.yearLevel ? '· ' + p.yearLevel : ''} ${p.course ? '· ' + p.course : ''}</div>
                         <div class="muted small">${p.email || 'no email'}</div>
                       </div>
                       <div style="display:flex;gap:8px">
                         <button data-id='${p.id}' class='btn-edit'>Edit</button>
                         <button data-id='${p.id}' class='btn-del' style='background:var(--danger)'>Delete</button>
                       </div>`;
        el.appendChild(r);
      });

      // Add event listeners for edit and delete buttons
      qsa('.btn-edit').forEach(btn => {
        btn.addEventListener('click', () => {
          const patronId = btn.dataset.id;
          const patrons = load(S.PATRONS);
          const patron = patrons.find(p => p.id === patronId);

          if (patron) {
            state.currentEditingPatron = patronId;
            qs('#patron-id').value = patron.id;
            qs('#firstname').value = patron.firstname || '';
            qs('#surname').value = patron.surname || '';
            qs('#email').value = patron.email || '';
            qs('#phone').value = patron.phone || '';
            qs('#category').value = patron.category || '';
            qs('#branch').value = patron.branch || '';
            qs('#year-level').value = patron.yearLevel || '';
            qs('#course').value = patron.course || '';
            qs('#notes').value = patron.notes || '';

            modal.style.display = 'flex';
          }
        });
      });

      qsa('.btn-del').forEach(btn => {
        btn.addEventListener('click', () => {
          const patronId = btn.dataset.id;
          if (confirm(`Are you sure you want to delete patron ${patronId}?`)) {
            const patrons = load(S.PATRONS);
            const updatedPatrons = patrons.filter(p => p.id !== patronId);
            save(S.PATRONS, updatedPatrons);
            renderPatrons();
          }
        });
      });
    }

    // ---------- Items (catalog) ----------
    function renderItems(){
      const list = load(S.ITEMS); const el = qs('#item-list'); el.innerHTML='';
      list.forEach(i=>{
        const r = document.createElement('div'); r.className='row';
        r.innerHTML = `<div><strong>${i.barcode}</strong><div class='muted small'>${i.title} · ${i.author} · Copy ${i.copy} · ${i.available?'<span class="pill">Available</span>':'<span class="pill">On loan</span>'}</div></div>
                       <div style="display:flex;gap:8px"><button data-b='${i.barcode}' class='btn-edit-item'>Edit</button><button data-b='${i.barcode}' class='btn-del-item' style='background:var(--danger)'>Delete</button></div>`;
        el.appendChild(r);
      });
    }

    // ---------- Check Out flow ----------
    function renderCheckoutItems(){
      const el=qs('#checkout-items-list'); el.innerHTML='';
      state.checkoutItems.forEach(item=>{
        const itemData = load(S.ITEMS).find(x=>x.barcode===item.barcode);
        const row = document.createElement('div');
        row.className = 'checkout-item';
        row.innerHTML = `
          <div class="checkout-item-info">
            <div><strong>${item.barcode}</strong></div>
            <div class='muted small'>${itemData ? itemData.title : '--'}</div>
          </div>
          <div class="checkout-item-actions">
            <button data-b='${item.barcode}' class='btn-remove-item' style='background:var(--danger)'>Remove</button>
          </div>
        `;
        el.appendChild(row);
      });

      qs('#checkout-total').textContent = state.checkoutItems.length;

      // Add event listeners for remove buttons
      qsa('.btn-remove-item').forEach(b=>{
        b.onclick=()=>{
          state.checkoutItems = state.checkoutItems.filter(x=>x.barcode!==b.dataset.b);
          renderCheckoutItems();
        }
      });
    }

    qs('#btn-add-item').onclick = ()=>{
      // Validate both fields before adding
      const isPatronValid = validatePatronField();
      const isBarcodeValid = validateBarcodeField();

      if (!isPatronValid || !isBarcodeValid) {
        qs('#checkout-msg').textContent='Please fill all required fields';
        qs('#checkout-msg').style.color = 'var(--danger)';
        setTimeout(()=>{
          qs('#checkout-msg').textContent='';
          qs('#checkout-msg').style.color = '';
        }, 2000);
        return;
      }

      const patronId = qs('#checkout-patron').value.trim();
      const barcode = qs('#checkout-barcode').value.trim();

      if(state.checkoutItems.some(item => item.barcode === barcode)){
        qs('#checkout-msg').textContent='Item already added';
        qs('#checkout-msg').style.color = 'var(--danger)';
        setTimeout(()=>{
          qs('#checkout-msg').textContent='';
          qs('#checkout-msg').style.color = '';
        }, 1200);
        return;
      }

      // Calculate due date based on loan period
      const loanPeriod = Number(qs('#loan-period').value) || 7;
      const dueDate = new Date();
      dueDate.setDate(dueDate.getDate() + loanPeriod);

      // Add item with due date
      state.checkoutItems.push({
        barcode,
        dueDate: dueDate.toISOString()
      });

      qs('#checkout-barcode').value='';
      qs('#checkout-barcode').classList.remove('validation-success');
      qs('#checkout-msg').textContent = 'Item added successfully';
      qs('#checkout-msg').style.color = 'var(--accent)';
      setTimeout(()=>{
        qs('#checkout-msg').textContent='';
        qs('#checkout-msg').style.color = '';
        }, 1200);
      renderCheckoutItems();
    }

    qs('#btn-confirm-checkout').onclick = ()=>{
      // Validate patron field again before checkout
      if (!validatePatronField()) {
        qs('#checkout-msg').textContent='Please enter a patron ID';
        qs('#checkout-msg').style.color = 'var(--danger)';
        setTimeout(()=>{
          qs('#checkout-msg').textContent='';
          qs('#checkout-msg').style.color = '';
        }, 2000);
        return;
      }

      const patronQ = qs('#checkout-patron').value.trim();
      if(!patronQ){
        qs('#checkout-msg').textContent='Enter patron ID';
        qs('#checkout-msg').style.color = 'var(--danger)';
        setTimeout(()=>{
          qs('#checkout-msg').textContent='';
          qs('#checkout-msg').style.color = '';
        }, 2000);
        return;
      }

      const patron = load(S.PATRONS).find(x=>x.id===patronQ || x.id.toLowerCase()===patronQ.toLowerCase());
      if(!patron){
        qs('#checkout-msg').textContent='Patron not found';
        qs('#checkout-msg').style.color = 'var(--danger)';
        setTimeout(()=>{
          qs('#checkout-msg').textContent='';
          qs('#checkout-msg').style.color = '';
        }, 2000);
        return;
      }

      if(state.checkoutItems.length===0){
        qs('#checkout-msg').textContent='No items selected';
        qs('#checkout-msg').style.color = 'var(--danger)';
        setTimeout(()=>{
          qs('#checkout-msg').textContent='';
          qs('#checkout-msg').style.color = '';
        }, 2000);
        return;
      }

      const items = load(S.ITEMS);
      const txs = load(S.TRANSACTIONS);

      // Process each item
      state.checkoutItems.forEach(item=>{
        const itmIdx = items.findIndex(x=>x.barcode===item.barcode);
        // Mark unavailable if exists
        if(itmIdx>=0) items[itmIdx].available = false;

        txs.push({
          type:'checkout',
          barcode:item.barcode,
          patron:patron.id,
          patronName:patron.name,
          due:item.dueDate,
          ts:nowISO()
        });
      });

      save(S.ITEMS,items);
      save(S.TRANSACTIONS,txs);
      qs('#checkout-msg').textContent = `Checked out ${state.checkoutItems.length} item(s) to ${patron.name}.`;
      qs('#checkout-msg').style.color = 'var(--accent)';
      state.checkoutItems=[];
      renderCheckoutItems();
      renderItems();
      renderLogs();
      setTimeout(()=>{
        qs('#checkout-msg').textContent='';
        qs('#checkout-msg').style.color = '';
      }, 2500);
    }

    // Add validation on input fields
    qs('#checkout-patron').addEventListener('input', validatePatronField);
    qs('#checkout-barcode').addEventListener('input', validateBarcodeField);

    // ---------- Check In flow ----------
    qs('#btn-checkin').onclick = ()=>{
      const bc = qs('#checkin-barcode').value.trim();
      if(!bc) return;
      qs('#checkin-barcode').value='';
      qs('#checkin-result').textContent = `Checked in ${bc}.`;
      setTimeout(()=>qs('#checkin-result').textContent='',3500);
    }

    // ---------- Renewal Tab Functionality ----------
    const renewalSearch = qs('#renewal-search');
    const btnSearchRenewal = qs('#btn-search-renewal');
    const renewalResults = qs('#renewal-results');
    const renewalMsg = qs('#renewal-msg');

    // Search for items to renew
    btnSearchRenewal.addEventListener('click', () => {
      const query = renewalSearch.value.trim();
      if (!query) {
        renewalMsg.textContent = 'Please enter a barcode or patron ID';
        renewalMsg.style.color = 'var(--danger)';
        setTimeout(() => renewalMsg.textContent = '', 2000);
        return;
      }

      renewalMsg.textContent = 'Searching...';
      renewalMsg.style.color = 'var(--accent)';

      // Find active loans that match the query
      const transactions = load(S.TRANSACTIONS);
      const items = load(S.ITEMS);
      const activeLoans = transactions.filter(t =>
        t.type === 'checkout' &&
        (t.barcode.toLowerCase().includes(query.toLowerCase()) ||
         t.patron.toLowerCase().includes(query.toLowerCase()))
      );

      renderActiveLoans(activeLoans, items);

      if (activeLoans.length === 0) {
        renewalMsg.textContent = 'No active loans found';
        renewalMsg.style.color = 'var(--danger)';
      } else {
        renewalMsg.textContent = `Found ${activeLoans.length} active loan(s)`;
        renewalMsg.style.color = 'var(--accent)';
      }

      setTimeout(() => renewalMsg.textContent = '', 3000);
    });

    // Render active loans for renewal
    function renderActiveLoans(loans, items) {
      const el = qs('#active-loans-list');
      el.innerHTML = '';

      if (loans.length === 0) {
        el.innerHTML = '<div class="muted" style="text-align: center; padding: 20px;">No active loans found</div>';
        return;
      }

      loans.forEach(loan => {
        const item = items.find(i => i.barcode === loan.barcode);
        const dueDate = new Date(loan.due);
        const isOverdue = dueDate < new Date();

        const loanEl = document.createElement('div');
        loanEl.className = 'active-loan';
        loanEl.innerHTML = `
          <div>
            <strong>${loan.barcode}</strong> - ${item ? item.title : 'Unknown Item'}
            <div class="muted small">Checked out to: ${loan.patronName} (${loan.patron})</div>
            <div class="muted small">Due: ${dueDate.toLocaleDateString()} ${isOverdue ? '<span style="color:var(--danger)">(Overdue)</span>' : ''}</div>
          </div>
          <div class="renewal-form">
            <label for="renewal-days-${loan.barcode}" class="small">Extend by:</label>
            <select id="renewal-days-${loan.barcode}">
              <option value="7">7 days</option>
              <option value="14" selected>14 days</option>
              <option value="21">21 days</option>
              <option value="30">30 days</option>
            </select>
            <button class="renew-btn" data-barcode="${loan.barcode}" data-due="${loan.due}">Renew</button>
          </div>
        `;

        el.appendChild(loanEl);
      });

      // Add event listeners to renewal buttons
      qsa('.renew-btn').forEach(btn => {
        btn.addEventListener('click', () => {
          const barcode = btn.dataset.barcode;
          const currentDue = btn.dataset.due;
          const extensionDays = parseInt(qs(`#renewal-days-${barcode}`).value);

          renewLoan(barcode, currentDue, extensionDays);
        });
      });
    }

    // Renew a loan
    function renewLoan(barcode, currentDue, extensionDays) {
      const transactions = load(S.TRANSACTIONS);
      const renewals = load(S.RENEWALS);
      const items = load(S.ITEMS);

      // Find the transaction to renew
      const transactionIndex = transactions.findIndex(t =>
        t.type === 'checkout' && t.barcode === barcode
      );

      if (transactionIndex === -1) {
        renewalMsg.textContent = 'Error: Loan not found';
        renewalMsg.style.color = 'var(--danger)';
        setTimeout(() => renewalMsg.textContent = '', 3000);
        return;
      }

      // Calculate new due date
      const newDueDate = new Date(currentDue);
      newDueDate.setDate(newDueDate.getDate() + extensionDays);

      // Update the transaction
      transactions[transactionIndex].due = newDueDate.toISOString();

      // Add renewal record
      renewals.push({
        barcode: barcode,
        originalDue: currentDue,
        newDue: newDueDate.toISOString(),
        extensionDays: extensionDays,
        renewedAt: nowISO()
      });

      // Save changes
      save(S.TRANSACTIONS, transactions);
      save(S.RENEWALS, renewals);

      // Update UI
      const item = items.find(i => i.barcode === barcode);
      renewalMsg.textContent = `Renewed ${barcode} (${item ? item.title : ''}) for ${extensionDays} days. New due date: ${newDueDate.toLocaleDateString()}`;
      renewalMsg.style.color = 'var(--accent)';

      // Refresh the active loans list
      const query = renewalSearch.value.trim();
      const activeLoans = transactions.filter(t =>
        t.type === 'checkout' &&
        (t.barcode.toLowerCase().includes(query.toLowerCase()) ||
         t.patron.toLowerCase().includes(query.toLowerCase()))
      );
      renderActiveLoans(activeLoans, items);

      // Refresh logs
      renderLogs();

      setTimeout(() => renewalMsg.textContent = '', 4000);
    }

    // ---------- Reservations Functionality ----------
    function setupReservations() {
      // Set default claim date to 7 days from now
      const claimDateInput = qs('#claim-date');
      const defaultClaimDate = new Date();
      defaultClaimDate.setDate(defaultClaimDate.getDate() + 7);
      claimDateInput.valueAsDate = defaultClaimDate;

      // Add reservation item
      qs('#btn-add-reservation').onclick = () => {
        // Validate both fields before adding
        const isPatronValid = validateReservationPatronField();
        const isBarcodeValid = validateReservationBarcodeField();

        if (!isPatronValid || !isBarcodeValid) {
          qs('#reservation-msg').textContent='Please fill all required fields';
          qs('#reservation-msg').style.color = 'var(--danger)';
          setTimeout(()=>{
            qs('#reservation-msg').textContent='';
            qs('#reservation-msg').style.color = '';
          }, 2000);
          return;
        }

        const patronId = qs('#reservation-patron').value.trim();
        const barcode = qs('#reservation-barcode').value.trim();
        const claimDate = qs('#claim-date').value;

        // REMOVED: Catalog validation check
        // We no longer check if the item exists in the catalog

        if(state.reservationItems.some(item => item.barcode === barcode)){
          qs('#reservation-msg').textContent='Item already added';
          qs('#reservation-msg').style.color = 'var(--danger)';
          setTimeout(()=>{
            qs('#reservation-msg').textContent='';
            qs('#reservation-msg').style.color = '';
          }, 1200);
          return;
        }

        // Add item with claim date and status
        state.reservationItems.push({
          barcode,
          claimDate: new Date(claimDate).toISOString(),
          status: 'pending',
          patronId: patronId
        });

        qs('#reservation-barcode').value='';
        qs('#reservation-barcode').classList.remove('validation-success');
        qs('#reservation-msg').textContent = 'Item added successfully';
        qs('#reservation-msg').style.color = 'var(--accent)';
        setTimeout(()=>{
          qs('#reservation-msg').textContent='';
          qs('#reservation-msg').style.color = '';
        }, 1200);
        renderReservationTempItems();
      };

      // Add validation on input fields
      qs('#reservation-patron').addEventListener('input', validateReservationPatronField);
      qs('#reservation-barcode').addEventListener('input', validateReservationBarcodeField);
    }

    // Render temporary reservation items in the form
    function renderReservationTempItems(){
      const el = qs('#reservation-temp-list');
      el.innerHTML = '';

      state.reservationItems.forEach((item, index) => {
        const itemData = load(S.ITEMS).find(x=>x.barcode===item.barcode);
        const row = document.createElement('div');
        row.className = 'reservation-item';
        row.innerHTML = `
          <div class="reservation-item-info">
            <div>
              <strong>${item.barcode}</strong>
              <span class="reservation-status status-pending">PENDING</span>
            </div>
            <div class='muted small'>${itemData ? itemData.title : '(not in catalog)'}</div>
            <div class='muted small'>Claim by: ${new Date(item.claimDate).toLocaleDateString()}</div>
          </div>
          <div class="reservation-item-actions">
            <button data-index='${index}' class='btn-confirm-reservation'>Confirm Reservation</button>
            <button data-index='${index}' class='btn-remove-reservation' style='background:var(--danger)'>Remove</button>
          </div>
        `;
        el.appendChild(row);
      });

      qs('#reservation-temp-total').textContent = state.reservationItems.length;

      // Add event listeners for confirm and remove buttons
      qsa('.btn-confirm-reservation').forEach(b=>{
        b.onclick=()=>{
          const index = parseInt(b.dataset.index);
          confirmReservation(index);
        }
      });

      qsa('.btn-remove-reservation').forEach(b=>{
        b.onclick=()=>{
          const index = parseInt(b.dataset.index);
          state.reservationItems.splice(index, 1);
          renderReservationTempItems();
        }
      });
    }

    // Confirm a single reservation
    function confirmReservation(index) {
      const item = state.reservationItems[index];
      const patronId = item.patronId;

      if(!patronId){
        qs('#reservation-msg').textContent='Please enter a patron ID';
        qs('#reservation-msg').style.color = 'var(--danger)';
        setTimeout(()=>{
          qs('#reservation-msg').textContent='';
          qs('#reservation-msg').style.color = '';
        }, 2000);
        return;
      }

      const patron = load(S.PATRONS).find(x=>x.id===patronId || x.id.toLowerCase()===patronId.toLowerCase());
      if(!patron){
        qs('#reservation-msg').textContent='Patron not found';
        qs('#reservation-msg').style.color = 'var(--danger)';
        setTimeout(()=>{
          qs('#reservation-msg').textContent='';
          qs('#reservation-msg').style.color = '';
        }, 2000);
        return;
      }

      const reservations = load(S.RESERVATIONS);
      const items = load(S.ITEMS);

      // REMOVED: Catalog validation for reservation
      // We no longer check if the item exists in catalog or is available

      // Generate unique reservation ID
      const reservationId = 'RES' + String(reservations.length + 1).padStart(3, '0');

      // Add reservation
      reservations.push({
        id: reservationId,
        barcode: item.barcode,
        patron: patron.id,
        patronName: patron.name,
        reservedDate: nowISO(),
        claimByDate: item.claimDate,
        status: 'active'
      });

      save(S.RESERVATIONS, reservations);
      qs('#reservation-msg').textContent = `Reservation confirmed for ${item.barcode}`;
      qs('#reservation-msg').style.color = 'var(--accent)';

      // Remove from temporary items
      state.reservationItems.splice(index, 1);
      renderReservationTempItems();
      renderActiveReservations();
      renderLogs();

      setTimeout(()=>{
        qs('#reservation-msg').textContent='';
        qs('#reservation-msg').style.color = '';
      }, 2500);
    }

    // Render active reservations
    function renderActiveReservations(){
      const reservations = load(S.RESERVATIONS);
      const activeReservations = reservations.filter(r => r.status === 'active');
      const el = qs('#reservations-list');
      el.innerHTML = '';

      if (activeReservations.length === 0) {
        el.innerHTML = '<div class="muted" style="text-align: center; padding: 20px;">No active reservations</div>';
        qs('#reservations-total').textContent = '0';
        return;
      }

      // Sort reservations based on current sorting preference
      const sortedReservations = sortReservations(activeReservations, state.reservationSort);

      sortedReservations.forEach(reservation => {
        const itemData = load(S.ITEMS).find(x=>x.barcode===reservation.barcode);
        const claimDate = new Date(reservation.claimByDate);
        const today = new Date();
        const isExpiringSoon = (claimDate - today) / (1000 * 60 * 60 * 24) <= 2;
        const isExpired = claimDate < today;

        const row = document.createElement('div');
        row.className = 'reservation-item';
        row.innerHTML = `
          <div class="reservation-item-info">
            <div>
              <strong>${reservation.barcode}</strong>
              <span class="reservation-status ${isExpired ? 'status-expired' : 'status-active'}">
                ${isExpired ? 'EXPIRED' : (isExpiringSoon ? 'EXPIRING SOON' : 'ACTIVE')}
              </span>
            </div>
            <div class='muted small'>${itemData ? itemData.title : 'Unknown Item'}</div>
            <div class="muted small">Reserved by: ${reservation.patronName} (${reservation.patron})</div>
            <div class="muted small">Reserved on: ${new Date(reservation.reservedDate).toLocaleDateString()}</div>
            <div class="${isExpiringSoon || isExpired ? 'muted' : ''}" style="${isExpiringSoon ? 'color:var(--accent-2)' : ''} ${isExpired ? 'color:var(--danger)' : ''}">
              Claim by: ${claimDate.toLocaleDateString()} ${isExpiringSoon ? '(Expiring soon)' : ''} ${isExpired ? '(Expired)' : ''}
            </div>
          </div>
          <div class="reservation-item-actions">
            <button class="btn-claim-reservation" data-id="${reservation.id}" ${isExpired ? 'disabled style="background:var(--muted)"' : ''}>
              ${isExpired ? 'Expired' : 'Claim'}
            </button>
            <button class="btn-cancel-reservation" data-id="${reservation.id}" style="background:var(--danger)">Cancel</button>
          </div>
        `;
        el.appendChild(row);
      });

      qs('#reservations-total').textContent = activeReservations.length;

      // Add event listeners for claim and cancel buttons
      qsa('.btn-claim-reservation').forEach(btn => {
        if (!btn.disabled) {
          btn.addEventListener('click', () => {
            const reservationId = btn.dataset.id;
            claimReservation(reservationId);
          });
        }
      });

      qsa('.btn-cancel-reservation').forEach(btn => {
        btn.addEventListener('click', () => {
          const reservationId = btn.dataset.id;
          cancelReservation(reservationId);
        });
      });
    }

    // Claim a reservation (mark as claimed and create checkout)
    function claimReservation(reservationId) {
      const reservations = load(S.RESERVATIONS);
      const items = load(S.ITEMS);
      const transactions = load(S.TRANSACTIONS);

      const reservationIndex = reservations.findIndex(r => r.id === reservationId);
      if (reservationIndex === -1) {
        qs('#reservation-msg').textContent = 'Reservation not found';
        qs('#reservation-msg').style.color = 'var(--danger)';
        setTimeout(() => {
          qs('#reservation-msg').textContent = '';
          qs('#reservation-msg').style.color = '';
        }, 3000);
        return;
      }

      const reservation = reservations[reservationIndex];

      // REMOVED: Catalog validation for reservation claim
      // We no longer check if the item exists in catalog or is available

      // Calculate due date (default 7 days from now)
      const dueDate = new Date();
      dueDate.setDate(dueDate.getDate() + 7);

      // Update item in catalog if it exists
      const itemIndex = items.findIndex(i => i.barcode === reservation.barcode);
      if (itemIndex !== -1) {
        // Mark item as unavailable if it exists in catalog
        items[itemIndex].available = false;
        save(S.ITEMS, items);
      }

      // Update reservation status
      reservations[reservationIndex].status = 'claimed';
      reservations[reservationIndex].claimedDate = nowISO();

      // Create checkout transaction - this will show as "OUT" in logs
      transactions.push({
        type: 'checkout',
        barcode: reservation.barcode,
        patron: reservation.patron,
        patronName: reservation.patronName,
        due: dueDate.toISOString(),
        ts: nowISO(),
        fromReservation: reservationId
      });

      // Save changes
      save(S.RESERVATIONS, reservations);
      save(S.TRANSACTIONS, transactions);

      // Update UI
      renderActiveReservations();
      renderItems();
      renderLogs();

      qs('#reservation-msg').textContent = `Reservation claimed and item checked out to ${reservation.patronName}`;
      qs('#reservation-msg').style.color = 'var(--accent)';
      setTimeout(() => {
        qs('#reservation-msg').textContent = '';
        qs('#reservation-msg').style.color = '';
      }, 3000);
    }

    // Cancel a reservation
    function cancelReservation(reservationId) {
      if (!confirm('Are you sure you want to cancel this reservation?')) {
        return;
      }

      const reservations = load(S.RESERVATIONS);
      const reservationIndex = reservations.findIndex(r => r.id === reservationId);

      if (reservationIndex === -1) {
        qs('#reservation-msg').textContent = 'Reservation not found';
        qs('#reservation-msg').style.color = 'var(--danger)';
        setTimeout(() => {
          qs('#reservation-msg').textContent = '';
          qs('#reservation-msg').style.color = '';
        }, 3000);
        return;
      }

      // Update reservation status
      reservations[reservationIndex].status = 'cancelled';
      reservations[reservationIndex].cancelledDate = nowISO();

      // Save changes
      save(S.RESERVATIONS, reservations);

      // Update UI
      renderActiveReservations();
      renderLogs();

      qs('#reservation-msg').textContent = 'Reservation cancelled';
      qs('#reservation-msg').style.color = 'var(--accent)';
      setTimeout(() => {
        qs('#reservation-msg').textContent = '';
        qs('#reservation-msg').style.color = '';
      }, 3000);
    }

    // Sort reservations
    function sortReservations(reservations, field) {
      return reservations.sort((a, b) => {
        let aValue, bValue;

        switch(field) {
          case 'date':
            aValue = new Date(a.reservedDate);
            bValue = new Date(b.reservedDate);
            break;
          case 'claim':
            aValue = new Date(a.claimByDate);
            bValue = new Date(b.claimByDate);
            break;
          case 'patron':
            aValue = a.patronName.toLowerCase();
            bValue = b.patronName.toLowerCase();
            break;
          case 'item':
            aValue = a.barcode.toLowerCase();
            bValue = b.barcode.toLowerCase();
            break;
          default:
            aValue = new Date(a.reservedDate);
            bValue = new Date(b.reservedDate);
        }

        return aValue > bValue ? 1 : aValue < bValue ? -1 : 0;
      });
    }

    // Set up reservation sorting
    function setupReservationSorting() {
      const reservationSort = qs('#reservation-sort');
      const applySortBtn = qs('#btn-apply-reservation-sort');

      // Set initial value from state
      reservationSort.value = state.reservationSort;

      applySortBtn.addEventListener('click', () => {
        state.reservationSort = reservationSort.value;
        renderActiveReservations();
      });
    }

    // ---------- Logs Sorting Functionality ----------
    function sortLogs(logs, field, order) {
      return logs.sort((a, b) => {
        let aValue, bValue;

        switch(field) {
          case 'date':
            aValue = new Date(a.ts);
            bValue = new Date(b.ts);
            break;
          case 'patron':
            aValue = a.patron ? a.patron.toLowerCase() : '';
            bValue = b.patron ? b.patron.toLowerCase() : '';
            break;
          case 'barcode':
            aValue = a.barcode ? a.barcode.toLowerCase() : '';
            bValue = b.barcode ? b.barcode.toLowerCase() : '';
            break;
          case 'type':
            aValue = a.type ? a.type.toLowerCase() : '';
            bValue = b.type ? b.type.toLowerCase() : '';
            break;
          default:
            aValue = new Date(a.ts);
            bValue = new Date(b.ts);
        }

        if (order === 'asc') {
          return aValue > bValue ? 1 : aValue < bValue ? -1 : 0;
        } else {
          return aValue < bValue ? 1 : aValue > bValue ? -1 : 0;
        }
      });
    }

    // ---------- Logs ----------
    function renderLogs(){
      const txs = load(S.TRANSACTIONS);
      const renewals = load(S.RENEWALS);
      const reservations = load(S.RESERVATIONS);

      // Combine transactions and renewals for display
      const allLogs = [...txs];

      // Add renewal events to logs
      renewals.forEach(renewal => {
        allLogs.push({
          type: 'renewal',
          barcode: renewal.barcode,
          due: renewal.newDue,
          ts: renewal.renewedAt,
          extensionDays: renewal.extensionDays
        });
      });

      // Add reservation events to logs
      reservations.forEach(reservation => {
        if (reservation.status === 'claimed') {
          // Don't log claimed reservations as they are already logged as checkouts
        } else if (reservation.status === 'cancelled') {
          allLogs.push({
            type: 'reservation-cancelled',
            barcode: reservation.barcode,
            patron: reservation.patron,
            patronName: reservation.patronName,
            ts: reservation.cancelledDate,
            reservationId: reservation.id
          });
        } else {
          allLogs.push({
            type: 'reservation',
            barcode: reservation.barcode,
            patron: reservation.patron,
            patronName: reservation.patronName,
            ts: reservation.reservedDate,
            reservationId: reservation.id
          });
        }
      });

      // Sort logs based on current sorting preferences
      const sortedLogs = sortLogs(allLogs, state.sortField, state.sortOrder);

      const el = qs('#logs-list');
      el.innerHTML='';

      sortedLogs.forEach(log=>{
        const r=document.createElement('div');
        r.className='row';

        if(log.type==='checkout'){
          r.innerHTML = `
            <div>
              <strong>OUT — ${log.barcode}</strong>
              <div class='muted small'>to ${log.patronName} (${log.patron}) · ${new Date(log.ts).toLocaleString()}</div>
            </div>
            <div class='muted small'>Due: ${new Date(log.due).toLocaleDateString()}</div>
          `;
        } else if (log.type === 'renewal') {
          r.innerHTML = `
            <div>
              <strong>RENEWAL — ${log.barcode}</strong>
              <div class='muted small'>Extended by ${log.extensionDays} days · ${new Date(log.ts).toLocaleString()}</div>
            </div>
            <div class='muted small'>New due: ${new Date(log.due).toLocaleDateString()}</div>
          `;
        } else if (log.type === 'reservation') {
          r.innerHTML = `
            <div>
              <strong>RESERVATION — ${log.barcode}</strong>
              <div class='muted small'>by ${log.patronName} (${log.patron}) · ${new Date(log.ts).toLocaleString()}</div>
            </div>
            <div class='muted small'>Reserved</div>
          `;
        } else if (log.type === 'reservation-cancelled') {
          r.innerHTML = `
            <div>
              <strong>RESERVATION CANCELLED — ${log.barcode}</strong>
              <div class='muted small'>by ${log.patronName} (${log.patron}) · ${new Date(log.ts).toLocaleString()}</div>
            </div>
            <div class='muted small'>Cancelled</div>
          `;
        } else {
          r.innerHTML = `
            <div>
              <strong>IN — ${log.barcode}</strong>
              <div class='muted small'>from ${log.patronName} (${log.patron}) · ${new Date(log.ts).toLocaleString()}</div>
            </div>
            <div class='muted small'>${log.type}</div>
          `;
        }
        el.appendChild(r);
      });
      qs('#logs-count').textContent = allLogs.length;
    }

    // Set up sorting controls
    function setupSorting() {
      const sortField = qs('#sort-field');
      const sortOrder = qs('#sort-order');
      const applySortBtn = qs('#btn-apply-sort');

      // Set initial values from state
      sortField.value = state.sortField;
      sortOrder.value = state.sortOrder;

      applySortBtn.addEventListener('click', () => {
        state.sortField = sortField.value;
        state.sortOrder = sortOrder.value;
        renderLogs();
      });
    }

    // Validation Functions
    function validatePatronField() {
      const patronInput = qs('#checkout-patron');
      const errorElement = qs('#patron-error');

      if (!patronInput.value.trim()) {
        patronInput.classList.add('validation-error');
        errorElement.style.display = 'block';
        return false;
      } else {
        patronInput.classList.remove('validation-error');
        patronInput.classList.add('validation-success');
        errorElement.style.display = 'none';
        return true;
      }
    }

    function validateBarcodeField() {
      const barcodeInput = qs('#checkout-barcode');
      const errorElement = qs('#barcode-error');

      if (!barcodeInput.value.trim()) {
        barcodeInput.classList.add('validation-error');
        errorElement.style.display = 'block';
        return false;
      } else {
        barcodeInput.classList.remove('validation-error');
        barcodeInput.classList.add('validation-success');
        errorElement.style.display = 'none';
        return true;
      }
    }

    // Validation functions for reservation fields
    function validateReservationPatronField() {
      const patronInput = qs('#reservation-patron');
      const errorElement = qs('#reservation-patron-error');

      if (!patronInput.value.trim()) {
        patronInput.classList.add('validation-error');
        errorElement.style.display = 'block';
        return false;
      } else {
        patronInput.classList.remove('validation-error');
        patronInput.classList.add('validation-success');
        errorElement.style.display = 'none';
        return true;
      }
    }

    function validateReservationBarcodeField() {
      const barcodeInput = qs('#reservation-barcode');
      const errorElement = qs('#reservation-barcode-error');

      if (!barcodeInput.value.trim()) {
        barcodeInput.classList.add('validation-error');
        errorElement.style.display = 'block';
        return false;
      } else {
        barcodeInput.classList.remove('validation-error');
        barcodeInput.classList.add('validation-success');
        errorElement.style.display = 'none';
        return true;
      }
    }

    // Theme toggle functionality
    function setThemeIcon() {
      const isDay = document.documentElement.classList.contains('day-mode');
      themeToggle.innerHTML = isDay ? '<i class="fas fa-sun" style="color:var(--accent-2)"></i>' : '<i class="fas fa-moon" style="color:var(--accent-2)"></i>';
    }

    qs('#themeToggle').addEventListener('click', () => {
      const isNowDay = document.documentElement.classList.toggle('day-mode');
      localStorage.setItem('koha_theme', isNowDay ? 'light' : 'dark');
      setThemeIcon();
    });

    // render all
    function renderAll(){
      renderPatrons();
      renderItems();
      renderCheckoutItems();
      renderReservationTempItems();
      renderActiveReservations();
      renderLogs();
    }

    // Initialize the application
    function initApp() {
      setupTabs();
      setupSorting();
      setupReservations();
      setupReservationSorting();
      renderAll();
      setThemeIcon();
    }

    // Run initialization when DOM is loaded
    document.addEventListener('DOMContentLoaded', initApp);

  </script>
</body>
</html>
