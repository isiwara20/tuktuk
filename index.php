<?php
// index.php - Tuk Tuk Kalpitiya Tours & Activities
require_once __DIR__ . '/includes/header.php';
?>

<!-- 1. HERO SECTION (SWAPPING BANNER CAROUSEL) -->
<section id="home" class="relative min-h-[85vh] sm:min-h-[92vh] flex items-center justify-center pt-24 sm:pt-28 md:pt-32 pb-16 sm:pb-20 overflow-hidden bg-slate-950">
    
    <!-- Hero Slider Container -->
    <div id="hero-slider" class="absolute inset-0 z-0">
        <?php foreach ($hero_slides as $index => $slide): ?>
            <div class="hero-slide absolute inset-0 transition-opacity duration-1000 ease-in-out <?= $index === 0 ? 'opacity-100 z-10' : 'opacity-0 z-0' ?>" 
                 data-slide="<?= $index ?>">
                <img src="<?= $slide['image'] ?>" alt="<?= htmlspecialchars($slide['title_script']) ?>" 
                     class="w-full h-full object-cover object-center filter brightness-[0.88] scale-100 transition-transform duration-7000 ease-out"
                     onerror="this.onerror=null; this.src='<?= $slide['fallback_image'] ?>';">
                <div class="absolute inset-0 hero-gradient"></div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Navigation Arrows for Swapping Slides -->
    <button id="hero-prev-btn" class="absolute left-2 sm:left-4 md:left-8 top-1/2 -translate-y-1/2 z-30 w-10 h-10 sm:w-12 sm:h-12 rounded-full glass-effect text-white hover:bg-white/30 flex items-center justify-center transition-all duration-300 hover:scale-110 active:scale-95" aria-label="Previous Slide">
        <i class="fa-solid fa-chevron-left text-sm sm:text-base"></i>
    </button>
    <button id="hero-next-btn" class="absolute right-2 sm:right-4 md:right-8 top-1/2 -translate-y-1/2 z-30 w-10 h-10 sm:w-12 sm:h-12 rounded-full glass-effect text-white hover:bg-white/30 flex items-center justify-center transition-all duration-300 hover:scale-110 active:scale-95" aria-label="Next Slide">
        <i class="fa-solid fa-chevron-right text-sm sm:text-base"></i>
    </button>

    <!-- Hero Content (Position-locked, Zero layout shift) -->
    <div class="relative z-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full text-center md:text-left">
        <div class="max-w-3xl w-full">
            
            <!-- Animated Content Container with Locked Min-Height -->
            <div id="hero-text-content" class="min-h-[140px] sm:min-h-[160px] md:min-h-[185px] flex flex-col justify-start transition-opacity duration-300">
                <h1 id="hero-title-script" class="text-3xl sm:text-5xl md:text-6xl lg:text-7xl font-serif-italic text-white tracking-tight drop-shadow-md">
                    <?= $hero_slides[0]['title_script'] ?>
                </h1>
                <div class="text-2xl sm:text-4xl md:text-5xl lg:text-6xl font-extrabold text-white font-heading leading-tight mt-1">
                    <span id="hero-title-sub"><?= $hero_slides[0]['title_sub'] ?></span>
                    <span id="hero-title-highlight" class="font-script text-brand-gold text-3xl sm:text-5xl md:text-6xl lg:text-7xl font-bold tracking-normal inline-block hover:scale-105 transition-transform drop-shadow ml-1">
                        <?= $hero_slides[0]['title_highlight'] ?>
                    </span>
                </div>
            </div>

            <!-- Categories Bar with Locked Min-Height -->
            <div id="hero-tagline" class="min-h-[44px] sm:min-h-[38px] text-xs sm:text-sm md:text-base font-semibold text-slate-200 tracking-wide flex flex-wrap items-center justify-center md:justify-start gap-2 sm:gap-3 drop-shadow my-4 transition-opacity duration-300">
                <?php foreach ($hero_slides[0]['tagline'] as $tIndex => $tag): ?>
                    <span class="bg-black/30 backdrop-blur-sm px-2.5 py-1 rounded-full border border-white/10 sm:border-transparent sm:bg-transparent sm:p-0">
                        <?= $tag ?>
                    </span>
                    <?php if ($tIndex < count($hero_slides[0]['tagline']) - 1): ?>
                        <span class="hidden sm:inline text-red-500 font-bold">•</span>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>

            <!-- Call to Action Buttons (Fixed Position) -->
            <div class="pt-2 flex items-center justify-center md:justify-start">
                <a href="#activities" 
                   class="min-w-[210px] inline-flex items-center justify-center gap-3 px-8 py-3.5 rounded-full bg-red-600 hover:bg-red-700 text-white font-bold text-sm sm:text-base shadow-xl shadow-red-600/40 transition-all duration-300 hover:scale-105 active:scale-95 group">
                    <span id="hero-btn-text">Book an Activity</span>
                    <i class="fa-solid fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                </a>
            </div>

            <!-- Carousel Slide Indicator Dots (Fixed Position) -->
            <div class="pt-6 flex items-center justify-center md:justify-start gap-3">
                <?php foreach ($hero_slides as $i => $s): ?>
                    <button class="hero-dot group p-1 focus:outline-none" data-slide-to="<?= $i ?>" aria-label="Slide <?= $i + 1 ?>">
                        <span class="dot-indicator block w-3 h-3 rounded-full transition-all duration-300 <?= $i === 0 ? 'bg-red-500 scale-125 shadow-lg' : 'bg-white/50 group-hover:bg-white' ?>"></span>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Bottom Curved Wave Divider -->
    <div class="absolute bottom-0 left-0 w-full overflow-hidden leading-none z-20 pointer-events-none">
        <svg viewBox="0 0 1200 120" preserveAspectRatio="none" class="relative block w-full h-10 sm:h-14 md:h-16 text-white fill-current">
            <path d="M0,0 C150,90 350,-40 500,45 C650,130 900,10 1200,30 L1200,120 L0,120 Z"></path>
        </svg>
    </div>
