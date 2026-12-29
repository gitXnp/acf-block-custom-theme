<?php

/** Shared and per-module asset loading. */
defined('ABSPATH') || exit;

function np_system_enqueue_file($handle, $relative, $deps = array(), $script = false)
{
    $file = get_stylesheet_directory() . '/' . $relative;
    if (! is_file($file)) {
        return;
    }
    $url = get_stylesheet_directory_uri() . '/' . $relative;
    $version = (string) filemtime($file);
    if ($script) {
        wp_enqueue_script($handle, $url, $deps, $version, true);
    } else {
        wp_enqueue_style($handle, $url, $deps, $version);
    }
}

function np_system_enqueue_global_style()
{
    // Do not depend on an assumed parent stylesheet handle.
    np_system_enqueue_file('np-system-global', 'style.css');
}

function np_system_enqueue_module_style($slug)
{

    $modules = np_system_modules();

    if (! isset($modules[$slug])) {
        return;
    }

    $deps = array('np-system-global');

    // Rewind Studio fonts.
    if ('rewind-studio' === $slug) {

        wp_enqueue_style(
            'rewind-studio-inter',
            'https://rsms.me/inter/inter.css',
            array(),
            null
        );

        $deps[] = 'rewind-studio-inter';
    }

    np_system_enqueue_file(
        'np-system-' . $slug,
        'landing-pages/' . $slug . '/assets/css/style.css',
        $deps
    );
}

function np_system_frontend_assets()
{

    // Global CSS.
    np_system_enqueue_global_style();

    if (! is_page()) {
        return;
    }

    // Get the assigned landing page template.
    $slug = np_system_page_module(
        get_queried_object_id()
    );

    if (! $slug) {
        return;
    }

    // Individual landing page CSS.
    np_system_enqueue_module_style($slug);

    $module = 'landing-pages/' . $slug;
    $dir = get_stylesheet_directory();

    $deps = array();

    // Read individual asset configuration.
    $config_file = $dir . '/' . $module . '/assets.json';

    if (is_readable($config_file)) {

        $config = json_decode(
            file_get_contents($config_file),
            true
        );

        if (
            isset($config['scripts']) &&
            is_array($config['scripts'])
        ) {

            foreach ($config['scripts'] as $handle) {

                if (
                    is_string($handle) &&
                    wp_script_is($handle, 'registered')
                ) {
                    wp_enqueue_script($handle);
                    $deps[] = $handle;
                }
            }
        }
    }

    // Individual landing page JavaScript.
    np_system_enqueue_file(
        'np-system-' . $slug,
        $module . '/assets/js/main.js',
        array_unique($deps),
        true
    );
}

add_action(
    'wp_enqueue_scripts',
    'np_system_frontend_assets'
);

/** The Site Editor can switch templates without a new request. Load scoped CSS
 * for all modules in editor canvases only, never other modules' frontend JS. */
function np_system_editor_assets()
{
    if (! is_admin()) {
        return;
    }
    np_system_enqueue_global_style();
    foreach (array_keys(np_system_modules()) as $slug) {
        np_system_enqueue_module_style($slug);
    }
}
add_action('enqueue_block_assets', 'np_system_editor_assets');

/**
 * Register shared JavaScript libraries.
 * Registration does not load scripts on the frontend.
 */
function np_system_register_scripts()
{

    $cdn = 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.13.0/';
    $uri = get_stylesheet_directory_uri();
    $dir = get_stylesheet_directory();

    // GSAP Core.
    wp_register_script(
        'np-gsap',
        $cdn . 'gsap.min.js',
        array(),
        '3.13.0',
        true
    );

    // ScrollTrigger.
    wp_register_script(
        'np-scroll-trigger',
        $cdn . 'ScrollTrigger.min.js',
        array('np-gsap'),
        '3.13.0',
        true
    );

    // SplitText.
    wp_register_script(
        'np-split-text',
        $cdn . 'SplitText.min.js',
        array('np-gsap'),
        '3.13.0',
        true
    );

    // Global animations.
    wp_register_script(
        'np-animations',
        $uri . '/assets/js/animations.js',
        array(
            'np-gsap',
            'np-scroll-trigger',
            'np-split-text'
        ),
        filemtime($dir . '/assets/js/animations.js'),
        true
    );

    // Global JavaScript.
    wp_register_script(
        'np-main',
        $uri . '/assets/js/main.js',
        array(),
        filemtime($dir . '/assets/js/main.js'),
        true
    );
}

add_action(
    'wp_enqueue_scripts',
    'np_system_register_scripts',
    5
);
