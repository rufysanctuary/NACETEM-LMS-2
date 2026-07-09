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
    <title>NACETEM Digital Academy</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <style>
        .hero-section {
            background: linear-gradient(135deg, #800000 0%, #4a0000 100%);
            padding: 80px 0;
            color: white;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .hero-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 500px;
            height: 500px;
            background: rgba(212, 175, 55, 0.1);
            border-radius: 50%;
        }
        .hero-content {
            max-width: 800px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }
        .hero-content h1 {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 20px;
            letter-spacing: -1px;
        }
        .hero-content p {
            font-size: 1.3rem;
            opacity: 0.9;
            margin-bottom: 30px;
            line-height: 1.8;
        }
        .hero-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }
        .btn-hero {
            padding: 15px 40px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1.1rem;
            text-decoration: none;
            transition: all 0.3s;
            display: inline-block;
        }
        .btn-hero-primary {
            background: #d4af37;
            color: #800000;
        }
        .btn-hero-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(212, 175, 55, 0.3);
        }
        .btn-hero-secondary {
            border: 2px solid white;
            color: white;
        }
        .btn-hero-secondary:hover {
            background: white;
            color: #800000;
            transform: translateY(-3px);
        }
        .stats-section {
            padding: 60px 0;
            background: #f8f5f0;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        .stat-item {
            text-align: center;
        }
        .stat-number {
            font-size: 2.8rem;
            font-weight: 800;
            color: #800000;
        }
        .stat-label {
            color: #666;
            font-size: 1rem;
        }
        .features-section {
            padding: 80px 20px;
            max-width: 1200px;
            margin: 0 auto;
        }
        .features-section h2 {
            text-align: center;
            font-size: 2.5rem;
            color: #800000;
            margin-bottom: 50px;
        }
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
        }
        .feature-card {
            background: white;
            padding: 40px 30px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 5px 30px rgba(0,0,0,0.05);
            transition: all 0.3s;
            border: 1px solid #f0edeb;
        }
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 50px rgba(128,0,0,0.1);
            border-color: #d4af37;
        }
        .feature-icon {
            font-size: 3rem;
            margin-bottom: 20px;
        }
        .feature-card h3 {
            color: #800000;
            margin-bottom: 15px;
        }
        .feature-card p {
            color: #666;
            line-height: 1.7;
        }
        .dg-section {
            background: white;
            padding: 80px 0;
        }
        .dg-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 50px;
            align-items: center;
        }
        .dg-image img {
            width: 100%;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        }
        .dg-message h2 {
            color: #800000;
            font-size: 2rem;
            margin-bottom: 10px;
        }
        .dg-message h3 {
            color: #d4af37;
            margin-bottom: 20px;
        }
        .dg-message p {
            color: #555;
            line-height: 1.8;
            margin-bottom: 15px;
        }
        .dg-message .tagline {
            font-size: 1.3rem;
            font-weight: 700;
            color: #800000;
        }
        @media (max-width: 768px) {
            .hero-content h1 { font-size: 2.2rem; }
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
            .dg-container { grid-template-columns: 1fr; }
            .features-grid { grid-template-columns: 1fr; }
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
                <li><a href="index.php" class="active">Home</a></li>
                <li><a href="courses.php">Courses</a></li>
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
                <a href="#" id="forgotPassword" style="color:#800000;">Forgot Password?</a>
            </p>
            <p style="text-align: center; margin-top: 10px;">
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
                    <p style="font-size: 0.8rem; color: #999; margin-top: 5px;">Admin accounts are created by system administrators only.</p>
                </div>

                <button type="submit" style="width:100%; padding:14px; background:#800000; color:white; border:none; border-radius:10px; font-weight:600; cursor:pointer;">Create Account</button>
            </form>
            <p style="text-align: center; margin-top: 15px;">
                Already have an account? <a href="#" id="switchToLogin" style="color:#800000; font-weight:600;">Login</a>
            </p>
        </div>
    </div>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-content">
            <h1>Welcome to NACETEM Digital Academy</h1>
            <p>Access cutting-edge knowledge in science, technology, and innovation management. Learn from experts and earn recognized certifications.</p>
            <div class="hero-buttons">
                <a href="courses.php" class="btn-hero btn-hero-primary">Explore Courses</a>
                <?php if (!$isLoggedIn): ?>
                    <a href="#" id="signupBtnHero" class="btn-hero btn-hero-secondary">Get Started Free</a>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="stats-grid">
            <div class="stat-item">
                <div class="stat-number">4+</div>
                <div class="stat-label">M.Tech Programs</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">1+</div>
                <div class="stat-label">PGD Programs</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">3+</div>
                <div class="stat-label">Short Courses</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">100+</div>
                <div class="stat-label">Students Enrolled</div>
            </div>
        </div>
    </section>

    <!-- Director General Section -->
    <section class="dg-section">
        <div class="dg-container">
            <div class="dg-image">
                <img src="images/8J5A0040.JPG" alt="Dr Olushola Odusanya">
            </div>
            <div class="dg-message">
                <h2>Welcome Message</h2>
                <h3>Dr Olushola Odusanya, Director General</h3>
                <p>Welcome to NACETEM Digital Academy, a dynamic learning hub powered by the National Centre for Technology Management.</p>
                <p>At NACETEM, we believe that knowledge is the engine of national transformation. Through this digital academy, we are opening our doors to the world, delivering cutting-edge insights in science, technology, innovation policy, digital transformation, research management, and strategic leadership.</p>
                <p>This platform is more than an e-learning system. It is a space for thinkers, policymakers, researchers, professionals, and future leaders to sharpen their skills, expand their perspectives, and drive meaningful impact.</p>
                <p class="tagline">Learn. Innovate. Transform.</p>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section">
        <h2>Why Choose NACETEM Digital Academy?</h2>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">🎓</div>
                <h3>Self-Paced Learning</h3>
                <p>Learn at your own pace with flexible video courses accessible anytime, anywhere.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">📊</div>
                <h3>Track Progress</h3>
                <p>Monitor your learning journey with detailed progress tracking and completion certificates.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">👨‍🏫</div>
                <h3>Expert Lectures</h3>
                <p>High-quality video content from subject matter experts and industry leaders.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">📜</div>
                <h3>Earn Certificates</h3>
                <p>Get recognized with official certificates upon course completion and assessment.</p>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer id="contact">
        <div class="footer-container">
            <div class="footer-section">
                <h3>Contact Us</h3>
                <p>📍 National Centre for Technology Management,<br>No 3 Dunukofia Street, Area 11, Garki, Abuja</p>
                <p>📧 dg.ceo@nacetem.gov.ng</p>
                <p>📞 08057070192, 08038182168</p>
            </div>
            <div class="footer-section">
                <h3>Quick Links</h3>
                <p><a href="courses.php">Courses</a></p>
                <p><a href="about.php">About Us</a></p>
                <p><a href="community.php">Community</a></p>
                <p><a href="contact.php">Contact</a></p>
            </div>
        </div>
        <div class="copyright">
            <p>&copy; 2024 NACETEM Digital Academy. All rights reserved.</p>
        </div>
    </footer>

    <script src="script.js"></script>
    <script>
        // Hero signup button
        document.getElementById('signupBtnHero')?.addEventListener('click', function(e) {
            e.preventDefault();
            document.getElementById('signupModal').style.display = 'block';
        });

        // Forgot password link in modal
        document.getElementById('forgotPassword')?.addEventListener('click', function(e) {
            e.preventDefault();
            document.getElementById('loginModal').style.display = 'none';
            const email = prompt('Enter your email address to reset your password:');
            if (email) {
                alert('Password reset link sent to ' + email + ' (Demo mode)');
            }
        });
    </script>
</body>
</html>