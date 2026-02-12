<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

<?php wp_body_open(); ?>

<header class="site-header">

    <div class="container header-inner">

        <!-- Logo -->
        <div class="site-branding">
            <?php 
            if ( has_custom_logo() ) {
                the_custom_logo();
            } else { ?>
                <a href="<?php echo esc_url( home_url('/') ); ?>" class="site-title">
                    <?php bloginfo('name'); ?>
                </a>
            <?php } ?>
        </div>

        <!-- Navigation -->
        <nav class="main-navigation">
            <?php
            wp_nav_menu( array(
                'theme_location' => 'primary',
                'container'      => false,
                'menu_class'     => 'nav-menu',
                'fallback_cb'    => false
            ) );
            ?>
        </nav>

        <!-- Mobile Menu Toggle -->
        <div class="mobile-toggle" onclick="toggleMenu()">
            <span></span>
            <span></span>
            <span></span>
        </div>

    </div>

</header>

<script>
function toggleMenu() {
    document.querySelector('.main-navigation').classList.toggle('active');
}
</script>
