<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FEU Library - Super Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>
    <style>
    :root {
      --feu-green: #008C45;
      --feu-green-light: #e8f5f0;
      --text-dark: #1a1a1a;
      --text-light: #666;
      --text-lighter: #888;
      --border-color: #e0e0e0;
      --card-bg: #ffffff;
      --bg-color: #f8f9fa;
      --sidebar-width: 260px;
      --sidebar-collapsed-width: 70px;
    }

    /* Dark theme variables */
    [data-theme="dark"] {
      --feu-green: #4CAF50;
      --feu-green-light: #2d4a2d;
      --text-dark: #e0e0e0;
      --text-light: #a0a0a0;
      --text-lighter: #888;
      --border-color: #444;
      --card-bg: #2a2a2a;
      --bg-color: #1e1e1e;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Inter', sans-serif;
      transition: background-color 0.3s, color 0.3s, border-color 0.3s;
    }

    body {
      background-color: var(--bg-color);
      color: var(--text-dark);
      line-height: 1.6;
      overflow-x: hidden;
    }

    .container {
      display: flex;
      min-height: 100vh;
    }

    /* Enhanced Card Styles */
    .card {
      background: var(--card-bg);
      border-radius: 12px;
      padding: 1.5rem;
      border: 1px solid var(--border-color);
      transition: all 0.25s ease;
      box-shadow:
        0 10px 25px rgba(0, 0, 0, 0.20),
        0 6px 12px rgba(0, 0, 0, 0.12),
        0 2px 6px rgba(0, 0, 0, 0.08);
    }

    .card:hover {
      border-color: var(--feu-green);
      box-shadow:
        0 14px 32px rgba(0, 0, 0, 0.28),
        0 8px 16px rgba(0, 0, 0, 0.18),
        0 4px 10px rgba(0, 0, 0, 0.12);
      transform: translateY(-4px);
    }

    /* Dark mode card adjustments */
    [data-theme="dark"] .card {
      box-shadow:
        0 6px 16px rgba(0, 0, 0, 0.4),
        0 2px 8px rgba(0, 0, 0, 0.25);
    }

    [data-theme="dark"] .card:hover {
      box-shadow:
        0 10px 24px rgba(0, 0, 0, 0.5),
        0 4px 12px rgba(0, 0, 0, 0.35);
    }

    /* Sidebar Styles */
    .sidebar {
      width: var(--sidebar-width);
      background: var(--card-bg);
      border-right: 1px solid var(--border-color);
      padding: 1.5rem 1rem;
      position: fixed;
      height: 100vh;
      overflow-y: auto;
      z-index: 1000;
      transition: transform 0.3s ease, width 0.3s ease;
    }

    .logo {
      padding: 0 1rem 1.5rem;
      margin-bottom: 1rem;
      border-bottom: 1px solid var(--border-color);
      display: flex;
      align-items: center;
    }

    .logo h1 {
      font-weight: 600;
      font-size: 1.4rem;
      color: var(--feu-green);
      margin-left: 10px;
    }

    .nav-menu {
      margin-bottom: 2rem;
    }

    .nav-menu h3 {
      padding: 0.5rem 1rem;
      color: var(--text-lighter);
      font-size: 0.75rem;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      margin-top: 1.5rem;
      font-weight: 500;
    }

    .nav-menu ul {
      list-style: none;
    }

    .nav-menu li {
      margin: 0.25rem 0;
      border-radius: 8px;
      transition: all 0.2s;
    }

    .nav-menu li:hover {
      background: var(--feu-green-light);
    }

    /* Active indicator */
    .nav-menu li.active {
      background: transparent;
    }

    .nav-menu li.active a {
      color: var(--feu-green);
      font-weight: 500;
    }

    .nav-menu li.active i {
      color: var(--feu-green);
    }

    .nav-menu li.active::after {
      content: '';
      position: absolute;
      right: 10px;
      top: 50%;
      transform: translateY(-50%);
      width: 8px;
      height: 8px;
      background-color: var(--feu-green);
      border-radius: 50%;
    }

    .nav-menu a {
      color: var(--text-dark);
      text-decoration: none;
      display: flex;
      align-items: center;
      padding: 0.85rem 1rem;
      font-size: 0.95rem;
      font-weight: 400;
      position: relative;
    }

    .nav-menu i {
      margin-right: 12px;
      width: 20px;
      text-align: center;
      font-size: 1.1rem;
      color: var(--text-light);
    }

    /* Main Content */
    .main-content {
      flex: 1;
      margin-left: var(--sidebar-width);
      padding: 2rem;
      transition: margin-left 0.3s ease;
    }

    .header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 2.5rem;
      flex-wrap: wrap;
      gap: 1rem;
    }

    .header h2 {
      font-weight: 500;
      font-size: 1.5rem;
      color: var(--text-dark);
    }

    .user-info {
      display: flex;
      align-items: center;
      position: relative;
      cursor: pointer;
    }

    .user-info img {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      margin-right: 12px;
      object-fit: cover;
    }

    .user-details h4 {
      font-weight: 500;
      font-size: 0.95rem;
    }

    .user-details p {
      color: var(--text-light);
      font-size: 0.85rem;
    }

    /* User dropdown menu */
    .user-dropdown {
      position: absolute;
      top: 100%;
      right: 0;
      background: var(--card-bg);
      border: 1px solid var(--border-color);
      border-radius: 8px;
      width: 200px;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
      z-index: 1000;
      margin-top: 10px;
      opacity: 0;
      visibility: hidden;
      transform: translateY(-10px);
      transition: all 0.3s ease;
    }

    .user-dropdown.active {
      opacity: 1;
      visibility: visible;
      transform: translateY(0);
    }

    .user-dropdown ul {
      list-style: none;
    }

    .user-dropdown li {
      padding: 0;
    }

    .user-dropdown a {
      display: flex;
      align-items: center;
      padding: 0.75rem 1rem;
      color: var(--text-dark);
      text-decoration: none;
      transition: background-color 0.2s;
      font-size: 0.9rem;
    }

    .user-dropdown a:hover {
      background-color: var(--feu-green-light);
      color: var(--feu-green);
    }

    .user-dropdown i {
      margin-right: 10px;
      width: 18px;
      text-align: center;
    }

    /* Cards Section */
    .section-title {
      margin: 2.5rem 0 1.5rem;
      color: var(--text-dark);
      font-size: 1.2rem;
      font-weight: 500;
      display: flex;
      align-items: center;
    }

    .section-title i {
      margin-right: 10px;
      color: var(--feu-green);
    }

    .cards-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 1.5rem;
      margin-bottom: 2.5rem;
    }

    .card-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 1.25rem;
    }

    .card-title {
      font-size: 1rem;
      color: var(--text-dark);
      font-weight: 500;
    }

    .card-icon {
      width: 40px;
      height: 40px;
      border-radius: 8px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--feu-green);
      background: var(--feu-green-light);
      font-size: 1rem;
    }

    .card-value {
      font-size: 2rem;
      font-weight: 600;
      margin: 0.75rem 0;
      color: var(--text-dark);
    }

    .card-footer {
      margin-top: 1.25rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
      border-top: 1px solid var(--border-color);
      padding-top: 1rem;
    }

    .more-info {
      color: var(--feu-green);
      text-decoration: none;
      font-size: 0.9rem;
      display: flex;
      align-items: center;
      font-weight: 500;
    }

    .more-info i {
      margin-left: 6px;
      transition: transform 0.2s;
      font-size: 0.8rem;
    }

    .more-info:hover i {
      transform: translateX(3px);
    }

    /* Circular Cards Section */
    .circular-cards-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
      gap: 2.5rem;
      margin-bottom: 2.5rem;
      justify-items: center;
    }

    .circular-card {
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
      cursor: pointer;
      transition: transform 0.3s ease;
      width: 160px;
    }

    .circular-card:hover {
      transform: translateY(-5px);
    }

    /* --- Circles --- */
    .circle {
      width: 130px;
      height: 130px;
      border-radius: 50%;
      background: var(--card-bg);
      border: 2px solid var(--feu-green);
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 1rem;
      transition: all 0.3s ease;
      box-shadow:
        0 16px 40px rgba(0, 0, 0, 0.28),
        0 8px 20px rgba(0, 0, 0, 0.18),
        0 4px 10px rgba(0, 0, 0, 0.12);
    }

    .circular-card:hover .circle {
      background: var(--feu-green);
      color: white;
      transform: scale(1.08);
      box-shadow:
        0 22px 55px rgba(0, 0, 0, 0.38),
        0 14px 28px rgba(0, 0, 0, 0.25),
        0 6px 16px rgba(0, 0, 0, 0.18);
    }

    /* --- Dark mode keeps softer shadows for balance --- */
    [data-theme="dark"] .card,
    [data-theme="dark"] .circle {
      box-shadow:
        0 10px 24px rgba(0, 0, 0, 0.5),
        0 4px 12px rgba(0, 0, 0, 0.35);
    }

    [data-theme="dark"] .card:hover,
    [data-theme="dark"] .circular-card:hover .circle {
      box-shadow:
        0 14px 32px rgba(0, 0, 0, 0.6),
        0 6px 18px rgba(0, 0, 0, 0.4);
    }

    .circular-card h3 {
      font-size: 1rem;
      font-weight: 500;
      color: var(--text-dark);
      margin-bottom: 0.5rem;
    }

    .circular-card p {
      font-size: 0.85rem;
      color: var(--text-light);
      line-height: 1.4;
    }

    /* Tables */
    .data-table {
      width: 100%;
      border-collapse: collapse;
      margin: 1.5rem 0;
      background: var(--card-bg);
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 6px 18px rgba(0, 0, 0, 0.1);
    }

    .data-table th, .data-table td {
      padding: 1rem;
      text-align: left;
      border-bottom: 1px solid var(--border-color);
      color: var(--text-dark);
    }

    .data-table th {
      background-color: var(--feu-green-light);
      color: var(--feu-green);
      font-weight: 500;
    }

    .data-table tr:last-child td {
      border-bottom: none;
    }

    .data-table tr:hover {
      background-color: var(--feu-green-light);
    }

    /* Forms */
    .form-group {
      margin-bottom: 1.5rem;
    }

    .form-group label {
      display: block;
      margin-bottom: 0.5rem;
      color: var(--text-dark);
      font-weight: 500;
    }

    .form-control {
      width: 100%;
      padding: 0.75rem;
      border: 1px solid var(--border-color);
      border-radius: 8px;
      background-color: var(--card-bg);
      color: var(--text-dark);
      font-size: 1rem;
    }

    .form-control:focus {
      outline: none;
      border-color: var(--feu-green);
      box-shadow: 0 0 0 3px rgba(0, 140, 69, 0.1);
    }

    .btn {
      padding: 0.75rem 1.5rem;
      border: none;
      border-radius: 8px;
      font-size: 1rem;
      font-weight: 500;
      cursor: pointer;
      transition: all 0.2s;
    }

    .btn-primary {
      background-color: var(--feu-green);
      color: white;
    }

    .btn-primary:hover {
      background-color: #007a3d;
      transform: translateY(-2px);
    }

    .btn-success {
      background-color: var(--feu-green);
      color: white;
    }

    .btn-success:hover {
      background-color: #007a3d;
      transform: translateY(-2px);
    }

    /* Search Section */
    .search-container {
      display: flex;
      gap: 1rem;
      margin-bottom: 1.5rem;
    }

    .search-input {
      flex: 1;
      padding: 0.75rem;
      border: 1px solid var(--border-color);
      border-radius: 8px;
      background-color: var(--card-bg);
      color: var(--text-dark);
      font-size: 1rem;
    }

    /* Message List */
    .message-list {
      list-style: none;
    }

    .message-item {
      padding: 1rem;
      border-bottom: 1px solid var(--border-color);
      display: flex;
      align-items: flex-start;
    }

    .message-item:last-child {
      border-bottom: none;
    }

    .message-item.unread {
      background-color: var(--feu-green-light);
    }

    .message-icon {
      margin-right: 1rem;
      color: var(--feu-green);
    }

    .message-content {
      flex: 1;
    }

    .message-title {
      font-weight: 500;
      margin-bottom: 0.25rem;
    }

    .message-preview {
      color: var(--text-light);
      font-size: 0.9rem;
    }

    .message-time {
      color: var(--text-lighter);
      font-size: 0.8rem;
    }

    /* Theme Toggle Button */
    .theme-toggle {
      position: fixed;
      bottom: 20px;
      right: 20px;
      z-index: 1100;
      background: var(--card-bg);
      border: 1px solid var(--border-color);
      width: 50px;
      height: 50px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      box-shadow: 0 6px 18px rgba(0, 0, 0, 0.15);
    }

    .theme-toggle:hover {
      transform: scale(1.05);
    }

    .theme-toggle i {
      font-size: 1.2rem;
      color: var(--text-dark);
    }

    /* Mobile menu toggle */
    .menu-toggle {
      display: none;
      position: fixed;
      top: 1.25rem;
      left: 1.25rem;
      z-index: 1100;
      background: var(--feu-green);
      color: white;
      width: 42px;
      height: 42px;
      border-radius: 8px;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      border: 1px solid var(--border-color);
    }

    /* Sidebar overlay for mobile */
    .sidebar-overlay {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: rgba(0, 0, 0, 0.5);
      z-index: 900;
    }

    /* NEW STYLES FOR GRAPHS AND TOGGLE BUTTON */
    .view-toggle {
      margin-left: auto;
      margin-right: 1rem;
      display: none;
    }

    .btn-outline {
      background-color: transparent;
      border: 1px solid var(--feu-green);
      color: var(--feu-green);
    }

    .btn-outline:hover {
      background-color: var(--feu-green);
      color: white;
    }

    .graphs-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(500px, 1fr));
      gap: 1.5rem;
      margin-bottom: 2.5rem;
    }

    .graph-card {
      min-height: 400px;
    }

    .graph-placeholder {
      height: 250px;
      width: 100%;
      margin: 1rem 0;
    }

    /* Utilization Report Specific Styles */

    .report-control {
      padding: 0.75rem;
      border: 1px solid var(--border-color);
      border-radius: 8px;
      background-color: var(--card-bg);
      color: var(--text-dark);
      font-size: 1rem;
      min-width: 200px;
    }

    .report-table-container {
      overflow-x: auto;
      margin-bottom: 2rem;
    }

    .report-table {
      width: 100%;
      border-collapse: collapse;
      background: var(--card-bg);
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 6px 18px rgba(0, 0, 0, 0.1);
    }

    .report-table th, .report-table td {
      padding: 0.75rem;
      text-align: center;
      border: 1px solid var(--border-color);
      color: var(--text-dark);
    }

    .report-table th {
      background-color: var(--feu-green-light);
      color: var(--feu-green);
      font-weight: 500;
      position: sticky;
      top: 0;
    }

    .report-table tr:nth-child(even) {
      background-color: rgba(0, 140, 69, 0.05);
    }

    .report-table tr:hover {
      background-color: var(--feu-green-light);
    }

    .total-row {
      font-weight: 600;
      background-color: rgba(0, 140, 69, 0.1) !important;
    }

    .month-total {
      font-weight: 500;
      background-color: rgba(0, 140, 69, 0.05);
    }

    .grade-section {
      background-color: rgba(0, 140, 69, 0.08);
    }

    .course-section {
      background-color: rgba(0, 140, 69, 0.04);
    }

    .toggle-buttons {
      display: flex;
      gap: 1rem;
      margin-bottom: 1.5rem;
    }

    /* Status indicators */
    .status-indicator {
      display: inline-block;
      width: 10px;
      height: 10px;
      border-radius: 50%;
      margin-right: 8px;
    }

    .status-online {
      background-color: #4CAF50;
    }

    .status-offline {
      background-color: #F44336;
    }

    .status-warning {
      background-color: #FF9800;
    }

    /* Progress bars */
    .progress-bar {
      height: 8px;
      background-color: #e0e0e0;
      border-radius: 4px;
      overflow: hidden;
      margin: 0.5rem 0;
    }

    .progress-fill {
      height: 100%;
      background-color: var(--feu-green);
      border-radius: 4px;
    }

    /* Responsive Design */
    @media (max-width: 1200px) {
      .cards-container {
          grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      }
      .circular-cards-container {
          grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
          gap: 2rem;
      }
      .graphs-container {
        grid-template-columns: 1fr;
      }
    }

    @media (max-width: 992px) {
      .sidebar {
          width: var(--sidebar-collapsed-width);
          padding: 1.5rem 0.5rem;
      }

      .logo h1 span, .nav-menu span, .nav-menu h3 {
          display: none;
      }

      .logo {
          justify-content: center;
          padding: 0 0 1.5rem;
      }

      .logo h1 {
          margin-left: 0;
      }

      .nav-menu i {
          margin-right: 0;
          font-size: 1.2rem;
      }

      .nav-menu a {
          justify-content: center;
          padding: 0.85rem 0.5rem;
      }

      .main-content {
          margin-left: var(--sidebar-collapsed-width);
          padding: 1.5rem;
      }

      /* Adjust active indicator for collapsed sidebar */
      .nav-menu li.active::after {
          right: 5px;
          top: 12px;
          transform: none;
      }

      .circular-cards-container {
          grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
          gap: 1.5rem;
      }

      .circle {
          width: 110px;
          height: 110px;
      }

      .circle i {
          font-size: 1.8rem;
      }
    }

    @media (max-width: 768px) {
      .sidebar {
          transform: translateX(-100%);
          width: 280px;
          padding-top: 70px;
          box-shadow: 2px 0 15px rgba(0, 0, 0, 0.1);
      }

      .main-content {
          margin-left: 0;
          padding: 1.25rem;
      }

      .header {
          flex-direction: row;
          align-items: center;
          margin-bottom: 2rem;
          padding-top: 0.5rem;
      }

      .cards-container {
          grid-template-columns: 1fr;
      }

      .menu-toggle {
          display: flex;
          z-index: 1200;
      }

      .theme-toggle {
          bottom: 20px;
          right: 20px;
          z-index: 1200;
      }

      /* Show sidebar when active */
      .sidebar.active {
          transform: translateX(0);
      }

      .sidebar-overlay.active {
          display: block;
      }

      .user-dropdown {
          right: -20px;
          width: 180px;
      }

      /* Adjust header for mobile */
      .header h2 {
          font-size: 1.4rem;
          margin-left: 50px;
      }

      .user-info {
          margin-right: 10px;
      }

      .circular-cards-container {
          grid-template-columns: repeat(3, 1fr);
          gap: 1.5rem;
      }

      .circle {
          width: 90px;
          height: 90px;
      }

      .circle i {
          font-size: 1.6rem;
      }

      .circular-card h3 {
          font-size: 0.9rem;
      }

      .circular-card p {
          font-size: 0.8rem;
      }

      .view-toggle {
        margin: 0.5rem 0;
      }

      .report-control {
        min-width: 100%;
      }
    }

    @media (max-width: 576px) {
      .main-content {
          padding: 1rem;
      }

      .header h2 {
          font-size: 1.3rem;
          margin-left: 45px;
      }

      .card {
          padding: 1.25rem;
      }

      .card-value {
          font-size: 1.75rem;
      }

      .section-title {
          font-size: 1.1rem;
          margin: 2rem 0 1.25rem;
      }

      .user-info img {
          width: 35px;
          height: 35px;
      }

      .theme-toggle {
          width: 45px;
          height: 45px;
          bottom: 15px;
          right: 15px;
      }

      .sidebar {
          width: 85%;
          max-width: 300px;
      }

      .circular-cards-container {
          grid-template-columns: repeat(2, 1fr);
          gap: 1.5rem;
      }

      .circle {
          width: 100px;
          height: 100px;
      }

      .graphs-container {
        grid-template-columns: 1fr;
      }
    }

    @media (max-width: 400px) {
      .main-content {
          padding: 0.75rem;
      }

      .header {
          margin-bottom: 1.5rem;
      }

      .header h2 {
          font-size: 1.2rem;
          margin-left: 40px;
      }

      .card {
          padding: 1rem;
      }

      .card-value {
          font-size: 1.5rem;
      }

      .card-icon {
          width: 35px;
          height: 35px;
          font-size: 0.9rem;
      }

      .section-title {
          font-size: 1rem;
      }

      .user-info {
          flex-direction: row;
          align-items: center;
      }

      .user-info img {
          margin-right: 8px;
          margin-bottom: 0;
          width: 32px;
          height: 32px;
          font-size: 0.9rem;
      }

      .user-details h4 {
          font-size: 0.9rem;
      }

      .user-details p {
          font-size: 0.8rem;
      }

      .user-dropdown {
          right: -40px;
          width: 160px;
      }

      .menu-toggle {
          width: 38px;
          height: 38px;
      }

      .circular-cards-container {
          grid-template-columns: repeat(2, 1fr);
          gap: 1rem;
      }

      .circle {
          width: 85px;
          height: 85px;
      }

      .circle i {
          font-size: 1.4rem;
      }

      .circular-card h3 {
          font-size: 0.85rem;
      }

      .circular-card p {
          display: none;
      }
    }

    /* Minimalist trend indicator */
    .card-trend {
      font-size: 0.85rem;
      color: var(--text-light);
    }

    /* Content sections for navigation */
    .content-section {
      display: none;
    }

    .content-section.active {
      display: block;
      animation: fadeIn 0.3s ease;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }

    /* System health indicators */
    .health-indicator {
      display: flex;
      align-items: center;
      margin: 0.5rem 0;
    }

    .health-label {
      width: 120px;
      font-weight: 500;
    }

    .health-value {
      margin-left: 1rem;
    }

    /* Notification toast */
    .notification-toast {
      position: fixed;
      bottom: 20px;
      left: 20px;
      background: var(--card-bg);
      border-left: 4px solid var(--feu-green);
      padding: 1rem;
      border-radius: 8px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
      z-index: 2000;
      display: flex;
      align-items: center;
      transform: translateY(100px);
      opacity: 0;
      transition: all 0.3s ease;
    }

    .notification-toast.show {
      transform: translateY(0);
      opacity: 1;
    }

    .notification-toast i {
      margin-right: 10px;
      color: var(--feu-green);
    }

    .modal {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: rgba(0,0,0,0.5);
      z-index: 2000;
      align-items: center;
      justify-content: center;
    }

    .report-controls {
      display: flex;
      flex-wrap: wrap;
      gap: 1rem;
      margin-bottom: 1.5rem;
      align-items: center;
    }

    .data-toggle {
      margin-bottom: 1.5rem;
      display: flex;
      justify-content: center;
    }

    .data-toggle .btn {
      margin: 0 0.5rem;
    }

    .report-summary {
      display: flex;
      justify-content: space-between;
      margin-bottom: 1.5rem;
      flex-wrap: wrap;
      gap: 1rem;
    }

    .summary-item {
      background: var(--card-bg);
      padding: 1rem;
      border-radius: 8px;
      border: 1px solid var(--border-color);
      flex: 1;
      min-width: 150px;
      text-align: center;
    }

    .summary-value {
      font-size: 1.5rem;
      font-weight: 600;
      margin-bottom: 0.5rem;
    }

    .summary-label {
      font-size: 0.9rem;
      color: var(--text-light);
    }

    .hidden {
      display: none;
    }

    .data-section {
      display: none;
    }

    .data-section.active {
      display: block;
    }

    .badge {
      padding: 0.25rem 0.5rem;
      border-radius: 4px;
      font-size: 0.75rem;
      font-weight: 500;
    }

    .badge-warning {
      background-color: #FFF3CD;
      color: #856404;
    }

    .badge-info {
      background-color: #D1ECF1;
      color: #0C5460;
    }

    .badge-critical {
      background-color: #F8D7DA;
      color: #721C24;
    }

    /* Modal Styles for Audit Log */
    .modal-content {
      background-color: var(--card-bg);
      margin: auto;
      padding: 0;
      border-radius: 12px;
      width: 90%;
      max-width: 700px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
      overflow: hidden;
    }

    .modal-header {
      padding: 1.5rem;
      background-color: var(--feu-green-light);
      border-bottom: 1px solid var(--border-color);
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .modal-header h3 {
      color: var(--feu-green);
      font-weight: 500;
    }

    .modal-close {
      background: none;
      border: none;
      font-size: 1.5rem;
      cursor: pointer;
      color: var(--text-light);
    }

    .modal-close:hover {
      color: var(--feu-green);
    }

    .modal-body {
      padding: 1.5rem;
      max-height: 60vh;
      overflow-y: auto;
    }

    .log-detail {
      margin-bottom: 1.5rem;
    }

    .log-detail:last-child {
      margin-bottom: 0;
    }

    .log-detail-row {
      display: flex;
      margin-bottom: 0.75rem;
      padding-bottom: 0.75rem;
      border-bottom: 1px solid var(--border-color);
    }

    .log-detail-row:last-child {
      border-bottom: none;
      margin-bottom: 0;
      padding-bottom: 0;
    }

    .log-detail-label {
      font-weight: 500;
      width: 150px;
      color: var(--text-light);
    }

    .log-detail-value {
      flex: 1;
      color: var(--text-dark);
    }

    .log-detail-value.full-width {
      width: 100%;
    }

    .filter-controls {
      display: flex;
      gap: 1rem;
      margin-bottom: 1.5rem;
      flex-wrap: wrap;
    }

    .filter-group {
      flex: 1;
      min-width: 200px;
    }

    .filter-group label {
      display: block;
      margin-bottom: 0.5rem;
      color: var(--text-dark);
      font-weight: 500;
    }

    .export-options {
      display: flex;
      gap: 0.5rem;
      margin-top: 1rem;
    }


    /* Dropdown item styles for consistent design */
.dropdown-item {
    display: flex;
    align-items: center;
    padding: 0.75rem 1rem;
    color: var(--text-dark);
    text-decoration: none;
    transition: background-color 0.2s;
    font-size: 0.9rem;
    width: 100%;
    border: none;
    background: none;
    cursor: pointer;
    text-align: left;
}

.dropdown-item:hover {
    background-color: var(--feu-green-light);
    color: var(--feu-green);
}

.dropdown-icon {
    margin-right: 10px;
    width: 18px;
    text-align: center;
}

.dropdown-text {
    flex: 1;
}

.dropdown-title {
    font-weight: 500;
}

/* Make logout button match edit profile exactly */
.logout-btn {
    display: flex;
    align-items: center;
    padding: 0.75rem 1rem;
    color: var(--text-dark);
    text-decoration: none;
    transition: background-color 0.2s;
    font-size: 0.9rem;
    width: 100%;
    border: none;
    background: none;
    cursor: pointer;
    text-align: left;
}

.logout-btn:hover {
    background-color: var(--feu-green-light);
    color: var(--feu-green);
}

/* Remove any existing styles that might conflict */
.logout-form {
    width: 100%;
}



    </style>
</head>
<body>
    <!-- Mobile menu toggle -->
    <div class="menu-toggle" id="menu-toggle">
        <i class="fas fa-bars"></i>
    </div>

    <!-- Sidebar overlay for mobile -->
    <div class="sidebar-overlay" id="sidebar-overlay"></div>

    <!-- Theme toggle button -->
    <div class="theme-toggle" id="theme-toggle">
        <i class="fas fa-moon"></i>
    </div>

    <!-- Sidebar Navigation -->
    <aside class="sidebar" id="sidebar">
        <div class="logo">
            <i class="fas fa-book"></i>
            <h1><span>FEU Library</span></h1>
        </div>

        <nav class="nav-menu">
            <h3>Administration</h3>
            <ul>
                <li class="active" data-target="dashboard"><a href="#"><i class="fas fa-tachometer-alt"></i> <span>System Dashboard</span></a></li>
                <li data-target="system-health"><a href="#"><i class="fas fa-heartbeat"></i> <span>System Health</span></a></li>

            </ul>


            <h3>Monitoring</h3>
            <ul>
                <li data-target="audit-logs"><a href="#"><i class="fas fa-clipboard-list"></i> <span>Audit Logs</span></a></li>
            </ul>

            <h3>Tools</h3>
            <ul>
                <li data-target="backup"><a href="#"><i class="fas fa-download"></i> <span>Backup & Restore</span></a></li>
                <li data-target="maintenance"><a href="#"><i class="fas fa-tools"></i> <span>Maintenance</span></a></li>
            </ul>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
       <div class="header">
           <h2 id="page-title">System Dashboard</h2>
           <div class="view-toggle">
               <button id="toggle-view-btn" class="btn btn-outline">
                   <i class="fas fa-chart-bar"></i> Show Graphs
               </button>
           </div>
                <!-- User Info Section - Using Server-Side Auth -->
                <div class="user-info" id="user-info">
                    @auth
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->firstname . ' ' . Auth::user()->surname) }}&background=008C45&color=fff"
                            alt="{{ Auth::user()->firstname }} {{ Auth::user()->surname }}"
                            onerror="this.src='https://ui-avatars.com/api/?name=User&background=008C45&color=fff'">
                        <div class="user-details">
                            <h4>{{ Auth::user()->firstname }} {{ Auth::user()->surname }}</h4>
                            <p>
                                @php
                                    $roleMap = [
                                        'head_librarian' => 'Head Librarian',
                                        'librarian' => 'Librarian',
                                        'student' => 'Student',
                                        'faculty' => 'Faculty Member',
                                        'staff' => 'Library Staff',
                                        'admin' => 'System Administrator',
                                        'super_admin' => 'Super Administrator'
                                    ];
                                    echo $roleMap[Auth::user()->category] ?? 'System User';
                                @endphp
                            </p>
                            <small>ID: {{ Auth::user()->patron_id }}</small>
                        </div>
                    @else
                        <img src="https://ui-avatars.com/api/?name=Guest&background=008C45&color=fff" alt="Guest">
                        <div class="user-details">
                            <h4>Guest User</h4>
                            <p>Please log in</p>
                        </div>
                    @endauth

                    <!-- User dropdown menu -->
                    <div class="user-dropdown" id="user-dropdown">
                        <div class="dropdown-header">
                            <div class="user-profile-summary">
                                <div class="user-avatar-medium">
                                </div>
                                <div class="user-info-content">

                                    <div class="user-meta">
                                        <span class="user-role">
                                            @php
                                                $roleMap = [
                                                    'head_librarian' => 'Head Librarian',
                                                    'librarian' => 'Librarian',
                                                    'student' => 'Student',
                                                    'faculty' => 'Faculty Member',
                                                    'staff' => 'Library Staff',
                                                    'admin' => 'System Administrator',
                                                    'super_admin' => 'Super Administrator'
                                                ];
                                            @endphp
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="dropdown-divider"></div>

                        <div class="dropdown-menu">
                            <a href="#" class="dropdown-item" onclick="showComingSoon('Edit Profile')">
                                <div class="dropdown-icon">
                                    <i class="fas fa-user-edit"></i>
                                </div>
                                <div class="dropdown-text">
                                    <span class="dropdown-title">Edit Profile</span>
                                </div>
                            </a>
                        </div>

                        <div class="dropdown-divider"></div>

                        <div class="dropdown-footer">
                            <form action="/logout" method="POST" class="logout-form">
                                @csrf
                                <button type="submit" class="dropdown-item logout-btn">
                                    <div class="dropdown-icon">
                                        <i class="fas fa-sign-out-alt"></i>
                                    </div>
                                    <div class="dropdown-text">
                                        <a href="{{ route('logout') }}" class="dropdown-text">
                                            <span class="dropdown-title">Sign Out</span>
                                        </a>
                                      </div>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
       </div>

       <!-- Dashboard Content -->
       <div id="dashboard" class="content-section active">
           <h3 class="section-title">
               <i class="fas fa-server"></i> System Overview
           </h3>
           <div class="cards-container">
               <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">System Uptime</h3>
                        <div class="card-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                    </div>
                    <div class="card-value" id="uptime-value">Loading...</div>
                    <div class="card-trend" id="uptime-trend">Last updated: —</div>
                    <div class="card-footer">
                        <a href="#" class="more-info">Details <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Active Users</h3>
                        <div class="card-icon">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>

                    <!-- 🟢 Dynamic Values -->
                    <div class="card-value" id="activeUsers">{{ $activeUsers ?? 0 }}</div>
                    <div class="card-trend">Currently online: <span id="onlineUsers">{{ $onlineUsers ?? 0 }}</span></div>

                    <div class="card-footer">
                        <a href="#" class="more-info">View All <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Database Size</h3>
                    <div class="card-icon">
                        <i class="fas fa-database"></i>
                    </div>
                </div>

                <div class="card-value" id="dbSize">--</div>

                <div class="health-indicator">
                    <div class="health-label">Storage:</div>
                    <div class="progress-bar">
                        <div class="progress-fill" id="dbUsageFill" style="width:0%"></div>
                    </div>
                    <small id="dbDetails" style="display:block;margin-top:4px;color:#888;"></small>
                </div>

                <div class="card-footer">
                    <a href="#" class="more-info">Manage <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>

            <!-- Updated Backup Status Card -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Backup Status</h3>
                    <div class="card-icon">
                        <i class="fas fa-download"></i>
                    </div>
                </div>
                <div class="card-value" id="backup-status">Checking...</div>
                <div class="card-trend" id="backup-details">Last backup: —</div>
                <div class="health-indicator">
                    <span class="status-indicator" id="backup-indicator"></span>
                    <span class="health-value" id="backup-message">Checking backup status</span>
                </div>
                <div class="card-footer">
                    <a href="#" class="more-info" id="backup-refresh">Refresh Status <i class="fas fa-sync-alt"></i></a>
                    <button class="btn btn-outline" id="manual-export" style="padding: 0.25rem 0.5rem; font-size: 0.8rem;">
                        <i class="fas fa-file-export"></i> Export Logs
                    </button>
                </div>
            </div>

           </div>

           <h3 class="section-title">
               <i class="fas fa-chart-line"></i> Performance Metrics
           </h3>
           <div class="cards-container">

               <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">API Requests</h3>
                        <div class="card-icon">
                            <i class="fas fa-code"></i>
                        </div>
                    </div>
                    <div class="card-value" id="api-count">Loading...</div>
                    <div class="card-trend">Total API calls</div>
                    <div class="health-indicator">
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: 100%"></div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <a href="#" class="more-info">API Dashboard <i class="fas fa-arrow-right"></i></a>
                    </div>
               </div>


                <!-- Security Status Card -->
                <div class="card" id="security-card">
                    <div class="card-header">
                        <h3 class="card-title">Security Status</h3>
                        <div class="card-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                    </div>
                    <div class="card-value">0</div> <!-- Will be updated by JS -->
                    <div class="card-trend">Last scan: Loading...</div>
                    <div class="health-indicator">
                        <span class="status-indicator status-online"></span>
                        <span class="health-value">Checking security status...</span>
                    </div>
                    <div class="card-footer">
                        <a href="#" class="more-info" id="refresh-security">
                            Refresh Status <i class="fas fa-sync-alt"></i>
                        </a>
                        <a href="#" class="more-info" onclick="showSecurityLogs()">
                            View Logs <i class="fas fa-list"></i>
                        </a>
                    </div>
                </div>

                <!-- Security Logs Modal -->
                <div class="modal" id="audit-log-modal">
                    <div class="modal-content" style="max-width: 900px;">
                        <div class="modal-header">
                            <h3>Security Threat Logs</h3>
                            <button class="modal-close" onclick="document.getElementById('audit-log-modal').style.display='none'">&times;</button>
                        </div>
                        <div class="modal-body" id="modal-body">
                            <!-- Security logs will be injected here by JS -->
                            <div style="text-align: center; padding: 2rem;">
                                <i class="fas fa-spinner fa-spin"></i> Loading security logs...
                            </div>
                        </div>
                    </div>
                </div>

           </div>


           <!-- Graphs Section -->
           <div class="graphs-container" id="graphs-container" style="display: none;">
               <!-- System Performance Graph -->
               <div class="card graph-card">
                   <div class="card-header">
                       <h3 class="card-title">System Performance Trends</h3>
                       <div class="card-icon">
                           <i class="fas fa-chart-line"></i>
                       </div>
                   </div>
                   <div class="graph-placeholder">
                       <canvas id="performanceChart" height="350"></canvas>
                   </div>
                   <div class="card-footer">
                       <a href="#" class="more-info">Detailed Reports <i class="fas fa-arrow-right"></i></a>
                   </div>
               </div>

               <!-- User Activity Graph -->
               <div class="card graph-card">
                   <div class="card-header">
                       <h3 class="card-title">User Activity Overview</h3>
                       <div class="card-icon">
                           <i class="fas fa-users"></i>
                       </div>
                   </div>
                   <div class="graph-placeholder">
                       <canvas id="userActivityChart" height="350"></canvas>
                   </div>
                   <div class="card-footer">
                       <a href="#" class="more-info">User Analytics <i class="fas fa-arrow-right"></i></a>
                   </div>
               </div>
           </div>
       </div>

       <!-- System Health Content -->
       <div id="system-health" class="content-section">
           <h3 class="section-title">
               <i class="fas fa-heartbeat"></i> System Health Monitor
           </h3>

           <div class="cards-container">

               <div class="card">
                   <div class="card-header">
                       <h3 class="card-title">Resource Usage</h3>
                       <div class="card-icon">
                           <i class="fas fa-microchip"></i>
                       </div>
                   </div>
                   <div class="health-indicator">
                       <div class="health-label">CPU Usage:</div>
                       <div class="progress-bar">
                           <div class="progress-fill" style="width: 42%"></div>
                       </div>
                       <div class="health-value">42%</div>
                   </div>
                   <div class="health-indicator">
                       <div class="health-label">Memory:</div>
                       <div class="progress-bar">
                           <div class="progress-fill" style="width: 68%"></div>
                       </div>
                       <div class="health-value">68%</div>
                   </div>
                   <div class="health-indicator">
                       <div class="health-label">Disk:</div>
                       <div class="progress-bar">
                           <div class="progress-fill" style="width: 55%"></div>
                       </div>
                       <div class="health-value">55%</div>
                   </div>
                   <div class="health-indicator">
                       <div class="health-label">Network:</div>
                       <div class="progress-bar">
                           <div class="progress-fill" style="width: 32%"></div>
                       </div>
                       <div class="health-value">32%</div>
                   </div>
                   <div class="card-footer">
                       <a href="#" class="more-info">Resource Monitor <i class="fas fa-arrow-right"></i></a>
                   </div>
               </div>

               <div class="card">
                   <div class="health-indicator">
                       <span class="status-indicator status-online"></span>
                       <span class="health-value">Web Service: Running</span>
                   </div>
                   <div class="health-indicator">
                       <span class="status-indicator status-online"></span>
                       <span class="health-value">Database: Running</span>
                   </div>
                   <div class="health-indicator">
                       <span class="status-indicator status-online"></span>
                       <span class="health-value">Search Index: Running</span>
                   </div>
                   <div class="health-indicator">
                       <span class="status-indicator status-warning"></span>
                       <span class="health-value">Email Service: Degraded</span>
                   </div>
                   <div class="health-indicator">
                       <span class="status-indicator status-online"></span>
                       <span class="health-value">API Gateway: Running</span>
                   </div>
                   <div class="card-footer">
                       <a href="#" class="more-info">Service Manager <i class="fas fa-arrow-right"></i></a>
                   </div>
               </div>

               <div class="card">
                   <div class="card-header">
                       <h3 class="card-title">Recent Incidents</h3>
                       <div class="card-icon">
                           <i class="fas fa-exclamation-triangle"></i>
                       </div>
                   </div>
                   <div class="card-value">2 incidents</div>
                   <div class="card-trend">Last 7 days</div>
                   <ul class="message-list">
                       <li class="message-item">
                           <div class="message-icon">
                               <i class="fas fa-exclamation-circle" style="color: #FF9800;"></i>
                           </div>
                           <div class="message-content">
                               <div class="message-title">Email Service Interruption</div>
                               <div class="message-time">12 hours ago - Resolved</div>
                           </div>
                       </li>
                       <li class="message-item">
                           <div class="message-icon">
                               <i class="fas fa-exclamation-circle" style="color: #F44336;"></i>
                           </div>
                           <div class="message-content">
                               <div class="message-title">Database High Load</div>
                               <div class="message-time">2 days ago - Resolved</div>
                           </div>
                       </li>
                   </ul>
                   <div class="card-footer">
                       <a href="#" class="more-info">Incident History <i class="fas fa-arrow-right"></i></a>
                   </div>
               </div>
           </div>
       </div>


       <!-- Database Management Content -->


       <!-- Audit Logs Content -->
       <div id="audit-logs" class="content-section">
       <h3 class="section-title">
           <i class="fas fa-clipboard-list"></i> Audit Logs Overview
       </h3>
       <div class="cards-container">
           <div class="card">
               <div class="card-header">
                   <h3 class="card-title">Total Log Entries</h3>
                   <div class="card-icon">
                       <i class="fas fa-list"></i>
                   </div>
               </div>
               <div class="card-value">24,812</div>
               <div class="card-trend">Last 30 days: 2,487</div>
               <div class="card-footer">
                   <a href="#" class="more-info">View All <i class="fas fa-arrow-right"></i></a>
               </div>
           </div>

           <div class="card">
               <div class="card-header">
                   <h3 class="card-title">Security Events</h3>
                   <div class="card-icon">
                       <i class="fas fa-shield-alt"></i>
                   </div>
               </div>
               <div class="card-value">142</div>
               <div class="card-trend">+12% from last week</div>
               <div class="health-indicator">
                   <div class="health-label">Critical:</div>
                   <div class="health-value" style="color: #F44336;">8</div>
               </div>
               <div class="card-footer">
                   <a href="#" class="more-info">Security Center <i class="fas fa-arrow-right"></i></a>
               </div>
           </div>

           <div class="card">
               <div class="card-header">
                   <h3 class="card-title">User Activities</h3>
                   <div class="card-icon">
                       <i class="fas fa-user-check"></i>
                   </div>
               </div>
               <div class="card-value">18,452</div>
               <div class="card-trend">Most active: admin.user</div>
               <div class="health-indicator">
                   <div class="health-label">Today:</div>
                   <div class="health-value">247</div>
               </div>
               <div class="card-footer">
                   <a href="#" class="more-info">Activity Report <i class="fas fa-arrow-right"></i></a>
               </div>
           </div>

       </div>



       <h3 class="section-title">
           <i class="fas fa-list-ol"></i> Recent Audit Logs
       </h3>

       <div class="filter-controls">
           <div class="filter-group">
               <label for="log-search">Search Logs</label>
               <input type="text" class="search-input" id="log-search" placeholder="Search by user, event, description...">
           </div>
           <div class="filter-group">
               <label for="event-type-filter">Event Type</label>
               <select id="event-type-filter" class="form-control">
                   <option value="all">All Event Types</option>
                   <option value="System Configuration">System Configuration</option>
                   <option value="Patron Management">Patron Management</option>
                   <option value="Database Operation">Database Operation</option>
                   <option value="Book Reservation">Book Reservation</option>
                   <option value="Security Event">Security Event</option>
                   <option value="Inventory Management">Inventory Management</option>
                   <option value="User Management">User Management</option>
               </select>
           </div>

       </div>

       <div class="card">
           <div class="search-container">
               <button class="btn btn-primary" id="apply-filters">
                   <i class="fas fa-filter"></i> Apply Filters
               </button>
               <button class="btn btn-outline" id="reset-filters">
                   <i class="fas fa-redo"></i> Reset Filters
               </button>
               <button class="btn btn-outline" id="refresh-logs">
                   <i class="fas fa-sync-alt"></i> Refresh
               </button>
               <button class="btn btn-success" id="export-logs">
                   <i class="fas fa-download"></i> Export Logs
               </button>
           </div>

           <div class="report-table-container">
               <table class="report-table" id="audit-logs-table">
                   <thead>
                       <tr>
                           <th>Timestamp</th>
                           <th>User</th>
                           <th>Event Type</th>
                           <th>Severity</th>
                           <th>Description</th>
                           <th>IP Address</th>
                           <th>Actions</th>
                       </tr>
                   </thead>
                   <tbody id="audit-logs-body">
                       <tr>
                           <td>Today, 10:24:32</td>
                           <td>admin.user</td>
                           <td>System Configuration</td>
                           <td><span class="badge badge-warning">Warning</span></td>
                           <td>Changed fine calculation mode from Daily to Hourly</td>
                           <td>192.168.1.15</td>
                           <td>
                               <button class="btn btn-outline view-log" data-log-id="10542" style="padding: 0.25rem 0.5rem; font-size: 0.8rem;">
                                   <i class="fas fa-eye"></i> View
                               </button>
                           </td>
                       </tr>
                       <tr>
                           <td>Today, 10:12:18</td>
                           <td>maria.santos</td>
                           <td>Patron Management</td>
                           <td><span class="badge badge-info">Info</span></td>
                           <td>Updated patron record for Juan Dela Cruz (ID: 24871)</td>
                           <td>192.168.1.42</td>
                           <td>
                               <button class="btn btn-outline view-log" data-log-id="10541" style="padding: 0.25rem 0.5rem; font-size: 0.8rem;">
                                   <i class="fas fa-eye"></i> View
                               </button>
                           </td>
                       </tr>
                       <tr>
                           <td>Today, 09:45:12</td>
                           <td>system.backup</td>
                           <td>Database Operation</td>
                           <td><span class="badge badge-info">Info</span></td>
                           <td>Nightly backup process completed successfully</td>
                           <td>127.0.0.1</td>
                           <td>
                               <button class="btn btn-outline view-log" data-log-id="10540" style="padding: 0.25rem 0.5rem; font-size: 0.8rem;">
                                   <i class="fas fa-eye"></i> View
                               </button>
                           </td>
                       </tr>
                       <tr>
                           <td>Today, 09:30:55</td>
                           <td>juan.delacruz</td>
                           <td>Book Reservation</td>
                           <td><span class="badge badge-info">Info</span></td>
                           <td>Reserved "Introduction to Programming" (ISBN: 978-0-12345-678-9)</td>
                           <td>10.0.1.25</td>
                           <td>
                               <button class="btn btn-outline view-log" data-log-id="10539" style="padding: 0.25rem 0.5rem; font-size: 0.8rem;">
                                   <i class="fas fa-eye"></i> View
                               </button>
                           </td>
                       </tr>
                       <tr>
                           <td>Today, 08:15:42</td>
                           <td>admin.user</td>
                           <td>Security Event</td>
                           <td><span class="badge badge-critical">Critical</span></td>
                           <td>Multiple failed login attempts from IP 103.145.22.18</td>
                           <td>192.168.1.15</td>
                           <td>
                               <button class="btn btn-outline view-log" data-log-id="10538" style="padding: 0.25rem 0.5rem; font-size: 0.8rem;">
                                   <i class="fas fa-eye"></i> View
                               </button>
                           </td>
                       </tr>
                       <tr>
                           <td>Today, 08:02:37</td>
                           <td>library.staff1</td>
                           <td>Inventory Management</td>
                           <td><span class="badge badge-info">Info</span></td>
                           <td>Added 5 new copies of "Data Structures and Algorithms"</td>
                           <td>192.168.1.28</td>
                           <td>
                               <button class="btn btn-outline view-log" data-log-id="10537" style="padding: 0.25rem 0.5rem; font-size: 0.8rem;">
                                   <i class="fas fa-eye"></i> View
                               </button>
                           </td>
                       </tr>
                       <tr>
                           <td>Today, 07:45:19</td>
                           <td>admin.user</td>
                           <td>User Management</td>
                           <td><span class="badge badge-warning">Warning</span></td>
                           <td>Modified permissions for user maria.santos</td>
                           <td>192.168.1.15</td>
                           <td>
                               <button class="btn btn-outline view-log" data-log-id="10536" style="padding: 0.25rem 0.5rem; font-size: 0.8rem;">
                                   <i class="fas fa-eye"></i> View
                               </button>
                           </td>
                       </tr>
                   </tbody>
               </table>
           </div>

           <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 1.5rem;">
               <div id="table-info">Showing 1-7 of 24,812 records</div>
               <div style="display: flex; gap: 0.5rem;">
                   <button class="btn btn-outline" id="prev-page">
                       <i class="fas fa-chevron-left"></i> Previous
                   </button>
                   <button class="btn btn-outline">1</button>
                   <button class="btn btn-outline">2</button>
                   <button class="btn btn-outline">3</button>
                   <button class="btn btn-outline">...</button>
                   <button class="btn btn-outline">Next <i class="fas fa-chevron-right"></i></button>
               </div>
           </div>
       </div>
       </div>

       <!-- Reports & Analytics Content -->


       <!-- Backup & Restore Content -->
       <div id="backup" class="content-section">
           <h3 class="section-title">
               <i class="fas fa-download"></i> Backup & Restore
           </h3>

           <div class="cards-container">
               <div class="card">
                   <div class="card-header">
                       <h3 class="card-title">Last Backup</h3>
                       <div class="card-icon">
                           <i class="fas fa-history"></i>
                       </div>
                   </div>
                   <div class="card-value">12 hours ago</div>
                   <div class="card-trend">Size: 4.2 GB</div>
                   <div class="health-indicator">
                       <span class="status-indicator status-online"></span>
                       <span class="health-value">Successful</span>
                   </div>
                   <div class="card-footer">
                       <a href="#" class="more-info">View Details <i class="fas fa-arrow-right"></i></a>
                   </div>
               </div>

               <div class="card">
                   <div class="card-header">
                       <h3 class="card-title">Next Scheduled</h3>
                       <div class="card-icon">
                           <i class="fas fa-calendar-alt"></i>
                       </div>
                   </div>
                   <div class="card-value">In 12 hours</div>
                   <div class="card-trend">Daily at 02:00</div>
                   <div class="card-footer">
                       <a href="#" class="more-info">Schedule Settings <i class="fas fa-arrow-right"></i></a>
                   </div>
               </div>

               <div class="card">
                   <div class="card-header">
                       <h3 class="card-title">Storage Usage</h3>
                       <div class="card-icon">
                           <i class="fas fa-hdd"></i>
                       </div>
                   </div>
                   <div class="card-value">65%</div>
                   <div class="health-indicator">
                       <div class="health-label">Used:</div>
                       <div class="progress-bar">
                           <div class="progress-fill" style="width: 65%"></div>
                       </div>
                   </div>
                   <div class="card-footer">
                       <a href="#" class="more-info">Manage Storage <i class="fas fa-arrow-right"></i></a>
                   </div>
               </div>

               <div class="card">
                   <div class="card-header">
                       <h3 class="card-title">Backup Retention</h3>
                       <div class="card-icon">
                           <i class="fas fa-archive"></i>
                       </div>
                   </div>
                   <div class="card-value">30 days</div>
                   <div class="card-trend">42 backups stored</div>
                   <div class="card-footer">
                       <a href="#" class="more-info">Retention Policy <i class="fas fa-arrow-right"></i></a>
                   </div>
               </div>
           </div>

           <h3 class="section-title">
               <i class="fas fa-tasks"></i> Backup Operations
           </h3>

           <div class="circular-cards-container">
               <div class="circular-card" id="backup-now">
                   <div class="circle">
                       <i class="fas fa-play-circle"></i>
                   </div>
                   <h3>Backup Now</h3>
                   <p>Initiate immediate backup</p>
               </div>

               <div class="circular-card" id="schedule-backup">
                   <div class="circle">
                       <i class="fas fa-calendar-plus"></i>
                   </div>
                   <h3>Schedule</h3>
                   <p>Configure backup schedule</p>
               </div>

               <div class="circular-card" id="restore-backup">
                   <div class="circle">
                       <i class="fas fa-undo"></i>
                   </div>
                   <h3>Restore</h3>
                   <p>Restore from backup</p>
               </div>

               <div class="circular-card" id="verify-backup">
                   <div class="circle">
                       <i class="fas fa-check-circle"></i>
                   </div>
                   <h3>Verify</h3>
                   <p>Verify backup integrity</p>
               </div>

               <div class="circular-card" id="export-backup">
                   <div class="circle">
                       <i class="fas fa-file-export"></i>
                   </div>
                   <h3>Export</h3>
                   <p>Export backup file</p>
               </div>

               <div class="circular-card" id="cleanup-backup">
                   <div class="circle">
                       <i class="fas fa-trash-alt"></i>
                   </div>
                   <h3>Cleanup</h3>
                   <p>Remove old backups</p>
               </div>
           </div>

           <h3 class="section-title">
               <i class="fas fa-list"></i> Recent Backups
           </h3>

           <table class="data-table">
               <thead>
                   <tr>
                       <th>Date</th>
                       <th>Type</th>
                       <th>Size</th>
                       <th>Status</th>
                       <th>Duration</th>
                       <th>Actions</th>
                   </tr>
               </thead>
               <tbody>
                   <tr>
                       <td>Today, 02:00</td>
                       <td>Full</td>
                       <td>4.2 GB</td>
                       <td><span class="status-indicator status-online"></span> Completed</td>
                       <td>42 min</td>
                       <td>
                           <button class="btn btn-outline" style="padding: 0.25rem 0.5rem; font-size: 0.8rem;">
                               <i class="fas fa-download"></i> Download
                           </button>
                           <button class="btn btn-outline" style="padding: 0.25rem 0.5rem; font-size: 0.8rem;">
                               <i class="fas fa-info"></i> Details
                           </button>
                       </td>
                   </tr>
                   <tr>
                       <td>Yesterday, 02:00</td>
                       <td>Full</td>
                       <td>4.1 GB</td>
                       <td><span class="status-indicator status-online"></span> Completed</td>
                       <td>38 min</td>
                       <td>
                           <button class="btn btn-outline" style="padding: 0.25rem 0.5rem; font-size: 0.8rem;">
                               <i class="fas fa-download"></i> Download
                           </button>
                           <button class="btn btn-outline" style="padding: 0.25rem 0.5rem; font-size: 0.8rem;">
                               <i class="fas fa-info"></i> Details
                           </button>
                       </td>
                   </tr>
                   <tr>
                       <td>Oct 13, 02:00</td>
                       <td>Full</td>
                       <td>4.0 GB</td>
                       <td><span class="status-indicator status-online"></span> Completed</td>
                       <td>35 min</td>
                       <td>
                           <button class="btn btn-outline" style="padding: 0.25rem 0.5rem; font-size: 0.8rem;">
                               <i class="fas fa-download"></i> Download
                           </button>
                           <button class="btn btn-outline" style="padding: 0.25rem 0.5rem; font-size: 0.8rem;">
                               <i class="fas fa-info"></i> Details
                           </button>
                       </td>
                   </tr>
                   <tr>
                       <td>Oct 12, 02:00</td>
                       <td>Full</td>
                       <td>3.9 GB</td>
                       <td><span class="status-indicator status-online"></span> Completed</td>
                       <td>32 min</td>
                       <td>
                           <button class="btn btn-outline" style="padding: 0.25rem 0.5rem; font-size: 0.8rem;">
                               <i class="fas fa-download"></i> Download
                           </button>
                           <button class="btn btn-outline" style="padding: 0.25rem 0.5rem; font-size: 0.8rem;">
                               <i class="fas fa-info"></i> Details
                           </button>
                       </td>
                   </tr>
                   <tr>
                       <td>Oct 11, 02:00</td>
                       <td>Full</td>
                       <td>3.8 GB</td>
                       <td><span class="status-indicator status-online"></span> Completed</td>
                       <td>30 min</td>
                       <td>
                           <button class="btn btn-outline" style="padding: 0.25rem 0.5rem; font-size: 0.8rem;">
                               <i class="fas fa-download"></i> Download
                           </button>
                           <button class="btn btn-outline" style="padding: 0.25rem 0.5rem; font-size: 0.8rem;">
                               <i class="fas fa-info"></i> Details
                           </button>
                       </td>
                   </tr>
               </tbody>
           </table>
       </div>

       <!-- Maintenance Content -->
       <div id="maintenance" class="content-section">
           <h3 class="section-title">
               <i class="fas fa-tools"></i> System Maintenance
           </h3>

           <div class="cards-container">
               <div class="card">
                   <div class="card-header">
                       <h3 class="card-title">System Status</h3>
                       <div class="card-icon">
                           <i class="fas fa-server"></i>
                       </div>
                   </div>
                   <div class="card-value">Operational</div>
                   <div class="card-trend">All systems normal</div>
                   <div class="health-indicator">
                       <span class="status-indicator status-online"></span>
                       <span class="health-value">No issues detected</span>
                   </div>
                   <div class="card-footer">
                       <a href="#" class="more-info">Status Details <i class="fas fa-arrow-right"></i></a>
                   </div>
               </div>

               <div class="card">
                   <div class="card-header">
                       <h3 class="card-title">Last Maintenance</h3>
                       <div class="card-icon">
                           <i class="fas fa-calendar-check"></i>
                       </div>
                   </div>
                   <div class="card-value">Oct 10, 2023</div>
                   <div class="card-trend">Completed successfully</div>
                   <div class="card-footer">
                       <a href="#" class="more-info">View Log <i class="fas fa-arrow-right"></i></a>
                   </div>
               </div>

               <div class="card">
                   <div class="card-header">
                       <h3 class="card-title">Next Maintenance</h3>
                       <div class="card-icon">
                           <i class="fas fa-calendar-alt"></i>
                       </div>
                   </div>
                   <div class="card-value">Nov 10, 2023</div>
                   <div class="card-trend">Scheduled monthly</div>
                   <div class="card-footer">
                       <a href="#" class="more-info">Schedule <i class="fas fa-arrow-right"></i></a>
                   </div>
               </div>

               <div class="card">
                   <div class="card-header">
                       <h3 class="card-title">Pending Tasks</h3>
                       <div class="card-icon">
                           <i class="fas fa-tasks"></i>
                       </div>
                   </div>
                   <div class="card-value">3</div>
                   <div class="card-trend">Low priority</div>
                   <div class="card-footer">
                       <a href="#" class="more-info">View Tasks <i class="fas fa-arrow-right"></i></a>
                   </div>
               </div>
           </div>

           <h3 class="section-title">
               <i class="fas fa-wrench"></i> Maintenance Tools
           </h3>

           <div class="circular-cards-container">
               <div class="circular-card" id="system-cleanup">
                   <div class="circle">
                       <i class="fas fa-broom"></i>
                   </div>
                   <h3>System Cleanup</h3>
                   <p>Remove temporary files</p>
               </div>

               <div class="circular-card" id="cache-clear">
                   <div class="circle">
                       <i class="fas fa-sync-alt"></i>
                   </div>
                   <h3>Clear Cache</h3>
                   <p>Clear system cache</p>
               </div>

               <div class="circular-card" id="log-rotation">
                   <div class="circle">
                       <i class="fas fa-file-archive"></i>
                   </div>
                   <h3>Log Rotation</h3>
                   <p>Archive and rotate logs</p>
               </div>

               <div class="circular-card" id="index-rebuild">
                   <div class="circle">
                       <i class="fas fa-search"></i>
                   </div>
                   <h3>Rebuild Index</h3>
                   <p>Rebuild search indexes</p>
               </div>

               <div class="circular-card" id="integrity-check">
                   <div class="circle">
                       <i class="fas fa-shield-alt"></i>
                   </div>
                   <h3>Integrity Check</h3>
                   <p>Verify system integrity</p>
               </div>

               <div class="circular-card" id="performance-tune">
                   <div class="circle">
                       <i class="fas fa-tachometer-alt"></i>
                   </div>
                   <h3>Performance Tune</h3>
                   <p>Optimize system performance</p>
               </div>
           </div>

           <h3 class="section-title">
               <i class="fas fa-list-alt"></i> Maintenance Schedule
           </h3>

           <table class="data-table">
               <thead>
                   <tr>
                       <th>Task</th>
                       <th>Frequency</th>
                       <th>Last Run</th>
                       <th>Status</th>
                       <th>Next Run</th>
                       <th>Actions</th>
                   </tr>
               </thead>
               <tbody>
                   <tr>
                       <td>Database Optimization</td>
                       <td>Weekly</td>
                       <td>Oct 15, 03:00</td>
                       <td><span class="status-indicator status-online"></span> Completed</td>
                       <td>Oct 22, 03:00</td>
                       <td>
                           <button class="btn btn-outline" style="padding: 0.25rem 0.5rem; font-size: 0.8rem;">
                               <i class="fas fa-play"></i> Run Now
                           </button>
                       </td>
                   </tr>
                   <tr>
                       <td>Log Rotation</td>
                       <td>Daily</td>
                       <td>Today, 01:00</td>
                       <td><span class="status-indicator status-online"></span> Completed</td>
                       <td>Tomorrow, 01:00</td>
                       <td>
                           <button class="btn btn-outline" style="padding: 0.25rem 0.5rem; font-size: 0.8rem;">
                               <i class="fas fa-play"></i> Run Now
                           </button>
                       </td>
                   </tr>
                   <tr>
                       <td>Cache Clear</td>
                       <td>Daily</td>
                       <td>Today, 02:00</td>
                       <td><span class="status-indicator status-online"></span> Completed</td>
                       <td>Tomorrow, 02:00</td>
                       <td>
                           <button class="btn btn-outline" style="padding: 0.25rem 0.5rem; font-size: 0.8rem;">
                               <i class="fas fa-play"></i> Run Now
                           </button>
                       </td>
                   </tr>
                   <tr>
                       <td>Index Rebuild</td>
                       <td>Monthly</td>
                       <td>Oct 1, 02:30</td>
                       <td><span class="status-indicator status-online"></span> Completed</td>
                       <td>Nov 1, 02:30</td>
                       <td>
                           <button class="btn btn-outline" style="padding: 0.25rem 0.5rem; font-size: 0.8rem;">
                               <i class="fas fa-play"></i> Run Now
                           </button>
                       </td>
                   </tr>
                   <tr>
                       <td>System Cleanup</td>
                       <td>Weekly</td>
                       <td>Oct 14, 04:00</td>
                       <td><span class="status-indicator status-online"></span> Completed</td>
                       <td>Oct 21, 04:00</td>
                       <td>
                           <button class="btn btn-outline" style="padding: 0.25rem 0.5rem; font-size: 0.8rem;">
                               <i class="fas fa-play"></i> Run Now
                           </button>
                       </td>
                   </tr>
               </tbody>
           </table>
       </div>

    </main>

    <!-- Notification Toast -->
    <div class="notification-toast" id="notification-toast">
        <i class="fas fa-info-circle"></i>
        <div id="notification-message">Operation completed successfully</div>
    </div>

    <!-- Audit Log Detail Modal -->
    <div class="modal" id="audit-log-modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Audit Log Details</h3>
                <button class="modal-close" id="modal-close">&times;</button>
            </div>
            <div class="modal-body" id="modal-body">
                <!-- Content will be populated by JavaScript -->
            </div>
        </div>
    </div>

    <script>
