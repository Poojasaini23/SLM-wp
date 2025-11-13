<?php get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

        <div class="single-page">
            <div class="container">
                <div class="row">
                    <div class="col-12 single-page-content">
                        <h2><?php the_title(); ?></h2>
                        <?php the_content(); ?>
                    </div>
                </div>
            </div>
        </div>



<?php endwhile;
endif; ?>
<?php get_footer() ?>