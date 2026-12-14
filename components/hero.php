<?php
if (!defined('AVTOKAI_RENDER')) { http_response_code(404); exit; }
?>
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
            
<?php require __DIR__ . '/estimate-form.php'; ?>
        </div>
    </div>
</section>
