<?php get_header(); ?>

<section class="single-hero">
    <div class="container">
        <h1><?php the_title(); ?></h1>
        <p class="single-meta">
            <?php echo get_the_date(); ?> | <?php the_author(); ?>
        </p>
    </div>
</section>

<section class="single-content">
    <div class="container">

        <?php
        if ( have_posts() ) :
            while ( have_posts() ) : the_post();

                if ( has_post_thumbnail() ) {
                    the_post_thumbnail('large');
                }

                the_content();

            endwhile;
        endif;
        ?>

    </div>
</section>

<?php get_footer(); ?>
