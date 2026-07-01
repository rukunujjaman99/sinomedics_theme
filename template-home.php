<?php 
// Template Name: Home Page
get_header();


?>

<style>
      
    .doctor-avatar-placeholder img{
          width: 120px;
     height: 120px;
    border-radius: 50%;

    display: flex;
    align-items: center;
    justify-content: center;
    margin: 35px  14px !important;
  
  }
  
  .testimonial-section{
padding:40px 0;

}

.testimonialSwiper{
padding:20px 10px 60px;
}

.testimonial-card{
background:#fff;
border-radius:24px;
padding:35px;
height:100%;
box-shadow:0 15px 40px rgba(0,0,0,.08);
position:relative;
transition:.4s;
}

.testimonial-card:hover{
transform:translateY(-8px);
}

.testimonial-quote{
font-size:80px;
line-height:1;
color:#E91D26;
opacity:.15;
position:absolute;
top:10px;
right:20px;
}

.testimonial-stars{
font-size:20px;
color:#FFC107;
margin-bottom:20px;
}

.testimonial-text{
font-size:15px;
line-height:1.8;
margin-bottom:25px;
}

.testimonial-author{
display:flex;
align-items:center;
gap:15px;
}

.testimonial-avatar{
width:55px;
height:55px;
border-radius:50%;
background:#214081;
color:#fff;
display:flex;
align-items:center;
justify-content:center;
font-weight:700;
}

.testimonial-name{
font-weight:700;
}

.testimonial-meta{
font-size:13px;
color:#777;
}

.swiper-button-next,
.swiper-button-prev{
color:#214081;
}

.swiper-pagination-bullet-active{
background:#E91D26;
}
</style>

<!-- HERO SECTION -->
<section class="hero-section" id="hero">
  <!-- Background slides (would be dynamic via Swiper in production) -->
  <div class="hero-slide" style="background-image: linear-gradient(135deg, #162C60 0%, #214081 60%, #2B5199 100%); opacity: 1;"></div>

  <div class="container hero-content">
    <div class="row align-items-center g-5">
     
<div class="col-lg-8" data-aos="fade-right" data-aos-duration="800">

    <div class="hero-badge">
        <span class="dot"></span>
        <?php echo esc_html(get_theme_mod('hero_badge_text')); ?>
    </div>

    <h1 class="hero-title">

        <?php echo esc_html(get_theme_mod('hero_title_line1')); ?>

        <span class="accent">
            <?php echo esc_html(get_theme_mod('hero_title_accent')); ?>
        </span>

        <br>

        <?php echo esc_html(get_theme_mod('hero_title_line2')); ?>

    </h1>

    <p class="hero-subtitle">
        <?php echo wp_kses_post(get_theme_mod('hero_description')); ?>
    </p>

    <div class="hero-actions">

        <a href="<?php echo esc_url(get_theme_mod('hero_btn1_url')); ?>" class="btn-hero-primary">
            <i class="bi bi-calendar2-check"></i>
            <?php echo esc_html(get_theme_mod('hero_btn1_text')); ?>
        </a>

        <a href="<?php echo esc_url(get_theme_mod('hero_btn2_url')); ?>" class="btn-hero-secondary">
            <i class="bi bi-building-fill-cross"></i>
            <?php echo esc_html(get_theme_mod('hero_btn2_text')); ?>
        </a>

    </div>

    <div class="hero-stats">

        <?php for($i=1; $i<=4; $i++) : ?>

            <div class="hero-stat-item">

                <div class="hero-stat-num">
                    <?php echo esc_html(get_theme_mod("hero_stat_number_$i")); ?>
                </div>

                <div class="hero-stat-label">
                    <?php echo esc_html(get_theme_mod("hero_stat_label_$i")); ?>
                </div>

            </div>

        <?php endfor; ?>

    </div>

