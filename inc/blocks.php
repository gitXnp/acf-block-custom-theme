<?php
/** Discover module blocks and give each module an inserter category. */
defined( 'ABSPATH' ) || exit;

function np_system_register_blocks() {
    foreach ( np_system_modules() as $slug => $dir ) {
        foreach ( glob( $dir . '/blocks/*/block.json' ) ?: array() as $file ) {
            $metadata = json_decode( file_get_contents( $file ), true );
            if ( ! is_array( $metadata ) || empty( $metadata['name'] ) || ! is_string( $metadata['name'] ) ) {
                continue;
            }
            // ACF blocks require ACF PRO; native blocks remain usable without it.
            if ( isset( $metadata['acf'] ) && ! function_exists( 'acf_register_block_type' ) ) {
                continue;
            }
            if ( ! WP_Block_Type_Registry::get_instance()->is_registered( $metadata['name'] ) ) {
                register_block_type( dirname( $file ) );
            }
        }
    }
}
add_action( 'init', 'np_system_register_blocks', 20 );

function np_system_block_categories( $categories ) {
    $existing = array_column( $categories, 'slug' );
    foreach ( array_keys( np_system_modules() ) as $slug ) {
        if ( ! in_array( $slug, $existing, true ) ) {
            $categories[] = array( 'slug' => $slug, 'title' => ucwords( str_replace( '-', ' ', $slug ) ) );
        }
    }
    return $categories;
}
add_filter( 'block_categories_all', 'np_system_block_categories' );
