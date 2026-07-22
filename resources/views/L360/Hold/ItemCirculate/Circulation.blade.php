<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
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

      <div class="tab" data-tab="logs">Circulation Logs</div>
    </div>

    <div id="views">
      <!-- CHECKOUT -->
      <section id="checkout" class="card" role="tabpanel">
        <div>
          <h3>Check Out — Scan/Enter Data</h3>

          <div class="loan-period-container">
            <div>
              <label for="checkout-patron" class="required-field">Patron ID</label>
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

       <!-- CHECKIN - UPDATED LAYOUT -->
      <section id="checkin" class="card" style="display:none">
        <h3>Check In — Return Items</h3>

        <div>
          <label for="checkin-patron">Patron ID (Optional)</label>
          <input id="checkin-patron" placeholder="Patron ID (optional)" />
        </div>

        <div style="margin-top:12px">
          <label for="checkin-barcode" class="required-field">Item Barcode</label>
          <div style="display:flex;gap:8px;align-items:center">
            <input id="checkin-barcode" placeholder="Scan or type item barcode to check in" />
            <button id="btn-checkin">Check In</button>
          </div>
          <div id="checkin-barcode-error" class="error">Please enter an item barcode</div>
        </div>

        <div id="checkin-result" class="muted" style="margin-top:12px"></div>

        <div class="quick-action-container">
          <button id="btn-open-quick-checkin">Quick Check In</button>
        </div>
      </section>

      <!-- RENEWAL - UPDATED LAYOUT -->
      <section id="renewal" class="card" style="display:none">
        <h3>Renew Items</h3>

        <div>
          <label for="renewal-patron" class="required-field">Patron ID</label>
          <input id="renewal-patron" placeholder="Enter patron ID" />
          <div id="renewal-patron-error" class="error">Please enter a patron ID</div>
        </div>
        <div style="margin-top:12px">
          <label for="renewal-barcode" class="required-field">Item Barcode</label>
          <div style="display:flex;gap:8px;align-items:center">
            <input id="renewal-barcode" placeholder="Enter item barcode" />
            <button id="btn-renew-item">Renew Item</button>
          </div>
          <div id="renewal-barcode-error" class="error">Please enter an item barcode</div>
        </div>

        <div style="margin-top:12px">
            <label for="renewal-days" class="required-field">Renewal Period</label>
            <select id="renewal-days">
                <option value="7">7 days</option>
                <option value="14">14 days</option>
                <option value="21">21 days</option>
                <option value="30">30 days</option>
            </select>
            <div id="renewal-days-error" class="error">Please select a renewal period</div>
        </div>

        <div id="renewal-result" class="muted" style="margin-top:12px"></div>

        <div class="quick-action-container">
          <button id="btn-open-quick-renewal">Quick Renewal</button>
        </div>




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


    <!-- Quick Action Buttons -->
  <div class="quick-action-container" style="margin-top: 16px;">
    <button id="btn-open-quick-reservation">
      <i class="fas"></i> Online Reservations
    </button>
  </div>
</section>




<!-- Quick Reservation Modal -->
<div id="quick-reservation-modal" class="modal">
  <div class="modal-content">
    <div class="modal-header">
      <h2>Quick Reservation - Confirm Reserved Items</h2>
      <button class="close-modal">&times;</button>
    </div>
    <div id="quick-reservation-list" class="list">
      <!-- Reserved items will appear here -->
    </div>
    <div id="quick-reservation-message" style="margin-top: 12px; padding: 8px 12px; border-radius: 4px;"></div>
  </div>
</div>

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

  <!-- Quick Check In Modal -->
  <div id="quick-checkin-modal" class="modal">
    <div class="modal-content">
      <div class="modal-header">
        <h2>Quick Check In</h2>
        <button class="close-modal">&times;</button>
      </div>
      <div id="quick-checkin-list" class="list">
        <!-- Checked-out items will appear here -->
      </div>
    </div>
  </div>

  <!-- Quick Renewal Modal -->
  <div id="quick-renewal-modal" class="modal">
    <div class="modal-content">
      <div class="modal-header">
        <h2>Quick Renewal</h2>
        <button class="close-modal">&times;</button>
      </div>
      <div id="quick-renewal-list" class="list">
        <!-- Items available for renewal will appear here -->
      </div>
    </div>
  </div>

  <button class="theme-toggle" id="themeToggle" title="Toggle light/dark" aria-label="Toggle theme">
    <i class="fas fa-moon"></i>
  </button>

<script>
// Modal functionality
const quickCheckinModal = document.getElementById('quick-checkin-modal');
const quickRenewalModal = document.getElementById('quick-renewal-modal');