</div>

    <div class="col-lg-4" data-aos="fade-left" data-aos-duration="800" data-aos-delay="200">

    <div class="hero-visual-card inquiry-form-card">

        <div class="card-title mb-4">
            <i class="bi bi-heart-pulse-fill text-danger me-2"></i>
            Request Medical Consultation
        </div>

   <form method="post" class="medical-inquiry-form">


<?php wp_nonce_field(
    'patient_inquiry_action',
    'patient_inquiry_nonce'
); ?>

<input type="hidden"
       name="patient_inquiry_submit"
       value="1">
<!-- Success Message -->

<?php if(isset($_GET['inquiry']) && $_GET['inquiry']=='success'): ?>

<div class="alert alert-success">
    Thank you! Your inquiry has been submitted successfully.
</div>

<?php endif; ?>



<!-- Name -->

<div class="mb-3">

    <!-- <label class="form-label fw-semibold">
        Full Name *
    </label> -->

    <input
        type="text"
        name="name"
        class="form-control custom-input"
        placeholder="Enter your full name"
        required>

</div>

<!-- Phone -->

<div class="mb-3">

    <!-- <label class="form-label fw-semibold">
        Phone Number *
    </label> -->

    <input
        type="tel"
        name="phone"
        class="form-control custom-input"
        placeholder="+8801XXXXXXXXX"
        required>

</div>

<!-- Email -->

<div class="mb-3">

    <!-- <label class="form-label fw-semibold">
        Email Address
    </label> -->

    <input
        type="email"
        name="email"
        class="form-control custom-input"
        placeholder="your@email.com">

</div>

<!-- Medical Details -->

<div class="mb-3">

    <!-- <label class="form-label fw-semibold">
        Medical Details *
    </label> -->

    <textarea
        name="medical_details"
        rows="5"
        class="form-control custom-input"
        placeholder="Describe your disease, diagnosis, treatment requirements, reports, symptoms, etc."
        required></textarea>

</div>

<!-- Submit -->

<button
    type="submit"
    class="btn-submit-medical">

    <i class="bi bi-send-fill me-2"></i>

    Get Free Consultation

</button>


</form>


        <!-- Trust Badges -->
        <div class="hero-trust-badges mt-4">
            <span class="trust-badge-label">Certified</span>
            <span class="trust-badge-item">JCI</span>
            <span class="trust-badge-item">ISO 9001</span>
            <span class="trust-badge-item">NABH</span>
            <span class="trust-badge-item">MOH Bangladesh</span>
        </div>

    </div>

</div>


    </div>
  </div>
</section>

<!-- QUICK INQUIRY BAR -->
<!-- <section style="background: var(--grey-light); padding: 0 0 0;">
  <div class="container">
    <div class="inquiry-bar" data-aos="fade-up" data-aos-duration="600">
      <div class="row align-items-end g-3">
        <div class="col-md-3">
          <label class="form-label">Treatment / Disease</label>
          <input type="text" class="form-control" placeholder="e.g. Cancer, Heart Surgery...">
        </div>
        <div class="col-md-3">
          <label class="form-label">Preferred Hospital</label>
          <select class="form-select">
            <option value="">Select Hospital</option>
            <option>Beijing 301 Hospital</option>
            <option>Shanghai Zhongshan Hospital</option>
            <option>Guangzhou Hospital</option>
          </select>
        </div>
        <div class="col-md-2">
          <label class="form-label">Country</label>
          <select class="form-select">
            <option>Bangladesh</option>
            <option>Pakistan</option>
            <option>Nepal</option>
            <option>Sri Lanka</option>
          </select>
        </div>
        <div class="col-md-2">
          <label class="form-label">Preferred Date</label>
          <input type="date" class="form-control">
        </div>
        <div class="col-md-2">
          <button class="btn-inquiry">
            <i class="bi bi-search me-2"></i>Find Care
          </button>
        </div>
      </div>
    </div>
  </div>
</section> -->

<!-- SERVICES SECTION -->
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

