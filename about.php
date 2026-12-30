<?php
/**
 * ABOUT PAGE — edit content in the sections below
 */
require_once __DIR__ . '/includes/config.php';

$page_title = 'About Us | Rana Ji Nasha Mukti Yog Evam Meditation Trust, Shamli';
$meta_description = 'Learn about Rana Ji Nasha Mukti Yog Evam Meditation Trust in Shamli — our approach to addiction recovery support, counselling, family involvement, rehabilitation, yoga and meditation.';
$canonical_path = 'about.php';
$og_image = img_src('assets/images/about-intro.jpg');
$breadcrumbs = [
    ['label' => 'Home', 'url' => 'index.php'],
    ['label' => 'About'],
];

require __DIR__ . '/includes/header.php';
?>

<main id="main-content">
  <!-- HERO -->
  <section class="page-hero">
    <div class="container">
      <?php require __DIR__ . '/includes/breadcrumb.php'; ?>
      <span class="eyebrow">About the Trust</span>
      <h1>Rana Ji Nasha Mukti Yog Evam Meditation Trust</h1>
      <p class="lead">
        A compassionate organisation in Shamli dedicated to addiction recovery support, rehabilitation guidance,
        counselling, family involvement, yoga and meditation — helping individuals and families work toward healthier lives.
      </p>
    </div>
  </section>

  <!-- WHO WE ARE -->
  <section class="section section-alt" aria-labelledby="who-heading">
    <div class="container split">
      <div data-animate="fade-up">
        <span class="eyebrow">Who We Are</span>
        <h2 id="who-heading">Support rooted in dignity and practical care</h2>
        <p>
          Taking the first step toward recovery can feel difficult, especially when addiction has affected health,
          relationships and everyday life. With the right guidance, counselling and a structured routine, individuals
          can begin working toward healthier habits and a more stable future.
        </p>
        <p>
          Based on Kairana–Panipat Road in Shamli, Uttar Pradesh, we serve people from Shamli and nearby areas who are
          looking for clear information, respectful conversation and recovery-focused support — without stigma or pressure.
        </p>
      </div>
      <div class="media-frame" data-animate="fade-right">
        <img src="<?= e(img_src('assets/images/about-intro.jpg')) ?>" alt="Peaceful Indian wellness setting reflecting the Trust’s calm recovery environment" loading="lazy" width="800" height="600">
      </div>
    </div>
  </section>

  <!-- OUR APPROACH -->
  <section class="section" aria-labelledby="approach-about">
    <div class="container">
      <div class="section-head" data-animate="fade-up">
        <span class="eyebrow">Our Approach</span>
        <h2 id="approach-about">Structured rehabilitation with human understanding</h2>
        <p>
          Addiction recovery support is most helpful when it is organised and personal. We emphasise understanding the
          individual’s needs, involving the family where appropriate, building healthier routines and supporting emotional wellbeing.
        </p>
      </div>
      <div class="cards-grid">
        <article class="value-card" data-animate="fade-up"><h3>Listen first</h3><p>Every story is different. We begin with careful listening before planning support.</p></article>
        <article class="value-card" data-animate="fade-up"><h3>Plan with clarity</h3><p>Counselling, rehabilitation activities and wellness practices are explained in simple terms.</p></article>
        <article class="value-card" data-animate="fade-up"><h3>Support the whole person</h3><p>Habits, emotions, relationships and daily structure are considered together.</p></article>
      </div>
    </div>
  </section>

  <!-- OUR VALUES -->
  <section class="section section-sage" aria-labelledby="values-heading">
    <div class="container">
      <div class="section-head center" data-animate="fade-up">
        <span class="eyebrow">Our Values</span>
        <h2 id="values-heading">What guides our work</h2>
      </div>
      <div class="cards-grid">
        <article class="feature-card" data-animate="fade-up"><h3>Compassion</h3><p>People seeking help deserve respect, patience and a non-judgmental space.</p></article>
        <article class="feature-card" data-animate="fade-up"><h3>Honesty</h3><p>We avoid unrealistic promises. Recovery takes effort, time and continued care.</p></article>
        <article class="feature-card" data-animate="fade-up"><h3>Responsibility</h3><p>Where medical supervision may be needed — especially during withdrawal — we encourage appropriate professional care.</p></article>
        <article class="feature-card" data-animate="fade-up"><h3>Family partnership</h3><p>Families are often central to healing communication and long-term stability.</p></article>
        <article class="feature-card" data-animate="fade-up"><h3>Discipline with kindness</h3><p>Healthy routines matter, and they work best when people feel supported, not shamed.</p></article>
        <article class="feature-card" data-animate="fade-up"><h3>Long-term mindset</h3><p>Aftercare and relapse prevention are part of recovery, not an afterthought.</p></article>
      </div>
    </div>
  </section>

  <!-- RECOVERY-FOCUSED SUPPORT -->
  <section class="section section-alt" aria-labelledby="recovery-focus">
    <div class="container prose" data-animate="fade-up">
      <span class="eyebrow">Recovery-Focused Support</span>
      <h2 id="recovery-focus">Why structured support matters</h2>
      <p>
        Substance use can disrupt sleep, mood, work, trust and family life. Structured support helps create a safer,
        clearer framework for change — through counselling, behavioural awareness, rehabilitation activities and
        wellness practices such as yoga and meditation.
      </p>
      <p>
        Emotional support is equally important. Many people carry guilt, anxiety or low confidence. A calm environment
        and consistent guidance can make it easier to stay engaged with recovery goals.
      </p>
    </div>
  </section>

  <!-- FAMILY INVOLVEMENT -->
  <section class="section" aria-labelledby="family-about">
    <div class="container split">
      <div class="media-frame" data-animate="fade-left">
        <img src="<?= e(img_src('assets/images/family-support.jpg')) ?>" alt="Indian family talking together in a supportive counselling environment" loading="lazy" width="800" height="560">
      </div>
      <div data-animate="fade-up">
        <span class="eyebrow">Family Involvement</span>
        <h2 id="family-about">Recovery is often a shared journey</h2>
        <p>
          Families may feel exhausted, confused or unsure how to help. Education about addiction, better communication
          and involvement in treatment planning can reduce conflict and strengthen support at home.
        </p>
        <a class="btn btn-primary" href="family-counselling.php">Explore Family Counselling</a>
      </div>
    </div>
  </section>

  <!-- YOGA & MEDITATION -->
  <section class="section section-sage" aria-labelledby="wellness-about">
    <div class="container split split-reverse">
      <div class="media-frame" data-animate="fade-right">
        <img src="<?= e(img_src('assets/images/meditation.jpg')) ?>" alt="Person meditating peacefully as part of supportive wellness practice" loading="lazy" width="800" height="560">
      </div>
      <div data-animate="fade-up">
        <span class="eyebrow">Wellness Through Yoga &amp; Meditation</span>
        <h2 id="wellness-about">Calm practices that support a healthier lifestyle</h2>
        <p>
          Yoga and meditation can encourage mindfulness, relaxation and self-awareness. They are supportive wellness
          practices — not a standalone cure for addiction — and work best alongside counselling and structured recovery support.
        </p>
        <a class="btn btn-primary" href="yoga-meditation.php">Explore Yoga &amp; Meditation</a>
      </div>
    </div>
  </section>

  <!-- LONG-TERM RECOVERY -->
  <section class="section section-alt" aria-labelledby="longterm-about">
    <div class="container prose" data-animate="fade-up">
      <span class="eyebrow">Long-Term Recovery &amp; Aftercare</span>
      <h2 id="longterm-about">Progress continues after a programme ends</h2>
      <p>
        Leaving a structured setting can bring new pressures. Aftercare, follow-up conversations and relapse-prevention
        planning help individuals and families stay prepared. Skill development and social reintegration can also rebuild
        confidence for returning to everyday responsibilities.
      </p>
      <div class="btn-group">
        <a class="btn btn-primary" href="aftercare-follow-up.php">Aftercare &amp; Follow-Up</a>
        <a class="btn btn-ghost" href="relapse-prevention.php">Relapse Prevention</a>
      </div>
    </div>
  </section>

  <?php
  $cta_title = 'Want to know more about our approach?';
  $cta_text = 'Reach out on WhatsApp or call us in Shamli to discuss recovery support for yourself or a loved one.';
  require __DIR__ . '/includes/cta.php';
  ?>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