// Quick Check In button functionality
document.getElementById('btn-open-quick-checkin').addEventListener('click', () => {
  populateQuickCheckinModal();
  quickCheckinModal.style.display = 'flex';
});












    // Utility helpers
    const qs = (s, el=document)=>el.querySelector(s);
    const qsa = (s, el=document)=>Array.from(el.querySelectorAll(s));
    const nowISO = ()=>new Date().toISOString();
    const formatDate = d=> new Date(d).toLocaleString();
    const daysBetween = (a,b)=> Math.ceil((new Date(b)-new Date(a))/(1000*60*60*24));

    // API Base URL
    const API_BASE = window.location.origin;

    // Storage keys for local data
    const S = {
      PATRONS:'koha_demo_patrons',
      ITEMS:'koha_demo_items',
      TRANSACTIONS:'koha_demo_transactions',
      RENEWALS:'koha_demo_renewals',
      RESERVATIONS:'koha_demo_reservations'
    }

    // load/save helpers for local storage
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
        const sampleTransactions = [
          {
            type:'checkout',
            barcode:'ITEM0001',
            patron:'PATRON001',
            patronName:'Juan Dela Cruz',
            due:new Date(Date.now() + 7*24*60*60*1000).toISOString(),
            ts:new Date(Date.now() - 2*24*60*60*1000).toISOString()
          }
        ];
        save(S.TRANSACTIONS, sampleTransactions);
      }
      if(!localStorage.getItem(S.RENEWALS)) save(S.RENEWALS,[]);
      if(!localStorage.getItem(S.RESERVATIONS)) {
        const sampleReservations = [
          {
            id: 'RES001',
            barcode: 'ITEM0001',
            patron: 'PATRON001',
            patronName: 'Juan Dela Cruz',
            reservedDate: new Date(Date.now() - 2*24*60*60*1000).toISOString(),
            claimByDate: new Date(Date.now() + 5*24*60*60*1000).toISOString(),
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

    // ---------- API Functions ----------
    async function validateCheckout(patronId, barcode) {
      try {
        // Get CSRF token from meta tag or form input
        let csrfToken = '';
        const metaToken = document.querySelector('meta[name="csrf-token"]');
        if (metaToken) {
          csrfToken = metaToken.getAttribute('content');
        } else {
          // Fallback: try to get from form input
          const tokenInput = document.querySelector('input[name="_token"]');
          if (tokenInput) {
            csrfToken = tokenInput.value;
          }
        }

        const headers = {
          'Content-Type': 'application/json',
          'Accept': 'application/json'
        };

        // Only add CSRF token if we found one
        if (csrfToken) {
          headers['X-CSRF-TOKEN'] = csrfToken;
        }

        const response = await fetch(`${API_BASE}/validate-checkout`, {
          method: 'POST',
          headers: headers,
          body: JSON.stringify({
            patron_id: patronId,
            barcode: barcode
          })
        });

        const data = await response.json();
        return data;
      } catch (error) {
        console.error('API Error:', error);
        return {
          status: 'error',
          message: 'Network error: ' + error.message
        };
      }
    }

    // ---------- Tabs ----------
    function setupTabs() {
      qsa('.tab').forEach(tab => {
        tab.addEventListener('click', () => {
          qsa('.tab').forEach(t => t.classList.remove('active'));
          tab.classList.add('active');

          qsa('#views > section').forEach(section => {
            section.style.display = 'none';
          });

          const tabId = tab.dataset.tab;
          const section = qs(`#${tabId}`);
          if (section) {
            section.style.display = 'block';
          }

          renderAll();
        });
      });
    }

    setupTabs();

    // ---------- Patrons Modal ----------
    const modal = qs('#patron-modal');
    const openModalBtn = qs('#btn-open-modal');
    const closeModalBtn = qs('.close-modal');
    const patronForm = qs('#patron-form');
    const clearFormBtn = qs('#clear-form');

    openModalBtn.addEventListener('click', () => {
      state.currentEditingPatron = null;
      clearForm();
      modal.style.display = 'flex';
    });

    closeModalBtn.addEventListener('click', () => {
      modal.style.display = 'none';
    });

    window.addEventListener('click', (e) => {
      if (e.target === modal) {
        modal.style.display = 'none';
      }
    });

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

      if (!patronId || !firstname || !surname || !category || !branch) {
        qs('#form-message').textContent = 'Please fill in all required fields';
        qs('#form-message').style.color = 'var(--danger)';
        return;
      }

      const patrons = load(S.PATRONS);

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
        const index = patrons.findIndex(p => p.id === state.currentEditingPatron);
        if (index !== -1) {
          patrons[index] = {...patrons[index], ...patronData};
        }
      } else {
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

    // ---------- Check Out flow (UPDATED WITH BACKEND VALIDATION) ----------
    function renderCheckoutItems() {
  const el = qs('#checkout-items-list');
  el.innerHTML = '';

  state.checkoutItems.forEach(item => {
    const row = document.createElement('div');
    row.className = 'checkout-item';
    row.innerHTML = `
      <div class="checkout-item-info">
        <div><strong>${item.barcode}</strong></div>
        <div class='muted small'>${item.title || '--'}</div>
        <div class='muted small'>${item.message || ''}</div>
      </div>
      <div class="checkout-item-actions">
        <button data-b='${item.barcode}' class='btn-remove-item' style='background:var(--danger)'>Remove</button>
      </div>
    `;
    el.appendChild(row);
  });

  qs('#checkout-total').textContent = state.checkoutItems.length;

  qsa('.btn-remove-item').forEach(b => {
    b.onclick = () => {
      state.checkoutItems = state.checkoutItems.filter(x => x.barcode !== b.dataset.b);
      renderCheckoutItems();
    };
  });
}

qs('#btn-add-item').onclick = async () => {
  const patronId = qs('#checkout-patron').value.trim();
  const barcode = qs('#checkout-barcode').value.trim();

  if (!patronId || !barcode) {
    showCheckoutMessage('Please fill all required fields', 'error');
    return;
  }

  if (state.checkoutItems.some(item => item.barcode === barcode)) {
    showCheckoutMessage('Item already added', 'error');
    return;
  }

  // Show loading state
  showCheckoutMessage('Validating checkout...', 'loading');

  try {
    // Call backend validation
    const validationResult = await validateCheckout(patronId, barcode);

    // ✅ BLOCK if copies = 0
    if (validationResult.available_copies === 0) {
      showCheckoutMessage('No copies available for this item', 'error');
      return;
    }

    if (validationResult.status === 'success') {
      const loanPeriod = Number(qs('#loan-period').value) || 7;
      const dueDate = new Date();
      dueDate.setDate(dueDate.getDate() + loanPeriod);

      state.checkoutItems.push({
        barcode,
        title: validationResult.book_title,
        available_copies: validationResult.available_copies,
        message: validationResult.message,
        dueDate: dueDate.toISOString()
      });

      qs('#checkout-barcode').value = '';
      qs('#checkout-barcode').classList.remove('validation-success');
      showCheckoutMessage('Item added successfully', 'success');
      renderCheckoutItems();
    } else {
      showCheckoutMessage(validationResult.message, 'error');
    }
  } catch (error) {
    showCheckoutMessage('Validation failed: ' + error.message, 'error');
  }
};

qs('#btn-confirm-checkout').onclick = () => {
  const patronQ = qs('#checkout-patron').value.trim();
  if (!patronQ) {
    showCheckoutMessage('Please enter a patron ID', 'error');
    return;
  }

  const patron = load(S.PATRONS).find(
    x => x.id === patronQ || x.id.toLowerCase() === patronQ.toLowerCase()
  );
  if (!patron) {
    showCheckoutMessage('Patron not found', 'error');
    return;
  }

  if (state.checkoutItems.length === 0) {
    showCheckoutMessage('No items selected', 'error');
    return;
  }

  const items = load(S.ITEMS);
  const txs = load(S.TRANSACTIONS);

  state.checkoutItems.forEach(item => {
    const itmIdx = items.findIndex(x => x.barcode === item.barcode);
    if (itmIdx >= 0) items[itmIdx].available = false;

    txs.push({
      type: 'checkout',
      barcode: item.barcode,
      patron: patron.id,
      patronName: patron.name,
      due: item.dueDate,
      ts: nowISO()
    });
  });

  save(S.ITEMS, items);
  save(S.TRANSACTIONS, txs);
  showCheckoutMessage(
    `Checked out ${state.checkoutItems.length} item(s) to ${patron.name}.`,
    'success'
  );
  state.checkoutItems = [];
  renderCheckoutItems();
  renderItems();
  renderLogs();
};


    // Helper function for checkout messages
    function showCheckoutMessage(message, type) {
      const msgEl = qs('#checkout-msg');
      msgEl.textContent = message;
      msgEl.style.color = type === 'error' ? 'var(--danger)' :
                         type === 'success' ? 'var(--accent)' :
                         type === 'loading' ? 'var(--accent-2)' : '';

      if (type !== 'loading') {
        setTimeout(()=>{
          msgEl.textContent='';
          msgEl.style.color = '';
        }, type === 'success' ? 2500 : 2000);
      }
    }

// ---------- Check In flow ----------
qs('#btn-checkin').onclick = async () => {
  const barcodeInput = qs('#checkin-barcode').value.trim();
  const patronInput = qs('#checkin-patron').value.trim();
  const resultDiv = qs('#checkin-result');

  // Clear previous message
  resultDiv.textContent = '';
  resultDiv.style.color = '';

  if (!barcodeInput) {
    resultDiv.textContent = 'Please enter an item barcode.';
    resultDiv.style.color = 'var(--danger)';
    return;
  }

  try {
    const response = await fetch('/checkout/checkin', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        'Accept': 'application/json'
      },
      body: JSON.stringify({
        item_barcode: barcodeInput,
        patron_id: patronInput
      })
    });

    const data = await response.json();

    if (response.ok && data.status === 'success') {
      resultDiv.textContent = data.message;
      resultDiv.style.color = 'var(--accent)';
      // Optional: refresh UI if you have functions like renderItems()
      if (typeof renderItems === 'function') renderItems();
      if (typeof renderLogs === 'function') renderLogs();
    } else {
      // Show backend error message
      resultDiv.textContent = data.message || 'Check-in failed.';
      resultDiv.style.color = 'var(--danger)';
    }

  } catch (err) {
    console.error('Check-in error:', err);
    resultDiv.textContent = 'Network error. Please try again.';
    resultDiv.style.color = 'var(--danger)';
  } finally {
    qs('#checkin-barcode').value = '';
    setTimeout(() => resultDiv.textContent = '', 3500);
  }
};


    // ---------- Renewal Tab Functionality ----------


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

      qsa('.renew-btn').forEach(btn => {
        btn.addEventListener('click', () => {
          const barcode = btn.dataset.barcode;
          const currentDue = btn.dataset.due;
          const extensionDays = parseInt(qs(`#renewal-days-${barcode}`).value);
          renewLoan(barcode, currentDue, extensionDays);
        });
      });
    }

    function renewLoan(barcode, currentDue, extensionDays) {
      const transactions = load(S.TRANSACTIONS);
      const renewals = load(S.RENEWALS);
      const items = load(S.ITEMS);

      const transactionIndex = transactions.findIndex(t =>
        t.type === 'checkout' && t.barcode === barcode
      );

      if (transactionIndex === -1) {
        showRenewalMessage('Error: Loan not found', 'error');
        return;
      }

      const newDueDate = new Date(currentDue);
      newDueDate.setDate(newDueDate.getDate() + extensionDays);

      transactions[transactionIndex].due = newDueDate.toISOString();

      renewals.push({
        barcode: barcode,
        originalDue: currentDue,
        newDue: newDueDate.toISOString(),
        extensionDays: extensionDays,
        renewedAt: nowISO()
      });

      save(S.TRANSACTIONS, transactions);
      save(S.RENEWALS, renewals);

      const item = items.find(i => i.barcode === barcode);
      showRenewalMessage(`Renewed ${barcode} (${item ? item.title : ''}) for ${extensionDays} days. New due date: ${newDueDate.toLocaleDateString()}`, 'success');

      const query = renewalSearch.value.trim();
      const activeLoans = transactions.filter(t =>
        t.type === 'checkout' &&
        (t.barcode.toLowerCase().includes(query.toLowerCase()) ||
         t.patron.toLowerCase().includes(query.toLowerCase()))
      );
      renderActiveLoans(activeLoans, items);
      renderLogs();
    }

    function showRenewalMessage(message, type) {
      renewalMsg.textContent = message;
      renewalMsg.style.color = type === 'error' ? 'var(--danger)' :
                              type === 'success' ? 'var(--accent)' :
                              type === 'loading' ? 'var(--accent-2)' : '';

      if (type !== 'loading') {
        setTimeout(() => renewalMsg.textContent = '', type === 'success' ? 4000 : 3000);
      }
    }

    // ---------- Reservations Functionality ----------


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

    function showReservationMessage(message, type) {
      const msgEl = qs('#reservation-msg');
      msgEl.textContent = message;
      msgEl.style.color = type === 'error' ? 'var(--danger)' : 'var(--accent)';

      setTimeout(()=>{
        msgEl.textContent='';
        msgEl.style.color = '';
      }, 3000);
    }

    function setupReservationSorting() {
      const reservationSort = qs('#reservation-sort');
      const applySortBtn = qs('#btn-apply-reservation-sort');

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

      const allLogs = [...txs];

      renewals.forEach(renewal => {
        allLogs.push({
          type: 'renewal',
          barcode: renewal.barcode,
          due: renewal.newDue,
          ts: renewal.renewedAt,
          extensionDays: renewal.extensionDays
        });
      });

      reservations.forEach(reservation => {
        if (reservation.status === 'claimed') {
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

    function setupSorting() {
      const sortField = qs('#sort-field');
      const sortOrder = qs('#sort-order');
      const applySortBtn = qs('#btn-apply-sort');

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
      const themeToggle = qs('#themeToggle');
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
      setupLogs();

      // Add event listeners for validation
      qs('#checkout-patron').addEventListener('input', validatePatronField);
      qs('#checkout-barcode').addEventListener('input', validateBarcodeField);
      qs('#reservation-patron').addEventListener('input', validateReservationPatronField);
      qs('#reservation-barcode').addEventListener('input', validateReservationBarcodeField);

      renderAll();
      setThemeIcon();
    }

    // Run initialization when DOM is loaded
    document.addEventListener('DOMContentLoaded', initApp);




//CHECKOUTBUTT
// Utility selector
qs('#btn-confirm-checkout').onclick = async () => {
  const btn = qs('#btn-confirm-checkout');
  const originalText = btn.textContent;
  btn.disabled = true;
  btn.textContent = 'Processing...';

  try {
    const patronId = qs('#checkout-patron').value.trim();
    const loanPeriod = Number(qs('#loan-period').value) || 7;
    const fineAmount = Number(qs('#fine-amount').value) || 0;
    const fineCurrency = qs('#fine-currency').value || 'PHP';

    // Validation
    if (!patronId) {
      showCheckoutMessage('Please enter a patron ID', 'error');
      return;
    }

    if (!state.checkoutItems || state.checkoutItems.length === 0) {
      showCheckoutMessage('No items selected', 'error');
      return;
    }

    // Prepare records
    const loanDate = new Date();
    const records = state.checkoutItems.map(item => ({
      patron_id: patronId,
      item_barcode: item.barcode,
      title: item.title || 'Untitled',
      loan_date: loanDate.toISOString(),
      due_date: item.dueDate || new Date(loanDate.getTime() + loanPeriod * 24 * 60 * 60 * 1000).toISOString(),
      return_date: null,
      status: 'Checked Out',
      loan_period_days: loanPeriod,
      fine_amount: fineAmount,
      fine_currency: fineCurrency
    }));

    console.log('Sending checkout data:', { records });

    const response = await fetch('/checkout/confirm', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        'Accept': 'application/json'
      },
      body: JSON.stringify({ records })
    });

    const result = await response.json();
    console.log('Server response:', result);

    if (!response.ok) {
      throw new Error(result.message || `HTTP error! status: ${response.status}`);
    }

    if (result.status === 'success') {
      showCheckoutMessage(`Successfully checked out ${records.length} item(s).`, 'success');
      // Reset state
      state.checkoutItems = [];
      renderCheckoutItems();
      if (typeof renderLogs === 'function') {
        renderLogs();
      }

      // Clear form
      qs('#checkout-patron').value = '';
    } else {
      throw new Error(result.message || 'Failed to save checkout records.');
    }

  } catch (error) {
    console.error('Checkout error:', error);

    // More specific error messages
    if (error.message.includes('NetworkError') || error.message.includes('Failed to fetch')) {
      showCheckoutMessage('Network error. Please check your connection.', 'error');
    } else if (error.message.includes('CSRF token')) {
      showCheckoutMessage('Session expired. Please refresh the page.', 'error');
    } else {
      showCheckoutMessage(`Checkout failed: ${error.message}`, 'error');
    }
  } finally {
    btn.disabled = false;
    btn.textContent = originalText;
  }
};

//CHECKIN

// MAIN CHECK-IN (Single Trigger Protected)
(() => {
  // Helper
  const qs = (selector, parent = document) => parent.querySelector(selector);

  const btnCheckin = qs('#btn-checkin');
  const barcodeInput = qs('#checkin-barcode');
  const patronInput = qs('#checkin-patron');
  const resultDiv = qs('#checkin-result');
  const errorDiv = qs('#checkin-barcode-error');

  // Make sure old listeners are cleared before binding new ones
  btnCheckin.replaceWith(btnCheckin.cloneNode(true));
  const newBtn = qs('#btn-checkin');

  let isCheckingIn = false;

  async function checkInItem() {
    if (isCheckingIn) return;
    isCheckingIn = true;

    const itemBarcode = barcodeInput.value.trim();
    const patronId = patronInput.value.trim();

    if (!itemBarcode) {
      errorDiv.style.display = 'block';
      isCheckingIn = false;
      return;
    } else {
      errorDiv.style.display = 'none';
    }

    newBtn.disabled = true;
    newBtn.textContent = 'Checking in...';
    resultDiv.textContent = '';
    resultDiv.style.color = '';

    try {
      const response = await fetch('/checkout/checkin', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
          'Accept': 'application/json'
        },
        body: JSON.stringify({
          item_barcode: itemBarcode,
          patron_id: patronId || null
        })
      });

      const data = await response.json();

      resultDiv.style.display = 'block';
      resultDiv.textContent = data.message;
      resultDiv.style.color = data.status === 'success' ? 'var(--accent)' : 'var(--danger)';

      if (data.status === 'success') {
        if (typeof renderItems === 'function') renderItems();
        if (typeof renderLogs === 'function') renderLogs();
      }

    } catch (err) {
      console.error('Check-in error:', err);
      resultDiv.style.display = 'block';
      resultDiv.textContent = 'Network error. Please try again.';
      resultDiv.style.color = 'var(--danger)';
    } finally {
      isCheckingIn = false;
      newBtn.disabled = false;
      newBtn.textContent = 'Check In';
      barcodeInput.value = '';
      barcodeInput.focus();
      setTimeout(() => { resultDiv.textContent = ''; }, 3500);
    }
  }

  // Bind once only
  newBtn.addEventListener('click', e => {
    e.preventDefault();
    checkInItem();
  });

  barcodeInput.addEventListener('keypress', e => {
    if (e.key === 'Enter') {
      e.preventDefault();
      checkInItem();
    }
  });
})();



