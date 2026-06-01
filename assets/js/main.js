document.addEventListener('DOMContentLoaded', () => {
    
    // --- 1. DARK / LIGHT MODE CONTROLLER ---
    const themeToggleBtn = document.getElementById('theme-toggle');
    const themeToggleMobileBtn = document.getElementById('theme-toggle-mobile');
    const themeIcon = document.getElementById('theme-icon');
    const themeIconMobile = document.getElementById('theme-icon-mobile');

    function toggleTheme() {
        if (document.documentElement.classList.contains('dark')) {
            document.documentElement.classList.remove('dark');
            localStorage.setItem('theme', 'light');
            updateThemeIcons(false);
        } else {
            document.documentElement.classList.add('dark');
            localStorage.setItem('theme', 'true-dark');
            updateThemeIcons(true);
        }
    }

    function updateThemeIcons(isDark) {
        if(themeIcon) themeIcon.className = isDark ? 'fas fa-sun text-lg' : 'fas fa-moon text-lg';
        if(themeIconMobile) themeIconMobile.className = isDark ? 'fas fa-sun text-lg' : 'fas fa-moon text-lg';
    }

    // Set initial configuration state
    if (localStorage.getItem('theme') === 'true-dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        document.documentElement.classList.add('dark');
        updateThemeIcons(true);
    } else {
        document.documentElement.classList.remove('dark');
        updateThemeIcons(false);
    }

    if(themeToggleBtn) themeToggleBtn.addEventListener('click', toggleTheme);
    if(themeToggleMobileBtn) themeToggleMobileBtn.addEventListener('click', toggleTheme);

    // --- 2. RESPONSIVE HAMBURGER MENU ---
    const menuBtn = document.getElementById('menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    if(menuBtn && mobileMenu) {
        menuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
            const icon = menuBtn.querySelector('i');
            icon.classList.toggle('fa-bars');
            icon.classList.toggle('fa-times');
        });
    }

    // --- 3. SCROLL PROGRESS INDICATOR & BACK TO TOP BUTTON ---
    const progressIndicator = document.getElementById('scroll-progress');
    const backToTopBtn = document.getElementById('back-to-top');
    const navbar = document.getElementById('navbar');

    window.addEventListener('scroll', () => {
        const totalHeight = document.documentElement.scrollHeight - window.innerHeight;
        if (totalHeight > 0) {
            const progress = (window.pageYOffset / totalHeight) * 100;
            if(progressIndicator) progressIndicator.style.width = `${progress}%`;
        }

        // Handle Back-to-Top display state
        if (window.pageYOffset > 400) {
            backToTopBtn.classList.remove('hidden');
            setTimeout(() => backToTopBtn.classList.remove('opacity-0'), 10);
        } else {
            backToTopBtn.classList.add('opacity-0');
            setTimeout(() => backToTopBtn.classList.add('hidden'), 300);
        }

        // Dynamic Sticky Navbar Compression
        if (window.pageYOffset > 50) {
            navbar.classList.add('py-1', 'shadow-md');
        } else {
            navbar.classList.remove('py-1', 'shadow-md');
        }
    });

    if(backToTopBtn) {
        backToTopBtn.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // --- 4. HERO SECTION TYPING ANIMATION ---
    const words = ["Full-Stack Engineer", "Backend Developer", "Database Administrator"];
    let wordIndex = 0;
    let charIndex = 0;
    let isDeleting = false;
    const typingSpan = document.getElementById('typing-text');

    function typeEffect() {
        if(!typingSpan) return;
        const currentWord = words[wordIndex];
        if (isDeleting) {
            typingSpan.textContent = currentWord.substring(0, charIndex - 1);
            charIndex--;
        } else {
            typingSpan.textContent = currentWord.substring(0, charIndex + 1);
            charIndex++;
        }

        let speed = isDeleting ? 50 : 150;

        if (!isDeleting && charIndex === currentWord.length) {
            speed = 2000; // Pause at full word
            isDeleting = true;
        } else if (isDeleting && charIndex === 0) {
            isDeleting = false;
            wordIndex = (wordIndex + 1) % words.length;
            speed = 500;
        }
        setTimeout(typeEffect, speed);
    }
    typeEffect();

    // --- 5. ANIMATED STAT COUNTERS ---
    const counters = document.querySelectorAll('.counter');
    const counterObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if(entry.isIntersecting) {
                const target = +entry.target.getAttribute('data-target');
                let count = 0;
                const speed = target / 50;
                const updateCount = () => {
                    count += speed;
                    if(count < target) {
                        entry.target.textContent = Math.ceil(count);
                        setTimeout(updateCount, 20);
                    } else {
                        entry.target.textContent = target;
                    }
                };
                updateCount();
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });
    counters.forEach(c => counterObserver.observe(c));

    // --- 6. ANIMATE PROGRESSIVE BAR WIDTH ON VIEWPORT ACCESSIBILITY ---
    const progressBars = document.querySelectorAll('.progressive-bar');
    const barObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if(entry.isIntersecting) {
                const widthValue = entry.target.getAttribute('data-width');
                entry.target.style.transform = 'translateX(0)';
                entry.target.style.width = widthValue;
            }
        });
    }, { threshold: 0.1 });
    progressBars.forEach(b => barObserver.observe(b));

    // --- 7. JAVASCRIPT PROJECTS CLIENT-SIDE SEARCH & FILTER ---
    const searchInput = document.getElementById('project-search');
    const filterBtns = document.querySelectorAll('.filter-btn');
    const projectCards = document.querySelectorAll('.project-card');

    function filterProjects() {
        const query = searchInput ? searchInput.value.toLowerCase() : '';
        const activeBtn = document.querySelector('.filter-btn.bg-blue-600');
        const activeCategory = activeBtn ? activeBtn.getAttribute('data-filter') : 'all';

        projectCards.forEach(card => {
            const cardCat = card.getAttribute('data-category');
            const cardTitle = card.getAttribute('data-title');
            const cardTech = card.getAttribute('data-tech');

            const matchesFilter = (activeCategory === 'all' || cardCat === activeCategory);
            const matchesSearch = cardTitle.includes(query) || cardTech.includes(query);

            if (matchesFilter && matchesSearch) {
                card.style.display = 'flex';
            } else {
                card.style.display = 'none';
            }
        });
    }

    if(searchInput) searchInput.addEventListener('input', filterProjects);
    filterBtns.forEach(btn => {
        btn.addEventListener('click', (e) => {
            filterBtns.forEach(b => b.className = 'filter-btn px-4 py-1.5 rounded-lg text-sm font-medium bg-slate-200 dark:bg-slate-800 text-slate-700 dark:text-slate-300 transition');
            e.currentTarget.className = 'filter-btn px-4 py-1.5 rounded-lg text-sm font-medium bg-blue-600 text-white';
            filterProjects();
        });
    });

    // --- 8. TESTIMONIAL SLIDER INTERACTION ---
    const slides = document.querySelectorAll('.testimonial-slide');
    let currentSlide = 0;
    
    function showSlide(index) {
        slides.forEach((slide, i) => {
            slide.classList.add('opacity-0', 'translate-x-20', 'pointer-events-none');
            slide.classList.remove('opacity-100', 'translate-x-0', 'pointer-events-auto');
            if(i === index) {
                slide.classList.remove('opacity-0', 'translate-x-20', 'pointer-events-none');
                slide.classList.add('opacity-100', 'translate-x-0', 'pointer-events-auto');
            }
        });
    }
    
    if(slides.length > 0) {
        showSlide(currentSlide);
        document.getElementById('next-testi')?.addEventListener('click', () => {
            currentSlide = (currentSlide + 1) % slides.length;
            showSlide(currentSlide);
        });
        document.getElementById('prev-testi')?.addEventListener('click', () => {
            currentSlide = (currentSlide - 1 + slides.length) % slides.length;
            showSlide(currentSlide);
        });
    }

    // --- 9. AJAX CONTACT FORM HANDLING ---
    const contactForm = document.getElementById('contact-form');
    const toast = document.getElementById('toast');
    const toastMsg = document.getElementById('toast-msg');

    if(contactForm) {
        contactForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(contactForm);
            
            // Visual indicators loading state
            document.getElementById('btn-text').textContent = "Processing transmission...";
            document.getElementById('btn-spinner').classList.remove('hidden');

            try {
                const response = await fetch(contactForm.getAttribute('action'), {
                    method: 'POST',
                    body: formData
                });
                const result = await response.json();

                if(result.status === 'success') {
                    toast.classList.remove('bg-rose-500');
                    toast.classList.add('bg-emerald-500');
                    contactForm.reset();
                } else {
                    toast.classList.remove('bg-emerald-500');
                    toast.classList.add('bg-rose-500');
                }
                
                toastMsg.textContent = result.message;
                toast.classList.remove('translate-x-96', 'hidden');
                
                setTimeout(() => {
                    toast.classList.add('translate-x-96');
                }, 4000);

            } catch (err) {
                console.error(err);
            } finally {
                document.getElementById('btn-text').textContent = "Send Secure Message";
                document.getElementById('btn-spinner').classList.add('hidden');
            }
        });
    }
});