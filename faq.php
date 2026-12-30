<?php
/**
 * FAQ PAGE
 */
require_once __DIR__ . '/includes/config.php';

$page_title = 'FAQ | Addiction Recovery, Counselling & Rehabilitation in Shamli';
$meta_description = 'Frequently asked questions about addiction recovery support, de-addiction programmes, detoxification, counselling, family involvement, relapse prevention, yoga and how to contact the Trust in Shamli.';
$canonical_path = 'faq.php';
$og_image = img_src('assets/images/trust-support.jpg');
$breadcrumbs = [
    ['label' => 'Home', 'url' => 'index.php'],
    ['label' => 'FAQ'],
];

$faqs = [
    [
        'q' => 'What is addiction recovery support?',
        'a' => 'Addiction recovery support is structured help for people who want to reduce or stop harmful substance use and rebuild healthier daily life. It may include counselling, rehabilitation routines, family guidance, relapse-prevention planning and supportive wellness practices such as yoga and meditation.',
    ],
    [
        'q' => 'How does counselling help with addiction?',
        'a' => 'Counselling offers a confidential space to understand triggers, emotions, habits and relationships connected to substance use. It can strengthen motivation, improve coping skills and help people plan practical next steps with guidance.',
    ],
    [
        'q' => 'What is a de-addiction programme?',
        'a' => 'A de-addiction programme generally combines assessment, counselling, behavioural support, structured daily routines and family involvement. The exact plan depends on the individual’s needs, readiness and any medical considerations that may require professional supervision.',
    ],
    [
        'q' => 'What is detoxification?',
        'a' => 'Detoxification refers to the process of clearing substances from the body and managing withdrawal. Withdrawal from some substances can be medically serious. Qualified medical supervision may be required. Yoga, counselling or centre-based support do not replace emergency medical care.',
    ],
    [
        'q' => 'Why is family counselling important?',
        'a' => 'Addiction often affects communication, trust and emotional wellbeing across the household. Family counselling helps relatives understand addiction better, reduce unhelpful conflict and learn supportive ways to encourage recovery.',
    ],
    [
        'q' => 'What is relapse prevention?',
        'a' => 'Relapse prevention focuses on recognising triggers, managing cravings and preparing for high-stress situations. It treats recovery as an ongoing process and helps people build personal plans to protect their progress.',
    ],
    [
        'q' => 'What happens after rehabilitation?',
        'a' => 'After a structured programme, aftercare and follow-up can help people stay connected to support. This may include continued counselling, family guidance and practical planning for life at home, work or study.',
    ],
    [
        'q' => 'How can yoga and meditation support recovery?',
        'a' => 'Yoga and meditation can support relaxation, mindfulness, self-awareness and a calmer response to stress. They are helpful wellness practices but are not a cure for addiction on their own.',
    ],
    [
        'q' => 'Can family members participate in counselling?',
        'a' => 'Yes. Family members are encouraged to take part in family counselling sessions when appropriate, so everyone can learn how to communicate and support recovery more effectively.',
    ],
    [
        'q' => 'How can I contact the Trust?',
        'a' => 'You can call or WhatsApp 7078991378. The Trust is located on Kairana–Panipat Road, Opposite Raj Nursery, Beside Hero Agency, Shamli – 247776, Uttar Pradesh. Visit the Contact page for the enquiry form and map.',
    ],
];

$schema_json = json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => array_map(static function ($f) {
        return [
            '@type' => 'Question',
            'name' => $f['q'],
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => $f['a'],
            ],
        ];
    }, $faqs),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

require __DIR__ . '/includes/header.php';
?>

<main id="main-content">
  <section class="page-hero">
    <div class="container">
      <?php require __DIR__ . '/includes/breadcrumb.php'; ?>
      <span class="eyebrow">FAQ</span>
      <h1>Questions families often ask</h1>
      <p class="lead">Clear, responsible answers about recovery support. If your question is medical or urgent, please seek appropriate professional medical care.</p>
    </div>
  </section>

  <section class="section section-alt">
    <div class="container">
      <div class="faq-list">
        <?php foreach ($faqs as $faq): ?>
          <details class="faq-item" data-animate="fade-up">
            <summary><?= e($faq['q']) ?></summary>
            <div class="faq-body"><p><?= e($faq['a']) ?></p></div>
          </details>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <?php
  $cta_title = 'Still have questions?';
  $cta_text = 'Message us on WhatsApp or call for a confidential enquiry about recovery support in Shamli.';
  require __DIR__ . '/includes/cta.php';
  ?>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
