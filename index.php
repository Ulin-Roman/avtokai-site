<?php
/* CODEX_FILENAME_GUARD_V1 */
if (\basename(__FILE__) !== 'index.php') { \http_response_code(404); exit; }
/* CODEX_FILENAME_GUARD_END_V1 */
// ============================================
// КОНФИГУРАЦИЯ
// ============================================
// Redirect only direct page views. Keep the original tracking query and POST endpoint.
$avtokaiRead = in_array($_SERVER['REQUEST_METHOD'] ?? 'GET', ['GET', 'HEAD'], true);
$avtokaiPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
if ($avtokaiRead && $avtokaiPath === '/index.php') {
    $query = $_SERVER['QUERY_STRING'] ?? '';
    header('Location: /' . ($query === '' ? '' : '?' . $query), true, 301);
    exit;
}
// Also serve styles on a new install before the static CSS build.
if ($avtokaiRead && $avtokaiPath === '/landing-styles/') {
    require __DIR__ . '/css/landing/index.php';
    exit;
}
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

define('AVTOKAI_RENDER', true);
require __DIR__ . '/components/appearance.php';
require __DIR__ . '/components/stations.php';
require __DIR__ . '/components/leads.php';
require __DIR__ . '/components/page.php';
require __DIR__ . '/components/seo.php';

require __DIR__ . '/components/head.php';
require __DIR__ . '/components/header.php';
?>
<main id="main-content">
<?php
require __DIR__ . '/components/hero.php';
require __DIR__ . '/components/offers.php';
require __DIR__ . '/components/cases.php';
require __DIR__ . '/components/reviews.php';
require __DIR__ . '/components/services.php';
require __DIR__ . '/components/faq-benefits.php';
require __DIR__ . '/components/contacts.php';
require __DIR__ . '/components/metro.php';
?>
</main>
<?php
require __DIR__ . '/components/footer.php';
require __DIR__ . '/components/dialogs.php';
require __DIR__ . '/components/structured-data.php';
?>
<noscript>
    <img src="https://mc.yandex.ru/watch/106799647" width="1" height="1" data-ui="metrika-pixel" alt="">
</noscript>
<!-- Callibri -->
<script src="https://cdn.callibri.ru/callibri.js" type="text/javascript" charset="utf-8" defer></script>
<!-- /Callibri -->
</body>
</html>
