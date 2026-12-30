<?php
/** SERVICE: Psychological & Behavioural Therapy */
require_once __DIR__ . '/includes/config.php';
$page_title = 'Psychological & Behavioural Therapy in Shamli | Coping Skills Support';
$meta_description = 'Psychological and behavioural therapy in Shamli for behaviour modification, stress management, coping skills and addiction trigger awareness.';
$canonical_path = 'psychological-behavioural-therapy.php';
$og_image = img_src('assets/images/service-therapy.jpg');
$wa_custom_message = 'Hello, I would like to enquire about Psychological and Behavioural Therapy.';
$breadcrumbs = [['label'=>'Home','url'=>'index.php'],['label'=>'Services','url'=>'services.php'],['label'=>'Psychological & Behavioural Therapy']];
$schema_json = json_encode(['@context'=>'https://schema.org','@type'=>'Service','name'=>'Psychological & Behavioural Therapy','provider'=>['@type'=>'Organization','name'=>$org_name],'areaServed'=>'Shamli, Uttar Pradesh','description'=>$meta_description], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE);
require __DIR__ . '/includes/header.php';
?>
<main id="main-content">
  <section class="page-hero"><div class="container">
    <?php require __DIR__ . '/includes/breadcrumb.php'; ?>
    <span class="eyebrow">Service 05</span>
    <h1>Psychological &amp; Behavioural Therapy</h1>
    <p class="lead">Support to understand patterns, manage stress and build practical coping skills for recovery.</p>
    <div class="btn-group">
      <a class="btn btn-whatsapp" href="<?= e(wa_url($wa_custom_message)) ?>" target="_blank" rel="noopener noreferrer">Enquire on WhatsApp</a>
      <a class="btn btn-primary" href="tel:<?= e($phone_tel) ?>">Call Now</a>
    </div>
  </div></section>

  <section class="section section-alt"><div class="container split">
    <div class="prose" data-animate="fade-up">
      <h2>Understanding patterns that keep addiction in place</h2>
      <p>Behavioural support can help individuals recognise how thoughts, emotions and situations lead toward substance use. By identifying addiction triggers and practising new responses, people can gradually strengthen healthier choices.</p>
      <p>This service focuses on behaviour modification, stress management, coping-skills development and trigger identification — always as part of a broader recovery approach, not as a standalone guarantee.</p>
    </div>
    <div class="media-frame" data-animate="fade-right">
      <img src="<?= e(img_src('assets/images/service-therapy.jpg')) ?>" alt="Psychological and behavioural therapy session supporting addiction recovery" loading="lazy" width="800" height="560">
    </div>
  </div></section>

  <section class="section"><div class="container">
    <h2>Key support areas</h2>
    <ul class="support-list">
      <li><strong>Behaviour modification</strong><br>Working on habits and responses that reinforce substance use.</li>
      <li><strong>Stress management</strong><br>Learning calmer ways to handle pressure without turning to substances.</li>
      <li><strong>Coping-skills development</strong><br>Building tools for cravings, conflict, boredom and emotional pain.</li>
      <li><strong>Identification of addiction triggers</strong><br>Mapping people, places, feelings and situations that raise risk.</li>
    </ul>
  </div></section>

  <section class="section section-sage"><div class="container prose" data-animate="fade-up">
    <h2>Who may benefit</h2>
    <p>People who feel stuck in repeating cycles, or who want clearer strategies for stress and triggers, may benefit from behavioural therapy alongside counselling.</p>
    <h2>What families should know</h2>
    <p>Change in behaviour takes practice. Celebrate small improvements and avoid treating setbacks as total failure.</p>
  </div></section>

  <section class="section section-alt"><div class="container">
    <h2>Frequently asked questions</h2>
    <div class="faq-list">
      <details class="faq-item"><summary>Is this the same as individual counselling?</summary><div class="faq-body"><p>They overlap. Behavioural therapy places extra focus on patterns, triggers and skill practice.</p></div></details>
      <details class="faq-item"><summary>Can it help with relapse risk?</summary><div class="faq-body"><p>Yes. Trigger awareness and coping skills are central to relapse-prevention planning.</p></div></details>
    </div>
  </div></section>

  <?php
  $related_slugs = ['individual-counselling.php','relapse-prevention.php','group-therapy.php','yoga-meditation.php'];
  require __DIR__ . '/includes/related-services.php';
  $cta_wa_message = $wa_custom_message;
  $cta_title = 'Enquire about Behavioural Therapy';
  require __DIR__ . '/includes/cta.php';
  ?>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
