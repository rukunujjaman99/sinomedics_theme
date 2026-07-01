<?php
/**
 * Single Hospital Details Page
 * File: single-hospital.php → drop into active theme folder
 */
if(!is_singular('hospital')){wp_redirect(home_url());exit;}
get_header();
if(!have_posts()){get_footer();exit;}
while(have_posts()):the_post();
$pid    = get_the_ID();
$loc    = get_post_meta($pid,'location',true);
$beds   = get_post_meta($pid,'beds',true);
$est    = get_post_meta($pid,'established_year',true);
$tot_dr = get_post_meta($pid,'total_doctors',true);
$accred = get_post_meta($pid,'accreditations',true);
$specs  = get_post_meta($pid,'specialities',true); if(!is_array($specs))$specs=[];
$doctors= get_post_meta($pid,'doctors',true); if(!is_array($doctors))$doctors=[];
$treats = get_post_meta($pid,'treatment_programs',true); if(!is_array($treats))$treats=[];
$medics = get_post_meta($pid,'medical_specialties',true); if(!is_array($medics))$medics=[];
$gallerys=get_post_meta($pid,'gallery_sections',true); if(!is_array($gallerys))$gallerys=[];
$videos = get_post_meta($pid,'videos',true); if(!is_array($videos))$videos=[];
$faqs   = get_post_meta($pid,'hospital_faqs',true); if(!is_array($faqs))$faqs=[];
$thumb  = get_the_post_thumbnail_url($pid,'full');
$name   = get_the_title();
$countries=function_exists('apt_countries')?apt_countries():[];


?>




<style>
    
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
  --r: 14px;
  --sh: 0 4px 24px rgba(33, 64, 129, 0.09);
  --shl: 0 16px 48px rgba(33, 64, 129, 0.18);
}
*,
*::before,
*::after {
  box-sizing: border-box;
  margin: 0;
  padding: 0;
}
a {
  text-decoration: none;
  color: inherit;
}
img {
  max-width: 100%;
  display: block;
}
.hs-wrap {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 24px;
}

/* HERO */
.hs-hero {
  background: linear-gradient(135deg, var(--blue-dk), var(--blue));
  padding: 36px 0 30px;
  position: relative;
  overflow: hidden;
}
.hs-hero::before {
  content: "";
  position: absolute;
  width: 500px;
  height: 500px;
  border-radius: 50%;
  background: rgba(233, 29, 38, 0.06);
  top: -160px;
  right: -80px;
  pointer-events: none;
}