</section>

<!-- 2. KEY TRUST BADGES -->
<section class="relative bg-white py-4 sm:py-6 border-b border-slate-100 shadow-sm z-20 scroll-reveal">
    <div class="max-w-6xl mx-auto px-3 sm:px-6">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-4 md:gap-6">
            <?php foreach ($trust_badges as $badge): ?>
                <div class="flex items-center gap-2.5 sm:gap-3.5 p-2.5 sm:p-3.5 rounded-xl sm:rounded-2xl bg-slate-50/90 sm:bg-slate-50/50 border border-slate-100 justify-start hover:shadow-sm transition">
                    <div class="w-9 h-9 sm:w-11 sm:h-11 rounded-xl <?= $badge['bg'] ?> flex items-center justify-center flex-shrink-0 text-base sm:text-lg shadow-sm">
                        <i class="<?= $badge['icon'] ?>"></i>
                    </div>
                    <div class="min-w-0">
                        <h4 class="font-bold text-slate-800 text-xs sm:text-sm leading-tight truncate sm:whitespace-normal"><?= $badge['title'] ?></h4>
                        <p class="text-[10px] sm:text-xs text-slate-500 font-medium leading-tight truncate sm:whitespace-normal"><?= $badge['subtitle'] ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 3. TOP EXPERIENCES IN KALPITIYA (SLIDING ACTIVITIES CAROUSEL) -->
