<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Koha — Item Management</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="{{ asset('css/Additem.css') }}">
  <style>
  </style>
</head>
<body>
  <div class="feu-badge">FEU Inspired</div>
  <div class="container">
    <header>
      <div style="display:flex;flex-direction:column">
        <h1>Items for The Alchemist by Coelho, Paulo (Record #8)</h1>
        <div class="breadcrumb">Cataloging → Add Item</div>
      </div>
    </header>

    <div class="card">
      <h2 style="margin:0 0 16px 0;font-size:18px">Add New Item</h2>

      <form id="itemForm">
        <div class="form-grid">
          <div class="form-group required">
            <label for="barcode">Barcode</label>
            <input type="text" id="barcode" placeholder="Enter barcode" required>
          </div>

          <div class="form-group required">
            <label for="home-library">Home Library</label>
            <select id="home-library" required>
              <option value="">Select home library</option>
              <option value="nla" selected>NLA Gramitsuchi</option>
              <option value="main">Main Library</option>
              <option value="branch">Branch Library</option>
            </select>
          </div>

          <div class="form-group required">
            <label for="current-library">Current Library</label>
            <select id="current-library" required>
              <option value="">Select current library</option>
              <option value="nla" selected>NLA Gramitsuchi</option>
              <option value="main">Main Library</option>
              <option value="branch">Branch Library</option>
            </select>
          </div>

          <div class="form-group required">
            <label for="shelving-location">Shelving Location</label>
            <select id="shelving-location" required>
              <option value="">Select shelving location</option>
              <option value="books" selected>Books</option>
              <option value="reference">Reference</option>
              <option value="periodicals">Periodicals</option>
            </select>
          </div>

          <div class="form-group required">
            <label for="date-acquired">Date Acquired</label>
            <input type="date" id="date-acquired" required>
          </div>

          <div class="form-group">
            <label for="source">Source of Acquisition</label>
            <input type="text" id="source" placeholder="Enter source">
          </div>

          <div class="form-group">
            <label for="cost">Cost Price</label>
            <input type="number" id="cost" step="0.01" placeholder="0.00">
          </div>

          <div class="form-group">
            <label for="call-number">Call Number</label>
            <input type="text" id="call-number" placeholder="Enter call number">
          </div>

          <div class="form-group">
            <label for="accession-number">Accession Number</label>
            <input type="text" id="accession-number" placeholder="Enter accession number">
          </div>

          <div class="form-group required">
            <label for="item-type">Item Type</label>
            <select id="item-type" required>
              <option value="">Select item type</option>
              <option value="books" selected>Books</option>
              <option value="audiobooks">Audiobooks</option>
              <option value="ebooks">eBooks</option>
            </select>
          </div>

          <!-- Notification moved below the item type field -->
          <div class="koha-notification" id="notification">
            <i class="fas fa-check-circle"></i> <span id="notification-text">Item added successfully.</span>
          </div>
        </div>

        <div class="form-actions">
          <button type="submit" class="primary"><i class="fas fa-plus"></i> Add Item</button>
          <button type="button" id="duplicate-btn" class="ghost"><i class="fas fa-copy"></i> Add and Duplicate</button>
          <button type="button" id="multiple-btn" class="ghost"><i class="fas fa-clone"></i> Add Multiple Copies</button>
          <button type="button" id="template-btn" class="ghost"><i class="fas fa-save"></i> Save as Template</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Modal for multiple copies -->
  <div class="modal" id="multiple-modal">
    <div class="modal-content">
      <div class="modal-header">
        <h3>Add Multiple Copies</h3>
        <button class="modal-close" id="modal-close">&times;</button>
      </div>
      <div class="form-group">
        <label for="copy-count">Number of copies to add:</label>
        <input type="number" id="copy-count" min="2" max="100" value="2">
      </div>
      <div class="form-group">
        <label for="barcode-prefix">Barcode prefix (optional):</label>
        <input type="text" id="barcode-prefix" placeholder="e.g., NLA">
      </div>
      <button type="button" id="confirm-multiple" class="primary" style="margin-top: 15px;">Add Copies</button>
    </div>
  </div>

  <div class="theme-toggle" id="themeToggle">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
      <path d="M12 18c-3.31 0-6-2.69-6-6s2.69-6 6-6 6 2.69 6 6-2.69 6-6 6zm0-10c-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4-1.79-4-4-4zm0 6c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm-1-9h2v2h-2zm0 14h2v2h-2zm-8-8h2v2H3zm14 0h2v2h-2zm-10.5 5.5l1.41-1.41 1.41 1.41-1.41 1.41zm-3-11.09l1.41 1.41-1.41 1.41-1.41-1.41zm0 14.09l1.41-1.41 1.41 1.41-1.41 1.41zm11.09-13.59l1.41 1.41-1.41 1.41-1.41-1.41z"/>
    </svg>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // DOM elements
      const form = document.getElementById('itemForm');
      const notification = document.getElementById('notification');
      const notificationText = document.getElementById('notification-text');
      const duplicateBtn = document.getElementById('duplicate-btn');
      const multipleBtn = document.getElementById('multiple-btn');
      const templateBtn = document.getElementById('template-btn');
      const multipleModal = document.getElementById('multiple-modal');
      const modalClose = document.getElementById('modal-close');
      const confirmMultiple = document.getElementById('confirm-multiple');

      // Set today's date as default for date acquired
      const today = new Date();
      const yyyy = today.getFullYear();
      const mm = String(today.getMonth() + 1).padStart(2, '0');
      const dd = String(today.getDate()).padStart(2, '0');
      document.getElementById('date-acquired').value = `${yyyy}-${mm}-${dd}`;

      // Generate a random barcode
      document.getElementById('barcode').value = 'NLA' + Math.floor(1000000 + Math.random() * 9000000);

      // Show notification function
      function showNotification(message, isError = false) {
        notificationText.textContent = message;
        notification.className = isError ? 'koha-notification error' : 'koha-notification';
        notification.style.display = 'block';

        // Hide notification after 5 seconds
        setTimeout(() => {
          notification.style.display = 'none';
        }, 5000);
      }

      // Form validation
      function validateForm() {
        const barcode = document.getElementById('barcode').value;
        const homeLibrary = document.getElementById('home-library').value;
        const currentLibrary = document.getElementById('current-library').value;
        const shelvingLocation = document.getElementById('shelving-location').value;
        const dateAcquired = document.getElementById('date-acquired').value;
        const itemType = document.getElementById('item-type').value;

        if (!barcode) {
          showNotification('Barcode is required', true);
          return false;
        }

        if (!homeLibrary) {
          showNotification('Home library is required', true);
          return false;
        }

        if (!currentLibrary) {
          showNotification('Current library is required', true);
          return false;
        }

        if (!shelvingLocation) {
          showNotification('Shelving location is required', true);
          return false;
        }

        if (!dateAcquired) {
          showNotification('Date acquired is required', true);
          return false;
        }

        if (!itemType) {
          showNotification('Item type is required', true);
          return false;
        }

        return true;
      }

      // Add item function
      function addItem(resetForm = true) {
        if (!validateForm()) return false;

        // In a real application, you would submit to a server here
        // For demonstration, we'll just show a success message

        showNotification('Item added successfully.');

        if (resetForm) {
          // Reset form after a short delay
          setTimeout(() => {
            document.getElementById('barcode').value = 'NLA' + Math.floor(1000000 + Math.random() * 9000000);
            document.getElementById('source').value = '';
            document.getElementById('cost').value = '';
            document.getElementById('call-number').value = '';
            document.getElementById('accession-number').value = '';
          }, 1000);
        }

        return true;
      }

      // Form submission
      form.addEventListener('submit', function(e) {
        e.preventDefault();
        addItem();
      });

      // Add and Duplicate button
      duplicateBtn.addEventListener('click', function() {
        if (addItem(false)) {
          // Keep all values but generate a new barcode
          document.getElementById('barcode').value = 'NLA' + Math.floor(1000000 + Math.random() * 9000000);
        }
      });

      // Add Multiple Copies button
      multipleBtn.addEventListener('click', function() {
        multipleModal.style.display = 'flex';
      });

      // Modal close button
      modalClose.addEventListener('click', function() {
        multipleModal.style.display = 'none';
      });

      // Confirm multiple copies
      confirmMultiple.addEventListener('click', function() {
        const count = parseInt(document.getElementById('copy-count').value) || 2;
        const prefix = document.getElementById('barcode-prefix').value || 'NLA';

        if (count < 2 || count > 100) {
          showNotification('Please enter a number between 2 and 100', true);
          return;
        }

        // Validate form before creating multiple copies
        if (!validateForm()) {
          multipleModal.style.display = 'none';
          return;
        }

        // Create multiple items
        for (let i = 0; i < count; i++) {
          // In a real application, you would submit to a server here
          // For demonstration, we'll just show a success message
        }

        showNotification(`${count} item copies added successfully.`);
        multipleModal.style.display = 'none';

        // Reset form
        document.getElementById('barcode').value = prefix + Math.floor(1000000 + Math.random() * 9000000);
        document.getElementById('source').value = '';
        document.getElementById('cost').value = '';
        document.getElementById('call-number').value = '';
        document.getElementById('accession-number').value = '';
      });

      // Save as Template button
      templateBtn.addEventListener('click', function() {
        if (!validateForm()) return;

        // In a real application, you would save the form values as a template
        showNotification('Item template saved successfully.');
      });

      // Theme toggle functionality
      const themeToggle = document.getElementById('themeToggle');
      const body = document.body;

      // Check for saved theme preference or respect OS preference
      const savedTheme = localStorage.getItem('theme');
      const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

      if (savedTheme === 'dark' || (!savedTheme && prefersDark)) {
        document.documentElement.classList.remove('day-mode');
        themeToggle.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M9.37 5.51A7.35 7.35 0 0 0 9.1 7.5c0 4.08 3.32 7.4 7.4 7.4.68 0 1.35-.09 1.99-.27A7.014 7.014 0 0 1 12 19c-3.86 0-7-3.14-7-7 0-2.93 1.81-5.45 4.37-6.49z"/></svg>';
      } else {
        document.documentElement.classList.add('day-mode');
        themeToggle.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M12 18c-3.31 0-6-2.69-6-6s2.69-6 6-6 6 2.69 6 6-2.69 6-6 6zm0-10c-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4-1.79-4-4-4zm0 6c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm-1-9h2v2h-2zm0 14h2v2h-2zm-8-8h2v2H3zm14 0h2v2h-2zm-10.5 5.5l1.41-1.41 1.41 1.41-1.41 1.41zm-3-11.09l1.41 1.41-1.41 1.41-1.41-1.41zm0 14.09l1.41-1.41 1.41 1.41-1.41 1.41zm11.09-13.59l1.41 1.41-1.41 1.41-1.41-1.41z"/></svg>';
      }

      themeToggle.addEventListener('click', () => {
        document.documentElement.classList.toggle('day-mode');

        // Update the toggle button icon
        const isDayMode = document.documentElement.classList.contains('day-mode');
        themeToggle.innerHTML = isDayMode ?
          '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M9.37 5.51A7.35 7.35 0 0 0 9.1 7.5c0 4.08 3.32 7.4 7.4 7.4.68 0 1.35-.09 1.99-.27A7.014 7.014 0 0 1 12 19c-3.86 0-7-3.14-7-7 0-2.93 1.81-5.45 4.37-6.49z"/></svg>' :
          '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M12 18c-3.31 0-6-2.69-6-6s2.69-6 6-6 6 2.69 6 6-2.69 6-6 6zm0-10c-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4-1.79-4-4-4zm0 6c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm-1-9h2v2h-2zm0 14h2v2h-2zm-8-8h2v2H3zm14 0h2v2h-2zm-10.5 5.5l1.41-1.41 1.41 1.41-1.41 1.41zm-3-11.09l1.41 1.41-1.41 1.41-1.41-1.41zm0 14.09l1.41-1.41 1.41 1.41-1.41 1.41zm11.09-13.59l1.41 1.41-1.41 1.41-1.41-1.41z"/></svg>';

        // Save theme preference
        localStorage.setItem('theme', isDayMode ? 'light' : 'dark');
      });

      // Close modal when clicking outside
      window.addEventListener('click', function(e) {
        if (e.target === multipleModal) {
          multipleModal.style.display = 'none';
        }
      });
    });
  </script>
</body>
</html>
