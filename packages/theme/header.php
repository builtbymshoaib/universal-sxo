<?php
/**
 * Site header.
 *
 * @package Universal_SXO
 */

defined( 'ABSPATH' ) || exit;
?>
<!doctype html>
<html <?php language_attributes(); ?>>

<head>

    <meta charset="<?php bloginfo( 'charset' ); ?>">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    >

    <?php wp_head(); ?>

</head>

<body <?php body_class(); ?>>

<?php wp_body_open(); ?>

<a
    class="screen-reader-text"
    href="#usxo-main-content"
>
    <?php
    esc_html_e(
        'Skip to content',
        'universal-sxo'
    );
    ?>
</a>

<div id="page" class="usxo-site">

    <header
        id="masthead"
        class="usxo-header"
    >

        <div class="usxo-container usxo-header-inner">

            <div class="usxo-branding">

                <?php if ( has_custom_logo() ) : ?>

                    <?php the_custom_logo(); ?>

                <?php else : ?>

                    <p class="usxo-site-title">

                        <a href="<?php echo esc_url( home_url( '/' ) ); ?>">

                            <?php
                            echo esc_html(
                                get_bloginfo( 'name' )
                            );
                            ?>

                        </a>

                    </p>

                <?php endif; ?>

                <?php
                $description = get_bloginfo(
                    'description'
                );

                if ( $description ) :
                ?>

                    <p class="usxo-site-description">

                        <?php echo esc_html( $description ); ?>

                    </p>

                <?php endif; ?>

            </div>

            <nav
                class="usxo-navigation"
                aria-label="<?php esc_attr_e( 'Primary navigation', 'universal-sxo' ); ?>"
            >

                <?php
                wp_nav_menu(
                    array(
                        'theme_location' => 'primary',
                        'container'      => false,
                        'menu_class'     => 'usxo-primary-menu',
                        'fallback_cb'    => 'wp_page_menu',
                    )
                );
                ?>

            </nav>

        </div>

    </header>