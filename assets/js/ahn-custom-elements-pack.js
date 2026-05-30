(function () {
    'use strict';

    // Blog Widget - Tab functionality with category filtering
    function initBlogTabs() {
        const blogWidgets = document.querySelectorAll('.ahn-custom-blog-widget');
        
        blogWidgets.forEach((widget) => {
            const tabs = widget.querySelectorAll('.blog-tab');
            const cards = widget.querySelectorAll('.blog-card');
            
            tabs.forEach((tab, index) => {
                tab.addEventListener('click', function (e) {
                    e.preventDefault();
                    
                    // Remove active class from all tabs
                    tabs.forEach((t) => t.classList.remove('active'));
                    // Add active class to clicked tab
                    this.classList.add('active');
                    
                    // Update aria attributes
                    tabs.forEach((t) => t.setAttribute('aria-selected', 'false'));
                    this.setAttribute('aria-selected', 'true');
                    
                    // Filter blog cards by category
                    const selectedCategory = this.getAttribute('data-category');
                    
                    cards.forEach((card) => {
                        const cardCategory = card.getAttribute('data-category');
                        
                        if (selectedCategory === 'all' || selectedCategory === cardCategory) {
                            card.style.display = 'flex';
                            // Add a small animation
                            card.style.opacity = '0';
                            card.style.transform = 'translateY(10px)';
                            setTimeout(() => {
                                card.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
                                card.style.opacity = '1';
                                card.style.transform = 'translateY(0)';
                            }, 50);
                        } else {
                            card.style.display = 'none';
                        }
                    });
                });
                
                // Set initial active state
                if (index === 0) {
                    tab.classList.add('active');
                    tab.setAttribute('aria-selected', 'true');
                }
            });
        });
    }

    // Tabs Widget - Tab switching functionality
    function initTabsWidget() {
        const tabsWidgets = document.querySelectorAll('.ahn-tabs-widget');
        
        tabsWidgets.forEach((widget) => {
            const tabButtons = widget.querySelectorAll('.ahn-tab-button');
            const tabPanels = widget.querySelectorAll('.ahn-tab-panel');
            
            tabButtons.forEach((button) => {
                button.addEventListener('click', function () {
                    const targetTab = this.getAttribute('data-tab');
                    
                    // Remove active class from all buttons and panels
                    tabButtons.forEach((btn) => btn.classList.remove('active'));
                    tabPanels.forEach((panel) => panel.classList.remove('active'));
                    
                    // Add active class to clicked button and target panel
                    this.classList.add('active');
                    const targetPanel = widget.querySelector('#' + targetTab);
                    if (targetPanel) {
                        targetPanel.classList.add('active');
                    }
                });
            });
        });
    }

    // Carousel Widget - Slider functionality
    function initCarouselWidget() {
        const carousels = document.querySelectorAll('.ahn-carousel-widget');
        
        carousels.forEach((carousel) => {
            const track = carousel.querySelector('.ahn-carousel-track');
            const slides = carousel.querySelectorAll('.ahn-carousel-slide');
            const prevBtn = carousel.querySelector('.ahn-carousel-arrow-prev');
            const nextBtn = carousel.querySelector('.ahn-carousel-arrow-next');
            const dots = carousel.querySelectorAll('.ahn-carousel-dot');
            
            let currentIndex = 0;
            const autoplay = carousel.getAttribute('data-autoplay') === 'true';
            const autoplaySpeed = parseInt(carousel.getAttribute('data-autoplay-speed')) || 5000;
            let autoplayInterval;
            
            function goToSlide(index) {
                if (index < 0) index = slides.length - 1;
                if (index >= slides.length) index = 0;
                
                currentIndex = index;
                track.style.transform = `translateX(-${currentIndex * 100}%)`;
                
                slides.forEach((slide, i) => {
                    slide.classList.toggle('active', i === currentIndex);
                });
                
                dots.forEach((dot, i) => {
                    dot.classList.toggle('active', i === currentIndex);
                });
            }
            
            function nextSlide() {
                goToSlide(currentIndex + 1);
            }
            
            function prevSlide() {
                goToSlide(currentIndex - 1);
            }
            
            function startAutoplay() {
                if (autoplay) {
                    autoplayInterval = setInterval(nextSlide, autoplaySpeed);
                }
            }
            
            function stopAutoplay() {
                if (autoplayInterval) {
                    clearInterval(autoplayInterval);
                }
            }
            
            if (prevBtn) {
                prevBtn.addEventListener('click', () => {
                    prevSlide();
                    stopAutoplay();
                    startAutoplay();
                });
            }
            
            if (nextBtn) {
                nextBtn.addEventListener('click', () => {
                    nextSlide();
                    stopAutoplay();
                    startAutoplay();
                });
            }
            
            dots.forEach((dot, index) => {
                dot.addEventListener('click', () => {
                    goToSlide(index);
                    stopAutoplay();
                    startAutoplay();
                });
            });
            
            carousel.addEventListener('mouseenter', stopAutoplay);
            carousel.addEventListener('mouseleave', startAutoplay);
            
            startAutoplay();
        });
    }

    // FAQ Widget - Accordion functionality (using native details/summary)
    function initFAQWidget() {
        // Native details/summary elements don't need JavaScript
    }

    // Counter Widget - Count animation
    function initCounterWidget() {
        const counters = document.querySelectorAll('.ahn-counter-number[data-start]');
        
        counters.forEach((counter) => {
            const start = parseFloat(counter.getAttribute('data-start'));
            const end = parseFloat(counter.getAttribute('data-end'));
            const duration = parseFloat(counter.getAttribute('data-duration'));
            const suffix = counter.getAttribute('data-suffix') || '';
            
            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        animateCounter(counter, start, end, duration, suffix);
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.5 });
            
            observer.observe(counter);
        });
    }

    function animateCounter(element, start, end, duration, suffix) {
        const startTime = performance.now();
        const range = end - start;
        
        function update(currentTime) {
            const elapsed = currentTime - startTime;
            const progress = Math.min(elapsed / duration, 1);
            
            // Easing function
            const easeOutQuart = 1 - Math.pow(1 - progress, 4);
            const current = start + (range * easeOutQuart);
            
            let formatted;
            if (end >= 1000000) {
                formatted = (current / 1000000).toFixed(1) + 'M';
            } else if (end >= 1000) {
                formatted = (current / 1000).toFixed(0) + 'K';
            } else {
                formatted = Math.floor(current).toLocaleString();
            }
            
            element.textContent = formatted + suffix;
            
            if (progress < 1) {
                requestAnimationFrame(update);
            }
        }
        
        requestAnimationFrame(update);
    }

    // Policy Content Widget - Dynamic TOC, ScrollSpy, and Progress Bar
    function initPolicyContent() {
        const policyWidgets = document.querySelectorAll('.ahn-policy-container');
        
        policyWidgets.forEach((widget) => {
            const contentBody = widget.querySelector('.ahn-policy-body');
            const tocList = widget.querySelector('.ahn-toc-list');
            const mobileToggle = widget.querySelector('.ahn-policy-toggle-btn');
            const sidebar = widget.querySelector('.ahn-policy-sidebar');
            const progressBar = widget.querySelector('.ahn-policy-progress-bar');

            if (!contentBody || !tocList) return;

            // Mobile Toggle Logic
            if (mobileToggle && sidebar) {
                mobileToggle.addEventListener('click', () => {
                    sidebar.classList.toggle('is-open');
                    mobileToggle.classList.toggle('is-active');
                });
            }

            const headings = contentBody.querySelectorAll('h2, h3');
            tocList.innerHTML = ''; 

            headings.forEach((heading, index) => {
                if (!heading.id) {
                    const id = heading.textContent
                        .toLowerCase()
                        .replace(/[^\w\s-]/g, '')
                        .replace(/\s+/g, '-')
                        .replace(/--+/g, '-')
                        .trim() + '-' + index;
                    heading.id = id;
                }

                const li = document.createElement('li');
                const a = document.createElement('a');
                a.href = '#' + heading.id;
                a.className = 'ahn-policy-toc-link level-' + heading.tagName.toLowerCase();
                a.textContent = heading.textContent;
                
                a.addEventListener('click', (e) => {
                    e.preventDefault();
                    
                    if (window.innerWidth <= 1024 && sidebar.classList.contains('is-open')) {
                        sidebar.classList.remove('is-open');
                        mobileToggle.classList.remove('is-active');
                    }

                    const target = document.getElementById(heading.id);
                    if (target) {
                        const offset = 120;
                        const bodyRect = document.body.getBoundingClientRect().top;
                        const elementRect = target.getBoundingClientRect().top;
                        const elementPosition = elementRect - bodyRect;
                        const offsetPosition = elementPosition - offset;

                        window.scrollTo({
                            top: offsetPosition,
                            behavior: 'smooth'
                        });
                        
                        history.pushState(null, null, '#' + heading.id);
                    }
                });

                li.appendChild(a);
                tocList.appendChild(li);
            });

            // ScrollSpy & Progress Bar Logic
            const tocLinks = widget.querySelectorAll('.ahn-policy-toc-link');
            const progressContainer = widget.querySelector('.ahn-policy-progress-container');
            
            const onScroll = () => {
                const scrollY = window.scrollY;
                
                // Progress Bar Visibility & Calculation
                if (progressContainer && progressBar) {
                    const rect = contentBody.getBoundingClientRect();
                    const winHeight = window.innerHeight;
                    const contentHeight = rect.height;
                    
                    // Show progress bar only when scrolling past the start of the content
                    if (rect.top < 100 && rect.bottom > 0) {
                        progressContainer.classList.add('is-visible');
                        const scrolled = Math.max(0, Math.min(100, ( (100 - rect.top) / contentHeight ) * 100));
                        progressBar.style.width = scrolled + "%";
                    } else {
                        progressContainer.classList.remove('is-visible');
                    }
                }

                // ScrollSpy
                let currentId = '';
                headings.forEach((heading) => {
                    const rect = heading.getBoundingClientRect();
                    if (rect.top <= 140) {
                        currentId = heading.id;
                    }
                });

                if (currentId) {
                    tocLinks.forEach((link) => {
                        link.classList.remove('active');
                        if (link.getAttribute('href') === '#' + currentId) {
                            link.classList.add('active');
                        }
                    });
                }
            };

            window.addEventListener('scroll', onScroll, { passive: true });
            onScroll();

            // FAQ Accordion Logic inside Policy Widget
            const faqTriggers = widget.querySelectorAll('.faq-trigger');
            faqTriggers.forEach(trigger => {
                trigger.addEventListener('click', () => {
                    const item = trigger.parentElement;
                    const isOpen = item.classList.contains('is-open');
                    
                    // Close other items in this specific widget
                    widget.querySelectorAll('.faq-item').forEach(i => i.classList.remove('is-open'));
                    
                    if (!isOpen) {
                        item.classList.add('is-open');
                    }
                });
            });
        });
    }

    // Testimonials Widget - Carousel initialization
    function initTestimonials() {
        const testimonials = document.querySelectorAll('.ahn-testimonials-wrapper .testi-carousel');
        
        testimonials.forEach((carousel) => {
            const widget = carousel.closest('.elementor-widget-ahn_custom_testimonials');
            if (!widget) return;

            const settings = JSON.parse(carousel.closest('.elementor-widget-container').parentElement.getAttribute('data-settings') || '{}');
            
            if (window.Swiper) {
                new Swiper(carousel, {
                    slidesPerView: 1,
                    spaceBetween: 24,
                    loop: settings.infinite === 'yes',
                    autoplay: settings.autoplay === 'yes' ? {
                        delay: parseInt(settings.autoplay_speed) || 5000,
                        disableOnInteraction: false,
                    } : false,
                    pagination: {
                        el: widget.querySelector('.swiper-pagination'),
                        clickable: true,
                    },
                    navigation: {
                        nextEl: widget.querySelector('.swiper-button-next'),
                        prevEl: widget.querySelector('.swiper-button-prev'),
                    },
                    breakpoints: {
                        640: { slidesPerView: 1 },
                        768: { slidesPerView: 2 },
                        1024: { slidesPerView: 3 },
                    }
                });
            }
        });
    }

    // Initialize all widgets on DOM ready
    function initAll() {
        initBlogTabs();
        initTabsWidget();
        initCarouselWidget();
        initFAQWidget();
        initCounterWidget();
        initPolicyContent();
        initTestimonials();
    }

    // Initialize on DOM ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initAll);
    } else {
        initAll();
    }

    // Re-initialize when Elementor updates (for editor preview)
    if (window.elementorFrontend) {
        window.elementorFrontend.hooks.addAction('frontend/element_ready/ahn_custom_blog.default', initBlogTabs);
        window.elementorFrontend.hooks.addAction('frontend/element_ready/ahn_tabs.default', initTabsWidget);
        window.elementorFrontend.hooks.addAction('frontend/element_ready/ahn_carousel.default', initCarouselWidget);
        window.elementorFrontend.hooks.addAction('frontend/element_ready/ahn_faq.default', initFAQWidget);
        window.elementorFrontend.hooks.addAction('frontend/element_ready/ahn_counter.default', initCounterWidget);
        window.elementorFrontend.hooks.addAction('frontend/element_ready/ahn_policy_content.default', initPolicyContent);
        window.elementorFrontend.hooks.addAction('frontend/element_ready/ahn_custom_testimonials.default', initTestimonials);
    }
})();