//QUICKCHECKIN
// Open Quick Check-In modal and load items
document.getElementById('btn-open-quick-checkin').addEventListener('click', () => {
  document.getElementById('quick-checkin-modal').style.display = 'flex';
  populateQuickCheckinModal();
});

// Populate Quick Check-In modal dynamically
async function populateQuickCheckinModal() {
  const quickCheckinList = document.getElementById('quick-checkin-list');
  quickCheckinList.innerHTML = '<div class="muted">Loading checked-out items...</div>';

  try {
    const response = await fetch('/api/quick-checkin/list');
    const result = await response.json();

    quickCheckinList.innerHTML = '';

    if (!result || result.status !== 'success' || !result.data || result.data.length === 0) {
      quickCheckinList.innerHTML = '<div class="muted">No checked-out items found.</div>';
      return;
    }

    result.data.forEach(item => {
      const itemElement = document.createElement('div');
      itemElement.className = 'checkin-item';
      itemElement.innerHTML = `
        <div class="checkin-item-info">
          <div><strong>${item.title || 'Untitled'}</strong></div>
          <div class="small muted">Barcode: ${item.item_barcode}</div>
          <div class="small muted">Patron ID: ${item.patron_id}</div>
          <div class="small muted">Due Date: ${item.due_date ? new Date(item.due_date).toLocaleDateString() : 'N/A'}</div>
        </div>
        <div class="checkin-item-actions">
          <button class="btn-checkin-item" data-barcode="${item.item_barcode}" data-patron="${item.patron_id}">Check In</button>
        </div>
      `;
      quickCheckinList.appendChild(itemElement);
    });

    // Add event listeners to all check-in buttons
    document.querySelectorAll('.btn-checkin-item').forEach(button => {
      button.addEventListener('click', function() {
        const barcode = this.getAttribute('data-barcode');
        const patronId = this.getAttribute('data-patron');
        checkInItem(barcode, patronId);
      });
    });

  } catch (error) {
    quickCheckinList.innerHTML = `<div class="error">Error loading items: ${error.message}</div>`;
  }
}