<section id="activities" class="py-12 sm:py-16 md:py-20 bg-slate-50 relative overflow-hidden scroll-reveal">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Section Header with Slider Navigation Controls -->
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6 sm:mb-8">
            <div class="space-y-1.5 text-center sm:text-left">
                <span class="inline-block text-xs font-extrabold uppercase tracking-widest text-red-600 bg-red-50 px-3 py-1 rounded-full border border-red-100">
                    OUR ACTIVITIES
                </span>
                <h2 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-slate-900 font-heading">
                    Top Experiences in Kalpitiya
                </h2>
                <p class="text-xs sm:text-sm text-slate-500 font-normal">
                    Adventure, Nature, Watersports and More - Swipe or use arrows to explore!
                </p>
            </div>

            <!-- Slider Arrow Buttons -->
            <div class="flex items-center justify-center sm:justify-end gap-2.5 flex-shrink-0">
                <button id="activities-prev-btn" class="w-10 h-10 sm:w-11 sm:h-11 rounded-full bg-white hover:bg-red-600 text-slate-700 hover:text-white border border-slate-200 shadow-sm hover:shadow transition-all flex items-center justify-center text-sm active:scale-95" aria-label="Previous Activity">
                    <i class="fa-solid fa-arrow-left"></i>
                </button>
                <button id="activities-next-btn" class="w-10 h-10 sm:w-11 sm:h-11 rounded-full bg-white hover:bg-red-600 text-slate-700 hover:text-white border border-slate-200 shadow-sm hover:shadow transition-all flex items-center justify-center text-sm active:scale-95" aria-label="Next Activity">
                    <i class="fa-solid fa-arrow-right"></i>
                </button>
            </div>
        </div>

        <!-- Sliding Activities Track -->
        <div id="activities-slider" class="flex gap-4 sm:gap-6 overflow-x-auto no-scrollbar scroll-smooth snap-x snap-mandatory py-2 px-1">
            <?php foreach ($activities as $act): 
                $actImages = get_activity_images($act);
                $img = $actImages[0] ?? '';
                $photoCount = count($actImages);
            ?>
                <div class="activity-card-trigger experience-card flex-shrink-0 w-[80vw] sm:w-[310px] lg:w-[330px] snap-start relative rounded-2xl overflow-hidden bg-slate-900 shadow-md group h-64 sm:h-72 cursor-pointer"
                     data-id="<?= htmlspecialchars($act['id'] ?? '') ?>">
                    
                    <!-- Card Background Image with HD Photo -->
                    <img src="<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($act['title']) ?>" 
                         class="card-img w-full h-full object-cover"
                         loading="lazy"
                         onerror="this.onerror=null; this.src='<?= htmlspecialchars($act['image'] ?? 'assets/images/act-city-tour-hd.jpg') ?>';">
                    
                    <!-- Dark Gradient Overlay -->
                    <div class="absolute inset-0 bg-gradient-to-t from-black/95 via-black/45 to-black/20"></div>

                    <!-- Top Left Badge -->
                    <div class="absolute top-3 left-3 sm:top-3.5 sm:left-3.5 z-10">
                        <span class="w-8 h-8 sm:w-9 sm:h-9 rounded-xl <?= $act['badge_bg'] ?? 'bg-red-600' ?> <?= $act['badge_color'] ?? 'text-white' ?> flex items-center justify-center text-xs sm:text-sm shadow-md">
                            <i class="<?= $act['icon'] ?? 'fa-solid fa-compass' ?>"></i>
                        </span>
                    </div>

                    <!-- Top Right Price Pill -->
                    <div class="absolute top-3 right-3 sm:top-3.5 sm:right-3.5 z-10">
                        <span class="px-2.5 py-1 rounded-lg bg-black/60 backdrop-blur-md text-amber-300 font-bold text-[11px] border border-white/10 shadow">
                            <?= htmlspecialchars($act['price'] ?? '') ?>
                        </span>
                    </div>

                    <!-- Bottom Content & Arrow -->
                    <div class="absolute bottom-0 left-0 w-full p-4 flex items-end justify-between gap-3 z-10">
                        <div class="flex-grow pr-2">
                            <span class="text-[10px] sm:text-[11px] font-bold tracking-wider uppercase text-amber-300"><?= htmlspecialchars($act['tag'] ?? 'Tour') ?></span>
                            <h3 class="text-white font-bold text-sm sm:text-base leading-snug drop-shadow-sm line-clamp-2 mt-0.5">
                                <?= htmlspecialchars($act['title']) ?>
                            </h3>
                            <p class="text-[11px] text-slate-300 font-medium mt-1 flex items-center gap-2.5">
                                <span><i class="fa-regular fa-clock mr-1 text-slate-400"></i><?= htmlspecialchars($act['duration'] ?? '') ?></span>
                                <?php if ($photoCount > 1): ?>
                                    <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded bg-white/15 text-white text-[10px] font-semibold">
                                        <i class="fa-regular fa-images"></i> <?= $photoCount ?>
                                    </span>
                                <?php endif; ?>
                            </p>
                        </div>
                        <button class="arrow-btn w-9 h-9 rounded-full bg-white/20 backdrop-blur-md text-white flex items-center justify-center text-sm flex-shrink-0 transition-all duration-300 shadow group-hover:bg-red-600"
                                title="View Details & Book">
                            <i class="fa-solid fa-arrow-right"></i>
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Touch Hint on Mobile / Swipe Indicator -->
        <div class="mt-4 flex items-center justify-between text-xs text-slate-400 sm:hidden px-1">
            <span class="flex items-center gap-1.5"><i class="fa-solid fa-hand-pointer text-slate-400 animate-pulse"></i> Swipe to see more tours</span>
            <span><?= count($activities) ?> Experiences</span>
        </div>

    </div>
