<?php
if (!defined('AVTOKAI_RENDER')) { http_response_code(404); exit; }

// Shared page catalog is separate from protected production settings and station data.
$serviceSlugs = ['vykup-bityh-avto', 'vykup-kreditnyh-avto', 'vykup-neispravnyh-avto',
    'vykup-avto-posle-dtp', 'vykup-avto-s-probegom', 'vykup-staryh-avto'];
try {
    $servicePages = json_decode(file_get_contents(dirname(__DIR__) . '/service-pages.json'), true, 64, JSON_THROW_ON_ERROR);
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
$requestPath = $avtokaiPath ?: '/';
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
$portraitHeroImageUrl = avtokaiPortrait($serviceSlug);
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
$desktopHeroTitleKey = $isHomeHero ? 'home' : ($isStationHero ? 'metro' : ($serviceSlug ?? ''));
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
    avtokaiNotFound();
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

// Chrome's requested desktop mode declares a desktop UA with a 980px viewport.
// Keep the normal mobile/tablet layout; use one shared threshold for desktop requests.
$heroRequestAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
$heroDeclaredDesktop = is_string($heroRequestAgent) && strlen($heroRequestAgent) <= 2048
    && preg_match('/(?:Windows NT|X11|Macintosh|CrOS)/i', $heroRequestAgent) === 1
    && preg_match('/(?:Mobile|Android|iPhone|iPad|iPod)/i', $heroRequestAgent) === 0;
$phoneHeroMobileMaxWidth = $isPhoneHero && $heroDeclaredDesktop ? 979 : 1200;
$phoneHeroDesktopMinWidth = $phoneHeroMobileMaxWidth + 1;
if ($isPhoneHero) header('Vary: User-Agent', false);
$layoutUrl = avtokaiStylesheet($desktopHeroTitleKey, $phoneHeroMobileMaxWidth);