.hs-hero::after {
  content: "";
  position: absolute;
  width: 300px;
  height: 300px;
  border-radius: 50%;
  background: rgba(255, 255, 255, 0.04);
  bottom: -80px;
  left: -60px;
  pointer-events: none;
}
.hs-hero-inner {
  position: relative;
  z-index: 1;
  display: grid;
  grid-template-columns: auto 1fr;
  gap: 36px;
  align-items: center;
}
.hs-breadcrumb {
  grid-column: 1/-1;
  display: flex;
  align-items: center;
  gap: 7px;
  font-size: 12px;
  font-weight: 600;
  color: rgba(255, 255, 255, 0.5);
  flex-wrap: wrap;
  margin-bottom: 8px;
}
.hs-breadcrumb a {
  color: rgba(255, 255, 255, 0.5);
}
.hs-breadcrumb a:hover {
  color: #fff;
}
.hs-breadcrumb span {
  color: rgba(255, 255, 255, 0.25);
}
.hs-hero-img-wrap {
  width: 200px;
  height: 200px;
  border-radius: 16px;
  overflow: hidden;
  background: var(--lb);
  flex-shrink: 0;
  box-shadow: 0 14px 40px rgba(0, 0, 0, 0.28);
  border: 3px solid rgba(255, 255, 255, 0.14);
}
.hs-hero-img-wrap img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}
.hs-hero-img-ph {
  width: 100%;
  height: 100%;
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(135deg, #2a4a8a, #3a6ab0);
}
.hs-hero-img-ph i {
  font-size: 72px;
  color: rgba(255, 255, 255, 0.25);
}
.hs-hero-info {
}
.hs-hero-badge {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  background: rgba(233, 29, 38, 0.18);
  border: 1px solid rgba(233, 29, 38, 0.35);
  color: #ff8888;
  font-size: 10.5px;
  font-weight: 700;
  letter-spacing: 1px;
  text-transform: uppercase;
  padding: 4px 13px;
  border-radius: 40px;
  margin-bottom: 12px;
}
.hs-hero-name {
  font-size: clamp(24px, 4vw, 42px);
  font-weight: 900;
  color: #fff;
  line-height: 1.1;
  margin-bottom: 10px;
  letter-spacing: -0.5px;
}
.hs-hero-pills {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
  margin-bottom: 22px;
}
.hs-pill {
  display: flex;
  align-items: center;
  gap: 5px;
  background: rgba(255, 255, 255, 0.1);
  border: 1px solid rgba(255, 255, 255, 0.14);
  color: rgba(255, 255, 255, 0.85);
  font-size: 12px;
  font-weight: 600;
  padding: 5px 13px;
  border-radius: 40px;
}
.hs-pill i {
  font-size: 10px;
  opacity: 0.6;
}
.hs-hero-cta {
  display: flex;
  gap: 10px;
  flex-wrap: wrap;
}
.hs-cta-p {
  display: flex;
  align-items: center;
  gap: 7px;
  padding: 12px 24px;
  border-radius: 10px;
  background: var(--red);
  color: #fff;
  font-size: 14px;
  font-weight: 700;
  border: none;
  cursor: pointer;
  transition: all 0.25s;
}
.hs-cta-p:hover {
  background: #c01820;
  transform: translateY(-2px);
  box-shadow: 0 8px 24px rgba(233, 29, 38, 0.4);
}
.hs-cta-s {
  display: flex;
  align-items: center;
  gap: 7px;
  padding: 11px 22px;
  border-radius: 10px;
  background: rgba(255, 255, 255, 0.1);
  color: #fff;
  font-size: 13px;
  font-weight: 600;
  border: 1px solid rgba(255, 255, 255, 0.2);
  cursor: pointer;
  text-decoration: none;
  transition: all 0.2s;
}
.hs-cta-s:hover {
  background: rgba(255, 255, 255, 0.18);
}

/* STATS BAR */
.hs-stats-bar {
  background: var(--blue);
  padding: 0;
}
.hs-stats-inner {
  display: flex;
}
.hs-stats-item {
  flex: 1;
  text-align: center;
  padding: 18px 16px;
  border-right: 1px solid rgba(255, 255, 255, 0.1);
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 4px;
}
.hs-stats-item:last-child {
  border-right: none;
}
.hs-stats-n {
  font-size: 24px;
  font-weight: 900;
  color: #fff;
  line-height: 1;
}
.hs-stats-l {
  font-size: 10.5px;
  color: rgba(255, 255, 255, 0.55);
  text-transform: uppercase;
  letter-spacing: 0.6px;
  font-weight: 600;
}

/* LAYOUT */
.hs-layout {
  display: grid;
  grid-template-columns: 1fr 340px;
  gap: 36px;
  padding: 52px 0 80px;
  align-items: start;
}

/* SECTION */
.hs-sec {
  margin-bottom: 44px;
}
.hs-sec-title {
  font-size: 18px;
  font-weight: 800;
  color: var(--dark);
  display: flex;
  align-items: center;
  gap: 10px;
  padding-bottom: 12px;
  margin-bottom: 20px;
  border-bottom: 2px solid var(--lb);
}
.hs-sec-ico {
  width: 32px;
  height: 32px;
  border-radius: 8px;
  background: var(--lb);
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}
.hs-sec-ico i {
  color: var(--blue);
  font-size: 13px;
}

/* About */
.hs-about-box {
  background: var(--lb);
  border-left: 4px solid var(--blue);
  border-radius: 0 10px 10px 0;
  padding: 20px 22px;
  font-size: 15px;
  color: var(--gray);
  line-height: 1.8;
}

/* Specialties */
.hs-specs-grid {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
}
.hs-spec-tag {
  background: var(--lb);
  color: var(--blue);
  font-size: 12px;
  font-weight: 700;
  padding: 6px 14px;
  border-radius: 7px;
  border: 1px solid rgba(33, 64, 129, 0.15);
}

/* Doctors */
.hs-doctors-grid {
  display: grid;
  grid-template-columns: 1fr 1fr 1fr;
  gap: 14px;
}
.hs-doc-card {
  background: var(--white);
  border: 1px solid var(--bdr);
  border-radius: 12px;
  overflow: hidden;
  text-align: center;
  padding-bottom: 14px;
  transition: all 0.25s;
  text-decoration: none;
  display: block;
}
.hs-doc-card:hover {
  transform: translateY(-4px);
  box-shadow: var(--sh);
  border-color: rgba(33, 64, 129, 0.2);
}
.hs-doc-img {
  width: 100%;
  height: 140px;
  overflow: hidden;
  background: var(--lb);
}
.hs-doc-img img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  object-position: top;
}
.hs-doc-img-ph {
  width: 100%;
  height: 100%;
  display: flex;
  align-items: center;
  justify-content: center;
}
.hs-doc-img-ph i {
  font-size: 44px;
  color: var(--blue);
  opacity: 0.25;
}
.hs-doc-name {
  font-size: 13px;
  font-weight: 800;
  color: var(--dark);
  margin: 10px 10px 4px;
}
.hs-doc-spec {
  font-size: 11px;
  color: var(--blue);
  font-weight: 600;
  margin: 0 10px;
}

