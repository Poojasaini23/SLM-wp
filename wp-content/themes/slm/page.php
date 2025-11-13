<?php
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

        <div class="single-page">
            <div class="container">
                <div class="row">
                    <div class="col-12 single-page-content">
                        <?php the_content(); ?>
                    </div>
                </div>
            </div>

            <div class="full-image">
                <?php the_post_thumbnail(); ?>
            </div>

            <div class="single-page-schedule-section">
                <div class="container">
                    <div class="row single-page-schedule-description">
                        <div class="col-md-7 single-page-schedule-section-left">
                            <h2><?php the_field("default_page_title"); ?></h2>
                        </div>
                        <div class="col-md-5 single-page-schedule-section-right">
                            <?php
                            $link = get_field('default_page_button');
                            if ($link) :
                                $link_url = $link['url'];
                                $link_title = $link['title'];
                                $link_target = $link['target'] ? $link['target'] : '_self';
                            ?>
                                <div class="header-button header-buttons">
                                    <a class="header-btn" href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>">
                                        <?php echo esc_html($link_title); ?>
                                        <i class="bi bi-arrow-up-right"></i>
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

        </div>

<?php endwhile;
endif; ?>
<?php get_footer() ?>