// Call your existing backend checkin function
async function checkInItem(barcode, patronId = '') {
  try {
    const response = await fetch('/api/checkin', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
      },
      body: JSON.stringify({ item_barcode: barcode, patron_id: patronId })
    });

    const result = await response.json();

    if (result.status === 'success') {
      alert(result.message); // or show a nicer toast
      populateQuickCheckinModal(); // refresh the list
    } else {
      alert(result.message);
    }
  } catch (error) {
    alert('Check-in failed: ' + error.message);
  }
}

//RENEWAL
document.addEventListener('DOMContentLoaded', () => {
    const qs = (selector, parent = document) => parent.querySelector(selector);

    const btnRenew = qs('#btn-renew-item');
    const barcodeInput = qs('#renewal-barcode');
    const patronInput = qs('#renewal-patron');
    const extensionDaysInput = qs('#renewal-days'); // NEW FIELD
    const resultDiv = qs('#renewal-result');
    const barcodeErrorDiv = qs('#renewal-barcode-error');
    const patronErrorDiv = qs('#renewal-patron-error');
    const daysErrorDiv = qs('#renewal-days-error'); // NEW ERROR DIV

    const renewItem = async () => {
        const itemBarcode = barcodeInput.value.trim();
        const patronId = patronInput.value.trim();
        const extensionDays = parseInt(extensionDaysInput.value); // GET VALUE FROM INPUT

        // Validation
        barcodeErrorDiv.style.display = itemBarcode ? 'none' : 'block';
        patronErrorDiv.style.display = patronId ? 'none' : 'block';
        daysErrorDiv.style.display = (extensionDays && extensionDays >= 1 && extensionDays <= 30) ? 'none' : 'block';

        if (!itemBarcode || !patronId || !extensionDays || extensionDays < 1 || extensionDays > 30) return;

        btnRenew.disabled = true;
        btnRenew.textContent = 'Renewing...';
        resultDiv.textContent = '';

        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

            const response = await fetch('/renew-item', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    item_barcode: itemBarcode,
                    patron_id: patronId,
                    extension_days: extensionDays
                })
            });

            const data = await response.json();

            resultDiv.style.display = 'block';
            resultDiv.style.color = data.status === 'success' ? 'green' : 'red';
            resultDiv.innerHTML = data.message;

        } catch (err) {
            resultDiv.style.display = 'block';
            resultDiv.style.color = 'red';
            resultDiv.innerHTML = 'Network error. Please try again.';
            console.error(err);
        } finally {
            btnRenew.disabled = false;
            btnRenew.textContent = 'Renew Item';
            barcodeInput.value = '';
            barcodeInput.focus();
        }
    };

    btnRenew.addEventListener('click', e => {
        e.preventDefault();
        renewItem();
    });

    barcodeInput.addEventListener('keypress', e => {
        if (e.key === 'Enter') {
            e.preventDefault();
            renewItem();
        }
    });
});



