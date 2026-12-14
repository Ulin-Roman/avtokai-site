<?php
if (!defined('AVTOKAI_RENDER')) { http_response_code(404); exit; }

// Bump the revision after changing styles and run: php css/landing/index.php
const AVTOKAI_CSS_REV = '20261214-1';
// Desktop headline proportions follow the existing copy column, with a finite scale per title family.
const AVTOKAI_SCALES = [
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

function avtokaiPortrait(string $view): string
{
    return in_array($view, ['vykup-bityh-avto', 'vykup-avto-posle-dtp'], true)
        ? '/img/optimized/hero-vykup-bityh-mobile-20261116.webp?v=e75b29bfac55'
        : '/img/optimized/hero-avtovykup-cash-20261116.webp?v=71f9e049a4c0';
}

function avtokaiStylePath(string $view, int $max): string
{
    return '/css/landing/' . $view . '-' . $max . '-' . AVTOKAI_CSS_REV . '.css';
}

function avtokaiStylesheet(string $view, int $max): string
{
    if (!isset(AVTOKAI_SCALES[$view])) $view = 'home';
    $path = avtokaiStylePath($view, $max);
    if (is_file(dirname(__DIR__) . $path)) return $path;
    // Unbuilt checkouts serve the identical CSS without writing to the web root.
    return '/css/landing/index.php?view=' . $view . '&max=' . $max . '&v=' . AVTOKAI_CSS_REV;
}
