<?php
// admin/testimonials.php - Testimonials Moderation & Management
require_once __DIR__ . '/auth.php';
require_admin_login();

$allTestimonials = get_testimonials();
$tab = $_GET['tab'] ?? 'pending'; // 'pending', 'approved', or 'add'
$action = $_GET['action'] ?? null;
$id = $_GET['id'] ?? null;

// Handle Actions: approve, unapprove, delete
if ($action && $id) {
    foreach ($allTestimonials as &$t) {
        if ((string)($t['id'] ?? '') === (string)$id) {
            if ($action === 'approve') {
                $t['status'] = 'approved';
                save_testimonials($allTestimonials);
                header('Location: testimonials.php?tab=pending&msg=approved');
                exit;
            } elseif ($action === 'unapprove') {
                $t['status'] = 'pending';
                save_testimonials($allTestimonials);
                header('Location: testimonials.php?tab=approved&msg=unapproved');
                exit;
            }
        }
    }
    if ($action === 'delete') {
        $filtered = array_values(array_filter($allTestimonials, function($t) use ($id) {
            return (string)($t['id'] ?? '') !== (string)$id;
        }));
        save_testimonials($filtered);
        header("Location: testimonials.php?tab=$tab&msg=deleted");
        exit;
    }
}

// Handle Manual Add POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $country = trim($_POST['country'] ?? '');
    $quote = trim($_POST['quote'] ?? '');
    $rating = intval($_POST['rating'] ?? 5);
    $status = $_POST['status'] ?? 'approved';

    $avatarPath = 'assets/images/avatar-daniel.jpg';
    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
        $uploaded = handle_image_upload($_FILES['avatar'], 'avatar');
        if ($uploaded) {
            $avatarPath = $uploaded;
        }
    }

    if (!empty($name) && !empty($quote)) {
        $newT = [
            'id' => time() . rand(10, 99),
            'name' => htmlspecialchars($name, ENT_QUOTES, 'UTF-8'),
            'country' => htmlspecialchars($country ?: 'Traveler', ENT_QUOTES, 'UTF-8'),
            'quote' => htmlspecialchars($quote, ENT_QUOTES, 'UTF-8'),
            'rating' => $rating,
            'avatar' => $avatarPath,
            'local_avatar' => $avatarPath,
            'status' => $status,
            'created_at' => date('Y-m-d H:i:s')
        ];
        array_unshift($allTestimonials, $newT);
        save_testimonials($allTestimonials);
        header("Location: testimonials.php?tab=$status&msg=added");
        exit;
    }
}

$pendingList = array_values(array_filter($allTestimonials, fn($t) => ($t['status'] ?? 'pending') === 'pending'));
$approvedList = array_values(array_filter($allTestimonials, fn($t) => ($t['status'] ?? '') === 'approved'));

$pageTitle = 'Manage Traveler Testimonials';
require_once __DIR__ . '/header.php';
?>

