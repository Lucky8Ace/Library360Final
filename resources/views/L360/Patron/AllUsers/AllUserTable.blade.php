<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Library360 - All Users</title>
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
      --id-color: var(--accent-2); /* Default ID color for dark mode */
      --category-color: var(--accent-2); /* Default category color for dark mode */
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
      --bg-gradient: linear-gradient(180deg, #ffffff 0%, #ffffff 100%);
      --card-gradient: linear-gradient(180deg, rgba(0,0,0,0.05), rgba(0,0,0,0.02));
      --shadow: 0 8px 30px rgba(0, 0, 0, 0.25), 0 12px 60px rgba(0, 0, 0, 0.15);
      --border-color: rgba(0,0,0,0.15);
      --id-color: #059669; /* Green color for ID in day mode */
      --category-color: #059669; /* Green color for category in day mode */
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
      margin-bottom: 20px;
    }

    header h1 {
      margin: 0;
      font-size: 20px;
    }

    .card {
      background: var(--card-gradient);
      padding: 18px;
      border-radius: 12px;
      border: 1px solid rgba(255,255,255,0.03);
      box-shadow: var(--shadow);
    }

    .muted {
      color: var(--muted);
      font-size: 13px;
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

    /* Search and filter controls */
    .controls-container {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 20px;
      flex-wrap: wrap;
      gap: 15px;
    }

    .search-container {
      position: relative;
      flex: 1;
      min-width: 300px;
    }

    .search-bar {
      display: flex;
      gap: 10px;
    }

    .search-bar input {
      flex: 1;
      padding-left: 40px;
      padding: 12px 12px 12px 40px;
      border-radius: 8px;
      border: 1px solid rgba(255,255,255,0.04);
      background: var(--card);
      color: var(--text-primary);
      font-size: 14px;
    }

    .search-icon {
      position: absolute;
      left: 15px;
      top: 50%;
      transform: translateY(-50%);
      color: var(--muted);
    }

    .filter-controls {
      display: flex;
      gap: 15px;
      align-items: center;
      flex-wrap: wrap;
    }

    .filter-group {
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .filter-group label {
      margin-bottom: 0;
      white-space: nowrap;
      font-size: 13px;
      color: var(--muted);
    }

    .filter-group select {
      padding: 8px 12px;
      border-radius: 6px;
      border: 1px solid rgba(255,255,255,0.04);
      background: var(--card);
      color: var(--text-primary);
      font-size: 13px;
      min-width: 150px;
    }

    /* Table styles */
    .table-container {
      overflow-x: auto;
      margin-top: 20px;
      border-radius: 8px;
      background: var(--glass);
    }

    .users-table {
      width: 100%;
      border-collapse: collapse;
      font-size: 14px;
    }

    .users-table th {
      text-align: left;
      padding: 15px;
      border-bottom: 1px solid rgba(255,255,255,0.1);
      color: var(--muted);
      font-weight: 600;
      white-space: nowrap;
      background: rgba(255,255,255,0.02);
    }

    .users-table td {
      padding: 15px;
      border-bottom: 1px solid rgba(255,255,255,0.05);
    }

    .users-table tr:hover {
      background: var(--glass);
    }

    .user-avatar {
      width: 36px;
      height: 36px;
      border-radius: 50%;
      object-fit: cover;
      margin-right: 10px;
    }

    .user-name {
      display: flex;
      align-items: center;
    }

    .status-badge {
      display: inline-block;
      padding: 4px 8px;
      border-radius: 4px;
      font-size: 12px;
      font-weight: 600;
    }

    .status-online {
      background: rgba(34, 197, 94, 0.2);
      color: #22c55e;
    }

    .status-offline {
      background: rgba(107, 114, 128, 0.2);
      color: #6b7280;
    }

    .status-suspended {
      background: rgba(239, 68, 68, 0.2);
      color: #ef4444;
    }

    .category-badge {
      display: inline-block;
      padding: 4px 8px;
      border-radius: 4px;
      font-size: 12px;
      background: rgba(212, 175, 55, 0.2);
      color: var(--category-color); /* Use CSS variable for category color */
    }

    /* ID text styling - uses CSS variable for color */
    .user-id {
      font-family: monospace;
      font-weight: 600;
      color: var(--id-color); /* Use CSS variable for ID color */
    }

    .table-actions {
      display: flex;
      gap: 6px;
    }

    .table-actions button {
      padding: 6px 10px;
      font-size: 12px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      transition: all 0.2s ease;
    }

    .table-actions button:hover {
      transform: translateY(-1px);
      box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }

    .table-actions .view-btn {
      background: #3b82f6;
      color: white;
    }

    .table-actions .edit-btn {
      background: #10b981;
      color: white;
    }

    .table-actions .status-btn {
      background: #f59e0b;
      color: white;
    }

    .table-actions .delete-btn {
      background: var(--danger);
      color: white;
    }

    /* Pagination */
    .pagination {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-top: 20px;
      padding: 15px 0;
    }

    .pagination-info {
      font-size: 14px;
      color: var(--muted);
    }

    .pagination-controls {
      display: flex;
      gap: 8px;
    }

    .pagination-btn {
      background: var(--glass);
      color: var(--text-primary);
      border: 1px solid rgba(255,255,255,0.1);
      padding: 8px 12px;
      border-radius: 6px;
      cursor: pointer;
      font-size: 14px;
      transition: all 0.2s ease;
    }

    .pagination-btn:hover:not(:disabled) {
      background: var(--accent);
      color: white;
    }

    .pagination-btn.active {
      background: var(--accent);
      color: white;
    }

    .pagination-btn:disabled {
      opacity: 0.5;
      cursor: not-allowed;
    }

    /* Modal styles */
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
      margin-bottom: 20px;
      padding-bottom: 15px;
      border-bottom: 1px solid rgba(255,255,255,0.1);
    }

    .modal-close {
      background: none;
      border: none;
      color: var(--muted);
      font-size: 20px;
      cursor: pointer;
      padding: 5px;
    }

    .modal-close:hover {
      color: var(--text-primary);
    }

    .modal-actions {
      display: flex;
      gap: 10px;
      margin-top: 20px;
      justify-content: flex-end;
    }

    button {
      background: var(--accent);
      color: white;
      border: none;
      padding: 10px 16px;
      border-radius: 8px;
      cursor: pointer;
      font-weight: 500;
      transition: all 0.2s ease;
    }

    button:hover {
      transform: translateY(-1px);
      box-shadow: 0 4px 12px rgba(0,0,0,0.15);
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
      border: none;
    }

    .theme-toggle:hover {
      transform: translateY(-2px);
    }

    /* Stats grid */
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 15px;
      margin-bottom: 25px;
    }

    .stat-card {
      background: var(--glass);
      padding: 20px;
      border-radius: 10px;
      text-align: center;
      border: 1px solid rgba(255,255,255,0.05);
    }

    .stat-value {
      font-size: 28px;
      font-weight: bold;
      color: var(--accent-2);
      margin-bottom: 5px;
    }

    .stat-label {
      color: var(--muted);
      font-size: 13px;
    }

    /* Responsive design */
    @media (max-width: 768px) {
      .container {
        padding: 12px;
      }

      .controls-container {
        flex-direction: column;
        align-items: stretch;
      }

      .search-container {
        min-width: 100%;
      }

      .filter-controls {
        justify-content: space-between;
        width: 100%;
      }

      .filter-group {
        flex: 1;
      }

      .filter-group select {
        min-width: 120px;
      }

      .users-table {
        font-size: 12px;
      }

      .users-table th,
      .users-table td {
        padding: 10px 8px;
      }

      .table-actions {
        flex-direction: column;
        gap: 4px;
      }

      .pagination {
        flex-direction: column;
        gap: 15px;
        text-align: center;
      }

      .stats-grid {
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
      }
    }

    @media (max-width: 480px) {
      .filter-controls {
        flex-direction: column;
        gap: 10px;
      }

      .filter-group {
        width: 100%;
      }

      .filter-group select {
        min-width: 100%;
      }

      .users-table {
        font-size: 11px;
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
        <h1>LIBRARY360 | All Users</h1>
        <div class="muted">Complete user management system - View, manage, and monitor all library users</div>
      </div>
    </header>

    <!-- Statistics Cards -->
    <div class="stats-grid" id="stats-grid">
      <div class="stat-card">
        <div class="stat-value" id="total-users">0</div>
        <div class="stat-label">Total Users</div>
      </div>
      <div class="stat-card">
        <div class="stat-value" id="online-users">0</div>
        <div class="stat-label">Online Now</div>
      </div>
      <div class="stat-card">
        <div class="stat-value" id="students-count">0</div>
        <div class="stat-label">Students</div>
      </div>
      <div class="stat-card">
        <div class="stat-value" id="new-this-month">0</div>
        <div class="stat-label">New This Month</div>
      </div>
    </div>

    <!-- All Users Section -->
    <section class="card">
      <h2 style="margin-top: 0; margin-bottom: 20px;">User Management</h2>

      <div class="controls-container">
        <div class="search-container">
          <div class="search-bar">
            <i class="fas fa-search search-icon"></i>
            <input type="text" id="all-users-search" placeholder="Search by name, ID, email, or category...">
          </div>
        </div>

        <div class="filter-controls">
          <div class="filter-group">
            <label for="users-sort-by">Sort by:</label>
            <select id="users-sort-by">
              <option value="name-asc">Name (A-Z)</option>
              <option value="name-desc">Name (Z-A)</option>
              <option value="id-asc">ID (Ascending)</option>
              <option value="id-desc">ID (Descending)</option>
              <option value="date-newest">Newest First</option>
              <option value="date-oldest">Oldest First</option>
              <option value="status">Status</option>
              <option value="category">Category</option>
            </select>
          </div>

          <div class="filter-group">
            <label for="users-filter">Filter by:</label>
            <select id="users-filter">
              <option value="all">All Users</option>
              <option value="online">Online</option>
              <option value="offline">Offline</option>
              <option value="suspended">Suspended</option>
              <option value="students">Students</option>
              <option value="faculty">Faculty</option>
              <option value="staff">Staff</option>
            </select>
          </div>
        </div>
      </div>

      <div class="table-container">
        <table class="users-table">
          <thead>
            <tr>
              <th>User Profile</th>
              <th>ID</th>
              <th>Category</th>
              <th>Year Level</th>
              <th>Course</th>
              <th>Status</th>
              <th>Registered</th>
            </tr>
          </thead>
          <tbody id="users-table-body">
            <!-- Users will be dynamically inserted here -->
          </tbody>
        </table>
      </div>

      <div class="pagination">
        <div class="pagination-info" id="pagination-info">Showing 0 of 0 users</div>
        <div class="pagination-controls" id="pagination-controls">
          <!-- Pagination buttons will be dynamically inserted here -->
        </div>
      </div>
    </section>
  </div>

  <!-- User Details Modal -->
  <div class="modal" id="user-details-modal">
    <div class="modal-content">
      <div class="modal-header">
        <h3 style="margin: 0;">User Details</h3>
        <button type="button" class="modal-close" onclick="closeUserDetailsModal()">&times;</button>
      </div>
      <div id="user-details-content">
        <!-- User details will be dynamically inserted here -->
      </div>
    </div>
  </div>

  <button class="theme-toggle" id="themeToggle" title="Toggle light/dark" aria-label="Toggle theme">
    <i class="fas fa-moon"></i>
  </button>

  <script>
    // CSRF Token
    const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    // Pagination variables
    let currentPage = 1;
    const usersPerPage = 10;
    let totalUsers = 0;
    let totalPages = 1;

    document.addEventListener('DOMContentLoaded', () => {
      init();
    });

    // Initialize the application
    function init() {
      loadUsersTable();
      loadUserStats();

      // Event listeners for search, sort, and filter
      document.getElementById('all-users-search').addEventListener('input', debounce(() => {
        currentPage = 1;
        loadUsersTable();
      }, 500));

      document.getElementById('users-sort-by').addEventListener('change', () => {
        currentPage = 1;
        loadUsersTable();
      });

      document.getElementById('users-filter').addEventListener('change', () => {
        currentPage = 1;
        loadUsersTable();
      });

      // Theme toggle functionality
      document.getElementById('themeToggle').addEventListener('click', () => {
        const isNowDay = document.documentElement.classList.toggle('day-mode');
        localStorage.setItem('koha_theme', isNowDay ? 'light' : 'dark');
        setThemeIcon();
        // Refresh table to apply new color scheme
        loadUsersTable();
      });

      // Initialize theme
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

    // Load users table from API
    async function loadUsersTable() {
      const searchTerm = document.getElementById('all-users-search').value;
      const sortBy = document.getElementById('users-sort-by').value;
      const filterBy = document.getElementById('users-filter').value;

      showLoadingState();

      try {
        // Build query parameters
        const params = new URLSearchParams({
          page: currentPage,
          per_page: usersPerPage,
          sort_by: sortBy,
          search: searchTerm
        });

        if (filterBy !== 'all') {
          if (['online', 'offline', 'suspended'].includes(filterBy)) {
            params.append('status', filterBy);
          } else {
            params.append('category', filterBy);
          }
        }

        const response = await fetch(`/users/all?${params}`, {
          method: 'GET',
          headers: {
            'X-CSRF-TOKEN': CSRF_TOKEN,
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
          }
        });

        const data = await response.json();

        if (data.success) {
          renderUsersTable(data.users);
          updatePagination(data.pagination);
        } else {
          showError('Failed to load users: ' + data.message);
        }

      } catch (error) {
        console.error('Error loading users:', error);
        showError('Network error. Please check your connection.');
      }
    }

    // Render users table
    function renderUsersTable(users) {
      const tableBody = document.getElementById('users-table-body');
      tableBody.innerHTML = '';

      if (users.length === 0) {
        tableBody.innerHTML = `
          <tr>
            <td colspan="8" style="text-align: center; padding: 40px;">
              <div style="color: var(--muted); font-size: 16px;">
                <i class="fas fa-users" style="font-size: 48px; margin-bottom: 16px; opacity: 0.5;"></i>
                <div>No users found</div>
                <div class="muted" style="margin-top: 8px;">Try adjusting your search or filters</div>
              </div>
            </td>
          </tr>
        `;
      } else {
        users.forEach(user => {
          const row = document.createElement('tr');

          // Format dates
          const createdDate = new Date(user.created_at);
          const formattedCreated = formatDate(createdDate);

          // Get category display name
          const categoryDisplay = getCategoryDisplayName(user.category);

          row.innerHTML = `
            <td>
              <div class="user-name">
                <!-- Always show default avatar since users have no profile pictures -->
                <div style="width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,var(--accent),var(--accent-2));display:flex;align-items:center;justify-content:center;margin-right:10px;">
                  <i class="fas fa-user" style="color:white;font-size:14px;"></i>
                </div>
                <div>
                  <div><strong>${user.firstname} ${user.surname}</strong></div>
                  <div class="muted">${user.email}</div>
                  ${user.phone ? `<div class="muted" style="font-size: 11px;">${user.phone}</div>` : ''}
                </div>
              </div>
            </td>
            <td>
              <div class="user-id">${user.patron_id}</div>
            </td>
            <td><span class="category-badge">${categoryDisplay}</span></td>
            <td>${user.year_level || 'N/A'}</td>
            <td>${user.course || 'N/A'}</td>
            <td>
              <span class="status-badge status-${user.status}">
                ${user.status.charAt(0).toUpperCase() + user.status.slice(1)}
              </span>
            </td>
            <td>
              <div>${formattedCreated}</div>
              <small class="muted" style="font-size: 11px;">
                <i class="fas fa-clock"></i> ${formatTime(createdDate)}
              </small>
            </td>
            <td>
            </td>
          `;

          tableBody.appendChild(row);
        });
      }
    }

    // Load user statistics
    async function loadUserStats() {
      try {
        const response = await fetch('/users/stats', {
          method: 'GET',
          headers: {
            'X-CSRF-TOKEN': CSRF_TOKEN,
            'Accept': 'application/json'
          }
        });

        const data = await response.json();

        if (data.success) {
          document.getElementById('total-users').textContent = data.stats.total_users;
          document.getElementById('online-users').textContent = data.stats.online_users;
          document.getElementById('students-count').textContent = data.stats.students_count;
          document.getElementById('new-this-month').textContent = data.stats.new_this_month;
        }

      } catch (error) {
        console.error('Error loading user stats:', error);
      }
    }

    // View user details modal
    async function viewUserDetails(userId) {
      try {
        const response = await fetch(`/users/${userId}/details`, {
          method: 'GET',
          headers: {
            'X-CSRF-TOKEN': CSRF_TOKEN,
            'Accept': 'application/json'
          }
        });

        const data = await response.json();

        if (data.success) {
          showUserDetailsModal(data.user);
        } else {
          alert('Error: ' + data.message);
        }

      } catch (error) {
        console.error('Error fetching user details:', error);
        alert('Network error loading user details');
      }
    }

    // Show user details modal
    function showUserDetailsModal(user) {
      const modal = document.getElementById('user-details-modal');
      const content = document.getElementById('user-details-content');

      const createdDate = new Date(user.created_at);
      const lastActiveDate = new Date(user.last_active);

      content.innerHTML = `
        <div style="display: flex; gap: 20px; margin-bottom: 25px; align-items: center;">
          <div>
            <!-- Always show default avatar since users have no profile pictures -->
            <div style="width:100px;height:100px;border-radius:50%;background:linear-gradient(135deg,var(--accent),var(--accent-2));display:flex;align-items:center;justify-content:center;border: 3px solid var(--accent);">
              <i class="fas fa-user" style="color:white;font-size:36px;"></i>
            </div>
          </div>
          <div style="flex: 1;">
            <h2 style="margin: 0 0 8px 0; color: var(--text-primary);">${user.firstname} ${user.surname}</h2>
            <div style="display: flex; gap: 10px; align-items: center; margin-bottom: 12px;">
              <span class="category-badge" style="font-size: 14px;">${getCategoryDisplayName(user.category)}</span>
              <span class="status-badge status-${user.status}" style="font-size: 14px;">
                ${user.status.charAt(0).toUpperCase() + user.status.slice(1)}
              </span>
            </div>
            <div class="user-id" style="font-size: 16px; font-weight: 600;">${user.patron_id}</div>
          </div>
        </div>

        <div class="grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
          <div>
            <label style="display: block; color: var(--muted); font-size: 13px; margin-bottom: 5px;">Email Address</label>
            <div style="padding: 12px; background: var(--glass); border-radius: 8px; border: 1px solid rgba(255,255,255,0.05);">
              <i class="fas fa-envelope" style="margin-right: 8px; color: var(--accent-2);"></i>
              ${user.email}
            </div>
          </div>
          <div>
            <label style="display: block; color: var(--muted); font-size: 13px; margin-bottom: 5px;">Phone Number</label>
            <div style="padding: 12px; background: var(--glass); border-radius: 8px; border: 1px solid rgba(255,255,255,0.05);">
              <i class="fas fa-phone" style="margin-right: 8px; color: var(--accent-2);"></i>
              ${user.phone || 'Not provided'}
            </div>
          </div>
          <div>
            <label style="display: block; color: var(--muted); font-size: 13px; margin-bottom: 5px;">Year Level</label>
            <div style="padding: 12px; background: var(--glass); border-radius: 8px; border: 1px solid rgba(255,255,255,0.05);">
              <i class="fas fa-graduation-cap" style="margin-right: 8px; color: var(--accent-2);"></i>
              ${user.year_level || 'N/A'}
            </div>
          </div>
          <div>
            <label style="display: block; color: var(--muted); font-size: 13px; margin-bottom: 5px;">Course/Program</label>
            <div style="padding: 12px; background: var(--glass); border-radius: 8px; border: 1px solid rgba(255,255,255,0.05);">
              <i class="fas fa-book" style="margin-right: 8px; color: var(--accent-2);"></i>
              ${user.course || 'N/A'}
            </div>
          </div>
        </div>

        ${user.notes ? `
          <div style="margin-bottom: 20px;">
            <label style="display: block; color: var(--muted); font-size: 13px; margin-bottom: 5px;">Additional Notes</label>
            <div style="padding: 12px; background: var(--glass); border-radius: 8px; border: 1px solid rgba(255,255,255,0.05); min-height: 80px; line-height: 1.5;">
              <i class="fas fa-sticky-note" style="margin-right: 8px; color: var(--accent-2);"></i>
              ${user.notes}
            </div>
          </div>
        ` : ''}

        <div class="grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
          <div>
            <label style="display: block; color: var(--muted); font-size: 13px; margin-bottom: 5px;">Account Created</label>
            <div style="padding: 12px; background: var(--glass); border-radius: 8px; border: 1px solid rgba(255,255,255,0.05);">
              <i class="fas fa-calendar-plus" style="margin-right: 8px; color: var(--accent-2);"></i>
              ${createdDate.toLocaleDateString()} at ${createdDate.toLocaleTimeString()}
            </div>
          </div>
          <div>
            <label style="display: block; color: var(--muted); font-size: 13px; margin-bottom: 5px;">Last Active</label>
            <div style="padding: 12px; background: var(--glass); border-radius: 8px; border: 1px solid rgba(255,255,255,0.05);">
              <i class="fas fa-clock" style="margin-right: 8px; color: var(--accent-2);"></i>
              ${lastActiveDate.toLocaleDateString()} at ${lastActiveDate.toLocaleTimeString()}
            </div>
          </div>
        </div>

        <div class="modal-actions">
          <button type="button" onclick="editUser('${user.patron_id}')" style="background: #10b981;">
            <i class="fas fa-edit"></i> Edit User
          </button>
          <button type="button" onclick="changeUserStatus('${user.patron_id}', '${user.status}')" style="background: #f59e0b;">
            <i class="fas fa-sync-alt"></i> Change Status
          </button>
          <button type="button" onclick="closeUserDetailsModal()" style="background: var(--muted);">
            <i class="fas fa-times"></i> Close
          </button>
        </div>
      `;

      modal.style.display = 'flex';
    }

    // Close user details modal
    function closeUserDetailsModal() {
      document.getElementById('user-details-modal').style.display = 'none';
    }

    // Edit user
    function editUser(userId) {
      closeUserDetailsModal();
      alert(`Edit functionality for user ${userId} would open here.\n\nIn a full implementation, this would open the edit form.`);
      // In actual implementation, this would redirect to edit form or open edit modal
    }

    // Change user status
    async function changeUserStatus(userId, currentStatus) {
      const statusOptions = ['online', 'offline', 'suspended'];
      const newStatus = prompt(
        `Change status for user ${userId}:\nCurrent status: ${currentStatus}\n\nEnter new status (online/offline/suspended):`,
        currentStatus
      );

      if (newStatus && statusOptions.includes(newStatus.toLowerCase())) {
        try {
          const response = await fetch(`/users/${userId}/status`, {
            method: 'PUT',
            headers: {
              'X-CSRF-TOKEN': CSRF_TOKEN,
              'Content-Type': 'application/json',
              'Accept': 'application/json'
            },
            body: JSON.stringify({
              status: newStatus.toLowerCase()
            })
          });

          const data = await response.json();

          if (data.success) {
            alert('User status updated successfully');
            loadUsersTable();
            loadUserStats();
          } else {
            alert('Error: ' + data.message);
          }

        } catch (error) {
          console.error('Error updating user status:', error);
          alert('Network error updating user status');
        }
      } else if (newStatus) {
        alert('Invalid status. Please enter: online, offline, or suspended');
      }
    }

    // Delete user
    async function deleteUser(userId) {
      const confirmDelete = confirm(`Are you sure you want to delete user ${userId}? This action cannot be undone.`);

      if (confirmDelete) {
        const userName = prompt('Please type the user ID to confirm deletion:');

        if (userName === userId) {
          try {
            const response = await fetch(`/users/${userId}`, {
              method: 'DELETE',
              headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN,
                'Accept': 'application/json'
              }
            });

            const data = await response.json();

            if (data.success) {
              alert('User deleted successfully');
              loadUsersTable();
              loadUserStats();
            } else {
              alert('Error: ' + data.message);
            }

          } catch (error) {
            console.error('Error deleting user:', error);
            alert('Network error deleting user');
          }
        } else if (userName !== null) {
          alert('User ID does not match. Deletion cancelled.');
        }
      }
    }

    // Format date for display
    function formatDate(date) {
      const now = new Date();
      const diffTime = Math.abs(now - date);
      const diffDays = Math.floor(diffTime / (1000 * 60 * 60 * 24));

      if (diffDays === 0) {
        return 'Today';
      } else if (diffDays === 1) {
        return 'Yesterday';
      } else if (diffDays < 7) {
        return `${diffDays} days ago`;
      } else {
        return date.toLocaleDateString();
      }
    }

    // Format time for display
    function formatTime(date) {
      return date.toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
    }

    // Get category display name
    function getCategoryDisplayName(categoryId) {
      const categoryMap = {
        'super_admin': 'Super Admin',
        'students': 'Student',
        'faculty': 'Faculty',
        'librarian': 'Librarian',
        'head_librarian': 'Head Librarian',
        'assistant_librarian': 'Assistant Librarian'
      };

      return categoryMap[categoryId] || categoryId;
    }

    // Update pagination
    function updatePagination(pagination) {
      totalUsers = pagination.total;
      totalPages = pagination.last_page;
      currentPage = pagination.current_page;

      document.getElementById('pagination-info').textContent =
        `Showing ${pagination.from} to ${pagination.to} of ${pagination.total} users`;

      renderPaginationControls();
    }

    // Render pagination controls
    function renderPaginationControls() {
      const paginationControls = document.getElementById('pagination-controls');
      paginationControls.innerHTML = '';

      // Previous button
      const prevButton = document.createElement('button');
      prevButton.className = 'pagination-btn';
      prevButton.innerHTML = '<i class="fas fa-chevron-left"></i>';
      prevButton.disabled = currentPage === 1;
      prevButton.addEventListener('click', () => {
        if (currentPage > 1) {
          currentPage--;
          loadUsersTable();
        }
      });
      paginationControls.appendChild(prevButton);

      // Page buttons
      const maxVisiblePages = 5;
      let startPage = Math.max(1, currentPage - Math.floor(maxVisiblePages / 2));
      let endPage = Math.min(totalPages, startPage + maxVisiblePages - 1);

      // Adjust if we're at the end
      if (endPage - startPage + 1 < maxVisiblePages) {
        startPage = Math.max(1, endPage - maxVisiblePages + 1);
      }

      for (let i = startPage; i <= endPage; i++) {
        const pageButton = document.createElement('button');
        pageButton.className = `pagination-btn ${i === currentPage ? 'active' : ''}`;
        pageButton.textContent = i;
        pageButton.addEventListener('click', () => {
          currentPage = i;
          loadUsersTable();
        });
        paginationControls.appendChild(pageButton);
      }

      // Next button
      const nextButton = document.createElement('button');
      nextButton.className = 'pagination-btn';
      nextButton.innerHTML = '<i class="fas fa-chevron-right"></i>';
      nextButton.disabled = currentPage === totalPages;
      nextButton.addEventListener('click', () => {
        if (currentPage < totalPages) {
          currentPage++;
          loadUsersTable();
        }
      });
      paginationControls.appendChild(nextButton);
    }

    // Show loading state
    function showLoadingState() {
      const tableBody = document.getElementById('users-table-body');
      tableBody.innerHTML = `
        <tr>
          <td colspan="8" style="text-align: center; padding: 40px;">
            <div style="color: var(--muted);">
              <i class="fas fa-spinner fa-spin" style="font-size: 24px; margin-bottom: 16px;"></i>
              <div>Loading users...</div>
            </div>
          </td>
        </tr>
      `;
    }

    // Show error message
    function showError(message) {
      const tableBody = document.getElementById('users-table-body');
      tableBody.innerHTML = `
        <tr>
          <td colspan="8" style="text-align: center; padding: 40px;">
            <div style="color: var(--danger);">
              <i class="fas fa-exclamation-triangle" style="font-size: 24px; margin-bottom: 16px;"></i>
              <div>${message}</div>
              <button onclick="loadUsersTable()" style="margin-top: 12px; background: var(--accent); color: white; border: none; padding: 8px 16px; border-radius: 6px; cursor: pointer;">
                <i class="fas fa-redo"></i> Try Again
              </button>
            </div>
          </td>
        </tr>
      `;
    }

    // Debounce function for search
    function debounce(func, wait) {
      let timeout;
      return function executedFunction(...args) {
        const later = () => {
          clearTimeout(timeout);
          func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
      };
    }

    // Set theme icon
    function setThemeIcon() {
      const themeToggle = document.getElementById('themeToggle');
      const isDay = document.documentElement.classList.contains('day-mode');
      themeToggle.innerHTML = isDay ? '<i class="fas fa-sun" style="color:var(--accent-2)"></i>' : '<i class="fas fa-moon" style="color:var(--accent-2)"></i>';
    }
  </script>
</body>
</html>
