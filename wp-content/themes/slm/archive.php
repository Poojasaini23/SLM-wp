<?php get_header(); ?>

<main role="main">
    <!-- section -->
    <section>

        <div class="container">
            <div class="row portfolio-header-section">
                <div class="col-md-3 portfolio-header-section-left">
                    <h1><?php the_field("portfolio_page_title", "option"); ?></h1>
                </div>
                <div class="col-md-9 portfolio-header-section-right">
                    <?php the_field("portfolio_page_content", "option"); ?>
                </div>
            </div>
        </div>
        <hr>
        <div class="container">
            <div class="blog-header-section">
                <?php
                $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
                $args = array(
                    'post_type' => 'portfolio',
                    'order' => 'ASC',
                    'paged' => $paged,
                    'orderby' => 'ID',
                );

                $the_query = new WP_Query($args);
                if ($the_query->have_posts()) {
                    while ($the_query->have_posts()) {
                        $the_query->the_post(); ?>
                        <div class="row portfolio-post-section">
                            <div class="col-md-6 portfolio-post-section-left">
                                <?php if (has_post_thumbnail()) : // Check if thumbnail exists 
                                ?>
                                    <a href="<?php the_permalink(); ?>" title="<?php the_title(); ?>">
                                        <?php the_post_thumbnail(); // Declare pixel size you need inside the array 
                                        ?>
                                    </a>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-6 portfolio-post-section-right">
                                <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                                    <!-- post title -->
                                    <div class="text_box white_container">
                                        <a href="<?php the_permalink(); ?>" title="<?php the_title(); ?>">
                                            <h3><?php the_title(); ?></h3>
                                        </a>
                                        <p class="black">
                                            <?php
                                            $content = get_the_content();
                                            // $content = strip_tags($content);
                                            // echo substr($content, 0, 180);
                                            echo $content;
                                            ?>
                                        </p>
                                    </div>
                                    <!-- /post title -->
                                </article>
                                <!-- /article -->

                            </div>
                        </div>
                <?php
                    }
                } else {
                    // no posts found
                }
                /* Restore original Post Data */
                wp_reset_postdata(); ?>
            </div>

            <?php
            global $the_query;
            if ($the_query->max_num_pages > 1) {
                get_template_part('pagination');
            }
            ?>
            <?php // get_template_part('pagination'); 
            ?>

        </div>
    </section>
    <!-- /section -->
</main>

<?php get_footer(); ?>