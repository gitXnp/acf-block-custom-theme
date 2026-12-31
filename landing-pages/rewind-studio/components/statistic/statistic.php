<?php

defined('ABSPATH') || exit;

$value = $args['value'] ?? '';
$label = $args['label'] ?? '';
$class = $args['class'] ?? '';

if ($value === '' || $label === '') {
    return;
}

?>

<div class="np-statistic <?php echo esc_attr($class); ?>">

    <span class="np-statistic__value">
        <?php echo esc_html($value); ?>
    </span>

    <span class="np-statistic__label">
        <?php echo esc_html($label); ?>
    </span>

</div>