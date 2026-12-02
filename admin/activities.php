<?php
// admin/activities.php - Activities Management
require_once __DIR__ . '/auth.php';
require_admin_login();

$activities = get_activities();
$action = $_GET['action'] ?? 'list';
$editId = $_GET['id'] ?? null;
$message = '';
$error = '';

// Handle Delete
if ($action === 'delete' && $editId !== null) {
    $filtered = array_values(array_filter($activities, function($a) use ($editId) {
        return ($a['id'] ?? '') !== $editId;
    }));
    save_activities($filtered);
    header('Location: activities.php?msg=deleted');
    exit;
}

// Handle Add / Edit POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $tag = trim($_POST['tag'] ?? 'Tour');
    $icon = trim($_POST['icon'] ?? 'fa-solid fa-compass');
    $badge_bg = trim($_POST['badge_bg'] ?? 'bg-red-600');
    $price = trim($_POST['price'] ?? 'From $25 / person');
    $duration = trim($_POST['duration'] ?? '2 - 3 Hours');
    $short_desc = trim($_POST['short_desc'] ?? '');
    $full_desc = trim($_POST['full_desc'] ?? '');
    $whatsapp_msg = trim($_POST['whatsapp_msg'] ?? '');
    $image_urls_raw = trim($_POST['image_urls'] ?? '');
    $highlights_raw = trim($_POST['highlights'] ?? '');

    $highlights = array_filter(array_map('trim', explode("\n", str_replace("\r", "", $highlights_raw))));

    // Collect kept existing images (in order), newly uploaded files, and pasted URLs
    $existingImages = [];
    if (!empty($_POST['existing_images']) && is_array($_POST['existing_images'])) {
        foreach ($_POST['existing_images'] as $img) {
            $img = trim((string)$img);
            if ($img !== '') {
                $existingImages[] = $img;
            }
        }
    }

    $uploadedImages = [];
    if (isset($_FILES['activity_files'])) {
        $uploadedImages = handle_multi_image_upload($_FILES['activity_files'], 'act');
    } elseif (isset($_FILES['activity_file']) && $_FILES['activity_file']['error'] === UPLOAD_ERR_OK) {
        $uploaded = handle_image_upload($_FILES['activity_file'], 'act');
        if ($uploaded) {
            $uploadedImages[] = $uploaded;
        }
    }

    $pastedUrls = [];
    if ($image_urls_raw !== '') {
        foreach (explode("\n", str_replace("\r", "", $image_urls_raw)) as $line) {
            $line = trim($line);
            if ($line !== '') {
                $pastedUrls[] = $line;
            }
        }
    }

    $allImages = array_values(array_unique(array_merge($existingImages, $uploadedImages, $pastedUrls)));

    if (empty($title)) {
        $error = "Activity title is required.";
    } elseif (empty($allImages)) {
        $error = "Please provide at least one image (upload photos or enter image URLs) for this activity.";
    } else {
        $primaryImage = $allImages[0];

        if ($action === 'edit' && $editId !== null) {
            foreach ($activities as &$act) {
                if (($act['id'] ?? '') === $editId) {
                    $act['title'] = $title;
                    $act['tag'] = $tag;
                    $act['icon'] = $icon;
                    $act['badge_bg'] = $badge_bg;
                    $act['price'] = $price;
                    $act['duration'] = $duration;
                    $act['short_desc'] = $short_desc;
                    $act['full_desc'] = $full_desc ?: $short_desc;
                    $act['highlights'] = !empty($highlights) ? $highlights : ['Local English Guide', 'Flexible Pickup'];
                    $act['whatsapp_msg'] = $whatsapp_msg ?: ("Hello Tuk Tuk Kalpitiya! I want to book: " . $title);
                    $act['image'] = $primaryImage;
                    $act['local_image'] = $primaryImage;
                    $act['images'] = $allImages;
                    break;
                }
            }
            save_activities($activities);
            header('Location: activities.php?msg=updated');
            exit;
        } else {
            // New Activity
            $slugId = preg_replace('/[^a-z0-9]+/', '-', strtolower($title)) . '-' . rand(10, 99);
            $newActivity = [
                'id' => $slugId,
                'title' => $title,
                'tag' => $tag,
                'icon' => $icon,
                'badge_bg' => $badge_bg,
                'badge_color' => 'text-white',
                'image' => $primaryImage,
                'local_image' => $primaryImage,
                'images' => $allImages,
                'short_desc' => $short_desc,
                'full_desc' => $full_desc ?: $short_desc,
                'duration' => $duration,
                'price' => $price,
                'highlights' => !empty($highlights) ? $highlights : ['Hotel Pickup & Drop', 'Expert Local Driver / Guide', 'Safety Equipment Included'],
                'whatsapp_msg' => $whatsapp_msg ?: ("Hello Tuk Tuk Kalpitiya! I want to book: " . $title)
            ];
            $activities[] = $newActivity;
            save_activities($activities);
            header('Location: activities.php?msg=added');
            exit;
        }
    }
}