</section>

<!-- 4. ABOUT US SECTION -->
<section id="about" class="py-12 sm:py-16 md:py-24 bg-white relative overflow-hidden scroll-reveal">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 md:gap-12 items-center">
            
            <!-- Left Side: Organic Masked Photo of Red Tuk Tuk on Beach -->
            <div class="lg:col-span-5 relative flex justify-center scroll-reveal-left">
                <div class="relative w-full max-w-sm sm:max-w-md aspect-[4/3] rounded-3xl overflow-hidden shadow-2xl border-4 border-white group">
                    <img src="assets/images/about-tuktuk-hd.jpg" alt="Tuk Tuk Kalpitiya Team" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                         loading="lazy"
                         onerror="this.onerror=null; this.src='assets/images/about-tuktuk.jpg';">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900/40 via-transparent to-transparent"></div>
                </div>
                <!-- Subtle decorative background blob -->
                <div class="absolute -bottom-6 -left-6 w-32 h-32 bg-red-100 rounded-full blur-2xl -z-10"></div>
                <div class="absolute -top-6 -right-6 w-32 h-32 bg-amber-100 rounded-full blur-2xl -z-10"></div>
            </div>

            <!-- Right Side: Content & Mission / Vision / Values -->
            <div class="lg:col-span-7 space-y-4 sm:space-y-6 scroll-reveal-right">
                <div>
                    <span class="text-xs font-extrabold uppercase tracking-widest text-red-600 block mb-1">
                        ABOUT US
                    </span>
                    <h2 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-slate-900 font-heading leading-tight">
                        Your Local Travel Partner in <span class="text-red-600">Kalpitiya</span>
                    </h2>
                </div>

                <p class="text-slate-600 text-xs sm:text-sm md:text-base leading-relaxed">
                    Tuk Tuk Kalpitiya Tours & Activities offers unique and memorable travel experiences around Kalpitiya and beyond. From wildlife safaris and ocean adventures to island camping and island tours, we provide safe, friendly and affordable services with a true local touch.
                </p>

                <!-- Learn More Button -->
                <div>
                    <button class="open-booking-modal inline-flex items-center gap-2.5 px-6 py-3 rounded-full bg-red-600 hover:bg-red-700 text-white font-bold text-xs sm:text-sm shadow-lg shadow-red-600/30 transition-all duration-300 hover:scale-105 active:scale-95">
                        <span>Learn More</span>
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                    </button>
                </div>

                <!-- 3 Pillars on Right (Mission, Vision, Values) -->
                <div class="pt-4 border-t border-slate-100 space-y-3 sm:space-y-4">
                    
                    <!-- Mission -->
                    <div class="flex items-start gap-3 sm:gap-4">
                        <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-red-50 text-red-600 flex items-center justify-center flex-shrink-0 text-sm sm:text-base shadow-sm">
                            <i class="fa-solid fa-bullseye"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-slate-900 text-xs sm:text-sm">Our Mission</h4>
                            <p class="text-[11px] sm:text-xs text-slate-500 leading-relaxed">
                                To deliver authentic and sustainable travel experiences in Kalpitiya.
                            </p>
                        </div>
                    </div>

                    <!-- Vision -->
                    <div class="flex items-start gap-3 sm:gap-4">
                        <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-red-50 text-red-600 flex items-center justify-center flex-shrink-0 text-sm sm:text-base shadow-sm">
                            <i class="fa-solid fa-eye"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-slate-900 text-xs sm:text-sm">Our Vision</h4>
                            <p class="text-[11px] sm:text-xs text-slate-500 leading-relaxed">
                                To be the most trusted and preferred tour service in Kalpitiya.
                            </p>
                        </div>
                    </div>

                    <!-- Values -->
                    <div class="flex items-start gap-3 sm:gap-4">
                        <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center flex-shrink-0 text-sm sm:text-base shadow-sm">
                            <i class="fa-solid fa-leaf"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-slate-900 text-xs sm:text-sm">Our Values</h4>
                            <p class="text-[11px] sm:text-xs text-slate-500 leading-relaxed font-medium">
                                Safety &nbsp;|&nbsp; Local Support &nbsp;|&nbsp; Sustainability &nbsp;|&nbsp; Great Service
                            </p>
                        </div>
                    </div>

                </div>

            </div>

        </div>
    </div>
