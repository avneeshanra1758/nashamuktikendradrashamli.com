<?php
/**
 * Homepage — Rana Ji Nasha Mukti Yog Evam Meditation Trust
 * Edit section content below each HTML comment.
 */
require_once __DIR__ . '/includes/config.php';

$page_title = 'Nasha Mukti Kendra in Shamli | Rana Ji Nasha Mukti Yog Evam Meditation Trust';
$meta_description = 'Compassionate addiction recovery, counselling, rehabilitation, yoga and meditation support at Rana Ji Nasha Mukti Yog Evam Meditation Trust, Shamli, Uttar Pradesh. Call / WhatsApp 7078991378.';
$canonical_path = 'index.php';
$og_image = img_src('assets/images/hero-home.jpg');
$body_class = 'page-home';

$schema_json = json_encode([
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'Organization',
            '@id' => $site_url . '/#organization',
            'name' => $org_name,
            'url' => $site_url . '/',
            'telephone' => $phone_tel,
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $address_line1 . ', ' . $address_line2,
                'addressLocality' => 'Shamli',
                'postalCode' => '247776',
                'addressRegion' => 'Uttar Pradesh',
                'addressCountry' => 'IN',
            ],
        ],
        [
            '@type' => 'LocalBusiness',
            '@id' => $site_url . '/#localbusiness',
            'name' => $org_name,
            'description' => $meta_description,
            'url' => $site_url . '/',
            'telephone' => $phone_tel,
            'image' => str_starts_with($og_image, 'http') ? $og_image : ($site_url . '/' . ltrim($og_image, '/')),
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $address_line1 . ', Opposite Raj Nursery, Beside Hero Agency',
                'addressLocality' => 'Shamli',
                'postalCode' => '247776',
                'addressRegion' => 'Uttar Pradesh',
                'addressCountry' => 'IN',
            ],
            'areaServed' => ['Shamli', 'Kairana', 'Panipat', 'Muzaffarnagar', 'Western Uttar Pradesh'],
        ],
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

require __DIR__ . '/includes/header.php';
?>

