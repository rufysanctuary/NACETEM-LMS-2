// ============================================
// NACETEM DIGITAL ACADEMY - COMPLETE SCRIPT
// ============================================

// API URL - Adjust if your folder name is different
const API_URL = '/nacetem-lms/api/';

// ============================================
// MODAL FUNCTIONS
// ============================================

function openModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.style.display = 'block';
        document.body.style.overflow = 'hidden';
    }
}

function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.style.display = 'none';
        document.body.style.overflow = 'auto';
    }
}

// Close modal when clicking X
document.querySelectorAll('.close').forEach(btn => {
    btn.addEventListener('click', function() {
        const modal = this.closest('.modal');
        if (modal) {
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }
    });
});

// Close modal when clicking outside
window.addEventListener('click', function(e) {
    if (e.target.classList.contains('modal')) {
        e.target.style.display = 'none';
        document.body.style.overflow = 'auto';
    }
});

// ============================================
// SWITCH BETWEEN LOGIN & SIGNUP
// ============================================

document.getElementById('switchToSignup')?.addEventListener('click', function(e) {
    e.preventDefault();
    closeModal('loginModal');
    setTimeout(() => openModal('signupModal'), 200);
});

document.getElementById('switchToLogin')?.addEventListener('click', function(e) {
    e.preventDefault();
    closeModal('signupModal');
    setTimeout(() => openModal('loginModal'), 200);
});

// Open login from navbar
document.getElementById('loginBtn')?.addEventListener('click', function(e) {
    e.preventDefault();
    openModal('loginModal');
});

// Open signup from navbar
document.getElementById('signupBtn')?.addEventListener('click', function(e) {
    e.preventDefault();
    openModal('signupModal');
});

// ============================================
// LOGIN
// ============================================

document.getElementById('loginForm')?.addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const email = document.getElementById('loginEmail').value;
    const password = document.getElementById('loginPassword').value;
    
    if (!email || !password) {
        alert('Please fill in all fields');
        return;
    }
    
    try {
        const response = await fetch(API_URL + 'login.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ email, password })
        });
        
        const result = await response.json();
        console.log('Login response:', result);
        
        if (result.success) {
            alert('✅ ' + result.message);
            closeModal('loginModal');
            window.location.reload();
        } else {
            alert('❌ ' + result.message);
        }
    } catch (error) {
        alert('❌ Connection error. Make sure XAMPP is running.');
        console.error('Login error:', error);
    }
});

// ============================================
// SIGNUP
// ============================================

document.getElementById('signupForm')?.addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const name = document.getElementById('signupName').value;
    const email = document.getElementById('signupEmail').value;
    const password = document.getElementById('signupPassword').value;
    const confirmPassword = document.getElementById('signupConfirmPassword').value;
    const role = document.querySelector('input[name="role"]:checked')?.value || 'student';
    
    if (!name || !email || !password || !confirmPassword) {
        alert('Please fill in all fields');
        return;
    }
    
    if (password !== confirmPassword) {
        alert('Passwords do not match');
        return;
    }
    
    if (password.length < 6) {
        alert('Password must be at least 6 characters');
        return;
    }
    
    try {
        const response = await fetch(API_URL + 'register.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ name, email, password, role })
        });
        
        const result = await response.json();
        console.log('Signup response:', result);
        
        if (result.success) {
            alert('✅ ' + result.message);
            closeModal('signupModal');
            setTimeout(() => openModal('loginModal'), 500);
        } else {
            alert('❌ ' + result.message);
        }
    } catch (error) {
        alert('❌ Connection error. Make sure XAMPP is running.');
        console.error('Signup error:', error);
    }
});

// ============================================
// LOAD COURSES (for courses.php)
// ============================================