//RESERVATION
document.addEventListener("DOMContentLoaded", () => {
  const patronInput = document.getElementById("reservation-patron");
  const barcodeInput = document.getElementById("reservation-barcode");
  const claimDateInput = document.getElementById("claim-date");
  const msgBox = document.getElementById("reservation-msg");

  const btnAdd = document.getElementById("btn-add-reservation");
  const btnSort = document.getElementById("btn-apply-reservation-sort");

  const tempList = document.getElementById("reservation-temp-list");
  const activeList = document.getElementById("reservations-list");

  const tempTotal = document.getElementById("reservation-temp-total");
  const activeTotal = document.getElementById("reservations-total");

  const patronError = document.getElementById("reservation-patron-error");
  const barcodeError = document.getElementById("reservation-barcode-error");

  let tempReservations = [];
  let activeReservations = [];

  const showMessage = (msg, type = "muted") => {
    msgBox.textContent = msg;
    msgBox.style.color =
      type === "error" ? "#e53e3e" : type === "success" ? "#38a169" : "#555";
  };

  const validateFields = () => {
    let valid = true;
    patronError.style.display = "none";
    barcodeError.style.display = "none";

    if (!patronInput.value.trim()) {
      patronError.style.display = "block";
      valid = false;
    }
    if (!barcodeInput.value.trim()) {
      barcodeError.style.display = "block";
      valid = false;
    }
    if (!claimDateInput.value) {
      showMessage("Please select a claim by date.", "error");
      valid = false;
    }
    return valid;
  };

  const renderTempList = () => {
    tempList.innerHTML = "";
    if (tempReservations.length === 0) {
      tempList.innerHTML = `<div class="muted small">No items added yet.</div>`;
    } else {
      tempReservations.forEach((item, index) => {
        const div = document.createElement("div");
        div.className = "list-item";
        div.style.display = "flex";
        div.style.justifyContent = "space-between";
        div.style.alignItems = "center";
        div.innerHTML = `
          <div>
            <strong>${item.item_barcode}</strong> — Claim by: ${item.claim_date}
          </div>
          <div style="display:flex;gap:6px;">
            <button data-index="${index}" class="btn-confirm-temp"
              style="background:#38a169;color:white;border:none;padding:4px 8px;border-radius:6px;">Confirm Reservation</button>
            <button data-index="${index}" class="btn-remove-temp"
              style="background:#e53e3e;color:white;border:none;padding:4px 8px;border-radius:6px;">Remove</button>
          </div>
        `;
        tempList.appendChild(div);
      });
    }
    tempTotal.textContent = tempReservations.length;
  };

  const renderActiveReservations = () => {
    activeList.innerHTML = "";
    if (activeReservations.length === 0) {
      activeList.innerHTML = `<div class="muted small">No active reservations.</div>`;
    } else {
      activeReservations.forEach((res, index) => {
        const div = document.createElement("div");
        div.className = "list-item";
        div.style.display = "flex";
        div.style.justifyContent = "space-between";
        div.style.alignItems = "center";
        div.innerHTML = `
          <div>
            <strong>${res.item_barcode}</strong> — Patron: ${res.patron_id}<br>
            Claim by: ${res.claim_date}
          </div>
          <div style="display:flex;gap:6px;">
            <button class="btn-claim" data-index="${index}"
              style="background:#2b6cb0;color:white;border:none;padding:4px 8px;border-radius:6px;">Claim</button>
            <button class="btn-cancel" data-index="${index}"
              style="background:#e53e3e;color:white;border:none;padding:4px 8px;border-radius:6px;">Cancel</button>
          </div>
        `;
        activeList.appendChild(div);
      });
    }
    activeTotal.textContent = activeReservations.length;
  };

  btnAdd.addEventListener("click", async () => {
    if (!validateFields()) return;

    const patronId = patronInput.value.trim();
    const itemBarcode = barcodeInput.value.trim();

    // 🔍 Check existence in DB before adding
    try {
      const response = await fetch("/check-reservation-eligibility", {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
        },
        body: JSON.stringify({ patron_id: patronId, item_barcode: itemBarcode }),
      });
      const data = await response.json();

      if (data.status === "error") {
        showMessage(data.message, "error");
        return;
      }
    } catch (err) {
      showMessage("Server error while validating patron or item.", "error");
      return;
    }

    const newItem = {
      patron_id: patronId,
      item_barcode: itemBarcode,
      claim_date: claimDateInput.value,
      created_at: new Date().toISOString(),
    };

    if (tempReservations.some(r => r.item_barcode === newItem.item_barcode)) {
      showMessage("This item is already in the reservation list.", "error");
      return;
    }

    tempReservations.push(newItem);
    renderTempList();
    barcodeInput.value = "";
    showMessage("Item added to reservation list.", "success");
  });

  // Confirm or Remove item
  tempList.addEventListener("click", async (e) => {
    const index = e.target.getAttribute("data-index");
    if (e.target.classList.contains("btn-remove-temp")) {
      tempReservations.splice(index, 1);
      renderTempList();
      showMessage("Item removed from reservation list.");
    }

    if (e.target.classList.contains("btn-confirm-temp")) {
      const confirmedItem = tempReservations[index];

      // 🧩 POST to backend to actually create reservation in DB
      try {
        const response = await fetch("/reservations", {
          method: "POST",
          headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
          },
          body: JSON.stringify(confirmedItem),
        });
        const data = await response.json();

        if (data.status === "error") {
          showMessage(data.message, "error");
          return;
        }

        tempReservations.splice(index, 1);
        activeReservations.push(confirmedItem);
        renderTempList();
        renderActiveReservations();
        showMessage(`Reservation confirmed for ${confirmedItem.item_barcode}.`, "success");
      } catch {
        showMessage("Failed to confirm reservation. Server error.", "error");
      }
    }
  });

// CLAIM & CANCEL FUNCTIONALITY - FIXED VERSION
activeList.addEventListener("click", async (e) => {
  const index = e.target.getAttribute("data-index");

  if (e.target.classList.contains("btn-claim")) {
    const reservation = activeReservations[index];

    console.log('🔍 Claiming reservation:', reservation);

    try {
      const response = await fetch("/reservations/claim", {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
        },
        body: JSON.stringify({
          item_barcode: reservation.item_barcode,
          patron_id: reservation.patron_id
        })
      });

      const result = await response.json();
      console.log('📡 Claim response:', result);

      if (result.status === "success") {
        // Remove from active reservations after successful claim
        activeReservations.splice(index, 1);
        renderActiveReservations();
        showMessage(result.message, "success");
      } else {
        showMessage(result.message, "error");
      }
    } catch (error) {
      console.error('❌ Claim error:', error);
      showMessage("Failed to claim reservation. Server error.", "error");
    }
  }

  if (e.target.classList.contains("btn-cancel")) {
    const reservation = activeReservations[index];

    console.log('🗑️ Cancelling reservation:', reservation);

    try {
      // ✅ FIXED: Changed from "/reservations/cancel" to "/reservation/cancel"
      const response = await fetch("/reservation/cancel", {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
        },
        body: JSON.stringify({
          item_barcode: reservation.item_barcode,
          patron_id: reservation.patron_id
        })
      });

      const result = await response.json();
      console.log('📡 Cancel response:', result);

      if (result.status === "success") {
        activeReservations.splice(index, 1);
        renderActiveReservations();
        showMessage(result.message, "success");
      } else {
        showMessage(result.message, "error");
      }
    } catch (error) {
      console.error('❌ Cancel error:', error);
      showMessage("Failed to cancel reservation. Server error.", "error");
    }
  }
});

  btnSort.addEventListener("click", () => {
    const sortType = document.getElementById("reservation-sort").value;
    activeReservations.sort((a, b) => {
      if (sortType === "date") return new Date(a.created_at) - new Date(b.created_at);
      if (sortType === "claim") return new Date(a.claim_date) - new Date(b.claim_date);
      if (sortType === "patron") return a.patron_id.localeCompare(b.patron_id);
      if (sortType === "item") return a.item_barcode.localeCompare(b.item_barcode);
    });
    renderActiveReservations();
    showMessage("Reservations sorted.");
  });

  renderTempList();
  renderActiveReservations();
});



//QUICK RESERVATION
// Quick Reservation Modal
const quickReservationModal = document.getElementById('quick-reservation-modal');

// Quick Reservation button functionality
document.getElementById('btn-open-quick-reservation').addEventListener('click', () => {
  populateQuickReservationModal();
  quickReservationModal.style.display = 'flex';
});

// Close modal when clicking the X button
document.querySelectorAll('.close-modal').forEach(button => {
  button.addEventListener('click', function() {
    this.closest('.modal').style.display = 'none';
  });
});

// Close modal when clicking outside
window.addEventListener('click', (event) => {
  if (event.target === quickReservationModal) {
    quickReservationModal.style.display = 'none';
  }
});