// Chart instances
let circulationChart, patronActivityChart, collectionUsageChart, finesChart;
let performanceChart, userActivityChart;
let logTypeChart, logTimelineChart;
let resourceUsageChart, responseTimeChart;

// Current state
let currentPage = 1;
const itemsPerPage = 7;

// Audit logs state
let currentAuditPage = 1;
const auditLogsPerPage = 7;
let currentFilteredLogs = [];
let allAuditLogs = []; // Store all logs for search functionality
let currentSortColumn = null;
let currentSortDirection = 'asc';

// Event type to description mapping
const eventDescriptionMap = {
    'login_authenticate': 'Log in Attempt',
    'patron_added': 'Patron Added Successfully',
    'patron_edited': 'Patron Edited Successfully',
    'patron_deleted': 'Patron Deleted Successfully',
    'patron_updated': 'Patron Updated Successfully',
    'book_added': 'Book Added Successfully',
    'book_deleted': 'Book Deleted Successfully',
    'book_updated': 'Book Updated Successfully',
    'book_checked_out': 'Book Checked Out Successfully',
    'book_returned': 'Book Returned Successfully',
    'book_reserved': 'Book Reserved Successfully',
    'reservation_cancelled': 'Reservation Cancelled Successfully',
    'fine_assessed': 'Fine Assessed Successfully',
    'fine_paid': 'Fine Paid Successfully',
    'system_backup': 'System Backup Completed',
    'system_restore': 'System Restore Completed',
    'user_created': 'User Created Successfully',
    'user_updated': 'User Updated Successfully',
    'user_deleted': 'User Deleted Successfully',
    'role_updated': 'Role Updated Successfully',
    'permission_updated': 'Permission Updated Successfully',
    'settings_updated': 'Settings Updated Successfully',
    'database_optimized': 'Database Optimized Successfully',
    'cache_cleared': 'Cache Cleared Successfully',
    'maintenance_mode_on': 'Maintenance Mode Enabled',
    'maintenance_mode_off': 'Maintenance Mode Disabled',
    'api_call': 'API Call Executed',
    'export_generated': 'Export Generated Successfully',
    'import_completed': 'Import Completed Successfully',
    'password_changed': 'Password Changed Successfully',
    'password_reset': 'Password Reset Successfully',
    'session_started': 'Session Started',
    'session_ended': 'Session Ended',
    'security_alert': 'Security Alert Triggered',
    'failed_login': 'Failed Login Attempt',
    'account_locked': 'Account Locked',
    'account_unlocked': 'Account Unlocked',
    'ip_blocked': 'IP Address Blocked',
    'ip_unblocked': 'IP Address Unblocked'
};

