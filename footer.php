<footer class="site-footer">
    <div class="container footer-grid">

        <div class="footer-col">
            <h3>EPIC Model College</h3>
            <p>Building Future Leaders with Excellence and Integrity.</p>
        </div>

        <div class="footer-col">
            <?php
            if ( is_active_sidebar( 'footer-1' ) ) {
                dynamic_sidebar( 'footer-1' );
            }
            ?>
        </div>

        <div class="footer-col">
            <?php
            if ( is_active_sidebar( 'footer-2' ) ) {
                dynamic_sidebar( 'footer-2' );
            }
            ?>
        </div>

    </div>

    <div class="footer-bottom">
        <p>
            © <?php echo date("Y"); ?> EPIC Model College.
            All Rights Reserved.
        </p>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
