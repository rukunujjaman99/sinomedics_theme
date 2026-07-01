<?php
/**
 * Single Doctor — Details Page
 * File: single-doctor.php → drop into active theme folder
 */
if ( ! is_singular('doctor') ) {
    wp_redirect( home_url() ); exit;
}
get_header();

if ( ! have_posts() ) { get_footer(); exit; }
while ( have_posts() ) : the_post();

$pid        = get_the_ID();
$name       = get_the_title();
$specialty  = get_post_meta($pid,'specialty',true);
$hospital   = get_post_meta($pid,'hospital',true);
$language   = get_post_meta($pid,'language',true);
$experience = get_post_meta($pid,'experience',true);
$shortdesc  = get_post_meta($pid,'short_description',true);
$treatments = get_post_meta($pid,'treatments_services',true);
$education  = get_post_meta($pid,'education',true);
$rating     = get_post_meta($pid,'rating',true);
$full_bio   = get_the_content();

if (!is_array($treatments)) $treatments = [];
if (!is_array($education))  $education  = [];

$thumb_url   = get_the_post_thumbnail_url($pid,'full');
$countries   = function_exists('apt_countries') ? apt_countries() : [];

// Related doctors (same specialty, exclude current)
$related = get_posts([
    'post_type'=>'doctor','post_status'=>'publish','numberposts'=>3,
    'post__not_in'=>[$pid],'orderby'=>'rand',
    'meta_query'=> $specialty ? [['key'=>'specialty','value'=>$specialty,'compare'=>'=']] : [],
]);
?>




<style>
/* ================================================================
   DOCTOR DETAIL PAGE
   ================================================================ */
:root{
  --blue:#214081;--blue-dk:#162C60;--red:#E91D26;
  --lb:#EEF3FB;--lg:#F9FAFB;--white:#fff;
  --dark:#1B2436;--gray:#6B7280;--bdr:#E5E7EB;
  --r:16px;--sh:0 4px 24px rgba(33,64,129,.10);
  --shl:0 20px 60px rgba(33,64,129,.18);
}

body{;color:var(--dark);background:var(--white);overflow-x:hidden}
a{text-decoration:none;color:inherit}
img{max-width:100%;display:block}
.dr-wrap{max-width:1200px;margin:0 auto;padding:0 24px}

