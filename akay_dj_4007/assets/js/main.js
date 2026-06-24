// ============================================
// MAIN.JS - Enhanced Frontend Functionality
// ============================================

document.addEventListener('DOMContentLoaded', function() {
    
    // ===== MOBILE MENU =====
    const menuBtn = document.getElementById('menuBtn');
    const navLinks = document.getElementById('navLinks');
    
    if (menuBtn && navLinks) {
        menuBtn.addEventListener('click', function() {
            navLinks.classList.toggle('active');
            const icon = this.querySelector('i');
            icon.classList.toggle('fa-bars');
            icon.classList.toggle('fa-times');
        });
        
        // Close menu when clicking outside
        document.addEventListener('click', function(e) {
            if (!menuBtn.contains(e.target) && !navLinks.contains(e.target)) {
                navLinks.classList.remove('active');
                const icon = menuBtn.querySelector('i');
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            }
        });
    }
    
    // ===== SMOOTH SCROLL =====
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const targetId = this.getAttribute('href');
            if (targetId === '#') return;
            
            const target = document.querySelector(targetId);
            if (target) {
                e.preventDefault();
                const navHeight = document.querySelector('.navbar')?.offsetHeight || 80;
                const targetPosition = target.getBoundingClientRect().top + window.pageYOffset - navHeight;
                
                window.scrollTo({
                    top: targetPosition,
                    behavior: 'smooth'
                });
            }
        });
    });
    
    // ===== NAVBAR SCROLL EFFECT =====
    const navbar = document.querySelector('.navbar');
    if (navbar) {
        window.addEventListener('scroll', function() {
            if (window.pageYOffset > 100) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
    }
    
    // ===== ANIMATE STATS ON SCROLL =====
    const statItems = document.querySelectorAll('.stat-item');
    
    if (statItems.length > 0) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const target = entry.target;
                    const count = parseFloat(target.dataset.count);
                    const numberElement = target.querySelector('.stat-number');
                    
                    if (count % 1 === 0) {
                        // Integer counter
                        let current = 0;
                        const increment = Math.ceil(count / 50);
                        const interval = setInterval(() => {
                            current += increment;
                            if (current >= count) {
                                current = count;
                                clearInterval(interval);
                            }
                            numberElement.textContent = current;
                        }, 30);
                    } else {
                        // Float counter
                        let current = 0;
                        const increment = count / 50;
                        const interval = setInterval(() => {
                            current += increment;
                            if (current >= count) {
                                current = count;
                                clearInterval(interval);
                            }
                            numberElement.textContent = current.toFixed(1);
                        }, 30);
                    }
                    
                    observer.unobserve(target);
                }
            });
        }, { threshold: 0.5 });
        
        statItems.forEach(item => observer.observe(item));
    }
    
    // ===== GALLERY LIGHTBOX =====
    const galleryItems = document.querySelectorAll('.gallery-item');
    
    if (galleryItems.length > 0) {
        galleryItems.forEach(item => {
            item.addEventListener('click', function() {
                const img = this.querySelector('img');
                if (img) {
                    const lightbox = document.createElement('div');
                    lightbox.className = 'lightbox-overlay';
                    lightbox.innerHTML = `
                        <span class="lightbox-close">&times;</span>
                        <img src="${img.src}" alt="${img.alt}">
                    `;
                    document.body.appendChild(lightbox);
                    document.body.style.overflow = 'hidden';
                    
                    lightbox.addEventListener('click', function(e) {
                        if (e.target === this || e.target.classList.contains('lightbox-close')) {
                            this.remove();
                            document.body.style.overflow = '';
                        }
                    });
                    
                    document.addEventListener('keydown', function(e) {
                        if (e.key === 'Escape') {
                            const lb = document.querySelector('.lightbox-overlay');
                            if (lb) {
                                lb.remove();
                                document.body.style.overflow = '';
                            }
                        }
                    });
                }
            });
        });
    }
    
    // ===== FORM VALIDATION =====
    const bookingForm = document.querySelector('.booking-card form');
    if (bookingForm) {
        bookingForm.addEventListener('submit', function(e) {
            const inputs = this.querySelectorAll('input[required], select[required], textarea[required]');
            let isValid = true;
            
            inputs.forEach(input => {
                if (!input.value.trim()) {
                    isValid = false;
                    input.style.borderColor = '#ef4444';
                    input.style.boxShadow = '0 0 0 4px rgba(239, 68, 68, 0.1)';
                } else {
                    input.style.borderColor = '';
                    input.style.boxShadow = '';
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                alert('Please fill in all required fields.');
            }
        });
        
        bookingForm.querySelectorAll('input, select, textarea').forEach(input => {
            input.addEventListener('focus', function() {
                this.style.borderColor = '';
                this.style.boxShadow = '';
            });
        });
    }
    
    // ===== KEYBOARD NAVIGATION =====
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            // Close mobile menu
            if (navLinks && navLinks.classList.contains('active')) {
                navLinks.classList.remove('active');
                if (menuBtn) {
                    const icon = menuBtn.querySelector('i');
                    icon.classList.remove('fa-times');
                    icon.classList.add('fa-bars');
                }
            }
            
            // Close lightbox
            const lb = document.querySelector('.lightbox-overlay');
            if (lb) {
                lb.remove();
                document.body.style.overflow = '';
            }
        }
    });
});

// ===== ADD DYNAMIC STYLES =====
const style = document.createElement('style');
style.textContent = `
    .lightbox-overlay {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.92);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 9999;
        cursor: pointer;
        padding: 2rem;
        animation: fadeIn 0.3s ease;
    }
    
    .lightbox-overlay img {
        max-width: 90%;
        max-height: 90%;
        border-radius: 12px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
        animation: zoomIn 0.3s ease;
        cursor: default;
    }
    
    .lightbox-close {
        position: absolute;
        top: 20px;
        right: 30px;
        font-size: 2.5rem;
        color: #fff;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .lightbox-close:hover {
        transform: rotate(90deg);
        color: #f7971e;
    }
    
    @keyframes zoomIn {
        from { transform: scale(0.8); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }
    
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    
    .whatsapp-float {
        position: fixed;
        bottom: 30px;
        right: 30px;
        background: #25d366;
        color: #fff;
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        box-shadow: 0 4px 20px rgba(37, 211, 102, 0.4);
        z-index: 999;
        transition: all 0.3s ease;
        text-decoration: none;
    }
    
    .whatsapp-float:hover {
        transform: scale(1.1) rotate(-5deg);
        box-shadow: 0 8px 30px rgba(37, 211, 102, 0.6);
        color: #fff;
    }
    
    .whatsapp-tooltip {
        position: absolute;
        right: 70px;
        background: #fff;
        color: #333;
        padding: 0.3rem 1rem;
        border-radius: 8px;
        font-size: 0.85rem;
        font-weight: 500;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
        white-space: nowrap;
    }
    
    .whatsapp-float:hover .whatsapp-tooltip {
        opacity: 1;
        visibility: visible;
    }
    
    .pulse {
        animation: pulse 2s infinite;
    }
    
    @keyframes pulse {
        0% { box-shadow: 0 0 0 0 rgba(247, 151, 30, 0.4); }
        70% { box-shadow: 0 0 0 15px rgba(247, 151, 30, 0); }
        100% { box-shadow: 0 0 0 0 rgba(247, 151, 30, 0); }
    }
`;
document.head.appendChild(style);