// Find item for editing
$editItem = null;
if ($action === 'edit' && $editId !== null) {
    foreach ($activities as $a) {
        if (($a['id'] ?? '') === $editId) {
            $editItem = $a;
            break;
        }
    }
}

$pageTitle = 'Manage Our Activities';
require_once __DIR__ . '/header.php';
?>

<div class="space-y-6">

    <!-- Header bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-200">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 font-heading">Our Activities & Tours</h1>
            <p class="text-xs text-slate-500">Manage tours displayed on the homepage with full descriptions and WhatsApp direct booking links</p>
        </div>
        <div>
            <?php if ($action === 'list'): ?>
                <a href="activities.php?action=new" class="inline-flex items-center gap-2 px-5 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-xl text-xs font-bold transition shadow-md">
                    <i class="fa-solid fa-plus"></i> Add New Activity
                </a>
            <?php else: ?>
                <a href="activities.php" class="inline-flex items-center gap-2 px-4 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 rounded-xl text-xs font-bold transition">
                    <i class="fa-solid fa-arrow-left"></i> Back to Activities
                </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Alert Messages -->
    <?php if (isset($_GET['msg'])): ?>
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-2">
            <i class="fa-solid fa-check-circle text-emerald-600 text-base"></i>
            <span>Activity has been successfully <?= htmlspecialchars($_GET['msg']) ?>!</span>
        </div>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs font-semibold flex items-center gap-2">
            <i class="fa-solid fa-circle-exclamation text-base"></i>
            <span><?= htmlspecialchars($error) ?></span>
        </div>
    <?php endif; ?>

    <!-- Form: Add or Edit Activity -->
    <?php if ($action === 'new' || ($action === 'edit' && $editItem)): ?>
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8 max-w-4xl">
            <h2 class="text-lg font-bold text-slate-900 font-heading mb-6 flex items-center gap-2">
                <i class="fa-solid fa-compass text-red-600"></i>
                <?= $action === 'edit' ? 'Edit Activity: ' . htmlspecialchars($editItem['title']) : 'Add New Activity' ?>
            </h2>

            <form method="POST" enctype="multipart/form-data" class="space-y-6">
                
                <!-- Title & Category Tag -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Activity Title *</label>
                        <input type="text" name="title" value="<?= htmlspecialchars($editItem['title'] ?? '') ?>" required placeholder="e.g. Wilpattu National Park Safari Tours" 
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-red-500 text-xs font-medium">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Category Tag</label>
                        <input type="text" name="tag" value="<?= htmlspecialchars($editItem['tag'] ?? 'Adventure') ?>" placeholder="e.g. Safari, Ocean, Camping" 
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-red-500 text-xs font-medium">
                    </div>
                </div>

                <!-- Price, Duration, Icon & Badge Color -->
                <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Price Tag</label>
                        <input type="text" name="price" value="<?= htmlspecialchars($editItem['price'] ?? 'From $35 / person') ?>" placeholder="From $35 / person" 
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-red-500 text-xs font-medium">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Duration</label>
                        <input type="text" name="duration" value="<?= htmlspecialchars($editItem['duration'] ?? '2 - 3 Hours') ?>" placeholder="3 - 4 Hours" 
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-red-500 text-xs font-medium">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">FontAwesome Icon</label>
                        <input type="text" name="icon" value="<?= htmlspecialchars($editItem['icon'] ?? 'fa-solid fa-compass') ?>" placeholder="fa-solid fa-compass" 
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-red-500 text-xs font-medium">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Badge Color</label>
                        <select name="badge_bg" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-red-500 text-xs font-medium">
                            <?php 
                            $colors = [
                                'bg-emerald-600' => 'Green (Emerald)',
                                'bg-amber-500' => 'Orange / Amber',
                                'bg-teal-600' => 'Teal',
                                'bg-sky-500' => 'Sky Blue',
                                'bg-blue-600' => 'Deep Blue',
                                'bg-purple-600' => 'Purple',
                                'bg-red-600' => 'Red'
                            ];
                            $currColor = $editItem['badge_bg'] ?? 'bg-emerald-600';
                            foreach ($colors as $cClass => $cName):
                            ?>
                                <option value="<?= $cClass ?>" <?= $currColor === $cClass ? 'selected' : '' ?>><?= $cName ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <!-- Multiple Image Upload & URL Options -->
                <div class="space-y-4 p-4 rounded-xl bg-slate-50 border border-slate-200">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700">Activity Photos (Multiple Allowed) *</label>
                        <span class="text-[11px] text-slate-500">First image is used as the cover photo on the homepage card.</span>
                    </div>

                    <?php
                    $existingImagesList = $editItem ? get_activity_images($editItem) : [];
                    if (!empty($existingImagesList)):
                    ?>
                        <div class="space-y-2">
                            <span class="block text-[11px] font-semibold text-slate-600">Current Photos (<?= count($existingImagesList) ?>)</span>
                            <div id="existing-images-grid" class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                                <?php foreach ($existingImagesList as $imgIdx => $img):
                                    $imgPreview = str_starts_with($img, 'http') ? $img : '../' . $img;
                                ?>
                                    <div class="existing-img-card relative group rounded-xl overflow-hidden border border-slate-300 bg-white shadow-sm">
                                        <input type="hidden" name="existing_images[]" value="<?= htmlspecialchars($img) ?>">
                                        <div class="aspect-[4/3] bg-slate-900 overflow-hidden">
                                            <img src="<?= htmlspecialchars($imgPreview) ?>" alt="Activity photo" class="w-full h-full object-cover">
                                        </div>
                                        <span class="cover-badge absolute top-1.5 left-1.5 px-2 py-0.5 rounded-md bg-emerald-600 text-white text-[10px] font-bold shadow <?= $imgIdx === 0 ? '' : 'hidden' ?>">
                                            Cover
                                        </span>
                                        <div class="p-1.5 flex items-center justify-between gap-1 bg-white border-t border-slate-100">
                                            <button type="button" class="set-cover-btn text-[10px] font-bold text-slate-600 hover:text-emerald-700 px-1.5 py-0.5 rounded hover:bg-emerald-50 transition <?= $imgIdx === 0 ? 'opacity-40 pointer-events-none' : '' ?>" title="Make Cover Photo">
                                                <i class="fa-solid fa-star text-amber-500 mr-0.5"></i> Cover
                                            </button>
                                            <button type="button" class="remove-existing-img-btn text-[10px] font-bold text-red-600 hover:text-white hover:bg-red-600 px-2 py-0.5 rounded transition" title="Remove Photo">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-1">
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Upload Multiple Photos</label>
                            <input type="file" id="activity-files-input" name="activity_files[]" accept="image/*" multiple class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-red-50 file:text-red-700 hover:file:bg-red-100 cursor-pointer">
                            <p class="text-[10px] text-slate-400 mt-1">Hold Ctrl/Cmd (or select multiple on mobile) to upload several photos at once.</p>
                            <div id="new-images-preview" class="grid grid-cols-3 gap-2 mt-2 hidden"></div>
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Or Add Image URLs / Paths (One per line)</label>
                            <textarea name="image_urls" rows="3" placeholder="assets/images/act-wilpattu-hd.jpg&#10;https://example.com/photo2.jpg" 
                                      class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:ring-2 focus:ring-red-500 text-xs font-mono"><?= htmlspecialchars($_POST['image_urls'] ?? '') ?></textarea>
                        </div>
                    </div>
                </div>

                <!-- Descriptions -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Short Card Description (1-2 sentences)</label>
                        <textarea name="short_desc" rows="3" required placeholder="Quick preview on the card..." 
                                  class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-red-500 text-xs font-medium"><?= htmlspecialchars($editItem['short_desc'] ?? '') ?></textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Detailed Description (Displayed in Click Overlay Modal) *</label>
                        <textarea name="full_desc" rows="3" placeholder="Full itinerary, what travelers will see, schedule, recommendations..." 
                                  class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-red-500 text-xs font-medium"><?= htmlspecialchars($editItem['full_desc'] ?? '') ?></textarea>
                    </div>
                </div>

                <!-- Tour Highlights -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Tour Highlights (One per line)</label>
                    <?php 
                        $highlightsStr = isset($editItem['highlights']) && is_array($editItem['highlights']) ? implode("\n", $editItem['highlights']) : "Hotel Pickup & Drop-off Available\nExpert Local English Guide\nSafety Equipment Included\nBottled Water & Refreshments";
                    ?>
                    <textarea name="highlights" rows="3" placeholder="Hotel Pickup & Drop&#10;Local English Guide&#10;Bottled Water" 
                              class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-red-500 text-xs font-mono"><?= htmlspecialchars($highlightsStr) ?></textarea>
                    <p class="text-[11px] text-slate-400 mt-1">Each line renders as a checkmark bullet point inside the activity detail popup.</p>
                </div>

                <!-- WhatsApp Custom Pre-filled Text -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">WhatsApp Custom Inquiry Message</label>
                    <input type="text" name="whatsapp_msg" value="<?= htmlspecialchars($editItem['whatsapp_msg'] ?? 'Hello Tuk Tuk Kalpitiya! I want to book: ' . ($editItem['title'] ?? '')) ?>" 
                           placeholder="Hello! I want to book this tour..." 
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-red-500 text-xs font-medium">
                    <p class="text-[11px] text-slate-400 mt-1">When traveler clicks "Book via WhatsApp", this message is automatically pre-filled in their chat.</p>
                </div>

                <div class="pt-4 flex items-center gap-3">
                    <button type="submit" class="px-6 py-3 rounded-xl bg-red-600 hover:bg-red-700 text-white font-bold text-xs shadow-lg shadow-red-600/30 transition">
                        <i class="fa-solid fa-save mr-1.5"></i> <?= $action === 'edit' ? 'Update Activity' : 'Save & Publish Activity' ?>
                    </button>
                    <a href="activities.php" class="px-5 py-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold text-xs transition">
                        Cancel
                    </a>
                </div>

            </form>
        </div>
    <?php endif; ?>

    <!-- Activities Table -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-bold text-sm text-slate-900 font-heading">Active Tours & Activities (<?= count($activities) ?>)</h3>
            <span class="text-xs text-slate-400">All live on the homepage with click popup overlay</span>
        </div>

        <?php if (empty($activities)): ?>
            <div class="p-10 text-center text-slate-400 text-xs">
                No activities configured yet. Click "Add New Activity" above to create one.
            </div>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 text-slate-500 font-bold uppercase tracking-wider border-b border-slate-100">
                        <tr>
                            <th class="p-4 w-24">Photo</th>
                            <th class="p-4">Activity Title</th>
                            <th class="p-4">Price & Duration</th>
                            <th class="p-4">Short Description</th>
                            <th class="p-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                        <?php foreach ($activities as $act): 
                            $actImages = get_activity_images($act);
                            $img = $actImages[0] ?? '';
                            $imgSrc = str_starts_with($img, 'http') ? $img : '../' . $img;
                            $photoCount = count($actImages);
                        ?>
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="p-4">
                                    <div class="relative w-20 h-14 rounded-xl overflow-hidden bg-slate-900 border border-slate-200 shadow-sm">
                                        <img src="<?= htmlspecialchars($imgSrc) ?>" alt="Activity" class="w-full h-full object-cover">
                                        <span class="absolute top-1 left-1 w-5 h-5 rounded-md <?= $act['badge_bg'] ?? 'bg-red-600' ?> text-white flex items-center justify-center text-[10px]">
                                            <i class="<?= $act['icon'] ?? 'fa-solid fa-compass' ?>"></i>
                                        </span>
                                        <?php if ($photoCount > 1): ?>
                                            <span class="absolute bottom-1 right-1 px-1.5 py-0.5 rounded bg-black/75 text-white text-[9px] font-bold flex items-center gap-0.5">
                                                <i class="fa-regular fa-images"></i> <?= $photoCount ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td class="p-4">
                                    <span class="inline-block px-2 py-0.5 rounded bg-slate-100 text-slate-600 text-[10px] font-bold uppercase mb-1">
                                        <?= htmlspecialchars($act['tag'] ?? 'Tour') ?>
                                    </span>
                                    <h4 class="font-bold text-slate-900 text-sm leading-snug"><?= htmlspecialchars($act['title']) ?></h4>
                                </td>
                                <td class="p-4">
                                    <p class="font-bold text-slate-900 text-xs"><?= htmlspecialchars($act['price'] ?? '') ?></p>
                                    <p class="text-[11px] text-slate-400"><?= htmlspecialchars($act['duration'] ?? '') ?></p>
                                </td>
                                <td class="p-4 max-w-xs text-slate-500 leading-relaxed text-[11px]">
                                    <?= htmlspecialchars($act['short_desc'] ?? '') ?>
                                </td>
                                <td class="p-4 text-right space-x-2 whitespace-nowrap">
                                    <a href="activities.php?action=edit&id=<?= urlencode($act['id']) ?>" class="inline-flex items-center gap-1 px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg font-bold text-xs transition">
                                        <i class="fa-solid fa-pen-to-square"></i> Edit
                                    </a>
                                    <a href="activities.php?action=delete&id=<?= urlencode($act['id']) ?>" onclick="return confirm('Are you sure you want to delete this activity?');" class="inline-flex items-center gap-1 px-3 py-1.5 bg-red-50 hover:bg-red-600 text-red-700 hover:text-white rounded-lg font-bold text-xs transition">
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

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const existingGrid = document.getElementById('existing-images-grid');
    if (existingGrid) {
        const refreshCoverBadges = () => {
            const cards = existingGrid.querySelectorAll('.existing-img-card');
            cards.forEach((card, idx) => {
                const badge = card.querySelector('.cover-badge');
                const coverBtn = card.querySelector('.set-cover-btn');
                if (badge) badge.classList.toggle('hidden', idx !== 0);
                if (coverBtn) {
                    coverBtn.classList.toggle('opacity-40', idx === 0);
                    coverBtn.classList.toggle('pointer-events-none', idx === 0);
                }
            });
        };

        existingGrid.addEventListener('click', (e) => {
            const removeBtn = e.target.closest('.remove-existing-img-btn');
            if (removeBtn) {
                const card = removeBtn.closest('.existing-img-card');
                if (card) {
                    card.remove();
                    refreshCoverBadges();
                }
                return;
            }

            const coverBtn = e.target.closest('.set-cover-btn');
            if (coverBtn) {
                const card = coverBtn.closest('.existing-img-card');
                if (card && existingGrid.firstElementChild !== card) {
                    existingGrid.prepend(card);
                    refreshCoverBadges();
                }
            }
        });
    }

    const fileInput = document.getElementById('activity-files-input');
    const previewContainer = document.getElementById('new-images-preview');
    if (fileInput && previewContainer) {
        fileInput.addEventListener('change', () => {
            previewContainer.innerHTML = '';
            const files = Array.from(fileInput.files || []);
            if (!files.length) {
                previewContainer.classList.add('hidden');
                return;
            }
            previewContainer.classList.remove('hidden');
            files.forEach(file => {
                if (!file.type.startsWith('image/')) return;
                const reader = new FileReader();
                reader.onload = (ev) => {
                    const thumb = document.createElement('div');
                    thumb.className = 'aspect-[4/3] rounded-lg overflow-hidden border border-slate-300 bg-slate-900';
                    thumb.innerHTML = `<img src="${ev.target.result}" alt="Preview" class="w-full h-full object-cover">`;
                    previewContainer.appendChild(thumb);
                };
                reader.readAsDataURL(file);
            });
        });
    }
});
</script>

<?php require_once __DIR__ . '/footer.php'; ?>
