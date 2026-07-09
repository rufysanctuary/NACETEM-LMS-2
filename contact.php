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
    <title>Contact Us - NACETEM Digital Academy</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <style>
        .contact-container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }
        .contact-hero {
            background: linear-gradient(135deg, #800000 0%, #4a0000 100%);
            padding: 60px 0;
            color: white;
            text-align: center;
            border-radius: 20px;
            margin-bottom: 40px;
        }
        .contact-hero h1 {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 10px;
        }
        .contact-hero p {
            font-size: 1.2rem;
            opacity: 0.9;
        }
        .contact-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
        }
        .contact-info-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        .contact-info-card h2 {
            color: #800000;
            margin-bottom: 20px;
            font-size: 1.5rem;
            border-bottom: 2px solid #f0edeb;
            padding-bottom: 15px;
        }
        .contact-info-item {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
            padding: 15px;
            background: #f9f8f6;
            border-radius: 10px;
            transition: all 0.3s;
        }
        .contact-info-item:hover {
            background: #f0edeb;
            transform: translateX(5px);
        }
        .contact-info-item .icon {
            font-size: 1.8rem;
            min-width: 50px;
            text-align: center;
        }
        .contact-info-item .details {
            flex: 1;
        }
        .contact-info-item .details h4 {
            color: #800000;
            margin-bottom: 5px;
        }
        .contact-info-item .details p {
            color: #666;
            margin: 3px 0;
        }
        .contact-info-item .details a {
            color: #800000;
            text-decoration: none;
        }
        .contact-info-item .details a:hover {
            text-decoration: underline;
        }
        .contact-form-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        .contact-form-card h2 {
            color: #800000;
            margin-bottom: 20px;
            font-size: 1.5rem;
            border-bottom: 2px solid #f0edeb;
            padding-bottom: 15px;
        }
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
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #f0edeb;
            border-radius: 10px;
            font-size: 1rem;
            transition: border-color 0.3s;
        }
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #800000;
        }
        .btn-submit {
            padding: 14px 40px;
            background: #800000;
            color: white;
            border: none;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }
        .btn-submit:hover {
            background: #4a0000;
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(128,0,0,0.3);
        }
        .working-hours {
            margin-top: 20px;
            padding: 20px;
            background: #f9f8f6;
            border-radius: 10px;
            border-left: 4px solid #d4af37;
        }
        .working-hours h4 {
            color: #800000;
            margin-bottom: 10px;
        }
        .working-hours p {
            color: #666;
            margin: 5px 0;
        }
        .map-section {
            margin-top: 40px;
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        .map-section h3 {
            color: #800000;
            margin-bottom: 15px;
        }
        .map-placeholder {
            background: #f0edeb;
            height: 250px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #666;
            font-size: 1.2rem;
        }
        @media (max-width: 768px) {
            .contact-grid {
                grid-template-columns: 1fr;
            }
            .contact-hero h1 {
                font-size: 2rem;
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
                <li><a href="contact.php" class="active">Contact</a></li>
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

    <div class="contact-container">
        <!-- Hero -->
        <div class="contact-hero">
            <div class="contact-hero-content">
                <h1>Get In Touch</h1>
                <p>We'd love to hear from you. Reach out to us with any questions or feedback.</p>
            </div>
        </div>

        <!-- Contact Grid -->
        <div class="contact-grid">
            <!-- Contact Information -->
            <div class="contact-info-card">
                <h2>Contact Information</h2>

                <div class="contact-info-item">
                    <div class="icon">📍</div>
                    <div class="details">
                        <h4>Office Address</h4>
                        <p>National Centre for Technology Management (NACETEM)</p>
                        <p>P.M.B. 012, Obafemi Awolowo University</p>
                        <p>Ile-Ife, Osun State, Nigeria</p>
                    </div>
                </div>

                <div class="contact-info-item">
                    <div class="icon">📞</div>
                    <div class="details">
                        <h4>Phone Numbers</h4>
                        <p><a href="tel:+2348063753640">08063753640</a></p>
                        <p><a href="tel:+2348055154949">08055154949</a></p>
                    </div>
                </div>

                <div class="contact-info-item">
                    <div class="icon">📧</div>
                    <div class="details">
                        <h4>Email Addresses</h4>
                        <p><a href="mailto:dg.ceo@nacetem.gov.ng">dg.ceo@nacetem.gov.ng</a></p>
                        <p><a href="mailto:info@nacetem.gov.ng">info@nacetem.gov.ng</a></p>
                    </div>
                </div>

                <div class="working-hours">
                    <h4>🕐 Working Hours</h4>
                    <p><strong>Monday – Friday:</strong> 8:00 AM – 4:00 PM</p>
                    <p><strong>Saturday & Sunday:</strong> Closed</p>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="contact-form-card">
                <h2>Send Us a Message</h2>
                <form id="contactForm">
                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" id="contactName" placeholder="Your full name" required>
                    </div>
                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" id="contactEmail" placeholder="Your email address" required>
                    </div>
                    <div class="form-group">
                        <label>Phone Number</label>
                        <input type="tel" id="contactPhone" placeholder="Your phone number">
                    </div>
                    <div class="form-group">
                        <label>Subject</label>
                        <input type="text" id="contactSubject" placeholder="Subject of your message">
                    </div>
                    <div class="form-group">
                        <label>Message</label>
                        <textarea id="contactMessage" rows="5" placeholder="Your message..." required></textarea>
                    </div>
                    <button type="submit" class="btn-submit">Send Message</button>
                </form>
                <div id="contactStatus" style="margin-top:15px;"></div>
            </div>
        </div>

        <!-- Map Section -->
        <div class="map-section">
            <h3>📍 Find Us</h3>
            <div class="map-placeholder">
                <div style="text-align:center;">
                    <div style="font-size:3rem; margin-bottom:10px;">🗺️</div>
                    <p>National Centre for Technology Management (NACETEM)</p>
                    <p style="font-size:0.9rem; color:#999;">P.M.B. 012, Obafemi Awolowo University, Ile-Ife, Osun State</p>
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
    <script>
        document.getElementById('contactForm')?.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const name = document.getElementById('contactName').value;
            const email = document.getElementById('contactEmail').value;
            const phone = document.getElementById('contactPhone').value;
            const subject = document.getElementById('contactSubject').value || 'Contact from Website';
            const message = document.getElementById('contactMessage').value;
            
            // Create mailto link
            const mailtoLink = `mailto:dg.ceo@nacetem.gov.ng?subject=${encodeURIComponent(subject)}&body=Name: ${name}%0AEmail: ${email}%0APhone: ${phone}%0A%0AMessage:%0A${message}`;
            window.location.href = mailtoLink;
            
            const status = document.getElementById('contactStatus');
            status.innerHTML = '<p style="color:green; font-weight:600;">✅ Thank you! Your email client will open to send the message.</p>';
            this.reset();
            
            setTimeout(() => { status.innerHTML = ''; }, 5000);
        });
    </script>
</body>
</html>