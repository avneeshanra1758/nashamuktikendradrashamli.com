<?php
/**
 * Premium Google Map card
 * Optional: $map_compact = true for smaller height
 */
$map_compact = !empty($map_compact);
?>
<div class="map-card<?= $map_compact ? ' map-card-compact' : '' ?>" data-animate="fade-up">
  <div class="map-card-top">
    <div class="map-card-info">
      <span class="map-pin" aria-hidden="true">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M12 21s7-5.2 7-11a7 7 0 10-14 0c0 5.8 7 11 7 11z" stroke="currentColor" stroke-width="1.8"/><circle cx="12" cy="10" r="2.5" stroke="currentColor" stroke-width="1.8"/></svg>
      </span>
      <div>
        <strong>Our location in Shamli</strong>
        <p><?= e($address_full) ?></p>
      </div>
    </div>
    <div class="map-card-actions">
      <a class="btn btn-primary btn-sm" href="<?= e($map_directions_url) ?>" target="_blank" rel="noopener noreferrer">Get Directions</a>
      <a class="btn btn-ghost btn-sm" href="<?= e($map_open_url) ?>" target="_blank" rel="noopener noreferrer">Open in Maps</a>
    </div>
  </div>
  <div class="map-embed">
    <iframe
      title="Google Map — <?= e($org_name) ?>, Shamli"
      loading="lazy"
      referrerpolicy="no-referrer-when-downgrade"
      allowfullscreen
      src="<?= e($map_embed_url) ?>">
    </iframe>
  </div>
</div>