// Available event types (will be populated from actual audit logs)
let availableEventTypes = new Set();

// =============================================
// BACKUP STATUS MONITORING
// =============================================

// Backup Status Monitoring Functions
function initializeBackupMonitoring() {
    loadBackupStatus();

    // Set up periodic refresh
    setInterval(loadBackupStatus, 30000); // Every 30 seconds

    // Add click handler for refresh
    document.getElementById('backup-refresh')?.addEventListener('click', function(e) {
        e.preventDefault();
        loadBackupStatus();
        showNotification('Backup status refreshed', 'success');
    });

    // Add click handler for manual export
    document.getElementById('manual-export')?.addEventListener('click', function() {
        triggerManualExport();
    });
}

// Load backup status from tracking collection
async function loadBackupStatus() {
    try {
        // Simulate API call - replace with actual API endpoint
        const statusData = await simulateBackupStatusCheck();
        updateBackupCard(statusData);
    } catch (error) {
        console.error('Error loading backup status:', error);
        updateBackupCard({
            status: 'error',
            lastBackup: null,
            message: 'Unable to load backup status'
        });
    }
}

// Simulate backup status check (replace with actual API call)
async function simulateBackupStatusCheck() {
    return new Promise((resolve) => {
        setTimeout(() => {
            // Simulate different statuses randomly for demo
            const statuses = ['healthy', 'warning', 'error'];
            const randomStatus = statuses[Math.floor(Math.random() * statuses.length)];

            const mockData = {
                status: randomStatus,
                lastBackup: {
                    timestamp: new Date(Date.now() - Math.random() * 48 * 60 * 60 * 1000), // Random time in last 48 hours
                    records_exported: Math.floor(Math.random() * 10000) + 1000,
                    file_size: (Math.random() * 500 + 50).toFixed(1) + ' MB'
                },
                message: randomStatus === 'healthy' ? 'Backups running normally' :
                        randomStatus === 'warning' ? 'Backup is older than 24 hours' :
                        'No recent backups found'
            };

            resolve(mockData);
        }, 1000);
    });
}

