<?php
if (!defined('AVTOKAI_RENDER')) { http_response_code(404); exit; }
?>
<!-- ============================================ -->
<!-- ДИНАМИЧЕСКИЙ SEO ТЕКСТ ДЛЯ СТАНЦИЙ МЕТРО -->
<!-- ============================================ -->
<?php if ($isStationPage && !empty($pageText)): ?>
<div class="container" data-ui="station-copy">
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
    <div class="container" data-ui="station-links">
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
