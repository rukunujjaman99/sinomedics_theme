

<?php get_header(); ?>










<?php


/* ── Safety check: ensure we are on a package post ───────── */
if ( ! is_singular('package') ) {
    /* Redirect to archive if someone loads this template wrong */
    wp_redirect( get_post_type_archive_link('package') ?: home_url() );
    exit;
}



if ( ! have_posts() ) {
    echo '<p style="text-align:center;padding:80px 24px;color:#6B7280;">Package not found.</p>';
    get_footer();
    exit;
}

while ( have_posts() ) :
    the_post();
    $pid = get_the_ID();

    /* ── Meta ─────────────────────────────────────────────── */
    $subtitle    = get_post_meta( $pid, 'pkg_subtitle',           true );
    $hospital    = get_post_meta( $pid, 'pkg_hospital_name',      true );
    $short_desc  = get_post_meta( $pid, 'pkg_short_description',  true );
    $start_date  = get_post_meta( $pid, 'pkg_start_date',         true );
    $end_date    = get_post_meta( $pid, 'pkg_end_date',           true );
    $price       = get_post_meta( $pid, 'pkg_price',              true );
    $included    = get_post_meta( $pid, 'pkg_included',           true );
    $excluded    = get_post_meta( $pid, 'pkg_excluded',           true );
    $files       = get_post_meta( $pid, 'pkg_files',              true );

    if ( ! is_array($included) ) $included = [];
    if ( ! is_array($excluded) ) $excluded = [];
    if ( ! is_array($files) )    $files    = [];

    $thumb_url = get_the_post_thumbnail_url( $pid, 'full' );

    /* ── Date display ─────────────────────────────────────── */
    $date_display = '';
    if ( $start_date ) {
        $date_display = date( 'M j', strtotime($start_date) );
        if ( $end_date && $end_date !== $start_date )
            $date_display .= ' – ' . date( 'M j, Y', strtotime($end_date) );
        else
            $date_display .= ', ' . date( 'Y', strtotime($start_date) );
    }
?>

<style>
    /* ======================================================
   PACKAGE DETAIL — Styles
   ====================================================== */
:root {
  --blue: #214081;
  --blue-dk: #162c60;
  --red: #e91d26;
  --lb: #eef3fb;
  --lg: #f9fafb;
  --white: #fff;
  --dark: #1b2436;
  --gray: #6b7280;
  --bdr: #e5e7eb;
  --r: 16px;
  --sh: 0 4px 24px rgba(33, 64, 129, 0.1);
  --shl: 0 20px 60px rgba(33, 64, 129, 0.18);
}
*,
*::before,
*::after {
  box-sizing: border-box;
  margin: 0;
  padding: 0;
}
body {

  background: var(--white);
  line-height: 1.6;
  overflow-x: hidden;
}
img {
  max-width: 100%;
  display: block;
}
a {
  color: inherit;
}
.pk-wrap {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 24px;
}

/* ── HERO ─────────────────────────────────────────────── */
.pk-hero {
  position: relative;
  min-height: 380px;
  display: flex;
  align-items: flex-end;
  background: linear-gradient(135deg, var(--blue-dk) 0%, var(--blue) 100%);
  overflow: hidden;
}
.pk-hero-bg {
  position: absolute;
  inset: 0;
  background-size: cover;
  background-position: center;
  filter: brightness(0.3) saturate(1.1);
  transition: transform 8s ease;
}
.pk-hero:hover .pk-hero-bg {
  transform: scale(1.04);
}
.pk-hero-overlay {
  position: absolute;
  inset: 0;
  background: linear-gradient(
    180deg,
    rgba(22, 44, 96, 0.25) 0%,
    rgba(22, 44, 96, 0.8) 55%,
    var(--blue-dk) 100%
  );
}
.pk-hero-inner {
  position: relative;
  z-index: 1;
  padding: 36px 0 95px;
  width: 100%;
}

.pk-breadcrumb {
  display: flex;
  align-items: center;
  gap: 7px;
  margin-bottom: 22px;
  font-size: 12px;
  font-weight: 600;
  color: rgba(255, 255, 255, 0.5);
  flex-wrap: wrap;
}
.pk-breadcrumb a {
  color: rgba(255, 255, 255, 0.5);
  text-decoration: none;
  transition: color 0.2s;
}
.pk-breadcrumb a:hover {
  color: #fff;
}
.pk-breadcrumb span {
  color: rgba(255, 255, 255, 0.25);
}

