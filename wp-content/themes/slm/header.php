<!doctype html>
<html <?php language_attributes(); ?> class="no-js">

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <title><?php wp_title(''); ?><?php if (wp_title('', false)) {
                                        echo ' :';
                                    } ?> <?php bloginfo('name'); ?></title>

    <link href="//www.google-analytics.com" rel="dns-prefetch">
    <link rel="shortcut icon" href="<?php echo $logo_image = get_field('favicon_ico', 'option'); ?>">
    <link rel="shortcut icon" href="<?php echo $logo_image = get_field('favicon_png', 'option'); ?>">

    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <meta name="description" content="<?php bloginfo('description'); ?>">
    <meta name="theme-color" content="#db6237">
    <meta name="format-detection" content="telephone=no">

    <script type="text/javascript" src="<?php bloginfo('template_url'); ?>/js/wow.min.js"></script>
    <script>
        new WOW().init({
            mobile: false
        });
    </script>
    <link rel="stylesheet" type="text/css" href="<?php bloginfo('template_directory'); ?>/css/animate.css" />
    <link rel="stylesheet" type="text/css" href="<?php bloginfo('template_directory'); ?>/css/bootstrap.min.css" />
    <link rel="stylesheet" type="text/css" href="<?php bloginfo('template_directory'); ?>/css/slick.css" />
    <link rel="stylesheet" type="text/css" href="<?php bloginfo('template_directory'); ?>/css/slick-theme.css" />
    <link rel="stylesheet" type="text/css" href="<?php bloginfo('template_directory'); ?>/css/style.css?v=1.2" />

    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.1/css/all.css" integrity="sha384-50oBUHEmvpQ+1lW4y57PTFmhCaXp0ML5d60M1M7uH2+nqUivzIebhndOJK28anvf" crossorigin="anonymous">

    <link href="https://fonts.googleapis.com/css?family=Roboto:100,100i,300,300i,400,400i,500,500i,700,700i&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <?php wp_head(); ?>

    <style>
        <?php echo  get_field('css_text_area', 'option'); ?>
    </style>
</head>

<body <?php body_class(); ?>>
    <a id="back-to-top" class="" href="#"><i class="fa fa-angle-up"></i></a>
    <header>
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <nav class="navbar navbar-expand-lg navbar-light">
                        <a class="navbar-brand mr-auto rotate " href="<?php echo get_home_url(); ?>">
                            <img src="<?php the_field("header_logo", "options"); ?>" alt="" />
                        </a>
                        <input type="checkbox" id="toggle" style="display:none;">
                        <label class="toggle-btn toggle-btn__cross" for="toggle">

                            <div class="cross-btn-image">
                                <div class="bar"></div>
                                <div class="bar"></div>
                                <div class="bar"></div>
                            </div>
                        </label>
                        <div class="navbar-collapse collapse " id="navbarMobile">
                            <div class="navbar_content">
                                <div class="menu-logo">
                                    <a href="<?php echo get_home_url(); ?>">
                                        <img src="<?php the_field("header_menu_logo", "options"); ?>" alt="" />
                                    </a>
                                </div>
                                <?php
                                $defaults = array(
                                    'menu' => 'header menu',
                                    'menu_class' => 'nav navbar-nav'
                                );
                                wp_nav_menu($defaults);
                                ?>
                            </div>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </header>




    <?php $option = get_field("choose_button");
    if ($option == "Image") {
        $header_banner = get_field('header_background_image');
        if ($header_banner == "" || $header_banner == null || $header_banner == false) {
            $header_banner = get_field('sub_header_image', "option");
        }
    ?>
        <div class="header-banner" style="background-image: url('<?php the_field("header_background_image"); ?>;')">
            <img src="<?php the_field("header_background_image"); ?>" alt="" style="visibility: hidden; width: 100%;">
            <div class="header-banner-description">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-10">
                            <h1><?php the_field("header_title"); ?></h1>
                        </div>
                    </div>
                </div>
            </div>
            <div class="home-page-bg"></div>
        </div>
    <?php } ?>
    <?php
    if ($option == "Video") { ?>
        <div class="video-header-video" style="background-image:url('<?php the_field('sub_header_image', "option"); ?>');">
            <video autoplay muted loop playsinline preload="auto" id="myVideo">
                <source src="<?php the_field("header_background_video"); ?>" type="video/mp4">
            </video>

            <div class="header-banner-description">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-10">
                            <h1><?php the_field("header_title"); ?></h1>
                        </div>
                    </div>
                </div>
            </div>
            <div class="home-page-bg"></div>
        </div>
    <?php }
    if ($option == "Hide") { ?>
    <?php } ?>