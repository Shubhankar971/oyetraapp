<?php get_header(); ?>

<!-- HERO SECTION -->
<section class="hero-section">
    <div class="hero-overlay">
        <div class="container hero-content">
            <h1>Building Future Leaders with Excellence</h1>
            <p>Admissions Opening Soon | Academic Year 2026</p>
            <div class="hero-buttons">
                <a href="<?php echo site_url('/admissions'); ?>" class="btn-primary">Apply Now</a>
                <a href="<?php echo site_url('/contact'); ?>" class="btn-secondary">Schedule Visit</a>
            </div>
        </div>
    </div>
</section>

<!-- ABOUT SECTION -->
<section class="about-section container">
    <div class="about-grid">
        <div class="about-image">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/principal.jpg" alt="Principal">
        </div>
        <div class="about-content">
            <h2>Welcome to EPIC Model College</h2>
            <p>
                EPIC Model College is committed to nurturing young minds through
                academic excellence, innovation, and strong moral values.
            </p>
            <a href="<?php echo site_url('/about'); ?>" class="btn-primary">Read More</a>
        </div>
    </div>
</section>

<!-- ACADEMICS SECTION -->
<section class="academics-section">
    <div class="container">
        <h2 class="section-title">Our Academics</h2>
        <div class="grid-4">
            <div class="card">Pre-Primary</div>
            <div class="card">Primary School</div>
            <div class="card">Secondary School</div>
            <div class="card">Higher Secondary</div>
        </div>
    </div>
</section>

<!-- WHY CHOOSE US -->
<section class="why-section">
    <div class="container">
        <h2 class="section-title">Why Choose EPIC Model College</h2>
        <div class="grid-3">
            <div class="card">Modern Infrastructure</div>
            <div class="card">Qualified Faculty</div>
            <div class="card">Smart Classrooms</div>
            <div class="card">Safe & Secure Campus</div>
            <div class="card">Holistic Development</div>
            <div class="card">Digital Learning</div>
        </div>
    </div>
</section>

<!-- NEWS SECTION -->
<section class="news-section container">
    <h2 class="section-title">Latest News & Events</h2>

    <div class="grid-3">
        <?php
        $news_query = new WP_Query(array(
            'post_type' => 'post',
            'posts_per_page' => 3
        ));

        if ($news_query->have_posts()) :
            while ($news_query->have_posts()) : $news_query->the_post(); ?>
                
                <div class="news-card">
                    <a href="<?php the_permalink(); ?>">
                        <?php if (has_post_thumbnail()) {
                            the_post_thumbnail('medium');
                        } ?>
                        <h3><?php the_title(); ?></h3>
                        <p><?php echo wp_trim_words(get_the_excerpt(), 15); ?></p>
                    </a>
                </div>

        <?php endwhile;
            wp_reset_postdata();
        endif;
        ?>
    </div>
</section>

<!-- CONTACT SECTION -->
<section class="contact-section">
    <div class="container">
        <h2 class="section-title">Contact Us</h2>
        <p>Visit our campus or send us your inquiry today.</p>
        <a href="<?php echo site_url('/contact'); ?>" class="btn-primary">Get in Touch</a>
    </div>
</section>

<?php get_footer(); ?>