.pk-hosp-badge {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  background: rgba(233, 29, 38, 0.18);
  border: 1px solid rgba(233, 29, 38, 0.35);
  color: #ff8080;
  font-size: 11px;
  font-weight: 700;
  letter-spacing: 1px;
  text-transform: uppercase;
  padding: 5px 14px;
  border-radius: 40px;
  margin-bottom: 14px;
}
.pk-hero-title {
  font-size: clamp(26px, 4.5vw, 40px);
  font-weight: 900;
  color: #fff;
  line-height: 1.1;
  margin-bottom: 10px;
  letter-spacing: -0.5px;
  max-width: 1080px;
}
.pk-hero-subtitle {
  font-size: 16px;
  color: rgba(255, 255, 255, 0.7);
  margin-bottom: 26px;
  max-width: 580px;
}
.pk-pills {
  display: flex;
  flex-wrap: wrap;
  gap: 9px;
}
.pk-pill {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  background: rgba(255, 255, 255, 0.1);
  border: 1px solid rgba(255, 255, 255, 0.14);
  color: rgba(255, 255, 255, 0.85);
  font-size: 12px;
  font-weight: 600;
  padding: 6px 14px;
  border-radius: 40px;
}
.pk-pill i {
  color: rgba(255, 255, 255, 0.5);
  font-size: 10px;
}

/* ── LAYOUT ── */
.pk-layout {
  display: grid;
  grid-template-columns: 1fr 370px;
  gap: 36px;
  padding: 52px 0 80px;
  align-items: start;
}

/* ── SECTION ── */
.pk-sec {
  margin-bottom: 44px;
}
.pk-sec:last-child {
  margin-bottom: 0;
}
.pk-sec-title {
  font-size: 19px;
  font-weight: 800;
  color: var(--dark);
  display: flex;
  align-items: center;
  gap: 10px;
  padding-bottom: 12px;
  margin-bottom: 22px;
  border-bottom: 2px solid var(--lb);
}
.pk-ico {
  width: 34px;
  height: 34px;
  border-radius: 8px;
  background: var(--lb);
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}
.pk-ico i {
  color: var(--blue);
  font-size: 14px;
}

/* ── DESC BOX ── */
.pk-desc-box {
  background: var(--lb);
  border-left: 4px solid var(--blue);
  border-radius: 0 12px 12px 0;
  padding: 22px 24px;
  font-size: 15px;
  color: var(--gray);
  line-height: 1.8;
}

/* ── TABS ── */
.pk-tabs {
  display: flex;
  border-bottom: 2px solid var(--bdr);
  margin-bottom: 22px;
  gap: 0;
}
.pk-tab {
  padding: 10px 22px;
  font-size: 13.5px;
  font-weight: 700;
  color: var(--gray);
  background: none;
  border: none;
  border-bottom: 2px solid transparent;
  margin-bottom: -2px;
  cursor: pointer;
  transition: all 0.2s;
}
.pk-tab:hover {
  color: var(--blue);
}
.pk-tab.active {
  color: var(--blue);
  border-bottom-color: var(--blue);
}
.pk-tab-panel {
  display: none;
}
.pk-tab-panel.active {
  display: block;
}

/* ── ITEMS GRID ── */
.pk-items {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
  gap: 12px;
}
.pk-item {
  display: flex;
  align-items: center;
  gap: 11px;
  padding: 13px 15px;
  border-radius: 10px;
  border: 1px solid var(--bdr);
  background: var(--white);
  transition: all 0.2s;
}
.pk-item:hover {
  box-shadow: var(--sh);
  transform: translateY(-2px);
}
.pk-item-thumb {
  width: 40px;
  height: 40px;
  border-radius: 8px;
  overflow: hidden;
  background: var(--lb);
  flex-shrink: 0;
  display: flex;
  align-items: center;
  justify-content: center;
}
.pk-item-thumb img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}
.pk-item-thumb i {
  font-size: 17px;
}
.pk-item-lbl {
  font-size: 13px;
  font-weight: 600;
  color: var(--dark);
  line-height: 1.3;
}

