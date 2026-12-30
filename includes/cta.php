<?php
/**
 * CTA section — optional overrides:
 * $cta_title, $cta_text, $cta_wa_message
 */
$cta_title = $cta_title ?? 'Looking for Addiction Recovery Support?';
$cta_text = $cta_text ?? 'Speak with us to learn more about counselling, rehabilitation and wellness support available in Shamli.';
$cta_wa = $cta_wa_message ?? $whatsapp_default_msg;
?>
<section class="cta-band" aria-labelledby="cta-heading">
  <div class="container cta-band-inner">
    <div class="cta-copy" data-animate="fade-up">
      <h2 id="cta-heading"><?= e($cta_title) ?></h2>
      <p><?= e($cta_text) ?></p>
    </div>
    <div class="cta-buttons" data-animate="fade-up">
      <a class="btn btn-whatsapp btn-lg" href="<?= e(wa_url($cta_wa)) ?>" target="_blank" rel="noopener noreferrer">Talk on WhatsApp</a>
      <a class="btn btn-light btn-lg" href="tel:<?= e($phone_tel) ?>">Call for Enquiry</a>
    </div>
  </div>
</section>
