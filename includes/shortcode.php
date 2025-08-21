<?php
defined('ABSPATH') || exit;

/**
 * [vw_events limit="6" order="ASC" category="slug,slug2" future_only="1" show_past="0"]
 */
function vw_events_shortcode($atts = []) {
    $a = shortcode_atts([
        'limit'       => 6,
        'order'       => 'ASC',
        'category'    => '',
        'future_only' => 1,
        'show_past'   => 0,
    ], $atts, 'vw_events');

    $tax_query = [];
    if (!empty($a['category'])) {
        $tax_query[] = [
            'taxonomy' => 'vw_event_cat',
            'field'    => 'slug',
            'terms'    => array_map('trim', explode(',', $a['category'])),
        ];
    }

    $meta_query = [];
    $today = gmdate('Y-m-d');
    if ((int)$a['future_only'] === 1 && (int)$a['show_past'] === 0) {
        $meta_query[] = [
            'key'     => '_vw_event_date',
            'value'   => $today,
            'compare' => '>=',
            'type'    => 'DATE',
        ];
    }

    $q = new WP_Query([
        'post_type'      => 'vw_event',
        'posts_per_page' => (int)$a['limit'],
        'orderby'        => 'meta_value',
        'meta_key'       => '_vw_event_date',
        'order'          => strtoupper($a['order']) === 'DESC' ? 'DESC' : 'ASC',
        'tax_query'      => $tax_query ?: null,
        'meta_query'     => $meta_query ?: null,
        'no_found_rows'  => true,
    ]);

    ob_start();
    echo '<div class="vw-events-grid">';
    while ($q->have_posts()) {
        $q->the_post();
        include vw_events_get_template_path('card');
    }
    echo '</div>';
    wp_reset_postdata();
    return ob_get_clean();
}
add_shortcode('vw_events', 'vw_events_shortcode');
