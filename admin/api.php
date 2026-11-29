<?php
// admin/api.php - Admin Control Panel API for St. Francis Day & Boarding Primary School Ntinda
require_once __DIR__ . '/auth.php';
sfAdminSession();
header('Content-Type: application/json; charset=utf-8');

$dataDir = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'data';
if (!is_dir($dataDir)) {
    mkdir($dataDir, 0755, true);
}

function readJsonFile(string $filename): array {
    global $dataDir;
    $path = $dataDir . DIRECTORY_SEPARATOR . $filename;
    if (!file_exists($path)) {
        return [];
    }
    $decoded = json_decode((string) file_get_contents($path), true);
    return is_array($decoded) ? $decoded : [];
}

function writeJsonFile(string $filename, array $data): void {
    global $dataDir;
    $path = $dataDir . DIRECTORY_SEPARATOR . $filename;
    file_put_contents($path, json_encode(array_values($data), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
}

$action = $_GET['action'] ?? $_POST['action'] ?? '';

// Public endpoint for gallery.html to load live albums
if ($action === 'public_gallery') {
    echo json_encode([
        'success' => true,
        'gallery' => readJsonFile('gallery.json'),
    ]);
    exit;
}

// Only verified server-side sessions may access private information.
if (!sfAdminIsAuthenticated()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized. Please sign in.']);
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !sfAdminCheckCsrf($_SERVER['HTTP_X_CSRF_TOKEN'] ?? null)) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Security token expired. Reload the dashboard.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    echo json_encode([
        'success' => true,
        'data'    => [
            'messages'   => readJsonFile('messages.json'),
            'newsletter' => readJsonFile('newsletter.json'),
            'inquiries'  => readJsonFile('inquiries.json'),
            'tours'      => readJsonFile('tours.json'),
            'admissions' => readJsonFile('admissions.json'),
            'gallery'    => readJsonFile('gallery.json'),
        ],
    ]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method Not Allowed']);
    exit;
}

// Parse JSON body if sent as application/json
$rawBody = file_get_contents('php://input');
$jsonBody = [];
if ($rawBody !== false && $rawBody !== '') {
    $parsed = json_decode($rawBody, true);
    if (is_array($parsed)) {
        $jsonBody = $parsed;
    }
}

$action = $jsonBody['action'] ?? $_POST['action'] ?? $action;

switch ($action) {
    // 1. EMAILS & NEWSLETTER
    case 'update_message_status': {
        $id = (string) ($jsonBody['id'] ?? $_POST['id'] ?? '');
        $status = (string) ($jsonBody['status'] ?? $_POST['status'] ?? 'Read');
        $messages = readJsonFile('messages.json');
        foreach ($messages as &$m) {
            if (($m['id'] ?? '') === $id) {
                $m['status'] = $status;
                break;
            }
        }
        unset($m);
        writeJsonFile('messages.json', $messages);
        echo json_encode(['success' => true, 'messages' => $messages]);
        break;
    }

    case 'delete_message': {
        $id = (string) ($jsonBody['id'] ?? $_POST['id'] ?? '');
        $messages = array_filter(readJsonFile('messages.json'), fn($m) => ($m['id'] ?? '') !== $id);
        writeJsonFile('messages.json', $messages);
        echo json_encode(['success' => true, 'messages' => array_values($messages)]);
        break;
    }

    case 'add_subscriber': {
        $email = strtolower(trim((string) ($jsonBody['email'] ?? $_POST['email'] ?? '')));
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Please provide a valid email address.']);
            exit;
        }
        $subs = readJsonFile('newsletter.json');
        foreach ($subs as $s) {
            if (strtolower($s['email'] ?? '') === $email) {
                echo json_encode(['success' => true, 'newsletter' => $subs, 'message' => 'Email already exists in subscriber list.']);
                exit;
            }
        }
        array_unshift($subs, [
            'id'            => uniqid('sub_', true),
            'email'         => $email,
            'subscribed_at' => date('c'),
        ]);
        writeJsonFile('newsletter.json', $subs);
        echo json_encode(['success' => true, 'newsletter' => $subs]);
        break;
    }

    case 'delete_subscriber': {
        $id = (string) ($jsonBody['id'] ?? $_POST['id'] ?? '');
        $email = strtolower((string) ($jsonBody['email'] ?? $_POST['email'] ?? ''));
        $subs = array_filter(readJsonFile('newsletter.json'), function ($s) use ($id, $email) {
            if ($id !== '' && ($s['id'] ?? '') === $id) return false;
            if ($email !== '' && strtolower($s['email'] ?? '') === $email) return false;
            return true;
        });
        writeJsonFile('newsletter.json', $subs);
        echo json_encode(['success' => true, 'newsletter' => array_values($subs)]);
        break;
    }

    // 2. INQUIRIES & TOURS
    case 'update_inquiry_status': {
        $id = (string) ($jsonBody['id'] ?? $_POST['id'] ?? '');
        $status = (string) ($jsonBody['status'] ?? $_POST['status'] ?? 'Contacted');
        $inquiries = readJsonFile('inquiries.json');
        foreach ($inquiries as &$inq) {
            if (($inq['id'] ?? '') === $id) {
                $inq['status'] = $status;
                break;
            }
        }
        unset($inq);
        writeJsonFile('inquiries.json', $inquiries);
        echo json_encode(['success' => true, 'inquiries' => $inquiries]);
        break;
    }

    case 'delete_inquiry': {
        $id = (string) ($jsonBody['id'] ?? $_POST['id'] ?? '');
        $inquiries = array_filter(readJsonFile('inquiries.json'), fn($i) => ($i['id'] ?? '') !== $id);
        writeJsonFile('inquiries.json', $inquiries);
        echo json_encode(['success' => true, 'inquiries' => array_values($inquiries)]);
        break;
    }

    case 'update_tour_status': {
        $id = (string) ($jsonBody['id'] ?? $_POST['id'] ?? '');
        $status = (string) ($jsonBody['status'] ?? $_POST['status'] ?? 'Confirmed');
        $tours = readJsonFile('tours.json');
        foreach ($tours as &$t) {
            if (($t['id'] ?? '') === $id) {
                $t['status'] = $status;
                break;
            }
        }
        unset($t);
        writeJsonFile('tours.json', $tours);
        echo json_encode(['success' => true, 'tours' => $tours]);
        break;
    }

    case 'delete_tour': {
        $id = (string) ($jsonBody['id'] ?? $_POST['id'] ?? '');
        $tours = array_filter(readJsonFile('tours.json'), fn($t) => ($t['id'] ?? '') !== $id);
        writeJsonFile('tours.json', $tours);
        echo json_encode(['success' => true, 'tours' => array_values($tours)]);
        break;
    }

    // 3. GALLERY MANAGEMENT
    case 'upload_gallery_photo': {
        $albumId = trim((string) ($_POST['album_id'] ?? $jsonBody['album_id'] ?? ''));
        $title   = trim((string) ($_POST['title'] ?? $jsonBody['title'] ?? ''));
        $desc    = trim((string) ($_POST['desc'] ?? $jsonBody['desc'] ?? ''));
        $imageUrl = trim((string) ($_POST['image_url'] ?? $jsonBody['image_url'] ?? ''));

        if ($albumId === '' || $title === '') {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Album and photo title are required.']);
            exit;
        }

        // Handle uploaded image file if present
        if (isset($_FILES['photo_file']) && ($_FILES['photo_file']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
            $file = $_FILES['photo_file'];
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
            if (!in_array($ext, $allowed, true)) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Allowed photo formats: JPG, PNG, WEBP, GIF.']);
                exit;
            }
            $allowedMime = [
                'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg',
                'png' => 'image/png', 'webp' => 'image/webp', 'gif' => 'image/gif'
            ];
            $actualMime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
            if ($actualMime !== ($allowedMime[$ext] ?? '')) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Uploaded image type is invalid.']);
                exit;
            }
            if ($file['size'] > 8 * 1024 * 1024) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Image file size must be under 8MB.']);
                exit;
            }
            $galleryUploadDir = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'gallery';
            if (!is_dir($galleryUploadDir)) {
                mkdir($galleryUploadDir, 0755, true);
            }
            $safeName = 'gallery_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            $dest = $galleryUploadDir . DIRECTORY_SEPARATOR . $safeName;
            if (!move_uploaded_file($file['tmp_name'], $dest)) {
                http_response_code(500);
                echo json_encode(['success' => false, 'message' => 'Failed to save uploaded gallery image.']);
                exit;
            }
            $imageUrl = 'uploads/gallery/' . $safeName;
        }

        if ($imageUrl === '') {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Please upload a photo file or provide an image URL/path.']);
            exit;
        }

        $gallery = readJsonFile('gallery.json');
        $found = false;
        foreach ($gallery as &$album) {
            if (($album['id'] ?? '') === $albumId) {
                if (!isset($album['images']) || !is_array($album['images'])) {
                    $album['images'] = [];
                }
                array_unshift($album['images'], [
                    'id'       => 'img_' . bin2hex(random_bytes(4)),
                    'src'      => $imageUrl,
                    'title'    => $title,
                    'desc'     => $desc,
                    'likes'    => 0,
                    'dislikes' => 0,
                    'comments' => [],
                ]);
                if (empty($album['cover'])) {
                    $album['cover'] = $imageUrl;
                }
                $found = true;
                break;
            }
        }
        unset($album);

        if (!$found) {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Selected album not found.']);
            exit;
        }

        writeJsonFile('gallery.json', $gallery);
        echo json_encode(['success' => true, 'gallery' => $gallery, 'uploaded_src' => $imageUrl]);
        break;
    }

    case 'save_gallery': {
        $gallery = $jsonBody['gallery'] ?? null;
        if (!is_array($gallery)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Invalid gallery payload.']);
            exit;
        }
        writeJsonFile('gallery.json', $gallery);
        echo json_encode(['success' => true, 'gallery' => $gallery]);
        break;
    }

    // 4. ADMISSIONS MANAGEMENT
    case 'update_admission': {
        $reference = (string) ($jsonBody['reference'] ?? $_POST['reference'] ?? '');
        $status = (string) ($jsonBody['status'] ?? $_POST['status'] ?? 'Pending Review');
        $adminNotes = (string) ($jsonBody['admin_notes'] ?? $_POST['admin_notes'] ?? '');
        $admissions = readJsonFile('admissions.json');
        foreach ($admissions as &$adm) {
            if (($adm['reference'] ?? '') === $reference) {
                $adm['status'] = $status;
                $adm['admin_notes'] = $adminNotes;
                $adm['updated_at'] = date('c');
                break;
            }
        }
        unset($adm);
        writeJsonFile('admissions.json', $admissions);
        echo json_encode(['success' => true, 'admissions' => $admissions]);
        break;
    }

    case 'delete_admission': {
        $reference = (string) ($jsonBody['reference'] ?? $_POST['reference'] ?? '');
        $admissions = array_filter(readJsonFile('admissions.json'), fn($a) => ($a['reference'] ?? '') !== $reference);
        writeJsonFile('admissions.json', $admissions);
        echo json_encode(['success' => true, 'admissions' => array_values($admissions)]);
        break;
    }

    default:
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Unknown admin action: ' . $action]);
        break;
}

