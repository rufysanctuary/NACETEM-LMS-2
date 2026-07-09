<?php
session_start();
if (!isset($_SESSION['user_id'])) {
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
    <title>Community - NACETEM Digital Academy</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Styles (same as before, plus assignments) */
        .community-container { max-width: 1200px; margin: 40px auto; padding: 0 20px; display: grid; grid-template-columns: 250px 1fr 280px; gap: 25px; }
        .sidebar { background: white; border-radius: 15px; padding: 20px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); height: fit-content; position: sticky; top: 100px; }
        .sidebar-menu { list-style: none; padding: 0; }
        .sidebar-menu li { margin-bottom: 8px; }
        .sidebar-menu a { display: flex; align-items: center; gap: 12px; padding: 12px 15px; color: #333; text-decoration: none; border-radius: 10px; transition: all 0.3s; cursor: pointer; }
        .sidebar-menu a:hover, .sidebar-menu a.active { background: #800000; color: white; }
        .main-feed { background: white; border-radius: 15px; padding: 25px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
        .create-post { display: flex; gap: 15px; margin-bottom: 30px; padding-bottom: 20px; border-bottom: 1px solid #f0edeb; }
        .post-avatar { width: 50px; height: 50px; background: #800000; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 1.2rem; flex-shrink: 0; }
        .post-input { flex: 1; }
        .post-input textarea { width: 100%; padding: 15px; border: 2px solid #f0edeb; border-radius: 12px; resize: none; font-family: inherit; font-size: 1rem; margin-bottom: 10px; }
        .post-input textarea:focus { outline: none; border-color: #800000; }
        .post-actions { display: flex; gap: 10px; flex-wrap: wrap; }
        .post-btn { padding: 10px 25px; background: #800000; color: white; border: none; border-radius: 50px; cursor: pointer; font-weight: 600; transition: all 0.3s; }
        .post-btn:hover { background: #4a0000; transform: translateY(-2px); }
        .post-btn-secondary { background: #f0edeb; color: #333; }
        .post { padding: 20px; border: 1px solid #f0edeb; border-radius: 12px; margin-bottom: 20px; }
        .post-header { display: flex; align-items: center; gap: 15px; margin-bottom: 15px; }
        .post-author-avatar { width: 40px; height: 40px; background: #800000; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; }
        .post-author-info h4 { margin: 0; color: #800000; }
        .post-author-info small { color: #999; }
        .post-content { margin-bottom: 15px; line-height: 1.7; color: #333; }
        .post-stats { display: flex; gap: 20px; padding: 10px 0; border-top: 1px solid #f0edeb; color: #888; }
        .post-actions-bar { display: flex; gap: 15px; padding-top: 10px; }
        .action-btn { background: none; border: none; color: #888; cursor: pointer; display: flex; align-items: center; gap: 5px; transition: color 0.3s; }
        .action-btn:hover { color: #800000; }
        .comments-section { margin-top: 15px; padding-left: 25px; border-left: 3px solid #800000; }
        .comment { padding: 12px; background: #f9f8f6; border-radius: 10px; margin-bottom: 10px; }
        .comment-header { display: flex; align-items: center; gap: 10px; margin-bottom: 5px; }
        .comment-author { font-weight: 600; color: #800000; }
        .comment-time { color: #999; font-size: 0.8rem; }
        .comment-input { display: flex; gap: 10px; margin-top: 15px; }
        .comment-input input { flex: 1; padding: 10px; border: 2px solid #f0edeb; border-radius: 8px; }
        .right-sidebar { background: white; border-radius: 15px; padding: 20px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); height: fit-content; position: sticky; top: 100px; }
        .widget { margin-bottom: 25px; }
        .widget h3 { color: #800000; margin-bottom: 15px; border-bottom: 2px solid #800000; padding-bottom: 10px; }
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; backdrop-filter: blur(5px); }
        .modal-content { background: white; width: 90%; max-width: 500px; margin: 80px auto; padding: 30px; border-radius: 20px; position: relative; }
        .modal-content .close { position: absolute; top: 15px; right: 20px; font-size: 1.8rem; cursor: pointer; color: #999; }
        .modal-content .close:hover { color: #800000; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; color: #800000; font-weight: 600; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 12px; border: 2px solid #f0edeb; border-radius: 10px; font-size: 1rem; }
        .assignment-card { background: #f9f8f6; padding: 20px; border-radius: 12px; margin-bottom: 15px; border-left: 4px solid #800000; }
        .assignment-card .meta { display: flex; gap: 20px; color: #888; font-size: 0.9rem; margin: 10px 0; }
        .assignment-card .status-badge { padding: 3px 10px; border-radius: 20px; font-size: 0.8rem; }
        .status-pending { background: #ffc107; color: #333; }
        .status-submitted { background: #17a2b8; color: white; }
        .status-graded { background: #28a745; color: white; }
        .assignment-btn { padding: 5px 15px; background: #800000; color: white; border: none; border-radius: 20px; cursor: pointer; font-size: 0.9rem; }
        @media (max-width: 1024px) { .community-container { grid-template-columns: 1fr; } .sidebar, .right-sidebar { position: static; } }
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
                <li><a href="community.php" class="active">Community</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="#contact">Contact</a></li>
                <li><span class="user-name">👋 <?php echo htmlspecialchars($userName); ?></span></li>
                <li><a href="profile.php">Profile</a></li>
                <?php if ($userRole === 'admin'): ?><li><a href="admin.php">Admin</a></li><?php endif; ?>
                <?php if ($userRole === 'instructor' || $userRole === 'admin'): ?><li><a href="instructor.php">Instructor</a></li><?php endif; ?>
                <li><a href="logout.php" class="btn-logout">Logout</a></li>
            </ul>
        </div>
    </nav>

    <div class="community-container">
        <!-- Left Sidebar -->
        <aside class="sidebar">
            <ul class="sidebar-menu">
                <li><a class="active" onclick="loadFeed('home')">🏠 Home Feed</a></li>
                <li><a onclick="loadFeed('forums')">💬 Forums</a></li>
                <li><a onclick="loadFeed('qa')">❓ Q&A</a></li>
                <li><a onclick="loadFeed('assignments')">📝 Assignments</a></li>
                <li><a onclick="loadFeed('members')">👤 Members</a></li>
                <li><a onclick="loadFeed('groups')">👥 Groups</a></li>
                <li><a onclick="loadFeed('polls')">📊 Polls</a></li>
                <li><a onclick="loadFeed('events')">📅 Events</a></li>
                <li><a onclick="loadFeed('resources')">📎 Resources</a></li>
            </ul>
            <div style="margin-top:20px; padding-top:20px; border-top:1px solid #f0edeb;">
                <div style="color:#800000; font-weight:600; margin-bottom:10px;">📢 Announcements</div>
                <div id="announcementsList" style="font-size:0.9rem; color:#666;"></div>
            </div>
        </aside>

        <!-- Main Feed -->
        <section class="main-feed">
            <div class="create-post">
                <div class="post-avatar" id="currentUserAvatar"></div>
                <div class="post-input">
                    <textarea id="postContent" placeholder="Share something with the community..." rows="3"></textarea>
                    <div class="post-actions">
                        <button class="post-btn" onclick="createPost()">📤 Post</button>
                        <button class="post-btn post-btn-secondary" onclick="document.getElementById('mediaUpload').click()">📎 Media</button>
                        <input type="file" id="mediaUpload" accept="image/*,video/*" style="display:none" multiple>
                    </div>
                </div>
            </div>

            <div id="postsFeed"><div style="text-align:center; padding:40px; color:#666;">Loading...</div></div>
        </section>

        <!-- Right Sidebar -->
        <aside class="right-sidebar">
            <div class="widget"><h3>🟢 Online Now</h3><div id="onlineUsers"><p style="color:#666;">Loading...</p></div></div>
            <div class="widget"><h3>🏆 Top Contributors</h3><div id="topContributors"><p style="color:#666;">Loading...</p></div></div>
            <div class="widget"><h3>📊 Community Stats</h3><div id="communityStats"><p style="color:#666;">Loading...</p></div></div>
        </aside>
    </div>

    <!-- Forum Modal -->
    <div id="forumModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('forumModal')">&times;</span>
            <h2>Create New Topic</h2>
            <form id="forumForm">
                <div class="form-group"><label>Category</label><select id="forumCategory">
                    <option value="general">General Discussion</option>
                    <option value="introductions">Introductions</option>
                    <option value="assignment-help">Assignment Help</option>
                    <option value="career-advice">Career Advice</option>
                    <option value="research">Research</option>
                    <option value="project-showcase">Project Showcase</option>
                    <option value="technical-support">Technical Support</option>
                </select></div>
                <div class="form-group"><label>Topic Title</label><input type="text" id="forumTitle" required></div>
                <div class="form-group"><label>Content</label><textarea id="forumContent" rows="4" required></textarea></div>
                <button type="submit" class="post-btn" style="width:100%;">Create Topic</button>
            </form>
        </div>
    </div>

    <!-- Question Modal -->
    <div id="questionModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('questionModal')">&times;</span>
            <h2>Ask a Question</h2>
            <form id="questionForm">
                <div class="form-group"><label>Title</label><input type="text" id="questionTitle" required></div>
                <div class="form-group"><label>Details</label><textarea id="questionDetails" rows="4" required></textarea></div>
                <div class="form-group"><label>Category</label><select id="questionCategory">
                    <option value="general">General</option>
                    <option value="nanotechnology">Nanotechnology</option>
                    <option value="tech-management">Tech Management</option>
                    <option value="digital-marketing">Digital Marketing</option>
                    <option value="cybersecurity">Cybersecurity</option>
                </select></div>
                <button type="submit" class="post-btn" style="width:100%;">Post Question</button>
            </form>
        </div>
    </div>

    <!-- Poll Modal -->
    <div id="pollModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('pollModal')">&times;</span>
            <h2>Create Poll</h2>
            <form id="pollForm">
                <div class="form-group"><label>Question</label><input type="text" id="pollQuestion" required></div>
                <div class="form-group"><label>Options (comma separated)</label><input type="text" id="pollOptions" placeholder="Option 1, Option 2, Option 3" required></div>
                <div class="form-group"><label>Expires (optional)</label><input type="datetime-local" id="pollExpires"></div>
                <button type="submit" class="post-btn" style="width:100%;">Create Poll</button>
            </form>
        </div>
    </div>

    <!-- Event Modal -->
    <div id="eventModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('eventModal')">&times;</span>
            <h2>Create Event</h2>
            <form id="eventForm">
                <div class="form-group"><label>Title</label><input type="text" id="eventTitle" required></div>
                <div class="form-group"><label>Description</label><textarea id="eventDescription" rows="3" required></textarea></div>
                <div class="form-group"><label>Location</label><input type="text" id="eventLocation" placeholder="Online or physical address"></div>
                <div class="form-group"><label>Start Time</label><input type="datetime-local" id="eventStart" required></div>
                <div class="form-group"><label>End Time</label><input type="datetime-local" id="eventEnd"></div>
                <div class="form-group"><label>Event Type</label><select id="eventType">
                    <option value="live_class">Live Class</option>
                    <option value="webinar">Webinar</option>
                    <option value="workshop">Workshop</option>
                    <option value="hackathon">Hackathon</option>
                    <option value="exam">Exam</option>
                    <option value="meetup">Meetup</option>
                    <option value="other">Other</option>
                </select></div>
                <div class="form-group"><label>Meeting Link (if virtual)</label><input type="url" id="eventLink" placeholder="https://meet.google.com/..."></div>
                <button type="submit" class="post-btn" style="width:100%;">Create Event</button>
            </form>
        </div>
    </div>

    <footer><div class="copyright"><p>&copy; 2024 NACETEM Digital Academy</p></div></footer>

    <script>
        const API_URL = '/nacetem-lms/api/';
        let currentFeed = 'home';
        const userId = <?php echo json_encode($userId); ?>;
        const userName = <?php echo json_encode($userName); ?>;
        const userRole = <?php echo json_encode($userRole); ?>;

        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('currentUserAvatar').textContent = userName.charAt(0).toUpperCase();
            loadFeed('home');
            loadOnlineUsers();
            loadTopContributors();
            loadCommunityStats();
            loadAnnouncements();
            document.getElementById('mediaUpload').addEventListener('change', function(e) {
                if (e.target.files.length) alert(e.target.files.length + ' file(s) selected.');
            });
        });

        // ============================================
        // MAIN FEED LOADER
        // ============================================
        async function loadFeed(type) {
            currentFeed = type;
            document.querySelectorAll('.sidebar-menu a').forEach(a => a.classList.remove('active'));
            document.querySelectorAll('.sidebar-menu a').forEach(a => {
                if (a.textContent.toLowerCase().includes(type) || a.getAttribute('onclick')?.includes(type)) {
                    a.classList.add('active');
                }
            });

            if (type === 'members') { loadMemberDirectory(); return; }
            if (type === 'polls') { loadPolls(); return; }
            if (type === 'events') { loadEvents(); return; }
            if (type === 'groups') { loadGroups(); return; }
            if (type === 'assignments') { loadCommunityAssignments(); return; }
            if (type === 'forums') { openModal('forumModal'); return; }
            if (type === 'qa') { openModal('questionModal'); return; }
            if (type === 'resources') { alert('Resources coming soon!'); return; }

            const feed = document.getElementById('postsFeed');
            feed.innerHTML = '<div style="text-align:center; padding:40px; color:#666;">Loading...</div>';

            try {
                const res = await fetch(API_URL + 'community-feed.php?type=' + type);
                const data = await res.json();
                if (data.success) {
                    if (data.posts.length === 0) {
                        feed.innerHTML = '<div style="text-align:center; padding:40px; color:#666;">No posts yet. Be the first to share!</div>';
                    } else {
                        feed.innerHTML = data.posts.map(post => renderPost(post)).join('');
                    }
                } else {
                    feed.innerHTML = '<p style="text-align:center; color:#800000;">Error: ' + (data.message || 'Unknown') + '</p>';
                }
            } catch(e) {
                feed.innerHTML = '<p style="text-align:center; color:#800000;">⚠️ Connection error. Please refresh.</p>';
            }
        }

        function renderPost(post) {
            const isLiked = post.is_liked || false;
            return `
            <div class="post" id="post-${post.id}">
                <div class="post-header">
                    <div class="post-author-avatar">${(post.author_name || 'U').charAt(0).toUpperCase()}</div>
                    <div class="post-author-info">
                        <h4>${post.author_name || 'Unknown User'}</h4>
                        <small>${formatTime(post.created_at)}</small>
                    </div>
                </div>
                <div class="post-content">${post.content}</div>
                ${post.media_url ? `<div class="post-media">${post.media_type === 'image' ? `<img src="${post.media_url}">` : ''}${post.media_type === 'video' ? `<video controls><source src="${post.media_url}"></video>` : ''}</div>` : ''}
                <div class="post-stats"><span>❤️ ${post.likes_count || 0}</span><span>💬 ${post.comments_count || 0}</span></div>
                <div class="post-actions-bar">
                    <button class="action-btn ${isLiked ? 'liked' : ''}" onclick="likePost(${post.id})">❤️ Like</button>
                    <button class="action-btn" onclick="toggleComments(${post.id})">💬 Comment</button>
                    ${(post.user_id == userId || userRole === 'admin') ? `<button class="action-btn" onclick="deletePost(${post.id})">🗑️ Delete</button>` : ''}
                </div>
                <div class="comments-section" id="comments-${post.id}" style="display:none;">
                    ${post.comments ? post.comments.map(c => `<div class="comment"><div class="comment-header"><span class="comment-author">${c.author_name}</span><span class="comment-time">${formatTime(c.created_at)}</span></div><div>${c.content}</div></div>`).join('') : ''}
                    <div class="comment-input">
                        <input type="text" id="comment-${post.id}" placeholder="Write a comment...">
                        <button class="post-btn" onclick="addComment(${post.id})" style="padding:8px 20px; font-size:0.9rem;">Post</button>
                    </div>
                </div>
            </div>`;
        }

        // ============================================
        // POST ACTIONS
        // ============================================
        async function createPost() {
            const content = document.getElementById('postContent').value.trim();
            if (!content) { alert('Please write something.'); return; }
            try {
                const res = await fetch(API_URL + 'community-post.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ content, type: currentFeed })
                });
                const data = await res.json();
                if (data.success) {
                    document.getElementById('postContent').value = '';
                    loadFeed(currentFeed);
                } else alert(data.message || 'Error');
            } catch(e) { alert('Connection error'); }
        }

        async function likePost(postId) {
            try {
                const res = await fetch(API_URL + 'community-like.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ post_id: postId })
                });
                const data = await res.json();
                if (data.success) loadFeed(currentFeed);
            } catch(e) { console.error(e); }
        }

        async function addComment(postId) {
            const input = document.getElementById('comment-' + postId);
            const content = input.value.trim();
            if (!content) return;
            try {
                const res = await fetch(API_URL + 'community-comment.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ post_id: postId, content })
                });
                const data = await res.json();
                if (data.success) { input.value = ''; loadFeed(currentFeed); }
            } catch(e) { console.error(e); }
        }

        function toggleComments(postId) {
            const el = document.getElementById('comments-' + postId);
            el.style.display = el.style.display === 'none' ? 'block' : 'none';
        }

        async function deletePost(postId) {
            if (!confirm('Delete?')) return;
            try {
                const res = await fetch(API_URL + 'community-delete.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ post_id: postId })
                });
                if ((await res.json()).success) loadFeed(currentFeed);
            } catch(e) { console.error(e); }
        }

        // ============================================
        // MEMBER DIRECTORY
        // ============================================
        async function loadMemberDirectory() {
            const feed = document.getElementById('postsFeed');
            const search = document.getElementById('memberSearch')?.value || '';
            try {
                const res = await fetch(API_URL + 'member-directory.php?search=' + encodeURIComponent(search));
                const data = await res.json();
                if (data.success) {
                    feed.innerHTML = `
                        <div style="margin-bottom:20px;">
                            <input type="text" id="memberSearch" placeholder="Search by name, skill, occupation, country..." style="width:100%; padding:12px; border:2px solid #f0edeb; border-radius:10px;" oninput="loadMemberDirectory()">
                        </div>
                        <div style="display:grid; grid-template-columns: repeat(auto-fill, minmax(250px,1fr)); gap:20px;">
                            ${data.members.length ? data.members.map(m => `
                                <div style="background:white; border-radius:12px; padding:20px; box-shadow:0 5px 20px rgba(0,0,0,0.05); text-align:center;">
                                    <div style="width:80px; height:80px; background:#800000; border-radius:50%; margin:0 auto 10px; display:flex; align-items:center; justify-content:center; color:white; font-size:2rem; font-weight:700;">${m.initials || m.name.charAt(0).toUpperCase()}</div>
                                    <h3 style="color:#800000;">${m.name}</h3>
                                    <p style="color:#666;">${m.occupation || 'Student'}</p>
                                    <p style="color:#999; font-size:0.9rem;">${m.institution || ''} ${m.country ? '• ' + m.country : ''}</p>
                                    <p style="color:#888; font-size:0.9rem;">Skills: ${m.skills || 'Not specified'}</p>
                                    <p style="color:#800000; font-weight:600;">📚 ${m.courses_enrolled || 0} courses</p>
                                    <button onclick="viewProfile(${m.id})" style="padding:5px 20px; background:#800000; color:white; border:none; border-radius:20px; cursor:pointer;">View Profile</button>
                                </div>
                            `).join('') : '<p style="color:#666; grid-column:1/-1; text-align:center;">No members found.</p>'}
                        </div>
                    `;
                }
            } catch(e) { console.error(e); feed.innerHTML = '<p style="color:#800000;">Error loading members.</p>'; }
        }

        // ============================================
        // POLLS
        // ============================================
        async function loadPolls() {
            const feed = document.getElementById('postsFeed');
            try {
                const res = await fetch(API_URL + 'polls.php');
                const data = await res.json();
                if (data.success) {
                    feed.innerHTML = `
                        <div style="margin-bottom:20px;">
                            <button class="post-btn" onclick="openModal('pollModal')">+ Create Poll</button>
                        </div>
                        ${data.polls.length ? data.polls.map(p => `
                            <div style="background:white; border-radius:12px; padding:20px; margin-bottom:15px; box-shadow:0 5px 20px rgba(0,0,0,0.05);">
                                <h3 style="color:#800000;">${p.question}</h3>
                                <p style="color:#888;">Created by ${p.creator_name}</p>
                                <div style="margin:15px 0;">
                                    ${p.options.map((opt, idx) => `
                                        <div style="display:flex; align-items:center; gap:10px; margin:5px 0;">
                                            <button onclick="votePoll(${p.id}, ${idx})" style="padding:5px 15px; background:${p.user_vote === idx ? '#800000' : '#f0edeb'}; color:${p.user_vote === idx ? 'white' : '#333'}; border:none; border-radius:20px; cursor:pointer;">${opt}</button>
                                            <span style="color:#666;">${p.votes && p.votes[idx] ? p.votes[idx] : 0} votes</span>
                                        </div>
                                    `).join('')}
                                </div>
                            </div>
                        `).join('') : '<p style="color:#666;">No polls yet.</p>'}
                    `;
                }
            } catch(e) { console.error(e); feed.innerHTML = '<p style="color:#800000;">Error loading polls.</p>'; }
        }

        async function votePoll(pollId, optionIndex) {
            try {
                const res = await fetch(API_URL + 'polls.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ action: 'vote', poll_id: pollId, option_index: optionIndex })
                });
                const data = await res.json();
                if (data.success) loadPolls();
                else alert(data.message);
            } catch(e) { console.error(e); }
        }

        // ============================================
        // EVENTS
        // ============================================
        async function loadEvents() {
            const feed = document.getElementById('postsFeed');
            try {
                const res = await fetch(API_URL + 'events.php');
                const data = await res.json();
                if (data.success) {
                    feed.innerHTML = `
                        <div style="margin-bottom:20px;">
                            <button class="post-btn" onclick="openModal('eventModal')">+ Create Event</button>
                        </div>
                        ${data.events.length ? data.events.map(e => `
                            <div style="background:white; border-radius:12px; padding:20px; margin-bottom:15px; box-shadow:0 5px 20px rgba(0,0,0,0.05);">
                                <h3 style="color:#800000;">${e.title}</h3>
                                <p>${e.description}</p>
                                <div style="display:flex; gap:20px; flex-wrap:wrap; color:#666;">
                                    <span>📅 ${new Date(e.start_time).toLocaleString()}</span>
                                    <span>📍 ${e.location || 'Online'}</span>
                                    <span>👥 ${e.attendee_count || 0} attending</span>
                                </div>
                                <div style="margin-top:10px; display:flex; gap:10px;">
                                    <button onclick="rsvpEvent(${e.id}, 'going')" style="padding:5px 20px; background:${e.user_status === 'going' ? '#800000' : '#f0edeb'}; color:${e.user_status === 'going' ? 'white' : '#333'}; border:none; border-radius:20px; cursor:pointer;">Going</button>
                                    <button onclick="rsvpEvent(${e.id}, 'interested')" style="padding:5px 20px; background:${e.user_status === 'interested' ? '#800000' : '#f0edeb'}; color:${e.user_status === 'interested' ? 'white' : '#333'}; border:none; border-radius:20px; cursor:pointer;">Interested</button>
                                </div>
                            </div>
                        `).join('') : '<p style="color:#666;">No upcoming events.</p>'}
                    `;
                }
            } catch(e) { console.error(e); feed.innerHTML = '<p style="color:#800000;">Error loading events.</p>'; }
        }

        async function rsvpEvent(eventId, status) {
            try {
                const res = await fetch(API_URL + 'events.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ action: 'rsvp', event_id: eventId, status })
                });
                const data = await res.json();
                if (data.success) loadEvents();
                else alert(data.message);
            } catch(e) { console.error(e); }
        }

        // ============================================
        // COMMUNITY ASSIGNMENTS
        // ============================================
        async function loadCommunityAssignments() {
            const feed = document.getElementById('postsFeed');
            try {
                const res = await fetch(API_URL + 'community-assignments.php');
                const data = await res.json();
                if (data.success) {
                    feed.innerHTML = `
                        ${userRole === 'instructor' || userRole === 'admin' ? `
                            <div style="margin-bottom:20px;">
                                <button class="post-btn" onclick="openAssignmentModal()">+ Create Assignment</button>
                            </div>
                        ` : ''}
                        ${data.assignments.length ? data.assignments.map(a => `
                            <div class="assignment-card">
                                <h3 style="color:#800000;">${a.title}</h3>
                                <p>${a.description}</p>
                                <div class="meta">
                                    <span>📚 ${a.course_title || 'General'}</span>
                                    <span>📅 Due: ${new Date(a.due_date).toLocaleString()}</span>
                                    <span>📊 ${a.points} pts</span>
                                    <span>👨‍🏫 ${a.instructor_name}</span>
                                    <span class="status-badge ${a.status || 'pending'}">${a.status || 'pending'}</span>
                                </div>
                                ${a.submitted ? `
                                    <div style="margin-top:10px;">
                                        <span style="color:green;">✅ Submitted</span>
                                        ${a.grade !== null ? `<span style="color:#800000;">Grade: ${a.grade}/${a.points}</span>` : ''}
                                    </div>
                                ` : `
                                    <button onclick="submitCommunityAssignment(${a.id})" class="assignment-btn">Submit Assignment</button>
                                `}
                            </div>
                        `).join('') : '<p style="color:#666;">No assignments posted yet.</p>'}
                    `;
                }
            } catch(e) { console.error(e); feed.innerHTML = '<p style="color:#800000;">Error loading assignments.</p>'; }
        }

        function openAssignmentModal() {
            // Simple prompt for creating assignment in community
            const title = prompt("Assignment title:");
            if (!title) return;
            const desc = prompt("Description:");
            const course = prompt("Course ID (1-7) or leave blank for general:");
            const due = prompt("Due date (YYYY-MM-DD HH:MM):");
            const points = prompt("Points (default 100):") || 100;
            fetch(API_URL + 'community-assignments.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    action: 'create',
                    title, description: desc,
                    course_id: course || null,
                    due_date: due,
                    points: parseInt(points)
                })
            }).then(res => res.json()).then(data => {
                if (data.success) loadCommunityAssignments();
                else alert(data.message);
            });
        }

        function submitCommunityAssignment(assignmentId) {
            const answer = prompt("Type your answer:");
            if (answer === null) return;
            fetch(API_URL + 'community-assignments.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    action: 'submit',
                    assignment_id: assignmentId,
                    answer: answer
                })
            }).then(res => res.json()).then(data => {
                if (data.success) loadCommunityAssignments();
                else alert(data.message);
            });
        }

        // ============================================
        // GROUPS
        // ============================================
        async function loadGroups() {
            const feed = document.getElementById('postsFeed');
            try {
                const res = await fetch(API_URL + 'groups.php');
                const data = await res.json();
                if (data.success) {
                    feed.innerHTML = `
                        <div style="margin-bottom:20px;">
                            <button class="post-btn" onclick="showJoinGroup()">+ Join Group</button>
                            ${userRole === 'admin' ? `<button class="post-btn" onclick="createGroup()">+ Create Group</button>` : ''}
                        </div>
                        ${data.groups.map(g => `
                            <div style="background:white; border-radius:12px; padding:20px; margin-bottom:15px; box-shadow:0 5px 20px rgba(0,0,0,0.05);">
                                <h3 style="color:#800000;">${g.name}</h3>
                                <p>${g.description}</p>
                                <p style="color:#888;">👥 ${g.member_count || 0} members</p>
                                <button onclick="joinGroup(${g.id})" class="post-btn" style="padding:5px 20px; font-size:0.9rem;">${g.is_member ? 'Joined ✅' : 'Join Group'}</button>
                            </div>
                        `).join('')}
                    `;
                }
            } catch(e) { console.error(e); feed.innerHTML = '<p style="color:#800000;">Error loading groups.</p>'; }
        }

        async function joinGroup(groupId) {
            try {
                const res = await fetch(API_URL + 'groups.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ action: 'join', group_id: groupId })
                });
                const data = await res.json();
                if (data.success) loadGroups();
                else alert(data.message);
            } catch(e) { alert('Error joining group'); }
        }

        function showJoinGroup() { loadGroups(); }

        function createGroup() {
            const name = prompt('Group name:');
            if (!name) return;
            const desc = prompt('Description:');
            const cat = prompt('Category (mtech, pgd, short, specialty):');
            fetch(API_URL + 'groups.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'create', name, description: desc, category: cat })
            }).then(res => res.json()).then(data => {
                if (data.success) loadGroups();
                else alert(data.message);
            });
        }

        // ============================================
        // FORMS
        // ============================================
        document.getElementById('forumForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            const data = {
                category: document.getElementById('forumCategory').value,
                title: document.getElementById('forumTitle').value,
                content: document.getElementById('forumContent').value
            };
            try {
                const res = await fetch(API_URL + 'community-forum.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(data)
                });
                const result = await res.json();
                if (result.success) { alert('Topic created!'); closeModal('forumModal'); loadFeed('home'); }
                else alert(result.message);
            } catch(e) { alert('Connection error'); }
        });

        document.getElementById('questionForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            const data = {
                title: document.getElementById('questionTitle').value,
                content: document.getElementById('questionDetails').value,
                category: document.getElementById('questionCategory').value
            };
            try {
                const res = await fetch(API_URL + 'community-question.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(data)
                });
                const result = await res.json();
                if (result.success) { alert('Question posted!'); closeModal('questionModal'); loadFeed('qa'); }
                else alert(result.message);
            } catch(e) { alert('Connection error'); }
        });

        document.getElementById('pollForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            const question = document.getElementById('pollQuestion').value;
            const options = document.getElementById('pollOptions').value.split(',').map(s => s.trim()).filter(s => s);
            const expires = document.getElementById('pollExpires').value || null;
            if (options.length < 2) { alert('Need at least 2 options'); return; }
            try {
                const res = await fetch(API_URL + 'polls.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ action: 'create', question, options, expires })
                });
                const data = await res.json();
                if (data.success) { closeModal('pollModal'); loadPolls(); }
                else alert(data.message);
            } catch(e) { alert('Connection error'); }
        });

        document.getElementById('eventForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            const data = {
                action: 'create',
                title: document.getElementById('eventTitle').value,
                description: document.getElementById('eventDescription').value,
                location: document.getElementById('eventLocation').value,
                start_time: document.getElementById('eventStart').value,
                end_time: document.getElementById('eventEnd').value || null,
                event_type: document.getElementById('eventType').value,
                is_virtual: document.getElementById('eventLink').value ? 1 : 0,
                meeting_link: document.getElementById('eventLink').value || ''
            };
            try {
                const res = await fetch(API_URL + 'events.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(data)
                });
                const result = await res.json();
                if (result.success) { closeModal('eventModal'); loadEvents(); }
                else alert(result.message);
            } catch(e) { alert('Connection error'); }
        });

        // ============================================
        // SIDEBAR HELPERS
        // ============================================
        function viewProfile(userId) { window.location.href = 'profile.php?user=' + userId; }
        function openModal(id) { document.getElementById(id).style.display = 'block'; }
        function closeModal(id) { document.getElementById(id).style.display = 'none'; }

        // ============================================
        // ONLINE USERS & STATS
        // ============================================
        async function loadOnlineUsers() {
            try {
                const res = await fetch(API_URL + 'community-online.php');
                const data = await res.json();
                const container = document.getElementById('onlineUsers');
                if (data.success && data.users.length) {
                    container.innerHTML = data.users.map(u => `
                        <div class="user-item">
                            <div class="user-avatar-small">${u.name.charAt(0).toUpperCase()}</div>
                            <div>${u.name}</div>
                            <span class="online-indicator"></span>
                        </div>
                    `).join('');
                } else container.innerHTML = '<p style="color:#666;">No one online</p>';
            } catch(e) { console.error(e); }
        }

        async function loadTopContributors() {
            try {
                const res = await fetch(API_URL + 'community-contributors.php');
                const data = await res.json();
                const container = document.getElementById('topContributors');
                if (data.success && data.users.length) {
                    container.innerHTML = data.users.map((u, i) => `
                        <div class="user-item">
                            <span style="font-weight:700; color:#800000;">#${i+1}</span>
                            <div>${u.name}</div>
                            <span style="margin-left:auto; color:#888;">${u.points || 0} pts</span>
                        </div>
                    `).join('');
                } else container.innerHTML = '<p style="color:#666;">No contributors yet</p>';
            } catch(e) { console.error(e); }
        }

        async function loadCommunityStats() {
            try {
                const res = await fetch(API_URL + 'community-stats.php');
                const data = await res.json();
                const container = document.getElementById('communityStats');
                if (data.success) {
                    container.innerHTML = `
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px;">
                            <div><strong>${data.members || 0}</strong> Members</div>
                            <div><strong>${data.posts || 0}</strong> Posts</div>
                            <div><strong>${data.comments || 0}</strong> Comments</div>
                            <div><strong>${data.questions || 0}</strong> Questions</div>
                        </div>
                    `;
                } else container.innerHTML = '<p style="color:#666;">Loading stats...</p>';
            } catch(e) { console.error(e); }
        }

        async function loadAnnouncements() {
            try {
                const res = await fetch(API_URL + 'community-announcements.php');
                const data = await res.json();
                const container = document.getElementById('announcementsList');
                if (data.success && data.announcements.length) {
                    container.innerHTML = data.announcements.map(a => `
                        <div style="padding:8px 0; border-bottom:1px solid #f0edeb;">
                            <strong>${a.title}</strong>
                            <div style="font-size:0.8rem; color:#999;">${formatTime(a.created_at)}</div>
                        </div>
                    `).join('');
                } else container.innerHTML = '<p style="color:#666;">No announcements</p>';
            } catch(e) { console.error(e); }
        }

        function formatTime(timestamp) {
            const date = new Date(timestamp);
            const now = new Date();
            const diff = (now - date) / 1000;
            if (diff < 60) return 'Just now';
            if (diff < 3600) return Math.floor(diff / 60) + 'm ago';
            if (diff < 86400) return Math.floor(diff / 3600) + 'h ago';
            return date.toLocaleDateString();
        }

        // Sidebar clicks
        document.querySelectorAll('.sidebar-menu a').forEach(a => {
            a.addEventListener('click', function(e) {
                e.preventDefault();
                const onclickAttr = this.getAttribute('onclick');
                if (onclickAttr) {
                    const type = onclickAttr.match(/'([^']+)'/);
                    if (type) loadFeed(type[1]);
                }
            });
        });
    </script>
</body>
</html>