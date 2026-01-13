// ==================== Navigation Active Link ==================== 
document.addEventListener('DOMContentLoaded', function() {
    const navLinks = document.querySelectorAll('.nav-link');
    const sections = document.querySelectorAll('section');

    // Set initial active link
    if (window.location.hash) {
        updateActiveLink(window.location.hash.substring(1));
    } else {
        updateActiveLink('home');
    }

    // Update active link on click
    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            const sectionId = this.getAttribute('data-section');
            updateActiveLink(sectionId);
            window.history.pushState(null, null, `#${sectionId}`);
        });
    });

    // Update active link on scroll
    window.addEventListener('scroll', function() {
        let current = '';
        sections.forEach(section => {
            const sectionTop = section.offsetTop;
            const sectionHeight = section.clientHeight;
            if (pageYOffset >= sectionTop - 200) {
                current = section.getAttribute('id');
            }
        });
        updateActiveLink(current);
    });

    function updateActiveLink(sectionId) {
        navLinks.forEach(link => {
            link.classList.remove('active');
            if (link.getAttribute('data-section') === sectionId) {
                link.classList.add('active');
            }
        });
    }
});

// ==================== Scroll Animation ==================== 
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -100px 0px'
};

const observer = new IntersectionObserver(function(entries) {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
        }
    });
}, observerOptions);

document.querySelectorAll('.skill-category, .portfolio-card, .education-card').forEach(el => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(30px)';
    el.style.transition = 'all 0.6s ease';
    observer.observe(el);
});

// Ensure profile image always stays visible
const profileImage = document.querySelector('.profile-image');
if (profileImage) {
    profileImage.style.opacity = '1';
    profileImage.style.visibility = 'visible';
    profileImage.style.display = 'block';
}

// ==================== Mouse Gradient Effect ==================== 
document.addEventListener('mousemove', function(e) {
    const sections = document.querySelectorAll('.section');
    sections.forEach(section => {
        const rect = section.getBoundingClientRect();
        if (rect.top < window.innerHeight && rect.bottom > 0) {
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            
            const percentX = (x / rect.width) * 100;
            const percentY = (y / rect.height) * 100;
            
            section.style.setProperty('--mouse-x', percentX + '%');
            section.style.setProperty('--mouse-y', percentY + '%');
        }
    });
});

// ==================== Skill Progress Animation ==================== 
const skillBars = document.querySelectorAll('.skill-progress');

const skillObserver = new IntersectionObserver(function(entries) {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            const progressBar = entry.target;
            const width = progressBar.style.width;
            progressBar.style.width = '0';
            setTimeout(() => {
                progressBar.style.width = width;
            }, 100);
            skillObserver.unobserve(entry.target);
        }
    });
}, { threshold: 0.5 });

skillBars.forEach(bar => {
    bar.style.transition = 'width 1.5s cubic-bezier(0.4, 0, 0.2, 1)';
    skillObserver.observe(bar);
});

// ==================== Smooth Scroll for Buttons ==================== 
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// ==================== Parallax Effect (Optional) ==================== 
window.addEventListener('scroll', function() {
    const parallaxElements = document.querySelectorAll('[data-parallax]');
    parallaxElements.forEach(element => {
        const scrollPosition = window.pageYOffset;
        const elementOffset = element.offsetTop;
        const distance = scrollPosition - elementOffset;
        element.style.transform = `translateY(${distance * 0.5}px)`;
    });
});

// ==================== Contact Form Handler ==================== 
document.addEventListener('DOMContentLoaded', function() {
    // Add smooth transitions to images on load
    const images = document.querySelectorAll('img');
    images.forEach(img => {
        img.addEventListener('load', function() {
            this.style.opacity = '1';
        });
        img.style.opacity = '0';
        img.style.transition = 'opacity 0.6s ease';
    });
});

// ==================== Navbar Background on Scroll ==================== 
window.addEventListener('scroll', function() {
    const navbar = document.querySelector('.navbar');
    if (window.pageYOffset > 100) {
        navbar.style.background = 'rgba(15, 23, 42, 0.95)';
    } else {
        navbar.style.background = 'rgba(15, 23, 42, 0.8)';
    }
});

// ==================== Page Load Animation ==================== 
window.addEventListener('load', function() {
    document.body.style.opacity = '1';
});

document.body.style.opacity = '0';
document.body.style.transition = 'opacity 0.5s ease';
setTimeout(() => {
    document.body.style.opacity = '1';
}, 100);

// ==================== Add Stagger Animation to Cards ==================== 
const cards = document.querySelectorAll('.skill-category, .portfolio-card, .education-card');
cards.forEach((card, index) => {
    card.style.animationDelay = `${index * 0.1}s`;
});

// ==================== Interactive Elements Hover ==================== 
document.querySelectorAll('.skill-category, .portfolio-card, .education-card').forEach(element => {
    element.addEventListener('mouseenter', function() {
        this.style.willChange = 'transform, box-shadow';
    });
    element.addEventListener('mouseleave', function() {
        this.style.willChange = 'auto';
    });
});

// ==================== Prevent Layout Shift on Hover ==================== 
document.querySelectorAll('.info-item').forEach(item => {
    item.addEventListener('mouseenter', function() {
        this.style.willChange = 'background-color, border-color, transform';
    });
    item.addEventListener('mouseleave', function() {
        this.style.willChange = 'auto';
    });
});

// ==================== Console Message ==================== 
console.log('%c🚀 Welcome to my Portfolio!', 'font-size: 20px; color: #6366f1; font-weight: bold;');
console.log('%cThank you for visiting! Feel free to explore my projects and skills.', 'font-size: 14px; color: #cbd5e1;');
console.log('%cLet\'s connect: developer@example.com', 'font-size: 12px; color: #94a3b8;');
