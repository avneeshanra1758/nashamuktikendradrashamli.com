<?php
/** 404 — Page not found */
http_response_code(404);
require_once __DIR__ . '/includes/config.php';
$page_title = 'Page Not Found | Rana Ji Nasha Mukti Trust';
$meta_description = 'The page you requested could not be found. Return home or contact Rana Ji Nasha Mukti Yog Evam Meditation Trust in Shamli.';
$canonical_path = '404.php';
$robots = 'noindex, follow';
require __DIR__ . '/includes/header.php';
?>
<main id="main-content">
  <section class="page-hero">
    <div class="container" style="text-align:center;max-width:640px;margin-inline:auto;">
      <span class="eyebrow">404</span>
      <h1>This page could not be found</h1>
      <p class="lead">The link may be broken or the page may have moved. You can return home, explore our services, or contact us for help.</p>
      <div class="btn-group" style="justify-content:center;">
        <a class="btn btn-primary" href="index.php">Go to Homepage</a>
        <a class="btn btn-ghost" href="services.php">View Services</a>
        <a class="btn btn-whatsapp" href="<?= e(wa_url()) ?>" target="_blank" rel="noopener noreferrer">WhatsApp Us</a>
      </div>
    </div>
  </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