/* Treatments / Medical */
.hs-treat-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 16px;
}
.hs-treat-card {
  background: var(--white);
  border: 1px solid var(--bdr);
  border-radius: 12px;
  overflow: hidden;
  transition: all 0.25s;
}
.hs-treat-card:hover {
  transform: translateY(-4px);
  box-shadow: var(--sh);
}
.hs-treat-img {
  height: 200px;
  overflow: hidden;
  background: var(--lb);
}
.hs-treat-img img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}
.hs-treat-img-ph {
  width: 100%;
  height: 100%;
  display: flex;
  align-items: center;
  justify-content: center;
}
.hs-treat-img-ph i {
  font-size: 40px;
  color: var(--blue);
  opacity: 0.2;
}
.hs-treat-body {
  padding: 14px;
}
.hs-treat-title {
  font-size: 16px;
  font-weight: 700;
  color: var(--dark);
  margin-bottom: 5px;
}
.hs-treat-desc {
  font-size: 14.5px;
  color: var(--gray);
  line-height: 1.55;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

/* Gallery */
.hs-gallery-grid {
  display: grid;
  grid-template-columns:1fr 1fr 1fr;
  gap: 10px;
}
.hs-gallery-img {
  border-radius: 9px;
  overflow: hidden;
  aspect-ratio: 4/3;
  cursor: pointer;
  transition: transform 0.3s;
}
.hs-gallery-img:hover {
  transform: scale(1.04);
}
.hs-gallery-img img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

/* Videos */
.hs-video-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
  gap: 16px;
}
.hs-video-card {
  background: var(--dark);
  border-radius: 12px;
  overflow: hidden;
  aspect-ratio: 16/9;
  position: relative;
  cursor: pointer;
  transition: transform 0.3s;
}
.hs-video-card:hover {
  transform: translateY(-3px);
}
.hs-video-card iframe {
  width: 100%;
  height: 100%;
  border: none;
  display: block;
}
.hs-video-title {
  position: absolute;
  bottom: 0;
  left: 0;
  right: 0;
  background: linear-gradient(transparent, rgba(0, 0, 0, 0.7));
  padding: 20px 12px 10px;
  font-size: 12px;
  font-weight: 700;
  color: #fff;
}

/* FAQ */
.hs-faq-list {
  display: flex;
  flex-direction: column;
  gap: 10px;
}
.hs-faq-item {
  border: 1.5px solid var(--bdr);
  border-radius: 10px;
  overflow: hidden;
  transition: border-color 0.2s;
}
.hs-faq-item.open {
  border-color: rgba(33, 64, 129, 0.3);
}
.hs-faq-q {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 15px 18px;
  cursor: pointer;
  font-size: 14px;
  font-weight: 700;
  color: var(--dark);
  background: var(--lg);
  user-select: none;
  gap: 10px;
}
.hs-faq-q i {
  color: var(--blue);
  flex-shrink: 0;
  transition: transform 0.3s;
  font-size: 13px;
}
.hs-faq-item.open .hs-faq-q {
  background: var(--lb);
}
.hs-faq-item.open .hs-faq-q i {
  transform: rotate(180deg);
}
.hs-faq-a {
  display: none;
  padding: 14px 18px;
  font-size: 13.5px;
  color: var(--gray);
  line-height: 1.7;
  border-top: 1px solid var(--bdr);
}
.hs-faq-item.open .hs-faq-a {
  display: block;
}

