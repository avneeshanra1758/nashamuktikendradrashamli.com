<?php
/** SERVICE: Group Therapy */
require_once __DIR__ . '/includes/config.php';
$page_title = 'Group Therapy for Addiction Recovery in Shamli | Peer Support';
$meta_description = 'Group therapy and peer-support sessions in Shamli for sharing recovery experiences, group counselling and building social confidence.';
$canonical_path = 'group-therapy.php';
$og_image = img_src('assets/images/service-group.jpg');
$wa_custom_message = 'Hello, I would like to enquire about Group Therapy.';
$breadcrumbs = [['label'=>'Home','url'=>'index.php'],['label'=>'Services','url'=>'services.php'],['label'=>'Group Therapy']];
$schema_json = json_encode(['@context'=>'https://schema.org','@type'=>'Service','name'=>'Group Therapy','provider'=>['@type'=>'Organization','name'=>$org_name],'areaServed'=>'Shamli, Uttar Pradesh','description'=>$meta_description], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE);
require __DIR__ . '/includes/header.php';
?>
<main id="main-content">
  <section class="page-hero"><div class="container">
    <?php require __DIR__ . '/includes/breadcrumb.php'; ?>
    <span class="eyebrow">Service 07</span>
    <h1>Group Therapy</h1>
    <p class="lead">Safe, respectful peer-support sessions where people can share experiences and rebuild social confidence.</p>
    <div class="btn-group">
      <a class="btn btn-whatsapp" href="<?= e(wa_url($wa_custom_message)) ?>" target="_blank" rel="noopener noreferrer">Enquire on WhatsApp</a>
      <a class="btn btn-primary" href="tel:<?= e($phone_tel) ?>">Call Now</a>
    </div>
  </div></section>

  <section class="section section-alt"><div class="container split">
    <div class="prose" data-animate="fade-up">
      <h2>Healing through shared understanding</h2>
      <p>Many people feel alone in addiction. Group therapy offers a structured setting for peer-support sessions, group counselling and sharing recovery experiences — reminding participants that change is possible and that they are not the only ones facing these struggles.</p>
      <p>In a respectful group, members can practise communication, receive encouragement and build social confidence that carries into family and community life.</p>
    </div>
    <div class="media-frame" data-animate="fade-right">
      <img src="<?= e(img_src('assets/images/service-group.jpg')) ?>" alt="Group therapy circle supporting addiction recovery through peer connection" loading="lazy" width="800" height="560">
    </div>
  </div></section>

  <section class="section"><div class="container">
    <h2>Key support areas</h2>
    <ul class="support-list">
      <li><strong>Peer-support sessions</strong><br>Encouragement from others who understand recovery challenges.</li>
      <li><strong>Group counselling</strong><br>Guided discussions with clear boundaries and respect.</li>
      <li><strong>Sharing recovery experiences</strong><br>Learning from one another’s strategies and setbacks.</li>
      <li><strong>Building social confidence</strong><br>Practising connection in a supportive environment.</li>
    </ul>
  </div></section>

  <section class="section section-sage"><div class="container prose" data-animate="fade-up">
    <h2>What families should know</h2>
    <p>Group work complements individual counselling. It does not replace private sessions when personal issues need more confidential attention.</p>
  </div></section>

  <section class="section section-alt"><div class="container">
    <h2>Frequently asked questions</h2>
    <div class="faq-list">
      <details class="faq-item"><summary>Do I have to share everything in group?</summary><div class="faq-body"><p>No. Participation is encouraged at a comfortable pace, with respect for privacy.</p></div></details>
    </div>
  </div></section>

  <?php
  $related_slugs = ['individual-counselling.php','rehabilitation-program.php','skill-development-social-reintegration.php'];
  require __DIR__ . '/includes/related-services.php';
  $cta_wa_message = $wa_custom_message;
  $cta_title = 'Enquire about Group Therapy';
  require __DIR__ . '/includes/cta.php';
  ?>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
