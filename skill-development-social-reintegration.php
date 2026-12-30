<?php
/** SERVICE: Skill Development & Social Reintegration */
require_once __DIR__ . '/includes/config.php';
$page_title = 'Skill Development & Social Reintegration in Shamli | Confidence Building';
$meta_description = 'Skill development and social reintegration support in Shamli — life skills, vocational guidance, confidence building and return to family and society.';
$canonical_path = 'skill-development-social-reintegration.php';
$og_image = img_src('assets/images/service-skills.jpg');
$wa_custom_message = 'Hello, I would like to enquire about Skill Development and Social Reintegration.';
$breadcrumbs = [['label'=>'Home','url'=>'index.php'],['label'=>'Services','url'=>'services.php'],['label'=>'Skill Development & Social Reintegration']];
$schema_json = json_encode(['@context'=>'https://schema.org','@type'=>'Service','name'=>'Skill Development & Social Reintegration','provider'=>['@type'=>'Organization','name'=>$org_name],'areaServed'=>'Shamli, Uttar Pradesh','description'=>$meta_description], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE);
require __DIR__ . '/includes/header.php';
?>
<main id="main-content">
  <section class="page-hero"><div class="container">
    <?php require __DIR__ . '/includes/breadcrumb.php'; ?>
    <span class="eyebrow">Service 11</span>
    <h1>Skill Development &amp; Social Reintegration</h1>
    <p class="lead">Rebuilding confidence, routines and readiness to return to family and community life.</p>
    <div class="btn-group">
      <a class="btn btn-whatsapp" href="<?= e(wa_url($wa_custom_message)) ?>" target="_blank" rel="noopener noreferrer">Enquire on WhatsApp</a>
      <a class="btn btn-primary" href="tel:<?= e($phone_tel) ?>">Call Now</a>
    </div>
  </div></section>

  <section class="section section-alt"><div class="container split">
    <div class="prose" data-animate="fade-up">
      <h2>Returning to life with dignity</h2>
      <p>After addiction has disrupted work, studies or relationships, many people feel unsure how to start again. Skill development and social reintegration support focuses on life-skills training, vocational or skill-development guidance, building self-confidence and preparing for a healthier return to family and society.</p>
      <p>The goal is not perfection overnight — it is steady rebuilding of responsibility, communication and everyday capability.</p>
    </div>
    <div class="media-frame" data-animate="fade-right">
      <img src="<?= e(img_src('assets/images/service-skills.jpg')) ?>" alt="People learning skills together to support social reintegration after recovery" loading="lazy" width="800" height="560">
    </div>
  </div></section>

  <section class="section"><div class="container">
    <h2>Key support areas</h2>
    <ul class="support-list">
      <li><strong>Life-skills training</strong><br>Everyday abilities that support independence and stability.</li>
      <li><strong>Vocational / skill-development support</strong><br>Guidance that encourages productive engagement and purpose.</li>
      <li><strong>Building self-confidence</strong><br>Small wins that restore belief in one’s capacity to change.</li>
      <li><strong>Support for returning to family and society</strong><br>Preparation for relationships, routines and community life.</li>
    </ul>
  </div></section>

  <section class="section section-sage"><div class="container prose" data-animate="fade-up">
    <h2>What families should know</h2>
    <p>Patience and realistic expectations help. Celebrate effort, offer structure at home and stay connected with aftercare when needed.</p>
  </div></section>

  <section class="section section-alt"><div class="container">
    <h2>Frequently asked questions</h2>
    <div class="faq-list">
      <details class="faq-item"><summary>Is this only for young people?</summary><div class="faq-body"><p>No. Adults of different ages may benefit from confidence-building and reintegration support.</p></div></details>
    </div>
  </div></section>

  <?php
  $related_slugs = ['rehabilitation-program.php','aftercare-follow-up.php','group-therapy.php','family-counselling.php'];
  require __DIR__ . '/includes/related-services.php';
  $cta_wa_message = $wa_custom_message;
  $cta_title = 'Enquire about Skill Development support';
  require __DIR__ . '/includes/cta.php';
  ?>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
