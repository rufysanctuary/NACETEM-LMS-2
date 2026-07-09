<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}
$userName = $_SESSION['user_name'] ?? '';
$userRole = $_SESSION['user_role'] ?? '';
$userId = $_SESSION['user_id'] ?? '';

// Get course ID from URL
$courseId = isset($_GET['course']) ? intval($_GET['course']) : 1;

// Only Nanotechnology (course_id=1) has videos
$hasVideos = ($courseId == 1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Player - NACETEM Digital Academy</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .player-container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 30px;
        }

        .video-section {
            background: white;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 5px 30px rgba(0,0,0,0.08);
        }

        .video-section video {
            width: 100%;
            border-radius: 15px;
            background: #000;
        }

        .video-info {
            margin-top: 20px;
        }

        .video-info h2 {
            color: #800000;
            margin-bottom: 10px;
        }

        .video-info p {
            color: #666;
        }

        .progress-section {
            background: white;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 5px 30px rgba(0,0,0,0.08);
            margin-bottom: 20px;
        }

        .progress-bar {
            width: 100%;
            height: 12px;
            background: #f0edeb;
            border-radius: 10px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #800000, #d4af37);
            transition: width 0.5s ease;
        }

        .progress-text {
            text-align: center;
            font-size: 1.2rem;
            font-weight: 700;
            color: #800000;
            margin-top: 10px;
        }

        .playlist {
            background: white;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 5px 30px rgba(0,0,0,0.08);
        }

        .playlist-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            border-bottom: 1px solid #f0edeb;
            cursor: pointer;
            transition: all 0.3s;
            border-radius: 10px;
        }

        .playlist-item:hover {
            background: #f8f5f0;
        }

        .playlist-item.active {
            background: #f0e6e6;
            border-left: 4px solid #800000;
        }

        .playlist-item .status {
            font-weight: 600;
            font-size: 0.9rem;
        }

        .status.completed {
            color: #28a745;
        }

        .status.pending {
            color: #ffc107;
        }

        .exam-section {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 5px 30px rgba(0,0,0,0.08);
            margin-top: 30px;
            display: none;
        }

        .exam-section.visible {
            display: block;
        }

        .exam-section h2 {
            color: #800000;
            margin-bottom: 20px;
            text-align: center;
        }

        .question {
            margin-bottom: 25px;
            padding: 20px;
            background: #f8f5f0;
            border-radius: 15px;
        }

        .question p {
            font-weight: 600;
            color: #333;
            margin-bottom: 12px;
        }

        .question label {
            display: block;
            padding: 10px 15px;
            margin: 5px 0;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s;
            border: 2px solid transparent;
        }

        .question label:hover {
            background: #f0edeb;
        }

        .question input[type="radio"] {
            margin-right: 10px;
        }

        .btn-submit-exam {
            display: block;
            width: 100%;
            padding: 15px;
            background: #800000;
            color: white;
            border: none;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-submit-exam:hover {
            background: #4a0000;
            transform: translateY(-2px);
        }

        .result-box {
            text-align: center;
            padding: 30px;
            border-radius: 15px;
            margin-top: 20px;
            display: none;
        }

        .result-box.pass {
            background: #d4edda;
            border: 2px solid #28a745;
            display: block;
        }

        .result-box.fail {
            background: #f8d7da;
            border: 2px solid #dc3545;
            display: block;
        }

        .result-box h3 {
            font-size: 2rem;
            margin-bottom: 10px;
        }

        .btn-certificate {
            display: inline-block;
            padding: 15px 40px;
            background: #d4af37;
            color: #800000;
            border: none;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            margin-top: 15px;
        }

        .btn-certificate:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(212, 175, 55, 0.3);
        }

        /* Certificate Modal */
        .certificate-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.7);
            z-index: 2000;
            overflow-y: auto;
            padding: 20px;
        }

        .certificate-modal-content {
            max-width: 850px;
            margin: 40px auto;
            background: white;
            border-radius: 20px;
            padding: 40px;
            position: relative;
        }

        .certificate-modal .close-cert {
            position: absolute;
            top: 15px;
            right: 20px;
            font-size: 2rem;
            cursor: pointer;
            color: #999;
            transition: color 0.3s;
        }

        .certificate-modal .close-cert:hover {
            color: #800000;
        }

        .certificate {
            text-align: center;
            padding: 50px;
            border: 25px double #800000;
            background: white;
            font-family: 'Times New Roman', serif;
        }

        .certificate .logo {
            max-width: 120px;
            margin-bottom: 20px;
        }

        .certificate h1 {
            color: #800000;
            font-size: 2rem;
            letter-spacing: 2px;
            margin-bottom: 5px;
        }

        .certificate .subtitle {
            color: #666;
            font-size: 1.1rem;
            margin-bottom: 30px;
        }

        .certificate .divider {
            width: 150px;
            height: 3px;
            background: #d4af37;
            margin: 20px auto;
        }

        .certificate .cert-title {
            font-size: 2.5rem;
            color: #800000;
            font-weight: 700;
            letter-spacing: 4px;
            margin: 20px 0;
        }

        .certificate .student-name {
            font-size: 2.8rem;
            font-weight: 700;
            color: #800000;
            margin: 20px 0;
            border-bottom: 3px solid #d4af37;
            display: inline-block;
            padding-bottom: 10px;
        }

        .certificate .course-name {
            font-size: 1.8rem;
            color: #333;
            margin: 15px 0;
        }

        .certificate .score {
            font-size: 1.5rem;
            color: #800000;
            font-weight: 700;
        }

        .certificate .date {
            color: #666;
            margin: 20px 0;
        }

        .certificate .signatures {
            display: flex;
            justify-content: space-around;
            margin-top: 50px;
            padding-top: 30px;
            border-top: 1px solid #eee;
        }

        .certificate .signature-line {
            width: 200px;
            border-top: 2px solid #333;
            margin: 0 auto 10px;
        }

        .certificate .signature-name {
            font-weight: 600;
            font-size: 1.1rem;
        }

        .certificate .signature-title {
            color: #666;
            font-size: 0.9rem;
        }

        .certificate .cert-id {
            margin-top: 30px;
            font-size: 0.8rem;
            color: #999;
            font-family: monospace;
        }

        .btn-print {
            display: inline-block;
            padding: 12px 30px;
            background: #800000;
            color: white;
            border: none;
            border-radius: 50px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 20px;
        }

        .btn-print:hover {
            background: #4a0000;
        }

        @media (max-width: 768px) {
            .player-container {
                grid-template-columns: 1fr;
            }
            .certificate .student-name {
                font-size: 2rem;
            }
            .certificate .signatures {
                flex-direction: column;
                gap: 30px;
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
                <li><a href="courses.php" class="active">Courses</a></li>
                <li><a href="community.php">Community</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="#contact">Contact</a></li>
                <li><span class="user-name">👋 <?php echo htmlspecialchars($userName); ?></span></li>
                <li><a href="profile.php">Profile</a></li>
                <li><a href="logout.php" class="btn-logout">Logout</a></li>
            </ul>
        </div>
    </nav>

    <div class="player-container">
        <!-- Video Section -->
        <div>
            <!-- Progress -->
            <div class="progress-section">
                <h3 style="color: #800000; margin-bottom: 15px;">📊 Your Progress</h3>
                <div class="progress-bar">
                    <div id="progressFill" class="progress-fill" style="width: 0%;"></div>
                </div>
                <div class="progress-text" id="progressText">0% Complete</div>
            </div>

            <!-- Video Player -->
            <div class="video-section">
                <video id="videoPlayer" controls>
                    <source src="" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
                <div class="video-info">
                    <h2 id="videoTitle">Select a video to start</h2>
                    <p id="videoDescription"></p>
                </div>
            </div>
        </div>

        <!-- Playlist -->
        <div>
            <div class="playlist">
                <h3 style="color: #800000; margin-bottom: 20px;">📚 Course Content</h3>
                <?php if ($hasVideos): ?>
                    <div class="playlist-item active" onclick="loadVideo(1)" id="playlist-1">
                        <span>🎬 Module 1: Introduction to Nanotechnology</span>
                        <span class="status pending" id="status-1">⏳ Not watched</span>
                    </div>
                    <div class="playlist-item" onclick="loadVideo(2)" id="playlist-2">
                        <span>🎬 Module 2: Nanomaterials and Properties</span>
                        <span class="status pending" id="status-2">⏳ Not watched</span>
                    </div>
                <?php else: ?>
                    <p style="color: #666; text-align: center;">No videos available for this course yet.</p>
                <?php endif; ?>
            </div>

            <!-- Exam Section -->
            <div class="exam-section" id="examSection">
                <h2>📝 Final Examination</h2>
                <p style="text-align: center; color: #666; margin-bottom: 20px;">
                    Answer all 10 questions. Pass mark: <strong style="color: #800000;">7/10</strong>
                </p>
                <form id="examForm">
                    <?php
                    $examQuestions = [
                        [
                            'q' => 'What is nanotechnology?',
                            'options' => [
                                'A. The study of planets',
                                'B. The science of very small materials and structures',
                                'C. The study of large buildings',
                                'D. The science of weather'
                            ],
                            'correct' => 1
                        ],
                        [
                            'q' => 'A nanometer (nm) is equal to:',
                            'options' => [
                                'A. One meter',
                                'B. One centimeter',
                                'C. One billionth of a meter',
                                'D. One thousand meters'
                            ],
                            'correct' => 2
                        ],
                        [
                            'q' => 'Which of the following is commonly measured in nanometers?',
                            'options' => [
                                'A. Football field',
                                'B. Human hair',
                                'C. Molecules and atoms',
                                'D. Mountains'
                            ],
                            'correct' => 2
                        ],
                        [
                            'q' => 'Which industry uses nanotechnology to develop targeted drug delivery systems?',
                            'options' => [
                                'A. Agriculture',
                                'B. Medicine',
                                'C. Banking',
                                'D. Tourism'
                            ],
                            'correct' => 1
                        ],
                        [
                            'q' => 'Which of the following is an advantage of nanotechnology?',
                            'options' => [
                                'A. Increased pollution only',
                                'B. Improved medical treatments',
                                'C. Slower computers',
                                'D. Reduced product quality'
                            ],
                            'correct' => 1
                        ],
                        [
                            'q' => 'Nanotechnology helps make electronic devices:',
                            'options' => [
                                'A. Bigger and heavier',
                                'B. Smaller and faster',
                                'C. Larger and slower',
                                'D. More expensive only'
                            ],
                            'correct' => 1
                        ],
                        [
                            'q' => 'Which material is well known for its exceptional strength and is widely studied in nanotechnology?',
                            'options' => [
                                'A. Wood',
                                'B. Graphene',
                                'C. Cotton',
                                'D. Paper'
                            ],
                            'correct' => 1
                        ],
                        [
                            'q' => 'Nanotechnology can be used in agriculture to:',
                            'options' => [
                                'A. Destroy all crops',
                                'B. Improve fertilizer and pesticide delivery',
                                'C. Stop rainfall',
                                'D. Increase soil erosion'
                            ],
                            'correct' => 1
                        ],
                        [
                            'q' => 'One challenge of nanotechnology is:',
                            'options' => [
                                'A. It cannot be used in medicine.',
                                'B. It has no practical applications.',
                                'C. Its possible environmental and health impacts need further study.',
                                'D. It only works in space.'
                            ],
                            'correct' => 2
                        ],
                        [
                            'q' => 'Which of the following products may contain nanotechnology?',
                            'options' => [
                                'A. Sunscreen',
                                'B. Smartphones',
                                'C. Medical bandages',
                                'D. All of the above'
                            ],
                            'correct' => 3
                        ]
                    ];

                    foreach ($examQuestions as $index => $q) {
                        echo '<div class="question">';
                        echo '<p>' . ($index + 1) . '. ' . $q['q'] . '</p>';
                        foreach ($q['options'] as $optIndex => $option) {
                            echo '<label>';
                            echo '<input type="radio" name="q' . $index . '" value="' . $optIndex . '" required>';
                            echo $option;
                            echo '</label>';
                        }
                        echo '</div>';
                    }
                    ?>
                    <button type="submit" class="btn-submit-exam">📤 Submit Exam</button>
                </form>
                <div id="examResult" class="result-box"></div>
            </div>
        </div>
    </div>

    <!-- Certificate Modal -->
    <div id="certificateModal" class="certificate-modal">
        <div class="certificate-modal-content">
            <span class="close-cert" onclick="closeCertificate()">&times;</span>
            <div id="certificateContent" class="certificate">
                <img src="images/nacetem logo.png" alt="NACETEM Logo" class="logo">
                <h1>NATIONAL CENTRE FOR TECHNOLOGY MANAGEMENT</h1>
                <p class="subtitle">NACETEM Digital Academy</p>
                <div class="divider"></div>
                <div class="cert-title">CERTIFICATE OF COMPLETION</div>
                <p style="font-size: 1.2rem; color: #666;">This is to certify that</p>
                <div class="student-name" id="certStudentName"><?php echo htmlspecialchars($userName); ?></div>
                <p style="font-size: 1.1rem; color: #666;">has successfully completed the course</p>
                <div class="course-name">M.Tech Nanotechnology</div>
                <p style="margin: 10px 0;">with a score of</p>
                <div class="score" id="certScore">0/10</div>
                <p class="date">Completed on: <span id="certDate"></span></p>
                <div class="divider"></div>
                <div class="signatures">
                    <div>
                        <div class="signature-line"></div>
                        <div class="signature-name">Dr Olushola Odusanya</div>
                        <div class="signature-title">Director General</div>
                    </div>
                    <div>
                        <div class="signature-line"></div>
                        <div class="signature-name">NACETEM</div>
                        <div class="signature-title">Official Seal</div>
                    </div>
                </div>
                <div class="cert-id">Certificate ID: <span id="certId"></span></div>
            </div>
            <div style="text-align: center; margin-top: 20px;">
                <button class="btn-print" onclick="printCertificate()">🖨️ Print Certificate</button>
                <button class="btn-print" onclick="downloadCertificate()" style="background: #d4af37; color: #800000;">⬇️ Download Certificate</button>
            </div>
        </div>
    </div>

    <footer>
        <div class="copyright">
            <p>&copy; 2024 NACETEM Digital Academy. All rights reserved.</p>
        </div>
    </footer>

    <script>
        // ============================================
        // VIDEO PLAYER & PROGRESS
        // ============================================

        let currentVideo = 1;
        let video1Completed = false;
        let video2Completed = false;
        let examPassed = false;

        // Load saved progress from localStorage
        function loadProgress() {
            const saved = localStorage.getItem('nanotech_progress');
            if (saved) {
                const data = JSON.parse(saved);
                video1Completed = data.video1 || false;
                video2Completed = data.video2 || false;
                examPassed = data.examPassed || false;
                updateProgressDisplay();
            }
        }

        // Save progress to localStorage
        function saveProgress() {
            const data = {
                video1: video1Completed,
                video2: video2Completed,
                examPassed: examPassed
            };
            localStorage.setItem('nanotech_progress', JSON.stringify(data));
        }

        // Update progress display
        function updateProgressDisplay() {
            let completed = 0;
            if (video1Completed) completed++;
            if (video2Completed) completed++;
            const percent = (completed / 2) * 100;

            document.getElementById('progressFill').style.width = percent + '%';
            document.getElementById('progressText').textContent = Math.round(percent) + '% Complete';

            // Update status badges
            document.getElementById('status-1').textContent = video1Completed ? '✅ Completed' : '⏳ Not watched';
            document.getElementById('status-1').className = video1Completed ? 'status completed' : 'status pending';

            document.getElementById('status-2').textContent = video2Completed ? '✅ Completed' : '⏳ Not watched';
            document.getElementById('status-2').className = video2Completed ? 'status completed' : 'status pending';

            // Show exam if both videos completed
            if (video1Completed && video2Completed && !examPassed) {
                document.getElementById('examSection').classList.add('visible');
            } else if (examPassed) {
                document.getElementById('examSection').classList.add('visible');
                document.getElementById('examForm').style.display = 'none';
                document.getElementById('examResult').className = 'result-box pass';
                document.getElementById('examResult').innerHTML = `
                    <h3>🎉 You've already passed this exam!</h3>
                    <p>Your certificate is ready below.</p>
                    <button class="btn-certificate" onclick="showCertificate()">📜 View Certificate</button>
                `;
            }
        }

        // Load video
        function loadVideo(videoNum) {
            currentVideo = videoNum;
            const player = document.getElementById('videoPlayer');
            const title = document.getElementById('videoTitle');
            const desc = document.getElementById('videoDescription');

            // Remove active class from all playlist items
            document.querySelectorAll('.playlist-item').forEach(item => {
                item.classList.remove('active');
            });

            if (videoNum === 1) {
                player.src = 'videos/course1/video1.mp4';
                title.textContent = 'Module 1: Introduction to Nanotechnology';
                desc.textContent = 'An Introductory Nanotechnology course explores nanoscale science and engineering, focusing on core ideas, applications, and methods.';
                document.getElementById('playlist-1').classList.add('active');
            } else {
                player.src = 'videos/course1/video2.mp4';
                title.textContent = 'Module 2: Nanomaterials and Properties';
                desc.textContent = 'This module covers types of nanomaterials, key properties, and real-world uses in sensors, coatings, and drug delivery.';
                document.getElementById('playlist-2').classList.add('active');
            }

            player.load();
            player.play();

            // Track progress
            player.ontimeupdate = function() {
                const progress = (this.currentTime / this.duration) * 100;
                if (progress >= 90) {
                    if (currentVideo === 1 && !video1Completed) {
                        video1Completed = true;
                        saveProgress();
                        updateProgressDisplay();
                        alert('✅ Great! You completed Module 1. Progress: 50%');
                    } else if (currentVideo === 2 && !video2Completed) {
                        video2Completed = true;
                        saveProgress();
                        updateProgressDisplay();
                        alert('🎉 Congratulations! You completed all videos! Progress: 100%');
                        document.getElementById('examSection').classList.add('visible');
                        document.getElementById('examSection').scrollIntoView({ behavior: 'smooth' });
                    }
                }
            };

            player.onended = function() {
                if (currentVideo === 1 && !video1Completed) {
                    video1Completed = true;
                    saveProgress();
                    updateProgressDisplay();
                    alert('✅ Great! You completed Module 1. Progress: 50%');
                } else if (currentVideo === 2 && !video2Completed) {
                    video2Completed = true;
                    saveProgress();
                    updateProgressDisplay();
                    alert('🎉 Congratulations! You completed all videos! Progress: 100%');
                    document.getElementById('examSection').classList.add('visible');
                    document.getElementById('examSection').scrollIntoView({ behavior: 'smooth' });
                }
            };
        }

        // ============================================
        // EXAM
        // ============================================

        document.getElementById('examForm').addEventListener('submit', function(e) {
            e.preventDefault();

            let score = 0;
            const totalQuestions = 10;
            const correctAnswers = [1, 2, 2, 1, 1, 1, 1, 1, 2, 3];

            for (let i = 0; i < totalQuestions; i++) {
                const selected = document.querySelector('input[name="q' + i + '"]:checked');
                if (selected && parseInt(selected.value) === correctAnswers[i]) {
                    score++;
                }
            }

            const resultDiv = document.getElementById('examResult');
            const passed = score >= 7;

            if (passed) {
                examPassed = true;
                saveProgress();
                resultDiv.className = 'result-box pass';
                resultDiv.innerHTML = `
                    <h3>🎉 Congratulations!</h3>
                    <p style="font-size: 2rem; font-weight: 700;">${score}/10</p>
                    <p>You passed the exam!</p>
                    <button class="btn-certificate" onclick="showCertificate()">📜 View Your Certificate</button>
                `;
                document.getElementById('examForm').style.display = 'none';
            } else {
                resultDiv.className = 'result-box fail';
                resultDiv.innerHTML = `
                    <h3>😔 Not Quite</h3>
                    <p style="font-size: 2rem; font-weight: 700;">${score}/10</p>
                    <p>You need 7/10 to pass. Please try again.</p>
                    <button class="btn-print" onclick="location.reload()" style="background: #800000; color: white;">Try Again</button>
                `;
            }
        });

        // ============================================
        // CERTIFICATE
        // ============================================

        function showCertificate() {
            const score = localStorage.getItem('nanotech_score') || '7/10';
            const today = new Date().toLocaleDateString('en-GB', {
                day: 'numeric',
                month: 'long',
                year: 'numeric'
            });
            const certId = 'NAC-' + Date.now() + '-' + Math.random().toString(36).substr(2, 6).toUpperCase();

            document.getElementById('certScore').textContent = score;
            document.getElementById('certDate').textContent = today;
            document.getElementById('certId').textContent = certId;

            document.getElementById('certificateModal').style.display = 'block';
            document.body.style.overflow = 'hidden';
        }

        function closeCertificate() {
            document.getElementById('certificateModal').style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        function printCertificate() {
            const printContent = document.getElementById('certificateContent').innerHTML;
            const printWindow = window.open('', '_blank');
            printWindow.document.write(`
                <html>
                    <head>
                        <title>NACETEM Certificate</title>
                        <style>
                            body { margin: 0; padding: 20px; background: #f0f0f0; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
                            .certificate { max-width: 850px; margin: 0 auto; }
                            ${document.querySelector('style').innerHTML}
                            .certificate-modal { display: none; }
                            .close-cert { display: none; }
                            .btn-print { display: none; }
                        </style>
                    </head>
                    <body>
                        <div class="certificate">${printContent}</div>
                        <script>
                            window.onload = function() { window.print(); }
                        <\/script>
                    </body>
                </html>
            `);
            printWindow.document.close();
        }

        function downloadCertificate() {
            // For download, we'll use print to PDF
            printCertificate();
        }

        // ============================================
        // INITIALIZE
        // ============================================

        loadProgress();

        // Auto-load first video if none completed
        if (!video1Completed && !video2Completed) {
            loadVideo(1);
        } else if (!video2Completed && video1Completed) {
            loadVideo(2);
        } else if (video1Completed && video2Completed) {
            // Just show the last video
            loadVideo(2);
        }
    </script>
</body>
</html>