<!-- WHY CHOOSE US -->
<section class="why-section">

    <div class="container">

        <div class="row g-5 align-items-center">

            <div class="col-lg-5" data-aos="fade-right">

                <div class="why-visual">

                    <div style="height:500px;
                                background:linear-gradient(135deg,var(--blue-light) 0%, #C7D9F5 100%);
                                border-radius:24px;
                                display:flex;
                                align-items:center;
                                justify-content:center;">

                        <div style="text-align:center">

                            <div style="margin-bottom:16px;">

                                <?php if(get_theme_mod('why_image')) : ?>

                                    <img src="<?php echo esc_url(get_theme_mod('why_image')); ?>"
                                         alt=""
                                         class="img-fluid">

                                <?php endif; ?>

                            </div>

                            <div style="font-size:17px;
                                        font-weight:600;
                                        color:var(--blue);">

                                <?php echo esc_html(
                                    get_theme_mod(
                                        'why_visual_title',
                                        'Premier Chinese Healthcare'
                                    )
                                ); ?>

                            </div>

                            <div style="font-size:13px;
                                        color:var(--grey);
                                        margin-top:4px;">

                                <?php echo esc_html(
                                    get_theme_mod(
                                        'why_visual_subtitle',
                                        '200+ Accredited Hospitals'
                                    )
                                ); ?>

                            </div>

                        </div>

                    </div>

                    <!-- Badge 1 -->

                    <div class="why-stat-badge badge-1">

                        <div class="why-badge-num">

                            <?php echo esc_html(
                                get_theme_mod(
                                    'why_badge1_number',
                                    '15K+'
                                )
                            ); ?>

                        </div>

                        <div class="why-badge-label">

                            <?php echo esc_html(
                                get_theme_mod(
                                    'why_badge1_label',
                                    'Patients Treated'
                                )
                            ); ?>

                        </div>

                    </div>

                    <!-- Badge 2 -->

                    <div class="why-stat-badge badge-2">

                        <div class="why-badge-num">

                            <?php echo esc_html(
                                get_theme_mod(
                                    'why_badge2_number',
                                    '98%'
                                )
                            ); ?>

                        </div>

                        <div class="why-badge-label">

                            <?php echo esc_html(
                                get_theme_mod(
                                    'why_badge2_label',
                                    'Satisfaction Rate'
                                )
                            ); ?>

                        </div>

                    </div>

                </div>

            </div>

            <div class="col-lg-7" data-aos="fade-left">

                <div class="section-label">

                    <?php echo esc_html(
                        get_theme_mod(
                            'why_section_label',
                            'Why SinoMedics'
                        )
                    ); ?>

                </div>

                <h2 class="section-title mb-3">

                    <?php echo wp_kses_post(
                        get_theme_mod(
                            'why_section_title',
                            'The Bridge Between You and<br>World-Class Chinese Medicine'
                        )
                    ); ?>

                </h2>

                <p class="section-desc mb-5">

                    <?php echo wp_kses_post(
                        get_theme_mod(
                            'why_section_desc',
                            "China's medical system is among the world's most advanced — but navigating it alone is challenging."
                        )
                    ); ?>

                </p>

                <?php for($i = 1; $i <= 3; $i++) : ?>

                    <div class="why-feature"
                         data-aos="fade-up"
                         data-aos-delay="<?php echo $i * 60; ?>">

                        <div class="why-feature-icon <?php echo ($i == 1 || $i == 3) ? 'red' : ''; ?>">

                            <i class="<?php echo esc_attr(
                                get_theme_mod(
                                    "why_feature{$i}_icon",
                                    'bi bi-shield-check'
                                )
                            ); ?>"></i>

                        </div>

                        <div>

                            <h4>

                                <?php echo esc_html(
                                    get_theme_mod(
                                        "why_feature{$i}_title",
                                        "Feature {$i} Title"
                                    )
                                ); ?>

                            </h4>

                            <p>

                                <?php echo esc_html(
                                    get_theme_mod(
                                        "why_feature{$i}_desc",
                                        "Feature {$i} Description"
                                    )
                                ); ?>

                            </p>

                        </div>

                    </div>

                <?php endfor; ?>

            </div>

        </div>

    </div>

