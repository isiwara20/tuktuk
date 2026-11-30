<?php
// includes/header.php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/data.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= SITE_NAME ?> - <?= SITE_TAGLINE ?> | Wilpattu Safari, Dolphin Watching & Sri Lanka Tours</title>
    <meta name="description" content="Discover Kalpitiya with Tuk Tuk Kalpitiya Tours & Activities. Safaris, dolphin watching, lagoon boat tours, island camping, scooter rental and customized Sri Lanka tours.">
    <link rel="icon" type="image/png" href="assets/images/favicon.png">
    
    <!-- Preconnect to external origins for speed -->
    <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link rel="preconnect" href="https://cdn.tailwindcss.com" crossorigin>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            red: '#e63946',
                            redHover: '#d62828',
                            navy: '#0f172a',
                            darkBlue: '#152238',
                            gold: '#ffb703',
                            warmGray: '#f8fafc',
                        }
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        heading: ['"Outfit"', 'sans-serif'],
                        script: ['"Caveat"', 'cursive'],
                        serif: ['"Playfair Display"', 'Georgia', 'serif'],
                    }
                }
            }
        }
    </script>

    <!-- Font Awesome Icons (non-blocking) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" media="print" onload="this.media='all'">
    <noscript><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"></noscript>
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-slate-50 text-slate-800 antialiased selection:bg-red-500 selection:text-white">

    <!-- Top Navigation Header -->
    <header id="main-navbar" class="fixed top-0 left-0 w-full z-50 transition-all duration-300 py-3 px-4 lg:px-12 bg-slate-950/80 backdrop-blur-md border-b border-white/10">
        <div class="max-w-7xl mx-auto flex items-center justify-between">
            
            <!-- Logo & Brand -->
            <a href="#home" class="flex items-center gap-2.5 sm:gap-3 group flex-shrink-0">
                <div class="w-11 h-11 sm:w-14 sm:h-14 rounded-full overflow-hidden shadow-lg group-hover:scale-105 transition-transform flex items-center justify-center filter drop-shadow flex-shrink-0">
                    <img src="assets/images/logo.png" alt="Tuk Tuk Kalpitiya Logo" class="w-full h-full object-contain">
                </div>
                <div class="flex flex-col">
                    <span class="text-white font-extrabold text-base sm:text-xl tracking-tight leading-none group-hover:text-red-400 transition-colors">
                        Tuk Tuk <span class="text-red-500">KALPITIYA</span>
                    </span>
                    <span class="text-[10px] sm:text-xs uppercase tracking-widest text-slate-300 font-semibold mt-0.5 sm:mt-1">
                        Tours & Activities
                    </span>
                </div>
            </a>

            <!-- Desktop Navigation Links -->
            <nav id="desktop-nav" class="hidden md:flex items-center gap-8 text-sm font-medium">
                <?php foreach ($nav_items as $item): 
                    $secId = ltrim($item['url'], '#');
                ?>
                    <a href="<?= $item['url'] ?>" 
                       data-section="<?= $secId ?>"
                       class="nav-item relative py-1 text-slate-300 hover:text-white transition-colors duration-200 <?= $item['active'] ? 'text-white font-bold' : '' ?>">
                        <span><?= $item['title'] ?></span>
                        <span class="nav-indicator absolute bottom-0 left-0 w-full h-0.5 bg-red-500 rounded-full transition-all duration-300 <?= $item['active'] ? 'opacity-100 scale-x-100' : 'opacity-0 scale-x-0' ?>"></span>
                    </a>
                <?php endforeach; ?>
            </nav>

            <!-- Right Action Buttons -->
            <div class="hidden lg:flex items-center gap-4">
                <!-- Phone / WhatsApp Button -->
                <a href="https://wa.me/<?= SITE_WHATSAPP ?>" target="_blank" 
                   class="flex items-center gap-2.5 px-4 py-2 rounded-full bg-emerald-600/20 hover:bg-emerald-600/30 border border-emerald-500/40 text-white text-sm font-semibold transition-all duration-300 hover:shadow-lg hover:shadow-emerald-900/30">
                    <span class="w-6 h-6 rounded-full bg-emerald-500 flex items-center justify-center text-white text-xs shadow">
                        <i class="fa-brands fa-whatsapp text-sm"></i>
                    </span>
                    <span><?= SITE_PHONE ?></span>
                </a>

                <!-- Book Now Button -->
                <button class="open-booking-modal flex items-center gap-2 px-5 py-2.5 rounded-full bg-red-600 hover:bg-red-700 text-white text-sm font-bold shadow-lg shadow-red-600/30 transition-all duration-300 hover:scale-105 active:scale-95">
                    <i class="fa-regular fa-calendar-check"></i>
                    <span>Book Now</span>
                </button>
            </div>

            <!-- Mobile Hamburger Button -->
            <button id="mobile-menu-btn" class="md:hidden text-white p-2 text-2xl focus:outline-none" aria-label="Toggle navigation">
                <i class="fa-solid fa-bars"></i>
            </button>
        </div>

        <!-- Mobile Navigation Drawer -->
        <div id="mobile-menu" class="hidden md:hidden pt-4 pb-3 px-4 border-t border-white/10 mt-3 bg-slate-900/95 backdrop-blur-lg rounded-2xl">
            <nav class="flex flex-col gap-3 font-medium text-slate-200 text-base">
                <?php foreach ($nav_items as $item): 
                    $secId = ltrim($item['url'], '#');
                ?>
                    <a href="<?= $item['url'] ?>" data-section="<?= $secId ?>" class="mobile-nav-link py-2 px-3 rounded-lg hover:bg-white/10 transition">
                        <?= $item['title'] ?>
                    </a>
                <?php endforeach; ?>
                <div class="pt-3 border-t border-white/10 flex flex-col gap-3">
                    <a href="https://wa.me/<?= SITE_WHATSAPP ?>" target="_blank" 
                       class="flex items-center justify-center gap-2 py-2.5 bg-emerald-600 text-white rounded-xl font-bold">
                        <i class="fa-brands fa-whatsapp text-lg"></i>
                        <span>WhatsApp <?= SITE_PHONE ?></span>
                    </a>
                    <button class="open-booking-modal w-full py-2.5 bg-red-600 text-white rounded-xl font-bold shadow-md">
                        <i class="fa-regular fa-calendar-check mr-2"></i> Book Now
                    </button>
                </div>
            </nav>
        </div>
    </header>