// Update the backup card with current status
function updateBackupCard(statusData) {
    const statusElement = document.getElementById('backup-status');
    const detailsElement = document.getElementById('backup-details');
    const indicatorElement = document.getElementById('backup-indicator');
    const messageElement = document.getElementById('backup-message');

    if (!statusElement || !detailsElement) return;

    switch (statusData.status) {
        case 'healthy':
            statusElement.textContent = 'All Systems OK';
            statusElement.style.color = 'var(--feu-green)';
            indicatorElement.className = 'status-indicator status-online';
            messageElement.textContent = statusData.message || 'Backups running normally';
            break;

        case 'warning':
            statusElement.textContent = 'Needs Attention';
            statusElement.style.color = '#FF9800';
            indicatorElement.className = 'status-indicator status-warning';
            messageElement.textContent = statusData.message || 'Check backup configuration';
            break;

        case 'error':
            statusElement.textContent = 'Backup Issues';
            statusElement.style.color = '#F44336';
            indicatorElement.className = 'status-indicator status-offline';
            messageElement.textContent = statusData.message || 'Backup system error';
            break;

        default:
            statusElement.textContent = 'Checking...';
            statusElement.style.color = 'var(--text-light)';
            indicatorElement.className = 'status-indicator status-warning';
            messageElement.textContent = 'Checking backup status';
    }

    // Update last backup details
    if (statusData.lastBackup) {
        const lastBackup = new Date(statusData.lastBackup.timestamp);
        const now = new Date();
        const hoursAgo = Math.floor((now - lastBackup) / (1000 * 60 * 60));

        let timeText;
        if (hoursAgo < 1) {
            timeText = 'Less than 1 hour ago';
        } else if (hoursAgo === 1) {
            timeText = '1 hour ago';
        } else {
            timeText = `${hoursAgo} hours ago`;
        }

        detailsElement.textContent = `Last backup: ${timeText}`;

        // Add warning if backup is too old
        if (hoursAgo > 24) {
            detailsElement.style.color = '#FF9800';
            detailsElement.innerHTML += ' <i class="fas fa-exclamation-triangle"></i>';
        } else {
            detailsElement.style.color = 'var(--text-light)';
        }
    } else {
        detailsElement.textContent = 'Last backup: Never';
        detailsElement.style.color = '#F44336';
    }
}

