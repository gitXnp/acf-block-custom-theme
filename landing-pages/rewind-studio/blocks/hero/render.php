<?php

defined('ABSPATH') || exit;

// Retrieve ACF fields.

$image = get_field('background_image');
$primary = get_field('primary_heading') ?: 'WE MAKE';
$secondary = get_field('secondary_heading') ?: 'DIGITAL';
$description = get_field('description');
$button = get_field('cta_button');

$opacity = get_field('overlay_opacity');

// Featured project.
$project = get_field('featured_project') ?: [];

$project_image    = $project['image'] ?? 0;
$project_title    = $project['title'] ?? '';
$project_category = $project['category'] ?? '';
$project_year     = $project['year'] ?? '';
$project_link = $project['project_link'] ?? [];

// Services list.
$services = get_field('services_list') ?: [];

$opacity = is_numeric($opacity)
    ? max(0, min(100, (float) $opacity)) / 100
    : 0.25;

$anchor = !empty($block['anchor'])
    ? $block['anchor']
    : 'hero';

?>

<section
    id="<?php echo esc_attr($anchor); ?>"
    class="rs-hero"
    style="--rs-overlay: <?php echo esc_attr($opacity); ?>;">

    <?php if ($image) : ?>

        <div class="rs-hero-media">

            <?php
            echo wp_get_attachment_image(
                $image,
                'full',
                false,
                [
                    'class' => 'rs-hero-image',
                    'loading' => 'eager',
                    'fetchpriority' => 'high',
                    'alt' => '',
                ]
            );
            ?>

        </div>

    <?php endif; ?>

    <div class="rs-hero-overlay"></div>

    <div class="rs-container rs-hero-inner">
        <div class="rs-hero-top">

            <!-- Featured Project Card -->
            <?php if ($project_title || $project_image) : ?>

                <article class="rs-hero-project np-stagger" data-stagger="0.15" data-delay="0.3" data-duration="1">

                    <?php if ($project_image) : ?>

                        <div class="rs-hero-project-media np-fade-in">

                            <?php
                            echo wp_get_attachment_image(
                                $project_image,
                                'medium_large',
                                false,
                                [
                                    'class' => 'rs-hero-project-image',
                                ]
                            );
                            ?>

                        </div>

                    <?php endif; ?>

                    <div class="rs-hero-project-info np-fade-up">

                        <div class="rs-hero-project-details">

                            <!-- Project Title -->
                            <?php if ($project_title) : ?>

                                <h2 class="rs-hero-project-title rs-title-animate">
                                    <?php echo esc_html($project_title); ?>
                                </h2>

                            <?php endif; ?>

                            <!-- Project Meta -->
                            <div class="rs-hero-project-meta">

                                <?php if ($project_category) : ?>
                                    <span>
                                        <?php echo esc_html($project_category); ?>
                                    </span>
                                <?php endif; ?>

                                <?php if ($project_category && $project_year) : ?>
                                    <span aria-hidden="true">·</span>
                                <?php endif; ?>

                                <?php if ($project_year) : ?>
                                    <span>
                                        <?php echo esc_html($project_year); ?>
                                    </span>
                                <?php endif; ?>

                            </div>

                        </div>

                        <!-- Project Arrow Button -->

                        <?php if (!empty($project_link['url'])) : ?>

                            <a href="<?php echo esc_url($project_link['url']); ?>" target="<?php echo esc_attr($project_link['target'] ?? '_self'); ?>" class="rs-project-link" aria-label="View <?php echo esc_attr($project_title); ?>">
                                <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" focusable="false">
                                    <path d="M4 12h16m-7-7 7 7-7 7"></path>
                                </svg>
                            </a>
                            
                        <?php endif; ?>

                    </div>

                </article>

            <?php endif; ?>

            <!-- Services List -->
            <?php
            if (!empty($services)) : ?>

                <ol class="rs-hero-services np-stagger" data-stagger="0.15">

                    <?php foreach ($services as $index => $service) : ?>

                        <li class="rs-hero-service np-fade-up">

                            <span class="rs-hero-service-number"
                                aria-hidden="true">

                                <?php
                                echo esc_html(
                                    '//' . str_pad(
                                        $index + 1,
                                        2,
                                        '0',
                                        STR_PAD_LEFT
                                    )
                                );
                                ?>

                            </span>

                            <span class="rs-hero-service-line"
                                aria-hidden="true"></span>

                            <span class="rs-hero-service-name">

                                <?php
                                echo esc_html(
                                    $service['service_name'] ?? ''
                                );
                                ?>

                            </span>

                        </li>

                    <?php endforeach; ?>

                </ol>

            <?php endif; ?>

        </div>

        <div class="rs-hero-content">

            <h1 class="rs-hero-title rs-title-animate">
                <span class="rs-hero-primary">
                    <?php echo esc_html($primary); ?>
                </span>
            </h1>

            <div class="rs-hero-description">
                <h1 class="rs-hero-title rs-title-animate">
                    <span class="rs-hero-secondary">
                        <?php echo esc_html($secondary); ?>
                    </span>
                </h1>

                <?php if ($description) : ?>

                    <p class="rs-text-animate rs-text">
                        <?php echo nl2br(esc_html($description)); ?>
                    </p>

                <?php endif; ?>

            </div>

            <?php if (!empty($button['url'])) : ?>

                <div class="rs-hero-cta">

                    <?php
                    get_template_part(
                        'landing-pages/rewind-studio/components/ui',
                        null,
                        [
                            'type' => 'button',
                            'variant' => 'light',
                            'label' => $button['title']
                                ?: 'View Our Work',
                            'url' => $button['url'],
                            'target' => $button['target'] ?? '',
                        ]
                    );
                    ?>

                </div>

            <?php endif; ?>

        </div>
    </div>
</section>