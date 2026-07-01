<?php
/**
 * Template Name: Doctors Page
 */
get_header();

/* ── Pull all doctors ── */
$doctor_query = new WP_Query([
    'post_type'      => 'doctor',
    'post_status'    => 'publish',
    'posts_per_page' => -1,
    'orderby'        => 'title',
    'order'          => 'ASC',
]);

$specialties = [];
if ( $doctor_query->have_posts() ) {
    foreach ( $doctor_query->posts as $p ) {
        $sp = get_post_meta( $p->ID, 'specialty', true );
        if ( $sp && ! in_array($sp, $specialties) ) $specialties[] = $sp;
    }
    sort($specialties);
}
$total       = $doctor_query->found_posts;
$all_doctors = get_posts(['post_type'=>'doctor','post_status'=>'publish','numberposts'=>-1,'orderby'=>'title','order'=>'ASC']);
$countries   = function_exists('apt_countries') ? apt_countries() : [];
?>

<style>
/* ================================================================
   DOCTORS PAGE — 4-Column Interactive Design
   #214081 | #162C60 | #E91D26 | #EEF3FB | #F9FAFB
   ================================================================ */
:root{
  --blue:#214081;--blue-dk:#162C60;--red:#E91D26;
  --lb:#EEF3FB;--lg:#F9FAFB;--white:#fff;
  --dark:#1B2436;--gray:#6B7280;--bdr:#E5E7EB;
  --r:14px;--sh:0 2px 16px rgba(33,64,129,.08);
  --shl:0 12px 40px rgba(33,64,129,.18);
}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
a{text-decoration:none;color:inherit}
img{max-width:100%;display:block}
.dg-wrap{max-width:1360px;margin:0 auto;padding:0 24px}

