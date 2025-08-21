<?php
defined('ABSPATH') || exit;

function vw_events_assets() {
    wp_register_style('vw-events', VW_EVENTS_URL . 'assets/css/events.css', [], VW_EVENTS_VERSION);
    wp_enqueue_style('vw-events');
}
add_action('wp_enqueue_scripts', 'vw_events_assets');
