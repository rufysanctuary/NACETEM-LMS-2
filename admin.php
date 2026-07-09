<?php
session_start();

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: index.php');
    exit;
}

$userName = $_SESSION['user_name'] ?? '';
require_once 'config/database.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - NACETEM Digital Academy</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <style>
        .admin-container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }
        .admin-header {
            background: linear-gradient(135deg, #800000 0%, #4a0000 100%);
            color: white;
            padding: 30px;
            border-radius: 20px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }
        .admin-header h1 {
            margin: 0;
            font-size: 2rem;
        }
        .admin-header .badge {
            background: #d4af37;
            color: #800000;
            padding: 8px 20px;
            border-radius: 50px;
            font-weight: 700;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        .stat-number {
            font-size: 2.8rem;
            font-weight: 800;
            color: #800000;
        }
        .stat-label {
            color: #666;
        }
        .tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }
        .tab-btn {
            padding: 12px 25px;
            border: none;
            background: #f0edeb;
            border-radius: 50px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
        }
        .tab-btn:hover, .tab-btn.active {
            background: #800000;
            color: white;
        }
        .tab-content {
            display: none;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        .tab-content.active {
            display: block;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th {
            background: #800000;
            color: white;
            padding: 12px;
            text-align: left;
        }
        td {
            padding: 12px;
            border-bottom: 1px solid #f0edeb;
        }
        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        .status-badge.active {
            background: #d4edda;
            color: #155724;
        }
        .status-badge.suspended {
            background: #f8d7da;
            color: #721c24;
        }
        .role-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        .role-badge.admin {
            background: #ffc107;
            color: #333;
        }
        .role-badge.instructor {
            background: #17a2b8;
            color: white;
        }
        .role-badge.student {
            background: #28a745;
            color: white;
        }
        .action-btn {
            padding: 5px 12px;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            font-weight: 600;
            margin: 2px;
        }
        .action-btn.activate {
            background: #28a745;
            color: white;
        }
        .action-btn.suspend {
            background: #ffc107;
            color: #333;
        }
        .action-btn.delete {
            background: #dc3545;
            color: white;
        }
        @media (max-width: 768px) {
            .admin-header {
                flex-direction: column;
                text-align: center;
            }
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="logo-container">
                <img src="images/nacetem logo.png" alt="NACETEM Logo" class="logo-img">
                <h1 class="logo">NACETEM DIGITAL ACADEMY</h1>
            </div>
            <ul class="nav-menu">
                <li><a href="index.php">Home</a></li>
                <li><a href="courses.php">Courses</a></li>
                <li><a href="community.php">Community</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="contact.php">Contact</a></li>
                <li><span class="user-name">👋 <?php echo htmlspecialchars($userName); ?></span></li>
                <li><a href="profile.php">Profile</a></li>
                <li><a href="admin.php" class="active">Admin</a></li>
                <li><a href="logout.php" class="btn-logout">Logout</a></li>
            </ul>
        </div>
    </nav>

    <div class="admin-container">
        <div class="admin-header">
            <div>
                <h1>🛡️ Admin Dashboard</h1>
                <p>Manage users, courses, payments, and certificates</p>
            </div>
            <div><span class="badge">Administrator</span></div>
        </div>

        <!-- Stats -->
        <div class="stats-grid" id="statsGrid">
            <div class="stat-card">
                <div class="stat-number" id="totalUsers">0</div>
                <div class="stat-label">Total Users</div>
            </div>
            <div class="stat-card">
                <div class="stat-number" id="totalCourses">0</div>
                <div class="stat-label">Total Courses</div>
            </div>
            <div class="stat-card">
                <div class="stat-number" id="totalPurchases">0</div>
                <div class="stat-label">Total Purchases</div>
            </div>
            <div class="stat-card">
                <div class="stat-number" id="totalRevenue">₦0</div>
                <div class="stat-label">Revenue</div>
            </div>
        </div>

        <!-- Tabs -->
        <div class="tabs">
            <button class="tab-btn active" onclick="showTab('users')">👥 Users</button>
            <button class="tab-btn" onclick="showTab('courses')">📚 Courses</button>
            <button class="tab-btn" onclick="showTab('payments')">💰 Payments</button>
            <button class="tab-btn" onclick="showTab('certificates')">📜 Certificates</button>
        </div>

        <!-- Users Tab -->
        <div id="tab-users" class="tab-content active">
            <h2 style="color:#800000; margin-bottom:20px;">User Management</h2>
            <div style="overflow-x:auto;">
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Joined</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="usersTable">
                        <tr><td colspan="6" style="text-align:center;">Loading...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Courses Tab -->
        <div id="tab-courses" class="tab-content">
            <h2 style="color:#800000; margin-bottom:20px;">Course Management</h2>
            <div style="overflow-x:auto;">
                <table>
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Type</th>
                            <th>Price</th>
                            <th>Duration</th>
                        </tr>
                    </thead>
                    <tbody id="coursesTable">
                        <tr><td colspan="4" style="text-align:center;">Loading...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Payments Tab -->
        <div id="tab-payments" class="tab-content">
            <h2 style="color:#800000; margin-bottom:20px;">Payment History</h2>
            <div style="overflow-x:auto;">
                <table>
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Course</th>
                            <th>Amount</th>
                            <th>Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="paymentsTable">
                        <tr><td colspan="5" style="text-align:center;">Loading...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Certificates Tab -->
        <div id="tab-certificates" class="tab-content">
            <h2 style="color:#800000; margin-bottom:20px;">Certificates Issued</h2>
            <div style="overflow-x:auto;">
                <table>
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Course</th>
                            <th>Score</th>
                            <th>Issued</th>
                            <th>Certificate ID</th>
                        </tr>
                    </thead>
                    <tbody id="certificatesTable">
                        <tr><td colspan="5" style="text-align:center;">Loading...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <footer>
        <div class="copyright">
            <p>&copy; 2024 NACETEM Digital Academy. All rights reserved.</p>
        </div>
    </footer>

    <script>
        const API_URL = '/nacetem-lms/api/';

        // ============================================
        // TAB SWITCHING
        // ============================================
        function showTab(tab) {
            document.querySelectorAll('.tab-content').forEach(t => t.classList.remove('active'));
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            document.getElementById('tab-' + tab).classList.add('active');

            document.querySelectorAll('.tab-btn').forEach(b => {
                if (b.getAttribute('onclick')?.includes(tab)) {
                    b.classList.add('active');
                }
            });

            if (tab === 'users') loadUsers();
            if (tab === 'courses') loadCourses();
            if (tab === 'payments') loadPayments();
            if (tab === 'certificates') loadCertificates();
        }

        // ============================================
        // LOAD STATS
        // ============================================
        async function loadStats() {
            try {
                const res = await fetch(API_URL + 'admin-stats.php');
                const data = await res.json();
                if (data.success) {
                    document.getElementById('totalUsers').textContent = data.users || 0;
                    document.getElementById('totalCourses').textContent = data.courses || 0;
                    document.getElementById('totalPurchases').textContent = data.purchases || 0;
                    document.getElementById('totalRevenue').textContent = '₦' + (data.revenue || 0).toLocaleString();
                }
            } catch (e) {
                console.error('Stats error:', e);
            }
        }

        // ============================================
        // LOAD USERS
        // ============================================
        async function loadUsers() {
            try {
                const res = await fetch(API_URL + 'admin-users.php');
                const data = await res.json();
                const tbody = document.getElementById('usersTable');

                if (data.success && data.users && data.users.length) {
                    tbody.innerHTML = data.users.map(u => `
                        <tr>
                            <td>${u.name}</td>
                            <td>${u.email}</td>
                            <td><span class="role-badge ${u.role}">${u.role}</span></td>
                            <td><span class="status-badge ${u.status || 'active'}">${u.status || 'active'}</span></td>
                            <td>${new Date(u.created_at).toLocaleDateString()}</td>
                            <td>
                                <button class="action-btn ${u.status === 'active' ? 'suspend' : 'activate'}" 
                                        onclick="toggleStatus('${u.id}', '${u.status === 'active' ? 'suspended' : 'active'}')">
                                    ${u.status === 'active' ? 'Suspend' : 'Activate'}
                                </button>
                                <button class="action-btn delete" onclick="deleteUser('${u.id}')">Delete</button>
                            </td>
                        </tr>
                    `).join('');
                } else {
                    tbody.innerHTML = '<tr><td colspan="6" style="text-align:center;">No users found.</td></tr>';
                }
            } catch (e) {
                console.error('Users error:', e);
                document.getElementById('usersTable').innerHTML = '<tr><td colspan="6" style="text-align:center;">Error loading users.</td></tr>';
            }
        }

        // ============================================
        // TOGGLE USER STATUS
        // ============================================
        async function toggleStatus(userId, status) {
            if (!confirm('Change user status to ' + status + '?')) return;

            try {
                const res = await fetch(API_URL + 'admin-users.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ action: 'toggle_status', user_id: userId, status: status })
                });
                const data = await res.json();
                if (data.success) {
                    alert('✅ User status updated!');
                    loadUsers();
                    loadStats();
                } else {
                    alert('❌ ' + data.message);
                }
            } catch (e) {
                alert('❌ Connection error.');
            }
        }

        // ============================================
        // DELETE USER
        // ============================================
        async function deleteUser(userId) {
            if (!confirm('Delete this user permanently?')) return;

            try {
                const res = await fetch(API_URL + 'admin-users.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ action: 'delete', user_id: userId })
                });
                const data = await res.json();
                if (data.success) {
                    alert('✅ User deleted!');
                    loadUsers();
                    loadStats();
                } else {
                    alert('❌ ' + data.message);
                }
            } catch (e) {
                alert('❌ Connection error.');
            }
        }

        // ============================================
        // LOAD COURSES
        // ============================================
        async function loadCourses() {
            try {
                const res = await fetch(API_URL + 'courses.php');
                const data = await res.json();
                const tbody = document.getElementById('coursesTable');

                if (data.success && data.data && data.data.length) {
                    tbody.innerHTML = data.data.map(c => `
                        <tr>
                            <td><strong>${c.title}</strong></td>
                            <td>${c.type}</td>
                            <td>₦${parseInt(c.price).toLocaleString()}</td>
                            <td>${c.duration}</td>
                        </tr>
                    `).join('');
                } else {
                    tbody.innerHTML = '<tr><td colspan="4" style="text-align:center;">No courses found.</td></tr>';
                }
            } catch (e) {
                console.error('Courses error:', e);
                document.getElementById('coursesTable').innerHTML = '<tr><td colspan="4" style="text-align:center;">Error loading courses.</td></tr>';
            }
        }

        // ============================================
        // LOAD PAYMENTS
        // ============================================
        async function loadPayments() {
            try {
                const res = await fetch(API_URL + 'admin-payments.php');
                const data = await res.json();
                const tbody = document.getElementById('paymentsTable');

                if (data.success && data.payments && data.payments.length) {
                    tbody.innerHTML = data.payments.map(p => `
                        <tr>
                            <td>${p.user_name || p.user_id}</td>
                            <td>${p.course_title || 'N/A'}</td>
                            <td>₦${parseInt(p.amount || 0).toLocaleString()}</td>
                            <td>${new Date(p.purchase_date).toLocaleString()}</td>
                            <td><span class="status-badge ${p.status}">${p.status}</span></td>
                        </tr>
                    `).join('');
                } else {
                    tbody.innerHTML = '<tr><td colspan="5" style="text-align:center;">No payments found.</td></tr>';
                }
            } catch (e) {
                console.error('Payments error:', e);
                document.getElementById('paymentsTable').innerHTML = '<tr><td colspan="5" style="text-align:center;">Error loading payments.</td></tr>';
            }
        }

        // ============================================
        // LOAD CERTIFICATES
        // ============================================
        async function loadCertificates() {
            try {
                const res = await fetch(API_URL + 'admin-certificates.php');
                const data = await res.json();
                const tbody = document.getElementById('certificatesTable');

                if (data.success && data.certificates && data.certificates.length) {
                    tbody.innerHTML = data.certificates.map(c => `
                        <tr>
                            <td>${c.user_name || c.user_id}</td>
                            <td>${c.course_name || 'N/A'}</td>
                            <td>${c.score || 'N/A'}/10</td>
                            <td>${new Date(c.issued_at).toLocaleDateString()}</td>
                            <td><span style="font-family:monospace;font-size:0.8rem;">${c.certificate_id}</span></td>
                        </tr>
                    `).join('');
                } else {
                    tbody.innerHTML = '<tr><td colspan="5" style="text-align:center;">No certificates found.</td></tr>';
                }
            } catch (e) {
                console.error('Certificates error:', e);
                document.getElementById('certificatesTable').innerHTML = '<tr><td colspan="5" style="text-align:center;">Error loading certificates.</td></tr>';
            }
        }

        // ============================================
        // INITIALIZE
        // ============================================
        document.addEventListener('DOMContentLoaded', function() {
            loadStats();
            loadUsers();
            loadCourses();
            loadPayments();
            loadCertificates();
        });
    </script>
</body>
</html>