.pk-item.inc {
  border-color: rgba(22, 163, 74, 0.2);
}
.pk-item.inc .pk-item-thumb {
  background: rgba(22, 163, 74, 0.1);
}
.pk-item.inc .pk-item-thumb i {
  color: #16a34a;
}

.pk-item.exc {
  border-color: rgba(233, 29, 38, 0.15);
}
.pk-item.exc .pk-item-thumb {
  background: rgba(233, 29, 38, 0.08);
}
.pk-item.exc .pk-item-thumb i {
  color: var(--red);
}

/* ── FILE CARDS ── */
.pk-files {
  display: flex;
  flex-direction: column;
  gap: 10px;
}
.pk-file {
  display: flex;
  align-items: center;
  gap: 14px;
  padding: 15px 18px;
  background: var(--lg);
  border: 1px solid var(--bdr);
  border-radius: 10px;
  text-decoration: none;
  color: inherit;
  transition: all 0.2s;
}
.pk-file:hover {
  background: var(--lb);
  border-color: var(--blue);
  transform: translateX(4px);
}
.pk-file-ico {
  width: 44px;
  height: 44px;
  border-radius: 10px;
  background: var(--blue);
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  box-shadow: 0 4px 12px rgba(33, 64, 129, 0.25);
}
.pk-file-ico i {
  color: #fff;
  font-size: 18px;
}
.pk-file-info {
  flex: 1;
  min-width: 0;
}
.pk-file-name {
  font-size: 14px;
  font-weight: 700;
  color: var(--dark);
}
.pk-file-hint {
  font-size: 11px;
  color: var(--gray);
  margin-top: 2px;
}
.pk-file-dl {
  width: 36px;
  height: 36px;
  border-radius: 8px;
  background: var(--white);
  border: 1px solid var(--bdr);
  display: flex;
  align-items: center;
  justify-content: center;
  color: var(--blue);
  font-size: 13px;
  flex-shrink: 0;
  transition: all 0.2s;
}
.pk-file:hover .pk-file-dl {
  background: var(--blue);
  color: #fff;
  border-color: var(--blue);
}

/* ── SIDEBAR ── */
.pk-sidebar {
  position: sticky;
  top: 24px;
  display: flex;
  flex-direction: column;
  gap: 20px;
}

/* ── PRICE CARD ── */
.pk-price {
  background: linear-gradient(135deg, var(--blue-dk) 0%, var(--blue) 100%);
  border-radius: var(--r);
  padding: 26px;
  color: #fff;
  box-shadow: var(--shl);
}
.pk-price-tag {
  font-size: 11px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 1px;
  color: rgba(255, 255, 255, 0.5);
  margin-bottom: 4px;
}
.pk-price-val {
  font-size: 34px;
  font-weight: 900;
  line-height: 1;
  margin-bottom: 20px;
}
.pk-price-val small {
  font-size: 14px;
  font-weight: 600;
  color: rgba(255, 255, 255, 0.55);
}
.pk-price-meta {
  display: flex;
  flex-direction: column;
  gap: 9px;
  margin-bottom: 22px;
}
.pk-price-row {
  display: flex;
  align-items: center;
  justify-content: space-between;
  font-size: 13px;
}
.pk-price-key {
  color: rgba(255, 255, 255, 0.55);
  display: flex;
  align-items: center;
  gap: 6px;
}
.pk-price-key i {
  font-size: 10px;
}
.pk-price-row-val {
  color: #fff;
  font-weight: 600;
  text-align: right;
  max-width: 60%;
}
.pk-price-hr {
  border: none;
  border-top: 1px solid rgba(255, 255, 255, 0.1);
  margin: 2px 0;
}

.pk-btn {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  width: 100%;
  padding: 14px;
  border-radius: 10px;
  font-size: 15px;
  font-weight: 700;
  border: none;
  cursor: pointer;
  transition: all 0.25s;
  text-decoration: none;
}
.pk-btn-red {
  background: var(--red);
  color: #fff;
  margin-bottom: 10px;
}
.pk-btn-red:hover {
  background: #c01820;
  transform: translateY(-2px);
  box-shadow: 0 8px 24px rgba(233, 29, 38, 0.4);
}
.pk-btn-ghost {
  background: rgba(255, 255, 255, 0.1);
  color: #fff;
  border: 1px solid rgba(255, 255, 255, 0.2);
  font-size: 13px;
  padding: 11px;
}
.pk-btn-ghost:hover {
  background: rgba(255, 255, 255, 0.18);
}

