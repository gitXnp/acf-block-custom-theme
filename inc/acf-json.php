<?php
/** ACF Local JSON discovery and unambiguous save routing (ACF 6.2+). */
defined( 'ABSPATH' ) || exit;

function np_system_acf_load_paths( $paths ) {
    foreach ( np_system_modules() as $dir ) {
        if ( is_dir( $dir . '/acf-json' ) ) {
            $paths[] = $dir . '/acf-json';
        }
    }
    return array_values( array_unique( $paths ) );
}
add_filter( 'acf/settings/load_json', 'np_system_acf_load_paths' );

function np_system_acf_save_paths( $paths, $item ) {
    // Existing files stay in their original module. For new field groups, use
    // a unique block location to route to the module; shared groups use default.
    $modules = np_system_modules();
    $key = $item['key'] ?? '';
    if ( is_string( $key ) && preg_match( '/^[a-zA-Z0-9_-]+$/D', $key ) ) {
        foreach ( $modules as $dir ) {
            if ( is_file( $dir . '/acf-json/' . $key . '.json' ) ) {
                return array( $dir . '/acf-json' );
            }
        }
        if ( is_file( get_stylesheet_directory() . '/acf-json/' . $key . '.json' ) ) {
            return array( get_stylesheet_directory() . '/acf-json' );
        }
    }
    $matches = array();
    foreach ( $item['location'] ?? array() as $group ) {
        $group_matches = array();
        foreach ( $group as $rule ) {
            if ( 'block' !== ( $rule['param'] ?? '' ) || '==' !== ( $rule['operator'] ?? '' ) ) {
                continue;
            }
            foreach ( $modules as $slug => $dir ) {
                foreach ( glob( $dir . '/blocks/*/block.json' ) ?: array() as $file ) {
                    $meta = json_decode( file_get_contents( $file ), true );
                    if ( isset( $meta['name'] ) && $meta['name'] === ( $rule['value'] ?? '' ) ) {
                        $group_matches[] = $slug;
                    }
                }
            }
        }
        if ( ! $group_matches ) {
            return $paths; // An OR group also targets shared/non-module content.
        }
        $matches = array_merge( $matches, $group_matches );
    }
    $matches = array_values( array_unique( $matches ) );
    if ( 1 === count( $matches ) ) {
        $dir = $modules[ $matches[0] ] . '/acf-json';
        if ( is_dir( $dir ) && is_writable( $dir ) ) {
            return array( $dir );
        }
    }
    return $paths;
}
add_filter( 'acf/json/save_paths', 'np_system_acf_save_paths', 10, 2 );
