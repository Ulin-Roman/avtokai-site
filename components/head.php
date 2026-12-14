<?php
if (!defined('AVTOKAI_RENDER')) { http_response_code(404); exit; }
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
    <link rel="stylesheet" href="<?= pageEscape($layoutUrl) ?>">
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
    
    <script defer src="/avtokai-ui.js?v=20261214-2"
        data-mobile-max="<?= (int)$phoneHeroMobileMaxWidth ?>"
        data-paths="<?= pageEscape(json_encode(array_map(static fn($slug) => '/' . $slug . '/', array_merge($serviceSlugs, $campaignSlugs)), JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR)) ?>"></script>
</head>
<body class="<?= $isServicePage ? 'service-page' : 'home-page' ?><?= $isPortraitHero ? ' portrait-hero' : '' ?>">
