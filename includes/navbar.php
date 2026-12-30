<?php
/** Sticky premium navbar with services mega-menu */
$current_page = basename($_SERVER['PHP_SELF'] ?? 'index.php');
$in_locations = str_contains(str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? '')), '/locations/');
$services_active = $current_page === 'services.php'
    || str_contains($current_page, 'treatment')
    || str_contains($current_page, 'counselling')
    || str_contains($current_page, 'therapy')
    || str_contains($current_page, 'program')
    || str_contains($current_page, 'prevention')
    || str_contains($current_page, 'aftercare')
    || str_contains($current_page, 'skill')
    || $current_page === 'yoga-meditation.php'
    || $current_page === 'detoxification-program.php'
    || $current_page === 'rehabilitation-program.php'
    || $current_page === 'relapse-prevention.php'
    || $current_page === 'group-therapy.php';
$locations_active = $current_page === 'locations.php' || $in_locations;
?>
<header class="site-header" id="site-header">
  <div class="header-topbar">
    <div class="header-topbar-inner">
      <span class="topbar-hindi">नशा मुक्त समाज | स्वस्थ जीवन | उज्ज्वल कल</span>
      <span class="topbar-eng">Healthy Mind · Happy Life · Drug Free India</span>
    </div>
  </div>
  <div class="header-inner">
    <a class="brand" href="<?= e(base_url('index.php')) ?>" aria-label="<?= e($org_name) ?> — Home">
      <img class="brand-logo" src="<?= e(base_url('assets/images/logo.jpg')) ?>" width="72" height="72" alt="<?= e($org_name) ?> logo">
      <span class="brand-text">
        <span class="brand-name">Rana Ji Nasha Mukti</span>
        <span class="brand-sub">Yog Evam Meditation Trust</span>
        <span class="brand-tag">Shamli, Uttar Pradesh</span>
      </span>
    </a>

    <nav class="main-nav" id="main-nav" aria-label="Primary">
      <ul class="nav-list">
        <li><a href="<?= e(base_url('index.php')) ?>" class="<?= $current_page === 'index.php' && !$in_locations ? 'active' : '' ?>">Home</a></li>
        <li><a href="<?= e(base_url('about.php')) ?>" class="<?= $current_page === 'about.php' ? 'active' : '' ?>">About</a></li>
        <li class="has-dropdown <?= $services_active ? 'active-parent' : '' ?>">
          <a href="<?= e(base_url('services.php')) ?>" class="dropdown-toggle <?= $services_active ? 'active' : '' ?>" id="services-toggle" aria-expanded="false" aria-haspopup="true" aria-controls="services-menu">
            Services
            <svg width="12" height="12" viewBox="0 0 12 12" aria-hidden="true"><path d="M2 4l4 4 4-4" fill="none" stroke="currentColor" stroke-width="1.5"/></svg>
          </a>
          <div class="dropdown-menu mega-menu" id="services-menu" role="menu">
            <div class="mega-head">
              <div>
                <p class="mega-eyebrow">Nasha Mukti Kendra – Services</p>
                <p class="mega-title">All recovery &amp; wellness programmes</p>
              </div>
              <a class="btn btn-primary btn-sm mega-head-btn" href="<?= e(base_url('services.php')) ?>">View All Services</a>
            </div>
            <ul class="mega-grid">
              <?php foreach ($services_list as $svc): ?>
                <li>
                  <a class="mega-item <?= $current_page === $svc['slug'] ? 'active' : '' ?>" href="<?= e(base_url($svc['slug'])) ?>" role="menuitem">
                    <span class="mega-num"><?= e($svc['num']) ?></span>
                    <span class="mega-copy">
                      <strong><?= e($svc['title']) ?></strong>
                      <small><?= e($svc['short']) ?></small>
                    </span>
                    <span class="mega-arrow" aria-hidden="true">→</span>
                  </a>
                </li>
              <?php endforeach; ?>
            </ul>
            <a class="mega-footer-link" href="<?= e(base_url('services.php')) ?>">View all services →</a>
          </div>
        </li>
        <li><a href="<?= e(base_url('locations.php')) ?>" class="<?= $locations_active ? 'active' : '' ?>">Locations</a></li>
        <li><a href="<?= e(base_url('yoga-meditation.php')) ?>" class="<?= $current_page === 'yoga-meditation.php' ? 'active' : '' ?>">Yoga &amp; Meditation</a></li>
        <li><a href="<?= e(base_url('gallery.php')) ?>" class="<?= $current_page === 'gallery.php' ? 'active' : '' ?>">Gallery</a></li>
        <li><a href="<?= e(base_url('contact.php')) ?>" class="<?= $current_page === 'contact.php' ? 'active' : '' ?>">Contact</a></li>
      </ul>
      <div class="mobile-nav-cta">
        <a class="mobile-cta-call" href="tel:<?= e($phone_tel) ?>">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6A19.79 19.79 0 012.12 4.18 2 2 0 014.11 2h3a2 2 0 012 1.72c.13.81.36 1.6.7 2.35a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.75.34 1.54.57 2.35.7A2 2 0 0122 16.92z" stroke="currentColor" stroke-width="1.8"/></svg>
          Call Now
        </a>
        <a class="mobile-cta-wa" href="<?= e(wa_url()) ?>" target="_blank" rel="noopener noreferrer">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.435 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
          WhatsApp
        </a>
      </div>
    </nav>

    <div class="header-actions">
      <a class="btn btn-ghost btn-sm header-call" href="tel:<?= e($phone_tel) ?>">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6A19.79 19.79 0 012.12 4.18 2 2 0 014.11 2h3a2 2 0 012 1.72c.13.81.36 1.6.7 2.35a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.75.34 1.54.57 2.35.7A2 2 0 0122 16.92z" stroke="currentColor" stroke-width="1.8"/></svg>
        Call Now
      </a>
      <a class="btn btn-whatsapp btn-sm header-wa" href="<?= e(wa_url()) ?>" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.435 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
        <span class="header-wa-label">WhatsApp</span>
      </a>
      <button type="button" class="menu-toggle" id="menu-toggle" aria-expanded="false" aria-controls="main-nav" aria-label="Open menu">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>
</header>
