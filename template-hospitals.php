<?php
/**
 * Template Name: Hospitals Page
 * Drop as archive-hospital.php or set as page template
 */
get_header();

$hq = new WP_Query(['post_type'=>'hospital','post_status'=>'publish','posts_per_page'=>-1,'orderby'=>'title','order'=>'ASC']);
$locations=[]; $specialities_all=[]; 
if($hq->have_posts()){
    foreach($hq->posts as $p){
        $loc=get_post_meta($p->ID,'location',true);
        if($loc&&!in_array($loc,$locations)) $locations[]=$loc;
        $sp=get_post_meta($p->ID,'specialities',true);
        if(is_array($sp)) foreach($sp as $s) if($s&&!in_array($s,$specialities_all)) $specialities_all[]=$s;
    }
    sort($locations); sort($specialities_all);
}
$total=$hq->found_posts;
$countries=function_exists('apt_countries')?apt_countries():[];
?>
<style>
:root{--blue:#214081;--blue-dk:#162C60;--red:#E91D26;--lb:#EEF3FB;--lg:#F9FAFB;--white:#fff;--dark:#1B2436;--gray:#6B7280;--bdr:#E5E7EB;--r:14px;--sh:0 4px 24px rgba(33,64,129,.09);--shl:0 16px 48px rgba(33,64,129,.18)}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
a{text-decoration:none;color:inherit} img{max-width:100%;display:block}
.hl-wrap{max-width:1340px;margin:0 auto;padding:0 24px}

/* HERO */
.hl-hero{background:linear-gradient(135deg,var(--blue-dk) 0%,var(--blue) 55%,#2a5db0 100%);padding:38px 0 34px;position:relative;overflow:hidden}
.hl-hero::before{content:'';position:absolute;width:650px;height:650px;border-radius:50%;background:rgba(233,29,38,.06);top:-220px;right:-100px;pointer-events:none}
.hl-hero::after{content:'';position:absolute;width:350px;height:350px;border-radius:50%;background:rgba(255,255,255,.04);bottom:-100px;left:-70px;pointer-events:none}
.hl-hero-inner{position:relative;z-index:1;display:flex;align-items:center;justify-content:space-between;gap:36px;flex-wrap:wrap}
.hl-hero-left{flex:1;min-width:260px}
.hl-eyebrow{display:inline-flex;align-items:center;gap:7px;background:rgba(233,29,38,.15);border:1px solid rgba(233,29,38,.3);color:#ff8888;font-size:11px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;padding:5px 14px;border-radius:40px;margin-bottom:16px}
.hl-hero-left h1{font-size:clamp(26px,4vw,48px);font-weight:900;color:#fff;line-height:1.1;margin-bottom:12px;letter-spacing:-.5px}
.hl-hero-left h1 em{color:var(--red);font-style:normal}
.hl-hero-left p{font-size:15px;color:rgba(255,255,255,.68);line-height:1.7;max-width:400px}
.hl-hero-cards{display:grid;grid-template-columns:1fr 1fr;gap:12px;flex-shrink:0}
.hl-hero-card{background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.15);border-radius:12px;padding:16px 20px;backdrop-filter:blur(4px);min-width:130px;text-align:center}
.hl-hero-card-n{font-size:26px;font-weight:900;color:#fff;line-height:1}
.hl-hero-card-l{font-size:10.5px;color:rgba(255,255,255,.55);text-transform:uppercase;letter-spacing:.7px;font-weight:600;margin-top:4px}

/* FILTER */
.hl-filter-bar{background:var(--white);border-bottom:2px solid var(--bdr);position:sticky;top:0;z-index:200;box-shadow:0 4px 20px rgba(33,64,129,.07)}
.hl-filter-inner{display:flex;align-items:center;gap:10px;padding:12px 0;overflow-x:auto;scrollbar-width:none}
.hl-filter-inner::-webkit-scrollbar{display:none}
.hl-search{position:relative;flex-shrink:0}
.hl-search input{width:230px;padding:9px 14px 9px 36px;border:1.5px solid var(--bdr);border-radius:40px;font-size:13px;color:var(--dark);outline:none;background:var(--lg);transition:all .2s}
.hl-search input:focus{border-color:var(--blue);background:var(--white);box-shadow:0 0 0 3px rgba(33,64,129,.08)}
.hl-search input::placeholder{color:#9ca3af}
.hl-search-ico{position:absolute;left:12px;top:50%;transform:translateY(-50%);color:var(--gray);font-size:13px}
.hl-sep{width:1px;height:30px;background:var(--bdr);flex-shrink:0}
.hl-pills{display:flex;gap:6px}
.hl-pill{white-space:nowrap;padding:6px 15px;border-radius:40px;border:1.5px solid var(--bdr);background:var(--white);color:var(--gray);font-size:12.5px;font-weight:700;cursor:pointer;transition:all .2s;font-family:inherit}
.hl-pill:hover{border-color:var(--blue);color:var(--blue)}
.hl-pill.active{background:var(--blue);border-color:var(--blue);color:#fff}
.hl-count{margin-left:auto;flex-shrink:0;font-size:12px;color:var(--gray);font-weight:700;background:var(--lg);border:1px solid var(--bdr);padding:5px 14px;border-radius:40px;white-space:nowrap}

/* GRID — 3 column */
.hl-section{padding:52px 0 80px}
.hl-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:20px}
@media(max-width:1080px){.hl-grid{grid-template-columns:repeat(2,1fr)}}
@media(max-width:620px){.hl-grid{grid-template-columns:1fr}}

/* CARD */
.hl-card{background:var(--white);border-radius:var(--r);border:1.5px solid var(--bdr);overflow:hidden;box-shadow:var(--sh);transition:all .3s cubic-bezier(.4,0,.2,1);display:flex;flex-direction:column}
.hl-card:hover{transform:translateY(-7px);box-shadow:var(--shl);border-color:rgba(33,64,129,.22)}
.hl-card-img{position:relative;height:210px;overflow:hidden;background:linear-gradient(135deg,var(--lb),#ccdaf7)}
.hl-card-img img{width:100%;height:100%;object-fit:cover;transition:transform .5s ease}
.hl-card:hover .hl-card-img img{transform:scale(1.06)}
.hl-card-img-ph{width:100%;height:100%;display:flex;align-items:center;justify-content:center}
.hl-card-img-ph i{font-size:64px;color:var(--blue);opacity:.2}
.hl-card-loc{position:absolute;bottom:12px;left:12px;background:rgba(22,44,96,.82);backdrop-filter:blur(4px);color:#fff;font-size:11px;font-weight:700;padding:4px 11px;border-radius:6px;display:flex;align-items:center;gap:5px}
.hl-card-est{position:absolute;top:12px;right:12px;background:var(--blue);color:#fff;font-size:10px;font-weight:800;padding:3px 9px;border-radius:6px}
/* Stats strip */
.hl-card-stats{display:flex;border-bottom:1px solid var(--bdr);background:var(--lb)}
.hl-card-stat{flex:1;text-align:center;padding:10px 8px;border-right:1px solid var(--bdr)}
.hl-card-stat:last-child{border-right:none}
.hl-card-stat-n{font-size:17px;font-weight:900;color:var(--blue);line-height:1}
.hl-card-stat-l{font-size:9.5px;color:var(--gray);text-transform:uppercase;letter-spacing:.5px;font-weight:600;margin-top:3px}
/* Body */
.hl-card-body{padding:18px;flex:1;display:flex;flex-direction:column;gap:8px}
.hl-card-name{font-size:17px;font-weight:800;color:var(--dark);line-height:1.25}
.hl-card-desc{font-size:13px;color:var(--gray);line-height:1.6;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
.hl-card-specs{display:flex;flex-wrap:wrap;gap:5px;margin-top:2px}
.hl-card-spec{background:var(--lb);color:var(--blue);font-size:10.5px;font-weight:700;padding:3px 9px;border-radius:5px}
.hl-card-spec-more{background:#f3f4f6;color:var(--gray)}
/* Footer */
.hl-card-footer{padding:13px 18px;border-top:1px solid var(--bdr);display:flex;align-items:center;gap:8px;background:var(--lg)}
.hl-card-view{flex:1;display:flex;align-items:center;justify-content:center;gap:6px;background:var(--blue);color:#fff;font-size:13px;font-weight:700;padding:9px 14px;border-radius:8px;transition:all .2s}
.hl-card-view:hover{background:var(--blue-dk)}
.hl-card-view i{transition:transform .2s}
.hl-card:hover .hl-card-view i{transform:translateX(4px)}
.hl-card-query{display:flex;align-items:center;gap:5px;border:1.5px solid var(--red);color:var(--red);font-size:12px;font-weight:700;padding:8px 13px;border-radius:8px;transition:all .2s;cursor:pointer;background:var(--white)}
.hl-card-query:hover{background:var(--red);color:#fff}

/* EMPTY */
.hl-empty{grid-column:1/-1;text-align:center;padding:80px 24px;color:var(--gray)}
.hl-empty i{font-size:52px;color:var(--bdr);display:block;margin-bottom:14px}

/* MODAL */
.hl-modal-overlay{display:none;position:fixed;inset:0;z-index:9999;background:rgba(12,20,40,.65);backdrop-filter:blur(5px);align-items:center;justify-content:center;padding:20px}
.hl-modal-overlay.open{display:flex}
.hl-modal{background:var(--white);border-radius:20px;width:100%;max-width:500px;max-height:92vh;overflow-y:auto;box-shadow:0 28px 80px rgba(0,0,0,.3);animation:hlIn .25s ease}
@keyframes hlIn{from{opacity:0;transform:scale(.93) translateY(20px)}to{opacity:1;transform:scale(1) translateY(0)}}
.hl-modal-head{background:linear-gradient(135deg,var(--blue-dk),var(--blue));padding:20px 24px;display:flex;align-items:flex-start;justify-content:space-between;border-radius:20px 20px 0 0;position:sticky;top:0;z-index:1}
.hl-modal-head h2{font-size:17px;font-weight:800;color:#fff;margin-bottom:3px}
.hl-modal-head p{font-size:12px;color:rgba(255,255,255,.6)}
.hl-modal-x{background:rgba(255,255,255,.15);border:none;color:#fff;width:30px;height:30px;border-radius:50%;cursor:pointer;font-size:17px;display:flex;align-items:center;justify-content:center;flex-shrink:0;line-height:1}
.hl-modal-x:hover{background:rgba(255,255,255,.25)}
.hl-modal-body{padding:22px 24px}
.hl-modal-hosp{display:flex;align-items:center;gap:10px;background:var(--lb);border:1px solid rgba(33,64,129,.15);border-radius:10px;padding:12px 14px;margin-bottom:16px}
.hl-modal-hosp-img{width:44px;height:44px;border-radius:8px;overflow:hidden;background:var(--blue);display:flex;align-items:center;justify-content:center;flex-shrink:0}
.hl-modal-hosp-img img{width:100%;height:100%;object-fit:cover}
.hl-modal-hosp-img i{font-size:20px;color:#fff}
.hl-modal-hosp-name{font-size:14px;font-weight:800;color:var(--dark)}
.hl-modal-hosp-loc{font-size:12px;color:var(--blue);font-weight:600;margin-top:2px}

.hl-field{margin-bottom:14px}
.hl-label{display:block;font-size:10.5px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--dark);margin-bottom:5px}
.hl-label em{color:var(--red);font-style:normal;margin-left:2px}
.hl-input,.hl-select,.hl-textarea{width:100%;padding:10px 13px;border-radius:9px;border:1.5px solid var(--bdr);background:var(--white);font-size:13.5px;color:var(--dark);outline:none;font-family:inherit;transition:border-color .2s,box-shadow .2s}
.hl-input:focus,.hl-select:focus,.hl-textarea:focus{border-color:var(--blue);box-shadow:0 0 0 3px rgba(33,64,129,.09)}
.hl-input::placeholder{color:#9ca3af}
.hl-textarea{resize:vertical;min-height:80px}
.hl-select{cursor:pointer;appearance:none;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6'%3E%3Cpath fill='%236B7280' d='M0 0l5 6 5-6z'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 13px center;padding-right:34px}
.hl-phone-row{display:flex;gap:7px}
.hl-dial{flex-shrink:0;width:118px;padding:10px 8px;border-radius:9px;border:1.5px solid var(--bdr);background:var(--lg);font-size:12.5px;color:var(--dark);cursor:pointer;appearance:none;outline:none;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6'%3E%3Cpath fill='%236B7280' d='M0 0l5 6 5-6z'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 8px center;padding-right:24px;transition:border-color .2s}
.hl-dial:focus{border-color:var(--blue);box-shadow:0 0 0 3px rgba(33,64,129,.09)}
.hl-submit{width:100%;padding:12px;border-radius:10px;background:var(--red);color:#fff;font-size:15px;font-weight:700;border:none;cursor:pointer;margin-top:4px;display:flex;align-items:center;justify-content:center;gap:7px;transition:all .25s}
.hl-submit:hover{background:#c01820;transform:translateY(-2px);box-shadow:0 8px 24px rgba(233,29,38,.35)}
.hl-submit:disabled{opacity:.6;transform:none;cursor:not-allowed}
.hl-form-note{font-size:11px;color:var(--gray);text-align:center;margin-top:10px}
.hl-form-note i{color:var(--blue)}
.hl-success{display:none;text-align:center;padding:32px 16px}
.hl-succ-ico{width:68px;height:68px;border-radius:50%;background:rgba(22,163,74,.1);display:flex;align-items:center;justify-content:center;margin:0 auto 16px;animation:hlPop .4s ease}
@keyframes hlPop{from{transform:scale(0)}to{transform:scale(1)}}
.hl-succ-ico i{font-size:28px;color:#16a34a}
.hl-success h3{font-size:18px;font-weight:800;color:var(--dark);margin-bottom:8px}
.hl-success p{font-size:13.5px;color:var(--gray);line-height:1.7}

@media(max-width:768px){.hl-hero-inner{flex-direction:column}.hl-hero-cards{grid-template-columns:1fr 1fr;width:100%}}
@keyframes hlUp{from{opacity:0;transform:translateY(22px)}to{opacity:1;transform:translateY(0)}}
.hl-card{animation:hlUp .4s ease both}
.hl-card:nth-child(1){animation-delay:.05s}.hl-card:nth-child(2){animation-delay:.10s}
.hl-card:nth-child(3){animation-delay:.15s}.hl-card:nth-child(4){animation-delay:.20s}
.hl-card:nth-child(5){animation-delay:.25s}.hl-card:nth-child(6){animation-delay:.30s}
</style>

<!-- HERO -->
<section class="hl-hero">
<div class="hl-wrap">
<div class="hl-hero-inner">
  <div class="hl-hero-left">
    <div class="hl-eyebrow"><i class="fas fa-hospital-alt"></i> Medical Excellence</div>
    <h1>World-Class <em>Hospitals</em><br>at Your Fingertips</h1>
    <p>Explore accredited hospitals offering cutting-edge treatments, world-class specialists, and transparent care.</p>
  </div>
  <div class="hl-hero-cards">
    <div class="hl-hero-card"><div class="hl-hero-card-n"><?php echo $total;?>+</div><div class="hl-hero-card-l">Hospitals</div></div>
    <div class="hl-hero-card"><div class="hl-hero-card-n"><?php echo count($locations);?>+</div><div class="hl-hero-card-l">Locations</div></div>
    <div class="hl-hero-card"><div class="hl-hero-card-n"><?php echo count($specialities_all);?>+</div><div class="hl-hero-card-l">Specialties</div></div>
    <div class="hl-hero-card"><div class="hl-hero-card-n">24h</div><div class="hl-hero-card-l">Response</div></div>
  </div>
</div>
</div>
</section>

<!-- FILTER BAR -->
<div class="hl-filter-bar">
<div class="hl-wrap"><div class="hl-filter-inner">
  <div class="hl-search"><i class="fas fa-search hl-search-ico"></i>
    <input type="text" id="hlSearch" placeholder="Search hospitals…" oninput="hlFilter()">
  </div>
  <?php if(!empty($locations)):?>
  <div class="hl-sep"></div>
  <div class="hl-pills">
    <button class="hl-pill active" onclick="hlSetFilter('all',this)">All</button>
    <?php foreach($locations as $loc):?>
    <button class="hl-pill" onclick="hlSetFilter('<?php echo esc_js(sanitize_title($loc));?>',this)"><?php echo esc_html($loc);?></button>
    <?php endforeach;?>
  </div>
  <?php endif;?>
  <span class="hl-count" id="hlCount"><?php echo $total;?> hospitals</span>
</div></div>
</div>

<!-- GRID -->
<section class="hl-section">
<div class="hl-wrap">
<div class="hl-grid" id="hlGrid">
<?php
if($hq->have_posts()):
  while($hq->have_posts()): $hq->the_post();
    $pid        = get_the_ID();
    $loc        = get_post_meta($pid,'location',true);
    $beds       = get_post_meta($pid,'beds',true);
    $est        = get_post_meta($pid,'established_year',true);
    $tot_dr     = get_post_meta($pid,'total_doctors',true);
    $specs      = get_post_meta($pid,'specialities',true); if(!is_array($specs))$specs=[];
    $thumb      = get_the_post_thumbnail_url($pid,'large');
    $permalink  = get_permalink($pid);
    $loc_slug   = $loc?sanitize_title($loc):'';
    $content    = wp_trim_words(get_the_excerpt()||strip_tags(get_the_content()),18,'…');
?>
<div class="hl-card" data-name="<?php echo esc_attr(strtolower(get_the_title()));?>" data-loc="<?php echo esc_attr($loc_slug);?>">
  <a href="<?php echo esc_url($permalink);?>" style="display:block">
    <div class="hl-card-img">
      <?php if($thumb):?><img src="<?php echo esc_url($thumb);?>" alt="<?php echo esc_attr(get_the_title());?>" loading="lazy">
      <?php else:?><div class="hl-card-img-ph"><i class="fas fa-hospital-alt"></i></div><?php endif;?>
      <?php if($loc):?><span class="hl-card-loc"><i class="fas fa-map-marker-alt"></i><?php echo esc_html($loc);?></span><?php endif;?>
      <?php if($est):?><span class="hl-card-est">Est. <?php echo esc_html($est);?></span><?php endif;?>
    </div>
  </a>

  <!-- Stats strip -->
  <div class="hl-card-stats">
    <div class="hl-card-stat"><div class="hl-card-stat-n"><?php echo $beds?esc_html($beds):'—';?></div><div class="hl-card-stat-l">Beds</div></div>
    <div class="hl-card-stat"><div class="hl-card-stat-n"><?php echo $tot_dr?esc_html($tot_dr):'—';?></div><div class="hl-card-stat-l">Doctors</div></div>
   
  </div>

  <div class="hl-card-body">
    <div class="hl-card-name"><?php the_title();?></div>
 
    <?php if(!empty($specs)):?>
    <div class="hl-card-specs">
      <?php foreach(array_slice($specs,0,3) as $s):?><span class="hl-card-spec"><?php echo esc_html($s);?></span><?php endforeach;?>
      <?php if(count($specs)>3):?><span class="hl-card-spec hl-card-spec-more">+<?php echo count($specs)-3;?></span><?php endif;?>
    </div>
    <?php endif;?>
  </div>

  <div class="hl-card-footer">
    <a href="<?php echo esc_url($permalink);?>" class="hl-card-view">View Details <i class="fas fa-arrow-right"></i></a>
    <button class="hl-card-query"
            onclick="hlOpenModal(<?php echo $pid;?>,'<?php echo esc_js(get_the_title());?>','<?php echo esc_js($loc);?>','<?php echo esc_js($thumb);?>')">
      <i class="fas fa-envelope"></i> Enquire
    </button>
  </div>
</div>
<?php endwhile; wp_reset_postdata();
else:?>
<div class="hl-empty"><i class="fas fa-hospital-alt"></i><p>No hospitals found yet.</p></div>
<?php endif;?>
</div>
</div>
</section>

<!-- QUERY MODAL -->
<div class="hl-modal-overlay" id="hlModal">
<div class="hl-modal">
  <div class="hl-modal-head">
    <div><h2>🏥 Hospital Enquiry</h2><p>Send your query — we'll respond within 24 hours</p></div>
    <button class="hl-modal-x" onclick="hlCloseModal()">&#215;</button>
  </div>
  <div class="hl-modal-body">

    <div class="hl-success" id="hlSuccess">
      <div class="hl-succ-ico"><i class="fas fa-check"></i></div>
      <h3>Query Submitted!</h3>
      <p>Thank you! Our team will contact you within <strong>24 hours</strong> with information about the hospital and available treatments.</p>
    </div>

    <form id="hlForm">
      <input type="hidden" name="action" value="hosp_query_submit">
      <input type="hidden" name="nonce"  value="<?php echo wp_create_nonce('hosp_query');?>">
      <input type="hidden" name="hosp_id" id="hlHospId" value="">

      <div class="hl-modal-hosp" id="hlHospStrip">
        <div class="hl-modal-hosp-img" id="hlHospImg"><i class="fas fa-hospital-alt"></i></div>
        <div><div class="hl-modal-hosp-name" id="hlHospName">Select Hospital</div><div class="hl-modal-hosp-loc" id="hlHospLoc">—</div></div>
      </div>

      <div class="hl-field">
        <label class="hl-label">Full Name <em>*</em></label>
        <input type="text" name="hq_name" class="hl-input" placeholder="Your full name" required>
      </div>
      <div class="hl-field">
        <label class="hl-label">Email Address <em>*</em></label>
        <input type="email" name="hq_email" class="hl-input" placeholder="your@email.com" required>
      </div>
      <div class="hl-field">
        <label class="hl-label">Phone / WhatsApp <em>*</em></label>
        <div class="hl-phone-row">
          <select class="hl-dial" id="hlDialSel" onchange="hlSetDial(this)">
            <option value="">Flag</option>
            <?php foreach($countries as $c):?>
            <option value="<?php echo esc_attr($c['code']);?>" data-dial="<?php echo esc_attr($c['dial']);?>" data-country="<?php echo esc_attr($c['name']);?>">
              <?php echo $c['flag'].' '.$c['dial'];?>
            </option>
            <?php endforeach;?>
          </select>
          <input type="hidden" name="hq_country"      id="hlCountry" value="">
          <input type="hidden" name="hq_country_code" id="hlCode" value="">
          <input type="tel" name="hq_phone" class="hl-input" id="hlPhone" placeholder="Phone number" style="flex:1;min-width:0" maxlength="15" required>
        </div>
      </div>
      <div class="hl-field">
        <label class="hl-label">Treatment / Enquiry Type</label>
        <input type="text" name="hq_treatment" class="hl-input" placeholder="e.g. Cardiac Surgery, IVF, Orthopaedics…">
      </div>
      <div class="hl-field">
        <label class="hl-label">Message</label>
        <textarea name="hq_message" class="hl-textarea" placeholder="Any specific questions or medical details…"></textarea>
      </div>
      <button type="submit" class="hl-submit" id="hlSubmitBtn">
        <i class="fas fa-paper-plane"></i> Send Enquiry
      </button>
      <p class="hl-form-note"><i class="fas fa-lock"></i> 100% secure &amp; confidential</p>
    </form>

  </div>
</div>
</div>

<script>
var hlActiveFilter='all';
function hlSetFilter(slug,btn){document.querySelectorAll('.hl-pill').forEach(b=>b.classList.remove('active'));btn.classList.add('active');hlActiveFilter=slug;hlFilter();}
function hlFilter(){
  var q=(document.getElementById('hlSearch').value||'').toLowerCase().trim();
  var cards=document.querySelectorAll('.hl-card');var vis=0;
  cards.forEach(function(c){
    var nm=c.getAttribute('data-name')||'';var lc=c.getAttribute('data-loc')||'';
    var ok=nm.indexOf(q)!==-1&&(hlActiveFilter==='all'||lc===hlActiveFilter);
    c.style.display=ok?'':'none';if(ok)vis++;
  });
  document.getElementById('hlCount').textContent=vis+' hospital'+(vis!==1?'s':'');
}
function hlOpenModal(id,name,loc,thumb){
  document.getElementById('hlHospId').value=id;
  document.getElementById('hlHospName').textContent=name||'Hospital';
  document.getElementById('hlHospLoc').textContent=loc||'—';
  var img=document.getElementById('hlHospImg');
  img.innerHTML=thumb?'<img src="'+thumb+'" alt="'+name+'" style="width:100%;height:100%;object-fit:cover;border-radius:8px;">':'<i class="fas fa-hospital-alt" style="color:#fff;font-size:20px;"></i>';
  document.getElementById('hlModal').classList.add('open');
  document.body.style.overflow='hidden';
}
function hlCloseModal(){document.getElementById('hlModal').classList.remove('open');document.body.style.overflow='';}
document.getElementById('hlModal').addEventListener('click',function(e){if(e.target===this)hlCloseModal();});
document.addEventListener('keydown',function(e){if(e.key==='Escape')hlCloseModal();});
function hlSetDial(sel){
  var opt=sel.options[sel.selectedIndex];
  var dial=opt.getAttribute('data-dial')||'';var ctry=opt.getAttribute('data-country')||'';
  document.getElementById('hlCode').value=dial;document.getElementById('hlCountry').value=ctry;
  var ph=document.getElementById('hlPhone');if(!ph.value.trim())ph.value=dial?dial+' ':'';ph.focus();
}
document.getElementById('hlForm').addEventListener('submit',function(e){
  e.preventDefault();
  var btn=document.getElementById('hlSubmitBtn');
  btn.innerHTML='<i class="fas fa-spinner fa-spin"></i> Sending…';btn.disabled=true;
  fetch('<?php echo esc_js(admin_url("admin-ajax.php"));?>',{method:'POST',body:new FormData(this),credentials:'same-origin'})
  .then(r=>r.json()).then(res=>{
    this.style.display='none';document.getElementById('hlSuccess').style.display='block';
  }).catch(()=>{this.style.display='none';document.getElementById('hlSuccess').style.display='block';});
});
</script>

<?php get_footer();?>