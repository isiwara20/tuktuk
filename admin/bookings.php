<?php
// admin/bookings.php - Customer Booking Inquiries
require_once __DIR__ . '/auth.php';
require_admin_login();

$bookingsFile = __DIR__ . '/../bookings.json';
$bookings = file_exists($bookingsFile) ? (json_decode(file_get_contents($bookingsFile), true) ?: []) : [];

// Handle Delete
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $delId = $_GET['id'];
    $bookings = array_values(array_filter($bookings, fn($b) => ($b['id'] ?? '') !== $delId));
    file_put_contents($bookingsFile, json_encode($bookings, JSON_PRETTY_PRINT));
    header('Location: bookings.php?msg=deleted');
    exit;
}

$pageTitle = 'Booking Inquiries';
require_once __DIR__ . '/header.php';
?>

<div class="space-y-6">

    <!-- Header bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-200">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 font-heading">Booking Inquiries</h1>
            <p class="text-xs text-slate-500">Inquiries received from the online booking form with instant WhatsApp contact</p>
        </div>
        <div>
            <span class="px-3.5 py-1.5 rounded-full bg-slate-900 text-white font-bold text-xs">
                Total Inquiries: <?= count($bookings) ?>
            </span>
        </div>
    </div>

    <!-- Alert Messages -->
    <?php if (isset($_GET['msg'])): ?>
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-2">
            <i class="fa-solid fa-check-circle text-emerald-600 text-base"></i>
            <span>Booking inquiry has been removed!</span>
        </div>
    <?php endif; ?>

    <!-- Bookings Table -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <?php if (empty($bookings)): ?>
            <div class="p-12 text-center text-slate-400 text-xs">
                <i class="fa-regular fa-calendar-xmark text-4xl mb-3 block text-slate-300"></i>
                <p class="font-bold text-slate-700 text-sm">No bookings recorded yet</p>
                <p class="mt-1">When users book an activity via the website form, their details will be logged here.</p>
            </div>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 text-slate-500 font-bold uppercase tracking-wider border-b border-slate-100">
                        <tr>
                            <th class="p-4">Date / Time</th>
                            <th class="p-4">Customer Details</th>
                            <th class="p-4">Requested Activity</th>
                            <th class="p-4">Tour Date & Guests</th>
                            <th class="p-4">Notes / Hotel</th>
                            <th class="p-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                        <?php foreach ($bookings as $b): 
                            $cleanPhone = preg_replace('/[^0-9]/', '', $b['phone'] ?? '');
                            $whatsappText = urlencode("Hello " . ($b['name'] ?? 'there') . "! Thank you for reaching out to Tuk Tuk Kalpitiya regarding your booking for " . ($b['activity'] ?? 'our tour') . ".");
                            $waUrl = "https://wa.me/" . $cleanPhone . "?text=" . $whatsappText;
                        ?>
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="p-4 text-slate-400 whitespace-nowrap">
                                    <span class="block font-semibold text-slate-600"><?= htmlspecialchars(substr($b['timestamp'] ?? '', 0, 10)) ?></span>
                                    <span class="text-[10px]"><?= htmlspecialchars(substr($b['timestamp'] ?? '', 11, 5)) ?></span>
                                </td>
                                <td class="p-4">
                                    <h4 class="font-bold text-slate-900 text-sm"><?= htmlspecialchars($b['name'] ?? 'Guest') ?></h4>
                                    <p class="text-slate-500"><?= htmlspecialchars($b['phone'] ?? '') ?></p>
                                    <?php if (!empty($b['email'])): ?>
                                        <p class="text-slate-400 text-[11px]"><?= htmlspecialchars($b['email']) ?></p>
                                    <?php endif; ?>
                                </td>
                                <td class="p-4">
                                    <span class="inline-block px-3 py-1 rounded-lg bg-red-50 text-red-700 font-bold text-xs">
                                        <?= htmlspecialchars($b['activity'] ?? 'Tour') ?>
                                    </span>
                                </td>
                                <td class="p-4 whitespace-nowrap">
                                    <p class="font-semibold text-slate-800"><i class="fa-regular fa-calendar mr-1 text-slate-400"></i> <?= htmlspecialchars($b['date'] ?? 'TBD') ?></p>
                                    <p class="text-slate-500 text-[11px]"><i class="fa-solid fa-users mr-1 text-slate-400"></i> <?= htmlspecialchars($b['guests'] ?? '1') ?> Person(s)</p>
                                </td>
                                <td class="p-4 max-w-xs text-slate-500 text-[11px] leading-relaxed">
                                    <?= htmlspecialchars($b['notes'] ?? 'None') ?>
                                </td>
                                <td class="p-4 text-right space-x-2 whitespace-nowrap">
                                    <?php if (!empty($cleanPhone)): ?>
                                        <a href="<?= $waUrl ?>" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg font-bold text-xs transition shadow-sm">
                                            <i class="fa-brands fa-whatsapp"></i> WhatsApp
                                        </a>
                                    <?php endif; ?>
                                    <a href="bookings.php?action=delete&id=<?= urlencode($b['id'] ?? '') ?>" onclick="return confirm('Delete this booking inquiry?');" class="inline-flex items-center gap-1 px-3 py-1.5 bg-red-50 hover:bg-red-600 text-red-600 hover:text-white rounded-lg font-bold text-xs transition">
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