/* ── FORM CARD ── */
.pk-form-card {
  background: var(--white);
  border-radius: var(--r);
  border: 1px solid var(--bdr);
  overflow: hidden;
  box-shadow: var(--sh);
}
.pk-form-head {
  background: var(--lb);
  padding: 18px 22px;
  border-bottom: 1px solid var(--bdr);
}
.pk-form-head h3 {
  font-size: 16px;
  font-weight: 800;
  color: var(--dark);
  margin-bottom: 2px;
}
.pk-form-head p {
  font-size: 12px;
  color: var(--gray);
}
.pk-form-body {
  padding: 22px;
}

.pk-field {
  margin-bottom: 14px;
}
.pk-field label {
  display: block;
  font-size: 11px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  color: var(--dark);
  margin-bottom: 5px;
}
.pk-field label em {
  color: var(--red);
  font-style: normal;
  margin-left: 2px;
}

.pk-input,
.pk-select,
.pk-textarea {
  width: 100%;
  padding: 10px 13px;
  border-radius: 8px;
  border: 1.5px solid var(--bdr);
  background: var(--white);
  font-size: 13.5px;
  color: var(--dark);
  outline: none;
  font-family: inherit;
  transition: border-color 0.2s, box-shadow 0.2s;
}
.pk-input:focus,
.pk-select:focus,
.pk-textarea:focus {
  border-color: var(--blue);
  box-shadow: 0 0 0 3px rgba(33, 64, 129, 0.1);
}
.pk-input::placeholder {
  color: #9ca3af;
}
.pk-textarea {
  resize: vertical;
  min-height: 74px;
}
.pk-select {
  cursor: pointer;
  appearance: none;
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6'%3E%3Cpath fill='%236B7280' d='M0 0l5 6 5-6z'/%3E%3C/svg%3E");
  background-repeat: no-repeat;
  background-position: right 13px center;
  padding-right: 34px;
}
.pk-field-row {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 10px;
}

.pk-submit {
  width: 100%;
  padding: 13px;
  border-radius: 10px;
  background: var(--blue);
  color: #fff;
  font-size: 15px;
  font-weight: 700;
  border: none;
  cursor: pointer;
  transition: all 0.25s;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  margin-top: 4px;
}
.pk-submit:hover {
  background: var(--blue-dk);
  transform: translateY(-2px);
  box-shadow: 0 8px 24px rgba(33, 64, 129, 0.3);
}
.pk-submit:disabled {
  opacity: 0.65;
  transform: none;
  cursor: not-allowed;
}
.pk-submit-note {
  font-size: 11px;
  color: var(--gray);
  text-align: center;
  margin-top: 10px;
  line-height: 1.5;
}
.pk-submit-note i {
  color: var(--blue);
}

/* ── SUCCESS ── */
.pk-success {
  display: none;
  text-align: center;
  padding: 28px 20px;
}
.pk-success-circle {
  width: 60px;
  height: 60px;
  border-radius: 50%;
  background: rgba(22, 163, 74, 0.1);
  display: flex;
  align-items: center;
  justify-content: center;
  margin: 0 auto 14px;
}
.pk-success-circle i {
  font-size: 26px;
  color: #16a34a;
}
.pk-success h3 {
  font-size: 17px;
  font-weight: 800;
  color: var(--dark);
  margin-bottom: 8px;
}
.pk-success p {
  font-size: 13px;
  color: var(--gray);
  line-height: 1.6;
}

/* ── RESPONSIVE ── */
@media (max-width: 1024px) {
  .pk-layout {
    grid-template-columns: 1fr;
  }
  .pk-sidebar {
    position: static;
  }
}
@media (max-width: 600px) {
  .pk-field-row {
    grid-template-columns: 1fr;
  }
  .pk-items {
    grid-template-columns: 1fr 1fr;
  }
}
@media (max-width: 380px) {
  .pk-items {
    grid-template-columns: 1fr;
  }
}

