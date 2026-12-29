<?php
defined('ABSPATH') || exit;
$type = get_field('rs_ui_type') ?: 'button';
$variant = get_field('rs_ui_variant') ?: 'light';
$link = get_field('rs_ui_link');
$link = is_array($link) ? $link : array();
$label = get_field('rs_ui_label');
if (! $label && ! empty($link['title']) && in_array($type, array('button', 'arrow'), true)) {
    $label = $link['title'];
}
?>
<div class="rs-ui-block">
    <?php get_template_part('landing-pages/rewind-studio/components/ui', null, array(
        'type' => $type,
        'variant' => $variant,
        'label' => $label ?: '',
        'url' => $link['url'] ?? '',
        'target' => $link['target'] ?? '',
        'direction' => get_field('rs_ui_direction') ?: 'right',
    )); ?>
</div>