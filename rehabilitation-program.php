<?php
/** SERVICE: Rehabilitation Program */
require_once __DIR__ . '/includes/config.php';
$page_title = 'Rehabilitation Centre Support in Shamli | Recovery-Oriented Program';
$meta_description = 'Rehabilitation program in Shamli focused on healthy daily routine, discipline, life-skills development and recovery-oriented activities.';
$canonical_path = 'rehabilitation-program.php';
$og_image = img_src('assets/images/service-rehab.jpg');
$wa_custom_message = 'Hello, I would like to enquire about the Rehabilitation Program.';
$breadcrumbs = [['label'=>'Home','url'=>'index.php'],['label'=>'Services','url'=>'services.php'],['label'=>'Rehabilitation Program']];
$schema_json = json_encode(['@context'=>'https://schema.org','@type'=>'Service','name'=>'Rehabilitation Program','provider'=>['@type'=>'Organization','name'=>$org_name],'areaServed'=>'Shamli, Uttar Pradesh','description'=>$meta_description], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE);
require __DIR__ . '/includes/header.php';
?>
<main id="main-content">
  <section class="page-hero"><div class="container">
    <?php require __DIR__ . '/includes/breadcrumb.php'; ?>
    <span class="eyebrow">Service 08</span>
    <h1>Rehabilitation Program</h1>
    <p class="lead">A recovery-oriented programme that rebuilds daily structure, responsibility and life skills.</p>
    <div class="btn-group">
      <a class="btn btn-whatsapp" href="<?= e(wa_url($wa_custom_message)) ?>" target="_blank" rel="noopener noreferrer">Enquire on WhatsApp</a>
      <a class="btn btn-primary" href="tel:<?= e($phone_tel) ?>">Call Now</a>
    </div>
  </div></section>

  <section class="section section-alt"><div class="container split">
    <div class="prose" data-animate="fade-up">
      <h2>Rehabilitation as a way of rebuilding life</h2>
      <p>Rehabilitation is more than removing substances from daily use. It is about restoring rhythm — waking with purpose, practising discipline, learning life skills and taking part in recovery-oriented activities that strengthen confidence.</p>
      <p>At the Trust in Shamli, rehabilitation support emphasises healthy daily routine, responsibility, skill-building and activities that prepare individuals for a more stable life with family and community.</p>
    </div>
    <div class="media-frame" data-animate="fade-right">
      <img src="<?= e(img_src('assets/images/service-rehab.jpg')) ?>" alt="People engaged in healthy rehabilitation and wellness routine activities" loading="lazy" width="800" height="560">
    </div>
  </div></section>

  <section class="section"><div class="container">
    <h2>Key support areas</h2>
    <ul class="support-list">
      <li><strong>Healthy daily routine</strong><br>Structure around rest, activity, reflection and meaningful tasks.</li>
      <li><strong>Discipline and responsibility</strong><br>Practising accountability in small, consistent ways.</li>
      <li><strong>Life-skills development</strong><br>Building abilities needed for everyday independence.</li>
      <li><strong>Recovery-oriented activities</strong><br>Engagement that supports focus, wellbeing and self-respect.</li>
    </ul>
  </div></section>

  <section class="section section-sage"><div class="container prose" data-animate="fade-up">
    <h2>Who may benefit</h2>
    <p>Individuals who need structure after chaotic substance use, and families seeking a clearer rehabilitation pathway near Shamli, may benefit from this programme.</p>
    <h2>What families should know</h2>
    <p>Rehabilitation works best when home life later continues some of the healthy routines practised during the programme.</p>
  </div></section>

  <section class="section section-alt"><div class="container">
    <h2>Frequently asked questions</h2>
    <div class="faq-list">
      <details class="faq-item"><summary>Is rehabilitation only physical care?</summary><div class="faq-body"><p>No. It includes emotional support, routines, skills and preparation for social reintegration.</p></div></details>
    </div>
  </div></section>

  <?php
  $related_slugs = ['skill-development-social-reintegration.php','yoga-meditation.php','aftercare-follow-up.php','relapse-prevention.php'];
  require __DIR__ . '/includes/related-services.php';
  $cta_wa_message = $wa_custom_message;
  $cta_title = 'Enquire about Rehabilitation in Shamli';
  require __DIR__ . '/includes/cta.php';
  ?>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