</section>

<!-- 5. WHY CHOOSE US? SECTION -->
<section class="relative bg-slate-900 text-white py-14 sm:py-16 overflow-hidden scroll-reveal">
    <!-- Background overlay with tropical coastal Tuk Tuk journey -->
    <div class="absolute inset-0 z-0 opacity-45">
        <img src="assets/images/why-choose-bg-hd.jpg" alt="Why Choose Tuk Tuk Kalpitiya Tours" 
             class="w-full h-full object-cover object-center filter brightness-[0.95]"
             loading="lazy"
             onerror="this.onerror=null; this.src='assets/images/why-choose-bg.jpg';">
        <div class="absolute inset-0 bg-gradient-to-r from-slate-950/95 via-slate-900/80 to-slate-950/70"></div>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row items-center justify-between gap-6 sm:gap-8">
            
            <!-- Headline: Why Choose Us? -->
            <div class="text-center lg:text-left flex-shrink-0">
                <span class="inline-block text-[11px] font-extrabold uppercase tracking-widest text-amber-400 mb-1">
                    OUR PROMISE
                </span>
                <h3 class="text-3xl sm:text-4xl md:text-5xl font-serif-italic text-white tracking-wide drop-shadow-md">
                    Why Choose Us?
                </h3>
            </div>

            <!-- 4 Circular Badges (2x2 on mobile, 4 in row on larger) -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 sm:gap-6 w-full lg:w-auto">
                <?php foreach ($why_choose as $item): ?>
                    <div class="flex flex-col sm:flex-row items-center gap-2.5 sm:gap-3.5 text-center sm:text-left p-3 sm:p-3.5 rounded-2xl bg-white/10 backdrop-blur-md border border-white/15 hover:bg-white/15 hover:-translate-y-1 transition-all duration-300 shadow-lg">
                        <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-full border-2 border-red-500/50 bg-red-600/20 backdrop-blur-sm flex items-center justify-center text-red-500 text-base sm:text-lg shadow-md flex-shrink-0">
                            <i class="<?= $item['icon'] ?>"></i>
                        </div>
                        <span class="text-xs sm:text-sm font-bold text-white leading-tight">
                            <?= $item['title'] ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            </div>

        </div>
    </div>
</section>