/* ── HERO ───────────────────────────────────────────────────── */
.dr-profile-hero{
  background:linear-gradient(135deg,var(--blue-dk) 0%,var(--blue) 100%);
  padding:36px 0 32px;position:relative;overflow:hidden;
}
.dr-profile-hero::before{
  content:'';position:absolute;width:500px;height:500px;border-radius:50%;
  background:rgba(233,29,38,.07);top:-150px;right:-80px;pointer-events:none;
}
.dr-profile-hero::after{
  content:'';position:absolute;width:300px;height:300px;border-radius:50%;
  background:rgba(255,255,255,.04);bottom:-80px;left:-60px;pointer-events:none;
}
.dr-profile-hero-inner{
  position:relative;z-index:1;
  display:grid;grid-template-columns:auto 1fr;gap:20px;align-items:center;
}
.dr-breadcrumb{
  display:flex;align-items:center;gap:7px;margin-bottom:28px;
  font-size:12px;font-weight:600;color:rgba(255,255,255,.5);flex-wrap:wrap;
  grid-column:1/-1;
}
.dr-breadcrumb a{color:rgba(255,255,255,.5)}
.dr-breadcrumb a:hover{color:#fff}
.dr-breadcrumb span{color:rgba(255,255,255,.25)}

.dr-profile-img-wrap{
  width:220px;height:260px;border-radius:20px;overflow:hidden;
  background:var(--lb);flex-shrink:0;
  box-shadow:0 16px 48px rgba(0,0,0,.3);border:4px solid rgba(255,255,255,.15);
}
.dr-profile-img-wrap img{width:100%;height:100%;object-fit:cover;object-position:top}
.dr-profile-img-placeholder{
  width:100%;height:100%;display:flex;align-items:center;justify-content:center;
  background:linear-gradient(135deg,#2a4a8a,#3a6ab0);
}
.dr-profile-img-placeholder i{font-size:80px;color:rgba(255,255,255,.3)}

.dr-profile-info{}
.dr-profile-badge{
  display:inline-flex;align-items:center;gap:6px;
  background:rgba(233,29,38,.18);border:1px solid rgba(233,29,38,.35);
  color:#ff8888;font-size:11px;font-weight:700;letter-spacing:1px;
  text-transform:uppercase;padding:5px 14px;border-radius:40px;margin-bottom:14px;
}
.dr-profile-name{
  font-size:clamp(26px,4vw,44px);font-weight:900;color:#fff;
  line-height:1.1;margin-bottom:10px;letter-spacing:-.5px;
}
.dr-profile-subline{font-size:16px;color:rgba(255,255,255,.7);margin-bottom:22px}
.dr-profile-pills{display:flex;flex-wrap:wrap;gap:9px;margin-bottom:28px}
.dr-prof-pill{
  display:flex;align-items:center;gap:6px;
  background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.15);
  color:rgba(255,255,255,.85);font-size:12px;font-weight:600;
  padding:6px 14px;border-radius:40px;
}
.dr-prof-pill i{font-size:11px;opacity:.6}

.dr-profile-cta{display:flex;gap:12px;flex-wrap:wrap}
.dr-cta-primary{
  display:flex;align-items:center;gap:8px;padding:13px 28px;
  border-radius:12px;background:var(--red);color:#fff;
  font-size:15px;font-weight:700;border:none;cursor:pointer;
  transition:all .25s;
}
.dr-cta-primary:hover{background:#c01820;transform:translateY(-2px);box-shadow:0 8px 24px rgba(233,29,38,.4)}
.dr-cta-secondary{
  display:flex;align-items:center;gap:8px;padding:12px 24px;
  border-radius:12px;background:rgba(255,255,255,.1);color:#fff;
  font-size:14px;font-weight:600;border:1px solid rgba(255,255,255,.2);
  cursor:pointer;text-decoration:none;transition:all .2s;
}
.dr-cta-secondary:hover{background:rgba(255,255,255,.18)}

/* ── LAYOUT ─────────────────────────────────────────────────── */
.dr-detail-layout{
  display:grid;grid-template-columns:1fr 360px;
  gap:40px;padding:56px 0 80px;align-items:start;
}

/* ── SECTION ─────────────────────────────────────────────────── */
.dr-sec{margin-bottom:44px}
.dr-sec-title{
  font-size:19px;font-weight:800;color:var(--dark);
  display:flex;align-items:center;gap:10px;
  padding-bottom:12px;margin-bottom:22px;
  border-bottom:2px solid var(--lb);
}
.dr-sec-ico{
  width:34px;height:34px;border-radius:8px;background:var(--lb);
  display:flex;align-items:center;justify-content:center;flex-shrink:0;
}
.dr-sec-ico i{color:var(--blue);font-size:14px}

/* Bio */
.dr-bio-box{
  font-size:15.5px;color:var(--gray);line-height:1.8;
  padding:22px 24px;background:var(--lb);
  border-left:4px solid var(--blue);border-radius:0 12px 12px 0;
}

/* Treatments grid */
.dr-treatments-grid{
  display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:10px;
}
.dr-treatment-item{
  display:flex;align-items:center;gap:10px;
  padding:12px 14px;border-radius:10px;border:1px solid var(--bdr);
  background:var(--white);transition:all .2s;
}
.dr-treatment-item:hover{border-color:rgba(33,64,129,.2);background:var(--lb)}
.dr-treatment-ico{
  width:32px;height:32px;border-radius:8px;background:var(--lb);
  display:flex;align-items:center;justify-content:center;flex-shrink:0;
}
.dr-treatment-ico i{color:var(--blue);font-size:13px}
.dr-treatment-name{font-size:13px;font-weight:600;color:var(--dark);line-height:1.3}

/* Education timeline */
.dr-edu-timeline{display:flex;flex-direction:column;gap:0}
.dr-edu-item{
  display:flex;gap:20px;align-items:flex-start;
  padding:20px 0;border-bottom:1px solid var(--bdr);position:relative;
}
.dr-edu-item:last-child{border-bottom:none}
.dr-edu-year-wrap{
  display:flex;flex-direction:column;align-items:center;gap:8px;flex-shrink:0;
}
.dr-edu-year{
  background:var(--blue);color:#fff;
  font-size:12px;font-weight:800;padding:5px 10px;border-radius:8px;
  white-space:nowrap;
}
.dr-edu-line{width:2px;flex:1;background:var(--bdr);min-height:20px}
.dr-edu-item:last-child .dr-edu-line{display:none}
.dr-edu-content{flex:1;padding-top:2px}
.dr-edu-degree{font-size:15px;font-weight:800;color:var(--dark);margin-bottom:4px}
.dr-edu-uni{
  display:flex;align-items:center;gap:6px;
  font-size:13px;color:var(--blue);font-weight:600;
}
.dr-edu-uni i{font-size:11px}

/* ── SIDEBAR ─────────────────────────────────────────────────── */
.dr-sidebar{display:flex;flex-direction:column;gap:20px;position:sticky;top:24px}

/* Quick info card */
.dr-info-card{
  background:linear-gradient(135deg,var(--blue-dk) 0%,var(--blue) 100%);
  border-radius:var(--r);padding:26px;color:#fff;box-shadow:var(--shl);
}
.dr-info-card-title{font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:rgba(255,255,255,.5);margin-bottom:16px}
.dr-info-rows{display:flex;flex-direction:column;gap:12px}
.dr-info-row{display:flex;align-items:center;gap:10px}
.dr-info-row-ico{
  width:32px;height:32px;border-radius:8px;background:rgba(255,255,255,.12);
  display:flex;align-items:center;justify-content:center;flex-shrink:0;
}
.dr-info-row-ico i{color:#fff;font-size:12px}
.dr-info-row-lbl{font-size:11px;color:rgba(255,255,255,.5);margin-bottom:1px}
.dr-info-row-val{font-size:13.5px;font-weight:700;color:#fff}
.dr-info-divider{border:none;border-top:1px solid rgba(255,255,255,.1);margin:8px 0}
.dr-appt-btn{
  display:flex;align-items:center;justify-content:center;gap:8px;width:100%;
  padding:13px;border-radius:10px;background:var(--red);color:#fff;
  font-size:15px;font-weight:700;border:none;cursor:pointer;margin-top:16px;
  transition:all .25s;
}
.dr-appt-btn:hover{background:#c01820;transform:translateY(-2px);box-shadow:0 8px 24px rgba(233,29,38,.4)}

/* Appointment form card */
.dr-form-card{
  background:var(--white);border-radius:var(--r);
  border:1px solid var(--bdr);overflow:hidden;box-shadow:var(--sh);
}
.dr-form-card-head{
  background:var(--lb);padding:18px 22px;border-bottom:1px solid var(--bdr);
}
.dr-form-card-head h3{font-size:16px;font-weight:800;color:var(--dark);margin-bottom:2px}
.dr-form-card-head p{font-size:12px;color:var(--gray)}
.dr-form-card-body{padding:22px}

.dr-field{margin-bottom:16px}
.dr-label{
  display:block;font-size:11px;font-weight:700;text-transform:uppercase;
  letter-spacing:.5px;color:var(--dark);margin-bottom:5px;
}
.dr-label em{color:var(--red);font-style:normal;margin-left:2px}
.dr-input,.dr-select,.dr-textarea{
  width:100%;padding:10px 13px;border-radius:9px;
  border:1.5px solid var(--bdr);background:var(--white);
  font-size:13.5px;color:var(--dark);outline:none;font-family:inherit;
  transition:border-color .2s,box-shadow .2s;
}
.dr-input:focus,.dr-select:focus,.dr-textarea:focus{
  border-color:var(--blue);box-shadow:0 0 0 3px rgba(33,64,129,.1);
}
.dr-input::placeholder{color:#9ca3af}
.dr-textarea{resize:vertical;min-height:80px}
.dr-select{
  cursor:pointer;appearance:none;
  background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6'%3E%3Cpath fill='%236B7280' d='M0 0l5 6 5-6z'/%3E%3C/svg%3E");
  background-repeat:no-repeat;background-position:right 13px center;padding-right:34px;
}
.dr-phone-row{display:flex;gap:7px}
.dr-dial{
  flex-shrink:0;width:120px;padding:10px 8px;
  border-radius:9px;border:1.5px solid var(--bdr);background:var(--lg);
  font-size:12.5px;color:var(--dark);cursor:pointer;appearance:none;outline:none;
  background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6'%3E%3Cpath fill='%236B7280' d='M0 0l5 6 5-6z'/%3E%3C/svg%3E");
  background-repeat:no-repeat;background-position:right 8px center;padding-right:24px;
  transition:border-color .2s;
}
.dr-dial:focus{border-color:var(--blue);box-shadow:0 0 0 3px rgba(33,64,129,.1)}
.dr-submit{
  width:100%;padding:12px;border-radius:10px;
  background:var(--blue);color:#fff;font-size:15px;font-weight:700;
  border:none;cursor:pointer;transition:all .25s;
  display:flex;align-items:center;justify-content:center;gap:7px;margin-top:4px;
}
.dr-submit:hover{background:var(--blue-dk);transform:translateY(-2px);box-shadow:0 8px 24px rgba(33,64,129,.3)}
.dr-submit:disabled{opacity:.6;transform:none;cursor:not-allowed}
.dr-form-note{font-size:11.5px;color:var(--gray);text-align:center;margin-top:10px}
.dr-form-note i{color:var(--blue)}

/* Success */
.dr-appt-success{display:none;text-align:center;padding:28px 16px}
.dr-succ-circle{
  width:60px;height:60px;border-radius:50%;background:rgba(22,163,74,.1);
  display:flex;align-items:center;justify-content:center;margin:0 auto 14px;
}
.dr-succ-circle i{font-size:26px;color:#16a34a}
.dr-appt-success h3{font-size:17px;font-weight:800;color:var(--dark);margin-bottom:6px}
.dr-appt-success p{font-size:13px;color:var(--gray);line-height:1.6}
.dr-succ-ref{
  display:inline-block;background:var(--lb);border:1px solid rgba(33,64,129,.2);
  border-radius:8px;padding:8px 20px;font-size:13px;font-weight:700;color:var(--blue);margin-top:12px;
}

/* Related */
.dr-related-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}
.dr-related-card{
  background:var(--white);border-radius:12px;border:1px solid var(--bdr);
  overflow:hidden;box-shadow:var(--sh);transition:all .25s;text-decoration:none;
  display:flex;flex-direction:column;
}
.dr-related-card:hover{transform:translateY(-5px);box-shadow:var(--shl);border-color:rgba(33,64,129,.2)}
.dr-related-img{height:140px;overflow:hidden;background:var(--lb)}
.dr-related-img img{width:100%;height:100%;object-fit:cover;object-position:top;transition:transform .4s}
.dr-related-card:hover .dr-related-img img{transform:scale(1.05)}
.dr-related-img-ph{width:100%;height:100%;display:flex;align-items:center;justify-content:center}
.dr-related-img-ph i{font-size:40px;color:var(--blue);opacity:.25}
.dr-related-body{padding:14px}
.dr-related-name{font-size:14px;font-weight:800;color:var(--dark);margin-bottom:3px}
.dr-related-spec{font-size:11.5px;color:var(--blue);font-weight:600}

/* ── RESPONSIVE ─────────────────────────────────────────────── */
@media(max-width:1024px){
  .dr-detail-layout{grid-template-columns:1fr}
  .dr-sidebar{position:static}
}
@media(max-width:720px){
  .dr-profile-hero-inner{grid-template-columns:1fr}
  .dr-profile-img-wrap{width:140px;height:165px;margin:0 auto}
  .dr-profile-cta{justify-content:center}
  .dr-related-grid{grid-template-columns:1fr 1fr}
}
@media(max-width:480px){
  .dr-related-grid{grid-template-columns:1fr}
  .dr-treatments-grid{grid-template-columns:1fr 1fr}
}
@keyframes drFadeIn{from{opacity:0;transform:translateY(16px)}to{opacity:1;transform:translateY(0)}}
.dr-sec{animation:drFadeIn .5s ease both}
.dr-sec:nth-child(1){animation-delay:.05s}.dr-sec:nth-child(2){animation-delay:.1s}
.dr-sec:nth-child(3){animation-delay:.15s}.dr-sec:nth-child(4){animation-delay:.2s}
</style>

<!-- ── HERO ─────────────────────────────────────────────── -->
<section class="dr-profile-hero">
  <div class="dr-wrap">
    <div class="dr-profile-hero-inner">

      <nav class="dr-breadcrumb" aria-label="Breadcrumb">
        <a href="<?php echo esc_url(home_url()); ?>">Home</a>
        <span>›</span>
        <a href="<?php echo esc_url(get_post_type_archive_link('doctor')); ?>">Doctors</a>
        <span>›</span>
        <span style="color:rgba(255,255,255,.8)"><?php echo esc_html(wp_trim_words($name,5,'…')); ?></span>
      </nav>

      <!-- Photo -->
      <div class="dr-profile-img-wrap">
        <?php if ($thumb_url) : ?>
        <img src="<?php echo esc_url($thumb_url); ?>" alt="<?php echo esc_attr($name); ?>">
        <?php else : ?>
        <div class="dr-profile-img-placeholder"><i class="fas fa-user-doctor"></i></div>
        <?php endif; ?>
      </div>

      <!-- Info -->
      <div class="dr-profile-info">
        <?php if ($specialty) : ?>
        <div class="dr-profile-badge"><i class="fas fa-stethoscope"></i> <?php echo esc_html($specialty); ?></div>
        <?php endif; ?>
        <h1 class="dr-profile-name"><?php echo esc_html($name); ?></h1>
        <?php if ($shortdesc) : ?>
        <p class="dr-profile-subline"><?php echo esc_html(wp_trim_words($shortdesc,20,'…')); ?></p>
        <?php endif; ?>
        <div class="dr-profile-pills">
          <?php if ($hospital) : ?>
          <span class="dr-prof-pill"><i class="fas fa-hospital-alt"></i> <?php echo esc_html($hospital); ?></span>
          <?php endif; ?>
          <?php if ($experience) : ?>
          <span class="dr-prof-pill"><i class="fas fa-clock"></i> <?php echo esc_html($experience); ?></span>
          <?php endif; ?>
          <?php if ($language) : ?>
          <span class="dr-prof-pill"><i class="fas fa-language"></i> <?php echo esc_html($language); ?></span>
          <?php endif; ?>
        </div>
        <div class="dr-profile-cta">
          <button class="dr-cta-primary"
                  onclick="document.getElementById('drApptForm').scrollIntoView({behavior:'smooth'})">
            <i class="fas fa-calendar-check"></i> Book Appointment
          </button>
          <?php if (!empty($treatments)) : ?>
          <a href="#drTreatments" class="dr-cta-secondary"
             onclick="document.getElementById('drTreatments').scrollIntoView({behavior:'smooth'});return false;">
            <i class="fas fa-list-check"></i> View Treatments
          </a>
          <?php endif; ?>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ── MAIN CONTENT ─────────────────────────────────────── -->
<div class="dr-wrap">
<div class="dr-detail-layout">

  <!-- ── LEFT ──────────────────────────────────────── -->
  <main>

    <?php if ($shortdesc || $full_bio) : ?>
    <div class="dr-sec">
      <h2 class="dr-sec-title">
        <span class="dr-sec-ico"><i class="fas fa-user-doctor"></i></span>
        About Dr. <?php echo esc_html(explode(' ',$name)[count(explode(' ',$name))-1]); ?>
      </h2>
      <?php if ($shortdesc) : ?>
      <div class="dr-bio-box"><?php echo nl2br(esc_html($shortdesc)); ?></div>
      <?php endif; ?>
      <?php if ($full_bio) : ?>
      <div style="margin-top:16px;font-size:15px;color:var(--gray);line-height:1.8">
        <?php the_content(); ?>
      </div>
      <?php endif; ?>
    </div>
    <?php endif; ?>

    <?php if (!empty($treatments)) : ?>
    <div class="dr-sec" id="drTreatments">
      <h2 class="dr-sec-title">
        <span class="dr-sec-ico"><i class="fas fa-clipboard-list"></i></span>
        Treatments &amp; Services
      </h2>
      <div class="dr-treatments-grid">
        <?php foreach ($treatments as $t) : if (!trim($t)) continue; ?>
        <div class="dr-treatment-item">
          <div class="dr-treatment-ico"><i class="fas fa-check-circle"></i></div>
          <span class="dr-treatment-name"><?php echo esc_html($t); ?></span>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>

    <?php if (!empty($education)) : ?>
    <div class="dr-sec">
      <h2 class="dr-sec-title">
        <span class="dr-sec-ico"><i class="fas fa-graduation-cap"></i></span>
        Education &amp; Qualifications
      </h2>
      <div class="dr-edu-timeline">
        <?php foreach ($education as $edu) :
          if (!$edu['degree'] && !$edu['university']) continue;
        ?>
        <div class="dr-edu-item">
          <div class="dr-edu-year-wrap">
            <?php if ($edu['year']) : ?>
            <div class="dr-edu-year"><?php echo esc_html($edu['year']); ?></div>
            <?php endif; ?>
            <div class="dr-edu-line"></div>
          </div>
          <div class="dr-edu-content">
            <div class="dr-edu-degree"><?php echo esc_html($edu['degree']); ?></div>
            <?php if ($edu['university']) : ?>
            <div class="dr-edu-uni">
              <i class="fas fa-university"></i> <?php echo esc_html($edu['university']); ?>
            </div>
            <?php endif; ?>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>

    <?php if (!empty($related)) : ?>
    <div class="dr-sec">
      <h2 class="dr-sec-title">
        <span class="dr-sec-ico"><i class="fas fa-users"></i></span>
        Related Specialists
      </h2>
      <div class="dr-related-grid">
        <?php foreach ($related as $rel) :
          $rel_spec  = get_post_meta($rel->ID,'specialty',true);
          $rel_thumb = get_the_post_thumbnail_url($rel->ID,'medium');
        ?>
        <a href="<?php echo esc_url(get_permalink($rel->ID)); ?>" class="dr-related-card">
          <div class="dr-related-img">
            <?php if ($rel_thumb) : ?>
            <img src="<?php echo esc_url($rel_thumb); ?>" alt="<?php echo esc_attr($rel->post_title); ?>">
            <?php else : ?>
            <div class="dr-related-img-ph"><i class="fas fa-user-doctor"></i></div>
            <?php endif; ?>
          </div>
          <div class="dr-related-body">
            <div class="dr-related-name"><?php echo esc_html($rel->post_title); ?></div>
            <?php if ($rel_spec) : ?>
            <div class="dr-related-spec"><?php echo esc_html($rel_spec); ?></div>
            <?php endif; ?>
          </div>
        </a>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>

  </main>

  <!-- ── RIGHT SIDEBAR ──────────────────────────────── -->
  <aside class="dr-sidebar">

    <!-- Quick Info Card -->
    <div class="dr-info-card">
      <div class="dr-info-card-title">Doctor Information</div>
      <div class="dr-info-rows">
        <?php if ($specialty) : ?>
        <div class="dr-info-row">
          <div class="dr-info-row-ico"><i class="fas fa-stethoscope"></i></div>
          <div><div class="dr-info-row-lbl">Specialty</div><div class="dr-info-row-val"><?php echo esc_html($specialty); ?></div></div>
        </div>
        <?php endif; ?>
        <?php if ($hospital) : ?>
        <div class="dr-info-row">
          <div class="dr-info-row-ico"><i class="fas fa-hospital-alt"></i></div>
          <div><div class="dr-info-row-lbl">Hospital</div><div class="dr-info-row-val"><?php echo esc_html($hospital); ?></div></div>
        </div>
        <?php endif; ?>
        <?php if ($experience) : ?>
        <div class="dr-info-row">
          <div class="dr-info-row-ico"><i class="fas fa-clock"></i></div>
          <div><div class="dr-info-row-lbl">Experience</div><div class="dr-info-row-val"><?php echo esc_html($experience); ?></div></div>
        </div>
        <?php endif; ?>
        <?php if ($language) : ?>
        <div class="dr-info-row">
          <div class="dr-info-row-ico"><i class="fas fa-language"></i></div>
          <div><div class="dr-info-row-lbl">Languages</div><div class="dr-info-row-val"><?php echo esc_html($language); ?></div></div>
        </div>
        <?php endif; ?>
        
     
        
      </div>
      <button class="dr-appt-btn"
              onclick="document.getElementById('drApptForm').scrollIntoView({behavior:'smooth'})">
        <i class="fas fa-calendar-plus"></i> Book Appointment
      </button>
    </div>

    <!-- Appointment Form Card -->
    <div class="dr-form-card" id="drApptForm">
      <div class="dr-form-card-head">
        <h3>📅 Book an Appointment</h3>
        <p>We'll confirm within 24 hours</p>
      </div>
      <div class="dr-form-card-body">

        <div class="dr-appt-success" id="drApptSuccess">
          <div class="dr-succ-circle"><i class="fas fa-check"></i></div>
          <h3>Appointment Requested!</h3>
          <p>Our team will contact you within <strong>24 hours</strong>.</p>
          <div class="dr-succ-ref" id="drApptRef">Ref: #000</div>
        </div>

        <form id="drApptSidebar">
          <input type="hidden" name="action"     value="dr_appointment_submit">
          <input type="hidden" name="nonce"      value="<?php echo wp_create_nonce('dr_appointment'); ?>">
          <!-- Doctor auto-selected -->
          <input type="hidden" name="dr_doctor_id" value="<?php echo $pid; ?>">

          <!-- Doctor Preview (non-editable in single page) -->
          <div style="display:flex;align-items:center;gap:10px;background:var(--lb);border:1px solid rgba(33,64,129,.2);border-radius:10px;padding:12px 14px;margin-bottom:16px;">
            <div style="width:40px;height:40px;border-radius:50%;overflow:hidden;background:var(--blue);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
              <?php if ($thumb_url) : ?>
              <img src="<?php echo esc_url(get_the_post_thumbnail_url($pid,'thumbnail')); ?>" alt="" style="width:100%;height:100%;object-fit:cover;object-position:top">
              <?php else : ?>
              <i class="fas fa-user-doctor" style="color:#fff;font-size:16px;"></i>
              <?php endif; ?>
            </div>
            <div>
              <div style="font-size:14px;font-weight:800;color:var(--dark)"><?php echo esc_html($name); ?></div>
              <?php if ($specialty) : ?>
              <div style="font-size:12px;color:var(--blue);font-weight:600"><?php echo esc_html($specialty); ?></div>
              <?php endif; ?>
            </div>
          </div>

          <div class="dr-field">
            <label class="dr-label">Full Name <em>*</em></label>
            <input type="text" name="dr_name" class="dr-input" placeholder="Your full name" required>
          </div>

          <div class="dr-field">
            <label class="dr-label">Email <em>*</em></label>
            <input type="email" name="dr_email" class="dr-input" placeholder="your@email.com" required>
          </div>

          <div class="dr-field">
            <label class="dr-label">Phone <em>*</em></label>
            <div class="dr-phone-row">
              <select class="dr-dial" id="drSideDialSel" onchange="drSideSetDial(this)">
                <option value="">Select</option>
                <?php foreach ($countries as $c) : ?>
                <option value="<?php echo esc_attr($c['code']); ?>"
                        data-dial="<?php echo esc_attr($c['dial']); ?>"
                        data-country="<?php echo esc_attr($c['name']); ?>">
                  <?php echo $c['flag'] . ' ' . $c['dial']; ?>
                </option>
                <?php endforeach; ?>
              </select>
              <input type="hidden" name="dr_country"      id="drSideCountry" value="">
              <input type="hidden" name="dr_country_code" id="drSideCode" value="">
              <input type="tel" name="dr_phone" class="dr-input" id="drSidePhone"
                     placeholder="Phone number" style="flex:1;min-width:0" required>
            </div>
          </div>

          <div class="dr-field">
            <label class="dr-label">Medical Details</label>
            <textarea name="dr_medical" class="dr-textarea"
                      placeholder="Symptoms, condition, or reason…"></textarea>
          </div>

          <button type="submit" class="dr-submit" id="drSideSubmit">
            <i class="fas fa-paper-plane"></i> <span>Submit Appointment</span>
          </button>
          <p class="dr-form-note">
            <i class="fas fa-lock"></i> Secure & confidential.
          </p>
        </form>

      </div>
    </div>

  </aside>

</div>
</div>

<script>
/* Sidebar phone dial */
function drSideSetDial(sel) {
  var opt  = sel.options[sel.selectedIndex];
  var dial = opt.getAttribute('data-dial') || '';
  var ctry = opt.getAttribute('data-country') || '';
  document.getElementById('drSideCode').value    = dial;
  document.getElementById('drSideCountry').value = ctry;
  var ph = document.getElementById('drSidePhone');
  if (!ph.value || ph.value.trim() === '') ph.value = dial ? dial + ' ' : '';
  ph.focus();
}

/* Sidebar form AJAX submit */
document.getElementById('drApptSidebar').addEventListener('submit', function(e) {
  e.preventDefault();
  var btn = document.getElementById('drSideSubmit');
  btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Submitting…';
  btn.disabled  = true;
  fetch('<?php echo esc_js(admin_url("admin-ajax.php")); ?>', {
    method:'POST', body:new FormData(this), credentials:'same-origin'
  })
  .then(r => r.json())
  .then(res => {
    this.style.display = 'none';
    var succ = document.getElementById('drApptSuccess');
    succ.style.display = 'block';
    if (res.success && res.data && res.data.ref)
      document.getElementById('drApptRef').textContent = 'Ref: ' + res.data.ref;
  })
  .catch(() => {
    this.style.display = 'none';
    document.getElementById('drApptSuccess').style.display = 'block';
  });
});
</script>

<?php wp_footer(); ?>

<?php endwhile; get_footer(); ?>