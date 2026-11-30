<?php
// admin/index.php - Dashboard Home
$pageTitle = 'Dashboard Overview';
require_once __DIR__ . '/header.php';

$banners = get_banners();
$activities = get_activities();
$allReviews = get_testimonials();
$pendingReviews = get_testimonials('pending');
$approvedReviews = get_testimonials('approved');

// Read bookings if file exists
$bookingsFile = __DIR__ . '/../bookings.json';
$bookings = file_exists($bookingsFile) ? (json_decode(file_get_contents($bookingsFile), true) ?: []) : [];
?>

<div class="space-y-8">
    
    <!-- Top Welcome Banner -->
    <div class="bg-gradient-to-r from-slate-900 via-slate-800 to-slate-900 rounded-3xl p-6 sm:p-8 text-white shadow-xl flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold font-heading">Welcome, <?= htmlspecialchars($_SESSION['admin_user'] ?? 'Admin') ?>!</h1>
            <p class="text-xs sm:text-sm text-slate-300 mt-1">Manage your Kalpitiya tour banners, activities, customer bookings, and reviews in real time.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="banners.php?action=new" class="px-4 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-xl text-xs font-bold transition shadow flex items-center gap-2">
                <i class="fa-solid fa-plus"></i> Add Banner
            </a>
            <a href="activities.php?action=new" class="px-4 py-2.5 bg-white/10 hover:bg-white/20 text-white rounded-xl text-xs font-bold transition backdrop-blur-sm flex items-center gap-2">
                <i class="fa-solid fa-plus"></i> Add Activity
            </a>
        </div>
    </div>

    <!-- Quick Stats Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
        
        <!-- Banners Stat -->
        <a href="banners.php" class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl flex-shrink-0">
                <i class="fa-solid fa-images"></i>
            </div>
            <div>
                <span class="text-xs text-slate-400 font-bold uppercase tracking-wider">Banner Slides</span>
                <h3 class="text-2xl font-extrabold text-slate-800"><?= count($banners) ?></h3>
            </div>
        </a>

        <!-- Activities Stat -->
        <a href="activities.php" class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl flex-shrink-0">
                <i class="fa-solid fa-compass"></i>
            </div>
            <div>
                <span class="text-xs text-slate-400 font-bold uppercase tracking-wider">Activities</span>
                <h3 class="text-2xl font-extrabold text-slate-800"><?= count($activities) ?></h3>
            </div>
        </a>

        <!-- Pending Reviews Stat -->
        <a href="testimonials.php?tab=pending" class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition flex items-center gap-4 relative overflow-hidden">
            <div class="w-12 h-12 rounded-xl <?= count($pendingReviews) > 0 ? 'bg-amber-100 text-amber-600 animate-pulse' : 'bg-slate-100 text-slate-600' ?> flex items-center justify-center text-xl flex-shrink-0">
                <i class="fa-solid fa-clock"></i>
            </div>
            <div>
                <span class="text-xs text-slate-400 font-bold uppercase tracking-wider">Pending Reviews</span>
                <h3 class="text-2xl font-extrabold <?= count($pendingReviews) > 0 ? 'text-amber-600' : 'text-slate-800' ?>">
                    <?= count($pendingReviews) ?>
                </h3>
            </div>
            <?php if (count($pendingReviews) > 0): ?>
                <span class="absolute top-3 right-3 w-2.5 h-2.5 rounded-full bg-amber-500"></span>
            <?php endif; ?>
        </a>

        <!-- Total Inquiries Stat -->
        <a href="bookings.php" class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-xl flex-shrink-0">
                <i class="fa-solid fa-calendar-check"></i>
            </div>
            <div>
                <span class="text-xs text-slate-400 font-bold uppercase tracking-wider">Bookings</span>
                <h3 class="text-2xl font-extrabold text-slate-800"><?= count($bookings) ?></h3>
            </div>
        </a>

    </div>

    <!-- Pending Reviews Moderation Alert Box -->
    <?php if (count($pendingReviews) > 0): ?>
        <div class="bg-amber-50 border border-amber-200 rounded-2xl p-5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-amber-500 text-white flex items-center justify-center text-lg flex-shrink-0">
                    <i class="fa-solid fa-bell"></i>
                </div>
                <div>
                    <h4 class="font-bold text-amber-900 text-sm">You have <?= count($pendingReviews) ?> review(s) waiting for approval!</h4>
                    <p class="text-xs text-amber-700">Approve them so they appear on the homepage traveler testimonials section.</p>
                </div>
            </div>
            <a href="testimonials.php?tab=pending" class="px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white rounded-xl font-bold text-xs shadow transition flex items-center gap-1.5 flex-shrink-0">
                <span>Moderate Reviews</span>
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>
    <?php endif; ?>

    <!-- Two Columns: Recent Inquiries & Quick Links -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Recent Bookings Table (2 cols) -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="font-extrabold text-base text-slate-900 font-heading">Recent Booking Inquiries</h3>
                    <p class="text-xs text-slate-400">Incoming inquiries logged from the web booking modal</p>
                </div>
                <a href="bookings.php" class="text-xs font-bold text-red-600 hover:underline">View All</a>
            </div>

            <?php if (empty($bookings)): ?>
                <div class="py-10 text-center text-slate-400 text-xs">
                    <i class="fa-regular fa-folder-open text-3xl mb-2 block text-slate-300"></i>
                    No bookings logged yet. Once visitors submit the booking form, they will appear here.
                </div>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 text-slate-500 font-bold uppercase tracking-wider border-b border-slate-100">
                            <tr>
                                <th class="p-3">Customer</th>
                                <th class="p-3">Activity</th>
                                <th class="p-3">Date</th>
                                <th class="p-3 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                            <?php 
                            $recentBookings = array_slice($bookings, 0, 5);
                            foreach ($recentBookings as $b): 
                            ?>
                                <tr class="hover:bg-slate-50/80 transition">
                                    <td class="p-3">
                                        <p class="font-bold text-slate-900"><?= htmlspecialchars($b['name'] ?? 'Guest') ?></p>
                                        <p class="text-[11px] text-slate-400"><?= htmlspecialchars($b['phone'] ?? '') ?></p>
                                    </td>
                                    <td class="p-3">
                                        <span class="inline-block px-2.5 py-1 rounded-md bg-slate-100 font-semibold text-slate-700 text-[11px]">
                                            <?= htmlspecialchars($b['activity'] ?? 'Tour') ?>
                                        </span>
                                    </td>
                                    <td class="p-3 text-slate-500"><?= htmlspecialchars($b['date'] ?? 'N/A') ?></td>
                                    <td class="p-3 text-right">
                                        <?php if (!empty($b['phone'])): 
                                            $cleanPhone = preg_replace('/[^0-9]/', '', $b['phone']);
                                        ?>
                                            <a href="https://wa.me/<?= $cleanPhone ?>" target="_blank" class="inline-flex items-center gap-1 px-2.5 py-1 bg-emerald-50 text-emerald-700 hover:bg-emerald-600 hover:text-white rounded-lg font-bold text-[11px] transition">
                                                <i class="fa-brands fa-whatsapp"></i> Chat
                                            </a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <!-- Quick Management Shortcuts (1 col) -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 space-y-4">
            <h3 class="font-extrabold text-base text-slate-900 font-heading">Quick Actions</h3>
            
            <div class="space-y-3">
                <a href="banners.php?action=new" class="flex items-center gap-3 p-3 rounded-xl bg-slate-50 hover:bg-red-50 text-slate-700 hover:text-red-700 border border-slate-100 transition group">
                    <div class="w-9 h-9 rounded-lg bg-red-100 text-red-600 flex items-center justify-center text-sm group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-image"></i>
                    </div>
                    <div>
                        <h4 class="text-xs font-bold">Add Hero Banner Image</h4>
                        <p class="text-[10px] text-slate-400">Upload or change carousel slides</p>
                    </div>
                </a>

                <a href="activities.php?action=new" class="flex items-center gap-3 p-3 rounded-xl bg-slate-50 hover:bg-emerald-50 text-slate-700 hover:text-emerald-700 border border-slate-100 transition group">
                    <div class="w-9 h-9 rounded-lg bg-emerald-100 text-emerald-600 flex items-center justify-center text-sm group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-compass"></i>
                    </div>
                    <div>
                        <h4 class="text-xs font-bold">Add New Tour Activity</h4>
                        <p class="text-[10px] text-slate-400">Add safari, lagoon boat or scooter</p>
                    </div>
                </a>

                <a href="../submit-review.php" target="_blank" class="flex items-center gap-3 p-3 rounded-xl bg-slate-50 hover:bg-amber-50 text-slate-700 hover:text-amber-700 border border-slate-100 transition group">
                    <div class="w-9 h-9 rounded-lg bg-amber-100 text-amber-600 flex items-center justify-center text-sm group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-link"></i>
                    </div>
                    <div>
                        <h4 class="text-xs font-bold">Public Review Form Link</h4>
                        <p class="text-[10px] text-slate-400">Share with travelers to get feedback</p>
                    </div>
                </a>

                <a href="../index.php" target="_blank" class="flex items-center gap-3 p-3 rounded-xl bg-slate-50 hover:bg-blue-50 text-slate-700 hover:text-blue-700 border border-slate-100 transition group">
                    <div class="w-9 h-9 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center text-sm group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-globe"></i>
                    </div>
                    <div>
                        <h4 class="text-xs font-bold">Visit Live Website</h4>
                        <p class="text-[10px] text-slate-400">Preview changes in real time</p>
                    </div>
                </a>
            </div>

            <!-- Public Link Box to Copy -->
            <div class="pt-2 border-t border-slate-100">
                <span class="text-[10px] uppercase font-bold text-slate-400 block mb-1">Customer Review Link</span>
                <div class="flex items-center gap-1.5 p-2 rounded-lg bg-slate-100 text-[11px] text-slate-600 font-mono overflow-x-auto select-all">
                    <span><?= SITE_URL ?>/submit-review.php</span>
                </div>
            </div>
        </div>

    </div>

</div>

<?php require_once __DIR__ . '/footer.php'; ?>
