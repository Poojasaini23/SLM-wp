<?php /* Template Name: Contact Us */
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

        <div class="contact-us-page single-page">
            <div class="container">
                <div class="row contact-us-content">
                    <div class="col-md-6 contact-us-content-left">
                        <?php the_field("contact_us_content"); ?>
                    </div>
                    <div class="col-md-6 contact-us-content-right">
                        <?php the_content(); ?>
                    </div>
                </div>
            </div>
        </div>


<?php endwhile;
endif; ?>
<?php get_footer() ?>