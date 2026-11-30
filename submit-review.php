<?php
// submit-review.php - Public Traveler Review Submission Page
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';

$successMessage = '';
$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $country = trim($_POST['country'] ?? '');
    $tour = trim($_POST['tour'] ?? '');
    $rating = intval($_POST['rating'] ?? 5);
    $quote = trim($_POST['quote'] ?? '');

    if (empty($name) || empty($quote)) {
        $errorMessage = "Please enter your name and your review message.";
    } else {
        if ($rating < 1) $rating = 1;
        if ($rating > 5) $rating = 5;

        // Handle avatar upload if provided
        $avatarPath = 'assets/images/avatar-daniel.jpg'; // default
        if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
            $uploaded = handle_image_upload($_FILES['avatar'], 'review_avatar');
            if ($uploaded) {
                $avatarPath = $uploaded;
            }
        }

        $allTestimonials = get_testimonials();
        $newReview = [
            'id' => time() . rand(100, 999),
            'name' => htmlspecialchars($name, ENT_QUOTES, 'UTF-8'),
            'country' => htmlspecialchars($country ?: 'Traveler', ENT_QUOTES, 'UTF-8'),
            'tour' => htmlspecialchars($tour, ENT_QUOTES, 'UTF-8'),
            'quote' => htmlspecialchars($quote, ENT_QUOTES, 'UTF-8'),
            'rating' => $rating,
            'avatar' => $avatarPath,
            'local_avatar' => $avatarPath,
            'status' => 'pending', // Awaiting admin approval!
            'created_at' => date('Y-m-d H:i:s')
        ];

        array_unshift($allTestimonials, $newReview);
        save_testimonials($allTestimonials);

        $successMessage = "Thank you, " . htmlspecialchars($name) . "! Your review has been submitted successfully. It will be displayed on our homepage once approved by our team.";
    }
}