// Trigger manual export
async function triggerManualExport() {
    try {
        showNotification('Starting manual export...', 'info');

        // Simulate API call - replace with actual API endpoint
        const result = await simulateManualExport();

        if (result.success) {
            showNotification('Export started successfully', 'success');
            // Refresh status after a short delay
            setTimeout(loadBackupStatus, 2000);
        } else {
            showNotification('Export failed: ' + result.message, 'error');
        }
    } catch (error) {
        showNotification('Error starting export', 'error');
        console.error('Export error:', error);
    }
}

// Simulate manual export (replace with actual API call)
async function simulateManualExport() {
    return new Promise((resolve) => {
        setTimeout(() => {
            resolve({
                success: true,
                message: 'Export queued successfully',
                exportId: 'export_' + Date.now()
            });
        }, 1500);
    });
}

// =============================================
// EXISTING CODE (with backup monitoring integrated)
// =============================================

// AUDIT LOGS PAGINATION & SORTING
// Display paginated audit logs
function displayAuditLogs(page = 1) {
    const auditLogsBody = document.getElementById('audit-logs-body');
    if (!auditLogsBody) return;

    auditLogsBody.innerHTML = '';

    const startIndex = (page - 1) * auditLogsPerPage;
    const endIndex = startIndex + auditLogsPerPage;
    const pageData = currentFilteredLogs.slice(startIndex, endIndex);

    if (pageData.length === 0) {
        auditLogsBody.innerHTML = `
            <tr>
                <td colspan="6" style="text-align: center; padding: 2rem;">
                    No log entries found matching your search criteria
                </td>
            </tr>
        `;
        return;
    }

    pageData.forEach(log => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${log.timestamp}</td>
            <td>${log.user}</td>
            <td>${log.eventType}</td>
            <td>${log.description}</td>
            <td>${log.ipAddress}</td>
            <td>
                <button class="btn btn-outline view-log" data-log-id="${log.id}" style="padding: 0.25rem 0.5rem; font-size: 0.8rem;">
                    <i class="fas fa-eye"></i> View
                </button>
            </td>
        `;
        auditLogsBody.appendChild(row);
    });

    // Update table info
    updateAuditTableInfo(page, currentFilteredLogs.length);
    updateAuditPagination(currentFilteredLogs.length, page);
}

// Update table info display
function updateAuditTableInfo(currentPage, totalItems) {
    const tableInfo = document.querySelector('#audit-logs .card .report-table-container + div div:first-child');
    if (!tableInfo) return;

    const startIndex = (currentPage - 1) * auditLogsPerPage + 1;
    const endIndex = Math.min(currentPage * auditLogsPerPage, totalItems);

    tableInfo.textContent = `Showing ${startIndex}-${endIndex} of ${totalItems} records`;
}

// Update pagination buttons for audit logs
function updateAuditPagination(totalItems, currentPage) {
    const totalPages = Math.ceil(totalItems / auditLogsPerPage);
    const prevBtn = document.getElementById('prev-page');
    const nextBtn = document.getElementById('next-page');

    // Update prev/next buttons
    if (prevBtn) {
        prevBtn.disabled = currentPage === 1;
        prevBtn.style.opacity = currentPage === 1 ? '0.5' : '1';
    }
    if (nextBtn) {
        nextBtn.disabled = currentPage === totalPages;
        nextBtn.style.opacity = currentPage === totalPages ? '0.5' : '1';
    }

    // Update page number buttons
    const pageButtonsContainer = document.querySelector('#audit-logs .card .report-table-container + div div:last-child');
    if (pageButtonsContainer) {
        // Clear existing page buttons except prev/next
        const existingButtons = pageButtonsContainer.querySelectorAll('button:not(#prev-page):not(#next-page)');
        existingButtons.forEach(btn => btn.remove());

        // Add page number buttons
        const maxVisiblePages = 5;
        let startPage = Math.max(1, currentPage - Math.floor(maxVisiblePages / 2));
        let endPage = Math.min(totalPages, startPage + maxVisiblePages - 1);

        // Adjust if we're near the end
        if (endPage - startPage + 1 < maxVisiblePages) {
            startPage = Math.max(1, endPage - maxVisiblePages + 1);
        }

        // Add first page and ellipsis if needed
        if (startPage > 1) {
            const firstBtn = document.createElement('button');
            firstBtn.className = 'btn btn-outline';
            firstBtn.textContent = '1';
            firstBtn.onclick = () => goToPage(1);
            pageButtonsContainer.insertBefore(firstBtn, pageButtonsContainer.querySelector('#next-page'));

            if (startPage > 2) {
                const ellipsis = document.createElement('button');
                ellipsis.className = 'btn btn-outline';
                ellipsis.textContent = '...';
                ellipsis.disabled = true;
                ellipsis.style.opacity = '0.5';
                pageButtonsContainer.insertBefore(ellipsis, pageButtonsContainer.querySelector('#next-page'));
            }
        }

        // Add page number buttons
        for (let i = startPage; i <= endPage; i++) {
            const pageBtn = document.createElement('button');
            pageBtn.className = `btn ${i === currentPage ? 'btn-primary' : 'btn-outline'}`;
            pageBtn.textContent = i;
            pageBtn.onclick = () => goToPage(i);
            pageButtonsContainer.insertBefore(pageBtn, pageButtonsContainer.querySelector('#next-page'));
        }

        // Add last page and ellipsis if needed
        if (endPage < totalPages) {
            if (endPage < totalPages - 1) {
                const ellipsis = document.createElement('button');
                ellipsis.className = 'btn btn-outline';
                ellipsis.textContent = '...';
                ellipsis.disabled = true;
                ellipsis.style.opacity = '0.5';
                pageButtonsContainer.insertBefore(ellipsis, pageButtonsContainer.querySelector('#next-page'));
            }

            const lastBtn = document.createElement('button');
            lastBtn.className = 'btn btn-outline';
            lastBtn.textContent = totalPages;
            lastBtn.onclick = () => goToPage(totalPages);
            pageButtonsContainer.insertBefore(lastBtn, pageButtonsContainer.querySelector('#next-page'));
        }
    }
}

// Go to specific page
function goToPage(page) {
    const totalPages = Math.ceil(currentFilteredLogs.length / auditLogsPerPage);
    if (page >= 1 && page <= totalPages) {
        currentAuditPage = page;
        displayAuditLogs(currentAuditPage);
    }
}

// Handle audit logs pagination
document.addEventListener('click', function(e) {
    // Previous page
    if (e.target.closest('#prev-page')) {
        if (currentAuditPage > 1) {
            goToPage(currentAuditPage - 1);
        }
    }

    // Next page
    if (e.target.closest('#next-page')) {
        const totalPages = Math.ceil(currentFilteredLogs.length / auditLogsPerPage);
        if (currentAuditPage < totalPages) {
            goToPage(currentAuditPage + 1);
        }
    }
});

// Sort audit logs
function sortAuditLogs(column) {
    if (currentSortColumn === column) {
        // Toggle direction if same column
        currentSortDirection = currentSortDirection === 'asc' ? 'desc' : 'asc';
    } else {
        // New column, default to ascending
        currentSortColumn = column;
        currentSortDirection = 'asc';
    }

    currentFilteredLogs.sort((a, b) => {
        let aValue, bValue;

        switch (column) {
            case 'timestamp':
                aValue = new Date(a.timestamp);
                bValue = new Date(b.timestamp);
                break;
            case 'eventType':
                aValue = a.eventType.toLowerCase();
                bValue = b.eventType.toLowerCase();
                break;
            case 'user':
                aValue = a.user.toLowerCase();
                bValue = b.user.toLowerCase();
                break;
            case 'description':
                aValue = a.description.toLowerCase();
                bValue = b.description.toLowerCase();
                break;
            case 'ipAddress':
                aValue = a.ipAddress;
                bValue = b.ipAddress;
                break;
            default:
                return 0;
        }

        if (aValue < bValue) return currentSortDirection === 'asc' ? -1 : 1;
        if (aValue > bValue) return currentSortDirection === 'asc' ? 1 : -1;
        return 0;
    });

    // Update sort indicators
    updateSortIndicators(column, currentSortDirection);

    // Reset to first page and display
    currentAuditPage = 1;
    displayAuditLogs(currentAuditPage);
}

// Update sort indicators in table headers
function updateSortIndicators(column, direction) {
    // Remove all sort indicators
    const headers = document.querySelectorAll('#audit-logs-table th');
    headers.forEach(header => {
        header.classList.remove('sort-asc', 'sort-desc');
        const existingIcon = header.querySelector('.sort-icon');
        if (existingIcon) {
            existingIcon.remove();
        }
    });

    // Add indicator to current sorted column
    const currentHeader = document.querySelector(`#audit-logs-table th[data-column="${column}"]`);
    if (currentHeader) {
        currentHeader.classList.add(direction === 'asc' ? 'sort-asc' : 'sort-desc');
        const sortIcon = document.createElement('i');
        sortIcon.className = `fas fa-${direction === 'asc' ? 'arrow-up' : 'arrow-down'} sort-icon`;
        sortIcon.style.marginLeft = '5px';
        currentHeader.appendChild(sortIcon);
    }
}

// =============================================
// SEARCH FUNCTIONALITY
// =============================================

// Perform search across all audit logs
function performSearch(searchTerm) {
    if (!searchTerm.trim()) {
        // If search is empty, show all logs
        currentFilteredLogs = [...allAuditLogs];
    } else {
        const searchLower = searchTerm.toLowerCase();

        currentFilteredLogs = allAuditLogs.filter(log => {
            // Search in multiple fields
            return (
                (log.user && log.user.toLowerCase().includes(searchLower)) ||
                (log.eventType && log.eventType.toLowerCase().includes(searchLower)) ||
                (log.description && log.description.toLowerCase().includes(searchLower)) ||
                (log.ipAddress && log.ipAddress.includes(searchLower)) ||
                (log.timestamp && log.timestamp.toLowerCase().includes(searchLower)) ||
                (log.details && log.details.method && log.details.method.toLowerCase().includes(searchLower)) ||
                (log.details && log.details.route && log.details.route.toLowerCase().includes(searchLower))
            );
        });
    }

    // Apply current event type filter if any
    const eventType = eventTypeFilter ? eventTypeFilter.value : 'all';
    if (eventType !== 'all') {
        currentFilteredLogs = currentFilteredLogs.filter(log => log.eventType === eventType);
    }

    // Reset to first page and display results
    currentAuditPage = 1;
    displayAuditLogs(currentAuditPage);

    // Refresh the user activity chart with filtered data
    refreshUserActivityChart();

    // Show search results notification
    const searchMessage = searchTerm.trim()
        ? `Found ${currentFilteredLogs.length} log entries matching "${searchTerm}"`
        : `Showing all ${currentFilteredLogs.length} log entries`;
    showNotification(searchMessage, 'success');
}

// Debounced search function to prevent too many requests
const debouncedSearch = debounce(function(searchTerm) {
    performSearch(searchTerm);
}, 300);

// =============================================
// CORE FUNCTIONALITY
// =============================================

// Toggle sidebar on mobile
const menuToggle = document.getElementById('menu-toggle');
const sidebar = document.getElementById('sidebar');
const overlay = document.getElementById('sidebar-overlay');

if (menuToggle && sidebar && overlay) {
    menuToggle.addEventListener('click', function() {
        sidebar.classList.toggle('active');
        overlay.classList.toggle('active');
    });

    overlay.addEventListener('click', function() {
        sidebar.classList.remove('active');
        overlay.classList.remove('active');
    });
}

// User dropdown functionality
const userInfo = document.getElementById('user-info');
const userDropdown = document.getElementById('user-dropdown');

if (userInfo && userDropdown) {
    userInfo.addEventListener('click', function(e) {
        e.stopPropagation();
        userDropdown.classList.toggle('active');
    });

    // Close dropdown when clicking elsewhere
    document.addEventListener('click', function(e) {
        if (userDropdown.classList.contains('active') && !e.target.closest('#user-info')) {
            userDropdown.classList.remove('active');
        }
    });

    // Close dropdown when pressing Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && userDropdown.classList.contains('active')) {
            userDropdown.classList.remove('active');
        }
    });
}

