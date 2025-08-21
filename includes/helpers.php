<?php
defined('ABSPATH') || exit;

/**
 * Načtení šablony s možností override v tématu:
 * /wp-content/themes/TVE/ vw-events/card.php
 */
function vw_events_get_template_path($template) {
    $theme_path = trailingslashit(get_stylesheet_directory()) . 'vw-events/' . $template . '.php';
    if (file_exists($theme_path)) return $theme_path;
    return VW_EVENTS_PATH . 'templates/' . $template . '.php';
}

/** Bezpečné zkrácení textu */
function vw_events_trim($html, $words = 28) {
    return wp_trim_words(wp_strip_all_tags((string)$html, true), (int)$words);
}

/** Vrátí kombinované DateTime z metadat akce (UTC timestamp) */
function vw_events_get_timestamp($post_id) {
    $date = get_post_meta($post_id, '_vw_event_date', true); // Y-m-d
    $time = get_post_meta($post_id, '_vw_event_time', true); // H:i
    if (!$date) return 0;
    $time = $time ? $time : '00:00';
    $tz   = wp_timezone(); // WP nastavené časové pásmo
    $dt   = date_create_from_format('Y-m-d H:i', "{$date} {$time}", $tz);
    return $dt ? $dt->getTimestamp() : 0;
}
