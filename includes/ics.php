<?php
defined('ABSPATH') || exit;

/** Přidá query var a rewrite endpoint pro ICS: /vw-events-ics?event=ID */
function vw_events_register_rewrites() {
    add_rewrite_tag('%vw_events_ics%', '([0-9]+)');
    add_rewrite_rule('vw-events-ics/?$', 'index.php?vw_events_ics=1', 'top');
}
add_action('init', 'vw_events_register_rewrites');

/** Output ICS, pokud je požadavek */
add_action('template_redirect', function () {
    if (!get_query_var('vw_events_ics')) return;
    $event_id = isset($_GET['event']) ? (int)$_GET['event'] : 0;
    if (!$event_id || get_post_type($event_id) !== 'vw_event') wp_die('Invalid event.');

    $uid   = 'vw-event-' . $event_id . '@' . parse_url(home_url(), PHP_URL_HOST);
    $start = vw_events_get_timestamp($event_id);
    $end   = $start ? $start + 60 * 60 : $start; // default 1h

    $tz = wp_timezone();
    $tzid = $tz->getName();
    $title = get_the_title($event_id);
    $desc  = wp_strip_all_tags(get_post_field('post_content', $event_id));
    $place = get_post_meta($event_id, '_vw_event_place', true);

    header('Content-Type: text/calendar; charset=utf-8');
    header('Content-Disposition: attachment; filename="event-'.$event_id.'.ics"');

    echo "BEGIN:VCALENDAR\r\n";
    echo "VERSION:2.0\r\n";
    echo "PRODID:-//vasmodul.cz//VW Events//EN\r\n";
    echo "CALSCALE:GREGORIAN\r\n";
    echo "METHOD:PUBLISH\r\n";
    echo "BEGIN:VEVENT\r\n";
    echo "UID:$uid\r\n";
    echo "DTSTAMP:" . gmdate('Ymd\THis\Z') . "\r\n";
    if ($start) {
        $fmt = 'Ymd\THis';
        $dtStart = wp_date($fmt, $start, $tz);
        $dtEnd   = wp_date($fmt, $end, $tz);
        echo "DTSTART;TZID=$tzid:$dtStart\r\n";
        echo "DTEND;TZID=$tzid:$dtEnd\r\n";
    }
    echo "SUMMARY:" . esc_html($title) . "\r\n";
    if ($place) echo "LOCATION:" . esc_html($place) . "\r\n";
    if ($desc)  echo "DESCRIPTION:" . str_replace(["\r","\n"], ['','\\n'], esc_html($desc)) . "\r\n";
    echo "END:VEVENT\r\n";
    echo "END:VCALENDAR\r\n";
    exit;
});

/** Registrace query varu, aby WP propustil vw_events_ics */
add_filter('query_vars', function($vars){
    $vars[] = 'vw_events_ics';
    return $vars;
});
