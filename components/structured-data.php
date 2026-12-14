<?php
if (!defined('AVTOKAI_RENDER')) { http_response_code(404); exit; }
?>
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
if ($pageBreadcrumbs) {
    $listId = $canonicalUrl . '#breadcrumb';
    $items = [];
    foreach ($pageBreadcrumbs as $index => $crumb) {
        $items[] = ['@type' => 'ListItem', 'position' => $index + 1, 'name' => $crumb['name'], 'item' => $crumb['url']];
    }
    $structuredGraph[] = ['@type' => 'BreadcrumbList', '@id' => $listId, 'itemListElement' => $items];
    $structuredPage['breadcrumb'] = ['@id' => $listId];
}
$structuredGraph[] = $structuredPage;
echo json_encode(
    ['@context' => 'https://schema.org', '@graph' => $structuredGraph],
    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP
        | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR
);
?>
</script>
