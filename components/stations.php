<?php
if (!defined('AVTOKAI_RENDER')) { http_response_code(404); exit; }

// ============================================
// ПОДГРУЖАЕМ SEO ДАННЫЕ ИЗ JSON
// ============================================
$seoDataFile = dirname(__DIR__) . '/seo_data.json';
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

// An unknown station must not return a second copy of the homepage.
function avtokaiNotFound(): void {
    http_response_code(404);
    header('Content-Type: text/html; charset=UTF-8');
    header('Cache-Control: no-store');
    exit('<!doctype html><html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex"><title>Страница не найдена | Автокай</title><link rel="stylesheet" href="/css/landing/components.css?v=1"></head><body data-ui="missing-page"><main><h1>Страница не найдена</h1><p>Проверьте адрес или перейдите на главную, чтобы оценить автомобиль.</p><a href="/">На главную Автокая</a></main></body></html>');
}
if ($avtokaiRead && $avtokaiPath === '/' && $currentSlug !== '' && !$isStationPage) {
    if (!$seoData) {
        http_response_code(503);
        header('Retry-After: 600');
        exit('Список станций временно недоступен.');
    }
    avtokaiNotFound();
}
