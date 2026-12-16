<?php
/**
 * Universal SXO theme functions.
 *
 * @package Universal_SXO
 */

namespace UniversalSXO\Theme;

defined( 'ABSPATH' ) || exit;

/**
 * Register core theme features.
 *
 * @return void
 */
function setup(): void {

    load_theme_textdomain(
        'universal-sxo',
        get_template_directory() . '/languages'
    );

    add_theme_support( 'title-tag' );

    add_theme_support( 'automatic-feed-links' );

    add_theme_support( 'post-thumbnails' );

    add_theme_support( 'responsive-embeds' );

    add_theme_support( 'align-wide' );

    add_theme_support( 'wp-block-styles' );

    add_theme_support(
        'html5',
        array(
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
            'style',
            'script',
        )
    );

    add_theme_support(
        'custom-logo',
        array(
            'height'      => 80,
            'width'       => 240,
            'flex-height' => true,
            'flex-width'  => true,
        )
    );

    register_nav_menus(
        array(
            'primary' => __(
                'Primary Navigation',
                'universal-sxo'
            ),
            'footer' => __(
                'Footer Navigation',
                'universal-sxo'
            ),
        )
    );
}

add_action(
    'after_setup_theme',
    __NAMESPACE__ . '\\setup'
);

/**
 * Load public theme styles.
 *
 * @return void
 */
function enqueue_assets(): void {

    $theme = wp_get_theme( get_template() );

    wp_enqueue_style(
        'usxo-theme',
        get_template_directory_uri() . '/style.css',
        array(),
        $theme->get( 'Version' )
    );

    if ( is_child_theme() ) {

        wp_enqueue_style(
            'usxo-child-theme',
            get_stylesheet_uri(),
            array( 'usxo-theme' ),
            wp_get_theme()->get( 'Version' )
        );
    }
}

add_action(
    'wp_enqueue_scripts',
    __NAMESPACE__ . '\\enqueue_assets'
);