<div class="space-y-6">

    <!-- Header bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-200">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 font-heading">Traveler Testimonials</h1>
            <p class="text-xs text-slate-500">Review and approve feedback submitted by tourists before publishing to the homepage</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="../submit-review.php" target="_blank" class="inline-flex items-center gap-2 px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold transition">
                <i class="fa-solid fa-arrow-up-right-from-square"></i> Open Public Form
            </a>
            <a href="testimonials.php?tab=add" class="inline-flex items-center gap-2 px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-xl text-xs font-bold transition shadow-md">
                <i class="fa-solid fa-plus"></i> Add Review Manually
            </a>
        </div>
    </div>

    <!-- Alert Messages -->
    <?php if (isset($_GET['msg'])): ?>
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-2">
            <i class="fa-solid fa-check-circle text-emerald-600 text-base"></i>
            <span>Testimonial has been successfully <?= htmlspecialchars($_GET['msg']) ?>!</span>
        </div>
    <?php endif; ?>

    <!-- Tabs: Pending Reviews vs Approved Reviews vs Add Review -->
    <div class="flex items-center gap-2 border-b border-slate-200 pb-2">
        <a href="testimonials.php?tab=pending" class="px-5 py-2.5 rounded-xl font-bold text-xs transition flex items-center gap-2 <?= $tab === 'pending' ? 'bg-amber-500 text-white shadow-md' : 'text-slate-600 hover:bg-slate-200' ?>">
            <i class="fa-solid fa-clock"></i>
            <span>Pending Approval</span>
            <span class="px-2 py-0.5 rounded-full <?= $tab === 'pending' ? 'bg-amber-700 text-white' : 'bg-amber-100 text-amber-800' ?> text-[10px] font-extrabold">
                <?= count($pendingList) ?>
            </span>
        </a>

        <a href="testimonials.php?tab=approved" class="px-5 py-2.5 rounded-xl font-bold text-xs transition flex items-center gap-2 <?= $tab === 'approved' ? 'bg-slate-900 text-white shadow-md' : 'text-slate-600 hover:bg-slate-200' ?>">
            <i class="fa-solid fa-check-double text-emerald-400"></i>
            <span>Approved & Live (<?= count($approvedList) ?>)</span>
        </a>

        <a href="testimonials.php?tab=add" class="px-5 py-2.5 rounded-xl font-bold text-xs transition flex items-center gap-2 <?= $tab === 'add' ? 'bg-red-600 text-white shadow-md' : 'text-slate-600 hover:bg-slate-200' ?>">
            <i class="fa-solid fa-plus"></i>
            <span>Add Review Manually</span>
        </a>
    </div>

    <!-- Tab 1: Pending Reviews -->
    <?php if ($tab === 'pending'): ?>
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-sm text-slate-900 font-heading">Reviews Awaiting Moderation</h3>
                    <p class="text-xs text-slate-400">Submitted by travelers via the public review link. Click "Approve" to publish.</p>
                </div>
            </div>

            <?php if (empty($pendingList)): ?>
                <div class="p-12 text-center text-slate-400 text-xs">
                    <i class="fa-solid fa-circle-check text-4xl text-emerald-500 mb-3 block"></i>
                    <p class="font-bold text-slate-700 text-sm">All caught up!</p>
                    <p class="mt-1">There are no pending reviews waiting for moderation right now.</p>
                    <p class="text-[11px] text-slate-400 mt-2">Share your public link <code class="bg-slate-100 px-2 py-0.5 rounded text-red-600 font-mono"><?= SITE_URL ?>/submit-review.php</code> with guests to collect more.</p>
                </div>
            <?php else: ?>
                <div class="divide-y divide-slate-100">
                    <?php foreach ($pendingList as $t): 
                        $avatar = !empty($t['local_avatar']) ? $t['local_avatar'] : ($t['avatar'] ?? 'assets/images/avatar-daniel.jpg');
                        $avatarSrc = str_starts_with($avatar, 'http') ? $avatar : '../' . $avatar;
                    ?>
                        <div class="p-6 flex flex-col md:flex-row items-start md:items-center justify-between gap-6 hover:bg-amber-50/30 transition">
                            <div class="flex items-start gap-4">
                                <img src="<?= htmlspecialchars($avatarSrc) ?>" alt="Traveler" class="w-12 h-12 rounded-full object-cover border-2 border-amber-400 shadow flex-shrink-0" onerror="this.src='../assets/images/avatar-daniel.jpg';">
                                <div class="space-y-1.5">
                                    <div class="flex items-center gap-2">
                                        <h4 class="font-bold text-slate-900 text-sm"><?= htmlspecialchars($t['name'] ?? 'Traveler') ?></h4>
                                        <span class="text-xs text-slate-400">• <?= htmlspecialchars($t['country'] ?? 'Guest') ?></span>
                                        <?php if (!empty($t['tour'])): ?>
                                            <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 text-[10px] font-semibold">
                                                <?= htmlspecialchars($t['tour']) ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="flex items-center gap-1 text-amber-400 text-xs">
                                        <?php for ($s = 0; $s < ($t['rating'] ?? 5); $s++): ?>
                                            <i class="fa-solid fa-star"></i>
                                        <?php endfor; ?>
                                        <span class="text-slate-400 text-[11px] ml-1">(<?= $t['rating'] ?? 5 ?> / 5)</span>
                                    </div>
                                    <p class="text-xs text-slate-700 italic bg-slate-50 p-3 rounded-xl border border-slate-200/80 max-w-2xl">
                                        "<?= htmlspecialchars($t['quote'] ?? '') ?>"
                                    </p>
                                    <span class="text-[10px] text-slate-400 block">Submitted on <?= htmlspecialchars($t['created_at'] ?? 'Recently') ?></span>
                                </div>
                            </div>
                            
                            <!-- Action Buttons -->
                            <div class="flex items-center gap-2 self-end md:self-center flex-shrink-0">
                                <a href="testimonials.php?action=approve&id=<?= urlencode($t['id'] ?? '') ?>" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-bold text-xs shadow transition flex items-center gap-1.5">
                                    <i class="fa-solid fa-check"></i> Approve & Publish
                                </a>
                                <a href="testimonials.php?action=delete&id=<?= urlencode($t['id'] ?? '') ?>" onclick="return confirm('Delete this review permanently?');" class="px-3 py-2 bg-red-50 hover:bg-red-600 text-red-600 hover:text-white rounded-xl font-bold text-xs transition">
                                    <i class="fa-solid fa-trash"></i>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <!-- Tab 2: Approved Reviews (Live on Home Page) -->
    <?php if ($tab === 'approved'): ?>
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-sm text-slate-900 font-heading">Live Reviews on Homepage (<?= count($approvedList) ?>)</h3>
                    <p class="text-xs text-slate-400">These reviews are actively rendered in the "What Our Travelers Say" section.</p>
                </div>
            </div>

            <?php if (empty($approvedList)): ?>
                <div class="p-10 text-center text-slate-400 text-xs">
                    No approved reviews yet. Approve some pending reviews or add one manually.
                </div>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 text-slate-500 font-bold uppercase tracking-wider border-b border-slate-100">
                            <tr>
                                <th class="p-4 w-16">Traveler</th>
                                <th class="p-4">Name & Country</th>
                                <th class="p-4">Rating</th>
                                <th class="p-4">Review Message</th>
                                <th class="p-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                            <?php foreach ($approvedList as $t): 
                                $avatar = !empty($t['local_avatar']) ? $t['local_avatar'] : ($t['avatar'] ?? 'assets/images/avatar-daniel.jpg');
                                $avatarSrc = str_starts_with($avatar, 'http') ? $avatar : '../' . $avatar;
                            ?>
                                <tr class="hover:bg-slate-50/70 transition">
                                    <td class="p-4">
                                        <img src="<?= htmlspecialchars($avatarSrc) ?>" alt="Traveler" class="w-10 h-10 rounded-full object-cover border-2 border-red-500 shadow-sm" onerror="this.src='../assets/images/avatar-daniel.jpg';">
                                    </td>
                                    <td class="p-4">
                                        <h4 class="font-bold text-slate-900 text-sm"><?= htmlspecialchars($t['name'] ?? 'Traveler') ?></h4>
                                        <p class="text-slate-400 text-[11px]"><?= htmlspecialchars($t['country'] ?? 'Guest') ?></p>
                                    </td>
                                    <td class="p-4">
                                        <div class="flex items-center gap-1 text-amber-400 text-xs">
                                            <?php for ($s = 0; $s < ($t['rating'] ?? 5); $s++): ?>
                                                <i class="fa-solid fa-star"></i>
                                            <?php endfor; ?>
                                        </div>
                                    </td>
                                    <td class="p-4 max-w-md text-slate-600 leading-relaxed text-[11px]">
                                        "<?= htmlspecialchars($t['quote'] ?? '') ?>"
                                    </td>
                                    <td class="p-4 text-right space-x-2 whitespace-nowrap">
                                        <a href="testimonials.php?action=unapprove&id=<?= urlencode($t['id'] ?? '') ?>" class="inline-flex items-center gap-1 px-3 py-1.5 bg-amber-50 hover:bg-amber-100 text-amber-800 rounded-lg font-bold text-xs transition" title="Move to Pending">
                                            <i class="fa-solid fa-pause"></i> Unpublish
                                        </a>
                                        <a href="testimonials.php?action=delete&id=<?= urlencode($t['id'] ?? '') ?>" onclick="return confirm('Delete this review?');" class="inline-flex items-center gap-1 px-3 py-1.5 bg-red-50 hover:bg-red-600 text-red-700 hover:text-white rounded-lg font-bold text-xs transition">
                                            <i class="fa-solid fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <!-- Tab 3: Add Review Manually Form -->
    <?php if ($tab === 'add'): ?>
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8 max-w-2xl">
            <h2 class="text-lg font-bold text-slate-900 font-heading mb-6 flex items-center gap-2">
                <i class="fa-solid fa-plus-circle text-red-600"></i>
                Add Testimonial Manually
            </h2>

            <form method="POST" enctype="multipart/form-data" class="space-y-5">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Traveler Name *</label>
                        <input type="text" name="name" required placeholder="e.g. Liam Walker" 
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-red-500 text-xs font-medium">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Country / Location</label>
                        <input type="text" name="country" placeholder="e.g. France, Netherlands" 
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-red-500 text-xs font-medium">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Star Rating</label>
                        <select name="rating" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-red-500 text-xs font-medium">
                            <option value="5" selected>5 Stars - Outstanding</option>
                            <option value="4">4 Stars - Very Good</option>
                            <option value="3">3 Stars - Good</option>
                            <option value="2">2 Stars - Fair</option>
                            <option value="1">1 Star - Poor</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Publish Status</label>
                        <select name="status" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-red-500 text-xs font-medium">
                            <option value="approved" selected>Approved (Show on Homepage)</option>
                            <option value="pending">Pending (Save in Moderation Queue)</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Review Feedback *</label>
                    <textarea name="quote" rows="3" required placeholder="Write the customer's quote..." 
                              class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-red-500 text-xs font-medium"></textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Traveler Photo (Optional)</label>
                    <input type="file" name="avatar" accept="image/*" class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-red-50 file:text-red-700 hover:file:bg-red-100 cursor-pointer">
                </div>

                <div class="pt-4 flex items-center gap-3">
                    <button type="submit" class="px-6 py-3 rounded-xl bg-red-600 hover:bg-red-700 text-white font-bold text-xs shadow-lg shadow-red-600/30 transition">
                        <i class="fa-solid fa-save mr-1.5"></i> Save Testimonial
                    </button>
                    <a href="testimonials.php" class="px-5 py-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold text-xs transition">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    <?php endif; ?>

</div>

<?php require_once __DIR__ . '/footer.php'; ?>
