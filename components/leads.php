<?php
if (!defined('AVTOKAI_RENDER')) { http_response_code(404); exit; }

// ============================================
// ПОДКЛЮЧЕНИЕ К БД
// ============================================
// All public pages render from files. Only submissions need MySQL.
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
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
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode(['success' => false, 'accepted' => false, 'message' => $unavailableMessage], JSON_UNESCAPED_UNICODE);
        exit;
    }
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
if ($avtokaiRead && session_status() === PHP_SESSION_ACTIVE) session_write_close();
$form_time = time();
