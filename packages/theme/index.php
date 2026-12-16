<?php
/**
 * Main fallback template.
 *
 * @package Universal_SXO
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main
    id="usxo-main-content"
    class="usxo-main"
    tabindex="-1"
>

    <div class="usxo-container">

        <?php if ( is_404() ) : ?>

            <h1 class="usxo-entry-title">
                <?php
                esc_html_e(
                    'Page not found',
                    'universal-sxo'
                );
                ?>
            </h1>

            <p>
                <?php
                esc_html_e(
                    'The requested page could not be found. Try searching our website.',
                    'universal-sxo'
                );
                ?>
            </p>

            <?php get_search_form(); ?>

        <?php else : ?>

            <?php if ( is_search() ) : ?>

                <h1 class="usxo-entry-title">

                    <?php
                    printf(
                        esc_html__(
                            'Search results for: %s',
                            'universal-sxo'
                        ),
                        esc_html( get_search_query( false ) )
                    );
                    ?>

                </h1>

            <?php elseif ( is_archive() ) : ?>

                <h1 class="usxo-entry-title">

                    <?php
                    echo wp_kses_post(
                        get_the_archive_title()
                    );
                    ?>

                </h1>

            <?php elseif ( is_home() ) : ?>

                <h1 class="usxo-entry-title">
                    <?php
                    esc_html_e(
                        'Latest posts',
                        'universal-sxo'
                    );
                    ?>
                </h1>

            <?php endif; ?>

            <?php if ( have_posts() ) : ?>

                <?php while ( have_posts() ) : ?>

                    <?php the_post(); ?>

                    <article
                        id="post-<?php the_ID(); ?>"
                        <?php post_class( 'usxo-entry' ); ?>
                    >

                        <?php if ( is_singular() ) : ?>

                            <h1 class="usxo-entry-title">
                                <?php the_title(); ?>
                            </h1>

                        <?php else : ?>

                            <h2 class="usxo-entry-title">

                                <a href="<?php echo esc_url( get_permalink() ); ?>">

                                    <?php
                                    echo esc_html(
                                        get_the_title()
                                        ?: __( 'Untitled', 'universal-sxo' )
                                    );
                                    ?>

                                </a>

                            </h2>

                        <?php endif; ?>

                        <?php if ( has_post_thumbnail() ) : ?>

                            <div class="usxo-entry-image">

                                <?php the_post_thumbnail( 'large' ); ?>

                            </div>

                        <?php endif; ?>

                        <div class="usxo-entry-content">

                            <?php if ( is_singular() ) : ?>

                                <?php the_content(); ?>

                                <?php wp_link_pages(); ?>

                            <?php else : ?>

                                <?php the_excerpt(); ?>

                            <?php endif; ?>

                        </div>

                    </article>

                <?php endwhile; ?>

                <?php
                if ( ! is_singular() ) {
                    the_posts_pagination();
                }
                ?>

            <?php else : ?>

                <p>

                    <?php
                    esc_html_e(
                        'No content found.',
                        'universal-sxo'
                    );
                    ?>

                </p>

                <?php get_search_form(); ?>

            <?php endif; ?>

        <?php endif; ?>

    </div>

</main>

<?php get_footer(); ?>