<!-- 6. GALLERY (Moments from Our Tours) -->
<section id="gallery" class="py-12 sm:py-16 md:py-24 bg-white relative scroll-reveal">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Section Header -->
        <div class="text-center max-w-2xl mx-auto mb-8 sm:mb-12 space-y-2">
            <span class="inline-block text-xs font-extrabold uppercase tracking-widest text-red-600 bg-red-50 px-3 py-1 rounded-full border border-red-100">
                GALLERY
            </span>
            <h2 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-slate-900 font-heading">
                Moments from Our Tours
            </h2>
        </div>

        <!-- Gallery Grid (2 cols on mobile, 3 on tablet, 6 on desktop) -->
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-2.5 sm:gap-4">
            <?php foreach ($gallery_items as $index => $item): ?>
                <div class="gallery-item relative aspect-[4/3] rounded-xl overflow-hidden shadow-sm group cursor-pointer bg-slate-100 scroll-reveal-child"
                     data-full="<?= $item['local_image'] ?>"
                     data-title="<?= htmlspecialchars($item['title']) ?>"
                     data-index="<?= $index ?>">
                    <img src="<?= $item['local_image'] ?>" alt="<?= htmlspecialchars($item['title']) ?>" 
                         class="gallery-thumb w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                         loading="lazy"
                         onerror="this.onerror=null; this.src='<?= $item['image'] ?>';">
                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center text-white pointer-events-none">
                        <i class="fa-solid fa-magnifying-glass-plus text-base sm:text-xl drop-shadow"></i>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

    </div>
</section>

