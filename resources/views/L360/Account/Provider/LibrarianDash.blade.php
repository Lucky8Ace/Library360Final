<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FEU Library Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/LibDash.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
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
            <i class="fas fa-book-reader"></i>
            <h1><span>Library360</span></h1>
        </div>

        <nav class="nav-menu">
            <h3>Main Navigation</h3>
            <ul>
                <li class="active" data-target="dashboard"><a href="#"><i class="fas fa-tachometer-alt"></i> <span>Dashboard</span></a></li>
                <li data-target="system"><a href="#"><i class="fas fa-cog"></i> <span>System Management</span></a></li>
                <li data-target="transaction"><a href="#"><i class="fas fa-exchange-alt"></i> <span>Transaction</span></a></li>
                <li data-target="news"><a href="#"><i class="fas fa-newspaper"></i> <span>News & Events</span></a></li>
                <li data-target="search"><a href="#"><i class="fas fa-search"></i> <span>OPAC</span></a></li>
                <li data-target="mylibrary"><a href="#"><i class="fas fa-book-reader"></i> <span>My Library</span></a></li>
                <li data-target="messages"><a href="#"><i class="fas fa-comments"></i> <span>Messages</span></a></li>
                <li data-target="shelves"><a href="#"><i class="fas fa-book"></i> <span>My Shelves</span></a></li>
                <li data-target="guide"><a href="#"><i class="fas fa-info-circle"></i> <span>Guide</span></a></li>
            </ul>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <div class="header">
            <h2 id="page-title">Library Dashboard</h2>
            <div class="user-info" id="user-info">
                <img src="https://ui-avatars.com/api/?name=Maria+Santos&background=008C45&color=fff" alt="Maria Santos">
                <div class="user-details">
                    <h4>Maria Santos</h4>
                    <p>Senior Librarian</p>
                </div>

                <!-- User dropdown menu -->
                <div class="user-dropdown" id="user-dropdown">
                    <ul>
                        <li>
                            <a href="#">
                                <i class="fas fa-user-edit"></i>
                                Edit Profile
                            </a>
                        </li>
                        <li>
                            <a href="#">
                                <i class="fas fa-sign-out-alt"></i>
                                Sign Out
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Dashboard Content -->
        <div id="dashboard" class="content-section active">
            <h3 class="section-title">
                <i class="fas fa-calendar-day"></i>Today's Data
            </h3>
            <div class="cards-container">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Reserved Resources</h3>
                        <div class="card-icon">
                            <i class="fas fa-bookmark"></i>
                        </div>
                    </div>
                    <div class="card-value">42</div>
                    <div class="card-trend">+12% from yesterday</div>
                    <div class="card-footer">
                        <a href="#" class="more-info">Details <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Borrowed Resources</h3>
                        <div class="card-icon">
                            <i class="fas fa-book"></i>
                        </div>
                    </div>
                    <div class="card-value">128</div>
                    <div class="card-trend">+8% from yesterday</div>
                    <div class="card-footer">
                        <a href="#" class="more-info">Details <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Returned Resources</h3>
                        <div class="card-icon">
                            <i class="fas fa-undo-alt"></i>
                        </div>
                    </div>
                    <div class="card-value">96</div>
                    <div class="card-trend">-5% from yesterday</div>
                    <div class="card-footer">
                        <a href="#" class="more-info">Details <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Violations</h3>
                        <div class="card-icon">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                    </div>
                    <div class="card-value">7</div>
                    <div class="card-trend">+2 today</div>
                    <div class="card-footer">
                        <a href="#" class="more-info">Details <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>

            <h3 class="section-title">
                <i class="fas fa-database"></i>All Data
            </h3>
            <div class="cards-container">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Reserved Resources</h3>
                        <div class="card-icon">
                            <i class="fas fa-bookmark"></i>
                        </div>
                    </div>
                    <div class="card-value">1,254</div>
                    <div class="card-trend">+15% from last month</div>
                    <div class="card-footer">
                        <a href="#" class="more-info">Details <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Borrowed Resources</h3>
                        <div class="card-icon">
                            <i class="fas fa-book"></i>
                        </div>
                    </div>
                    <div class="card-value">3,842</div>
                    <div class="card-trend">+22% from last month</div>
                    <div class="card-footer">
                        <a href="#" class="more-info">Details <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Returned Resources</h3>
                        <div class="card-icon">
                            <i class="fas fa-undo-alt"></i>
                        </div>
                    </div>
                    <div class="card-value">3,521</div>
                    <div class="card-trend">+18% from last month</div>
                    <div class="card-footer">
                        <a href="#" class="more-info">Details <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Violations</h3>
                        <div class="card-icon">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                    </div>
                    <div class="card-value">84</div>
                    <div class="card-trend">-5% from last month</div>
                    <div class="card-footer">
                        <a href="#" class="more-info">Details <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>

        <!-- System Management Content -->
        <div id="system" class="content-section">
            <h3 class="section-title">
                <i class="fas fa-cog"></i>System Configuration
            </h3>
            <div class="circular-cards-container">
                <div class="circular-card">
                    <div class="circle">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3>Patron Management</h3>
                    <p>Manage user accounts, permissions, and patron categories</p>
                </div>

                <div class="circular-card">
                    <div class="circle">
                        <i class="fas fa-exchange-alt"></i>
                    </div>
                    <h3>Circulation Policies</h3>
                    <p>Configure loan periods, renewal rules, and hold policies</p>
                </div>

                <div class="circular-card">
                    <div class="circle">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <h3>Fine Management</h3>
                    <p>Set up fine calculations and payment methods</p>
                </div>

                <div class="circular-card">
                    <div class="circle">
                        <i class="fas fa-book"></i>
                    </div>
                    <h3>Catalog Management</h3>
                    <p>Manage bibliographic records and item types</p>
                </div>
            </div>

            <h3 class="section-title">
                <i class="fas fa-database"></i>System Operations
            </h3>
            <div class="circular-cards-container">
                <div class="circular-card">
                    <div class="circle">
                        <i class="fas fa-database"></i>
                    </div>
                    <h3>System Backup</h3>
                    <p>Schedule and perform database backups</p>
                </div>

                <div class="circular-card">
                    <div class="circle">
                        <i class="fas fa-sliders-h"></i>
                    </div>
                    <h3>System Preferences</h3>
                    <p>Configure global system settings and parameters</p>
                </div>

                <div class="circular-card">
                    <div class="circle">
                        <i class="fas fa-search"></i>
                    </div>
                    <h3>OPAC Configuration</h3>
                    <p>Customize the public catalog interface</p>
                </div>

                <div class="circular-card">
                    <div class="circle">
                        <i class="fas fa-chart-bar"></i>
                    </div>
                    <h3>Reports & Statistics</h3>
                    <p>Generate custom reports and analyze usage</p>
                </div>
            </div>

            <h3 class="section-title">
                <i class="fas fa-tools"></i>Advanced Settings
            </h3>
            <div class="circular-cards-container">
                <div class="circular-card">
                    <div class="circle">
                        <i class="fas fa-server"></i>
                    </div>
                    <h3>Z39.50 Setup</h3>
                    <p>Configure federated searching settings</p>
                </div>

                <div class="circular-card">
                    <div class="circle">
                        <i class="fas fa-code"></i>
                    </div>
                    <h3>API & Integration</h3>
                    <p>Manage API access and third-party integrations</p>
                </div>

                <div class="circular-card">
                    <div class="circle">
                        <i class="fas fa-clipboard-list"></i>
                    </div>
                    <h3>Logs & Auditing</h3>
                    <p>View system logs and track user activities</p>
                </div>

                <div class="circular-card">
                    <div class="circle">
                        <i class="fas fa-wrench"></i>
                    </div>
                    <h3>Tools & Utilities</h3>
                    <p>Access system maintenance tools</p>
                </div>
            </div>
        </div>

        <!-- Transaction Content -->
        <div id="transaction" class="content-section">
            <h3 class="section-title">
                <i class="fas fa-exchange-alt"></i>Transaction Management
            </h3>

            <div class="cards-container">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Check-out Transactions</h3>
                        <div class="card-icon">
                            <i class="fas fa-arrow-right"></i>
                        </div>
                    </div>
                    <div class="card-value">158</div>
                    <div class="card-trend">Today's transactions</div>
                    <div class="card-footer">
                        <a href="#" class="more-info">View All <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Check-in Transactions</h3>
                        <div class="card-icon">
                            <i class="fas fa-arrow-left"></i>
                        </div>
                    </div>
                    <div class="card-value">124</div>
                    <div class="card-trend">Today's transactions</div>
                    <div class="card-footer">
                        <a href="#" class="more-info">View All <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Renewals</h3>
                        <div class="card-icon">
                            <i class="fas fa-sync-alt"></i>
                        </div>
                    </div>
                    <div class="card-value">42</div>
                    <div class="card-trend">Today's renewals</div>
                    <div class="card-footer">
                        <a href="#" class="more-info">View All <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Holds Processed</h3>
                        <div class="card-icon">
                            <i class="fas fa-tasks"></i>
                        </div>
                    </div>
                    <div class="card-value">27</div>
                    <div class="card-trend">Today's holds</div>
                    <div class="card-footer">
                        <a href="#" class="more-info">View All <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>

            <h3 class="section-title">
                <i class="fas fa-list"></i>Recent Transactions
            </h3>

            <table class="data-table">
                <thead>
                    <tr>
                        <th>Patron</th>
                        <th>Resource</th>
                        <th>Type</th>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Juan Dela Cruz</td>
                        <td>Introduction to Programming</td>
                        <td>Check-out</td>
                        <td>Oct 12, 2023</td>
                        <td>Active</td>
                    </tr>
                    <tr>
                        <td>Maria Santos</td>
                        <td>Data Structures & Algorithms</td>
                        <td>Renewal</td>
                        <td>Oct 11, 2023</td>
                        <td>Active</td>
                    </tr>
                    <tr>
                        <td>James Garcia</td>
                        <td>Database Systems</td>
                        <td>Return</td>
                        <td>Oct 10, 2023</td>
                        <td>Completed</td>
                    </tr>
                    <tr>
                        <td>Anna Reyes</td>
                        <td>Web Development Basics</td>
                        <td>Check-out</td>
                        <td>Oct 10, 2023</td>
                        <td>Active</td>
                    </tr>
                    <tr>
                        <td>Michael Ocampo</td>
                        <td>Network Security</td>
                        <td>Hold</td>
                        <td>Oct 9, 2023</td>
                        <td>Pending</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- News & Events Content -->
        <div id="news" class="content-section">
            <h3 class="section-title">
                <i class="fas fa-newspaper"></i>News & Events
            </h3>

            <div class="cards-container">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Upcoming Events</h3>
                        <div class="card-icon">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                    </div>
                    <div class="card-value">5</div>
                    <div class="card-trend">This month</div>
                    <div class="card-footer">
                        <a href="#" class="more-info">View All <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">News Articles</h3>
                        <div class="card-icon">
                            <i class="fas fa-newspaper"></i>
                        </div>
                    </div>
                    <div class="card-value">12</div>
                    <div class="card-trend">Published this month</div>
                    <div class="card-footer">
                        <a href="#" class="more-info">View All <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>

            <h3 class="section-title">
                <i class="fas fa-calendar-check"></i>Upcoming Events
            </h3>

            <div class="cards-container">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Library Orientation</h3>
                        <div class="card-icon">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                    <p><strong>Date:</strong> October 15, 2023</p>
                    <p><strong>Time:</strong> 10:00 AM - 12:00 PM</p>
                    <p><strong>Location:</strong> Main Library Hall</p>
                    <div class="card-footer">
                        <a href="#" class="more-info">Details <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Author Talk: Local Writers</h3>
                        <div class="card-icon">
                            <i class="fas fa-microphone"></i>
                        </div>
                    </div>
                    <p><strong>Date:</strong> October 22, 2023</p>
                    <p><strong>Time:</strong> 2:00 PM - 4:00 PM</p>
                    <p><strong>Location:</strong> Conference Room A</p>
                    <div class="card-footer">
                        <a href="#" class="more-info">Details <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Research Workshop</h3>
                        <div class="card-icon">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                    </div>
                    <p><strong>Date:</strong> October 28, 2023</p>
                    <p><strong>Time:</strong> 9:00 AM - 11:00 AM</p>
                    <p><strong>Location:</strong> Computer Lab 3</p>
                    <div class="card-footer">
                        <a href="#" class="more-info">Details <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>

        <!-- OPAC Search Content -->
        <div id="search" class="content-section">
            <h3 class="section-title">
                <i class="fas fa-search"></i>OPAC Links
            </h3>

            <div class="search-container">
                <input type="text" class="search-input" placeholder="Search for books, articles, journals...">
                <button class="btn btn-primary">Search</button>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Advanced Search</h3>
                </div>
                <div class="form-group">
                    <label for="title">Title</label>
                    <input type="text" id="title" class="form-control" placeholder="Enter title">
                </div>
                <div class="form-group">
                    <label for="author">Author</label>
                    <input type="text" id="author" class="form-control" placeholder="Enter author name">
                </div>
                <div class="form-group">
                    <label for="subject">Subject</label>
                    <input type="text" id="subject" class="form-control" placeholder="Enter subject">
                </div>
                <div class="form-group">
                    <label for="isbn">ISBN</label>
                    <input type="text" id="isbn" class="form-control" placeholder="Enter ISBN">
                </div>
                <button class="btn btn-primary">Advanced Search</button>
            </div>

            <h3 class="section-title">
                <i class="fas fa-book"></i>Popular Resources
            </h3>

            <table class="data-table">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Year</th>
                        <th>Availability</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Introduction to Programming</td>
                        <td>John Smith</td>
                        <td>2022</td>
                        <td>Available</td>
                    </tr>
                    <tr>
                        <td>Data Structures & Algorithms</td>
                        <td>Maria Johnson</td>
                        <td>2021</td>
                        <td>Available</td>
                    </tr>
                    <tr>
                        <td>Database Systems</td>
                        <td>Robert Williams</td>
                        <td>2020</td>
                        <td>Checked Out</td>
                    </tr>
                    <tr>
                        <td>Web Development Basics</td>
                        <td>Sarah Brown</td>
                        <td>2023</td>
                        <td>Available</td>
                    </tr>
                    <tr>
                        <td>Network Security</td>
                        <td>Michael Davis</td>
                        <td>2022</td>
                        <td>Available</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- My Library Content -->
        <div id="mylibrary" class="content-section">
            <h3 class="section-title">
                <i class="fas fa-book-reader"></i>My Library
            </h3>

            <div class="cards-container">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Checked Out</h3>
                        <div class="card-icon">
                            <i class="fas fa-book"></i>
                        </div>
                    </div>
                    <div class="card-value">3</div>
                    <div class="card-trend">Items currently borrowed</div>
                    <div class="card-footer">
                        <a href="#" class="more-info">View All <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">On Hold</h3>
                        <div class="card-icon">
                            <i class="fas fa-bookmark"></i>
                        </div>
                    </div>
                    <div class="card-value">2</div>
                    <div class="card-trend">Items reserved</div>
                    <div class="card-footer">
                        <a href="#" class="more-info">View All <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Fines</h3>
                        <div class="card-icon">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                    </div>
                    <div class="card-value">₱0.00</div>
                    <div class="card-trend">No outstanding fines</div>
                    <div class="card-footer">
                        <a href="#" class="more-info">View Details <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Reading History</h3>
                        <div class="card-icon">
                            <i class="fas fa-history"></i>
                        </div>
                    </div>
                    <div class="card-value">47</div>
                    <div class="card-trend">Items in history</div>
                    <div class="card-footer">
                        <a href="#" class="more-info">View History <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>

            <h3 class="section-title">
                <i class="fas fa-clock"></i>Currently Checked Out
            </h3>

            <table class="data-table">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Due Date</th>
                        <th>Renewals</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Introduction to Programming</td>
                        <td>Oct 20, 2023</td>
                        <td>1 of 2</td>
                        <td>Due in 8 days</td>
                    </tr>
                    <tr>
                        <td>Data Structures & Algorithms</td>
                        <td>Oct 25, 2023</td>
                        <td>0 of 2</td>
                        <td>Due in 13 days</td>
                    </tr>
                    <tr>
                        <td>Web Development Basics</td>
                        <td>Oct 18, 2023</td>
                        <td>2 of 2</td>
                        <td>Due in 6 days</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Messages Content -->
        <div id="messages" class="content-section">
            <h3 class="section-title">
                <i class="fas fa-comments"></i>Messages
            </h3>

            <div class="cards-container">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Inbox</h3>
                        <div class="card-icon">
                            <i class="fas fa-inbox"></i>
                        </div>
                    </div>
                    <div class="card-value">12</div>
                    <div class="card-trend">Unread: 3</div>
                    <div class="card-footer">
                        <a href="#" class="more-info">View Messages <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Sent</h3>
                        <div class="card-icon">
                            <i class="fas fa-paper-plane"></i>
                        </div>
                    </div>
                    <div class="card-value">24</div>
                    <div class="card-trend">Last 30 days</div>
                    <div class="card-footer">
                        <a href="#" class="more-info">View Sent <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>

            <h3 class="section-title">
                <i class="fas fa-inbox"></i>Recent Messages
            </h3>

            <ul class="message-list">
                <li class="message-item unread">
                    <div class="message-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="message-content">
                        <div class="message-title">Library Fine Notice</div>
                        <div class="message-preview">Your item is overdue. Please return it as soon as possible.</div>
                    </div>
                    <div class="message-time">2 hours ago</div>
                </li>
                <li class="message-item">
                    <div class="message-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="message-content">
                        <div class="message-title">Hold Available</div>
                        <div class="message-preview">Your requested item is now available for pickup.</div>
                    </div>
                    <div class="message-time">1 day ago</div>
                </li>
                <li class="message-item unread">
                    <div class="message-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="message-content">
                        <div class="message-title">Library Event Reminder</div>
                        <div class="message-pview">Reminder: Library Orientation on October 15, 2023.</div>
                    </div>
                    <div class="message-time">2 days ago</div>
                </li>
                <li class="message-item unread">
                    <div class="message-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="message-content">
                        <div class="message-title">Welcome to FEU Library</div>
                        <div class="message-preview">Thank you for registering with FEU Library System.</div>
                    </div>
                    <div class="message-time">1 week ago</div>
                </li>
            </ul>
        </div>

        <!-- My Shelves Content -->
        <div id="shelves" class="content-section">
            <h3 class="section-title">
                <i class="fas fa-book"></i>My Shelves
            </h3>

            <div class="cards-container">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Want to Read</h3>
                        <div class="card-icon">
                            <i class="fas fa-bookmark"></i>
                        </div>
                    </div>
                    <div class="card-value">8</div>
                    <div class="card-trend">Books in list</div>
                    <div class="card-footer">
                        <a href="#" class="more-info">View List <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Currently Reading</h3>
                        <div class="card-icon">
                            <i class="fas fa-book-open"></i>
                        </div>
                    </div>
                    <div class="card-value">3</div>
                    <div class="card-trend">Books in progress</div>
                    <div class="card-footer">
                        <a href="#" class="more-info">View List <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Read</h3>
                        <div class="card-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </div>
                    <div class="card-value">24</div>
                    <div class="card-trend">Books completed</div>
                    <div class="card-footer">
                        <a href="#" class="more-info">View List <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>

            <h3 class="section-title">
                <i class="fas fa-book-open"></i>Currently Reading
            </h3>

            <div class="cards-container">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Introduction to Programming</h3>
                        <div class="card-icon">
                            <i class="fas fa-book"></i>
                        </div>
                    </div>
                    <p><strong>Author:</strong> John Smith</p>
                    <p><strong>Progress:</strong> 35%</p>
                    <div class="card-footer">
                        <a href="#" class="more-info">Continue Reading <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Data Structures & Algorithms</h3>
                        <div class="card-icon">
                            <i class="fas fa-book"></i>
                        </div>
                    </div>
                    <p><strong>Author:</strong> Maria Johnson</p>
                    <p><strong>Progress:</strong> 20%</p>
                    <div class="card-footer">
                        <a href="#" class="more-info">Continue Reading <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Web Development Basics</h3>
                        <div class="card-icon">
                            <i class="fas fa-book"></i>
                        </div>
                    </div>
                    <p><strong>Author:</strong> Sarah Brown</p>
                    <p><strong>Progress:</strong> 65%</p>
                    <div class="card-footer">
                        <a href="#" class="more-info">Continue Reading <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Guide Content -->
        <div id="guide" class="content-section">
            <h3 class="section-title">
                <i class="fas fa-info-circle"></i>Library Guide
            </h3>

            <div class="cards-container">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Getting Started</h3>
                        <div class="card-icon">
                            <i class="fas fa-play-circle"></i>
                        </div>
                    </div>
                    <p>Learn how to use the library system, find resources, and manage your account.</p>
                    <div class="card-footer">
                        <a href="#" class="more-info">View Guide <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Research Help</h3>
                        <div class="card-icon">
                            <i class="fas fa-search"></i>
                        </div>
                    </div>
                    <p>Tips and tutorials for effective research using library resources.</p>
                    <div class="card-footer">
                        <a href="#" class="more-info">View Guide <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Citation Guide</h3>
                        <div class="card-icon">
                            <i class="fas fa-quote-right"></i>
                        </div>
                    </div>
                    <p>Learn how to properly cite sources in APA, MLA, Chicago, and other formats.</p>
                    <div class="card-footer">
                        <a href="#" class="more-info">View Guide <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">FAQs</h3>
                        <div class="card-icon">
                            <i class="fas fa-question-circle"></i>
                        </div>
                    </div>
                    <p>Frequently asked questions about library services and resources.</p>
                    <div class="card-footer">
                        <a href="#" class="more-info">View FAQs <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>

            <h3 class="section-title">
                <i class="fas fa-video"></i>Video Tutorials
            </h3>

            <div class="cards-container">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Basic Search</h3>
                        <div class="card-icon">
                            <i class="fas fa-play"></i>
                        </div>
                    </div>
                    <p>Learn how to perform basic searches in the library catalog.</p>
                    <div class="card-footer">
                        <a href="#" class="more-info">Watch Tutorial <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Advanced Search</h3>
                        <div class="card-icon">
                            <i class="fas fa-play"></i>
                        </div>
                    </div>
                    <p>Learn how to use advanced search options to find specific resources.</p>
                    <div class="card-footer">
                        <a href="#" class="more-info">Watch Tutorial <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Managing Account</h3>
                        <div class="card-icon">
                            <i class="fas fa-play"></i>
                        </div>
                    </div>
                    <p>Learn how to manage your library account, renew items, and place holds.</p>
                    <div class="card-footer">
                        <a href="#" class="more-info">Watch Tutorial <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        // Toggle sidebar on mobile
        const menuToggle = document.getElementById('menu-toggle');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');

        menuToggle.addEventListener('click', function() {
            sidebar.classList.toggle('active');
            overlay.classList.toggle('active');
        });

        overlay.addEventListener('click', function() {
            sidebar.classList.remove('active');
            overlay.classList.remove('active');
        });

        // User dropdown functionality
        const userInfo = document.getElementById('user-info');
        const userDropdown = document.getElementById('user-dropdown');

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

        // Navigation functionality
        document.addEventListener('DOMContentLoaded', function() {
            const menuItems = document.querySelectorAll('.nav-menu li');
            const contentSections = document.querySelectorAll('.content-section');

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
        });

        // Theme toggle functionality
        const themeToggle = document.getElementById('theme-toggle');
        const themeIcon = themeToggle.querySelector('i');

        // Check for saved theme preference or respect OS preference
        const prefersDarkScheme = window.matchMedia('(prefers-color-scheme: dark)');
        const currentTheme = localStorage.getItem('theme');

        if (currentTheme === 'dark' || (!currentTheme && prefersDarkScheme.matches)) {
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

        // Handle window resize
        window.addEventListener('resize', function() {
            if (window.innerWidth > 768) {
                sidebar.classList.remove('active');
                overlay.classList.remove('active');
            }
        });
    </script>
</body>
</html>
