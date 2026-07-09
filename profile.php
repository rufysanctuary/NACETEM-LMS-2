<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}
$userName = $_SESSION['user_name'] ?? '';
$userRole = $_SESSION['user_role'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - NACETEM Digital Academy</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .profile-container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 0 20px;
        }
        .profile-header {
            background: linear-gradient(135deg, #800000, #4a0000);
            color: white;
            padding: 40px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            gap: 30px;
            margin-bottom: 30px;
        }
        .profile-avatar {
            width: 100px;
            height: 100px;
            background: #d4af37;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            font-weight: 800;
            color: #800000;
        }
        .profile-info h1 { font-size: 2rem; }
        .profile-badge {
            background: #d4af37;
            color: #800000;
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: 600;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            text-align: center;
        }
        .stat-number {
            font-size: 2.5rem;
            font-weight: 800;
            color: #800000;
        }
        .stat-label { color: #666; }
        .section {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            margin-bottom: 30px;
        }
        .section h2 {
            color: #800000;
            margin-bottom: 20px;
            border-bottom: 2px solid #f0edeb;
            padding-bottom: 15px;
        }
        .course-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            border-bottom: 1px solid #f0edeb;
        }
        .course-item:last-child { border-bottom: none; }
        .course-item .title { font-weight: 600; }
        .certificate-item {
            padding: 15px;
            border: 1px solid #f0edeb;
            border-radius: 10px;
            margin-bottom: 10px;
        }
        @media (max-width: 768px) {
            .profile-header { flex-direction: column; text-align: center; }
            .stats-grid { grid-template-columns: 1fr; }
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
                <li><a href="#contact">Contact</a></li>
                <li><span class="user-name">👋 <?php echo htmlspecialchars($userName); ?></span></li>
                <li><a href="profile.php" class="active">Profile</a></li>
                <li><a href="logout.php" class="btn-logout">Logout</a></li>
            </ul>
        </div>
    </nav>

    <div class="profile-container">
        <div class="profile-header">
            <div class="profile-avatar"><?php echo strtoupper(substr($userName, 0, 2)); ?></div>
            <div class="profile-info">
                <h1><?php echo htmlspecialchars($userName); ?></h1>
                <p><?php echo htmlspecialchars($_SESSION['user_email'] ?? ''); ?></p>
                <span class="profile-badge"><?php echo ucfirst($userRole); ?></span>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number">0</div>
                <div class="stat-label">Courses Enrolled</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">0</div>
                <div class="stat-label">Courses Completed</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">0</div>
                <div class="stat-label">Certificates Earned</div>
            </div>
        </div>

        <div class="section">
            <h2>My Courses</h2>
            <p style="color: #666;">You haven't enrolled in any courses yet. <a href="courses.php">Browse courses</a></p>
        </div>

        <div class="section">
            <h2>My Certificates</h2>
            <p style="color: #666;">Complete courses to earn certificates.</p>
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