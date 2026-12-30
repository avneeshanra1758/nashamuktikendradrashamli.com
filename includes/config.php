<?php
/**
 * Site configuration — edit contact details and base URL here.
 * Rana Ji Nasha Mukti Yog Evam Meditation Trust
 */

declare(strict_types=1);

// Project web base (handles /locations/*.php pages)
$script_name = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? ''));
if (preg_match('#^(.*?)/locations/[^/]+\.php$#', $script_name, $m)) {
    $site_base = rtrim($m[1], '/');
} else {
    $site_base = rtrim(str_replace('\\', '/', dirname($script_name)), '/');
}
if ($site_base === '' || $site_base === '.') {
    $site_base = '';
}
$site_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http')
    . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost')
    . $site_base;

$base_path = $base_path ?? '';

$org_name = 'Rana Ji Nasha Mukti Yog Evam Meditation Trust';
$org_short = 'Rana Ji Nasha Mukti Trust';
$org_tagline = 'Compassionate support for recovery, rehabilitation, yoga and meditation';

$address_line1 = 'Kairana–Panipat Road';
$address_line2 = 'Opposite Raj Nursery, Beside Hero Agency';
$address_city = 'Shamli – 247776, Uttar Pradesh';
$address_full = $address_line1 . ', ' . $address_line2 . ', ' . $address_city;

// Google Maps — update embed if you get an exact Place pin later
$map_query = 'Kairana Panipat Road, Opposite Raj Nursery, Beside Hero Agency, Shamli 247776, Uttar Pradesh, India';
$map_embed_url = 'https://maps.google.com/maps?q=' . rawurlencode($map_query) . '&z=16&hl=en&output=embed';
$map_open_url = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($map_query);
$map_directions_url = 'https://www.google.com/maps/dir/?api=1&destination=' . rawurlencode($map_query);

$phone_display = '7078991378';
$phone_tel = '+917078991378';
$whatsapp_display = '7078991378';
$whatsapp_number = '917078991378'; // country code + number for wa.me

$whatsapp_default_msg = 'Hello, I would like to know more about the addiction recovery and rehabilitation services.';

$disclaimer = 'Information on this website is provided for general awareness and does not replace professional medical advice, diagnosis or emergency care. Detoxification and withdrawal from certain substances may require qualified medical supervision.';

// Default OG image (replace with local brand image when available)
$default_og_image = $site_url . '/assets/images/og-default.jpg';

/**
 * Build WhatsApp chat URL with optional custom message.
 */
function wa_url(string $message = ''): string
{
    global $whatsapp_number, $whatsapp_default_msg;
    $msg = $message !== '' ? $message : $whatsapp_default_msg;
    return 'https://wa.me/' . $whatsapp_number . '?text=' . rawurlencode($msg);
}

/**
 * Escape for HTML output.
 */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/**
 * All services for nav, footer and cards.
 * Edit points here — they appear on cards and hover mega-menu.
 */
