<?php
/**
 * Premium service card — image, number, points, CTA
 */
if (empty($card) || !is_array($card)) {
    return;
}
$img = asset_img($card['image']);
$points = $card['points'] ?? [];
$href = base_url($card['slug']);
?>
<article class="service-card" data-animate="fade-up">
  <a href="<?= e($href) ?>" class="service-card-media">
    <img src="<?= e($img) ?>" alt="Indian people — <?= e($card['title']) ?> at Nasha Mukti Kendra Shamli" loading="lazy" width="600" height="400">
    <span class="service-num"><?= e($card['num']) ?></span>
    <span class="service-media-overlay" aria-hidden="true"><span>View details</span></span>
  </a>
  <div class="service-card-body">
    <h3 class="service-card-title"><a href="<?= e($href) ?>"><?= e($card['title']) ?></a></h3>
    <p><?= e($card['short']) ?></p>
    <?php if ($points): ?>
    <ul class="service-points">
      <?php foreach ($points as $pt): ?>
        <li><?= e($pt) ?></li>
      <?php endforeach; ?>
    </ul>
    <?php endif; ?>
    <a class="btn btn-primary btn-sm service-card-btn" href="<?= e($href) ?>">Explore Service <span aria-hidden="true">→</span></a>
  </div>
</article>
