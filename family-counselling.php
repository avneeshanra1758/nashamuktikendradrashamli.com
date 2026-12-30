<?php
/** SERVICE: Family Counselling */
require_once __DIR__ . '/includes/config.php';
$page_title = 'Family Counselling for Addiction in Shamli | Support for Families';
$meta_description = 'Family counselling in Shamli for addiction education, healthier communication, recovery support and family involvement in treatment planning.';
$canonical_path = 'family-counselling.php';
$og_image = img_src('assets/images/service-family.jpg');
$wa_custom_message = 'Hello, I would like to enquire about Family Counselling.';
$breadcrumbs = [['label'=>'Home','url'=>'index.php'],['label'=>'Services','url'=>'services.php'],['label'=>'Family Counselling']];
$schema_json = json_encode(['@context'=>'https://schema.org','@type'=>'Service','name'=>'Family Counselling','provider'=>['@type'=>'Organization','name'=>$org_name],'areaServed'=>'Shamli, Uttar Pradesh','description'=>$meta_description], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE);
require __DIR__ . '/includes/header.php';
?>
<main id="main-content">
  <section class="page-hero"><div class="container">
    <?php require __DIR__ . '/includes/breadcrumb.php'; ?>
    <span class="eyebrow">Service 06</span>
    <h1>Family Counselling</h1>
    <p class="lead">Guidance for families who want to understand addiction better and support recovery with clearer communication.</p>
    <div class="btn-group">
      <a class="btn btn-whatsapp" href="<?= e(wa_url($wa_custom_message)) ?>" target="_blank" rel="noopener noreferrer">Enquire on WhatsApp</a>
      <a class="btn btn-primary" href="tel:<?= e($phone_tel) ?>">Call Now</a>
    </div>
  </div></section>

  <section class="section section-alt"><div class="container split">
    <div class="prose" data-animate="fade-up">
      <h2>When addiction affects the whole household</h2>
      <p>Addiction rarely stays with one person. Parents, spouses, siblings and children can feel anxious, angry, helpless or drained. Family counselling creates a space to talk about these realities with structure and care.</p>
      <p>Sessions may include family education about addiction, improving communication, guidance for supporting recovery and involving the family in treatment planning — so everyone understands their role without carrying the entire burden alone.</p>
    </div>
    <div class="media-frame" data-animate="fade-right">
      <img src="<?= e(img_src('assets/images/service-family.jpg')) ?>" alt="Indian family participating in counselling for addiction recovery support" loading="lazy" width="800" height="560">
    </div>
  </div></section>

  <section class="section"><div class="container">
    <h2>Key support areas</h2>
    <ul class="support-list">
      <li><strong>Family education about addiction</strong><br>Clear explanations that reduce blame and increase understanding.</li>
      <li><strong>Improving communication</strong><br>Tools for calmer conversations and healthier boundaries.</li>
      <li><strong>Guidance for supporting recovery</strong><br>Practical ways to encourage change without enabling harmful patterns.</li>
      <li><strong>Family involvement in treatment planning</strong><br>Helping relatives stay informed and constructively engaged.</li>
    </ul>
  </div></section>

  <section class="section section-sage"><div class="container prose" data-animate="fade-up">
    <h2>Who may benefit</h2>
    <p>Families in Shamli and nearby areas who feel stuck in conflict, secrecy or exhaustion related to a loved one’s substance use may benefit from guided conversations.</p>
    <h2>What families should know</h2>
    <p>Supportive communication matters. Listening, setting clear boundaries and caring for the family’s own wellbeing can strengthen the recovery environment at home.</p>
  </div></section>

  <section class="section section-alt"><div class="container">
    <h2>Frequently asked questions</h2>
    <div class="faq-list">
      <details class="faq-item"><summary>Do all family members need to attend?</summary><div class="faq-body"><p>Not always. Even one or two motivated relatives can begin making communication healthier.</p></div></details>
      <details class="faq-item"><summary>Is family counselling only for crisis moments?</summary><div class="faq-body"><p>No. It can help before, during and after a structured recovery programme.</p></div></details>
    </div>
  </div></section>

  <?php
  $related_slugs = ['individual-counselling.php','aftercare-follow-up.php','relapse-prevention.php','rehabilitation-program.php'];
  require __DIR__ . '/includes/related-services.php';
  $cta_wa_message = $wa_custom_message;
  $cta_title = 'Talk to us about Family Counselling';
  require __DIR__ . '/includes/cta.php';
  ?>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
