<?php
// admin/header.php - Admin Header & Navigation Sidebar
require_once __DIR__ . '/auth.php';
require_admin_login();

$currentPage = basename($_SERVER['PHP_SELF']);

// Count pending reviews for badge
$pendingReviewsCount = count(get_testimonials('pending'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'Admin Dashboard' ?> - <?= SITE_NAME ?></title>
    <link rel="icon" type="image/png" href="../assets/images/favicon.png">
    
    <!-- Tailwind CSS -->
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
                            dark: '#1e293b'
                        }
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        heading: ['"Outfit"', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Outfit:wght@600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-100 text-slate-800 antialiased min-h-screen flex flex-col md:flex-row">

    <!-- Mobile Topbar -->
    <div class="md:hidden bg-slate-900 text-white p-4 flex items-center justify-between border-b border-slate-800 sticky top-0 z-40">
        <div class="flex items-center gap-3">
            <img src="../assets/images/logo.png" alt="Logo" class="w-8 h-8 rounded-full">
            <span class="font-bold text-sm tracking-tight">Tuk Tuk Admin</span>
        </div>
        <button id="mobile-toggle" class="p-2 text-slate-300 hover:text-white focus:outline-none">
            <i class="fa-solid fa-bars text-xl"></i>
        </button>
    </div>

    <!-- Admin Sidebar -->
    <aside id="admin-sidebar" class="hidden md:flex flex-col w-full md:w-64 bg-slate-950 text-white flex-shrink-0 md:min-h-screen border-r border-slate-800/80 p-5 space-y-6 fixed md:sticky md:top-0 inset-0 z-30 md:z-auto overflow-y-auto">
        
        <!-- Brand Info -->
        <div class="flex items-center gap-3.5 pb-4 border-b border-slate-800">
            <div class="w-11 h-11 rounded-full overflow-hidden bg-white/10 p-0.5 border border-white/20 shadow-md flex items-center justify-center flex-shrink-0">
                <img src="../assets/images/logo.png" alt="Logo" class="w-full h-full object-contain">
            </div>
            <div>
                <h2 class="font-extrabold text-sm tracking-tight leading-tight">Tuk Tuk Kalpitiya</h2>
                <span class="text-[10px] text-emerald-400 font-semibold uppercase tracking-wider flex items-center gap-1.5 mt-0.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span> Admin Console
                </span>
            </div>
        </div>

        <!-- Navigation Menu Links -->
        <nav class="flex-grow space-y-1.5 text-xs font-semibold">
            
            <a href="index.php" class="flex items-center gap-3 px-3.5 py-3 rounded-xl transition <?= $currentPage === 'index.php' ? 'bg-red-600 text-white shadow-lg shadow-red-600/30' : 'text-slate-400 hover:bg-slate-900 hover:text-white' ?>">
                <i class="fa-solid fa-chart-pie w-4 text-center"></i>
                <span>Dashboard Overview</span>
            </a>

            <a href="banners.php" class="flex items-center gap-3 px-3.5 py-3 rounded-xl transition <?= $currentPage === 'banners.php' ? 'bg-red-600 text-white shadow-lg shadow-red-600/30' : 'text-slate-400 hover:bg-slate-900 hover:text-white' ?>">
                <i class="fa-solid fa-images w-4 text-center"></i>
                <span>Banner Slides</span>
            </a>

            <a href="activities.php" class="flex items-center gap-3 px-3.5 py-3 rounded-xl transition <?= $currentPage === 'activities.php' ? 'bg-red-600 text-white shadow-lg shadow-red-600/30' : 'text-slate-400 hover:bg-slate-900 hover:text-white' ?>">
                <i class="fa-solid fa-compass w-4 text-center"></i>
                <span>Our Activities</span>
            </a>

            <a href="testimonials.php" class="flex items-center justify-between px-3.5 py-3 rounded-xl transition <?= $currentPage === 'testimonials.php' ? 'bg-red-600 text-white shadow-lg shadow-red-600/30' : 'text-slate-400 hover:bg-slate-900 hover:text-white' ?>">
                <div class="flex items-center gap-3">
                    <i class="fa-solid fa-comments w-4 text-center"></i>
                    <span>Testimonials</span>
                </div>
                <?php if ($pendingReviewsCount > 0): ?>
                    <span class="px-2 py-0.5 rounded-full bg-amber-500 text-slate-950 font-bold text-[10px]">
                        <?= $pendingReviewsCount ?>
                    </span>
                <?php endif; ?>
            </a>

            <a href="bookings.php" class="flex items-center gap-3 px-3.5 py-3 rounded-xl transition <?= $currentPage === 'bookings.php' ? 'bg-red-600 text-white shadow-lg shadow-red-600/30' : 'text-slate-400 hover:bg-slate-900 hover:text-white' ?>">
                <i class="fa-solid fa-calendar-check w-4 text-center"></i>
                <span>Booking Inquiries</span>
            </a>

        </nav>

        <!-- Bottom Quick Actions -->
        <div class="pt-4 border-t border-slate-800 space-y-2">
            <a href="../index.php" target="_blank" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-slate-300 text-xs font-semibold transition">
                <i class="fa-solid fa-arrow-up-right-from-square text-xs text-slate-400"></i>
                <span>View Live Website</span>
            </a>
            <a href="logout.php" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl hover:bg-red-500/10 text-red-400 hover:text-red-300 text-xs font-semibold transition">
                <i class="fa-solid fa-right-from-bracket text-xs"></i>
                <span>Log Out</span>
            </a>
        </div>

    </aside>

    <!-- Main Content Wrapper -->
    <div class="flex-grow flex flex-col min-w-0">
        <main class="p-4 sm:p-8 flex-grow">
