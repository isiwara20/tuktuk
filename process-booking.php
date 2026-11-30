<?php
header('Content-Type: application/json');
require_once __DIR__ . '/includes/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
    exit;
}

$getPost = function($key) {
    $val = filter_input(INPUT_POST, $key, FILTER_DEFAULT);
    if ($val === null && isset($_POST[$key])) {
        $val = $_POST[$key];
    }
    return is_string($val) ? htmlspecialchars(trim($val), ENT_QUOTES, 'UTF-8') : '';
};

$name = $getPost('name');
$phone = $getPost('phone');
$email = filter_var($getPost('email'), FILTER_SANITIZE_EMAIL);
$activity = $getPost('activity');
$date = $getPost('date');
$guests = $getPost('guests');
$notes = $getPost('notes');

if (empty($name) || empty($phone) || empty($activity)) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Please fill in your name, contact phone number, and selected activity.'
    ]);
    exit;
}

// Prepare booking record
$booking = [
    'id' => uniqid('BK_'),
    'timestamp' => date('Y-m-d H:i:s'),
    'name' => $name,
    'phone' => $phone,
    'email' => $email,
    'activity' => $activity,
    'date' => $date ?: 'To be confirmed',
    'guests' => $guests ?: '1',
    'notes' => $notes,
];

// Save to local bookings log file
$bookingsFile = __DIR__ . '/bookings.json';
$existingBookings = [];
if (file_exists($bookingsFile)) {
    $existingBookings = json_decode(file_get_contents($bookingsFile), true) ?: [];
}
array_unshift($existingBookings, $booking);
file_put_contents($bookingsFile, json_encode($existingBookings, JSON_PRETTY_PRINT));

// Build WhatsApp Direct Message
$whatsappMsg = "Hello Tuk Tuk Kalpitiya! 🛺\n";
$whatsappMsg .= "I would like to book a tour:\n\n";
$whatsappMsg .= "*Activity:* " . $activity . "\n";
$whatsappMsg .= "*Name:* " . $name . "\n";
$whatsappMsg .= "*Phone:* " . $phone . "\n";
if (!empty($date)) $whatsappMsg .= "*Preferred Date:* " . $date . "\n";
if (!empty($guests)) $whatsappMsg .= "*Number of Guests:* " . $guests . "\n";
if (!empty($notes)) $whatsappMsg .= "*Special Notes:* " . $notes . "\n";

$whatsappUrl = "https://wa.me/" . SITE_WHATSAPP . "?text=" . urlencode($whatsappMsg);

echo json_encode([
    'status' => 'success',
    'message' => "Thank you {$name}! Your booking request for {$activity} has been logged. Redirecting you to WhatsApp to confirm instantly...",
    'whatsapp_url' => $whatsappUrl
]);
exit;
