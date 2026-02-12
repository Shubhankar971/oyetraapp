<?php get_header(); ?>

<section class="blog-hero">
    <div class="container">
        <h1>
            <?php
            if ( is_home() && ! is_front_page() ) {
                single_post_title();
            } else {
                echo "News & Updates";
            }
            ?>
        </h1>
        <p>Stay updated with the latest announcements and events.</p>
    </div>
</section>

<section class="blog-content">
    <div class="container">

        <?php if ( have_posts() ) : ?>

            <div class="blog-grid">

                <?php while ( have_posts() ) : the_post(); ?>

                    <article class="blog-card">

                        <a href="<?php the_permalink(); ?>" class="blog-image">
                            <?php if ( has_post_thumbnail() ) : ?>
                                <?php the_post_thumbnail( 'epic-card' ); ?>
                            <?php else : ?>
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/default.jpg" alt="EPIC Model College">
                            <?php endif; ?>
                        </a>

                        <div class="blog-card-content">
                            <span class="blog-date">
                                <?php echo get_the_date(); ?>
                            </span>

                            <h2 class="blog-title">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_title(); ?>
                                </a>
                            </h2>

                            <p class="blog-excerpt">
                                <?php echo wp_trim_words( get_the_excerpt(), 20 ); ?>
                            </p>

                            <a href="<?php the_permalink(); ?>" class="read-more">
                                Read More →
                            </a>
                        </div>

                    </article>

                <?php endwhile; ?>

            </div>

            <!-- Pagination -->
            <div class="pagination">
                <?php the_posts_pagination( array(
                    'mid_size'  => 2,
                    'prev_text' => '← Previous',
                    'next_text' => 'Next →',
                ) ); ?>
            </div>

        <?php else : ?>

            <div class="no-posts">
                <h3>No updates available at the moment.</h3>
                <p>Please check back later.</p>
            </div>

        <?php endif; ?>

    </div>
</section>

<?php get_footer(); ?>