/* SIDEBAR */
.hs-sidebar {
  display: flex;
  flex-direction: column;
  gap: 20px;
  position: sticky;
  top: 24px;
}
.hs-info-card {
  background: linear-gradient(135deg, var(--blue-dk), var(--blue));
  border-radius: var(--r);
  padding: 24px;
  color: #fff;
  box-shadow: var(--shl);
}
.hs-info-title {
  font-size: 10.5px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 1px;
  color: rgba(255, 255, 255, 0.5);
  margin-bottom: 14px;
}
.hs-info-rows {
  display: flex;
  flex-direction: column;
  gap: 11px;
}
.hs-info-row {
  display: flex;
  align-items: center;
  gap: 10px;
}
.hs-info-ico {
  width: 30px;
  height: 30px;
  border-radius: 8px;
  background: rgba(255, 255, 255, 0.12);
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}
.hs-info-ico i {
  font-size: 12px;
  color: #fff;
}
.hs-info-lbl {
  font-size: 10.5px;
  color: rgba(255, 255, 255, 0.5);
  margin-bottom: 1px;
}
.hs-info-val {
  font-size: 13px;
  font-weight: 700;
  color: #fff;
}
.hs-hr {
  border: none;
  border-top: 1px solid rgba(255, 255, 255, 0.1);
  margin: 8px 0;
}
.hs-enquire-btn {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 7px;
  width: 100%;
  padding: 13px;
  border-radius: 10px;
  background: var(--red);
  color: #fff;
  font-size: 15px;
  font-weight: 700;
  border: none;
  cursor: pointer;
  margin-top: 16px;
  transition: all 0.25s;
}
.hs-enquire-btn:hover {
  background: #c01820;
  transform: translateY(-2px);
  box-shadow: 0 8px 24px rgba(233, 29, 38, 0.4);
}

/* Query form card */
.hs-form-card {
  background: var(--white);
  border-radius: var(--r);
  border: 1px solid var(--bdr);
  overflow: hidden;
  box-shadow: var(--sh);
}
.hs-form-head {
  background: var(--lb);
  padding: 16px 20px;
  border-bottom: 1px solid var(--bdr);
}
.hs-form-head h3 {
  font-size: 15px;
  font-weight: 800;
  color: var(--dark);
  margin-bottom: 2px;
}
.hs-form-head p {
  font-size: 11.5px;
  color: var(--gray);
}
.hs-form-body {
  padding: 20px;
}
.hs-fd {
  margin-bottom: 13px;
}
.hs-lbl {
  display: block;
  font-size: 10.5px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  color: var(--dark);
  margin-bottom: 5px;
}
.hs-lbl em {
  color: var(--red);
  font-style: normal;
  margin-left: 2px;
}
.hs-inp,
.hs-sel,
.hs-ta {
  width: 100%;
  padding: 9px 12px;
  border-radius: 8px;
  border: 1.5px solid var(--bdr);
  background: var(--white);
  font-size: 13px;
  color: var(--dark);
  outline: none;
  font-family: inherit;
  transition: border-color 0.2s, box-shadow 0.2s;
}
.hs-inp:focus,
.hs-sel:focus,
.hs-ta:focus {
  border-color: var(--blue);
  box-shadow: 0 0 0 3px rgba(33, 64, 129, 0.09);
}
.hs-inp::placeholder {
  color: #9ca3af;
}
.hs-ta {
  resize: vertical;
  min-height: 72px;
}
.hs-sel {
  cursor: pointer;
  appearance: none;
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6'%3E%3Cpath fill='%236B7280' d='M0 0l5 6 5-6z'/%3E%3C/svg%3E");
  background-repeat: no-repeat;
  background-position: right 12px center;
  padding-right: 30px;
}
.hs-phone-r {
  display: flex;
  gap: 6px;
}
.hs-dial {
  flex-shrink: 0;
  width: 112px;
  padding: 9px 8px;
  border-radius: 8px;
  border: 1.5px solid var(--bdr);
  background: var(--lg);
  font-size: 12px;
  cursor: pointer;
  appearance: none;
  outline: none;
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6'%3E%3Cpath fill='%236B7280' d='M0 0l5 6 5-6z'/%3E%3C/svg%3E");
  background-repeat: no-repeat;
  background-position: right 8px center;
  padding-right: 22px;
  color: var(--dark);
  transition: border-color 0.2s;
}
.hs-dial:focus {
  border-color: var(--blue);
  box-shadow: 0 0 0 3px rgba(33, 64, 129, 0.09);
}
.hs-form-submit {
  width: 100%;
  padding: 12px;
  border-radius: 9px;
  background: var(--blue);
  color: #fff;
  font-size: 14px;
  font-weight: 700;
  border: none;
  cursor: pointer;
  margin-top: 4px;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 6px;
  transition: all 0.25s;
}
.hs-form-submit:hover {
  background: var(--blue-dk);
  transform: translateY(-2px);
  box-shadow: 0 8px 24px rgba(33, 64, 129, 0.3);
}
.hs-form-submit:disabled {
  opacity: 0.6;
  transform: none;
  cursor: not-allowed;
}
.hs-form-note {
  font-size: 11px;
  color: var(--gray);
  text-align: center;
  margin-top: 9px;
}
.hs-form-note i {
  color: var(--blue);
}
.hs-form-success {
  display: none;
  text-align: center;
  padding: 24px 14px;
}
.hs-form-success-ico {
  width: 56px;
  height: 56px;
  border-radius: 50%;
  background: rgba(22, 163, 74, 0.1);
  display: flex;
  align-items: center;
  justify-content: center;
  margin: 0 auto 12px;
  animation: hsPop 0.4s ease;
}
@keyframes hsPop {
  from {
    transform: scale(0);
  }
  to {
    transform: scale(1);
  }
}
.hs-form-success-ico i {
  font-size: 24px;
  color: #16a34a;
}
.hs-form-success h3 {
  font-size: 16px;
  font-weight: 800;
  color: var(--dark);
  margin-bottom: 6px;
}
.hs-form-success p {
  font-size: 13px;
  color: var(--gray);
  line-height: 1.6;
}

