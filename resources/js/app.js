// Main JavaScript functionality
class SimulareApp {
    constructor() {
        this.init();
    }

    init() {
        this.setupDropdowns();
        this.setupAnimations();
        this.setupInteractions();
        this.setupScrollEffects();
    }

    // Dropdown functionality
    setupDropdowns() {
        const dropdowns = document.querySelectorAll('.dropdown');

        dropdowns.forEach(dropdown => {
            const menu = dropdown.querySelector('.dropdown-menu');
            let timeout;

            dropdown.addEventListener('mouseenter', () => {
                clearTimeout(timeout);
                this.showDropdown(menu);
            });

            dropdown.addEventListener('mouseleave', () => {
                timeout = setTimeout(() => {
                    this.hideDropdown(menu);
                }, 150); // Pequeno delay para UX melhor
            });

            // Keyboard navigation
            const trigger = dropdown.querySelector('.nav-link');
            trigger.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    this.toggleDropdown(menu);
                }
            });
        });

        // Close dropdowns when clicking outside
        document.addEventListener('click', (e) => {
            if (!e.target.closest('.dropdown')) {
                this.hideAllDropdowns();
            }
        });
    }

    showDropdown(menu) {
        menu.style.opacity = '1';
        menu.style.visibility = 'visible';
        menu.style.transform = 'translateY(0)';
    }

    hideDropdown(menu) {
        menu.style.opacity = '0';
        menu.style.visibility = 'hidden';
        menu.style.transform = 'translateY(-10px)';
    }

    toggleDropdown(menu) {
        if (menu.style.opacity === '1') {
            this.hideDropdown(menu);
        } else {
            this.showDropdown(menu);
        }
    }

    hideAllDropdowns() {
        const menus = document.querySelectorAll('.dropdown-menu');
        menus.forEach(menu => this.hideDropdown(menu));
    }

    // Smooth animations
    setupAnimations() {
        // Animate stats numbers
        this.animateNumbers();
        
        // Animate cards on scroll
        this.observeElements();
    }

    animateNumbers() {
        const statNumbers = document.querySelectorAll('.stat-number');
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    this.countUpAnimation(entry.target);
                    observer.unobserve(entry.target);
                }
            });
        });

        statNumbers.forEach(number => observer.observe(number));
    }

    countUpAnimation(element) {
        const target = element.textContent;
        const isNumber = /^\d+$/.test(target);
        
        if (!isNumber) return;

        const targetNum = parseInt(target);
        const duration = 2000; // 2 seconds
        const steps = 60;
        const increment = targetNum / steps;
        let current = 0;
        
        const timer = setInterval(() => {
            current += increment;
            if (current >= targetNum) {
                current = targetNum;
                clearInterval(timer);
            }
            element.textContent = Math.floor(current).toLocaleString();
        }, duration / steps);
    }

    observeElements() {
        const elements = document.querySelectorAll('.feature-card, .activity-item, .stat-card');
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    setTimeout(() => {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }, index * 100); // Staggered animation
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });

        elements.forEach(element => {
            element.style.opacity = '0';
            element.style.transform = 'translateY(30px)';
            element.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(element);
        });
    }

    // Interactive elements
    setupInteractions() {
        // Smooth scroll for internal links
        this.setupSmoothScroll();
        
        // Button interactions
        this.setupButtonEffects();
        
        // Form interactions (if any)
        this.setupFormEnhancements();
    }

    setupSmoothScroll() {
        const links = document.querySelectorAll('a[href^="#"]');
        
        links.forEach(link => {
            link.addEventListener('click', (e) => {
                const target = document.querySelector(link.getAttribute('href'));
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    }

    setupButtonEffects() {
        const buttons = document.querySelectorAll('.btn');
        
        buttons.forEach(button => {
            button.addEventListener('click', (e) => {
                // Ripple effect
                this.createRipple(e, button);
            });
        });
    }

    createRipple(event, button) {
        const ripple = document.createElement('span');
        const rect = button.getBoundingClientRect();
        const size = Math.max(rect.width, rect.height);
        
        ripple.style.width = ripple.style.height = size + 'px';
        ripple.style.left = (event.clientX - rect.left - size / 2) + 'px';
        ripple.style.top = (event.clientY - rect.top - size / 2) + 'px';
        ripple.classList.add('ripple');
        
        // Add ripple styles
        ripple.style.position = 'absolute';
        ripple.style.borderRadius = '50%';
        ripple.style.background = 'rgba(255, 255, 255, 0.3)';
        ripple.style.transform = 'scale(0)';
        ripple.style.animation = 'ripple 0.6s linear';
        ripple.style.pointerEvents = 'none';
        
        button.style.position = 'relative';
        button.style.overflow = 'hidden';
        
        button.appendChild(ripple);
        
        setTimeout(() => {
            ripple.remove();
        }, 600);
    }

    setupFormEnhancements() {
        const inputs = document.querySelectorAll('input, textarea');
        
        inputs.forEach(input => {
            // Floating labels effect
            input.addEventListener('focus', () => {
                input.parentElement.classList.add('focused');
            });
            
            input.addEventListener('blur', () => {
                if (!input.value) {
                    input.parentElement.classList.remove('focused');
                }
            });
        });
    }

    // Scroll effects
    setupScrollEffects() {
        let ticking = false;
        
        window.addEventListener('scroll', () => {
            if (!ticking) {
                requestAnimationFrame(() => {
                    this.handleScroll();
                    ticking = false;
                });
                ticking = true;
            }
        });
    }

    handleScroll() {
        const scrollY = window.scrollY;
        const header = document.querySelector('.main-header');
        
        // Header shadow on scroll
        if (scrollY > 10) {
            header.style.boxShadow = '0 4px 20px rgba(0, 0, 0, 0.1)';
        } else {
            header.style.boxShadow = '';
        }
        
        // Parallax effect for floating cards
        const floatingCards = document.querySelectorAll('.floating-card');
        floatingCards.forEach((card, index) => {
            const speed = 0.5 + (index * 0.1);
            const yPos = -(scrollY * speed);
            card.style.transform = `translateY(${yPos}px)`;
        });
    }

    // Utility functions
    throttle(func, limit) {
        let inThrottle;
        return function() {
            const args = arguments;
            const context = this;
            if (!inThrottle) {
                func.apply(context, args);
                inThrottle = true;
                setTimeout(() => inThrottle = false, limit);
            }
        }
    }

    debounce(func, delay) {
        let timeoutId;
        return function() {
            const args = arguments;
            const context = this;
            clearTimeout(timeoutId);
            timeoutId = setTimeout(() => func.apply(context, args), delay);
        }
    }
}

// CSS Animation for ripple effect
const style = document.createElement('style');
style.textContent = `
    @keyframes ripple {
        to {
            transform: scale(4);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);

// Initialize app when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    new SimulareApp();
});

// Laravel Blade Integration Helper Functions
class BladeIntegration {
    static formatUserData(userData) {
        // Helper function for formatting user data from Blade
        return {
            name: userData.name || 'Usuário',
            email: userData.email || 'usuario@simulare.com',
            avatar: userData.avatar || null
        };
    }

    static updateUserInfo(userData) {
        // Update user info in the interface
        const userEmail = document.querySelector('.user-email');
        if (userEmail) {
            userEmail.textContent = userData.email;
        }
    }

    static formatGameData(games) {
        // Format game data for display
        return games.map(game => ({
            id: game.id,
            name: game.name,
            participants: game.participants_count || 0,
            scenario: game.scenario || 'N/A',
            status: game.status || 'active'
        }));
    }

    static updateStats(stats) {
        // Update statistics in the interface
        const statElements = {
            games: document.querySelector('[data-stat="games"] .stat-number'),
            users: document.querySelector('[data-stat="users"] .stat-number'),
            scenarios: document.querySelector('[data-stat="scenarios"] .stat-number')
        };

        Object.keys(statElements).forEach(key => {
            if (statElements[key] && stats[key]) {
                statElements[key].textContent = stats[key].toLocaleString();
            }
        });
    }
}

// Make BladeIntegration available globally for Laravel integration
window.BladeIntegration = BladeIntegration;