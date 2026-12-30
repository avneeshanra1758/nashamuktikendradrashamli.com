<?php
/** Site footer */
require_once __DIR__ . '/locations-data.php';
$footer_locations = $locations_list ?? [];
?>
<footer class="site-footer">
  <div class="footer-accent" aria-hidden="true"></div>

  <div class="container footer-top">
    <div class="footer-grid">
      <div class="footer-brand">
        <a class="brand brand-footer" href="<?= e(base_url('index.php')) ?>">
          <img class="brand-logo brand-logo-footer" src="<?= e(base_url('assets/images/logo.jpg')) ?>" width="88" height="88" alt="<?= e($org_name) ?> logo">
          <span class="brand-text">
            <span class="brand-name">Rana Ji Nasha Mukti</span>
            <span class="brand-sub">Yog Evam Meditation Trust</span>
          </span>
        </a>
        <p class="footer-motto">नशा मुक्त समाज | स्वस्थ जीवन | उज्ज्वल कल</p>
        <p class="footer-about">
          Recovery-focused support in Shamli — counselling, rehabilitation guidance,
          family care, yoga and meditation for a healthier path forward.
        </p>
        <div class="footer-actions">
          <a class="btn btn-whatsapp btn-sm" href="<?= e(wa_url()) ?>" target="_blank" rel="noopener noreferrer">WhatsApp</a>
          <a class="btn btn-outline-light btn-sm" href="tel:<?= e($phone_tel) ?>">Call <?= e($phone_display) ?></a>
        </div>
      </div>

      <div class="footer-col">
        <h3>Explore</h3>
        <ul>
          <li><a href="<?= e(base_url('index.php')) ?>">Home</a></li>
          <li><a href="<?= e(base_url('about.php')) ?>">About Us</a></li>
          <li><a href="<?= e(base_url('services.php')) ?>">Services</a></li>
          <li><a href="<?= e(base_url('locations.php')) ?>">Locations</a></li>
          <li><a href="<?= e(base_url('yoga-meditation.php')) ?>">Yoga &amp; Meditation</a></li>
          <li><a href="<?= e(base_url('gallery.php')) ?>">Gallery</a></li>
          <li><a href="<?= e(base_url('contact.php')) ?>">Contact</a></li>
        </ul>
      </div>

      <div class="footer-col">
        <h3>Services</h3>
        <ul>
          <?php foreach (array_slice($services_list, 0, 7) as $svc): ?>
            <li><a href="<?= e(base_url($svc['slug'])) ?>"><?= e($svc['title']) ?></a></li>
          <?php endforeach; ?>
          <li><a class="footer-more" href="<?= e(base_url('services.php')) ?>">All services →</a></li>
        </ul>
      </div>

      <div class="footer-col footer-contact-col">
        <h3>Visit &amp; Contact</h3>
        <address>
          <?= e($address_line1) ?><br>
          <?= e($address_line2) ?><br>
          <?= e($address_city) ?>
        </address>
        <p class="footer-contact-lines">
          <a href="tel:<?= e($phone_tel) ?>">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6A19.79 19.79 0 012.12 4.18 2 2 0 014.11 2h3a2 2 0 012 1.72c.13.81.36 1.6.7 2.35a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.75.34 1.54.57 2.35.7A2 2 0 0122 16.92z" stroke="currentColor" stroke-width="1.8"/></svg>
            <?= e($phone_display) ?>
          </a>
          <a href="<?= e(wa_url()) ?>" target="_blank" rel="noopener noreferrer">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.435 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
            WhatsApp
          </a>
        </p>
        <ul class="footer-legal">
          <li><a href="<?= e(base_url('privacy-policy.php')) ?>">Privacy Policy</a></li>
          <li><a href="<?= e(base_url('terms.php')) ?>">Terms of Use</a></li>
        </ul>
      </div>
    </div>

    <div class="footer-locations">
      <div class="footer-locations-head">
        <div>
          <p class="footer-eyebrow">Service areas</p>
          <h3>Locations we support near Shamli</h3>
        </div>
        <a class="footer-locations-all" href="<?= e(base_url('locations.php')) ?>">View all locations →</a>
      </div>
      <ul class="footer-locations-grid">
        <?php foreach ($footer_locations as $floc): ?>
          <li>
            <a href="<?= e(base_url('locations/' . $floc['slug'] . '.php')) ?>">
              <?= e($floc['name']) ?>
              <?php if ((int) ($floc['tier'] ?? 0) === 1): ?><span class="loc-badge">Primary</span><?php endif; ?>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
      <p class="footer-locations-note">Centre based in Shamli. Other pages help nearby families find recovery support — without claiming separate branches.</p>
    </div>
  </div>

  <div class="footer-bottom">
    <div class="container footer-bottom-inner">
      <p>&copy; <?= date('Y') ?> <?= e($org_name) ?>. All rights reserved.</p>
    </div>
  </div>
</footer>

<?php require __DIR__ . '/whatsapp-button.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js" defer></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js" defer></script>
<script src="<?= e(base_url('assets/js/main.js')) ?>" defer></script>
<script src="<?= e(base_url('assets/js/animations.js')) ?>" defer></script>
</body>
</html>
