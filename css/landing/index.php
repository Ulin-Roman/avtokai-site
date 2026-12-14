<?php
// Deploy with: php css/landing/index.php. Static assets are regenerated only by CLI.
// Direct CSS requests use the same renderer on a fresh checkout. No sessions or DB.
define('AVTOKAI_RENDER', true);
require dirname(__DIR__, 2) . '/components/appearance.php';

function renderLandingCss(string $view, int $phoneHeroMobileMaxWidth): string
{
    $serviceSlug = $view;
    $phoneHeroDesktopMinWidth = $phoneHeroMobileMaxWidth + 1;
    $desktopHeroTitleScale = AVTOKAI_SCALES[$view];
    $portraitHeroImageUrl = avtokaiPortrait($view);
    $isHomeHero = $view === 'home';
    $isStationHero = $view === 'metro';
    $isAutovykupPage = $view === 'avtovykup-v-spb';
    $isBityhHero = $view === 'vykup-bityh-avto';
    $isPhotoHero = $isDesktopPhotoHero = !$isAutovykupPage;
    $isPortraitHero = $isPhoneHero = true;

    ob_start();
    readfile(__DIR__ . '/fonts.css');
    readfile(dirname(__DIR__) . '/shared-layout.css');
    echo "\n";
    require __DIR__ . '/layout.php';
    require __DIR__ . '/hero.php';
    echo "\n";
    readfile(__DIR__ . '/components.css');
    return ob_get_clean();
}

if (PHP_SAPI === 'cli') {
    foreach (array_keys(AVTOKAI_SCALES) as $view) {
        foreach ([979, 1200] as $width) {
            $path = dirname(__DIR__, 2) . avtokaiStylePath($view, $width);
            $css = renderLandingCss($view, $width);
            $temp = tempnam(__DIR__, 'css-');
            if (!$temp || file_put_contents($temp, $css) !== strlen($css)
                || !chmod($temp, 0644) || !rename($temp, $path)) {
                if ($temp && file_exists($temp)) unlink($temp);
                throw new RuntimeException('Failed to build ' . $path);
            }
        }
    }
    exit;
}

$view = $_GET['view'] ?? null;
$max = $_GET['max'] ?? null;
if (!is_string($view) || !isset(AVTOKAI_SCALES[$view]) || !in_array($max, ['979', '1200'], true)) {
    http_response_code(404);
    exit;
}
header('Content-Type: text/css; charset=UTF-8');
header('Cache-Control: public, max-age=86400');
header('X-Robots-Tag: noindex');
echo renderLandingCss($view, (int)$max);
