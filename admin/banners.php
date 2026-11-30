<?php
// admin/banners.php - Banner Slides Management
require_once __DIR__ . '/auth.php';
require_admin_login();

$banners = get_banners();
$action = $_GET['action'] ?? 'list';
$editId = isset($_GET['id']) ? intval($_GET['id']) : null;
$message = '';
$error = '';

// Handle Delete
if ($action === 'delete' && $editId !== null) {
    $filtered = array_values(array_filter($banners, function($b) use ($editId) {
        return (int)($b['id'] ?? 0) !== $editId;
    }));
    save_banners($filtered);
    header('Location: banners.php?msg=deleted');
    exit;
}

// Handle Add / Edit POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title_script = trim($_POST['title_script'] ?? '');
    $title_sub = trim($_POST['title_sub'] ?? '');
    $title_highlight = trim($_POST['title_highlight'] ?? '');
    $taglines_raw = trim($_POST['tagline'] ?? '');
    $button_text = trim($_POST['button_text'] ?? 'Book an Activity');
    $button_link = trim($_POST['button_link'] ?? '#activities');
    $image_url = trim($_POST['image_url'] ?? '');

    $taglines = array_map('trim', explode(',', $taglines_raw));
    $taglines = array_filter($taglines);

    // Handle Image Upload
    $finalImage = $image_url;
    if (isset($_FILES['banner_file']) && $_FILES['banner_file']['error'] === UPLOAD_ERR_OK) {
        $uploaded = handle_image_upload($_FILES['banner_file'], 'banner');
        if ($uploaded) {
            $finalImage = $uploaded;
        }
    }

    if (empty($finalImage)) {
        $error = "Please provide an image URL or upload an image file for the banner slide.";
    } else {
        if ($action === 'edit' && $editId !== null) {
            foreach ($banners as &$b) {
                if ((int)($b['id'] ?? 0) === $editId) {
                    $b['title_script'] = $title_script;
                    $b['title_sub'] = $title_sub;
                    $b['title_highlight'] = $title_highlight;
                    $b['tagline'] = $taglines;
                    $b['button_text'] = $button_text;
                    $b['button_link'] = $button_link;
                    if (!empty($finalImage)) $b['image'] = $finalImage;
                    break;
                }
            }
            save_banners($banners);
            header('Location: banners.php?msg=updated');
            exit;
        } else {
            // New Banner
            $newId = time();
            $newSlide = [
                'id' => $newId,
                'image' => $finalImage,
                'fallback_image' => $finalImage,
                'title_script' => $title_script ?: 'Explore Kalpitiya',
                'title_sub' => $title_sub ?: '& Beyond by',
                'title_highlight' => $title_highlight ?: 'Tuk Tuk',
                'tagline' => !empty($taglines) ? $taglines : ['Safari', 'Ocean Adventure', 'Lagoon Tours'],
                'button_text' => $button_text,
                'button_link' => $button_link,
                'tuktuk_badge' => 'assets/images/hero-tuktuk.jpg'
            ];
            $banners[] = $newSlide;
            save_banners($banners);
            header('Location: banners.php?msg=added');
            exit;
        }
    }
}

// Find item for editing
$editItem = null;
if ($action === 'edit' && $editId !== null) {
    foreach ($banners as $b) {
        if ((int)($b['id'] ?? 0) === $editId) {
            $editItem = $b;
            break;
        }
    }
}

$pageTitle = 'Manage Banner Slides';
require_once __DIR__ . '/header.php';
?>

