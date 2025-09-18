<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FEU Library Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/LibDash.css">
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
            <h1><span>FEU Library</span></h1>
        </div>

        <nav class="nav-menu">
            <h3>Main Navigation</h3>
            <ul>
                <li class="active" data-target="dashboard"><a href="#"><i class="fas fa-tachometer-alt"></i> <span>Dashboard</span></a></li>
                <li data-target="system"><a href="#"><i class="fas fa-cog"></i> <span>System Management</span></a></li>
                <li data-target="transaction"><a href="#"><i class="fas fa-exchange-alt"></i> <span>Transaction</span></a></li>
                <li data-target="news"><a href="#"><i class="fas fa-newspaper"></i> <span>News & Events</span></a></li>
                <li data-target="search"><a href="#"><i class="fas fa-search"></i> <span>OPAC Search</span></a></li>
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

        <!-- Other content sections -->
        <div id="system" class="content-section">
            <h3 class="section-title">
                <i class="fas fa-cog"></i>System Management
            </h3>
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">System Settings</h3>
                </div>
                <p>Manage library system settings, user permissions, and configuration options.</p>
                <div class="card-footer">
                    <a href="#" class="more-info">Configure <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </div>

        <div id="transaction" class="content-section">
            <h3 class="section-title">
                <i class="fas fa-exchange-alt"></i>Transaction Management
            </h3>
            <p>Manage library transactions, check-outs, and returns.</p>
        </div>

        <div id="news" class="content-section">
            <h3 class="section-title">
                <i class="fas fa-newspaper"></i>News & Events
            </h3>
            <p>View and manage library news and upcoming events.</p>
        </div>

        <div id="search" class="content-section">
            <h3 class="section-title">
                <i class="fas fa-search"></i>OPAC Search
            </h3>
            <p>Search the library catalog and access resources.</p>
        </div>

        <div id="mylibrary" class="content-section">
            <h3 class="section-title">
                <i class="fas fa-book-reader"></i>My Library
            </h3>
            <p>Access your personal library information and account details.</p>
        </div>

        <div id="messages" class="content-section">
            <h3 class="section-title">
                <i class="fas fa-comments"></i>Messages
            </h3>
            <p>View and send messages to library patrons and staff.</p>
        </div>

        <div id="shelves" class="content-section">
            <h3 class="section-title">
                <i class="fas fa-book"></i>My Shelves
            </h3>
            <p>Manage your personal bookshelves and reading lists.</p>
        </div>

        <div id="guide" class="content-section">
            <h3 class="section-title">
                <i class="fas fa-info-circle"></i>Library Guide
            </h3>
            <p>Access library guides, tutorials, and help resources.</p>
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