/* Accreditation tags */
.hs-accred {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
}
.hs-accred-badge {
  display: flex;
  align-items: center;
  gap: 6px;
  background: var(--lb);
  border: 1px solid rgba(33, 64, 129, 0.15);
  border-radius: 7px;
  padding: 6px 14px;
  font-size: 12px;
  font-weight: 700;
  color: var(--blue);
}

/* Responsive */
@media (max-width: 1024px) {
  .hs-layout {
    grid-template-columns: 1fr;
  }
  .hs-sidebar {
    position: static;
  }
}
@media (max-width: 720px) {
  .hs-hero-inner {
    grid-template-columns: 1fr;
  }
  .hs-hero-img-wrap {
    width: 100%;
    height: 100%;
    margin: 0 auto;
  }
  .hs-stats-inner {
    flex-wrap: wrap;
  }
  .hs-stats-item {
    min-width: 50%;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
  }
}
@media (max-width: 500px) {
  .hs-treat-grid,
  .hs-doctors-grid {
    grid-template-columns: 1fr;
  }
}
@keyframes hsFade {
  from {
    opacity: 0;
    transform: translateY(16px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}
.hs-sec {
  animation: hsFade 0.5s ease both;
}
.hs-sec:nth-child(1) {
  animation-delay: 0.05s;
}
.hs-sec:nth-child(2) {
  animation-delay: 0.1s;
}
.hs-sec:nth-child(3) {
  animation-delay: 0.15s;
}
.hs-sec:nth-child(4) {
  animation-delay: 0.2s;
}

</style>

<!-- HERO -->
<section class="hs-hero">
<div class="hs-wrap">
<div class="hs-hero-inner">
  <nav class="hs-breadcrumb">
    <a href="<?php echo esc_url(home_url());?>">Home</a><span>›</span>
    <a href="<?php echo esc_url(get_post_type_archive_link('hospital'));?>">Hospitals</a><span>›</span>
    <span style="color:rgba(255,255,255,.8)"><?php echo esc_html(wp_trim_words($name,5,'…'));?></span>
  </nav>
  <div class="hs-hero-img-wrap">
    <?php if($thumb):?><img src="<?php echo esc_url($thumb);?>" alt="<?php echo esc_attr($name);?>">
    <?php else:?><div class="hs-hero-img-ph"><i class="fas fa-hospital-alt"></i></div><?php endif;?>
  </div>
<div class="hs-hero-info">
    <?php if ($accred):?><div class="hs-hero-badge"><i class="fas fa-award"></i><?php echo esc_html($accred);?></div>
    <?php endif;?>
    
    <h1 class="hs-hero-name"><?php echo esc_html($name);?></h1>

    <div class="hs-hero-pills">
      <?php if($loc):?><span class="hs-pill"><i class="fas fa-map-marker-alt"></i><?php echo esc_html($loc);?></span><?php endif;?>
      <?php if($beds):?><span class="hs-pill"><i class="fas fa-bed"></i><?php echo esc_html($beds);?> Beds</span><?php endif;?>
      <?php if($est):?><span class="hs-pill"><i class="fas fa-calendar"></i>Est. <?php echo esc_html($est);?></span><?php endif;?>
      <?php if(!empty($specs)):?><span class="hs-pill"><i class="fas fa-stethoscope"></i><?php echo count($specs);?> Specialties</span><?php endif;?>
    </div>
    <div class="hs-hero-cta">
      <button class="hs-cta-p" onclick="document.getElementById('hs-query-form').scrollIntoView({behavior:'smooth'})">
        <i class="fas fa-envelope"></i> Send Enquiry
      </button>
      <?php if(!empty($treats)||!empty($specs)):?>
      <a href="#hs-treatments" class="hs-cta-s" onclick="document.getElementById('hs-treatments').scrollIntoView({behavior:'smooth'});return false;">
        <i class="fas fa-list-check"></i> View Treatments
      </a>
      <?php endif;?>
    </div>
  </div>
</div>
</div>
</section>
<section class="hero_section">
 
    
</section>

<!-- STATS BAR -->


<!-- MAIN LAYOUT -->
<div class="hs-wrap">
<div class="hs-layout">

  <!-- LEFT MAIN -->
  <main>

    <!-- About -->
    <?php if(get_the_content()): ?>
    <div class="hs-sec">
      <h2 class="hs-sec-title"><span class="hs-sec-ico"><i class="fas fa-hospital-alt"></i></span>About <?php echo esc_html($name);?></h2>
      <div class="hs-about-box"><?php the_content();?></div>
    </div>
    <?php endif;?>

  
  



    <!-- Treatments -->
    <?php if(!empty($treats)):?>
    <div class="hs-sec" id="hs-treatments">
      <h2 class="hs-sec-title"><span class="hs-sec-ico"><i class="fas fa-clipboard-list"></i></span>Treatment Programs</h2>
      <div class="hs-treat-grid">
        <?php foreach($treats as $t): if(!$t['title']) continue;?>
        <div class="hs-treat-card">
          <div class="hs-treat-img">
            <?php if(!empty($t['image'])):?><img src="<?php echo esc_url($t['image']);?>" alt="<?php echo esc_attr($t['title']);?>">
            <?php else:?><div class="hs-treat-img-ph"><i class="fas fa-heartbeat"></i></div><?php endif;?>
          </div>
          <div class="hs-treat-body">
            <div class="hs-treat-title"><?php echo esc_html($t['title']);?></div>
            <?php if(!empty($t['description'])):?><div class="hs-treat-desc"><?php echo esc_html($t['description']);?></div><?php endif;?>
          </div>
        </div>
        <?php endforeach;?>
      </div>
    </div>
    <?php endif;?>

    <!-- Medical Specialties -->
    <?php if(!empty($medics)):?>
    <div class="hs-sec">
      <h2 class="hs-sec-title"><span class="hs-sec-ico"><i class="fas fa-microscope"></i></span>Medical Specialties</h2>
      <div class="hs-treat-grid">
        <?php foreach($medics as $m): if(!$m['title']) continue;?>
        <div class="hs-treat-card">
          <div class="hs-treat-img">
            <?php if(!empty($m['image'])):?><img src="<?php echo esc_url($m['image']);?>" alt="<?php echo esc_attr($m['title']);?>">
            <?php else:?><div class="hs-treat-img-ph"><i class="fas fa-dna"></i></div><?php endif;?>
          </div>
          <div class="hs-treat-body">
            <div class="hs-treat-title"><?php echo esc_html($m['title']);?></div>
            <?php if(!empty($m['description'])):?><div class="hs-treat-desc"><?php echo esc_html($m['description']);?></div><?php endif;?>
          </div>
        </div>
        <?php endforeach;?>
      </div>
    </div>
    <?php endif;?>
    
        <!-- Doctors -->
    <?php if(!empty($doctors)):?>
    <div class="hs-sec">
      <h2 class="hs-sec-title"><span class="hs-sec-ico"><i class="fas fa-user-doctor"></i></span>Our Doctors</h2>
      <div class="hs-doctors-grid">
        <?php foreach($doctors as $dr): if(!$dr['name']) continue;?>
        <a href="<?php echo esc_url($dr['url']??'#');?>" class="hs-doc-card">
          <div class="hs-doc-img">
            <?php if(!empty($dr['image'])):?><img src="<?php echo esc_url($dr['image']);?>" alt="<?php echo esc_attr($dr['name']);?>">
            <?php else:?><div class="hs-doc-img-ph"><i class="fas fa-user-doctor"></i></div><?php endif;?>
          </div>
          <div class="hs-doc-name"><?php echo esc_html($dr['name']);?></div>
          <?php if(!empty($dr['specialty'])):?><div class="hs-doc-spec"><?php echo esc_html($dr['specialty']);?></div><?php endif;?>
        </a>
        <?php endforeach;?>
      </div>
    </div>
    <?php endif;?>

    <!-- Gallery -->
    <?php if(!empty($gallerys)):?>
    <div class="hs-sec">
      <h2 class="hs-sec-title"><span class="hs-sec-ico"><i class="fas fa-images"></i></span>Gallery</h2>
      <?php foreach($gallerys as $gal):
        $imgs=array_filter(array_map('trim',explode(',',$gal['images']??'')));
        if(empty($imgs)) continue;
      ?>
      <?php if(!empty($gal['title'])):?><h3 style="font-size:15px;font-weight:700;color:var(--dark);margin-bottom:12px"><?php echo esc_html($gal['title']);?></h3><?php endif;?>
      <div class="hs-gallery-grid" style="margin-bottom:20px">
        <?php foreach($imgs as $img):?>
        <div class="hs-gallery-img" onclick="window.open('<?php echo esc_url($img);?>','_blank')">
          <img src="<?php echo esc_url($img);?>" alt="Gallery" loading="lazy">
        </div>
        <?php endforeach;?>
      </div>
      <?php endforeach;?>
    </div>
    <?php endif;?>

    <!-- Videos -->
    <?php if(!empty($videos)):?>
    <div class="hs-sec">
      <h2 class="hs-sec-title"><span class="hs-sec-ico"><i class="fas fa-video"></i></span>Videos</h2>
      <div class="hs-video-grid">
        <?php foreach($videos as $vid): if(!$vid['url']) continue;
          // Convert to embed URL
          $vurl=$vid['url'];
          if(preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/)([A-Za-z0-9_-]{11})/',$vurl,$m)) {
              $embed='https://www.youtube.com/embed/'.$m[1];
          } elseif(preg_match('/vimeo\.com\/(\d+)/',$vurl,$m)) {
              $embed='https://player.vimeo.com/video/'.$m[1];
          } else { $embed=$vurl; }
        ?>
        <div class="hs-video-card">
          <iframe src="<?php echo esc_url($embed);?>" allow="fullscreen" allowfullscreen loading="lazy"></iframe>
          <?php if(!empty($vid['title'])):?><div class="hs-video-title"><?php echo esc_html($vid['title']);?></div><?php endif;?>
        </div>
        <?php endforeach;?>
      </div>
    </div>
    <?php endif;?>

    <!-- FAQs -->
    <?php if(!empty($faqs)):?>
    <div class="hs-sec">
      <h2 class="hs-sec-title"><span class="hs-sec-ico"><i class="fas fa-circle-question"></i></span>Frequently Asked Questions</h2>
      <div class="hs-faq-list" id="hsFaqList">
        <?php foreach($faqs as $i=>$faq): if(!$faq['title']) continue;?>
        <div class="hs-faq-item" id="hsFaq<?php echo $i;?>">
          <div class="hs-faq-q" onclick="hsFaqToggle(<?php echo $i;?>)">
            <span><?php echo esc_html($faq['title']);?></span>
            <i class="fas fa-chevron-down"></i>
          </div>
          <div class="hs-faq-a"><?php echo nl2br(esc_html($faq['desc']??''));?></div>
        </div>
        <?php endforeach;?>
      </div>
    </div>
    <?php endif;?>

  </main>

  <!-- SIDEBAR -->
  <aside class="hs-sidebar">



    <div class="hs-form-card" id="hs-query-form">
      <div class="hs-form-head"><h3>📩 Hospital Enquiry</h3><p>Get information, pricing & appointments</p></div>
      <div class="hs-form-body">

        <div class="hs-form-success" id="hsFormSuccess">
          <div class="hs-form-success-ico"><i class="fas fa-check"></i></div>
          <h3>Enquiry Sent!</h3>
          <p>Our team will contact you within <strong>24 hours</strong>.</p>
        </div>

        <form id="hsForm">
          <input type="hidden" name="action"   value="hosp_query_submit">
          <input type="hidden" name="nonce"    value="<?php echo wp_create_nonce('hosp_query');?>">
          <input type="hidden" name="hosp_id"  value="<?php echo $pid;?>">

          <!-- Auto-fill hospital name preview -->
          <div style="display:flex;align-items:center;gap:8px;background:var(--lb);border:1px solid rgba(33,64,129,.15);border-radius:8px;padding:10px 12px;margin-bottom:14px">
            <i class="fas fa-hospital-alt" style="color:var(--blue);font-size:16px;flex-shrink:0"></i>
            <span style="font-size:13px;font-weight:700;color:var(--dark)"><?php echo esc_html($name);?></span>
          </div>

          <div class="hs-fd"><label class="hs-lbl">Full Name <em>*</em></label><input type="text" name="hq_name" class="hs-inp" placeholder="Your full name" required></div>
          <div class="hs-fd"><label class="hs-lbl">Email <em>*</em></label><input type="email" name="hq_email" class="hs-inp" placeholder="your@email.com" required></div>
          <div class="hs-fd">
            <label class="hs-lbl">Phone <em>*</em></label>
            <div class="hs-phone-r">
              <select class="hs-dial" id="hsDialSel" onchange="hsSetDial(this)">
                <option value="">Flag</option>
                <?php foreach($countries as $c):?>
                <option value="<?php echo esc_attr($c['code']);?>" data-dial="<?php echo esc_attr($c['dial']);?>" data-country="<?php echo esc_attr($c['name']);?>"><?php echo $c['flag'].' '.$c['dial'];?></option>
                <?php endforeach;?>
              </select>
              <input type="hidden" name="hq_country"      id="hsCountry" value="">
              <input type="hidden" name="hq_country_code" id="hsCode" value="">
              <input type="tel" name="hq_phone" class="hs-inp" id="hsPhone" placeholder="Phone number" style="flex:1;min-width:0" maxlength="15" required>
            </div>
          </div>
          <div class="hs-fd"><label class="hs-lbl">Treatment / Enquiry</label><input type="text" name="hq_treatment" class="hs-inp" placeholder="e.g. Cardiac Surgery, IVF…"></div>
          <div class="hs-fd"><label class="hs-lbl">Message</label><textarea required  name="hq_message" class="hs-ta" placeholder="Any questions or medical details…"></textarea></div>
          <button type="submit" class="hs-form-submit" id="hsSubmitBtn">
            <i class="fas fa-paper-plane"></i> Send Enquiry
          </button>
          <p class="hs-form-note"><i class="fas fa-lock"></i> Secure & confidential</p>
        </form>

      </div>
    </div>

  </aside>

</div>
</div>

<script>
function hsFaqToggle(i){
  var item=document.getElementById('hsFaq'+i);
  item.classList.toggle('open');
}
function hsSetDial(sel){
  var opt=sel.options[sel.selectedIndex];
  var dial=opt.getAttribute('data-dial')||'';var ctry=opt.getAttribute('data-country')||'';
  document.getElementById('hsCode').value=dial;document.getElementById('hsCountry').value=ctry;
  var ph=document.getElementById('hsPhone');if(!ph.value.trim())ph.value=dial?dial+' ':'';ph.focus();
}
document.getElementById('hsForm').addEventListener('submit',function(e){
  e.preventDefault();
  var btn=document.getElementById('hsSubmitBtn');
  btn.innerHTML='<i class="fas fa-spinner fa-spin"></i> Sending…';btn.disabled=true;
  fetch('<?php echo esc_js(admin_url("admin-ajax.php"));?>',{method:'POST',body:new FormData(this),credentials:'same-origin'})
  .then(r=>r.json()).then(res=>{
    this.style.display='none';document.getElementById('hsFormSuccess').style.display='block';
  }).catch(()=>{this.style.display='none';document.getElementById('hsFormSuccess').style.display='block';});
});
</script>
<?php wp_footer(); ?>
<?php get_footer();?>
<?php endwhile;?>

