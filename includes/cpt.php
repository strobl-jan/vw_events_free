<?php
defined('ABSPATH') || exit;

function vw_events_register_cpt() {
    register_post_type('vw_event', [
        'label' => __('Akce', 'vw-events'),
        'labels' => [
            'name'          => __('Akce', 'vw-events'),
            'singular_name' => __('Akce', 'vw-events'),
            'add_new_item'  => __('Přidat akci', 'vw-events'),
            'edit_item'     => __('Upravit akci', 'vw-events'),
        ],
        'public'       => true,
        'menu_icon'    => 'dashicons-calendar-alt',
        'supports'     => ['title', 'editor', 'thumbnail', 'excerpt'],
        'has_archive'  => false,
        'rewrite'      => ['slug' => 'akce'],
        'show_in_rest' => true,
    ]);

    register_taxonomy('vw_event_cat', 'vw_event', [
        'label'        => __('Kategorie akcí', 'vw-events'),
        'public'       => true,
        'hierarchical' => true,
        'show_in_rest' => true,
        'rewrite'      => ['slug' => 'akce-kategorie'],
    ]);

    // Meta registrace (pro REST + sanitaci)
    register_post_meta('vw_event', '_vw_event_date', [
        'type' => 'string', 'single' => true, 'show_in_rest' => true,
        'sanitize_callback' => function($v){ return preg_match('/^\d{4}-\d{2}-\d{2}$/', (string)$v) ? $v : ''; }
    ]);
    register_post_meta('vw_event', '_vw_event_time', [
        'type' => 'string', 'single' => true, 'show_in_rest' => true,
        'sanitize_callback' => function($v){ return preg_match('/^\d{2}:\d{2}$/', (string)$v) ? $v : ''; }
    ]);
    register_post_meta('vw_event', '_vw_event_place', [
        'type' => 'string', 'single' => true, 'show_in_rest' => true, 'sanitize_callback' => 'sanitize_text_field'
    ]);
    register_post_meta('vw_event', '_vw_event_price', [
        'type' => 'string', 'single' => true, 'show_in_rest' => true, 'sanitize_callback' => 'sanitize_text_field'
    ]);
    register_post_meta('vw_event', '_vw_event_link', [
        'type' => 'string', 'single' => true, 'show_in_rest' => true, 'sanitize_callback' => 'esc_url_raw'
    ]);
}
add_action('init', 'vw_events_register_cpt');

// Metabox
function vw_events_add_metaboxes() {
    add_meta_box('vw_event_details', __('Detaily akce', 'vw-events'), 'vw_events_metabox_cb', 'vw_event', 'normal', 'high');
}
add_action('add_meta_boxes', 'vw_events_add_metaboxes');

function vw_events_metabox_cb($post) {
    wp_nonce_field('vw_event_save', 'vw_event_nonce');
    $date  = get_post_meta($post->ID, '_vw_event_date', true);
    $time  = get_post_meta($post->ID, '_vw_event_time', true);
    $place = get_post_meta($post->ID, '_vw_event_place', true);
    $price = get_post_meta($post->ID, '_vw_event_price', true);
    $link  = get_post_meta($post->ID, '_vw_event_link', true);
    ?>
    <style>.vw-row{display:flex;gap:12px;margin:8px 0}.vw-row label{width:110px;display:inline-block}</style>
    <div class="vw-row"><label for="vw_event_date"><?php _e('Datum', 'vw-events'); ?></label>
        <input type="date" id="vw_event_date" name="vw_event_date" value="<?php echo esc_attr($date); ?>">
    </div>
    <div class="vw-row"><label for="vw_event_time"><?php _e('Čas', 'vw-events'); ?></label>
        <input type="time" id="vw_event_time" name="vw_event_time" value="<?php echo esc_attr($time); ?>">
    </div>
    <div class="vw-row"><label for="vw_event_place"><?php _e('Místo', 'vw-events'); ?></label>
        <input type="text" id="vw_event_place" name="vw_event_place" class="widefat" value="<?php echo esc_attr($place); ?>">
    </div>
    <div class="vw-row"><label for="vw_event_price"><?php _e('Vstup', 'vw-events'); ?></label>
        <input type="text" id="vw_event_price" name="vw_event_price" class="widefat" placeholder="<?php esc_attr_e('např. 500 Kč / zdarma / bude upřesněno', 'vw-events'); ?>" value="<?php echo esc_attr($price); ?>">
    </div>
    <div class="vw-row"><label for="vw_event_link"><?php _e('Externí odkaz', 'vw-events'); ?></label>
        <input type="url" id="vw_event_link" name="vw_event_link" class="widefat" placeholder="https://..." value="<?php echo esc_attr($link); ?>">
    </div>
    <?php
}

function vw_events_save_meta($post_id) {
    if (!isset($_POST['vw_event_nonce']) || !wp_verify_nonce($_POST['vw_event_nonce'], 'vw_event_save')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    $map = [
        '_vw_event_date'  => sanitize_text_field($_POST['vw_event_date'] ?? ''),
        '_vw_event_time'  => sanitize_text_field($_POST['vw_event_time'] ?? ''),
        '_vw_event_place' => sanitize_text_field($_POST['vw_event_place'] ?? ''),
        '_vw_event_price' => sanitize_text_field($_POST['vw_event_price'] ?? ''),
        '_vw_event_link'  => esc_url_raw($_POST['vw_event_link'] ?? ''),
    ];
    foreach ($map as $k => $v) update_post_meta($post_id, $k, $v);
}
add_action('save_post_vw_event', 'vw_events_save_meta');

// Admin sloupce
add_filter('manage_vw_event_posts_columns', function($cols){
    $cols['vw_event_date'] = __('Datum', 'vw-events');
    $cols['vw_event_place'] = __('Místo', 'vw-events');
    return $cols;
});
add_action('manage_vw_event_posts_custom_column', function($col,$post_id){
    if ($col === 'vw_event_date') {
        $ts = vw_events_get_timestamp($post_id);
        echo $ts ? esc_html(date_i18n(get_option('date_format').' H:i', $ts)) : '—';
    }
    if ($col === 'vw_event_place') {
        echo esc_html(get_post_meta($post_id, '_vw_event_place', true)) ?: '—';
    }
}, 10, 2);