</section>

<!-- STATS SECTION -->
<section class="stats-section">
  <div class="container position-relative">
    <div class="row g-4 text-center">
      <div class="col-6 col-md-3" data-aos="zoom-in" data-aos-delay="0">
        <div class="stat-item">
          <div class="stat-number">200<span class="plus">+</span></div>
          <div class="stat-label">Partner Hospitals</div>
        </div>
      </div>
      <div class="col-6 col-md-3" data-aos="zoom-in" data-aos-delay="80">
        <div class="stat-item">
          <div class="stat-number">1,500<span class="plus">+</span></div>
          <div class="stat-label">Expert Doctors</div>
        </div>
      </div>
      <div class="col-6 col-md-3" data-aos="zoom-in" data-aos-delay="160">
        <div class="stat-item">
          <div class="stat-number">15K<span class="plus">+</span></div>
          <div class="stat-label">Patients Served</div>
        </div>
      </div>
      <div class="col-6 col-md-3" data-aos="zoom-in" data-aos-delay="240">
        <div class="stat-item">
          <div class="stat-number">40<span class="plus">+</span></div>
          <div class="stat-label">Countries Covered</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- FEATURED HOSPITALS -->
<section class="hospitals-section">
  <div class="container">
  <div class="row mb-5 align-items-center">

    <div class="col-lg-7" data-aos="fade-right">

        <div class="section-label"
             style="color:rgba(255,255,255,0.6)">

            <?php echo esc_html(
                get_theme_mod(
                    'hospital_section_label',
                    'Partner Hospitals'
                )
            ); ?>

        </div>

        <h2 class="section-title"
            style="color:white">

            <?php echo wp_kses_post(
                get_theme_mod(
                    'hospital_section_title',
                    "China's Most Trusted<br>Medical Institutions"
                )
            ); ?>

        </h2>

    </div>

    <div class="col-lg-5 text-lg-end"
         data-aos="fade-left">

        <a href="<?php echo esc_url(
                get_theme_mod(
                    'hospital_section_btn_url',
                    '/hospitals'
                )
            ); ?>"
           class="btn btn-outline-light px-4 py-2"
           style="border-radius:8px; font-weight:600; font-size:14px;">

            <?php echo esc_html(
                get_theme_mod(
                    'hospital_section_btn_text',
                    'Hospitals'
                )
            ); ?>

            <i class="bi bi-arrow-right ms-2"></i>

        </a>

    </div>

</div>

    <div class="row g-4">
      <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="0">
       <?php
$args = array(
    'post_type'      => 'hospital',
    'posts_per_page' => 12,
    'post_status'    => 'publish'
);

$hospitals = new WP_Query($args);

if($hospitals->have_posts()) :

while($hospitals->have_posts()) : $hospitals->the_post();

$location      = get_post_meta(get_the_ID(),'location',true);
$total_doctors = get_post_meta(get_the_ID(),'total_doctors',true);
$specialities  = get_post_meta(get_the_ID(),'specialities',true);

?>



<div class="hospital-card">

  <div class="hospital-image">

    <a href="<?php echo esc_url(get_permalink()); ?>"
       title="<?php the_title_attribute(); ?>">

        <?php if(has_post_thumbnail()) : ?>

            <?php the_post_thumbnail(
                'medium_large',
                array(
                    'class' => 'img-fluid',
                    'alt'   => get_the_title()
                )
            ); ?>

        <?php else : ?>

            <div class="hospital-placeholder">
                <span>🏛️</span>
            </div>

        <?php endif; ?>

    </a>

