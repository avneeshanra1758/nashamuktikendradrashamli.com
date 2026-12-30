<?php
/**
 * SERVICE: Individual Counselling
 */
require_once __DIR__ . '/includes/config.php';

$page_title = 'Individual Counselling for Addiction in Shamli | One-to-One Support';
$meta_description = 'Individual counselling in Shamli for addiction-related behavioural support, motivation for recovery and emotional wellbeing at Rana Ji Nasha Mukti Trust.';
$canonical_path = 'individual-counselling.php';
$og_image = img_src('assets/images/service-individual.jpg');
$wa_custom_message = 'Hello, I would like to enquire about Individual Counselling.';
$breadcrumbs = [
    ['label' => 'Home', 'url' => 'index.php'],
    ['label' => 'Services', 'url' => 'services.php'],
    ['label' => 'Individual Counselling'],
];
$schema_json = json_encode(['@context'=>'https://schema.org','@type'=>'Service','name'=>'Individual Counselling','provider'=>['@type'=>'Organization','name'=>$org_name],'areaServed'=>'Shamli, Uttar Pradesh','description'=>$meta_description], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE);

require __DIR__ . '/includes/header.php';
?>

<main id="main-content">
  <section class="page-hero">
    <div class="container">
      <?php require __DIR__ . '/includes/breadcrumb.php'; ?>
      <span class="eyebrow">Service 04</span>
      <h1>Individual Counselling</h1>
      <p class="lead">One-to-one sessions that offer space to talk, understand and rebuild motivation for recovery.</p>
      <div class="btn-group">
        <a class="btn btn-whatsapp" href="<?= e(wa_url($wa_custom_message)) ?>" target="_blank" rel="noopener noreferrer">Enquire on WhatsApp</a>
        <a class="btn btn-primary" href="tel:<?= e($phone_tel) ?>">Call Now</a>
      </div>
    </div>
  </section>

  <section class="section section-alt">
    <div class="container split">
      <div class="prose" data-animate="fade-up">
        <h2>A private space to be heard</h2>
        <p>
          Many people carry their struggles quietly — guilt, fear, anger, sadness or the simple exhaustion of trying to change alone.
          Individual counselling provides a respectful, confidential setting to explore what is happening and what healthier steps might look like.
        </p>
        <p>
          Sessions can support addiction-related behavioural awareness, strengthen motivation for recovery and offer emotional and psychological support
          as people work through difficult feelings and daily challenges.
        </p>
      </div>
      <div class="media-frame" data-animate="fade-right">
        <img src="<?= e(img_src('assets/images/service-individual.jpg')) ?>" alt="One-to-one individual counselling session for addiction recovery support" loading="lazy" width="800" height="560">
      </div>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <h2>Key support areas</h2>
      <ul class="support-list">
        <li><strong>One-to-one counselling sessions</strong><br>Personal conversations focused on your story, goals and concerns.</li>
        <li><strong>Addiction-related behavioural support</strong><br>Understanding habits and patterns connected to substance use.</li>
        <li><strong>Motivation for recovery</strong><br>Building readiness and confidence to take the next practical step.</li>
        <li><strong>Emotional and psychological support</strong><br>Help processing stress, shame, anxiety and relationship strain.</li>
      </ul>
    </div>
  </section>

  <section class="section section-sage">
    <div class="container prose" data-animate="fade-up">
      <h2>Who may benefit</h2>
      <p>Anyone who wants private guidance — whether newly considering change or already in a recovery process — may find individual counselling helpful.</p>
      <h2>Recovery approach</h2>
      <p>Counselling works best when paired with supportive routines, family understanding where appropriate, and clear plans for high-risk situations.</p>
      <h2>What families should know</h2>
      <p>Respecting privacy matters. Encourage counselling without forcing every detail to be shared at home. Family sessions can run alongside individual work when useful.</p>
    </div>
  </section>

  <section class="section section-alt">
    <div class="container">
      <h2>Frequently asked questions</h2>
      <div class="faq-list">
        <details class="faq-item"><summary>Is counselling confidential?</summary><div class="faq-body"><p>Counselling is offered with respect for privacy. Limits may apply where safety risks require appropriate action.</p></div></details>
        <details class="faq-item"><summary>How often are sessions needed?</summary><div class="faq-body"><p>Frequency depends on individual needs and can be discussed during the first conversation.</p></div></details>
      </div>
    </div>
  </section>

  <?php
  $related_slugs = ['psychological-behavioural-therapy.php', 'family-counselling.php', 'group-therapy.php', 'relapse-prevention.php'];
  require __DIR__ . '/includes/related-services.php';
  $cta_wa_message = $wa_custom_message;
  $cta_title = 'Book an enquiry for Individual Counselling';
  require __DIR__ . '/includes/cta.php';
  ?>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
