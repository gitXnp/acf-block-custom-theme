<?php
/** Module discovery and template routing. */
defined( 'ABSPATH' ) || exit;

/** Discover valid modules with matching native block template files. */
function np_system_modules() {
    static $modules = null;
    if ( null !== $modules ) {
        return $modules;
    }
    $modules = array();
    $root = get_stylesheet_directory();
    foreach ( glob( $root . '/landing-pages/*', GLOB_ONLYDIR ) ?: array() as $dir ) {
        $slug = basename( $dir );
        if ( ! preg_match( '/^[a-z0-9]+(?:-[a-z0-9]+)*$/D', $slug ) || ! is_file( $root . '/templates/' . $slug . '.html' ) ) {
            continue;
        }
        $modules[ $slug ] = $dir;
    }
    return $modules;
}

function np_system_page_module( $post_id ) {
    $slug = get_page_template_slug( $post_id );
    $modules = np_system_modules();
    return is_string( $slug ) && isset( $modules[ $slug ] ) ? $slug : '';
}

/** Respect the selected landing template even if the page is the static homepage. */
function np_system_frontpage_hierarchy( $templates ) {
    if ( ! is_admin() && is_front_page() && is_page() ) {
        $slug = np_system_page_module( get_queried_object_id() );
        if ( $slug ) {
            array_unshift( $templates, $slug . '.php' );
        }
    }
    return $templates;
}
add_filter( 'frontpage_template_hierarchy', 'np_system_frontpage_hierarchy' );
