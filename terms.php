<?php
/** Terms of Use */
require_once __DIR__ . '/includes/config.php';
$page_title = 'Terms of Use | Rana Ji Nasha Mukti Yog Evam Meditation Trust';
$meta_description = 'Terms of use for the website of Rana Ji Nasha Mukti Yog Evam Meditation Trust.';
$canonical_path = 'terms.php';
$breadcrumbs = [['label'=>'Home','url'=>'index.php'],['label'=>'Terms of Use']];
require __DIR__ . '/includes/header.php';
?>
<main id="main-content">
  <section class="page-hero"><div class="container">
    <?php require __DIR__ . '/includes/breadcrumb.php'; ?>
    <h1>Terms of Use</h1>
    <p class="lead">Please read these terms before using this website.</p>
  </div></section>
  <section class="section section-alt"><div class="container prose" data-animate="fade-up">
    <h2>Website purpose</h2>
    <p>This website provides general information about <?= e($org_name) ?> and its recovery, counselling and wellness-related support in Shamli.</p>
    <h2>No medical advice</h2>
    <p><?= e($disclaimer) ?></p>
    <h2>No guarantees</h2>
    <p>Content on this site does not guarantee specific recovery outcomes. Individual results vary and depend on many personal and medical factors.</p>
    <h2>Accurate use of contact channels</h2>
    <p>Please use phone and WhatsApp enquiries respectfully. Emergency medical situations require hospital or emergency services — not delayed website messaging.</p>
    <h2>Intellectual property</h2>
    <p>Website text, design and branding related to the Trust should not be copied for commercial misuse without permission.</p>
    <h2>Contact</h2>
    <p>For questions about these terms, call <?= e($phone_display) ?> or WhatsApp <?= e($whatsapp_display) ?>.</p>
  </div></section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