$services_list = [
    [
        'num' => '01',
        'title' => 'Alcohol De-Addiction Treatment',
        'slug' => 'alcohol-de-addiction-treatment.php',
        'short' => 'Structured support for alcohol dependency with counselling and recovery-focused guidance.',
        'icon' => 'leaf',
        'image' => 'assets/images/service-alcohol.jpg',
        'wa_msg' => 'Hello, I would like to enquire about Alcohol De-Addiction Treatment.',
        'points' => [
            'Alcohol dependency treatment',
            'Recovery-focused counselling',
            'Craving and trigger management',
            'Long-term recovery support',
        ],
    ],
    [
        'num' => '02',
        'title' => 'Drug De-Addiction Treatment',
        'slug' => 'drug-de-addiction-treatment.php',
        'short' => 'Individual recovery plans for substance dependency with behavioural support and monitoring.',
        'icon' => 'heart',
        'image' => 'assets/images/service-drug.jpg',
        'wa_msg' => 'Hello, I would like to enquire about Drug De-Addiction Treatment.',
        'points' => [
            'Treatment for substance dependency',
            'Individual recovery plans',
            'Behavioural support',
            'Regular progress monitoring',
        ],
    ],
    [
        'num' => '03',
        'title' => 'Detoxification Program',
        'slug' => 'detoxification-program.php',
        'short' => 'Supervised detox support with careful withdrawal awareness and individual planning.',
        'icon' => 'shield',
        'image' => 'assets/images/service-detox.jpg',
        'wa_msg' => 'Hello, I would like to enquire about the Detoxification Program.',
        'points' => [
            'Supervised detoxification',
            'Withdrawal management',
            'Medical monitoring where available',
            'Individual treatment planning',
        ],
    ],
    [
        'num' => '04',
        'title' => 'Individual Counselling',
        'slug' => 'individual-counselling.php',
        'short' => 'One-to-one sessions to build motivation, emotional strength and healthier patterns.',
        'icon' => 'user',
        'image' => 'assets/images/service-individual.jpg',
        'wa_msg' => 'Hello, I would like to enquire about Individual Counselling.',
        'points' => [
            'One-to-one counselling sessions',
            'Addiction-related behavioural support',
            'Motivation for recovery',
            'Emotional and psychological support',
        ],
    ],
    [
        'num' => '05',
        'title' => 'Psychological & Behavioural Therapy',
        'slug' => 'psychological-behavioural-therapy.php',
        'short' => 'Help identifying triggers, managing stress and developing practical coping skills.',
        'icon' => 'brain',
        'image' => 'assets/images/service-therapy.jpg',
        'wa_msg' => 'Hello, I would like to enquire about Psychological and Behavioural Therapy.',
        'points' => [
            'Behaviour modification',
            'Stress management',
            'Coping-skills development',
            'Identification of addiction triggers',
        ],
    ],
    [
        'num' => '06',
        'title' => 'Family Counselling',
        'slug' => 'family-counselling.php',
        'short' => 'Guidance for families to communicate better and support recovery together.',
        'icon' => 'users',
        'image' => 'assets/images/service-family.jpg',
        'wa_msg' => 'Hello, I would like to enquire about Family Counselling.',
        'points' => [
            'Family education about addiction',
            'Improving communication',
            'Guidance for supporting recovery',
            'Family involvement in treatment planning',
        ],
    ],
    [
        'num' => '07',
        'title' => 'Group Therapy',
        'slug' => 'group-therapy.php',
        'short' => 'Peer-support sessions that encourage sharing, confidence and mutual encouragement.',
        'icon' => 'group',
        'image' => 'assets/images/service-group.jpg',
        'wa_msg' => 'Hello, I would like to enquire about Group Therapy.',
        'points' => [
            'Peer-support sessions',
            'Group counselling',
            'Sharing recovery experiences',
            'Building social confidence',
        ],
    ],
    [
        'num' => '08',
        'title' => 'Rehabilitation Program',
        'slug' => 'rehabilitation-program.php',
        'short' => 'Daily structure, life skills and recovery-oriented activities for lasting change.',
        'icon' => 'home',
        'image' => 'assets/images/service-rehab.jpg',
        'wa_msg' => 'Hello, I would like to enquire about the Rehabilitation Program.',
        'points' => [
            'Healthy daily routine',
            'Discipline and responsibility',
            'Life-skills development',
            'Recovery-oriented activities',
        ],
    ],
    [
        'num' => '09',
        'title' => 'Relapse Prevention',
        'slug' => 'relapse-prevention.php',
        'short' => 'Practical strategies to recognise triggers and protect long-term recovery progress.',
        'icon' => 'compass',
        'image' => 'assets/images/service-relapse.jpg',
        'wa_msg' => 'Hello, I would like to enquire about Relapse Prevention.',
        'points' => [
            'Identifying relapse triggers',
            'Craving-management strategies',
            'Stress and emotional management',
            'Personalized relapse-prevention planning',
        ],
    ],
    [
        'num' => '10',
        'title' => 'Aftercare & Follow-Up',
        'slug' => 'aftercare-follow-up.php',
        'short' => 'Continued counselling and guidance after a structured programme ends.',
        'icon' => 'follow',
        'image' => 'assets/images/service-aftercare.jpg',
        'wa_msg' => 'Hello, I would like to enquire about Aftercare and Follow-Up.',
        'points' => [
            'Regular post-treatment counselling',
            'Recovery follow-ups',
            'Family support',
            'Long-term recovery guidance',
        ],
    ],
    [
        'num' => '11',
        'title' => 'Skill Development & Social Reintegration',
        'slug' => 'skill-development-social-reintegration.php',
        'short' => 'Building confidence, life skills and readiness to return to family and community life.',
        'icon' => 'growth',
        'image' => 'assets/images/service-skills.jpg',
        'wa_msg' => 'Hello, I would like to enquire about Skill Development and Social Reintegration.',
        'points' => [
            'Life-skills training',
            'Vocational/skill-development support',
            'Building self-confidence',
            'Support for returning to family and society',
        ],
    ],
    [
        'num' => '12',
        'title' => 'Yoga & Meditation',
        'slug' => 'yoga-meditation.php',
        'short' => 'Mindfulness, relaxation and positive lifestyle practices that support emotional balance.',
        'icon' => 'lotus',
        'image' => 'assets/images/service-yoga.jpg',
        'wa_msg' => 'Hello, I would like to enquire about Yoga and Meditation support.',
        'points' => [
            'Daily yoga sessions',
            'Guided meditation',
            'Stress and relaxation management',
            'Mindfulness and positive lifestyle practices',
        ],
    ],
];

