// Tuk Tuk Kalpitiya Main JavaScript

document.addEventListener('DOMContentLoaded', function () {
    // 1. Mobile Menu Toggle
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    if (mobileMenuBtn && mobileMenu) {
        mobileMenuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });

        // Close menu on link click
        mobileMenu.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                mobileMenu.classList.add('hidden');
            });
        });
    }

    // Smooth In-Page Navigation & Active Indicator
    const navItems = document.querySelectorAll('.nav-item');
    const mobileNavLinks = document.querySelectorAll('.mobile-nav-link');
    const sections = ['home', 'activities', 'about', 'gallery', 'testimonials', 'contact'].map(id => document.getElementById(id)).filter(Boolean);

    function setActiveNav(sectionId) {
        navItems.forEach(item => {
            const sec = item.getAttribute('data-section');
            const indicator = item.querySelector('.nav-indicator');
            if (sec === sectionId) {
                item.classList.add('text-white', 'font-bold');
                item.classList.remove('text-slate-300');
                if (indicator) {
                    indicator.classList.remove('opacity-0', 'scale-x-0');
                    indicator.classList.add('opacity-100', 'scale-x-100');
                }
            } else {
                item.classList.remove('text-white', 'font-bold');
                item.classList.add('text-slate-300');
                if (indicator) {
                    indicator.classList.remove('opacity-100', 'scale-x-100');
                    indicator.classList.add('opacity-0', 'scale-x-0');
                }
            }
        });

        mobileNavLinks.forEach(link => {
            const sec = link.getAttribute('data-section');
            if (sec === sectionId) {
                link.classList.add('bg-white/15', 'text-white', 'font-bold');
            } else {
                link.classList.remove('bg-white/15', 'text-white', 'font-bold');
            }
        });
    }

    // Smooth scroll on anchor click
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const targetId = this.getAttribute('href');
            if (targetId === '#' || !targetId) return;
            const targetEl = document.querySelector(targetId);
            if (targetEl) {
                e.preventDefault();
                const headerOffset = 75;
                const elementPosition = targetEl.getBoundingClientRect().top;
                const offsetPosition = elementPosition + window.pageYOffset - headerOffset;

                window.scrollTo({
                    top: offsetPosition,
                    behavior: 'smooth'
                });

                setActiveNav(targetId.replace('#', ''));
                if (history.pushState) {
                    history.pushState(null, null, targetId);
                }
            }
        });
    });

    // Scrollspy on window scroll
    window.addEventListener('scroll', () => {
        const scrollPos = window.scrollY + 120;
        let currentSection = 'home';

        for (let i = sections.length - 1; i >= 0; i--) {
            const section = sections[i];
            if (section && section.offsetTop <= scrollPos) {
                currentSection = section.id;
                break;
            }
        }
        setActiveNav(currentSection);
    });

    // 2. Sticky Navbar Glass Effect
    const navbar = document.getElementById('main-navbar');
    window.addEventListener('scroll', () => {
        if (window.scrollY > 40) {
            navbar.classList.add('bg-slate-900/95', 'shadow-lg');
            navbar.classList.remove('bg-transparent');
        } else {
            navbar.classList.remove('bg-slate-900/95', 'shadow-lg');
            navbar.classList.add('bg-transparent');
        }
    });

    // =========================================================================
    // 📸 HERO BANNER SWAPPING SLIDER (AUTOPLAY + SWIPE + CONTROLS)
    // =========================================================================
    const heroSlides = document.querySelectorAll('.hero-slide');
    const heroDots = document.querySelectorAll('.hero-dot');
    const heroPrevBtn = document.getElementById('hero-prev-btn');
    const heroNextBtn = document.getElementById('hero-next-btn');
    const heroTitleScript = document.getElementById('hero-title-script');
    const heroTitleSub = document.getElementById('hero-title-sub');
    const heroTitleHighlight = document.getElementById('hero-title-highlight');
    const heroTagline = document.getElementById('hero-tagline');
    const heroTextContent = document.getElementById('hero-text-content');
    const heroBadgeImg = document.getElementById('hero-badge-img');
    const heroBtnText = document.getElementById('hero-btn-text');
    const heroSection = document.getElementById('home');

    let currentHeroIndex = 0;
    const totalHeroSlides = heroSlides.length;
    let heroAutoPlayTimer = null;

    function showHeroSlide(index) {
        if (index < 0) index = totalHeroSlides - 1;
        if (index >= totalHeroSlides) index = 0;
        currentHeroIndex = index;

        // Transition background slides
        heroSlides.forEach((slide, i) => {
            if (i === currentHeroIndex) {
                slide.classList.remove('opacity-0', 'z-0');
                slide.classList.add('opacity-100', 'z-10');
            } else {
                slide.classList.remove('opacity-100', 'z-10');
                slide.classList.add('opacity-0', 'z-0');
            }
        });

        // Update dot indicators
        heroDots.forEach((dot, i) => {
            const indicator = dot.querySelector('.dot-indicator');
            if (indicator) {
                if (i === currentHeroIndex) {
                    indicator.classList.remove('bg-white/50');
                    indicator.classList.add('bg-red-500', 'scale-125', 'shadow-lg');
                } else {
                    indicator.classList.remove('bg-red-500', 'scale-125', 'shadow-lg');
                    indicator.classList.add('bg-white/50');
                }
            }
        });

        // Update dynamic texts with smooth crossfade and zero layout shift
        if (typeof heroSlidesData !== 'undefined' && heroSlidesData[currentHeroIndex]) {
            const data = heroSlidesData[currentHeroIndex];

            if (heroTextContent) heroTextContent.classList.add('opacity-0');
            if (heroTagline) heroTagline.classList.add('opacity-0');

            setTimeout(() => {
                if (heroTitleScript) heroTitleScript.textContent = data.title_script;
                if (heroTitleSub) heroTitleSub.textContent = data.title_sub;
                if (heroTitleHighlight) heroTitleHighlight.textContent = data.title_highlight;
                if (heroBtnText && data.button_text) heroBtnText.textContent = data.button_text;

                if (heroTagline && Array.isArray(data.tagline)) {
                    heroTagline.innerHTML = data.tagline.map((tag, tIndex) => `
                        <span class="bg-black/30 backdrop-blur-sm px-2.5 py-1 rounded-full border border-white/10 sm:border-transparent sm:bg-transparent sm:p-0">
                            ${tag}
                        </span>
                        ${tIndex < data.tagline.length - 1 ? '<span class="hidden sm:inline text-red-500 font-bold">•</span>' : ''}
                    `).join('');
                }

                if (heroTextContent) heroTextContent.classList.remove('opacity-0');
                if (heroTagline) heroTagline.classList.remove('opacity-0');
            }, 180);
        }
    }

    function nextHeroSlide() {
        showHeroSlide(currentHeroIndex + 1);
    }

    function prevHeroSlide() {
        showHeroSlide(currentHeroIndex - 1);
    }

    function startHeroAutoPlay() {
        stopHeroAutoPlay();
        heroAutoPlayTimer = setInterval(nextHeroSlide, 5000); // Swaps every 5 seconds
    }

    function stopHeroAutoPlay() {
        if (heroAutoPlayTimer) {
            clearInterval(heroAutoPlayTimer);
            heroAutoPlayTimer = null;
        }
    }

    if (heroPrevBtn) {
        heroPrevBtn.addEventListener('click', (e) => {
            e.preventDefault();
            prevHeroSlide();
            startHeroAutoPlay();
        });
    }

    if (heroNextBtn) {
        heroNextBtn.addEventListener('click', (e) => {
            e.preventDefault();
            nextHeroSlide();
            startHeroAutoPlay();
        });
    }

    heroDots.forEach((dot, i) => {
        dot.addEventListener('click', (e) => {
            e.preventDefault();
            showHeroSlide(i);
            startHeroAutoPlay();
        });
    });

    // Touch Swipe Support for Mobile Screens
    if (heroSection) {
        let touchStartX = 0;
        let touchEndX = 0;

        heroSection.addEventListener('touchstart', (e) => {
            touchStartX = e.changedTouches[0].screenX;
        }, { passive: true });

        heroSection.addEventListener('touchend', (e) => {
            touchEndX = e.changedTouches[0].screenX;
            handleHeroSwipe();
        }, { passive: true });

        function handleHeroSwipe() {
            const swipeThreshold = 50;
            if (touchEndX < touchStartX - swipeThreshold) {
                // Swiped Left -> Next
                nextHeroSlide();
                startHeroAutoPlay();
            } else if (touchEndX > touchStartX + swipeThreshold) {
                // Swiped Right -> Prev
                prevHeroSlide();
                startHeroAutoPlay();
            }
        }

        // Pause autoplay on mouse hover (desktop)
        heroSection.addEventListener('mouseenter', stopHeroAutoPlay);
        heroSection.addEventListener('mouseleave', startHeroAutoPlay);
    }

    // Start auto-swapping
    startHeroAutoPlay();

    // 3. Booking Modal Control
    const bookingModal = document.getElementById('booking-modal');
    const openBookingBtns = document.querySelectorAll('.open-booking-modal');
    const closeBookingBtns = document.querySelectorAll('.close-booking-modal');
    const activitySelect = document.getElementById('activity-select');

    // =========================================================================
    // 🎠 TOP EXPERIENCES HORIZONTAL SLIDING CAROUSEL
    // =========================================================================
    const activitiesSlider = document.getElementById('activities-slider');
    const actPrevBtn = document.getElementById('activities-prev-btn');
    const actNextBtn = document.getElementById('activities-next-btn');

    if (activitiesSlider && actPrevBtn && actNextBtn) {
        const getCardWidth = () => {
            const firstCard = activitiesSlider.querySelector('.activity-card-trigger');
            return firstCard ? (firstCard.offsetWidth + 24) : 340;
        };

        actPrevBtn.addEventListener('click', () => {
            activitiesSlider.scrollBy({ left: -getCardWidth(), behavior: 'smooth' });
        });

        actNextBtn.addEventListener('click', () => {
            activitiesSlider.scrollBy({ left: getCardWidth(), behavior: 'smooth' });
        });
    }

    // =========================================================================
    // 💬 SWAPPING TESTIMONIALS CAROUSEL (AUTOPLAY + NAVIGATION + DOTS + SWIPE)
    // =========================================================================
    const testimonialsSlider = document.getElementById('testimonials-slider');
    const testPrevBtn = document.getElementById('testimonials-prev-btn');
    const testNextBtn = document.getElementById('testimonials-next-btn');
    const testDots = document.querySelectorAll('.testimonial-dot');
    const testSlides = document.querySelectorAll('.testimonial-slide');

    if (testimonialsSlider && testSlides.length > 0) {
        let currentTestimonialIndex = 0;
        let testAutoPlayTimer = null;
        const totalTestimonials = testSlides.length;

        const getTestCardWidth = () => {
            const firstCard = testimonialsSlider.querySelector('.testimonial-slide');
            if (!firstCard) return 360;
            return firstCard.offsetWidth + 24; // width + gap
        };

        const updateTestimonialDots = (index) => {
            testDots.forEach((dot, i) => {
                const pill = dot.querySelector('.testimonial-dot-pill');
                if (pill) {
                    if (i === index) {
                        pill.classList.remove('bg-slate-300', 'w-2.5');
                        pill.classList.add('bg-red-600', 'w-7');
                    } else {
                        pill.classList.remove('bg-red-600', 'w-7');
                        pill.classList.add('bg-slate-300', 'w-2.5');
                    }
                }
            });
        };

        const scrollToIndex = (index, behavior = 'smooth') => {
            if (index < 0) index = 0;
            if (index >= totalTestimonials) index = totalTestimonials - 1;
            currentTestimonialIndex = index;
            const targetSlide = testSlides[index];
            if (targetSlide) {
                const leftPos = targetSlide.offsetLeft - testimonialsSlider.offsetLeft;
                testimonialsSlider.scrollTo({
                    left: leftPos,
                    behavior: behavior
                });
            }
            updateTestimonialDots(currentTestimonialIndex);
        };

        const nextTestimonial = () => {
            const maxScrollLeft = testimonialsSlider.scrollWidth - testimonialsSlider.clientWidth;
            if (testimonialsSlider.scrollLeft >= maxScrollLeft - 15 || currentTestimonialIndex >= totalTestimonials - 1) {
                scrollToIndex(0);
            } else {
                scrollToIndex(currentTestimonialIndex + 1);
            }
        };

        const prevTestimonial = () => {
            if (testimonialsSlider.scrollLeft <= 15 || currentTestimonialIndex <= 0) {
                scrollToIndex(totalTestimonials - 1);
            } else {
                scrollToIndex(currentTestimonialIndex - 1);
            }
        };

        const startTestAutoPlay = () => {
            stopTestAutoPlay();
            testAutoPlayTimer = setInterval(nextTestimonial, 4500); // Auto-swaps every 4.5 seconds
        };

        const stopTestAutoPlay = () => {
            if (testAutoPlayTimer) {
                clearInterval(testAutoPlayTimer);
                testAutoPlayTimer = null;
            }
        };

        if (testNextBtn) {
            testNextBtn.addEventListener('click', () => {
                nextTestimonial();
                startTestAutoPlay();
            });
        }

        if (testPrevBtn) {
            testPrevBtn.addEventListener('click', () => {
                prevTestimonial();
                startTestAutoPlay();
            });
        }

        testDots.forEach((dot) => {
            dot.addEventListener('click', () => {
                const targetIdx = parseInt(dot.getAttribute('data-dot-index'), 10) || 0;
                scrollToIndex(targetIdx);
                startTestAutoPlay();
            });
        });

        // Sync active dot on manual user scroll / swipe
        let testScrollTimeout;
        testimonialsSlider.addEventListener('scroll', () => {
            clearTimeout(testScrollTimeout);
            testScrollTimeout = setTimeout(() => {
                const scrollLeft = testimonialsSlider.scrollLeft;
                const cardWidth = getTestCardWidth();
                const newIndex = Math.min(Math.round(scrollLeft / cardWidth), totalTestimonials - 1);
                if (newIndex !== currentTestimonialIndex && newIndex >= 0) {
                    currentTestimonialIndex = newIndex;
                    updateTestimonialDots(currentTestimonialIndex);
                }
            }, 60);
        }, { passive: true });

        // Pause autoplay on mouse hover (desktop)
        testimonialsSlider.addEventListener('mouseenter', stopTestAutoPlay);
        testimonialsSlider.addEventListener('mouseleave', startTestAutoPlay);

        // Pause autoplay on touch (mobile)
        testimonialsSlider.addEventListener('touchstart', stopTestAutoPlay, { passive: true });
        testimonialsSlider.addEventListener('touchend', () => {
            setTimeout(startTestAutoPlay, 2000);
        }, { passive: true });

        // Start swapping autoplay immediately
        startTestAutoPlay();
    }

    // =========================================================================
    // 🧭 ACTIVITY DETAIL OVERLAY MODAL (CLICK CARD -> DESCRIPTION + WHATSAPP)
    // =========================================================================
    const activityModal = document.getElementById('activity-detail-modal');
    const closeActivityModalBtn = document.getElementById('close-activity-modal');
    const modalActImg = document.getElementById('modal-act-img');
    const modalActGalleryWrap = document.getElementById('modal-act-gallery-wrap');
    const modalActCounter = document.getElementById('modal-act-counter');
    const modalActPrev = document.getElementById('modal-act-prev');
    const modalActNext = document.getElementById('modal-act-next');
    const modalActThumbs = document.getElementById('modal-act-thumbs');
    const modalActTag = document.getElementById('modal-act-tag');
    const modalActTitle = document.getElementById('modal-act-title');
    const modalActPrice = document.getElementById('modal-act-price');
    const modalActDuration = document.getElementById('modal-act-duration');
    const modalActDesc = document.getElementById('modal-act-desc');
    const modalActHighlights = document.getElementById('modal-act-highlights');
    const modalActWhatsAppBtn = document.getElementById('modal-act-whatsapp-btn');
    const modalActFormBtn = document.getElementById('modal-act-form-btn');

    let currentSelectedActivity = null;
    let currentModalImages = [];
    let currentModalImgIndex = 0;

    function getActivityImageList(act) {
        if (Array.isArray(act.images) && act.images.length) {
            return act.images.filter(Boolean);
        }
        const single = act.local_image || act.image;
        return single ? [single] : [];
    }

    function setModalGalleryImage(index) {
        if (!currentModalImages.length) return;
        const total = currentModalImages.length;
        currentModalImgIndex = ((index % total) + total) % total;

        if (modalActImg) {
            modalActImg.src = currentModalImages[currentModalImgIndex];
        }
        if (modalActCounter && total > 1) {
            modalActCounter.textContent = `${currentModalImgIndex + 1} / ${total}`;
        }
        if (modalActThumbs) {
            modalActThumbs.querySelectorAll('.modal-thumb-btn').forEach((btn, idx) => {
                if (idx === currentModalImgIndex) {
                    btn.classList.add('ring-2', 'ring-red-600', 'opacity-100');
                    btn.classList.remove('opacity-60');
                } else {
                    btn.classList.remove('ring-2', 'ring-red-600', 'opacity-100');
                    btn.classList.add('opacity-60');
                }
            });
        }
    }

    function openActivityModal(actId) {
        if (typeof activitiesData === 'undefined' || !activitiesData.length) return;
        const act = activitiesData.find(a => String(a.id) === String(actId)) || activitiesData[0];
        if (!act) return;

        currentSelectedActivity = act;
        currentModalImages = getActivityImageList(act);
        const hasMultiple = currentModalImages.length > 1;

        if (modalActCounter) modalActCounter.classList.toggle('hidden', !hasMultiple);
        if (modalActPrev) modalActPrev.classList.toggle('hidden', !hasMultiple);
        if (modalActNext) modalActNext.classList.toggle('hidden', !hasMultiple);

        if (modalActThumbs) {
            if (hasMultiple) {
                modalActThumbs.innerHTML = currentModalImages.map((src, idx) => `
                    <button type="button" data-img-index="${idx}"
                            class="modal-thumb-btn flex-shrink-0 w-16 h-12 rounded-xl overflow-hidden border border-slate-200 transition-all duration-200 hover:opacity-100 ${idx === 0 ? 'ring-2 ring-red-600 opacity-100' : 'opacity-60'}">
                        <img src="${src}" alt="${act.title || 'Tour'}" class="w-full h-full object-cover">
                    </button>
                `).join('');
                modalActThumbs.classList.remove('hidden');
            } else {
                modalActThumbs.innerHTML = '';
                modalActThumbs.classList.add('hidden');
            }
        }

        setModalGalleryImage(0);

        if (modalActTag) modalActTag.textContent = act.tag || 'Tour';
        if (modalActTitle) modalActTitle.textContent = act.title;
        if (modalActPrice) modalActPrice.textContent = act.price || '';
        if (modalActDuration) modalActDuration.textContent = act.duration ? ('⏱ ' + act.duration) : '';
        if (modalActDesc) modalActDesc.textContent = act.full_desc || act.short_desc || '';

        // Highlights list
        if (modalActHighlights) {
            const hList = Array.isArray(act.highlights) && act.highlights.length ? act.highlights : ['Local English Guide', 'Flexible Pickup'];
            modalActHighlights.innerHTML = hList.map(h => `
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-circle-check text-emerald-500 text-xs"></i>
                    <span>${h}</span>
                </div>
            `).join('');
        }

        // WhatsApp direct link
        if (modalActWhatsAppBtn) {
            const waPhone = typeof siteWhatsApp !== 'undefined' ? siteWhatsApp : '94751592032';
            const msg = act.whatsapp_msg || `Hello Tuk Tuk Kalpitiya! 🛺 I would like to book the ${act.title}. Please share details and availability.`;
            modalActWhatsAppBtn.href = `https://wa.me/${waPhone}?text=${encodeURIComponent(msg)}`;
        }

        if (activityModal) {
            activityModal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }
    }

    if (modalActPrev) {
        modalActPrev.addEventListener('click', (e) => {
            e.stopPropagation();
            setModalGalleryImage(currentModalImgIndex - 1);
        });
    }

    if (modalActNext) {
        modalActNext.addEventListener('click', (e) => {
            e.stopPropagation();
            setModalGalleryImage(currentModalImgIndex + 1);
        });
    }

    if (modalActThumbs) {
        modalActThumbs.addEventListener('click', (e) => {
            const btn = e.target.closest('.modal-thumb-btn');
            if (!btn) return;
            const idx = parseInt(btn.getAttribute('data-img-index'), 10);
            if (!isNaN(idx)) {
                setModalGalleryImage(idx);
            }
        });
    }

    if (modalActGalleryWrap) {
        let actTouchStartX = 0;
        modalActGalleryWrap.addEventListener('touchstart', (e) => {
            actTouchStartX = e.changedTouches[0].screenX;
        }, { passive: true });
        modalActGalleryWrap.addEventListener('touchend', (e) => {
            if (currentModalImages.length <= 1) return;
            const diff = e.changedTouches[0].screenX - actTouchStartX;
            if (Math.abs(diff) > 40) {
                if (diff < 0) setModalGalleryImage(currentModalImgIndex + 1);
                else setModalGalleryImage(currentModalImgIndex - 1);
            }
        }, { passive: true });
    }

    // Attach click events on activity cards
    document.querySelectorAll('.activity-card-trigger').forEach(card => {
        card.addEventListener('click', function (e) {
            const actId = this.getAttribute('data-id');
            if (actId) {
                openActivityModal(actId);
            }
        });
    });

    if (closeActivityModalBtn && activityModal) {
        closeActivityModalBtn.addEventListener('click', () => {
            activityModal.classList.add('hidden');
            document.body.style.overflow = 'auto';
        });

        activityModal.addEventListener('click', (e) => {
            if (e.target === activityModal) {
                activityModal.classList.add('hidden');
                document.body.style.overflow = 'auto';
            }
        });
    }

    // Connect detail modal's "Fill Booking Form" button to the booking inquiry modal
    if (modalActFormBtn && bookingModal) {
        modalActFormBtn.addEventListener('click', () => {
            if (activityModal) activityModal.classList.add('hidden');
            if (currentSelectedActivity && activitySelect) {
                for (let i = 0; i < activitySelect.options.length; i++) {
                    if (activitySelect.options[i].text.includes(currentSelectedActivity.title) || activitySelect.options[i].value === currentSelectedActivity.title) {
                        activitySelect.selectedIndex = i;
                        break;
                    }
                }
            }
            bookingModal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        });
    }

    openBookingBtns.forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            const activityName = btn.getAttribute('data-activity') || '';
            if (activitySelect && activityName) {
                for (let i = 0; i < activitySelect.options.length; i++) {
                    if (activitySelect.options[i].text.includes(activityName) || activitySelect.options[i].value === activityName) {
                        activitySelect.selectedIndex = i;
                        break;
                    }
                }
            }
            if (bookingModal) {
                bookingModal.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            }
        });
    });

    closeBookingBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            if (bookingModal) {
                bookingModal.classList.add('hidden');
                document.body.style.overflow = 'auto';
            }
        });
    });

    // Close on background click
    if (bookingModal) {
        bookingModal.addEventListener('click', (e) => {
            if (e.target === bookingModal) {
                bookingModal.classList.add('hidden');
                document.body.style.overflow = 'auto';
            }
        });
    }

    // 5. Booking Form Submission via AJAX
    const bookingForm = document.getElementById('booking-form');
    const formResponse = document.getElementById('form-response');

    if (bookingForm) {
        bookingForm.addEventListener('submit', function (e) {
            e.preventDefault();
            const submitBtn = bookingForm.querySelector('button[type="submit"]');
            const originalBtnText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-2"></i> Sending...';
            submitBtn.disabled = true;

            const formData = new FormData(bookingForm);

            fetch('process-booking.php', {
                method: 'POST',
                body: formData
            })
                .then(res => res.json())
                .then(data => {
                    submitBtn.innerHTML = originalBtnText;
                    submitBtn.disabled = false;

                    if (data.status === 'success') {
                        formResponse.innerHTML = `
                        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl text-sm flex items-start gap-3">
                            <i class="fa-solid fa-circle-check text-emerald-600 text-lg mt-0.5"></i>
                            <div>
                                <p class="font-bold text-base">Booking Received!</p>
                                <p>${data.message}</p>
                                <a href="${data.whatsapp_url}" target="_blank" class="inline-flex items-center gap-2 mt-2 px-3 py-1.5 bg-emerald-600 text-white rounded-lg text-xs font-semibold hover:bg-emerald-700 transition">
                                    <i class="fa-brands fa-whatsapp"></i> Chat on WhatsApp Now
                                </a>
                            </div>
                        </div>
                    `;
                        bookingForm.reset();
                        // Auto redirect or prompt WhatsApp after 2 seconds
                        setTimeout(() => {
                            window.open(data.whatsapp_url, '_blank');
                        }, 1500);
                    } else {
                        formResponse.innerHTML = `
                        <div class="p-3 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm">
                            <i class="fa-solid fa-circle-exclamation mr-1"></i> ${data.message}
                        </div>
                    `;
                    }
                })
                .catch(err => {
                    submitBtn.innerHTML = originalBtnText;
                    submitBtn.disabled = false;
                    formResponse.innerHTML = `
                    <div class="p-3 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm">
                        <i class="fa-solid fa-triangle-exclamation mr-1"></i> Something went wrong. Please call/WhatsApp us directly at 075 159 2032.
                    </div>
                `;
                });
        });
    }

    // 6. Gallery Lightbox (fully rebuilt with zoom, nav, keyboard)
    const galleryItems = document.querySelectorAll('.gallery-item');
    const lightboxModal = document.getElementById('lightbox-modal');
    const lightboxImg = document.getElementById('lightbox-img');
    const lightboxTitle = document.getElementById('lightbox-title');
    const lightboxCounter = document.getElementById('lightbox-counter');
    const lightboxPrev = document.getElementById('lightbox-prev');
    const lightboxNext = document.getElementById('lightbox-next');
    const lightboxZoomWrap = document.getElementById('lightbox-zoom-wrap');

    let currentLightboxIndex = 0;
    let isZoomed = false;
    const galleryData = [];

    // Collect gallery data
    galleryItems.forEach((item, i) => {
        galleryData.push({
            src: item.getAttribute('data-full') || item.querySelector('img')?.src || '',
            title: item.getAttribute('data-title') || ''
        });
    });

    function openLightbox(index) {
        if (!lightboxModal || !galleryData.length) return;
        currentLightboxIndex = index;
        updateLightboxContent();
        lightboxModal.classList.remove('hidden');
        // Trigger fade-in
        requestAnimationFrame(() => {
            lightboxModal.style.opacity = '1';
        });
        document.body.style.overflow = 'hidden';
        resetZoom();
    }

    function closeLightbox() {
        if (!lightboxModal) return;
        lightboxModal.style.opacity = '0';
        setTimeout(() => {
            lightboxModal.classList.add('hidden');
        }, 300);
        document.body.style.overflow = 'auto';
        resetZoom();
    }

    function updateLightboxContent() {
        if (!galleryData[currentLightboxIndex]) return;
        const data = galleryData[currentLightboxIndex];
        if (lightboxImg) lightboxImg.src = data.src;
        if (lightboxTitle) lightboxTitle.textContent = data.title;
        if (lightboxCounter) lightboxCounter.textContent = `${currentLightboxIndex + 1} / ${galleryData.length}`;
    }

    function lightboxNavPrev() {
        currentLightboxIndex = (currentLightboxIndex - 1 + galleryData.length) % galleryData.length;
        updateLightboxContent();
        resetZoom();
    }

    function lightboxNavNext() {
        currentLightboxIndex = (currentLightboxIndex + 1) % galleryData.length;
        updateLightboxContent();
        resetZoom();
    }

    function toggleZoom(e) {
        if (!lightboxZoomWrap || !lightboxImg) return;
        if (isZoomed) {
            resetZoom();
        } else {
            lightboxZoomWrap.classList.add('zoomed');
            lightboxImg.style.transform = 'scale(2)';
            isZoomed = true;
        }
    }

    function resetZoom() {
        if (!lightboxZoomWrap || !lightboxImg) return;
        lightboxZoomWrap.classList.remove('zoomed');
        lightboxImg.style.transform = 'scale(1)';
        isZoomed = false;
    }

    // Click gallery items to open lightbox
    galleryItems.forEach((item, i) => {
        item.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            openLightbox(i);
        });
    });

    // Also support old .gallery-thumb clicks (backward compat)
    if (!galleryItems.length) {
        const galleryImages = document.querySelectorAll('.gallery-thumb');
        galleryImages.forEach((img, i) => {
            galleryData.push({
                src: img.getAttribute('data-full') || img.src,
                title: img.getAttribute('data-title') || ''
            });
            img.addEventListener('click', () => openLightbox(i));
        });
    }

    // Lightbox close buttons
    if (lightboxModal) {
        document.querySelectorAll('.close-lightbox').forEach(btn => {
            btn.addEventListener('click', closeLightbox);
        });

        lightboxModal.addEventListener('click', (e) => {
            if (e.target === lightboxModal) closeLightbox();
        });
    }

    // Lightbox navigation
    if (lightboxPrev) lightboxPrev.addEventListener('click', (e) => { e.stopPropagation(); lightboxNavPrev(); });
    if (lightboxNext) lightboxNext.addEventListener('click', (e) => { e.stopPropagation(); lightboxNavNext(); });

    // Lightbox zoom on image click
    if (lightboxZoomWrap) {
        lightboxZoomWrap.addEventListener('click', (e) => {
            e.stopPropagation();
            toggleZoom(e);
        });
    }

    // Keyboard navigation for lightbox & activity detail modal
    document.addEventListener('keydown', (e) => {
        if (lightboxModal && !lightboxModal.classList.contains('hidden')) {
            if (e.key === 'Escape') closeLightbox();
            if (e.key === 'ArrowLeft') lightboxNavPrev();
            if (e.key === 'ArrowRight') lightboxNavNext();
        } else if (activityModal && !activityModal.classList.contains('hidden')) {
            if (e.key === 'Escape') {
                activityModal.classList.add('hidden');
                document.body.style.overflow = 'auto';
            } else if (currentModalImages.length > 1) {
                if (e.key === 'ArrowLeft') setModalGalleryImage(currentModalImgIndex - 1);
                if (e.key === 'ArrowRight') setModalGalleryImage(currentModalImgIndex + 1);
            }
        }
    });

    // Touch swipe on lightbox
    if (lightboxModal) {
        let lbTouchStartX = 0;
        lightboxModal.addEventListener('touchstart', (e) => {
            lbTouchStartX = e.changedTouches[0].screenX;
        }, { passive: true });
        lightboxModal.addEventListener('touchend', (e) => {
            const diff = e.changedTouches[0].screenX - lbTouchStartX;
            if (Math.abs(diff) > 50) {
                if (diff < 0) lightboxNavNext();
                else lightboxNavPrev();
            }
        }, { passive: true });
    }

    // =========================================================================
    // 🎬 SCROLL REVEAL ANIMATIONS (IntersectionObserver)
    // =========================================================================
    const scrollRevealElements = document.querySelectorAll('.scroll-reveal, .scroll-reveal-left, .scroll-reveal-right, .scroll-reveal-scale');

    if (scrollRevealElements.length && 'IntersectionObserver' in window) {
        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('revealed');

                    // Stagger children if any
                    const children = entry.target.querySelectorAll('.scroll-reveal-child');
                    children.forEach((child, i) => {
                        setTimeout(() => {
                            child.classList.add('revealed');
                        }, 100 + i * 80);
                    });

                    revealObserver.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.08,
            rootMargin: '0px 0px -40px 0px'
        });

        scrollRevealElements.forEach(el => revealObserver.observe(el));
    } else {
        // Fallback: show everything if IntersectionObserver not supported
        scrollRevealElements.forEach(el => el.classList.add('revealed'));
    }
});
