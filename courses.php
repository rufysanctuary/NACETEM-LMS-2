<?php
session_start();
$isLoggedIn = isset($_SESSION['user_id']);
$userName = $_SESSION['user_name'] ?? '';
$userRole = $_SESSION['user_role'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courses - NACETEM Digital Academy</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <style>
        .courses-hero {
            background: linear-gradient(135deg, #800000 0%, #4a0000 100%);
            padding: 60px 0;
            color: white;
            text-align: center;
        }
        .courses-hero h1 {
            font-size: 3rem;
            margin-bottom: 10px;
            font-weight: 800;
            letter-spacing: -1px;
        }
        .courses-hero p {
            font-size: 1.2rem;
            opacity: 0.9;
        }
        .courses-container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }
        .filters {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-bottom: 40px;
            flex-wrap: wrap;
        }
        .filter-btn {
            padding: 12px 30px;
            border: 2px solid #800000;
            background: transparent;
            color: #800000;
            border-radius: 50px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
            font-size: 1rem;
        }
        .filter-btn:hover, .filter-btn.active {
            background: #800000;
            color: white;
        }
        .courses-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 30px;
        }
        .course-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 5px 30px rgba(0,0,0,0.08);
            transition: all 0.3s;
            cursor: pointer;
        }
        .course-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 50px rgba(128,0,0,0.15);
        }
        .course-image {
            height: 220px;
            background-size: cover;
            background-position: center;
        }
        .course-info {
            padding: 25px;
        }
        .course-info h3 {
            color: #800000;
            font-size: 1.3rem;
            margin-bottom: 10px;
        }
        .course-info p {
            color: #666;
            line-height: 1.6;
            margin-bottom: 15px;
        }
        .course-meta {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            color: #888;
            font-size: 0.9rem;
        }
        .course-meta span {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .enroll-btn {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 25px;
            background: #d4af37;
            color: #800000;
            border-radius: 50px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
            font-size: 0.95rem;
        }
        .enroll-btn:hover {
            background: #c4a030;
            transform: translateY(-2px);
        }
        .loading-spinner {
            text-align: center;
            padding: 60px 0;
            color: #999;
        }
        .loading-spinner .spinner {
            width: 50px;
            height: 50px;
            border: 5px solid #f0edeb;
            border-top-color: #800000;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto 20px;
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        @media (max-width: 768px) {
            .courses-hero h1 { font-size: 2rem; }
            .courses-grid { grid-template-columns: 1fr; }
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
                <li><a href="courses.php" class="active">Courses</a></li>
                <li><a href="community.php">Community</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="contact.php">Contact</a></li>
                <?php if ($isLoggedIn): ?>
                    <li><span class="user-name">👋 <?php echo htmlspecialchars($userName); ?></span></li>
                    <li><a href="profile.php">Profile</a></li>
                    <?php if ($userRole === 'admin'): ?>
                        <li><a href="admin.php">Admin</a></li>
                    <?php endif; ?>
                    <?php if ($userRole === 'instructor' || $userRole === 'admin'): ?>
                        <li><a href="instructor.php">Instructor</a></li>
                    <?php endif; ?>
                    <li><a href="logout.php" class="btn-logout">Logout</a></li>
                <?php else: ?>
                    <li><a href="#" id="loginBtn" class="btn-login">Login</a></li>
                    <li><a href="#" id="signupBtn" class="btn-signup">Sign Up</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <!-- Login Modal -->
    <div id="loginModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2 style="color: #800000;">Welcome Back</h2>
            <p style="color: #666; margin-bottom: 20px;">Login to continue your learning journey</p>
            <form id="loginForm">
                <input type="email" id="loginEmail" placeholder="Email Address" required>
                <input type="password" id="loginPassword" placeholder="Password" required>
                <button type="submit" style="width:100%; padding:14px; background:#800000; color:white; border:none; border-radius:10px; font-weight:600; cursor:pointer;">Login</button>
            </form>
            <p style="text-align: center; margin-top: 15px;">
                Don't have an account? <a href="#" id="switchToSignup" style="color:#800000; font-weight:600;">Sign up</a>
            </p>
        </div>
    </div>

    <!-- Signup Modal -->
    <div id="signupModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2 style="color: #800000;">Create Account</h2>
            <p style="color: #666; margin-bottom: 20px;">Start your learning journey today</p>
            <form id="signupForm">
                <input type="text" id="signupName" placeholder="Full Name" required>
                <input type="email" id="signupEmail" placeholder="Email Address" required>
                <input type="password" id="signupPassword" placeholder="Password (min 6 characters)" required>
                <input type="password" id="signupConfirmPassword" placeholder="Confirm Password" required>
                
                <div style="margin: 15px 0;">
                    <label style="display: block; margin-bottom: 10px; color: #800000; font-weight: 600;">Register as:</label>
                    <div style="display: flex; gap: 20px; flex-wrap: wrap;">
                        <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                            <input type="radio" name="role" value="student" checked> Student
                        </label>
                        <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                            <input type="radio" name="role" value="instructor"> Instructor
                        </label>
                    </div>
                </div>

                <button type="submit" style="width:100%; padding:14px; background:#800000; color:white; border:none; border-radius:10px; font-weight:600; cursor:pointer;">Create Account</button>
            </form>
            <p style="text-align: center; margin-top: 15px;">
                Already have an account? <a href="#" id="switchToLogin" style="color:#800000; font-weight:600;">Login</a>
            </p>
        </div>
    </div>

    <!-- Hero Section -->
    <section class="courses-hero">
        <div class="courses-hero-content">
            <h1>Our Courses</h1>
            <p>Explore our comprehensive programs in science, technology, and innovation management</p>
        </div>
    </section>

    <div class="courses-container">
        <div class="filters">
            <button class="filter-btn active" data-filter="all">All Courses</button>
            <button class="filter-btn" data-filter="masters">M.Tech Programs</button>
            <button class="filter-btn" data-filter="pgd">PGD Programs</button>
            <button class="filter-btn" data-filter="short">Short Courses</button>
        </div>

        <div id="courses-container" class="courses-grid">
            <div class="loading-spinner">
                <div class="spinner"></div>
                <p>Loading courses...</p>
            </div>
        </div>
    </div>

    <footer>
        <div class="copyright">
            <p>&copy; 2024 NACETEM Digital Academy. All rights reserved.</p>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>