/**
 * Image fallbacks — Indian wellness / counselling / family imagery matched to section topics.
 * Prefer local files in /assets/images/ when you add your own photos.
 */
$image_fallbacks = [
    // Hero — Indian yoga / sunrise wellness
    'assets/images/hero-home.jpg' => 'https://images.pexels.com/photos/3822622/pexels-photo-3822622.jpeg?auto=compress&cs=tinysrgb&w=1600',
    // About — meditation calm
    'assets/images/about-intro.jpg' => 'https://images.pexels.com/photos/3822906/pexels-photo-3822906.jpeg?auto=compress&cs=tinysrgb&w=1200',
    // Trust / counsellor support
    'assets/images/trust-support.jpg' => 'https://images.pexels.com/photos/7176026/pexels-photo-7176026.jpeg?auto=compress&cs=tinysrgb&w=1200',
    // Yoga section
    'assets/images/yoga-section.jpg' => 'https://images.pexels.com/photos/3094230/pexels-photo-3094230.jpeg?auto=compress&cs=tinysrgb&w=1400',
    // Meditation
    'assets/images/meditation.jpg' => 'https://images.pexels.com/photos/3757942/pexels-photo-3757942.jpeg?auto=compress&cs=tinysrgb&w=1200',
    // Counselling
    'assets/images/counselling.jpg' => 'https://images.pexels.com/photos/7176319/pexels-photo-7176319.jpeg?auto=compress&cs=tinysrgb&w=1200',
    // Family support — Indian family
    'assets/images/family-support.jpg' => 'https://images.pexels.com/photos/4473796/pexels-photo-4473796.jpeg?auto=compress&cs=tinysrgb&w=1200',
    // Rehabilitation routine
    'assets/images/rehab-routine.jpg' => 'https://images.pexels.com/photos/4056535/pexels-photo-4056535.jpeg?auto=compress&cs=tinysrgb&w=1200',
    // Group session
    'assets/images/group-session.jpg' => 'https://images.pexels.com/photos/8436589/pexels-photo-8436589.jpeg?auto=compress&cs=tinysrgb&w=1200',
    // Wellness lifestyle
    'assets/images/wellness.jpg' => 'https://images.pexels.com/photos/3822621/pexels-photo-3822621.jpeg?auto=compress&cs=tinysrgb&w=1200',
    // Contact / India map feel
    'assets/images/contact-map.jpg' => 'https://images.pexels.com/photos/1007426/pexels-photo-1007426.jpeg?auto=compress&cs=tinysrgb&w=1200',
    // OG / social
    'assets/images/og-default.jpg' => 'https://images.pexels.com/photos/3822622/pexels-photo-3822622.jpeg?auto=compress&cs=tinysrgb&w=1200',

    // Services — matched to each title
    'assets/images/service-alcohol.jpg' => 'https://images.pexels.com/photos/7176026/pexels-photo-7176026.jpeg?auto=compress&cs=tinysrgb&w=900',
    'assets/images/service-drug.jpg' => 'https://images.pexels.com/photos/7176319/pexels-photo-7176319.jpeg?auto=compress&cs=tinysrgb&w=900',
    'assets/images/service-detox.jpg' => 'https://images.pexels.com/photos/4386466/pexels-photo-4386466.jpeg?auto=compress&cs=tinysrgb&w=900',
    'assets/images/service-individual.jpg' => 'https://images.pexels.com/photos/4101143/pexels-photo-4101143.jpeg?auto=compress&cs=tinysrgb&w=900',
    'assets/images/service-therapy.jpg' => 'https://images.pexels.com/photos/5699456/pexels-photo-5699456.jpeg?auto=compress&cs=tinysrgb&w=900',
    'assets/images/service-family.jpg' => 'https://images.pexels.com/photos/4473796/pexels-photo-4473796.jpeg?auto=compress&cs=tinysrgb&w=900',
    'assets/images/service-group.jpg' => 'https://images.pexels.com/photos/8436589/pexels-photo-8436589.jpeg?auto=compress&cs=tinysrgb&w=900',
    'assets/images/service-rehab.jpg' => 'https://images.pexels.com/photos/4056535/pexels-photo-4056535.jpeg?auto=compress&cs=tinysrgb&w=900',
    'assets/images/service-relapse.jpg' => 'https://images.pexels.com/photos/3759657/pexels-photo-3759657.jpeg?auto=compress&cs=tinysrgb&w=900',
    'assets/images/service-aftercare.jpg' => 'https://images.pexels.com/photos/6787202/pexels-photo-6787202.jpeg?auto=compress&cs=tinysrgb&w=900',
    'assets/images/service-skills.jpg' => 'https://images.pexels.com/photos/3184338/pexels-photo-3184338.jpeg?auto=compress&cs=tinysrgb&w=900',
    'assets/images/service-yoga.jpg' => 'https://images.pexels.com/photos/3094230/pexels-photo-3094230.jpeg?auto=compress&cs=tinysrgb&w=900',

    // Gallery
    'assets/images/gallery-yoga-1.jpg' => 'https://images.pexels.com/photos/3822622/pexels-photo-3822622.jpeg?auto=compress&cs=tinysrgb&w=800',
    'assets/images/gallery-yoga-2.jpg' => 'https://images.pexels.com/photos/3094230/pexels-photo-3094230.jpeg?auto=compress&cs=tinysrgb&w=800',
    'assets/images/gallery-yoga-3.jpg' => 'https://images.pexels.com/photos/3757942/pexels-photo-3757942.jpeg?auto=compress&cs=tinysrgb&w=800',
    'assets/images/gallery-counsel-1.jpg' => 'https://images.pexels.com/photos/7176026/pexels-photo-7176026.jpeg?auto=compress&cs=tinysrgb&w=800',
    'assets/images/gallery-counsel-2.jpg' => 'https://images.pexels.com/photos/4101143/pexels-photo-4101143.jpeg?auto=compress&cs=tinysrgb&w=800',
    'assets/images/gallery-group-1.jpg' => 'https://images.pexels.com/photos/8436589/pexels-photo-8436589.jpeg?auto=compress&cs=tinysrgb&w=800',
    'assets/images/gallery-group-2.jpg' => 'https://images.pexels.com/photos/3184338/pexels-photo-3184338.jpeg?auto=compress&cs=tinysrgb&w=800',
    'assets/images/gallery-rehab-1.jpg' => 'https://images.pexels.com/photos/4056535/pexels-photo-4056535.jpeg?auto=compress&cs=tinysrgb&w=800',
    'assets/images/gallery-rehab-2.jpg' => 'https://images.pexels.com/photos/3822621/pexels-photo-3822621.jpeg?auto=compress&cs=tinysrgb&w=800',
    'assets/images/gallery-wellness-1.jpg' => 'https://images.pexels.com/photos/3822906/pexels-photo-3822906.jpeg?auto=compress&cs=tinysrgb&w=800',
    'assets/images/gallery-wellness-2.jpg' => 'https://images.pexels.com/photos/3759657/pexels-photo-3759657.jpeg?auto=compress&cs=tinysrgb&w=800',
    'assets/images/gallery-env-1.jpg' => 'https://images.pexels.com/photos/1007426/pexels-photo-1007426.jpeg?auto=compress&cs=tinysrgb&w=800',
    'assets/images/gallery-env-2.jpg' => 'https://images.pexels.com/photos/1583339/pexels-photo-1583339.jpeg?auto=compress&cs=tinysrgb&w=800',
];

/**
 * Resolve image path: use local file if present, otherwise fallback URL.
 */
function img_src(string $local_path): string
{
    global $image_fallbacks;
    $full = __DIR__ . '/../' . ltrim($local_path, '/');
    if (is_file($full)) {
        return $local_path;
    }
    return $image_fallbacks[$local_path] ?? $local_path;
}

/**
 * Prefix relative asset/page paths when pages live in a subfolder (e.g. /locations/).
 */
function base_url(string $path = ''): string
{
    global $base_path;
    $prefix = $base_path ?? '';
    if ($path !== '' && (str_starts_with($path, 'http://') || str_starts_with($path, 'https://'))) {
        return $path;
    }
    return $prefix . ltrim($path, '/');
}

/**
 * Image URL with base path for subfolder pages.
 */
function asset_img(string $local_path): string
{
    $src = img_src($local_path);
    if (str_starts_with($src, 'http://') || str_starts_with($src, 'https://')) {
        return $src;
    }
    return base_url($src);
}