// Navigation functionality
const menuItems = document.querySelectorAll('.nav-menu li');
const contentSections = document.querySelectorAll('.content-section');
const toggleBtn = document.getElementById('toggle-view-btn');
const viewToggle = document.querySelector('.view-toggle');

// Function to change active navigation and content
function setActiveNav(target) {
    // Update navigation active state
    menuItems.forEach(item => {
        if (item.getAttribute('data-target') === target) {
            item.classList.add('active');
        } else {
            item.classList.remove('active');
        }
    });

    // Update content sections
    contentSections.forEach(section => {
        if (section.id === target) {
            section.classList.add('active');
        } else {
            section.classList.remove('active');
        }
    });

    // Update page title
    const activeItem = document.querySelector(`.nav-menu li[data-target="${target}"]`);
    if (activeItem) {
        const pageTitle = activeItem.querySelector('span').textContent;
        document.getElementById('page-title').textContent = pageTitle;
    }

    // Show/hide the toggle button based on whether we're in dashboard
    if (target === 'dashboard') {
        viewToggle.style.display = 'block';
    } else {
        viewToggle.style.display = 'none';
        // Reset to cards view when leaving dashboard
        showingGraphs = false;
        updateDashboardView();
    }

    // On mobile, close the sidebar after selection
    if (window.innerWidth <= 768) {
        sidebar.classList.remove('active');
        overlay.classList.remove('active');
    }
}

