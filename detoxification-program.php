<?php
/**
 * SERVICE: Detoxification Program
 * Medically responsible wording — do not overclaim.
 */
require_once __DIR__ . '/includes/config.php';

$page_title = 'Detoxification Program in Shamli | Supervised Withdrawal Awareness';
$meta_description = 'Learn about detoxification support in Shamli, including supervised detox awareness, withdrawal management considerations and individual treatment planning. Medical supervision may be required.';
$canonical_path = 'detoxification-program.php';
$og_image = img_src('assets/images/service-detox.jpg');
$wa_custom_message = 'Hello, I would like to enquire about the Detoxification Program.';
$breadcrumbs = [
    ['label' => 'Home', 'url' => 'index.php'],
    ['label' => 'Services', 'url' => 'services.php'],
    ['label' => 'Detoxification Program'],
];
$schema_json = json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Service',
    'name' => 'Detoxification Program',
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
      <span class="eyebrow">Service 03</span>
      <h1>Detoxification Program</h1>
      <p class="lead">Careful, responsible support around detoxification planning — with clear awareness that some withdrawals need qualified medical supervision.</p>
      <div class="btn-group">
        <a class="btn btn-whatsapp" href="<?= e(wa_url($wa_custom_message)) ?>" target="_blank" rel="noopener noreferrer">Enquire on WhatsApp</a>
        <a class="btn btn-primary" href="tel:<?= e($phone_tel) ?>">Call Now</a>
      </div>
    </div>
  </section>

  <section class="section section-alt">
    <div class="container split">
      <div class="prose" data-animate="fade-up">
        <h2>Detoxification with safety in mind</h2>
        <p>
          Detoxification is the process of allowing the body to clear substances while managing withdrawal symptoms.
          For some people and some substances, this stage can be uncomfortable; for others, it can be medically serious.
        </p>
        <p>
          Rana Ji Nasha Mukti Yog Evam Meditation Trust approaches detoxification support responsibly. Supervised detoxification,
          withdrawal management awareness, medical monitoring where available, and individual treatment planning are discussed
          as part of a broader recovery pathway. Yoga, counselling or centre-based support do not replace emergency medical treatment.
        </p>
        <div class="note-box">
          <strong>Important:</strong> If someone is experiencing severe withdrawal, seizures, chest pain, confusion, breathing difficulty
          or other emergency symptoms, seek immediate medical care at a hospital or call local emergency services.
        </div>
      </div>
      <div class="media-frame" data-animate="fade-right">
        <img src="<?= e(img_src('assets/images/service-detox.jpg')) ?>" alt="Calm clinical wellness environment representing careful detoxification planning" loading="lazy" width="800" height="560">
      </div>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <h2>Key support areas</h2>
      <ul class="support-list">
        <li><strong>Supervised detoxification support</strong><br>Planning detox with attention to safety, comfort and next steps in recovery.</li>
        <li><strong>Withdrawal management awareness</strong><br>Helping families understand that withdrawal severity can vary and may need medical care.</li>
        <li><strong>Medical monitoring where available</strong><br>Encouraging appropriate clinical oversight when substance withdrawal risks are significant.</li>
        <li><strong>Individual treatment planning</strong><br>Connecting detox support with counselling, rehabilitation and aftercare planning.</li>
      </ul>
    </div>
  </section>

  <section class="section section-sage">
    <div class="container prose" data-animate="fade-up">
      <h2>Who may benefit</h2>
      <p>People preparing to stop or reduce substance use, and families seeking clarity about safer next steps, may benefit from an informed discussion about detoxification and recovery planning in Shamli.</p>
      <h2>Recovery approach</h2>
      <p>Detoxification is often only the beginning. Emotional support, behavioural therapy, healthy routines and relapse prevention help people continue beyond the early physical stage of change.</p>
      <h2>What families should know</h2>
      <p>Never attempt risky home detox for substances known to cause dangerous withdrawal without medical advice. Ask us how counselling and rehabilitation can support the journey after medically appropriate detox care.</p>
    </div>
  </section>

  <section class="section section-alt">
    <div class="container">
      <h2>Frequently asked questions</h2>
      <div class="faq-list">
        <details class="faq-item"><summary>Is detox the same as full recovery?</summary><div class="faq-body"><p>No. Detox addresses the early physical stage. Counselling, rehabilitation and aftercare support longer-term change.</p></div></details>
        <details class="faq-item"><summary>Can yoga replace medical detox?</summary><div class="faq-body"><p>No. Yoga and meditation may support relaxation later, but they do not replace medical supervision when withdrawal risks are present.</p></div></details>
        <details class="faq-item"><summary>How do I ask about this programme?</summary><div class="faq-body"><p>Call <?= e($phone_display) ?> or WhatsApp <?= e($whatsapp_display) ?> for a responsible discussion about detoxification support.</p></div></details>
      </div>
    </div>
  </section>

  <?php
  $related_slugs = ['alcohol-de-addiction-treatment.php', 'drug-de-addiction-treatment.php', 'rehabilitation-program.php', 'individual-counselling.php'];
  require __DIR__ . '/includes/related-services.php';
  $cta_title = 'Ask about detoxification support';
  $cta_wa_message = $wa_custom_message;
  require __DIR__ . '/includes/cta.php';
  ?>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