</div>

    <div class="hospital-card-body">

        <div class="hospital-badge">
            <i class="bi bi-award-fill"></i>
            Top Rated
        </div>

        <h4 class="hospital-name">
            <?php the_title(); ?>
        </h4>

        <div class="hospital-meta">

            <span>
                <i class="bi bi-geo-alt"></i>
                <?php echo esc_html($location); ?>
            </span>

            <span>
                <i class="bi bi-person"></i>
                <?php echo esc_html($total_doctors); ?> Doctors
            </span>

        </div>

        <?php if(!empty($specialities)) : ?>

        <div class="hospital-tags">

            <?php
            foreach(array_slice($specialities,0,3) as $speciality){
            ?>
                <span class="hospital-tag">
                    <?php echo esc_html($speciality); ?>
                </span>
            <?php
            }
            ?>

        </div>

        <?php endif; ?>

        <!--<a href="<?php the_permalink(); ?>"-->
        <!--   class="btn-hospital-detail">-->

        <!--    View Hospital-->
        <!--    <i class="bi bi-arrow-right"></i>-->

        <!--</a>-->

    </div>

</div>


</div>

<?php

endwhile;
wp_reset_postdata();

endif;
?>

      

     
    </div>
  </div>
</section>

<!-- FEATURED DOCTORS -->
<section class="doctors-section">
  <div class="container">
    <div class="row mb-5 align-items-center">

    <div class="col-lg-7" data-aos="fade-right">

        <div class="section-label">

            <?php echo esc_html(
                get_theme_mod(
                    'doctor_header_label',
                    'Our Specialists'
                )
            ); ?>

        </div>

        <h2 class="section-title">

            <?php echo wp_kses_post(
                get_theme_mod(
                    'doctor_header_title',
                    'Meet China\'s Leading<br>Medical Specialists'
                )
            ); ?>

        </h2>

    </div>

    <div class="col-lg-5 text-lg-end"
         data-aos="fade-left">

        <a href="<?php echo esc_url(
            get_theme_mod(
                'doctor_header_btn_url',
                '/doctors'
            )
        ); ?>"
           class="btn btn-outline-danger px-4 py-2"
           style="border-radius:8px; font-weight:600; font-size:14px; border-color:var(--red);">

            <?php echo esc_html(
                get_theme_mod(
                    'doctor_header_btn_text',
                    'All Doctors'
                )
            ); ?>

            <i class="bi bi-arrow-right ms-2"></i>

        </a>

    </div>

</div>

<div class="row g-4">

<?php
$args = [
    'post_type'      => 'doctor',
    'posts_per_page' => -1
];

$query = new WP_Query($args);

if ($query->have_posts()) :
    $delay = 0;

    while ($query->have_posts()) : $query->the_post();

        $id = get_the_ID();

        // META DATA
        $specialty  = get_post_meta($id, 'specialty', true);
        $hospital   = get_post_meta($id, 'hospital', true);
        $experience = get_post_meta($id, 'experience', true);

        // First letter initials (for avatar)
        $name = get_the_title();
        $words = explode(' ', $name);
        $initials = '';
        foreach ($words as $w) {
            $initials .= strtoupper($w[0]);
        }

        // Patients (optional fallback)
        $patients = get_post_meta($id, 'patients', true);
        if (!$patients) {
            $patients = rand(500, 5000); // demo fallback
        }
?>

<div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="<?php echo $delay; ?>">

    <div class="doctor-card">

        <!-- Avatar -->
        <?php
$initials = '';

$name = get_the_title();
$words = explode(' ', $name);

foreach ($words as $w) {
    if (!empty($w)) {
        $initials .= strtoupper($w[0]);
    }
}
?>

<?php if (has_post_thumbnail()) : ?>

    <div class="doctor-avatar-placeholder">
        <?php the_post_thumbnail('thumbnail', [
            'class' => 'doctor-avatar-img'
        ]); ?>
    </div>

<?php else : ?>

    <div class="doctor-avatar-placeholder"
         style="background:linear-gradient(135deg,var(--red-light),var(--red))">
        <?php echo esc_html($initials); ?>
    </div>