// Add click event to each menu item
menuItems.forEach(item => {
    item.addEventListener('click', function() {
        const target = this.getAttribute('data-target');
        setActiveNav(target);
    });
});

// Theme toggle functionality
const themeToggle = document.getElementById('theme-toggle');
if (themeToggle) {
    const themeIcon = themeToggle.querySelector('i');

    // Check for saved theme preference or respect OS preference
    const prefersDarkScheme = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
    const currentTheme = localStorage.getItem('theme');

    if (currentTheme === 'dark' || (!currentTheme && prefersDarkScheme)) {
        document.documentElement.setAttribute('data-theme', 'dark');
        themeIcon.classList.remove('fa-moon');
        themeIcon.classList.add('fa-sun');
    }

    themeToggle.addEventListener('click', function() {
        let theme = document.documentElement.getAttribute('data-theme');

        if (theme === 'dark') {
            document.documentElement.removeAttribute('data-theme');
            themeIcon.classList.remove('fa-sun');
            themeIcon.classList.add('fa-moon');
            localStorage.setItem('theme', 'light');
        } else {
            document.documentElement.setAttribute('data-theme', 'dark');
            themeIcon.classList.remove('fa-moon');
            themeIcon.classList.add('fa-sun');
            localStorage.setItem('theme', 'dark');
        }
    });
}

// Handle window resize
window.addEventListener('resize', function() {
    if (window.innerWidth > 768) {
        sidebar.classList.remove('active');
        overlay.classList.remove('active');
    }
});

// Toggle between cards and graphs (Dashboard only)
const dashboardCards = document.querySelectorAll('#dashboard .cards-container');
const dashboardTitles = document.querySelectorAll('#dashboard .section-title');
const graphsContainer = document.getElementById('graphs-container');

let showingGraphs = false;

function updateDashboardView() {
    if (showingGraphs) {
        // Hide the dashboard cards and show graphs
        dashboardCards.forEach(container => container.style.display = 'none');
        dashboardTitles.forEach(title => title.style.display = 'none');
        graphsContainer.style.display = 'grid';
        toggleBtn.innerHTML = '<i class="fas fa-table"></i> Show Data Cards';

        // Update charts when they become visible
        if (performanceChart) {
            performanceChart.update();
        }
        if (userActivityChart) {
            userActivityChart.update();
        }
    } else {
        // Show the dashboard cards and hide graphs
        dashboardCards.forEach(container => container.style.display = 'grid');
        dashboardTitles.forEach(title => title.style.display = 'flex');
        graphsContainer.style.display = 'none';
        toggleBtn.innerHTML = '<i class="fas fa-chart-bar"></i> Show Graphs';
    }
}

if (toggleBtn) {
    toggleBtn.addEventListener('click', function() {
        // Only toggle if we're in the dashboard section
        if (document.getElementById('dashboard').classList.contains('active')) {
            showingGraphs = !showingGraphs;
            updateDashboardView();
        }
    });
}

// =============================================
// CHART INITIALIZATION
// =============================================

// Initialize charts for dashboard
function initializeDashboardCharts() {
    const performanceCtx = document.getElementById('performanceChart');
    if (performanceCtx) {
        performanceChart = new Chart(performanceCtx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [
                    {
                        label: 'CPU Usage (%)',
                        data: [45, 48, 42, 50, 55, 60, 65, 62, 58, 52, 48, 42],
                        borderColor: '#008C45',
                        backgroundColor: 'rgba(0, 140, 69, 0.1)',
                        tension: 0.3,
                        fill: true
                    },
                    {
                        label: 'Memory Usage (%)',
                        data: [60, 62, 58, 55, 62, 65, 70, 68, 65, 62, 60, 58],
                        borderColor: '#2196F3',
                        backgroundColor: 'rgba(33, 150, 243, 0.1)',
                        tension: 0.3,
                        fill: true
                    },
                    {
                        label: 'Disk Usage (%)',
                        data: [40, 42, 45, 48, 50, 52, 55, 53, 50, 48, 45, 42],
                        borderColor: '#4CAF50',
                        backgroundColor: 'rgba(76, 175, 80, 0.1)',
                        tension: 0.3,
                        fill: true
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    title: {
                        display: true,
                        text: 'System Performance Trends 2023'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100,
                        title: {
                            display: true,
                            text: 'Percentage'
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Month'
                        }
                    }
                }
            }
        });
    }

    const userActivityCtx = document.getElementById('userActivityChart');
    if (userActivityCtx) {
        // Initialize with empty data - will be populated when audit logs are loaded
        userActivityChart = new Chart(userActivityCtx, {
            type: 'bar',
            data: {
                labels: [],
                datasets: [
                    {
                        label: 'User Activities',
                        data: [],
                        backgroundColor: 'rgba(0, 140, 69, 0.7)',
                    },
                    {
                        label: 'Unique Users',
                        data: [],
                        backgroundColor: 'rgba(33, 150, 243, 0.7)',
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    title: {
                        display: true,
                        text: 'User Activity Overview (Last 30 Days)'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Number of Activities'
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Date'
                        }
                    }
                }
            }
        });
    }
}

// Function to update user activity chart with audit log data
function updateUserActivityChart(auditLogs) {
    if (!userActivityChart) return;

    // Get last 30 days of data
    const last30Days = [];
    for (let i = 29; i >= 0; i--) {
        const date = new Date();
        date.setDate(date.getDate() - i);
        last30Days.push(date.toISOString().split('T')[0]);
    }

    // Count activities per day
    const activitiesByDay = {};
    const uniqueUsersByDay = {};

    last30Days.forEach(date => {
        activitiesByDay[date] = 0;
        uniqueUsersByDay[date] = new Set();
    });

    // Process audit logs
    auditLogs.forEach(log => {
        const logDate = new Date(log.timestamp).toISOString().split('T')[0];

        if (activitiesByDay.hasOwnProperty(logDate)) {
            activitiesByDay[logDate]++;

            // Count unique users (excluding 'System')
            if (log.user && log.user !== 'System') {
                uniqueUsersByDay[logDate].add(log.user);
            }
        }
    });

    // Prepare chart data
    const labels = last30Days.map(date => {
        const d = new Date(date);
        return `${d.getMonth() + 1}/${d.getDate()}`;
    });

    const activityData = last30Days.map(date => activitiesByDay[date]);
    const uniqueUsersData = last30Days.map(date => uniqueUsersByDay[date].size);

    // Update the chart
    userActivityChart.data.labels = labels;
    userActivityChart.data.datasets[0].data = activityData;
    userActivityChart.data.datasets[1].data = uniqueUsersData;
    userActivityChart.update();

    console.log('User Activity Chart updated with audit log data');
}

// Refresh user activity chart when new audit logs are loaded or when filters are applied
function refreshUserActivityChart() {
    if (userActivityChart && currentFilteredLogs.length > 0) {
        updateUserActivityChart(currentFilteredLogs);
    }
}

// Initialize audit log charts
function initializeAuditLogCharts() {
    // Chart initialization code would go here
}

// Initialize system health charts
function initializeSystemHealthCharts() {
    // Chart initialization code would go here
}

// =============================================
// NOTIFICATION SYSTEM
// =============================================

// Notification function
function showNotification(message, type = 'info') {
    const toast = document.getElementById('notification-toast');
    const messageEl = document.getElementById('notification-message');

    if (!toast || !messageEl) return;

    messageEl.textContent = message;

    // Set color based on type
    if (type === 'error') {
        toast.style.borderLeftColor = '#F44336';
        toast.querySelector('i').style.color = '#F44336';
    } else if (type === 'success') {
        toast.style.borderLeftColor = '#4CAF50';
        toast.querySelector('i').style.color = '#4CAF50';
    } else if (type === 'warning') {
        toast.style.borderLeftColor = '#FF9800';
        toast.querySelector('i').style.color = '#FF9800';
    } else {
        toast.style.borderLeftColor = '#008C45';
        toast.querySelector('i').style.color = '#008C45';
    }

    toast.classList.add('show');

    // Hide after 5 seconds
    setTimeout(() => {
        toast.classList.remove('show');
    }, 5000);
}

// =============================================
// AUDIT LOGS FUNCTIONALITY
// =============================================

// Modal functionality
const auditLogModal = document.getElementById('audit-log-modal');
const modalClose = document.getElementById('modal-close');
const modalBody = document.getElementById('modal-body');

// View log details
document.addEventListener('click', function(e) {
    if (e.target.closest('.view-log')) {
        const logId = e.target.closest('.view-log').getAttribute('data-log-id');
        showLogDetails(logId);
    }
});

// Close modal
if (modalClose) {
    modalClose.addEventListener('click', function() {
        if (auditLogModal) auditLogModal.style.display = 'none';
    });
}

// Close modal when clicking outside
window.addEventListener('click', function(e) {
    if (e.target === auditLogModal) {
        auditLogModal.style.display = 'none';
    }
});

// Show log details in modal
function showLogDetails(logId) {
    const log = currentFilteredLogs.find(item => item.id === logId);
    if (!log || !modalBody || !auditLogModal) return;

    let detailsHtml = `
        <div class="log-detail">
            <h4>Log Entry Details</h4>
            <div class="log-detail-row">
                <div class="log-detail-label">Log ID:</div>
                <div class="log-detail-value">${log.id}</div>
            </div>
            <div class="log-detail-row">
                <div class="log-detail-label">Timestamp:</div>
                <div class="log-detail-value">${log.timestamp}</div>
            </div>
            <div class="log-detail-row">
                <div class="log-detail-label">User:</div>
                <div class="log-detail-value">${log.user}</div>
            </div>
            <div class="log-detail-row">
                <div class="log-detail-label">Event Type:</div>
                <div class="log-detail-value">${log.eventType}</div>
            </div>
            <div class="log-detail-row">
                <div class="log-detail-label">IP Address:</div>
                <div class="log-detail-value">${log.ipAddress}</div>
            </div>
            <div class="log-detail-row">
                <div class="log-detail-label">Description:</div>
                <div class="log-detail-value full-width">${log.description}</div>
            </div>
    `;

    // Add detailed information based on log type
    if (log.details) {
        detailsHtml += `
            <div class="log-detail">
                <h4>Additional Details</h4>
        `;

        for (const [key, value] of Object.entries(log.details)) {
            if (typeof value === 'object') {
                detailsHtml += `
                    <div class="log-detail-row">
                        <div class="log-detail-label">${formatKey(key)}:</div>
                        <div class="log-detail-value full-width">
                            ${Object.entries(value).map(([k, v]) =>
                                `<div><strong>${formatKey(k)}:</strong> ${formatValue(v)}</div>`
                            ).join('')}
                        </div>
                    </div>
                `;
            } else {
                detailsHtml += `
                    <div class="log-detail-row">
                        <div class="log-detail-label">${formatKey(key)}:</div>
                        <div class="log-detail-value">${formatValue(value)}</div>
                    </div>
                `;
            }
        }

        detailsHtml += `</div>`;
    }

    modalBody.innerHTML = detailsHtml;
    auditLogModal.style.display = 'flex';
}

// Helper function to format object keys
function formatKey(key) {
    return key.replace(/([A-Z])/g, ' $1').replace(/^./, str => str.toUpperCase());
}

// Helper function to format values
function formatValue(value) {
    if (Array.isArray(value)) {
        return value.join(', ');
    }
    return value;
}

// Helper function to format description based on event type
function formatDescription(eventType, originalDescription) {
    // Check if we have a mapped description for this event type
    if (eventDescriptionMap[eventType]) {
        return eventDescriptionMap[eventType];
    }

    // For unknown event types, try to format them nicely
    if (eventType && typeof eventType === 'string') {
        const formattedEvent = eventType
            .replace(/_/g, ' ')
            .replace(/\b\w/g, l => l.toUpperCase());
        return `${formattedEvent} Completed`;
    }

    // Fallback to original description
    return originalDescription;
}

// =============================================
// AUDIT LOGS FILTERING & SORTING
// =============================================

const logSearch = document.getElementById('log-search');
const eventTypeFilter = document.getElementById('event-type-filter');
const applyFiltersBtn = document.getElementById('apply-filters');
const resetFiltersBtn = document.getElementById('reset-filters');
const refreshLogsBtn = document.getElementById('refresh-logs');
const exportLogsBtn = document.getElementById('export-logs');
const auditLogsBody = document.getElementById('audit-logs-body');

// Populate event type filter dropdown with actual event types from logs
function populateEventTypeFilter() {
    if (!eventTypeFilter) return;

    // Clear existing options except the first one
    while (eventTypeFilter.options.length > 1) {
        eventTypeFilter.remove(1);
    }

    // Add event types from the actual audit logs
    const sortedEventTypes = Array.from(availableEventTypes).sort();
    sortedEventTypes.forEach(eventType => {
        const option = document.createElement('option');
        option.value = eventType;
        option.textContent = eventType.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
        eventTypeFilter.appendChild(option);
    });
}

// Add click handlers for sortable headers
document.addEventListener('DOMContentLoaded', function() {
    const sortableHeaders = document.querySelectorAll('#audit-logs-table th[data-column]');
    sortableHeaders.forEach(header => {
        header.style.cursor = 'pointer';
        header.addEventListener('click', function() {
            const column = this.getAttribute('data-column');
            sortAuditLogs(column);
        });
    });

    // Add event listener for search input
    if (logSearch) {
        logSearch.addEventListener('input', function(e) {
            const searchTerm = e.target.value;
            debouncedSearch(searchTerm);
        });

        // Add clear search functionality
        logSearch.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                logSearch.value = '';
                performSearch('');
            }
        });
    }
});

