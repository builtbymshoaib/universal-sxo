<?php
/**
 * Site footer.
 *
 * @package Universal_SXO
 */

defined( 'ABSPATH' ) || exit;
?>

    <footer
        id="colophon"
        class="usxo-footer"
    >

        <div class="usxo-container">

            <?php if ( has_nav_menu( 'footer' ) ) : ?>

                <nav
                    class="usxo-navigation"
                    aria-label="<?php esc_attr_e( 'Footer navigation', 'universal-sxo' ); ?>"
                >

                    <?php
                    wp_nav_menu(
                        array(
                            'theme_location' => 'footer',
                            'container'      => false,
                            'fallback_cb'    => false,
                        )
                    );
                    ?>

                </nav>

            <?php endif; ?>

            <p>

                <?php
                printf(
                    esc_html__(
                        '© %1$s %2$s. All rights reserved.',
                        'universal-sxo'
                    ),
                    esc_html( wp_date( 'Y' ) ),
                    esc_html( get_bloginfo( 'name' ) )
                );
                ?>

            </p>

        </div>

    </footer>

</div>

<?php wp_footer(); ?>

</body>

</html>