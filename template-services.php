<?php 
// Template name: Services Page
get_header();

?>

<style>
    
  .page-hero { background: linear-gradient(135deg, var(--blue-dark) 0%, var(--blue) 100%); padding: 56px 0; position: relative; overflow: hidden; }
  .page-hero-title { font-family: var(--font-display); font-size: clamp(30px, 4.5vw, 46px); font-weight: 700; color: white; margin-bottom: 10px; }
  .page-hero-breadcrumb { font-size: 13px; color: rgba(255,255,255,0.65); }
  .page-hero-breadcrumb a { color: rgba(255,255,255,0.8); text-decoration: none; }
  .page-hero-breadcrumb a:hover { color: white; }
</style>


<section class="page-hero">
    <div class="container">
        <div class="page-hero-breadcrumb mb-2"><a href="">Home</a> / Services</div>
        <h1 class="page-hero-title">Our Services</h1>
       
    </div>
</section>

<section class="services-section">
  <div class="container">
   <div class="row mb-5">

    <div class="col-lg-7" data-aos="fade-right">

        <div class="section-label">
            <?php echo esc_html(
                get_theme_mod(
                    'services_section_label',
                    'Our Services'
                )
            ); ?>
        </div>

        <h2 class="section-title">
            <?php echo wp_kses_post(
                get_theme_mod(
                    'services_section_title',
                    'Everything You Need for<br>Medical Travel to China'
                )
            ); ?>
        </h2>

    </div>

    <div class="col-lg-5"
         data-aos="fade-left">

        <p class="section-desc mb-4">
            <?php echo wp_kses_post(
                get_theme_mod(
                    'services_section_description',
                    'From first consultation to post-treatment recovery, we handle every detail of your medical journey.'
                )
            ); ?>
        </p>


    </div>

</div>

    <div class="row g-4">
      <!-- Service cards -->
              <?php

$services = new WP_Query(array(
    'post_type'      => 'service',
    'posts_per_page' => 6,
    'post_status'    => 'publish'
));

if($services->have_posts()) :

while($services->have_posts()) :
$services->the_post();

$icon       = get_post_meta(get_the_ID(),'service_icon',true);
$short_desc = get_post_meta(get_the_ID(),'service_short_desc',true);
$btn_text   = get_post_meta(get_the_ID(),'service_btn_text',true);
$btn_link   = get_post_meta(get_the_ID(),'service_btn_link',true);
?>


      <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="60">



<div class="service-card">

  <?php

$icon  = get_post_meta(get_the_ID(), 'service_icon', true);
$image = get_post_meta(get_the_ID(), 'service_image', true);

?>

<div class="service-icon-wrap" style="background:#FEF2F2;">

    <?php if(!empty($image)) : ?>

        <img
            src="<?php echo esc_url($image); ?>"
            alt="<?php the_title_attribute(); ?>"
            style="width:60px;height:60px;object-fit:contain;">

    <?php elseif(!empty($icon)) : ?>

        <?php
        // Bootstrap Icon
        if(strpos($icon, 'bi ') !== false || strpos($icon, 'bi-') !== false) :
        ?>

            <i class="<?php echo esc_attr($icon); ?>"
               style="font-size:26px;"></i>

        <?php else : ?>

            <span style="font-size:26px;">
                <?php echo esc_html($icon); ?>
            </span>

        <?php endif; ?>

    <?php else : ?>

        <i class="bi bi-heart-pulse-fill"
           style="font-size:26px;"></i>

    <?php endif; ?>

</div>

    <h3><?php the_title(); ?></h3>

    <p>
        <?php echo esc_html($short_desc); ?>
    </p>

    <a href="<?php echo esc_url($btn_link); ?>"
       class="service-link">

        <?php echo esc_html($btn_text ?: 'Learn More'); ?>

        <i class="bi bi-arrow-right"></i>

    </a>

</div>


</div>

<?php
endwhile;
wp_reset_postdata();
endif;
?>

      </div>


    </div>

    <div class="text-center mt-5" data-aos="fade-up">

    <?php if(get_theme_mod('services_view_all_btn_text')) : ?>

        <a href="<?php echo esc_url(get_theme_mod('services_view_all_btn_url', '/services')); ?>"
           class="btn btn-outline-primary px-4 py-2"
           style="border-color: var(--blue); color: var(--blue); border-radius: 8px; font-weight: 600;">

            <?php echo esc_html(
                get_theme_mod(
                    'services_view_all_btn_text',
                    'View All Services'
                )
            ); ?>

            <i class="bi bi-arrow-right ms-2"></i>

        </a>

    <?php endif; ?>

</div>

    </div>
  </div>
</section>





























<?php get_footer(); ?>


<?php wp_footer(); ?>