/* ── ANIM ── */
@keyframes fadeUp {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}
.pk-sec {
  animation: fadeUp 0.5s ease both;
}
.pk-sec:nth-child(1) {
  animation-delay: 0.05s;
}
.pk-sec:nth-child(2) {
  animation-delay: 0.1s;
}
.pk-sec:nth-child(3) {
  animation-delay: 0.15s;
}
.pk-sec:nth-child(4) {
  animation-delay: 0.2s;
}

</style>
<!-- HERO -->
<section class="pk-hero">
    <?php if ($thumb_url) : ?>
    <div class="pk-hero-bg" style="background-image:url('<?php echo esc_url($thumb_url); ?>')"></div>
    <?php endif; ?>
    <div class="pk-hero-overlay"></div>
    <div class="pk-wrap" style="width:100%;">
        <div class="pk-hero-inner">

            <nav class="pk-breadcrumb" aria-label="Breadcrumb">
                <a href="<?php echo esc_url(home_url()); ?>">Home</a>
                <span>›</span>
                <a href="<?php echo esc_url(get_post_type_archive_link('package')); ?>">Packages</a>
                <span>›</span>
                <span style="color:rgba(255,255,255,.8)"><?php echo esc_html(wp_trim_words(get_the_title(),6,'…')); ?></span>
            </nav>

            <?php if ($hospital) : ?>
            <div class="pk-hosp-badge">
                <i class="fas fa-hospital-alt"></i> <?php echo esc_html($hospital); ?>
            </div>
            <?php endif; ?>

            <h1 class="pk-hero-title"><?php the_title(); ?></h1>
            <?php if ($subtitle) : ?>
            <p class="pk-hero-subtitle"><?php echo esc_html($subtitle); ?></p>
            <?php endif; ?>

            <div class="pk-pills">
                <?php if ($date_display) : ?>
                <span class="pk-pill"><i class="fas fa-calendar-alt"></i> <?php echo esc_html($date_display); ?></span>
                <?php endif; ?>
                <?php if ($price) : ?>
                <span class="pk-pill"><i class="fas fa-tag"></i> <?php echo esc_html($price); ?></span>
                <?php endif; ?>
                <?php if (!empty($included)) : ?>
                <span class="pk-pill"><i class="fas fa-check-circle"></i> <?php echo count($included); ?> Included</span>
                <?php endif; ?>
            </div>

        </div>
    </div>
</section>

