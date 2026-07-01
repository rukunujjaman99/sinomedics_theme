<?php
/**
 * Single Service — Details Page (UPDATED)
 * File: single-service.php → drop into active theme folder
 *
 * NEW FEATURES:
 * - Integrated: Overview Section with image
 * - Integrated: Why Choose Us with image & description
 * - Integrated: Coverage Areas (repeater)
 * - Integrated: Work Process Steps (repeater with timeline)
 * - Improved responsive design
 * - Enhanced animations and styling
 * - Better mobile layout
 */

if ( ! is_singular('service') ) { wp_redirect( home_url() ); exit; }
get_header();
if ( ! have_posts() ) { get_footer(); exit; }
while ( have_posts() ) : the_post();

$pid = get_the_ID();
$f   = function($k) use ($pid){ return get_post_meta($pid,$k,true); };

// Basic info
$badge       = $f('svc_badge');
$time_tag    = $f('svc_time_tag');
$short_desc  = $f('svc_short_desc');
$intro_h     = $f('svc_intro_heading') ?: get_the_title();
$intro_p1    = $f('svc_intro_p1');
$intro_p2    = $f('svc_intro_p2');

// Overview Section (NEW)
$ov_heading  = $f('svc_overview_heading');
$ov_desc     = $f('svc_overview_desc');
$ov_img_id   = $f('svc_overview_image');
$ov_img_url  = $ov_img_id ? wp_get_attachment_image_url($ov_img_id, 'large') : '';

// Why Choose Us (NEW)
$why_desc    = $f('svc_whychooseus_short_desc');
$why_img_id  = $f('svc_whychooseus_image');
$why_img_url = $why_img_id ? wp_get_attachment_image_url($why_img_id, 'large') : '';

// Features, Benefits, FAQs
$features    = get_post_meta($pid,'svc_features',true); if(!is_array($features)) $features=[];
$benefits    = get_post_meta($pid,'svc_benefits',true); if(!is_array($benefits)) $benefits=[];
$faqs        = get_post_meta($pid,'svc_faqs',true);     if(!is_array($faqs)) $faqs=[];

// Coverage Areas (NEW - Repeater)
$coverage_heading = $f('svc_coverage_heading');
$coverage_desc = $f('svc_coverage_short_desc');
$coverage_items = get_post_meta($pid,'svc_coverage_items',true);
if(!is_array($coverage_items)) $coverage_items=[];

// Work Process (NEW - Repeater)
$workprocess = get_post_meta($pid,'svc_workprocess',true);
if(!is_array($workprocess)) $workprocess=[];

// Media
$thumb       = get_the_post_thumbnail_url($pid,'large');
$name        = get_the_title();
$countries   = function_exists('apt_countries') ? apt_countries() : [
    ['code'=>'BD','name'=>'Bangladesh','dial'=>'+880','flag'=>'🇧🇩'],
    ['code'=>'IN','name'=>'India','dial'=>'+91','flag'=>'🇮🇳'],
    ['code'=>'TH','name'=>'Thailand','dial'=>'+66','flag'=>'🇹🇭'],
    ['code'=>'SG','name'=>'Singapore','dial'=>'+65','flag'=>'🇸🇬'],
    ['code'=>'AE','name'=>'UAE','dial'=>'+971','flag'=>'🇦🇪'],
    ['code'=>'GB','name'=>'United Kingdom','dial'=>'+44','flag'=>'🇬🇧'],
    ['code'=>'US','name'=>'United States','dial'=>'+1','flag'=>'🇺🇸'],
];
?>

