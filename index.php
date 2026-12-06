<?php
/* CODEX_FILENAME_GUARD_V1 */
if (\basename(__FILE__) !== 'index.php') { \http_response_code(404); exit; }
/* CODEX_FILENAME_GUARD_END_V1 */
// ============================================
// КОНФИГУРАЦИЯ
// ============================================
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('upload_max_filesize', '20M');
ini_set('post_max_size', '20M');
ini_set('max_file_uploads', '20');

// Данные БД
require_once __DIR__ . '/config.php';



// Telegram - ВАШ ЛИЧНЫЙ CHAT_ID


// Контакты
define('SITE_PHONE', '89320140348');
define('SITE_PHONE_FORMATTED', '8 (932) 014-03-48');
define('SITE_WHATSAPP', 'https://wa.me/89320140348');
define('SITE_TELEGRAM', 'https://t.me/kailevZ');
define('SITE_EMAIL', 'info@avtokai.ru');
define('SITE_MAXIM', 'https://max.ru/u/f9LHodD0cOLDI3-n5e44BRKFa3eDm405koc5Wq5wysOI6zzTcEuGQwd5HWw');

// Папка для фото
define('UPLOAD_DIR', __DIR__ . '/uploads/');


// ============================================
// ПОДГРУЖАЕМ SEO ДАННЫЕ ИЗ JSON
// ============================================
$seoDataFile = __DIR__ . '/seo_data.json';
$seoData = [];

if (file_exists($seoDataFile)) {
    $content = file_get_contents($seoDataFile);
    $seoData = json_decode($content, true);
    if (!is_array($seoData)) $seoData = [];
}

// ============================================
// ОПРЕДЕЛЯЕМ СТАНЦИЮ ИЗ GET-ПАРАМЕТРА
// ============================================
if (isset($_GET['spb']) && !is_string($_GET['spb'])) {
    http_response_code(400);
    header('Content-Type: text/plain; charset=UTF-8');
    exit('Некорректный параметр района.');
}
$currentStation = isset($_GET['spb']) ? trim($_GET['spb']) : '';
$currentSlug = $currentStation;

// Если есть параметр, ищем в данных
if (!empty($currentSlug) && isset($seoData[$currentSlug])) {
    $seo = $seoData[$currentSlug];
    $pageTitle = $seo['title'] ?? 'Автокай — Срочный выкуп авто в Санкт-Петербурге, деньги сразу за 30 минут';
    $pageDescription = $seo['description'] ?? 'Срочный выкуп автомобилей в СПб. Деньги за 30 минут. Любое состояние. Бесплатный эвакуатор. Оценка онлайн. Звоните 8 (932) 014-03-48!';
    $pageH1 = $seo['h1'] ?? 'ВЫКУПИМ АВТО ДО 95% РЫНОЧНОЙ ЦЕНЫ';
    $pageText = $seo['text'] ?? '';
    $stationName = $seo['station_name'] ?? $currentSlug;
    $isStationPage = true;
} else {
    // Страница по умолчанию (главная)
    $pageTitle = 'Автокай — Срочный выкуп авто в Санкт-Петербурге, деньги сразу за 30 минут';
    $pageDescription = 'Срочный выкуп автомобилей в СПб. Деньги за 30 минут. Любое состояние. Бесплатный эвакуатор. Оценка онлайн. Звоните 8 (932) 014-03-48!';
    $pageH1 = 'ВЫКУПИМ АВТО ДО 95% РЫНОЧНОЙ ЦЕНЫ';
    $pageText = '';
    $stationName = 'Санкт-Петербург';
    $isStationPage = false;
}

// Если станция не найдена в JSON, показываем главную
if (!empty($currentSlug) && !isset($seoData[$currentSlug])) {
    $pageTitle = 'Автокай — Срочный выкуп авто в Санкт-Петербурге, деньги сразу за 30 минут';
    $pageDescription = 'Срочный выкуп автомобилей в СПб. Деньги за 30 минут. Любое состояние. Бесплатный эвакуатор. Оценка онлайн. Звоните 8 (932) 014-03-48!';
    $pageH1 = 'ВЫКУПИМ АВТО ДО 95% РЫНОЧНОЙ ЦЕНЫ';
    $pageText = '';
    $stationName = 'Санкт-Петербург';
    $isStationPage = false;
}

// ============================================
// ПОДКЛЮЧЕНИЕ К БД
// ============================================
try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // ТАБЛИЦА ЗАЯВОК
    $pdo->exec("CREATE TABLE IF NOT EXISTS orders (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        phone VARCHAR(50) NOT NULL,
        car_brand VARCHAR(255),
        car_year VARCHAR(50),
        car_mileage VARCHAR(50),
        car_condition VARCHAR(50),
        status ENUM('new','processing','completed','cancelled') DEFAULT 'new',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    
    // ТАБЛИЦА ДЛЯ ФОТО
    $pdo->exec("CREATE TABLE IF NOT EXISTS order_photos (
        id INT AUTO_INCREMENT PRIMARY KEY,
        order_id INT NOT NULL,
        photo_path VARCHAR(500) NOT NULL,
        photo_original_name VARCHAR(500),
        photo_size INT,
        telegram_photo_id VARCHAR(255),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    
    // ТАБЛИЦА АДМИНОВ
    $pdo->exec("CREATE TABLE IF NOT EXISTS admins (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(255) UNIQUE NOT NULL,
        password_hash VARCHAR(255) NOT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    

} catch(PDOException $e) {
    $sqlState = strtoupper((string)$e->getCode());
    if (!preg_match('/^[0-9A-Z]{5}$/D', $sqlState)) $sqlState = 'unknown';
    error_log('database_initialization_failed sqlstate=' . $sqlState);
    http_response_code(503);
    $unavailableMessage = 'Сервис временно недоступен. Позвоните нам или попробуйте позже.';
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode(['success' => false, 'accepted' => false, 'message' => $unavailableMessage], JSON_UNESCAPED_UNICODE);
    } else {
        header('Content-Type: text/plain; charset=UTF-8');
        echo $unavailableMessage;
    }
    exit;
}

// ============================================
// ФУНКЦИИ ДЛЯ ФОТО
// ============================================
function compressImage($source, $destination, $maxWidth = 1600, $quality = 85) {
    $image = null;
    $newImage = null;
    try {
        $info = @getimagesize($source);
        $allowedMimes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
        if (!is_array($info) || !isset($info[0], $info[1], $info['mime'])
            || !is_int($info[0]) || !is_int($info[1])
            || $info[0] < 1 || $info[1] < 1
            || $info[0] > 30000 || $info[1] > 30000
            || !in_array($info['mime'], $allowedMimes, true)) return false;
        $width = $info[0];
        $height = $info[1];
        // Compare before multiplying, including on a 32-bit PHP build.
        if ($height > intdiv(80000000, $width)) return false;
        $maxWidth = (int)$maxWidth;
        if ($maxWidth < 1 || $maxWidth > 30000) return false;
        $targetWidth = min($width, $maxWidth);
        $targetHeight = $width > $maxWidth ? max(1, (int)floor($height * ($maxWidth / $width))) : $height;
        $sourcePixels = $width * $height;
        $targetPixels = $width > $maxWidth ? $targetWidth * $targetHeight : 0;
        // Budget GD/decode working memory before allocating either raster.
        // Keep 16 MiB for the request; estimate 6 bytes per source/resample pixel.
        $rawMemoryLimit = trim((string)ini_get('memory_limit'));
        if ($rawMemoryLimit !== '-1') {
            if (!preg_match('/^([0-9]+)\s*([KMG]?)$/iD', $rawMemoryLimit, $memoryParts)) return false;
            $memoryLimit = (int)$memoryParts[1];
            $memoryPower = ['' => 0, 'K' => 1, 'M' => 2, 'G' => 3][strtoupper($memoryParts[2])];
            for ($power = 0; $power < $memoryPower; $power++) {
                if ($memoryLimit > intdiv(PHP_INT_MAX, 1024)) { $memoryLimit = PHP_INT_MAX; break; }
                $memoryLimit *= 1024;
            }
            $available = $memoryLimit - memory_get_usage(true);
            $reserve = 16 * 1024 * 1024;
            if ($available <= $reserve) return false;
            $available -= $reserve;
            if ($sourcePixels > intdiv($available, 6)) return false;
            $available -= $sourcePixels * 6;
            if ($targetPixels > intdiv($available, 6)) return false;
        }
        switch ($info['mime']) {
            case 'image/jpeg': $image = @imagecreatefromjpeg($source); break;
            case 'image/png': $image = @imagecreatefrompng($source); break;
            case 'image/webp': $image = @imagecreatefromwebp($source); break;
            case 'image/gif': $image = @imagecreatefromgif($source); break;
        }
        if (!$image) return false;
        if ($info['mime'] === 'image/png') {
            if (!imagealphablending($image, false) || !imagesavealpha($image, true)) return false;
        }
        if ($width > $maxWidth) {
            $newImage = @imagecreatetruecolor($targetWidth, $targetHeight);
            if (!$newImage) return false;
            if ($info['mime'] === 'image/png') {
                if (!imagealphablending($newImage, false) || !imagesavealpha($newImage, true)) return false;
                $transparent = imagecolorallocatealpha($newImage, 255, 255, 255, 127);
                if ($transparent === false || !imagefilledrectangle($newImage, 0, 0, $targetWidth, $targetHeight, $transparent)) return false;
            }
            if (!imagecopyresampled($newImage, $image, 0, 0, 0, 0, $targetWidth, $targetHeight, $width, $height)) return false;
            imagedestroy($image);
            $image = $newImage;
            $newImage = null;
        }
        switch ($info['mime']) {
            case 'image/jpeg': return @imagejpeg($image, $destination, $quality);
            case 'image/png': return @imagepng($image, $destination, 8);
            case 'image/webp': return @imagewebp($image, $destination, $quality);
            case 'image/gif': return @imagegif($image, $destination);
        }
        return false;
    } catch (\Throwable $error) {
        return false;
    } finally {
        if ($newImage !== null && $newImage !== false) imagedestroy($newImage);
        if ($image !== null && $image !== false) imagedestroy($image);
    }
}

function handlePhotoUpload($file, $orderId, $fileIndex = 0) {
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'error' => 'Ошибка загрузки'];
    }
    
    if ($file['size'] > 20 * 1024 * 1024) {
        return ['success' => false, 'error' => 'Фото больше 20MB'];
    }
    
    $allowed = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
    if (!in_array($file['type'], $allowed)) {
        return ['success' => false, 'error' => 'Только JPG, PNG, WEBP, GIF'];
    }
    
    if (!file_exists(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0755, true);
    }
    
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = 'order_' . $orderId . '_' . time() . '_' . bin2hex(random_bytes(8)) . '.' . $ext;
    $filepath = UPLOAD_DIR . $filename;
    $webpath = 'uploads/' . $filename;
    
    if (!compressImage($file['tmp_name'], $filepath, 1600, 85)) {
        return ['success' => false, 'error' => 'Не удалось прочитать фотографию. Выберите исправный файл JPG, PNG, WEBP или GIF.'];
    }
    
    return [
        'success' => true,
        'path' => $webpath,
        'full_path' => $filepath,
        'size' => filesize($filepath),
        'original_name' => $file['name']
    ];
}

// ============================================
// ФУНКЦИИ TELEGRAM
// ============================================
// LEAD_DELIVERY_BEGIN
class LeadValidationException extends \RuntimeException {}

function telegramDeliveryResult($reason = 'transport_error') {
    return ['ok' => false, 'reason' => $reason, 'http_code' => 0,
        'curl_errno' => 0, 'error_code' => 0, 'photo_id' => null];
}

function performTelegramRequest($method, $fields) {
    $result = telegramDeliveryResult();
    if (TELEGRAM_BOT_TOKEN === '' || TELEGRAM_CHAT_ID === '') return $result;
    $ch = null;
    try {
        if (!in_array($method, ['sendMessage', 'sendPhoto'], true)) return $result;
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://api.telegram.org/bot' . TELEGRAM_BOT_TOKEN . '/' . $method);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $method === 'sendPhoto' ? $fields : http_build_query($fields));
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
        curl_setopt($ch, CURLOPT_TIMEOUT, $method === 'sendPhoto' ? 15 : 10);
        $response = curl_exec($ch);
        $result['curl_errno'] = max(0, (int)curl_errno($ch));
        $result['http_code'] = max(0, (int)curl_getinfo($ch, CURLINFO_HTTP_CODE));
        if ($response === false || $result['curl_errno'] !== 0) return $result;
        $data = is_string($response) ? json_decode($response, true) : null;
        if (!is_array($data)) {
            $result['reason'] = 'invalid_json';
            return $result;
        }
        $result['error_code'] = isset($data['error_code']) && is_int($data['error_code']) ? max(0, $data['error_code']) : 0;
        if ($result['http_code'] !== 200) {
            $result['reason'] = 'http_error';
            return $result;
        }
        if (($data['ok'] ?? null) !== true) {
            $result['reason'] = 'telegram_rejected';
            return $result;
        }
        if ($method === 'sendPhoto') {
            $photoId = $data['result']['photo'][0]['file_id'] ?? null;
            if (!is_string($photoId) || $photoId === '' || strlen($photoId) > 512) {
                $result['reason'] = 'invalid_photo_response';
                return $result;
            }
            $result['photo_id'] = $photoId;
        }
        $result['ok'] = true;
        $result['reason'] = 'delivered';
        return $result;
    } catch (\Throwable $error) {
        $result['reason'] = 'transport_exception';
        return $result;
    } finally {
        if ($ch !== null && $ch !== false) curl_close($ch);
    }
}

function sendToTelegram($text) {
    return performTelegramRequest('sendMessage', ['chat_id' => TELEGRAM_CHAT_ID,
        'text' => $text, 'parse_mode' => 'HTML', 'disable_web_page_preview' => true]);
}

function sendPhotoToTelegram($filePath, $caption) {
    try {
        return performTelegramRequest('sendPhoto', ['chat_id' => TELEGRAM_CHAT_ID,
            'caption' => $caption, 'parse_mode' => 'HTML', 'photo' => new CURLFile($filePath)]);
    } catch (\Throwable $error) {
        return telegramDeliveryResult('transport_exception');
    }
}

// Diagnostics contain only internal IDs and bounded machine codes, never contacts,
// messages, paths, response bodies, bot credentials, or Telegram request URLs.
function logLeadDelivery($formType, $orderId, $stage, $result) {
    $reasons = ['accepted', 'delivered', 'transport_error', 'transport_exception',
        'invalid_json', 'http_error', 'telegram_rejected', 'invalid_photo_response',
        'storage_failed', 'post_acceptance_error', 'receipt_write_failed',
        'legacy_submission', 'receipt_payload_mismatch', 'photo_metadata_failed', 'notification_pending', 'audit_write_failed', 'upload_cleanup_failed'];
    $stages = ['accepted', 'message', 'first_photo', 'photo', 'text_fallback',
        'receipt', 'storage', 'post_acceptance', 'photo_metadata', 'delivery_complete', 'audit', 'cleanup'];
    $record = ['order_id' => max(0, (int)$orderId),
        'form_type' => in_array($formType, ['submit_order', 'submit_callback'], true) ? $formType : 'unknown',
        'stage' => in_array($stage, $stages, true) ? $stage : 'unknown',
        'reason' => in_array($result['reason'] ?? '', $reasons, true) ? $result['reason'] : 'unknown',
        'http_code' => min(599, max(0, (int)($result['http_code'] ?? 0))),
        'curl_errno' => min(9999, max(0, (int)($result['curl_errno'] ?? 0))),
        'error_code' => min(9999, max(0, (int)($result['error_code'] ?? 0))),
        'notification_pending' => (int)$orderId > 0 && (bool)($result['notification_pending'] ?? (($result['ok'] ?? false) !== true))];
    $line = '[avtokai-lead] ' . json_encode($record);
    try { error_log($line); }
    catch (\Throwable $error) { /* Logging cannot revoke an accepted request. */ }
    try {
        // Reuse the existing protected audit paths; no new public/runtime path.
        $auditPath = $formType === 'submit_callback' ? 'calls.log' : 'orders.log';
        @file_put_contents($auditPath, date('Y-m-d H:i:s') . ' | ' . $line . "\n", FILE_APPEND | LOCK_EX);
    } catch (\Throwable $error) { /* The error-log sink remains independent. */ }
}

// Preserve the existing accepted-lead business audit. This is separate from the
// contact-free transport diagnostics above and runs only after a durable commit.
function writeAcceptedLeadAudit($formType, $orderId, $name, $phone, $desiredPrice = '', $fileCount = 0, $leadPage = '') {
    $page = $leadPage !== '' ? ' | Страница: ' . $leadPage : '';
    $line = $formType === 'submit_callback'
        ? date('Y-m-d H:i:s') . " | ЗВОНОК #{$orderId} | {$name} | {$phone}{$page}\n"
        : date('Y-m-d H:i:s') . " | ЗАЯВКА #{$orderId} | {$name} | {$phone} | Желаемая цена: {$desiredPrice} | Фото: {$fileCount}{$page}\n";
    try {
        $written = @file_put_contents($formType === 'submit_callback' ? 'calls.log' : 'orders.log', $line, FILE_APPEND | LOCK_EX);
        if ($written !== false) return;
    } catch (\Throwable $error) { /* The database has already accepted this lead. */ }
    logLeadDelivery($formType, $orderId, 'audit', ['reason' => 'audit_write_failed']);
}

function readLeadSubmissionId() {
    $value = $_POST['submission_id'] ?? null;
    // Previously opened pages remain usable; they have no receipt key.
    if ($value === null || $value === '') return null;
    if (!is_string($value) || !preg_match('/\A[a-f0-9]{32}\z/', $value)) {
        throw new LeadValidationException('Обновите страницу перед отправкой формы.');
    }
    return $value;
}

function pruneLeadReceipts() {
    $receipts = $_SESSION['lead_receipts_v1'] ?? [];
    if (!is_array($receipts)) $receipts = [];
    $cutoff = time() - 86400;
    foreach ($receipts as $key => $receipt) {
        if (!is_array($receipt) || !isset($receipt['accepted_at'], $receipt['order_id'], $receipt['fingerprint'])
            || !is_int($receipt['accepted_at']) || $receipt['accepted_at'] < $cutoff
            || $receipt['accepted_at'] > time() || (int)$receipt['order_id'] < 1
            || !is_string($receipt['fingerprint']) || !preg_match('/\A[a-f0-9]{64}\z/', $receipt['fingerprint'])) {
            unset($receipts[$key]);
        }
    }
    uasort($receipts, static fn($left, $right) => $left['accepted_at'] <=> $right['accepted_at']);
    $_SESSION['lead_receipts_v1'] = array_slice($receipts, -50, null, true);
}

function leadSubmissionFingerprint($formType, $fields, $photos = []) {
    // The session secret makes low-entropy contact fields unsuitable for guessing
    // from the stored digest. Neither the digest nor its source enters logs.
    return hash_hmac('sha256', json_encode([$formType, $fields, $photos], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR), $_SESSION['form_token']);
}

function findLeadReceipt($formType, $submissionId, $fingerprint) {
    pruneLeadReceipts();
    if ($submissionId === null) return null;
    $receipt = $_SESSION['lead_receipts_v1'][$formType . ':' . $submissionId] ?? null;
    if ($receipt !== null && !hash_equals($receipt['fingerprint'], $fingerprint)) {
        logLeadDelivery($formType, $receipt['order_id'], 'receipt', ['reason' => 'receipt_payload_mismatch']);
        throw new LeadValidationException('Предыдущая заявка уже принята. Для отправки новых данных обновите страницу.');
    }
    return $receipt;
}

function rememberLeadReceipt($formType, $submissionId, $fingerprint, $orderId, $notificationPending = true) {
    if ($submissionId !== null) {
        pruneLeadReceipts();
        $_SESSION['lead_receipts_v1'][$formType . ':' . $submissionId] = [
            'order_id' => (int)$orderId, 'fingerprint' => $fingerprint,
            'accepted_at' => time(), 'notification_pending' => (bool)$notificationPending];
        pruneLeadReceipts();
    } else {
        logLeadDelivery($formType, $orderId, 'receipt', ['reason' => 'legacy_submission']);
    }
    if (session_status() === PHP_SESSION_ACTIVE && !@session_write_close()) {
        logLeadDelivery($formType, $orderId, 'receipt', ['reason' => 'receipt_write_failed']);
    }
}

function updateLeadReceiptDelivery($formType, $submissionId, $notificationPending, $orderId) {
    if ($submissionId === null) return;
    if (session_status() !== PHP_SESSION_ACTIVE && !@session_start()) {
        logLeadDelivery($formType, $orderId, 'receipt', ['reason' => 'receipt_write_failed']);
        return;
    }
    $key = $formType . ':' . $submissionId;
    if (isset($_SESSION['lead_receipts_v1'][$key]) && (int)$_SESSION['lead_receipts_v1'][$key]['order_id'] === (int)$orderId) {
        $_SESSION['lead_receipts_v1'][$key]['notification_pending'] = (bool)$notificationPending;
    }
    if (!@session_write_close()) logLeadDelivery($formType, $orderId, 'receipt', ['reason' => 'receipt_write_failed']);
}

function respondAcceptedLead($orderId, $notificationPending, $duplicate = false, $submissionId = null) {
    echo json_encode(['success' => true, 'accepted' => true, 'order_id' => (int)$orderId,
        'submission_id' => $submissionId, 'duplicate' => (bool)$duplicate,
        'notification_pending' => (bool)$notificationPending, 'message' => 'Заявка принята']);
}

// Accept only bounded strings before passing form fields to SQL or Telegram.
function readFormText($key, $label, $maxLength) {
    $value = $_POST[$key] ?? '';
    if (!is_string($value)) {
        throw new LeadValidationException('Некорректное поле: ' . $label);
    }
    $value = trim($value);
    if (!preg_match('/\A[^\x00-\x1F\x7F]{0,' . $maxLength . '}\z/u', $value)) {
        throw new LeadValidationException($label . ': не более ' . $maxLength . ' символов, без служебных знаков.');
    }
    return $value;
}

function readFormName() {
    $name = readFormText('name', 'Имя', 100);
    if ($name === '') throw new LeadValidationException('Укажите ваше имя');
    if (!preg_match('/\A(?=.*\p{L})[\p{L}\p{M} \'\x{2019}\x{02BC}\-]+\z/u', $name)) {
        throw new LeadValidationException('Имя: используйте буквы, пробелы, дефис или апостроф, без цифр.');
    }
    return $name;
}

// Derive attribution from the actual form endpoint, never a submitted URL.
// Only these reviewed landing paths enter notifications and existing audit logs.
function campaignLeadPageUrl() {
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    $slugs = ['vykup-avto', 'srochnyj-vykup-avto', 'skupka-avto',
        'prodat-avto', 'avtovykup', 'prodat-mashinu-bystro',
        'vykup-bityh-avto', 'vykup-kreditnyh-avto', 'vykup-neispravnyh-avto',
        'vykup-avto-posle-dtp', 'vykup-avto-s-probegom', 'vykup-staryh-avto'];
    foreach ($slugs as $slug) {
        if ($path === '/' . $slug || $path === '/' . $slug . '/') {
            return 'https://avtokai.ru/' . $slug . '/';
        }
    }
    return '';
}

// ============================================
// ОБРАБОТКА ЗАЯВОК
// ============================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($_POST) && (int)($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
    http_response_code(413);
    header('Content-Type: application/json; charset=UTF-8');
    echo json_encode(['success' => false, 'message' => 'Не удалось прочитать форму. Общий размер фотографий должен быть не больше 19 МБ.']);
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    header('Content-Type: application/json');
    
    // ========== ОБРАБОТКА ОСНОВНОЙ ФОРМЫ ==========
    if ($_POST['action'] === 'submit_order') {
        $acceptedOrderId = 0;
        $submissionId = null;
        $uploadedPhotos = [];
        try {
            // АНТИБОТ ПРОВЕРКА
            if (!empty($_POST['website'])) {
                throw new LeadValidationException('Обнаружен бот');
            }
            
            if (isset($_POST['form_time']) && is_numeric($_POST['form_time'])) {
                $timeSpent = time() - intval($_POST['form_time']);
                if ($timeSpent < 3) {
                    throw new LeadValidationException('Слишком быстро. Подтвердите, что вы не бот.');
                }
            }
            
            $token = $_POST['csrf_token'] ?? '';
            if (!is_string($token) || $token === '' || !hash_equals($_SESSION['form_token'] ?? '', $token)) {
                throw new LeadValidationException('Недействительный токен. Обновите страницу.');
            }
            
            $name = readFormName();
            $phone = readFormText('phone', 'Телефон', 32);
            
            if (!preg_match('/^[78]\d{10}$/', preg_replace('/\D/', '', $phone))) {
                throw new LeadValidationException('Введите полный номер телефона: +7 и ещё 10 цифр.');
            }
            
            $carBrand = readFormText('car_brand', 'Марка и модель', 120);
            $carYear = readFormText('car_year', 'Год выпуска', 4);
            $carMileage = readFormText('car_mileage', 'Пробег', 7);
            $carCondition = readFormText('car_condition', 'Состояние авто', 20);
            $desiredPrice = readFormText('desired_price', 'Желаемая цена', 10);
            $maxCarYear = (int)date('Y') + 1;
            if ($carYear !== '' && (!preg_match('/\A[0-9]{4}\z/', $carYear) || (int)$carYear < 1886 || (int)$carYear > $maxCarYear)) {
                throw new LeadValidationException('Укажите год выпуска от 1886 до ' . $maxCarYear . '.');
            }
            if ($carMileage !== '' && !preg_match('/\A[0-9]{1,7}\z/', $carMileage)) {
                throw new LeadValidationException('Пробег: укажите целое число километров, не более 7 цифр.');
            }
            if ($desiredPrice !== '' && !preg_match('/\A[0-9]{1,10}\z/', $desiredPrice)) {
                throw new LeadValidationException('Желаемая цена: укажите целое число рублей, не более 10 цифр.');
            }
            $conditions = [
                'perfect' => 'Отличное',
                'good' => 'Хорошее',
                'accident' => 'Битое/ДТП',
                'not_driving' => 'Не на ходу',
                'credit' => 'Кредитное'
            ];
            if ($carCondition !== '' && !isset($conditions[$carCondition])) {
                throw new LeadValidationException('Выберите состояние автомобиля из списка.');
            }

            if (isset($_FILES['car_photos'])) {
                $photos = $_FILES['car_photos'];
                foreach (['name', 'type', 'tmp_name', 'error', 'size'] as $part) {
                    if (!isset($photos[$part]) || !is_array($photos[$part]) || !array_is_list($photos[$part])) {
                        throw new LeadValidationException('Некорректный список фотографий. Выберите фото заново.');
                    }
                }
                $photoCount = count($photos['name']);
                if ($photoCount > 20) throw new LeadValidationException('Можно загрузить не более 20 фотографий.');
                foreach (['type', 'tmp_name', 'error', 'size'] as $part) {
                    if (count($photos[$part]) !== $photoCount) throw new LeadValidationException('Некорректный список фотографий.');
                }
                $photoBytes = 0;
                for ($i = 0; $i < $photoCount; $i++) {
                    if (!is_string($photos['name'][$i]) || !is_string($photos['type'][$i]) || !is_string($photos['tmp_name'][$i]) || !is_int($photos['error'][$i]) || !is_int($photos['size'][$i]) || $photos['size'][$i] < 0) {
                        throw new LeadValidationException('Некорректный файл фотографии.');
                    }
                    if ($photos['error'][$i] === UPLOAD_ERR_NO_FILE) continue;
                    if ($photos['error'][$i] !== UPLOAD_ERR_OK) throw new LeadValidationException('Фото не загрузилось. Уменьшите размер или выберите файл заново.');
                    $photoBytes += $photos['size'][$i];
                }
                if ($photoBytes > 19 * 1024 * 1024) throw new LeadValidationException('Общий размер фотографий должен быть не больше 19 МБ.');
            }

            $submissionId = readLeadSubmissionId();
            $photoFingerprints = [];
            foreach (($_FILES['car_photos']['tmp_name'] ?? []) as $index => $temporaryPhoto) {
                if ($_FILES['car_photos']['error'][$index] === UPLOAD_ERR_NO_FILE) continue;
                $photoDigest = @hash_file('sha256', $temporaryPhoto);
                if ($photoDigest === false) throw new LeadValidationException('Не удалось прочитать фотографию. Выберите файл заново.');
                $photoFingerprints[] = $photoDigest;
            }
            $fingerprint = leadSubmissionFingerprint('submit_order',
                [$name, $phone, $carBrand, $carYear, $carMileage, $carCondition, $desiredPrice], $photoFingerprints);
            $receipt = findLeadReceipt('submit_order', $submissionId, $fingerprint);
            if ($receipt !== null) {
                respondAcceptedLead($receipt['order_id'], $receipt['notification_pending'] ?? true, true, $submissionId);
                exit;
            }
            $pdo->beginTransaction();
            
            // Вставляем заявку
            $stmt = $pdo->prepare("INSERT INTO orders (name, phone, car_brand, car_year, car_mileage, car_condition, status) 
                                  VALUES (?, ?, ?, ?, ?, ?, 'new')");
            $stmt->execute([
                $name, $phone,
                $carBrand, $carYear, $carMileage, $carCondition
            ]);
            
            $orderId = $pdo->lastInsertId();
            
            // Обработка фото
            $uploadedPhotos = [];
            $hasPhotos = false;
            $fileCount = 0;
            
            if (isset($_FILES['car_photos'])) {
                $files = $_FILES['car_photos'];
                $fileCount = count($files['name']);
                
                for ($i = 0; $i < $fileCount; $i++) {
                    if ($files['error'][$i] === UPLOAD_ERR_OK) {
                        $file = [
                            'name' => $files['name'][$i],
                            'type' => $files['type'][$i],
                            'tmp_name' => $files['tmp_name'][$i],
                            'error' => $files['error'][$i],
                            'size' => $files['size'][$i]
                        ];
                        
                        $photoInfo = handlePhotoUpload($file, $orderId, $i);
                        
                        if (!$photoInfo['success']) {
                            throw new LeadValidationException($photoInfo['error']);
                        }
                        if ($photoInfo['success']) {
                            $uploadedPhotos[] = $photoInfo;
                            $photoStmt = $pdo->prepare("INSERT INTO order_photos 
                                (order_id, photo_path, photo_original_name, photo_size) 
                                VALUES (?, ?, ?, ?)");
                            $photoStmt->execute([
                                $orderId,
                                $photoInfo['path'],
                                $photoInfo['original_name'],
                                $photoInfo['size']
                            ]);
                            
                            $hasPhotos = true;
                        }
                    }
                }
            }

            // Durable acceptance comes first. Telegram is a notification channel,
            // and cannot roll back or revoke a saved lead.
            if (!$pdo->commit()) throw new \RuntimeException('Lead commit failed');
            $acceptedOrderId = (int)$orderId;
            rememberLeadReceipt('submit_order', $submissionId, $fingerprint, $acceptedOrderId);
            writeAcceptedLeadAudit('submit_order', $acceptedOrderId, $name, $phone, $desiredPrice, count($uploadedPhotos), campaignLeadPageUrl());
            logLeadDelivery('submit_order', $acceptedOrderId, 'accepted', ['reason' => 'accepted']);
            
            // Escape user text only for Telegram HTML; retain original database values.
            $telegramName = htmlspecialchars($name, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
            $telegramPhone = htmlspecialchars($phone, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
            // Формируем сообщение для Telegram
            $carInfo = [];
            if ($carBrand !== '') $carInfo[] = "🚗 Авто: " . htmlspecialchars($carBrand, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
            if ($carYear !== '') $carInfo[] = "📅 Год: " . htmlspecialchars($carYear, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
            if ($carMileage !== '') $carInfo[] = "📊 Пробег: " . htmlspecialchars($carMileage, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
            if ($carCondition !== '') {
                $carInfo[] = "🔧 Состояние: " . $conditions[$carCondition];
            }
            
            if ($desiredPrice !== '') {
                $carInfo[] = "💰 Желаемая цена: " . number_format((int)$desiredPrice, 0, '.', ' ') . " ₽";
            }
            
            $carInfoText = !empty($carInfo) ? "\n" . implode("\n", $carInfo) : "";
            
            $msg = "🚀 <b>НОВАЯ ЗАЯВКА #{$orderId}</b>\n\n";
            $msg .= "👤 <b>Имя:</b> {$telegramName}\n";
            $msg .= "📞 <b>Телефон:</b> {$telegramPhone}";
            $msg .= $carInfoText;
            $leadPage = campaignLeadPageUrl();
            if ($leadPage !== '') $msg .= "\n🌐 <b>Страница:</b> " . $leadPage;
            
            $notificationPending = false;
            if ($hasPhotos) {
                $fileCount = count($uploadedPhotos);
                $msg .= "\n📸 <b>Фото:</b> {$fileCount} шт.";
                
                if (!empty($uploadedPhotos)) {
                    $firstPhoto = $uploadedPhotos[0];
                    $delivery = sendPhotoToTelegram($firstPhoto['full_path'], $msg);
                    $notificationPending = !$delivery['ok'];
                    logLeadDelivery('submit_order', $acceptedOrderId, 'first_photo', $delivery);
                    if ($delivery['ok']) {
                        try {
                            $pdo->prepare("UPDATE order_photos SET telegram_photo_id = ? WHERE order_id = ? AND photo_path = ?")
                                ->execute([$delivery['photo_id'], $orderId, $firstPhoto['path']]);
                        } catch (\Throwable $error) {
                            logLeadDelivery('submit_order', $acceptedOrderId, 'photo_metadata', ['reason' => 'photo_metadata_failed', 'notification_pending' => false]);
                        }
                    } else {
                        // Even when Telegram rejects a photo, deliver its lead text.
                        $fallback = sendToTelegram($msg);
                        logLeadDelivery('submit_order', $acceptedOrderId, 'text_fallback', $fallback);
                    }
                    
                    for ($i = 1; $i < count($uploadedPhotos); $i++) {
                        $delivery = sendPhotoToTelegram($uploadedPhotos[$i]['full_path'], "📸 Фото #" . ($i + 1) . " к заявке #{$orderId}");
                        $notificationPending = $notificationPending || !$delivery['ok'];
                        logLeadDelivery('submit_order', $acceptedOrderId, 'photo', $delivery);
                        if ($delivery['ok']) {
                            try {
                                $pdo->prepare("UPDATE order_photos SET telegram_photo_id = ? WHERE order_id = ? AND photo_path = ?")
                                    ->execute([$delivery['photo_id'], $orderId, $uploadedPhotos[$i]['path']]);
                            } catch (\Throwable $error) {
                                logLeadDelivery('submit_order', $acceptedOrderId, 'photo_metadata', ['reason' => 'photo_metadata_failed', 'notification_pending' => false]);
                            }
                        }
                    }
                }
            } else {
                $delivery = sendToTelegram($msg);
                $notificationPending = !$delivery['ok'];
                logLeadDelivery('submit_order', $acceptedOrderId, 'message', $delivery);
            }
            updateLeadReceiptDelivery('submit_order', $submissionId, $notificationPending, $acceptedOrderId);
            logLeadDelivery('submit_order', $acceptedOrderId, 'delivery_complete', ['reason' => $notificationPending ? 'notification_pending' : 'delivered', 'notification_pending' => $notificationPending]);
            respondAcceptedLead($acceptedOrderId, $notificationPending, false, $submissionId);
        } catch (\Throwable $e) {
            if ($acceptedOrderId > 0) {
                logLeadDelivery('submit_order', $acceptedOrderId, 'post_acceptance', ['reason' => 'post_acceptance_error']);
                respondAcceptedLead($acceptedOrderId, true, false, $submissionId);
                exit;
            }
            $rolledBack = false;
            try { if ($pdo->inTransaction()) $rolledBack = $pdo->rollBack(); }
            catch (\Throwable $rollbackError) {
                logLeadDelivery('submit_order', 0, 'storage', ['reason' => 'storage_failed']);
            }
            if ($rolledBack) {
                // Only files created by this rolled-back request; never committed uploads.
                foreach ($uploadedPhotos ?? [] as $photo) {
                    try { if (is_file($photo['full_path'])) @unlink($photo['full_path']); }
                    catch (\Throwable $cleanupError) {
                        logLeadDelivery('submit_order', 0, 'cleanup', ['reason' => 'upload_cleanup_failed']);
                    }
                }
            }
            if (!($e instanceof LeadValidationException)) logLeadDelivery('submit_order', 0, 'storage', ['reason' => 'storage_failed']);
            echo json_encode(['success' => false, 'accepted' => false,
                'message' => $e instanceof LeadValidationException ? $e->getMessage() : 'Не удалось сохранить заявку. Позвоните нам или попробуйте позже.']);
        }
        exit;
    }
    
    // ========== ОТДЕЛЬНАЯ ОБРАБОТКА ФОРМЫ ЗВОНКА ==========
    if ($_POST['action'] === 'submit_callback') {
        $acceptedOrderId = 0;
        $submissionId = null;
        try {
            $token = $_POST['csrf_token'] ?? '';
            if (!is_string($token) || !hash_equals($_SESSION['form_token'] ?? '', $token) || $token === '') {
                throw new LeadValidationException('Недействительный токен. Обновите страницу.');
            }
            // АНТИБОТ ПРОВЕРКА
            if (!empty($_POST['website'])) {
                throw new LeadValidationException('Обнаружен бот');
            }
            
            $name = readFormName();
            $phone = readFormText('phone', 'Телефон', 32);
            
            if (!preg_match('/^[78]\d{10}$/', preg_replace('/\D/', '', $phone))) {
                throw new LeadValidationException('Введите полный номер телефона: +7 и ещё 10 цифр.');
            }

            $submissionId = readLeadSubmissionId();
            $fingerprint = leadSubmissionFingerprint('submit_callback', [$name, $phone]);
            $receipt = findLeadReceipt('submit_callback', $submissionId, $fingerprint);
            if ($receipt !== null) {
                respondAcceptedLead($receipt['order_id'], $receipt['notification_pending'] ?? true, true, $submissionId);
                exit;
            }
            $pdo->beginTransaction();
            $pdo->prepare("INSERT INTO orders (name, phone, car_brand, car_year, car_mileage, car_condition, status)
                VALUES (?, ?, ?, ?, ?, ?, 'new')")
                ->execute([$name, $phone, 'Обратный звонок', '', '', '']);
            $orderId = (int)$pdo->lastInsertId();
            if (!$pdo->commit()) throw new \RuntimeException('Lead commit failed');
            $acceptedOrderId = $orderId;
            rememberLeadReceipt('submit_callback', $submissionId, $fingerprint, $acceptedOrderId);
            writeAcceptedLeadAudit('submit_callback', $acceptedOrderId, $name, $phone, '', 0, campaignLeadPageUrl());
            logLeadDelivery('submit_callback', $acceptedOrderId, 'accepted', ['reason' => 'accepted']);
            
            $telegramName = htmlspecialchars($name, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
            $telegramPhone = htmlspecialchars($phone, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
            // Отправляем в Telegram
            $msg = "📞 <b>ЗАКАЗ ЗВОНКА #{$orderId}</b>\n\n";
            $msg .= "👤 <b>Имя:</b> {$telegramName}\n";
            $msg .= "📞 <b>Телефон:</b> {$telegramPhone}\n";
            $leadPage = campaignLeadPageUrl();
            if ($leadPage !== '') $msg .= "🌐 <b>Страница:</b> " . $leadPage . "\n";
            
            $delivery = sendToTelegram($msg);
            $notificationPending = !$delivery['ok'];
            logLeadDelivery('submit_callback', $acceptedOrderId, 'message', $delivery);
            updateLeadReceiptDelivery('submit_callback', $submissionId, $notificationPending, $acceptedOrderId);
            logLeadDelivery('submit_callback', $acceptedOrderId, 'delivery_complete', ['reason' => $notificationPending ? 'notification_pending' : 'delivered', 'notification_pending' => $notificationPending]);
            respondAcceptedLead($acceptedOrderId, $notificationPending, false, $submissionId);
        } catch (\Throwable $e) {
            if ($acceptedOrderId > 0) {
                logLeadDelivery('submit_callback', $acceptedOrderId, 'post_acceptance', ['reason' => 'post_acceptance_error']);
                respondAcceptedLead($acceptedOrderId, true, false, $submissionId);
                exit;
            }
            try { if ($pdo->inTransaction()) $pdo->rollBack(); }
            catch (\Throwable $rollbackError) {
                logLeadDelivery('submit_callback', 0, 'storage', ['reason' => 'storage_failed']);
            }
            if (!($e instanceof LeadValidationException)) logLeadDelivery('submit_callback', 0, 'storage', ['reason' => 'storage_failed']);
            echo json_encode(['success' => false, 'accepted' => false,
                'message' => $e instanceof LeadValidationException ? $e->getMessage() : 'Не удалось сохранить заявку. Позвоните нам или попробуйте позже.']);
        }
        exit;
    }
}

// LEAD_DELIVERY_END
// ============================================
// ГЕНЕРАЦИЯ ТОКЕНА ДЛЯ ФОРМЫ
// ============================================
if (empty($_SESSION['form_token'])) {
    $_SESSION['form_token'] = bin2hex(random_bytes(32));
}
$form_time = time();
// Shared page catalog is separate from protected production settings and station data.
$serviceSlugs = ['vykup-bityh-avto', 'vykup-kreditnyh-avto', 'vykup-neispravnyh-avto',
    'vykup-avto-posle-dtp', 'vykup-avto-s-probegom', 'vykup-staryh-avto'];
try {
    $servicePages = json_decode(file_get_contents(__DIR__ . '/service-pages.json'), true, 64, JSON_THROW_ON_ERROR);
    foreach ($serviceSlugs as $slug) {
        if (!isset($servicePages[$slug]['h1'], $servicePages[$slug]['title'], $servicePages[$slug]['description'])) {
            throw new RuntimeException('Incomplete service catalog');
        }
    }
} catch (Throwable $e) {
    http_response_code(503);
    header('Content-Type: text/plain; charset=UTF-8');
    exit('Страница временно недоступна. Пожалуйста, попробуйте позже.');
}
// Advertising landings share the existing components and application handlers.
// Their content stays server-rendered and separate from the fixed service catalog.
$campaignPages = [
    'vykup-avto' => [
        'hero_title' => 'Выкуп авто',
        'h1' => 'Выкуп авто в Санкт-Петербурге и Ленинградской области',
        'title' => 'Выкуп авто в СПб и Ленинградской области — любое состояние | Автокай',
        'description' => 'Выкуп авто в Санкт-Петербурге и Ленинградской области: целые, битые, кредитные и неисправные машины. Бесплатная оценка, эвакуатор и оформление за наш счёт.',
    ],
    'srochnyj-vykup-avto' => [
        'hero_title' => 'Срочный выкуп авто',
        'h1' => 'Срочный выкуп авто в Санкт-Петербурге и Ленинградской области',
        'title' => 'Срочный выкуп авто в СПб и Ленобласти — деньги за 30 минут | Автокай',
        'description' => 'Срочный выкуп авто в Санкт-Петербурге и Ленинградской области. Оценка по фото, выезд и расчёт без долгих объявлений. Бесплатное оформление и эвакуатор.',
    ],
    'skupka-avto' => [
        'hero_title' => 'Скупка автомобилей',
        'h1' => 'Скупка автомобилей в Санкт-Петербурге и Ленинградской области',
        'title' => 'Скупка автомобилей в СПб и Ленобласти — с пробегом и после ДТП | Автокай',
        'description' => 'Скупка автомобилей в Санкт-Петербурге и Ленинградской области: с пробегом, битых, неисправных и кредитных. Бесплатная оценка и выезд оценщика.',
    ],
    'prodat-avto' => [
        'hero_title' => 'Продать авто',
        'h1' => 'Продать авто в Санкт-Петербурге и Ленинградской области',
        'title' => 'Продать авто в СПб и Ленобласти без поиска покупателей | Автокай',
        'description' => 'Продайте авто в Санкт-Петербурге и Ленинградской области без самостоятельного поиска покупателей. Бесплатная оценка, согласование цены и оформление в Автокае.',
    ],
    'avtovykup' => [
        'hero_title' => 'Автовыкуп',
        'h1' => 'Автовыкуп в Санкт-Петербурге и Ленинградской области',
        'title' => 'Автовыкуп в СПб и Ленинградской области — оценка и оформление | Автокай',
        'description' => 'Автовыкуп в Санкт-Петербурге и Ленинградской области: профессиональная оценка, согласование стоимости и оформление сделки. Целые, битые и кредитные авто.',
    ],
    'prodat-mashinu-bystro' => [
        'hero_title' => 'Продать машину быстро',
        'h1' => 'Продать машину быстро в Санкт-Петербурге и Ленинградской области',
        'title' => 'Продать машину быстро в СПб и Ленобласти — без объявлений | Автокай',
        'description' => 'Поможем быстро продать машину в Санкт-Петербурге и Ленинградской области. Одна заявка, бесплатная оценка по фото, выезд и оформление за наш счёт.',
    ],
];
$campaignSlugs = array_keys($campaignPages);
$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$serviceSlug = trim($requestPath, '/');
$isServicePage = in_array($serviceSlug, $serviceSlugs, true)
    && in_array($requestPath, ['/' . $serviceSlug, '/' . $serviceSlug . '/'], true);
$isAutovykupPage = in_array($requestPath, ['/avtovykup-v-spb', '/avtovykup-v-spb/'], true);
$isCampaignPage = in_array($serviceSlug, $campaignSlugs, true)
    && in_array($requestPath, ['/' . $serviceSlug, '/' . $serviceSlug . '/'], true);
$campaignPage = $isCampaignPage ? $campaignPages[$serviceSlug] : null;
// Home, advertising landings, services and station pages share one photo and live form.
$isHomeHero = !$isStationPage && in_array($requestPath, ['/', '/index.php'], true);
$isStationHero = $isStationPage && in_array($requestPath, ['/', '/index.php'], true);
$isDesktopPhotoHero = $isCampaignPage || $isHomeHero || $isServicePage || $isStationHero;
$isPhoneHero = $isDesktopPhotoHero || $isAutovykupPage;
$isPhotoHero = $isDesktopPhotoHero;
$isOldCarHero = $isServicePage && $serviceSlug === 'vykup-staryh-avto';
$isBityhHero = $isServicePage && $serviceSlug === 'vykup-bityh-avto';
$isPortraitHero = $isPhoneHero;
$portraitHeroImageUrl = ($isBityhHero || ($isServicePage && $serviceSlug === 'vykup-avto-posle-dtp')) ? '/img/optimized/hero-vykup-bityh-mobile-20261116.webp?v=e75b29bfac55' : '/img/optimized/hero-avtovykup-cash-20261116.webp?v=71f9e049a4c0';
// Presentation copy for the shared phone hero; route and SEO metadata stay separate.
$phoneHeroOffers = [
    'avtovykup-v-spb' => [
        'title' => 'Автовыкуп',
        'intro' => 'Выкупаем авто с пробегом, повреждениями и неисправностями.',
    ],
    'vykup-avto' => [
        'intro' => 'Выкупаем целые, битые, кредитные и неисправные авто.',
    ],
    'srochnyj-vykup-avto' => [
        'title' => 'Срочный', 'followup' => 'Выкуп авто',
        'intro' => 'Выкупаем авто срочно и без объявлений. Оценка и выезд — бесплатно.',
    ],
    'skupka-avto' => [
        'title' => 'Скупка авто', 'variant' => 'compact',
        'intro' => 'Выкупаем авто с пробегом, после ДТП и не на ходу.',
    ],
    'prodat-avto' => [
        'variant' => 'compact',
        'intro' => 'Выкупаем ваш автомобиль напрямую — без объявлений и поиска покупателя.',
    ],
    'avtovykup' => [
        'intro' => 'Выкупаем целые, битые, кредитные и неисправные автомобили.',
    ],
    'prodat-mashinu-bystro' => [
        'title' => 'Продать машину', 'followup' => 'Быстро', 'variant' => 'long',
        'intro' => 'Выкупаем машину без объявлений и долгого поиска покупателя.',
    ],
];
$servicePhoneHeroOffers = [
    'vykup-bityh-avto' => ['title' => 'Выкуп битых', 'followup' => 'авто', 'variant' => 'compact', 'intro' => 'Выкупаем битые авто с любыми повреждениями.'],
    'vykup-kreditnyh-avto' => ['title' => 'Выкуп', 'followup' => 'кредитных авто', 'variant' => 'service-long', 'intro' => 'Выкупаем кредитные и залоговые авто.'],
    'vykup-neispravnyh-avto' => ['title' => 'Выкуп', 'followup' => 'неисправных авто', 'variant' => 'service-long', 'intro' => 'Выкупаем авто с неисправным двигателем или коробкой передач.'],
    'vykup-avto-posle-dtp' => ['title' => 'Выкуп авто', 'followup' => 'после ДТП', 'variant' => 'compact', 'intro' => 'Выкупаем авто после ДТП, даже если они не на ходу.'],
    'vykup-avto-s-probegom' => ['title' => 'Выкуп авто', 'followup' => 'с пробегом', 'variant' => 'compact', 'intro' => 'Выкупаем авто с любым пробегом, разных марок и годов выпуска.'],
    'vykup-staryh-avto' => ['title' => 'Выкуп старых', 'followup' => 'авто', 'variant' => 'compact', 'intro' => 'Выкупаем старые авто, включая неисправные и не на ходу.'],
];
foreach ($servicePhoneHeroOffers as $heroSlug => $heroOffer) {
    $phoneHeroOffers[$heroSlug] = $heroOffer + ['intro' => $servicePages[$heroSlug]['intro']];
}
$phoneHeroOffer = $isPhoneHero && !$isStationHero ? $phoneHeroOffers[$isHomeHero ? 'vykup-avto' : $serviceSlug] : null;
if ($isStationHero) {
    $stationHeroName = is_string($stationName) && trim($stationName) !== '' ? trim($stationName) : $currentSlug;
    $phoneHeroOffer = [
        'title' => 'Выкуп авто',
        'intro' => 'Выкупаем авто в любом состоянии. Оценка и выезд — бесплатно.',
    ];
}
// Desktop headline proportions follow the existing copy column, with a finite scale per title family.
$desktopHeroTitleScales = [
    'home' => '.1504',
    'vykup-avto' => '.1457',
    'srochnyj-vykup-avto' => '.1504',
    'skupka-avto' => '.1596',
    'prodat-avto' => '.1426',
    'avtovykup' => '.1562',
    'prodat-mashinu-bystro' => '.1419',
    'vykup-bityh-avto' => '.1470',
    'vykup-kreditnyh-avto' => '.1431',
    'vykup-neispravnyh-avto' => '.1400',
    'vykup-avto-posle-dtp' => '.1681',
    'vykup-avto-s-probegom' => '.1570',
    'vykup-staryh-avto' => '.1378',
    'avtovykup-v-spb' => '.0988',
    'metro' => '.1504',
];
$desktopHeroTitleKey = $isHomeHero ? 'home' : ($isStationHero ? 'metro' : ($serviceSlug ?? ''));
$desktopHeroTitleScale = $desktopHeroTitleScales[$desktopHeroTitleKey] ?? '.1504';
// Canonical service paths also work through the existing generic Apache rewrite.
// Redirect only safe navigation methods; keep POST bodies for the form handlers.
if (($isServicePage || $isAutovykupPage || $isCampaignPage) && $requestPath === '/' . $serviceSlug
    && in_array($_SERVER['REQUEST_METHOD'] ?? 'GET', ['GET', 'HEAD'], true)) {
    $query = $_SERVER['QUERY_STRING'] ?? '';
    header('Location: /' . $serviceSlug . '/' . ($query !== '' ? '?' . $query : ''), true, 301);
    exit;
}
$service = $isServicePage ? $servicePages[$serviceSlug] : null;
$serviceHeroTitles = [
    'vykup-bityh-avto' => 'Выкуп битых авто',
    'vykup-kreditnyh-avto' => 'Выкуп кредитных авто',
    'vykup-neispravnyh-avto' => 'Выкуп неисправных авто',
    'vykup-avto-posle-dtp' => 'Выкуп авто после ДТП',
    'vykup-avto-s-probegom' => 'Выкуп авто с пробегом',
    'vykup-staryh-avto' => 'Выкуп старых авто',
];
if ($isCampaignPage) {
    $isStationPage = false;
    $pageTitle = $campaignPage['title'];
    $pageDescription = $campaignPage['description'];
    $pageH1 = $campaignPage['h1'];
    $pageText = '';
    $canonicalUrl = 'https://avtokai.ru/' . $serviceSlug . '/';
} elseif ($isServicePage) {
    $isStationPage = false;
    $pageTitle = $service['title'];
    $pageDescription = $service['description'];
    $pageH1 = $serviceHeroTitles[$serviceSlug];
    $pageText = '';
    $canonicalUrl = 'https://avtokai.ru/' . $serviceSlug . '/';
} elseif ($isAutovykupPage) {
    $isStationPage = false;
    $pageTitle = 'Автовыкуп в СПб и Ленобласти — до 95% цены | Автокай';
    $pageDescription = 'Автовыкуп в Санкт-Петербурге и Ленинградской области. До 95% рыночной цены. Бесплатная оценка автомобиля. Оставьте заявку на автовыкуп.';
    $pageH1 = 'АВТОВЫКУП В СПБ';
    $pageText = '';
    $canonicalUrl = 'https://avtokai.ru/avtovykup-v-spb/';
} elseif (in_array($requestPath, ['/', '/index.php'], true)) {
    if (!$isStationPage) {
        $pageTitle = 'Срочный выкуп авто в СПб и Ленобласти — до 95% цены | Автокай';
        $pageDescription = 'Срочный выкуп автомобилей в Санкт-Петербурге и Ленинградской области. До 95% рыночной цены. Бесплатная оценка автомобиля. Оставьте заявку на выкуп авто.';
        $pageH1 = 'ВЫКУП АВТО В СПБ ДО 95% РЫНОЧНОЙ ЦЕНЫ';
    }
    $canonicalUrl = 'https://avtokai.ru/' . ($isStationPage ? '?spb=' . rawurlencode($currentSlug) : '');
} else {
    http_response_code(404);
    header('Content-Type: text/html; charset=UTF-8');
    exit('<!doctype html><html lang="ru"><meta charset="utf-8"><title>Страница не найдена | Автокай</title><h1>Страница не найдена</h1><a href="/">На главную Автокая</a></html>');
}
$homeAnchorPrefix = '';
function pageEscape($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
// WhatsApp Click to Chat requires the international country code, not domestic 8.
// Normalize only this known Russian URL pattern; keep the protected configuration intact.
$publicWhatsAppUrl = preg_replace_callback(
    '~\A(https://wa\.me/)8([0-9]{10})(?=[/?#]|\z)~',
    static fn($match) => $match[1] . '7' . $match[2],
    SITE_WHATSAPP
);

// Use official vestibule landmarks only for the exact reviewed stock articles.
$stationVisitLandmarks = [];
if ($isStationHero && is_string($pageText)) {
    $stationVisitGuides = [
        'Admiralteyskaya' => ['abfccb9a1874cb8ac68f57480a8ae4033392ad8cfdedf8119611be6734a2041e', ['Малая Морская улица, д. 4/1']],
        'Akademicheskaya' => ['b9ee97fff8f6fab79cd0a8717dea39697231785f22813d55771c4265c2a1e753', ['проспект Науки, д. 19, корп. 1']],
        'Avtovo' => ['34eccf2ade27a8abfe80334549d43c386e748fc157e29325464bf525a8bfba2e', ['проспект Стачек, д. 90, корп. 2']],
        'Buharestskaya' => ['2203506eacd3e9149b71b95d0cae7185a0a694f63122ae5ee3cce24a37fa99b9', ['Бухарестская улица, д. 30']],
        'Chkalovskaya' => ['79790c5ff861344d8a66c0e5b5f89f3b2f817e7d25cfc5e170ffa9404dde963b', ['Большая Зеленина улица, д. 12']],
        'Chyornaya_rechka' => ['7b0e374a72e3beac8cbc5be004d96fb28c9195996ea181be43ab6412038b75d8', ['улица Савушкина, д. 2']],
        'Devyatkino' => ['73667ce68f800992cfb44cb0a580daf9bfaea0accee77b4ee156f12049e9f7a2', ['Мурино, Привокзальная площадь, д. 6']],
        'Dostoevskaya' => ['c9f3fae298c86d6fb2ac745d9fea28f2c91580391bdbfe127f45a14ac9135938', ['Владимирский проспект, д. 21']],
        'Dunayskaya' => ['c6a0cdfb0c9b9680ebc0467a927cd0db77ed155680c7f40b0918327498950b22', ['Бухарестская улица, д. 83, сооружение 1']],
        'Elektrosila' => ['0dc5a2e4890eaf33485c236f5166a54efa5a8c0aa9c835676b1916c6a0707be7', ['Московский проспект, д. 141а']],
        'Elizarovskaya' => ['2c63171c9ac639fa898fdaaaca5f0e990a3b23eff7b0ce4e9424ac7352b2a896', ['улица Бабушкина, д. 10']],
        'Frunzenskaya' => ['ec1644c11495402697ffe77b003b6080136b14b55c617d8a33d807e353bbab94', ['Московский проспект, д. 71']],
        'Gornyy_institut' => ['7eb31b53c49ea07b989f9f4d9fa5da5a6f39b83dfc8f8843c39f09ce9a79e23b', ['Большой проспект В. О., д. 66, стр. 1']],
        'Gostinyy_dvor' => ['8e0a707ebf6921b9edeefde81c1449b06b792ee8737ee4ba0c6fb8536a17f6ec', ['Невский проспект, д. 35']],
        'Grazhdanskiy_prospekt' => ['21143aa24b25944f812dac5c0d48a65dc39ed5fe99c12ada4e93cb1954cb7bd6', ['Гражданский проспект, д. 116, корп. 1']],
        'Kirovskiy_zavod' => ['d11d60473d53441c44d28b9e235f9fafc1a2c0e44bfca67463eb64d4e6a2b1dc', ['проспект Стачек, д. 70']],
        'Komendantskiy_prospekt' => ['8602c196e54b61df3eb64533f650613fef383bf9ef7a0ff12933222e3067f173', ['Комендантский проспект, д. 12, сооружение 1']],
        'Kupchino' => ['13fff7f2cdc0e5ff49cbe4180d0d621ff48af384afe04d26bd2be23cc254e028', ['Витебский проспект, д. 108']],
        'Ladozhskaya' => ['e860565c9cfc248e37ca60cb9916dbe7f130843cc00e6aa490d7abde031f2248', ['Заневский проспект, д. 69']],
        'Leninskiy_prospekt' => ['a69145b93d72053389186cc5c04d357a1cce2dea28ea03f541c89964a9a8f5f4', ['бульвар Новаторов, сооружение 1']],
        'Ligovskiy_prospekt' => ['3cadf60314eb91f288ab689a3f17c3f3ccdd2bcfd90bb14e38696a6dbe37cd94', ['Лиговский проспект, д. 88']],
        'Lomonosovskaya' => ['6da0ae9b86493d1aaf1c9497113d96f8e130b5820e8fa1c54f709d99926a211e', ['улица Бабушкина, д. 69']],
        'Mezhdunarodnaya' => ['62a503ed8ce921e778b81152b25581d7a4659863c1d7360cde842e3143106ed9', ['улица Белы Куна, д. 3']],
        'Moskovskie_vorota' => ['b7bc18a49da869b4325f6c5c9a1a7b2d324a5921d1be241e7b1c86687baca44e', ['Московский проспект, д. 103']],
        'Narvskaya' => ['ffb5481f589b46a710611394bada08fbbc20ce471f1ced9447dd9277fd059630', ['площадь Стачек, д. 2']],
        'Nevskiy_prospekt' => ['d62d54deea36858416e9401f9f85f6ea4352b5b32b5cd335887740a509fd7fef', ['Невский проспект, сооружение 2', 'Невский проспект, д. 30']],
        'Novocherkasskaya' => ['4631911ed6088d6b20d0ca51bba89eda7deff770920492529f10f2950ecdbbcd', ['Заневская площадь, сооружение 1']],
        'Obuhovo' => ['75b1c7efd8109ce1bd6d9cb519386dee39bcc3f77fab00e4645fabe9f0dd6fdd', ['улица Грибакиных, д. 27']],
        'Obvodnyy_kanal' => ['497c2ed34083f08859d41df58ae60984e81a08e809eec0558ff0868e0e153966', ['Лиговский проспект, д. 153']],
        'Ozerki' => ['a3e58d904e033213c65ea1f91d1f878a9024d4443500a2c8bbeb5d2ef6d92573', ['Выборгское шоссе, д. 1']],
        'Park_Pobedy' => ['7ee08b89c9ad49d510c6c71794f849e95fbe3f98f5cc2f296b2ee2103d116f0b', ['Московский проспект, д. 188']],
        'Parnas' => ['724bb382ae116bf541cdbfb5a6a4977d970450b02015e8d514846a2bf03307f8', ['пос. Парголово, проспект Энгельса, д. 162']],
        'Petrogradskaya' => ['4937178a20a9af57b5155eb0690b67f4ffe68d1917bd688fc6dc761db553a523', ['Каменноостровский проспект, д. 37']],
        'Pionerskaya' => ['af705a01cd7f6b30f342780e556953b4d4ca419f93bd11d29065f19d073309bf', ['Коломяжский проспект, д. 24']],
        'Ploshchad_Aleksandra_Nevskogo-1' => ['c6093fc9a0fbd20acd2b9deac688921ee717d474e85266e5c7d03ea62acc51c9', ['площадь Александра Невского, д. 2']],
        'Ploshchad_Aleksandra_Nevskogo-2' => ['03778de2b50059f9b91fd9d5609af05f91d743c5a3e46d5c9747124ea87fa8c3', ['Чернорецкий переулок, д. 3']],
        'Ploshchad_Lenina' => ['697e119e68657aa0958a2ac21250609fa40dba3c81a8371a677a6d0ca882723d', ['площадь Ленина, д. 6', 'Боткинская улица, д. 5']],
        'Ploshchad_Muzhestva' => ['6c28629c59ec032137371792af86862d30bac4d3fb2c5eb08c08073abdcc4ee7', ['Политехническая улица, д. 17, корп. 1']],
        'Ploshchad_Vosstaniya' => ['db7a18ed8a2a45677871d190b7b6845aae05506d2b832640bd3bbc9800533d16', ['площадь Восстания, д. 2', 'Невский проспект, д. 85']],
        'Politehnicheskaya' => ['6dc2680a395e555e94ccea928832ab5fa656d8e8fec3d3028a6821e802864612', ['Политехническая улица, д. 29а']],
        'Proletarskaya' => ['30dc3e70fe27d4f243e7ff448266289c96df14632493e26f1b99761ff7bc9450', ['проспект Обуховской Обороны, д. 114, корп. 1']],
        'Prospekt_Bolshevikov' => ['723186b9130e231a1a3033f6eeae2a098216cd18992cee0e194fb4e94f1de693', ['улица Коллонтай, д. 20']],
        'Prospekt_Prosveshcheniya' => ['9d8eef7eafd96ce93921c6696fdd8f5534fab4904ddc8e9ed15e72ce55c875f2', ['проспект Энгельса, д. 140']],
        'Prospekt_Slavy' => ['61b554ad77954fdc3faacaa7f00e302c045a20b75d6bfba88aa38536d7dd4f34', ['Бухарестская улица, д. 100, сооружение 1']],
        'Prospekt_Veteranov' => ['fb6f0c2fbff7b70de79361d5877a59373905db00a3741671ea00899c8db14ff8', ['бульвар Новаторов, сооружение 2']],
        'Pushkinskaya' => ['894ef7fbb93f2b26b0868c7dc3f8e8bc713f178995cded296e8c38c9634e9b28', ['Загородный проспект, д. 52а']],
        'Putilovskaya' => ['a54844d51034c9c0b1d05d985ce465a3e320faba8eaea19cc3ede3c3c7c7a86b', ['улица Васи Алексеева, д. 1, корп. 2, стр. 1']],
        'Rybatskoe' => ['369f1252c85de2de04c8947c884d25abc89accd74032d2b3395e718c63baf3d6', ['Тепловозная улица, д. 31']],
        'Sadovaya' => ['b2f3888f9588ac5440be5842a83107c3a9d8f19f9efed1f14d3ad1651e00af18', ['Сенная площадь, д. 7, сооружение 3']],
        'Sennaya_ploshchad' => ['d41d7e1841b3572666601bd2a01d084ef91e26e551275a2733eaa75a08749275', ['Сенная площадь, д. 2']],
        'Shushary' => ['9f343c7b2d5f1180e96adcbfe06be9def20f741cb9efc91b6206ac6061b2fbbf', ['пос. Шушары, Софийская улица, д. 113, стр. 20']],
        'Spasskaya' => ['16c201efab569a6372097b7c48a6e1cd015935be4ebde36b852685fbd159ee97', ['Сенная площадь, д. 2, стр. 2']],
        'Sportivnaya' => ['1f543ab7483b9217cdaf74cdc0a95825f9f6f184c90a642bbeb2ce8ba764cde3', ['проспект Добролюбова, сооружение 1', '1-я линия В. О., сооружение 58/1']],
        'Staraya_Derevnya' => ['15a758fbc8c6942f1da5f3c311aa9fc2420fc4ed62664dae3e576c173bf1208d', ['Торфяная дорога, д. 4']],
        'Tehnologicheskiy_institut' => ['41f5d43ea76931bb5948ebeab4e24e77ad0433db6c5a4eadc47c5d38097bbbe6', ['Московский проспект, д. 28']],
        'Udelnaya' => ['a345146e0e194365bb9b3c04d74a9057768e77f7ed4199eb762638505d35501f', ['Елецкая улица, д. 15а']],
        'Ulitsa_Dybenko' => ['713f8b683f7702e79ad76dd9c2a38158fecf5572e5d72d5a51f15581ca092e46', ['улица Дыбенко, д. 26']],
        'Vasileostrovskaya' => ['512180e87ad8912fea665b1cf0d61fe0f7e63b34e765748bb64245da3830b73e', ['Средний проспект В. О., д. 32']],
        'Vladimirskaya' => ['153cdaa32807131a36dd3eacb3669491e8c4a282725de36d683596b9e4f06f17', ['Большая Московская улица, д. 2/1']],
        'Volkovskaya' => ['61720e6830bca2e68beefe942f61bcbf382e8f93233b3fe111526d97e47b26ea', ['Касимовская улица, д. 7']],
        'Yugo-Zapadnaya' => ['fdae75e4586fa98d80018a4797ab5315a1bff05b22282b63a49a39ecb3acb1ed', ['улица Маршала Казакова, д. 18, стр. 1']],
        'Zvenigorodskaya' => ['0244d67f2d0da71fba2a7391b61b44430c6a89f067494dac863181c21e8a9b98', ['Звенигородская улица, д. 1, корп. 2']],
        'Zvyozdnaya' => ['41a01504dd85dac542418f954f03de49294ad0918b95b05cf171ca1a19128870', ['Звёздная улица, д. 3, корп. 1']],
    ];
    $guide = $stationVisitGuides[$currentSlug] ?? null;
    if ($guide !== null && hash('sha256', $pageText) === $guide[0]) {
        $stationVisitLandmarks = $guide[1];
    }
}

// Public page presentation: normalize legacy station templates without masking custom SEO edits.
if ($isStationHero) {
    $stationSeo = $seoData[$currentSlug];
    $legacyStationTitle = 'Выкуп авто в ' . $stationHeroName . ' | Срочный выкуп автомобилей | Автокай СПб';
    $legacyStationDescription = 'Срочный выкуп автомобилей в ' . $stationHeroName . '. Деньги сразу за 30 минут. Бесплатный эвакуатор. Любое состояние — битые, кредитные, не на ходу. Оценка онлайн. Звоните!';
    if (!is_string($stationSeo['title'] ?? null) || trim($stationSeo['title']) === '' || $pageTitle === $legacyStationTitle) {
        $pageTitle = 'Выкуп авто у метро «' . $stationHeroName . '» | Автокай';
    }
    if (!is_string($stationSeo['description'] ?? null) || trim($stationSeo['description']) === '' || $pageDescription === $legacyStationDescription) {
        $stationCity = $currentSlug === 'Devyatkino' ? 'Мурино' : 'СПб';
        $pageDescription = 'Выкуп авто у метро «' . $stationHeroName . '» в ' . $stationCity . '. Бесплатная оценка и выезд к автомобилю. Договор и расчёт после согласования цены, эвакуатор для авто не на ходу.';
    }
    if (!is_string($stationSeo['h1'] ?? null) || trim($stationSeo['h1']) === '') {
        $pageH1 = 'Выкуп авто у метро «' . $stationHeroName . '» в Санкт-Петербурге';
    } else {
        $stationLocationPattern = '~(?<![\p{L}\p{N}_])в\s+' . preg_quote($stationHeroName, '~') . '(?![\p{L}\p{N}_-])~iu';
        $pageH1 = preg_replace_callback($stationLocationPattern, static fn() => 'у метро «' . $stationHeroName . '»', $pageH1) ?? $pageH1;
    }
}
if ($isCampaignPage && $serviceSlug === 'vykup-avto') {
    $phoneHeroOffer = array_replace($phoneHeroOffer, ['title' => 'Выкуп автомобилей', 'variant' => 'catalog']);
    $pageTitle = 'Выкуп автомобилей в СПб и Ленобласти — оценка | Автокай';
    $pageH1 = 'Выкуп автомобилей в Санкт-Петербурге и Ленинградской области';
}

// Topic-specific guidance and FAQs for the advertising landings.
$campaignSeoProfiles = [
    'vykup-avto'=> [
        'context_h2'=> 'Выкуп автомобилей с учётом их состояния',
        'intro'=> 'Начните с оценки вашей машины: учтём пробег, комплектацию и известные дефекты, затем обсудим предложение.',
        'cards'=> [
            [
                'title'=> 'Характеристики автомобиля',
                'text'=> 'Марка, модель, год выпуска и комплектация задают основу для сравнения с похожими автомобилями.',
                'icon'=> 'fa-car',
            ],
            [
                'title'=> 'Оценка по фото и на осмотре',
                'text'=> 'Фотографии помогают обсудить предварительную стоимость. Итоговое предложение определяем после осмотра.',
                'icon'=> 'fa-calculator',
            ],
            [
                'title'=> 'Текущее состояние',
                'text'=> 'Сообщите о повреждениях и неисправностях. Машину можно предложить к выкупу без предварительного ремонта.',
                'icon'=> 'fa-tools',
            ],
        ],
        'faqs'=> [
            [
                'question'=> 'Какие машины можно предложить к выкупу?',
                'answer'=> 'Рассматриваем автомобили с пробегом, повреждениями и неисправностями, в том числе старые и не на ходу. Укажите данные и состояние вашей машины — обсудим её отдельно.',
            ],
            [
                'question'=> 'От чего зависит предложение по цене?',
                'answer'=> 'Учитываем модель, год выпуска, комплектацию, пробег и фактическое состояние. Фотографии дают основу для предварительной оценки; итоговую цену обсуждаем после осмотра.',
            ],
            [
                'question'=> 'Нужно ли сначала ремонтировать автомобиль?',
                'answer'=> 'Для обращения предварительный ремонт не требуется. Опишите известные дефекты и приложите фотографии: оценим автомобиль в его текущем состоянии.',
            ],
        ],
        'footer'=> 'Выкуп автомобилей в Санкт-Петербурге и Ленинградской области начинается с оценки конкретной машины. Отправьте её данные и фотографии, чтобы обсудить состояние, осмотр и предложение по цене.',
    ],
    'srochnyj-vykup-avto'=> [
        'context_h2'=> 'Как организовать срочный выкуп авто',
        'intro'=> 'Если продажу нужно организовать без промедления, сообщите желаемый срок и место стоянки — согласуем дальнейшие шаги.',
        'cards'=> [
            [
                'title'=> 'Желаемый срок продажи',
                'text'=> 'Укажите, к какому сроку хотите продать машину. Возможность осмотра и оформления обсудим при обращении.',
                'icon'=> 'fa-clock',
            ],
            [
                'title'=> 'Место и доступ к машине',
                'text'=> 'Сообщите адрес стоянки и может ли автомобиль передвигаться. Это поможет подготовить осмотр.',
                'icon'=> 'fa-map-marker-alt',
            ],
            [
                'title'=> 'Условия до оформления',
                'text'=> 'Заранее обсудим состояние машины, предварительную оценку и порядок действий, чтобы не упустить важные детали.',
                'icon'=> 'fa-check-circle',
            ],
        ],
        'faqs'=> [
            [
                'question'=> 'Что указать, если продажа нужна срочно?',
                'answer'=> 'Сообщите марку, модель, год, пробег, состояние и место стоянки. Добавьте фотографии и желаемый срок продажи — эти данные помогут обсудить возможность выкупа.',
            ],
            [
                'question'=> 'Как согласовать время осмотра?',
                'answer'=> 'Время и место осмотра согласовываем при обсуждении заявки. Укажите удобные для вас варианты и ограничения по доступу к автомобилю.',
            ],
            [
                'question'=> 'Цена по фотографиям окончательная?',
                'answer'=> 'Нет, по фото обсуждаем предварительную стоимость. Итоговое предложение зависит от результатов осмотра; цену согласовываем до оформления выкупа.',
            ],
        ],
        'footer'=> 'Срочный выкуп авто в СПб и Ленобласти требует понятных исходных данных. Расскажите о машине, месте стоянки и желаемом сроке: обсудим оценку и доступные варианты осмотра.',
    ],
    'skupka-avto'=> [
        'context_h2'=> 'Какие автомобили рассматриваем при скупке',
        'intro'=> 'Сравниваем характеристики и фактическое состояние: у исправной машины, автомобиля после ДТП и авто с поломкой разные особенности оценки.',
        'cards'=> [
            [
                'title'=> 'Исправные автомобили',
                'text'=> 'Для машины на ходу важны пробег, комплектация, обслуживание и состояние кузова и салона.',
                'icon'=> 'fa-car',
            ],
            [
                'title'=> 'Авто с большим пробегом',
                'text'=> 'Оцениваем не только показания одометра, но и износ основных узлов, особенности эксплуатации и известные дефекты.',
                'icon'=> 'fa-tachometer-alt',
            ],
            [
                'title'=> 'Машины с повреждениями',
                'text'=> 'Пришлите общий вид автомобиля и крупные планы повреждений. Отдельно сообщите, может ли он передвигаться.',
                'icon'=> 'fa-crash',
            ],
        ],
        'faqs'=> [
            [
                'question'=> 'Рассматриваете машины разных марок и возрастов?',
                'answer'=> 'Да, можно предложить к оценке автомобили разных марок и годов выпуска. Стоимость обсуждаем по характеристикам и состоянию конкретной машины.',
            ],
            [
                'question'=> 'Можно предложить автомобиль после ДТП?',
                'answer'=> 'Да, рассматриваем и повреждённые машины. Добавьте фотографии со всех сторон и крупные планы дефектов, укажите известные неисправности и может ли авто передвигаться.',
            ],
            [
                'question'=> 'Влияет ли комплектация на оценку?',
                'answer'=> 'Да, комплектация учитывается вместе с годом выпуска, пробегом и состоянием. Укажите двигатель, коробку передач и значимое оборудование, если эти данные известны.',
            ],
        ],
        'footer'=> 'Скупка автомобилей в Санкт-Петербурге и Ленинградской области охватывает машины с разным пробегом и состоянием. Для предметной оценки нужны данные автомобиля и фотографии его особенностей.',
    ],
    'prodat-avto'=> [
        'context_h2'=> 'Как подготовиться к продаже автомобиля',
        'intro'=> 'Продажа начинается с понятного предложения: расскажите о машине, получите оценку и обсудите условия перед оформлением.',
        'cards'=> [
            [
                'title'=> 'Прямое обращение',
                'text'=> 'Чтобы обсудить продажу Автокаю, достаточно оставить заявку с данными автомобиля и контактом для связи.',
                'icon'=> 'fa-user',
            ],
            [
                'title'=> 'Понятная оценка',
                'text'=> 'Сообщите пробег, комплектацию и известные дефекты. Обсудим, как эти особенности учитываются в предложении.',
                'icon'=> 'fa-calculator',
            ],
            [
                'title'=> 'Согласованные условия',
                'text'=> 'До оформления обсудим стоимость, способ расчёта и сведения, необходимые для подготовки договора.',
                'icon'=> 'fa-file-signature',
            ],
        ],
        'faqs'=> [
            [
                'question'=> 'Нужно ли размещать объявление перед обращением?',
                'answer'=> 'Нет, обратиться в Автокай можно напрямую. Укажите данные машины и приложите фотографии — наличие объявления для первоначальной оценки не требуется.',
            ],
            [
                'question'=> 'Как понять, подходит ли мне предложение?',
                'answer'=> 'Сначала обсудим предварительную оценку, затем состояние на осмотре и итоговую сумму. До оформления вы сможете уточнить условия и решить, подходит ли вам продажа.',
            ],
            [
                'question'=> 'О каких особенностях машины нужно сообщить?',
                'answer'=> 'Укажите известные повреждения, поломки и особенности документов. Если машина в кредите или залоге, сообщите об этом заранее: порядок сделки потребуется согласовать с банком.',
            ],
        ],
        'footer'=> 'Продать авто в СПб и Ленобласти можно через прямое обращение в Автокай. Начните с данных и фотографий машины, затем обсудите оценку и условия продажи до оформления договора.',
    ],
    'avtovykup'=> [
        'context_h2'=> 'Этапы автовыкупа: от заявки до расчёта',
        'intro'=> 'Выкуп проходит по согласованным этапам: знакомство с машиной, осмотр, обсуждение цены и оформление сделки.',
        'cards'=> [
            [
                'title'=> 'Заявка и фотографии',
                'text'=> 'Отправьте характеристики машины и фото. По этим данным обсудим состояние и предварительную оценку.',
                'icon'=> 'fa-camera',
            ],
            [
                'title'=> 'Осмотр и договор',
                'text'=> 'После осмотра согласуем итоговую стоимость и условия, затем подготовим оформление выкупа.',
                'icon'=> 'fa-file-signature',
            ],
            [
                'title'=> 'Способ расчёта',
                'text'=> 'Доступны наличные или перевод. Подходящий способ и порядок оплаты согласовываем до оформления.',
                'icon'=> 'fa-money-bill-wave',
            ],
        ],
        'faqs'=> [
            [
                'question'=> 'Из каких этапов состоит автовыкуп?',
                'answer'=> 'Вы оставляете заявку и данные машины. Затем обсуждаем предварительную оценку, согласуем осмотр, итоговую цену и условия. При согласии сторон оформляем договор и расчёт.',
            ],
            [
                'question'=> 'Когда обсуждается способ оплаты?',
                'answer'=> 'Способ и порядок расчёта согласовываем до оформления сделки. Можно обсудить наличные или перевод с учётом условий конкретного выкупа.',
            ],
            [
                'question'=> 'Можно начать оценку кредитного автомобиля?',
                'answer'=> 'Да, сообщите данные машины, банк и известный остаток кредита. Стоимость автомобиля оценивается отдельно, а порядок погашения и расчётов согласовывается с банком до сделки.',
            ],
        ],
        'footer'=> 'Автовыкуп в Санкт-Петербурге и Ленинградской области включает оценку, осмотр и оформление согласованных условий. Данные машины и фотографии помогут начать обсуждение сделки.',
    ],
    'prodat-mashinu-bystro'=> [
        'context_h2'=> 'Что подготовить для быстрой продажи машины',
        'intro'=> 'Полная заявка помогает сократить уточнения: добавьте фотографии, основные характеристики и честное описание состояния.',
        'cards'=> [
            [
                'title'=> 'Покажите машину со всех сторон',
                'text'=> 'Добавьте общий вид кузова, салон и крупные планы дефектов. Хорошо различимые детали помогут обсудить оценку.',
                'icon'=> 'fa-camera',
            ],
            [
                'title'=> 'Соберите основные данные',
                'text'=> 'Укажите марку, модель, год, пробег и комплектацию. Если какие-то сведения неизвестны, сообщите об этом.',
                'icon'=> 'fa-file-invoice',
            ],
            [
                'title'=> 'Уточните детали осмотра',
                'text'=> 'Оставьте контакт для связи, место стоянки и удобное время. Сообщите, заводится ли автомобиль и может ли ехать.',
                'icon'=> 'fa-phone',
            ],
        ],
        'faqs'=> [
            [
                'question'=> 'Какие фотографии подготовить для оценки?',
                'answer'=> 'Снимите машину со всех сторон, салон и известные повреждения крупным планом. Лучше прислать актуальные фото, на которых хорошо различимо текущее состояние автомобиля.',
            ],
            [
                'question'=> 'Какие сведения помогают избежать уточнений?',
                'answer'=> 'Марка, модель, год, пробег, комплектация и известные неисправности. Также полезны место стоянки, возможность передвижения автомобиля и удобное время для связи.',
            ],
            [
                'question'=> 'Нужно привозить машину для первого обращения?',
                'answer'=> 'Начать можно с заявки и фотографий, без поездки с автомобилем. После предварительного обсуждения согласуем, где и когда осмотреть машину.',
            ],
        ],
        'footer'=> 'Чтобы быстрее перейти к обсуждению продажи машины в СПб и Ленобласти, подготовьте её данные и фотографии. Полное описание поможет оценить состояние и согласовать осмотр с меньшим числом уточнений.',
    ],
    'avtovykup-v-spb'=> [
        'context_h2'=> 'Автовыкуп с осмотром в Санкт-Петербурге и области',
        'intro'=> 'Сообщите, где находится автомобиль: согласуем место осмотра в Санкт-Петербурге или Ленинградской области.',
        'cards'=> [
            [
                'title'=> 'Город и Ленинградская область',
                'text'=> 'Укажите район или населённый пункт и адрес стоянки. Возможность и время выезда обсудим по вашей заявке.',
                'icon'=> 'fa-map-marker-alt',
            ],
            [
                'title'=> 'Осмотр у автомобиля',
                'text'=> 'Заранее сообщите об особенностях доступа: закрытая территория, паркинг или ограничения на въезд.',
                'icon'=> 'fa-car',
            ],
            [
                'title'=> 'Автомобиль не на ходу',
                'text'=> 'Опишите место стоянки и состояние колёс. Эти сведения нужны, чтобы согласовать осмотр и перевозку машины.',
                'icon'=> 'fa-tools',
            ],
        ],
        'faqs'=> [
            [
                'question'=> 'Выезжаете ли за пределы Санкт-Петербурга?',
                'answer'=> 'Да, работаем также в Ленинградской области. Сообщите населённый пункт и место стоянки — обсудим возможность и время осмотра по вашему адресу.',
            ],
            [
                'question'=> 'Можно согласовать осмотр у места стоянки?',
                'answer'=> 'Сообщите адрес и удобные варианты времени. Если автомобиль находится на закрытой территории или в паркинге, заранее уточните условия доступа для осмотра.',
            ],
            [
                'question'=> 'Что указать, если машина не на ходу?',
                'answer'=> 'Опишите неисправность, место стоянки, состояние колёс и доступ к автомобилю. Для машин не на ходу предусмотрен бесплатный эвакуатор; детали перевозки согласовываем заранее.',
            ],
        ],
        'footer'=> 'Автокай проводит оценку и выкуп автомобилей в Санкт-Петербурге и Ленинградской области. Укажите место стоянки и особенности доступа к машине, чтобы согласовать осмотр и при необходимости перевозку.',
    ],
];
$pageContext = null;
$pageFaqs = null;
$pageFaqTitle = 'Вопросы о выкупе автомобиля';
$pageRelatedServices = [];
$footerTopicTitle = $pageH1;
$footerTopicParagraphs = [$pageDescription];
if ($isServicePage) {
    $contextIcons = ['fa-car', 'fa-tools', 'fa-camera', 'fa-check-circle'];
    $contextCards = [];
    foreach ($service['vehicles'] as $index => $vehicle) {
        $contextCards[] = $vehicle + ['icon' => $contextIcons[$index % count($contextIcons)]];
    }
    $pageContext = ['context_h2' => $service['vehicles_title'], 'intro' => $service['vehicles_intro'], 'cards' => $contextCards];
    $pageFaqs = $service['faq'];
    $pageFaqTitle = $service['faq_title'];
    $pageRelatedServices = $service['related'];
    $footerTopicParagraphs = [$service['intro'], $service['pricing_intro']];
} elseif ($isCampaignPage || $isAutovykupPage) {
    $profileSlug = $isAutovykupPage ? 'avtovykup-v-spb' : $serviceSlug;
    $pageContext = $campaignSeoProfiles[$profileSlug];
    $pageFaqs = $pageContext['faqs'];
    $pageFaqTitle = 'Ответы на вопросы: ' . ($isAutovykupPage ? 'Автовыкуп в СПб' : $campaignPage['hero_title']);
    $pageRelatedServices = match ($profileSlug) {
        'vykup-avto' => ['skupka-avto', 'vykup-avto-s-probegom', 'vykup-bityh-avto', 'vykup-neispravnyh-avto'],
        'srochnyj-vykup-avto' => ['prodat-mashinu-bystro', 'avtovykup-v-spb'],
        'skupka-avto' => ['vykup-avto-s-probegom', 'vykup-bityh-avto', 'prodat-avto'],
        'prodat-avto' => ['prodat-mashinu-bystro', 'vykup-kreditnyh-avto'],
        'prodat-mashinu-bystro' => ['srochnyj-vykup-avto', 'prodat-avto'],
        'avtovykup-v-spb' => ['srochnyj-vykup-avto', 'vykup-neispravnyh-avto'],
        default => [],
    };
    $footerTopicParagraphs = [$pageContext['footer'], 'Предварительная оценка по фотографиям помогает обсудить предложение. Итоговую цену и порядок расчёта согласовываем после осмотра автомобиля.'];
} elseif ($isStationHero) {
    $pageFaqTitle = 'Вопросы о выкупе у метро';
    $pageFaqs = [
        ['question' => 'Как продать авто у метро «' . $stationHeroName . '»?', 'answer' => 'Укажите марку, модель, год, пробег и место стоянки. После предварительной оценки по фотографиям согласуем осмотр автомобиля и обсудим условия выкупа.'],
        ['question' => 'Можно начать оценку без поездки с автомобилем?', 'answer' => 'Да, начните с данных машины и актуальных фотографий. Оценка по фото предварительная; окончательное предложение обсуждаем после осмотра.'],
        ['question' => 'Что сообщить, если автомобиль не на ходу?', 'answer' => 'Опишите неисправность, место стоянки и доступ к машине. Для автомобиля не на ходу предусмотрен бесплатный эвакуатор; время и детали перевозки согласуем заранее.'],
    ];
    $footerTopicParagraphs[] = 'Оценщик выезжает к автомобилю. Сообщите точное место стоянки и особенности доступа, чтобы согласовать осмотр и при необходимости перевозку машины.';
}
$showServiceDetails = $isAutovykupPage
    || ($isCampaignPage && $serviceSlug !== 'avtovykup')
    || ($isServicePage && $serviceSlug !== 'vykup-avto-posle-dtp');
$relatedServiceTitles = $serviceHeroTitles + array_map(static fn($page) => $page['hero_title'], $campaignPages)
    + ['avtovykup-v-spb' => 'Автовыкуп в СПб'];
$pageRelatedServices = array_values(array_filter($pageRelatedServices, static fn($slug) => is_string($slug) && isset($relatedServiceTitles[$slug]) && $slug !== $serviceSlug));
$pageBreadcrumbs = [];
if (!$isHomeHero) {
    $pageBreadcrumbs[] = ['name' => 'Главная', 'url' => 'https://avtokai.ru/'];
    if ($isServicePage) $pageBreadcrumbs[] = ['name' => 'Выкуп автомобилей', 'url' => 'https://avtokai.ru/vykup-avto/'];
    $breadcrumbName = $isStationHero ? 'У метро «' . $stationHeroName . '»'
        : ($isServicePage ? $serviceHeroTitles[$serviceSlug] : ($isCampaignPage ? $campaignPage['hero_title'] : 'Автовыкуп в СПб'));
    $pageBreadcrumbs[] = ['name' => $breadcrumbName, 'url' => $canonicalUrl];
}

// Chrome's requested desktop mode declares a desktop UA with a 980px viewport.
// Keep the normal mobile/tablet layout; use one shared threshold for desktop requests.
$heroRequestAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
$heroDeclaredDesktop = is_string($heroRequestAgent) && strlen($heroRequestAgent) <= 2048
    && preg_match('/(?:Windows NT|X11|Macintosh|CrOS)/i', $heroRequestAgent) === 1
    && preg_match('/(?:Mobile|Android|iPhone|iPad|iPod)/i', $heroRequestAgent) === 0;
$phoneHeroMobileMaxWidth = $isPhoneHero && $heroDeclaredDesktop ? 979 : 1200;
$phoneHeroDesktopMinWidth = $phoneHeroMobileMaxWidth + 1;
if ($isPhoneHero) header('Vary: User-Agent', false);

// ============================================
// HTML ЛЕНДИНГ
// ============================================
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="google-site-verification" content="Qtt_eQi9Y5hzIkSDKlEXg9WsEuWZ9JVgNvK6f9U6BNE">
    <meta name="yandex-verification" content="e994e03af4673d5c">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <script id="logo-reload-top">
    (() => {
        const storageKey = 'avtokai_logo_reload_top_v1';
        const page = window.location.pathname + window.location.search;
        let pending = null;
        let reloading = false;
        try {
            const raw = window.sessionStorage.getItem(storageKey);
            if (raw !== null) {
                window.sessionStorage.removeItem(storageKey);
                const value = JSON.parse(raw);
                const age = Date.now() - value?.createdAt;
                if (value?.version === 1 && value.page === page
                    && (value.previousMode === 'auto' || value.previousMode === 'manual')
                    && Number.isFinite(age) && age >= 0 && age <= 120000) pending = value;
            }
        } catch (_) { /* Storage can be unavailable; the logo still reloads. */ }
        function scrollTopNow() {
            try { window.scrollTo({top: 0, left: 0, behavior: 'instant'}); } catch (_) {}
        }
        function setRestoration(mode) {
            try {
                if ('scrollRestoration' in window.history) window.history.scrollRestoration = mode;
            } catch (_) {}
        }
        function nextFrame(callback) {
            try { window.requestAnimationFrame(callback); } catch (_) { callback(); }
        }
        if (pending) {
            // Reset early, then restore the mode before later scripts push entries.
            setRestoration('manual');
            scrollTopNow();
            setRestoration(pending.previousMode);
            window.addEventListener('pageshow', () => {
                scrollTopNow();
                nextFrame(() => {
                    scrollTopNow();
                    nextFrame(() => {
                        scrollTopNow();
                        setRestoration(pending.previousMode);
                    });
                });
            }, {once: true});
        }
        window.reloadCurrentPageFromTop = () => {
            if (reloading) return;
            reloading = true;
            let previousMode = 'auto';
            try {
                if (window.history.scrollRestoration === 'manual') previousMode = 'manual';
            } catch (_) {}
            const request = {version: 1, page: window.location.pathname + window.location.search,
                previousMode, createdAt: Date.now()};
            let saved = false;
            try {
                const encoded = JSON.stringify(request);
                window.sessionStorage.setItem(storageKey, encoded);
                saved = window.sessionStorage.getItem(storageKey) === encoded;
            } catch (_) {}
            // A failed one-shot write must not leave manual restoration enabled.
            if (saved) setRestoration('manual');
            try {
                let state = window.history.state;
                if (state && typeof state === 'object'
                    && Object.prototype.hasOwnProperty.call(state, '__avtokaiModalV1')) {
                    state = Array.isArray(state) ? Object.assign(state.slice(), state) : {...state};
                    delete state.__avtokaiModalV1;
                }
                window.history.replaceState(state, '', request.page);
            } catch (_) { /* A denied history operation must not prevent reload. */ }
            scrollTopNow();
            window.location.reload();
        };
    })();
    </script>
    
    <title><?= pageEscape($pageTitle) ?></title>
    <meta name="description" content="<?= pageEscape($pageDescription) ?>">
    
    <meta name="author" content="Автокай">
    <meta name="robots" content="index, follow">
    
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Автокай">
    <meta property="og:title" content="<?= pageEscape($pageTitle) ?>">
    <meta property="og:description" content="<?= pageEscape($pageDescription) ?>">
    <meta property="og:image" content="https://avtokai.ru/img/optimized/logo.webp?v=b841bce2">
    <meta property="og:url" content="<?= htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:locale" content="ru_RU">
    
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= pageEscape($pageTitle) ?>">
    <meta name="twitter:description" content="<?= pageEscape($pageDescription) ?>">
    <meta name="twitter:image" content="https://avtokai.ru/img/optimized/logo.webp?v=b841bce2">
    <meta property="og:image:width" content="440">
    <meta property="og:image:height" content="247">
    <meta property="og:image:alt" content="Автокай — срочный выкуп автомобилей">
    <meta name="twitter:image:alt" content="Автокай — срочный выкуп автомобилей">
    
    <link rel="canonical" href="<?= htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8') ?>">
    <?php if ($isPhoneHero): ?>
    <link rel="preload" href="<?= $portraitHeroImageUrl ?>" as="image" type="image/webp" media="(max-width: <?= $phoneHeroMobileMaxWidth ?>px)" fetchpriority="high">
<?php if ($isDesktopPhotoHero): ?>    <link rel="preload" href="/img/optimized/hero-prodat-phone-20261116.webp?v=0141e18b9b90" as="image" type="image/webp" media="(min-width: <?= $phoneHeroDesktopMinWidth ?>px)" fetchpriority="high"><?php else: ?>
    <link rel="preload" href="/hero-car.jpg?v=fa086346" as="image" media="(min-width: <?= $phoneHeroDesktopMinWidth ?>px)" fetchpriority="high">
<?php endif; ?>
    <?php else: ?>
    <link rel="preload" href="/hero-car.jpg?v=fa086346" as="image" fetchpriority="high">
    <?php endif; ?>
    <link rel="preload" href="/fonts/fa-solid-900.woff2?v=646458d5" as="font" type="font/woff2" crossorigin>
  
    <style id="system-fonts">
        :root {
            --font-system: -apple-system, BlinkMacSystemFont, 'SF Pro Display',
                           'Helvetica Neue', 'Segoe UI', Roboto, Arial, sans-serif;
            --font-system-bold: -apple-system, BlinkMacSystemFont, 'SF Pro Display',
                                'Helvetica Neue', 'Segoe UI', Roboto, Arial, sans-serif;
        }
        body { font-family: var(--font-system); font-weight: 400; }
        h1, h2, h3, h4, h5, h6, .section-title, .btn, .nav-link,
        .header-phone, .footer-title, .hero-stat-number, .step-number {
            font-weight: 700; font-family: var(--font-system-bold);
        }
        .hero h1 { font-weight: 800; }
    </style>
    

    <style id="font-awesome-local">
        .fa, .fa-brands, .fa-regular, .fa-solid, .fab, .far, .fas {
            -moz-osx-font-smoothing: grayscale;
            -webkit-font-smoothing: antialiased;
            display: inline-block;
            font-style: normal;
            font-variant: normal;
            line-height: 1;
            text-rendering: auto;
        }
        
        .fa, .fa-solid, .fas { font-family: "Font Awesome 6 Free"; font-weight: 900; }
        .fa-regular, .far { font-family: "Font Awesome 6 Free"; font-weight: 400; }
        .fa-brands, .fab { font-family: "Font Awesome 6 Brands"; font-weight: 400; }
        
        .fa-spin { animation: fa-spin 2s infinite linear; }
        @keyframes fa-spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
        
        @font-face {
            font-family: 'Font Awesome 6 Free';
            font-style: normal;
            font-weight: 900;
            font-display: swap;
            src: url('/fonts/fa-solid-900.woff2?v=646458d5') format('woff2');
        }
        
        @font-face {
            font-family: 'Font Awesome 6 Brands';
            font-style: normal;
            font-weight: 400;
            font-display: swap;
            src: url('/fonts/fa-brands-400.woff2?v=3eedaed8') format('woff2');
        }
    
.fa-calculator:before { content: "\f1ec"; }
.fa-check-circle:before { content: "\f058"; }
.fa-clock:before { content: "\f017"; }
.fa-bolt:before { content: "\f0e7"; }
.fa-user:before { content: "\f007"; }
.fa-car:before { content: "\f1b9"; }
.fa-calendar:before { content: "\f133"; }
.fa-tachometer-alt:before { content: "\f625"; }
.fa-ruble-sign:before { content: "\f158"; }
.fa-lock:before { content: "\f023"; }
.fa-phone:before { content: "\f095"; }
.fa-envelope:before { content: "\f0e0"; }
.fa-map-marker-alt:before { content: "\f3c5"; }
.fa-money-bill-wave:before { content: "\f53a"; }
.fa-truck:before { content: "\f0d1"; }
.fa-subway:before { content: "\f239"; }
.fa-camera:before { content: "\f030"; }
.fa-file-signature:before { content: "\f573"; }
.fa-shield-alt:before { content: "\f3ed"; }
.fa-chevron-down:before { content: "\f078"; }
.fa-chevron-up:before { content: "\f077"; }
.fa-chevron-right:before { content: "\f054"; }
.fa-times:before { content: "\f00d"; }
.fa-spinner:before { content: "\f110"; }
.fa-star:before { content: "\f005"; }
.fa-check:before { content: "\f00c"; }
.fa-building:before { content: "\f1ad"; }
.fa-tools:before { content: "\f7d9"; }
.fa-file-invoice:before { content: "\f570"; }
.fa-key:before { content: "\f084"; }
.fa-flag:before { content: "\f024"; }
.fa-crash:before { content: "\f5e1"; }
.fa-gavel:before { content: "\f0e3"; }
.fa-telegram-plane:before { content: "\f2c6"; }
.fa-telegram:before { content: "\f2c6"; }
.fa-whatsapp:before { content: "\f232"; }
.fa-fire:before { content: "\f06d"; }
    </style>
    <!-- ФАВИКОНЫ -->
    <link rel="icon" type="image/x-icon" href="/ico/favicon.ico?v=4650c4a1">
    <link rel="apple-touch-icon" sizes="57x57" href="/ico/apple-icon-57x57.png?v=4650c4a1">
    <link rel="apple-touch-icon" sizes="60x60" href="/ico/apple-icon-60x60.png?v=4650c4a1">
    <link rel="apple-touch-icon" sizes="72x72" href="/ico/apple-icon-72x72.png?v=4650c4a1">
    <link rel="apple-touch-icon" sizes="76x76" href="/ico/apple-icon-76x76.png?v=4650c4a1">
    <link rel="apple-touch-icon" sizes="114x114" href="/ico/apple-icon-114x114.png?v=4650c4a1">
    <link rel="apple-touch-icon" sizes="120x120" href="/ico/apple-icon-120x120.png?v=4650c4a1">
    <link rel="apple-touch-icon" sizes="144x144" href="/ico/apple-icon-144x144.png?v=4650c4a1">
    <link rel="apple-touch-icon" sizes="152x152" href="/ico/apple-icon-152x152.png?v=4650c4a1">
    <link rel="apple-touch-icon" sizes="180x180" href="/ico/apple-icon-180x180.png?v=4650c4a1">
    <link rel="icon" type="image/png" sizes="192x192" href="/ico/android-icon-192x192.png?v=4650c4a1">
    <link rel="icon" type="image/png" sizes="32x32" href="/ico/favicon-32x32.png?v=4650c4a1">
    <link rel="icon" type="image/png" sizes="96x96" href="/ico/favicon-96x96.png?v=4650c4a1">
    <link rel="icon" type="image/png" sizes="16x16" href="/ico/favicon-16x16.png?v=4650c4a1">
    <link rel="manifest" href="/ico/manifest.json?v=4650c4a1">
    <meta name="msapplication-TileColor" content="#e53e3e">
    <meta name="msapplication-TileImage" content="/ico/ms-icon-144x144.png?v=4650c4a1">
    <meta name="theme-color" content="#e53e3e">
    
    <!-- ЯНДЕКС МЕТРИКА - ПРАВИЛЬНОЕ РАЗМЕЩЕНИЕ -->
    <script>
    (function(m,e,t,r,i,k,a){m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};
    m[i].l=1*new Date();
    for (var j = 0; j < document.scripts.length; j++) {if (document.scripts[j].src === r) { return; }}
    k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)})
    (window, document, 'script', 'https://mc.yandex.ru/metrika/tag.js', 'ym');

    ym(106799647, 'init', {
        clickmap: true,
        trackLinks: true,
        accurateTrackBounce: true,
        webvisor: true,
        ecommerce: false
    });
    </script>
    
    <link rel="stylesheet" href="/css/shared-layout.css?v=8a5181157447">
    <style>
        @media (max-width: <?= $phoneHeroMobileMaxWidth ?>px) {
            .container { padding: 0 20px; }
            .benefits-grid,
            .special-grid,
            .cases-grid,
            .steps-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .hero-grid {
                grid-template-columns: 1fr;
            }
            .footer-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .steps-grid:before {
                display: none;
            }
            .hero h1 {
                font-size: 2.8rem;
            }
        }
        
        @media (max-width: 1280px) {
            .burger-menu {
                display: flex;
            }
        }

        @media (max-width: 992px) {
            .reviews-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
        
        @media (max-width: 768px) {
            .hero {
                padding: 140px 0 60px;
            }
            .hero h1 {
                font-size: 2rem;
            }
            .hero-features {
                flex-direction: column;
                gap: 15px;
            }
            .hero-buttons {
                flex-direction: column;
            }
            .form-grid {
                grid-template-columns: 1fr;
            }
            .photo-upload-group {
                grid-column: span 1;
            }
            .benefits-grid,
            .special-grid,
            .cases-grid,
            .reviews-grid,
            .steps-grid,
            .contacts-grid,
            .footer-grid {
                grid-template-columns: 1fr;
            }
            .section {
                padding: 60px 0;
            }
            .section-title {
                font-size: 1.8rem;
            }
            .contacts-grid {
                gap: 30px;
            }
            .contact-item {
                align-items: flex-start;
            }
            .contact-text strong {
                font-size: 1.1rem;
            }
            .contacts-map iframe {
                height: 350px;
            }
            .footer-phone {
                font-size: 1.5rem;
            }
            .modal-content {
                padding: 30px 20px;
            }
            .modal-content h3 {
                font-size: 1.5rem;
            }
        }
        
        @media (max-width: 480px) {
            .logo-img { width: 176px; height: 44px; }
            .container {
                padding: 0 15px;
            }
            .hero h1 {
                font-size: 1.6rem;
            }
            .hero-subtitle {
                font-size: 1rem;
            }
            .hero-stats {
                flex-wrap: wrap;
                justify-content: space-between;
            }
            .hero-stat-number {
                font-size: 1.6rem;
            }
            .hero-stat-label {
                font-size: 0.8rem;
            }
            .form-card {
                padding: 25px 20px;
            }
            .photo-gallery {
                grid-template-columns: repeat(3, 1fr);
                gap: 8px;
            }
            .photo-thumb .remove-photo-small {
                opacity: 1;
                width: 36px;
                height: 36px;
            }
            .contacts-info h2 {
                font-size: 1.5rem;
            }
            .contact-icon {
                width: 45px;
                height: 45px;
                font-size: 1.1rem;
            }
            .contact-text {
                font-size: 0.95rem;
            }
            .contact-text strong {
                font-size: 1rem !important;
            }
            .contacts-map iframe {
                height: 300px;
                border-radius: 15px;
            }
            .footer-phone {
                font-size: 1.3rem !important;
            }
            .social-icon {
                width: 40px;
                height: 40px;
                font-size: 1.1rem;
            }
        }
        
        @media (max-width: 360px) {
            .logo-img { width: 164px; height: 41px; }
            .contacts-map iframe {
                height: 250px;
            }
            .footer-phone {
                font-size: 1.1rem !important;
            }
            .contact-text strong {
                font-size: 0.9rem !important;
            }
            
        }
        
        .nav-links {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .nav-link {
            color: white;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            position: relative;
            white-space: nowrap;
        }
        
        .header-phone {
            font-size: 1.3rem;
            font-weight: 800;
            color: white;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: .45em;
            letter-spacing: 0.5px;
            transition: color 0.3s ease, transform 0.3s ease;
            white-space: nowrap;
        }

        .header-phone-icon {
            flex: 0 0 1em;
            width: 1em;
            color: inherit;
            font-size: 1.1em;
            line-height: 1;
        }
        
        .phone-number {
            display: inline-block;
        }
        
        @media (max-width: 1300px) {
            .nav-links {
                gap: 15px;
            }
            
            .nav-link {
                font-size: 0.85rem;
            }
            
            .header-phone {
                font-size: 1.2rem;
            }
        }
        
        @media (max-width: 1150px) {
            .header-wrapper {
                flex-wrap: wrap;
            }
            
            .nav-menu {
                order: 3;
                width: 100%;
                margin-top: 15px;
                justify-content: space-between;
            }
            
            .nav-links {
                justify-content: flex-start;
                flex-wrap: wrap;
            }
            
            .header-phone-block {
                align-items: flex-end;
            }
        }
        
        @media (max-width: 1280px) {
            .nav-menu {
                position: fixed;
                top: var(--header-height, 80px);
                right: -100%;
                width: 85%;
                max-width: 260px;
                height: calc(100vh - var(--header-height, 80px));
                height: calc(100dvh - var(--header-height, 80px));
                background: #1a1a1a;
                flex-direction: column;
                align-items: flex-start;
                padding: 40px 16px;
                gap: 30px;
                transition: right 0.4s ease;
                box-shadow: -5px 0 30px rgba(0,0,0,0.3);
                z-index: 999;
                border-left: 3px solid var(--red);
                margin-top: 0;
            }
            
            .nav-menu.active {
                right: 0;
                animation: slideInRight 0.4s ease;
            }
            
            .nav-links {
                flex-direction: column;
                align-items: flex-start;
                width: 100%;
                gap: 20px;
            }
            
            .nav-link {
                font-size: 1.1rem;
                white-space: normal;
                max-width: 100%;
                text-align: left;
            }
            
            .header-phone-block {
                align-items: flex-start;
                width: 100%;
                padding-top: 20px;
                border-top: 1px solid rgba(255,255,255,0.1);
            }
            
            .header-phone {
                font-size: 1.2rem;
                white-space: normal;
                word-break: break-word;
            }
        }
        
        @media (max-width: 480px) {
            .header-phone {
                font-size: 1.1rem;
            }
            
            .phone-number {
                font-size: 1.1rem;
            }
        }

        /* ============================================ */
        /* ОБЛАКО ТЕГОВ МЕТРО */
        /* ============================================ */
        .metro-tags-section {
            background: linear-gradient(135deg, #0d0d0d, #1a1a1a);
            padding: 40px 0 30px;
            border-top: 3px solid #e53e3e;
            border-bottom: 1px solid #333;
        }

        .metro-tags-wrapper {
            text-align: center;
        }

        .metro-tags-title {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            min-height: 44px;
            margin-bottom: 0;
            flex-wrap: wrap;
            list-style: none;
            cursor: pointer;
        }

        .metro-tags-title::-webkit-details-marker {
            display: none;
        }

        .metro-tags-title:focus-visible {
            outline: 2px solid var(--red);
            outline-offset: 8px;
            border-radius: 4px;
        }

        .metro-tags-wrapper[open] .metro-tags-title {
            margin-bottom: 25px;
        }

        .metro-tags-title i {
            font-size: 2rem;
            color: #e53e3e;
            animation: pulse 2s infinite;
        }

        .metro-tags-label {
            font-size: 1.6rem;
            font-weight: 700;
            color: white;
            letter-spacing: 0.5px;
        }

        .metro-tags-label:after {
            content: '';
            display: block;
            width: 60px;
            height: 3px;
            background: #e53e3e;
            margin: 8px auto 0;
        }

        .metro-tags-toggle {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            width: 100%;
            color: #cbd5e1;
            font-size: 0.9rem;
        }

        .metro-tags-toggle:before {
            content: 'Показать районы';
        }

        .metro-tags-toggle:after {
            content: '';
            width: 8px;
            height: 8px;
            border-right: 2px solid currentColor;
            border-bottom: 2px solid currentColor;
            transform: translateY(-2px) rotate(45deg);
        }

        .metro-tags-wrapper[open] .metro-tags-toggle:before {
            content: 'Скрыть районы';
        }

        .metro-tags-wrapper[open] .metro-tags-toggle:after {
            transform: translateY(2px) rotate(225deg);
        }

        .metro-tags-cloud {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            align-items: center;
            gap: 10px 16px;
            padding: 10px 0;
        }

        .metro-tag {
            display: inline-block;
            color: #cbd5e1;
            text-decoration: none;
            font-weight: 500;
            padding: 6px 16px;
            border-radius: 25px;
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.06);
            transition: all 0.3s ease;
            white-space: nowrap;
            letter-spacing: 0.3px;
            font-family: 'Montserrat', sans-serif;
        }

        .metro-tag:hover {
            color: white;
            background: #e53e3e;
            border-color: #e53e3e;
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 8px 25px rgba(229,62,62,0.3);
        }

        .metro-tag.active {
            background: #e53e3e;
            color: white;
            border-color: #e53e3e;
            box-shadow: 0 8px 25px rgba(229,62,62,0.3);
        }

        .metro-tag.tag-sm { font-size: 0.75rem; padding: 4px 12px; }
        .metro-tag.tag-md { font-size: 0.85rem; padding: 6px 16px; }
        .metro-tag.tag-lg { font-size: 0.95rem; padding: 8px 20px; font-weight: 600; }
        .metro-tag.tag-xl { font-size: 1.05rem; padding: 10px 24px; font-weight: 700; }

        @media (max-width: 768px) {
            .metro-tags-label { font-size: 1.2rem; }
            .metro-tags-title i { font-size: 1.5rem; }
            .metro-tags-cloud { gap: 8px 12px; }
            .metro-tag { font-size: 0.7rem !important; padding: 4px 12px !important; white-space: normal; word-break: break-word; }
            .metro-tag.tag-xl { font-size: 0.8rem !important; padding: 5px 14px !important; }
            .metro-tag.tag-lg { font-size: 0.75rem !important; padding: 4px 12px !important; }
        }

        @media (max-width: 480px) {
            .metro-tags-section { padding: 25px 0 20px; }
            .metro-tags-label { font-size: 1rem; }
            .metro-tags-cloud { gap: 6px 10px; }
            .metro-tag { font-size: 0.6rem !important; padding: 3px 10px !important; border-radius: 20px; }
        }

        /* Стили для SEO-текста */
        .station-seo-content {
            color: #1a1a1a;
            line-height: 1.8;
        }

        .station-seo-content h2 {
            font-size: 1.8rem;
            margin-bottom: 20px;
            color: #1a1a1a;
        }

        .station-seo-content h3 {
            font-size: 1.4rem;
            margin: 30px 0 15px;
            color: #1a1a1a;
        }

        .station-seo-content h4 {
            font-size: 1.1rem;
            margin: 20px 0 10px;
            color: #1a1a1a;
        }

        .station-seo-content p {
            margin-bottom: 15px;
            color: #4a5568;
        }

        .station-seo-content ul, .station-seo-content ol {
            margin: 15px 0 20px 25px;
        }

        .station-seo-content ul li, .station-seo-content ol li {
            margin-bottom: 8px;
            color: #4a5568;
        }

        .station-seo-content a {
            color: #e53e3e;
            text-decoration: none;
        }

        .station-seo-content a:hover {
            text-decoration: underline;
        }

        .station-seo-content strong {
            color: #1a1a1a;
        }
        .hot-lead { padding: 30px 0; background: var(--light); }
        .hot-lead-box { display: flex; align-items: center; justify-content: space-between; gap: 24px; flex-wrap: wrap;
            background: #fff; border: 2px solid var(--red); border-radius: 16px; padding: 24px 30px; box-shadow: 0 8px 30px rgba(229,62,62,.15); }
        .hot-lead-badge { display: inline-block; background: var(--red-dark); color: #fff; border-radius: 20px; padding: 4px 14px; font-size: .85rem; font-weight: 700; margin-bottom: 8px; }
        .hot-lead-text h2 { font-size: 1.4rem; margin-bottom: 6px; }
        .hot-lead-text h2 b { color: var(--red); font-size: 1.8rem; }
        .hot-lead-text p { color: var(--gray); }
        .vslider {
            --video-max-height: min(600px, calc(80vh - var(--header-height, 80px)));
            position: relative;
            min-width: 0;
            width: 100%;
            max-width: calc(var(--video-max-height) * 2.25 + 60px);
            margin-inline: auto;
        }
        @supports (height: 1svh) {
            .vslider { --video-max-height: min(600px, calc(80svh - var(--header-height, 80px))); }
        }
        .vslider-track { position: relative; display: flex; gap: 20px; overflow-x: auto; scroll-snap-type: x mandatory; scroll-behavior: smooth; scrollbar-width: none; }
        .vslider-track::-webkit-scrollbar { display: none; }
        .vslide { position: relative; flex: 0 0 calc((100% - 60px) / 4); min-width: 0; scroll-snap-align: start; border-radius: 16px; overflow: hidden; background: #000; aspect-ratio: 9/16; }
        .vslide video { display: block; width: 100%; height: 100%; object-fit: contain; }
        .video-loop-edge { display: none; pointer-events: none; }
        .video-loop-edge img { display: block; width: 100%; height: 100%; object-fit: contain; }
        .vslide video::-webkit-media-controls-overlay-play-button { display: none; }
        .video-start { position: absolute; inset: 0; z-index: 1; display: block; border: 0; border-radius: inherit; background: transparent; cursor: pointer; }
        .vslide video:not([controls]) + .video-start:not([hidden])::before { content: ""; position: absolute; left: 50%; top: 50%; transform: translate(-50%, -50%); width: 58px; height: 58px; border: 2px solid rgba(255,255,255,.9); border-radius: 50%; background: rgba(0,0,0,.62); box-shadow: 0 4px 16px rgba(0,0,0,.28); pointer-events: none; }
        .vslide video:not([controls]) + .video-start:not([hidden])::after { content: ""; position: absolute; left: 50%; top: 50%; transform: translate(-38%, -50%); border-top: 11px solid transparent; border-bottom: 11px solid transparent; border-left: 18px solid #fff; pointer-events: none; }
        .video-start[hidden] { display: none; }
        .video-start:focus-visible, .vslide video:focus-visible { outline: 3px solid var(--red); outline-offset: -5px; }
        .vslider-controls { z-index: 3; position: absolute; inset: 0; display: flex; justify-content: space-between; align-items: center; pointer-events: none; }
        .vslider-controls[hidden] { display: none; }
        .vslider-arrow { pointer-events: auto; flex-shrink: 0; box-shadow: 0 4px 16px rgba(0,0,0,.2); display: inline-flex; align-items: center; justify-content: center; font-size: 30px; line-height: 1; padding: 0 0 4px; width: 48px; height: 48px; border-radius: 50%; border: 0; background: var(--red); color: #fff; cursor: pointer; }
        .vslider-arrow:disabled { visibility: hidden; cursor: default; }
        .vslider-arrow:focus-visible, .vslider-track:focus-visible { outline: 3px solid var(--red); outline-offset: 4px; }
        .vslider-arrow.left { transform: translateX(-50%); }
        .vslider-arrow.right { transform: translateX(50%); }
        @media (max-width: 1300px) {
            .vslider-controls { padding: 0 8px; }
            .vslider-arrow.left, .vslider-arrow.right { transform: none; }
        }
        @media (max-width: 600px) { .vslider-arrow { width: 44px; height: 44px; font-size: 28px; } }
        @media (max-width: 992px) {
            .vslider { max-width: calc(var(--video-max-height) * 1.2375 + 40px); }
            .vslide { flex-basis: calc((100% - 40px) / 2.2); }
        }
        @media (max-width: 600px) {
            .vslider { max-width: calc(var(--video-max-height) * .72115); }
            .vslider-track { gap: 12px; padding-inline: 11%; }
            .vslide { flex-basis: 100%; scroll-snap-align: center; }
            .video-loop-edge { display: block; }
        }
        .video-feedback[hidden] { display: none; }
        .video-feedback {
            position: absolute; left: 12px; right: 12px; bottom: 64px; z-index: 2;
            padding: 8px 12px; border-radius: 8px; background: rgba(0,0,0,.85);
            color: white; font-size: .85rem; line-height: 1.4; pointer-events: none;
        }
        @media (max-height: 480px) {
            .vslider-controls { padding: 0; }
            .vslider-arrow.left { transform: translateX(-50%); }
            .vslider-arrow.right { transform: translateX(50%); }
        }
        .evac-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .evac-grid picture { display: contents; }
        .evac-grid picture > source { display: none; }
        .evac-grid img { width: 100%; height: 100%; object-fit: cover; border-radius: 16px; }
        .evac-grid .evac-main { grid-column: span 2; max-height: 460px; }
        .team-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 24px; margin-top: 40px; }
        .team-card { min-width: 0; text-align: center; }
        .team-card img { width: min(140px, 100%); height: auto; aspect-ratio: 1; border-radius: 50%; object-fit: cover; border: 4px solid var(--red); margin-bottom: 14px; }
        .team-card h3 { font-size: 1.1rem; margin-bottom: 4px; }
        .team-card p { color: var(--gray); font-size: .95rem; }
        @media (max-width: 768px) {
            .team-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .hot-lead-box { padding: 20px; text-align: center; justify-content: center; }
        }
        .messenger-widget {
            --messenger-bottom: calc(28px + env(safe-area-inset-bottom, 0px));
            --messenger-edge: 30px;
            --messenger-size: 64px; --messenger-link-size: 52px; --messenger-icon-size: 44px;
            --messenger-radius: 104px; --messenger-rise: 104px;
            --messenger-diagonal-x: 74px; --messenger-diagonal-y: 74px;
            position: fixed; right: var(--messenger-edge); bottom: var(--messenger-bottom); z-index: 999;
            width: var(--messenger-size); height: var(--messenger-size);
        }
        .messenger-widget-toggle {
            position: absolute; top: 0; right: 0; z-index: 2;
            display: inline-flex; align-items: center; justify-content: center;
            width: var(--messenger-size);
            height: 100%; padding: 0; border: 0; border-radius: 50%;
            background: var(--button-red-bg);
            box-shadow: 0 7px 22px #a51b344d, inset 0 1px 0 #ffb2b259;
            color: white; font: inherit; cursor: pointer;
            transition: box-shadow .2s ease;
        }
        .messenger-widget-icon {
            position: relative; display: inline-flex; align-items: center; justify-content: center;
            width: var(--messenger-size); height: var(--messenger-size); flex-shrink: 0; border-radius: 50%;
            background: var(--button-red-bg);
            box-shadow: inset 0 0 0 1px #ffb2b273, -4px 0 14px #a51b3429;
        }
        .messenger-widget-icon svg { display: block; width: 40px; height: 40px; overflow: visible; pointer-events: none; }
        .messenger-widget-toggle::after {
            content: ''; position: absolute; inset: 0; z-index: -1;
            border: 2px solid #ff5968; border-radius: inherit;
            opacity: 0; pointer-events: none;
        }
        .messenger-widget:has(> .messenger-widget-panel[hidden]) > .messenger-widget-toggle:not(:hover):not(:focus-visible)::after {
            animation: messenger-invite-wave 4.8s ease-out infinite;
            animation-play-state: var(--messenger-invite-play-state, running);
        }
        .messenger-widget:has(> .messenger-widget-panel[hidden]) > .messenger-widget-toggle:not(:hover):not(:focus-visible) .messenger-widget-icon > svg {
            transform-origin: 50% 50%;
            animation: messenger-invite-wiggle 4.8s ease-in-out infinite;
            animation-play-state: var(--messenger-invite-play-state, running);
        }
        body:has(.modal.active, .phone-zoom-closing, .nav-menu.active, form:focus-within) .messenger-widget {
            --messenger-invite-play-state: paused;
        }
        @keyframes messenger-invite-wave {
            0% { opacity: 0; transform: scale(1); }
            4% { opacity: .55; }
            25%, 100% { opacity: 0; transform: scale(1.6); }
        }
        @keyframes messenger-invite-wiggle {
            0%, 4%, 28%, 100% { transform: rotate(0) scale(1); }
            8% { transform: rotate(-8deg) scale(1.06); }
            12% { transform: rotate(8deg) scale(1.06); }
            16% { transform: rotate(-6deg) scale(1.04); }
            20% { transform: rotate(4deg) scale(1.02); }
            24% { transform: rotate(0) scale(1); }
        }
        @media (max-width: <?= $phoneHeroMobileMaxWidth ?>px) {
            .form-in-view:has(.hero--sell) .messenger-widget { --messenger-invite-play-state: paused; }
        }
        @media (prefers-reduced-motion: reduce) {
            #messengerWidgetToggle::after,
            #messengerWidgetToggle .messenger-widget-icon > svg { animation: none !important; }
        }
        .messenger-widget-toggle:hover .messenger-widget-icon { filter: brightness(1.06); }
        .messenger-widget-toggle:focus-visible { outline: 3px solid white; outline-offset: 4px; }
        .messenger-status-dot {
            position: absolute; top: 3px; right: 3px; width: 13px; height: 13px;
            border: 2px solid white; border-radius: 50%; background: #19cb65;
            box-shadow: 0 1px 5px #06381933;
        }
        .messenger-typing-dot { transform-box: fill-box; transform-origin: center; animation: messenger-typing 1.5s ease-in-out infinite; }
        .messenger-typing-dot:nth-child(2) { animation-delay: .18s; }
        .messenger-typing-dot:nth-child(3) { animation-delay: .36s; }
        .messenger-cloud-close { display: none; }
        .messenger-widget-toggle[aria-expanded="true"] .messenger-status-dot,
        .messenger-widget-toggle[aria-expanded="true"] .messenger-chat-bubble,
        .messenger-widget-toggle[aria-expanded="true"] .messenger-typing-dots { display: none; }
        .messenger-widget-toggle[aria-expanded="true"] .messenger-cloud-close { display: block; }
        @keyframes messenger-typing {
            0%, 65%, 100% { opacity: .4; transform: translateY(0); }
            25% { opacity: 1; transform: translateY(-1px); }
        }
        .messenger-widget-panel {
            position: absolute; bottom: 0; right: 0;
            width: calc(var(--messenger-radius) + var(--messenger-size));
            height: calc(var(--messenger-rise) + var(--messenger-size));
            pointer-events: none;
        }
        .messenger-widget-panel[hidden] { display: none; }
        .messenger-widget-panel::before {
            content: ''; position: absolute;
            right: calc(var(--messenger-size) / 2); bottom: calc(var(--messenger-size) / 2);
            width: var(--messenger-radius); height: var(--messenger-rise);
            border: 2px solid #e53e3e60; border-right: 0; border-bottom: 0;
            border-top-left-radius: 100%;
            opacity: 0; transform: scale(.35); transform-origin: bottom right;
            transition: opacity .22s cubic-bezier(.2, .75, .25, 1), transform .22s cubic-bezier(.2, .75, .25, 1);
        }
        .messenger-widget-panel .header-messenger {
            position: absolute;
            right: calc((var(--messenger-size) - var(--messenger-link-size)) / 2 + var(--messenger-x));
            bottom: calc((var(--messenger-size) - var(--messenger-link-size)) / 2 + var(--messenger-y));
            width: var(--messenger-link-size); height: var(--messenger-link-size);
            padding: 0; border: 0; border-radius: 50%;
            background: transparent; box-shadow: none;
            pointer-events: none; opacity: 0;
            transform: translate(var(--messenger-x), var(--messenger-y)) scale(.35);
            transition: transform .22s cubic-bezier(.2, .75, .25, 1), opacity .22s cubic-bezier(.2, .75, .25, 1);
        }
        .messenger-widget-toggle[aria-expanded="true"] ~ .messenger-widget-panel .header-messenger {
            pointer-events: auto; opacity: 1; transform: translate(0, 0) scale(1);
        }
        .messenger-widget-toggle[aria-expanded="true"] ~ .messenger-widget-panel::before {
            opacity: 1; transform: scale(1);
        }
        .messenger-widget-panel .header-messenger--telegram { --messenger-x: 0px; --messenger-y: var(--messenger-rise); }
        .messenger-widget-panel .header-messenger--whatsapp { --messenger-x: var(--messenger-diagonal-x); --messenger-y: var(--messenger-diagonal-y); }
        .messenger-widget-panel .header-messenger--max { --messenger-x: var(--messenger-radius); --messenger-y: 0px; }
        .messenger-widget-panel .header-messenger i,
        .messenger-widget-panel .header-messenger img,
        .messenger-widget-panel .header-messenger svg { width: var(--messenger-icon-size); height: var(--messenger-icon-size); flex-shrink: 0; }
        .messenger-widget-panel .header-messenger--whatsapp i { font-size: 29px; }
        .messenger-widget-panel .header-messenger:hover { background: transparent; filter: brightness(1.08); }
        .messenger-widget-panel .header-messenger:focus-visible { outline: 3px solid var(--red-dark); outline-offset: 3px; }
        .messenger-widget:has(.messenger-widget-panel:not([hidden])) {
            bottom: min(var(--messenger-bottom), max(20px, calc(100dvh - var(--header-height, 80px) - var(--messenger-rise) - var(--messenger-size) - 12px)));
        }
        body:has(.modal.active) .messenger-widget,
        body:has(.nav-menu.active) .messenger-widget,
        body:has(form:focus-within) .messenger-widget { visibility: hidden; pointer-events: none; }
        body:has(#messengerWidgetLinks:not([hidden])) .back-to-top { visibility: hidden; pointer-events: none; }
        @media (max-width: 768px) {
            .messenger-widget {
                --messenger-bottom: calc(20px + env(safe-area-inset-bottom, 0px));
                --messenger-edge: 20px;
                --messenger-size: 60px; --messenger-link-size: 48px; --messenger-icon-size: 40px;
                --messenger-radius: 96px; --messenger-rise: 96px;
                --messenger-diagonal-x: 68px; --messenger-diagonal-y: 68px;
            }
            body.cookie-notice-open:not(.form-in-view) .messenger-widget {
                --messenger-bottom: min(calc(var(--cookie-notice-height, 0px) + 24px + env(safe-area-inset-bottom, 0px)), calc(100dvh - var(--header-height, 80px) - var(--messenger-size) - 12px));
            }
        }
        @media (max-height: 480px) {
            body.cookie-notice-open:not(.form-in-view) .messenger-widget { z-index: 1300; }
        }
        @media (max-height: 280px) {
            .messenger-widget {
                --messenger-link-size: 44px; --messenger-icon-size: 36px;
                --messenger-radius: 144px; --messenger-rise: 56px;
                --messenger-diagonal-x: 84px; --messenger-diagonal-y: 40px;
            }
        }
        @media (prefers-reduced-motion: reduce) {
            .messenger-widget-toggle { transition: none; }
            .messenger-typing-dot { animation: none; }
            .messenger-widget-panel::before, .messenger-widget-panel .header-messenger { transition: none; }
        }
        .mobile-header-phone { display: none; }
        @media (max-width: 1280px) {
            .mobile-header-phone {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                min-height: 44px;
                flex-shrink: 0;
                margin-left: auto;
                margin-right: 16px;
                font-size: 1.1rem;
                font-weight: 800;
                line-height: 1.2;
                letter-spacing: 0;
                white-space: nowrap;
                color: white;
                text-decoration: none;
            }
            .mobile-header-phone .phone-number { font-size: inherit; white-space: nowrap; }
            .mobile-header-phone:hover { color: var(--red); transform: none; }
            .mobile-header-phone:focus-visible { outline: 2px solid white; outline-offset: 3px; }
            .burger-menu { flex-shrink: 0; }
        }
        @media (max-width: 768px) {
            .header-brand .logo-img { width: 156px; height: 40px; }
        }
        @media (max-width: 600px) {
            .header { padding: 10px 0; }
            .header-brand { flex: 1; min-width: 0; }
            .header-brand .logo-wrapper { flex: none; width: 112px; max-width: 100%; min-width: 0; }
            .header-brand .logo-img { width: 100%; height: 32px; }
            .mobile-header-phone { margin-left: 8px; margin-right: 18px; font-size: clamp(.82rem, 3.65vw, 1rem); }
        }
        @media (max-width: 380px) {
            .header-brand .logo-wrapper { flex: none; width: 100px; max-width: 100%; }
            .header-brand .logo-img { height: 26px; }
            .mobile-header-phone { margin-right: 12px; }
            .burger-menu { width: 26px; }
        }

        @media (min-width: 1281px) {
            .header-wrapper { gap: 20px; }
            .logo-wrapper { flex-shrink: 0; }
            .nav-menu, .nav-links { gap: 16px; }
            .nav-links { margin-right: 24px; }
        }
        @media (max-width: 1280px) {
            .nav-menu { overflow-y: auto; justify-content: flex-start; }
            .header-callback { width: 100%; }
        }

        .hero-form #submitBtn { margin-top: 25px; }
        .form-consent { margin-top: 20px; font-size: .85rem; color: #666; text-align: center; }
        .hero-form .photo-upload-area .photo-hint {
            font-size: .875rem; font-weight: 400; color: var(--gray); line-height: 1.4; margin-top: 4px;
        }
        .hero-form .photo-gallery:empty { display: none; margin-top: 0; }
        @media (min-width: <?= $phoneHeroDesktopMinWidth ?>px) {
            .hero {
                min-height: 100vh; min-height: 100svh;
                padding: calc(var(--header-height, 90px) + 24px) 0 32px;
                display: flex; align-items: center;
            }
            .hero > .container { width: 100%; }
            .hero-form .form-card { padding: 24px; }
            .hero-form .form-title { margin-bottom: 18px; line-height: 1.3; }
            .hero-form .form-grid { gap: 12px; }
            .hero-form .form-group { margin-bottom: 0; }
            .hero-form .form-group input, .hero-form .form-group select,
            .hero-form .form-group .condition-select-trigger {
                min-height: 50px; padding-block: 10px;
            }
            .hero-form .photo-upload-area { padding: 14px 16px; margin: 0; }
            .hero-form .photo-upload-area:hover { transform: none; }
            .hero-form #submitBtn { margin-top: 16px; min-height: 52px; padding: 12px 20px; }
            .hero-form .form-consent { margin-top: 12px; line-height: 1.4; }
        }
        @media (min-width: <?= $phoneHeroDesktopMinWidth ?>px) and (max-height: 800px) {
            .hero { padding-top: calc(var(--header-height, 90px) + 16px); padding-bottom: 24px; }
            .hero-content h1 { font-size: 2.8rem; margin-bottom: 18px; }
            .hero-subtitle { font-size: 1.125rem; margin-bottom: 24px; }
            .hero-features { margin-bottom: 24px; }
            .hero-stats { margin-top: 28px; }
            .hero-stat-number { font-size: 2rem; }
        }

        [id] { scroll-margin-top: calc(var(--header-height, 80px) + 12px); }
        .hero-grid > *, .contacts-grid > *, .footer-grid > * { min-width: 0; }
        .header-wrapper { flex-wrap: nowrap; }
        .modal-content h3 { overflow-wrap: anywhere; }
        .hero-buttons .btn { flex-shrink: 0; }
        .faq-question { gap: 16px; }
        .faq-question i { flex-shrink: 0; }
        @media (max-width: 768px) {
            .footer { padding-bottom: 100px; }
        }
        .section { opacity: 1; transform: none; }
        @media (max-width: 1280px) {
            .nav-menu { overflow-y: auto; overscroll-behavior: contain; visibility: hidden; }
            .nav-menu.active { visibility: visible; }
        }
        /* Shared service navigation and landing-page components. */
        .hero-content h1 {
            font-size: clamp(2rem, 3.3vw, 2.8rem); line-height: 1.16;
            text-transform: none; text-wrap: balance; margin-bottom: 18px;
        }
        .hero-price-accent {
            color: #ff5252; font-size: clamp(1.65rem, 2.5vw, 2.2rem);
            font-weight: 800; line-height: 1.2; margin: 0 0 22px;
        }
        .hero-content .hero-home-title {
            font-size: clamp(2rem, 3.9vw, 3.2rem); line-height: 1.2;
            text-transform: uppercase; text-wrap: initial; margin-bottom: 30px;
        }
        .home-page .hero-home-title .hero-highlight { color: #f31d29; text-wrap: balance; }
        @supports (background-clip: text) or (-webkit-background-clip: text) {
            .home-page .hero-home-title .hero-highlight {
                background: linear-gradient(180deg, #ff2636 0%, #f21c2c 55%, #cc1424 100%);
                -webkit-background-clip: text;
                background-clip: text;
                color: transparent;
            }
        }
        @media print, (forced-colors: active) {
            .home-page .hero-home-title .hero-highlight { background: none; color: #f31d29; }
        }
        .hero-buttons { flex-wrap: wrap; }
        .hero-buttons .btn { flex-shrink: 1; }
        .hero-buttons .btn-secondary {
            background: var(--button-red-bg);
            color: #fff; border-color: #c62b35;
            box-shadow: var(--button-red-shadow);
        }
        @media (hover: hover) and (pointer: fine) {
            .hero-buttons .btn-secondary:hover {
                background: var(--button-red-hover);
                box-shadow: 0 10px 22px rgba(0, 0, 0, .25), inset 0 1px 0 #fff, inset 0 -2px 0 rgba(91, 98, 112, .18);
            }
        }
        .hero-buttons .btn-secondary:active {
            box-shadow: 0 3px 8px rgba(0, 0, 0, .2), inset 0 2px 4px rgba(91, 98, 112, .2);
        }
        .service-section .section-title { font-size: clamp(1.65rem, 3vw, 2.35rem); line-height: 1.2; text-transform: none; text-wrap: balance; }
        .service-section .section-subtitle { max-width: 830px; margin-inline: auto; font-size: 1.1rem; }
        .service-card { min-width: 0; background: white; border: 1px solid #e8eaee; border-radius: 24px; padding: 26px; }
        .service-card > i { color: var(--red); font-size: 1.8rem; margin-bottom: 20px; }
        .service-card h3 { font-size: 1.2rem; line-height: 1.3; margin-bottom: 12px; }
        .service-card p { color: #5b6471; font-size: 1rem; line-height: 1.65; }
        .context-links a:focus-visible { outline: 3px solid #df2634; outline-offset: 4px; }
        .special-grid.special-grid--context { grid-template-columns: repeat(auto-fit, minmax(min(100%, 250px), 1fr)); }
        .special-grid--context .special-card p { line-height: 1.6; }
        .context-links { display: flex; flex-wrap: wrap; justify-content: center; gap: 10px; margin-top: 28px; }
        .context-links a { display: inline-flex; align-items: center; min-height: 44px; padding: 10px 15px; border: 1px solid #e1e6ed; border-radius: 999px; color: #b9202e; background: #fff; text-decoration: none; font-size: .9rem; }
        .context-links a:hover { border-color: #d72c3b; background: #fff6f6; }
        .visually-hidden { position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px; overflow: hidden; clip: rect(0,0,0,0); white-space: nowrap; border: 0; }
        @media (min-width: 1281px) and (max-width: 1500px) {
            .nav-menu, .nav-links { gap: 12px; }
            .nav-link { font-size: .88rem; }
            .header-phone { font-size: 1.2rem; letter-spacing: 0; }
            .header-callback { padding-inline: 14px; }
        }
        @media (max-width: 768px) {
            .hero-content h1 { font-size: clamp(1.8rem, 5.7vw, 2.4rem); }
            .hero-content .hero-home-title { font-size: clamp(1.8rem, 7.7vw, 2.4rem); }
            .hero-price-accent { font-size: 1.7rem; }
            .service-section { padding-block: 55px; }
        }
        @media (max-width: 480px) {
            .service-card { padding: 24px; border-radius: 20px; }
            .hero-buttons .btn { width: 100%; }
        }
        .cookie-notice {
            position: fixed; left: 50%; bottom: calc(22px + env(safe-area-inset-bottom, 0px));
            transform: translateX(-50%); width: min(860px, calc(100% - 240px));
            max-height: calc(100dvh - var(--header-height, 80px) - 36px); overflow-y: auto;
            z-index: 1200; display: flex; align-items: center; gap: 26px;
            padding: 22px 26px; border: 1px solid #754245; border-radius: 22px;
            background: #261b1d; color: white; box-shadow: 0 12px 40px #0005;
        }
        .cookie-notice[hidden] { display: none; }
        .cookie-notice-copy { min-width: 0; flex: 1; }
        .cookie-notice h2 { font-size: 1.05rem; line-height: 1.3; margin: 0 0 7px; color: white; }
        .cookie-notice p { margin: 0; font-size: .86rem; line-height: 1.55; color: #eadcdd; }
        .cookie-notice a { color: #ffb1b5; text-decoration: underline; text-underline-offset: 3px; }
        .cookie-notice .btn { flex-shrink: 0; min-height: 44px; padding: 12px 25px; font-size: .9rem; }
        .cookie-notice a:focus-visible, .cookie-notice button:focus-visible { outline: 2px solid white; outline-offset: 4px; }
        .cookie-info-link { border: 0; padding: 0; background: none; font: inherit; color: #a0aec0; text-decoration: underline; text-underline-offset: 3px; cursor: pointer; }
        body:has(.modal.active) .cookie-notice,
        body:has(.nav-menu.active) .cookie-notice,
        body:has(#messengerWidgetToggle[aria-expanded="true"]) .cookie-notice,
        body:has(form:focus-within) .cookie-notice { visibility: hidden; pointer-events: none; }
        @media (max-width: 768px) {
            .cookie-notice { width: calc(100% - 24px); bottom: calc(12px + env(safe-area-inset-bottom, 0px)); padding: 18px; border-radius: 18px; gap: 14px; flex-direction: column; align-items: stretch; }
            .cookie-notice .btn { align-self: flex-end; }
            .form-in-view .cookie-notice { visibility: hidden; pointer-events: none; }
            .cookie-notice-open .back-to-top { visibility: hidden; pointer-events: none; }
        }
        @media (prefers-reduced-motion: reduce) {
            html, body, .vslider-track { scroll-behavior: auto; }
            *, *::before, *::after { animation-duration: 0.01ms !important; animation-iteration-count: 1 !important; transition-duration: 0.01ms !important; }
        }
        .hero .hero-stat-label { color: #cbd5e1; }
        <?php if ($isPhotoHero): ?>
        /* Photo-led first screen for this advertising landing only. */
        .hero--vykup {
            background: #090909;
            padding: calc(var(--header-height, 90px) + 42px) 0 48px;
            min-height: 100svh;
        }
        .hero--vykup .hero-background {
            top: var(--header-height, 90px); height: calc(100% - var(--header-height, 90px));
            background: none; filter: none; transform: none;
        }
        .hero--vykup .hero-background img {
            display: block; width: 100%; height: 100%; object-fit: cover; object-position: 56% top;
        }
        .hero--vykup .hero-background::after {
            content: ''; position: absolute; inset: 0;
            background: linear-gradient(90deg, #070707d9 0%, #070707a6 30%, #07070700 49%),
                linear-gradient(0deg, #0707079c, #07070700 35%);
        }
        .hero--vykup > .container { max-width: 1640px; padding-inline: clamp(24px, 4vw, 64px); }
        .hero--vykup .hero-grid { grid-template-columns: minmax(0, 38fr) minmax(0, 32fr); column-gap: 30%; }
        .hero--vykup .hero-content .hero-home-title {
            font-size: clamp(2rem, 2.85vw, 3rem); line-height: 1.08; margin-bottom: 22px;
            font-weight: 800; letter-spacing: -.035em; text-shadow: 0 2px 16px #0006;
        }
        .hero--vykup .hero-title-service { display: block; color: #ff202e; font-size: 1.22em; }
        .hero--vykup .hero-title-location { display: block; margin-top: 7px; }
        .hero--vykup .hero-title-price {
            display: block; margin-top: 20px; padding-top: 18px;
            border-top: 5px solid #f31d29; font-size: .9em; line-height: 1.15;
        }
        .hero--vykup .hero-subtitle { font-size: 1rem; line-height: 1.65; margin-bottom: 24px; color: #f0f0f0; }
        .hero--vykup .hero-features { display: flex; flex-direction: row; flex-wrap: wrap; gap: 14px 24px; margin-bottom: 28px; }
        .hero--vykup .hero-feature { font-size: .88rem; gap: 8px; }
        .hero--vykup .hero-feature i { color: #ff202e; animation: none; }
        .hero--vykup .hero-buttons { flex-direction: row; gap: 12px; flex-wrap: nowrap; }
        .hero--vykup .hero-buttons .btn { padding: 15px 21px; font-size: .9rem; white-space: nowrap; }
        .hero--vykup .hero-stats { grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; margin-top: 30px; }
        .hero--vykup .hero-stat-item { text-align: left; }
        .hero--vykup .hero-stat-number { color: #ff2937; font-size: clamp(1.6rem, 2.1vw, 2.1rem); }
        .hero--vykup .hero-stat-label { font-size: .75rem; line-height: 1.4; color: #e0e0e0; }
        .hero--vykup .hero-form .form-card { padding: 24px; border-radius: 26px; box-shadow: 0 20px 60px #0006; }
        .hero--vykup .hero-form .form-title { font-size: clamp(1.15rem, 1.5vw, 1.45rem); margin-bottom: 20px; }
        .hero--vykup .hero-form .form-grid { gap: 12px; }
        .hero--vykup .hero-form .form-group { margin-bottom: 0; }
        .hero--vykup .hero-form .form-group input,
        .hero--vykup .hero-form .form-group select,
        .hero--vykup .hero-form .condition-select-trigger { font-size: .85rem; min-height: 48px; padding-block: 11px; }
        .hero--vykup .hero-form .photo-upload-area { padding: 16px 10px; margin: 0; }
        .hero--vykup .hero-form .photo-upload-area > span:first-child { font-size: 1rem !important; }
        .hero--vykup .hero-form .photo-upload-area .photo-hint { font-size: .72rem; }
        .hero--vykup .hero-form #submitBtn { min-height: 50px; margin-top: 15px; padding: 12px 10px; font-size: .88rem; }
        .hero--vykup .hero-form .form-consent { margin-top: 12px; font-size: .72rem; line-height: 1.5; }
        @media (max-width: <?= $phoneHeroMobileMaxWidth ?>px) {
            .hero--vykup { min-height: 0; padding-top: calc(var(--header-height, 80px) + 310px); padding-bottom: 36px; }
            .hero--vykup .hero-background { height: 690px; }
            .hero--vykup .hero-background img { object-position: 54% top; }
            .hero--vykup .hero-background::after { background: linear-gradient(0deg, #090909 2%, #090909e6 35%, #09090900 77%); }
            .hero--vykup .hero-grid { grid-template-columns: minmax(0, 1fr); gap: 32px; max-width: 680px; margin-inline: auto; }
            .hero--vykup .hero-content .hero-home-title { font-size: clamp(2rem, 4.8vw, 2.75rem); }
            .hero--vykup .hero-title-price { font-size: .85em; max-width: 580px; }
            .hero--vykup .hero-form .form-title { font-size: 1.4rem; }
            .hero--vykup .hero-form .form-group input,
            .hero--vykup .hero-form .form-group select,
            .hero--vykup .hero-form .condition-select-trigger { font-size: 16px; }
        }
        @media (max-width: 600px) {
            .hero--vykup { padding-top: calc(var(--header-height, 80px) + 275px); padding-bottom: 28px; }
            .hero--vykup > .container { padding-inline: 18px; }
            .hero--vykup .hero-background { height: 520px; }
            .hero--vykup .hero-background::after { background: linear-gradient(0deg, #090909 0%, #090909eb 25%, #09090900 72%); }
            .hero--vykup .hero-content .hero-home-title { font-size: clamp(1.6rem, 6.5vw, 2.4rem); line-height: 1.12; margin-bottom: 20px; }
            .hero--vykup .hero-title-service { font-size: 1.32em; }
            .hero--vykup .hero-title-location { margin-top: 5px; }
            .hero--vykup .hero-title-price { margin-top: 16px; padding-top: 14px; font-size: .93em; border-top-width: 4px; }
            .hero--vykup .hero-subtitle { font-size: .9rem; line-height: 1.6; margin-bottom: 20px; }
            .hero--vykup .hero-features { gap: 12px 18px; margin-bottom: 22px; }
            .hero--vykup .hero-feature { flex: 1 1 calc(50% - 18px); font-size: .77rem; }
            .hero--vykup .hero-buttons { flex-wrap: wrap; }
            .hero--vykup .hero-buttons .btn { width: auto; flex: 1 1 145px; padding: 13px 12px; font-size: .8rem; }
            .hero--vykup .hero-stats { gap: 10px; margin-top: 25px; }
            .hero--vykup .hero-stat-number { font-size: clamp(1.1rem, 5.5vw, 1.55rem); white-space: nowrap; }
            .hero--vykup .hero-stat-label { font-size: .65rem; }
            .hero--vykup .hero-form .form-card { padding: 22px 18px; border-radius: 22px; }
            .hero--vykup .hero-form .form-title { font-size: 1.16rem; }
            .hero--vykup .hero-form .form-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
            .hero--vykup .hero-form .photo-upload-group { grid-column: 1 / -1; }
            .hero--vykup .hero-form .form-group:has([name="name"], [name="phone"], [name="car_brand"], [name="car_condition"]) { grid-column: 1 / -1; }
            .hero--vykup .hero-form .form-group input,
            .hero--vykup .hero-form .form-group select,
            .hero--vykup .hero-form .condition-select-trigger { padding-left: 35px; font-size: 16px; }
            .hero--vykup .hero-form .form-group > i { left: 12px; font-size: .95rem; }
            .hero--vykup .hero-form .condition-select-trigger { padding-left: 12px; padding-right: 25px; }
        }
        @media (max-width: 360px) {
            .hero--vykup .hero-form .form-grid { grid-template-columns: minmax(0, 1fr); }
        }
        <?php if ($isPhoneHero): ?>
        @media (max-width: <?= $phoneHeroMobileMaxWidth ?>px) {
            .hero--vykup { padding-top: calc(var(--header-height, 80px) + 490px); }
        }
        @media (max-width: 600px) {
            .hero--vykup { padding-top: calc(var(--header-height, 80px) + 370px); }
        }
        <?php endif; ?>
        <?php endif; ?>
        <?php if ($isPhoneHero): ?>
        /* One live form: on desktop it shares the photograph's screen coordinates. */
<?php if ($isDesktopPhotoHero): ?>        .hero--sell .hero-form {
            position: relative; width: 100%; max-width: 410px; justify-self: end;
            padding: 8px; border: 1px solid #77787d; border-radius: 43px;
            background: #121315; box-shadow: 0 24px 70px #0009, inset 0 0 0 2px #303136;
        }
        .hero--sell .hero-form::before {
            content: ''; position: absolute; top: 17px; left: 50%; transform: translateX(-50%);
            width: 70px; height: 18px; border-radius: 12px; background: #151619; z-index: 3; pointer-events: none;
        }
        .hero--sell .hero-form::after {
            content: ''; position: absolute; bottom: 15px; left: 50%; transform: translateX(-50%);
            width: 90px; height: 4px; border-radius: 3px; background: #333; z-index: 3; pointer-events: none;
        }
        .hero--sell .hero-form .form-card { padding: 44px 18px 28px; border-radius: 34px; transform: none; }
        .hero--sell .hero-form .form-title { font-size: 1.15rem; margin-bottom: 18px; }
        .hero--sell .hero-form .form-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
        .hero--sell .hero-form .form-group:has([name="name"], [name="phone"], [name="car_brand"], [name="car_condition"]) { grid-column: 1 / -1; }
        .hero--sell .hero-form .form-group input,
        .hero--sell .hero-form .form-group select,
        .hero--sell .hero-form .condition-select-trigger { min-height: 48px; font-size: 16px; }
        .hero--sell .hero-form .form-group > i { left: 12px; }
        .hero--sell .hero-form .form-group input { padding-left: 35px; }
        .hero--sell .hero-form .photo-upload-group { grid-column: 1 / -1; }
        .hero--sell .hero-form .photo-upload-area { padding: 14px 10px; }
        .hero--sell .hero-form .photo-upload-area .photo-hint { font-size: .78rem; }
        .hero--sell .hero-form .form-consent { font-size: .75rem; padding-bottom: 8px; }
        @media (width > <?= $phoneHeroMobileMaxWidth ?>px) {
            :root {
                --hero-stage-width: clamp(1458px, 82vw, 1920px);
                --site-container-width: calc(1300px + (var(--hero-stage-width) - 1458px) * .85759294266);
            }
            .container { max-width: var(--site-container-width); }
            .hero--sell {
                --hero-canvas-width: calc(var(--hero-stage-width) * 2.58034026465028);
                --hero-wing-shift: calc(var(--hero-stage-width) * .07120352867 - max(25px, (var(--hero-stage-width) - var(--site-container-width) + 50px) / 2));
                --hero-grid-inset: max(25px, calc((100% - var(--site-container-width) + 50px) / 2));
                --hero-photo-shift: calc(7.120352867% - var(--hero-grid-inset));
                min-height: 0; padding: var(--header-height, 90px) 0 0;
            }
            .hero--sell > .container { position: relative; width: 100%; max-width: var(--hero-stage-width); padding: 0; container-type: inline-size; }
            .hero--sell .hero-grid { display: block; position: relative; aspect-ratio: 1587 / 991; }
            .hero--sell .hero-background {
                top: var(--header-height, 90px); bottom: 0; left: 50%;
                width: 100%; max-width: var(--hero-stage-width); height: auto; transform: translateX(calc(-50% + var(--hero-photo-shift)));
                overflow: visible;
            }
            .hero--sell .hero-background img {
                position: relative; left: -79.017013232514%;
                width: 258.034026465028%; max-width: none; object-fit: fill; object-position: center;
            }
            .hero--sell .hero-background::after {
                left: -79.017013232514%; right: -79.017013232514%;
                background: linear-gradient(90deg, #070707b3 0%, #070707b3 30.622710622711%, #07070780 42.63663003663%, #07070740 47.741147741148%, #07070700 49.57264957265%);
            }
            /* Beyond the generated canvas, continue only its outer background wings. */
            .hero--sell::before, .hero--sell::after {
                content: ''; position: absolute; top: var(--header-height, 90px); bottom: 0;
                z-index: 0; pointer-events: none; background-repeat: no-repeat; transform: scaleX(-1);
            }
            .hero--sell::before {
                left: 0; width: max(0px, calc((100% - var(--hero-canvas-width)) / 2 + var(--hero-wing-shift) + 1px));
                background-image: linear-gradient(#070707b3, #070707b3), url('/img/optimized/hero-prodat-phone-20261116.webp?v=0141e18b9b90');
                background-size: 100% 100%, max(var(--hero-canvas-width), 326.555023923445%) 100%; background-position: left top;
            }
            .hero--sell::after {
                right: 0; width: max(0px, calc((100% - var(--hero-canvas-width)) / 2 - var(--hero-wing-shift) + 1px));
                background-image: url('/img/optimized/hero-prodat-phone-20261116.webp?v=0141e18b9b90');
                background-size: max(var(--hero-canvas-width), 326.555023923445%) 100%; background-position: right top;
            }
            .hero--sell .hero-content { position: absolute; left: var(--hero-grid-inset); top: 6.5%; width: min(44%, max(540px, calc(var(--hero-stage-width) * .37037037037))); }
            .hero--sell .hero-content .hero-home-title { font-size: clamp(1.75rem, 2.55vw, 2.6875rem); }
            .hero--sell .hero-title-price { font-size: min(.9em, 2.22rem); }
            .hero--sell .hero-subtitle { font-size: .95rem; line-height: 1.6; }
            .hero--sell .hero-form {
                position: absolute; left: calc(70.26% + var(--hero-photo-shift)); top: 11.5%; width: 20.8%; height: 68%;
                max-width: none; padding: 0; border: 0; border-radius: 0; background: transparent; box-shadow: none;
                container-type: inline-size;
            }
            .hero--sell .hero-form::before, .hero--sell .hero-form::after { content: none; }
            .hero--sell .hero-form .form-card {
                height: 100%; overflow-y: auto; overscroll-behavior: contain; scrollbar-width: thin;
                scrollbar-color: #ccc transparent; scroll-padding-block: 12px;
                padding: 0 2px 8px; border-radius: 0; background: #fff; box-shadow: none;
            }
            .hero--sell .hero-form .form-title { font-size: clamp(1rem, 7.2cqw, max(1.2rem, calc(var(--hero-stage-width) * .01316872428))); margin: 0 0 14px; }
            .hero--sell .hero-form .form-grid { grid-template-columns: minmax(0, 1fr); gap: 8px; }
            .hero--sell .hero-form .form-group input,
            .hero--sell .hero-form .form-group select,
            .hero--sell .hero-form .condition-select-trigger { min-height: 40px; height: clamp(40px, 15cqw, 64px); padding-block: 8px; font-size: clamp(1rem, 5cqw, 1.25rem); }
            .hero--sell .hero-form .photo-upload-area { padding: 12px 8px; }
            .hero--sell .hero-form .photo-upload-area > span:first-child { font-size: clamp(.92rem, 4.9cqw, 1.125rem) !important; }
            .hero--sell .hero-form .photo-upload-area .photo-hint { font-size: clamp(.7rem, 3.6cqw, .85rem); }
            .hero--sell .hero-form #submitBtn { min-height: clamp(46px, 15cqw, 60px); margin-top: 12px; padding: 10px 6px; font-size: clamp(.79rem, 4.2cqw, 1rem); }
            .hero--sell .hero-form .form-consent { margin-top: 10px; font-size: clamp(.7rem, 3.4cqw, .85rem); line-height: 1.45; }
        }
        @media (width > <?= $phoneHeroMobileMaxWidth ?>px) and (max-width: 1360px) {
            .hero--sell .hero-form .form-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (width > <?= $phoneHeroMobileMaxWidth ?>px) and (max-width: 1280px) {
            .hero--sell .hero-form .form-card { padding-bottom: 0; }
            .hero--sell .hero-form .form-title { margin-bottom: 10px; }
            .hero--sell .hero-form .form-grid { gap: 6px; }
            .hero--sell .hero-form .photo-upload-area { padding-block: 10px; }
            .hero--sell .hero-form #submitBtn { margin-top: 10px; }
            .hero--sell .hero-form .form-consent { margin-top: 8px; }
        }
<?php endif; ?>        .hero-mobile-scene, .phone-preview-trigger { display: none; }
        .modal--phone-estimate.phone-zoom-closing { display: flex; pointer-events: none; }
<?php if ($isDesktopPhotoHero): ?>        @media (width > <?= $phoneHeroMobileMaxWidth ?>px) {
            @container (max-width: 250px) {
                .hero--sell .hero-form .form-grid { grid-template-columns: minmax(0, 1fr); }
            }
        }
<?php endif; ?>        .hero--sell .hero-background picture { display: block; width: 100%; height: 100%; }
        @media (max-width: <?= $phoneHeroMobileMaxWidth ?>px) {
            .hero--sell {
                --hero-mobile-gutter: clamp(18px, 4vw, 32px);
                padding: calc(var(--header-height, 80px) + 24px) 0 32px;
                min-height: 0;
            }
            .hero--sell > .container { padding-inline: var(--hero-mobile-gutter); }
            .hero--sell .hero-grid { display: grid; grid-template-columns: minmax(0, 1fr); gap: 0; max-width: 680px; }
            .hero--sell .hero-content, .hero--sell .hero-content .hero-home-title { display: contents; }
            .hero--sell .hero-title-service {
                grid-row: 1; margin: 0 0 8px; font-size: clamp(2rem, 7.6vw, 3.1rem);
                font-weight: 800; line-height: 1.06; letter-spacing: -.035em; text-transform: uppercase;
            }
            .hero--sell .hero-title-location {
                grid-row: 2; margin: 0 0 18px; font-size: clamp(1.15rem, 5.4vw, 1.8rem);
                font-weight: 800; line-height: 1.14; letter-spacing: -.035em; text-transform: uppercase;
            }
            .form-in-view .messenger-widget:has(.messenger-widget-panel[hidden]):not(:focus-within) { visibility: hidden; pointer-events: none; }
            #estimateModal.modal--phone-estimate { padding: 0; align-items: stretch; }
            #estimateModal.modal--phone-estimate .estimate-dialog {
                width: 100%; max-width: none; height: 100vh; height: 100dvh; max-height: none; margin: 0;
                border: 0; border-radius: 0; background: #fff;
                box-shadow: none; transform-origin: 0 0;
            }
            #estimateModal.modal--phone-estimate .estimate-dialog::before {
                content: none;
            }
            #estimateModal.modal--phone-estimate .estimate-modal-body {
                height: 100%; max-height: 100%; padding-top: env(safe-area-inset-top, 0px);
                padding-bottom: env(safe-area-inset-bottom, 0px); background: #fff;
            }
            #estimateModal.modal--phone-estimate .modal-close {
                top: calc(8px + env(safe-area-inset-top, 0px)); right: 8px; width: 44px; height: 44px;
                color: #555; background: #fff;
            }
            #estimateModal.modal--phone-estimate .form-card { padding: 16px 20px 24px; }
            #estimateModal.modal--phone-estimate .form-title { padding-right: 44px; font-size: 1.25rem; }
            #estimateModal.modal--phone-estimate .form-group:has([name="name"], [name="phone"], [name="car_brand"], [name="car_condition"]) { grid-column: 1 / -1; }
            #estimateModal.modal--phone-estimate .form-group input,
            #estimateModal.modal--phone-estimate .form-group select,
            #estimateModal.modal--phone-estimate .condition-select-trigger { min-height: 44px; font-size: 16px; }
            #estimateModal.modal--phone-estimate #submitBtn { min-height: 48px; font-size: .9rem; }
            .hero--sell .hero-title-price {
                grid-row: 4; position: relative; max-width: none; margin: 0; padding: 0 0 15px;
                border: 0; font-size: clamp(1.25rem, 5vw, 1.9rem); font-weight: 800; line-height: 1.15;
                letter-spacing: -.035em; text-transform: uppercase;
            }
            .hero--sell .hero-title-price::after { content: ''; position: absolute; left: 0; bottom: 0; width: 42%; height: 3px; background: #ff202e; }
            .hero--sell .hero-subtitle { grid-row: 5; margin: 16px 0 22px; font-size: clamp(.9rem, 3.6vw, 1.05rem); line-height: 1.55; }
            .hero--sell .hero-features { grid-row: 6; display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px 16px; margin: 0 0 24px; }
            .hero--sell .hero-feature { flex: none; gap: 8px; font-size: clamp(.72rem, 2.8vw, .95rem); line-height: 1.35; }
            .hero--sell .hero-feature i { flex: none; font-size: clamp(1.15rem, 5vw, 1.5rem); }
            .hero--sell .hero-buttons { grid-row: 7; display: flex; flex-wrap: nowrap; gap: 10px; }
            .hero--sell .hero-buttons .btn { width: auto; min-width: 0; flex: 1 1 0; min-height: 50px; padding: 12px 8px; font-size: clamp(.7rem, 2.7vw, .95rem); }
            .hero--sell .hero-stats { grid-row: 8; grid-template-columns: repeat(3, minmax(0, 1fr)); justify-content: stretch; gap: 0; margin-top: 26px; }
            .hero--sell .hero-stat-item { text-align: center; padding-inline: 6px; }
            .hero--sell .hero-stat-item + .hero-stat-item { border-left: 1px solid #666; }
            .hero--sell .hero-stat-number { font-size: clamp(1.4rem, 6vw, 2.1rem); line-height: 1.15; }
            .hero--sell .hero-stat-label { margin-top: 6px; font-size: clamp(.6rem, 2.25vw, .78rem); line-height: 1.35; }
        }
        <?php endif; ?>
        .hero-content > h1, .hero-copy-stage > h1 { text-align: center; }
        .hero-mobile-copy { display: none; }
        @media (max-width: <?= $phoneHeroMobileMaxWidth ?>px) {
            .hero--sell { background: #070707; padding-top: calc(var(--header-height, 80px) + 20px); }
            .hero--sell .hero-title-service {
                font-size: clamp(1.75rem, 10.5vw, 4.6rem); line-height: 1;
                letter-spacing: -.045em; text-wrap: balance; margin-bottom: 10px;
            }
            .hero--sell .hero-title-location { margin-bottom: 18px; text-wrap: balance; }
            .hero--sell .hero-title-price {
                grid-row: 3; margin: 0; padding: 18px 0 0;
                font-size: clamp(1.1rem, 4.8vw, 2rem); text-align: center;
            }
            .hero--sell .hero-title-price::after {
                top: 0; bottom: auto; left: 0; width: 100%; height: 2px;
                background: linear-gradient(90deg, transparent, #ff202e 35%, #ff6a70 50%, #ff202e 65%, transparent);
                box-shadow: 0 0 12px #ff202e60;
            }
            .hero--sell .hero-subtitle {
                grid-row: 4; margin: 8px 0 18px; text-align: center;
                font-size: clamp(.8rem, 3.4vw, 1.1rem); line-height: 1.45;
            }
            .hero--sell .hero-desktop-copy { display: none; }
            .hero--sell .hero-mobile-copy { display: inline; }
            .hero--sell .hero-buttons { grid-row: 6; margin: 8px 0 26px; }
            .hero--sell .hero-buttons > .btn-primary { display: none; }
            .hero--sell .hero-buttons > .btn-secondary {
                flex: 1; min-height: 58px; padding: 16px 14px; gap: 10px;
                font-size: clamp(.9rem, 4.2vw, 1.4rem); font-weight: 700; text-transform: uppercase;
                color: #fff; border: 1px solid #c62b35; border-radius: 999px;
                background: var(--button-red-bg);
                box-shadow: var(--button-red-shadow);
            }
            .hero--sell .hero-buttons > .btn-secondary::after { content: '→'; margin-left: auto; font-size: 1.35em; line-height: 1; }
            @media (hover: hover) and (pointer: fine) {
                .hero--sell .hero-buttons > .btn-secondary:hover {
                    background: var(--button-red-hover);
                    box-shadow: 0 10px 22px rgba(154,24,36,.32), inset 0 1px 0 rgba(255,255,255,.5), inset 0 -2px 0 rgba(105,12,24,.18);
                }
            }
            .hero--sell .hero-buttons > .btn-secondary:active {
                box-shadow: 0 3px 8px rgba(154,24,36,.22), inset 0 2px 4px rgba(105,12,24,.24);
            }
            @media (max-width: 360px) {
                .hero--sell .hero-buttons > .btn-secondary { padding-inline: 10px; gap: 8px; }
            }
            .hero--sell .hero-features { grid-row: 7; gap: 18px 14px; margin: 0; }
            .hero--sell .hero-feature { gap: 10px; font-size: clamp(.75rem, 3.25vw, 1.1rem); line-height: 1.3; }
            .hero--sell .hero-feature i {
                display: inline-flex; align-items: center; justify-content: center; flex: 0 0 auto;
                width: 36px; height: 36px; border: 1px solid #f31d29; border-radius: 50%;
                color: #ff2030; font-size: 18px; background: radial-gradient(circle, #6e001a50, transparent 75%);
            }
            .hero--sell .hero-stats { margin-top: 28px; }
        }
<?php if ($isPhoneHero): ?>
<?php if ($isAutovykupPage): ?>        @media (max-width: <?= $phoneHeroMobileMaxWidth ?>px) {
<?php endif; ?>        .hero--offer .hero-title-lead { display: block; white-space: nowrap; }
        .hero--offer .hero-title-followup { display: block; color: #fff; line-height: 1.02; }
        .hero--offer .hero-title-service--compact .hero-title-lead { font-size: .9em; }
        .hero--offer .hero-title-service--long .hero-title-lead { font-size: .72em; }
        .hero--offer .hero-title-service--catalog .hero-title-lead { font-size: .72em; }
        .hero--offer .hero-title-service--service-long .hero-title-followup { font-size: .76em; }
        .hero--offer .hero-feature-icon {
            display: inline-flex; align-items: center; justify-content: center; flex: 0 0 auto;
            width: 32px; height: 32px; border: 2px solid #f31d29; border-radius: 7px;
            color: #ff2030; background: #10060680;
        }
        .hero--offer .hero-feature-icon > svg {
            display: block; width: 100%; height: 100%; fill: none; stroke: currentColor;
            stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
        }
        .hero--offer .hero-feature { display: grid; grid-template-columns: auto minmax(0, 1fr); text-align: center; }
<?php if ($isAutovykupPage): ?>        }
<?php endif; ?><?php if ($isDesktopPhotoHero): ?>        @media (width > <?= $phoneHeroMobileMaxWidth ?>px) {
            .hero--offer .hero-content .hero-home-title {
                font-size: clamp(2.75rem, 4.3vw, 4rem); line-height: 1.01;
                text-align: left; margin-bottom: 12px; letter-spacing: -.035em;
            }
            .hero--offer .hero-title-service { font-size: 1em; }
            .hero--offer .hero-title-service--catalog .hero-title-lead { font-size: .60em; }
            .hero--offer .hero-title-location { font-size: 1em; margin-top: 0; white-space: nowrap; }
            .hero--offer .hero-title-price {
                margin-top: 8px; padding: 0; border: 0;
                font-size: clamp(1.45rem, 2.05vw, 2rem); line-height: 1.2;
            }
            .hero--offer .hero-title-price::after { content: none; }
            .hero--offer .hero-subtitle { margin-bottom: 18px; font-size: .96rem; line-height: 1.4; color: #f0f0f0; }
            .hero--offer .hero-features {
                display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 10px 12px; margin-bottom: 20px;
            }
            .hero--offer .hero-feature { min-width: 0; gap: 8px; font-size: .75rem; font-weight: 400; line-height: 1.3; text-align: left; }
            .hero--offer .hero-feature-icon { width: 28px; height: 28px; }
            .hero--offer .hero-buttons { gap: 12px; }
            .hero--offer .hero-buttons .btn {
                flex: 1 1 0; min-width: 0; min-height: 58px; padding: 15px 14px; gap: 10px;
                border-radius: 999px; font-size: clamp(.85rem, 1vw, .95rem);
            }
            .hero--offer .hero-buttons .btn::after { content: none; }
            .hero--offer .hero-stats { margin-top: 22px; }
        }
<?php endif; ?>        @media (max-width: <?= $phoneHeroMobileMaxWidth ?>px) {
            .hero--offer .hero-buttons { grid-row: 5; }
            .hero--offer .hero-buttons > .btn-secondary::after { content: none; }
            .hero--offer .hero-subtitle { grid-row: 6; margin: 0 0 24px; }
        }
        /* Size desktop type with the actual photo stage, including short displays. */
<?php if ($isDesktopPhotoHero): ?>        @media (width > <?= $phoneHeroMobileMaxWidth ?>px) {
            .hero--offer .hero-content {
                --hero-grow: clamp(0px, calc(100cqw - 1120px), 800px);
                --desktop-title-column-width: min(44cqw, max(540px, calc(var(--hero-stage-width) * .37037037037)));
            }
            .hero--offer .hero-content .hero-home-title {
                font-size: calc(var(--desktop-title-column-width) * <?= $desktopHeroTitleScale ?>);
                margin-bottom: calc(12px + var(--hero-grow) / 68);
            }
            .hero--offer .hero-title-price {
                font-size: clamp(1.45rem, 2.5cqw, 3rem);
            }
            .hero--offer .hero-subtitle {
                font-size: clamp(.94rem, 1.28cqw, 1.5rem);
            }
            .hero--offer .hero-feature {
                font-size: clamp(.75rem, 1.03cqw, 1.25rem);
                text-shadow: 0 1px 2px #000, 0 0 4px #000;
            }
            .hero--offer .hero-feature-icon {
                width: clamp(28px, 2.4cqw, 48px);
                height: clamp(28px, 2.4cqw, 48px);
            }
            .hero--offer .hero-buttons .btn {
                min-height: clamp(54px, 4.5cqw, 86px);
                padding: 14px 12px;
                font-size: clamp(.85rem, 1.1cqw, 1.25rem);
            }
            .hero--offer .hero-stat-number { font-size: clamp(1.6rem, 2.6cqw, 3.125rem); }
            .hero--offer .hero-stat-label { font-size: clamp(.75rem, .95cqw, 1.15rem); }
        }
<?php endif; ?>
<?php if ($isServicePage && $serviceSlug === 'vykup-neispravnyh-avto'): ?>
        @media (width > <?= $phoneHeroMobileMaxWidth ?>px) {
            .hero--offer .hero-title-service--service-long .hero-title-followup { font-size: calc(var(--desktop-title-column-width) * .1278); }
        }
        @media (width > <?= $phoneHeroMobileMaxWidth ?>px) and (max-width: 1308px) {
            .hero--offer .hero-title-service--service-long .hero-title-followup { font-size: calc(var(--desktop-title-column-width) * .0947); }
        }
<?php endif; ?>        /* Mobile offer first; the existing photograph and live form follow the actions. */
        @media (max-width: <?= $phoneHeroMobileMaxWidth ?>px) {
            .hero--offer { padding-top: calc(var(--header-height, 80px) + 32px); }
            .hero--offer .hero-grid { position: relative; isolation: isolate; }
            .hero--offer .hero-grid::before {
                content: ''; position: absolute; grid-area: 1 / 1 / 7 / 2;
                inset: -32px calc(var(--hero-mobile-gutter) * -1) -28px; z-index: -1;
                background: radial-gradient(ellipse at 65% 60%, #281710, #0b0808 62%, #070707 87%);
                pointer-events: none;
            }
            .hero--offer .hero-title-service { grid-row: 1; text-align: center; margin-bottom: 8px; }
            .hero--offer .hero-title-location {
                grid-row: 2; margin-bottom: 12px; text-align: center;
                font-size: clamp(2rem, 10.8vw, 4.2rem); line-height: 1.04;
            }
            .hero--offer .hero-title-price {
                grid-row: 3; padding: 0; font-size: clamp(1.05rem, 4.7vw, 1.75rem); line-height: 1.2;
            }
            .hero--offer .hero-title-price::after { content: none; }
            .hero--offer .hero-subtitle {
                grid-row: 4; margin: 14px 0 26px; font-size: clamp(.85rem, 3.55vw, 1.05rem); line-height: 1.5;
            }
            .hero--offer .hero-features {
                grid-row: 5; grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 10px; margin: 0 0 28px;
            }
            .hero--offer .hero-feature {
                grid-template-columns: minmax(0, 1fr); justify-items: center; align-content: center;
                gap: 6px; min-width: 0; min-height: 104px; padding: 10px 6px;
                border: 1px solid #ffffff29; border-radius: 12px; background: #050505;
                box-shadow: inset 0 1px 1px #ffffff08, 0 4px 12px #0004;
                font-size: clamp(.7rem, 3.1vw, .95rem); line-height: 1.3;
            }
            .hero--offer .hero-feature-icon {
                width: clamp(36px, 10vw, 46px); height: clamp(36px, 10vw, 46px); padding: 0;
                border: 0; border-radius: 0; background: none; box-shadow: none;
            }
            .hero--offer .hero-feature > span:last-child { width: 100%; min-height: 2.6em; }
            .hero--offer .hero-feature:nth-child(3) { grid-area: 2 / 1; }
            .hero--offer .hero-feature:nth-child(4) { grid-area: 1 / 3; }
            .hero--offer .hero-buttons { grid-row: 6; flex-direction: column; gap: 12px; margin: 0 0 28px; }
            .hero--offer .hero-buttons > .btn {
                display: inline-flex; width: 100%; flex: none; justify-content: center; align-items: center;
                min-height: 58px; padding: 15px 18px; gap: 12px; border-radius: 999px;
                font-size: clamp(1rem, 4.4vw, 1.3rem); font-weight: 700; text-transform: none;
            }
            .hero--offer .hero-buttons > .btn-secondary {
                color: #fff; border: 1px solid #c62b35;
                background: var(--button-red-bg);
                box-shadow: var(--button-red-shadow);
            }
            @media (hover: hover) and (pointer: fine) {
                .hero--offer .hero-buttons > .btn-secondary:hover {
                    color: #fff; background: var(--button-red-hover);
                    box-shadow: 0 9px 22px #0005, inset 0 1px 0 #fff;
                }
            }
            .hero--offer .hero-buttons > .btn-secondary:active {
                color: #fff; background: var(--button-red-hover);
                box-shadow: 0 3px 9px #0004, inset 0 2px 4px #0001;
            }
            .hero--offer .hero-buttons > .btn::after { content: none; }
            .hero--offer .hero-buttons .hero-desktop-copy { display: inline; }
            .hero--offer .hero-buttons .hero-mobile-copy { display: none; }
            .hero--offer .hero-stats { grid-row: 8; }
        }
<?php if ($isPortraitHero): ?>
        /* Oswald Bold: Copyright 2016 The Oswald Project Authors; SIL OFL 1.1, https://scripts.sil.org/OFL. */
        @font-face { font-family: 'Avtokai Hero'; font-style: normal; font-weight: 700; font-display: swap; src: url(data:font/woff2;base64,d09GMgABAAAAABa8ABAAAAAAMHQAABZeAAQaXgAAAAAAAAAAAAAAAAAAAAAAAAAAGmIbmW4ccgZgP1NUQVQqAINKEQgKsyioMAE2AiQDg1gLgXAABCAFhCwHIAwHG/IoUZS02iIk+eqAwzvzCt7Ea5JKqIcu/B2b2/imo8eoESV5Xt+PkGSWh/73+9+ec+63h4lVMU0ink0zzepPLBKp0L2STObneTf9c99j+R6gEsbSIILgw4VjEsE14gRE0CgaY0BcO7Ga9VvNaqtmmWgSjSPD1bFGfmq0c9ix07GxsgHqvQ8CYTwEBwZAUFKptCqAleZom+TEtKQtrhHzQlStovqPHyqIg6ObJ6gJr4cqWwpTVv/ndabrf36nJC3rXKIwDlMZZlqGLz35lKdnHbCtECnsc8EBclzQ5VxgGiZDCWHr3G3rjlPnvRsO+1ybI9aBai63ffFEDBk9TLUiukaWqqiYYoJVgkf37f99zwUMF4DNMAREC6HoIKGiIDHiIAm2QYxMkAwZkCxZkFwWSKcuOAQDegI9IRjxHiOgRasAtnL1xp24Zw5eOYeLBshQBQIGP3300jn/wJhB+nN6t+KTlCF6PFBLjQgsDD5Qw52oZLNFYTw2bGQzIFDHg0w34qiEqCjjTWJe6s8tZ8/1RA91T9ea60ITjXe84Q40ED3RFp7YFdVhD3MUxFzZkRqGmCs2IoIKVfiHOHjBRgwUEQC/3Yrnusd3u9C4zfF87F3rM8dAzGWIa1Gue2kRMeAZj9nccz3UBQ9YcWWpLply2igUU+NBoQcUoAKjkYlHTUWlcKpW0BBUylaQ6CpGx4622AR8y/tNZQu/SaUiViJTglBzjCCJvE8JAglB9Bc1G9UiRqlGHIsFt3gB4+MfvBhBKHqoDWwIAnwbb+EtvIVqUQJqhG+NfOAHGK9Fi4BapFCP0ZiASWjI3gYDWttlCJTlt28Ew4K1H0LAGg8aaHuxZ2zFA6uKqYIEQFrJLaPAqrXa3dm28fDopiOh7MJxkmBDxZs1IfWchNHdbSCreDw3q2FrStmFzG+GbosBzz3zaKoWFGTB1NwcVC/O2mso7cRYXnB62zSZebUo41+Z0saFm7redcP768gzeVa0hOJiuUjXukBFmqCzBhWxFqdNeJNmtThWBUFBt4VP4R9t1ZFM0VOBqYIt8n818LlvjetPqtWS85+54Ujh3GOnIL/nHqpv13PlituHzaOOPD/s5aLl/PJz+L4XXAgb6IePTUjBh1IgGTUtPxSdAKGSBDIyiZQqVbQMGWJkyRerQAkDM4sULg3SIEgD2u1gBIcAN5B4Z74P4ePsRSxe6GiClgna+5M4MB8wouZC0AFwUG+gEOHI4r1wkK8oHhB6+r7+BMHwEgTQmDIsAybuQ8yXHMgo+6leuH5ToC+ZoCObxAf6TwUPQcDAQ60RA3ogJeCsC4NhwAkDhC4QvhYpUF0AiocVD+jV/SGH0IDF79rJ0NP/3D/+hxcMfnfdaQk4c3Y11ciqqv6wc1l7L5lTb9/YHaWp2KqqlJTLL5lFXAi02ftGMuvWfpx4oad6pJWudFeHfwBi91vv55cc/CDgb5gtEAbQA9vTo/OxCAUhaenIhZOpEGUGiDGV4sYOlCCJinFsjSzZtHJNSsG7pVOsRAgrmzB2VfRcGsVp0coA59de0oTMoTHqQJAQ1IoBsZRZAsGqrROwdyRs9CAzxUIHk8xsASGIQAzSTHkIJgBhUj24CVcSspxyA0hlIpx6cpBoYt0fbI/B4DISG73IUJUqSwEsYjCiSQSIBT461XZdiFEYBjBWcCMejUXbVkwOVwNuyWyox9M8kdprgeDILoCbyUr1lZBywrNFN/O9yJ6jkgmFah2eGhqbQ0QKScowcjMROm3BYL7KfEUBtRua+sEj3ppVOZn5mKzqJlLBOyTwtG/srrQmIUJukF0yVoVHaOFBhjEBvC89f0MCO/TNxWcWWhYRiEE6tjybqyF3+YYQT4HGWIguD8GjggBQiceVdu68hkkVEAQIvWltFnWV9eDaqowFwoZmMxtMAwGWICvGfGA8XtAE2H/8wnN0VCJjsf5/rTMHC1TOhfaLyipCYIQIwqt1WYUdhovBiVNtatILRzBlytEKHXsEHZSHzwZsyO899omcw2riF7A0UXz50M59X79iiuKTT5u/D0DbrOgdS6CngLK8UsBYONRcAAZm1UfCrh8/cSUAKNVs0Y49As4DUNk+LvpB0OI+YCcTOj4FtXAJEtld9rBnvOx1694dhvjhHyFREJ7oqQycRUM0Lk3QBDbhzZO7vhtb37t7f5/u832zH5pbze+jbyv4/4VQNnUiDnGKk+rTCBsVbPnZy1oFwGR6kP0aaUwyY8VLRvz/Goj3vfFV/1pb2nihf8P/iv9KwJ8H+vXp1qaVR4NdalWr3Ml3aQhgK8BOq0Owz0Nd4tbIxQP9Oe9zRSBxcPni2YJPQEhCSkbOj78ASipqGsmMUpikSpMpQ/rH9aeQA0H5nz4A1wG+AOdB+yvQ+RKUdoDYC1BgibFVCAZlQqMhKol1gi0FAOUX0FYV9zYSDBs3yM+tGgQYXJlaKmDVofARkcgBl2wAViLReZJez21oLFzQIrU9r0+G0PWkcdkMDsHrzyH9+/sQYZ3CDg7bi/BpMXgt4SKCw++UT/TxEbDZPr0JLkHzaYUM58le6/l6b11I4kETfZmKvlxVXxpTPpvEaSQtAXMmm8b16a+ERuOSTA6jphedfZqQ/WQvYSXMDtJOMsmRm+gKg2uvRN/7/3zG9TXC6uc8jYZWHiIIZBofnuxwbWXn8Po6woc2Np7VCUAEpc4tEMNzE4ANnp1HeHkSIfIfyTXVPoBZf6M0GU9bLx0t4gAB5NYti8WUcwhEYoR14pWl9ZAkTjIInFDMmRI0cn8mTSdph7Nvh3WQtnLCri1PI4HsJ8sdZC+xo+JjvbxyeXd2U8bgWQ8VxQ/ezOR0sLWnEBgeQ+zc/b/02g1qdJjo5w7jx+bnBVo15OIn4ssJ+5VaTT4V6F7WsvPL8zmLaGg92frY+iLNx7vpZz53YYEYvgKDTyZYXm1kJZJOIA4QNCG9aO98PP5F/5lkH1lZRfbcm8sdmwo9hN1GOuykpSySOVYziZezMBJVaTVUjIIzwMRozb3of+6p88o0C07OPr66sVHm4NAmIJNtdpB0wnzevDTX/8nKSZzEyMizCIzACdvwshE5OAiDy1OXO/RU5vjwMIFGrmby+Tk1kxhekp+0E+jo6RZEzzw6CBpBe3I9W+FqLyLRyP2LA1nAIOiELdu0dn3RnuVoFjQ2Q5482uUzaOi0cAdZbilzkBVTM5sYvs+JRqenCVH2jACRcGLW1uo2KzcIrCMnRPj4uK36wBWAwbMPlo08vIgW+2scHuVjY2McfPoeYngd4SQMnn+QHJkV4SSj0cqeX0yXdowsPDplcF26G+wI42pBSdUJY5o3zkgc3wi8Kdy3ihOpOxulkZ8mMMKsGLTQA8dD693obfXjHB4mbA4SEcPXYfDmK0VdM6500kenr5346MTD5UQkg0SOxadX0dDRueamhsYwrh1iJmGJtJ+fPyPQzRjZO7ATBxFoZYwEAnaRuEVNN/3cSTO7uOFdaOrB5ISDA4T5xMua5yPM4+LxBseAGDpHDM+tAZx5Oa4j+Upe7GXW9Cgfrp23CMlXP3Nx9XHNwrp1vZ8K5rU17cyjy+fhplQtxs5kX5mCwfNXHVr2PvsFksKjDg0hcvAqOXJ5A6GTL0Q/83uDQJXdF40jqTwy0U/2OHAzKiMxByq7/Phks+LIlSAbDUVNOWBFD/vU7tZCoEe2lsAz6HTmE6qZR0tncRy7lJVE7wywKGcfR7UmWDtIkWCTCch+sqcMceABfKHWisrAbDFfTWBEZVZkAYtXJrdlM4EATnWufXgd2eruBGp1jeYpiKLnrQxooJB48Z6xVoVIYEuUTvzlLaF+pY6Wa7u0IPC6m3rFq52akS50yxZ0AiuVBAbqjegK76wQbUm6Xp6alfnZD4riRKPC/pZdlpSxJyjp5cSwmDc16q7A4JPfKxXuZ5VbIZCscKfqekpUZl2PO6XCvjMx2JWRuVgsztvjJ7/qkeyVHV6QyvdUii2LmRlaz85kMFCvujujw1vsQY7wto4Yl6xfHhx3TOVUXY7SysBAefoefPHIniM/PdwLBmpH7+VXxvaO7QYuaa7O0A6U+lh1e93pFfZdSTpXVvRiqrRhWO53rlHSLbv2ikz+3uOyqhzXV9NdXqk/vgtGajV7IHuVWq0ZqIFt1CoFz+yVWYqOS1tWe1IVtmJdLhio1bz/5S6ONU48fF9HXXjm3kdZfqgXEuAT6gnbetX6g19lbuNKK6Wttf6k/8krG5g5eGiU6p25OA2BpMNlDO0uDTWHdrqSHRXuZK2X/vXT2u02OgbkZ/pFh8R9Z+TSM33iQ6KGETBQPjmVsaG783Zsq3GpU7NtNw0BokX11qMyVRK8fa783VcKI1j0fh82ge8IS6t99aH71t+d1d5BPuL+P8sPSroDUysskd7b59qa/vegzR3VcCMy6DSmii6PSgQemV8XE9WClZ8U4t5fC+V0QWR4+r4Mw3pyTU59r8eVUqDTZnIL8FM8fGeFSOIShM6FpSbmZ7eaE6IqdsTAwZm+g7MHe2dATVbuNgR3WMKXcyWti3K/SackdyXcQnXUG2DOK5A6ZVUXqS94pVGwlxFInQzfMKx3G9+IWBtnbKEm0jdNm8CcWB3rnLe9nfX22JHpswfman60/ggX8k69P5//X3peGH8/D/w8z6Y/2ttY90Ley71gpO66/YPXgra79XG7inODHBn6Ct9YQYdI2fsLi22IFYCR6jn47Az4TipEu2r+kpT77qEXC6S9Cw5FG3vyCG9y+9bXdXmsqzQLr1tcsPw9MObHZ+6aPdzH6j/a73W4b3bmrvnxqRO3e91x9A7WidvBi2upNmrb8vzmML6XoU0pqj+q2pY8CN58r0Yml8uYqtwW/qQy4ACJ+XHn9DnxO+uiMrJ26mOqs7MSqocfekmSk5hLtTmNYKSOXH/t9Q7q+Js3NsBIrabwukwrd/efvPpAZzXPCcwB5clWTgark2GXuK5SK+fLvTFGLee4v/M51xYwUJ9RSwsHFyD6Qv/1QVJcv/SNwDtIeu/GpYx8xZuitxLz5mY2P9DYxkpESd6+ECnv/fAjnzh7aLTNdCsxtrwm0kRWDw4eHxyMINNqImPLE38xRdusoTG+yKfn4qf0JcV0xBN0SUyc/A/xL7Eb4BdNl/zhL8JFrOvVF01T0FI43S5q2LvLxV/9NvLvXiX5xlPNqxRwJ30mH6VWlu9YXl0uloCRml+oXZhbqFqYo+DDSe/Jw9T8cu3y3HLV8vxyiQSM1KpVm+8avSFjhB1ipYs+JSRO2GX37W597HAO31hRh2QvQ6zIXrYuBYeWevtCrGFM6mmKX8dW+A8XJwepV3ldUrArXbcYI84fkcsnmiRHD9kPjcoPn5LK91RI4he1GdrGumR7pStV11MaaNb1ulJAQ1qd6Zo9pYU22zK1XGDLNGv6nGlWqzNN018qKdXscaZbBmT9DtEhsb1fJh2xiw+JHCNAnKp/J7Ehe0fK7j7Kep1aMSkQC+s0HnpU+qM8zpMUHZ4OPG6OM1Ffn9GcFeZ2JuXnVyeFubOa0/W7nYlZo+KCbO9630STRGJK9K33thXAwYMzD3/z8r17Zjre6ju1n4LgrieDixqPBQYui2Xvnd+qvaDLDm2pNRU3NrXU6f1LIwteuvvdb/cDbabmzCI+S3vnuKgvuE1l4EY4nUQ7c/eJSVBDQ2SFEAJydtvonTVbZtYOVTX84MuS3L9KrU4T8O77o//G70/9nrcn7z6Bvq8Y/uWW25O3tuadDzs1N3i8jJYboz0yLZP8XHece6Pv8C3WpbMdP62bE6nushRvT2hBmQ62kIU16aHd29WFqv6qTHtBebjakU5j4Gf13ylFDcwMY/Y9Vp8f87cFuFMtmsGqrJI+UYEnVJtTJGWX/xt7QHbsMKQsLrx322D74n2As0ucpuC2XM5ctar/83ArSoW0MGdlVEZmRXRoNUqDtFDrL/2q6gf8UQ7V5jSV9Mm6rSKuq0Mm7ditEJUdknT72me0wcckkkWt9lIf0MhBjVGRjjPxCT23tIORmZz9TAb6YXtKQPOjKtXnTCsuchpD2grCPHxTyx7kd7oOyAcqRMIdnlBNbhHMiaOoanEgBRNLJkega19K6fNQtFTU1v5e4sc8kZonpjRdPmGKnGxdYlZxXnp0WM7tJ8ed8O2lbenKR7Q+nTRJvJD/+cTkZ5XSbFHAaZmIxRdSIlqnT1pxen6WeVsy1XHqgWMxJnMW/LBUt5z7tKheGJIfUre+VHkQwk5fzwTSRkbHn9FZT585CDnGYkg9c/JqOlF7ezTQee+nbN53U7D1RxfN1Wubv2tW7yx4UvXMl/HPzok6VzvXxpkyF56ZqHfX7554zlU+ddefNcy/NnW86viEZ+LOqjunIN/7bsruvZ96pLLe4vaomkprXS6zs0nbYHHV10vdZrUkYS1Y+0mCTF3aF/FcvZlXU7KlxjOoVC1LeOMRQbEvy1KYX6F+WhW4pqrI50zQjY3uG62Q84UD7H/6abDJENCha3ybFaMTmYfvcsvo9EkpBia5sH/jRicKD981tdHp+9NnDQKj01BiZY16M7+FDEBAIQ2YeRs09BItQD5yRJhQgnTx0/ANIhSIqo7hl+7gieeKO1LCcmjcGOF41I+oINPQbyo6ED8LUGEYUGCYUG9kqCll1Z2/VmhUL4/oV7fHrrDmD5bG67c/vuvfqjGtbr7oGQ/duOuSppPxP7QABoHSr2HmE/MYQHSPqb299GnH2+y/P3gBYNNfSSmJAxZDLAgdGJpHBsqzviwQn8miT6UswHSCOrAyYOzbh8aEBHWPajwBZNFSY6T+OAROXxLE61BY6vzBTMC/vgxQBxXkzeGclkeZvE3rOk9D80RmHJe0LYZQmcA1oWKp7ru5UpQwHAxf7pkaAwHN8H1PRt+4V/UxfGPh+Cbg7d+po4B3v7+4lAH/z6SpLQjCgAEE+CM0P0+o1MuBrNa9emeUnIbgKjef4aLoL1efe48Dr0Qqk2DIGsaF2rZZ2pn0KnFKXA4eDp+QcHotuToO+kk1ttHDYUDtUWTJF5uG54LwHiQbHgdmfIsVLPNrK00xtjbJrjPevXgznwyjvkh5BYwIhuA4ZhvxGsagkqEFFUXWAUWI6d+E2T2L4hR6M1JeAuPrkXEhmo11bYfmFKPIlxDsQGAiprz2ZGXlbW1bkzTCILEb8lIYaOT3XtCxQbJ/6E4qevfjnxcEnZTGlWzvNtJnpnynGdYjZW8r3NuK9gnTAPgqzHd0E0rbJbqlU1wYxYeMYpvU+07oniR93wkFbldSBgKuq8O0G33qpaZ0y0CxRuMFoHu0i4EI2+8DMSw/DMSFeGYgjdC1gXRWNmZERuoArljsJgTkQxKGbrUydVzq7dax1WPoFu0ShWsd1mrjcrljcthOuXiYmwOuz4SFMuWrx2vXzcljp1CpmotFVnXaRM+/WROFaGH0IkRJUm+XDs3ssJ1DRGwmCOMoLrdTnS7xdOo3RHJdmRNq0Uq7XooN9C1wXYo7TAGtJW43ZHDaCFr0+nXCKK8QKYJeLAWzC3V57FNF2ia7Q6mVBCk6Q5Rm55eroA3UgrhYYacaYcWgWSNhR8H1M6izKy477mi4oZ9JzQ6GW51YZkXq+mb/HXxFOwIA) format('woff2'); }
        .hero-copy-stage { display: contents; }
        /* Shared mobile portrait composition; keep page copy and the single live form. */
        @media (max-width: <?= $phoneHeroMobileMaxWidth ?>px) {
            .portrait-hero .hero--offer { padding-top: calc(var(--header-height, 80px) + 16px); }
            .portrait-hero .hero-copy-stage {
                display: grid; grid-area: 1 / 1 / 5 / 2; grid-template-rows: auto auto auto 1fr;
                grid-template-columns: minmax(0, 68%) minmax(0, 1fr);
                padding-top: clamp(24px, 7vw, 32px);
                min-height: min(620px, 90vw); align-content: start;
            }
            .portrait-hero .hero-grid:has(.hero-title-followup) { --portrait-photo-y: -25px; }
            .portrait-hero .hero--offer .hero-grid::before {
                inset-block: -16px -20px;
            }
            .portrait-hero .hero-grid::after {
                content: ''; position: absolute; grid-area: 1 / 1 / 5 / 2;
                inset: -16px calc(var(--hero-mobile-gutter) * -1) -12px; z-index: -1;
                background-image: linear-gradient(90deg, #070707c7 0%, #070707b3 24%, #0707077a 46%, #07070733 62%, #07070700 76%),
                    url('<?= pageEscape($portraitHeroImageUrl) ?>');
                background-size: 100% 100%, calc(100% + clamp(16px, 4.5vw, 28px)) auto; background-position: center, clamp(22px, 6.5vw, 32px) var(--portrait-photo-y, 0px);
                background-repeat: no-repeat; pointer-events: none;
                mask-image: linear-gradient(90deg, transparent 0, transparent clamp(22px, 6.5vw, 32px), #000 calc(clamp(22px, 6.5vw, 32px) + clamp(34px, 9.5vw, 44px))), linear-gradient(#000 0%, #000 78%, transparent 90%);
                mask-composite: intersect;
            }
            .portrait-hero .hero--offer .hero-title-service {
                display: block; font-size: clamp(2.4rem, 12vw, 5.5rem);
                grid-column: 1 / -1; width: 100%; margin-bottom: 6px; text-align: left;
                font-family: 'Avtokai Hero', var(--font-system-bold); font-weight: 700; font-synthesis: none;
                letter-spacing: .01em; line-height: 1.02; text-shadow: 0 2px 7px #0007;
            }
            .portrait-hero .hero--offer .hero-title-lead { display: block; white-space: normal; font-size: 1em; }
            .portrait-hero .hero-title-lead:has(.old-car-buy) { display: contents; }
            .portrait-hero .old-car-buy { display: block; font-size: clamp(2.8rem, 14.6vw, 6.25rem); }
            .portrait-hero .old-car-age { font-size: inherit; color: #fff; }
            .portrait-hero .hero-title-service:has(.old-car-buy) .hero-title-followup { display: inline; font-size: inherit; }
            .portrait-hero .hero--offer .hero-title-followup {
                display: block; font-size: inherit; line-height: 1.02;
            }
            .portrait-hero .hero--offer .hero-title-location {
                font-family: 'Avtokai Hero', var(--font-system-bold); font-weight: 700; font-synthesis: none;
                grid-column: 1 / -1; font-size: clamp(2.4rem, 12vw, 5.5rem); line-height: 1.02;
                text-align: left; letter-spacing: normal; margin-bottom: 8px;
            }
            .portrait-hero .hero--offer .hero-title-price {
                grid-column: 1 / -1; text-align: left; font-family: 'Avtokai Hero', var(--font-system-bold); font-weight: 700; font-synthesis: none;
                font-size: clamp(1.3rem, 5.6vw, 1.75rem); line-height: 1.22;
                letter-spacing: normal; word-spacing: .03em;
            }
            .portrait-hero .hero--offer .hero-subtitle {
                width: 100%; min-height: 0; align-self: start;
                margin: 20px 0 6px; text-align: left; text-wrap: balance;
                font-size: clamp(1rem, 4.3vw, 1.25rem); font-weight: 700; line-height: 1.25; color: #fff;
                text-shadow: 0 1px 4px #000, 0 0 8px #0008;
            }
            .portrait-hero .hero--offer .hero-mobile-scene { display: none; }
            .portrait-hero .hero--offer .hero-features { grid-template-columns: repeat(2, minmax(0, 1fr)); margin-bottom: 18px; }
            .portrait-hero .hero--offer .hero-feature {
                grid-template-columns: auto minmax(0, 1fr); justify-items: start; align-items: center;
                min-height: 78px; padding: 10px 6px; gap: 6px; text-align: left;
                border-color: #e53e3e73; background: linear-gradient(145deg, #151516f2, #050505fa);
                font-size: clamp(.72rem, 3.35vw, 1rem);
            }
            .portrait-hero .hero--offer .hero-feature-icon {
                width: clamp(36px, 11vw, 50px); height: clamp(36px, 11vw, 50px); padding: 7px;
                border-radius: 50%; background: radial-gradient(circle at 35% 25%, #ff10262b, #ff102609);
            }
            .portrait-hero .hero--offer .hero-feature > span:last-child { min-height: 0; }
            .portrait-hero .hero--offer .hero-feature:nth-child(3) { grid-area: 2 / 2; }
            .portrait-hero .hero--offer .hero-feature:nth-child(4) { grid-area: 2 / 1; }
            .portrait-hero .hero--offer .hero-buttons { gap: 10px; margin-bottom: 22px; }
            .portrait-hero .hero--offer .hero-buttons > .btn { min-height: 54px; border-radius: 18px; }
            .portrait-hero .hero--offer .hero-buttons > .btn-primary { background: var(--button-red-bg); }
            .portrait-hero .hero--offer .hero-stats { grid-row: 7; }
            .portrait-hero .mobile-header-phone .header-phone-icon { display: none; }
        }
<?php endif; ?>
<?php if ($isCampaignPage && $serviceSlug === 'skupka-avto'): ?>
        @media (max-width: <?= $phoneHeroMobileMaxWidth ?>px) {
            .portrait-hero .hero--offer .skupka-title-auto { display: block; }
            .portrait-hero .hero--offer .hero-title-service { font-size: clamp(3.2rem, 16.8vw, 7.2rem); }
        }
<?php endif; ?>
<?php if ($isServicePage && $serviceSlug === 'vykup-avto-posle-dtp'): ?>
        @media (max-width: <?= $phoneHeroMobileMaxWidth ?>px) {
            .portrait-hero .hero--offer .dtp-title-auto { display: block; }
            .portrait-hero .hero--offer .hero-title-lead { font-size: clamp(3.2rem, 16.8vw, 7.2rem); }
        }
<?php endif; ?>
<?php if (($isServicePage && $serviceSlug === 'vykup-avto-s-probegom') || ($isCampaignPage && $serviceSlug === 'prodat-avto')): ?>
        @media (max-width: <?= $phoneHeroMobileMaxWidth ?>px) {
            .portrait-hero .hero--offer .hero-title-auto { display: block; }
            .portrait-hero .hero--offer .hero-title-lead { font-size: <?= $serviceSlug === 'prodat-avto' ? 'clamp(2.8rem, 14.6vw, 6.25rem)' : 'clamp(3.2rem, 16.8vw, 7.2rem)' ?>; }
        }
<?php endif; ?>
<?php if ($isCampaignPage && $serviceSlug === 'vykup-avto'): ?>
        .hero--offer .catalog-title-auto { display: block; }
        @media (width > <?= $phoneHeroMobileMaxWidth ?>px) {
            .hero--offer .hero-title-service--catalog .hero-title-lead { font-size: .87em; }
        }
        @media (max-width: <?= $phoneHeroMobileMaxWidth ?>px) {
            .portrait-hero .hero--offer .hero-title-lead { font-size: clamp(3.2rem, 16.8vw, 7.2rem); }
            .portrait-hero .hero--offer .catalog-title-auto { font-size: .55em; }
        }
<?php endif; ?>
<?php if ($isHomeHero): ?>
        @media (max-width: <?= $phoneHeroMobileMaxWidth ?>px) {
            .portrait-hero .hero--home .home-title-auto { display: block; }
            .portrait-hero .hero--home .hero-title-service { font-size: clamp(3.2rem, 16.8vw, 7.2rem); }
            .portrait-hero .hero--home .hero-title-location { font-size: clamp(2.4rem, 12.8vw, 5.5rem); }
            .portrait-hero .hero--home .hero-title-price { font-size: clamp(1.4rem, 6.2vw, 2rem); color: #fff; }
        }
<?php endif; ?>
<?php if ($isBityhHero): ?>
        @media (max-width: <?= $phoneHeroMobileMaxWidth ?>px) {
            .portrait-hero .hero--offer .hero-title-lead { white-space: nowrap; }
            .portrait-hero .hero--offer .bityh-title-type { display: block; }
            .portrait-hero .hero--offer .hero-title-service,
            .portrait-hero .hero--offer .hero-title-location { font-size: clamp(2.8rem, 14.6vw, 6.25rem); }
            .portrait-hero .hero--offer .hero-title-price { font-size: clamp(1.4rem, 6.2vw, 2rem); }
            .portrait-hero .hero-title-location .bityh-location-prefix { display: none; }
            .portrait-hero .hero-grid:has(.hero-title-followup) { --portrait-photo-y: 0px; }
        }
<?php endif; ?>
<?php if ($isAutovykupPage): ?>
        @media (width > <?= $phoneHeroMobileMaxWidth ?>px) {
            .hero--legacy .hero-content { container-type: inline-size; }
            .hero--legacy .hero-home-title .hero-highlight { font-size: calc(100cqw * <?= $desktopHeroTitleScale ?>); }
        }
        .hero--legacy .legacy-mobile-features { display: none; }
        @media (max-width: <?= $phoneHeroMobileMaxWidth ?>px) {
            .hero--legacy { background: #070707; }
            .hero--legacy .legacy-mobile-features { display: grid; }
            .hero--legacy .legacy-desktop-features, .hero--legacy .legacy-hero-break { display: none; }
            .hero--legacy .hero-home-title .hero-highlight { display: contents; background: none; color: inherit; }
            .hero--legacy .hero-home-title .hero-highlight::after { content: none; }
            .hero--legacy .hero-title-service { color: #ff202e; }
        }
<?php endif; ?>
<?php if ($isStationHero): ?>
        .hero--station .hero-title-location {
            white-space: normal; overflow-wrap: anywhere;
            font-size: clamp(1.65rem, 2.5cqw, 3.25rem); line-height: 1.12; margin-top: 6px;
        }
        .hero--station .hero-station-name { display: inline-block; max-width: 100%; }
        @media (width > <?= $phoneHeroMobileMaxWidth ?>px) {
            .hero--station .hero-title-location { letter-spacing: calc(clamp(2.75rem, 5.2cqw, 6.25rem) * -.035); }
        }
        @media (max-width: <?= $phoneHeroMobileMaxWidth ?>px) {
            .hero--station .hero-title-location {
                font-size: clamp(1.5rem, 6.8vw, 2.75rem); line-height: 1.12;
            }
        }
<?php endif; ?>
        @media (max-width: <?= $phoneHeroMobileMaxWidth ?>px) {
            .portrait-hero .hero--station .hero-title-location { max-width: 100%; font-size: clamp(2.4rem, 12vw, 5.5rem); }
        }
<?php endif; ?>
<?php if ($isPhoneHero): ?>
        .hero .hero-buttons > .btn-secondary {
            background: linear-gradient(180deg, #fff, #eceef2); color: #ca1726;
            border: 1px solid #ffffffb3; box-shadow: 0 7px 18px #0004, inset 0 1px 0 #fff;
        }
        @media (hover: hover) and (pointer: fine) {
            .hero .hero-buttons > .btn-secondary:hover { background: linear-gradient(180deg, #fff, #e0e3e9); color: #b11120; }
        }
        .hero .hero-buttons > .btn-secondary:active { background: linear-gradient(180deg, #e5e7eb, #fff); color: #b11120; }
<?php endif; ?>    </style>
</head>
<body class="<?= $isServicePage ? 'service-page' : 'home-page' ?><?= $isPortraitHero ? ' portrait-hero' : '' ?>">

<button class="back-to-top" id="backToTop" type="button" aria-label="Вернуться наверх" title="Вернуться наверх" hidden>
    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 19V5M5 12l7-7 7 7"/></svg>
</button>

<div class="messenger-widget" id="messengerWidget">
    <button class="messenger-widget-toggle" id="messengerWidgetToggle" type="button" aria-label="Открыть выбор мессенджера" title="Написать в мессенджере" aria-expanded="false" aria-controls="messengerWidgetLinks">
        <span class="messenger-widget-icon" aria-hidden="true">
            <svg width="40" height="40" viewBox="0 0 64 60" focusable="false">
                <path class="messenger-chat-bubble" d="M32 4C17.1 4 5 14.1 5 26.5C5 33.1 8.5 39 14.4 43.1L10 55L24.3 48.1C26.8 48.7 29.4 49 32 49C46.9 49 59 38.9 59 26.5C59 14.1 46.9 4 32 4Z" fill="white"/>
                <g class="messenger-typing-dots" fill="#e53e3e"><circle class="messenger-typing-dot" cx="23" cy="26.5" r="3"/><circle class="messenger-typing-dot" cx="32" cy="26.5" r="3"/><circle class="messenger-typing-dot" cx="41" cy="26.5" r="3"/></g>
                <path class="messenger-cloud-close" d="m21 19 22 22m0-22L21 41" fill="none" stroke="white" stroke-width="3" stroke-linecap="round"/>
            </svg>
            <span class="messenger-status-dot"></span>
        </span>
    </button>
    <div class="messenger-widget-panel" id="messengerWidgetLinks" role="group" aria-label="Написать в мессенджере" hidden>
        <a class="header-messenger header-messenger--telegram" href="<?= SITE_TELEGRAM ?>" aria-label="Написать в Telegram" title="Telegram" target="_blank" rel="noopener noreferrer">
            <!-- Official Telegram logo: https://telegram.org/img/t_logo.svg -->
            <svg xmlns="http://www.w3.org/2000/svg" width="34" height="34" viewBox="0 0 128 128" aria-hidden="true" focusable="false">
                <defs>
                    <linearGradient id="widget-telegram-gradient" x1="50%" x2="50%" y1="0%" y2="99.258%">
                        <stop offset="0%" stop-color="#2AABEE"/>
                        <stop offset="100%" stop-color="#229ED9"/>
                    </linearGradient>
                </defs>
                <g fill="none" fill-rule="evenodd">
                    <circle cx="64" cy="64" r="64" fill="url(#widget-telegram-gradient)" fill-rule="nonzero"/>
                    <path fill="#FFF" fill-rule="nonzero" d="M28.9700376,63.3244248 C47.6273373,55.1957357 60.0684594,49.8368063 66.2934036,47.2476366 C84.0668845,39.855031 87.7600616,38.5708563 90.1672227,38.528 C90.6966555,38.5191258 91.8804274,38.6503351 92.6472251,39.2725385 C93.294694,39.7979149 93.4728387,40.5076237 93.5580865,41.0057381 C93.6433345,41.5038525 93.7494885,42.63857 93.6651041,43.5252052 C92.7019529,53.6451182 88.5344133,78.2034783 86.4142057,89.5379542 C85.5170662,94.3339958 83.750571,95.9420841 82.0403991,96.0994568 C78.3237996,96.4414641 75.5015827,93.6432685 71.9018743,91.2836143 C66.2690414,87.5912212 63.0868492,85.2926952 57.6192095,81.6896017 C51.3004058,77.5256038 55.3966232,75.2369981 58.9976911,71.4967761 C59.9401076,70.5179421 76.3155302,55.6232293 76.6324771,54.2720454 C76.6721165,54.1030573 76.7089039,53.4731496 76.3346867,53.1405352 C75.9604695,52.8079208 75.4081573,52.921662 75.0095933,53.0121213 C74.444641,53.1403447 65.4461175,59.0880351 48.0140228,70.8551922 C45.4598218,72.6091037 43.1463059,73.4636682 41.0734751,73.4188859 C38.7883453,73.3695169 34.3926725,72.1268388 31.1249416,71.0646282 C27.1169366,69.7617838 23.931454,69.0729605 24.208838,66.8603276 C24.3533167,65.7078514 25.9403832,64.5292172 28.9700376,63.3244248 Z"/>
                </g>
            </svg>
            <span class="visually-hidden">Telegram</span>
        </a>
        <a class="header-messenger header-messenger--whatsapp" href="<?= pageEscape($publicWhatsAppUrl) ?>" aria-label="Написать в WhatsApp" title="WhatsApp" target="_blank" rel="noopener noreferrer">
            <i class="fab fa-whatsapp" aria-hidden="true"></i>
            <span class="visually-hidden">WhatsApp</span>
        </a>
        <a class="header-messenger header-messenger--max" href="<?= SITE_MAXIM ?>" aria-label="Написать в MAX" title="MAX" target="_blank" rel="noopener noreferrer">
            <img src="/maxim.png?v=d73830b0" alt="" width="64" height="64" decoding="async">
            <span class="visually-hidden">MAX</span>
        </a>
    </div>
</div>

<header class="header" id="header">
    <div class="container">
        <div class="header-wrapper">
            <div class="header-brand">
            <button class="logo-wrapper" type="button" aria-label="Автокай — обновить текущую страницу и вернуться наверх" title="Обновить страницу и вернуться наверх" onclick="reloadCurrentPageFromTop()">
                <img class="logo-img" src="/img/optimized/logo.webp?v=b841bce2" srcset="/img/optimized/logo-224w.webp 224w, /img/optimized/logo.webp?v=b841bce2 440w" sizes="(max-width: 380px) 100px, (max-width: 600px) 112px, (max-width: 768px) 156px, 196px" alt="Автокай" width="440" height="247" decoding="async">
            </button>
            </div>
            
            <a class="mobile-header-phone header-phone" href="tel:+7<?= substr(SITE_PHONE, 1) ?>" title="Позвонить" rel="nofollow">
                <i class="fas fa-phone header-phone-icon" aria-hidden="true"></i>
                <span class="phone-number"><?= SITE_PHONE_FORMATTED ?></span>
            </a>
            <button class="burger-menu" id="burgerMenu" aria-label="Меню" aria-expanded="false" aria-controls="navMenu">
                <span class="burger-line"></span>
                <span class="burger-line"></span>
                <span class="burger-line"></span>
            </button>
            
            <nav class="nav-menu" id="navMenu" aria-label="Основная навигация">
                <div class="nav-links">
                    <a href="<?= $homeAnchorPrefix ?>#cases" class="nav-link">Кейсы</a>
                    <a href="<?= $homeAnchorPrefix ?>#reviews" class="nav-link">Отзывы</a>
                    <a href="#faq" class="nav-link">Вопросы</a>
                    <a href="#contacts" class="nav-link">Контакты</a>
                </div>
                
                <div class="header-phone-block">
                    <a href="tel:+7<?= substr(SITE_PHONE, 1) ?>" class="header-phone" rel="nofollow">
                        <i class="fas fa-phone header-phone-icon" aria-hidden="true"></i>
                        <span class="phone-number"><?= SITE_PHONE_FORMATTED ?></span>
                    </a>
                </div>
                <div class="header-messengers" role="group" aria-label="Написать в мессенджере">
                    <a class="header-messenger header-messenger--telegram" href="<?= SITE_TELEGRAM ?>" aria-label="Написать в Telegram" title="Telegram" target="_blank" rel="noopener noreferrer">
                        <!-- Official Telegram logo: https://telegram.org/img/t_logo.svg -->
                        <svg xmlns="http://www.w3.org/2000/svg" width="34" height="34" viewBox="0 0 128 128" aria-hidden="true" focusable="false">
                            <defs>
                                <linearGradient id="header-telegram-gradient" x1="50%" x2="50%" y1="0%" y2="99.258%">
                                    <stop offset="0%" stop-color="#2AABEE"/>
                                    <stop offset="100%" stop-color="#229ED9"/>
                                </linearGradient>
                            </defs>
                            <g fill="none" fill-rule="evenodd">
                                <circle cx="64" cy="64" r="64" fill="url(#header-telegram-gradient)" fill-rule="nonzero"/>
                                <path fill="#FFF" fill-rule="nonzero" d="M28.9700376,63.3244248 C47.6273373,55.1957357 60.0684594,49.8368063 66.2934036,47.2476366 C84.0668845,39.855031 87.7600616,38.5708563 90.1672227,38.528 C90.6966555,38.5191258 91.8804274,38.6503351 92.6472251,39.2725385 C93.294694,39.7979149 93.4728387,40.5076237 93.5580865,41.0057381 C93.6433345,41.5038525 93.7494885,42.63857 93.6651041,43.5252052 C92.7019529,53.6451182 88.5344133,78.2034783 86.4142057,89.5379542 C85.5170662,94.3339958 83.750571,95.9420841 82.0403991,96.0994568 C78.3237996,96.4414641 75.5015827,93.6432685 71.9018743,91.2836143 C66.2690414,87.5912212 63.0868492,85.2926952 57.6192095,81.6896017 C51.3004058,77.5256038 55.3966232,75.2369981 58.9976911,71.4967761 C59.9401076,70.5179421 76.3155302,55.6232293 76.6324771,54.2720454 C76.6721165,54.1030573 76.7089039,53.4731496 76.3346867,53.1405352 C75.9604695,52.8079208 75.4081573,52.921662 75.0095933,53.0121213 C74.444641,53.1403447 65.4461175,59.0880351 48.0140228,70.8551922 C45.4598218,72.6091037 43.1463059,73.4636682 41.0734751,73.4188859 C38.7883453,73.3695169 34.3926725,72.1268388 31.1249416,71.0646282 C27.1169366,69.7617838 23.931454,69.0729605 24.208838,66.8603276 C24.3533167,65.7078514 25.9403832,64.5292172 28.9700376,63.3244248 Z"/>
                            </g>
                        </svg>
                    </a>
                    <a class="header-messenger header-messenger--whatsapp" href="<?= pageEscape($publicWhatsAppUrl) ?>" aria-label="Написать в WhatsApp" title="WhatsApp" target="_blank" rel="noopener noreferrer">
                        <i class="fab fa-whatsapp" aria-hidden="true"></i>
                    </a>
                    <a class="header-messenger header-messenger--max" href="<?= SITE_MAXIM ?>" aria-label="Написать в MAX" title="MAX" target="_blank" rel="noopener noreferrer">
                        <img src="/maxim.png?v=d73830b0" alt="" width="64" height="64" decoding="async">
                    </a>
                </div>
                <button class="btn btn-primary header-callback" type="button" aria-haspopup="dialog" aria-controls="callbackModal" onclick="openModal('callback')">
                    <i class="fas fa-phone" aria-hidden="true"></i> Заказать звонок
                </button>
            </nav>
        </div>
    </div>
</header>

<main id="main-content">
<section class="hero<?= $isPhotoHero ? ' hero--vykup' : '' ?><?= $isPhoneHero ? ' hero--sell' : '' ?><?= $isPhoneHero ? ' hero--offer' : '' ?><?= $isStationHero ? ' hero--station' : '' ?><?= $isAutovykupPage ? ' hero--legacy' : '' ?><?= $isHomeHero ? ' hero--home' : '' ?>">
    <?php if ($isDesktopPhotoHero): ?>
    <div class="hero-background" aria-hidden="true"><picture><source media="(max-width: <?= $phoneHeroMobileMaxWidth ?>px)" srcset="<?= pageEscape($portraitHeroImageUrl) ?>"><img src="/img/optimized/hero-prodat-phone-20261116.webp?v=0141e18b9b90" width="4095" height="991" alt="" fetchpriority="high" decoding="async"></picture></div>
    <?php else: ?>
    <div class="hero-background"></div>
    <?php endif; ?>
    <div class="container">
        <div class="hero-grid">
            <div class="hero-content">
                <?php if ($isPortraitHero): ?><div class="hero-copy-stage"><?php endif; ?>
                <?php if ($isAutovykupPage): ?>
                <h1 class="hero-home-title"><span class="hero-highlight"><span class="hero-title-service"><span class="hero-title-lead">АВТОВЫКУП</span></span> <span class="hero-title-location">В СПБ</span></span><br class="legacy-hero-break">
                    <span class="hero-title-price">ДО 95% РЫНОЧНОЙ ЦЕНЫ</span></h1>
                <div class="hero-mobile-scene" id="heroMobileScene"><button class="phone-preview-trigger" id="phonePreviewTrigger" type="button" aria-label="Открыть полную форму оценки авто" aria-haspopup="dialog" aria-controls="estimateModal" onclick="openModal('estimate')"><span><svg class="phone-tap-icon" viewBox="0 0 24 24" width="16" height="16" aria-hidden="true" focusable="false"><path d="M9 12V4a2 2 0 0 1 4 0v6m0-1a2 2 0 0 1 4 0v2m0-1a2 2 0 0 1 4 0v6c0 3-2 5-5 5h-3a5 5 0 0 1-4-2l-4-5a2 2 0 0 1 3-2l1 1" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>Нажмите, чтобы заполнить</span></button></div>
                <?php elseif ($isPhoneHero): ?>
                <h1 class="hero-home-title"><span class="hero-title-service<?= empty($phoneHeroOffer['variant']) ? '' : ' hero-title-service--' . pageEscape($phoneHeroOffer['variant']) ?>"><span class="hero-title-lead"><?php if ($isOldCarHero): ?><span class="old-car-buy">Выкуп</span> <span class="old-car-age">старых</span><?php elseif ($isBityhHero): ?>Выкуп <span class="bityh-title-type">битых</span><?php elseif ($isHomeHero): ?>Выкуп <span class="home-title-auto">авто</span><?php elseif ($isCampaignPage && $serviceSlug === 'skupka-avto'): ?>Скупка <span class="skupka-title-auto">авто</span><?php elseif ($isServicePage && $serviceSlug === 'vykup-avto-posle-dtp'): ?>Выкуп <span class="dtp-title-auto">авто</span><?php elseif ($isServicePage && $serviceSlug === 'vykup-avto-s-probegom'): ?>Выкуп <span class="hero-title-auto">авто</span><?php elseif ($isCampaignPage && $serviceSlug === 'prodat-avto'): ?>Продать <span class="hero-title-auto">авто</span><?php elseif ($isCampaignPage && $serviceSlug === 'vykup-avto'): ?>Выкуп <span class="catalog-title-auto">автомобилей</span><?php else: ?><?= pageEscape($phoneHeroOffer['title'] ?? ($isCampaignPage ? $campaignPage['hero_title'] : 'Выкуп авто')) ?><?php endif; ?></span><?php if (!empty($phoneHeroOffer['followup'])): ?> <span class="hero-title-followup"><?= pageEscape($phoneHeroOffer['followup']) ?></span><?php endif; ?></span> <span class="hero-title-location"><?php if ($isStationHero): ?>У метро <span class="hero-station-name">«<?= pageEscape($stationHeroName) ?>»</span><?php else: ?><?php if ($isBityhHero): ?><span class="bityh-location-prefix">В </span>СПБ И ЛО<?php else: ?>В СПБ И ЛО<?php endif; ?><?php endif; ?></span> <span class="hero-title-price">ДО 95% РЫНОЧНОЙ ЦЕНЫ</span></h1>
                <div class="hero-mobile-scene" id="heroMobileScene"><button class="phone-preview-trigger" id="phonePreviewTrigger" type="button" aria-label="Открыть полную форму оценки авто" aria-haspopup="dialog" aria-controls="estimateModal" onclick="openModal('estimate')"><span><svg class="phone-tap-icon" viewBox="0 0 24 24" width="16" height="16" aria-hidden="true" focusable="false"><path d="M9 12V4a2 2 0 0 1 4 0v6m0-1a2 2 0 0 1 4 0v2m0-1a2 2 0 0 1 4 0v6c0 3-2 5-5 5h-3a5 5 0 0 1-4-2l-4-5a2 2 0 0 1 3-2l1 1" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>Нажмите, чтобы заполнить</span></button></div>
                <?php elseif (!$isStationPage): ?>
                <h1 class="hero-home-title"><span class="hero-highlight"><?= ($isServicePage || $isAutovykupPage || $isCampaignPage) ? pageEscape($pageH1) : 'ВЫКУП АВТО В СПБ' ?></span><br>
                    ДО 95% РЫНОЧНОЙ ЦЕНЫ</h1>
                <?php else: ?>
                <h1><?= pageEscape($pageH1) ?></h1>
                <p class="hero-price-accent">ДО 95% РЫНОЧНОЙ ЦЕНЫ</p>
                <?php endif; ?>
                <p class="hero-subtitle"><?php if ($isPhoneHero && !$isAutovykupPage): ?><?= pageEscape($phoneHeroOffer['intro']) ?><?php else: ?>

                    <span class="hero-desktop-copy">
                    Выкупаем авто с пробегом, повреждениями и неисправностями.
                    </span><span class="hero-mobile-copy">Выкупаем авто с пробегом, повреждениями и неисправностями.</span>
<?php endif; ?>                </p>
                <?php if ($isPortraitHero): ?></div><?php endif; ?>
                
                <?php if ($isPhoneHero): ?><div class="hero-features<?= $isAutovykupPage ? ' legacy-mobile-features' : '' ?>">
                    <div class="hero-feature"><span class="hero-feature-icon" aria-hidden="true"><svg viewBox="0 0 32 32" focusable="false"><path d="M12 3h8m-4 0v5m8 2 2-2"/><circle cx="16" cy="18" r="10"/><path d="M16 12v7l4 2"/></svg></span><span>Деньги<br>за 30 минут</span></div>
                    <div class="hero-feature"><span class="hero-feature-icon" aria-hidden="true"><svg class="hero-tow-icon" viewBox="0 0 32 32" focusable="false"><g stroke-width="1.7"><path d="M20.5 23V14L11 5.5m9.5 12L9.5 6.5"/><circle cx="9.5" cy="4.5" r="1.6"/><path d="M9.5 6.1v4c-1.8 0-1.8 2.7.1 2.7 1.3 0 1.9-1.3 1.2-2"/><g transform="translate(.85 3.15) scale(.85) rotate(-16 9 17)"><path d="M2 17.5v-2.2l2-1 2-2.5h5.5l3 2.5H16v3.2h-1M2 17.5h1m3.2 0H12M5 14.3h9m-6-2.5v2.5"/><circle cx="4.6" cy="17.8" r="1.5"/><circle cx="13.6" cy="17.8" r="1.5"/></g><path d="M2.5 26.5v-2.8l4-0.7H21v-8h4.5l4 7v4.5H28M2.5 26.5h3.8m5 0h11.6M23 17.5h1.2l2.8 4.5h-4z"/><circle cx="8.8" cy="26.5" r="2.5"/><circle cx="25.4" cy="26.5" r="2.5"/></g></svg></span><span>Бесплатный<br>эвакуатор</span></div>
                    <div class="hero-feature"><span class="hero-feature-icon" aria-hidden="true"><svg viewBox="0 0 32 32" focusable="false"><path d="M19 28H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v6M9 9h8m-8 5h5m-5 5h3m2 9 1-5 10-10 4 4-10 10zm9-13 4 4"/></svg></span><span>Оформление<br>за наш счёт</span></div>
                    <div class="hero-feature"><span class="hero-feature-icon" aria-hidden="true"><svg viewBox="0 0 32 32" focusable="false"><path d="M7 20H3V5h23v7M7 9H6v7h1m14-7h1v2"/><circle cx="14" cy="12" r="3"/><rect x="10" y="16" width="20" height="12" rx="2"/><path d="M10 20h20m-16 4h4"/></svg></span><span>Наличные/<br>перевод</span></div>
                    <div class="hero-feature"><span class="hero-feature-icon" aria-hidden="true"><svg viewBox="0 0 32 32" focusable="false"><path d="m16 3 11 4v8c0 7-5 11-11 14C10 26 5 22 5 15V7z"/><path d="m10 16 4 4 8-9"/></svg></span><span>Юридическая чистота</span></div>
                    <div class="hero-feature"><span class="hero-feature-icon" aria-hidden="true"><svg viewBox="0 0 32 32" focusable="false"><path d="M6 9a12 12 0 1 1-2 12M3 5v8h8"/><text x="16" y="20" text-anchor="middle" fill="currentColor" stroke="none" font-family="Arial, sans-serif" font-size="10" font-weight="700">24/7</text></svg></span><span>Работаем 24/7</span></div>
                </div><?php if ($isAutovykupPage): ?><div class="hero-features legacy-desktop-features">
                    <div class="hero-feature">
                        <i aria-hidden="true" class="fas fa-check-circle"></i>
                        <span class="hero-desktop-copy">Наличные/перевод</span><span class="hero-mobile-copy">Бесплатный эвакуатор</span>
                    </div>
                    <div class="hero-feature">
                        <i aria-hidden="true" class="fas fa-check-circle"></i>
                        <span class="hero-desktop-copy">Юридическая чистота</span><span class="hero-mobile-copy">Любое состояние</span>
                    </div>
                    <div class="hero-feature">
                        <i aria-hidden="true" class="fas fa-check-circle"></i>
                        <span class="hero-desktop-copy">Работаем 24/7</span><span class="hero-mobile-copy">Оформление за наш счёт</span>
                    </div>
                </div><?php endif; ?><?php else: ?><div class="hero-features">
                    <div class="hero-feature">
                        <i aria-hidden="true" class="fas fa-check-circle"></i>
                        <span class="hero-desktop-copy">Наличные/перевод</span><span class="hero-mobile-copy">Бесплатный эвакуатор</span>
                    </div>
                    <div class="hero-feature">
                        <i aria-hidden="true" class="fas fa-check-circle"></i>
                        <span class="hero-desktop-copy">Юридическая чистота</span><span class="hero-mobile-copy">Любое состояние</span>
                    </div>
                    <div class="hero-feature">
                        <i aria-hidden="true" class="fas fa-check-circle"></i>
                        <span class="hero-desktop-copy">Работаем 24/7</span><span class="hero-mobile-copy">Оформление за наш счёт</span>
                    </div>
                </div><?php endif; ?>
                
                <div class="hero-buttons">
                    <button class="btn btn-primary" onclick="openModal('callback')">
                        <i aria-hidden="true" class="fas fa-phone"></i> Заказать звонок
                    </button>
                    <button class="btn btn-secondary" type="button" aria-haspopup="dialog" aria-controls="estimateModal" onclick="openModal('estimate')">
                        <i aria-hidden="true" class="fas fa-calculator"></i> <span class="hero-desktop-copy">Оценить авто</span><span class="hero-mobile-copy">Узнать стоимость авто</span>
                    </button>
                </div>
                
                <div class="hero-stats">
                    <div class="hero-stat-item">
                        <div class="hero-stat-number">98%</div>
                        <div class="hero-stat-label">довольных клиентов</div>
                    </div>
                    <div class="hero-stat-item">
                        <div class="hero-stat-number">45 мин</div>
                        <div class="hero-stat-label">среднее время приезда</div>
                    </div>
                    <div class="hero-stat-item">
                        <div class="hero-stat-number">1500+</div>
                        <div class="hero-stat-label">выкупленных авто</div>
                    </div>
                </div>
            </div>
            
            <div class="hero-form" id="form">
                <div class="form-card">
                    <h2 class="form-title" id="estimateTitle" tabindex="-1" data-modal-initial-focus>
                        <i aria-hidden="true" class="fas fa-bolt"></i> УЗНАТЬ СТОИМОСТЬ
                    </h2>
                    
                    <form id="orderForm" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="action" value="submit_order">
                        <input type="hidden" name="csrf_token" value="<?= $_SESSION['form_token'] ?>">
                        <input type="hidden" name="submission_id" value="<?= bin2hex(random_bytes(16)) ?>">
                        <input type="hidden" name="form_time" value="<?= $form_time ?>">
                        
                        <div hidden aria-hidden="true">
                            <input type="text" name="website" tabindex="-1" autocomplete="off">
                        </div>
                        
                        <div class="form-grid">
                            <div class="form-group">
                                <input type="text" name="name" id="name" placeholder="Ваше имя" maxlength="100" pattern="(?=.*\p{L})[\p{L}\p{M} '\u2019\u02BC\-]{1,100}" title="Буквы, пробелы, дефис или апостроф — без цифр" data-person-name required aria-label="Ваше имя" autocomplete="name">
                                <i aria-hidden="true" class="fas fa-user"></i>
                            </div>
                            <div class="form-group">
                                <input type="tel" name="phone" id="phone" placeholder="+7 (___) ___-__-__" required aria-label="Номер телефона" autocomplete="tel">
                                <i aria-hidden="true" class="fas fa-phone"></i>
                            </div>
                            <div class="form-group">
                                <input type="text" name="car_brand" maxlength="120" placeholder="Марка и модель" aria-label="Марка и модель">
                                <i aria-hidden="true" class="fas fa-car"></i>
                            </div>
                            <div class="form-group">
                                <input type="text" name="car_year" placeholder="Год выпуска" aria-label="Год выпуска" inputmode="numeric" maxlength="4" pattern="[0-9]{4}" data-digits-max="4" data-year-max="<?= (int)date('Y') + 1 ?>" title="Год выпуска: от 1886 до <?= (int)date('Y') + 1 ?>">
                                <i aria-hidden="true" class="fas fa-calendar"></i>
                            </div>
                            <div class="form-group">
                                <input type="text" name="car_mileage" placeholder="Пробег, км" aria-label="Пробег в километрах" inputmode="numeric" maxlength="7" pattern="[0-9]{1,7}" data-digits-max="7">
                                <i aria-hidden="true" class="fas fa-tachometer-alt"></i>
                            </div>
                            <div class="form-group">
                                <select name="car_condition" aria-label="Состояние авто">
                                    <option value="">Состояние авто</option>
                                    <option value="perfect">Отличное</option>
                                    <option value="good">Хорошее</option>
                                    <option value="accident">Битое/ДТП</option>
                                    <option value="not_driving">Не на ходу</option>
                                    <option value="credit">Кредитное</option>
                                </select>
                            </div>
                            
                            <div class="form-group" style="grid-column: 1 / -1;">
                                <input type="text" name="desired_price" id="desired_price" placeholder="Желаемая цена, ₽" inputmode="numeric" maxlength="10" pattern="[0-9]{1,10}" data-digits-max="10" aria-label="Желаемая цена в рублях">
                                <i aria-hidden="true" class="fas fa-ruble-sign"></i>
                            </div>
                            
                            <div class="form-group photo-upload-group">
                                <div class="photo-upload-area" id="photoDropArea" role="button" tabindex="0" aria-label="Добавить фотографии автомобиля" onkeydown="if(event.key === 'Enter' || event.key === ' '){event.preventDefault();document.getElementById('carPhotos').click();}" onclick="document.getElementById('carPhotos').click()">
                                    <span style="font-size: 1.2rem; font-weight: 700;">📸 Добавить фото авто</span>
                                    <span class="photo-hint">JPG, PNG, WEBP, GIF · до 20 фото, всего до 19 МБ</span>
                                    <span class="photo-counter" id="photoCounter" style="display: none;">0/20</span>
                                    <input type="file" name="car_photos[]" id="carPhotos" accept="image/jpeg,image/png,image/webp,image/gif" multiple style="display: none;">
                                </div>
                                
                                <div id="photoGallery" class="photo-gallery"></div>
                            </div>
                        </div>
                        
                        <button type="submit" id="submitBtn" class="btn btn-primary btn-block" disabled>
                            <i aria-hidden="true" class="fas fa-calculator"></i> ОЦЕНИТЬ АВТО — БЕСПЛАТНО
                        </button>
                        
                        <p class="form-consent">
                            <i aria-hidden="true" class="fas fa-lock" style="color: var(--red);"></i>
                            Отправляя форму, вы соглашаетесь с 
                            <a href="#" onclick="openModal('policy'); return false;" style="color: var(--red-dark); text-decoration: underline;">политикой конфиденциальности</a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>



<!-- ГОРЯЧАЯ ЗАЯВКА -->
<section class="hot-lead" id="hot-lead">
    <div class="container">
        <div class="hot-lead-box">
            <div class="hot-lead-text">
                <span class="hot-lead-badge"><i aria-hidden="true" class="fas fa-fire"></i> Горячая заявка</span>
            <h2>На сегодня осталось выездов оценщика: <b id="slotsLeft">1</b></h2>
                <p>Оставьте заявку сейчас, и мы закрепим за вами свободное время выезда.</p>
            </div>
            <button class="btn btn-primary hot-lead-btn" type="button" aria-haspopup="dialog" aria-controls="estimateModal" onclick="openModal('estimate')">
                <i class="fas fa-calculator" aria-hidden="true"></i> Оценить авто
            </button>
        </div>
    </div>
</section>

<!-- СЕКЦИЯ ВЫКУПАЕМ ЛЮБЫЕ АВТО -->
<section class="section specialization" id="specialization">
    <div class="container">
        <h2 class="section-title">
            ВЫКУПАЕМ <span>ЛЮБЫЕ АВТО</span>
        </h2>
        <p class="section-subtitle">
            Специализируемся на сложных случаях. Работаем со всеми состояниями и документами.
        </p>
        
        <div class="special-grid">
            <div class="special-card">
                <i aria-hidden="true" class="fas fa-car"></i>
                <h3>Целые</h3>
                <p>Без повреждений, в идеальном состоянии</p>
            </div>
            <div class="special-card">
                <i aria-hidden="true" class="fas fa-crash"></i>
                <h3>Битые / ДТП</h3>
                <p>Любые повреждения, тотальные</p>
            </div>
            <div class="special-card">
                <i aria-hidden="true" class="fas fa-building"></i>
                <h3>Кредитные</h3>
                <p>С невыплаченным кредитом, залоговые</p>
            </div>
            <div class="special-card">
                <i aria-hidden="true" class="fas fa-tools"></i>
                <h3>Не на ходу</h3>
                <p>Сломанные, после пожара, затопления</p>
            </div>
            <div class="special-card">
                <i aria-hidden="true" class="fas fa-file-invoice"></i>
                <h3>С запретами</h3>
                <p>Ограничения ГИБДД, аресты</p>
            </div>
            <div class="special-card">
                <i aria-hidden="true" class="fas fa-truck"></i>
                <h3>Коммерческие</h3>
                <p>Грузовики, автобусы, спецтехника</p>
            </div>
            <div class="special-card">
                <i aria-hidden="true" class="fas fa-flag"></i>
                <h3>Китайские авто</h3>
                <p>Haval, Geely, Chery, Exeed</p>
            </div>
            <div class="special-card">
                <i aria-hidden="true" class="fas fa-key"></i>
                <h3>Без документов</h3>
                <p>Потерян ПТС, СТС, дубликаты</p>
            </div>
        </div>
        <div class="section-cta">
            <button class="btn btn-primary" type="button" aria-haspopup="dialog" aria-controls="estimateModal" onclick="openModal('estimate')">
                <i class="fas fa-calculator" aria-hidden="true"></i> Оценить авто
            </button>
        </div>
    </div>
</section>

<?php if ($isStationHero && $currentSlug === 'Chernyshevskaya'): ?>
<section class="section" aria-labelledby="chernyshevskaya-visit-title">
    <div class="container station-seo-content">
        <h2 id="chernyshevskaya-visit-title">Как договориться об осмотре у метро «Чернышевская»</h2>
        <p>Оценщик выезжает к месту стоянки, в том числе на Фурштатскую, Кирочную и Шпалерную улицы. Пришлите фото для предварительной оценки и укажите улицу и номер дома.</p>
        <p>Если машина не на ходу, опишите неисправность и подъезд к ней. Заранее согласуем подачу бесплатного эвакуатора.</p>
    </div>
</section>
<?php endif; ?>

<!-- СЕКЦИЯ КЕЙСЫ -->
<section class="section cases" id="cases">
    <div class="container">
        <h2 class="section-title">
            <span>РЕАЛЬНЫЕ КЕЙСЫ</span> ВЫКУПА
        </h2>
        <p class="section-subtitle">
            Мы уже выкупили более 1500 автомобилей. Вот некоторые из них:
        </p>
        
        <div class="cases-grid">
            <div class="case-card" data-case="audi-coupe-2026-10-28">
                <div class="case-image">
                    <img src="/img/optimized/case-audi-coupe-20261121.webp" srcset="/img/optimized/case-audi-coupe-2026-10-28-384w.webp 384w, /img/optimized/case-audi-coupe-20261121.webp 720w" sizes="auto, (max-width: 620px) 90vw, (max-width: 1000px) 45vw, 320px" alt="Audi купе" loading="lazy" width="960" height="1280" decoding="async" style="object-position: center 83%;">
                </div>
                <div class="case-info">
                    <div class="case-title">Audi купе, 2010</div>
                    <div class="case-desc">Срочный выкуп</div>
                    <div class="case-summary">
                        <span class="case-price">1 050 000 ₽</span>
                        <span class="case-time"><i aria-hidden="true" class="fas fa-clock"></i> 1 час</span>
                    </div>
                    <button class="btn btn-primary case-cta" type="button" aria-haspopup="dialog" aria-controls="estimateModal" onclick="openModal('estimate')">
                        <i class="fas fa-calculator" aria-hidden="true"></i><span>Оценить авто</span><i class="fas fa-chevron-right" aria-hidden="true"></i>
                    </button>
                </div>
            </div>
           
    <div class="case-card">
        <div class="case-image">
            <img src="/img/optimized/a-q2.webp" srcset="/img/optimized/a-q2-384w.webp 384w, /img/optimized/a-q2.webp 720w" sizes="auto, (max-width: 620px) 90vw, (max-width: 1000px) 45vw, 320px" alt="Hyundai Solaris" loading="lazy" width="1024" height="768" decoding="async">
        </div>
        <div class="case-info">
            <div class="case-title">Hyundai Solaris, 2014</div>
            <div class="case-desc">Срочный выкуп</div>
            <div class="case-summary">
                <span class="case-price">800 000 ₽</span>
                <span class="case-time"><i aria-hidden="true" class="fas fa-clock"></i> 30 мин</span>
            </div>
            <button class="btn btn-primary case-cta" type="button" aria-haspopup="dialog" aria-controls="estimateModal" onclick="openModal('estimate')">
                <i class="fas fa-calculator" aria-hidden="true"></i><span>Оценить авто</span><i class="fas fa-chevron-right" aria-hidden="true"></i>
            </button>
        </div>
    </div>
    <div class="case-card">
        <div class="case-image">
            <img src="/img/optimized/a-q3.webp" srcset="/img/optimized/a-q3-384w.webp 384w, /img/optimized/a-q3.webp 720w" sizes="auto, (max-width: 620px) 90vw, (max-width: 1000px) 45vw, 320px" alt="Mitsubishi Pajero Sport" loading="lazy" width="1024" height="768" decoding="async">
        </div>
        <div class="case-info">
            <div class="case-title">Mitsubishi Pajero Sport, 2007</div>
            <div class="case-desc">Срочный выкуп</div>
            <div class="case-summary">
                <span class="case-price">800 000 ₽</span>
                <span class="case-time"><i aria-hidden="true" class="fas fa-clock"></i> 45 мин</span>
            </div>
            <button class="btn btn-primary case-cta" type="button" aria-haspopup="dialog" aria-controls="estimateModal" onclick="openModal('estimate')">
                <i class="fas fa-calculator" aria-hidden="true"></i><span>Оценить авто</span><i class="fas fa-chevron-right" aria-hidden="true"></i>
            </button>
        </div>
    </div>
    <div class="case-card">
        <div class="case-image">
            <img src="/img/optimized/a-q4.webp" srcset="/img/optimized/a-q4-384w.webp 384w, /img/optimized/a-q4.webp 720w" sizes="auto, (max-width: 620px) 90vw, (max-width: 1000px) 45vw, 320px" alt="Nissan X-Trail" loading="lazy" width="1024" height="772" decoding="async">
        </div>
        <div class="case-info">
            <div class="case-title">Nissan X-Trail, 2010</div>
            <div class="case-desc">Срочный выкуп</div>
            <div class="case-summary">
                <span class="case-price">850 000 ₽</span>
                <span class="case-time"><i aria-hidden="true" class="fas fa-clock"></i> 40 мин</span>
            </div>
            <button class="btn btn-primary case-cta" type="button" aria-haspopup="dialog" aria-controls="estimateModal" onclick="openModal('estimate')">
                <i class="fas fa-calculator" aria-hidden="true"></i><span>Оценить авто</span><i class="fas fa-chevron-right" aria-hidden="true"></i>
            </button>
        </div>
    </div>
            <div class="case-card">
                <div class="case-image">
                    <img src="/img/optimized/a-2.webp" srcset="/img/optimized/a-2-384w.webp 384w, /img/optimized/a-2.webp 720w" sizes="auto, (max-width: 620px) 90vw, (max-width: 1000px) 45vw, 320px" alt="Ауди А4 Б5" loading="lazy" width="1024" height="768" decoding="async">
                </div>
                <div class="case-info">
                    <div class="case-title">Ауди А4 Б5, 1996</div>
                    <div class="case-desc">Срочный выкуп</div>
                    <div class="case-summary">
                        <span class="case-price">200 000 ₽</span>
                        <span class="case-time"><i aria-hidden="true" class="fas fa-clock"></i> 40 мин</span>
                    </div>
                    <button class="btn btn-primary case-cta" type="button" aria-haspopup="dialog" aria-controls="estimateModal" onclick="openModal('estimate')">
                        <i class="fas fa-calculator" aria-hidden="true"></i><span>Оценить авто</span><i class="fas fa-chevron-right" aria-hidden="true"></i>
                    </button>
                </div>
            </div>
            <div class="case-card">
                <div class="case-image">
                    <img src="/img/optimized/a-3.webp" srcset="/img/optimized/a-3-384w.webp 384w, /img/optimized/a-3.webp 720w" sizes="auto, (max-width: 620px) 90vw, (max-width: 1000px) 45vw, 320px" alt="Opel Astra J" loading="lazy" width="1024" height="768" decoding="async">
                </div>
                <div class="case-info">
                    <div class="case-title">Opel Astra J, 2013</div>
                    <div class="case-desc">Срочный выкуп</div>
                    <div class="case-summary">
                        <span class="case-price">550 000 ₽</span>
                        <span class="case-time"><i aria-hidden="true" class="fas fa-clock"></i> 1 час</span>
                    </div>
                    <button class="btn btn-primary case-cta" type="button" aria-haspopup="dialog" aria-controls="estimateModal" onclick="openModal('estimate')">
                        <i class="fas fa-calculator" aria-hidden="true"></i><span>Оценить авто</span><i class="fas fa-chevron-right" aria-hidden="true"></i>
                    </button>
                </div>
            </div>
            <div class="case-card">
                <div class="case-image">
                    <img src="/img/optimized/a-7.webp" srcset="/img/optimized/a-7-384w.webp 384w, /img/optimized/a-7.webp 720w" sizes="auto, (max-width: 620px) 90vw, (max-width: 1000px) 45vw, 320px" alt="Ford Mondeo 3" loading="lazy" width="1024" height="768" decoding="async">
                </div>
                <div class="case-info">
                    <div class="case-title">Ford Mondeo 3, 2005</div>
                    <div class="case-desc">Срочный выкуп</div>
                    <div class="case-summary">
                        <span class="case-price">280 000 ₽</span>
                        <span class="case-time"><i aria-hidden="true" class="fas fa-clock"></i> 45 мин</span>
                    </div>
                    <button class="btn btn-primary case-cta" type="button" aria-haspopup="dialog" aria-controls="estimateModal" onclick="openModal('estimate')">
                        <i class="fas fa-calculator" aria-hidden="true"></i><span>Оценить авто</span><i class="fas fa-chevron-right" aria-hidden="true"></i>
                    </button>
                </div>
            </div>
            <div class="case-card">
                <div class="case-image">
                    <img src="/img/optimized/a-8.webp" srcset="/img/optimized/a-8-384w.webp 384w, /img/optimized/a-8.webp 720w" sizes="auto, (max-width: 620px) 90vw, (max-width: 1000px) 45vw, 320px" alt="BMW E60" loading="lazy" width="1024" height="768" decoding="async">
                </div>
                <div class="case-info">
                    <div class="case-title">BMW E60, 2008</div>
                    <div class="case-desc">Срочный выкуп</div>
                    <div class="case-summary">
                        <span class="case-price">800 000 ₽</span>
                        <span class="case-time"><i aria-hidden="true" class="fas fa-clock"></i> 1 час</span>
                    </div>
                    <button class="btn btn-primary case-cta" type="button" aria-haspopup="dialog" aria-controls="estimateModal" onclick="openModal('estimate')">
                        <i class="fas fa-calculator" aria-hidden="true"></i><span>Оценить авто</span><i class="fas fa-chevron-right" aria-hidden="true"></i>
                    </button>
                </div>
            </div>
            <div class="case-card">
                <div class="case-image">
                    <img src="/img/optimized/a-9.webp" srcset="/img/optimized/a-9-384w.webp 384w, /img/optimized/a-9.webp 720w" sizes="auto, (max-width: 620px) 90vw, (max-width: 1000px) 45vw, 320px" alt="Opel Insignia" loading="lazy" width="1024" height="768" decoding="async">
                </div>
                <div class="case-info">
                    <div class="case-title">Opel Insignia, 2009</div>
                    <div class="case-desc">Срочный выкуп</div>
                    <div class="case-summary">
                        <span class="case-price">600 000 ₽</span>
                        <span class="case-time"><i aria-hidden="true" class="fas fa-clock"></i> 50 мин</span>
                    </div>
                    <button class="btn btn-primary case-cta" type="button" aria-haspopup="dialog" aria-controls="estimateModal" onclick="openModal('estimate')">
                        <i class="fas fa-calculator" aria-hidden="true"></i><span>Оценить авто</span><i class="fas fa-chevron-right" aria-hidden="true"></i>
                    </button>
                </div>
            </div>
            <div class="case-card">
                <div class="case-image">
                    <img src="/img/optimized/a-10.webp" srcset="/img/optimized/a-10-384w.webp 384w, /img/optimized/a-10.webp 720w" sizes="auto, (max-width: 620px) 90vw, (max-width: 1000px) 45vw, 320px" alt="Mitsubishi Lancer 9" loading="lazy" width="768" height="1024" decoding="async">
                </div>
                <div class="case-info">
                    <div class="case-title">Mitsubishi Lancer 9, 2007</div>
                    <div class="case-desc">Срочный выкуп</div>
                    <div class="case-summary">
                        <span class="case-price">280 000 ₽</span>
                        <span class="case-time"><i aria-hidden="true" class="fas fa-clock"></i> 40 мин</span>
                    </div>
                    <button class="btn btn-primary case-cta" type="button" aria-haspopup="dialog" aria-controls="estimateModal" onclick="openModal('estimate')">
                        <i class="fas fa-calculator" aria-hidden="true"></i><span>Оценить авто</span><i class="fas fa-chevron-right" aria-hidden="true"></i>
                    </button>
                </div>
            </div>
            <div class="case-card">
                <div class="case-image">
                    <img src="/img/optimized/a-12.webp" srcset="/img/optimized/a-12-384w.webp 384w, /img/optimized/a-12.webp 720w" sizes="auto, (max-width: 620px) 90vw, (max-width: 1000px) 45vw, 320px" alt="Chevrolet Cruze" loading="lazy" width="1024" height="768" decoding="async">
                </div>
                <div class="case-info">
                    <div class="case-title">Chevrolet Cruze, 2012</div>
                    <div class="case-desc">Срочный выкуп</div>
                    <div class="case-summary">
                        <span class="case-price">510 000 ₽</span>
                        <span class="case-time"><i aria-hidden="true" class="fas fa-clock"></i> 1 час</span>
                    </div>
                    <button class="btn btn-primary case-cta" type="button" aria-haspopup="dialog" aria-controls="estimateModal" onclick="openModal('estimate')">
                        <i class="fas fa-calculator" aria-hidden="true"></i><span>Оценить авто</span><i class="fas fa-chevron-right" aria-hidden="true"></i>
                    </button>
                </div>
            </div>
            <div class="case-card">
                <div class="case-image">
                    <img src="/img/optimized/a-13.webp" srcset="/img/optimized/a-13-384w.webp 384w, /img/optimized/a-13.webp 720w" sizes="auto, (max-width: 620px) 90vw, (max-width: 1000px) 45vw, 320px" alt="Volkswagen Tiguan" loading="lazy" width="768" height="1024" decoding="async">
                </div>
                <div class="case-info">
                    <div class="case-title">Volkswagen Tiguan, 2019</div>
                    <div class="case-desc">Срочный выкуп</div>
                    <div class="case-summary">
                        <span class="case-price">1 000 000 ₽</span>
                        <span class="case-time"><i aria-hidden="true" class="fas fa-clock"></i> 45 мин</span>
                    </div>
                    <button class="btn btn-primary case-cta" type="button" aria-haspopup="dialog" aria-controls="estimateModal" onclick="openModal('estimate')">
                        <i class="fas fa-calculator" aria-hidden="true"></i><span>Оценить авто</span><i class="fas fa-chevron-right" aria-hidden="true"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- СЕКЦИЯ ОТЗЫВЫ -->
<section class="section reviews" id="reviews">
    <div class="container">
        <h2 class="section-title"><span>ОТЗЫВЫ</span> КЛИЕНТОВ</h2>
        <p class="section-subtitle">Более 1000 положительных отзывов на Яндекс.Картах и 2ГИС</p>
        <div class="reviews-grid">
            <article class="review-card" aria-labelledby="review-name-1">
                <div class="review-author">
                    <span class="review-avatar" aria-hidden="true">
                        <img src="https://avtokai.ru/o/32.jpg?v=da2b57d30c80" alt="" loading="lazy" width="128" height="128" decoding="async">
                    </span>
                    <div class="review-author-info">
                        <h3 id="review-name-1">Александр Петров</h3>
                        <p>Audi Q5, 2018</p>
                    </div>
                </div>
                <div class="review-rating">
                    <span class="review-stars" role="img" aria-label="5 из 5">★★★★★</span>
                    <span class="review-status">Сделка состоялась</span>
                </div>
                <p class="review-service">Выкуп авто после ДТП</p>
                <p class="review-text">Продавал битую Audi Q5 после серьезного ДТП. Думал, возьмут только в утиль. Оценили быстро, приехали через 40 минут, сразу деньги. Огромное спасибо!</p>
            </article>
            <article class="review-card" aria-labelledby="review-name-2">
                <div class="review-author">
                    <span class="review-avatar" aria-hidden="true">
                        <img src="https://avtokai.ru/o/44.jpg?v=3f212369bf36" alt="" loading="lazy" width="128" height="128" decoding="async">
                    </span>
                    <div class="review-author-info">
                        <h3 id="review-name-2">Екатерина Смирнова</h3>
                        <p>Hyundai Solaris, 2020</p>
                    </div>
                </div>
                <div class="review-rating">
                    <span class="review-stars" role="img" aria-label="5 из 5">★★★★★</span>
                    <span class="review-status">Сделка состоялась</span>
                </div>
                <p class="review-service">Выкуп кредитного авто</p>
                <p class="review-text">Продавала Hyundai Solaris в кредите. Боялась, что будут проблемы. Ребята сами связались с банком, выплатили кредит, остаток отдали мне. Очень порядочно!</p>
            </article>
            <article class="review-card" aria-labelledby="review-name-3">
                <div class="review-author">
                    <span class="review-avatar" aria-hidden="true">
                        <img src="https://avtokai.ru/o/75.jpg?v=2c0ed139a9e4" alt="" loading="lazy" width="128" height="128" decoding="async">
                    </span>
                    <div class="review-author-info">
                        <h3 id="review-name-3">Дмитрий Волков</h3>
                        <p>Chevrolet Niva, 2019</p>
                    </div>
                </div>
                <div class="review-rating">
                    <span class="review-stars" role="img" aria-label="5 из 5">★★★★★</span>
                    <span class="review-status">Сделка состоялась</span>
                </div>
                <p class="review-service">Выкуп авто не на ходу</p>
                <p class="review-text">Chevrolet Niva 2019, двигатель накрылся. Эвакуатор бесплатно пригнали, оценка честная, цена выше чем у других контор. Деньги перевели на карту сразу после подписания договора. Рекомендую!</p>
            </article>
            <article class="review-card" id="screenshots" aria-labelledby="review-name-4">
                <div class="review-author">
                    <span class="review-avatar" aria-hidden="true">
                        <img src="/img/optimized/review-avatar-q1.webp" alt="" loading="lazy" width="120" height="120" decoding="async">
                    </span>
                    <div class="review-author-info">
                        <h3 id="review-name-4">Екатерина</h3>
                        <p>Kia Rio, 2014</p>
                    </div>
                </div>
                <div class="review-rating">
                    <span class="review-stars" role="img" aria-label="5 из 5">★★★★★</span>
                    <span class="review-status">Сделка состоялась</span>
                </div>
                <p class="review-service">Срочный выкуп авто / Выкуп автомобилей</p>
                <p class="review-text">Срочно потребовались деньги, нужно было продать киа рио. Состояние было среднее, подготовку к продаже не делали - отдали как есть. Продали в тот же день. Спасибо за оперативность.</p>
            </article>
            <article class="review-card" aria-labelledby="review-name-5">
                <div class="review-author">
                    <span class="review-avatar" aria-hidden="true">
                        <img src="/img/optimized/review-avatar-q2.webp" alt="" loading="lazy" width="120" height="120" decoding="async">
                    </span>
                    <div class="review-author-info">
                        <h3 id="review-name-5">Мария Белая</h3>
                        <p>Opel Astra J, 2012</p>
                    </div>
                </div>
                <div class="review-rating">
                    <span class="review-stars" role="img" aria-label="5 из 5">★★★★★</span>
                    <span class="review-status">Сделка состоялась</span>
                </div>
                <p class="review-service">Выкуп авто быстро</p>
                <p class="review-text">Большое спасибо за оперативную сделку) продала машину в день обращения. По цене договорились. Приятно общаться с адекватным человеком) очень рекомендую для продажи авто без головной боли.</p>
            </article>
            <article class="review-card" aria-labelledby="review-name-6">
                <div class="review-author">
                    <span class="review-avatar" aria-hidden="true">
                        <img src="/img/optimized/review-avatar-q3.webp" alt="" loading="lazy" width="120" height="120" decoding="async">
                    </span>
                    <div class="review-author-info">
                        <h3 id="review-name-6">Алексей</h3>
                        <p>Ford Mondeo 3, 2006</p>
                    </div>
                </div>
                <div class="review-rating">
                    <span class="review-stars" role="img" aria-label="5 из 5">★★★★★</span>
                    <span class="review-status">Сделка состоялась</span>
                </div>
                <p class="review-service">Срочный выкуп авто / Выкуп авто в любом состоянии</p>
                <p class="review-text">Всех обзвонили всем показали, но именно им продали дороже, очень довольны, потеряли совсем не много от желаемой суммы но сэкономили кучу времени и нервотрепки, советую</p>
            </article>
        </div>
        <div class="section-cta">
            <button class="btn btn-primary" type="button" aria-haspopup="dialog" aria-controls="estimateModal" onclick="openModal('estimate')">
                <i class="fas fa-calculator" aria-hidden="true"></i> Оценить авто
            </button>
        </div>
    </div>
</section>

<!-- ВИДЕООТЗЫВЫ -->
<section class="section video-reviews" id="video-reviews">
    <div class="container">
        <h2 class="section-title"><span>ВИДЕООТЗЫВЫ</span> НАШИХ КЛИЕНТОВ</h2>
        <p class="section-subtitle">Люди рассказывают, как продали авто</p>
        <div class="vslider">
            <div class="vslider-track" id="vsliderTrack" tabindex="0" role="region" aria-label="Видеоотзывы клиентов. Используйте стрелки для перелистывания.">
                <div class="vslide">
                    <video id="review-video-1" loading="lazy" width="540" height="960" aria-label="Видеоотзыв клиента 1" tabindex="-1" preload="none" playsinline poster="/video/review1.jpg" src="/video/review1.mp4"></video>
                    <a class="video-start" href="/video/review1.mp4" aria-label="Смотреть видеоотзыв клиента 1" aria-controls="review-video-1"></a>
                    <span class="video-feedback" role="status" hidden></span>
                </div>
                <div class="vslide">
                    <video id="review-video-2" loading="lazy" width="540" height="960" aria-label="Видеоотзыв клиента 2" tabindex="-1" preload="none" playsinline poster="/video/review2.jpg" src="/video/review2.mp4"></video>
                    <a class="video-start" href="/video/review2.mp4" aria-label="Смотреть видеоотзыв клиента 2" aria-controls="review-video-2"></a>
                    <span class="video-feedback" role="status" hidden></span>
                </div>
                <div class="vslide">
                    <video id="review-video-3" loading="lazy" width="540" height="960" aria-label="Видеоотзыв клиента 3" tabindex="-1" preload="none" playsinline poster="/video/review3.jpg" src="/video/review3.mp4"></video>
                    <a class="video-start" href="/video/review3.mp4" aria-label="Смотреть видеоотзыв клиента 3" aria-controls="review-video-3"></a>
                    <span class="video-feedback" role="status" hidden></span>
                </div>
                <div class="vslide">
                    <video id="review-video-4" loading="lazy" width="540" height="960" aria-label="Видеоотзыв клиента 4" tabindex="-1" preload="none" playsinline poster="/video/review4.jpg" src="/video/review4.mp4"></video>
                    <a class="video-start" href="/video/review4.mp4" aria-label="Смотреть видеоотзыв клиента 4" aria-controls="review-video-4"></a>
                    <span class="video-feedback" role="status" hidden></span>
                </div>
            </div>
            <div class="vslider-controls" hidden>
                <button class="vslider-arrow left" type="button" aria-label="Предыдущий видеоотзыв" aria-controls="vsliderTrack" onclick="slideVideos(-1)" disabled>‹</button>
                <button class="vslider-arrow right" type="button" aria-label="Следующий видеоотзыв" aria-controls="vsliderTrack" onclick="slideVideos(1)">›</button>
            </div>
        </div>
        <div class="section-cta">
            <button class="btn btn-primary" type="button" aria-haspopup="dialog" aria-controls="estimateModal" onclick="openModal('estimate')">
                <i class="fas fa-calculator" aria-hidden="true"></i> Оценить авто
            </button>
        </div>
    </div>
</section>

<!-- ЭВАКУАТОР -->
<section class="section evac" id="evac">
    <div class="container">
        <h2 class="section-title">НАШ <span>ЭВАКУАТОР</span></h2>
        <p class="section-subtitle">Приезжаем сами и бесплатно забираем авто, даже если оно не на ходу</p>
        <div class="evac-grid">
            <picture>
                <source type="image/webp" srcset="/img/optimized/evac1-480w.webp 480w, /img/optimized/evac1-800w.webp 800w, /img/optimized/evac1-1400w.webp 1400w" sizes="auto, (max-width: 480px) calc(100vw - 30px), (max-width: 768px) calc(100vw - 40px), (max-width: 1300px) calc(100vw - 50px), 1250px">
                <img class="evac-main" src="/img/evac1.jpg" alt="Эвакуатор Автокай с автомобилем" loading="lazy" width="1400" height="1050" decoding="async">
            </picture>
            <picture>
                <source type="image/webp" srcset="/img/optimized/evac2-400w.webp 400w, /img/optimized/evac2-900w.webp 900w" sizes="auto, (max-width: 480px) calc(50vw - 23px), (max-width: 768px) calc(50vw - 28px), (max-width: 1300px) calc(50vw - 33px), 617px">
                <img src="/img/evac2.jpg" alt="Эвакуатор Автокай" loading="lazy" width="900" height="675" decoding="async">
            </picture>
            <picture>
                <source type="image/webp" srcset="/img/optimized/evac3-400w.webp 400w, /img/optimized/evac3-900w.webp 900w" sizes="auto, (max-width: 480px) calc(50vw - 23px), (max-width: 768px) calc(50vw - 28px), (max-width: 1300px) calc(50vw - 33px), 617px">
                <img src="/img/evac3.jpg" alt="Эвакуатор Автокай" loading="lazy" width="900" height="675" decoding="async">
            </picture>
        </div>
        <div class="section-cta">
            <button class="btn btn-primary" type="button" aria-haspopup="dialog" aria-controls="estimateModal" onclick="openModal('estimate')">
                <i class="fas fa-calculator" aria-hidden="true"></i> Оценить авто
            </button>
        </div>
    </div>
</section>

<!-- КОМАНДА -->
<section class="section team" id="team">
    <div class="container">
        <h2 class="section-title">НАША <span>КОМАНДА</span></h2>
        <div class="team-grid">
            <div class="team-card"><img src="/img/team1.webp" alt="Евгений" loading="lazy" width="400" height="400" decoding="async"><h3>Евгений, 33 года</h3><p>Опыт в автовыкупах более 5 лет</p></div>
            <div class="team-card"><img src="/img/team2.webp" alt="Сергей" loading="lazy" width="400" height="400" decoding="async"><h3>Сергей, 35 лет</h3><p>Опыт в автобизнесе более 7 лет</p></div>
            <div class="team-card"><img src="/img/team3.webp" alt="Сергей" loading="lazy" width="400" height="400" decoding="async"><h3>Сергей, 50 лет</h3><p>Опыт в продажах более 20 лет</p></div>
            <div class="team-card"><img src="/img/team4.webp" alt="Кай" loading="lazy" width="400" height="400" decoding="async"><h3>Кай, 28 лет</h3><p>Опыт в продажах 5 лет</p></div>
        </div>
        <div class="section-cta">
            <button class="btn btn-primary" type="button" aria-haspopup="dialog" aria-controls="estimateModal" onclick="openModal('estimate')">
                <i class="fas fa-calculator" aria-hidden="true"></i> Оценить авто
            </button>
        </div>
    </div>
</section>

<!-- СЕКЦИЯ ЭТАПЫ -->
<section class="section steps" id="steps">
    <div class="container">
        <h2 class="section-title">
            КАК МЫ <span>РАБОТАЕМ</span>
        </h2>
        <p class="section-subtitle">
            Всего 4 шага и деньги у вас
        </p>
        
        <div class="steps-grid">
            <div class="step-item">
                <div class="step-number"><svg viewBox="0 0 48 48" width="40" height="40" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M41 23c0 8.3-7.6 15-17 15h-5l-10 6 3-10c-3.2-2.7-5-6.7-5-11 0-8.3 7.6-15 17-15s17 6.7 17 15Z"/><circle cx="17" cy="23" r="1.7" fill="currentColor" stroke="none"/><circle cx="24" cy="23" r="1.7" fill="currentColor" stroke="none"/><circle cx="31" cy="23" r="1.7" fill="currentColor" stroke="none"/></svg></div>
                <h3>Оставьте заявку</h3>
                <?php if ($isHomeHero): ?>
                <p>Позвоните или заполните форму на сайте. Если сроки важны, узнайте, как проходит <a href="/srochnyj-vykup-avto/">срочный выкуп</a>.</p>
                <?php else: ?>
                <p>Позвоните или заполните форму на сайте</p>
                <?php endif; ?>
            </div>
            <div class="step-item">
                <div class="step-number"><svg viewBox="0 0 48 48" width="40" height="40" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M21 42H9a3 3 0 0 1-3-3V8a3 3 0 0 1 3-3h24a3 3 0 0 1 3 3v11M12 11h18v7H12zM13 25h1m7 0h1m-9 6h1m7 0h1m-9 6h1"/><circle cx="34" cy="34" r="10"/><path d="m29 34 3 3 6-7"/></svg></div>
                <h3>Бесплатная оценка</h3>
                <?php if ($isHomeHero): ?>
                <p>Пришлем цену за 5 минут по фото или на осмотре. Узнайте, <a href="/vykup-avto/">от чего зависит оценка авто</a>.</p>
                <?php else: ?>
                <p>Пришлем цену за 5 минут по фото или на осмотре</p>
                <?php endif; ?>
            </div>
            <div class="step-item">
                <div class="step-number"><svg viewBox="0 0 48 48" width="40" height="40" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m6 21 5-12h19l5 12M6 21h23M6 21v13h12M10 34v5M10 27h5"/><circle cx="30" cy="29" r="9"/><path d="m37 36 7 7" stroke-width="4"/></svg></div>
                <h3>Осмотр авто</h3>
                <?php if ($isHomeHero): ?>
                <p><a href="/avtovykup-v-spb/">Выезд оценщика по СПб и Ленобласти</a></p>
                <?php else: ?>
                <p>Выезд эксперта в любую точку СПб и ЛО</p>
                <?php endif; ?>
            </div>
            <div class="step-item">
                <div class="step-number"><svg viewBox="0 0 48 48" width="40" height="40" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="4" y="15" width="32" height="25" rx="2"/><path d="M11 10h30v24M16 5h30v24M17 34V21h6a4 4 0 0 1 0 8h-6m-3 2h11"/></svg></div>
                <h3>Получите деньги</h3>
                <?php if ($isHomeHero): ?>
                <p>Наличные или перевод, договор, снятие с учета. <a href="/prodat-avto/">Как оформить продажу автомобиля</a>.</p>
                <?php else: ?>
                <p>Наличные или перевод, договор, снятие с учета</p>
                <?php endif; ?>
            </div>
        </div>
        <div class="section-cta">
            <button class="btn btn-primary" type="button" aria-haspopup="dialog" aria-controls="estimateModal" onclick="openModal('estimate')">
                <i class="fas fa-calculator" aria-hidden="true"></i> Оценить авто
            </button>
        </div>
    </div>
</section>

<?php if ($showServiceDetails): ?>
<section class="section service-section specialization" id="service-details" aria-labelledby="service-details-title">
    <div class="container">
        <h2 class="section-title" id="service-details-title"><?= pageEscape($pageContext['context_h2']) ?></h2>
        <p class="section-subtitle"><?= pageEscape($pageContext['intro']) ?></p>
        <div class="special-grid special-grid--context">
            <?php foreach ($pageContext['cards'] as $card): ?>
            <div class="service-card">
                <i class="fas <?= pageEscape($card['icon']) ?>" aria-hidden="true"></i>
                <h3><?= pageEscape($card['title']) ?></h3>
                <p><?= pageEscape($card['text']) ?></p>
            </div>
            <?php endforeach; ?>
        </div>
        <nav class="context-links" aria-label="Связанные услуги">
            <?php foreach ($pageRelatedServices as $slug): ?>
            <a href="/<?= pageEscape($slug) ?>/"><?= pageEscape($relatedServiceTitles[$slug]) ?></a>
            <?php endforeach; ?>
        </nav>
    </div>
</section>
<?php endif; ?>

<!-- СЕКЦИЯ FAQ -->
<section class="section faq" id="faq">
    <div class="container">
        <?php if ($pageFaqs !== null): ?>
        <h2 class="section-title"><?= pageEscape($pageFaqTitle) ?></h2>
        <p class="section-subtitle">Коротко об оценке, осмотре и условиях выкупа.</p>
        <div class="faq-grid">
            <?php foreach ($pageFaqs as $index => $faq): ?>
            <div class="faq-item">
                <div class="faq-question" role="button" tabindex="0" aria-expanded="false" aria-controls="topic-faq-answer-<?= $index ?>">
                    <h3><?= pageEscape($faq['question']) ?></h3>
                    <i class="fas fa-chevron-down" aria-hidden="true"></i>
                </div>
                <div class="faq-answer" id="topic-faq-answer-<?= $index ?>"><p><?= pageEscape($faq['answer']) ?></p></div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <h2 class="section-title">
            ЧАСТО <span>СПРАШИВАЮТ</span>
        </h2>
        <p class="section-subtitle">
            Напишите нам в любом мессенджере — ответим за 1 минуту
        </p>
        
        <div class="faq-grid">
            <div class="faq-item">
                <div class="faq-question" role="button" tabindex="0" aria-expanded="false" aria-controls="home-faq-answer-1">
                    <h3>Можно продать автомобиль без ПТС?</h3>
                    <i aria-hidden="true" class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer" id="home-faq-answer-1">
                    <p>Да, мы выкупаем авто без ПТС. Если документ утерян — поможем восстановить. 
                    Если авто в залоге — работаем с банками. В любом случае найдем решение.</p>
                </div>
            </div>
            <div class="faq-item">
                <div class="faq-question" role="button" tabindex="0" aria-expanded="false" aria-controls="home-faq-answer-2">
                    <h3>Как происходит оценка автомобиля?</h3>
                    <i aria-hidden="true" class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer" id="home-faq-answer-2">
                    <p>Два варианта: 1) По фото в WhatsApp/Telegram или любой другой мессенджер — предварительная цена за 5 минут. 
                    2) Бесплатный выезд оценщика — точная цена на месте. Осмотр занимает 15-20 минут.</p>
                </div>
            </div>
            <div class="faq-item">
                <div class="faq-question" role="button" tabindex="0" aria-expanded="false" aria-controls="home-faq-answer-3">
                    <h3>Выкупаете кредитные авто?</h3>
                    <i aria-hidden="true" class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer" id="home-faq-answer-3">
                    <p>Да, это наша специализация. Мы сами связываемся с банком, запрашиваем сумму остатка, 
                    переводим деньги банку, остаток — вам. Никаких кредитов на вас не переоформляем.</p>
                </div>
            </div>
            <div class="faq-item">
                <div class="faq-question" role="button" tabindex="0" aria-expanded="false" aria-controls="home-faq-answer-4">
                    <h3>Какие документы нужны для сделки?</h3>
                    <i aria-hidden="true" class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer" id="home-faq-answer-4">
                    <p>Обычно для оформления нужны паспорт продавца, ПТС и СТС. Если одного из документов нет, сообщите об этом заранее — уточним порядок оформления. Если собственник не один — 
                    нужны паспорта всех собственников или доверенность. Если авто в браке — согласие супруга.</p>
                </div>
            </div>
            <div class="faq-item">
                <div class="faq-question" role="button" tabindex="0" aria-expanded="false" aria-controls="home-faq-answer-5">
                    <h3>Есть ли скрытые комиссии?</h3>
                    <i aria-hidden="true" class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer" id="home-faq-answer-5">
                    <p>Нет. Называем финальную цену и платим ровно столько. Никаких процентов за снятие с учета, 
                    эвакуатор, оформление — всё бесплатно. Вы получаете ту сумму, о которой договорились.</p>
                </div>
            </div>
        </div>
        <?php endif; ?>
        <div class="section-cta">
            <button class="btn btn-primary" type="button" aria-haspopup="dialog" aria-controls="estimateModal" onclick="openModal('estimate')">
                <i class="fas fa-calculator" aria-hidden="true"></i> Оценить авто
            </button>
        </div>
    </div>
</section>

<!-- ========== СЕКЦИЯ 6 ПРИЧИН РАБОТАТЬ С НАМИ ========== -->
<section class="section benefits" id="benefits">
    <div class="container">
        <h2 class="section-title">
            <span>6 ПРИЧИН</span> РАБОТАТЬ С НАМИ
        </h2>
        <p class="section-subtitle">
            Мы ценим ваше время и предлагаем лучшие условия на рынке автовыкупа
        </p>
        
        <div class="benefits-grid">
            <div class="benefit-card">
                <div class="benefit-icon">
                    <i aria-hidden="true" class="fas fa-money-bill-wave"></i>
                </div>
                <h3>Деньги сразу</h3>
                <p>Наличные или перевод на карту в день сделки. Без задержек и скрытых комиссий.</p>
            </div>
            <div class="benefit-card">
                <div class="benefit-icon">
                    <svg class="benefit-tow-icon" viewBox="0 0 64 48" width="60" height="48" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                        <path d="M3 30h40V17h10l9 11v9h-3M3 30v7h3m14 0h26M48 21h3l6 7h-9z"/>
                        <circle cx="13" cy="37" r="5"/><circle cx="53" cy="37" r="5"/>
                        <path d="M5 23v-6h4l5-8h15l7 8h3v7h-2M5 23h2m10 1h10M12 17h21m-11-7v7"/>
                        <circle cx="12" cy="24" r="3.5"/><circle cx="32" cy="24" r="3.5"/>
                    </svg>
                </div>
                <h3>Эвакуатор бесплатно</h3>
                <p>Если авто не на ходу — привезем за наш счет. Экономия от 5000₽.</p>
            </div>
            <div class="benefit-card">
                <div class="benefit-icon">
                    <i aria-hidden="true" class="fas fa-camera"></i>
                </div>
                <h3>Онлайн-оценка</h3>
                <p>Узнайте цену за 5 минут по фото. Точность 97%.</p>
            </div>
            <div class="benefit-card">
                <div class="benefit-icon">
                    <i aria-hidden="true" class="fas fa-file-signature"></i>
                </div>
                <h3>Юридическая чистота</h3>
                <p>Оформляем по регламенту ГИБДД. Проверка на штрафы и запреты.</p>
            </div>
            <div class="benefit-card">
                <div class="benefit-icon">
                    <i aria-hidden="true" class="fas fa-clock"></i>
                </div>
                <h3>Работаем 24/7</h3>
                <p>В любое время, даже ночью и в праздники. Без выходных.</p>
            </div>
            <div class="benefit-card">
                <div class="benefit-icon">
                    <i aria-hidden="true" class="fas fa-shield-alt"></i>
                </div>
                <h3>Снимем с учета</h3>
                <p>Полное сопровождение в ГИБДД. Сохраняем номера. Работаем 24/7.</p>
            </div>
        </div>
        <div class="section-cta">
            <button class="btn btn-primary" type="button" aria-haspopup="dialog" aria-controls="estimateModal" onclick="openModal('estimate')">
                <i class="fas fa-calculator" aria-hidden="true"></i> Оценить авто
            </button>
        </div>
    </div>
</section>

<!-- СЕКЦИЯ КОНТАКТЫ -->
<section class="section contacts" id="contacts">
    <div class="container">
        <div class="contacts-grid">
            <div class="contacts-info">
                <h2><span>СВЯЖИТЕСЬ</span> С НАМИ</h2>
                <p style="font-size: 1.1rem; color: var(--gray); margin-bottom: 30px;">
                    Работаем 24/7 без выходных. Приедем в любое удобное время.
                </p>
                
                <div class="contacts-list">
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i aria-hidden="true" class="fas fa-phone"></i>
                        </div>
                        <div class="contact-text">
                            <strong><a class="contact-link" href="tel:+7<?= substr(SITE_PHONE, 1) ?>"><?= SITE_PHONE_FORMATTED ?></a></strong>
                            <span style="color: var(--gray);">На связи 24/7</span>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i aria-hidden="true" class="fab fa-telegram"></i>
                        </div>
                        <div class="contact-text">
                            <strong><a class="contact-link" href="<?= SITE_TELEGRAM ?>" target="_blank" rel="noopener noreferrer">Telegram</a></strong>
                            <span style="color: var(--gray);">Быстрый ответ за 1 минуту</span>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i aria-hidden="true" class="fas fa-envelope"></i>
                        </div>
                        <div class="contact-text">
                            <strong style="font-size: clamp(1rem, 4vw, 1.3rem); word-break: break-word;"><a class="contact-link" href="mailto:<?= SITE_EMAIL ?>"><?= SITE_EMAIL ?></a></strong>
                            <span style="color: var(--gray);">Ответ в течение часа</span>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i aria-hidden="true" class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="contact-text">
                            <strong>Санкт-Петербург</strong>
                            <span style="color: var(--gray);">Выезд в любой район</span>
                        </div>
                    </div>
                </div>
                
                <div class="contacts-actions">
                    <button class="btn btn-primary" type="button" aria-haspopup="dialog" aria-controls="callbackModal" onclick="openModal('callback')">
                        <i aria-hidden="true" class="fas fa-phone"></i> Заказать звонок
                    </button>
                    <button class="btn btn-primary" type="button" aria-haspopup="dialog" aria-controls="estimateModal" onclick="openModal('estimate')">
                        <i class="fas fa-calculator" aria-hidden="true"></i> Оценить авто
                    </button>
                </div>
            </div>
            
            <div class="contacts-map">
                <iframe src="https://yandex.ru/map-widget/v1/?ll=30.315868%2C59.939095&amp;z=10&amp;l=map" 
                        title="Карта Санкт-Петербурга"
                        allowfullscreen
                        loading="lazy">
                </iframe>
            </div>
        </div>
    </div>
</section>

<!-- ============================================ -->
<!-- ДИНАМИЧЕСКИЙ SEO ТЕКСТ ДЛЯ СТАНЦИЙ МЕТРО -->
<!-- ============================================ -->
<?php if ($isStationPage && !empty($pageText)): ?>
<div class="container" style="max-width:1300px;margin:0 auto;padding:40px 25px;">
<?php if ($stationVisitLandmarks): ?>
    <section class="station-seo-content" id="station-visit" aria-labelledby="station-visit-title">
        <h2 id="station-visit-title">Осмотр автомобиля у метро «<?= pageEscape($stationHeroName) ?>»</h2>
        <p><strong>Адрес для ориентира у метро</strong> — <?= pageEscape(implode(' · ', $stationVisitLandmarks)) ?>.</p>
        <p>Осмотр проходит по адресу стоянки автомобиля. Укажите улицу, номер дома и как подъехать. Если машина стоит в закрытом дворе или паркинге, уточните условия въезда.</p>
        <p>Если автомобиль <a href="/vykup-neispravnyh-avto/">не на ходу</a>, сообщите, вращаются ли колёса и сможет ли подъехать эвакуатор.</p>
        <p><a href="https://metro.spb.ru/uploads/document/adress_vestibule_26.12.2025.pdf">Адреса вестибюлей</a> · <a href="https://metro.spb.ru/remeskltr.html">Изменения в работе метро</a></p>
    </section>
<?php else: ?>
    <div class="station-seo-content">
        <?= $pageText ?>
    </div>
<?php endif; ?>
</div>
<?php endif; ?>

<!-- ============================================ -->
<!-- ОБЛАКО ТЕГОВ СТАНЦИЙ МЕТРО -->
<!-- ============================================ -->
<?php
// Получаем все станции из seo_data.json
$allStations = $seoData;
?>
<div class="metro-tags-section">
    <div class="container" style="max-width:1300px;margin:0 auto;padding:0 25px;width:100%;">
        <details class="metro-tags-wrapper">
            <summary class="metro-tags-title">
                <i class="fas fa-subway" aria-hidden="true"></i>
                <span class="metro-tags-label">Выкуп авто в районах Санкт-Петербурга</span>
                <span class="metro-tags-toggle" aria-hidden="true"></span>
            </summary>
            <div class="metro-tags-cloud">
                <?php if (!empty($allStations)):
                    $stationKeys = array_keys(array_filter($allStations, 'is_array'));
                    usort($stationKeys, static fn($a, $b) => strcmp((string)($allStations[$a]['station_name'] ?? $a), (string)($allStations[$b]['station_name'] ?? $b)));
                    $sizeClasses = ['tag-sm', 'tag-md', 'tag-lg', 'tag-xl'];
                    foreach ($stationKeys as $index => $slug):
                        $station = $allStations[$slug];
                        $stationName = is_string($station['station_name'] ?? null) && trim($station['station_name']) !== '' ? trim($station['station_name']) : (string)$slug;
                        $sizeClass = $sizeClasses[$index % count($sizeClasses)];
                        $isActive = $isStationHero && $currentSlug === $slug;
                        $linkText = 'У метро «' . $stationName . '»';
                        $url = '/?spb=' . rawurlencode((string)$slug);
                    ?>
                    <a href="<?= pageEscape($url) ?>" class="metro-tag <?= $sizeClass . ($isActive ? ' active' : '') ?>" title="<?= pageEscape('Выкуп авто у метро «' . $stationName . '» — Санкт-Петербург') ?>"<?= $isActive ? ' aria-current="page"' : '' ?>><?= pageEscape($linkText) ?></a>
                <?php endforeach; endif; ?>
            </div>
        </details>
    </div>
</div>



</main>
<!-- ФУТЕР -->
<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <div>
                <div class="footer-logo">
                    <div class="footer-logo-img">
                        <img src="/img/optimized/logo.webp?v=b841bce2" srcset="/img/optimized/logo-224w.webp 224w, /img/optimized/logo.webp?v=b841bce2 440w" sizes="auto, 220px" alt="Автокай — выкуп авто" width="440" height="247" decoding="async" loading="lazy">
                    </div>
                </div>
                <p class="footer-about">
                    Срочный выкуп автомобилей в Санкт-Петербурге и Ленинградской области. 
                    Деньги в день обращения. Бесплатный выезд оценщика. Работаем 24/7.
                </p>
            </div>
            
            <details class="footer-link-group" open>
                <summary><h2 class="footer-title">Выкуп и продажа<svg class="footer-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" focusable="false"><path d="m6 9 6 6 6-6"/></svg></h2></summary>
                <ul class="footer-links">
                    <?php foreach ($campaignSlugs as $slug): ?>
                    <li><a href="/<?= $slug ?>/"><i class="fas fa-chevron-right" aria-hidden="true"></i> <?= pageEscape($campaignPages[$slug]['hero_title']) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>

            <details class="footer-link-group" open>
                <summary><h2 class="footer-title">Быстрые ссылки<svg class="footer-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" focusable="false"><path d="m6 9 6 6 6-6"/></svg></h2></summary>
                <ul class="footer-links">
                    <li><a href="/"><i aria-hidden="true" class="fas fa-chevron-right"></i> Главная</a></li>
                    <li><a href="#form"><i aria-hidden="true" class="fas fa-chevron-right"></i> Оценка онлайн</a></li>
                    <li><a href="<?= $homeAnchorPrefix ?>#cases"><i aria-hidden="true" class="fas fa-chevron-right"></i> Кейсы</a></li>
                    <li><a href="<?= $homeAnchorPrefix ?>#reviews"><i aria-hidden="true" class="fas fa-chevron-right"></i> Отзывы</a></li>
                    <li><a href="#steps"><i aria-hidden="true" class="fas fa-chevron-right"></i> Как мы работаем</a></li>
                    <li><a href="#faq"><i aria-hidden="true" class="fas fa-chevron-right"></i> Вопросы</a></li>
                    <li><a href="#contacts"><i aria-hidden="true" class="fas fa-chevron-right"></i> Контакты</a></li>
                </ul>
            </details>
            
            <details class="footer-link-group" open>
                <summary><h2 class="footer-title">Выкуп авто<svg class="footer-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" focusable="false"><path d="m6 9 6 6 6-6"/></svg></h2></summary>
                <ul class="footer-links">
                    <?php foreach ($serviceSlugs as $slug): ?>
                    <li><a href="/<?= $slug ?>/"><i class="fas fa-chevron-right" aria-hidden="true"></i> <?= pageEscape($servicePages[$slug]['nav']) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
            
            <div>
                <h2 class="footer-title">Контакты</h2>
                <a href="tel:+7<?= substr(SITE_PHONE, 1) ?>" class="footer-phone" rel="nofollow"><?= SITE_PHONE_FORMATTED ?></a>
                <p style="color: #a0aec0; margin-bottom: 10px;">На связи 24/7</p>
                
                <p style="color: #a0aec0; margin-bottom: 10px; display: flex; align-items: flex-start; gap: 8px;">
                    <i aria-hidden="true" class="fas fa-envelope" style="color: var(--red); margin-top: 3px;"></i>
                    <a class="contact-link" href="mailto:<?= SITE_EMAIL ?>" style="word-break: break-word; flex: 1;"><?= SITE_EMAIL ?></a>
                </p>
                
                <p style="color: #a0aec0; margin-bottom: 15px; display: flex; align-items: center; gap: 8px;">
                    <i aria-hidden="true" class="fas fa-map-marker-alt" style="color: var(--red);"></i>
                    <span>СПб, м. Московская</span>
                </p>
                
                <div class="footer-social">
                    <a href="<?= SITE_TELEGRAM ?>" class="social-icon social-icon--telegram" aria-label="Написать в Telegram" title="Telegram" target="_blank" rel="noopener noreferrer">
                        <svg xmlns="http://www.w3.org/2000/svg" width="34" height="34" viewBox="0 0 128 128" aria-hidden="true" focusable="false">
<defs>
<linearGradient id="footer-telegram-gradient" x1="50%" x2="50%" y1="0%" y2="99.258%">
<stop offset="0%" stop-color="#2AABEE"/>
<stop offset="100%" stop-color="#229ED9"/>
</linearGradient>
</defs>
<g fill="none" fill-rule="evenodd">
<circle cx="64" cy="64" r="64" fill="url(#footer-telegram-gradient)" fill-rule="nonzero"/>
<path fill="#FFF" fill-rule="nonzero" d="M28.9700376,63.3244248 C47.6273373,55.1957357 60.0684594,49.8368063 66.2934036,47.2476366 C84.0668845,39.855031 87.7600616,38.5708563 90.1672227,38.528 C90.6966555,38.5191258 91.8804274,38.6503351 92.6472251,39.2725385 C93.294694,39.7979149 93.4728387,40.5076237 93.5580865,41.0057381 C93.6433345,41.5038525 93.7494885,42.63857 93.6651041,43.5252052 C92.7019529,53.6451182 88.5344133,78.2034783 86.4142057,89.5379542 C85.5170662,94.3339958 83.750571,95.9420841 82.0403991,96.0994568 C78.3237996,96.4414641 75.5015827,93.6432685 71.9018743,91.2836143 C66.2690414,87.5912212 63.0868492,85.2926952 57.6192095,81.6896017 C51.3004058,77.5256038 55.3966232,75.2369981 58.9976911,71.4967761 C59.9401076,70.5179421 76.3155302,55.6232293 76.6324771,54.2720454 C76.6721165,54.1030573 76.7089039,53.4731496 76.3346867,53.1405352 C75.9604695,52.8079208 75.4081573,52.921662 75.0095933,53.0121213 C74.444641,53.1403447 65.4461175,59.0880351 48.0140228,70.8551922 C45.4598218,72.6091037 43.1463059,73.4636682 41.0734751,73.4188859 C38.7883453,73.3695169 34.3926725,72.1268388 31.1249416,71.0646282 C27.1169366,69.7617838 23.931454,69.0729605 24.208838,66.8603276 C24.3533167,65.7078514 25.9403832,64.5292172 28.9700376,63.3244248 Z"/>
</g>
</svg>
                    </a>
                    <a href="<?= pageEscape($publicWhatsAppUrl) ?>" class="social-icon social-icon--whatsapp" aria-label="Написать в WhatsApp" title="WhatsApp" target="_blank" rel="noopener noreferrer">
                        <i class="fab fa-whatsapp" aria-hidden="true"></i>
                    </a>
                    <a href="<?= SITE_MAXIM ?>" class="social-icon social-icon--max" aria-label="Написать в MAX" title="MAX" target="_blank" rel="noopener noreferrer">
                        <img src="/maxim.png?v=d73830b0" alt="" width="64" height="64" decoding="async">
                    </a>
                </div>
            </div>
        </div>
        
        <!-- SEO ТЕКСТ -->
        <div class="seo-text">
            <div class="container">
                <div class="seo-content" id="seoContent">
                    <?php if (!$isHomeHero): ?>
                    <h3 style="color: white; margin-bottom: 15px; font-size: 1.3rem;"><?= pageEscape($footerTopicTitle) ?></h3>
                    <?php foreach ($footerTopicParagraphs as $paragraph): ?><p><?= pageEscape($paragraph) ?></p><?php endforeach; ?>
                    <?php else: ?>
                    <h3 style="color: white; margin-bottom: 15px; font-size: 1.3rem;">Срочный выкуп авто в Санкт-Петербурге и Ленинградской области</h3>
                    <p>Компания «Автокай» — это профессиональный и быстрый выкуп автомобилей в Санкт-Петербурге и Ленинградской области. Мы работаем 24/7 без выходных и праздников. Наша специализация — срочный выкуп авто в любом состоянии: битые, кредитные, не на ходу, с пробегом, после ДТП, арестованные, с запретом на регистрацию, коммерческий транспорт и китайские автомобили.</p>
                    <p>Почему выбирают именно нас? Во-первых, мы предлагаем до 95% рыночной стоимости автомобиля. Во-вторых, деньги вы получаете в день сделки — наличными или переводом на карту. В-третьих, мы бесплатно вызываем эвакуатор, если ваше авто не на ходу, и самостоятельно снимаем его с учета в ГИБДД. Вам не нужно посещать ведомства — мы всё делаем сами.</p>
                    <p>Мы ценим ваше время: оценка по фото занимает всего 5 минут, выезд оценщика — 30–40 минут в любую точку СПб и ЛО. Оформление договора купли-продажи происходит на месте. Никаких скрытых комиссий и дополнительных платежей. Вы получаете сумму, согласованную по итогам оценки.</p>
                    <p>С нами сотрудничают частные лица, автопарки, таксопарки, лизинговые компании. Мы выкупаем как отечественные, так и импортные автомобили любых марок и годов выпуска. Работаем с залоговыми авто и кредитными обязательствами — сами погашаем остаток кредита в банке, остаток отдаем вам.</p>
                    <p>«Автокай» — это прозрачность, честность и скорость. Оставьте заявку на сайте или позвоните по номеру <a class="contact-link" href="tel:+7<?= substr(SITE_PHONE, 1) ?>"><?= SITE_PHONE_FORMATTED ?></a>, чтобы получить бесплатную оценку вашего автомобиля прямо сейчас!</p>
                    <?php endif; ?>
                </div>
                <button type="button" class="seo-toggle" id="seoToggle" aria-expanded="false" aria-controls="seoContent" onclick="toggleSeoText()">
                    <span>Читать далее</span>
                    <i aria-hidden="true" class="fas fa-chevron-down"></i>
                </button>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p><a href="https://romanulin.ru/" target="_blank" rel="noopener noreferrer">© <?= date('Y') ?> Автокай</a> — Срочный выкуп авто в СПб. Все права защищены.</p>
            <p class="footer-legal" style="margin-top: 10px; font-size: 0.8rem;">
                <a href="#" onclick="openModal('policy'); return false;" style="color: #718096; text-decoration: none;">Политика конфиденциальности</a> 
                <a href="#" onclick="openModal('agreement'); return false;" style="color: #718096; text-decoration: none;">Пользовательское соглашение</a>
                <button type="button" class="cookie-info-link" id="cookieInfoLink" aria-controls="cookieNotice">Cookies</button>
            </p>
        </div>
    </div>
</footer>

<section class="cookie-notice" id="cookieNotice" role="region" aria-labelledby="cookieNoticeTitle" hidden data-nosnippet>
    <div class="cookie-notice-copy">
        <h2 id="cookieNoticeTitle">Мы используем cookies</h2>
        <p>Cookies помогают сайту работать, а нам — анализировать посещаемость и обращения.
            Подробнее — в <a href="#" onclick="openModal('policy'); return false;" aria-haspopup="dialog" aria-controls="policyModal">политике конфиденциальности</a>.</p>
    </div>
    <button type="button" class="btn btn-primary" id="cookieNoticeAccept">Понятно</button>
</section>

<!-- МОДАЛКА ОЦЕНКИ: СЮДА ВРЕМЕННО ПЕРЕНОСИТСЯ ОБЩАЯ ФОРМА -->
<div class="modal<?= $isPhoneHero ? ' modal--phone-estimate' : '' ?>" id="estimateModal" role="dialog" aria-modal="true" aria-labelledby="estimateTitle">
    <div class="modal-content estimate-dialog">
        <button type="button" class="modal-close" aria-label="Закрыть оценку авто" onclick="closeModal('estimate')">&times;</button>
        <div class="estimate-modal-body" id="estimateFormHost"></div>
    </div>
</div>

<!-- МОДАЛКА ЗВОНКА -->
<div class="modal" id="callbackModal" role="dialog" aria-modal="true" aria-labelledby="callbackTitle">
    <div class="modal-content">
        <button type="button" class="modal-close" aria-label="Закрыть" onclick="closeModal('callback')">&times;</button>
        <h3 id="callbackTitle" tabindex="-1" data-modal-initial-focus>Заказать звонок</h3>
        <p class="callback-intro">Оставьте номер — мы перезвоним через 1 минуту</p>
        
        <form id="callbackForm" method="post" class="callback-form">
            <input type="hidden" name="action" value="submit_callback">
            <input type="hidden" name="submission_id" value="<?= bin2hex(random_bytes(16)) ?>">
            <input type="hidden" name="csrf_token" value="<?= $_SESSION['form_token'] ?>">
            
            <div hidden aria-hidden="true">
                <input type="text" name="website" tabindex="-1" autocomplete="off">
            </div>
            
            <div class="form-group">
                <input type="text" name="name" id="callbackName" placeholder="Ваше имя" maxlength="100" pattern="(?=.*\p{L})[\p{L}\p{M} '\u2019\u02BC\-]{1,100}" title="Буквы, пробелы, дефис или апостроф — без цифр" data-person-name required aria-label="Ваше имя" autocomplete="name">
                <i aria-hidden="true" class="fas fa-user"></i>
            </div>
            <div class="form-group">
                <input type="tel" name="phone" id="callbackPhone" placeholder="+7 (___) ___-__-__" required aria-label="Номер телефона" autocomplete="tel">
                <i aria-hidden="true" class="fas fa-phone"></i>
            </div>
            <button type="submit" id="callbackSubmitBtn" class="btn btn-primary btn-block" disabled>
                <i aria-hidden="true" class="fas fa-phone"></i> Перезвоните мне
            </button>
            
            <p class="callback-policy">
                Отправляя форму, вы соглашаетесь с 
                <a href="#" onclick="openModal('policy'); return false;" style="color: var(--red-dark); text-decoration: underline;">политикой конфиденциальности</a>
            </p>
        </form>
    </div>
</div>

<!-- МОДАЛКА УСПЕХА -->
<div class="modal" id="successModal" role="dialog" aria-modal="true" aria-label="Заявка принята">
    <div class="modal-content" style="text-align: center;">
        <button type="button" class="modal-close" aria-label="Закрыть" onclick="closeModal('success')">&times;</button>
        <i aria-hidden="true" class="fas fa-check-circle" style="font-size: 6rem; color: var(--red); margin-bottom: 25px;"></i>
        <h3 style="margin-bottom: 15px;">Спасибо за заявку!</h3>
        <p style="margin-bottom: 30px; font-size: 1.1rem;">
            Ваша заявка успешно отправлена!<br>Мы свяжемся с вами в ближайшее время.
        </p>
        <button class="btn btn-primary" onclick="closeModal('success')">
            Хорошо
        </button>
    </div>
</div>

<!-- МОДАЛКА ПОЛИТИКИ КОНФИДЕНЦИАЛЬНОСТИ -->
<div class="modal" id="policyModal" role="dialog" aria-modal="true" aria-label="Политика конфиденциальности" data-nosnippet>
    <div class="modal-content">
        <button type="button" class="modal-close" aria-label="Закрыть" onclick="closeModal('policy')">&times;</button>
        <h3>Политика конфиденциальности</h3>
        
        <p>Настоящая Политика конфиденциальности регулирует порядок обработки и использования персональных данных пользователей сайта https://avtokai.ru/.</p>
        
        <h4 style="margin: 20px 0 10px; color: var(--dark);">1. Сбор персональных данных</h4>
        <p>Мы собираем следующие персональные данные:</p>
        <ul class="policy-list">
            <li><i aria-hidden="true" class="fas fa-check"></i> Имя и номер телефона при заполнении форм</li>
            <li><i aria-hidden="true" class="fas fa-check"></i> Данные об автомобиле (марка, год, пробег, состояние)</li>
            <li><i aria-hidden="true" class="fas fa-check"></i> Фотографии автомобиля</li>
        </ul>
        
        <h4 style="margin: 20px 0 10px; color: var(--dark);">2. Использование данных</h4>
        <p>Персональные данные используются для:</p>
        <ul class="policy-list">
            <li><i aria-hidden="true" class="fas fa-check"></i> Связи с вами для оценки автомобиля</li>
            <li><i aria-hidden="true" class="fas fa-check"></i> Оформления сделки купли-продажи</li>
            <li><i aria-hidden="true" class="fas fa-check"></i> Отправки уведомлений о статусе заявки</li>
        </ul>
        
        <h4 style="margin: 20px 0 10px; color: var(--dark);">3. Защита данных</h4>
        <p>Мы используем современные методы шифрования и защиты данных. Ваши данные не передаются третьим лицам без вашего согласия.</p>
        
        <h4 style="margin: 20px 0 10px; color: var(--dark);">4. Хранение данных</h4>
        <p>Данные хранятся на защищенных серверах в течение срока, необходимого для выполнения услуг и соблюдения законодательства РФ.</p>
        
        <h4 style="margin: 20px 0 10px; color: var(--dark);">5. Ваши права</h4>
        <p>Вы можете запросить удаление ваших персональных данных, отправив запрос на email: <a class="contact-link" href="mailto:<?= SITE_EMAIL ?>"><?= SITE_EMAIL ?></a></p>

        <h4 style="margin: 20px 0 10px; color: var(--dark);">6. Cookies и данные браузера</h4>
        <p>Сайт использует технические cookies для работы сессии и защиты форм. Для анализа посещаемости и обращений на сайте подключены Яндекс.Метрика и Callibri.</p>
        <p>Нажатие «Понятно» сохраняет отметку об ознакомлении с уведомлением в вашем браузере на один год. Повторно открыть уведомление можно по кнопке «Cookies» в подвале сайта. Эта отметка не меняет работу подключённых сервисов аналитики.</p>
        <p>Управлять cookies и сохранёнными данными сайта можно в настройках браузера. Ограничение технических cookies может повлиять на работу форм.</p>
        
        <p style="margin-top: 25px; color: var(--gray); font-size: 0.9rem;">
            <i aria-hidden="true" class="fas fa-shield-alt" style="color: var(--red);"></i>
            Последнее обновление: 21.10.2026
        </p>
        
        <button class="btn btn-primary" onclick="closeModal('policy')" style="margin-top: 20px;">
            Закрыть
        </button>
    </div>
</div>

<!-- МОДАЛКА ПОЛЬЗОВАТЕЛЬСКОГО СОГЛАШЕНИЯ -->
<div class="modal" id="agreementModal" role="dialog" aria-modal="true" aria-label="Пользовательское соглашение" data-nosnippet>
    <div class="modal-content">
        <button type="button" class="modal-close" aria-label="Закрыть" onclick="closeModal('agreement')">&times;</button>
        <h3>Пользовательское соглашение</h3>
        
        <p>Настоящее Пользовательское соглашение регулирует отношения между компанией «Автокай» и пользователем сайта https://avtokai.ru/.</p>
        
        <h4 style="margin: 20px 0 10px; color: var(--dark);">1. Общие положения</h4>
        <p>1.1. Используя сайт, вы подтверждаете свое согласие с условиями настоящего соглашения.</p>
        <p>1.2. Компания оставляет за собой право изменять условия соглашения без уведомления пользователей.</p>
        
        <h4 style="margin: 20px 0 10px; color: var(--dark);">2. Обязательства компании</h4>
        <p>2.1. Компания обязуется предоставить услуги по оценке и выкупу автомобиля в соответствии с заявкой.</p>
        <p>2.2. Компания гарантирует конфиденциальность персональных данных пользователя.</p>
        <p>2.3. Компания обязуется выплатить согласованную сумму за автомобиль в день сделки.</p>
        
        <h4 style="margin: 20px 0 10px; color: var(--dark);">3. Обязательства пользователя</h4>
        <p>3.1. Пользователь гарантирует достоверность предоставленной информации об автомобиле.</p>
        <p>3.2. Пользователь подтверждает свое право на продажу автомобиля и отсутствие ограничений.</p>
        <p>3.3. Пользователь обязуется предоставить все необходимые документы для оформления сделки.</p>
        
        <h4 style="margin: 20px 0 10px; color: var(--dark);">4. Порядок оказания услуг</h4>
        <p>4.1. Оценка автомобиля производится на основании предоставленных фото или осмотра.</p>
        <p>4.2. Окончательная цена фиксируется в договоре купли-продажи.</p>
        <p>4.3. Оплата производится наличными или переводом на банковскую карту.</p>
        
        <h4 style="margin: 20px 0 10px; color: var(--dark);">5. Ответственность сторон</h4>
        <p>5.1. Компания не несет ответственности за технические сбои в работе сайта.</p>
        <p>5.2. Пользователь несет ответственность за достоверность предоставленных документов.</p>
        
        <p style="margin-top: 25px; color: var(--gray); font-size: 0.9rem;">
            <i aria-hidden="true" class="fas fa-gavel" style="color: var(--red);"></i>
            Последнее обновление: 01.03.2025
        </p>
        
        <button class="btn btn-primary" onclick="closeModal('agreement')" style="margin-top: 20px;">
            Закрыть
        </button>
    </div>
</div>



<!-- СХЕМА ORG -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "AutomotiveBusiness",
  "@id": "https://avtokai.ru/#organization",
  "name": "Автокай",
  "description": "Срочный выкуп автомобилей в Санкт-Петербурге. Деньги за 30 минут, бесплатный эвакуатор, любые авто.",
  "image": "https://avtokai.ru/img/optimized/logo.webp?v=b841bce2",
  "telephone": "+7<?= substr(SITE_PHONE, 1) ?>",
  "email": "<?= SITE_EMAIL ?>",
  "address": {
    "@type": "PostalAddress",
    "addressLocality": "Санкт-Петербург",
    "addressCountry": "RU"
  },
  "openingHoursSpecification": {
    "@type": "OpeningHoursSpecification",
    "dayOfWeek": [
      "Monday",
      "Tuesday",
      "Wednesday",
      "Thursday",
      "Friday",
      "Saturday",
      "Sunday"
    ],
    "opens": "00:00",
    "closes": "23:59"
  },
  "priceRange": "₽₽₽",
  "areaServed": "Санкт-Петербург и Ленинградская область",
  "url": "https://avtokai.ru/",
  "logo": "https://avtokai.ru/img/optimized/logo.webp?v=b841bce2"
}
</script>

<script type="application/ld+json">
<?php
$structuredPage = [
    '@type' => 'WebPage',
    '@id' => $canonicalUrl . '#webpage',
    'url' => $canonicalUrl,
    'name' => $pageTitle,
    'description' => $pageDescription,
    'inLanguage' => 'ru-RU',
    'isPartOf' => ['@id' => 'https://avtokai.ru/#website'],
    'about' => ['@id' => 'https://avtokai.ru/#organization'],
];
$structuredGraph = [[
    '@type' => 'WebSite',
    '@id' => 'https://avtokai.ru/#website',
    'url' => 'https://avtokai.ru/',
    'name' => 'Автокай',
    'inLanguage' => 'ru-RU',
    'publisher' => ['@id' => 'https://avtokai.ru/#organization'],
]];
if ($isServicePage || $isStationPage || $isCampaignPage || $isAutovykupPage) {
    $serviceId = $canonicalUrl . '#service';
    $structuredPage['mainEntity'] = ['@id' => $serviceId];
    $structuredGraph[] = [
        '@type' => 'Service',
        '@id' => $serviceId,
        'name' => $pageH1,
        'serviceType' => 'Выкуп автомобилей',
        'description' => $pageDescription,
        'url' => $canonicalUrl,
        'provider' => ['@id' => 'https://avtokai.ru/#organization'],
        'areaServed' => 'Санкт-Петербург и Ленинградская область',
    ];
}
$structuredGraph[] = $structuredPage;
echo json_encode(
    ['@context' => 'https://schema.org', '@graph' => $structuredGraph],
    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP
        | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR
);
?>
</script>

<script>
// ============================================
// ВСПОМОГАТЕЛЬНЫЕ ФУНКЦИИ ДЛЯ МЕТРИКИ
// ============================================
function sendMetricaGoal(goalName, goalParams = {}) {
    goalParams = {...goalParams, landing_page: window.location.pathname};
    if (typeof ym !== 'undefined') {
        try {
            ym(106799647, 'reachGoal', goalName, goalParams);
            console.log('✅ Цель отправлена:', goalName, goalParams);
            
            // Также отправляем в dataLayer для Google Analytics если есть
            if (typeof dataLayer !== 'undefined') {
                dataLayer.push({
                    'event': 'ym_goal',
                    'goal_name': goalName,
                    'goal_params': goalParams
                });
            }
            return true;
        } catch(e) {
            console.error('Ошибка отправки цели:', e);
            return false;
        }
    } else {
        console.warn('⚠️ Метрика не загружена, сохраняем цель:', goalName);
        
        // Сохраняем в localStorage для повторной отправки
        try {
            const pendingGoals = JSON.parse(localStorage.getItem('pendingMetricaGoals') || '[]');
            pendingGoals.push({
                name: goalName,
                params: goalParams,
                timestamp: Date.now()
            });
            localStorage.setItem('pendingMetricaGoals', JSON.stringify(pendingGoals));
        } catch(e) {
            console.error('Ошибка сохранения цели:', e);
        }
        return false;
    }
}

// Отправка сохраненных целей
function processPendingGoals() {
    try {
        const pendingGoals = JSON.parse(localStorage.getItem('pendingMetricaGoals') || '[]');
        if (pendingGoals.length > 0 && typeof ym !== 'undefined') {
            pendingGoals.forEach(goal => {
                setTimeout(() => {
                    ym(106799647, 'reachGoal', goal.name, goal.params);
                    console.log('✅ Отправлена сохраненная цель:', goal.name);
                }, 1000);
            });
            localStorage.removeItem('pendingMetricaGoals');
        }
    } catch(e) {
        console.error('Ошибка обработки сохраненных целей:', e);
    }
}

// ============================================
// МАСКА ТЕЛЕФОНА
// ============================================
function parsePhoneDigits(value) {
    const text = value.trim();
    if (!/^(?:\+7)?[\d\s().\u2010-\u2015-]*$/.test(text)) return null;

    let digits = text.replace(/\D/g, '');
    if (text.startsWith('+7') || /^[78]\d{10}$/.test(digits)) {
        digits = digits.slice(1);
    }
    return digits.length <= 10 ? digits : null;
}

function formatPhoneNumber(digits) {
    if (!digits) return '';

    let formatted = `+7 (${digits.slice(0, 3)}`;
    if (digits.length > 3) formatted += `) ${digits.slice(3, 6)}`;
    if (digits.length > 6) formatted += `-${digits.slice(6, 8)}`;
    if (digits.length > 8) formatted += `-${digits.slice(8, 10)}`;
    return formatted;
}

function completePhoneNumber(value) {
    const digits = parsePhoneDigits(value);
    return digits?.length === 10 ? formatPhoneNumber(digits) : null;
}

document.querySelectorAll('input[type="tel"]').forEach(input => {
    input.addEventListener('input', function() {
        const digits = parsePhoneDigits(input.value);
        const undecidedPrefix = /^[78]/.test(input.value.trim()) && digits?.length === input.value.replace(/\D/g, '').length;
        if (digits && !undecidedPrefix && input.selectionEnd === input.value.length) {
            input.value = formatPhoneNumber(digits);
        }
        checkFormValidity();
        checkCallbackFormValidity();
    });

    input.addEventListener('change', () => {
        checkFormValidity();
        checkCallbackFormValidity();
    });
});

// ============================================
// МНОЖЕСТВЕННАЯ ЗАГРУЗКА ФОТО
// ============================================
const MAX_PHOTOS = 20;
const MAX_PHOTO_BYTES = 19 * 1024 * 1024;
let selectedFiles = [];
const photoPreviewUrls = new Map();

const photoInput = document.getElementById('carPhotos');
const photoGallery = document.getElementById('photoGallery');
const photoCounter = document.getElementById('photoCounter');

if (photoInput) {
    photoInput.addEventListener('change', function(e) {
        handleMultipleFiles(this.files);
    });
}

function handleMultipleFiles(files) {
    const newFiles = Array.from(files);
    
    if (selectedFiles.length + newFiles.length > MAX_PHOTOS) {
        alert(`Можно загрузить не более ${MAX_PHOTOS} фото`);
        updateFileInput();
        return;
    }
    
    const validFiles = newFiles.filter(file => {
        if (!['image/jpeg', 'image/png', 'image/webp', 'image/gif'].includes(file.type)) {
            alert(`Файл "${file.name}" не является изображением`);
            return false;
        }
        if (file.size > 20 * 1024 * 1024) {
            alert(`Файл "${file.name}" больше 20MB`);
            return false;
        }
        return true;
    });
    
    const nextFiles = [...selectedFiles, ...validFiles];
    if (nextFiles.reduce((total, file) => total + file.size, 0) > MAX_PHOTO_BYTES) {
        alert('Общий размер фотографий должен быть не больше 19 МБ.');
        updateFileInput();
        return;
    }
    selectedFiles = nextFiles;
    updateFileInput();
    renderAllThumbnails();
    checkFormValidity();
}

function updateFileInput() {
    const dataTransfer = new DataTransfer();
    selectedFiles.forEach(file => {
        dataTransfer.items.add(file);
    });
    photoInput.files = dataTransfer.files;
    
    if (selectedFiles.length > 0) {
        photoCounter.style.display = 'inline-block';
        photoCounter.textContent = `${selectedFiles.length}/${MAX_PHOTOS}`;
    } else {
        photoCounter.style.display = 'none';
    }
}

function renderAllThumbnails() {
    const activeFiles = new Set(selectedFiles);
    for (const [file, url] of photoPreviewUrls) {
        if (!activeFiles.has(file)) {
            URL.revokeObjectURL(url);
            photoPreviewUrls.delete(file);
        }
    }
    photoGallery.innerHTML = selectedFiles.map((file, index) => {
        if (!photoPreviewUrls.has(file)) photoPreviewUrls.set(file, URL.createObjectURL(file));
        return `
            <div class="photo-thumb">
                <img src="${photoPreviewUrls.get(file)}" alt="Фото ${index + 1}" loading="lazy">
                <button type="button" class="remove-photo-small" aria-label="Удалить фото ${index + 1}" onclick="removePhoto(${index})">
                    <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true" focusable="false"><path d="M4 4l8 8M12 4l-8 8"/></svg>
                </button>
            </div>
        `;
    }).join('');
}

function releasePhotoPreviews() {
    for (const url of photoPreviewUrls.values()) URL.revokeObjectURL(url);
    photoPreviewUrls.clear();
}

function removePhoto(index) {
    selectedFiles.splice(index, 1);
    updateFileInput();
    renderAllThumbnails();
    checkFormValidity();
}

photoInput.form.addEventListener('reset', () => {
    selectedFiles = [];
    renderAllThumbnails();
    photoCounter.style.display = 'none';
});
window.addEventListener('pagehide', releasePhotoPreviews);
window.addEventListener('pageshow', () => {
    if (selectedFiles.length > 0) {
        updateFileInput();
        renderAllThumbnails();
    }
});

// POPUP HISTORY ADAPTERS START
const popupHistoryAdapters = new Map();
// POPUP HISTORY ADAPTERS END

// Keep the native field for form submission and no-JS fallback; style its enhanced popup.
(() => {
    const select = document.querySelector('#orderForm select[name="car_condition"]');
    if (!select) return;
    const widget = document.createElement('div');
    widget.className = 'condition-select';
    const trigger = document.createElement('button');
    trigger.type = 'button';
    trigger.className = 'condition-select-trigger';
    trigger.setAttribute('role', 'combobox');
    trigger.setAttribute('aria-label', 'Состояние авто');
    trigger.setAttribute('aria-haspopup', 'listbox');
    trigger.setAttribute('aria-expanded', 'false');
    trigger.setAttribute('aria-controls', 'carConditionOptions');
    const popup = document.createElement('div');
    popup.id = 'carConditionOptions';
    popup.className = 'condition-select-options';
    popup.setAttribute('role', 'listbox');
    popup.setAttribute('aria-label', 'Состояние авто');
    popup.hidden = true;
    const items = [...select.options].map((option, index) => {
        const item = document.createElement('div');
        item.id = 'carConditionOption-' + index;
        item.className = 'condition-select-option';
        item.setAttribute('role', 'option');
        item.textContent = option.textContent;
        item.addEventListener('click', () => commit(index));
        item.addEventListener('pointermove', event => {
            if (event.pointerType === 'mouse') activate(index);
        });
        popup.append(item);
        return item;
    });
    let active = select.selectedIndex;
    let search = '';
    let searchTimer;
    function sync() {
        trigger.textContent = select.options[select.selectedIndex]?.textContent || 'Состояние авто';
        trigger.disabled = select.disabled;
        items.forEach((item, index) => item.setAttribute('aria-selected', String(index === select.selectedIndex)));
    }
    function hide() {
        popup.hidden = true;
        trigger.setAttribute('aria-expanded', 'false');
        trigger.removeAttribute('aria-activedescendant');
        items.forEach(item => item.classList.remove('is-active'));
        search = '';
        clearTimeout(searchTimer);
    }
    function close() {
        if (!popup.hidden) closeHistoryLayer('condition');
    }
    function position() {
        if (popup.hidden) return;
        const rect = trigger.getBoundingClientRect();
        const height = document.documentElement.clientHeight;
        const width = document.documentElement.clientWidth;
        const topEdge = trigger.closest('.modal.active') ? 8 : Math.max(8, (document.getElementById('header')?.getBoundingClientRect().bottom || 0) + 8);
        if (rect.bottom <= topEdge || rect.top >= height) {
            if (modalHistorySyncing) hide();
            else close();
            return;
        }
        popup.style.width = rect.width + 'px';
        const below = Math.max(0, height - rect.bottom - 16);
        const above = Math.max(0, rect.top - topEdge - 8);
        const naturalHeight = Math.min(280, popup.scrollHeight + 2);
        const openBelow = below >= naturalHeight || below >= above;
        popup.style.maxHeight = Math.max(44, Math.min(280, openBelow ? below : above)) + 'px';
        popup.style.left = Math.max(8, Math.min(rect.left, width - rect.width - 8)) + 'px';
        popup.style.top = (openBelow ? rect.bottom + 8 : rect.top - popup.offsetHeight - 8) + 'px';
    }
    function activate(index) {
        active = Math.max(0, Math.min(items.length - 1, index));
        items.forEach((item, i) => item.classList.toggle('is-active', i === active));
        trigger.setAttribute('aria-activedescendant', items[active].id);
        const item = items[active];
        if (item.offsetTop < popup.scrollTop) popup.scrollTop = item.offsetTop;
        else if (item.offsetTop + item.offsetHeight > popup.scrollTop + popup.clientHeight) {
            popup.scrollTop = item.offsetTop + item.offsetHeight - popup.clientHeight;
        }
    }
    let openingIndex = select.selectedIndex;
    function show() {
        if (select.disabled) return;
        sync();
        popup.hidden = false;
        trigger.setAttribute('aria-expanded', 'true');
        position();
        if (!popup.hidden) activate(openingIndex);
    }
    function open(index = select.selectedIndex) {
        if (select.disabled) return;
        openingIndex = index;
        openHistoryLayer('condition');
    }
    function commit(index) {
        const previous = select.value;
        select.selectedIndex = index;
        sync();
        close();
        trigger.focus({preventScroll: true});
        if (select.value !== previous) {
            select.dispatchEvent(new Event('input', {bubbles: true}));
            select.dispatchEvent(new Event('change', {bubbles: true}));
        }
    }
    trigger.addEventListener('click', () => popup.hidden ? open() : close());
    trigger.addEventListener('focus', () => select.dispatchEvent(new Event('focus')));
    trigger.addEventListener('keydown', event => {
        const isOpen = !popup.hidden;
        if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
            event.preventDefault();
            if (isOpen) activate(active + (event.key === 'ArrowDown' ? 1 : -1));
            else open();
        } else if (event.key === 'Home' || event.key === 'End') {
            event.preventDefault();
            const index = event.key === 'Home' ? 0 : items.length - 1;
            if (isOpen) activate(index); else open(index);
        } else if (event.key === 'Enter' || event.key === ' ') {
            event.preventDefault();
            if (isOpen) commit(active); else open();
        } else if (event.key === 'Escape' && isOpen) {
            event.preventDefault(); event.stopPropagation(); close();
        } else if (event.key === 'Tab') {
            close();
        } else if (event.key.length === 1 && !event.ctrlKey && !event.metaKey && !event.altKey) {
            event.preventDefault();
            clearTimeout(searchTimer);
            search += event.key.toLocaleLowerCase('ru');
            const query = [...search].every(letter => letter === search[0]) ? search[0] : search;
            const start = isOpen ? active : select.selectedIndex;
            for (let offset = 1; offset <= items.length; offset++) {
                const index = (start + offset) % items.length;
                if (items[index].textContent.toLocaleLowerCase('ru').startsWith(query)) {
                    if (isOpen) activate(index);
                    else {
                        const typed = search;
                        commit(index);
                        search = typed;
                    }
                    break;
                }
            }
            searchTimer = setTimeout(() => { search = ''; }, 600);
        }
    });
    popup.addEventListener('mousedown', event => event.preventDefault());
    document.addEventListener('click', event => {
        if (!widget.contains(event.target) && !popup.contains(event.target)) close();
    });
    document.addEventListener('focusin', event => {
        if (!widget.contains(event.target) && !popup.contains(event.target)) close();
    });
    select.addEventListener('change', sync);
    select.form.addEventListener('reset', () => queueMicrotask(() => { sync(); close(); }));
    select.form.addEventListener('estimate-location-change', close);
    window.addEventListener('pageshow', sync);
    window.addEventListener('resize', position, {passive: true});
    window.addEventListener('scroll', position, {passive: true, capture: true});
    widget.append(trigger);
    select.after(widget);
    document.body.append(popup);
    sync();
    select.hidden = true;
    popupHistoryAdapters.set('condition', {show, hide, available: () => {
        const rect = trigger.getBoundingClientRect();
        const topEdge = trigger.closest('.modal.active') ? 8 : Math.max(8, (document.getElementById('header')?.getBoundingClientRect().bottom || 0) + 8);
        return !select.disabled && rect.bottom > topEdge && rect.top < document.documentElement.clientHeight;
    }});
})();

// Person names allow letters and common name separators, including pasted text.
function isValidPersonName(value) {
    const name = value.trim();
    return [...name].length <= 100 && /^(?=.*\p{L})[\p{L}\p{M} '\u2019\u02BC-]+$/u.test(name);
}
function normalizePersonName(input) {
    const clean = value => value.replace(/[^\p{L}\p{M} '\u2019\u02BC-]/gu, '');
    const original = input.value;
    const value = clean(original);
    if (value !== original) {
        const caret = clean(original.slice(0, input.selectionStart ?? original.length)).length;
        input.value = value;
        input.setSelectionRange(caret, caret);
    }
}
document.querySelectorAll('input[data-person-name]').forEach(input => {
    input.addEventListener('input', event => {
        if (!event.isComposing) normalizePersonName(input);
    });
    const finish = () => {
        normalizePersonName(input);
        checkFormValidity();
        checkCallbackFormValidity();
    };
    input.addEventListener('change', finish);
    input.addEventListener('compositionend', finish);
    normalizePersonName(input);
});

// Keep numeric fields bounded for typing, pasting, autofill and mobile keyboards.
function validateCarYear(input) {
    const value = input.value;
    const max = Number(input.dataset.yearMax);
    const valid = value === '' || (/^[0-9]{4}$/.test(value) && Number(value) >= 1886 && Number(value) <= max);
    input.setCustomValidity(valid ? '' : `Укажите год выпуска от 1886 до ${max}.`);
}

document.querySelectorAll('#orderForm input[data-digits-max]').forEach(input => {
    const limit = Number(input.dataset.digitsMax);
    const normalize = () => {
        const caret = input.selectionStart ?? input.value.length;
        const prefix = input.value.slice(0, caret).replace(/\D/g, '').slice(0, limit);
        const clean = input.value.replace(/\D/g, '').slice(0, limit);
        if (clean !== input.value) {
            input.value = clean;
            input.setSelectionRange(prefix.length, prefix.length);
        }
        if (input.dataset.yearMax) validateCarYear(input);
    };
    input.addEventListener('input', normalize);
    input.addEventListener('change', normalize);
    input.addEventListener('paste', event => {
        const clipboard = event.clipboardData;
        if (!clipboard) return;
        event.preventDefault();
        const start = input.selectionStart ?? input.value.length;
        const end = input.selectionEnd ?? start;
        const available = Math.max(0, limit - (input.value.length - (end - start)));
        const digits = clipboard.getData('text').replace(/\D/g, '').slice(0, available);
        input.setRangeText(digits, start, end, 'end');
        input.dispatchEvent(new Event('input', {bubbles: true}));
    });
    normalize();
});

document.getElementById('orderForm')?.addEventListener('reset', () => {
    document.querySelectorAll('#orderForm input[data-year-max]').forEach(input => input.setCustomValidity(''));
});

// ============================================
// ПРОВЕРКА ВАЛИДНОСТИ ФОРМ
// ============================================
function checkFormValidity() {
    const nameInput = document.getElementById('name');
    const phoneInput = document.getElementById('phone');
    const submitBtn = document.getElementById('submitBtn');
    
    if (document.getElementById('orderForm')?.dataset.submitting === 'true') {
        submitBtn.disabled = true;
        return;
    }
    const isNameValid = nameInput && isValidPersonName(nameInput.value);
    const isPhoneFilled = phoneInput && completePhoneNumber(phoneInput.value);
    if (isNameValid && isPhoneFilled) {
        submitBtn.disabled = false;
        submitBtn.classList.remove('disabled');
    } else {
        submitBtn.disabled = true;
        submitBtn.classList.add('disabled');
    }
}

function checkCallbackFormValidity() {
    const nameInput = document.getElementById('callbackName');
    const phoneInput = document.getElementById('callbackPhone');
    const submitBtn = document.getElementById('callbackSubmitBtn');
    
    if (nameInput && phoneInput && submitBtn) {
        if (document.getElementById('callbackForm')?.dataset.submitting === 'true') {
            submitBtn.disabled = true;
            return;
        }
        const isNameValid = isValidPersonName(nameInput.value);
        const isPhoneFilled = completePhoneNumber(phoneInput.value);
        
        if (isNameValid && isPhoneFilled) {
            submitBtn.disabled = false;
            submitBtn.classList.remove('disabled');
        } else {
            submitBtn.disabled = true;
            submitBtn.classList.add('disabled');
        }
    }
}

// ============================================
// ИНИЦИАЛИЗАЦИЯ
// ============================================
document.addEventListener('DOMContentLoaded', function() {
    const nameInput = document.getElementById('name');
    const phoneInput = document.getElementById('phone');
    const callbackName = document.getElementById('callbackName');
    const callbackPhone = document.getElementById('callbackPhone');
    
    if (nameInput) nameInput.addEventListener('input', checkFormValidity);
    if (phoneInput) phoneInput.addEventListener('input', checkFormValidity);
    if (callbackName) callbackName.addEventListener('input', checkCallbackFormValidity);
    if (callbackPhone) callbackPhone.addEventListener('input', checkCallbackFormValidity);
    
    checkFormValidity();
    checkCallbackFormValidity();
    
    // Отправляем просмотр страницы
    sendMetricaGoal('page_view', {
        page_title: document.title,
        page_url: window.location.href
    });
    
    // Обрабатываем сохраненные цели
    setTimeout(processPendingGoals, 2000);
    
    // Анимация секций при скролле
    const sections = document.querySelectorAll('.section');
    
    let sectionObserver = null;
    try {
        if (typeof IntersectionObserver === 'function') {
            sectionObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (!entry.isIntersecting) return;
                    entry.target.classList.add('visible');
                    sectionObserver.unobserve(entry.target);
                    sendMetricaGoal('section_view', {
                        section_id: entry.target.id,
                        section_class: entry.target.className
                    });
                });
            }, {threshold: 0.1});
            sections.forEach(section => sectionObserver.observe(section));
        }
    } catch (_) { sectionObserver?.disconnect(); }
    // Without this optional observer the existing CSS keeps every section visible.

    // Изменение хедера при скролле
    const header = document.getElementById('header');
    window.addEventListener('scroll', function() {
        if (window.scrollY > 100) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
    });
});

// ============================================
// БУРГЕР-МЕНЮ
// ============================================
// AUXILIARY LAYERS START
const burgerMenu = document.getElementById('burgerMenu');
const navMenu = document.getElementById('navMenu');
const messengerWidget = document.getElementById('messengerWidget');
const messengerWidgetToggle = document.getElementById('messengerWidgetToggle');
const messengerWidgetLinks = document.getElementById('messengerWidgetLinks');
const messengerReducedMotion = (() => {
    try { return typeof matchMedia === 'function' ? matchMedia('(prefers-reduced-motion: reduce)') : null; }
    catch (_) { return null; }
})() || {matches: false};
let messengerMotionGeneration = 0;
let messengerCloseTimer = null;
let messengerCloseCleanup = null;
function closeMessengerWidget(restoreFocus = false) {
    if (!messengerWidgetLinks || messengerWidgetToggle?.getAttribute('aria-expanded') !== 'true') return;
    closeHistoryLayer('messengers');
    if (restoreFocus) messengerWidgetToggle.focus({preventScroll: true});
}
function setMessengerWidget(open) {
    if (!messengerWidgetLinks || !messengerWidgetToggle || !messengerWidget) return;
    const generation = ++messengerMotionGeneration;
    if (messengerCloseTimer !== null) {
        clearTimeout(messengerCloseTimer);
        messengerCloseTimer = null;
    }
    messengerCloseCleanup?.();
    messengerCloseCleanup = null;
    const wasHidden = messengerWidgetLinks.hidden;
    if (open) {
        messengerWidgetLinks.hidden = false;
        // Establish the collapsed style only when returning from display:none.
        if (wasHidden) void messengerWidgetLinks.offsetWidth;
    }
    const restoreToggleFocus = !open && messengerWidget.contains(document.activeElement);
    messengerWidgetToggle.setAttribute('aria-expanded', String(open));
    messengerWidgetToggle.setAttribute('aria-label', open ? 'Закрыть выбор мессенджера' : 'Открыть выбор мессенджера');
    messengerWidgetLinks.inert = !open;
    messengerWidgetLinks.setAttribute('aria-hidden', String(!open));
    if (restoreToggleFocus) messengerWidgetToggle.focus({preventScroll: true});
    if (open || wasHidden) return;
    const finishClose = () => {
        if (generation !== messengerMotionGeneration || messengerWidgetToggle.getAttribute('aria-expanded') === 'true') return;
        if (messengerCloseTimer !== null) clearTimeout(messengerCloseTimer);
        messengerCloseTimer = null;
        messengerCloseCleanup?.();
        messengerCloseCleanup = null;
        messengerWidgetLinks.hidden = true;
    };
    const lastLink = messengerWidgetLinks.querySelector('.header-messenger:last-child');
    const onTransitionEnd = event => {
        if (event.target === lastLink && event.propertyName === 'transform') finishClose();
    };
    const onMotionChange = () => { if (messengerReducedMotion.matches) finishClose(); };
    messengerWidgetLinks.addEventListener('transitionend', onTransitionEnd);
    try { messengerReducedMotion.addEventListener?.('change', onMotionChange); } catch (_) { /* The close timer remains available. */ }
    messengerCloseCleanup = () => {
        messengerWidgetLinks.removeEventListener('transitionend', onTransitionEnd);
        try { messengerReducedMotion.removeEventListener?.('change', onMotionChange); } catch (_) { /* No visual or focus work is deferred here. */ }
    };
    if (messengerReducedMotion.matches) finishClose();
    else messengerCloseTimer = setTimeout(finishClose, 260);
}
function setNavigationMenu(open) {
    if (!burgerMenu || !navMenu) return;
    burgerMenu.classList.toggle('active', open);
    navMenu.classList.toggle('active', open);
    burgerMenu.setAttribute('aria-expanded', String(open));
    document.body.style.overflow = open || document.querySelector('.modal.active') ? 'hidden' : '';
    if (open) sendMetricaGoal('menu_open');
    else if (navMenu.contains(document.activeElement)) burgerMenu.focus({preventScroll: true});
}
popupHistoryAdapters.set('menu', {show: () => setNavigationMenu(true), hide: () => setNavigationMenu(false), available: () => !!burgerMenu && !!navMenu && window.innerWidth <= 1280});
popupHistoryAdapters.set('messengers', {show: () => setMessengerWidget(true), hide: () => setMessengerWidget(false), available: () => !!messengerWidgetLinks});
if (messengerWidget && messengerWidgetToggle && messengerWidgetLinks) {
    messengerWidgetToggle.addEventListener('click', () => {
        const shouldOpen = messengerWidgetToggle.getAttribute('aria-expanded') !== 'true';
        if (navMenu?.classList.contains('active')) closeHistoryLayer('menu');
        if (shouldOpen) openHistoryLayer('messengers');
        else closeMessengerWidget(true);
    });
    document.addEventListener('click', event => {
        if (!messengerWidget.contains(event.target)) closeMessengerWidget();
    });
    messengerWidget.addEventListener('focusout', event => {
        if (event.relatedTarget && !messengerWidget.contains(event.relatedTarget)) closeMessengerWidget();
    });
}
const pageHeader = document.getElementById('header');
const cookieNoticeElement = document.getElementById('cookieNotice');
let fixedChromeMeasureFrame = 0;
function updateFixedChromeMetrics() {
    fixedChromeMeasureFrame = 0;
    if (pageHeader) document.documentElement.style.setProperty('--header-height', pageHeader.offsetHeight + 'px');
    if (cookieNoticeElement) document.documentElement.style.setProperty('--cookie-notice-height', cookieNoticeElement.offsetHeight + 'px');
}
function requestFixedChromeMetrics() {
    if (!fixedChromeMeasureFrame) fixedChromeMeasureFrame = requestAnimationFrame(updateFixedChromeMetrics);
}
let fixedChromeObserver = null;
try {
    if (typeof ResizeObserver === 'function') {
        fixedChromeObserver = new ResizeObserver(requestFixedChromeMetrics);
        [pageHeader, cookieNoticeElement].filter(Boolean).forEach(element => fixedChromeObserver.observe(element, {box: 'border-box'}));
    }
} catch (_) {
    fixedChromeObserver?.disconnect();
    fixedChromeObserver = null;
}
updateFixedChromeMetrics();
if (!fixedChromeObserver) {
    window.addEventListener('scroll', requestFixedChromeMetrics, {passive: true});
    window.addEventListener('resize', requestFixedChromeMetrics, {passive: true});
    window.addEventListener('load', requestFixedChromeMetrics, {once: true});
}

if (burgerMenu && navMenu) {
    burgerMenu.addEventListener('click', function() {
        closeMessengerWidget();
        if (navMenu.classList.contains('active')) closeHistoryLayer('menu');
        else openHistoryLayer('menu');
    });
    
    document.addEventListener('keydown', event => {
        if (event.key !== 'Tab' || event.defaultPrevented || !navMenu.classList.contains('active')) return;
        const items = [burgerMenu, ...navMenu.querySelectorAll('a[href], button:not([disabled])')]
            .filter(item => item.tabIndex >= 0 && item.getClientRects().length && getComputedStyle(item).visibility === 'visible');
        if (!items.length) return;
        const current = items.indexOf(document.activeElement);
        const direction = event.shiftKey ? -1 : 1;
        const next = current === -1 ? (event.shiftKey ? items.length - 1 : 0)
            : (current + direction + items.length) % items.length;
        event.preventDefault();
        items[next].focus();
    });

    document.querySelectorAll('.nav-link, .header-messenger').forEach(link => {
        link.addEventListener('click', () => {
            closeMessengerWidget();
            closeHistoryLayer('menu');
        });
    });
}
// AUXILIARY LAYERS END

// Carry campaign attribution through the site's own page links, keeping canonical URLs clean.
const campaignParameters = new URLSearchParams(window.location.search);
const campaignKeys = [...new Set(campaignParameters.keys())].filter(key => /^utm_[a-z0-9_]{1,40}$/i.test(key) || key === 'yclid');
const landingPaths = new Set(['/', '/index.php', '/avtovykup-v-spb/', ...<?= json_encode(array_map(static fn($slug) => '/' . $slug . '/', array_merge($serviceSlugs, $campaignSlugs)), JSON_UNESCAPED_SLASHES) ?>]);
document.querySelectorAll('a[href^="/"]').forEach(link => {
    const url = new URL(link.getAttribute('href'), window.location.origin);
    if (url.origin !== window.location.origin || !landingPaths.has(url.pathname)) return;
    campaignKeys.forEach(key => {
        const value = campaignParameters.get(key);
        if (value !== null && value.length <= 2048) url.searchParams.set(key, value);
    });
    link.href = url.pathname + url.search + url.hash;
});

// ============================================
// Keep the menu from locking the desktop after device rotation.
window.addEventListener('resize', () => {
    if (window.innerWidth > 1280 && navMenu?.classList.contains('active')) {
        burgerMenu.click();
    }
});
document.addEventListener('keydown', event => {
    if (event.key !== 'Escape') return;
    const activeLayer = getTopHistoryLayer();
    if (activeLayer) { event.preventDefault(); closeHistoryLayer(activeLayer); return; }
    if (messengerWidgetToggle?.getAttribute('aria-expanded') === 'true') { closeMessengerWidget(true); return; }
    if (navMenu?.classList.contains('active')) burgerMenu.click();
});
// A key survives an uncertain response. Rotate only after acceptance, never on
// a network error, so a normal retry can return the existing saved lead.
function ensureLeadSubmissionId(form, rotate = false) {
    let input = form.querySelector('input[name="submission_id"]');
    if (!input) {
        input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'submission_id';
        form.appendChild(input);
    }
    if (rotate || !/^[a-f0-9]{32}$/.test(input.value)) {
        try {
            const bytes = new Uint8Array(16);
            crypto.getRandomValues(bytes);
            input.value = Array.from(bytes, byte => byte.toString(16).padStart(2, '0')).join('');
            input.defaultValue = input.value;
        } catch (_) { /* Existing server-rendered keys remain usable. */ }
    }
    return input.value;
}
const acknowledgedLeadGoals = new Set();
function firstLeadAcknowledgement(result, form) {
    const key = result.order_id ? 'order:' + result.order_id : form.id + ':' + ensureLeadSubmissionId(form);
    if (acknowledgedLeadGoals.has(key)) return false;
    acknowledgedLeadGoals.add(key);
    return true;
}
// ОТПРАВКА ФОРМЫ (ОСНОВНАЯ)
// ============================================
document.getElementById('orderForm')?.addEventListener('submit', async function(e) {
    e.preventDefault();
    if (this.dataset.submitting === 'true' || !this.reportValidity()) return;
    const phone = completePhoneNumber(this.elements.phone.value);
    if (!phone) return;
    this.dataset.submitting = 'true';
    
    ensureLeadSubmissionId(this);
    const formData = new FormData(this);
    formData.set('phone', phone);
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    
    // Отправляем цель начала заполнения формы
    sendMetricaGoal('form_start', {
        form_type: 'main_order',
        has_photos: selectedFiles.length > 0
    });
    
    submitBtn.innerHTML = '<i aria-hidden="true" class="fas fa-spinner fa-spin"></i> Отправка...';
    submitBtn.disabled = true;
    
    let acceptedResponse = false;
    try {
        const response = await fetch('', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success === true && result.accepted !== false) {
            acceptedResponse = true;
            // A completed request consumes the automatic callback for this visit.
            rememberCallbackShown();
            if (firstLeadAcknowledgement(result, this)) {
            // ✅ ОТПРАВКА ЦЕЛИ В МЕТРИКУ (ВАШ ИДЕНТИФИКАТОР 3331212)
            sendMetricaGoal('3331212', {
                form_type: 'main_order',
                car_brand: document.querySelector('input[name="car_brand"]')?.value || 'не указано',
                desired_price: document.querySelector('input[name="desired_price"]')?.value || 'не указано',
                photos_count: selectedFiles.length
            });
            
            // Также отправляем дополнительную цель для отслеживания
            sendMetricaGoal('form_success', {
                order_id: result.order_id || 'unknown'
            });
            }
            
            this.reset();
            ensureLeadSubmissionId(this, true);
            selectedFiles = [];
            renderAllThumbnails();
            photoCounter.style.display = 'none';
            
            closeModal('estimate');
            openModal('success');
        } else {
            alert(result.message || 'Ошибка отправки');
            // Отправляем цель ошибки
            sendMetricaGoal('form_error', {
                error_message: result.message
            });
        }
    } catch (error) {
        if (acceptedResponse) {
            alert('Заявка принята');
            return;
        }
        console.error('Не удалось получить подтверждение заявки');
        alert('Не удалось получить подтверждение от сайта. Заявка могла сохраниться; данные формы оставлены.');
        sendMetricaGoal('form_error', {
            error_message: 'confirmation_unavailable'
        });
    } finally {
        delete this.dataset.submitting;
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
        checkFormValidity();
    }
});

// ============================================
// ОТПРАВКА ФОРМЫ ЗВОНКА (ОТДЕЛЬНО)
// ============================================
document.getElementById('callbackForm')?.addEventListener('submit', async function(e) {
    e.preventDefault();
    if (this.dataset.submitting === 'true' || !this.reportValidity()) return;
    const phone = completePhoneNumber(this.elements.phone.value);
    if (!phone) return;
    this.dataset.submitting = 'true';
    
    ensureLeadSubmissionId(this);
    const formData = new FormData(this);
    formData.set('phone', phone);
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    
    // Отправляем цель начала заполнения формы звонка
    sendMetricaGoal('callback_start');
    
    submitBtn.innerHTML = '<i aria-hidden="true" class="fas fa-spinner fa-spin"></i> Отправка...';
    submitBtn.disabled = true;
    
    let acceptedResponse = false;
    try {
        const response = await fetch('', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success === true && result.accepted !== false) {
            acceptedResponse = true;
            rememberCallbackShown();
            if (firstLeadAcknowledgement(result, this)) {
            // ✅ ОТПРАВКА ЦЕЛИ ЗВОНКА (тоже используем 3331212 или отдельную цель)
            sendMetricaGoal('3331212', {
                form_type: 'callback', order_id: result.order_id || 'unknown'
            });
            
            // Отдельная цель для звонков
            sendMetricaGoal('callback_success', {order_id: result.order_id || 'unknown'});
            }
            
            closeModal('callback');
            openModal('success');
            this.reset();
            ensureLeadSubmissionId(this, true);
            checkCallbackFormValidity();
        } else {
            alert(result.message || 'Ошибка отправки');
            sendMetricaGoal('callback_error', {
                error_message: result.message
            });
        }
    } catch (error) {
        if (acceptedResponse) {
            alert('Заявка принята');
            return;
        }
        console.error('Не удалось получить подтверждение заявки');
        alert('Не удалось получить подтверждение от сайта. Заявка могла сохраниться; данные формы оставлены.');
        sendMetricaGoal('callback_error', {
            error_message: 'confirmation_unavailable'
        });
    } finally {
        delete this.dataset.submitting;
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
        checkCallbackFormValidity();
    }
});

// ============================================
// ОТСЛЕЖИВАНИЕ КЛИКОВ ПО КНОПКАМ
// ============================================
document.querySelectorAll('.btn-primary, .btn-secondary').forEach(btn => {
    btn.addEventListener('click', function(e) {
        const buttonText = this.innerText.trim();
        const buttonClass = this.className;
        
        sendMetricaGoal('button_click', {
            button_text: buttonText.substring(0, 50),
            button_class: buttonClass,
            button_href: this.href || 'none'
        });
    });
});

// ============================================
// ОТСЛЕЖИВАНИЕ КЛИКОВ ПО КАРТОЧКАМ КЕЙСОВ
// ============================================
document.querySelectorAll('.case-card').forEach((card, index) => {
    card.addEventListener('click', function() {
        const title = this.querySelector('.case-title')?.innerText || 'unknown';
        const price = this.querySelector('.case-price')?.innerText || '0';
        
        sendMetricaGoal('case_click', {
            case_title: title,
            case_price: price,
            case_index: index
        });
    });
});

// ============================================
// ОТСЛЕЖИВАНИЕ КЛИКОВ ПО ТЕЛЕФОНУ
// ============================================
document.querySelectorAll('a[href^="tel:"]').forEach(phoneLink => {
    phoneLink.addEventListener('click', function() {
        sendMetricaGoal('phone_click', {
            phone_number: this.href.replace('tel:', '')
        });
    });
});

// ============================================
// ОТСЛЕЖИВАНИЕ КЛИКОВ ПО МЕССЕНДЖЕРАМ
// ============================================
document.querySelectorAll('a[href*="wa.me"], a[href*="t.me"], a[href*="max.ru"]').forEach(socialLink => {
    socialLink.addEventListener('click', function() {
        const network = this.href.includes('wa.me') ? 'whatsapp'
            : this.href.includes('max.ru') ? 'max' : 'telegram';
        sendMetricaGoal('social_click', {
            network,
            url: this.href
        });
    });
});

// ============================================
// FOOTER LINK GROUPS
(() => {
    const groups = document.querySelectorAll('.footer-link-group');
    const mobile = matchMedia('(max-width: 768px)');
    function syncFooterGroups() {
        groups.forEach(group => {
            const summary = group.querySelector('summary');
            if (mobile.matches && group.contains(document.activeElement) && document.activeElement !== summary) {
                summary.focus({preventScroll: true});
            }
            group.open = !mobile.matches;
            summary.tabIndex = mobile.matches ? 0 : -1;
        });
    }
    groups.forEach(group => group.querySelector('summary').addEventListener('click', event => {
        if (!mobile.matches) event.preventDefault();
    }));
    syncFooterGroups();
    mobile.addEventListener('change', syncFooterGroups);
})();

// FAQ АККОРДЕОН
// ============================================
document.querySelectorAll('.faq-question').forEach(question => {
    question.addEventListener('keydown', event => {
        if (event.key === 'Enter' || event.key === ' ') { event.preventDefault(); question.click(); }
    });
    question.addEventListener('click', function() {
        const item = this.closest('.faq-item');
        const wasActive = item.classList.contains('active');
        item.classList.toggle('active');
        this.setAttribute('aria-expanded', String(item.classList.contains('active')));
        
        // Отправляем событие открытия FAQ
        if (!wasActive) {
            const questionText = this.querySelector('h3')?.innerText || 'unknown';
            sendMetricaGoal('faq_open', {
                question: questionText.substring(0, 50)
            });
        }
    });
});

// ============================================
// SEO ТЕКСТ
// ============================================
function toggleSeoText() {
    const seoContent = document.getElementById('seoContent');
    const seoToggle = document.getElementById('seoToggle');
    const toggleSpan = seoToggle.querySelector('span');
    const toggleIcon = seoToggle.querySelector('i');
    
    seoContent.classList.toggle('expanded');
    seoToggle.classList.toggle('active');
    seoToggle.setAttribute('aria-expanded', String(seoContent.classList.contains('expanded')));
    
    // Отправляем событие
    sendMetricaGoal('seo_toggle', {
        action: seoContent.classList.contains('expanded') ? 'expand' : 'collapse'
    });
    
    if (seoContent.classList.contains('expanded')) {
        toggleSpan.textContent = 'Свернуть';
        toggleIcon.classList.remove('fa-chevron-down');
        toggleIcon.classList.add('fa-chevron-up');
    } else {
        toggleSpan.textContent = 'Читать далее';
        toggleIcon.classList.remove('fa-chevron-up');
        toggleIcon.classList.add('fa-chevron-down');
    }
}

// ============================================
// МОДАЛКИ
// ============================================
document.addEventListener('keydown', event => {
    if (event.key !== 'Tab') return;
    const activeType = getTopModalType();
    const modal = activeType ? document.getElementById(activeType + 'Modal') : null;
    if (!modal) return;
    const items = [...modal.querySelectorAll('button:not([disabled]), a[href], input:not([type=hidden]):not([disabled]), select, textarea, [tabindex="0"]')].filter(el => el.offsetParent !== null);
    const first = items[0], last = items[items.length - 1];
    if (!first) return;
    if (event.shiftKey && (document.activeElement === first || !modal.contains(document.activeElement))) { event.preventDefault(); last.focus(); }
    else if (!event.shiftKey && (document.activeElement === last || !modal.contains(document.activeElement))) { event.preventDefault(); first.focus(); }
});
const modalReturnFocus = new WeakMap();
// Informational notice: acknowledgement is shared by all pages of this site.
// It does not change the existing analytics integrations or form consent.
// COOKIE HISTORY START
(() => {
    const notice = document.getElementById('cookieNotice');
    const accept = document.getElementById('cookieNoticeAccept');
    const infoLink = document.getElementById('cookieInfoLink');
    const storageKey = 'avtokai_cookie_notice_v1';
    const lifetime = 365 * 24 * 60 * 60 * 1000;
    function isAcknowledged() {
        for (const storageName of ['localStorage', 'sessionStorage']) {
            try {
                const value = JSON.parse(window[storageName].getItem(storageKey) || 'null');
                if (value?.version === 1 && Number.isFinite(value.expiresAt) && value.expiresAt > Date.now()
                    && value.expiresAt <= Date.now() + lifetime) return true;
            } catch (_) { /* Storage may be disabled; the notice still works on this page. */ }
        }
        return false;
    }
    function show() {
        notice.hidden = false;
        document.body.classList.add('cookie-notice-open');
        requestFixedChromeMetrics();
    }
    function hide() {
        notice.hidden = true;
        document.body.classList.remove('cookie-notice-open');
        requestFixedChromeMetrics();
    }
    accept.addEventListener('click', () => {
        const value = JSON.stringify({version: 1, expiresAt: Date.now() + lifetime});
        for (const storageName of ['localStorage', 'sessionStorage']) {
            try { window[storageName].setItem(storageKey, value); } catch (_) {}
        }
        const hadFocus = notice.contains(document.activeElement);
        closeHistoryLayer('cookie');
        if (hadFocus) document.querySelector('#header .logo-wrapper')?.focus({preventScroll: true});
    });
    infoLink.addEventListener('click', () => { openHistoryLayer('cookie'); accept.focus({preventScroll: true}); });
    window.addEventListener('storage', event => {
        if (event.key === storageKey && isAcknowledged() && !notice.contains(document.activeElement)) closeHistoryLayer('cookie');
    });
    popupHistoryAdapters.set('cookie', {show, hide, available: () => !!notice});
    if (!isAcknowledged()) queueMicrotask(() => {
        syncModalHistory();
        if (!modalOpenTypes.length) openHistoryLayer('cookie');
    });
})();
// COOKIE HISTORY END
const estimateForm = document.getElementById('form');
const estimateFormHost = document.getElementById('estimateFormHost');
const estimateFormPlaceholder = document.createElement('div');
estimateFormPlaceholder.setAttribute('aria-hidden', 'true');
<?php if ($isPhoneHero): ?>
// PHONE HERO PORTAL START
// One real form: a noninteractive full preview at home, normal controls in the dialog.
const phoneHero = document.querySelector('.hero--sell');
const phoneHeroScene = document.getElementById('heroMobileScene');
const phoneHeroBackground = phoneHero.querySelector('.hero-background');
const phoneHeroTrigger = document.getElementById('phonePreviewTrigger');
<?php if ($isPortraitHero): ?>
const phoneHeroReturnTrigger = phoneHero.querySelector('.hero-buttons > .btn-secondary');
<?php endif; ?>
const phoneHeroModal = document.getElementById('estimateModal');
const phoneHeroShell = phoneHeroModal.querySelector('.estimate-dialog');
const phoneHeroMedia = matchMedia('(max-width: <?= $phoneHeroMobileMaxWidth ?>px)');
const phoneHeroReducedMotion = matchMedia('(prefers-reduced-motion: reduce)');
const phoneHeroBackgroundSlot = document.createComment('phone-hero-background-desktop');
const estimateDesktopSlot = document.createComment('estimate-form-desktop');
const estimateCurrentHome = document.createComment('estimate-form-current-home');
phoneHeroBackground.before(phoneHeroBackgroundSlot);
estimateForm.before(estimateDesktopSlot, estimateCurrentHome);
estimateFormPlaceholder.className = 'estimate-form-placeholder';
let phoneZoomAnimation = null;
let phoneZoomGeneration = 0;
let phoneZoomClosing = false;
let phoneZoomOrigin = null;
let phoneZoomOpeningStart = null;

function syncPhoneHeroAccess() {
    const preview = phoneHeroMedia.matches && estimateForm.parentElement === phoneHeroScene;
    estimateForm.inert = preview;
    if (preview) estimateForm.setAttribute('aria-hidden', 'true');
    else estimateForm.removeAttribute('aria-hidden');
    phoneHeroTrigger.tabIndex = phoneHeroMedia.matches ? 0 : -1;
}
function syncPhoneHeroHome() {
    estimateForm.querySelector('form').dispatchEvent(new Event('estimate-location-change'));
    if (phoneHeroMedia.matches) {
        phoneHeroScene.prepend(phoneHeroBackground);
        phoneHeroScene.append(estimateCurrentHome);
    } else {
        phoneHeroBackgroundSlot.after(phoneHeroBackground);
        estimateDesktopSlot.after(estimateCurrentHome);
    }
    // Breakpoint changes move the home marker, never a form owned by the dialog.
    estimateCurrentHome.after(estimateForm.parentElement === estimateFormHost ? estimateFormPlaceholder : estimateForm);
    syncPhoneHeroAccess();
}
function capturePhoneZoomTransform() {
    if (!phoneZoomAnimation || phoneZoomAnimation.playState === 'idle' || phoneZoomAnimation.playState === 'finished'
        || !phoneHeroShell.getClientRects().length) return null;
    const transform = window.getComputedStyle(phoneHeroShell).transform;
    return transform && transform !== 'none' ? transform : null;
}
function stopPhoneZoomAnimation() {
    phoneZoomGeneration += 1;
    if (phoneZoomAnimation) {
        phoneZoomAnimation.onfinish = null;
        phoneZoomAnimation.cancel();
        phoneZoomAnimation = null;
    }
}
function phoneOriginRect() {
    if (!phoneHeroMedia.matches) return null;
    const rect = phoneHeroTrigger.getBoundingClientRect();
    return rect.width > 0 && rect.height > 0 && rect.right > 0 && rect.left < window.innerWidth
        && rect.bottom > 0 && rect.top < window.innerHeight ? rect : null;
}
function phoneZoomTransform(origin) {
    const target = phoneHeroShell.getBoundingClientRect();
    if (!origin || !target.width || !target.height) return null;
    return 'translate(' + (origin.left - target.left) + 'px,' + (origin.top - target.top) + 'px) scale('
        + (origin.width / target.width) + ',' + (origin.height / target.height) + ')';
}
function focusPhoneEstimateReturn() {
    queueMicrotask(() => {
        // A newly opened policy, success notice or reopened form owns focus.
        if (phoneZoomClosing || phoneHeroModal.classList.contains('active') || document.querySelector('.modal.active, .nav-menu.active')) return;
        let target = modalReturnFocus.get(phoneHeroModal);
        if (!target || target === document.body || !target.getClientRects().length || (estimateForm.contains(target) && estimateForm.inert)) {
            target = phoneHeroMedia.matches ? <?= $isPortraitHero ? 'phoneHeroReturnTrigger' : 'phoneHeroTrigger' ?> : estimateForm.querySelector('[name="name"]');
        }
        target?.focus({preventScroll: true});
    });
}
function finishPhoneEstimateClose(generation) {
    if (generation !== phoneZoomGeneration || !phoneZoomClosing || phoneHeroModal.classList.contains('active')) return;
    stopPhoneZoomAnimation();
    phoneZoomClosing = false;
    phoneHeroModal.classList.remove('phone-zoom-closing');
    if (estimateForm.parentElement === estimateFormHost) {
        if (estimateFormPlaceholder.parentElement) estimateFormPlaceholder.replaceWith(estimateForm);
        else estimateCurrentHome.after(estimateForm);
    }
    syncPhoneHeroHome();
    document.body.style.overflow = document.querySelector('.modal.active, .nav-menu.active') ? 'hidden' : '';
    focusPhoneEstimateReturn();
}
function preparePhoneEstimate(modal) {
    // Reopening continues from the visible frame before cancelling the old exit.
    phoneZoomOpeningStart = capturePhoneZoomTransform();
    stopPhoneZoomAnimation();
    phoneZoomClosing = false;
    modal.classList.remove('phone-zoom-closing');
    modal.inert = false;
    modal.removeAttribute('aria-hidden');
    phoneZoomOrigin = phoneOriginRect();
    if (estimateForm.parentElement !== estimateFormHost) {
        estimateFormPlaceholder.style.height = estimateForm.offsetHeight + 'px';
        estimateForm.before(estimateFormPlaceholder);
        estimateFormHost.append(estimateForm);
    }
    syncPhoneHeroAccess();
}
function animatePhoneEstimateOpen() {
    const transform = phoneZoomOpeningStart || phoneZoomTransform(phoneZoomOrigin);
    phoneZoomOpeningStart = null;
    if (!transform || phoneHeroReducedMotion.matches || typeof phoneHeroShell.animate !== 'function') return;
    const generation = phoneZoomGeneration;
    try {
        phoneZoomAnimation = phoneHeroShell.animate([{transform}, {transform: 'none'}], {
            duration: 320, easing: 'cubic-bezier(.2,.8,.2,1)', fill: 'both'
        });
    } catch (_) { phoneZoomAnimation = null; return; }
    phoneZoomAnimation.finished?.catch(() => {});
    phoneZoomAnimation.onfinish = () => {
        if (generation === phoneZoomGeneration) stopPhoneZoomAnimation();
    };
}
function beginPhoneEstimateClose(modal) {
    const startTransform = capturePhoneZoomTransform() || 'none';
    stopPhoneZoomAnimation();
    phoneZoomClosing = true;
    const generation = phoneZoomGeneration;
    modal.inert = true;
    modal.setAttribute('aria-hidden', 'true');
    const origin = phoneOriginRect();
    const transform = phoneZoomTransform(origin);
    if (!transform || phoneHeroReducedMotion.matches || typeof phoneHeroShell.animate !== 'function') {
        // Finish after hideModal has removed the logical active class.
        queueMicrotask(() => finishPhoneEstimateClose(generation));
        return;
    }
    modal.classList.add('phone-zoom-closing');
    try {
        phoneZoomAnimation = phoneHeroShell.animate([{transform: startTransform}, {transform}], {
            duration: 280, easing: 'cubic-bezier(.4,0,.2,1)', fill: 'both'
        });
    } catch (_) {
        phoneZoomAnimation = null;
        queueMicrotask(() => finishPhoneEstimateClose(generation));
        return;
    }
    phoneZoomAnimation.finished?.catch(() => {});
    phoneZoomAnimation.onfinish = () => finishPhoneEstimateClose(generation);
}
function settlePhoneZoomForViewport() {
    if (phoneZoomClosing) finishPhoneEstimateClose(phoneZoomGeneration);
    else stopPhoneZoomAnimation();
    syncPhoneHeroHome();
}
phoneHeroMedia.addEventListener('change', settlePhoneZoomForViewport);
phoneHeroReducedMotion.addEventListener('change', () => {
    if (phoneHeroReducedMotion.matches) settlePhoneZoomForViewport();
});
window.addEventListener('resize', settlePhoneZoomForViewport, {passive: true});
window.visualViewport?.addEventListener('resize', settlePhoneZoomForViewport, {passive: true});
window.addEventListener('scroll', () => {
    if (phoneZoomClosing) finishPhoneEstimateClose(phoneZoomGeneration);
}, {passive: true});
syncPhoneHeroHome();
// PHONE HERO PORTAL END
<?php endif; ?>
// MODAL HISTORY START
// A same-URL entry lets browser/Android Back dismiss the top dialog first.
// Keep unrelated history state and let normal navigation work once dialogs close.
const modalHistoryKey = '__avtokaiModalV1';
const modalHistoryPage = window.location.pathname + window.location.search;
const modalHistoryDialogs = new Set(['estimate', 'callback', 'success', 'policy', 'agreement']);
const modalHistoryTypes = new Set([...modalHistoryDialogs, 'menu', 'messengers', 'condition', 'cookie']);
function modalHistoryState() {
    try { return window.history?.state; } catch (_) { return null; }
}
function readModalHistory(state) {
    const entry = state && typeof state === 'object' ? state[modalHistoryKey] : null;
    return entry?.version === 1 && entry.page === modalHistoryPage && typeof entry.token === 'string'
        && Array.isArray(entry.stack) && entry.stack.length > 0
        && entry.stack.every(type => modalHistoryTypes.has(type))
        && new Set(entry.stack).size === entry.stack.length ? entry : null;
}
const initialModalHistory = readModalHistory(modalHistoryState());
const modalHistoryToken = initialModalHistory?.token || Date.now().toString(36) + Math.random().toString(36).slice(2);
let modalOpenTypes = [];
let modalHistoryPending = false;
let modalHistoryEnabled = true;
let modalHistorySyncing = false;
let modalCloseWatcher = null;
const modalHistoryActions = [];

function getTopModalType() {
    return modalOpenTypes.slice().reverse().find(type => modalHistoryDialogs.has(type));
}
function getTopHistoryLayer() {
    return modalOpenTypes[modalOpenTypes.length - 1];
}

function showModal(type) {
    const adapter = popupHistoryAdapters.get(type);
    if (adapter) { if (adapter.available()) adapter.show(); return; }
    const modal = document.getElementById(type + 'Modal');
    if (modal && !modal.classList.contains('active')) {
        modalReturnFocus.set(modal, document.activeElement);
        if (type === 'estimate') {
            estimateForm.querySelector('form').dispatchEvent(new Event('estimate-location-change'));
<?php if ($isPhoneHero): ?>
            preparePhoneEstimate(modal);
<?php else: ?>
            estimateFormPlaceholder.style.height = estimateForm.offsetHeight + 'px';
            estimateForm.before(estimateFormPlaceholder);
            estimateFormHost.append(estimateForm);
<?php endif; ?>
            estimateFormHost.scrollTop = 0;
            document.body.classList.add('estimate-open');
        }
        modal.classList.add('active');
        if (type === 'callback') rememberCallbackShown();
        const initialFocus = modal.querySelector('[data-modal-initial-focus]') || modal.querySelector('input:not([type=hidden]):not([tabindex="-1"]), button, a[href]');
        initialFocus?.focus({preventScroll: true});
        document.body.style.overflow = 'hidden';
<?php if ($isPhoneHero): ?>
        if (type === 'estimate') animatePhoneEstimateOpen();
<?php endif; ?>
        
        // Отправляем событие открытия модалки
        sendMetricaGoal('modal_open', {
            modal_type: type
        });
    }
}

function hideModal(type) {
    const adapter = popupHistoryAdapters.get(type);
    if (adapter) { adapter.hide(); return; }
    const modal = document.getElementById(type + 'Modal');
    if (modal && modal.classList.contains('active')) {
        if (type === 'estimate') {
            estimateForm.querySelector('form').dispatchEvent(new Event('estimate-location-change'));
<?php if ($isPhoneHero): ?>
            beginPhoneEstimateClose(modal);
<?php else: ?>
            estimateFormPlaceholder.replaceWith(estimateForm);
<?php endif; ?>
            document.body.classList.remove('estimate-open');
        }
        modal.classList.remove('active');
        modal.style.zIndex = '';
<?php if ($isPhoneHero): ?>
        document.body.style.overflow = phoneZoomClosing || document.querySelector('.modal.active, .nav-menu.active') ? 'hidden' : '';
        if (type !== 'estimate') {
            const returnFocus = modalReturnFocus.get(modal);
            if (returnFocus && (!returnFocus.getClientRects().length || (estimateForm.contains(returnFocus) && estimateForm.inert))) {
                <?= $isPortraitHero ? 'phoneHeroReturnTrigger' : 'phoneHeroTrigger' ?>.focus({preventScroll: true});
            } else returnFocus?.focus({preventScroll: true});
        }
<?php else: ?>
        document.body.style.overflow = document.querySelector('.modal.active, .nav-menu.active') ? 'hidden' : '';
        modalReturnFocus.get(modal)?.focus({preventScroll: true});
<?php endif; ?>
        
        // Отправляем событие закрытия модалки
        sendMetricaGoal('modal_close', {
            modal_type: type
        });
    }
}

function syncModalStack(stack) {
    modalHistorySyncing = true;
    let shared = 0;
    while (shared < modalOpenTypes.length && shared < stack.length && modalOpenTypes[shared] === stack[shared]) shared += 1;
    for (let index = modalOpenTypes.length - 1; index >= shared; index -= 1) hideModal(modalOpenTypes[index]);
    for (let index = shared; index < stack.length; index += 1) showModal(stack[index]);
    // Legal dialogs and asynchronous success notices follow opening order,
    // including above the estimate form's detached dropdown (z-index 2100).
    stack.filter(type => modalHistoryDialogs.has(type)).forEach((type, index) => { document.getElementById(type + 'Modal').style.zIndex = String(2000 + index * 200); });
    modalOpenTypes = stack.slice();
    modalHistorySyncing = false;
    updateModalCloseWatcher();
    queueMicrotask(requestLeadFormVisibility);
}

function openModal(type) {
    if (!modalHistoryDialogs.has(type)) return;
    closeMessengerWidget();
    closeHistoryLayer('menu');
    closeHistoryLayer('condition');
    openHistoryLayer(type);
}
function closeModal(type) {
    closeHistoryLayer(type);
}

function openHistoryLayer(type) {
    const available = modalHistoryDialogs.has(type) ? !!document.getElementById(type + 'Modal') : popupHistoryAdapters.get(type)?.available();
    if (!modalHistoryTypes.has(type) || !available || modalHistorySyncing) return;
    if (modalHistoryPending) { modalHistoryActions.push({open: type}); return; }
    if (modalOpenTypes.includes(type)) return;
    if (type !== 'cookie' && modalOpenTypes.includes('cookie')) {
        // The banner becomes invisible under other overlays. Dismiss it without
        // acknowledgement so Back never encounters a hidden banner entry.
        closeHistoryLayer('cookie');
        if (modalHistoryPending) { modalHistoryActions.push({open: type}); return; }
    }
    if (type === 'cookie' && modalOpenTypes.length) return;
    const stack = [...modalOpenTypes, type];
    const state = modalHistoryState();
    const current = readModalHistory(state);
    const previousState = current?.token === modalHistoryToken ? current.previousState : state;
    const nextState = state && typeof state === 'object' && !Array.isArray(state) ? {...state} : {};
    nextState[modalHistoryKey] = {version: 1, page: modalHistoryPage, token: modalHistoryToken, stack, previousState};
    if (modalHistoryEnabled) {
        try {
            if (typeof window.history?.pushState !== 'function') throw new Error('History unavailable');
            window.history.pushState(nextState, '', window.location.href);
        } catch (_) {
            // Never claim multiple entries after a transient first push failure.
            modalHistoryEnabled = false;
        }
    }
    syncModalStack(stack);
}

function closeHistoryLayer(type) {
    if (modalHistorySyncing) return;
    if (modalHistoryPending) { modalHistoryActions.push({close: type}); return; }
    const index = modalOpenTypes.indexOf(type);
    if (index === -1) return;
    const current = readModalHistory(modalHistoryState());
    const ownsEntry = current?.token === modalHistoryToken
        && current.stack.length <= modalOpenTypes.length
        && current.stack.every((item, position) => item === modalOpenTypes[position]);
    const removed = ownsEntry ? Math.max(0, current.stack.length - index) : 0;
    syncModalStack(modalOpenTypes.slice(0, index));
    if (removed > 0) {
        // Traversal is asynchronous. A form's close→success transition must wait
        // before pushing its next entry, otherwise Back could remove that dialog.
        modalHistoryPending = true;
        updateModalCloseWatcher();
        try { window.history.go(-removed); }
        catch (_) {
            modalHistoryPending = false;
            // A restricted browser must not leave future opens waiting forever.
            try {
                const state = modalOpenTypes.length ? {...modalHistoryState(), [modalHistoryKey]: {...current, stack: modalOpenTypes.slice()}} : current.previousState;
                window.history.replaceState(state, '', window.location.href);
            } catch (_) {}
            updateModalCloseWatcher();
        }
    }
}

function syncModalHistory() {
    const current = readModalHistory(modalHistoryState());
    modalHistoryPending = false;
    syncModalStack(current?.token === modalHistoryToken ? current.stack : []);
    // A restored mobile menu or offscreen select may no longer be usable after
    // resizing/scrolling. Consume its own entry without displaying a dead layer.
    const unavailable = modalOpenTypes.find(type => {
        const adapter = popupHistoryAdapters.get(type);
        return adapter && !adapter.available();
    });
    if (unavailable) closeHistoryLayer(unavailable);
    while (!modalHistoryPending && modalHistoryActions.length) {
        const action = modalHistoryActions.shift();
        if (action.open) openHistoryLayer(action.open);
        else if (action.close) closeHistoryLayer(action.close);
        else action.after();
    }
}

function afterPopupHistory(callback) {
    // Native scroll restoration happens after popstate dispatch. Run section
    // navigation in the next task so dismissing the menu cannot undo the scroll.
    const after = () => setTimeout(callback, 0);
    if (modalHistoryPending) modalHistoryActions.push({after});
    else after();
}

function updateModalCloseWatcher() {
    if (!modalOpenTypes.length || modalHistoryPending) {
        modalCloseWatcher?.destroy();
        modalCloseWatcher = null;
        return;
    }
    if (modalCloseWatcher || typeof window.CloseWatcher !== 'function') return;
    try {
        // Native Android Back works even for automatically shown overlays,
        // whose unactivated pushState entries Chromium may skip.
        modalCloseWatcher = new window.CloseWatcher();
        modalCloseWatcher.addEventListener('close', () => {
            modalCloseWatcher = null;
            const top = getTopHistoryLayer();
            if (top) closeHistoryLayer(top);
        });
    } catch (_) { /* History remains the fallback on browsers without CloseWatcher. */ }
}
window.addEventListener('popstate', syncModalHistory);
// A reload on a modal entry and a restored page retain the same Back behavior.
window.addEventListener('pageshow', syncModalHistory);

function openLinkedEstimate() {
    if (window.location.hash === '#form' && estimateForm.inert && !getTopModalType()) {
        openModal('estimate');
    }
}
window.addEventListener('hashchange', openLinkedEstimate);
window.addEventListener('pageshow', event => {
    if (!event.persisted) openLinkedEstimate();
});
// MODAL HISTORY END

window.addEventListener('click', function(e) {
    if (e.target.classList.contains('modal')) {
        const modalId = e.target.id;
        const modalType = modalId.replace('Modal', '');
        closeModal(modalType);
        
        sendMetricaGoal('modal_close', {
            modal_type: modalType,
            method: 'outside_click'
        });
    }
});

// ============================================
// ПЛАВНАЯ ПРОКРУТКА ДЛЯ ЯКОРЕЙ
// ============================================
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        
        const targetId = this.getAttribute('href');
        if (targetId === '#') return;
        if (targetId === '#form' && estimateForm.inert) {
            openModal('estimate');
            return;
        }
        
        const targetElement = document.querySelector(targetId);
        if (targetElement) {
            const headerHeight = document.getElementById('header').offsetHeight;
            const targetPosition = targetElement.getBoundingClientRect().top + window.pageYOffset - headerHeight - 12;
            
            afterPopupHistory(() => {
                if (e.detail === 0) {
                    const destination = targetElement.querySelector('h1, h2, h3') || targetElement;
                    if (!destination.hasAttribute('tabindex')) destination.tabIndex = -1;
                    destination.focus({preventScroll: true});
                }
                const behavior = matchMedia('(prefers-reduced-motion: reduce)').matches ? 'instant' : 'smooth';
                window.scrollTo({top: targetPosition, behavior});
            });
            
            // Отправляем событие навигации
            sendMetricaGoal('navigation_click', {
                target: targetId,
                link_text: this.innerText.substring(0, 30)
            });
        }
    });
});

// ============================================
// AUTO CALLBACK: EXIT INTENT OR 70% SCROLL
// ============================================
// Floating controls and the cookie notice must not cover the mobile estimate form.
const visibleLeadForms = new Set();
let leadFormObserver = null;
let leadFormVisibilityFrame = 0;
function syncLeadFormVisibility() {
    leadFormVisibilityFrame = 0;
    const height = document.documentElement.clientHeight || window.innerHeight;
    const width = document.documentElement.clientWidth || window.innerWidth;
    visibleLeadForms.clear();
    document.querySelectorAll('#form').forEach(form => {
        const rect = form.getBoundingClientRect();
        if (rect.width > 0 && rect.height > 0 && rect.bottom > 0 && rect.top < height && rect.right > 0 && rect.left < width) visibleLeadForms.add(form);
    });
    document.body.classList.toggle('form-in-view', visibleLeadForms.size > 0);
}
function requestLeadFormVisibility() {
    if (!leadFormObserver && !leadFormVisibilityFrame) leadFormVisibilityFrame = requestAnimationFrame(syncLeadFormVisibility);
}
try {
    if (typeof IntersectionObserver === 'function') {
        leadFormObserver = new IntersectionObserver(entries => {
            entries.forEach(entry => entry.isIntersecting ? visibleLeadForms.add(entry.target) : visibleLeadForms.delete(entry.target));
            document.body.classList.toggle('form-in-view', visibleLeadForms.size > 0);
        }, {threshold: 0});
        document.querySelectorAll('#form').forEach(form => leadFormObserver.observe(form));
    }
} catch (_) {
    leadFormObserver?.disconnect();
    leadFormObserver = null;
}
if (!leadFormObserver) {
    syncLeadFormVisibility();
    window.addEventListener('scroll', requestLeadFormVisibility, {passive: true});
    window.addEventListener('resize', requestLeadFormVisibility, {passive: true});
    window.addEventListener('load', requestLeadFormVisibility, {once: true});
    window.addEventListener('pageshow', requestLeadFormVisibility);
    window.visualViewport?.addEventListener('resize', requestLeadFormVisibility, {passive: true});
}
// A session cookie shares one visit across pages, reloads and tabs.
const AUTO_CALLBACK_VISIT_COOKIE = 'avtokai_callback_visit_v1';
const autoCallbackPageStartedAt = Date.now();
function readAutoCallbackVisit() {
    try {
        const prefix = AUTO_CALLBACK_VISIT_COOKIE + '=';
        const entry = document.cookie.split(';').map(value => value.trim()).find(value => value.startsWith(prefix));
        if (!entry) return null;
        const visit = JSON.parse(decodeURIComponent(entry.slice(prefix.length)));
        if (!Number.isFinite(visit?.startedAt) || visit.startedAt <= 0 || visit.startedAt > Date.now()
            || typeof visit.shown !== 'boolean') return null;
        return {startedAt: visit.startedAt, shown: visit.shown};
    } catch (_) { return null; }
}
function saveAutoCallbackVisit(visit) {
    try {
        document.cookie = AUTO_CALLBACK_VISIT_COOKIE + '=' + encodeURIComponent(JSON.stringify(visit))
            + '; Path=/; SameSite=Lax' + (location.protocol === 'https:' ? '; Secure' : '');
        const saved = readAutoCallbackVisit();
        return saved?.startedAt === visit.startedAt && saved.shown === visit.shown;
    } catch (_) { return false; }
}
const autoCallbackVisit = readAutoCallbackVisit();
let autoCallbackShown = autoCallbackVisit?.shown === true;
let pendingExitIntent = null;
const autoCallbackVisitReady = (async () => {
    if (autoCallbackVisit || !navigator.locks?.request) return;
    try {
        await navigator.locks.request('avtokai-auto-callback-v1', {ifAvailable: true}, lock => {
            // Another tab may already have created or consumed this visit while we waited.
            if (!lock || readAutoCallbackVisit()) return;
            saveAutoCallbackVisit({startedAt: autoCallbackPageStartedAt, shown: autoCallbackShown});
        });
    } catch (_) { /* Without shared storage, only explicit manual openings are available. */ }
})();

function cancelPendingExitIntent() {
    if (pendingExitIntent !== null) {
        clearTimeout(pendingExitIntent);
        pendingExitIntent = null;
    }
}

function rememberCallbackShown() {
    autoCallbackShown = true;
    cancelPendingExitIntent();
    const visit = readAutoCallbackVisit() || {startedAt: autoCallbackPageStartedAt, shown: false};
    return saveAutoCallbackVisit({...visit, shown: true});
}

function autoCallbackBlocked() {
    return document.visibilityState !== 'visible'
        || document.querySelector('.modal.active, .nav-menu.active, #messengerWidgetToggle[aria-expanded="true"], form[data-submitting="true"]')
        || document.activeElement?.closest('form');
}

async function showAutoCallback(trigger) {
    await autoCallbackVisitReady;
    const modal = document.getElementById('callbackModal');
    if (autoCallbackShown || autoCallbackBlocked() || !modal || !navigator.locks?.request) return;
    try {
        // Claim the shared visit before opening, including across simultaneous tabs.
        await navigator.locks.request('avtokai-auto-callback-v1', {ifAvailable: true}, lock => {
            if (!lock || autoCallbackShown || autoCallbackBlocked()) return;
            const visit = readAutoCallbackVisit();
            if (!visit || visit.shown || (trigger === 'exit' && Date.now() - visit.startedAt < 5000)) return;
            if (!rememberCallbackShown()) return;
            openModal('callback');
            if (modal.classList.contains('active') && trigger === 'exit') sendMetricaGoal('exit_intent');
        });
    } catch (_) { /* Manual buttons still work when shared visit storage is unavailable. */ }
}

document.addEventListener('mouseleave', function(e) {
    const visit = readAutoCallbackVisit();
    if (e.clientY > 0 || !visit || visit.shown || Date.now() - visit.startedAt < 5000
        || autoCallbackShown || pendingExitIntent !== null
        || !matchMedia('(hover: hover)').matches || autoCallbackBlocked()) return;
    pendingExitIntent = setTimeout(() => {
        pendingExitIntent = null;
        showAutoCallback('exit');
    }, 500);
});
document.addEventListener('mouseenter', cancelPendingExitIntent);
document.addEventListener('mousemove', cancelPendingExitIntent, {passive: true});
document.addEventListener('visibilitychange', () => {
    if (document.visibilityState !== 'visible') cancelPendingExitIntent();
});
window.addEventListener('pagehide', cancelPendingExitIntent);

// ============================================
// ОТСЛЕЖИВАНИЕ ВРЕМЕНИ НА САЙТЕ
// ============================================
let timeOnSite = 0;
const timeOnSiteInterval = setInterval(() => {
    timeOnSite += 1;
    if (timeOnSite === 30) { // 30 секунд
        sendMetricaGoal('time_30s');
    } else if (timeOnSite === 60) { // 1 минута
        sendMetricaGoal('time_1m');
    } else if (timeOnSite === 120) { // 2 минуты
        sendMetricaGoal('time_2m');
    } else if (timeOnSite === 300) { // 5 минут
        sendMetricaGoal('time_5m');
    }
    if (timeOnSite >= 300) clearInterval(timeOnSiteInterval);
}, 1000);

// ============================================
// ОТСЛЕЖИВАНИЕ ГЛУБИНЫ ПРОКРУТКИ
// ============================================
let scrollDepth = {
    '25%': false,
    '50%': false,
    '75%': false,
    '100%': false
};

window.addEventListener('scroll', function() {
    const windowHeight = window.innerHeight;
    const documentHeight = document.documentElement.scrollHeight - windowHeight;
    const scrollTop = window.scrollY;
    const scrollPercentage = (scrollTop / documentHeight) * 100;

    if (documentHeight > 0 && scrollPercentage >= 70) showAutoCallback('scroll');
    
    if (scrollPercentage >= 25 && !scrollDepth['25%']) {
        scrollDepth['25%'] = true;
        sendMetricaGoal('scroll_25');
    }
    if (scrollPercentage >= 50 && !scrollDepth['50%']) {
        scrollDepth['50%'] = true;
        sendMetricaGoal('scroll_50');
    }
    if (scrollPercentage >= 75 && !scrollDepth['75%']) {
        scrollDepth['75%'] = true;
        sendMetricaGoal('scroll_75');
    }
    if (scrollPercentage >= 99 && !scrollDepth['100%']) {
        scrollDepth['100%'] = true;
        sendMetricaGoal('scroll_100');
    }
});

// ============================================
// ОТСЛЕЖИВАНИЕ ФОКУСА НА ПОЛЯХ ФОРМЫ
// ============================================
document.querySelectorAll('#orderForm input, #orderForm select').forEach(field => {
    field.addEventListener('focus', function() {
        const fieldName = this.name || this.id || 'unknown';
        sendMetricaGoal('form_field_focus', {
            field_name: fieldName
        });
    });
});

</script>

<noscript>
    <img src="https://mc.yandex.ru/watch/106799647" style="position:absolute; left:-9999px;" alt="">
</noscript>




<script>
const backToTop = document.getElementById('backToTop');
if (backToTop) {
    const topLogo = document.querySelector('#header .logo-wrapper');
    function updateBackToTop() {
        const hide = window.scrollY <= 600;
        if (hide && document.activeElement === backToTop) topLogo?.focus({preventScroll: true});
        if (backToTop.hidden !== hide) backToTop.hidden = hide;
    }
    backToTop.addEventListener('click', () => {
        if (window.location.hash) {
            window.history.replaceState(window.history.state, '', window.location.pathname + window.location.search);
        }
        topLogo?.focus({preventScroll: true});
        window.scrollTo({top: 0, left: 0, behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'instant' : 'smooth'});
    });
    window.addEventListener('scroll', updateBackToTop, {passive: true});
    window.addEventListener('pageshow', updateBackToTop);
    updateBackToTop();
}

// VIDEO CAROUSEL START
const videoTrack = document.getElementById('vsliderTrack');
const videoPrevious = document.querySelector('.vslider-arrow.left');
const videoNext = document.querySelector('.vslider-arrow.right');
const videoControls = document.querySelector('#video-reviews .vslider-controls');
const videoSlides = videoTrack ? [...videoTrack.querySelectorAll('.vslide')] : [];
const reviewVideos = videoSlides.map(slide => slide.querySelector('video'));
const reviewVideoStates = new Map();
const videoMobile = matchMedia('(max-width: 600px)');
const videoReducedMotion = matchMedia('(prefers-reduced-motion: reduce)');
let activeVideoIndex = 0;
let centeredVideoLayout = null;
let videoLoopTimer;
let videoTouching = false;
let videoNavigation = null;
let videoNavigationTimer;
let videoFirstEdge = null;
let videoLastEdge = null;
function videoPosition(card, centered) {
    return card.offsetLeft + (centered ? (card.offsetWidth - videoTrack.clientWidth) / 2 : 0);
}
function videoMetrics() {
    const cards = videoSlides;
    const step = cards.length > 1 ? cards[1].offsetLeft - cards[0].offsetLeft : videoTrack.clientWidth;
    const centered = videoMobile.matches;
    const start = videoPosition(cards[0], centered);
    const visible = centered ? 1 : Math.max(1, Math.round((videoTrack.clientWidth + 20) / step));
    return {step, start, centered, visible, count: cards.length, first: Math.round((videoTrack.scrollLeft - start) / step)};
}
function updateVideoControls() {
    const fits = videoTrack.scrollWidth <= videoTrack.clientWidth + 2;
    if (fits && videoControls.contains(document.activeElement)) videoTrack.focus({preventScroll: true});
    videoControls.hidden = fits;
    videoPrevious.disabled = !videoMobile.matches && activeVideoIndex <= 0;
    videoNext.disabled = !videoMobile.matches && activeVideoIndex >= videoSlides.length - 1;
}
function cancelVideoNavigation() {
    clearTimeout(videoNavigationTimer);
    videoNavigation = null;
}
function finishVideoNavigation() {
    const navigation = videoNavigation;
    if (!navigation || Math.abs(videoTrack.scrollLeft - navigation.left) > 2) return false;
    if (navigation.loop) videoTrack.scrollTo({left: navigation.realLeft, behavior: 'instant'});
    cancelVideoNavigation();
    checkReviewVisibility();
    updateVideoControls();
    return true;
}
function focusReviewVideo(video, direction = 0) {
    cancelVideoNavigation();
    clearTimeout(videoLoopTimer);
    const index = reviewVideos.indexOf(video);
    const centered = videoMobile.matches;
    const realLeft = videoPosition(videoSlides[index], centered);
    let card = videoSlides[index];
    if (centered && !videoReducedMotion.matches) {
        if (direction > 0 && activeVideoIndex === videoSlides.length - 1 && index === 0) card = videoLastEdge;
        else if (direction < 0 && activeVideoIndex === 0 && index === videoSlides.length - 1) card = videoFirstEdge;
    }
    card ||= videoSlides[index];
    const left = Math.max(0, Math.min(videoPosition(card, centered), videoTrack.scrollWidth - videoTrack.clientWidth));
    const animated = !videoReducedMotion.matches && Math.abs(videoTrack.scrollLeft - left) > 2;
    activeVideoIndex = index;
    if (animated) {
        const navigation = {video, left, realLeft, loop: card !== videoSlides[index]};
        videoNavigation = navigation;
        videoNavigationTimer = setTimeout(() => {
            if (videoNavigation !== navigation || finishVideoNavigation()) return;
            cancelVideoNavigation();
            checkReviewVisibility();
        }, 1200);
    }
    videoTrack.scrollTo({left, behavior: animated ? 'smooth' : 'instant'});
}
function slideVideos(direction) {
    if (!videoTrack || !reviewVideos.length) return;
    const count = reviewVideos.length;
    const next = activeVideoIndex + direction;
    const target = videoMobile.matches ? ((next % count) + count) % count : Math.min(Math.max(0, next), count - 1);
    // Keep play() in the original gesture while the selected real card moves into view.
    startReviewVideo(reviewVideos[target], direction);
    updateVideoControls();
}
function reviewVideoVisible(video) {
    if (document.hidden) return false;
    if (document.fullscreenElement?.contains(video) || video.webkitDisplayingFullscreen) return true;
    const bounds = video.getBoundingClientRect();
    const trackBounds = videoTrack.getBoundingClientRect();
    if (bounds.width <= 0 || bounds.height <= 0 || trackBounds.width <= 0) return false;
    const height = window.innerHeight || document.documentElement.clientHeight;
    const width = window.innerWidth || document.documentElement.clientWidth;
    const headerBottom = document.getElementById('header')?.getBoundingClientRect().bottom || 0;
    const visibleHeight = Math.max(0, Math.min(bounds.bottom, height) - Math.max(bounds.top, Math.min(headerBottom, height), 0));
    const visibleWidth = Math.max(0, Math.min(bounds.right, trackBounds.right, width) - Math.max(bounds.left, trackBounds.left, 0));
    return visibleHeight >= Math.min(bounds.height, height) * .25
        && (visibleWidth >= Math.min(bounds.width, trackBounds.width) * .5 || videoNavigation?.video === video);
}
function updateReviewVideo(video) {
    const state = reviewVideoStates.get(video);
    if (!state) return;
    // The invisible picture target stays available; native seek/volume/fullscreen keep their lower strip.
    state.start.hidden = false;
    state.start.style.bottom = video.controls ? '64px' : '0';
    state.start.setAttribute('aria-label', `${state.wanted ? 'Приостановить' : 'Смотреть'} видеоотзыв клиента ${reviewVideos.indexOf(video) + 1}`);
    if (state.starting) state.start.setAttribute('aria-busy', 'true');
    else state.start.removeAttribute('aria-busy');
}
function pauseReviewVideo(video) {
    const state = reviewVideoStates.get(video);
    if (!state) return;
    if (videoNavigation?.video === video) cancelVideoNavigation();
    state.wanted = false;
    state.starting = false;
    state.generation++;
    video.pause();
    updateReviewVideo(video);
}
function pauseReviewVideos(except = null) {
    reviewVideos.forEach(video => { if (video !== except) pauseReviewVideo(video); });
}
function checkReviewVisibility() {
    reviewVideos.forEach(video => {
        const state = reviewVideoStates.get(video);
        if (state && (state.wanted || !video.paused) && !reviewVideoVisible(video)) pauseReviewVideo(video);
    });
}
function showReviewVideoError(video) {
    const state = reviewVideoStates.get(video);
    if (!state) return;
    pauseReviewVideo(video);
    video.controls = false;
    video.tabIndex = -1;
    state.feedback.textContent = 'Не удалось запустить видео. Попробуйте ещё раз.';
    state.feedback.hidden = false;
    updateReviewVideo(video);
    if (document.activeElement === video) state.start.focus({preventScroll: true});
}
function startReviewVideo(video, direction = 0) {
    const state = reviewVideoStates.get(video);
    if (!state || document.hidden) return;
    pauseReviewVideos(video);
    state.wanted = true;
    state.starting = true;
    const generation = ++state.generation;
    state.feedback.hidden = true;
    focusReviewVideo(video, direction);
    updateReviewVideo(video);
    try {
        if (video.error) video.load();
        const request = video.play();
        request?.then(() => {
            if (state.generation !== generation) return;
            state.starting = false;
            if (!state.wanted || !reviewVideoVisible(video)) pauseReviewVideo(video);
            else updateReviewVideo(video);
        }).catch(error => {
            if (state.generation !== generation || !state.wanted) return;
            if (error.name === 'AbortError') pauseReviewVideo(video);
            else showReviewVideoError(video);
        });
    } catch (error) {
        if (state.generation === generation) showReviewVideoError(video);
    }
}
function settleVideoLoop() {
    clearTimeout(videoLoopTimer);
    if (videoTouching) return;
    if (videoNavigation) { finishVideoNavigation(); return; }
    const m = videoMetrics();
    if (!m.centered || (m.first >= 0 && m.first < m.count)) return;
    activeVideoIndex = m.first < 0 ? m.count - 1 : 0;
    videoTrack.scrollTo({left: videoPosition(videoSlides[activeVideoIndex], true), behavior: 'instant'});
}
function layoutVideoCarousel() {
    cancelVideoNavigation();
    clearTimeout(videoLoopTimer);
    const m = videoMetrics();
    centeredVideoLayout = m.centered;
    const target = m.centered ? activeVideoIndex : Math.min(activeVideoIndex, Math.max(0, m.count - m.visible));
    videoTrack.scrollTo({left: videoPosition(videoSlides[target], m.centered), behavior: 'instant'});
    updateVideoControls();
}
if (videoTrack && videoPrevious && videoNext && videoControls) {
function videoEdgePoster(slide) {
    const edge = document.createElement('div');
    edge.className = 'vslide video-loop-edge';
    edge.setAttribute('aria-hidden', 'true');
    const poster = document.createElement('img');
    poster.src = slide.querySelector('video').poster;
    poster.alt = '';
    poster.width = 288;
    poster.height = 512;
    poster.loading = 'lazy';
    poster.decoding = 'async';
    edge.append(poster);
    return edge;
}
videoFirstEdge = videoEdgePoster(videoSlides[videoSlides.length - 1]);
videoLastEdge = videoEdgePoster(videoSlides[0]);
videoTrack.prepend(videoFirstEdge);
videoTrack.append(videoLastEdge);
videoTrack.addEventListener('scroll', () => {
    const m = videoMetrics();
    if (m.centered !== centeredVideoLayout) return;
    if (videoNavigation) finishVideoNavigation();
    if (!videoNavigation) {
        if (m.centered) activeVideoIndex = ((m.first % m.count) + m.count) % m.count;
        else if (videoTrack.scrollWidth > videoTrack.clientWidth + 2 && !reviewVideoStates.get(reviewVideos[activeVideoIndex])?.wanted) activeVideoIndex = Math.min(Math.max(0, m.first), m.count - 1);
    }
    checkReviewVisibility();
    updateVideoControls();
    clearTimeout(videoLoopTimer);
    if (m.centered) videoLoopTimer = setTimeout(settleVideoLoop, 160);
}, {passive: true});
videoTrack.addEventListener('scrollend', settleVideoLoop);
videoTrack.addEventListener('touchstart', () => {
    videoTouching = true;
    cancelVideoNavigation();
    checkReviewVisibility();
    clearTimeout(videoLoopTimer);
}, {passive: true});
function finishVideoTouch(event) {
    videoTouching = event.touches.length > 0;
    if (!videoTouching) videoLoopTimer = setTimeout(settleVideoLoop, 160);
}
videoTrack.addEventListener('touchend', finishVideoTouch, {passive: true});
videoTrack.addEventListener('touchcancel', finishVideoTouch, {passive: true});
videoTrack.addEventListener('keydown', event => {
    if (event.target !== videoTrack) return;
    if (event.key === 'ArrowRight' || event.key === 'ArrowLeft') {
        event.preventDefault(); slideVideos(event.key === 'ArrowRight' ? 1 : -1);
    }
});
let videoLayoutObserver = null;
try {
    if (typeof ResizeObserver === 'function') {
        videoLayoutObserver = new ResizeObserver(layoutVideoCarousel);
        videoLayoutObserver.observe(videoTrack);
    }
} catch (_) {
    videoLayoutObserver?.disconnect();
    videoLayoutObserver = null;
}
if (!videoLayoutObserver) window.addEventListener('resize', layoutVideoCarousel, {passive: true});
videoMobile.addEventListener('change', layoutVideoCarousel);
layoutVideoCarousel();
reviewVideos.forEach(video => {
    const slide = video.closest('.vslide');
    const feedback = slide.querySelector('.video-feedback');
    const start = slide.querySelector('.video-start');
    const state = {start, feedback, wanted: false, starting: false, generation: 0};
    reviewVideoStates.set(video, state);
    start.setAttribute('role', 'button');
    function toggleVideo() {
        if (state.wanted || !video.paused) pauseReviewVideo(video);
        else startReviewVideo(video);
    }
    start.addEventListener('click', event => {
        event.preventDefault();
        toggleVideo();
    });
    start.addEventListener('keydown', event => {
        if (event.key === ' ') {
            event.preventDefault();
            if (!event.repeat) toggleVideo();
        }
    });
    video.addEventListener('play', () => {
        if (video.paused) return; // A queued play event may arrive after an intentional pause.
        if (!reviewVideoVisible(video)) { pauseReviewVideo(video); return; }
        pauseReviewVideos(video);
        state.wanted = true;
        activeVideoIndex = reviewVideos.indexOf(video);
        if (videoMobile.matches && videoNavigation?.video !== video) focusReviewVideo(video);
        video.controls = true;
        video.tabIndex = 0;
        updateReviewVideo(video);
        feedback.hidden = true;
    });
    video.addEventListener('playing', () => {
        if (!state.wanted || !reviewVideoVisible(video)) { pauseReviewVideo(video); return; }
        state.starting = false;
        updateReviewVideo(video);
    });
    video.addEventListener('pause', () => {
        // Ignore an obsolete queued pause if the user has already resumed this video.
        if (!video.paused) return;
        state.wanted = false;
        state.starting = false;
        state.generation++;
        updateReviewVideo(video);
    });
    video.addEventListener('ended', () => {
        pauseReviewVideo(video);
        video.controls = false;
        video.tabIndex = -1;
        updateReviewVideo(video);
        if (document.activeElement === video) start.focus({preventScroll: true});
    });
    video.addEventListener('error', () => showReviewVideoError(video));
    updateReviewVideo(video);
});
let videoVisibilityFrame = 0;
function scheduleReviewVisibility() {
    if (videoVisibilityFrame) return;
    videoVisibilityFrame = requestAnimationFrame(() => {
        videoVisibilityFrame = 0;
        checkReviewVisibility();
    });
}
window.addEventListener('scroll', scheduleReviewVisibility, {passive: true});
window.addEventListener('resize', scheduleReviewVisibility, {passive: true});
window.addEventListener('pagehide', () => pauseReviewVideos());
document.addEventListener('visibilitychange', () => { if (document.hidden) pauseReviewVideos(); });
let reviewVisibilityObserver = null;
try {
    if (typeof IntersectionObserver === 'function') {
        reviewVisibilityObserver = new IntersectionObserver(checkReviewVisibility, {threshold: [0, .25, .5]});
        reviewVideos.forEach(video => reviewVisibilityObserver.observe(video));
    }
} catch (_) { reviewVisibilityObserver?.disconnect(); }
}
// VIDEO CAROUSEL END
</script>
<!-- Callibri -->
<script src="https://cdn.callibri.ru/callibri.js" type="text/javascript" charset="utf-8" defer></script>
<!-- /Callibri -->
</body>
</html>
<?php
// КОНЕЦ index.php
?>