<!-- MAIN LAYOUT -->
<div class="pk-wrap">
<div class="pk-layout">

    <!-- ── LEFT ─────────────────────────────────────── -->
    <main>

        <?php if ($short_desc) : ?>
        <div class="pk-sec">
            <h2 class="pk-sec-title">
                <span class="pk-ico"><i class="fas fa-info-circle"></i></span>
                Package Overview
            </h2>
            <div class="pk-desc-box"><?php echo nl2br(esc_html($short_desc)); ?></div>
        </div>
        <?php endif; ?>

        <?php if (!empty($included) || !empty($excluded)) : ?>
        <div class="pk-sec">
            <h2 class="pk-sec-title">
                <span class="pk-ico"><i class="fas fa-clipboard-check"></i></span>
                What's Included &amp; Excluded
            </h2>

            <div class="pk-tabs">
                <?php if (!empty($included)) : ?>
                <button class="pk-tab active" onclick="pkTab('inc',this)">
                    ✅ Included (<?php echo count($included); ?>)
                </button>
                <?php endif; ?>
                <?php if (!empty($excluded)) : ?>
                <button class="pk-tab<?php echo empty($included)?' active':''; ?>" onclick="pkTab('exc',this)">
                    ❌ Not Included (<?php echo count($excluded); ?>)
                </button>
                <?php endif; ?>
            </div>

            <?php if (!empty($included)) : ?>
            <div class="pk-tab-panel active" id="pk-inc">
                <div class="pk-items">
                    <?php foreach ($included as $it) :
                        $iid = absint($it['img_id'] ?? 0);
                        $itl = $it['title'] ?? '';
                        $iu  = $iid ? wp_get_attachment_image_url($iid,'thumbnail') : '';
                    ?>
                    <div class="pk-item inc">
                        <div class="pk-item-thumb">
                            <?php if ($iu) : ?><img src="<?php echo esc_url($iu); ?>" alt="">
                            <?php else : ?><i class="fas fa-check-circle"></i>
                            <?php endif; ?>
                        </div>
                        <?php if ($itl) : ?><span class="pk-item-lbl"><?php echo esc_html($itl); ?></span><?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <?php if (!empty($excluded)) : ?>
            <div class="pk-tab-panel<?php echo empty($included)?' active':''; ?>" id="pk-exc">
                <div class="pk-items">
                    <?php foreach ($excluded as $et) :
                        $eid = absint($et['img_id'] ?? 0);
                        $etl = $et['title'] ?? '';
                        $eu  = $eid ? wp_get_attachment_image_url($eid,'thumbnail') : '';
                    ?>
                    <div class="pk-item exc">
                        <div class="pk-item-thumb">
                            <?php if ($eu) : ?><img src="<?php echo esc_url($eu); ?>" alt="">
                            <?php else : ?><i class="fas fa-times-circle"></i>
                            <?php endif; ?>
                        </div>
                        <?php if ($etl) : ?><span class="pk-item-lbl"><?php echo esc_html($etl); ?></span><?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <?php if (!empty($files)) : ?>
        <div class="pk-sec">
            <h2 class="pk-sec-title">
                <span class="pk-ico"><i class="fas fa-download"></i></span>
                Downloads &amp; Documents
            </h2>
            <div class="pk-files">
                <?php foreach ($files as $fl) :
                    $fid  = absint($fl['file_id'] ?? 0);
                    $flbl = $fl['label'] ?? 'Download';
                    $furl = $fid ? wp_get_attachment_url($fid) : '';
                    if (!$furl) continue;
                    $ext  = strtoupper(pathinfo($furl,PATHINFO_EXTENSION));
                    $ico  = $ext==='PDF' ? 'fa-file-pdf' : ($ext==='DOC'||$ext==='DOCX' ? 'fa-file-word' : 'fa-file-alt');
                ?>
                <a href="<?php echo esc_url($furl); ?>" download target="_blank" rel="noopener" class="pk-file">
                    <div class="pk-file-ico"><i class="fas <?php echo $ico; ?>"></i></div>
                    <div class="pk-file-info">
                        <div class="pk-file-name"><?php echo esc_html($flbl); ?></div>
                        <div class="pk-file-hint">Click to download · <?php echo $ext; ?> file</div>
                    </div>
                    <div class="pk-file-dl"><i class="fas fa-download"></i></div>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

    </main>

    <!-- ── RIGHT SIDEBAR ─────────────────────────────── -->
    <aside class="pk-sidebar">

        <!-- Price Card -->
        <div class="pk-price">
            <div class="pk-price-tag">Package Price</div>
            <div class="pk-price-val">
                <?php echo $price ? esc_html($price) : '<small>Contact for pricing</small>'; ?>
            </div>
            <div class="pk-price-meta">
                <?php if ($hospital) : ?>
                <div class="pk-price-row">
                    <span class="pk-price-key"><i class="fas fa-hospital-alt"></i> Hospital</span>
                    <span class="pk-price-row-val"><?php echo esc_html($hospital); ?></span>
                </div>
                <?php endif; ?>
                <?php if ($start_date) : ?>
                <div class="pk-price-row">
                    <span class="pk-price-key"><i class="fas fa-calendar-plus"></i> Start</span>
                    <span class="pk-price-row-val"><?php echo date('M j, Y',strtotime($start_date)); ?></span>
                </div>
                <?php endif; ?>
                <?php if ($end_date) : ?>
                <div class="pk-price-row">
                    <span class="pk-price-key"><i class="fas fa-calendar-minus"></i> End</span>
                    <span class="pk-price-row-val"><?php echo date('M j, Y',strtotime($end_date)); ?></span>
                </div>
                <?php endif; ?>
                <?php if (!empty($included)) : ?>
                <hr class="pk-price-hr">
                <div class="pk-price-row">
                    <span class="pk-price-key"><i class="fas fa-check"></i> Includes</span>
                    <span class="pk-price-row-val"><?php echo count($included); ?> items</span>
                </div>
                <?php endif; ?>
            </div>
            <button class="pk-btn pk-btn-red"
                    onclick="document.getElementById('pk-reg-form').scrollIntoView({behavior:'smooth'})">
                <i class="fas fa-paper-plane"></i> Register Now
            </button>
            <?php
            $first_file_url = '';
            foreach ($files as $fl) {
                $fid = absint($fl['file_id'] ?? 0);
                if ($fid) { $first_file_url = wp_get_attachment_url($fid); break; }
            }
            if ($first_file_url) : ?>
            <a href="<?php echo esc_url($first_file_url); ?>" download target="_blank" rel="noopener"
               class="pk-btn pk-btn-ghost">
                <i class="fas fa-download"></i> Download Brochure
            </a>
            <?php endif; ?>
        </div>

        <!-- Registration Form -->
        <div class="pk-form-card" id="pk-reg-form">
            <div class="pk-form-head">
                <h3>🎟️ Register for This Package</h3>
                <p>We'll contact you within 24 hours to confirm</p>
            </div>
            <div class="pk-form-body">

                <div class="pk-success" id="pkSuccess">
                    <div class="pk-success-circle"><i class="fas fa-check"></i></div>
                    <h3>Registration Submitted!</h3>
                    <p>Thank you! Our team will contact you within 24 hours with the next steps.</p>
                </div>

              <?php
