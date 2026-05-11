import './bootstrap';

import Alpine from 'alpinejs';
import AOS from 'aos';
import 'aos/dist/aos.css';
import { createIcons, icons } from 'lucide';
import Swal from 'sweetalert2';

window.Alpine = Alpine;
window.Swal = Swal;

Alpine.start();

// Initialize AOS with enhanced settings
AOS.init({
    duration: 800,
    once: false,
    offset: 100,
    easing: 'ease-in-out-cubic',
    delay: 100,
});

// Initialize Lucide Icons
createIcons({ icons });

// ============================================
// SCROLL ANIMATIONS & EFFECTS
// ============================================

// Animate elements on scroll
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver(function(entries) {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('animate-fade-in-up');
            observer.unobserve(entry.target);
        }
    });
}, observerOptions);

// Observe all data-animate elements
document.querySelectorAll('[data-animate]').forEach(el => {
    observer.observe(el);
});

// ============================================
// NAVBAR SCROLL EFFECT
// ============================================

let lastScrollY = 0;
const navbar = document.querySelector('nav');

if (navbar) {
    window.addEventListener('scroll', () => {
        const scrollY = window.scrollY;
        
        if (scrollY > 50) {
            navbar.classList.add('shadow-elevation-2');
            navbar.style.backdropFilter = 'blur(15px)';
        } else {
            navbar.classList.remove('shadow-elevation-2');
            navbar.style.backdropFilter = 'blur(12px)';
        }
        
        lastScrollY = scrollY;
    }, { passive: true });
}

// ============================================
// SMOOTH SCROLL BEHAVIOR
// ============================================

document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        const href = this.getAttribute('href');
        if (href !== '#' && document.querySelector(href)) {
            e.preventDefault();
            document.querySelector(href).scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// ============================================
// BUTTON RIPPLE EFFECT
// ============================================

function createRipple(event) {
    const button = event.currentTarget;

    // Remove any existing ripples immediately
    button.querySelectorAll('.ripple').forEach(r => r.remove());

    const ripple = document.createElement('span');
    ripple.classList.add('ripple');

    const rect = button.getBoundingClientRect();
    const size = Math.max(rect.width, rect.height);
    const x = event.clientX - rect.left - size / 2;
    const y = event.clientY - rect.top - size / 2;

    // Set size/position as CSS custom properties — the span itself stays 0x0
    // so it can NEVER affect the button's layout dimensions
    ripple.style.setProperty('--ripple-size', size + 'px');
    ripple.style.setProperty('--ripple-x', x + 'px');
    ripple.style.setProperty('--ripple-y', y + 'px');

    // Auto-remove after animation completes (600ms) with a safety fallback
    const cleanup = () => ripple.remove();
    ripple.addEventListener('animationend', cleanup, { once: true });
    setTimeout(cleanup, 700);

    button.appendChild(ripple);
}

document.querySelectorAll('button, a[class*="btn"]').forEach(button => {
    if (!button.classList.contains('no-ripple')) {
        button.addEventListener('click', createRipple);
    }
});

// ============================================
// FORM VALIDATION & FEEDBACK
// ============================================

// Enhanced form validation
const validateForm = (form) => {
    let isValid = true;
    const inputs = form.querySelectorAll('input, textarea, select');
    
    inputs.forEach(input => {
        if (!input.value.trim()) {
            input.classList.add('border-red-500');
            isValid = false;
        } else {
            input.classList.remove('border-red-500');
        }
    });
    
    return isValid;
};

// ============================================
// TOAST NOTIFICATION SYSTEM
// ============================================

window.showToast = (message, type = 'success', duration = 3000) => {
    const toast = document.createElement('div');
    const bgColor = {
        success: 'bg-emerald-500',
        error: 'bg-red-500',
        warning: 'bg-amber-500',
        info: 'bg-blue-500'
    }[type];
    
    toast.className = `fixed bottom-6 right-6 px-6 py-4 rounded-lg text-white font-semibold ${bgColor} shadow-elevation-3 animate-slide-in-right z-50`;
    toast.textContent = message;
    
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.classList.remove('animate-slide-in-right');
        toast.classList.add('animate-fade-in-up');
        toast.style.opacity = '0';
        setTimeout(() => toast.remove(), 300);
    }, duration);
};

// ============================================
// COUNTER ANIMATION
// ============================================

const animateCounter = (element, target, duration = 2000) => {
    let current = 0;
    const increment = target / (duration / 16);
    const timer = setInterval(() => {
        current += increment;
        if (current >= target) {
            element.textContent = target;
            clearInterval(timer);
        } else {
            element.textContent = Math.floor(current);
        }
    }, 16);
};

// Animate counters when they come into view
const counterObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            const value = entry.target.textContent;
            const numericValue = parseInt(value.replace(/\D/g, ''));
            if (!isNaN(numericValue)) {
                entry.target.textContent = '0';
                animateCounter(entry.target, numericValue);
                counterObserver.unobserve(entry.target);
            }
        }
    });
}, { threshold: 0.5 });

document.querySelectorAll('[data-counter]').forEach(el => {
    counterObserver.observe(el);
});

// ============================================
// PARALLAX EFFECT
// ============================================

window.addEventListener('scroll', () => {
    const parallaxElements = document.querySelectorAll('[data-parallax]');
    parallaxElements.forEach(element => {
        const scrollPosition = window.pageYOffset;
        const yPos = scrollPosition * 0.5;
        element.style.backgroundPosition = `center ${yPos}px`;
    });
}, { passive: true });

// ============================================
// LOADING STATE MANAGEMENT
// ============================================

window.setLoadingState = (element, isLoading) => {
    if (isLoading) {
        element.disabled = true;
        element.innerHTML = '<span class="inline-block animate-spin mr-2"><i data-lucide="loader"></i></span> Loading...';
    } else {
        element.disabled = false;
        element.innerHTML = element.dataset.originalText || 'Submit';
    }
};

// ============================================
// DARK MODE SUPPORT
// ============================================

const prefersDark = window.matchMedia('(prefers-color-scheme: dark)');

function updateTheme(darkMode) {
    if (darkMode) {
        document.documentElement.classList.add('dark');
        localStorage.setItem('theme', 'dark');
    } else {
        document.documentElement.classList.remove('dark');
        localStorage.setItem('theme', 'light');
    }
}

// Check saved theme preference
const savedTheme = localStorage.getItem('theme');
if (savedTheme) {
    updateTheme(savedTheme === 'dark');
} else {
    updateTheme(prefersDark.matches);
}

prefersDark.addEventListener('change', e => {
    updateTheme(e.matches);
});

// ============================================
// PAGE LOAD ANIMATIONS
// ============================================

window.addEventListener('load', () => {
    // Remove loading class from body
    document.body.classList.remove('loading');
    
    // Trigger animations for all data-aos elements
    AOS.refresh();
    
    // Create icons after page load
    createIcons({ icons });
});

// ============================================
// UTILITY: DEBOUNCE
// ============================================

window.debounce = (func, wait) => {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
};

// ============================================
// UTILITY: THROTTLE
// ============================================

window.throttle = (func, limit) => {
    let inThrottle;
    return function(...args) {
        if (!inThrottle) {
            func.apply(this, args);
            inThrottle = true;
            setTimeout(() => (inThrottle = false), limit);
        }
    };
};

// Export utilities for use in scripts
export { animateCounter, validateForm };
