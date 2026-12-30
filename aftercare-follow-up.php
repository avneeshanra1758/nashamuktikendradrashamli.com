<?php
/** SERVICE: Aftercare & Follow-Up */
require_once __DIR__ . '/includes/config.php';
$page_title = 'Aftercare & Follow-Up in Shamli | Long-Term Recovery Guidance';
$meta_description = 'Aftercare and follow-up support in Shamli with post-treatment counselling, recovery follow-ups, family support and long-term guidance.';
$canonical_path = 'aftercare-follow-up.php';
$og_image = img_src('assets/images/service-aftercare.jpg');
$wa_custom_message = 'Hello, I would like to enquire about Aftercare and Follow-Up.';
$breadcrumbs = [['label'=>'Home','url'=>'index.php'],['label'=>'Services','url'=>'services.php'],['label'=>'Aftercare & Follow-Up']];
$schema_json = json_encode(['@context'=>'https://schema.org','@type'=>'Service','name'=>'Aftercare & Follow-Up','provider'=>['@type'=>'Organization','name'=>$org_name],'areaServed'=>'Shamli, Uttar Pradesh','description'=>$meta_description], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE);
require __DIR__ . '/includes/header.php';
?>
<main id="main-content">
  <section class="page-hero"><div class="container">
    <?php require __DIR__ . '/includes/breadcrumb.php'; ?>
    <span class="eyebrow">Service 10</span>
    <h1>Aftercare &amp; Follow-Up</h1>
    <p class="lead">Continued guidance after a structured programme — so progress has somewhere to grow.</p>
    <div class="btn-group">
      <a class="btn btn-whatsapp" href="<?= e(wa_url($wa_custom_message)) ?>" target="_blank" rel="noopener noreferrer">Enquire on WhatsApp</a>
      <a class="btn btn-primary" href="tel:<?= e($phone_tel) ?>">Call Now</a>
    </div>
  </div></section>

  <section class="section section-alt"><div class="container split">
    <div class="prose" data-animate="fade-up">
      <h2>Why continued support matters</h2>
      <p>Returning home can bring familiar pressures. Aftercare offers regular post-treatment counselling, recovery follow-ups, family support and long-term recovery guidance so individuals are not left to figure everything out alone.</p>
      <p>Continued support after a structured programme can help people stay accountable, refresh coping skills and address new challenges as life changes.</p>
    </div>
    <div class="media-frame" data-animate="fade-right">
      <img src="<?= e(img_src('assets/images/service-aftercare.jpg')) ?>" alt="Follow-up counselling conversation supporting long-term addiction recovery" loading="lazy" width="800" height="560">
    </div>
  </div></section>

  <section class="section"><div class="container">
    <h2>Key support areas</h2>
    <ul class="support-list">
      <li><strong>Regular post-treatment counselling</strong><br>Check-ins that keep recovery goals visible and realistic.</li>
      <li><strong>Recovery follow-ups</strong><br>Reviewing progress, risks and adjustments over time.</li>
      <li><strong>Family support</strong><br>Helping households stay aligned during the transition home.</li>
      <li><strong>Long-term recovery guidance</strong><br>Practical advice for work, relationships and daily stability.</li>
    </ul>
  </div></section>

  <section class="section section-sage"><div class="container prose" data-animate="fade-up">
    <h2>What families should know</h2>
    <p>Aftercare is not a sign of failure — it is a wise part of protecting hard-earned progress.</p>
  </div></section>

  <section class="section section-alt"><div class="container">
    <h2>Frequently asked questions</h2>
    <div class="faq-list">
      <details class="faq-item"><summary>How long does aftercare last?</summary><div class="faq-body"><p>It varies. Some people benefit from shorter follow-ups; others prefer longer supportive contact.</p></div></details>
    </div>
  </div></section>

  <?php
  $related_slugs = ['relapse-prevention.php','family-counselling.php','skill-development-social-reintegration.php'];
  require __DIR__ . '/includes/related-services.php';
  $cta_wa_message = $wa_custom_message;
  $cta_title = 'Enquire about Aftercare & Follow-Up';
  require __DIR__ . '/includes/cta.php';
  ?>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