/**
 * ============================================================
 *  PACKAGE REGISTRATION FORM — Updated Snippet
 *  Replace the <form> block in single-package.php with this.
 *  Fields: Patient Name, Email, Phone + Country, Travel Date,
 *          No. of Patients, Medical Notes
 * ============================================================
 */

/* ── Asia countries + Other ─────────────────────────────── */
$pkg_countries = [
    // Top 20 Asia countries for medical tourism
    'TH' => '🇹🇭 Thailand',
    'SG' => '🇸🇬 Singapore',
    'IN' => '🇮🇳 India',
    'MY' => '🇲🇾 Malaysia',
    'KR' => '🇰🇷 South Korea',
    'JP' => '🇯🇵 Japan',
    'CN' => '🇨🇳 China',
    'AE' => '🇦🇪 UAE',
    'SA' => '🇸🇦 Saudi Arabia',
    'KW' => '🇰🇼 Kuwait',
    'QA' => '🇶🇦 Qatar',
    'BH' => '🇧🇭 Bahrain',
    'OM' => '🇴🇲 Oman',
    'ID' => '🇮🇩 Indonesia',
    'PH' => '🇵🇭 Philippines',
    'VN' => '🇻🇳 Vietnam',
    'BD' => '🇧🇩 Bangladesh',
    'PK' => '🇵🇰 Pakistan',
    'NP' => '🇳🇵 Nepal',
    'MM' => '🇲🇲 Myanmar',
    // Other regions
    'GB' => '🇬🇧 United Kingdom',
    'US' => '🇺🇸 United States',
    'AU' => '🇦🇺 Australia',
    'CA' => '🇨🇦 Canada',
    'DE' => '🇩🇪 Germany',
    'FR' => '🇫🇷 France',
    'NG' => '🇳🇬 Nigeria',
    'ZA' => '🇿🇦 South Africa',
    'OT' => '🌍 Other Country',
];
?>

