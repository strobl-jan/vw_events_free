<?php
$pid   = get_the_ID();
$ts    = vw_events_get_timestamp($pid);
$dateF = $ts ? date_i18n(get_option('date_format').' H:i', $ts) : '';
$place = get_post_meta($pid, '_vw_event_place', true);
$price = get_post_meta($pid, '_vw_event_price', true);
$link  = get_post_meta($pid, '_vw_event_link', true);
$excerpt = has_excerpt() ? get_the_excerpt() : vw_events_trim(get_the_content());
$ics_url = home_url('/vw-events-ics?event=' . $pid);
?>
<article class="vw-event-card">
    <h3 class="vw-event-title"><?php the_title(); ?></h3>
    <div class="vw-event-meta">
        <?php if ($dateF): ?><div class="vw-event-row"><?php echo esc_html($dateF); ?></div><?php endif; ?>
        <?php if ($place): ?><div class="vw-event-row"><?php echo esc_html($place); ?></div><?php endif; ?>
        <?php if ($price): ?><div class="vw-event-row"><strong><?php _e('Vstup:', 'vw-events'); ?></strong> <?php echo esc_html($price); ?></div><?php endif; ?>
    </div>
    <div class="vw-event-excerpt"><?php echo esc_html($excerpt); ?></div>
    <div class="vw-event-actions">
        <a class="vw-event-link" href="<?php the_permalink(); ?>"><?php _e('Klikni pro detail', 'vw-events'); ?></a>
        <a class="vw-event-ics" href="<?php echo esc_url($ics_url); ?>" rel="nofollow"><?php _e('Přidat do kalendáře (.ics)', 'vw-events'); ?></a>
        <?php if ($link): ?>
            <a class="vw-event-ext" href="<?php echo esc_url($link); ?>" target="_blank" rel="noopener"><?php _e('Externí odkaz', 'vw-events'); ?></a>
        <?php endif; ?>
    </div>
</article>