/* ── HERO ── */
.dg-hero{
  background:linear-gradient(135deg,var(--blue-dk) 0%,var(--blue) 55%,#2a5db0 100%);
  padding:34px 0 30px;position:relative;overflow:hidden;
}
.dg-hero::before{content:'';position:absolute;width:700px;height:700px;border-radius:50%;
  background:rgba(233,29,38,.06);top:-250px;right:-120px;pointer-events:none}
.dg-hero::after{content:'';position:absolute;width:400px;height:400px;border-radius:50%;
  background:rgba(255,255,255,.04);bottom:-120px;left:-80px;pointer-events:none}

.dg-hero-inner{
  position:relative;z-index:1;
  display:flex;align-items:center;justify-content:space-between;
  gap:20px;flex-wrap:wrap;
}
.dg-hero-left{flex:1;min-width:280px}
.dg-eyebrow{
  display:inline-flex;align-items:center;gap:7px;
  background:rgba(233,29,38,.15);border:1px solid rgba(233,29,38,.3);
  color:#ff8888;font-size:11px;font-weight:700;letter-spacing:1.5px;
  text-transform:uppercase;padding:5px 14px;border-radius:40px;margin-bottom:16px;
}
.dg-hero-left h1{
  font-size:clamp(28px,4vw,50px);font-weight:900;color:#fff;
  line-height:1.1;margin-bottom:12px;letter-spacing:-.5px;
}
.dg-hero-left h1 em{color:var(--red);font-style:normal}
.dg-hero-left p{font-size:15px;color:rgba(255,255,255,.68);line-height:1.7;max-width:420px}

.dg-hero-stats{
  display:flex;flex-direction:row;gap:12px;flex-shrink:0;
}
.dg-hero-stat{
  background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.14);
  border-radius:12px;padding:16px 24px;display:flex;align-items:center;gap:14px;
  min-width:200px;backdrop-filter:blur(4px);
}
.dg-hero-stat-ico{
  width:40px;height:40px;border-radius:10px;
  background:rgba(255,255,255,.15);
  display:flex;align-items:center;justify-content:center;flex-shrink:0;
}
.dg-hero-stat-ico i{font-size:18px;color:#fff}
.dg-hero-stat-num{font-size:24px;font-weight:900;color:#fff;line-height:1}
.dg-hero-stat-lbl{font-size:11px;color:rgba(255,255,255,.55);font-weight:600;text-transform:uppercase;letter-spacing:.6px;margin-top:2px}

/* ── STICKY FILTER + SEARCH ── */
.dg-filter-bar{
  background:var(--white);border-bottom:2px solid var(--bdr);
  position:sticky;top:0;z-index:200;
  box-shadow:0 4px 20px rgba(33,64,129,.08);
}
.dg-filter-inner{
  display:flex;align-items:center;gap:12px;padding:14px 0;
  overflow-x:auto;scrollbar-width:none;
}
.dg-filter-inner::-webkit-scrollbar{display:none}
.dg-search{
  position:relative;flex-shrink:0;
}
.dg-search input{
  width:240px;padding:9px 14px 9px 38px;
  border:1.5px solid var(--bdr);border-radius:40px;
  font-size:13px;color:var(--dark);outline:none;
  transition:all .2s;background:var(--lg);
}
.dg-search input:focus{border-color:var(--blue);background:var(--white);box-shadow:0 0 0 3px rgba(33,64,129,.08)}
.dg-search input::placeholder{color:#9ca3af}
.dg-search-ico{position:absolute;left:12px;top:50%;transform:translateY(-50%);color:var(--gray);font-size:13px}
.dg-divider{width:1px;height:32px;background:var(--bdr);flex-shrink:0}
.dg-pills{display:flex;gap:6px;flex-wrap:nowrap}
.dg-pill{
  white-space:nowrap;padding:7px 16px;border-radius:40px;
  border:1.5px solid var(--bdr);background:var(--white);
  color:var(--gray);font-size:12.5px;font-weight:700;cursor:pointer;
  transition:all .2s;flex-shrink:0;font-family:inherit;
}
.dg-pill:hover{border-color:var(--blue);color:var(--blue)}
.dg-pill.active{background:var(--blue);border-color:var(--blue);color:#fff}
.dg-pill.active-red{background:var(--red);border-color:var(--red);color:#fff}
.dg-count-badge{
  margin-left:auto;flex-shrink:0;
  font-size:12px;color:var(--gray);font-weight:700;
  background:var(--lg);border:1px solid var(--bdr);
  padding:5px 14px;border-radius:40px;white-space:nowrap;
}

/* ── MAIN SECTION ── */
.dg-section{padding:48px 0 80px}

/* ── 4-COLUMN GRID ── */
.dg-grid{
  display:grid;
  grid-template-columns:repeat(4,1fr);
  gap:22px;
}
@media(max-width:1100px){.dg-grid{grid-template-columns:repeat(3,1fr)}}
@media(max-width:820px) {.dg-grid{grid-template-columns:repeat(2,1fr)}}
@media(max-width:520px) {.dg-grid{grid-template-columns:1fr}}

/* ── DOCTOR CARD (Interactive) ── */
.dg-card{
  background:var(--white);border-radius:var(--r);
  border:1.5px solid var(--bdr);overflow:hidden;
  box-shadow:var(--sh);
  transition:transform .3s cubic-bezier(.4,0,.2,1),
             box-shadow .3s,border-color .3s;
  display:flex;flex-direction:column;
  cursor:pointer;position:relative;
}
.dg-card:hover{
  transform:translateY(-6px) scale(1.01);
  box-shadow:var(--shl);
  border-color:rgba(33,64,129,.25);
}
/* Hover reveal overlay */
.dg-card-hover-overlay{
  position:absolute;inset:0;
  background:linear-gradient(180deg,transparent 35%,rgba(22,44,96,.95) 100%);
  opacity:0;transition:opacity .3s;z-index:2;
  display:flex;flex-direction:column;justify-content:flex-end;
  padding:20px;
}
.dg-card:hover .dg-card-hover-overlay{opacity:1}
.dg-card-hover-actions{
  display:flex;gap:8px;margin-top:10px;
}
.dg-hover-btn{
  flex:1;padding:9px 10px;border-radius:8px;
  font-size:12px;font-weight:700;border:none;cursor:pointer;
  display:flex;align-items:center;justify-content:center;gap:5px;
  transition:all .2s;
}
.dg-hover-btn-profile{background:rgba(255,255,255,.15);color:#fff;border:1px solid rgba(255,255,255,.25)}
.dg-hover-btn-profile:hover{background:rgba(255,255,255,.25)}
.dg-hover-btn-book{background:var(--red);color:#fff}
.dg-hover-btn-book:hover{background:#c01820}
.dg-card-hover-name{font-size:15px;font-weight:800;color:#fff;margin-bottom:3px}
.dg-card-hover-spec{font-size:12px;color:rgba(255,255,255,.7);font-weight:600}

/* Image */
.dg-card-img{
  position:relative;height:220px;overflow:hidden;
  background:linear-gradient(135deg,#dce8fb,#c4d8f5);
}
.dg-card-img img{
  width:100%;height:100%;object-fit:cover;object-position:top center;
  transition:transform .5s ease;display:block;
}
.dg-card:hover .dg-card-img img{transform:scale(1.08)}
.dg-card-img-ph{
  width:100%;height:100%;display:flex;align-items:center;justify-content:center;
}
.dg-card-img-ph i{font-size:64px;color:var(--blue);opacity:.2}

/* Badges on image */
.dg-img-badges{position:absolute;top:10px;left:10px;right:10px;display:flex;justify-content:space-between;align-items:flex-start;z-index:3}
.dg-badge-spec{
  background:var(--blue);color:#fff;
  font-size:10px;font-weight:800;letter-spacing:.4px;text-transform:uppercase;
  padding:4px 10px;border-radius:6px;
  box-shadow:0 2px 8px rgba(33,64,129,.4);
}
.dg-badge-exp{
  background:rgba(22,44,96,.82);backdrop-filter:blur(4px);
  color:#fff;font-size:10px;font-weight:700;
  padding:4px 9px;border-radius:6px;
  border:1px solid rgba(255,255,255,.18);
}

/* Rating bar */
.dg-rating{
  position:absolute;bottom:0;left:0;right:0;
  background:linear-gradient(135deg,var(--blue-dk),var(--blue));
  padding:7px 12px;display:flex;align-items:center;gap:8px;z-index:3;
}
.dg-stars{display:flex;gap:2px}
.dg-stars i{font-size:10px;color:#fbbf24}
.dg-rating-txt{font-size:11px;font-weight:700;color:rgba(255,255,255,.85)}

/* Card body */
.dg-card-body{padding:14px 16px;flex:1;display:flex;flex-direction:column;gap:6px}
.dg-card-hosp{
  font-size:10.5px;font-weight:700;color:var(--blue);
  text-transform:uppercase;letter-spacing:.6px;
  display:flex;align-items:center;gap:4px;
}
.dg-card-hosp i{font-size:9px;opacity:.7}
.dg-card-name{
  font-size:15px;font-weight:800;color:var(--dark);
  line-height:1.25;
}
.dg-card-spec{
  font-size:12px;color:var(--gray);font-weight:500;
}
.dg-card-tags{display:flex;flex-wrap:wrap;gap:4px;margin-top:2px}
.dg-card-tag{
  background:var(--lb);color:var(--blue);
  font-size:10px;font-weight:700;padding:2px 8px;border-radius:4px;
}
.dg-card-tag-more{background:#f3f4f6;color:var(--gray)}

/* Card footer */
.dg-card-footer{
  padding:10px 16px;border-top:1px solid var(--bdr);
  display:flex;align-items:center;justify-content:space-between;
  background:var(--lg);gap:8px;
}
.dg-card-lang{font-size:11px;color:var(--gray);display:flex;align-items:center;gap:4px}
.dg-card-lang i{color:var(--blue);font-size:10px}
.dg-book-mini{
  display:flex;align-items:center;gap:5px;
  background:var(--blue);color:#fff;font-size:11.5px;font-weight:700;
  padding:7px 12px;border-radius:7px;border:none;cursor:pointer;
  transition:all .2s;white-space:nowrap;
}
.dg-book-mini:hover{background:var(--blue-dk)}

/* ── EMPTY ── */
.dg-empty{grid-column:1/-1;text-align:center;padding:72px 24px;color:var(--gray)}
.dg-empty i{font-size:48px;color:var(--bdr);display:block;margin-bottom:14px}

/* ── MODAL ── */
.dg-modal-overlay{
  display:none;position:fixed;inset:0;z-index:9999;
  background:rgba(12,20,40,.65);backdrop-filter:blur(6px);
  align-items:center;justify-content:center;padding:20px;
}
.dg-modal-overlay.open{display:flex}
.dg-modal{
  background:var(--white);border-radius:20px;width:100%;max-width:520px;
  max-height:92vh;overflow-y:auto;
  box-shadow:0 32px 80px rgba(0,0,0,.35);
  animation:dgModalIn .28s cubic-bezier(.4,0,.2,1);
}
@keyframes dgModalIn{from{opacity:0;transform:scale(.93) translateY(24px)}to{opacity:1;transform:scale(1) translateY(0)}}

.dg-modal-head{
  background:linear-gradient(135deg,var(--blue-dk) 0%,var(--blue) 100%);
  padding:22px 26px;display:flex;align-items:flex-start;justify-content:space-between;gap:12px;
  position:sticky;top:0;z-index:1;border-radius:20px 20px 0 0;
}
.dg-modal-head h2{font-size:17px;font-weight:800;color:#fff;margin-bottom:3px}
.dg-modal-head p{font-size:12px;color:rgba(255,255,255,.6)}
.dg-modal-x{
  background:rgba(255,255,255,.15);border:none;color:#fff;
  width:30px;height:30px;border-radius:50%;cursor:pointer;
  font-size:17px;display:flex;align-items:center;justify-content:center;
  flex-shrink:0;line-height:1;transition:background .2s;
}
.dg-modal-x:hover{background:rgba(255,255,255,.28)}
.dg-modal-body{padding:22px 26px}

/* Doctor preview strip in modal */
.dg-modal-doctor-strip{
  display:flex;align-items:center;gap:12px;
  background:var(--lb);border:1px solid rgba(33,64,129,.15);
  border-radius:10px;padding:12px 14px;margin-bottom:18px;
}
.dg-modal-dr-img{
  width:48px;height:48px;border-radius:50%;overflow:hidden;
  background:var(--blue);display:flex;align-items:center;justify-content:center;flex-shrink:0;
  border:2px solid rgba(33,64,129,.2);
}
.dg-modal-dr-img img{width:100%;height:100%;object-fit:cover;object-position:top}
.dg-modal-dr-img i{font-size:20px;color:#fff}
.dg-modal-dr-name{font-size:14px;font-weight:800;color:var(--dark)}
.dg-modal-dr-spec{font-size:12px;color:var(--blue);font-weight:600;margin-top:2px}

/* Form fields */
.dg-field{margin-bottom:14px}
.dg-label{display:block;font-size:10.5px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--dark);margin-bottom:5px}
.dg-label em{color:var(--red);font-style:normal;margin-left:2px}
.dg-input,.dg-select,.dg-textarea{
  width:100%;padding:10px 13px;border-radius:9px;
  border:1.5px solid var(--bdr);background:var(--white);
  font-size:13.5px;color:var(--dark);outline:none;font-family:inherit;
  transition:border-color .2s,box-shadow .2s;
}
.dg-input:focus,.dg-select:focus,.dg-textarea:focus{
  border-color:var(--blue);box-shadow:0 0 0 3px rgba(33,64,129,.09);
}
.dg-input::placeholder{color:#9ca3af}
.dg-textarea{resize:vertical;min-height:80px}
.dg-select{
  cursor:pointer;appearance:none;
  background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6'%3E%3Cpath fill='%236B7280' d='M0 0l5 6 5-6z'/%3E%3C/svg%3E");
  background-repeat:no-repeat;background-position:right 13px center;padding-right:34px;
}
.dg-phone-wrap{display:flex;gap:7px}
.dg-dial{
  flex-shrink:0;width:120px;padding:10px 8px;
  border-radius:9px;border:1.5px solid var(--bdr);background:var(--lg);
  font-size:12.5px;color:var(--dark);cursor:pointer;appearance:none;outline:none;
  background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6'%3E%3Cpath fill='%236B7280' d='M0 0l5 6 5-6z'/%3E%3C/svg%3E");
  background-repeat:no-repeat;background-position:right 8px center;padding-right:24px;
  transition:border-color .2s;
}
.dg-dial:focus{border-color:var(--blue);box-shadow:0 0 0 3px rgba(33,64,129,.09)}

.dg-submit{
  width:100%;padding:13px;border-radius:10px;
  background:var(--red);color:#fff;font-size:15px;font-weight:700;
  border:none;cursor:pointer;margin-top:4px;
  display:flex;align-items:center;justify-content:center;gap:7px;
  transition:all .25s;
}
.dg-submit:hover{background:#c01820;transform:translateY(-2px);box-shadow:0 8px 24px rgba(233,29,38,.35)}
.dg-submit:disabled{opacity:.6;transform:none;cursor:not-allowed}
.dg-form-note{font-size:11px;color:var(--gray);text-align:center;margin-top:10px}
.dg-form-note i{color:var(--blue)}

/* Success */
.dg-success{display:none;text-align:center;padding:32px 16px}
.dg-succ-ico{
  width:72px;height:72px;border-radius:50%;
  background:rgba(22,163,74,.1);
  display:flex;align-items:center;justify-content:center;
  margin:0 auto 18px;animation:dgPop .45s .1s ease both;
}
@keyframes dgPop{from{transform:scale(0)}to{transform:scale(1)}}
.dg-succ-ico i{font-size:30px;color:#16a34a}
.dg-success h3{font-size:19px;font-weight:800;color:var(--dark);margin-bottom:8px}
.dg-success p{font-size:13.5px;color:var(--gray);line-height:1.7}
.dg-success-ref{
  display:inline-block;margin-top:14px;
  background:var(--lb);border:1px solid rgba(33,64,129,.2);
  border-radius:9px;padding:9px 22px;font-size:14px;font-weight:800;color:var(--blue);
}

/* ── ANIMATIONS ── */
@keyframes dgUp{from{opacity:0;transform:translateY(24px)}to{opacity:1;transform:translateY(0)}}
.dg-card{animation:dgUp .4s ease both}
.dg-card:nth-child(1){animation-delay:.04s}.dg-card:nth-child(2){animation-delay:.08s}
.dg-card:nth-child(3){animation-delay:.12s}.dg-card:nth-child(4){animation-delay:.16s}
.dg-card:nth-child(5){animation-delay:.20s}.dg-card:nth-child(6){animation-delay:.24s}
.dg-card:nth-child(7){animation-delay:.28s}.dg-card:nth-child(8){animation-delay:.32s}

/* ── RESPONSIVE ── */
@media(max-width:768px){
  .dg-hero-inner{flex-direction:column}
  .dg-hero-stats{flex-direction:row;flex-wrap:wrap}
  .dg-hero-stat{min-width:140px;padding:12px 16px}
}
@media(max-width:520px){
  .dg-search input{width:180px}
  .dg-hero-stats{flex-direction:row;}
}
</style>

<!-- ══ HERO ═══════════════════════════════════════════════ -->
<section class="dg-hero">
  <div class="dg-wrap">
    <div class="dg-hero-inner">
      <div class="dg-hero-left">
        <div class="dg-eyebrow">
          <i class="fas fa-user-doctor"></i> Expert Medical Team
        </div>
        <h1>Meet Our <em>Specialist</em> Doctors</h1>
        <p>Internationally trained specialists dedicated to world-class care — book a direct appointment in seconds.</p>
      </div>
      <div class="dg-hero-stats">
        <div class="dg-hero-stat">
          <div class="dg-hero-stat-ico"><i class="fas fa-user-doctor"></i></div>
          <div>
            <div class="dg-hero-stat-num"><?php echo $total; ?>+</div>
            <div class="dg-hero-stat-lbl">Specialists</div>
          </div>
        </div>

        
        <div class="dg-hero-stat">
          <div class="dg-hero-stat-ico"><i class="fas fa-clock"></i></div>
          <div>
            <div class="dg-hero-stat-num">24h</div>
            <div class="dg-hero-stat-lbl">Response</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ══ STICKY FILTER BAR ══════════════════════════════════ -->
<div class="dg-filter-bar">
  <div class="dg-wrap">
    <div class="dg-filter-inner">
      <div class="dg-search">
        <i class="fas fa-search dg-search-ico"></i>
        <input type="text" id="dgSearch" placeholder="Search by name…" oninput="dgFilter()">
      </div>
      <?php if (!empty($specialties)) : ?>
      <div class="dg-divider"></div>
      <div class="dg-pills">
        <button class="dg-pill active" onclick="dgSetFilter('all',this)">All Doctors</button>
        <?php foreach ($specialties as $sp) : ?>
        <button class="dg-pill" onclick="dgSetFilter('<?php echo esc_js(sanitize_title($sp)); ?>',this)">
          <?php echo esc_html($sp); ?>
        </button>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
      <span class="dg-count-badge" id="dgCount"><?php echo $total; ?> doctors</span>
    </div>
  </div>
</div>

<!-- ══ DOCTOR GRID ════════════════════════════════════════ -->
<section class="dg-section">
  <div class="dg-wrap">
    <div class="dg-grid" id="dgGrid">
    <?php
    if ( $doctor_query->have_posts() ) :
      while ( $doctor_query->have_posts() ) :
        $doctor_query->the_post();
        $pid        = get_the_ID();
        $specialty  = get_post_meta($pid,'specialty',true);
        $hospital   = get_post_meta($pid,'hospital',true);
        $language   = get_post_meta($pid,'language',true);
        $experience = get_post_meta($pid,'experience',true);
        $shortdesc  = get_post_meta($pid,'short_description',true);
        $rating     = get_post_meta($pid,'rating',true);
        $treatments = get_post_meta($pid,'treatments_services',true);
        if(!is_array($treatments)) $treatments = [];

        $thumb_url = get_the_post_thumbnail_url($pid,'medium_large');
        $permalink = get_permalink($pid);
        $sp_slug   = $specialty ? sanitize_title($specialty) : '';
        $name      = get_the_title();
        $rating_n  = $rating ? floatval($rating) : 0;
        $rating_n  = min(5, max(0, $rating_n));
    ?>
    <div class="dg-card"
         data-name="<?php echo esc_attr(strtolower($name)); ?>"
         data-specialty="<?php echo esc_attr($sp_slug); ?>">

      <!-- Image -->
      <div class="dg-card-img" style="position:relative">
        <?php if ($thumb_url) : ?>
        <a href="<?php echo esc_url($permalink); ?>">
                  <img src="<?php echo esc_url($thumb_url); ?>" alt="<?php echo esc_attr($name); ?>" loading="lazy"> 
        </a>
 
        <?php else : ?>
        <div class="dg-card-img-ph"><i class="fas fa-user-doctor"></i></div>
        <?php endif; ?>

        <!-- Badges -->
  

        <!-- Rating bar -->
        <?php if ($rating_n > 0) : ?>
        <div class="dg-rating">
          <div class="dg-stars">
            <?php for($s=1;$s<=5;$s++): ?>
            <i class="<?php echo $s<=$rating_n?'fas':'far'; ?> fa-star"></i>
            <?php endfor; ?>
          </div>
          <span class="dg-rating-txt"><?php echo number_format($rating_n,1); ?> / 5.0</span>
        </div>
        <?php endif; ?>

        <!-- Hover overlay -->
        <div class="dg-card-hover-overlay">
          <div class="dg-card-hover-name"><?php echo esc_html($name); ?></div>
          <?php if ($specialty) : ?>
          <div class="dg-card-hover-spec"><?php echo esc_html($specialty); ?></div>
          <?php endif; ?>
          <div class="dg-card-hover-actions">
            <a href="<?php echo esc_url($permalink); ?>" class="dg-hover-btn dg-hover-btn-profile">
              <i class="fas fa-user"></i> Profile
            </a>
            <button class="dg-hover-btn dg-hover-btn-book"
                    onclick="event.stopPropagation();dgOpenModal(<?php echo $pid; ?>,'<?php echo esc_js($name); ?>','<?php echo esc_js($specialty); ?>','<?php echo esc_js($thumb_url); ?>')">
              <i class="fas fa-calendar-plus"></i> Book
            </button>
          </div>
        </div>
      </div>

      <!-- Body -->
      <div class="dg-card-body">
        <?php if ($hospital) : ?>
        <div class="dg-card-hosp">
          <i class="fas fa-hospital-alt"></i> <?php echo esc_html($hospital); ?>
        </div>
        <?php endif; ?>
        <div class="dg-card-name"><?php echo esc_html($name); ?></div>
        <?php if ($specialty) : ?>
        <div class="dg-card-spec"><?php echo esc_html($specialty); ?></div>
        <?php endif; ?>
        <?php if (!empty($treatments)) : ?>
        <div class="dg-card-tags">
          <?php foreach (array_slice($treatments,0,2) as $t) : ?>
          <span class="dg-card-tag"><?php echo esc_html($t); ?></span>
          <?php endforeach; ?>
          <?php if (count($treatments)>2) : ?>
          <span class="dg-card-tag dg-card-tag-more">+<?php echo count($treatments)-2; ?></span>
          <?php endif; ?>
        </div>
        <?php endif; ?>
      </div>

      <!-- Footer -->
      <div class="dg-card-footer">
        <?php if ($language) : ?>
        <div class="dg-card-lang">
          <i class="fas fa-language"></i> <?php echo esc_html($language); ?>
        </div>
        <?php else : ?><span></span><?php endif; ?>
        <button class="dg-book-mini"
                onclick="dgOpenModal(<?php echo $pid; ?>,'<?php echo esc_js($name); ?>','<?php echo esc_js($specialty); ?>','<?php echo esc_js($thumb_url); ?>')">
          <i class="fas fa-calendar-plus"></i> Book
        </button>
      </div>

    </div>
    <?php
      endwhile;
      wp_reset_postdata();
    else :
    ?>
    <div class="dg-empty">
      <i class="fas fa-user-doctor"></i>
      <p>No doctors found yet.</p>
    </div>
    <?php endif; ?>
    </div>
  </div>
</section>

<!-- ══ APPOINTMENT MODAL ══════════════════════════════════ -->
<div class="dg-modal-overlay" id="dgModal">
  <div class="dg-modal">
    <div class="dg-modal-head">
      <div>
        <h2>📅 Book Appointment</h2>
        <p>We'll confirm within 24 hours</p>
      </div>
      <button class="dg-modal-x" onclick="dgCloseModal()">&#215;</button>
    </div>
    <div class="dg-modal-body">

      <!-- Success -->
      <div class="dg-success" id="dgSuccess">
        <div class="dg-succ-ico"><i class="fas fa-check"></i></div>
        <h3>Appointment Submitted!</h3>
        <p>Our team will contact you within <strong>24 hours</strong> to confirm your appointment.</p>
        <div class="dg-success-ref" id="dgSuccessRef">Ref: DR-0000</div>
      </div>

      <!-- Form -->
      <form id="dgForm" style="display:block">
        <input type="hidden" name="action" value="dr_appointment_submit">
        <input type="hidden" name="nonce"  value="<?php echo wp_create_nonce('dr_appointment'); ?>">

        <!-- Doctor preview -->
        <div class="dg-modal-doctor-strip" id="dgDocStrip">
          <div class="dg-modal-dr-img" id="dgDocImg">
            <i class="fas fa-user-doctor"></i>
          </div>
          <div>
            <div class="dg-modal-dr-name" id="dgDocName">Select a Doctor</div>
            <div class="dg-modal-dr-spec" id="dgDocSpec">—</div>
          </div>
        </div>

        <!-- Doctor selector -->
        <div class="dg-field">
          <label class="dg-label">Doctor <em>*</em></label>
          <select name="dr_doctor_id" id="dgDoctorSel" class="dg-select" onchange="dgUpdateDoctor(this)" required>
            <option value="">— Select a Doctor —</option>
            <?php foreach ($all_doctors as $dr) :
              $dsp = get_post_meta($dr->ID,'specialty',true);
              $dth = get_the_post_thumbnail_url($dr->ID,'thumbnail') ?: '';
            ?>
            <option value="<?php echo $dr->ID; ?>"
                    data-name="<?php echo esc_attr($dr->post_title); ?>"
                    data-spec="<?php echo esc_attr($dsp); ?>"
                    data-thumb="<?php echo esc_attr($dth); ?>">
              <?php echo esc_html($dr->post_title); ?><?php if($dsp) echo ' — '.esc_html($dsp); ?>
            </option>
            <?php endforeach; ?>
          </select>
        </div>

        <!-- Name -->
        <div class="dg-field">
          <label class="dg-label">Full Name <em>*</em></label>
          <input type="text" name="dr_name" class="dg-input" placeholder="Your full name" required>
        </div>

        <!-- Email -->
        <div class="dg-field">
          <label class="dg-label">Email Address <em>*</em></label>
          <input type="email" name="dr_email" class="dg-input" placeholder="your@email.com" required>
        </div>

        <!-- Phone + Country -->
        <div class="dg-field">
          <label class="dg-label">Phone / WhatsApp <em>*</em></label>
          <div class="dg-phone-wrap">
            <select class="dg-dial" id="dgDialSel" onchange="dgSetDial(this)">
              <option value="">Flag</option>
              <?php foreach ($countries as $c) : ?>
              <option value="<?php echo esc_attr($c['code']); ?>"
                      data-dial="<?php echo esc_attr($c['dial']); ?>"
                      data-country="<?php echo esc_attr($c['name']); ?>">
                <?php echo $c['flag'].' '.$c['dial']; ?>
              </option>
              <?php endforeach; ?>
            </select>
            <input type="hidden" name="dr_country"      id="dgCountry" value="">
            <input type="hidden" name="dr_country_code" id="dgCode" value="">
            <input type="tel" name="dr_phone" class="dg-input" id="dgPhone"
                   placeholder="Phone number" style="flex:1;min-width:0"
                   maxlength="15" required>
          </div>
        </div>

        <!-- Medical Details -->
        <div class="dg-field">
          <label class="dg-label">Medical Details</label>
          <textarea name="dr_medical" class="dg-textarea"
                    placeholder="Describe your condition or reason for visit…"></textarea>
        </div>

        <button type="submit" class="dg-submit" id="dgSubmitBtn">
          <i class="fas fa-paper-plane"></i> Submit Appointment
        </button>
        <p class="dg-form-note">
          <i class="fas fa-lock"></i> 100% secure &amp; confidential 
        </p>
      </form>

    </div>
  </div>
</div>

<script>
/* ══ Filter ════════════════════════════════════════════ */
var dgActiveFilter = 'all';
function dgSetFilter(slug, btn) {
  document.querySelectorAll('.dg-pill').forEach(function(b){ b.classList.remove('active','active-red'); });
  btn.classList.add('active');
  dgActiveFilter = slug;
  dgFilter();
}
function dgFilter() {
  var q     = (document.getElementById('dgSearch').value || '').toLowerCase().trim();
  var cards = document.querySelectorAll('.dg-card');
  var vis   = 0;
  cards.forEach(function(c) {
    var nm = c.getAttribute('data-name') || '';
    var sp = c.getAttribute('data-specialty') || '';
    var nameOk = nm.indexOf(q) !== -1;
    var spOk   = dgActiveFilter === 'all' || sp === dgActiveFilter;
    var show   = nameOk && spOk;
    c.style.display = show ? '' : 'none';
    if (show) vis++;
  });
  document.getElementById('dgCount').textContent = vis + ' doctor' + (vis !== 1 ? 's' : '');
}

/* ══ Modal ═════════════════════════════════════════════ */
function dgOpenModal(id, name, spec, thumb) {
  /* Pre-select in dropdown */
  var sel = document.getElementById('dgDoctorSel');
  for (var i = 0; i < sel.options.length; i++) {
    if (sel.options[i].value == id) { sel.selectedIndex = i; break; }
  }
  dgUpdateDoctor(sel, name, spec, thumb);
  document.getElementById('dgModal').classList.add('open');
  document.body.style.overflow = 'hidden';
}
function dgCloseModal() {
  document.getElementById('dgModal').classList.remove('open');
  document.body.style.overflow = '';
}
document.getElementById('dgModal').addEventListener('click', function(e) {
  if (e.target === this) dgCloseModal();
});
document.addEventListener('keydown', function(e) { if (e.key === 'Escape') dgCloseModal(); });

/* ══ Doctor Preview ════════════════════════════════════ */
function dgUpdateDoctor(sel, oName, oSpec, oThumb) {
  var opt   = sel.options[sel.selectedIndex];
  var name  = oName  || opt.getAttribute('data-name')  || 'Select a Doctor';
  var spec  = oSpec  || opt.getAttribute('data-spec')  || '—';
  var thumb = oThumb || opt.getAttribute('data-thumb') || '';
  document.getElementById('dgDocName').textContent = name;
  document.getElementById('dgDocSpec').textContent = spec;
  var imgEl = document.getElementById('dgDocImg');
  imgEl.innerHTML = thumb
    ? '<img src="'+thumb+'" alt="'+name+'" style="width:100%;height:100%;object-fit:cover;object-position:top;border-radius:50%;">'
    : '<i class="fas fa-user-doctor" style="color:#fff;font-size:20px;"></i>';
}

/* ══ Phone Dial ════════════════════════════════════════ */
function dgSetDial(sel) {
  var opt  = sel.options[sel.selectedIndex];
  var dial = opt.getAttribute('data-dial') || '';
  var ctry = opt.getAttribute('data-country') || '';
  document.getElementById('dgCode').value    = dial;
  document.getElementById('dgCountry').value = ctry;
  var ph = document.getElementById('dgPhone');
  if (!ph.value.trim()) ph.value = dial ? dial + ' ' : '';
  ph.focus();
}

/* Phone digit limit */
document.getElementById('dgPhone').addEventListener('input', function() {
  var digits = this.value.replace(/[^\d]/g,'').length;
  if (digits > 15) {
    /* Trim — keep the +code prefix, cut at 15 digits */
    var parts  = this.value.split(' ');
    var prefix = parts.length > 1 ? parts[0]+' ' : '';
    var num    = this.value.replace(prefix,'').replace(/\D/g,'').slice(0,13);
    this.value = prefix + num;
  }
});

/* ══ AJAX Submit ═══════════════════════════════════════ */
document.getElementById('dgForm').addEventListener('submit', function(e) {
  e.preventDefault();
  var btn = document.getElementById('dgSubmitBtn');
  btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Submitting…';
  btn.disabled  = true;
  fetch('<?php echo esc_js(admin_url("admin-ajax.php")); ?>', {
    method:'POST', body:new FormData(this), credentials:'same-origin'
  })
  .then(function(r){ return r.json(); })
  .then(function(res) {
    document.getElementById('dgForm').style.display = 'none';
    var succ = document.getElementById('dgSuccess');
    succ.style.display = 'block';
    if (res.success && res.data && res.data.ref) {
      document.getElementById('dgSuccessRef').textContent = 'Ref: ' + res.data.ref;
    }
  })
  .catch(function() {
    document.getElementById('dgForm').style.display = 'none';
    document.getElementById('dgSuccess').style.display = 'block';
  });
});
</script>

<?php get_footer(); ?>