<form id="pkForm">
    <input type="hidden" name="action"    value="pkg_register">
    <input type="hidden" name="nonce"     value="<?php echo wp_create_nonce('pkg_register'); ?>">
    <input type="hidden" name="pkg_title" value="<?php echo esc_attr(get_the_title()); ?>">
    <input type="hidden" name="pkg_id"    value="<?php echo $pid; ?>">

    <!-- Patient Name -->
    <div class="pk-field">
        <label>Patient Name <em>*</em></label>
        <input type="text" name="patient_name" class="pk-input"
               placeholder="Full name" required>
    </div>

    <!-- Email -->
    <div class="pk-field">
        <label>Email Address <em>*</em></label>
        <input type="email" name="email" class="pk-input"
               placeholder="john@email.com" required>
    </div>

    <!-- Phone + Country -->
    <div class="pk-field">
        <label>Phone / WhatsApp <em>*</em></label>
        <div style="display:flex;gap:8px;">
            <!-- Country code selector -->
            <select name="country" class="pk-select"
                    id="pkCountrySel"
                    style="flex-shrink:0;width:auto;max-width:195px;"
                    onchange="pkUpdateDial(this)">
                <option value="">Select Country</option>
                <?php foreach ($pkg_countries as $code => $label) : ?>
                <option value="<?php echo esc_attr($label); ?>"
                        data-dial="<?php echo esc_attr(pkg_country_dial($code)); ?>">
                    <?php echo $label; ?>
                </option>
                <?php endforeach; ?>
            </select>
            <!-- Phone number -->
            <input type="tel" name="phone" id="pkPhoneInput" class="pk-input"
                   placeholder="Phone number" required style="flex:1;min-width:0;">
        </div>
    </div>

    <!-- Travel Date + Patients -->
    <div class="pk-field-row">
        <div class="pk-field">
            <label>Preferred Date</label>
            <input type="date" name="travel_date" class="pk-input"
                   min="<?php echo date('Y-m-d'); ?>">
        </div>
        <div class="pk-field">
            <label>No. of Patients</label>
            <select name="patients" class="pk-select">
                <option value="1">1 Patient</option>
                <option value="2">2 Patients</option>
                <option value="3">3 Patients</option>
                <option value="4+">4+ Patients</option>
            </select>
        </div>
    </div>

    <!-- Medical Notes -->
    <div class="pk-field">
        <label>Medical Details</label>
        <textarea name="message" class="pk-textarea"
                  placeholder="Any specific needs, questions, or medical notes…"></textarea>
    </div>

    <button type="submit" class="pk-submit" id="pkSubmit">
        <i class="fas fa-paper-plane"></i>
        <span>Submit Registration</span>
    </button>
    <p class="pk-submit-note">
        <i class="fas fa-lock"></i>
        Your details are secure and never shared.
    </p>
</form>

<script>
/* Prepend dial code to phone number when country changes */
function pkUpdateDial(sel) {
    var dial  = sel.options[sel.selectedIndex].getAttribute('data-dial');
    var phone = document.getElementById('pkPhoneInput');
    if (!dial) return;
    /* If phone is empty or starts with +, replace the dial part */
    var cur = phone.value.trim();
    if (!cur || cur.startsWith('+')) {
        phone.value = dial + ' ';
    }
    phone.focus();
}

/* Form AJAX submit */
document.getElementById('pkForm').addEventListener('submit', function(e) {
    e.preventDefault();
    var btn  = document.getElementById('pkSubmit');
    var form = this;
    var succ = document.getElementById('pkSuccess');

    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Submitting…';
    btn.disabled  = true;

    fetch('<?php echo esc_url(admin_url("admin-ajax.php")); ?>', {
        method: 'POST',
        body: new FormData(form),
        credentials: 'same-origin'
    })
    .then(r => r.json())
    .then(res => {
        form.style.display = 'none';
        succ.style.display = 'block';
    })
    .catch(() => {
        form.style.display = 'none';
        succ.style.display = 'block';
    });
});
</script>

            </div>
        </div>

    </aside>

</div>
</div>

<script>
/* ── Tabs ──────────────────────────────────────────────── */
function pkTab(id, btn) {
    document.querySelectorAll('.pk-tab').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.pk-tab-panel').forEach(p => p.classList.remove('active'));
    btn.classList.add('active');
    var el = document.getElementById('pk-' + id);
    if (el) el.classList.add('active');
}

/* ── Form AJAX ─────────────────────────────────────────── */
document.getElementById('pkForm').addEventListener('submit', function(e) {
    e.preventDefault();
    var btn  = document.getElementById('pkSubmit');
    var form = this;
    var succ = document.getElementById('pkSuccess');

    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Submitting…';
    btn.disabled  = true;

    fetch('<?php echo esc_url(admin_url("admin-ajax.php")); ?>', {
        method: 'POST',
        body: new FormData(form),
        credentials: 'same-origin'
    })
    .then(r => r.json())
    .then(() => {
        form.style.display = 'none';
        succ.style.display = 'block';
    })
    .catch(() => {
        form.style.display = 'none';
        succ.style.display = 'block';
    });
});
</script>

<?php wp_footer(); ?>

<?php
endwhile;
get_footer();
?>