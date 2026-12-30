<?php
/**
 * SERVICES LISTING PAGE — Nasha Mukti Kendra Services
 */
require_once __DIR__ . '/includes/config.php';

$page_title = 'Nasha Mukti Kendra Services in Shamli | All Recovery Programmes';
$meta_description = 'Complete Nasha Mukti Kendra services in Shamli: alcohol and drug de-addiction, detoxification, counselling, family therapy, rehabilitation, relapse prevention, aftercare, skill development and yoga.';
$canonical_path = 'services.php';
$og_image = img_src('assets/images/service-alcohol.jpg');
$breadcrumbs = [
    ['label' => 'Home', 'url' => 'index.php'],
    ['label' => 'Services'],
];

require __DIR__ . '/includes/header.php';
?>

<main id="main-content">
  <section class="page-hero">
    <div class="container">
      <?php require __DIR__ . '/includes/breadcrumb.php'; ?>
      <span class="eyebrow">Nasha Mukti Kendra – Services</span>
      <h1>Complete recovery &amp; wellness support</h1>
      <p class="lead">
        Explore every programme we offer — from alcohol and drug de-addiction to counselling,
        rehabilitation, family support, relapse prevention and yoga. Click any card for full details.
      </p>
    </div>
  </section>

  <section class="section section-alt">
    <div class="container">
      <div class="cards-grid">
        <?php foreach ($services_list as $card) {
            require __DIR__ . '/includes/service-card.php';
        } ?>
      </div>
    </div>
  </section>

  <?php
  $cta_title = 'Not sure which service you need?';
  $cta_text = 'Message us on WhatsApp with a brief description of your concern. We can help you understand available support options.';
  require __DIR__ . '/includes/cta.php';
  ?>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