// Function to populate Quick Reservation modal with "reserved" status items
async function populateQuickReservationModal() {
  const quickReservationList = document.getElementById('quick-reservation-list');
  const messageDiv = document.getElementById('quick-reservation-message');

  // Clear previous content
  quickReservationList.innerHTML = '<div class="muted" style="text-align: center; padding: 20px;">Loading reserved items...</div>';
  messageDiv.textContent = '';
  messageDiv.style.color = '';
  messageDiv.style.background = '';

  try {
    // Fetch items with "reserved" status from your API
    const response = await fetch('/api/reserved-items', {
      method: 'GET',
      headers: {
        'Accept': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
      }
    });

    const result = await response.json();

    quickReservationList.innerHTML = '';

    if (result.status === 'success' && result.data && result.data.length > 0) {
      result.data.forEach(item => {
        const itemElement = document.createElement('div');
        itemElement.className = 'reservation-item';
        itemElement.style.padding = '12px';
        itemElement.style.borderBottom = '1px solid #eee';
        itemElement.style.display = 'flex';
        itemElement.style.justifyContent = 'space-between';
        itemElement.style.alignItems = 'center';

        itemElement.innerHTML = `
          <div class="reservation-item-info" style="flex: 1;">
            <div><strong>${item.title || 'Unknown Title'}</strong></div>
            <div class="small muted">Barcode: ${item.item_barcode} | Patron ID: ${item.patron_id}</div>
            <div class="small muted">Reserved Date: ${new Date(item.loan_date).toLocaleDateString()}</div>
            <div class="small muted">Claim By: ${new Date(item.due_date).toLocaleDateString()}</div>
          </div>
          <div class="reservation-item-actions">
            <button class="btn-confirm-reservation"
                    data-barcode="${item.item_barcode}"
                    data-patron="${item.patron_id}"
                    data-title="${item.title}"
                    style="background: var(--accent); color: white; border: none; padding: 8px 16px; border-radius: 6px; cursor: pointer;">
              Confirm Reservation
            </button>
          </div>
        `;
        quickReservationList.appendChild(itemElement);
      });
    } else {
      quickReservationList.innerHTML = '<div class="muted" style="text-align: center; padding: 20px;">No reserved items found.</div>';
    }

  } catch (error) {
    console.error('Error loading reserved items:', error);
    quickReservationList.innerHTML = '<div class="error" style="text-align: center; padding: 20px; color: var(--danger);">Error loading reserved items. Please try again.</div>';
  }

  // Add event listeners to confirm buttons
  document.querySelectorAll('.btn-confirm-reservation').forEach(button => {
    button.addEventListener('click', function() {
      const barcode = this.getAttribute('data-barcode');
      const patronId = this.getAttribute('data-patron');
      const title = this.getAttribute('data-title');
      confirmReservation(barcode, patronId, title);
    });
  });
}

// Function to confirm reservation (change status from "reserved" to "active" or "Checked Out")
async function confirmReservation(barcode, patronId, title) {
  const messageDiv = document.getElementById('quick-reservation-message');

  try {
    messageDiv.textContent = 'Confirming reservation...';
    messageDiv.style.color = 'white';
    messageDiv.style.background = 'var(--accent-2)';

    const response = await fetch('/reservations/claim', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
      },
      body: JSON.stringify({
        item_barcode: barcode,
        patron_id: patronId
      })
    });

    const result = await response.json();

    if (result.status === 'success') {
      messageDiv.textContent = `✓ Successfully confirmed reservation for "${title}"`;
      messageDiv.style.color = 'white';
      messageDiv.style.background = 'var(--success)';

      // Remove the item from the list or disable the button
      const button = document.querySelector(`.btn-confirm-reservation[data-barcode="${barcode}"]`);
      if (button) {
        button.textContent = 'Confirmed ✓';
        button.style.background = 'var(--success)';
        button.disabled = true;
      }

      // Refresh the main reservations list
      if (typeof loadActiveReservations === 'function') {
        setTimeout(() => {
          loadActiveReservations();
        }, 1500);
      }

      // Refresh the quick reservation list after 2 seconds
      setTimeout(() => {
        populateQuickReservationModal();
      }, 2000);
    } else {
      messageDiv.textContent = result.message || 'Failed to confirm reservation.';
      messageDiv.style.color = 'white';
      messageDiv.style.background = 'var(--danger)';
    }

  } catch (error) {
    console.error('Reservation confirmation error:', error);
    messageDiv.textContent = 'Network error. Please try again.';
    messageDiv.style.color = 'white';
    messageDiv.style.background = 'var(--danger)';
  }
}


//CIRCULATION
// Circulation Logs Functionality
let currentLogs = [];
let logsSortField = 'date';
let logsSortOrder = 'desc';

// Initialize logs functionality
function setupLogs() {
    const applySortBtn = document.getElementById('btn-apply-sort');
    const exportCsvBtn = document.getElementById('btn-export-csv');

    applySortBtn.addEventListener('click', applyLogsSort);
    exportCsvBtn.addEventListener('click', exportLogsToCSV);

    // Load logs when tab is shown
    document.querySelector('[data-tab="logs"]').addEventListener('click', loadCirculationLogs);
}

// Load circulation logs from MongoDB
async function loadCirculationLogs() {
    try {
        const response = await fetch('/api/circulation-logs', {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });

        const result = await response.json();

        if (result.status === 'success') {
            currentLogs = result.data;
            applyLogsSort(); // Apply current sort
        } else {
            console.error('Failed to load logs:', result.message);
            showLogsMessage('Failed to load circulation logs', 'error');
        }
    } catch (error) {
        console.error('Error loading logs:', error);
        showLogsMessage('Error loading circulation logs', 'error');
    }
}

// Apply sorting to logs
function applyLogsSort() {
    const sortField = document.getElementById('sort-field').value;
    const sortOrder = document.getElementById('sort-order').value;

    logsSortField = sortField;
    logsSortOrder = sortOrder;

    const sortedLogs = sortLogsData(currentLogs, sortField, sortOrder);
    renderLogsList(sortedLogs);
}

// Sort logs data
function sortLogsData(logs, field, order) {
    return logs.sort((a, b) => {
        let aValue, bValue;

        switch(field) {
            case 'date':
                aValue = new Date(a.loan_date || a.created_at);
                bValue = new Date(b.loan_date || b.created_at);
                break;
            case 'patron':
                aValue = a.patron_id?.toLowerCase() || '';
                bValue = b.patron_id?.toLowerCase() || '';
                break;
            case 'barcode':
                aValue = a.item_barcode?.toLowerCase() || '';
                bValue = b.item_barcode?.toLowerCase() || '';
                break;
            case 'type':
                aValue = a.status?.toLowerCase() || '';
                bValue = b.status?.toLowerCase() || '';
                break;
            default:
                aValue = new Date(a.loan_date || a.created_at);
                bValue = new Date(b.loan_date || b.created_at);
        }

        if (order === 'asc') {
            return aValue > bValue ? 1 : aValue < bValue ? -1 : 0;
        } else {
            return aValue < bValue ? 1 : aValue > bValue ? -1 : 0;
        }
    });
}

