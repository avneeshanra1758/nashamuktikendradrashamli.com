<?php
/**
 * SERVICE: Alcohol De-Addiction Treatment
 * Easy editing — update sections marked by comments below.
 */
require_once __DIR__ . '/includes/config.php';

$page_title = 'Alcohol De-Addiction Treatment in Shamli | Nasha Mukti Support';
$meta_description = 'Alcohol de-addiction treatment and recovery-focused counselling in Shamli. Support for craving awareness, trigger management and long-term recovery guidance near Kairana–Panipat Road.';
$canonical_path = 'alcohol-de-addiction-treatment.php';
$og_image = img_src('assets/images/service-alcohol.jpg');
$wa_custom_message = 'Hello, I would like to enquire about Alcohol De-Addiction Treatment.';
$breadcrumbs = [
    ['label' => 'Home', 'url' => 'index.php'],
    ['label' => 'Services', 'url' => 'services.php'],
    ['label' => 'Alcohol De-Addiction Treatment'],
];
$schema_json = json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Service',
    'name' => 'Alcohol De-Addiction Treatment',
    'provider' => ['@type' => 'Organization', 'name' => $org_name],
    'areaServed' => 'Shamli, Uttar Pradesh',
    'description' => $meta_description,
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

require __DIR__ . '/includes/header.php';
?>

<main id="main-content">
  <!-- HERO -->
  <section class="page-hero">
    <div class="container">
      <?php require __DIR__ . '/includes/breadcrumb.php'; ?>
      <span class="eyebrow">Service 01</span>
      <h1>Alcohol De-Addiction Treatment</h1>
      <p class="lead">Structured, compassionate support for individuals and families dealing with alcohol dependency in Shamli and nearby areas.</p>
      <div class="btn-group">
        <a class="btn btn-whatsapp" href="<?= e(wa_url($wa_custom_message)) ?>" target="_blank" rel="noopener noreferrer">Enquire on WhatsApp</a>
        <a class="btn btn-primary" href="tel:<?= e($phone_tel) ?>">Call <?= e($phone_display) ?></a>
      </div>
    </div>
  </section>

  <!-- INTRODUCTION -->
  <section class="section section-alt">
    <div class="container split">
      <div class="prose" data-animate="fade-up">
        <h2>Understanding alcohol dependency</h2>
        <p>
          Alcohol dependence can affect physical health, emotions, relationships and daily life. What often begins as occasional drinking
          can gradually become harder to control, leaving individuals and families feeling stuck, worried or exhausted.
        </p>
        <p>
          At Rana Ji Nasha Mukti Yog Evam Meditation Trust, alcohol de-addiction support focuses on recovery-oriented counselling,
          awareness of cravings and triggers, and practical guidance for longer-term change. We do not promise quick cures.
          We offer structured support so people can work toward healthier routines with dignity.
        </p>
      </div>
      <div class="media-frame" data-animate="fade-right">
        <img src="<?= e(img_src('assets/images/service-alcohol.jpg')) ?>" alt="Indian counsellor providing alcohol addiction recovery support in a calm setting" loading="lazy" width="800" height="560">
      </div>
    </div>
  </section>

  <!-- KEY SUPPORT AREAS -->
  <section class="section">
    <div class="container">
      <div class="section-head" data-animate="fade-up">
        <span class="eyebrow">What This Service Focuses On</span>
        <h2>Key support areas</h2>
      </div>
      <ul class="support-list">
        <li><strong>Alcohol dependency treatment support</strong><br>Guidance that addresses habits, motivation and the impact of alcohol on daily functioning.</li>
        <li><strong>Recovery-focused counselling</strong><br>One-to-one conversations that help people understand patterns and rebuild healthier choices.</li>
        <li><strong>Craving and trigger management</strong><br>Practical ways to recognise high-risk moments and respond with healthier coping skills.</li>
        <li><strong>Long-term recovery support</strong><br>Orientation toward relapse prevention, family involvement and continued aftercare.</li>
      </ul>
    </div>
  </section>

  <!-- WHO MAY BENEFIT -->
  <section class="section section-sage">
    <div class="container prose" data-animate="fade-up">
      <h2>Who may benefit</h2>
      <p>
        This service may help individuals who are struggling to reduce or stop drinking, as well as families who want clearer guidance
        on how to support a loved one. People from Shamli, Kairana, Panipat and nearby areas of western Uttar Pradesh often reach out
        when alcohol use has begun to disrupt work, health or home life.
      </p>
      <h2>Recovery approach</h2>
      <p>
        Support typically begins with understanding the person’s history and current challenges. Counselling, behavioural awareness,
        rehabilitation routines and wellness practices can then be combined according to individual needs. Where medical concerns arise —
        including withdrawal risks — appropriate professional medical care should be sought.
      </p>
      <h2>What families should know</h2>
      <p>
        Change rarely happens overnight. Encouragement, consistent boundaries and family counselling can make the home environment
        more supportive. Shame and constant conflict often make recovery harder; calm communication usually helps more.
      </p>
    </div>
  </section>

  <!-- FAQ -->
  <section class="section section-alt">
    <div class="container">
      <h2 data-animate="fade-up">Frequently asked questions</h2>
      <div class="faq-list">
        <details class="faq-item"><summary>Is alcohol de-addiction only about stopping drinking?</summary><div class="faq-body"><p>Stopping or reducing alcohol is important, but lasting recovery also involves emotional support, routines, relationships and plans for difficult moments.</p></div></details>
        <details class="faq-item"><summary>Can family members be involved?</summary><div class="faq-body"><p>Yes. Family counselling can help relatives understand addiction and learn more supportive ways to communicate.</p></div></details>
        <details class="faq-item"><summary>How do I start an enquiry?</summary><div class="faq-body"><p>Call <?= e($phone_display) ?> or WhatsApp <?= e($whatsapp_display) ?> to discuss alcohol recovery support in Shamli.</p></div></details>
      </div>
    </div>
  </section>

  <?php
  $related_slugs = ['individual-counselling.php', 'psychological-behavioural-therapy.php', 'relapse-prevention.php', 'aftercare-follow-up.php', 'yoga-meditation.php'];
  require __DIR__ . '/includes/related-services.php';
  $cta_title = 'Enquire about Alcohol De-Addiction Treatment';
  $cta_text = 'Talk to us about recovery-focused support for alcohol dependency in Shamli.';
  $cta_wa_message = $wa_custom_message;
  require __DIR__ . '/includes/cta.php';
  ?>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
