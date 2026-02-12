<?php
/**
 * Template Name: Gallery Page
 */
get_header();
?>

<!-- GALLERY HERO -->
<section class="gallery-hero">
    <div class="container">
        <h1>Campus Gallery</h1>
        <p>Explore life at EPIC Model College</p>
    </div>
</section>

<!-- GALLERY GRID -->
<section class="gallery-section">
    <div class="container">
        <div class="gallery-grid">

            <?php
            /**
             * Option 1 (Simple): Static images from theme folder
             * Replace images with consultant-provided assets
             */
            $gallery_images = array(
                'gallery1.jpg',
                'gallery2.jpg',
                'gallery3.jpg',
                'gallery4.jpg',
                'gallery5.jpg',
                'gallery6.jpg',
            );

            foreach ( $gallery_images as $image ) : ?>
                <div class="gallery-item">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/<?php echo $image; ?>" alt="EPIC Model College Gallery">
                </div>
            <?php endforeach; ?>

        </div>
    </div>
</section>

<?php get_footer(); ?>
