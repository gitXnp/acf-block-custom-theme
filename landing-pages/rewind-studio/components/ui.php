<?php

/** Rewind Studio UI renderer. Call from PHP using get_template_part(). */
defined('ABSPATH') || exit;
$args = wp_parse_args($args ?? array(), array(
    'type' => 'button',
    'variant' => 'light',
    'label' => '',
    'url' => '',
    'target' => '',
    'control' => false,
    'class' => '',
    'direction' => 'right',
    'aria_controls' => '',
));
$type = in_array($args['type'], array('button', 'arrow', 'include', 'objective'), true) ? $args['type'] : 'button';
$variant = 'dark' === $args['variant'] ? 'dark' : 'light';
$label = is_string($args['label']) ? trim($args['label']) : '';
if ('' === $label) {
    $defaults = array('button' => 'View Our Work', 'arrow' => 'View project', 'include' => 'Logo Design', 'objective' => 'Creative Problem Solving');
    $label = $defaults[$type];
}
$classes = array('rs-ui', 'rs-ui--' . $type, 'rs-ui--' . $variant);
foreach (preg_split('/\s+/', (string) $args['class'], -1, PREG_SPLIT_NO_EMPTY) as $extra) {
    $classes[] = sanitize_html_class($extra);
}
$class = implode(' ', array_filter($classes));
$interactive = in_array($type, array('button', 'arrow'), true);
$url = $interactive && is_string($args['url']) ? esc_url($args['url']) : '';
$control = $interactive && ! empty($args['control']);
$blank = '_blank' === $args['target'];
$tag = $control ? 'button' : ($url ? 'a' : 'span');
?>
<<?php echo $tag; // Whitelisted above. 
    ?> class="<?php echo esc_attr($class); ?>" <?php if ('a' === $tag) : ?> href="<?php echo $url; // Already escaped. 
                                                                                    ?>" <?php if ($blank) : ?> target="_blank" rel="noopener noreferrer" <?php endif; ?><?php elseif ('button' === $tag) : ?> type="button" <?php if ($args['aria_controls']) : ?> aria-controls="<?php echo esc_attr($args['aria_controls']); ?>" <?php endif; ?><?php endif; ?><?php if ('arrow' === $type) : ?> aria-label="<?php echo esc_attr($label); ?>" <?php endif; ?>>
    <?php if ('arrow' !== $type) : ?>
        <span class="rs-ui__label"><?php echo esc_html($label); ?></span>
    <?php endif; ?>
    <?php if ($interactive) : ?>
        <span class="rs-ui__icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" focusable="false">
                <?php if ('button' === $type) : ?>
                    <path d="M6 18 18 6M8 6h10v10" />
                <?php elseif ('left' === $args['direction']) : ?>
                    <path d="M20 12H4m7-7-7 7 7 7" />
                <?php else : ?>
                    <path d="M4 12h16m-7-7 7 7-7 7" />
                <?php endif; ?>
            </svg>
        </span>
    <?php endif; ?>
</<?php echo $tag; ?>>