<?php endif; ?>

        <!-- Name -->
        <div class="doctor-name">
            <?php echo esc_html($name); ?>
        </div>

        <!-- Specialty -->
        <div class="doctor-specialty">
            <?php echo esc_html($specialty); ?>
        </div>

        <!-- Hospital -->
        <div class="doctor-hospital">
            <i class="bi bi-building me-1"></i>
            <?php echo esc_html($hospital); ?>
        </div>

     

        <!-- Link -->
        <a href="<?php the_permalink(); ?>" class="btn-appt">
            Book Appointment
        </a>

    </div>

</div>

<?php
    $delay += 80;
    endwhile;

    wp_reset_postdata();

else:
    echo "<p>No doctors found.</p>";
endif;
?>

</div>

  </div>
</section>



<!-- HOW IT WORKS -->
<section class="process-section">
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-up">
      <div class="section-label justify-content-center">Simple Process</div>
      <h2 class="section-title">Your Journey to Recovery,<br>Step by Step</h2>
    </div>

    <div class="row g-4">
      <div class="col-md-4 col-lg-2" data-aos="fade-up" data-aos-delay="0">
        <div class="process-step">
          <div class="process-num"><i class="bi bi-chat-text-fill" style="font-size:22px"></i></div>
          <h4>Consult With Us</h4>
          <p>Share your medical condition and requirements. Free consultation.</p>
        </div>
      </div>
      
      <div class="col-md-4 col-lg-2" data-aos="fade-up" data-aos-delay="160">
        <div class="process-step">
          <div class="process-num"><i class="bi bi-file-earmark-check-fill" style="font-size:22px"></i></div>
          <h4>Plan & Prepare</h4>
          <p>We handle visa, appointments, accommodation and logistics.</p>
        </div>
      </div>
      <div class="col-md-4 col-lg-2" data-aos="fade-up" data-aos-delay="240">
        <div class="process-step">
          <div class="process-num"><i class="bi bi-airplane-fill" style="font-size:22px"></i></div>
          <h4>Travel to China</h4>
          <p>Airport pickup, interpreter and full on-ground support await.</p>
        </div>
      </div>
      <div class="col-md-4 col-lg-2" data-aos="fade-up" data-aos-delay="320">
        <div class="process-step">
          <div class="process-num"><i class="bi bi-heart-pulse-fill" style="font-size:22px"></i></div>
          <h4>Treatment</h4>
          <p>Receive world-class care at China's top medical institutions.</p>
        </div>
      </div>
      <div class="col-md-4 col-lg-3" data-aos="fade-up" data-aos-delay="400">
        <div class="process-step">
          <div class="process-num"><i class="bi bi-house-heart-fill" style="font-size:22px"></i></div>
          <h4>Recovery & Follow-up</h4>
          <p>Safe return with ongoing telemedicine support and follow-up care.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- TESTIMONIALS -->
<section class="testimonial-section">

<div class="container">

<div class="section-header text-center">

<span class="section-badge">
Patient Stories
</span>

<h2 class="section-title">
Patient Success Stories
</h2>

<p class="section-subtitle">
Real experiences from patients who trusted SinoMedics
</p>

</div>

<div class="swiper testimonialSwiper">

<div class="swiper-wrapper">

<?php

$args = array(
'post_type' => 'testimonial',
'posts_per_page' => -1,
'post_status' => 'publish'
);

$query = new WP_Query($args);

if($query->have_posts()) :

while($query->have_posts()) :

$query->the_post();

$patient_name = get_post_meta(get_the_ID(),'patient_name',true);
$location = get_post_meta(get_the_ID(),'location',true);
$treatment = get_post_meta(get_the_ID(),'treatment',true);
$rating = get_post_meta(get_the_ID(),'rating',true);
$text = get_post_meta(get_the_ID(),'testimonial_text',true);

$initials = '';

$name_parts = explode(' ', $patient_name);

foreach($name_parts as $part){
    $initials .= strtoupper(substr($part,0,1));
}
?>

<div class="swiper-slide">

<div class="testimonial-card">

