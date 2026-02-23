// main.js - Main JavaScript file for BSC Online Training Website

document.addEventListener('DOMContentLoaded', function() {
    const menuToggle = document.querySelector('.menu-toggle');
    const navLinks = document.querySelector('.nav-links');
    const navbar = document.querySelector('.navbar');

    if (menuToggle && navLinks) {
        menuToggle.addEventListener('click', function() {
            const isExpanded = navLinks.style.display === 'flex';
            
            if (window.innerWidth <= 768) {
                if (isExpanded) {
                    navLinks.style.display = 'none';
                    menuToggle.innerHTML = '<i class="fas fa-bars"></i>';
                    menuToggle.setAttribute('aria-expanded', 'false');
                } else {
                    navLinks.style.display = 'flex';
                    menuToggle.innerHTML = '<i class="fas fa-times"></i>';
                    menuToggle.setAttribute('aria-expanded', 'true');
                    navLinks.style.flexDirection = 'column';
                    navLinks.style.position = 'absolute';
                    navLinks.style.top = '100%';
                    navLinks.style.left = '0';
                    navLinks.style.width = '100%';
                    navLinks.style.background = '#fff';
                    navLinks.style.padding = '20px';
                    navLinks.style.boxShadow = '0 10px 20px rgba(0,0,0,0.1)';
                    navLinks.style.zIndex = '1000';
                }
            }
        });
        document.addEventListener('click', function(e) {
            if (window.innerWidth <= 768) {
                if (!e.target.closest('.navbar') && navLinks.style.display === 'flex') {
                    navLinks.style.display = 'none';
                    menuToggle.innerHTML = '<i class="fas fa-bars"></i>';
                    menuToggle.setAttribute('aria-expanded', 'false');
                }
            }
        });
        const navLinksArray = navLinks.querySelectorAll('a');
        navLinksArray.forEach(link => {
            link.addEventListener('click', function() {
                if (window.innerWidth <= 768 && navLinks.style.display === 'flex') {
                    navLinks.style.display = 'none';
                    menuToggle.innerHTML = '<i class="fas fa-bars"></i>';
                    menuToggle.setAttribute('aria-expanded', 'false');
                }
            });
        });
    }
    window.addEventListener('resize', function() {
        if (navLinks) {
            if (window.innerWidth > 768) {
                navLinks.style.display = 'flex';
                navLinks.style.flexDirection = 'row';
                navLinks.style.position = 'static';
                navLinks.style.background = 'transparent';
                navLinks.style.padding = '0';
                navLinks.style.boxShadow = 'none';
                menuToggle.innerHTML = '<i class="fas fa-bars"></i>';
                menuToggle.setAttribute('aria-expanded', 'false');
            } else {
                navLinks.style.display = 'none';
            }
        }
    });
    if (window.innerWidth > 768 && navLinks) {
        navLinks.style.display = 'flex';
    }
    window.addEventListener('scroll', function() {
        if (window.scrollY > 50) {
            navbar.classList.add('navbar-scrolled');
        } else {
            navbar.classList.remove('navbar-scrolled');
        }
    });
    const style = document.createElement('style');
    style.textContent = `
        .navbar-scrolled {
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1) !important;
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(10px) !important;
        }
        
        @media (max-width: 768px) {
            .navbar-scrolled {
                background: #fff !important;
            }
        }
    `;
    document.head.appendChild(style);
    function setActiveNavLink() {
        const currentPage = window.location.pathname.split('/').pop();
        const navLinksArray = document.querySelectorAll('.nav-links a');
        
        navLinksArray.forEach(link => {
            const linkPage = link.getAttribute('href');
            if (linkPage === currentPage || 
                (currentPage === '' && linkPage === 'index.html') ||
                (currentPage === '' && linkPage === 'index.html#home')) {
                link.classList.add('active');
            } else {
                link.classList.remove('active');
            }
        });
    }
    setActiveNavLink();
    window.showAlert = function(message, type = 'info', duration = 5000) {
        const existingAlert = document.querySelector('.custom-alert');
        if (existingAlert) {
            existingAlert.remove();
        }
        const alertDiv = document.createElement('div');
        alertDiv.className = `custom-alert alert-${type}`;
        alertDiv.innerHTML = `
            <div class="alert-content">
                <span class="alert-message">${message}</span>
                <button class="alert-close">&times;</button>
            </div>
        `;
        const alertStyle = document.createElement('style');
        alertStyle.textContent = `
            .custom-alert {
                position: fixed;
                top: 20px;
                right: 20px;
                z-index: 9999;
                min-width: 300px;
                max-width: 500px;
                transform: translateX(150%);
                transition: transform 0.3s ease;
            }
            
            .custom-alert.show {
                transform: translateX(0);
            }
            
            .alert-content {
                padding: 15px 20px;
                border-radius: 8px;
                display: flex;
                justify-content: space-between;
                align-items: center;
                box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            }
            
            .alert-info .alert-content {
                background: #2196f3;
                color: white;
            }
            
            .alert-success .alert-content {
                background: #4caf50;
                color: white;
            }
            
            .alert-warning .alert-content {
                background: #ff9800;
                color: white;
            }
            
            .alert-error .alert-content {
                background: #f44336;
                color: white;
            }
            
            .alert-close {
                background: none;
                border: none;
                color: white;
                font-size: 24px;
                cursor: pointer;
                margin-left: 15px;
                line-height: 1;
                padding: 0;
                width: 30px;
                height: 30px;
                display: flex;
                align-items: center;
                justify-content: center;
                border-radius: 50%;
                transition: background 0.3s;
            }
            
            .alert-close:hover {
                background: rgba(255,255,255,0.2);
            }
        `;
        
        if (!document.querySelector('#alert-styles')) {
            alertStyle.id = 'alert-styles';
            document.head.appendChild(alertStyle);
        }

        document.body.appendChild(alertDiv);
        setTimeout(() => {
            alertDiv.classList.add('show');
        }, 10);
        const autoRemove = setTimeout(() => {
            if (alertDiv.parentNode) {
                alertDiv.classList.remove('show');
                setTimeout(() => {
                    if (alertDiv.parentNode) {
                        alertDiv.remove();
                    }
                }, 300);
            }
        }, duration);
        alertDiv.querySelector('.alert-close').addEventListener('click', function() {
            clearTimeout(autoRemove);
            alertDiv.classList.remove('show');
            setTimeout(() => {
                if (alertDiv.parentNode) {
                    alertDiv.remove();
                }
            }, 300);
        });
    };
    function initFormValidation() {
        const forms = document.querySelectorAll('form:not([data-no-validate])');
        
        forms.forEach(form => {
            form.addEventListener('submit', function(e) {
                if (!validateForm(this)) {
                    e.preventDefault();
                    return false;
                }
                return true;
            });
        });
    }

    function validateForm(form) {
        let isValid = true;
        const inputs = form.querySelectorAll('input[required], textarea[required], select[required]');
        
        inputs.forEach(input => {
            if (!validateInput(input)) {
                isValid = false;
                highlightError(input);
            } else {
                removeError(input);
            }
        });
        
        return isValid;
    }

    function validateInput(input) {
        const value = input.value.trim();
        const type = input.type;
        
        if (value === '') return false;
        
        switch(type) {
            case 'email':
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                return emailRegex.test(value);
            case 'tel':
                const phoneRegex = /^[\d\s\-\+\(\)]{10,}$/;
                return phoneRegex.test(value.replace(/\D/g, ''));
            case 'password':
                return value.length >= 6;
            default:
                return true;
        }
    }

    function highlightError(input) {
        input.classList.add('error');
        const errorDiv = input.nextElementSibling;
        
        if (!errorDiv || !errorDiv.classList.contains('error-message')) {
            const errorMessage = document.createElement('div');
            errorMessage.className = 'error-message';
            
            if (input.type === 'email') {
                errorMessage.textContent = 'Please enter a valid email address';
            } else if (input.type === 'password') {
                errorMessage.textContent = 'Password must be at least 6 characters';
            } else if (input.type === 'tel') {
                errorMessage.textContent = 'Please enter a valid phone number';
            } else {
                errorMessage.textContent = 'This field is required';
            }
            
            input.parentNode.insertBefore(errorMessage, input.nextSibling);
        }
    }

    function removeError(input) {
        input.classList.remove('error');
        const errorDiv = input.nextElementSibling;
        if (errorDiv && errorDiv.classList.contains('error-message')) {
            errorDiv.remove();
        }
    }

    // Add CSS for form validation
    const formStyle = document.createElement('style');
    formStyle.textContent = `
        .error {
            border-color: #f44336 !important;
            background: #ffebee !important;
        }
        
        .error-message {
            color: #f44336;
            font-size: 12px;
            margin-top: 5px;
            margin-bottom: 10px;
        }
        
        input:focus.error {
            box-shadow: 0 0 0 3px rgba(244, 67, 54, 0.1) !important;
        }
    `;
    document.head.appendChild(formStyle);
    initFormValidation();
    function initScrollAnimations() {
        const animatedElements = document.querySelectorAll('.animate-on-scroll');
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animated');
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -100px 0px'
        });
        
        animatedElements.forEach(element => {
            observer.observe(element);
        });
    }
    const animationStyle = document.createElement('style');
    animationStyle.textContent = `
        .animate-on-scroll {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.6s ease, transform 0.6s ease;
        }
        
        .animate-on-scroll.animated {
            opacity: 1;
            transform: translateY(0);
        }
        
        /* Stagger animations */
        .animate-on-scroll:nth-child(1) { transition-delay: 0.1s; }
        .animate-on-scroll:nth-child(2) { transition-delay: 0.2s; }
        .animate-on-scroll:nth-child(3) { transition-delay: 0.3s; }
        .animate-on-scroll:nth-child(4) { transition-delay: 0.4s; }
    `;
    document.head.appendChild(animationStyle);
    setTimeout(initScrollAnimations, 100);
    function createBackToTopButton() {
        const button = document.createElement('button');
        button.id = 'backToTop';
        button.innerHTML = '<i class="fas fa-chevron-up"></i>';
        button.setAttribute('aria-label', 'Back to top');
        
        document.body.appendChild(button);
        const buttonStyle = document.createElement('style');
        buttonStyle.textContent = `
            #backToTop {
                position: fixed;
                bottom: 30px;
                right: 30px;
                width: 50px;
                height: 50px;
                background: #4a6cf7;
                color: white;
                border: none;
                border-radius: 50%;
                cursor: pointer;
                display: none;
                align-items: center;
                justify-content: center;
                font-size: 20px;
                box-shadow: 0 4px 12px rgba(74, 108, 247, 0.3);
                transition: all 0.3s ease;
                z-index: 999;
            }
            
            #backToTop:hover {
                background: #3a57d5;
                transform: translateY(-3px);
                box-shadow: 0 6px 15px rgba(74, 108, 247, 0.4);
            }
            
            #backToTop.show {
                display: flex;
            }
        `;
        document.head.appendChild(buttonStyle);
        window.addEventListener('scroll', function() {
            if (window.scrollY > 300) {
                button.classList.add('show');
            } else {
                button.classList.remove('show');
            }
        });
        button.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }
    
    createBackToTopButton();
    function initLoadingIndicator() {
        const loadingOverlay = document.createElement('div');
        loadingOverlay.id = 'loadingOverlay';
        loadingOverlay.innerHTML = `
            <div class="loading-spinner">
                <div class="spinner-circle"></div>
                <p>Loading...</p>
            </div>
        `;
        
        document.body.appendChild(loadingOverlay);
        const loadingStyle = document.createElement('style');
        loadingStyle.textContent = `
            #loadingOverlay {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(255, 255, 255, 0.95);
                display: flex;
                align-items: center;
                justify-content: center;
                z-index: 9999;
                transition: opacity 0.3s ease;
            }
            
            #loadingOverlay.hidden {
                opacity: 0;
                pointer-events: none;
            }
            
            .loading-spinner {
                text-align: center;
            }
            
            .spinner-circle {
                width: 50px;
                height: 50px;
                border: 5px solid #f3f3f3;
                border-top: 5px solid #4a6cf7;
                border-radius: 50%;
                animation: spin 1s linear infinite;
                margin: 0 auto 20px;
            }
            
            @keyframes spin {
                0% { transform: rotate(0deg); }
                100% { transform: rotate(360deg); }
            }
            
            .loading-spinner p {
                color: #333;
                font-size: 16px;
                font-weight: 500;
            }
        `;
        document.head.appendChild(loadingStyle);
        window.addEventListener('load', function() {
            setTimeout(() => {
                loadingOverlay.classList.add('hidden');
                setTimeout(() => {
                    loadingOverlay.remove();
                }, 300);
            }, 500);
        });
    }
    
    initLoadingIndicator();
    function initDarkModeToggle() {
        const savedTheme = localStorage.getItem('theme') || 'light';
        if (savedTheme === 'dark') {
            document.documentElement.setAttribute('data-theme', 'dark');
        }
        if (!document.querySelector('#themeToggle')) {
            const themeToggle = document.createElement('button');
            themeToggle.id = 'themeToggle';
            themeToggle.innerHTML = savedTheme === 'dark' ? 
                '<i class="fas fa-sun"></i>' : 
                '<i class="fas fa-moon"></i>';
            themeToggle.setAttribute('aria-label', 'Toggle dark mode');
            themeToggle.title = savedTheme === 'dark' ? 'Switch to light mode' : 'Switch to dark mode';
            const authButtons = document.querySelector('.auth-buttons');
            if (authButtons) {
                authButtons.parentNode.insertBefore(themeToggle, authButtons);
            } else {
                document.querySelector('.navbar .container').appendChild(themeToggle);
            }
            const themeStyle = document.createElement('style');
            themeStyle.textContent = `
                #themeToggle {
                    background: none;
                    border: none;
                    color: #4a6cf7;
                    font-size: 20px;
                    cursor: pointer;
                    padding: 8px;
                    margin-right: 10px;
                    border-radius: 50%;
                    transition: all 0.3s ease;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                }
                
                #themeToggle:hover {
                    background: rgba(74, 108, 247, 0.1);
                    transform: rotate(15deg);
                }
                
                [data-theme="dark"] #themeToggle {
                    color: #ffd700;
                }
                
                /* Dark theme styles */
                [data-theme="dark"] {
                    --bg-color: #121212;
                    --text-color: #ffffff;
                    --card-bg: #1e1e1e;
                    --border-color: #333;
                }
                
                [data-theme="dark"] body {
                    background-color: var(--bg-color);
                    color: var(--text-color);
                }
                
                [data-theme="dark"] .navbar {
                    background: var(--card-bg);
                }
                
                [data-theme="dark"] .course-card,
                [data-theme="dark"] .feature-card,
                [data-theme="dark"] .form-container,
                [data-theme="dark"] .dashboard-section {
                    background: var(--card-bg);
                    border-color: var(--border-color);
                }
                
                [data-theme="dark"] .form-control {
                    background: var(--card-bg);
                    color: var(--text-color);
                    border-color: var(--border-color);
                }
                
                [data-theme="dark"] .footer {
                    background: #1a1a1a;
                }
            `;
            document.head.appendChild(themeStyle);
            themeToggle.addEventListener('click', function() {
                const currentTheme = document.documentElement.getAttribute('data-theme');
                const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
                document.documentElement.setAttribute('data-theme', newTheme);
                localStorage.setItem('theme', newTheme);
                themeToggle.innerHTML = newTheme === 'dark' ? 
                    '<i class="fas fa-sun"></i>' : 
                    '<i class="fas fa-moon"></i>';
                themeToggle.title = newTheme === 'dark' ? 'Switch to light mode' : 'Switch to dark mode';
            });
        }
    }
    function initPasswordVisibilityToggle() {
        document.addEventListener('click', function(e) {
            if (e.target.closest('.password-toggle')) {
                const toggleBtn = e.target.closest('.password-toggle');
                const input = toggleBtn.previousElementSibling;
                
                if (input.type === 'password') {
                    input.type = 'text';
                    toggleBtn.innerHTML = '<i class="fas fa-eye-slash"></i>';
                    toggleBtn.setAttribute('aria-label', 'Hide password');
                } else {
                    input.type = 'password';
                    toggleBtn.innerHTML = '<i class="fas fa-eye"></i>';
                    toggleBtn.setAttribute('aria-label', 'Show password');
                }
            }
        });
    }
    
    initPasswordVisibilityToggle();
    window.openModal = function(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }
    };

    window.closeModal = function(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }
    };
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('modal')) {
            closeModal(e.target.id);
        }
    });
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            const openModal = document.querySelector('.modal[style*="display: flex"]');
            if (openModal) {
                closeModal(openModal.id);
            }
        }
    });
    document.addEventListener('click', function(e) {
        if (e.target.closest('a[href^="#"]')) {
            e.preventDefault();
            const targetId = e.target.getAttribute('href');
            const targetElement = document.querySelector(targetId);
            
            if (targetElement) {
                window.scrollTo({
                    top: targetElement.offsetTop - 80,
                    behavior: 'smooth'
                });
            }
        }
    });
    function initFormAutoSave() {
        const forms = document.querySelectorAll('form[data-auto-save]');
        
        forms.forEach(form => {
            const formId = form.id || 'form_' + Math.random().toString(36).substr(2, 9);
            const savedData = localStorage.getItem(`form_${formId}`);
            if (savedData) {
                try {
                    const data = JSON.parse(savedData);
                    Object.keys(data).forEach(key => {
                        const input = form.querySelector(`[name="${key}"]`);
                        if (input) {
                            input.value = data[key];
                        }
                    });
                } catch(e) {
                    console.error('Error loading saved form data:', e);
                }
            }
            form.addEventListener('input', function() {
                const formData = {};
                const inputs = form.querySelectorAll('input, textarea, select');
                
                inputs.forEach(input => {
                    if (input.name) {
                        formData[input.name] = input.value;
                    }
                });
                
                localStorage.setItem(`form_${formId}`, JSON.stringify(formData));
            });
            form.addEventListener('submit', function() {
                localStorage.removeItem(`form_${formId}`);
            });
        });
    }
    
    initFormAutoSave();
    function initLazyLoading() {
        const images = document.querySelectorAll('img[data-src]');
        
        if ('IntersectionObserver' in window) {
            const imageObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        img.src = img.dataset.src;
                        img.removeAttribute('data-src');
                        imageObserver.unobserve(img);
                        
                        // Add fade-in effect
                        img.style.opacity = '0';
                        img.style.transition = 'opacity 0.3s ease';
                        setTimeout(() => {
                            img.style.opacity = '1';
                        }, 10);
                    }
                });
            });
            
            images.forEach(img => imageObserver.observe(img));
        } else {
            images.forEach(img => {
                img.src = img.dataset.src;
                img.removeAttribute('data-src');
            });
        }
    }
    
    initLazyLoading();
    function updateCurrentYear() {
        const yearElements = document.querySelectorAll('.current-year');
        const currentYear = new Date().getFullYear();
        
        yearElements.forEach(element => {
            element.textContent = currentYear;
        });
    }
    
    updateCurrentYear();
    function initProgressBars() {
        const progressBars = document.querySelectorAll('.progress-fill[data-progress]');
        
        progressBars.forEach(bar => {
            const progress = bar.getAttribute('data-progress');
            bar.style.width = progress + '%';
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        bar.style.transition = 'width 1.5s ease-in-out';
                        bar.style.width = progress + '%';
                        observer.unobserve(bar);
                    }
                });
            });
            
            observer.observe(bar);
        });
    }
    
    initProgressBars();
    function initCounters() {
        const counters = document.querySelectorAll('.counter[data-count]');
        
        counters.forEach(counter => {
            const target = parseInt(counter.getAttribute('data-count'));
            const duration = 2000; 
            const step = target / (duration / 16); 
            
            let current = 0;
            
            const updateCounter = () => {
                current += step;
                if (current < target) {
                    counter.textContent = Math.floor(current).toLocaleString();
                    requestAnimationFrame(updateCounter);
                } else {
                    counter.textContent = target.toLocaleString();
                }
            };
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        updateCounter();
                        observer.unobserve(counter);
                    }
                });
            });
            
            observer.observe(counter);
        });
    }
    
    initCounters();

    
    function initTabs() {
        document.addEventListener('click', function(e) {
            if (e.target.closest('[data-tab]')) {
                const tabButton = e.target.closest('[data-tab]');
                const tabId = tabButton.getAttribute('data-tab');
                const tabsContainer = tabButton.closest('.tabs');
                
                if (tabsContainer) {
                   
                    tabsContainer.querySelectorAll('[data-tab]').forEach(tab => {
                        tab.classList.remove('active');
                    });
                    
                    tabsContainer.querySelectorAll('.tab-content').forEach(content => {
                        content.classList.remove('active');
                    });
                    tabButton.classList.add('active');
                    const tabContent = tabsContainer.querySelector(`#${tabId}`);
                    if (tabContent) {
                        tabContent.classList.add('active');
                    }
                }
            }
        });
    }
    
    initTabs();
    function initAccordions() {
        document.addEventListener('click', function(e) {
            if (e.target.closest('.accordion-header')) {
                const header = e.target.closest('.accordion-header');
                const accordion = header.parentElement;
                const content = header.nextElementSibling;
                accordion.classList.toggle('active');
                if (accordion.classList.contains('active')) {
                    content.style.maxHeight = content.scrollHeight + 'px';
                } else {
                    content.style.maxHeight = '0';
                }
                if (accordion.hasAttribute('data-close-others')) {
                    const allAccordions = accordion.parentElement.querySelectorAll('.accordion');
                    allAccordions.forEach(acc => {
                        if (acc !== accordion && acc.classList.contains('active')) {
                            acc.classList.remove('active');
                            acc.querySelector('.accordion-content').style.maxHeight = '0';
                        }
                    });
                }
            }
        });
    }
    
    initAccordions();
    function initTooltips() {
        const tooltipElements = document.querySelectorAll('[data-tooltip]');
        
        tooltipElements.forEach(element => {
            const tooltipText = element.getAttribute('data-tooltip');
            const tooltip = document.createElement('span');
            tooltip.className = 'tooltip';
            tooltip.textContent = tooltipText;
            
            element.appendChild(tooltip);
            
            element.addEventListener('mouseenter', function() {
                tooltip.style.opacity = '1';
                tooltip.style.visibility = 'visible';
            });
            
            element.addEventListener('mouseleave', function() {
                tooltip.style.opacity = '0';
                tooltip.style.visibility = 'hidden';
            });
        });
        const tooltipStyle = document.createElement('style');
        tooltipStyle.textContent = `
            .tooltip {
                position: absolute;
                bottom: 100%;
                left: 50%;
                transform: translateX(-50%);
                background: #333;
                color: white;
                padding: 6px 12px;
                border-radius: 4px;
                font-size: 12px;
                white-space: nowrap;
                opacity: 0;
                visibility: hidden;
                transition: all 0.3s ease;
                z-index: 1000;
                margin-bottom: 8px;
            }
            
            .tooltip:after {
                content: '';
                position: absolute;
                top: 100%;
                left: 50%;
                transform: translateX(-50%);
                border: 6px solid transparent;
                border-top-color: #333;
            }
            
            [data-tooltip] {
                position: relative;
                cursor: help;
            }
        `;
        document.head.appendChild(tooltipStyle);
    }
    
    initTooltips();
    function initCopyToClipboard() {
        document.addEventListener('click', function(e) {
            if (e.target.closest('[data-copy]')) {
                const button = e.target.closest('[data-copy]');
                const textToCopy = button.getAttribute('data-copy');
                
                navigator.clipboard.writeText(textToCopy).then(function() {
                    const originalText = button.innerHTML;
                    button.innerHTML = '<i class="fas fa-check"></i> Copied!';
                    button.style.background = '#4caf50';
                    
                    setTimeout(() => {
                        button.innerHTML = originalText;
                        button.style.background = '';
                    }, 2000);
                }).catch(function(err) {
                    console.error('Failed to copy text: ', err);
                    showAlert('Failed to copy text', 'error');
                });
            }
        });
    }
    
    initCopyToClipboard();
    function initFormAutocomplete() {
        const forms = document.querySelectorAll('form[data-autocomplete]');
        
        forms.forEach(form => {
            const inputs = form.querySelectorAll('input[type="text"], input[type="email"], input[type="tel"]');
            
            inputs.forEach(input => {
                input.addEventListener('input', function() {
                    if (this.value.length > 2) {
                        showAutocompleteSuggestions(this);
                    }
                });
                
                input.addEventListener('blur', function() {
                    setTimeout(() => {
                        const suggestions = document.querySelector('.autocomplete-suggestions');
                        if (suggestions) {
                            suggestions.remove();
                        }
                    }, 200);
                });
            });
        });
    }
    
    function showAutocompleteSuggestions(input) {
        const existing = document.querySelector('.autocomplete-suggestions');
        if (existing) existing.remove();
        const suggestions = document.createElement('div');
        suggestions.className = 'autocomplete-suggestions';
        const rect = input.getBoundingClientRect();
        suggestions.style.position = 'absolute';
        suggestions.style.top = (rect.bottom + window.scrollY) + 'px';
        suggestions.style.left = (rect.left + window.scrollX) + 'px';
        suggestions.style.width = rect.width + 'px';
        if (!document.querySelector('#autocomplete-styles')) {
            const style = document.createElement('style');
            style.id = 'autocomplete-styles';
            style.textContent = `
                .autocomplete-suggestions {
                    background: white;
                    border: 1px solid #ddd;
                    border-radius: 4px;
                    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
                    z-index: 1000;
                    max-height: 200px;
                    overflow-y: auto;
                }
                
                .autocomplete-item {
                    padding: 10px 15px;
                    cursor: pointer;
                    transition: background 0.2s;
                }
                
                .autocomplete-item:hover {
                    background: #f5f5f5;
                }
            `;
            document.head.appendChild(style);
        }
        const sampleData = {
            email: ['gmail.com', 'yahoo.com', 'outlook.com', 'hotmail.com'],
            name: ['John', 'Jane', 'Robert', 'Sarah'],
            phone: ['123-456-7890', '234-567-8901', '345-678-9012']
        };
        
        let items = [];
        if (input.type === 'email' && input.value.includes('@')) {
            const domain = input.value.split('@')[1];
            items = sampleData.email
                .filter(d => d.startsWith(domain))
                .map(d => input.value.split('@')[0] + '@' + d);
        }
        
        if (items.length > 0) {
            items.forEach(item => {
                const div = document.createElement('div');
                div.className = 'autocomplete-item';
                div.textContent = item;
                div.addEventListener('click', function() {
                    input.value = item;
                    suggestions.remove();
                });
                suggestions.appendChild(div);
            });
            
            document.body.appendChild(suggestions);
        }
    }
    
    initFormAutocomplete();
    function initCookieConsent() {
        if (!localStorage.getItem('cookies_accepted')) {
            const cookieConsent = document.createElement('div');
            cookieConsent.id = 'cookieConsent';
            cookieConsent.innerHTML = `
                <div class="cookie-content">
                    <p>We use cookies to enhance your experience. By continuing to visit this site you agree to our use of cookies.</p>
                    <div class="cookie-buttons">
                        <button id="acceptCookies" class="btn btn-primary">Accept</button>
                        <button id="rejectCookies" class="btn btn-outline">Reject</button>
                    </div>
                </div>
            `;
            
            document.body.appendChild(cookieConsent);
            const cookieStyle = document.createElement('style');
            cookieStyle.textContent = `
                #cookieConsent {
                    position: fixed;
                    bottom: 0;
                    left: 0;
                    right: 0;
                    background: rgba(255, 255, 255, 0.95);
                    padding: 20px;
                    box-shadow: 0 -4px 12px rgba(0,0,0,0.1);
                    z-index: 9999;
                    transform: translateY(100%);
                    transition: transform 0.3s ease;
                }
                
                #cookieConsent.show {
                    transform: translateY(0);
                }
                
                .cookie-content {
                    max-width: 1200px;
                    margin: 0 auto;
                    display: flex;
                    align-items: center;
                    justify-content: space-between;
                    gap: 20px;
                }
                
                .cookie-content p {
                    margin: 0;
                    flex: 1;
                    color: #333;
                }
                
                .cookie-buttons {
                    display: flex;
                    gap: 10px;
                    flex-shrink: 0;
                }
                
                @media (max-width: 768px) {
                    .cookie-content {
                        flex-direction: column;
                        text-align: center;
                    }
                    
                    .cookie-buttons {
                        width: 100%;
                        justify-content: center;
                    }
                }
            `;
            document.head.appendChild(cookieStyle);
            setTimeout(() => {
                cookieConsent.classList.add('show');
            }, 1000);
            document.getElementById('acceptCookies').addEventListener('click', function() {
                localStorage.setItem('cookies_accepted', 'true');
                cookieConsent.classList.remove('show');
                setTimeout(() => {
                    cookieConsent.remove();
                }, 300);
            });
            document.getElementById('rejectCookies').addEventListener('click', function() {
                localStorage.setItem('cookies_accepted', 'false');
                cookieConsent.classList.remove('show');
                setTimeout(() => {
                    cookieConsent.remove();
                }, 300);
            });
        }
    }
    function initSessionManagement() {
        const SESSION_TIMEOUT = 30 * 60 * 1000; 
        let lastActivity = Date.now();
        ['click', 'keypress', 'scroll', 'mousemove'].forEach(event => {
            document.addEventListener(event, () => {
                lastActivity = Date.now();
            });
        });
        setInterval(() => {
            const currentTime = Date.now();
            if (currentTime - lastActivity > SESSION_TIMEOUT) {
                if (document.querySelector('#sessionWarning')) return;
                
                const warning = document.createElement('div');
                warning.id = 'sessionWarning';
                warning.innerHTML = `
                    <div class="session-warning-content">
                        <p>Your session will expire soon due to inactivity.</p>
                        <button id="extendSession" class="btn btn-primary">Stay Logged In</button>
                    </div>
                `;
                
                document.body.appendChild(warning);
                const warningStyle = document.createElement('style');
                warningStyle.textContent = `
                    #sessionWarning {
                        position: fixed;
                        top: 20px;
                        right: 20px;
                        background: #ff9800;
                        color: white;
                        padding: 15px 20px;
                        border-radius: 8px;
                        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
                        z-index: 9999;
                        transform: translateX(150%);
                        transition: transform 0.3s ease;
                    }
                    
                    #sessionWarning.show {
                        transform: translateX(0);
                    }
                    
                    .session-warning-content {
                        display: flex;
                        align-items: center;
                        gap: 15px;
                    }
                    
                    .session-warning-content p {
                        margin: 0;
                    }
                    
                    #extendSession {
                        background: white;
                        color: #ff9800;
                        border: none;
                    }
                `;
                document.head.appendChild(warningStyle);
                setTimeout(() => {
                    warning.classList.add('show');
                }, 10);
                document.getElementById('extendSession').addEventListener('click', function() {
                    lastActivity = Date.now();
                    warning.classList.remove('show');
                    setTimeout(() => {
                        warning.remove();
                    }, 300);
                });
                setTimeout(() => {
                    if (document.querySelector('#sessionWarning')) {
                        window.location.href = 'logout.html';
                    }
                }, 60000);
            }
        }, 60000); 
    }
    if (document.querySelector('[data-user-logged-in]')) {
        initSessionManagement();
    }
    function initPerformanceMonitoring() {
        window.addEventListener('load', function() {
            const perfData = window.performance.timing;
            const loadTime = perfData.loadEventEnd - perfData.navigationStart;
            
            if (loadTime > 3000) {
                console.warn(`Page load time: ${loadTime}ms - Consider optimizing`);
            }
            if (window.gtag) {
                window.gtag('event', 'timing_complete', {
                    'name': 'load',
                    'value': loadTime,
                    'event_category': 'Performance'
                });
            }
        });
        if ('PerformanceObserver' in window) {
            const observer = new PerformanceObserver((list) => {
                list.getEntries().forEach(entry => {
                    if (entry.duration > 50) {
                        console.warn(`Long task detected: ${entry.duration}ms`);
                    }
                });
            });
            
            observer.observe({ entryTypes: ['longtask'] });
        }
    }
    
    initPerformanceMonitoring();
    window.addEventListener('error', function(event) {
        console.error('JavaScript Error:', event.error);
        if (window.errorTrackingService) {
            window.errorTrackingService.captureException(event.error);
        }
        if (!document.querySelector('#errorNotification')) {
            const errorNotification = document.createElement('div');
            errorNotification.id = 'errorNotification';
            errorNotification.innerHTML = `
                <div class="error-notification-content">
                    <p>Something went wrong. Please try refreshing the page.</p>
                    <button onclick="location.reload()" class="btn btn-primary">Refresh Page</button>
                </div>
            `;
            
            document.body.appendChild(errorNotification);
            const errorStyle = document.createElement('style');
            errorStyle.textContent = `
                #errorNotification {
                    position: fixed;
                    top: 20px;
                    right: 20px;
                    background: #f44336;
                    color: white;
                    padding: 15px 20px;
                    border-radius: 8px;
                    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
                    z-index: 9999;
                }
                
                .error-notification-content {
                    display: flex;
                    align-items: center;
                    gap: 15px;
                }
                
                .error-notification-content p {
                    margin: 0;
                }
                
                .error-notification-content .btn {
                    background: white;
                    color: #f44336;
                    border: none;
                }
            `;
            document.head.appendChild(errorStyle);
        }
    });
    window.BSC = {
        formatCurrency: function(amount, currency = 'USD') {
            return new Intl.NumberFormat('en-US', {
                style: 'currency',
                currency: currency
            }).format(amount);
        },
        formatDate: function(date, format = 'medium') {
            const options = {
                year: 'numeric',
                month: 'short',
                day: 'numeric'
            };
            
            if (format === 'long') {
                options.month = 'long';
            }
            
            return new Date(date).toLocaleDateString('en-US', options);
        },
        debounce: function(func, wait) {
            let timeout;
            return function executedFunction(...args) {
                const later = () => {
                    clearTimeout(timeout);
                    func(...args);
                };
                clearTimeout(timeout);
                timeout = setTimeout(later, wait);
            };
        },
        throttle: function(func, limit) {
            let inThrottle;
            return function() {
                const args = arguments;
                const context = this;
                if (!inThrottle) {
                    func.apply(context, args);
                    inThrottle = true;
                    setTimeout(() => inThrottle = false, limit);
                }
            };
        },
        getUrlParams: function() {
            const params = {};
            const queryString = window.location.search.substring(1);
            const pairs = queryString.split('&');
            
            pairs.forEach(pair => {
                const [key, value] = pair.split('=');
                if (key) {
                    params[decodeURIComponent(key)] = decodeURIComponent(value || '');
                }
            });
            
            return params;
        },
        setUrlParam: function(key, value) {
            const url = new URL(window.location);
            url.searchParams.set(key, value);
            window.history.replaceState({}, '', url);
        },
        removeUrlParam: function(key) {
            const url = new URL(window.location);
            url.searchParams.delete(key);
            window.history.replaceState({}, '', url);
        },
        copyToClipboard: function(text) {
            return navigator.clipboard.writeText(text);
        },
        generateId: function(length = 8) {
            return Math.random().toString(36).substr(2, length);
        },
        isInViewport: function(element) {
            const rect = element.getBoundingClientRect();
            return (
                rect.top >= 0 &&
                rect.left >= 0 &&
                rect.bottom <= (window.innerHeight || document.documentElement.clientHeight) &&
                rect.right <= (window.innerWidth || document.documentElement.clientWidth)
            );
        },
        scrollToElement: function(elementId, offset = 80) {
            const element = document.getElementById(elementId);
            if (element) {
                window.scrollTo({
                    top: element.offsetTop - offset,
                    behavior: 'smooth'
                });
            }
        },
        showLoading: function() {
            const overlay = document.createElement('div');
            overlay.id = 'custom-loading';
            overlay.innerHTML = '<div class="spinner"></div>';
            document.body.appendChild(overlay);
        },
        hideLoading: function() {
            const overlay = document.getElementById('custom-loading');
            if (overlay) {
                overlay.remove();
            }
        }
    };
    console.log('BSC Online Training - Main JavaScript initialized');
});
if (typeof module !== 'undefined' && module.exports) {
    module.exports = {
        showAlert: window.showAlert,
        openModal: window.openModal,
        closeModal: window.closeModal,
        BSC: window.BSC
    };
}