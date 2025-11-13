<!-- footer -->
<?php wp_footer(); ?>
<footer>
    <div class="container">
        <div class="row">
            <div class="col-md-3 footer-logo-section footer-section">
                <a class="footer-navbar-brand" href="<?php echo get_home_url(); ?>">
                    <img src="<?php the_field("footer_logo", "options"); ?>" alt="" />
                </a>
            </div>
            <div class="col-md-3 footer-office-section footer-section">
                <h2><?php the_field("footer_title_1", "options"); ?></h2>

                <?php
                $telenumber = get_field('footer_phone_number', "option");
                if (!empty($telenumber)) : ?>
                    <div class="footer-number footer-address">
                        <img src="<?php the_field("footer_phone_number_icon", "option") ?>" alt="">
                        <a href="tel:<?php echo $telenumber; ?>"><?php echo $telenumber; ?></a>
                    </div>
                <?php endif; ?>
                <?php
                $mail = get_field('footer_mail', "option");
                if (!empty($mail)) : ?>
                    <div class="footer-mail footer-address">
                        <img src="<?php the_field("footer_mail_icon", "option") ?>" alt="">
                        <a href="mailto:<?php echo $mail; ?>"><?php echo $mail; ?></a>
                    </div>
                <?php endif; ?>
                <?php
                $address = get_field('footer_address', "option");
                if (!empty($address)) : ?>
                    <div class="footer-add footer-address">
                        <img src="<?php the_field("footer_address_icon", "option") ?>" alt="">
                        <span><?php echo $address; ?></span>
                    </div>
                <?php endif; ?>

            </div>
            <div class="col-md-3 footer-menu-section footer-section">
                <h2><?php the_field("footer_title_2", "options"); ?></h2>
                <?php
                $defaults = array(
                    'menu' => 'footer menu',
                    'menu_class' => 'nav navbar-nav'
                );
                wp_nav_menu($defaults);
                ?>
            </div>
            <div class="col-md-3 footer-links-section footer-section">
                <h2><?php the_field("footer_title_3", "options"); ?></h2>
                <div class="socia-site-icons row mx-0">
                    <?php $Case = get_field('social_media_repeater', "options");
                    if (is_array($Case)) {
                        foreach ($Case as $Case_list) {
                    ?>
                            <div class="social-icon-app">
                                <a target="_blank" href="<?php echo $Case_list['social_media_repeater_link']; ?>">
                                    <?php echo $Case_list['social_media_repeater_icons']; ?>
                                </a>
                            </div>
                    <?php
                        }
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>

    <div class="footer-bottom-image">
        <img src="<?php the_field("footer_background_image", "option"); ?>" alt="">
    </div>
</footer>
</body>

</html>