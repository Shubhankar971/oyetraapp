<?php
/**
 * Template Name: Admissions Page
 */
get_header();
?>

<!-- ADMISSIONS HERO -->
<section class="admissions-hero">
    <div class="overlay">
        <div class="container">
            <h1>Admissions</h1>
            <p>Join EPIC Model College – Shaping Future Leaders</p>
        </div>
    </div>
</section>

<!-- ADMISSIONS INTRO -->
<section class="admissions-intro container">
    <h2>Admission Process</h2>
    <p>
        EPIC Model College welcomes applications from students who are eager
        to grow academically and personally in a supportive learning environment.
    </p>
</section>

<!-- ADMISSION STEPS -->
<section class="admission-steps">
    <div class="container grid-3">
        <div class="step-card">
            <span>01</span>
            <h3>Submit Inquiry</h3>
            <p>Fill out the admission inquiry form with accurate details.</p>
        </div>

        <div class="step-card">
            <span>02</span>
            <h3>Campus Visit</h3>
            <p>Visit our campus to experience our facilities and environment.</p>
        </div>

        <div class="step-card">
            <span>03</span>
            <h3>Confirm Admission</h3>
            <p>Complete documentation and confirm seat allocation.</p>
        </div>
    </div>
</section>

<!-- ELIGIBILITY -->
<section class="eligibility container">
    <h2>Eligibility Criteria</h2>
    <ul>
        <li>Pre-Primary: Minimum age as per education board norms</li>
        <li>Primary & Secondary: Academic assessment may be required</li>
        <li>Transfer students must provide previous school records</li>
    </ul>
</section>

<!-- ADMISSION FORM -->
<section class="admission-form-section">
    <div class="container">
        <h2>Admission Inquiry Form</h2>
        <p>Please fill out the form below. Our admissions team will contact you.</p>

        <?php
        // Replace shortcode with Contact Form 7 / WPForms / Gravity Forms
        echo do_shortcode('[contact-form-7 id="123" title="Admissions Form"]');
        ?>
    </div>
</section>

<?php get_footer(); ?>
