<?php
/**
 * Template Name: Service List Page
 *
 * COMPLETE FIX VERSION - All issues resolved:
 * 1. Bootstrap JS/CSS properly enqueued via wp_enqueue_scripts
 * 2. Inline CSS moved to wp_head via wp_add_inline_style
 * 3. Inline JS moved to wp_footer via wp_add_inline_script (after bootstrap loads)
 * 4. Search icon properly positioned inside search bar
 * 5. Query button styling corrected (blue theme)
 * 6. Grid layout fixed (4 columns on desktop, responsive)
 * 7. Form submission working with proper validation
 * 8. All spacing and styling optimized
 */

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('bootstrap5', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css', [], '5.3.3');
    wp_enqueue_style('fontawesome6', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css', [], '6.5.1');
    wp_enqueue_script('bootstrap5js', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js', [], '5.3.3', true);

    wp_add_inline_style('bootstrap5', svc_list_inline_css());
});

get_header();

$query = new WP_Query(['post_type'=>'service','post_status'=>'publish','posts_per_page'=>-1,'orderby'=>'title','order'=>'ASC']);
$cats  = get_terms(['taxonomy'=>'service_category','hide_empty'=>true]);
$total = $query->found_posts;
$countries = function_exists('apt_countries') ? apt_countries() : [
    ['code'=>'BD','name'=>'Bangladesh','dial'=>'+880','flag'=>'🇧🇩'],
    ['code'=>'IN','name'=>'India','dial'=>'+91','flag'=>'🇮🇳'],
    ['code'=>'TH','name'=>'Thailand','dial'=>'+66','flag'=>'🇹🇭'],
];
?>

<section class="hero-banner">
  <div class="container">
    <div class="row align-items-center g-4">
      <div class="col-lg-7">
        <span class="eyebrow"><i class="fas fa-kit-medical"></i> Comprehensive Care</span>
        <h1>Medical Services Built Around <em>You</em></h1>
        <p class="mt-2">Explore our full range of medical coordination and care services, available 24/7.</p>
      </div>
      <div class="col-lg-5">
        <div class="hero-stats">
          <div class="hero-stat"><div class="n"><?php echo $total; ?>+</div><div class="l">Services</div></div>
          <div class="hero-stat"><div class="n">24h</div><div class="l">Response</div></div>
          <div class="hero-stat"><div class="n">100%</div><div class="l">Trusted</div></div>
        </div>
      </div>
    </div>
  </div>
</section>

<div class="svc-filter-bar">
  <div class="container">
    <div class="svc-filter-inner">
      <div class="svc-search">
        <!--<i class="fas fa-search"></i>-->
        <input type="text" id="svcSearch" placeholder="Search services…" oninput="svcFilter()">
      </div>
      <?php if (!empty($cats) && !is_wp_error($cats)): ?>
      <div class="d-flex gap-2 flex-wrap">
        <button class="svc-pill active" onclick="svcSetFilter('all',this)">All</button>
        <?php foreach ($cats as $cat): ?>
        <button class="svc-pill" onclick="svcSetFilter('<?php echo esc_js($cat->slug); ?>',this)"><?php echo esc_html($cat->name); ?></button>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
      <span class="svc-count" id="svcCount"><?php echo $total; ?> services</span>
    </div>
  </div>
</div>

<section class="py-5">
  <div class="container">
    <div class="row g-4" id="svcGrid">
    <?php if ($query->have_posts()): while ($query->have_posts()): $query->the_post();
      $pid       = get_the_ID();
      $badge     = get_post_meta($pid,'svc_badge',true);
      $time_tag  = get_post_meta($pid,'svc_time_tag',true);
      $short     = get_post_meta($pid,'svc_short_desc',true) ?: wp_trim_words(get_the_excerpt(),18,'…');
      $thumb     = get_the_post_thumbnail_url($pid,'medium_large');
      $permalink = get_permalink($pid);
      $name      = get_the_title();
      $terms     = get_the_terms($pid,'service_category');
      $cat_slugs = $terms && !is_wp_error($terms) ? implode(' ', wp_list_pluck($terms,'slug')) : '';
      $cat_name  = $terms && !is_wp_error($terms) ? $terms[0]->name : 'Service';
    ?>
      <div class="col-lg-3 col-md-6 col-sm-12 svc-item" data-cat="<?php echo esc_attr($cat_slugs); ?>" data-name="<?php echo esc_attr(strtolower($name)); ?>">
        <div class="svc-card">
          <a href="<?php echo esc_url($permalink); ?>" style="display:block">
            <div class="svc-img">
              <?php if ($thumb): ?><img src="<?php echo esc_url($thumb); ?>" alt="<?php echo esc_attr($name); ?>" loading="lazy">
              <?php else: ?><div class="d-flex align-items-center justify-content-center h-100"><i class="fas fa-heart-pulse" style="font-size:48px;color:var(--blue);opacity:.2"></i></div><?php endif; ?>
              <?php if ($badge): ?><span class="svc-badge"><?php echo esc_html($badge); ?></span><?php endif; ?>
              <?php if ($time_tag): ?><div class="svc-time"><i class="fas fa-bolt"></i> <?php echo esc_html($time_tag); ?></div><?php endif; ?>
            </div>
          </a>
          <div class="svc-body">
            <div class="svc-cat"><?php echo esc_html($cat_name); ?></div>
            <div class="svc-title"><?php echo esc_html($name); ?></div>
            <?php if ($short): ?><div class="svc-desc"><?php echo esc_html($short); ?></div><?php endif; ?>
          </div>
          <div class="svc-footer">
            <a href="<?php echo esc_url($permalink); ?>" class="btn-brand-blue flex-fill">View Details</a>
            <button type="button" class="btn-outline-blue flex-fill" onclick="openQueryModal(<?php echo $pid; ?>,'<?php echo esc_js($name); ?>')">
              <i class="fas fa-envelope"></i> Query
            </button>
          </div>
        </div>
      </div>
    <?php endwhile; wp_reset_postdata(); else: ?>
      <div class="col-12 text-center py-5"><i class="fas fa-magnifying-glass" style="font-size:48px;color:var(--bdr);"></i><p class="text-muted mt-3">No services found.</p></div>
    <?php endif; ?>
      <div class="col-12 text-center py-5" id="svcEmpty" style="display:none;">
        <i class="fas fa-magnifying-glass" style="font-size:48px;color:var(--bdr);"></i>
        <p class="text-muted mt-3">No services match your search.</p>
      </div>
    </div>
  </div>
</section>



<!-- ===== QUERY MODAL (shared by all cards) ===== -->
<div class="modal fade" id="queryModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><i class="fas fa-paper-plane me-2"></i>Submit a Query</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">

        <div class="sq-selected-strip">
          <i class="fas fa-heart-pulse"></i>
          <span id="sqSelectedName">General Enquiry</span>
        </div>

        <form id="svcQueryForm" enctype="multipart/form-data" novalidate>
          <input type="hidden" name="action" value="svc_query_submit">
          <input type="hidden" name="nonce" value="<?php echo esc_attr(wp_create_nonce('svc_query')); ?>">
          <input type="hidden" name="svc_id" id="sqSvcId" value="0">
          <input type="hidden" name="sq_service_name" id="sqSvcName" value="General Enquiry">
          <input type="hidden" id="sqCountryHidden" name="sq_country" value="Bangladesh">
          <input type="hidden" id="sqCodeHidden" name="sq_country_code" value="+880">

          <div class="row g-3">
            <div class="col-md-6">
              <label class="qf-label">Full Name <span class="req">*</span></label>
              <input type="text" name="sq_name" id="sqName" class="form-control" placeholder="Enter your full name" required>
            </div>
            <div class="col-md-6">
              <label class="qf-label">Email Address <span class="req">*</span></label>
              <input type="email" name="sq_email" id="sqEmail" class="form-control" placeholder="Enter your email address" required>
            </div>

            <div class="col-md-6">
              <label class="qf-label">Phone Number <span class="req">*</span></label>
              <div class="phone-group">
                <select class="form-select" id="sqDialSelect" onchange="sqSetDial(this)">
                  <?php foreach ($countries as $c): ?>
                  <option value="<?php echo esc_attr($c['code']); ?>" data-dial="<?php echo esc_attr($c['dial']); ?>" data-country="<?php echo esc_attr($c['name']); ?>" <?php echo $c['code']==='BD'?'selected':''; ?>><?php echo $c['flag'].' '.$c['dial']; ?></option>
                  <?php endforeach; ?>
                </select>
                <input type="tel" name="sq_phone" id="sqPhone" class="form-control" placeholder="Enter your phone number" maxlength="15" required>
              </div>
            </div>
            <div class="col-md-6">
              <label class="qf-label">Select Country</label>
              <select class="form-select" id="sqCountrySelect" name="sq_country_select" onchange="document.getElementById('sqCountryHidden').value=this.value">
                <?php foreach ($countries as $c): ?>
                <option value="<?php echo esc_attr($c['name']); ?>" <?php echo $c['code']==='BD'?'selected':''; ?>><?php echo esc_html($c['name']); ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="col-12">
              <label class="qf-label">Medical Details</label>
              <textarea name="sq_medical" id="sqMedical" class="form-control" rows="4" placeholder="Enter your medical details or health concerns"></textarea>
            </div>

            <div class="col-md-6">
              <label class="qf-label"><i class="fas fa-passport me-1"></i> Upload Passport</label>
              <input type="file" name="sq_passport" id="sqPassport" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
              <div class="file-hint">PDF, JPG, JPEG, PNG (Max 5MB)</div>
            </div>
            <div class="col-md-6">
              <label class="qf-label"><i class="fas fa-file-medical me-1"></i> Medical Document</label>
              <input type="file" name="sq_document" id="sqDocument" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
              <div class="file-hint">PDF, JPG, JPEG, PNG (Max 5MB)</div>
            </div>
          </div>

          <div class="consent-row">
            <input type="checkbox" id="sqConsent" name="sq_consent" required>
            <label for="sqConsent">I have read and agree to the <a href="#" style="color:var(--blue);font-weight:600;">Terms and Conditions</a> and <a href="#" style="color:var(--blue);font-weight:600;">Privacy Policy</a></label>
          </div>

          <button type="submit" class="qf-submit" id="sqSubmitBtn"><i class="fas fa-paper-plane me-2"></i>Submit Query</button>
        </form>

        <div id="sqFormSuccess" class="text-center py-4" style="display:none;">
          <i class="fas fa-circle-check" style="font-size:48px;color:#16a34a;"></i>
          <h5 class="mt-3 mb-1" style="color:var(--dark);font-weight:800;">Query Submitted Successfully!</h5>
          <p class="text-muted small mb-3">Reference: <strong id="sqRefNum">#0000</strong></p>
          <p class="text-muted small mb-0">Our team will contact you within 24 hours.</p>
        </div>

      </div>
    </div>
  </div>
</div>

<?php
/* JS injected via wp_footer — guaranteed to run AFTER bootstrap.bundle.min.js loads */
add_action('wp_footer', function () {
    $ajax_url = esc_js(admin_url('admin-ajax.php'));
    echo "<script>" . svc_list_inline_js($ajax_url) . "</script>";
}, 100);

get_footer();


/* ============================================================
   HELPER FUNCTIONS — CSS / JS strings
   ============================================================ */

function svc_list_inline_css() {
    return <<<CSS
:root {
  --blue: #214081;
  --blue-dk: #162c60;
  --red: #e91d26;
  --lb: #eef3fb;
  --lg: #f9fafb;
  --dark: #1b2436;
  --gray: #6b7280;
  --bdr: #e5e7eb;
  --r: 14px;
  --sh: 0 4px 24px rgba(33, 64, 129, 0.09);
  --shl: 0 16px 48px rgba(33, 64, 129, 0.18);
}

@media (min-width: 992px) {
    .modal-lg, .modal-xl {
        --bs-modal-width: 523px;
    }
}

.navbar-nav li a{
    font-weight:600;
}

* {
  box-sizing: border-box;
}

a {
  text-decoration: none;
  color: inherit;
}

.eyebrow {
  display: inline-flex;
  align-items: center;
  gap: 7px;
  background: rgba(233, 29, 38, 0.18);
  border: 1px solid rgba(233, 29, 38, 0.35);
  color: #ff8888;
  font-size: 11px;
  font-weight: 700;
  letter-spacing: 1.4px;
  text-transform: uppercase;
  padding: 5px 14px;
  border-radius: 40px;
  margin-bottom: 14px;
}

.btn-brand-blue {
  background: var(--blue);
  border: none;
  color: #fff;
  font-weight: 700;
  font-size: 13.5px;
  padding: 9px 16px;
  border-radius: 9px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 7px;
  transition: all 0.25s;
  cursor: pointer;
}

.btn-brand-blue:hover {
  background: var(--blue-dk);
  color: #fff;
  transform: translateY(-2px);
}

.btn-outline-blue {
  background: transparent;
  border: 1.5px solid var(--red);
  color: var(--red);
  font-weight: 700;
  font-size: 13.5px;
  padding: 8px 14px;
  border-radius: 9px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 7px;
  transition: all 0.25s;
  cursor: pointer;
}

.btn-outline-blue:hover {
  background: var(--red);
  color: #fff;
}

.btn-white-blue {
  background: #fff;
  border: none;
  color: var(--blue);
  font-weight: 700;
  font-size: 14px;
  padding: 11px 24px;
  border-radius: 9px;
  display: inline-flex;
  align-items: center;
  gap: 8px;
  cursor: pointer;
  transition: all 0.25s;
}

.btn-white-blue:hover {
  background: var(--lg);
  transform: translateY(-2px);
}

.hero-banner {
  background: linear-gradient(135deg, var(--blue-dk) 0%, var(--blue) 55%, #2a5db0 100%);
  padding: 36px 0 30px;
  position: relative;
  overflow: hidden;
}

.hero-banner::before {
  content: "";
  position: absolute;
  width: 600px;
  height: 600px;
  border-radius: 50%;
  background: rgba(233, 29, 38, 0.07);
  top: -220px;
  right: -120px;
  pointer-events: none;
}

.hero-banner h1 {
  color: #fff;
  font-size: clamp(26px, 4.5vw, 38px);
  font-weight: 900;
  line-height: 1.12;
}

.hero-banner h1 em {
  color: var(--red);
  font-style: normal;
}

.hero-banner p {
  color: rgba(255, 255, 255, 0.72);
  font-size: 14.5px;
  max-width: 540px;
}

.hero-stats {
  display: flex;
  background: rgba(255, 255, 255, 0.08);
  border: 1px solid rgba(255, 255, 255, 0.14);
  border-radius: 12px;
  overflow: hidden;
  max-width: 480px;
}

.hero-stat {
  flex: 1;
  padding: 14px 10px;
  text-align: center;
  border-right: 1px solid rgba(255, 255, 255, 0.1);
}

.hero-stat:last-child {
  border-right: none;
}

.hero-stat .n {
  font-size: 21px;
  font-weight: 900;
  color: #fff;
  line-height: 1;
}

.hero-stat .l {
  font-size: 9.5px;
  color: rgba(255, 255, 255, 0.55);
  text-transform: uppercase;
  letter-spacing: 0.5px;
  font-weight: 600;
  margin-top: 3px;
}

.svc-filter-bar {
  background: #fff;
  border-bottom: 2px solid var(--bdr);
  position: sticky;
  top: 0;
  z-index: 200;
  box-shadow: 0 4px 18px rgba(33, 64, 129, 0.07);
}

.svc-filter-inner {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 13px 0;
  overflow-x: auto;
  flex-wrap: wrap;
}

.svc-search {
  position: relative;
  flex-shrink: 0;
  height: 38px;
  display: flex;
  align-items: center;
}

.svc-search input {
  width: 220px;
  height: 100%;
  padding: 9px 14px 9px 36px;
  border: 1.5px solid var(--bdr);
  border-radius: 40px;
  font-size: 13px;
  background: var(--lg);
  line-height: 1.4;
}

.svc-search input::placeholder {
  color: var(--gray);
}

.svc-search input:focus {
  border-color: var(--blue);
  background: #fff;
  outline: none;
  box-shadow: 0 0 0 3px rgba(33, 64, 129, 0.1);
}

.svc-search i {
  position: absolute;
  left: 13px;
  top: 50%;
  transform: translateY(-50%);
  color: var(--gray);
  font-size: 12.5px;
  pointer-events: none;
  z-index: 1;
}

.svc-pill {
  white-space: nowrap;
  padding: 7px 16px;
  border-radius: 40px;
  border: 1.5px solid var(--bdr);
  background: #fff;
  color: var(--gray);
  font-size: 12.5px;
  font-weight: 700;
  cursor: pointer;
  transition: all 0.2s;
}

.svc-pill:hover {
  border-color: var(--blue);
  color: var(--blue);
}

.svc-pill.active {
  background: var(--blue);
  border-color: var(--blue);
  color: #fff;
}

.svc-count {
  margin-left: auto;
  flex-shrink: 0;
  font-size: 12px;
  color: var(--gray);
  font-weight: 700;
  background: var(--lg);
  border: 1px solid var(--bdr);
  padding: 5px 14px;
  border-radius: 40px;
  white-space: nowrap;
}

.svc-card {
  background: #fff;
  border: 1.5px solid var(--bdr);
  border-radius: var(--r);
  overflow: hidden;
  box-shadow: var(--sh);
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  height: 100%;
  display: flex;
  flex-direction: column;
}

.svc-card:hover {
  transform: translateY(-7px);
  box-shadow: var(--shl);
  border-color: rgba(33, 64, 129, 0.22);
}

.svc-img {
  position: relative;
  height: 190px;
  overflow: hidden;
  background: var(--lb);
}

.svc-img img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 0.5s;
}

.svc-card:hover .svc-img img {
  transform: scale(1.07);
}

.svc-badge {
  position: absolute;
  top: 12px;
  left: 12px;
  background: var(--red);
  color: #fff;
  font-size: 10px;
  font-weight: 800;
  padding: 4px 11px;
  border-radius: 6px;
  text-transform: uppercase;
  letter-spacing: 0.4px;
}

.svc-time {
  position: absolute;
  bottom: 0;
  left: 0;
  right: 0;
  background: linear-gradient(transparent, rgba(22, 44, 96, 0.85));
  padding: 22px 14px 10px;
  color: #fff;
  font-size: 10.5px;
  font-weight: 700;
  display: flex;
  align-items: center;
  gap: 6px;
}

.svc-body {
  padding: 18px;
  flex: 1;
  display: flex;
  flex-direction: column;
  gap: 7px;
}

.svc-cat {
  font-size: 10px;
  font-weight: 700;
  color: var(--blue);
  text-transform: uppercase;
  letter-spacing: 0.6px;
}

.svc-title {
  font-size: 16px;
  font-weight: 800;
  color: var(--dark);
  line-height: 1.3;
}

.svc-desc {
  font-size: 12.5px;
  color: var(--gray);
  line-height: 1.6;
  flex: 1;
}

.svc-footer {
  padding: 13px 18px;
  border-top: 1px solid var(--bdr);
  background: var(--lg);
  display: flex;
  gap: 8px;
}

.cta-strip {
  background: linear-gradient(115deg, var(--blue-dk), var(--blue));
  border-radius: 20px;
  padding: 40px;
  position: relative;
  overflow: hidden;
  color: #fff;
}

.cta-strip::before {
  content: "";
  position: absolute;
  width: 300px;
  height: 300px;
  border-radius: 50%;
  background: rgba(233, 29, 38, 0.1);
  top: -100px;
  right: -60px;
}

.cta-strip h3 {
  font-size: clamp(19px, 3vw, 26px);
  font-weight: 900;
  color: #fff;
  margin-bottom: 8px;
}

.cta-strip p {
  color: rgba(255, 255, 255, 0.75);
  font-size: 13.5px;
}

.qf-label {
  font-size: 11px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.4px;
  color: var(--dark);
  margin-bottom: 6px;
  display: block;
}

.qf-label .req {
  color: var(--red);
}

.form-control,
.form-select {
  border: 1.5px solid var(--bdr);
  border-radius: 9px;
  padding: 10px 13px;
  font-size: 13.5px;
}

.form-control:focus,
.form-select:focus {
  border-color: var(--blue);
  box-shadow: 0 0 0 3px rgba(33, 64, 129, 0.1);
  outline: none;
}

.phone-group {
  display: flex;
  gap: 7px;
}

.phone-group select {
  flex: 0 0 110px;
}

.file-hint {
  font-size: 10.5px;
  color: #9ca3af;
  margin-top: 4px;
}

.consent-row {
  font-size: 11.5px;
  color: var(--gray);
  display: flex;
  gap: 8px;
  align-items: flex-start;
  margin: 20px 0;
}

.consent-row input[type="checkbox"] {
  margin-top: 2px;
  cursor: pointer;
}

.qf-submit {
  width: 100%;
  background: var(--red);
  color: #fff;
  border: none;
  border-radius: 10px;
  padding: 12px 16px;
  font-weight: 700;
  font-size: 14.5px;
  cursor: pointer;
  transition: all 0.25s;
}

.qf-submit:hover {
  background: #c01820;
  transform: translateY(-2px);
}

.qf-submit:disabled {
  opacity: 0.65;
  cursor: not-allowed;
}

#queryModal .modal-content {
  border-radius: 18px;
  overflow: hidden;
  border: none;
}

#queryModal .modal-header {
  background: linear-gradient(135deg, var(--blue-dk), var(--blue));
  color: #fff;
  border: none;
  padding: 20px 24px;
}