<!-- 7. TESTIMONIALS (What Our Travelers Say) -->
<section id="testimonials" class="py-12 sm:py-16 md:py-20 bg-slate-50 relative border-t border-slate-100 scroll-reveal overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Section Header with Slider Navigation Controls -->
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6 sm:mb-8">
            <div class="space-y-1.5 text-center sm:text-left">
                <span class="inline-block text-xs font-extrabold uppercase tracking-widest text-red-600 bg-red-50 px-3 py-1 rounded-full border border-red-100">
                    TESTIMONIALS
                </span>
                <h2 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-slate-900 font-heading">
                    What <span class="underline decoration-red-500 decoration-2 underline-offset-8">Our Travelers Say</span>
                </h2>
                <p class="text-xs sm:text-sm text-slate-500 font-normal">
                    Verified reviews from adventurers around the world &bull; Auto-swapping or click arrows to explore
                </p>
            </div>

            <!-- Slider Arrow Buttons -->
            <div class="flex items-center justify-center sm:justify-end gap-2.5 flex-shrink-0">
                <button id="testimonials-prev-btn" class="w-10 h-10 sm:w-11 sm:h-11 rounded-full bg-white hover:bg-red-600 text-slate-700 hover:text-white border border-slate-200 shadow-sm hover:shadow transition-all flex items-center justify-center text-sm active:scale-95" aria-label="Previous Review">
                    <i class="fa-solid fa-arrow-left"></i>
                </button>
                <button id="testimonials-next-btn" class="w-10 h-10 sm:w-11 sm:h-11 rounded-full bg-white hover:bg-red-600 text-slate-700 hover:text-white border border-slate-200 shadow-sm hover:shadow transition-all flex items-center justify-center text-sm active:scale-95" aria-label="Next Review">
                    <i class="fa-solid fa-arrow-right"></i>
                </button>
            </div>
        </div>

        <!-- Testimonials Swapping Container -->
        <?php if (empty($testimonials)): ?>
            <div class="bg-white rounded-2xl p-8 text-center max-w-md mx-auto border border-slate-200">
                <i class="fa-solid fa-star text-amber-400 text-3xl mb-2"></i>
                <h4 class="font-bold text-slate-800 text-sm">Be the First to Leave a Review!</h4>
                <p class="text-xs text-slate-500 mt-1">Traveled with Tuk Tuk Kalpitiya? Share your story with us.</p>
                <a href="submit-review.php" class="inline-flex items-center gap-2 mt-4 px-5 py-2.5 rounded-full bg-red-600 text-white font-bold text-xs hover:bg-red-700 transition shadow">
                    Write a Review
                </a>
            </div>
        <?php else: ?>
            <!-- Swapping Cards Track -->
            <div id="testimonials-slider" class="flex gap-4 sm:gap-6 overflow-x-auto no-scrollbar scroll-smooth snap-x snap-mandatory py-3 px-1">
                <?php foreach ($testimonials as $index => $t): 
                    $avatar = !empty($t['local_avatar']) ? $t['local_avatar'] : ($t['avatar'] ?? 'assets/images/avatar-daniel.jpg');
                ?>
                    <div class="testimonial-slide testimonial-card bg-white rounded-2xl p-5 sm:p-6 flex flex-col justify-between relative flex-shrink-0 w-[85vw] sm:w-[330px] md:w-[350px] lg:w-[370px] snap-start border border-slate-200/80 shadow-md hover:shadow-xl transition-all duration-300"
                         data-slide-index="<?= $index ?>">
                        
                        <!-- Subtle Background Quote Icon -->
                        <div class="absolute top-4 right-5 text-slate-100 pointer-events-none select-none">
                            <i class="fa-solid fa-quote-right text-4xl sm:text-5xl"></i>
                        </div>

                        <div class="relative z-10 space-y-3">
                            <!-- Top: Rating Stars + Verified Badge -->
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-1 text-amber-400 text-xs sm:text-sm">
                                    <?php for ($s = 0; $s < ($t['rating'] ?? 5); $s++): ?>
                                        <i class="fa-solid fa-star"></i>
                                    <?php endfor; ?>
                                </div>
                                <span class="inline-flex items-center gap-1 text-[10px] text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full font-bold border border-emerald-200">
                                    <i class="fa-solid fa-circle-check text-emerald-500 text-[9px]"></i> Verified
                                </span>
                            </div>

                            <?php if (!empty($t['tour'])): ?>
                                <div>
                                    <span class="inline-block text-[10px] font-bold text-red-600 bg-red-50 px-2.5 py-0.5 rounded-md border border-red-100">
                                        <i class="fa-solid fa-compass mr-1 text-[9px]"></i><?= htmlspecialchars($t['tour']) ?>
                                    </span>
                                </div>
                            <?php endif; ?>
                            
                            <!-- Review Quote -->
                            <p class="text-xs sm:text-sm text-slate-600 italic leading-relaxed">
                                "<?= htmlspecialchars($t['quote'] ?? '') ?>"
                            </p>
                        </div>

                        <!-- User Profile -->
                        <div class="relative z-10 pt-4 sm:pt-5 mt-4 border-t border-slate-100 flex items-center gap-3">
                            <div class="relative flex-shrink-0">
                                <img src="<?= htmlspecialchars($avatar) ?>" alt="<?= htmlspecialchars($t['name'] ?? 'Traveler') ?>" 
                                     class="w-10 h-10 sm:w-11 sm:h-11 rounded-full object-cover border-2 border-red-500 shadow-sm"
                                     onerror="this.onerror=null; this.src='assets/images/avatar-daniel.jpg';">
                                <span class="absolute -bottom-0.5 -right-0.5 w-3.5 h-3.5 bg-emerald-500 border-2 border-white rounded-full"></span>
                            </div>
                            <div class="min-w-0">
                                <h4 class="font-bold text-slate-900 text-xs sm:text-sm truncate"><?= htmlspecialchars($t['name'] ?? 'Guest') ?></h4>
                                <span class="text-[11px] text-slate-400 flex items-center gap-1 truncate">
                                    <i class="fa-solid fa-location-dot text-[10px] text-red-500"></i>
                                    <?= htmlspecialchars($t['country'] ?? 'Traveler') ?>
                                </span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Dots Indicator for Swapping Testimonials -->
            <div id="testimonials-dots" class="flex items-center justify-center gap-2 mt-6">
                <?php foreach ($testimonials as $i => $t): ?>
                    <button class="testimonial-dot p-1 focus:outline-none transition-all duration-300" data-dot-index="<?= $i ?>" aria-label="Go to testimonial <?= $i + 1 ?>">
                        <span class="testimonial-dot-pill block h-2.5 rounded-full transition-all duration-300 <?= $i === 0 ? 'bg-red-600 w-7' : 'bg-slate-300 w-2.5 hover:bg-slate-400' ?>"></span>
                    </button>
                <?php endforeach; ?>
            </div>

            <!-- Touch Hint on Mobile / Swipe Indicator -->
            <div class="mt-3 flex items-center justify-between text-xs text-slate-400 sm:hidden px-2">
                <span class="flex items-center gap-1.5"><i class="fa-solid fa-hand-pointer text-slate-400 animate-pulse"></i> Swipe to see more reviews</span>
                <span><?= count($testimonials) ?> Reviews</span>
            </div>

            <!-- Public Link to Leave a Review -->
            <div class="mt-8 sm:mt-10 text-center">
                <a href="submit-review.php" 
                   class="inline-flex items-center gap-2.5 px-6 py-3 rounded-full bg-white hover:bg-slate-100 text-slate-800 border border-slate-200 font-bold text-xs sm:text-sm shadow-sm transition hover:shadow-md hover:scale-105 active:scale-95 group">
                    <span class="w-6 h-6 rounded-full bg-red-50 text-red-600 flex items-center justify-center text-xs group-hover:bg-red-600 group-hover:text-white transition">
                        <i class="fa-solid fa-pen"></i>
                    </span>
                    <span>Traveled with Us? Share Your Experience & Review</span>
                    <i class="fa-solid fa-arrow-right text-xs text-red-500"></i>
                </a>
            </div>
        <?php endif; ?>

    </div>
