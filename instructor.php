<?php
session_start();

// ============================================
// CHECK IF USER IS INSTRUCTOR OR ADMIN
// ============================================
if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] !== 'instructor' && $_SESSION['user_role'] !== 'admin')) {
    header('Location: index.php');
    exit;
}

$userName = $_SESSION['user_name'] ?? '';
$userId = $_SESSION['user_id'] ?? '';
$userRole = $_SESSION['user_role'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instructor Dashboard - NACETEM Digital Academy</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* ============================================
           INSTRUCTOR DASHBOARD STYLES
           ============================================ */
        .instructor-container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }

        /* Header */
        .instructor-header {
            background: linear-gradient(135deg, #800000 0%, #4a0000 100%);
            color: white;
            padding: 35px;
            border-radius: 20px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }
        .instructor-header h1 {
            margin: 0;
            font-size: 2rem;
        }
        .instructor-header p {
            opacity: 0.9;
            margin: 5px 0 0;
        }
        .instructor-header .badge {
            background: #d4af37;
            color: #800000;
            padding: 8px 20px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 0.9rem;
        }

        /* Stats Grid */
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
            transition: all 0.3s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(128,0,0,0.1);
        }
        .stat-number {
            font-size: 2.8rem;
            font-weight: 800;
            color: #800000;
        }
        .stat-label {
            color: #666;
            font-size: 0.95rem;
            margin-top: 5px;
        }

        /* Tabs */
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
            font-size: 0.95rem;
        }
        .tab-btn:hover,
        .tab-btn.active {
            background: #800000;
            color: white;
        }

        /* Tab Content */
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

        /* Forms */
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: #800000;
            font-weight: 600;
        }
        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 2px solid #f0edeb;
            border-radius: 10px;
            font-size: 1rem;
            transition: border-color 0.3s;
        }
        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: #800000;
        }
        .btn-primary {
            padding: 12px 30px;
            background: #800000;
            color: white;
            border: none;
            border-radius: 50px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-primary:hover {
            background: #4a0000;
            transform: translateY(-2px);
        }
        .btn-secondary {
            padding: 10px 20px;
            background: #f0edeb;
            color: #333;
            border: none;
            border-radius: 50px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-secondary:hover {
            background: #e0dcd8;
        }

        /* Tables */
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
        tr:hover td {
            background: #f9f8f6;
        }

        /* Status Badges */
        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        .status-badge.pending {
            background: #ffc107;
            color: #333;
        }
        .status-badge.submitted {
            background: #17a2b8;
            color: white;
        }
        .status-badge.graded {
            background: #28a745;
            color: white;
        }

        /* Video Items */
        .video-item {
            display: flex;
            gap: 20px;
            padding: 15px;
            border-bottom: 1px solid #f0edeb;
            align-items: center;
            flex-wrap: wrap;
        }
        .video-item .video-title {
            font-weight: 600;
            color: #800000;
            flex: 1;
        }
        .video-item .video-meta {
            color: #888;
            font-size: 0.9rem;
        }

        /* Assignment Cards */
        .assignment-card {
            padding: 15px;
            border-bottom: 1px solid #f0edeb;
        }
        .assignment-card:last-child {
            border-bottom: none;
        }
        .assignment-card .title {
            font-weight: 600;
            color: #800000;
        }
        .assignment-card .meta {
            color: #888;
            font-size: 0.9rem;
            margin-top: 5px;
        }

        /* Submission Cards */
        .submission-card {
            padding: 15px;
            border-bottom: 1px solid #f0edeb;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }
        .submission-card:last-child {
            border-bottom: none;
        }
        .submission-card .student {
            font-weight: 600;
        }
        .submission-card .assignment-title {
            color: #800000;
        }

        .action-btn {
            padding: 5px 15px;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
            margin: 2px;
        }
        .action-btn.grade {
            background: #800000;
            color: white;
        }
        .action-btn.grade:hover {
            background: #4a0000;
        }
        .action-btn.delete {
            background: #dc3545;
            color: white;
        }
        .action-btn.delete:hover {
            background: #c82333;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .instructor-header {
                flex-direction: column;
                text-align: center;
            }
            .instructor-header .badge {
                margin-top: 15px;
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
                <?php if ($userRole === 'admin'): ?>
                    <li><a href="admin.php">Admin</a></li>
                <?php endif; ?>
                <li><a href="instructor.php" class="active">Instructor</a></li>
                <li><a href="logout.php" class="btn-logout">Logout</a></li>
            </ul>
        </div>
    </nav>

    <div class="instructor-container">
        <!-- Header -->
        <div class="instructor-header">
            <div>
                <h1>👨‍🏫 Instructor Dashboard</h1>
                <p>Manage your courses, upload videos, create assignments, and grade submissions</p>
            </div>
            <div>
                <span class="badge">👤 <?php echo ucfirst($userRole); ?></span>
            </div>
        </div>

        <!-- Stats -->
        <div class="stats-grid" id="statsGrid">
            <div class="stat-card">
                <div class="stat-number" id="totalCourses">0</div>
                <div class="stat-label">My Courses</div>
            </div>
            <div class="stat-card">
                <div class="stat-number" id="totalStudents">0</div>
                <div class="stat-label">My Students</div>
            </div>
            <div class="stat-card">
                <div class="stat-number" id="totalAssignments">0</div>
                <div class="stat-label">Assignments</div>
            </div>
            <div class="stat-card">
                <div class="stat-number" id="pendingGrading">0</div>
                <div class="stat-label">Pending Grading</div>
            </div>
        </div>

        <!-- Tabs -->
        <div class="tabs">
            <button class="tab-btn active" onclick="showTab('dashboard')">📊 Dashboard</button>
            <button class="tab-btn" onclick="showTab('upload')">📤 Upload Video</button>
            <button class="tab-btn" onclick="showTab('assignment')">📝 New Assignment</button>
            <button class="tab-btn" onclick="showTab('videos')">🎬 My Videos</button>
            <button class="tab-btn" onclick="showTab('assignments')">📋 My Assignments</button>
            <button class="tab-btn" onclick="showTab('submissions')">📤 Submissions</button>
            <button class="tab-btn" onclick="showTab('students')">👥 Students</button>
        </div>

        <!-- DASHBOARD TAB -->
        <div id="tab-dashboard" class="tab-content active">
            <h2 style="color: #800000; margin-bottom: 20px;">Welcome, <?php echo htmlspecialchars($userName); ?>!</h2>
            <p style="color: #666; margin-bottom: 20px;">Here's a quick overview of your teaching activity.</p>
            <div id="dashboardContent">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px,1fr)); gap: 20px;">
                    <div style="background: #f9f8f6; padding: 20px; border-radius: 10px; border-left: 4px solid #800000;">
                        <h4>📚 Total Courses</h4>
                        <p style="font-size: 2rem; font-weight: 700; color: #800000;" id="dashCourses">0</p>
                    </div>
                    <div style="background: #f9f8f6; padding: 20px; border-radius: 10px; border-left: 4px solid #d4af37;">
                        <h4>👥 Total Students</h4>
                        <p style="font-size: 2rem; font-weight: 700; color: #d4af37;" id="dashStudents">0</p>
                    </div>
                    <div style="background: #f9f8f6; padding: 20px; border-radius: 10px; border-left: 4px solid #17a2b8;">
                        <h4>📝 Assignments</h4>
                        <p style="font-size: 2rem; font-weight: 700; color: #17a2b8;" id="dashAssignments">0</p>
                    </div>
                    <div style="background: #f9f8f6; padding: 20px; border-radius: 10px; border-left: 4px solid #ffc107;">
                        <h4>⏳ Pending Grading</h4>
                        <p style="font-size: 2rem; font-weight: 700; color: #ffc107;" id="dashPending">0</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- UPLOAD VIDEO TAB -->
        <div id="tab-upload" class="tab-content">
            <h2 style="color: #800000; margin-bottom: 20px;">📤 Upload Video</h2>
            <form id="uploadVideoForm">
                <div class="form-group">
                    <label>Course</label>
                    <select id="videoCourse" required>
                        <option value="">Select Course</option>
                        <option value="1">M.Tech Nanotechnology</option>
                        <option value="2">M.Tech Technology Management</option>
                        <option value="3">M.Tech Digital Marketing</option>
                        <option value="4">PGD Technology Management</option>
                        <option value="5">Cybersecurity</option>
                        <option value="6">Science, Technology and Innovation Policies</option>
                        <option value="7">Leadership in the Age of Technology</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Video Title</label>
                    <input type="text" id="videoTitle" placeholder="e.g., Module 3: Advanced Nanomaterials" required>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea id="videoDescription" rows="3" placeholder="Brief description of the video"></textarea>
                </div>
                <div class="form-group">
                    <label>YouTube URL or Upload File</label>
                    <input type="url" id="videoUrl" placeholder="https://www.youtube.com/watch?v=...">
                    <p style="color: #999; font-size: 0.9rem; margin-top: 5px;">Or upload an MP4 file below</p>
                    <input type="file" id="videoFile" accept="video/*">
                </div>
                <button type="submit" class="btn-primary">Upload Video</button>
            </form>
            <div id="uploadStatus" style="margin-top: 20px;"></div>
        </div>

        <!-- CREATE ASSIGNMENT TAB -->
        <div id="tab-assignment" class="tab-content">
            <h2 style="color: #800000; margin-bottom: 20px;">📝 Create New Assignment</h2>
            <form id="createAssignmentForm">
                <div class="form-group">
                    <label>Course</label>
                    <select id="assignCourse" required>
                        <option value="">Select Course</option>
                        <option value="1">M.Tech Nanotechnology</option>
                        <option value="2">M.Tech Technology Management</option>
                        <option value="3">M.Tech Digital Marketing</option>
                        <option value="4">PGD Technology Management</option>
                        <option value="5">Cybersecurity</option>
                        <option value="6">Science, Technology and Innovation Policies</option>
                        <option value="7">Leadership in the Age of Technology</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Assignment Title</label>
                    <input type="text" id="assignTitle" placeholder="e.g., Nanotechnology Research Paper" required>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea id="assignDescription" rows="4" placeholder="Assignment instructions and requirements..." required></textarea>
                </div>
                <div class="form-group">
                    <label>Due Date</label>
                    <input type="datetime-local" id="assignDue" required>
                </div>
                <div class="form-group">
                    <label>Total Points</label>
                    <input type="number" id="assignPoints" value="100" min="1" required>
                </div>
                <button type="submit" class="btn-primary">Create Assignment</button>
            </form>
            <div id="assignStatus" style="margin-top: 20px;"></div>
        </div>

        <!-- MY VIDEOS TAB -->
        <div id="tab-videos" class="tab-content">
            <h2 style="color: #800000; margin-bottom: 20px;">🎬 My Videos</h2>
            <div id="videosList"><p style="color: #666;">Loading...</p></div>
        </div>

        <!-- MY ASSIGNMENTS TAB -->
        <div id="tab-assignments" class="tab-content">
            <h2 style="color: #800000; margin-bottom: 20px;">📋 My Assignments</h2>
            <div id="assignmentsList"><p style="color: #666;">Loading...</p></div>
        </div>

        <!-- SUBMISSIONS TAB -->
        <div id="tab-submissions" class="tab-content">
            <h2 style="color: #800000; margin-bottom: 20px;">📤 Student Submissions</h2>
            <div id="submissionsList"><p style="color: #666;">Loading...</p></div>
        </div>

        <!-- STUDENTS TAB -->
        <div id="tab-students" class="tab-content">
            <h2 style="color: #800000; margin-bottom: 20px;">👥 My Students</h2>
            <div id="studentsList"><p style="color: #666;">Loading...</p></div>
        </div>
    </div>

    <footer>
        <div class="copyright">
            <p>&copy; 2024 NACETEM Digital Academy. All rights reserved.</p>
        </div>
    </footer>

    <script>
        // ============================================
        // API URL
        // ============================================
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

            // Load data for the tab
            if (tab === 'videos') loadVideos();
            if (tab === 'assignments') loadAssignments();
            if (tab === 'submissions') loadSubmissions();
            if (tab === 'students') loadStudents();
            if (tab === 'dashboard') loadStats();
        }

        // ============================================
        // LOAD STATS
        // ============================================
        async function loadStats() {
            try {
                const res = await fetch(API_URL + 'instructor-stats.php');
                const data = await res.json();
                if (data.success) {
                    document.getElementById('totalCourses').textContent = data.courses || 0;
                    document.getElementById('totalStudents').textContent = data.students || 0;
                    document.getElementById('totalAssignments').textContent = data.assignments || 0;
                    document.getElementById('pendingGrading').textContent = data.pending || 0;

                    document.getElementById('dashCourses').textContent = data.courses || 0;
                    document.getElementById('dashStudents').textContent = data.students || 0;
                    document.getElementById('dashAssignments').textContent = data.assignments || 0;
                    document.getElementById('dashPending').textContent = data.pending || 0;
                }
            } catch (e) {
                console.error('Stats error:', e);
            }
        }

        // ============================================
        // UPLOAD VIDEO
        // ============================================
        document.getElementById('uploadVideoForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            const formData = new FormData();
            formData.append('course_id', document.getElementById('videoCourse').value);
            formData.append('title', document.getElementById('videoTitle').value);
            formData.append('description', document.getElementById('videoDescription').value);
            formData.append('url', document.getElementById('videoUrl').value);

            const file = document.getElementById('videoFile').files[0];
            if (file) formData.append('video_file', file);

            const status = document.getElementById('uploadStatus');
            status.innerHTML = '<p style="color: #666;">Uploading...</p>';

            try {
                const res = await fetch(API_URL + 'instructor-upload.php', {
                    method: 'POST',
                    body: formData
                });
                const data = await res.json();

                if (data.success) {
                    status.innerHTML = '<p style="color: green; font-weight: 600;">✅ Video uploaded successfully!</p>';
                    this.reset();
                    loadVideos();
                } else {
                    status.innerHTML = '<p style="color: red;">❌ ' + data.message + '</p>';
                }
            } catch (e) {
                status.innerHTML = '<p style="color: red;">❌ Connection error. Make sure XAMPP is running.</p>';
            }
        });

        // ============================================
        // CREATE ASSIGNMENT
        // ============================================
        document.getElementById('createAssignmentForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            const data = {
                course_id: document.getElementById('assignCourse').value,
                title: document.getElementById('assignTitle').value,
                description: document.getElementById('assignDescription').value,
                due_date: document.getElementById('assignDue').value,
                points: document.getElementById('assignPoints').value
            };

            const status = document.getElementById('assignStatus');
            status.innerHTML = '<p style="color: #666;">Creating...</p>';

            try {
                const res = await fetch(API_URL + 'instructor-assignment.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(data)
                });
                const result = await res.json();

                if (result.success) {
                    status.innerHTML = '<p style="color: green; font-weight: 600;">✅ Assignment created successfully!</p>';
                    this.reset();
                    loadAssignments();
                } else {
                    status.innerHTML = '<p style="color: red;">❌ ' + result.message + '</p>';
                }
            } catch (e) {
                status.innerHTML = '<p style="color: red;">❌ Connection error.</p>';
            }
        });

        // ============================================
        // LOAD VIDEOS
        // ============================================
        async function loadVideos() {
            try {
                const res = await fetch(API_URL + 'instructor-videos.php');
                const data = await res.json();
                const list = document.getElementById('videosList');

                if (data.success && data.videos && data.videos.length) {
                    list.innerHTML = data.videos.map(v => `
                        <div class="video-item">
                            <div class="video-title">${v.title}</div>
                            <div class="video-meta">📚 ${v.course_title || 'General'}</div>
                            <div>
                                <button class="action-btn delete" onclick="deleteVideo(${v.id})">Delete</button>
                            </div>
                        </div>
                    `).join('');
                } else {
                    list.innerHTML = '<p style="color: #666;">No videos uploaded yet.</p>';
                }
            } catch (e) {
                console.error('Load videos error:', e);
                document.getElementById('videosList').innerHTML = '<p style="color: red;">Error loading videos.</p>';
            }
        }

        // ============================================
        // LOAD ASSIGNMENTS
        // ============================================
        async function loadAssignments() {
            try {
                const res = await fetch(API_URL + 'instructor-assignments.php');
                const data = await res.json();
                const list = document.getElementById('assignmentsList');

                if (data.success && data.assignments && data.assignments.length) {
                    list.innerHTML = data.assignments.map(a => `
                        <div class="assignment-card">
                            <div class="title">${a.title}</div>
                            <div class="meta">
                                📅 Due: ${new Date(a.due_date).toLocaleString()} &nbsp;|&nbsp;
                                📊 ${a.points} pts &nbsp;|&nbsp;
                                📚 ${a.course_title || 'General'}
                            </div>
                            <div style="margin-top:10px;">
                                <span class="status-badge ${a.status || 'pending'}">${a.status || 'pending'}</span>
                            </div>
                        </div>
                    `).join('');
                } else {
                    list.innerHTML = '<p style="color: #666;">No assignments created yet.</p>';
                }
            } catch (e) {
                console.error('Load assignments error:', e);
                document.getElementById('assignmentsList').innerHTML = '<p style="color: red;">Error loading assignments.</p>';
            }
        }

        // ============================================
        // LOAD SUBMISSIONS
        // ============================================
        async function loadSubmissions() {
            try {
                const res = await fetch(API_URL + 'instructor-submissions.php');
                const data = await res.json();
                const list = document.getElementById('submissionsList');

                if (data.success && data.submissions && data.submissions.length) {
                    list.innerHTML = data.submissions.map(s => `
                        <div class="submission-card">
                            <div>
                                <div class="student">${s.student_name}</div>
                                <div class="assignment-title">${s.assignment_title}</div>
                                <span class="status-badge ${s.status}">${s.status}</span>
                                ${s.grade ? `<span style="color:#800000; font-weight:600;">Grade: ${s.grade}/${s.points}</span>` : ''}
                            </div>
                            <div>
                                ${!s.grade ? `<button class="action-btn grade" onclick="gradeSubmission(${s.id})">Grade</button>` : ''}
                            </div>
                        </div>
                    `).join('');
                } else {
                    list.innerHTML = '<p style="color: #666;">No submissions yet.</p>';
                }
            } catch (e) {
                console.error('Load submissions error:', e);
                document.getElementById('submissionsList').innerHTML = '<p style="color: red;">Error loading submissions.</p>';
            }
        }

        // ============================================
        // LOAD STUDENTS
        // ============================================
        async function loadStudents() {
            try {
                const res = await fetch(API_URL + 'instructor-students.php');
                const data = await res.json();
                const list = document.getElementById('studentsList');

                if (data.success && data.students && data.students.length) {
                    list.innerHTML = data.students.map(s => `
                        <div style="display: flex; justify-content: space-between; padding: 12px; border-bottom: 1px solid #f0edeb; align-items: center; flex-wrap: wrap;">
                            <div>
                                <strong>${s.name}</strong><br>
                                <span style="color: #888; font-size: 0.9rem;">${s.email}</span>
                            </div>
                            <div>
                                <span class="status-badge" style="background: #800000; color: white;">📚 ${s.courses_count || 0} courses</span>
                            </div>
                        </div>
                    `).join('');
                } else {
                    list.innerHTML = '<p style="color: #666;">No students enrolled in your courses yet.</p>';
                }
            } catch (e) {
                console.error('Load students error:', e);
                document.getElementById('studentsList').innerHTML = '<p style="color: red;">Error loading students.</p>';
            }
        }

        // ============================================
        // GRADE SUBMISSION
        // ============================================
        function gradeSubmission(submissionId) {
            const grade = prompt('Enter grade for this submission:');
            if (grade === null) return;

            fetch(API_URL + 'instructor-grade.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    submission_id: submissionId,
                    grade: parseInt(grade)
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    alert('✅ Grade submitted successfully!');
                    loadSubmissions();
                } else {
                    alert('❌ ' + data.message);
                }
            })
            .catch(() => alert('❌ Connection error.'));
        }

        // ============================================
        // DELETE VIDEO
        // ============================================
        function deleteVideo(videoId) {
            if (!confirm('Delete this video?')) return;

            fetch(API_URL + 'instructor-delete-video.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ video_id: videoId })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    alert('✅ Video deleted successfully!');
                    loadVideos();
                } else {
                    alert('❌ ' + data.message);
                }
            })
            .catch(() => alert('❌ Connection error.'));
        }

        // ============================================
        // INITIALIZE
        // ============================================
        document.addEventListener('DOMContentLoaded', function() {
            loadStats();
            loadVideos();
            loadAssignments();
            loadSubmissions();
            loadStudents();
        });
    </script>
</body>
</html>