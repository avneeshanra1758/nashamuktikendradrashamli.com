<?php
/**
 * Location page — full homepage-style layout
 * Content changes by $location_slug (from locations/*.php)
 */
declare(strict_types=1);

$base_path = '../';
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/locations-data.php';

$loc = location_by_slug((string) ($location_slug ?? ''));
if (!$loc) {
    http_response_code(404);
    require __DIR__ . '/../404.php';
    exit;
}

$name = $loc['name'];
$is_home_base = ($loc['slug'] === 'shamli');
$near_word = $is_home_base ? 'in' : 'near';
$primary = $loc['primary'];

$page_title = $primary . ' | De Addiction Centre & Rehabilitation Support';
$meta_description = $primary . '. ' . $org_name . ' offers addiction recovery, counselling, rehabilitation, alcohol & drug de-addiction guidance and family support for people from ' . $name . '. Call ' . $phone_display . '.';
$canonical_path = 'locations/' . $loc['slug'] . '.php';
$og_image = img_src('assets/images/hero-home.jpg');
$body_class = 'page-home page-location';
$wa_custom_message = 'Hello, I would like to know about recovery support for someone from ' . $name . '.';

$schema_json = json_encode([
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'WebPage',
            'name' => $page_title,
            'description' => $meta_description,
            'url' => $site_url . '/' . $canonical_path,
        ],
        [
            '@type' => 'LocalBusiness',
            'name' => $org_name,
            'telephone' => $phone_tel,
            'areaServed' => $name . ', ' . $loc['state'],
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $address_line1 . ', ' . $address_line2,
                'addressLocality' => 'Shamli',
                'postalCode' => '247776',
                'addressRegion' => 'Uttar Pradesh',
                'addressCountry' => 'IN',
            ],
        ],
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

require __DIR__ . '/header.php';
?>

