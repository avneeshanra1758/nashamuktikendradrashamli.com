<?php
/**
 * CONTACT PAGE
 */
require_once __DIR__ . '/includes/config.php';

$page_title = 'Contact Us | Nasha Mukti Kendra Shamli — Call & WhatsApp';
$meta_description = 'Contact Rana Ji Nasha Mukti Yog Evam Meditation Trust in Shamli. Call / WhatsApp 7078991378. Address: Kairana–Panipat Road, Opposite Raj Nursery, Beside Hero Agency.';
$canonical_path = 'contact.php';
$og_image = img_src('assets/images/contact-map.jpg');
$breadcrumbs = [
    ['label' => 'Home', 'url' => 'index.php'],
    ['label' => 'Contact'],
];

require __DIR__ . '/includes/header.php';
?>

<main id="main-content">
  <section class="page-hero">
    <div class="container">
      <?php require __DIR__ . '/includes/breadcrumb.php'; ?>
      <span class="eyebrow">Contact</span>
      <h1>We are here to listen</h1>
      <p class="lead">
        Whether you are seeking information for yourself or a family member, you can call or message us.
        A calm first conversation can help you understand the support available.
      </p>
    </div>
  </section>

  <section class="section section-alt">
    <div class="container contact-grid">
      <!-- CONTACT DETAILS -->
      <div class="contact-card" data-animate="fade-up">
        <h2 class="mt-0">Rana Ji Nasha Mukti Yog Evam Meditation Trust</h2>
        <h3>Address</h3>
        <address>
          <?= e($address_line1) ?><br>
          <?= e($address_line2) ?><br>
          <?= e($address_city) ?>
        </address>

        <h3>Call</h3>
        <p><a href="tel:<?= e($phone_tel) ?>"><?= e($phone_display) ?></a></p>

        <h3>WhatsApp</h3>
        <p><a href="<?= e(wa_url()) ?>" target="_blank" rel="noopener noreferrer"><?= e($whatsapp_display) ?></a></p>

        <h3>Enquiry hours</h3>
        <p>Please call or WhatsApp during daytime hours. If we are assisting someone, we will return your message as soon as possible.</p>

        <div class="btn-group">
          <a class="btn btn-whatsapp btn-lg" href="<?= e(wa_url()) ?>" target="_blank" rel="noopener noreferrer">WhatsApp Now</a>
          <a class="btn btn-primary btn-lg" href="tel:<?= e($phone_tel) ?>">Call Now</a>
        </div>
      </div>

      <!-- CONTACT FORM → WhatsApp -->
      <div class="contact-card" data-animate="fade-up">
        <h2 class="mt-0">Send an enquiry</h2>
        <p>Fill the form and tap send — your enquiry opens on WhatsApp with all details ready to share.</p>
        <form
          class="contact-form"
          id="contact-form"
          action="#"
          method="post"
          data-wa-number="<?= e($whatsapp_number) ?>"
        >
          <div class="field">
            <label for="name">Your name</label>
            <input type="text" id="name" name="name" required autocomplete="name">
          </div>
          <div class="field">
            <label for="phone">Phone number</label>
            <input type="tel" id="phone" name="phone" required autocomplete="tel">
          </div>
          <div class="field">
            <label for="service">Service interest</label>
            <select id="service" name="service">
              <option value="General enquiry">General enquiry</option>
              <?php foreach ($services_list as $svc): ?>
                <option value="<?= e($svc['title']) ?>"><?= e($svc['title']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="field">
            <label for="message">Message</label>
            <textarea id="message" name="message" rows="5" required placeholder="Share a brief note about how we can help..."></textarea>
          </div>
          <button type="submit" class="btn btn-whatsapp btn-lg">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.435 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
            Send on WhatsApp
          </button>
          <p class="note-box">Your name, phone, service interest and message will open in WhatsApp to <?= e($whatsapp_display) ?>.</p>
        </form>
      </div>
    </div>
  </section>

  <!-- MAP -->
  <section class="section section-map" aria-labelledby="map-heading">
    <div class="container">
      <div class="section-head center" data-animate="fade-up">
        <span class="eyebrow">Location</span>
        <h2 id="map-heading">Find us in Shamli</h2>
        <p>Kairana–Panipat Road, Opposite Raj Nursery, Beside Hero Agency, Shamli – 247776, Uttar Pradesh.</p>
      </div>
      <?php require __DIR__ . '/includes/map.php'; ?>
    </div>
  </section>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
