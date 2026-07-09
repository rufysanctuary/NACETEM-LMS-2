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
    <title>About - NACETEM Digital Academy</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .about-container {
            max-width: 800px;
            margin: 40px auto;
            padding: 0 20px;
        }
        .about-content {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }
        .about-content h1 {
            color: #800000;
            text-align: center;
            margin-bottom: 30px;
            font-size: 2.5rem;
        }
        .about-content p {
            line-height: 1.8;
            margin-bottom: 20px;
            color: #555;
        }
        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-top: 40px;
            text-align: center;
        }
        .stat-number {
            font-size: 2.5rem;
            font-weight: 800;
            color: #800000;
            display: block;
        }
        .stat-label {
            color: #666;
        }
        @media (max-width: 768px) {
            .stats {
                grid-template-columns: 1fr;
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
                <li><a href="about.php" class="active">About</a></li>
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
            <h2 style="color: #800000;">Login</h2>
            <form id="loginForm">
                <input type="email" id="loginEmail" placeholder="Email" required>
                <input type="password" id="loginPassword" placeholder="Password" required>
                <button type="submit">Login</button>
            </form>
            <p>Don't have an account? <a href="#" id="switchToSignup">Sign up</a></p>
        </div>
    </div>

    <!-- Signup Modal -->
    <div id="signupModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2 style="color: #800000;">Sign Up</h2>
            <form id="signupForm">
                <input type="text" id="signupName" placeholder="Full Name" required>
                <input type="email" id="signupEmail" placeholder="Email" required>
                <input type="password" id="signupPassword" placeholder="Password" required>
                <input type="password" id="signupConfirmPassword" placeholder="Confirm Password" required>
                <button type="submit">Sign Up</button>
            </form>
            <p>Already have an account? <a href="#" id="switchToLogin">Login</a></p>
        </div>
    </div>

    <div class="about-container">
        <div class="about-content">
            <h1>About NACETEM Digital Academy</h1>
            
            <p>NACETEM Digital Academy is the official e-learning platform and training arm of the National Centre for Technology Management (NACETEM), Nigeria's premier institution dedicated to advancing science, technology and innovation management for national development.</p>
            
            <p>The Academy was created to ease access to high-quality digital learning, skills development, and policy-oriented training for learners across Nigeria and beyond. It brings NACETEM's decades of expertise in research, capacity building, and science-technology policy into a comprehensive online education environment designed for today's digital era.</p>
            
            <p>NACETEM Digital Academy supports Nigeria's transformation into a knowledge-based economy by empowering learners with relevant competencies in emerging fields, including innovation policy, technology management, digital skills, and data-driven decision-making.</p>
            
            <p>This digital academy is a product of NACETEM's mission to build human capital for effective science, technology and innovation governance, policy formulation, and implementation, extending training beyond traditional classrooms to meet the needs of modern learners at scale.</p>
            
            <div class="stats">
                <div>
                    <span class="stat-number">4+</span>
                    <span class="stat-label">M.Tech Programs</span>
                </div>
                <div>
                    <span class="stat-number">1+</span>
                    <span class="stat-label">PGD Programs</span>
                </div>
                <div>
                    <span class="stat-number">3+</span>
                    <span class="stat-label">Short Courses</span>
                </div>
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