<main id="main-content">

  <!-- ========== HERO ========== -->
  <section class="hero hero-has-video" aria-labelledby="hero-heading">
    <div class="hero-media" aria-hidden="true">
      <video
        class="hero-video"
        id="hero-video"
        autoplay
        muted
        loop
        playsinline
        preload="metadata"
        poster="<?= e(img_src('assets/images/hero-home.jpg')) ?>"
      >
        <source src="assets/videos/hero.mp4" type="video/mp4">
      </video>
      <div class="hero-video-overlay"></div>
    </div>
    <div class="container hero-grid">
      <div class="hero-content">
        <span class="hero-badge">नशा मुक्त समाज · Recovery · Yoga · Meditation</span>
        <h1 id="hero-heading">Compassionate Support for a Healthier, Addiction-Free Life</h1>
        <p class="hero-lead">
          Rana Ji Nasha Mukti Yog Evam Meditation Trust provides structured support for individuals and families
          seeking a path toward recovery, rehabilitation, emotional wellbeing and a healthier lifestyle.
        </p>
        <div class="btn-group">
          <a class="btn btn-primary btn-lg" href="contact.php">Get Recovery Support</a>
          <a class="btn btn-whatsapp btn-lg" href="<?= e(wa_url()) ?>" target="_blank" rel="noopener noreferrer">Talk on WhatsApp</a>
          <a class="btn btn-light btn-lg" href="tel:<?= e($phone_tel) ?>">Call Now</a>
        </div>
        <p class="hero-location">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 21s7-5.2 7-11a7 7 0 10-14 0c0 5.8 7 11 7 11z" stroke="currentColor" stroke-width="1.8"/><circle cx="12" cy="10" r="2.5" stroke="currentColor" stroke-width="1.8"/></svg>
          Shamli, Uttar Pradesh · Kairana–Panipat Road
        </p>
      </div>
    </div>
  </section>

  <!-- ========== DIRECTOR ========== -->
  <section class="section section-alt director-section" aria-labelledby="director-heading">
    <div class="container director-grid">
      <div class="director-media" data-animate="fade-up">
        <figure class="director-frame">
          <img
            src="<?= e(asset_img('assets/images/director-anjeev-choudhary.jpg')) ?>?v=2"
            alt="Anjeev Choudhary Ji, Director of Rana Ji Nasha Mukti Yog Evam Meditation Trust"
            width="900"
            height="1125"
            loading="eager"
            decoding="async"
          >
        </figure>
      </div>
      <div class="director-copy" data-animate="fade-up">
        <span class="eyebrow">Message from the Director</span>
        <h2 id="director-heading">Guided with care, discipline and hope</h2>
        <p class="director-name">Anjeev Choudhary Ji</p>
        <p class="director-role">Director, Rana Ji Nasha Mukti Yog Evam Meditation Trust</p>
        <p>
          Addiction does not only affect one person — it touches the whole family. As Director of the Trust,
          my focus is to create a respectful and structured environment where individuals can begin recovery
          with counselling, rehabilitation support, yoga and meditation — and where families feel heard and guided.
        </p>
        <p>
          We believe recovery is possible with the right support. There are no shortcuts and no guaranteed claims —
          only sincere effort, daily discipline, emotional care and a path toward a healthier, addiction-free life.
        </p>
        <ul class="director-focus">
          <li>Addiction recovery with dignity</li>
          <li>Counselling &amp; therapy support</li>
          <li>Yoga &amp; meditation for balance</li>
          <li>Mental wellness &amp; family guidance</li>
        </ul>
        <blockquote class="director-quote">
          “नशा मुक्त समाज | स्वस्थ जीवन | उज्ज्वल कल”
        </blockquote>
        <div class="btn-group director-actions">
          <a class="btn btn-whatsapp" href="<?= e(wa_url('Hello, I would like to speak regarding recovery support at Rana Ji Nasha Mukti Trust.')) ?>" target="_blank" rel="noopener noreferrer">Talk on WhatsApp</a>
          <a class="btn btn-primary" href="tel:<?= e($phone_tel) ?>">Call <?= e($phone_display) ?></a>
        </div>
      </div>
    </div>
  </section>

  <!-- ========== TRUST / INTRODUCTION ========== -->
  <section class="section" aria-labelledby="trust-heading">
    <div class="container split">
      <div class="split-copy" data-animate="fade-up">
        <span class="eyebrow">Recovery Begins With the Right Support</span>
        <h2 id="trust-heading">Addiction touches more than one part of life — recovery can too</h2>
        <p>
          When substance use begins to affect health, relationships, work or peace of mind, families often feel unsure where to turn.
          At Rana Ji Nasha Mukti Yog Evam Meditation Trust, we focus on compassionate, structured support that respects each person’s pace.
        </p>
        <p>
          Recovery may take patience. Counselling can help identify patterns and triggers. Healthy routines can support rehabilitation.
          Family involvement and continued aftercare can help people protect the progress they make. Our role is to walk alongside individuals and families with clarity, dignity and care.
        </p>
        <a class="btn btn-primary" href="about.php">Learn About the Trust</a>
      </div>
      <div class="split-media media-frame" data-animate="fade-right">
        <img src="<?= e(img_src('assets/images/trust-support.jpg')) ?>" alt="Indian counsellor supporting a young Indian man during addiction recovery conversation" loading="lazy" width="800" height="600">
      </div>
    </div>
  </section>

  <!-- ========== ABOUT THE TRUST ========== -->
  <section class="section section-alt" aria-labelledby="about-brief-heading">
    <div class="container split split-reverse">
      <div class="split-media media-frame tall" data-animate="fade-left">
        <img src="<?= e(img_src('assets/images/about-intro.jpg')) ?>" alt="Indian man meditating peacefully outdoors as part of wellness and recovery support" loading="lazy" width="800" height="700">
      </div>
      <div class="split-copy" data-animate="fade-up">
        <span class="eyebrow">About the Trust</span>
        <h2 id="about-brief-heading">A recovery-focused organisation rooted in Shamli</h2>
        <p>
          Located on Kairana–Panipat Road in Shamli, Uttar Pradesh, the Trust brings together de-addiction support,
          counselling, rehabilitation guidance, family involvement, yoga and meditation. We serve people from Shamli
          and nearby areas who are looking for a respectful place to begin or continue their recovery journey.
        </p>
        <ul class="check-list">
          <li>Structured counselling and behavioural support</li>
          <li>Rehabilitation with healthy daily routines</li>
          <li>Family education and communication guidance</li>
          <li>Yoga and meditation as supportive wellness practices</li>
          <li>Relapse prevention and aftercare orientation</li>
        </ul>
        <a class="btn btn-text" href="about.php">Read our full story →</a>
      </div>
    </div>
  </section>

  <!-- ========== WHY CHOOSE US ========== -->
  <section class="section section-sage" aria-labelledby="why-heading">
    <div class="container">
      <div class="section-head center" data-animate="fade-up">
        <span class="eyebrow">Why Families Reach Out to Us</span>
        <h2 id="why-heading">Support designed around care, structure and dignity</h2>
        <p>We do not claim shortcuts or guaranteed outcomes. We offer a calm environment where people can work on recovery with guidance and practical routines.</p>
      </div>
      <div class="cards-grid">
        <article class="why-card" data-animate="fade-up">
          <div class="why-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M20.8 5.6a5 5 0 00-7.1 0L12 7.3l-1.7-1.7a5 5 0 00-7.1 7.1L12 21.3l8.8-8.6a5 5 0 000-7.1z" stroke="currentColor" stroke-width="1.6"/></svg></div>
          <h3>Compassionate environment</h3>
          <p>A respectful space where individuals and families can talk openly without judgment.</p>
        </article>
        <article class="why-card" data-animate="fade-up">
          <div class="why-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M12 3l8 3v6c0 5-3.5 8.5-8 10-4.5-1.5-8-5-8-10V6l8-3z" stroke="currentColor" stroke-width="1.6"/></svg></div>
          <h3>Recovery-focused support</h3>
          <p>Guidance that looks at habits, emotions, relationships and daily structure together.</p>
        </article>
        <article class="why-card" data-animate="fade-up">
          <div class="why-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="8" r="4" stroke="currentColor" stroke-width="1.6"/><path d="M4 20c1.5-3.5 4-5 8-5s6.5 1.5 8 5" stroke="currentColor" stroke-width="1.6"/></svg></div>
          <h3>Individual attention</h3>
          <p>Each person’s history, motivation and challenges are different — support can be planned accordingly.</p>
        </article>
        <article class="why-card" data-animate="fade-up">
          <div class="why-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><circle cx="9" cy="8" r="3" stroke="currentColor" stroke-width="1.6"/><circle cx="17" cy="9" r="2.5" stroke="currentColor" stroke-width="1.6"/><path d="M3 19c1-3 3.5-4.5 6-4.5S14 16 15 19" stroke="currentColor" stroke-width="1.6"/></svg></div>
          <h3>Family involvement</h3>
          <p>Families often need clarity, communication tools and realistic ways to support recovery.</p>
        </article>
        <article class="why-card" data-animate="fade-up">
          <div class="why-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M4 12h16M12 4v16" stroke="currentColor" stroke-width="1.6"/></svg></div>
          <h3>Structured routines</h3>
          <p>Healthy daily rhythms can rebuild discipline, responsibility and a sense of purpose.</p>
        </article>
        <article class="why-card" data-animate="fade-up">
          <div class="why-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M12 20c0-4 2-7 6-9-1 4-3 7-6 9zm0 0c0-4-2-7-6-9 1 4 3 7 6 9z" stroke="currentColor" stroke-width="1.4"/></svg></div>
          <h3>Wellness practices</h3>
          <p>Yoga and meditation can support relaxation, self-awareness and emotional balance as part of a broader plan.</p>
        </article>
      </div>
    </div>
  </section>

  <!-- ========== ADDICTION RECOVERY APPROACH ========== -->
  <section class="section section-alt" aria-labelledby="approach-heading">
    <div class="container">
      <div class="section-head" data-animate="fade-up">
        <span class="eyebrow">Our Approach</span>
        <h2 id="approach-heading">A practical path from first conversation to continued guidance</h2>
        <p>Recovery support works best when it is clear, human and step by step — not rushed or one-size-fits-all.</p>
      </div>
      <div class="approach-steps">
        <article class="approach-step" data-animate="fade-up"><div class="num">01</div><h3>Listen &amp; understand</h3><p>We begin by understanding the person’s situation, concerns and family context.</p></article>
        <article class="approach-step" data-animate="fade-up"><div class="num">02</div><h3>Plan support</h3><p>Counselling, rehabilitation activities and wellness practices are aligned to individual needs.</p></article>
        <article class="approach-step" data-animate="fade-up"><div class="num">03</div><h3>Build routines</h3><p>Healthy habits, emotional skills and responsibility are strengthened over time.</p></article>
        <article class="approach-step" data-animate="fade-up"><div class="num">04</div><h3>Sustain progress</h3><p>Relapse prevention, family support and aftercare help protect long-term wellbeing.</p></article>
      </div>
    </div>
  </section>

  <!-- ========== SERVICES OVERVIEW ========== -->
  <section class="section" aria-labelledby="services-heading">
    <div class="container">
      <div class="section-head center" data-animate="fade-up">
        <span class="eyebrow">Services</span>
        <h2 id="services-heading">Addiction recovery &amp; wellness support in Shamli</h2>
        <p>Explore structured programmes for alcohol and drug-related concerns, counselling, rehabilitation, family support, yoga and aftercare.</p>
      </div>
      <div class="cards-grid">
        <?php foreach ($services_list as $card) {
            require __DIR__ . '/includes/service-card.php';
        } ?>
      </div>
      <p class="text-center" style="margin-top:2rem;" data-animate="fade-up">
        <a class="btn btn-primary" href="services.php">Browse Full Services Page</a>
      </p>
    </div>
  </section>

  <!-- ========== FEATURED: ALCOHOL & DRUG ========== -->
  <section class="section section-alt" aria-labelledby="featured-addiction">
    <div class="container">
      <div class="section-head" data-animate="fade-up">
        <span class="eyebrow">De-Addiction Support</span>
        <h2 id="featured-addiction">Alcohol &amp; drug recovery pathways</h2>
      </div>
      <div class="cards-grid cards-grid-2">
        <article class="feature-card" data-animate="fade-up">
          <h3>Alcohol De-Addiction Treatment</h3>
          <p>Alcohol dependence can affect physical health, emotions, relationships and daily responsibilities. Structured counselling, craving awareness and long-term recovery support can help people work toward healthier choices.</p>
          <a class="btn btn-text" href="alcohol-de-addiction-treatment.php">Explore alcohol recovery support →</a>
        </article>
        <article class="feature-card" data-animate="fade-up">
          <h3>Drug De-Addiction Treatment</h3>
          <p>Substance dependency often needs individual recovery planning, behavioural support and regular progress reviews. We focus on practical steps that respect medical safety and emotional readiness.</p>
          <a class="btn btn-text" href="drug-de-addiction-treatment.php">Explore drug recovery support →</a>
        </article>
      </div>
    </div>
  </section>

  <!-- ========== COUNSELLING & THERAPY ========== -->
  <section class="section" aria-labelledby="counsel-heading">
    <div class="container split">
      <div data-animate="fade-up">
        <span class="eyebrow">Counselling &amp; Therapy</span>
        <h2 id="counsel-heading">Why counselling matters in recovery</h2>
        <p>
          Addiction is rarely only about the substance. It often involves stress, habits, emotions, relationships and the ways people cope with difficult moments.
          Individual counselling, psychological and behavioural therapy, family counselling and group sessions can help people understand triggers and practise healthier responses.
        </p>
        <div class="btn-group">
          <a class="btn btn-primary" href="individual-counselling.php">Individual Counselling</a>
          <a class="btn btn-ghost" href="family-counselling.php">Family Counselling</a>
        </div>
      </div>
      <div class="media-frame" data-animate="fade-right">
        <img src="<?= e(img_src('assets/images/counselling.jpg')) ?>" alt="Indian therapist counselling an Indian client in a calm one-to-one session" loading="lazy" width="800" height="560">
      </div>
    </div>
  </section>

  <!-- ========== REHABILITATION ========== -->
  <section class="section section-sage" aria-labelledby="rehab-heading">
    <div class="container split split-reverse">
      <div class="media-frame" data-animate="fade-left">
        <img src="<?= e(img_src('assets/images/rehab-routine.jpg')) ?>" alt="Indian adults doing healthy outdoor exercise during rehabilitation routine" loading="lazy" width="800" height="560">
      </div>
      <div data-animate="fade-up">
        <span class="eyebrow">Rehabilitation</span>
        <h2 id="rehab-heading">Rebuilding daily life with structure and purpose</h2>
        <p>
          Rehabilitation is about more than stopping a habit. It is about rebuilding routine, responsibility, life skills and confidence.
          A recovery-oriented programme can help individuals practise healthier days — one step at a time — while preparing for life at home and in the community.
        </p>
        <a class="btn btn-primary" href="rehabilitation-program.php">Explore Rehabilitation Program</a>
      </div>
    </div>
  </section>

  <!-- ========== YOGA & MEDITATION ========== -->
  <section class="section section-alt" aria-labelledby="yoga-home-heading">
    <div class="container split">
      <div data-animate="fade-up">
        <span class="eyebrow">Yoga &amp; Meditation</span>
        <h2 id="yoga-home-heading">Mindfulness that supports emotional balance</h2>
        <p>
          Yoga and meditation do not replace medical care or counselling. They can, however, support relaxation, self-awareness,
          healthier routines and a calmer relationship with stress — valuable companions on a recovery journey.
        </p>
        <a class="btn btn-primary" href="yoga-meditation.php">Explore Yoga &amp; Meditation</a>
      </div>
      <div class="media-frame" data-animate="fade-right">
        <img src="<?= e(img_src('assets/images/yoga-section.jpg')) ?>" alt="Indian man and woman practising yoga together outdoors at sunrise" loading="lazy" width="800" height="560">
      </div>
    </div>
  </section>

  <!-- ========== RELAPSE PREVENTION & FAMILY ========== -->
  <section class="section" aria-labelledby="sustain-heading">
    <div class="container">
      <div class="section-head center" data-animate="fade-up">
        <span class="eyebrow">Sustaining Recovery</span>
        <h2 id="sustain-heading">Relapse prevention &amp; family support</h2>
      </div>
      <div class="two-col-text">
        <article class="feature-card" data-animate="fade-up">
          <h3>Relapse Prevention</h3>
          <p>Recovery is an ongoing process. Understanding triggers, planning for high-risk moments and building coping skills can help people protect their progress after a structured programme.</p>
          <a class="btn btn-text" href="relapse-prevention.php">Learn about relapse prevention →</a>
        </article>
        <article class="feature-card" data-animate="fade-up">
          <h3>Family Support</h3>
          <p>Addiction often affects the whole family. Education, healthier communication and shared planning can reduce conflict and create a more supportive home environment for recovery.</p>
          <a class="btn btn-text" href="family-counselling.php">Learn about family counselling →</a>
        </article>
      </div>
    </div>
  </section>

  <!-- ========== RECOVERY JOURNEY TIMELINE ========== -->
  <section class="section section-alt" aria-labelledby="journey-heading">
    <div class="container">
      <div class="section-head center" data-animate="fade-up">
        <span class="eyebrow">Recovery Journey</span>
        <h2 id="journey-heading">How support can unfold, step by step</h2>
        <p>Every journey is unique. This outline shows the kind of supportive process many individuals and families find helpful.</p>
      </div>
      <div class="journey">
        <div class="journey-track">
          <?php
          $journey = [
              ['01', 'Initial Conversation', 'A first discussion to understand concerns, history and what support may be needed.'],
              ['02', 'Understanding Individual Needs', 'Listening carefully to personal challenges, motivation and family context.'],
              ['03', 'Recovery Planning', 'Outlining counselling, routine, wellness and family involvement in a clear plan.'],
              ['04', 'Counselling & Support', 'One-to-one and group support to build insight, motivation and coping skills.'],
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
        <img src="<?= e(img_src('assets/images/wellness.jpg')) ?>" alt="Happy Indian family walking together outdoors supporting a healthy recovery lifestyle" loading="lazy" width="800" height="560">
      </div>
      <div data-animate="fade-up">
        <span class="eyebrow">Recovery-Focused Lifestyle</span>
        <h2 id="lifestyle-heading">Small daily choices that strengthen recovery</h2>
        <p>
          Sleep, nutrition, movement, meaningful activity and honest communication all play a part in feeling steadier.
          Skill development and social reintegration can help people rebuild confidence as they return to family and community life.
        </p>
        <a class="btn btn-primary" href="skill-development-social-reintegration.php">Skill Development &amp; Reintegration</a>
      </div>
    </div>
  </section>

  <!-- ========== FAQ PREVIEW ========== -->
  <section class="section section-alt" aria-labelledby="faq-preview-heading">
    <div class="container">
      <div class="section-head" data-animate="fade-up">
        <span class="eyebrow">Common Questions</span>
        <h2 id="faq-preview-heading">Answers families often ask</h2>
      </div>
      <div class="faq-list" data-animate="fade-up">
        <details class="faq-item">
          <summary>What is addiction recovery support?</summary>
          <div class="faq-body"><p>It is structured help — through counselling, rehabilitation routines, family guidance and wellness practices — that supports a person working toward healthier habits and a more stable life.</p></div>
        </details>
        <details class="faq-item">
          <summary>How does counselling help with addiction?</summary>
          <div class="faq-body"><p>Counselling can help people understand triggers, strengthen motivation, manage emotions and practise healthier coping strategies in a confidential setting.</p></div>
        </details>
        <details class="faq-item">
          <summary>Why is family counselling important?</summary>
          <div class="faq-body"><p>Addiction often affects communication and trust at home. Family counselling offers education and tools so relatives can support recovery more effectively.</p></div>
        </details>
      </div>
      <p data-animate="fade-up"><a class="btn btn-text" href="faq.php">View all FAQs →</a></p>
    </div>
  </section>

  <!-- ========== WHATSAPP CTA ========== -->
  <?php
  $cta_title = 'Looking for Addiction Recovery Support in Shamli?';
  $cta_text = 'Speak with us on WhatsApp or call to learn more about counselling, rehabilitation and wellness services near Kairana–Panipat Road.';
  require __DIR__ . '/includes/cta.php';
  ?>

  <!-- ========== CONTACT / LOCATION ========== -->
  <section class="section section-map" aria-labelledby="location-heading">
    <div class="container">
      <div class="section-head" data-animate="fade-up">
        <span class="eyebrow">Visit Us</span>
        <h2 id="location-heading">Find us on the map</h2>
        <p>Kairana–Panipat Road, Opposite Raj Nursery, Beside Hero Agency, Shamli – 247776, Uttar Pradesh.</p>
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
            <p><a href="<?= e(wa_url()) ?>" target="_blank" rel="noopener noreferrer"><?= e($whatsapp_display) ?></a></p>
          </div>
          <div class="btn-group">
            <a class="btn btn-whatsapp" href="<?= e(wa_url()) ?>" target="_blank" rel="noopener noreferrer">WhatsApp Now</a>
            <a class="btn btn-primary" href="tel:<?= e($phone_tel) ?>">Call Now</a>
            <a class="btn btn-ghost" href="contact.php">Contact Page</a>
          </div>
        </div>
        <?php require __DIR__ . '/includes/map.php'; ?>
      </div>
    </div>
  </section>

</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