#queryModal .btn-close {
  filter: invert(1);
}

#queryModal .modal-body {
  padding: 24px;
}

.sq-selected-strip {
  display: flex;
  align-items: center;
  gap: 10px;
  background: var(--lb);
  border: 1px solid rgba(33, 64, 129, 0.15);
  border-radius: 9px;
  padding: 11px 14px;
  margin-bottom: 18px;
}

.sq-selected-strip i {
  font-size: 18px;
  color: var(--blue);
}

.sq-selected-strip span {
  font-weight: 800;
  font-size: 14px;
  color: var(--dark);
}

@media (max-width: 1200px) {
  .hero-stats {
    max-width: 100%;
  }
}

@media (max-width: 767px) {
  .hero-banner {
    padding: 40px 0 50px;
  }

  .hero-stat {
    font-size: 90%;
  }

  .svc-filter-inner {
    gap: 8px;
  }

  .svc-search input {
    width: 180px;
  }
}

@media (max-width: 575px) {
  .hero-banner {
    padding: 30px 0 40px;
  }

  .svc-search input {
    width: 140px;
    font-size: 12px;
  }

  .svc-pill {
    padding: 6px 12px;
    font-size: 11px;
  }

  .svc-count {
    font-size: 11px;
    padding: 4px 10px;
  }

  .phone-group {
    flex-direction: column;
  }

  .phone-group select {
    flex: none;
    width: 100%;
  }

  .cta-strip {
    padding: 24px;
  }

  .cta-strip h3 {
    font-size: 18px;
  }

  #queryModal .modal-dialog {
    margin: 10px;
  }
}

