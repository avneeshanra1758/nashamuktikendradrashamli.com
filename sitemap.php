<?php
/**
 * Dynamic sitemap — includes services + all location SEO pages
 */
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/locations-data.php';

header('Content-Type: application/xml; charset=utf-8');

$pages = [
    'index.php',
    'about.php',
    'services.php',
    'locations.php',
    'contact.php',
    'faq.php',
    'gallery.php',
    'privacy-policy.php',
    'terms.php',
    'alcohol-de-addiction-treatment.php',
    'drug-de-addiction-treatment.php',
    'detoxification-program.php',
    'individual-counselling.php',
    'psychological-behavioural-therapy.php',
    'family-counselling.php',
    'group-therapy.php',
    'rehabilitation-program.php',
    'relapse-prevention.php',
    'aftercare-follow-up.php',
    'skill-development-social-reintegration.php',
    'yoga-meditation.php',
];

foreach ($locations_list as $locItem) {
    $pages[] = 'locations/' . $locItem['slug'] . '.php';
}

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach ($pages as $p):
    $locUrl = $site_url . '/' . ($p === 'index.php' ? '' : $p);
    if ($p === 'index.php') {
        $priority = '1.0';
    } elseif ($p === 'locations.php' || str_starts_with($p, 'locations/')) {
        $priority = '0.85';
    } elseif (str_contains($p, 'treatment') || $p === 'services.php' || $p === 'contact.php') {
        $priority = '0.9';
    } else {
        $priority = '0.7';
    }
    ?>
  <url>
    <loc><?= htmlspecialchars($locUrl, ENT_XML1) ?></loc>
    <changefreq>monthly</changefreq>
    <priority><?= $priority ?></priority>
  </url>
<?php endforeach; ?>
</urlset>