<div class="space-y-6">

    <!-- Header bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-200">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 font-heading">Hero Banner Slides</h1>
            <p class="text-xs text-slate-500">Add and manage background images & animated text for your homepage banner carousel</p>
        </div>
        <div>
            <?php if ($action === 'list'): ?>
                <a href="banners.php?action=new" class="inline-flex items-center gap-2 px-5 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-xl text-xs font-bold transition shadow-md">
                    <i class="fa-solid fa-plus"></i> Add New Slide
                </a>
            <?php else: ?>
                <a href="banners.php" class="inline-flex items-center gap-2 px-4 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 rounded-xl text-xs font-bold transition">
                    <i class="fa-solid fa-arrow-left"></i> Back to Slides List
                </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Alert Messages -->
    <?php if (isset($_GET['msg'])): ?>
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-2">
            <i class="fa-solid fa-check-circle text-emerald-600 text-base"></i>
            <span>Banner slide has been successfully <?= htmlspecialchars($_GET['msg']) ?>!</span>
        </div>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs font-semibold flex items-center gap-2">
            <i class="fa-solid fa-circle-exclamation text-base"></i>
            <span><?= htmlspecialchars($error) ?></span>
        </div>
    <?php endif; ?>

    <!-- Form: Add or Edit Slide -->
    <?php if ($action === 'new' || ($action === 'edit' && $editItem)): ?>
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8 max-w-3xl">
            <h2 class="text-lg font-bold text-slate-900 font-heading mb-6 flex items-center gap-2">
                <i class="fa-solid fa-image text-red-600"></i>
                <?= $action === 'edit' ? 'Edit Banner Slide' : 'Add New Banner Slide' ?>
            </h2>

            <form method="POST" enctype="multipart/form-data" class="space-y-6">
                
                <!-- Image Upload & URL Options -->
                <div class="space-y-3 p-4 rounded-xl bg-slate-50 border border-slate-200">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700">Slide Background Image *</label>
                    
                    <?php if (!empty($editItem['image'])): ?>
                        <div class="flex items-center gap-4 mb-2">
                            <img src="../<?= htmlspecialchars($editItem['image']) ?>" alt="Current preview" class="w-32 h-18 object-cover rounded-lg border border-slate-300 shadow-sm" onerror="this.src='<?= htmlspecialchars($editItem['image']) ?>';">
                            <span class="text-xs text-slate-500">Current slide image</span>
                        </div>
                    <?php endif; ?>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Option A: Upload from Computer</label>
                            <input type="file" name="banner_file" accept="image/*" class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-red-50 file:text-red-700 hover:file:bg-red-100 cursor-pointer">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Option B: Or Enter Image URL / Path</label>
                            <input type="text" name="image_url" value="<?= htmlspecialchars($editItem['image'] ?? '') ?>" placeholder="assets/images/hero-bg.jpg or https://..." 
                                   class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:ring-2 focus:ring-red-500 text-xs">
                        </div>
                    </div>
                </div>

                <!-- Titles -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Script Title (Line 1)</label>
                        <input type="text" name="title_script" value="<?= htmlspecialchars($editItem['title_script'] ?? 'Explore Kalpitiya') ?>" required placeholder="Explore Kalpitiya" 
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-red-500 text-xs font-medium">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Subtitle (Line 2 Prefix)</label>
                        <input type="text" name="title_sub" value="<?= htmlspecialchars($editItem['title_sub'] ?? '& Beyond by') ?>" required placeholder="& Beyond by" 
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-red-500 text-xs font-medium">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Highlight Word (Gold)</label>
                        <input type="text" name="title_highlight" value="<?= htmlspecialchars($editItem['title_highlight'] ?? 'Tuk Tuk') ?>" required placeholder="Tuk Tuk" 
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-red-500 text-xs font-medium">
                    </div>
                </div>

                <!-- Tagline Pills -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Category Taglines (comma separated)</label>
                    <?php 
                        $taglineStr = isset($editItem['tagline']) && is_array($editItem['tagline']) ? implode(', ', $editItem['tagline']) : 'Safari, Ocean Adventure, Lagoon Tours, Island Camping, Round Tours';
                    ?>
                    <input type="text" name="tagline" value="<?= htmlspecialchars($taglineStr) ?>" placeholder="Safari, Ocean Adventure, Lagoon Tours, Island Camping" 
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-red-500 text-xs font-medium">
                    <p class="text-[11px] text-slate-400 mt-1">Separate tags with commas. They display as floating tags in the banner.</p>
                </div>

                <!-- CTA Button -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Button Text</label>
                        <input type="text" name="button_text" value="<?= htmlspecialchars($editItem['button_text'] ?? 'Book an Activity') ?>" placeholder="Book an Activity" 
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-red-500 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Button Link</label>
                        <input type="text" name="button_link" value="<?= htmlspecialchars($editItem['button_link'] ?? '#activities') ?>" placeholder="#activities or https://..." 
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-red-500 text-xs">
                    </div>
                </div>

                <div class="pt-4 flex items-center gap-3">
                    <button type="submit" class="px-6 py-3 rounded-xl bg-red-600 hover:bg-red-700 text-white font-bold text-xs shadow-lg shadow-red-600/30 transition">
                        <i class="fa-solid fa-save mr-1.5"></i> <?= $action === 'edit' ? 'Update Slide' : 'Publish Banner Slide' ?>
                    </button>
                    <a href="banners.php" class="px-5 py-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold text-xs transition">
                        Cancel
                    </a>
                </div>

            </form>
        </div>
    <?php endif; ?>

    <!-- Slides List Table -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-bold text-sm text-slate-900 font-heading">Active Carousel Slides (<?= count($banners) ?>)</h3>
            <span class="text-xs text-slate-400">Slides swap automatically every 5 seconds</span>
        </div>

        <?php if (empty($banners)): ?>
            <div class="p-10 text-center text-slate-400 text-xs">
                No banner slides currently configured. Click "Add New Slide" above to create one.
            </div>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 text-slate-500 font-bold uppercase tracking-wider border-b border-slate-100">
                        <tr>
                            <th class="p-4 w-28">Preview</th>
                            <th class="p-4">Banner Headlines</th>
                            <th class="p-4">Category Taglines</th>
                            <th class="p-4">Action Button</th>
                            <th class="p-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                        <?php foreach ($banners as $idx => $slide): 
                            $imgSrc = str_starts_with($slide['image'], 'http') ? $slide['image'] : '../' . $slide['image'];
                        ?>
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="p-4">
                                    <div class="w-24 h-16 rounded-xl overflow-hidden bg-slate-900 border border-slate-200 shadow-sm">
                                        <img src="<?= htmlspecialchars($imgSrc) ?>" alt="Banner slide" class="w-full h-full object-cover">
                                    </div>
                                </td>
                                <td class="p-4">
                                    <h4 class="font-bold text-slate-900 text-sm"><?= htmlspecialchars($slide['title_script'] ?? '') ?></h4>
                                    <p class="text-slate-500 text-xs">
                                        <?= htmlspecialchars($slide['title_sub'] ?? '') ?> 
                                        <span class="font-bold text-red-600"><?= htmlspecialchars($slide['title_highlight'] ?? '') ?></span>
                                    </p>
                                </td>
                                <td class="p-4">
                                    <div class="flex flex-wrap gap-1">
                                        <?php if (isset($slide['tagline']) && is_array($slide['tagline'])): ?>
                                            <?php foreach ($slide['tagline'] as $t): ?>
                                                <span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-600 text-[10px] font-semibold">
                                                    <?= htmlspecialchars($t) ?>
                                                </span>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td class="p-4">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-red-50 text-red-700 font-bold text-[11px]">
                                        <?= htmlspecialchars($slide['button_text'] ?? 'Book an Activity') ?>
                                    </span>
                                </td>
                                <td class="p-4 text-right space-x-2">
                                    <a href="banners.php?action=edit&id=<?= $slide['id'] ?? $idx ?>" class="inline-flex items-center gap-1 px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg font-bold text-xs transition">
                                        <i class="fa-solid fa-pen-to-square"></i> Edit
                                    </a>
                                    <a href="banners.php?action=delete&id=<?= $slide['id'] ?? $idx ?>" onclick="return confirm('Are you sure you want to delete this banner slide?');" class="inline-flex items-center gap-1 px-3 py-1.5 bg-red-50 hover:bg-red-600 text-red-700 hover:text-white rounded-lg font-bold text-xs transition">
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

<?php require_once __DIR__ . '/footer.php'; ?>
