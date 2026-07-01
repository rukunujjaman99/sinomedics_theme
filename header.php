<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>
<?php wp_title('|', true, 'right'); ?>
<?php bloginfo('name'); ?>
</title>


<!-- Fonts -->
<?php wp_head(); ?>


</head>
<body>

<!-- TOP BAR -->
<div class="topbar">
    <div class="container">

        <div class="d-flex justify-content-between align-items-center">

            <div class="d-flex gap-3">

                <?php if(get_theme_mod('topbar_phone')) : ?>
                    <a href="tel:<?php echo esc_attr(get_theme_mod('topbar_phone')); ?>">
                        <i class="bi bi-telephone-fill me-1"></i>
                        <?php echo esc_html(get_theme_mod('topbar_phone')); ?>
                    </a>
                <?php endif; ?>

                <?php if(get_theme_mod('topbar_email')) : ?>
                    <a href="mailto:<?php echo esc_attr(get_theme_mod('topbar_email')); ?>">
                        <i class="bi bi-envelope-fill me-1"></i>
                        <?php echo esc_html(get_theme_mod('topbar_email')); ?>
                    </a>
                <?php endif; ?>

                <?php if(get_theme_mod('topbar_location_text')) : ?>
                    <a href="<?php echo esc_url(get_theme_mod('topbar_location_url')); ?>" target="_blank">
                        <i class="bi bi-geo-alt-fill me-1"></i>
                        <?php echo esc_html(get_theme_mod('topbar_location_text')); ?>
                    </a>
                <?php endif; ?>

            </div>

            <div class="d-flex gap-3">

                <?php if(get_theme_mod('topbar_whatsapp_url')) : ?>
                    <a href="<?php echo esc_url(get_theme_mod('topbar_whatsapp_url')); ?>" target="_blank">
                        <i class="bi bi-whatsapp me-1"></i>
                        WhatsApp
                    </a>
                <?php endif; ?>

                <?php if(get_theme_mod('topbar_facebook_url')) : ?>
                    <a href="<?php echo esc_url(get_theme_mod('topbar_facebook_url')); ?>" target="_blank">
                        <i class="bi bi-facebook me-1"></i>
                        Facebook
                    </a>
                <?php endif; ?>

                <?php if(get_theme_mod('topbar_instagram_url')) : ?>
                    <a href="<?php echo esc_url(get_theme_mod('topbar_instagram_url')); ?>" target="_blank">
                        <i class="bi bi-instagram me-1"></i>
                        Instagram
                    </a>
                <?php endif; ?>
                   <?php if(get_theme_mod('topbar_youtube_url')) : ?>
                    <a href="<?php echo esc_url(get_theme_mod('topbar_youtube_url')); ?>" target="_blank">
                        <i class="bi bi-youtube me-1"></i>
                        YouTube
                    </a>
                <?php endif; ?>

            </div>

        </div>

    </div>
</div>

<!-- NAVBAR -->
<nav class="navbar-main">
    <div class="container">

        <div class="d-flex align-items-center justify-content-between w-100 navbar-brand-wrap">

            <!-- Logo -->
         <a href="<?php echo esc_url(home_url('/')); ?>" class="brand-logo">

    <?php if (has_custom_logo()) : ?>
        
        <?php the_custom_logo(); ?>

    <?php else : ?>

        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/sinomedics.webp"
             alt="<?php bloginfo('name'); ?>"
             class="img-fluid"
             style="max-width:150px; height:50px;">

    <?php endif; ?>

</a>

            <!-- Desktop Menu -->
          <div class="d-none d-lg-flex align-items-center">

    <?php

    wp_nav_menu(array(

        'theme_location' => 'primary_menu',

        'container'      => false,

        'menu_class'     => 'navbar-nav d-flex flex-row align-items-center gap-1',

        'fallback_cb'    => false,

    ));

    ?>

</div>

            <!-- Desktop CTA -->
           <div class="d-none d-lg-flex">

    <a href="<?php echo esc_url(
        get_theme_mod(
            'header_cta_url',
            '/appointment'
        )
    ); ?>"
       class="btn-nav-cta">

        <i class="<?php echo esc_attr(
            get_theme_mod(
                'header_cta_icon',
                'bi bi-calendar2-check'
            )
        ); ?> me-1"></i>

        <?php echo esc_html(
            get_theme_mod(
                'header_cta_text',
                'Book Appointment'
            )
        ); ?>

    </a>

</div>

            <!-- Mobile Toggle -->
            <button class="mobile-menu-btn d-lg-none"
                    data-bs-toggle="offcanvas"
                    data-bs-target="#mobileMenu">
                <i class="bi bi-list"></i>
            </button>

        </div>

    </div>
</nav>
<div class="offcanvas offcanvas-end"
     tabindex="-1"
     id="mobileMenu">

    <div class="offcanvas-header">
        <h5 class="offcanvas-title">
            SinoMedics
        </h5>

        <button type="button"
                class="btn-close"
                data-bs-dismiss="offcanvas">
        </button>
    </div>

    <div class="offcanvas-body">

        <div class="mobile-nav">

            <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
            <a href="<?php echo esc_url(home_url('/hospitals')); ?>">Hospitals</a>
            <a href="<?php echo esc_url(home_url('/doctors')); ?>">Doctors</a>
            <a href="<?php echo esc_url(home_url('/services')); ?>">Services</a>
            <a href="<?php echo esc_url(home_url('/diseases')); ?>">Treatments</a>
            <a href="<?php echo esc_url(home_url('/blog')); ?>">Blog</a>
            <a href="<?php echo esc_url(home_url('/contact')); ?>">Contact</a>

            <hr>
              <a href="<?php echo esc_url(
        get_theme_mod(
            'header_cta_url',
            '/appointment'
        )
    ); ?>"
       class="btn-nav-cta d-block text-center">

        <i class="<?php echo esc_attr(
            get_theme_mod(
                'header_cta_icon',
                'bi bi-calendar2-check'
            )
        ); ?> me-1"></i>

        <?php echo esc_html(
            get_theme_mod(
                'header_cta_text',
                'Book Appointment'
            )
        ); ?>

    </a>

           

        </div>

    </div>
</div>