// Apply filters
if (applyFiltersBtn) {
    applyFiltersBtn.addEventListener('click', function() {
        filterLogs();
    });
}

// Reset filters
if (resetFiltersBtn) {
    resetFiltersBtn.addEventListener('click', function() {
        if (logSearch) logSearch.value = '';
        if (eventTypeFilter) eventTypeFilter.value = 'all';
        performSearch('');
        showNotification('Filters reset successfully', 'success');
    });
}

// Refresh logs
if (refreshLogsBtn) {
    refreshLogsBtn.addEventListener('click', function() {
        loadAuditLogs();
        showNotification('Audit logs refreshed', 'success');
    });
}

// Export logs
if (exportLogsBtn) {
    exportLogsBtn.addEventListener('click', function() {
        exportLogs();
    });
}

// Filter logs based on criteria
function filterLogs() {
    const searchTerm = logSearch ? logSearch.value : '';
    const eventType = eventTypeFilter ? eventTypeFilter.value : 'all';

    // Start with all logs
    currentFilteredLogs = [...allAuditLogs];

    // Apply event type filter
    if (eventType !== 'all') {
        currentFilteredLogs = currentFilteredLogs.filter(log => log.eventType === eventType);
    }

    // Apply search filter if there's a search term
    if (searchTerm.trim()) {
        const searchLower = searchTerm.toLowerCase();
        currentFilteredLogs = currentFilteredLogs.filter(log => {
            return (
                (log.user && log.user.toLowerCase().includes(searchLower)) ||
                (log.eventType && log.eventType.toLowerCase().includes(searchLower)) ||
                (log.description && log.description.toLowerCase().includes(searchLower)) ||
                (log.ipAddress && log.ipAddress.includes(searchLower)) ||
                (log.timestamp && log.timestamp.toLowerCase().includes(searchLower)) ||
                (log.details && log.details.method && log.details.method.toLowerCase().includes(searchLower)) ||
                (log.details && log.details.route && log.details.route.toLowerCase().includes(searchLower))
            );
        });
    }

    // Reset to first page and display
    currentAuditPage = 1;
    displayAuditLogs(currentAuditPage);

    // Refresh the user activity chart with filtered data
    refreshUserActivityChart();

    showNotification(`Found ${currentFilteredLogs.length} log entries matching your criteria`, 'success');
}

// Export logs functionality
function exportLogs() {
    // Create CSV content
    let csvContent = "Timestamp,User,Event Type,Description,IP Address\n";

    currentFilteredLogs.forEach(log => {
        const row = [
            `"${log.timestamp}"`,
            `"${log.user}"`,
            `"${log.eventType}"`,
            `"${log.description}"`,
            `"${log.ipAddress}"`
        ];
        csvContent += row.join(',') + '\n';
    });

    // Create and download file
    const blob = new Blob([csvContent], { type: 'text/csv' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = `audit-logs-${new Date().toISOString().split('T')[0]}.csv`;
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    window.URL.revokeObjectURL(url);

    showNotification(`Exported ${currentFilteredLogs.length} log entries to CSV`, 'success');
}

// =============================================
// SYSTEM MONITORING
// =============================================

// Uptime monitoring
async function fetchUptime() {
    try {
        const response = await fetch('/api/uptime');
        const data = await response.json();

        const uptimeValue = document.getElementById('uptime-value');
        const uptimeTrend = document.getElementById('uptime-trend');

        if (uptimeValue) uptimeValue.textContent = data.uptime_formatted;
        if (uptimeTrend) uptimeTrend.textContent = 'Last updated: ' + new Date().toLocaleTimeString();
    } catch (error) {
        console.error('Error fetching uptime:', error);
        const uptimeValue = document.getElementById('uptime-value');
        if (uptimeValue) uptimeValue.textContent = 'Error';
    }
}

// User stats monitoring
async function fetchUserStats() {
    try {
        const res = await fetch('/user-stats', { cache: 'no-store' });
        if (!res.ok) return;

        const data = await res.json();
        const activeUsers = document.getElementById('activeUsers');
        const onlineUsers = document.getElementById('onlineUsers');

        if (activeUsers) activeUsers.textContent = data.activeUsers ?? 0;
        if (onlineUsers) onlineUsers.textContent = data.onlineUsers ?? 0;
    } catch (err) {
        console.error('Error fetching user stats:', err);
    }
}

// Database stats monitoring
async function fetchDatabaseStats() {
    try {
        const res = await fetch('/db-stats', { cache: 'no-store' });
        if (!res.ok) return;
        const data = await res.json();
        if (data.error) return console.error(data.error);

        const dbSize = document.getElementById('dbSize');
        const dbUsageFill = document.getElementById('dbUsageFill');
        const dbDetails = document.getElementById('dbDetails');

        if (dbSize) dbSize.textContent = data.dataSize;
        if (dbUsageFill) {
            dbUsageFill.style.width = data.utilization + '%';
            dbUsageFill.title = 'Utilization: ' + data.utilization + '%';
        }
        if (dbDetails) {
            dbDetails.textContent = `Storage: ${data.storageSize} | Indexes: ${data.indexSize}`;
        }
    } catch (err) {
        console.error('Error fetching DB stats:', err);
    }
}

// System alerts monitoring
async function loadAlerts() {
    try {
        const controller = new AbortController();
        const timeout = setTimeout(() => controller.abort(), 5000);

        const res = await fetch('/api/system-alerts', {
            method: 'GET',
            cache: 'no-store',
            signal: controller.signal
        });

        clearTimeout(timeout);

        if (!res.ok) throw new Error('HTTP ' + res.status);

        const data = await res.json();

        // Accept multiple naming styles for flexibility
        const total = data.total ?? data.totalAlerts ?? 0;
        const warnings = data.warnings ?? data.warningCount ?? 0;
        const critical = data.critical ?? data.criticalCount ?? 0;

        const countEl = document.getElementById('alert-count');
        const detailsEl = document.getElementById('alert-details');

        if (countEl) countEl.textContent = total;
        if (detailsEl) detailsEl.textContent = `${warnings} warnings, ${critical} critical`;
    } catch (err) {
        if (err.name === 'AbortError') {
            console.warn('⏳ System alerts request timed out.');
            const detailsEl = document.getElementById('alert-details');
            if (detailsEl) detailsEl.textContent = 'Request timed out';
        } else {
            console.error('🚨 Error loading alerts:', err);
            const detailsEl = document.getElementById('alert-details');
            if (detailsEl) detailsEl.textContent = 'Error loading alerts';
        }
        const countEl = document.getElementById('alert-count');
        if (countEl) countEl.textContent = '!';
    }
}

// =============================================
// SIMPLE USER MANAGER
// =============================================

class UserManager {
    constructor() {
        this.init();
    }

    init() {
        // User data is already loaded server-side, just setup dropdown
        console.log('UserManager initialized - Using server-side authentication');
    }
}

// =============================================
// UTILITY FUNCTIONS
// =============================================

function showComingSoon(feature) {
    alert(`${feature} feature is coming soon!`);
    // Close dropdown after clicking
    const userDropdown = document.getElementById('user-dropdown');
    if (userDropdown) {
        userDropdown.classList.remove('active');
    }
}

// Debounce function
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

// =============================================
// INITIALIZATION
// =============================================

// Initialize the page
function initializePage() {
    setActiveNav('dashboard');
    initializeDashboardCharts();
    initializeAuditLogCharts();
    initializeSystemHealthCharts();
    initializeBackupMonitoring(); // Add backup monitoring

    // Initialize audit logs
    loadAuditLogs();

    // Initialize view toggle visibility
    if (viewToggle) viewToggle.style.display = 'block';

    // Initialize monitoring
    fetchUptime();
    fetchUserStats();
    fetchDatabaseStats();
    loadAlerts();
    loadApiCount();

    // Start periodic updates
    setInterval(fetchUptime, 60000);
    setInterval(fetchUserStats, 60000);
    setInterval(fetchDatabaseStats, 60000);
    setInterval(loadAlerts, 60000);
    setInterval(loadApiCount, 60000);

    console.log('Super Admin Dashboard initialized successfully');
}

// Initialize the page when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    initializePage();
    window.userManager = new UserManager();
});

// API Count
function loadApiCount() {
    fetch('/stats/api-count')
        .then(res => res.json())
        .then(data => {
            document.getElementById('api-count').innerText =
                data.count.toLocaleString();
        })
        .catch(() => {
            document.getElementById('api-count').innerText = "Error";
        });
}

// Load Audit Logs from API and update user activity chart
function loadAuditLogs() {
    fetch('/audit-logs/list')
        .then(res => res.json())
        .then(data => {
            // Clear the available event types set
            availableEventTypes.clear();

            // Transform API data to match our expected format
            allAuditLogs = data.map(log => {
                const eventType = log.type || 'System Event';
                const originalDescription = `${log.method} ${log.route}`;
                const formattedDescription = formatDescription(eventType, originalDescription);

                // Add event type to available types
                availableEventTypes.add(eventType);

                return {
                    id: log.id.toString(),
                    timestamp: new Date(log.timestamp).toLocaleString(),
                    user: log.email || 'System',
                    eventType: eventType,
                    description: formattedDescription,
                    ipAddress: log.ip || 'N/A',
                    details: {
                        method: log.method,
                        route: log.route,
                        userAgent: log.user_agent || 'N/A',
                        status: log.status,
                        responseTime: log.response_time ? `${log.response_time}ms` : 'N/A',
                        originalDescription: originalDescription
                    }
                };
            });

            // Set current filtered logs to all logs initially
            currentFilteredLogs = [...allAuditLogs];

            // Populate event type filter with actual event types from logs
            populateEventTypeFilter();

            // Update user activity chart with audit log data
            updateUserActivityChart(allAuditLogs);

            // Reset to first page and display
            currentAuditPage = 1;
            displayAuditLogs(currentAuditPage);
            showNotification(`Loaded ${currentFilteredLogs.length} audit log entries`, 'success');
        })
        .catch(error => {
            console.error('Error loading audit logs:', error);
            showNotification('Error loading audit logs', 'error');
            allAuditLogs = [];
            currentFilteredLogs = [];
            displayAuditLogs(1);
        });
}


// Security monitoring functions
// Load security status
function loadSecurityStatus() {
    fetch('/security/status')
        .then(res => res.json())
        .then(data => {
            if (data.success) updateSecurityCard(data);
            else throw new Error(data.message);
        })
        .catch(err => {
            console.error('Error loading security status:', err);
            updateSecurityCard({
                securityRisk: 0,
                lastScan: 'Error',
                message: 'Unable to load security status'
            });
        });
}

// Update card
function updateSecurityCard(data) {
    const card = document.querySelector('#security-card');
    if (!card) return;

    card.querySelector('.card-value').textContent = data.securityRisk;
    card.querySelector('.card-trend').textContent = `Last scan: ${data.lastScan}`;
    card.querySelector('.health-value').textContent = data.message;

    const indicator = card.querySelector('.status-indicator');
    if (indicator) {
        indicator.className = 'status-indicator';
        if (data.securityRisk === 0) indicator.classList.add('status-online');
        else if (data.securityRisk <= 5) indicator.classList.add('status-warning');
        else indicator.classList.add('status-offline');
    }

    card.style.borderLeft = `4px solid ${
        data.securityRisk === 0 ? '#4CAF50' :
        data.securityRisk <= 5 ? '#FF9800' : '#F44336'
    }`;

    window.highRiskUsers = data.highRiskUsers || [];
    console.log('High-risk users:', window.highRiskUsers);
}

// Show logs modal
function showSecurityLogs() {
    const modal = document.getElementById('audit-log-modal');
    const body = document.getElementById('modal-body');
    if (!modal || !body) return;

    body.innerHTML = `<div style="text-align:center;padding:2rem;">
        <i class="fas fa-spinner fa-spin"></i> Loading security logs...
    </div>`;
    modal.style.display = 'flex';

    fetch('/security/logs')
        .then(res => res.json())
        .then(data => {
            if (data.success) displaySecurityLogsModal(data.logs);
            else throw new Error(data.message);
        })
        .catch(err => {
            body.innerHTML = `<div style="text-align:center;padding:2rem;color:#F44336;">
                <i class="fas fa-exclamation-triangle"></i>
                <p>Unable to load security logs</p>
                <small>${err.message}</small>
            </div>`;
        });
}

// Display logs in modal
function displaySecurityLogsModal(logs) {
    const body = document.getElementById('modal-body');
    if (!logs || logs.length === 0) {
        body.innerHTML = `<div style="text-align:center;padding:2rem;">
            <i class="fas fa-check-circle" style="color:#4CAF50;font-size:2rem;"></i>
            <h4>No Security Threats</h4>
            <p>No failed login attempts detected in the last 24 hours.</p>
        </div>`;
        return;
    }

    let html = `<div class="log-detail">
        <h4><i class="fas fa-shield-alt"></i> Failed Login Attempts (Last 24h)</h4>
        <p>Total failed attempts: <strong>${logs.length}</strong></p>
    </div>
    <div class="report-table-container">
        <table class="report-table">
            <thead>
                <tr>
                    <th>Timestamp</th>
                    <th>Email</th>
                    <th>IP Address</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>`;

    logs.forEach(l => {
        html += `<tr>
            <td>${l.timestamp}</td>
            <td><strong>${l.email || 'N/A'}</strong></td>
            <td>${l.ip || 'N/A'}</td>
            <td><span class="badge badge-warning">${l.status}</span></td>
        </tr>`;
    });

    html += `</tbody></table></div>`;
    body.innerHTML = html;
}

// Refresh button
document.getElementById('refresh-security')?.addEventListener('click', e => {
    e.preventDefault();
    loadSecurityStatus();
});

// Auto-load on page load
document.addEventListener('DOMContentLoaded', () => {
    loadSecurityStatus();
    setInterval(loadSecurityStatus, 120000); // refresh every 2 min
});


    </script>
</body>
</html>
