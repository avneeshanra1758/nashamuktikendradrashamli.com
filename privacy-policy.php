<?php
/** Privacy Policy */
require_once __DIR__ . '/includes/config.php';
$page_title = 'Privacy Policy | Rana Ji Nasha Mukti Yog Evam Meditation Trust';
$meta_description = 'Privacy policy for the website of Rana Ji Nasha Mukti Yog Evam Meditation Trust, Shamli.';
$canonical_path = 'privacy-policy.php';
$robots = 'index, follow';
$breadcrumbs = [['label'=>'Home','url'=>'index.php'],['label'=>'Privacy Policy']];
require __DIR__ . '/includes/header.php';
?>
<main id="main-content">
  <section class="page-hero"><div class="container">
    <?php require __DIR__ . '/includes/breadcrumb.php'; ?>
    <h1>Privacy Policy</h1>
    <p class="lead">How we handle information shared through this website.</p>
  </div></section>
  <section class="section section-alt"><div class="container prose" data-animate="fade-up">
    <h2>Overview</h2>
    <p>This website is operated by <?= e($org_name) ?>, located in Shamli, Uttar Pradesh. We respect your privacy and aim to handle enquiries responsibly.</p>
    <h2>Information you may share</h2>
    <p>If you contact us by phone, WhatsApp or the enquiry form, you may share your name, phone number and a brief message. Use only information you are comfortable sharing.</p>
    <h2>How we use information</h2>
    <p>Contact details are used to respond to your enquiry about recovery support and related services. We do not sell personal information.</p>
    <h2>Third-party tools</h2>
    <p>This site may load fonts, maps or animation libraries from third-party providers. Those providers may process technical data according to their own policies.</p>
    <h2>WhatsApp &amp; phone</h2>
    <p>Messages sent via WhatsApp or calls are subject to the privacy practices of those communication platforms in addition to our own careful handling.</p>
    <h2>Updates</h2>
    <p>We may update this policy as needed. The latest version will always be available on this page.</p>
    <h2>Contact</h2>
    <p>Call <?= e($phone_display) ?> or WhatsApp <?= e($whatsapp_display) ?> for privacy-related questions.</p>
  </div></section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
