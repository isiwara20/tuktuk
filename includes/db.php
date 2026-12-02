<?php
// includes/db.php - JSON Data Management Layer

define('DATA_DIR', __DIR__ . '/../data');
define('UPLOAD_DIR', __DIR__ . '/../assets/uploads');

// Ensure directories exist
if (!is_dir(DATA_DIR)) {
    @mkdir(DATA_DIR, 0777, true);
}
if (!is_dir(UPLOAD_DIR)) {
    @mkdir(UPLOAD_DIR, 0777, true);
}

/**
 * Read JSON file helper
 */
function read_json_data($filename, $default = []) {
    $filePath = DATA_DIR . '/' . $filename;
    if (!file_exists($filePath)) {
        write_json_data($filename, $default);
        return $default;
    }
    $content = file_get_contents($filePath);
    $data = json_decode($content, true);
    return is_array($data) ? $data : $default;
}

/**
 * Write JSON file helper
 */
function write_json_data($filename, $data) {
    $filePath = DATA_DIR . '/' . $filename;
    return file_put_contents($filePath, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
}

// Banners
function get_banners() {
    return read_json_data('banners.json', []);
}

function save_banners($banners) {
    return write_json_data('banners.json', $banners);
}

// Activities
function get_activities() {
    return read_json_data('activities.json', []);
}

function save_activities($activities) {
    return write_json_data('activities.json', $activities);
}

// Testimonials
function get_testimonials($status = null) {
    $all = read_json_data('testimonials.json', []);
    if ($status === null) {
        return $all;
    }
    return array_values(array_filter($all, function($t) use ($status) {
        return isset($t['status']) && $t['status'] === $status;
    }));
}

function save_testimonials($testimonials) {
    return write_json_data('testimonials.json', $testimonials);
}

/**
 * Handle File Upload
 */
function handle_image_upload($file, $prefix = 'img') {
    if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
        return null;
    }

    $allowedTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if (!in_array($mime, $allowedTypes)) {
        return null;
    }

    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $safeName = $prefix . '_' . time() . '_' . rand(1000, 9999) . '.' . strtolower($ext);
    $targetPath = UPLOAD_DIR . '/' . $safeName;

    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
        return 'assets/uploads/' . $safeName;
    }

    return null;
}

/**
 * Handle multiple file uploads from an <input type="file" multiple> field.
 * Returns an array of successfully uploaded relative paths.
 */
function handle_multi_image_upload($files, $prefix = 'img') {
    $uploaded = [];
    if (!isset($files['name']) || !is_array($files['name'])) {
        return $uploaded;
    }

    $count = count($files['name']);
    for ($i = 0; $i < $count; $i++) {
        if (($files['error'][$i] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            continue;
        }
        $singleFile = [
            'name' => $files['name'][$i],
            'type' => $files['type'][$i] ?? '',
            'tmp_name' => $files['tmp_name'][$i],
            'error' => $files['error'][$i],
            'size' => $files['size'][$i] ?? 0,
        ];
        $path = handle_image_upload($singleFile, $prefix);
        if ($path) {
            $uploaded[] = $path;
        }
    }

    return $uploaded;
}

/**
 * Return normalized unique list of images for an activity record.
 */
function get_activity_images($activity) {
    $images = [];
    if (!empty($activity['images']) && is_array($activity['images'])) {
        foreach ($activity['images'] as $img) {
            $img = trim((string)$img);
            if ($img !== '' && !in_array($img, $images, true)) {
                $images[] = $img;
            }
        }
    }
    if (empty($images)) {
        $fallback = !empty($activity['local_image']) ? $activity['local_image'] : ($activity['image'] ?? '');
        $fallback = trim((string)$fallback);
        if ($fallback !== '') {
            $images[] = $fallback;
        }
    }
    return $images;
}
