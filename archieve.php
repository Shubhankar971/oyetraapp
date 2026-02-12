<?php get_header(); ?>

<section class="archive-hero">
    <div class="container">
        <h1 class="archive-title">
            <?php the_archive_title(); ?>
        </h1>
        <p class="archive-description">
            <?php the_archive_description(); ?>
        </p>
    </div>
</section>

<section class="archive-content">
    <div class="container">

        <?php if ( have_posts() ) : ?>

            <div class="archive-grid">

                <?php while ( have_posts() ) : the_post(); ?>

                    <article class="archive-card">

                        <a href="<?php the_permalink(); ?>" class="archive-thumbnail">
                            <?php if ( has_post_thumbnail() ) : ?>
                                <?php the_post_thumbnail('medium_large'); ?>
                            <?php else : ?>
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/default.jpg" alt="EPIC Model College">
                            <?php endif; ?>
                        </a>

                        <div class="archive-card-content">
                            <h2 class="archive-card-title">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_title(); ?>
                                </a>
                            </h2>

                            <p class="archive-meta">
                                <?php echo get_the_date(); ?> |
                                <?php the_author(); ?>
                            </p>

                            <p class="archive-excerpt">
                                <?php echo wp_trim_words( get_the_excerpt(), 20 ); ?>
                            </p>

                            <a href="<?php the_permalink(); ?>" class="read-more">
                                Read More →
                            </a>
                        </div>

                    </article>

                <?php endwhile; ?>

            </div>

            <div class="pagination">
                <?php the_posts_pagination(); ?>
            </div>

        <?php else : ?>

            <p>No posts found.</p>

        <?php endif; ?>

    </div>
</section>

<?php get_footer(); ?>
