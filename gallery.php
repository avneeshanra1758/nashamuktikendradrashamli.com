<?php
/**
 * GALLERY PAGE — replace images in /assets/images/ anytime
 */
require_once __DIR__ . '/includes/config.php';

$page_title = 'Gallery | Yoga, Counselling & Rehabilitation Moments';
$meta_description = 'Explore gallery moments from yoga, meditation, counselling, group activities, rehabilitation and wellness environments connected with recovery-focused support.';
$canonical_path = 'gallery.php';
$og_image = img_src('assets/images/gallery-yoga-1.jpg');
$breadcrumbs = [
    ['label' => 'Home', 'url' => 'index.php'],
    ['label' => 'Gallery'],
];

$gallery = [
    ['src' => 'assets/images/gallery-yoga-1.jpg', 'cat' => 'yoga', 'alt' => 'Indian couple practising yoga outdoors at sunrise', 'cap' => 'Yoga & Meditation'],
    ['src' => 'assets/images/gallery-yoga-2.jpg', 'cat' => 'yoga', 'alt' => 'Indian man with grey beard meditating in a green garden', 'cap' => 'Yoga & Meditation'],
    ['src' => 'assets/images/gallery-yoga-3.jpg', 'cat' => 'yoga', 'alt' => 'Indian group practising yoga together in a calm courtyard', 'cap' => 'Yoga & Meditation'],
    ['src' => 'assets/images/gallery-counsel-1.jpg', 'cat' => 'counselling', 'alt' => 'Indian counsellor supporting a mother in a calm therapy room', 'cap' => 'Counselling'],
    ['src' => 'assets/images/gallery-counsel-2.jpg', 'cat' => 'counselling', 'alt' => 'Indian counsellor listening empathetically to a young man', 'cap' => 'Counselling'],
    ['src' => 'assets/images/gallery-group-1.jpg', 'cat' => 'group', 'alt' => 'Indian adults sharing in a supportive group circle', 'cap' => 'Group Activities'],
    ['src' => 'assets/images/gallery-group-2.jpg', 'cat' => 'group', 'alt' => 'Indian men and women connecting through group support', 'cap' => 'Group Activities'],
    ['src' => 'assets/images/gallery-rehab-1.jpg', 'cat' => 'rehab', 'alt' => 'Indian man walking for healthy lifestyle during rehabilitation', 'cap' => 'Rehabilitation'],
    ['src' => 'assets/images/gallery-rehab-2.jpg', 'cat' => 'rehab', 'alt' => 'Indian family together with hope during recovery support', 'cap' => 'Rehabilitation'],
    ['src' => 'assets/images/gallery-wellness-1.jpg', 'cat' => 'wellness', 'alt' => 'Indian woman practising mindful breathing for wellness', 'cap' => 'Wellness'],
    ['src' => 'assets/images/gallery-wellness-2.jpg', 'cat' => 'wellness', 'alt' => 'Indian young man enjoying peaceful self-care moment', 'cap' => 'Wellness'],
    ['src' => 'assets/images/gallery-env-1.jpg', 'cat' => 'environment', 'alt' => 'Indian people walking in a peaceful green wellness garden', 'cap' => 'Environment'],
    ['src' => 'assets/images/gallery-env-2.jpg', 'cat' => 'environment', 'alt' => 'Calm courtyard garden with Indian people under a tree', 'cap' => 'Environment'],
];

require __DIR__ . '/includes/header.php';
?>

<main id="main-content">
  <section class="page-hero">
    <div class="container">
      <?php require __DIR__ . '/includes/breadcrumb.php'; ?>
      <span class="eyebrow">Gallery</span>
      <h1>Moments of calm, connection and care</h1>
      <p class="lead">Real moments of yoga, counselling, group support and wellness — with Indian people at the heart of every frame.</p>
    </div>
  </section>

  <section class="section section-alt">
    <div class="container">
      <div class="gallery-filters" role="toolbar" aria-label="Filter gallery">
        <button type="button" class="filter-btn active" data-filter="all">All</button>
        <button type="button" class="filter-btn" data-filter="yoga">Yoga &amp; Meditation</button>
        <button type="button" class="filter-btn" data-filter="counselling">Counselling</button>
        <button type="button" class="filter-btn" data-filter="group">Group Activities</button>
        <button type="button" class="filter-btn" data-filter="rehab">Rehabilitation</button>
        <button type="button" class="filter-btn" data-filter="wellness">Wellness</button>
        <button type="button" class="filter-btn" data-filter="environment">Environment</button>
      </div>

      <div class="gallery-grid">
        <?php foreach ($gallery as $g):
            $src = asset_img($g['src']);
            ?>
          <button type="button" class="gallery-item" data-category="<?= e($g['cat']) ?>" data-full="<?= e($src) ?>" aria-label="Open image: <?= e($g['cap']) ?>">
            <img src="<?= e($src) ?>" alt="<?= e($g['alt']) ?>" loading="lazy" width="600" height="450">
            <span class="cap"><?= e($g['cap']) ?></span>
          </button>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <div class="lightbox" id="lightbox" role="dialog" aria-modal="true" aria-hidden="true" aria-label="Image viewer">
    <div class="lightbox-inner">
      <button type="button" class="lightbox-close" aria-label="Close">&times;</button>
      <button type="button" class="lightbox-prev" aria-label="Previous image">‹</button>
      <img src="" alt="">
      <button type="button" class="lightbox-next" aria-label="Next image">›</button>
    </div>
  </div>

  <?php require __DIR__ . '/includes/cta.php'; ?>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