// Render logs list with minimal design
// Render logs list with clean, non-repetitive layout
function renderLogsList(logs) {
    const logsList = document.getElementById('logs-list');
    const logsCount = document.getElementById('logs-count');

    logsList.innerHTML = '';
    logsCount.textContent = logs.length;

    if (logs.length === 0) {
        logsList.innerHTML = '<div class="muted" style="text-align: center; padding: 60px 20px;">No circulation logs found.</div>';
        return;
    }

    logs.forEach(log => {
        const logItem = document.createElement('div');
        logItem.className = 'log-item';

        const logDate = new Date(log.loan_date || log.created_at);
        const dueDate = log.due_date ? new Date(log.due_date) : null;
        const returnDate = log.return_date ? new Date(log.return_date) : null;

        // Determine log type and styling
        const { typeClass, typeText } = getLogTypeInfo(log);

        logItem.innerHTML = `
            <div class="log-item-main">
                <div class="log-type-badge ${typeClass}">${typeText}</div>
                <div class="log-item-header">
                    <div class="log-item-title">${log.title || 'Unknown Title'}</div>
                    <div class="log-item-barcode">${log.item_barcode}</div>
                </div>
                <div class="log-item-details">
                    <div class="log-item-patron">Patron: ${log.patron_id}</div>
                    <div class="log-item-date">${logDate.toLocaleDateString()}</div>
                    ${returnDate ? `<div class="log-item-date">Returned: ${returnDate.toLocaleDateString()}</div>` : ''}
                </div>
            </div>
            <div class="log-item-meta">
                ${dueDate ? `
                    <div class="log-due-date">${dueDate.toLocaleDateString()}</div>
                    <div class="log-due-label">Due Date</div>
                ` : ''}
            </div>
        `;

        logsList.appendChild(logItem);
    });
}