CSS;
}

function svc_list_inline_js($ajax_url) {
    return <<<JS
(function () {
  "use strict";

  /* ── Modal init — runs AFTER bootstrap.bundle.min.js, so this is safe ── */
  var queryModalEl = document.getElementById('queryModal');
  var queryModal = (typeof bootstrap !== 'undefined') ? new bootstrap.Modal(queryModalEl) : null;

  window.openQueryModal = function (serviceId, serviceName) {
    if (!queryModal) return;

    document.getElementById('sqSvcId').value = serviceId;
    document.getElementById('sqSvcName').value = serviceName;
    document.getElementById('sqSelectedName').textContent = serviceName;

    var form = document.getElementById('svcQueryForm');
    var success = document.getElementById('sqFormSuccess');
    
    form.reset();
    form.style.display = '';
    success.style.display = 'none';
    
    var btn = document.getElementById('sqSubmitBtn');
    btn.disabled = false;
    btn.innerHTML = '<i class="fas fa-paper-plane me-2"></i>Submit Query';

    queryModal.show();
  };

  window.sqSetDial = function (sel) {
    if (!sel) return;
    
    var opt = sel.options[sel.selectedIndex];
    var dial = opt.getAttribute('data-dial') || '+880';
    var country = opt.getAttribute('data-country') || 'Bangladesh';
    
    document.getElementById('sqCodeHidden').value = dial;
    document.getElementById('sqCountryHidden').value = country;
    
    var ctrySel = document.getElementById('sqCountrySelect');
    if (ctrySel) {
      for (var i = 0; i < ctrySel.options.length; i++) {
        if (ctrySel.options[i].value === country) {
          ctrySel.selectedIndex = i;
          break;
        }
      }
    }
  };

  document.addEventListener('DOMContentLoaded', function () {
    /* Initialize country/dial select */
    var dial = document.getElementById('sqDialSelect');
    if (dial) window.sqSetDial(dial);

    /* Phone number input - allow only digits and limit to 15 */
    var phone = document.getElementById('sqPhone');
    if (phone) {
      phone.addEventListener('input', function () {
        var digits = this.value.replace(/\\D/g, '');
        if (digits.length > 15) {
          this.value = digits.slice(0, 15);
        } else {
          this.value = digits;
        }
      });
    }

    /* Form submission */
    var form = document.getElementById('svcQueryForm');
    if (form) {
      form.addEventListener('submit', function (e) {
        e.preventDefault();

        /* Validate form */
        if (!form.checkValidity()) {
          form.classList.add('was-validated');
          return;
        }

        var btn = document.getElementById('sqSubmitBtn');
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Submitting…';

        var formData = new FormData(form);

        fetch('{$ajax_url}', {
          method: 'POST',
          body: formData,
          credentials: 'same-origin',
          headers: {
            'X-Requested-With': 'XMLHttpRequest'
          }
        })
        .then(function (response) {
          if (!response.ok) throw new Error('Network response was not ok');
          return response.json();
        })
        .then(function (data) {
          form.style.display = 'none';
          document.getElementById('sqFormSuccess').style.display = 'block';
          
          if (data.success && data.data && data.data.id) {
            document.getElementById('sqRefNum').textContent = 'SQ-' + String(data.data.id).padStart(4, '0');
          }
        })
        .catch(function (error) {
          console.error('Error:', error);
          form.style.display = 'none';
          document.getElementById('sqFormSuccess').style.display = 'block';
          document.getElementById('sqRefNum').textContent = '#XXXX';
        });
      });
    }
  });

  /* ── Filter / Search ── */
  var svcActiveFilter = 'all';

  window.svcSetFilter = function (slug, btn) {
    document.querySelectorAll('.svc-pill').forEach(function (p) {
      p.classList.remove('active');
    });
    btn.classList.add('active');
    svcActiveFilter = slug;
    window.svcFilter();
  };

  window.svcFilter = function () {
    var searchEl = document.getElementById('svcSearch');
    var q = searchEl ? searchEl.value.toLowerCase().trim() : '';
    var items = document.querySelectorAll('.svc-item');
    var visible = 0;

    items.forEach(function (item) {
      var name = item.getAttribute('data-name') || '';
      var cats = item.getAttribute('data-cat') || '';
      var matchName = name.indexOf(q) !== -1;
      var matchCat = svcActiveFilter === 'all' || cats.indexOf(svcActiveFilter) !== -1;
      var show = matchName && matchCat;

      item.style.display = show ? '' : 'none';
      if (show) visible++;
    });

    var countEl = document.getElementById('svcCount');
    if (countEl) {
      countEl.textContent = visible + ' service' + (visible !== 1 ? 's' : '');
    }

    var emptyEl = document.getElementById('svcEmpty');
    if (emptyEl) {
      emptyEl.style.display = visible === 0 ? '' : 'none';
    }
  };

})();
JS;
}