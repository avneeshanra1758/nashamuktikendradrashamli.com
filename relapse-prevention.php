<?php
/** SERVICE: Relapse Prevention */
require_once __DIR__ . '/includes/config.php';
$page_title = 'Relapse Prevention Support in Shamli | Trigger & Craving Management';
$meta_description = 'Relapse prevention in Shamli — identifying triggers, craving-management strategies, stress skills and personalised recovery planning.';
$canonical_path = 'relapse-prevention.php';
$og_image = img_src('assets/images/service-relapse.jpg');
$wa_custom_message = 'Hello, I would like to enquire about Relapse Prevention.';
$breadcrumbs = [['label'=>'Home','url'=>'index.php'],['label'=>'Services','url'=>'services.php'],['label'=>'Relapse Prevention']];
$schema_json = json_encode(['@context'=>'https://schema.org','@type'=>'Service','name'=>'Relapse Prevention','provider'=>['@type'=>'Organization','name'=>$org_name],'areaServed'=>'Shamli, Uttar Pradesh','description'=>$meta_description], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE);
require __DIR__ . '/includes/header.php';
?>
<main id="main-content">
  <section class="page-hero"><div class="container">
    <?php require __DIR__ . '/includes/breadcrumb.php'; ?>
    <span class="eyebrow">Service 09</span>
    <h1>Relapse Prevention</h1>
    <p class="lead">Practical planning to recognise triggers, manage cravings and protect long-term recovery progress.</p>
    <div class="btn-group">
      <a class="btn btn-whatsapp" href="<?= e(wa_url($wa_custom_message)) ?>" target="_blank" rel="noopener noreferrer">Enquire on WhatsApp</a>
      <a class="btn btn-primary" href="tel:<?= e($phone_tel) ?>">Call Now</a>
    </div>
  </div></section>

  <section class="section section-alt"><div class="container split">
    <div class="prose" data-animate="fade-up">
      <h2>Recovery is an ongoing process</h2>
      <p>Leaving a structured programme — or making early progress at home — does not mean risk disappears. Stress, old friendships, celebrations, loneliness or sudden emotions can raise vulnerability. Relapse prevention helps people prepare for those moments with clarity rather than fear.</p>
      <p>Support includes identifying relapse triggers, craving-management strategies, stress and emotional management, and personalised relapse-prevention planning.</p>
    </div>
    <div class="media-frame" data-animate="fade-right">
      <img src="<?= e(img_src('assets/images/service-relapse.jpg')) ?>" alt="Person reflecting calmly while planning relapse prevention strategies" loading="lazy" width="800" height="560">
    </div>
  </div></section>

  <section class="section"><div class="container">
    <h2>Key support areas</h2>
    <ul class="support-list">
      <li><strong>Identifying relapse triggers</strong><br>Mapping high-risk people, places, feelings and times.</li>
      <li><strong>Craving-management strategies</strong><br>Simple actions that help ride out urges safely.</li>
      <li><strong>Stress and emotional management</strong><br>Skills for anger, sadness, boredom and pressure.</li>
      <li><strong>Personalised prevention planning</strong><br>A written or discussed plan for difficult days.</li>
    </ul>
  </div></section>

  <section class="section section-sage"><div class="container prose" data-animate="fade-up">
    <h2>What families should know</h2>
    <p>A lapse does not erase all progress. Responding early, reconnecting with counselling and reviewing the prevention plan can help people return to healthier choices.</p>
  </div></section>

  <section class="section section-alt"><div class="container">
    <h2>Frequently asked questions</h2>
    <div class="faq-list">
      <details class="faq-item"><summary>Is relapse prevention only after rehab?</summary><div class="faq-body"><p>It is useful during and after rehabilitation, and whenever someone is rebuilding healthier habits.</p></div></details>
    </div>
  </div></section>

  <?php
  $related_slugs = ['aftercare-follow-up.php','psychological-behavioural-therapy.php','individual-counselling.php','yoga-meditation.php'];
  require __DIR__ . '/includes/related-services.php';
  $cta_wa_message = $wa_custom_message;
  $cta_title = 'Ask about Relapse Prevention support';
  require __DIR__ . '/includes/cta.php';
  ?>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