async function loadCourses(filter = 'all') {
    const container = document.getElementById('courses-container');
    if (!container) return;
    
    container.innerHTML = `
        <div style="text-align:center; padding:40px; grid-column: 1 / -1;">
            <div style="font-size:2rem; margin-bottom:10px;">⏳</div>
            <p style="color:#888;">Loading courses...</p>
        </div>
    `;
    
    try {
        const response = await fetch(API_URL + 'courses.php');
        const result = await response.json();
        console.log('Courses response:', result);
        
        if (result.success) {
            let courses = result.data;
            if (filter !== 'all') {
                courses = courses.filter(c => c.type === filter);
            }
            displayCourses(courses);
        } else {
            container.innerHTML = `
                <div style="text-align:center; padding:40px; grid-column: 1 / -1; color:#800000;">
                    <div style="font-size:3rem; margin-bottom:10px;">⚠️</div>
                    <p><strong>Error loading courses</strong></p>
                    <p style="color:#666;">${result.message || 'Please try again later.'}</p>
                    <button onclick="loadCourses('all')" style="margin-top:15px; padding:10px 30px; background:#800000; color:white; border:none; border-radius:50px; cursor:pointer;">Retry</button>
                </div>
            `;
        }
    } catch (error) {
        console.error('Error loading courses:', error);
        container.innerHTML = `
            <div style="text-align:center; padding:40px; grid-column: 1 / -1; color:#800000;">
                <div style="font-size:3rem; margin-bottom:10px;">🔌</div>
                <p><strong>Connection Error</strong></p>
                <p style="color:#666;">Make sure XAMPP is running.</p>
                <button onclick="loadCourses('all')" style="margin-top:15px; padding:10px 30px; background:#800000; color:white; border:none; border-radius:50px; cursor:pointer;">Retry</button>
            </div>
        `;
    }
}

function displayCourses(courses) {
    const container = document.getElementById('courses-container');
    if (!container) return;
    
    if (!courses || courses.length === 0) {
        container.innerHTML = `
            <div style="text-align:center; padding:40px; grid-column: 1 / -1; color:#888;">
                <div style="font-size:3rem; margin-bottom:10px;">📭</div>
                <p>No courses found.</p>
            </div>
        `;
        return;
    }
    
    container.innerHTML = courses.map(course => {
        const videosCount = course.videos?.length || 0;
        return `
            <div class="course-card" onclick="goToCourse(${course.id})">
                <div class="course-image" style="background-image: url('${course.image}');"></div>
                <div class="course-info">
                    <h3>${course.title}</h3>
                    <p>${course.description}</p>
                    <div class="course-meta">
                        <span>📚 ${course.duration}</span>
                        <span>📹 ${videosCount} videos</span>
                        <span>💰 ₦${parseInt(course.price).toLocaleString()}</span>
                    </div>
                    <button class="enroll-btn" onclick="event.stopPropagation(); goToCourse(${course.id});">
                        ${videosCount > 0 ? 'Start Learning' : 'View Course'}
                    </button>
                </div>
            </div>
        `;
    }).join('');
}

function goToCourse(courseId) {
    window.location.href = 'course-player.php?course=' + courseId;
}

// ============================================
// FILTER BUTTONS (for courses.php)
// ============================================

document.querySelectorAll('.filter-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        const filter = this.getAttribute('data-filter') || 'all';
        loadCourses(filter);
    });
});

// ============================================
// CONTACT FORM
// ============================================

document.getElementById('contactForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    
    const name = this.querySelector('input[placeholder="Your Name"]')?.value;
    const email = this.querySelector('input[placeholder="Your Email"]')?.value;
    const phone = this.querySelector('input[placeholder="Your Phone Number"]')?.value;
    const message = this.querySelector('textarea')?.value;
    
    if (!name || !email || !message) {
        alert('Please fill in all required fields');
        return;
    }
    
    const mailtoLink = `mailto:dg.ceo@nacetem.gov.ng?subject=Contact from ${name}&body=Name: ${name}%0AEmail: ${email}%0APhone: ${phone}%0A%0AMessage:%0A${message}`;
    window.location.href = mailtoLink;
    
    alert('Thank you for your message. Your email client will open to send the message.');
    this.reset();
});

// ============================================
// LOAD COURSES ON PAGE LOAD
// ============================================

document.addEventListener('DOMContentLoaded', function() {
    if (window.location.pathname.includes('courses.php')) {
        loadCourses('all');
    }
    
    console.log('✅ NACETEM LMS loaded successfully');
    console.log('API URL:', API_URL);
});