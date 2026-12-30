<?php
/** SERVICE: Yoga & Meditation */
require_once __DIR__ . '/includes/config.php';

$page_title = 'Yoga & Meditation in Shamli | Mindfulness for Recovery Support';
$meta_description = 'Yoga and meditation in Shamli to support mindfulness, relaxation, healthy routine and emotional balance as part of addiction recovery — not as a standalone cure.';
$canonical_path = 'yoga-meditation.php';
$og_image = img_src('assets/images/service-yoga.jpg');
$wa_custom_message = 'Hello, I would like to enquire about Yoga and Meditation support.';
$breadcrumbs = [
    ['label' => 'Home', 'url' => 'index.php'],
    ['label' => 'Services', 'url' => 'services.php'],
    ['label' => 'Yoga & Meditation'],
];
$schema_json = json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Service',
    'name' => 'Yoga & Meditation',
    'provider' => ['@type' => 'Organization', 'name' => $org_name],
    'areaServed' => 'Shamli, Uttar Pradesh',
    'description' => $meta_description,
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

$support_points = [
    ['title' => 'Daily yoga sessions', 'text' => 'Movement and breath practices that encourage discipline and calm.'],
    ['title' => 'Guided meditation', 'text' => 'Simple mindfulness practices for focus and emotional settling.'],
    ['title' => 'Stress & relaxation', 'text' => 'Tools that complement behavioural coping skills in recovery.'],
    ['title' => 'Positive lifestyle', 'text' => 'Habits that support self-awareness and healthier daily living.'],
];

require __DIR__ . '/includes/header.php';
?>
<main id="main-content" class="page-service">
  <section class="page-hero page-hero-service">
    <div class="container">
      <?php require __DIR__ . '/includes/breadcrumb.php'; ?>
      <span class="eyebrow">Service 12</span>
      <h1>Yoga &amp; Meditation</h1>
      <p class="lead">
        Supportive wellness practices for mindfulness, relaxation and a calmer daily rhythm —
        alongside counselling and rehabilitation.
      </p>
      <div class="btn-group service-hero-actions">
        <a class="btn btn-whatsapp" href="<?= e(wa_url($wa_custom_message)) ?>" target="_blank" rel="noopener noreferrer">Enquire on WhatsApp</a>
        <a class="btn btn-primary" href="tel:<?= e($phone_tel) ?>">Call Now</a>
      </div>
    </div>
  </section>

  <section class="section section-alt">
    <div class="container service-split">
      <div class="prose" data-animate="fade-up">
        <h2>Wellness practices that support emotional balance</h2>
        <p>
          Yoga and meditation can help people reconnect with breath, body and present-moment awareness.
          For many on a recovery path, these practices support relaxation, healthier routines and a gentler relationship with stress.
        </p>
        <p>
          <strong>Important:</strong> Yoga and meditation alone do not cure addiction. They work best as supportive wellness practices
          within a wider plan that may include counselling, rehabilitation, family support and aftercare.
        </p>
      </div>
      <div class="media-frame service-media" data-animate="fade-up">
        <img
          src="<?= e(asset_img('assets/images/service-yoga.jpg')) ?>"
          alt="Indian people practising yoga and meditation for wellness and emotional balance"
          loading="lazy"
          width="800"
          height="560"
        >
      </div>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="section-head" data-animate="fade-up">
        <span class="eyebrow">What we offer</span>
        <h2>Key support areas</h2>
        <p>Clear wellness practices that sit alongside counselling — not instead of it.</p>
      </div>
      <ul class="support-list support-list-cards">
        <?php foreach ($support_points as $i => $point): ?>
          <li data-animate="fade-up">
            <span class="support-num"><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
            <div class="support-copy">
              <strong><?= e($point['title']) ?></strong>
              <span><?= e($point['text']) ?></span>
            </div>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </section>

  <section class="section section-sage">
    <div class="container service-info-grid">
      <article class="service-info-card" data-animate="fade-up">
        <h2>Who may benefit</h2>
        <p>
          Individuals seeking calmer routines, families encouraging healthy lifestyle change,
          and anyone combining wellness with counselling in Shamli may find these practices helpful.
        </p>
      </article>
      <article class="service-info-card" data-animate="fade-up">
        <h2>What families should know</h2>
        <p>
          Encourage consistency without pressure. Even short daily practices can support emotional balance
          when paired with broader recovery work.
        </p>
      </article>
    </div>
  </section>

  <section class="section section-alt">
    <div class="container">
      <div class="section-head" data-animate="fade-up">
        <span class="eyebrow">FAQ</span>
        <h2>Frequently asked questions</h2>
      </div>
      <div class="faq-list">
        <details class="faq-item" data-animate="fade-up">
          <summary>Can yoga replace counselling?</summary>
          <div class="faq-body">
            <p>No. Yoga can support wellbeing, but counselling and structured recovery support address addiction patterns more directly.</p>
          </div>
        </details>
        <details class="faq-item" data-animate="fade-up">
          <summary>Do I need prior yoga experience?</summary>
          <div class="faq-body">
            <p>No. Practices can be introduced gently according to comfort and ability.</p>
          </div>
        </details>
      </div>
    </div>
  </section>

  <?php
  $related_slugs = ['rehabilitation-program.php', 'relapse-prevention.php', 'individual-counselling.php', 'aftercare-follow-up.php'];
  require __DIR__ . '/includes/related-services.php';
  $cta_wa_message = $wa_custom_message;
  $cta_title = 'Explore Yoga & Meditation support';
  $cta_text = 'Speak with us to learn how wellness practices can sit alongside counselling and rehabilitation in Shamli.';
  require __DIR__ . '/includes/cta.php';
  ?>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
