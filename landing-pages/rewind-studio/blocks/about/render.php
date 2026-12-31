<?php

defined('ABSPATH') || exit;

// Studio Identity
$section_label = get_field('section_label');
$studio_image  = get_field('studio_image');
$studio_img_thumbnail  = get_field('studio_img_thumb');
$image_caption = get_field('image_caption');

// Introduction
$heading_primary   = get_field('heading_primary');
$heading_secondary = get_field('heading_secondary');
$description       = get_field('description');

// Repeaters
$objectives = get_field('objectives') ?: [];
$statistics = get_field('statistics') ?: [];

// Call to Action
$tagline = get_field('tagline');
$button  = get_field('button');

?>


<section class="rewind-about">

    <div class="rewind-about__grid">

        <!-- Studio Identity -->

        <div class="rewind-about__identity">

            <?php if ($studio_image || $image_caption) : ?>

                <figure class="rewind-about__portrait">

                    <?php if ($studio_image) : ?>

                        <?php
                        echo wp_get_attachment_image(
                            $studio_image,
                            'medium',
                            false,
                            [
                                'class' => 'np-fade-in',
                                'loading' => 'lazy',
                            ]
                        );
                        ?>

                    <?php endif; ?>

                    <?php if ($image_caption) : ?>

                        <figcaption>
                            <?php echo esc_html($image_caption); ?>
                        </figcaption>

                    <?php endif; ?>

                </figure>

            <?php endif; ?>


            <?php if ($section_label) : ?>

                <span class="rewind-about__label np-fade-up">

                    <?php echo esc_html($section_label); ?>

                </span>

            <?php endif; ?>

        </div>


        <!-- Introduction -->

        <div class="rewind-about__introduction">

            <?php if ($studio_img_thumbnail) : ?>

                <?php
                echo wp_get_attachment_image(
                    $studio_img_thumbnail,
                    'thumbnail',
                    false,
                    [
                        'class' => 'rewind-about__thumbnail np-fade-in',
                        'alt' => '',
                        'loading' => 'lazy',
                    ]
                );
                ?>

            <?php endif; ?>


            <?php if ($heading_primary || $heading_secondary) : ?>

                <h2 class="rewind-about__heading">

                    <?php echo esc_html($heading_primary); ?>

                    <span>
                        <?php echo esc_html($heading_secondary); ?>
                    </span>

                </h2>

            <?php endif; ?>


            <?php if ($description) : ?>

                <p class="rewind-about__description np-fade-up">

                    <?php echo esc_html($description); ?>

                </p>

            <?php endif; ?>


            <!-- Objectives -->

            <?php if (!empty($objectives)) : ?>

                <div class="rewind-about__objectives">

                    <?php foreach ($objectives as $objective) : ?>

                        <?php

                        $label = trim($objective['objective_text'] ?? '');

                        if ($label === '') {
                            continue;
                        }

                        get_template_part(
                            'landing-pages/rewind-studio/components/ui',
                            null,
                            [
                                'type'    => 'objective',
                                'variant' => 'light',
                                'label'   => $label,
                                'class'   => 'np-fade-up',
                            ]
                        );

                        ?>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>

        </div>


        <!-- Statistics -->

        <?php if (!empty($statistics)) : ?>

            <div class="rewind-about__statistics">

                <?php foreach ($statistics as $statistic) : ?>

                    <?php

                    get_template_part(
                        'landing-pages/rewind-studio/components/statistic/statistic',
                        null,
                        [
                            'value' => $statistic['statistic_value'] ?? '',
                            'label' => $statistic['statistic_label'] ?? '',
                            'class' => 'np-fade-up',
                        ]
                    );

                    ?>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>


        <!-- Call to Action -->

        <?php if ($tagline || !empty($button['url'])) : ?>

            <div class="rewind-about__cta">

                <?php if ($tagline) : ?>

                    <p class="rewind-about__tagline np-fade-up">
                        <?php echo esc_html($tagline); ?>
                    </p>

                <?php endif; ?>


                <?php if (!empty($button['url']) && !empty($button['title'])) : ?>

                    <?php

                    get_template_part(
                        'landing-pages/rewind-studio/components/ui',
                        null,
                        [
                            'type'    => 'button',
                            'variant' => 'dark',
                            'label'   => $button['title'],
                            'url'     => $button['url'],
                            'target'  => $button['target'] ?? '',
                            'class'   => 'np-fade-up',
                        ]
                    );

                    ?>

                <?php endif; ?>

            </div>

        <?php endif; ?>


    </div>

</section>