// Get log type information
function getLogTypeInfo(log) {
    const status = log.status?.toLowerCase();

    switch(status) {
        case 'checked out':
        case 'checkout':
            return {
                typeClass: 'log-type-checkout',
                typeText: 'CHECK OUT'
            };
        case 'returned':
        case 'checkin':
            return {
                typeClass: 'log-type-returned',
                typeText: 'CHECK IN'
            };
        case 'reserved':
            return {
                typeClass: 'log-type-reserved',
                typeText: 'RESERVATION'
            };
        case 'renewed':
            return {
                typeClass: 'log-type-renewed',
                typeText: 'RENEWAL'
            };
        default:
            return {
                typeClass: 'log-type-other',
                typeText: status?.toUpperCase() || 'UNKNOWN'
            };
    }
}
// Export logs to CSV
function exportLogsToCSV() {
    if (currentLogs.length === 0) {
        showLogsMessage('No logs to export', 'error');
        return;
    }

    const headers = ['Date', 'Type', 'Item Barcode', 'Title', 'Patron ID', 'Due Date', 'Returned Date'];

    const csvData = currentLogs.map(log => {
        // Handle MongoDB date objects properly
        const loanDate = log.loan_date?.$date ? new Date(log.loan_date.$date) : new Date(log.loan_date || log.created_at);
        const dueDate = log.due_date?.$date ? new Date(log.due_date.$date) : (log.due_date ? new Date(log.due_date) : null);
        const returnDate = log.return_date?.$date ? new Date(log.return_date.$date) : (log.return_date ? new Date(log.return_date) : null);

        // Format dates
        const formattedLogDate = loanDate.toISOString().split('T')[0] + ' ' + loanDate.toTimeString().split(' ')[0];
        const formattedDueDate = dueDate ? dueDate.toISOString().split('T')[0] : '';

        // Only show returned date for check-in/returned transactions
        let formattedReturnDate = '';
        if (log.status?.toLowerCase() === 'returned' || log.status?.toLowerCase() === 'checkin') {
            formattedReturnDate = returnDate ? returnDate.toISOString().split('T')[0] : loanDate.toISOString().split('T')[0];
        }

        const typeInfo = getLogTypeInfo(log);

        // Escape quotes in titles
        const escapedTitle = (log.title || 'Unknown Title').replace(/"/g, '""');

        return [
            formattedLogDate,                   // Date
            typeInfo.typeText,                  // Type
            log.item_barcode || 'N/A',          // Item Barcode
            `"${escapedTitle}"`,                // Title
            log.patron_id || 'N/A',             // Patron ID - this should work now
            formattedDueDate,                   // Due Date
            formattedReturnDate                 // Returned Date
        ];
    });

    const csvContent = [headers, ...csvData]
        .map(row => row.join(','))
        .join('\n');

    // Add BOM for UTF-8
    const BOM = '\uFEFF';
    const blob = new Blob([BOM + csvContent], { type: 'text/csv;charset=utf-8;' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = `circulation-logs-${new Date().toISOString().split('T')[0]}.csv`;
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    window.URL.revokeObjectURL(url);

    showLogsMessage('CSV export completed', 'success');
}
// Show logs message
function showLogsMessage(message, type) {
    // You can implement a toast notification or use an existing message area
    console.log(`${type}: ${message}`);
    // Optional: Add a temporary message display in the logs section
    const logsSection = document.getElementById('logs');
    let messageDiv = logsSection.querySelector('.logs-message');

    if (!messageDiv) {
        messageDiv = document.createElement('div');
        messageDiv.className = 'logs-message';
        logsSection.insertBefore(messageDiv, logsSection.querySelector('.list'));
    }

    messageDiv.textContent = message;
    messageDiv.style.color = type === 'error' ? 'var(--danger)' : 'var(--accent)';
    messageDiv.style.padding = '8px 12px';
    messageDiv.style.margin = '8px 0';
    messageDiv.style.borderRadius = '4px';
    messageDiv.style.background = type === 'error' ? '#fee' : '#e8f5e8';

    setTimeout(() => {
        messageDiv.textContent = '';
        messageDiv.style.background = '';
    }, 3000);
}

// Initialize logs when the page loads
document.addEventListener('DOMContentLoaded', function() {
    setupLogs();
});


//QUCKRENEWAL


document.addEventListener('DOMContentLoaded', function() {
    // Quick Renewal Modal
    const quickRenewalModal = document.getElementById('quick-renewal-modal');

    // Quick Renewal button functionality
    const quickRenewalBtn = document.getElementById('btn-open-quick-renewal');
    if (quickRenewalBtn) {
        quickRenewalBtn.addEventListener('click', () => {
            populateQuickRenewalModal();
            if (quickRenewalModal) {
                quickRenewalModal.style.display = 'flex';
            }
        });
    }

    // Close modal when clicking the X button
    document.querySelectorAll('.close-modal').forEach(button => {
        button.addEventListener('click', function() {
            const modal = this.closest('.modal');
            if (modal) {
                modal.style.display = 'none';
            }
        });
    });

    // Close modal when clicking outside
    window.addEventListener('click', (event) => {
        if (event.target === quickRenewalModal) {
            quickRenewalModal.style.display = 'none';
        }
    });

    // Function to populate Quick Renewal modal with checked out items
    async function populateQuickRenewalModal() {
        const quickRenewalList = document.getElementById('quick-renewal-list');
        if (!quickRenewalList) return;

        const messageDiv = document.getElementById('quick-renewal-message');

        // Clear previous content
        quickRenewalList.innerHTML = '<div class="muted" style="text-align: center; padding: 20px;">Loading checked out items...</div>';
        if (messageDiv) {
            messageDiv.textContent = '';
            messageDiv.style.color = '';
            messageDiv.style.background = '';
            messageDiv.style.display = 'none';
        }

        try {
            // Fetch checked out items from your API
            const response = await fetch('/api/checked-out-items', {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            });

            const result = await response.json();

            quickRenewalList.innerHTML = '';

            if (result.status === 'success' && result.data && result.data.length > 0) {
                result.data.forEach(item => {
                    const itemElement = document.createElement('div');
                    itemElement.className = 'renewal-item';
                    itemElement.style.padding = '12px';
                    itemElement.style.borderBottom = '1px solid #eee';
                    itemElement.style.display = 'flex';
                    itemElement.style.justifyContent = 'space-between';
                    itemElement.style.alignItems = 'center';
                    itemElement.style.flexWrap = 'wrap';

                    // Handle date format
                    let dueDate;
                    if (item.due_date && typeof item.due_date === 'string') {
                        dueDate = new Date(item.due_date);
                    } else if (item.due_date && item.due_date.$date) {
                        dueDate = new Date(item.due_date.$date);
                    } else {
                        dueDate = new Date();
                    }

                    const today = new Date();
                    const daysUntilDue = Math.ceil((dueDate - today) / (1000 * 60 * 60 * 24));
                    const isOverdue = daysUntilDue < 0;

                    itemElement.innerHTML = `
                        <div class="renewal-item-info" style="flex: 1; min-width: 250px; margin-bottom: 8px;">
                            <div style="font-weight: bold; margin-bottom: 4px;">${item.title || 'Unknown Title'}</div>
                            <div class="small muted" style="margin-bottom: 2px;">Barcode: ${item.item_barcode} | Patron ID: ${item.patron_id}</div>
                            <div class="small ${isOverdue ? 'error' : 'muted'}" style="font-weight: ${isOverdue ? 'bold' : 'normal'}">
                                Due: ${dueDate.toLocaleDateString()}
                                ${isOverdue ? `(${Math.abs(daysUntilDue)} days overdue)` : `(${daysUntilDue} days left)`}
                            </div>
                        </div>
                        <div class="renewal-item-actions" style="display: flex; gap: 8px; align-items: center; flex-shrink: 0;">
                            <select class="renewal-days-select" data-barcode="${item.item_barcode}" style="padding: 6px 8px; border-radius: 4px; border: 1px solid #ddd; min-width: 80px;">
                                <option value="7">7 days</option>
                                <option value="14" selected>14 days</option>
                                <option value="21">21 days</option>
                                <option value="30">30 days</option>
                            </select>
                            <button class="btn-renew-item"
                                    data-barcode="${item.item_barcode}"
                                    data-patron="${item.patron_id}"
                                    data-title="${item.title || 'Unknown Title'}"
                                    style="background: var(--accent); color: white; border: none; padding: 8px 16px; border-radius: 6px; cursor: pointer; font-size: 14px; white-space: nowrap;">
                                Renew
                            </button>
                        </div>
                    `;
                    quickRenewalList.appendChild(itemElement);
                });

                // Add event listeners to renew buttons
                document.querySelectorAll('.btn-renew-item').forEach(button => {
                    button.addEventListener('click', function(e) {
                        e.preventDefault();
                        e.stopPropagation();
                        handleQuickRenewal(this);
                    });
                });

            } else {
                quickRenewalList.innerHTML = '<div class="muted" style="text-align: center; padding: 20px;">No checked out items found.</div>';
            }

        } catch (error) {
            console.error('Error loading renewal items:', error);
            quickRenewalList.innerHTML = '<div class="error" style="text-align: center; padding: 20px; color: var(--danger);">Error loading checked out items. Please try again.</div>';
        }
    }

    // Handle quick renewal using your controller logic
    async function handleQuickRenewal(button) {
        const messageDiv = document.getElementById('quick-renewal-message');
        const barcode = button.getAttribute('data-barcode');
        const patronId = button.getAttribute('data-patron');
        const title = button.getAttribute('data-title');

        // Get the selected extension days from the dropdown
        const daysSelect = document.querySelector(`.renewal-days-select[data-barcode="${barcode}"]`);
        const extensionDays = parseInt(daysSelect?.value) || 14;

        // Store original button state
        const originalHTML = button.innerHTML;
        const originalBackground = button.style.background;

        try {
            // Disable button and show loading state
            button.disabled = true;
            button.style.cursor = 'not-allowed';
            button.style.opacity = '0.7';
            button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Renewing...';

            // Show processing message
            if (messageDiv) {
                messageDiv.textContent = 'Processing renewal...';
                messageDiv.style.color = 'white';
                messageDiv.style.background = 'var(--accent-2)';
                messageDiv.style.display = 'block';
                messageDiv.style.padding = '10px';
                messageDiv.style.borderRadius = '4px';
                messageDiv.style.margin = '10px 0';
            }

            console.log('Sending renewal request for:', { barcode, patronId, extensionDays });

            // Send renewal request
            const response = await fetch('/renew-item', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({
                    patron_id: patronId,
                    item_barcode: barcode,
                    extension_days: extensionDays
                })
            });

            console.log('Response status:', response.status);

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const result = await response.json();
            console.log('Renewal response:', result);

            // Handle response
            if (result.status === 'success') {
                // SUCCESS - Show custom success message
                if (messageDiv) {
                    messageDiv.textContent = `✅ Successfully extended "${title}" by ${extensionDays} days!`;
                    messageDiv.style.color = 'white';
                    messageDiv.style.background = 'var(--success)';
                }

                // Update button to show success
                button.innerHTML = '<i class="fas fa-check"></i> Renewed';
                button.style.background = 'var(--success)';
                button.disabled = true;
                button.style.cursor = 'default';

                // Disable the dropdown for this item
                if (daysSelect) {
                    daysSelect.disabled = true;
                    daysSelect.style.opacity = '0.6';
                    daysSelect.style.cursor = 'default';
                }

                // Refresh the modal after 2 seconds to show updated list
                setTimeout(() => {
                    populateQuickRenewalModal();
                }, 2000);

            } else {
                // ERROR from server
                throw new Error(result.message || 'Unknown server error');
            }

        } catch (error) {
            console.error('Renewal error:', error);

            // Reset button to original state on error
            button.disabled = false;
            button.style.cursor = 'pointer';
            button.style.opacity = '1';
            button.innerHTML = originalHTML;
            button.style.background = originalBackground;

            // Show error message
            if (messageDiv) {
                messageDiv.textContent = `Error: ${error.message}`;
                messageDiv.style.color = 'white';
                messageDiv.style.background = 'var(--danger)';
                messageDiv.style.display = 'block';

                // Auto-hide error message after 5 seconds
                setTimeout(() => {
                    messageDiv.style.display = 'none';
                }, 5000);
            }
        }
    }

    // Add global error handler for fetch requests
    window.addEventListener('unhandledrejection', event => {
        console.error('Unhandled promise rejection:', event.reason);
        const messageDiv = document.getElementById('quick-renewal-message');
        if (messageDiv) {
            messageDiv.textContent = 'An unexpected error occurred. Please refresh the page and try again.';
            messageDiv.style.color = 'white';
            messageDiv.style.background = 'var(--danger)';
            messageDiv.style.display = 'block';
        }
    });
});

// Utility function to format dates consistently
function formatDueDate(dateString) {
    if (!dateString) return 'Invalid date';

    try {
        let date;
        if (typeof dateString === 'string') {
            date = new Date(dateString);
        } else if (dateString && dateString.$date) {
            date = new Date(dateString.$date);
        } else {
            date = new Date();
        }

        if (isNaN(date.getTime())) {
            return 'Invalid date';
        }

        return date.toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'short',
            day: 'numeric'
        });
    } catch (error) {
        console.error('Date formatting error:', error);
        return 'Invalid date';
    }
}

// Utility function to calculate days until due
function calculateDaysUntilDue(dueDate) {
    if (!dueDate) return { days: 0, isOverdue: false };

    try {
        let date;
        if (typeof dueDate === 'string') {
            date = new Date(dueDate);
        } else if (dueDate && dueDate.$date) {
            date = new Date(dueDate.$date);
        } else {
            date = new Date();
        }

        if (isNaN(date.getTime())) {
            return { days: 0, isOverdue: false };
        }

        const today = new Date();
        today.setHours(0, 0, 0, 0);
        date.setHours(0, 0, 0, 0);

        const daysUntilDue = Math.ceil((date - today) / (1000 * 60 * 60 * 24));
        const isOverdue = daysUntilDue < 0;

        return { days: Math.abs(daysUntilDue), isOverdue };
    } catch (error) {
        console.error('Date calculation error:', error);
        return { days: 0, isOverdue: false };
    }
}
</script>
</body>
</html>