</section>

<!-- 8. CTA BANNER (Ready for Your Kalpitiya Adventure?) -->
<section class="relative py-14 sm:py-20 bg-slate-950 text-white overflow-hidden text-center scroll-reveal">
    <!-- Background Image -->
    <div class="absolute inset-0 z-0">
        <img src="assets/images/cta-bg-hd.jpg" alt="Kalpitiya Sunset Lighthouse Coastline" 
             class="w-full h-full object-cover filter brightness-[0.7]"
             loading="lazy"
             onerror="this.onerror=null; this.src='assets/images/cta-bg.jpg';">
        <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/60 to-slate-950/40"></div>
    </div>

    <!-- Content -->
    <div class="relative z-10 max-w-3xl mx-auto px-4 space-y-3 sm:space-y-4 scroll-reveal-scale">
        <h2 class="text-2xl sm:text-4xl md:text-5xl font-serif-italic text-white tracking-tight drop-shadow">
            Ready for Your Kalpitiya Adventure?
        </h2>
        <p class="text-xs sm:text-sm md:text-base text-slate-200 font-medium max-w-xl mx-auto">
            Book your next tour, safari or activity with us today!
        </p>
        <div class="pt-3 sm:pt-4">
            <button class="open-booking-modal inline-flex items-center gap-3 px-6 sm:px-8 py-3.5 sm:py-4 rounded-full bg-red-600 hover:bg-red-700 text-white font-extrabold text-sm sm:text-base shadow-2xl shadow-red-600/50 transition-all duration-300 hover:scale-105 active:scale-95">
                <i class="fa-regular fa-calendar-check text-base sm:text-lg"></i>
                <span>Book Your Adventure Now</span>
                <i class="fa-solid fa-arrow-right text-xs"></i>
            </button>
        </div>
    </div>
</section>

<!-- JSON Data for Slider & Activity Overlays -->
<script>
    const heroSlidesData = <?= json_encode($hero_slides, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
    const activitiesData = <?= json_encode($activities, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
    const siteWhatsApp = "<?= SITE_WHATSAPP ?>";
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
