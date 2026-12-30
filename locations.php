<?php
/**
 * LOCATIONS HUB — Nasha Mukti Kendra service areas
 */
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/locations-data.php';

$page_title = 'Locations We Serve | Nasha Mukti Kendra Shamli, Kairana, Panipat & Nearby Areas';
$meta_description = 'Explore Nasha Mukti Kendra and de-addiction support for Shamli, Kairana, Kandhla, Thana Bhawan, Panipat, Muzaffarnagar, Karnal, Meerut and nearby areas from Rana Ji Nasha Mukti Trust.';
$canonical_path = 'locations.php';
$og_image = img_src('assets/images/trust-support.jpg');
$breadcrumbs = [
    ['label' => 'Home', 'url' => 'index.php'],
    ['label' => 'Locations'],
];

require __DIR__ . '/includes/header.php';
?>

<main id="main-content">
  <section class="page-hero">
    <div class="container">
      <?php require __DIR__ . '/includes/breadcrumb.php'; ?>
      <span class="eyebrow">Service Areas</span>
      <h1>Locations we support around Shamli</h1>
      <p class="lead">
        Our centre is based in Shamli on Kairana–Panipat Road. Click any location below to read recovery-focused
        details, primary keywords and support options for families from that area.
      </p>
    </div>
  </section>

  <!-- TIER 1 -->
  <section class="section section-alt" id="tier-1">
    <div class="container">
      <div class="section-head" data-animate="fade-up">
        <span class="eyebrow">Tier 1 · Strong Local Leads</span>
        <h2>Primary SEO locations</h2>
        <p>Closest towns and settlements around our Shamli centre — including the Kandela–Shamli belt and nearby villages.</p>
      </div>
      <div class="location-grid">
        <?php foreach (locations_by_tier(1) as $loc): ?>
          <a class="location-card" href="locations/<?= e($loc['slug']) ?>.php" data-animate="fade-up">
            <span class="location-tier">Tier 1</span>
            <h3><?= e($loc['name']) ?></h3>
            <p><?= e($loc['primary']) ?></p>
            <span class="location-link">View details →</span>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- TIER 2 -->
  <section class="section" id="tier-2">
    <div class="container">
      <div class="section-head" data-animate="fade-up">
        <span class="eyebrow">Tier 2 · Nearby City / Town Leads</span>
        <h2>Cities and towns near our centre</h2>
        <p>Panipat is especially relevant because our address is on Kairana–Panipat Road. Other nearby cities are included for catchment SEO.</p>
      </div>
      <div class="location-grid">
        <?php foreach (locations_by_tier(2) as $loc): ?>
          <a class="location-card location-card-alt" href="locations/<?= e($loc['slug']) ?>.php" data-animate="fade-up">
            <span class="location-tier">Tier 2</span>
            <h3><?= e($loc['name']) ?></h3>
            <p><?= e($loc['primary']) ?></p>
            <span class="location-link">View details →</span>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- TIER 3 NOTE -->
  <section class="section section-sage" id="tier-3">
    <div class="container prose" data-animate="fade-up">
      <span class="eyebrow">Tier 3 · Larger Catchment</span>
      <h2>Muzaffarnagar, Karnal, Baraut, Baghpat, Meerut &amp; Saharanpur</h2>
      <p>
        These larger catchment areas are covered within Tier 2 location pages above, using “near [city]” keyword
        targeting for Nasha Mukti Kendra, de-addiction centre and rehabilitation searches — without claiming fake branches.
      </p>
      <div class="btn-group">
        <a class="btn btn-primary" href="locations/muzaffarnagar.php">Muzaffarnagar</a>
        <a class="btn btn-ghost" href="locations/karnal.php">Karnal</a>
        <a class="btn btn-ghost" href="locations/meerut.php">Meerut</a>
        <a class="btn btn-ghost" href="locations/saharanpur.php">Saharanpur</a>
      </div>
    </div>
  </section>

  <?php
  $cta_title = 'Need help choosing the right support?';
  $cta_text = 'Message us with your city or town name. We will guide you about counselling and rehabilitation options from our Shamli centre.';
  require __DIR__ . '/includes/cta.php';
  ?>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