$activitiesList = get_activities();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Share Your Kalpitiya Experience - <?= SITE_NAME ?></title>
    <link rel="icon" type="image/png" href="assets/images/favicon.png">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            red: '#e63946',
                            navy: '#0f172a',
                            gold: '#ffb703',
                        }
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        heading: ['"Outfit"', 'sans-serif'],
                        script: ['"Caveat"', 'cursive'],
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col justify-between">

    <!-- Top Navigation Header -->
    <header class="bg-slate-950 text-white py-4 px-6 border-b border-white/10 shadow-md">
        <div class="max-w-5xl mx-auto flex items-center justify-between">
            <a href="index.php" class="flex items-center gap-3 group">
                <div class="w-12 h-12 rounded-full overflow-hidden shadow-lg group-hover:scale-105 transition-transform flex items-center justify-center">
                    <img src="assets/images/logo.png" alt="Tuk Tuk Kalpitiya" class="w-full h-full object-contain">
                </div>
                <div>
                    <h1 class="font-extrabold text-lg sm:text-xl tracking-tight leading-none">
                        Tuk Tuk <span class="text-red-500">KALPITIYA</span>
                    </h1>
                    <span class="text-[10px] uppercase tracking-widest text-slate-400 font-semibold">Tours & Activities</span>
                </div>
            </a>
            <a href="index.php#testimonials" class="text-sm font-semibold text-slate-300 hover:text-white flex items-center gap-2">
                <i class="fa-solid fa-arrow-left"></i> Back to Homepage
            </a>
        </div>
    </header>

    <!-- Main Form Section -->
    <main class="max-w-3xl mx-auto px-4 py-12 flex-grow w-full">
        <div class="bg-white rounded-3xl shadow-xl border border-slate-100 overflow-hidden">
            
            <!-- Banner Header -->
            <div class="bg-gradient-to-r from-slate-900 via-slate-800 to-slate-900 text-white p-8 text-center relative overflow-hidden">
                <div class="relative z-10 space-y-2">
                    <span class="inline-block text-xs font-extrabold uppercase tracking-widest text-amber-400 bg-amber-400/10 px-3.5 py-1 rounded-full border border-amber-400/20">
                        TRAVELER FEEDBACK
                    </span>
                    <h2 class="text-3xl sm:text-4xl font-extrabold font-heading">
                        Share Your Kalpitiya Story!
                    </h2>
                    <p class="text-sm text-slate-300 max-w-xl mx-auto">
                        Your honest feedback helps fellow travelers discover authentic Sri Lankan safaris, camping, and tours.
                    </p>
                </div>
            </div>

            <!-- Form Content -->
            <div class="p-6 sm:p-10">
                
                <?php if (!empty($successMessage)): ?>
                    <div class="p-6 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-center space-y-4">
                        <div class="w-14 h-14 bg-emerald-500 text-white rounded-full flex items-center justify-center mx-auto text-2xl shadow-lg">
                            <i class="fa-solid fa-check"></i>
                        </div>
                        <h3 class="text-xl font-bold font-heading">Submission Received!</h3>
                        <p class="text-sm"><?= $successMessage ?></p>
                        <div class="pt-2">
                            <a href="index.php" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-slate-900 text-white font-bold text-sm hover:bg-slate-800 transition shadow">
                                <i class="fa-solid fa-house"></i> Return to Home
                            </a>
                        </div>
                    </div>
                <?php else: ?>

                    <?php if (!empty($errorMessage)): ?>
                        <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm flex items-center gap-3">
                            <i class="fa-solid fa-circle-exclamation text-lg"></i>
                            <span><?= $errorMessage ?></span>
                        </div>
                    <?php endif; ?>

                    <form method="POST" enctype="multipart/form-data" class="space-y-6">
                        
                        <!-- Rating Stars -->
                        <div class="text-center pb-4 border-b border-slate-100">
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">How was your experience? *</label>
                            <div class="flex items-center justify-center gap-2 text-3xl text-amber-400 cursor-pointer" id="star-container">
                                <i class="fa-solid fa-star star-btn" data-value="1"></i>
                                <i class="fa-solid fa-star star-btn" data-value="2"></i>
                                <i class="fa-solid fa-star star-btn" data-value="3"></i>
                                <i class="fa-solid fa-star star-btn" data-value="4"></i>
                                <i class="fa-solid fa-star star-btn" data-value="5"></i>
                            </div>
                            <input type="hidden" name="rating" id="rating-input" value="5">
                            <span id="rating-label" class="text-xs font-semibold text-slate-500 mt-1 block">5 Stars - Outstanding!</span>
                        </div>

                        <!-- Name & Country -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Your Name *</label>
                                <input type="text" name="name" required placeholder="e.g. Sarah Jenkins" 
                                       class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-red-500 focus:outline-none bg-slate-50 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Your Country / City</label>
                                <input type="text" name="country" placeholder="e.g. Germany, UK, Australia" 
                                       class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-red-500 focus:outline-none bg-slate-50 text-sm">
                            </div>
                        </div>

                        <!-- Tour / Activity -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Activity or Tour You Took</label>
                            <select name="tour" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-red-500 focus:outline-none bg-slate-50 text-sm font-medium">
                                <option value="Kalpitiya Tour Experience">General Kalpitiya Tour</option>
                                <?php foreach ($activitiesList as $act): ?>
                                    <option value="<?= htmlspecialchars($act['title']) ?>"><?= htmlspecialchars($act['title']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Review Quote / Text -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Your Review / Comments *</label>
                            <textarea name="quote" rows="4" required placeholder="Tell us what you liked most about the tour, driver, or experience..." 
                                      class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-red-500 focus:outline-none bg-slate-50 text-sm"></textarea>
                        </div>

                        <!-- Traveler Photo (Optional) -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Your Photo / Avatar (Optional)</label>
                            <input type="file" name="avatar" accept="image/*" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-red-50 file:text-red-700 hover:file:bg-red-100 cursor-pointer">
                            <p class="text-[11px] text-slate-400 mt-1">Recommended: square JPG or PNG</p>
                        </div>

                        <!-- Submit Button -->
                        <div class="pt-4">
                            <button type="submit" class="w-full py-4 rounded-xl bg-red-600 hover:bg-red-700 text-white font-bold text-base shadow-lg shadow-red-600/30 transition-all hover:scale-[1.01] active:scale-[0.99] flex items-center justify-center gap-2">
                                <i class="fa-solid fa-paper-plane"></i> Submit Review for Approval
                            </button>
                            <p class="text-xs text-center text-slate-400 mt-3">
                                <i class="fa-solid fa-shield-halved"></i> To prevent spam, all testimonials are reviewed by our team before publishing.
                            </p>
                        </div>

                    </form>

                <?php endif; ?>

            </div>

        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-slate-950 text-slate-400 text-xs text-center py-6 border-t border-white/5">
        <p>&copy; <?= date('Y') ?> <?= SITE_NAME ?> Tours & Activities. All Rights Reserved.</p>
    </footer>

    <!-- Interactive Star Rating Script -->
    <script>
        const starContainer = document.getElementById('star-container');
        const ratingInput = document.getElementById('rating-input');
        const ratingLabel = document.getElementById('rating-label');
        const stars = document.querySelectorAll('.star-btn');

        const labels = {
            1: "1 Star - Poor",
            2: "2 Stars - Fair",
            3: "3 Stars - Good",
            4: "4 Stars - Great Experience!",
            5: "5 Stars - Outstanding!"
        };

        if (starContainer && stars.length) {
            stars.forEach(star => {
                star.addEventListener('click', () => {
                    const val = parseInt(star.getAttribute('data-value'));
                    ratingInput.value = val;
                    ratingLabel.textContent = labels[val] || (val + " Stars");
                    updateStars(val);
                });
            });

            function updateStars(val) {
                stars.forEach(s => {
                    const sVal = parseInt(s.getAttribute('data-value'));
                    if (sVal <= val) {
                        s.classList.remove('fa-regular', 'text-slate-300');
                        s.classList.add('fa-solid', 'text-amber-400');
                    } else {
                        s.classList.remove('fa-solid', 'text-amber-400');
                        s.classList.add('fa-regular', 'text-slate-300');
                    }
                });
            }
        }
    </script>
</body>
</html>