<main id="main-content">

  <!-- ========== HERO ========== -->
  <section class="hero hero-has-video" aria-labelledby="hero-heading">
    <div class="hero-media" aria-hidden="true">
      <video
        class="hero-video"
        id="hero-video"
        autoplay muted loop playsinline preload="metadata"
        poster="<?= e(asset_img('assets/images/hero-home.jpg')) ?>"
      >
        <source src="<?= e(base_url('assets/videos/hero.mp4')) ?>" type="video/mp4">
      </video>
      <div class="hero-video-overlay"></div>
    </div>
    <div class="container hero-grid">
      <div class="hero-content">
        <span class="hero-badge">नशा मुक्त समाज · <?= e($name) ?> · Recovery</span>
        <h1 id="hero-heading"><?= e($primary) ?></h1>
        <p class="hero-lead">
          Looking for a Nasha Mukti Kendra <?= e($near_word) ?> <?= e($name) ?>?
          <?= e($org_name) ?> provides structured support for individuals and families from <?= e($name) ?>
          seeking recovery, rehabilitation, counselling, emotional wellbeing and a healthier lifestyle.
        </p>
        <div class="btn-group">
          <a class="btn btn-primary btn-lg" href="<?= e(base_url('contact.php')) ?>">Get Recovery Support</a>
          <a class="btn btn-whatsapp btn-lg" href="<?= e(wa_url($wa_custom_message)) ?>" target="_blank" rel="noopener noreferrer">Talk on WhatsApp</a>
          <a class="btn btn-light btn-lg" href="tel:<?= e($phone_tel) ?>">Call Now</a>
        </div>
        <p class="hero-location">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 21s7-5.2 7-11a7 7 0 10-14 0c0 5.8 7 11 7 11z" stroke="currentColor" stroke-width="1.8"/><circle cx="12" cy="10" r="2.5" stroke="currentColor" stroke-width="1.8"/></svg>
          Serving families from <?= e($name) ?> · Centre in Shamli, Uttar Pradesh
        </p>
      </div>
    </div>
  </section>

  <!-- breadcrumb strip -->
  <div class="loc-breadcrumb-bar">
    <?php
    $breadcrumbs = [
        ['label' => 'Home', 'url' => base_url('index.php')],
        ['label' => 'Locations', 'url' => base_url('locations.php')],
        ['label' => $name],
    ];
    require __DIR__ . '/breadcrumb.php';
    ?>
  </div>

  <!-- ========== TRUST ========== -->
  <section class="section section-alt" aria-labelledby="trust-heading">
    <div class="container split">
      <div class="split-copy" data-animate="fade-up">
        <span class="eyebrow">Recovery Support for <?= e($name) ?></span>
        <h2 id="trust-heading">Addiction recovery begins with the right guidance</h2>
        <p>
          <?= e($loc['near_note']) ?>
          When substance use begins to affect health, relationships or peace of mind for someone in <?= e($name) ?>,
          families often need a clear, compassionate next step.
        </p>
        <p>
          <?= e($loc['distance_note']) ?>
          At our Shamli centre we focus on counselling, behavioural support, rehabilitation routines and aftercare —
          without unrealistic medical guarantees.
        </p>
        <a class="btn btn-primary" href="<?= e(base_url('about.php')) ?>">Learn About the Trust</a>
      </div>
      <div class="split-media media-frame" data-animate="fade-right">
        <img src="<?= e(asset_img('assets/images/trust-support.jpg')) ?>" alt="Counsellor supporting recovery for families from <?= e($name) ?>" loading="lazy" width="800" height="600">
      </div>
    </div>
  </section>

  <!-- ========== ABOUT / LOCAL SEO ========== -->
  <section class="section" aria-labelledby="about-brief-heading">
    <div class="container split split-reverse">
      <div class="split-media media-frame tall" data-animate="fade-left">
        <img src="<?= e(asset_img('assets/images/about-intro.jpg')) ?>" alt="Wellness and meditation support for people from <?= e($name) ?>" loading="lazy" width="800" height="700">
      </div>
      <div class="split-copy" data-animate="fade-up">
        <span class="eyebrow">About Support <?= e(ucfirst($near_word)) ?> <?= e($name) ?></span>
        <h2 id="about-brief-heading">A Shamli-based centre helping families from <?= e($name) ?></h2>
        <p>
          <?= e($org_name) ?> is located on Kairana–Panipat Road in Shamli. We support people searching for
          <strong><?= e($primary) ?></strong>, a de-addiction centre <?= e($near_word) ?> <?= e($name) ?>,
          rehabilitation guidance and addiction counselling connected to <?= e($name) ?>, <?= e($loc['state']) ?>.
        </p>
        <ul class="check-list">
          <li>Alcohol &amp; drug de-addiction support for <?= e($name) ?> families</li>
          <li>Individual and family counselling</li>
          <li>Rehabilitation with healthy daily routines</li>
          <li>Yoga and meditation as supportive wellness practices</li>
          <li>Relapse prevention and aftercare guidance</li>
        </ul>
        <div class="note-box">
          We do not claim a separate branch in <?= e($name) ?>. This page helps local families understand how to access our Shamli centre.
        </div>
      </div>
    </div>
  </section>

  <!-- ========== WHY CHOOSE US ========== -->
  <section class="section section-sage" aria-labelledby="why-heading">
    <div class="container">
      <div class="section-head center" data-animate="fade-up">
        <span class="eyebrow">Why Families from <?= e($name) ?> Reach Out</span>
        <h2 id="why-heading">Support designed around care, structure and dignity</h2>
        <p>We avoid shortcuts and guaranteed outcomes. We offer calm, practical recovery guidance for people connected to <?= e($name) ?>.</p>
      </div>
      <div class="cards-grid">
        <article class="why-card" data-animate="fade-up">
          <div class="why-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M20.8 5.6a5 5 0 00-7.1 0L12 7.3l-1.7-1.7a5 5 0 00-7.1 7.1L12 21.3l8.8-8.6a5 5 0 000-7.1z" stroke="currentColor" stroke-width="1.6"/></svg></div>
          <h3>Compassionate environment</h3>
          <p>A respectful space for individuals and families from <?= e($name) ?> to talk openly without judgment.</p>
        </article>
        <article class="why-card" data-animate="fade-up">
          <div class="why-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M12 3l8 3v6c0 5-3.5 8.5-8 10-4.5-1.5-8-5-8-10V6l8-3z" stroke="currentColor" stroke-width="1.6"/></svg></div>
          <h3>Recovery-focused support</h3>
          <p>Guidance that looks at habits, emotions, relationships and daily structure together.</p>
        </article>
        <article class="why-card" data-animate="fade-up">
          <div class="why-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="8" r="4" stroke="currentColor" stroke-width="1.6"/><path d="M4 20c1.5-3.5 4-5 8-5s6.5 1.5 8 5" stroke="currentColor" stroke-width="1.6"/></svg></div>
          <h3>Individual attention</h3>
          <p>Each person’s history and motivation are different — support can be planned accordingly.</p>
        </article>
        <article class="why-card" data-animate="fade-up">
          <div class="why-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><circle cx="9" cy="8" r="3" stroke="currentColor" stroke-width="1.6"/><circle cx="17" cy="9" r="2.5" stroke="currentColor" stroke-width="1.6"/><path d="M3 19c1-3 3.5-4.5 6-4.5S14 16 15 19" stroke="currentColor" stroke-width="1.6"/></svg></div>
          <h3>Family involvement</h3>
          <p>Relatives from <?= e($name) ?> can learn clearer ways to support recovery at home.</p>
        </article>
        <article class="why-card" data-animate="fade-up">
          <div class="why-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M4 12h16M12 4v16" stroke="currentColor" stroke-width="1.6"/></svg></div>
          <h3>Structured routines</h3>
          <p>Healthy daily rhythms rebuild discipline, responsibility and purpose.</p>
        </article>
        <article class="why-card" data-animate="fade-up">
          <div class="why-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M12 20c0-4 2-7 6-9-1 4-3 7-6 9zm0 0c0-4-2-7-6-9 1 4 3 7 6 9z" stroke="currentColor" stroke-width="1.4"/></svg></div>
          <h3>Wellness practices</h3>
          <p>Yoga and meditation can support relaxation and emotional balance as part of a wider plan.</p>
        </article>
      </div>
    </div>
  </section>

  <!-- ========== APPROACH ========== -->
  <section class="section section-alt" aria-labelledby="approach-heading">
    <div class="container">
      <div class="section-head" data-animate="fade-up">
        <span class="eyebrow">Our Approach</span>
        <h2 id="approach-heading">A practical path for people from <?= e($name) ?></h2>
        <p>Recovery support works best when it is clear, human and step by step.</p>
      </div>
      <div class="approach-steps">
        <article class="approach-step" data-animate="fade-up"><div class="num">01</div><h3>Listen &amp; understand</h3><p>We begin by understanding the situation and family context from <?= e($name) ?>.</p></article>
        <article class="approach-step" data-animate="fade-up"><div class="num">02</div><h3>Plan support</h3><p>Counselling, rehabilitation and wellness practices are aligned to individual needs.</p></article>
        <article class="approach-step" data-animate="fade-up"><div class="num">03</div><h3>Build routines</h3><p>Healthy habits, emotional skills and responsibility are strengthened over time.</p></article>
        <article class="approach-step" data-animate="fade-up"><div class="num">04</div><h3>Sustain progress</h3><p>Relapse prevention, family support and aftercare help protect long-term wellbeing.</p></article>
      </div>
    </div>
  </section>

  <!-- ========== KEYWORDS ========== -->
  <section class="section">
    <div class="container">
      <div class="section-head" data-animate="fade-up">
        <span class="eyebrow">Local Search Intent</span>
        <h2>De-addiction &amp; rehabilitation keywords for <?= e($name) ?></h2>
        <p>People searching around <?= e($name) ?> often look for these recovery-related services:</p>
      </div>
      <ul class="support-list">
        <?php foreach ($loc['keywords'] as $kw): ?>
          <li><?= e($kw) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </section>

  <!-- ========== SERVICES ========== -->
  <section class="section section-sage" aria-labelledby="services-heading">
    <div class="container">
      <div class="section-head center" data-animate="fade-up">
        <span class="eyebrow">Services</span>
        <h2 id="services-heading">Addiction recovery &amp; wellness support for <?= e($name) ?></h2>
        <p>Explore programmes useful for alcohol and drug-related concerns, counselling, rehabilitation, family support, yoga and aftercare.</p>
      </div>
      <div class="cards-grid">
        <?php foreach ($services_list as $card) {
            require __DIR__ . '/service-card.php';
        } ?>
      </div>
      <p class="text-center" style="margin-top:2rem;" data-animate="fade-up">
        <a class="btn btn-primary" href="<?= e(base_url('services.php')) ?>">Browse Full Services Page</a>
      </p>
    </div>
  </section>

  <!-- ========== ALCOHOL & DRUG ========== -->
  <section class="section section-alt" aria-labelledby="featured-addiction">
    <div class="container">
      <div class="section-head" data-animate="fade-up">
        <span class="eyebrow">De-Addiction Support</span>
        <h2 id="featured-addiction">Alcohol &amp; drug recovery pathways for <?= e($name) ?></h2>
      </div>
      <div class="cards-grid cards-grid-2">
        <article class="feature-card" data-animate="fade-up">
          <h3>Alcohol De-Addiction Treatment <?= e($name) ?></h3>
          <p>Alcohol dependence can affect health, emotions and relationships. Structured counselling and craving awareness can help people from <?= e($name) ?> work toward healthier choices.</p>
          <a class="btn btn-text" href="<?= e(base_url('alcohol-de-addiction-treatment.php')) ?>">Explore alcohol recovery →</a>
        </article>
        <article class="feature-card" data-animate="fade-up">
          <h3>Drug De-Addiction Treatment <?= e($name) ?></h3>
          <p>Substance dependency often needs individual recovery planning, behavioural support and progress reviews with medically responsible care awareness.</p>
          <a class="btn btn-text" href="<?= e(base_url('drug-de-addiction-treatment.php')) ?>">Explore drug recovery →</a>
        </article>
      </div>
    </div>
  </section>

  <!-- ========== COUNSELLING ========== -->
  <section class="section" aria-labelledby="counsel-heading">
    <div class="container split">
      <div data-animate="fade-up">
        <span class="eyebrow">Counselling &amp; Therapy</span>
        <h2 id="counsel-heading">Addiction counselling for families from <?= e($name) ?></h2>
        <p>
          Addiction is rarely only about the substance. Individual counselling, behavioural therapy, family counselling
          and group sessions can help people from <?= e($name) ?> understand triggers and practise healthier responses.
        </p>
        <div class="btn-group">
          <a class="btn btn-primary" href="<?= e(base_url('individual-counselling.php')) ?>">Individual Counselling</a>
          <a class="btn btn-ghost" href="<?= e(base_url('family-counselling.php')) ?>">Family Counselling</a>
        </div>
      </div>
      <div class="media-frame" data-animate="fade-right">
        <img src="<?= e(asset_img('assets/images/counselling.jpg')) ?>" alt="Addiction counselling for people from <?= e($name) ?>" loading="lazy" width="800" height="560">
      </div>
    </div>
  </section>

  <!-- ========== REHAB ========== -->
  <section class="section section-sage" aria-labelledby="rehab-heading">
    <div class="container split split-reverse">
      <div class="media-frame" data-animate="fade-left">
        <img src="<?= e(asset_img('assets/images/rehab-routine.jpg')) ?>" alt="Rehabilitation routine support for <?= e($name) ?> families" loading="lazy" width="800" height="560">
      </div>
      <div data-animate="fade-up">
        <span class="eyebrow">Rehabilitation Centre Support</span>
        <h2 id="rehab-heading">Rehabilitation guidance near <?= e($name) ?></h2>
        <p>
          Rehabilitation rebuilds routine, responsibility, life skills and confidence.
          A recovery-oriented programme can help individuals from <?= e($name) ?> practise healthier days while preparing for life at home.
        </p>
        <a class="btn btn-primary" href="<?= e(base_url('rehabilitation-program.php')) ?>">Explore Rehabilitation Program</a>
      </div>
    </div>
  </section>

  <!-- ========== YOGA ========== -->
  <section class="section section-alt" aria-labelledby="yoga-home-heading">
    <div class="container split">
      <div data-animate="fade-up">
        <span class="eyebrow">Yoga &amp; Meditation</span>
        <h2 id="yoga-home-heading">Wellness practices for emotional balance</h2>
        <p>
          Yoga and meditation do not replace medical care or counselling. They can support relaxation and self-awareness
          for people from <?= e($name) ?> walking a recovery path.
        </p>
        <a class="btn btn-primary" href="<?= e(base_url('yoga-meditation.php')) ?>">Explore Yoga &amp; Meditation</a>
      </div>
      <div class="media-frame" data-animate="fade-right">
        <img src="<?= e(asset_img('assets/images/yoga-section.jpg')) ?>" alt="Yoga and meditation support for recovery near <?= e($name) ?>" loading="lazy" width="800" height="560">
      </div>
    </div>
  </section>

  <!-- ========== RELAPSE + FAMILY ========== -->
  <section class="section" aria-labelledby="sustain-heading">
    <div class="container">
      <div class="section-head center" data-animate="fade-up">
        <span class="eyebrow">Sustaining Recovery</span>
        <h2 id="sustain-heading">Relapse prevention &amp; family support</h2>
      </div>
      <div class="two-col-text">
        <article class="feature-card" data-animate="fade-up">
          <h3>Relapse Prevention</h3>
          <p>Understanding triggers and building coping skills can help people from <?= e($name) ?> protect progress after a structured programme.</p>
          <a class="btn btn-text" href="<?= e(base_url('relapse-prevention.php')) ?>">Learn about relapse prevention →</a>
        </article>
        <article class="feature-card" data-animate="fade-up">
          <h3>Family Support</h3>
          <p>Family counselling helps relatives communicate better and create a supportive home environment for recovery.</p>
          <a class="btn btn-text" href="<?= e(base_url('family-counselling.php')) ?>">Learn about family counselling →</a>
        </article>
      </div>
    </div>
  </section>

  <!-- ========== JOURNEY ========== -->
  <section class="section section-alt" aria-labelledby="journey-heading">
    <div class="container">
      <div class="section-head center" data-animate="fade-up">
        <span class="eyebrow">Recovery Journey</span>
        <h2 id="journey-heading">How support can unfold, step by step</h2>
        <p>A clear process many families from <?= e($name) ?> find helpful when starting recovery support.</p>
      </div>
      <div class="journey">
        <div class="journey-track">
          <?php
          $journey = [
              ['01', 'Initial Conversation', 'A first discussion about concerns from ' . $name . ' and what support may help.'],
              ['02', 'Understanding Individual Needs', 'Listening carefully to personal challenges, motivation and family context.'],
              ['03', 'Recovery Planning', 'Outlining counselling, routine, wellness and family involvement.'],
              ['04', 'Counselling & Support', 'One-to-one and group support to build insight and coping skills.'],
              ['05', 'Rehabilitation & Healthy Routine', 'Daily structure, life skills and recovery-oriented activities.'],
              ['06', 'Family & Social Support', 'Helping families communicate and prepare for healthier relationships at home.'],
              ['07', 'Relapse Prevention', 'Identifying triggers and creating practical plans for difficult moments.'],
              ['08', 'Aftercare & Continued Guidance', 'Follow-up support so progress can continue beyond a structured programme.'],
          ];
          foreach ($journey as $step): ?>
            <article class="journey-item">
              <div class="step-num"><?= e($step[0]) ?></div>
              <div>
                <h3><?= e($step[1]) ?></h3>
                <p><?= e($step[2]) ?></p>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </section>

  <!-- ========== LIFESTYLE ========== -->
  <section class="section section-sage" aria-labelledby="lifestyle-heading">
    <div class="container split">
      <div class="media-frame" data-animate="fade-left">
        <img src="<?= e(asset_img('assets/images/wellness.jpg')) ?>" alt="Healthy lifestyle support for families from <?= e($name) ?>" loading="lazy" width="800" height="560">
      </div>
      <div data-animate="fade-up">
        <span class="eyebrow">Recovery-Focused Lifestyle</span>
        <h2 id="lifestyle-heading">Daily choices that strengthen recovery</h2>
        <p>
          Sleep, nutrition, movement and honest communication matter. Skill development and social reintegration
          can help people from <?= e($name) ?> rebuild confidence as they return to family and community life.
        </p>
        <a class="btn btn-primary" href="<?= e(base_url('skill-development-social-reintegration.php')) ?>">Skill Development &amp; Reintegration</a>
      </div>
    </div>
  </section>

  <!-- ========== LSI ========== -->
  <section class="section section-alt">
    <div class="container prose" data-animate="fade-up">
      <span class="eyebrow">Related Searches</span>
      <h2>LSI topics linked to <?= e($name) ?></h2>
      <p>
        Alongside <?= e($primary) ?>, families also search for alcohol de-addiction treatment, drug addiction recovery,
        rehabilitation programmes, family counselling and relapse prevention near <?= e($name) ?>.
      </p>
      <ul class="check-list">
        <?php foreach ($loc['lsi'] as $lsi): ?>
          <li><?= e($lsi) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </section>

  <!-- ========== FAQ ========== -->
  <section class="section" aria-labelledby="faq-preview-heading">
    <div class="container">
      <div class="section-head" data-animate="fade-up">
        <span class="eyebrow">Common Questions</span>
        <h2 id="faq-preview-heading">FAQs for families from <?= e($name) ?></h2>
      </div>
      <div class="faq-list" data-animate="fade-up">
        <details class="faq-item">
          <summary>Is there a Nasha Mukti Kendra <?= e($near_word) ?> <?= e($name) ?>?</summary>
          <div class="faq-body"><p>Families from <?= e($name) ?> can access recovery support through our Shamli centre. Contact us to discuss counselling and rehabilitation options.</p></div>
        </details>
        <details class="faq-item">
          <summary>Do you offer a de-addiction centre for alcohol and drugs?</summary>
          <div class="faq-body"><p>We provide structured alcohol and drug recovery support including counselling, behavioural guidance, rehabilitation routines and aftercare orientation — without guaranteed-cure claims.</p></div>
        </details>
        <details class="faq-item">
          <summary>Can family members from <?= e($name) ?> join counselling?</summary>
          <div class="faq-body"><p>Yes. Family counselling can improve communication and create a more supportive home environment for recovery.</p></div>
        </details>
      </div>
      <p data-animate="fade-up"><a class="btn btn-text" href="<?= e(base_url('faq.php')) ?>">View all FAQs →</a></p>
    </div>
  </section>

  <!-- ========== CTA ========== -->
  <?php
  $cta_title = 'Looking for Addiction Recovery Support ' . ucfirst($near_word) . ' ' . $name . '?';
  $cta_text = 'Speak with us on WhatsApp or call to learn about counselling, rehabilitation and wellness services for families from ' . $name . '.';
  $cta_wa_message = $wa_custom_message;
  require __DIR__ . '/cta.php';
  ?>

  <!-- ========== CONTACT / MAP ========== -->
  <section class="section section-map" aria-labelledby="location-heading">
    <div class="container">
      <div class="section-head" data-animate="fade-up">
        <span class="eyebrow">Visit from <?= e($name) ?></span>
        <h2 id="location-heading">Find our Shamli centre on the map</h2>
        <p><?= e($address_full) ?></p>
      </div>
      <div class="contact-grid contact-grid-map">
        <div class="contact-card" data-animate="fade-up">
          <h3 class="mt-0"><?= e($org_name) ?></h3>
          <div class="contact-detail">
            <span class="contact-label">Address</span>
            <p>
              <?= e($address_line1) ?><br>
              <?= e($address_line2) ?><br>
              <?= e($address_city) ?>
            </p>
          </div>
          <div class="contact-detail">
            <span class="contact-label">Call</span>
            <p><a href="tel:<?= e($phone_tel) ?>"><?= e($phone_display) ?></a></p>
          </div>
          <div class="contact-detail">
            <span class="contact-label">WhatsApp</span>
            <p><a href="<?= e(wa_url($wa_custom_message)) ?>" target="_blank" rel="noopener noreferrer"><?= e($whatsapp_display) ?></a></p>
          </div>
          <div class="btn-group">
            <a class="btn btn-whatsapp" href="<?= e(wa_url($wa_custom_message)) ?>" target="_blank" rel="noopener noreferrer">WhatsApp Now</a>
            <a class="btn btn-primary" href="tel:<?= e($phone_tel) ?>">Call Now</a>
            <a class="btn btn-ghost" href="<?= e(base_url('locations.php')) ?>">All Locations</a>
          </div>
        </div>
        <?php require __DIR__ . '/map.php'; ?>
      </div>
    </div>
  </section>

  <!-- nearby locations -->
  <section class="section section-alt">
    <div class="container">
      <div class="section-head" data-animate="fade-up">
        <span class="eyebrow">Nearby Areas</span>
        <h2>Other locations we support</h2>
      </div>
      <div class="related-grid">
        <?php
        $others = array_slice(array_filter($locations_list, static fn($l) => $l['slug'] !== $loc['slug']), 0, 8);
        foreach ($others as $o):
        ?>
          <a class="related-link" href="<?= e(base_url('locations/' . $o['slug'] . '.php')) ?>">
            <?= e($o['name']) ?>
            <span><?= e($o['primary']) ?></span>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

</main>

<?php require __DIR__ . '/footer.php'; ?>
