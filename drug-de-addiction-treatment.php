<?php
/**
 * SERVICE: Drug De-Addiction Treatment
 */
require_once __DIR__ . '/includes/config.php';

$page_title = 'Drug De-Addiction Treatment in Shamli | Substance Recovery Support';
$meta_description = 'Drug de-addiction treatment in Shamli with individual recovery plans, behavioural support and progress monitoring at Rana Ji Nasha Mukti Yog Evam Meditation Trust.';
$canonical_path = 'drug-de-addiction-treatment.php';
$og_image = img_src('assets/images/service-drug.jpg');
$wa_custom_message = 'Hello, I would like to enquire about Drug De-Addiction Treatment.';
$breadcrumbs = [
    ['label' => 'Home', 'url' => 'index.php'],
    ['label' => 'Services', 'url' => 'services.php'],
    ['label' => 'Drug De-Addiction Treatment'],
];
$schema_json = json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Service',
    'name' => 'Drug De-Addiction Treatment',
    'provider' => ['@type' => 'Organization', 'name' => $org_name],
    'areaServed' => 'Shamli, Uttar Pradesh',
    'description' => $meta_description,
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

require __DIR__ . '/includes/header.php';
?>

<main id="main-content">
  <section class="page-hero">
    <div class="container">
      <?php require __DIR__ . '/includes/breadcrumb.php'; ?>
      <span class="eyebrow">Service 02</span>
      <h1>Drug De-Addiction Treatment</h1>
      <p class="lead">Individualised support for substance dependency, with counselling, behavioural guidance and careful progress monitoring.</p>
      <div class="btn-group">
        <a class="btn btn-whatsapp" href="<?= e(wa_url($wa_custom_message)) ?>" target="_blank" rel="noopener noreferrer">Enquire on WhatsApp</a>
        <a class="btn btn-primary" href="tel:<?= e($phone_tel) ?>">Call Now</a>
      </div>
    </div>
  </section>

  <section class="section section-alt">
    <div class="container split">
      <div class="prose" data-animate="fade-up">
        <h2>Structured recovery for substance dependency</h2>
        <p>
          Drug dependence can take over attention, finances, relationships and health. Families often feel frightened and unsure how to help.
          A structured recovery approach can create clarity — starting with understanding the person’s needs and building a realistic support plan.
        </p>
        <p>
          Our drug de-addiction support emphasises individual recovery plans, behavioural support and regular progress monitoring.
          Outcomes depend on many factors, including motivation, health, family support and medical needs. We focus on compassionate,
          step-by-step guidance rather than unrealistic promises.
        </p>
      </div>
      <div class="media-frame" data-animate="fade-right">
        <img src="<?= e(img_src('assets/images/service-drug.jpg')) ?>" alt="Supportive counselling session for drug de-addiction treatment in India" loading="lazy" width="800" height="560">
      </div>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <h2 data-animate="fade-up">Key support areas</h2>
      <ul class="support-list">
        <li><strong>Treatment for substance dependency</strong><br>Support focused on reducing harmful use and rebuilding healthier patterns of living.</li>
        <li><strong>Individual recovery plans</strong><br>Plans shaped around personal history, readiness and family context.</li>
        <li><strong>Behavioural support</strong><br>Help recognising triggers, managing impulses and practising alternative responses.</li>
        <li><strong>Regular progress monitoring</strong><br>Ongoing review so support can stay relevant as needs change.</li>
      </ul>
    </div>
  </section>

  <section class="section section-sage">
    <div class="container prose" data-animate="fade-up">
      <h2>Who may benefit</h2>
      <p>Individuals using substances in ways that harm health or daily life, and families seeking guidance in Shamli and surrounding regions, may benefit from a confidential first conversation.</p>
      <h2>Recovery approach</h2>
      <p>Support may combine counselling, psychological and behavioural therapy, rehabilitation routines, family involvement and relapse-prevention planning. If withdrawal or medical complications are possible, qualified medical supervision should be considered.</p>
      <h2>What families should know</h2>
      <p>Recovery is rarely linear. Encouraging treatment engagement, attending family sessions and maintaining calm, consistent support at home can make a meaningful difference.</p>
    </div>
  </section>

  <section class="section section-alt">
    <div class="container">
      <h2>Frequently asked questions</h2>
      <div class="faq-list">
        <details class="faq-item"><summary>Is every drug recovery plan the same?</summary><div class="faq-body"><p>No. Individual recovery plans are important because histories, substances, health and family situations differ.</p></div></details>
        <details class="faq-item"><summary>Will progress be reviewed?</summary><div class="faq-body"><p>Yes. Regular progress monitoring helps keep support practical and responsive.</p></div></details>
        <details class="faq-item"><summary>How can I enquire?</summary><div class="faq-body"><p>WhatsApp <?= e($whatsapp_display) ?> or call <?= e($phone_display) ?> for drug de-addiction support in Shamli.</p></div></details>
      </div>
    </div>
  </section>

  <?php
  $related_slugs = ['individual-counselling.php', 'psychological-behavioural-therapy.php', 'rehabilitation-program.php', 'relapse-prevention.php', 'detoxification-program.php'];
  require __DIR__ . '/includes/related-services.php';
  $cta_title = 'Enquire about Drug De-Addiction Treatment';
  $cta_wa_message = $wa_custom_message;
  require __DIR__ . '/includes/cta.php';
  ?>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
