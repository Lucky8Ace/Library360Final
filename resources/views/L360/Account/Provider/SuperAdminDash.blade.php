<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SA Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <!-- Your Laravel CSS -->
    <link rel="stylesheet" href="{{ asset('css/SAdash.css') }}">

    <style>
    </style>
</head>
<body>
    <button class="night-mode-toggle" onclick="toggleNightMode()">🌙 Night Mode</button>

    <div class="container">
        <div class="sidebar">
            <div class="nav-buttons">
                <button class="nav-button">📚 Circulation</button>
                <button class="nav-button">👥 User <Manageme></Manageme></button>
                <button class="nav-button">🔍 Search</button>
                <button class="nav-button">📋 Lists</button>
                <button class="nav-button">📝 Cataloging</button>
                <button class="nav-button">📰 Serials</button>
                <button class="nav-button">💰 Acquisitions</button>
                <button class="nav-button">📊 Reports</button>
                <button class="nav-button">⚙️ Tools</button>
                <button class="nav-button">🔒 Admin</button>
            </div>
        </div>

        <div class="main-content">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-value">1,024</div>
                    <div class="stat-label">Active Patrons</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value">5,678</div>
                    <div class="stat-label">Catalog Items</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value">92%</div>
                    <div class="stat-label">Availability</div>
                </div>
            </div>

            <div class="system-metrics">
                <div class="metric-card">
                    <div class="metric-header">
                        <div class="metric-title">System Health</div>
                        <div class="metric-trend">▲ 2.4%</div>
                    </div>
                    <div class="data-row">
                        <span>Database Size</span>
                        <span>45.2 GB</span>
                    </div>
                    <div class="data-row">
                        <span>Last Backup</span>
                        <span>12h ago</span>
                    </div>
                </div>

                <div class="metric-card">
                    <div class="metric-header">
                        <div class="metric-title">User Activity</div>
                        <div class="metric-trend">▼ 1.1%</div>
                    </div>
                    <div class="data-row">
                        <span>Active Sessions</span>
                        <span>23</span>
                    </div>
                    <div class="data-row">
                        <span>Admin Users</span>
                        <span>5</span>
                    </div>
                </div>

                <div class="metric-card">
                    <div class="metric-header">
                        <div class="metric-title">Catalog Integrity</div>
                        <div class="metric-trend">► 0.3%</div>
                    </div>
                    <div class="data-row">
                        <span>Orphaned Records</span>
                        <span>23</span>
                    </div>
                    <div class="data-row">
                        <span>Pending Updates</span>
                        <span>17</span>
                    </div>
                </div>

                <div class="metric-card">
                    <div class="metric-header">
                        <div class="metric-title">Financial Status</div>
                        <div class="metric-trend">▲ 4.7%</div>
                    </div>
                    <div class="data-row">
                        <span>Pending Fines</span>
                        <span>$2,340</span>
                    </div>
                    <div class="data-row">
                        <span>Budget Used</span>
                        <span>64%</span>
                    </div>
                </div>
            </div>

            <div class="metric-card" style="margin-top: 2rem;">
                <div class="metric-header">
                    <div class="metric-title">Recent Activity</div>
                    <div class="metric-trend">Last 24h</div>
                </div>
                <div class="data-row">
                    <span>System update v3.22 installed</span>
                    <span>2h ago</span>
                </div>
                <div class="data-row">
                    <span>New branch added</span>
                    <span>5h ago</span>
                </div>
                <div class="data-row">
                    <span>Database optimized</span>
                    <span>1d ago</span>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleNightMode() {
            document.body.classList.toggle('night-mode');
            const button = document.querySelector('.night-mode-toggle');
            const isNightMode = document.body.classList.contains('night-mode');
            button.textContent = isNightMode ? '☀️ Day Mode' : '🌙 Night Mode';
            localStorage.setItem('nightMode', isNightMode);
        }

        if (localStorage.getItem('nightMode') === 'true') {
            document.body.classList.add('night-mode');
            document.querySelector('.night-mode-toggle').textContent = '☀️ Day Mode';
        }
    </script>
</body>
</html>
