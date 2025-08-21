<?php
/**
 * Plugin Name: VW Events Cards (FREE)
 * Description: Jednoduchý, rychlý výpis akcí jako karty (CPT + shortcode + ICS).
 * Version: 1.0.0
 * Author: vasmodul.cz
 * Text Domain: vw-events
 */

defined('ABSPATH') || exit;

define('VW_EVENTS_VERSION', '1.0.0');
define('VW_EVENTS_PATH', plugin_dir_path(__FILE__));
define('VW_EVENTS_URL',  plugin_dir_url(__FILE__));

// i18n
add_action('plugins_loaded', function () {
    load_plugin_textdomain('vw-events', false, dirname(plugin_basename(__FILE__)) . '/languages');
});

require __DIR__ . '/includes/helpers.php';
require __DIR__ . '/includes/cpt.php';
require __DIR__ . '/includes/shortcode.php';
require __DIR__ . '/includes/assets.php';
require __DIR__ . '/includes/ics.php';

// Aktivace / deaktivace
register_activation_hook(__FILE__, function () {
    vw_events_register_cpt();
    vw_events_register_rewrites();
    flush_rewrite_rules();
});
register_deactivation_hook(__FILE__, function () {
    flush_rewrite_rules();
});