<div class="testimonial-quote">
"
</div>

<div class="testimonial-stars">

<?php
for($i=1;$i<=5;$i++){

echo ($i <= $rating)
? '★'
: '☆';

}
?>

</div>

<p class="testimonial-text">
<?php echo esc_html($text); ?>
</p>

<div class="testimonial-author">

<div class="testimonial-avatar">
<?php echo esc_html($initials); ?>
</div>

<div>

<div class="testimonial-name">
<?php echo esc_html($patient_name); ?>
</div>

<div class="testimonial-meta">
<?php echo esc_html($treatment); ?>
 ·
<?php echo esc_html($location); ?>
</div>

</div>

</div>

</div>

</div>

<?php
endwhile;
wp_reset_postdata();
endif;
?>

</div>

<div class="swiper-pagination"></div>

<div class="swiper-button-next"></div>
<div class="swiper-button-prev"></div>

</div>

</div>

</section>




<!-- CTA SECTION -->
<section class="cta-section">

<div class="container position-relative">

<div class="row align-items-center">

<div class="col-lg-7" data-aos="fade-right">

<h2 class="cta-title">

<?php echo nl2br(
esc_html(
get_theme_mod(
'cta_title',
'Ready to Begin Your Medical Journey to China?'
)
)
); ?>

</h2>

<p class="cta-subtitle">

<?php echo esc_html(
get_theme_mod(
'cta_subtitle',
'Free consultation with our medical coordinators.'
)
); ?>

</p>

<div class="cta_button" >

<a href="<?php echo esc_url(
get_theme_mod(
'cta_btn1_link',
'#'
)
); ?>"
class="btn-cta-white cta_one">

<i class="bi bi-calendar2-check"></i>

<?php echo esc_html(
get_theme_mod(
'cta_btn1_text',
'Book Free Consultation'
)
); ?>

</a>

<a href="<?php echo esc_attr(
get_theme_mod(
'cta_btn2_link',
'tel:+880123456789'
)
); ?>"
class="btn-cta-outline cta_two">

<i class="bi bi-telephone-fill"></i>

<?php echo esc_html(
get_theme_mod(
'cta_btn2_text',
'Call Us Now'
)
); ?>

</a>

</div>

</div>

<div class="col-lg-5 d-none d-lg-block" data-aos="fade-left">

<div style="text-align:center;padding:20px;">

<div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">

<?php for($i=1;$i<=4;$i++): ?>

<div style="background:rgba(255,255,255,0.12);
border:1px solid rgba(255,255,255,0.2);
border-radius:12px;
padding:20px;
text-align:center;">

<div style="font-size:28px;margin-bottom:6px;">

<?php echo esc_html(
get_theme_mod(
"cta_stat{$i}_icon"
)
); ?>

</div>

<div style="color:white;font-weight:700;font-size:18px;">

<?php echo esc_html(
get_theme_mod(
"cta_stat{$i}_number"
)
); ?>

</div>

<div style="color:rgba(255,255,255,0.7);font-size:12px;">

<?php echo esc_html(
get_theme_mod(
"cta_stat{$i}_label"
)
); ?>

</div>

</div>

<?php endfor; ?>

</div>

</div>

</div>

</div>

</div>

</section>

<script>
document.addEventListener('DOMContentLoaded', function(){

new Swiper('.testimonialSwiper', {

    slidesPerView: 3,
    spaceBetween: 30,

    loop: true,

    autoplay:{
        delay:4000,
        disableOnInteraction:false
    },

    pagination:{
        el:'.swiper-pagination',
        clickable:true
    },

    navigation:{
        nextEl:'.swiper-button-next',
        prevEl:'.swiper-button-prev'
    },

    breakpoints:{

        0:{
            slidesPerView:1
        },

        768:{
            slidesPerView:2
        },

        1200:{
            slidesPerView:3
        }

    }

});

});
</script>

<?php get_footer(); ?>

<?php wp_footer(); ?>


</body>
</html>