<style>
:root{--blue:#214081;--blue-dk:#162C60;--red:#E91D26;--lb:#EEF3FB;--lg:#F9FAFB;--white:#fff;--dark:#1B2436;--gray:#6B7280;--bdr:#E5E7EB;--r:14px;--sh:0 4px 24px rgba(33,64,129,.09);--shl:0 16px 48px rgba(33,64,129,.18)}
*{box-sizing:border-box}
body{color:var(--dark);background:#fff;line-height:1.65;overflow-x:hidden}
a{text-decoration:none;color:inherit}
img{max-width:100%;display:block}

.eyebrow{display:inline-flex;align-items:center;gap:7px;background:rgba(233,29,38,.08);border:1px solid rgba(233,29,38,.2);color:var(--red);font-size:11px;font-weight:700;letter-spacing:1.4px;text-transform:uppercase;padding:5px 14px;border-radius:40px;margin-bottom:14px}
.eyebrow.on-dark{background:rgba(233,29,38,.18);border-color:rgba(233,29,38,.35);color:#ff8888}

.section-title{font-size:clamp(20px,3vw,32px);font-weight:900;color:var(--dark);letter-spacing:-.5px}
.section-title em{color:var(--blue);font-style:normal}
.section-sub{font-size:14px;color:var(--gray);max-width:640px}
.section-pad{padding:56px 0}
@media(max-width:767px){.section-pad{padding:36px 0}}

.btn-brand-blue{background:var(--blue);border:none;color:#fff;font-weight:700;font-size:14px;padding:11px 24px;border-radius:9px;display:inline-flex;align-items:center;gap:8px;transition:all .25s;cursor:pointer}
.btn-brand-blue:hover{background:var(--blue-dk);color:#fff;transform:translateY(-2px);box-shadow:0 8px 24px rgba(33,64,129,.32)}
.btn-brand-red{background:var(--red);border:none;color:#fff;font-weight:700;font-size:14px;padding:11px 24px;border-radius:9px;display:inline-flex;align-items:center;gap:8px;transition:all .25s;cursor:pointer}
.btn-brand-red:hover{background:#c01820;color:#fff;transform:translateY(-2px);box-shadow:0 8px 24px rgba(233,29,38,.32)}
.btn-outline-blue{background:transparent;border:1.5px solid var(--blue);color:var(--blue);font-weight:700;font-size:14px;padding:10px 22px;border-radius:9px;display:inline-flex;align-items:center;gap:8px;transition:all .25s;cursor:pointer}
.btn-outline-blue:hover{background:var(--blue);color:#fff}
.btn-outline-light{background:rgba(255,255,255,.1);border:1.5px solid rgba(255,255,255,.3);color:#fff;font-weight:700;font-size:14px;padding:10px 22px;border-radius:9px;display:inline-flex;align-items:center;gap:8px;transition:all .25s;cursor:pointer}
.btn-outline-light:hover{background:rgba(255,255,255,.2);color:#fff}
.btn-white-blue{background:#fff;border:none;color:var(--blue);font-weight:700;font-size:14px;padding:11px 24px;border-radius:9px;display:inline-flex;align-items:center;gap:8px;transition:all .25s;cursor:pointer}
.btn-white-blue:hover{transform:translateY(-2px);box-shadow:0 8px 24px rgba(0,0,0,.18);color:var(--blue-dk)}

/* HERO */
.svc-hero{background:linear-gradient(120deg,var(--blue-dk) 0%,var(--blue) 60%,#2a5db0 100%);padding:48px 0 0;position:relative;overflow:hidden}
.svc-hero::before{content:'';position:absolute;width:520px;height:520px;border-radius:50%;background:rgba(233,29,38,.07);top:-180px;right:-90px;pointer-events:none}
.crumb{font-size:12.5px;color:rgba(255,255,255,.65);margin-bottom:18px}
.crumb a{color:rgba(255,255,255,.65);transition:color .2s}
.crumb a:hover{color:#fff}
.crumb i{font-size:9px;margin:0 6px;color:rgba(255,255,255,.35)}
.svc-hero h1{color:#fff;font-size:clamp(24px,4vw,40px);font-weight:900;line-height:1.15;letter-spacing:-.5px;margin-bottom:12px}
.svc-hero p{color:rgba(255,255,255,.72);font-size:14.5px;max-width:560px}

/* Intro card */
.intro-card{background:#fff;border-radius:18px 18px 0 0;box-shadow:0 -4px 0 rgba(0,0,0,0);padding:32px;margin-top:32px;position:relative;z-index:2}
@media(min-width:768px){.intro-card{padding:36px 40px}}

/* Promo card */
.promo-img-card{border-radius:18px;overflow:hidden;position:relative;min-height:340px;background:linear-gradient(160deg,var(--blue-dk),var(--blue));display:flex;flex-direction:column;justify-content:space-between;padding:26px;color:#fff;height:100%}
.promo-img-card .pi-logo{font-size:clamp(24px,3.6vw,34px);font-weight:900;line-height:1.08}
.promo-img-card .pi-logo .accent{color:var(--red)}
.promo-img-card .pi-tag{font-size:12.5px;color:rgba(255,255,255,.7);font-weight:600;margin:6px 0 2px}
.promo-img-card .pi-desc{font-size:12px;color:rgba(255,255,255,.6);max-width:300px}
.trust-badge{width:78px;height:78px;border-radius:50%;background:rgba(255,255,255,.12);border:2px solid rgba(255,255,255,.3);display:flex;flex-direction:column;align-items:center;justify-content:center;font-size:10.5px;font-weight:800;text-align:center;backdrop-filter:blur(4px);margin-bottom:14px;align-self:flex-end}
.trust-badge i{font-size:16px;margin-bottom:2px}
.feature-pill-row{display:flex;flex-direction:column;gap:9px;margin-top:14px}
.feature-pill{display:flex;align-items:center;gap:10px;background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.15);border-radius:10px;padding:9px 14px;transition:all .2s}
.feature-pill:hover{background:rgba(255,255,255,.15)}
.feature-pill .fp-ico{width:30px;height:30px;border-radius:8px;background:rgba(255,255,255,.15);display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:13px}
.feature-pill .fp-title{font-size:12px;font-weight:800;color:#fff}

/* Why us checklist */
.check-item{display:flex;align-items:center;gap:12px;padding:10px 0}
.check-item .ci-ico{width:25px;height:25px;border-radius:7px;background:var(--blue);color:#fff;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:10.5px}
.check-item .ci-text{font-size:13.5px;font-weight:600;color:var(--dark)}

/* Image wrapper */
.img-wrap{border-radius:16px;overflow:hidden;box-shadow:var(--shl)}
.img-wrap img{width:100%;height:auto;display:block}

/* Benefits */
.benefit-card{background:#fff;border:1px solid var(--bdr);border-radius:13px;padding:17px 18px;display:flex;align-items:center;gap:13px;transition:all .25s;height:100%}
.benefit-card:hover{transform:translateY(-4px);box-shadow:var(--sh);border-color:rgba(33,64,129,.2)}
.benefit-card .bc-ico{width:36px;height:36px;border-radius:10px;background:var(--blue);color:#fff;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:13px}
.benefit-card .bc-text{font-size:13px;font-weight:700;color:var(--dark);line-height:1.4}

/* FAQ via Bootstrap accordion */
.accordion-button{font-weight:700;font-size:14px;color:var(--dark);background:var(--lg);box-shadow:none!important}
.accordion-button:not(.collapsed){background:var(--lb);color:var(--blue)}
.accordion-button::after{filter:none}
.accordion-item{border:1.5px solid var(--bdr)!important;border-radius:11px!important;overflow:hidden;margin-bottom:10px}
.accordion-body{font-size:13.5px;color:var(--gray);line-height:1.7}

/* Overview band (improved) */
.overview-band{background:linear-gradient(135deg,var(--blue-dk),var(--blue));color:#fff;padding:50px 0;position:relative;overflow:hidden}
.overview-band::before{content:'';position:absolute;width:400px;height:400px;border-radius:50%;background:rgba(233,29,38,.07);top:-150px;right:-100px}
.overview-band h2{font-size:clamp(22px,3.5vw,32px);font-weight:900;color:#fff;line-height:1.2;position:relative;z-index:1}
.overview-band p{color:rgba(255,255,255,.8);font-size:14.5px;position:relative;z-index:1}

/* Coverage section */
.coverage-item{background:#fff;border-radius:14px;overflow:hidden;box-shadow:var(--sh);transition:all .3s;height:100%}
.coverage-item:hover{transform:translateY(-6px);box-shadow:var(--shl)}
.coverage-item-img{height:200px;overflow:hidden;background:var(--lb)}
.coverage-item-img img{width:100%;height:100%;object-fit:cover;transition:transform .4s}
.coverage-item:hover .coverage-item-img img{transform:scale(1.08)}
.coverage-item-body{padding:18px;text-align:center}
.coverage-item-title{font-size:15px;font-weight:800;color:var(--dark)}

/* Work process timeline */
.work-step{position:relative;padding-bottom:40px}
.work-step:not(:last-child)::after{content:'';position:absolute;left:50%;bottom:0;width:2px;height:40px;background:linear-gradient(180deg,var(--bdr),transparent)}
.work-step-num{width:48px;height:48px;border-radius:50%;background:var(--blue);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:900;font-size:16px;margin:0 auto 14px;box-shadow:0 4px 12px rgba(33,64,129,.2)}
.work-step-img{border-radius:12px;overflow:hidden;height:180px;background:var(--lb);margin-bottom:14px}
.work-step-img img{width:100%;height:100%;object-fit:cover}
.work-step-title{font-size:16px;font-weight:800;color:var(--dark);margin-bottom:8px;text-align:center}
.work-step-desc{font-size:13.5px;color:var(--gray);text-align:center;line-height:1.6}

/* CTA strip */
.cta-strip{background:linear-gradient(115deg,var(--blue-dk),var(--blue));border-radius:20px;padding:36px;position:relative;overflow:hidden;color:#fff}
.cta-strip::before{content:'';position:absolute;width:280px;height:280px;border-radius:50%;background:rgba(233,29,38,.1);top:-90px;right:-50px}
.cta-strip h3{font-size:clamp(18px,3vw,24px);font-weight:900;color:#fff;position:relative;z-index:1}
.cta-strip p{color:rgba(255,255,255,.75);font-size:13.5px;position:relative;z-index:1}

/* Modal */
.qf-label{font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.4px;color:var(--dark);margin-bottom:6px;display:block}
.qf-label .req{color:var(--red)}
.form-control,.form-select{border:1.5px solid var(--bdr);border-radius:9px;padding:10px 13px;font-size:13.5px;transition:border-color .2s,box-shadow .2s}
.form-control:focus,.form-select:focus{border-color:var(--blue);box-shadow:0 0 0 3px rgba(33,64,129,.1);outline:none}
.phone-group{display:flex;gap:7px}
.phone-group select{flex:0 0 110px}
.file-hint{font-size:10.5px;color:#9ca3af;margin-top:4px}
.consent-row{font-size:11.5px;color:var(--gray);display:flex;gap:8px;align-items:flex-start;margin:14px 0}
.qf-submit{width:100%;background:var(--red);color:#fff;border:none;border-radius:10px;padding:12px;font-weight:700;font-size:14.5px;transition:all .25s;cursor:pointer}
.qf-submit:hover{background:#c01820;transform:translateY(-2px)}
.qf-submit:disabled{opacity:.65;cursor:not-allowed}
#queryModal .modal-content{border-radius:18px;overflow:hidden;border:none}
#queryModal .modal-header{background:linear-gradient(135deg,var(--blue-dk),var(--blue));color:#fff;border:none;padding:20px 24px}
#queryModal .btn-close{filter:invert(1)}
#queryModal .modal-body{padding:24px}

@media(max-width:767px){
  .phone-group{flex-direction:column}
  .phone-group select{flex:none;width:100%}
  .work-step:not(:last-child)::after{left:24px}
  .work-step-num{width:48px;height:48px}
}
</style>

<!-- HERO + INTRO -->
<header class="svc-hero">
  <div class="container">
    <div class="crumb">
      <a href="<?php echo esc_url(home_url()); ?>">Home</a><i class="fas fa-chevron-right"></i>
      <a href="<?php echo esc_url(get_post_type_archive_link('service')); ?>">Services</a><i class="fas fa-chevron-right"></i>
      <span class="text-white"><?php echo esc_html($name); ?></span>
    </div>
    <h1><?php echo esc_html($name); ?></h1>
    <?php if ($short_desc): ?><p><?php echo esc_html($short_desc); ?></p><?php endif; ?>
  </div>
  <div class="container">
    <div class="intro-card shadow-sm">
      <div class="row align-items-center g-4">
        <div class="col-lg-8">
          <?php if ($badge): ?><span class="eyebrow"><i class="fas fa-circle" style="font-size:6px;"></i> <?php echo esc_html($badge); ?></span><?php endif; ?>
          <h2 style="font-size:clamp(19px,2.6vw,26px);font-weight:900;color:var(--blue);line-height:1.3;margin-bottom:13px;"><?php echo esc_html($intro_h); ?></h2>
          <?php if ($intro_p1): ?><p class="text-muted" style="font-size:14px;margin-bottom:10px;"><?php echo esc_html($intro_p1); ?></p><?php endif; ?>
          <?php if ($intro_p2): ?><p class="text-muted" style="font-size:14px;"><?php echo esc_html($intro_p2); ?></p><?php endif; ?>
        </div>
        <div class="col-lg-4 d-flex flex-column gap-2">
          <a href="tel:<?php echo esc_attr(get_option('admin_email')); ?>" class="btn-brand-blue justify-content-center"><i class="fas fa-phone"></i> Call Now</a>
          <button type="button" class="btn-outline-blue justify-content-center" data-bs-toggle="modal" data-bs-target="#queryModal">
            <i class="fas fa-calendar-check"></i> Book Appointment
          </button>
        </div>
      </div>
    </div>
  </div>
</header>

<!-- PROMO PANEL -->
<section class="section-pad">
  <div class="container">
    <div class="row g-4 align-items-stretch">
      <div class="col-lg-7">
        <div class="promo-img-card">
          <div class="trust-badge"><i class="fas fa-shield-heart"></i>100%<br>Trusted</div>
          <div>
            <div class="pi-logo"><?php echo esc_html($name); ?></div>
            <?php if ($time_tag): ?><div class="pi-tag"><i class="fas fa-plus-circle me-1"></i><?php echo esc_html($time_tag); ?></div><?php endif; ?>
            <?php if ($short_desc): ?><div class="pi-desc"><?php echo esc_html($short_desc); ?></div><?php endif; ?>
          </div>
          <?php if (!empty($features)): ?>
          <div class="feature-pill-row">
            <?php foreach (array_slice($features,0,3) as $feat): ?>
            <div class="feature-pill"><div class="fp-ico"><i class="fas fa-check"></i></div><div class="fp-title"><?php echo esc_html($feat); ?></div></div>
            <?php endforeach; ?>
          </div>
          <?php endif; ?>
        </div>
      </div>
      <div class="col-lg-5">
        <?php if ($thumb): ?>
        <div class="img-wrap h-100">
          <img src="<?php echo esc_url($thumb); ?>" alt="<?php echo esc_attr($name); ?>" class="w-100 h-100" style="object-fit:cover;">
        </div>
        <?php else: ?>
        <div class="d-flex align-items-center justify-content-center h-100 rounded-4" style="background:var(--lb);min-height:260px;">
          <i class="fas fa-heart-pulse" style="font-size:64px;color:var(--blue);opacity:.25"></i>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<!-- OVERVIEW SECTION (NEW) -->
<?php if ($ov_heading || $ov_desc || $ov_img_url): ?>
<section class="overview-band">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6">
        <span class="eyebrow on-dark">Overview</span>
        <?php if ($ov_heading): ?><h2><?php echo esc_html($ov_heading); ?></h2><?php endif; ?>
        <?php if ($ov_desc): ?><p class="mt-3"><?php echo esc_html($ov_desc); ?></p><?php endif; ?>
        <div class="d-flex gap-3 mt-4 flex-wrap">
          <button type="button" class="btn-white-blue" data-bs-toggle="modal" data-bs-target="#queryModal"><i class="fas fa-calendar-check"></i> Book Appointment</button>
          <a href="#" class="btn-outline-light"><i class="fas fa-comment-medical"></i> Consult Online</a>
        </div>
      </div>
      <?php if ($ov_img_url): ?>
      <div class="col-lg-6">
        <div class="img-wrap">
          <img src="<?php echo esc_url($ov_img_url); ?>" alt="Overview" class="w-100">
        </div>
      </div>
      <?php endif; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- WHY CHOOSE US (NEW - ENHANCED) -->
<?php if (!empty($features) || $why_desc || $why_img_url): ?>
<section class="section-pad">
  <div class="container">
    <div class="text-center mb-5">
      <span class="eyebrow">Why Us</span>
      <h2 class="section-title">Why Choose Our <em><?php echo esc_html($name); ?></em> Service?</h2>
    </div>
    <div class="row align-items-center g-5">
      <div class="col-lg-6">
        <?php if (!empty($features)): ?>
        <div class="row row-cols-1">
          <?php foreach ($features as $feat): ?>
          <div class="col"><div class="check-item"><div class="ci-ico"><i class="fas fa-check"></i></div><div class="ci-text"><?php echo esc_html($feat); ?></div></div></div>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
        <?php if ($why_desc): ?>
        <p style="margin-top:20px;font-size:14px;color:var(--gray);line-height:1.8"><?php echo esc_html($why_desc); ?></p>
        <?php endif; ?>
      </div>
      <div class="col-lg-6">
        <?php if ($why_img_url): ?>
        <div class="img-wrap">
          <img src="<?php echo esc_url($why_img_url); ?>" alt="Why Choose Us" class="w-100">
        </div>
        <?php elseif ($thumb): ?>
        <div class="img-wrap">
          <img src="<?php echo esc_url($thumb); ?>" alt="<?php echo esc_attr($name); ?>" class="w-100">
        </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- BENEFITS -->
<?php if (!empty($benefits)): ?>
<section class="section-pad" style="background:var(--lg);">
  <div class="container">
    <div class="text-center mb-5">
      <span class="eyebrow">Advantages</span>
      <h2 class="section-title">Benefits of This <em>Service</em></h2>
    </div>
    <div class="row g-3">
      <?php foreach ($benefits as $b): ?>
      <div class="col-md-4">
        <div class="benefit-card">
          <div class="bc-ico"><i class="fas <?php echo esc_attr($b['icon'] ?: 'fa-check'); ?>"></i></div>
          <div class="bc-text"><?php echo esc_html($b['text']); ?></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- COVERAGE AREAS (NEW - REPEATER) -->
<?php if (!empty($coverage_items)): ?>
<section class="section-pad">
  <div class="container">
    <div class="text-center mb-5">
      <span class="eyebrow">Geography</span>
      <h2 class="section-title"><?php echo $coverage_heading ?: 'Coverage Areas'; ?></h2>
      <?php if ($coverage_desc): ?><p class="section-sub mt-3"><?php echo esc_html($coverage_desc); ?></p><?php endif; ?>
    </div>
    <div class="row g-4">
      <?php foreach ($coverage_items as $area): ?>
      <div class="col-lg-3 col-md-6">
        <div class="coverage-item">
          <?php if ($area['image_id']): ?>
          <div class="coverage-item-img">
            <?php echo wp_get_attachment_image($area['image_id'], 'medium', false, ['class' => 'w-100']); ?>
          </div>
          <?php else: ?>
          <div class="coverage-item-img d-flex align-items-center justify-content-center">
            <i class="fas fa-map-pin" style="font-size:42px;color:var(--blue);opacity:.25"></i>
          </div>
          <?php endif; ?>
          <div class="coverage-item-body">
            <div class="coverage-item-title"><?php echo esc_html($area['title']); ?></div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- WORK PROCESS (NEW - REPEATER TIMELINE) -->
<?php if (!empty($workprocess)): ?>
<section class="section-pad" style="background:var(--lg);">
  <div class="container">
    <div class="text-center mb-5">
      <span class="eyebrow">Process</span>
      <h2 class="section-title">How Our <em>Service</em> Works</h2>
      <p class="section-sub mt-3">Step-by-step process to ensure the best care</p>
    </div>
    <div class="row justify-content-center">
      <div class="col-lg-10">
        <?php foreach ($workprocess as $index => $step): ?>
        <div class="work-step">
          <div class="work-step-num"><?php echo $index + 1; ?></div>
          <?php if ($step['image_id']): ?>
          <div class="work-step-img">
            <?php echo wp_get_attachment_image($step['image_id'], 'medium', false, ['class' => 'w-100']); ?>
          </div>
          <?php endif; ?>
          <div class="work-step-title"><?php echo esc_html($step['title']); ?></div>
          <div class="work-step-desc"><?php echo esc_html($step['desc']); ?></div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- FAQ (Bootstrap accordion) -->
<?php if (!empty($faqs)): ?>
<section class="section-pad">
  <div class="container">
    <div class="text-center mb-5">
      <span class="eyebrow">Support</span>
      <h2 class="section-title">Frequently Asked <em>Questions</em></h2>
    </div>
    <div class="row justify-content-center">
      <div class="col-lg-9">
        <div class="accordion" id="faqAcc">
          <?php foreach ($faqs as $i => $faq): ?>
          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button <?php echo $i===0?'':'collapsed'; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#faq<?php echo $i; ?>">
                Q: <?php echo esc_html($faq['q']); ?>
              </button>
            </h2>
            <div id="faq<?php echo $i; ?>" class="accordion-collapse collapse <?php echo $i===0?'show':''; ?>" data-bs-parent="#faqAcc">
              <div class="accordion-body"><?php echo nl2br(esc_html($faq['a'])); ?></div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- CTA STRIP -->
<section class="pb-5">
  <div class="container">
    <div class="cta-strip">
      <div class="row align-items-center g-4">
        <div class="col-lg-8">
          <h3>Need urgent assistance?</h3>
          <p class="mb-0">Our 24/7 coordination team is ready to help. Submit a query and we'll respond immediately.</p>
        </div>
        <div class="col-lg-4 d-flex gap-2 justify-content-lg-end flex-wrap">
          <button type="button" class="btn-white-blue" data-bs-toggle="modal" data-bs-target="#queryModal"><i class="fas fa-paper-plane"></i> Send Query</button>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- QUERY MODAL -->
<div class="modal fade" id="queryModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><i class="fas fa-paper-plane me-2"></i>Submit a Query</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form id="svcQueryForm" enctype="multipart/form-data" novalidate>
          <input type="hidden" name="action" value="svc_query_submit">
          <input type="hidden" name="nonce" value="<?php echo esc_attr(wp_create_nonce('svc_query')); ?>">
          <input type="hidden" name="svc_id" value="<?php echo $pid; ?>">
          <input type="hidden" name="sq_service_name" value="<?php echo esc_attr($name); ?>">
          <input type="hidden" id="sqCountryHidden" name="sq_country" value="">
          <input type="hidden" id="sqCodeHidden" name="sq_country_code" value="">

          <div class="row g-3">
            <div class="col-md-6">
              <label class="qf-label">Full Name <span class="req">*</span></label>
              <input type="text" name="sq_name" class="form-control" placeholder="Enter your full name" required>
            </div>
            <div class="col-md-6">
              <label class="qf-label">Email Address <span class="req">*</span></label>
              <input type="email" name="sq_email" class="form-control" placeholder="Enter your email address" required>
            </div>

            <div class="col-md-6">
              <label class="qf-label">Phone Number <span class="req">*</span></label>
              <div class="phone-group">
                <select class="form-select" id="sqDialSelect" onchange="sqSetDial(this)">
                  <?php foreach ($countries as $c): ?>
                  <option value="<?php echo esc_attr($c['code']); ?>" data-dial="<?php echo esc_attr($c['dial']); ?>" data-country="<?php echo esc_attr($c['name']); ?>" <?php echo $c['code']==='BD'?'selected':''; ?>>
                    <?php echo $c['flag'].' '.$c['dial']; ?>
                  </option>
                  <?php endforeach; ?>
                </select>
                <input type="tel" name="sq_phone" id="sqPhone" class="form-control" placeholder="Enter your phone number" maxlength="15" required>
              </div>
            </div>
            <div class="col-md-6">
              <label class="qf-label">Select Country</label>
              <select class="form-select" id="sqCountrySelect" onchange="document.getElementById('sqCountryHidden').value=this.value">
                <?php foreach ($countries as $c): ?>
                <option value="<?php echo esc_attr($c['name']); ?>" <?php echo $c['code']==='BD'?'selected':''; ?>><?php echo esc_html($c['name']); ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="col-12">
              <label class="qf-label">Medical Details</label>
              <textarea name="sq_medical" class="form-control" rows="3" placeholder="Enter your medical details"></textarea>
            </div>

            <div class="col-md-6">
              <label class="qf-label"><i class="fas fa-passport me-1"></i> Upload Passport</label>
              <input type="file" name="sq_passport" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
              <div class="file-hint">PDF, JPG, JPEG, PNG (Max 5MB)</div>
            </div>
            <div class="col-md-6">
              <label class="qf-label"><i class="fas fa-file-medical me-1"></i> Medical Document</label>
              <input type="file" name="sq_document" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
              <div class="file-hint">PDF, JPG, JPEG, PNG (Max 5MB)</div>
            </div>
          </div>

          <div class="consent-row">
            <input type="checkbox" required>
            <label>I have read and agree to the <a href="#" style="color:var(--blue);font-weight:600;">Terms and Conditions</a> and <a href="#" style="color:var(--blue);font-weight:600;">Privacy Policy</a></label>
          </div>

          <button type="submit" class="qf-submit" id="sqSubmitBtn"><i class="fas fa-paper-plane me-2"></i>Send Query</button>
        </form>

        <div id="sqFormSuccess" class="text-center py-4" style="display:none;">
          <i class="fas fa-circle-check" style="font-size:48px;color:#16a34a;"></i>
          <h5 class="mt-3 mb-1" style="color:var(--dark);font-weight:800;">Query Submitted!</h5>
          <p class="text-muted small mb-0">Reference: <strong id="sqRefNum">#0000</strong><br>Our team will contact you within 24 hours.</p>
        </div>
      </div>
    </div>
  </div>
</div>

<?php get_footer(); ?>

<script>
function sqSetDial(sel){
  if (!sel) return;
  var opt = sel.options[sel.selectedIndex];
  document.getElementById('sqCodeHidden').value = opt.getAttribute('data-dial') || '';
  var ctrySel = document.getElementById('sqCountrySelect');
  var ctryName = opt.getAttribute('data-country');
  if (ctrySel && ctryName) {
    for (var i=0;i<ctrySel.options.length;i++){
      if (ctrySel.options[i].value === ctryName){ ctrySel.selectedIndex=i; break; }
    }
    document.getElementById('sqCountryHidden').value = ctryName;
  }
}

document.addEventListener('DOMContentLoaded', function(){
  var dial = document.getElementById('sqDialSelect');
  if (dial) sqSetDial(dial);

  var phone = document.getElementById('sqPhone');
  if (phone) {
    phone.addEventListener('input', function(){
      var digits = this.value.replace(/\D/g,'');
      if (digits.length > 15) this.value = digits.slice(0,15);
    });
  }

  var form = document.getElementById('svcQueryForm');
  if (form) {
    form.addEventListener('submit', function(e){
      e.preventDefault();
      if (!form.checkValidity()) {
        form.classList.add('was-validated');
        return;
      }
      var btn = document.getElementById('sqSubmitBtn');
      btn.disabled = true;
      btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Sending…';
      fetch('<?php echo esc_js(admin_url("admin-ajax.php")); ?>', {
        method:'POST',
        body: new FormData(form),
        credentials:'same-origin',
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
      })
      .then(function(r){ return r.json(); })
      .then(function(res){
        form.style.display='none';
        document.getElementById('sqFormSuccess').style.display='block';
        if (res.success && res.data && res.data.id) {
          document.getElementById('sqRefNum').textContent = 'SQ-' + String(res.data.id).padStart(4,'0');
        }
      })
      .catch(function(error){
        console.error('Error:', error);
        form.style.display='none';
        document.getElementById('sqFormSuccess').style.display='block';
      });
    });
  }
});
</script>

<?php endwhile; ?>
<?php wp_footer(); ?>
