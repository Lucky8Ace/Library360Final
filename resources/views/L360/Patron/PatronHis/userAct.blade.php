<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Patron Borrowing History | LIBRARY360</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
      --bg-gradient: linear-gradient(180deg, #1a1a1a 50%, #071b2a 100%);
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

    /* Patron info specific styles */
    .patron-info-card {
      display: flex;
      gap: 15px;
      align-items: center;
      margin-bottom: 20px;
    }

    .patron-avatar {
      width: 80px;
      height: 80px;
      border-radius: 50%;
      background: linear-gradient(135deg, var(--accent), var(--accent-2));
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 32px;
      color: white;
      box-shadow: var(--shadow);
    }

    .patron-details {
      flex: 1;
    }

    .patron-name {
      font-size: 24px;
      font-weight: 600;
      margin: 0 0 5px 0;
    }

    .patron-id {
      font-size: 16px;
      margin: 0 0 10px 0;
    }

    .patron-meta {
      display: flex;
      gap: 15px;
      flex-wrap: wrap;
    }

    .meta-item {
      display: flex;
      flex-direction: column;
    }

    .meta-label {
      font-size: 12px;
      color: var(--muted);
    }

    .meta-value {
      font-size: 14px;
      font-weight: 500;
    }

    /* Borrowing history table */
    .history-table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 15px;
    }

    .history-table th {
      text-align: left;
      padding: 12px 15px;
      border-bottom: 1px solid rgba(255,255,255,0.1);
      font-weight: 600;
      font-size: 14px;
      color: var(--muted);
    }

    .history-table td {
      padding: 12px 15px;
      border-bottom: 1px solid rgba(255,255,255,0.05);
    }

    .history-table tr:hover {
      background: var(--glass);
    }

    .status-badge {
      display: inline-block;
      padding: 4px 8px;
      border-radius: 4px;
      font-size: 12px;
      font-weight: 500;
    }

    .status-returned {
      background: rgba(34, 197, 94, 0.15);
      color: rgb(34, 197, 94);
    }

    .status-overdue {
      background: rgba(239, 68, 68, 0.15);
      color: rgb(239, 68, 68);
    }

    .status-borrowed {
      background: rgba(59, 130, 246, 0.15);
      color: rgb(59, 130, 246);
    }

    /* Stats cards */
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
      gap: 15px;
      margin-bottom: 20px;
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
      padding: 8px 12px;
      border-radius: 8px;
      border: 1px solid rgba(255,255,255,0.04);
      background: var(--card);
      color: var(--text-primary);
    }

    /* Back button */
    .back-button {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 8px 16px;
      background: var(--glass);
      border-radius: 8px;
      text-decoration: none;
      color: var(--text-primary);
      margin-bottom: 15px;
      border: 1px solid rgba(255,255,255,0.04);
      transition: all 0.2s;
    }

    .back-button:hover {
      background: rgba(255,255,255,0.05);
    }

    /* Loading spinner */
    .loading {
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 40px;
    }

    .spinner {
      width: 40px;
      height: 40px;
      border: 4px solid rgba(255,255,255,0.1);
      border-left: 4px solid var(--accent-2);
      border-radius: 50%;
      animation: spin 1s linear infinite;
    }

    .error-message {
      background: rgba(239, 68, 68, 0.1);
      border: 1px solid rgba(239, 68, 68, 0.3);
      color: rgb(239, 68, 68);
      padding: 15px;
      border-radius: 8px;
      margin: 15px 0;
      text-align: center;
    }

    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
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

      .patron-info-card {
        flex-direction: column;
        text-align: center;
      }

      .patron-meta {
        justify-content: center;
      }

      .history-table {
        display: block;
        overflow-x: auto;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="feu-badge">FEU Library</div>

    <a href="{{ route('dashboard') }}" class="back-button">
        <i class="fas fa-arrow-left"></i>
        Back to Patron Management
    </a>
    <header>
      <div style="width:48px;height:48px;border-radius:10px;background:linear-gradient(135deg,var(--accent),var(--accent-2));display:flex;align-items:center;justify-content:center;font-weight:700;color:white">
        <i class="fas fa-user"></i>
      </div>
      <div>
        <h1>LIBRARY360 | Patron Borrowing History</h1>
        <div class="muted">Detailed borrowing history and statistics for library patrons</div>
      </div>
    </header>

    <!-- Patron Information Card -->
    <section class="card">
      <div id="patron-info-loading" class="loading">
        <div class="spinner"></div>
      </div>
      <div id="patron-info-content" style="display: none;">
        <div class="patron-info-card">
          <div class="patron-avatar">
            <i class="fas fa-user"></i>
          </div>
          <div class="patron-details">
            <h2 class="patron-name" id="patron-name">Loading...</h2>
            <p class="patron-id" id="patron-id">ID: Loading...</p>
            <div class="patron-meta">
              <div class="meta-item">
                <span class="meta-label">Category</span>
                <span class="meta-value" id="patron-category">Loading...</span>
              </div>
              <div class="meta-item">
                <span class="meta-label">Course/Program</span>
                <span class="meta-value" id="patron-course">Loading...</span>
              </div>
              <div class="meta-item">
                <span class="meta-label">Year Level</span>
                <span class="meta-value" id="patron-year">Loading...</span>
              </div>
              <div class="meta-item">
                <span class="meta-label">Email</span>
                <span class="meta-value" id="patron-email">Loading...</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Statistics Cards -->
        <div class="stats-grid">
          <div class="stat-card">
            <div class="stat-value" id="total-borrowed">0</div>
            <div class="muted">Total Books Borrowed</div>
          </div>
          <div class="stat-card">
            <div class="stat-value" id="currently-borrowed">0</div>
            <div class="muted">Currently Borrowed</div>
          </div>
          <div class="stat-card">
            <div class="stat-value" id="overdue-count">0</div>
            <div class="muted">Overdue Items</div>
          </div>
          <div class="stat-card">
            <div class="stat-value" id="total-fines">0</div>
            <div class="muted">Total Fines (PHP)</div>
          </div>
        </div>
      </div>
      <div id="patron-error" class="error-message" style="display: none;"></div>
    </section>

    <!-- Borrowing History Section -->
    <section class="card">
      <h2>Borrowing History</h2>

      <div class="sort-controls">
        <div class="sort-select">
          <label for="sort-by">Sort by:</label>
          <select id="sort-by">
            <option value="date-newest">Newest First</option>
            <option value="date-oldest">Oldest First</option>
            <option value="title-asc">Title (A-Z)</option>
            <option value="title-desc">Title (Z-A)</option>
            <option value="status">Status</option>
          </select>
        </div>

        <div class="sort-select">
          <label for="filter-status">Filter by status:</label>
          <select id="filter-status">
            <option value="all">All Statuses</option>
            <option value="Checked Out">Currently Borrowed</option>
            <option value="Returned">Returned</option>
            <option value="Overdue">Overdue</option>
          </select>
        </div>
      </div>

      <div id="history-loading" class="loading">
        <div class="spinner"></div>
      </div>

      <div class="table-container" id="history-content" style="display: none;">
        <table class="history-table">
          <thead>
            <tr>
              <th>Book Title</th>
              <th>Item Barcode</th>
              <th>Borrow Date</th>
              <th>Due Date</th>
              <th>Return Date</th>
              <th>Status</th>
              <th>Fines (PHP)</th>
            </tr>
          </thead>
          <tbody id="history-table-body">
            <!-- History rows will be dynamically inserted here -->
          </tbody>
        </table>
      </div>

      <div id="history-error" class="error-message" style="display: none;"></div>

      <div class="muted" style="text-align: center; margin-top: 15px; padding: 10px;" id="no-history-message" style="display: none;">
        No borrowing history found for this patron.
      </div>
    </section>

    <footer>
      <div>LIBRARY360 Patron Management System &copy; 2023 FEU Library</div>
    </footer>
  </div>

  <button class="theme-toggle" id="themeToggle" title="Toggle light/dark" aria-label="Toggle theme">
    <i class="fas fa-moon"></i>
  </button>

  <script>
    // DOM elements
    const qs = (s, el = document) => el.querySelector(s);
    const qsa = (s, el = document) => Array.from(el.querySelectorAll(s));

    // Fetch patron history for the currently logged-in user
    async function fetchMyPatronHistory() {
        try {
            const response = await fetch('/api/my-borrowing-history', {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                },
                credentials: 'include' // Important for sending session cookies
            });

            const data = await response.json();

            if (!response.ok) {
                throw new Error(data.error || `HTTP error! status: ${response.status}`);
            }

            if (!data.success) {
                throw new Error(data.error || 'Failed to fetch patron history');
            }

            return data.data;

        } catch (error) {
            console.error('Error fetching patron history:', error);
            throw error;
        }
    }

    // Populate patron information
    function populatePatronInfo(patronData) {
        document.getElementById('patron-name').textContent = `${patronData.firstname} ${patronData.surname}`;
        document.getElementById('patron-id').textContent = `ID: ${patronData.patron_id}`;
        document.getElementById('patron-category').textContent = formatCategory(patronData.category);
        document.getElementById('patron-course').textContent = patronData.course;
        document.getElementById('patron-year').textContent = patronData.year_level;
        document.getElementById('patron-email').textContent = patronData.email;
    }

    // Format category for display
    function formatCategory(category) {
        const categoryMap = {
            'super_admin': 'Super Admin',
            'students': 'Student',
            'faculty': 'Faculty',
            'librarian': 'Librarian',
            'head_librarian': 'Head Librarian',
            'assistant_librarian': 'Assistant Librarian'
        };

        return categoryMap[category] || category;
    }

    // Update statistics display
    function updateStats(stats) {
        document.getElementById('total-borrowed').textContent = stats.totalBorrowed;
        document.getElementById('currently-borrowed').textContent = stats.currentlyBorrowed;
        document.getElementById('overdue-count').textContent = stats.overdueCount;
        document.getElementById('total-fines').textContent = stats.totalFines;
    }

    // Render borrowing history table
    function renderBorrowingHistory(circulationData) {
        const tableBody = document.getElementById('history-table-body');
        const noHistoryMessage = document.getElementById('no-history-message');
        const historyContent = document.getElementById('history-content');

        if (!circulationData || circulationData.length === 0) {
            tableBody.innerHTML = '';
            historyContent.style.display = 'none';
            noHistoryMessage.style.display = 'block';
            return;
        }

        noHistoryMessage.style.display = 'none';
        historyContent.style.display = 'block';

        // Sort and filter history based on user selection
        const sortBy = document.getElementById('sort-by').value;
        const filterStatus = document.getElementById('filter-status').value;

        let filteredData = [...circulationData];

        // Apply status filter
        if (filterStatus !== 'all') {
            filteredData = filteredData.filter(item => {
                const status = getCalculatedStatus(item);
                return status === filterStatus;
            });
        }

        // Apply sorting
        filteredData = sortHistory(filteredData, sortBy);

        // Generate table rows
        tableBody.innerHTML = filteredData.map(item => {
            const statusClass = getStatusClass(item);
            const statusText = getCalculatedStatus(item);

            return `
                <tr>
                    <td>${item.title || 'Unknown Title'}</td>
                    <td>${item.item_barcode || 'N/A'}</td>
                    <td>${formatDate(item.loan_date)}</td>
                    <td>${formatDate(item.due_date)}</td>
                    <td>${item.return_date ? formatDate(item.return_date) : '-'}</td>
                    <td><span class="status-badge ${statusClass}">${statusText}</span></td>
                    <td>${item.fine_amount > 0 ? item.fine_amount : '-'}</td>
                </tr>
            `;
        }).join('');
    }

    // Get calculated status based on dates
    function getCalculatedStatus(item) {
        if (item.return_date) {
            return 'Returned';
        }

        const dueDate = new Date(item.due_date);
        const now = new Date();

        if (dueDate < now) {
            return 'Overdue';
        }

        return item.status || 'Checked Out';
    }

    // Get status class for styling
    function getStatusClass(item) {
        const status = getCalculatedStatus(item);

        switch(status) {
            case 'Returned':
                return 'status-returned';
            case 'Overdue':
                return 'status-overdue';
            default:
                return 'status-borrowed';
        }
    }

    // Sort history based on criteria
    function sortHistory(history, sortBy) {
        const sortedHistory = [...history];

        switch(sortBy) {
            case 'date-newest':
                return sortedHistory.sort((a, b) => new Date(b.loan_date) - new Date(a.loan_date));
            case 'date-oldest':
                return sortedHistory.sort((a, b) => new Date(a.loan_date) - new Date(b.loan_date));
            case 'title-asc':
                return sortedHistory.sort((a, b) => (a.title || '').localeCompare(b.title || ''));
            case 'title-desc':
                return sortedHistory.sort((a, b) => (b.title || '').localeCompare(a.title || ''));
            case 'status':
                return sortedHistory.sort((a, b) => {
                    const statusA = getCalculatedStatus(a);
                    const statusB = getCalculatedStatus(b);
                    return statusA.localeCompare(statusB);
                });
            default:
                return sortedHistory;
        }
    }

    // Format date for display
    function formatDate(dateString) {
        if (!dateString) return '-';
        const date = new Date(dateString);
        return date.toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'short',
            day: 'numeric'
        });
    }

    // Set up event listeners
    function setupEventListeners(circulationData) {
        // Sort and filter controls
        document.getElementById('sort-by').addEventListener('change', () => {
            renderBorrowingHistory(circulationData);
        });

        document.getElementById('filter-status').addEventListener('change', () => {
            renderBorrowingHistory(circulationData);
        });

        // Theme toggle
        document.getElementById('themeToggle').addEventListener('click', toggleTheme);
    }

    // Theme functionality
    function initTheme() {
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

    function toggleTheme() {
        const isNowDay = document.documentElement.classList.toggle('day-mode');
        localStorage.setItem('koha_theme', isNowDay ? 'light' : 'dark');
        setThemeIcon();
    }

    function setThemeIcon() {
        const themeToggle = document.getElementById('themeToggle');
        const isDay = document.documentElement.classList.contains('day-mode');
        themeToggle.innerHTML = isDay ?
            '<i class="fas fa-sun" style="color:var(--accent-2)"></i>' :
            '<i class="fas fa-moon" style="color:var(--accent-2)"></i>';
    }

    // Show error message
    function showError(elementId, message) {
        const errorElement = document.getElementById(elementId);
        errorElement.textContent = message;
        errorElement.style.display = 'block';
    }

    // Hide error message
    function hideError(elementId) {
        document.getElementById(elementId).style.display = 'none';
    }

    // Main data loading function
    async function loadMyPatronData() {
        try {
            // Show loading states
            document.getElementById('patron-info-loading').style.display = 'flex';
            document.getElementById('history-loading').style.display = 'flex';
            document.getElementById('patron-info-content').style.display = 'none';
            document.getElementById('history-content').style.display = 'none';

            // Hide any previous errors
            hideError('patron-error');
            hideError('history-error');
            hideError('no-history-message');

            // Fetch data for the currently logged-in user
            const historyData = await fetchMyPatronHistory();

            // Hide loading states
            document.getElementById('patron-info-loading').style.display = 'none';
            document.getElementById('history-loading').style.display = 'none';

            // Populate UI with data
            document.getElementById('patron-info-content').style.display = 'block';
            populatePatronInfo(historyData.patron);
            updateStats(historyData.statistics);
            renderBorrowingHistory(historyData.circulation);
            setupEventListeners(historyData.circulation);

        } catch (error) {
            console.error('Error loading data:', error);
            document.getElementById('patron-info-loading').style.display = 'none';
            document.getElementById('history-loading').style.display = 'none';

            if (error.message.includes('Authentication')) {
                showError('patron-error', 'Please log in to view your borrowing history.');
            } else {
                showError('patron-error', `Error loading your data: ${error.message}`);
            }
        }
    }

    // Initialize the page when DOM is loaded
    document.addEventListener('DOMContentLoaded', async () => {
        await loadMyPatronData();
        initTheme();
    });
</script>
</body>
</html>
