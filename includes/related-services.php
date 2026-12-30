<?php
/**
 * Related services links
 * Set $related_slugs = ['individual-counselling.php', ...] before including
 */
if (empty($related_slugs) || !is_array($related_slugs)) {
    return;
}
$related_items = [];
foreach ($services_list as $s) {
    if (in_array($s['slug'], $related_slugs, true)) {
        $related_items[] = $s;
    }
}
if (!$related_items) {
    return;
}
?>
<section class="section section-sage" aria-labelledby="related-heading">
  <div class="container">
    <div class="section-head" data-animate="fade-up">
      <span class="eyebrow">Related Support</span>
      <h2 id="related-heading">You may also want to explore</h2>
    </div>
    <div class="related-grid">
      <?php foreach ($related_items as $rel): ?>
        <a class="related-link" href="<?= e(base_url($rel['slug'])) ?>" data-animate="fade-up">
          <?= e($rel['title']) ?>
          <span><?= e($rel['short']) ?></span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
