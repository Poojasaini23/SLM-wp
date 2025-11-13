<?php /* Template Name: Home page */
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

        <div class="index-section-1">
            <div class="container">
                <div class="row">
                    <?php if (have_rows('section_1_repeater')) : ?>
                        <?php while (have_rows('section_1_repeater')) : the_row(); ?>
                            <div class="col-md-4 col-sm-6 index-section-1-description">
                                <div class="index-section-1-desc">
                                    <div class="index-section-1-title">
                                        <img src="<?php the_sub_field("section_1_repeater_icon"); ?>" alt="">
                                        <h2><?php the_sub_field("section_1_repeater_title"); ?></h2>
                                    </div>
                                    <?php the_sub_field("section_1_repeater_content"); ?>
                                    <div class="index-section-1-arrow">
                                        <a href="<?php the_sub_field("section_1_repeater_url"); ?>">
                                            <img src="<?php the_sub_field("section_1_repeater_arrow"); ?>" alt="">
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>


        <div class="index-section-2">
            <div class="container">
                <div class="row">
                    <div class="col-md-6 index-section-2-left">
                        <div class="index-section-2-left-title">
                            <?php the_field("what_we_offer_title"); ?>
                        </div>
                        <h2><?php the_field("what_we_offer_heading"); ?></h2>
                        <?php the_field("what_we_offer_content"); ?>
                        <?php
                        $link = get_field('what_we_offer_button');
                        if ($link) :
                            $link_url = $link['url'];
                            $link_title = $link['title'];
                            $link_target = $link['target'] ? $link['target'] : '_self';
                        ?>
                            <div class="header-button">
                                <a class="header-btn" href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>">
                                    <?php echo esc_html($link_title); ?>
                                    <i class="bi bi-arrow-up-right"></i>
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-6 index-section-2-right">
                        <?php
                        $alt_text = get_field('what_we_offer_image');

                        if (!empty($alt_text)) : ?>
                            <img src="<?php echo esc_url($alt_text['url']); ?>" title="<?php echo esc_attr($alt_text['title']); ?>" alt="<?php echo esc_attr($alt_text['caption']); ?>" />
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>




<?php endwhile;
endif; ?>
<?php get_footer() ?>