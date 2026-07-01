<?php
/**
 * Template Name: Book Appointment Page
 * Description: Interactive appointment booking page
 */
get_header();

$countries  = apt_countries();
$eq_types   = apt_enquiry_types();
$comm_types = apt_comm_types();
?>

<style>
/* ========================================================
   APPOINTMENT PAGE — Full Design System
   Colors: #214081 #162C60 #E91D26 #EEF3FB #F9FAFB
   ======================================================== */
:root{
    --blue:#214081; --blue-dk:#162C60; --red:#E91D26;
    --lb:#EEF3FB; --lg:#F9FAFB; --white:#fff;
    --dark:#1B2436; --gray:#6B7280; --bdr:#E5E7EB;
    --green:#16a34a; --r:12px;
    --sh:0 4px 24px rgba(33,64,129,.10);
    --shl:0 20px 60px rgba(33,64,129,.18);
}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
body{color:var(--dark);background:var(--white);line-height:1.6;overflow-x:hidden}
img{max-width:100%;display:block}

/* ── HERO ─────────────────────────────────────────────── */
.apt-pg-hero{
    background:linear-gradient(135deg,var(--blue-dk) 0%,var(--blue) 55%,#2d5aa0 100%);
    padding:32px 0 30px; position:relative; overflow:hidden;
    text-align:center;
}
.apt-pg-hero::before{
    content:''; position:absolute;
    width:600px; height:600px; border-radius:50%;
    background:rgba(233,29,38,.07);
    top:-200px; right:-150px; pointer-events:none;
}
.apt-pg-hero::after{
    content:''; position:absolute;
    width:400px; height:400px; border-radius:50%;
    background:rgba(255,255,255,.04);
    bottom:-120px; left:-80px; pointer-events:none;
}

.apt-pg-hero-inner{position:relative;z-index:1;max-width:680px;margin:0 auto;padding:0 24px}
.apt-eyebrow{
    display:inline-flex; align-items:center; gap:8px;
    background:rgba(233,29,38,.15); border:1px solid rgba(233,29,38,.3);
    color:#ff8888; font-size:11.5px; font-weight:700;
    letter-spacing:1.5px; text-transform:uppercase;
    padding:6px 16px; border-radius:40px; margin-bottom:20px;
}
.apt-pg-hero h1{
    font-size:clamp(30px,5vw,34px); font-weight:900; color:#fff;
    line-height:1.1; margin-bottom:14px; letter-spacing:-.5px;
}
.apt-pg-hero h1 em{color:var(--red);font-style:normal}
.apt-pg-hero p{
    font-size:16px; color:rgba(255,255,255,.72);
    max-width:480px; margin:0 auto 36px; line-height:1.7;
}
.apt-trust-bar{
    display:flex; gap:0; justify-content:center;
    background:rgba(255,255,255,.08);
    border:1px solid rgba(255,255,255,.12);
    border-radius:12px; overflow:hidden;
    max-width:520px; margin:0 auto;
}
.apt-trust-item{
    flex:1; padding:16px 20px; text-align:center;
    border-right:1px solid rgba(255,255,255,.1);
}
.apt-trust-item:last-child{border-right:none}
.apt-trust-num{font-size:24px;font-weight:900;color:#fff;display:block;line-height:1}
.apt-trust-lbl{font-size:10.5px;color:rgba(255,255,255,.5);text-transform:uppercase;letter-spacing:.7px;font-weight:600;margin-top:3px;display:block}

/* ── LAYOUT ───────────────────────────────────────────── */
.apt-layout{
    max-width:1180px; margin:0 auto; padding:60px 24px 80px;
    display:grid; grid-template-columns:1fr 380px; gap:48px; align-items:start;
}

/* ── FORM CARD ────────────────────────────────────────── */
.apt-form-card{
    background:var(--white); border-radius:20px;
    border:1px solid var(--bdr);
    box-shadow:var(--shl); overflow:hidden;
}
.apt-form-top{
    background:linear-gradient(135deg,var(--blue-dk) 0%,var(--blue) 100%);
    padding:28px 32px;
}
.apt-form-top h2{font-size:20px;font-weight:800;color:#fff;margin-bottom:4px}
.apt-form-top p{font-size:13px;color:rgba(255,255,255,.65)}
.apt-form-body{padding:32px}

/* Progress bar */
.apt-progress-wrap{padding:30px 32px 24px;background:var(--white)}
.apt-progress-steps{display:flex;align-items:center;gap:0;margin-bottom:8px}
.apt-step{
    display:flex;flex-direction:column;align-items:center;gap:4px;
    flex:1;position:relative;cursor:pointer;
}
.apt-step::before{
    content:'';position:absolute;top:16px;left:calc(50% + 16px);
    right:calc(-50% + 16px);height:2px;background:var(--bdr);
    z-index:0;transition:background .3s;
}
.apt-step:last-child::before{display:none}
.apt-step.done::before,.apt-step.active::before{background:var(--blue)}
.apt-step-circle{
    width:32px;height:32px;border-radius:50%;
    display:flex;align-items:center;justify-content:center;
    font-size:13px;font-weight:700;border:2px solid var(--bdr);
    background:var(--white);color:var(--gray);z-index:1;
    transition:all .3s;
}
.apt-step.active .apt-step-circle,.apt-step.done .apt-step-circle{
    background:var(--blue);border-color:var(--blue);color:#fff;
}
.apt-step-lbl{font-size:10.5px;font-weight:600;color:var(--gray);text-align:center;transition:color .3s}
.apt-step.active .apt-step-lbl{color:var(--blue)}
.apt-progress-bar-wrap{height:4px;background:var(--bdr);border-radius:4px;overflow:hidden}
.apt-progress-bar{height:100%;background:linear-gradient(90deg,var(--blue),#4070c0);border-radius:4px;transition:width .4s cubic-bezier(.4,0,.2,1)}

/* Form panels */
.apt-panel{display:none}
.apt-panel.active{display:block;animation:aptPanelIn .35s ease both}
@keyframes aptPanelIn{from{opacity:0;transform:translateX(20px)}to{opacity:1;transform:translateX(0)}}

.apt-field-group{margin-bottom:20px}
.apt-field-label{
    display:block;font-size:11.5px;font-weight:700;
    text-transform:uppercase;letter-spacing:.5px;
    color:var(--dark);margin-bottom:7px;
}
.apt-field-label em{color:var(--red);font-style:normal;margin-left:2px}

.apt-input,.apt-select,.apt-textarea{
    width:100%;padding:11px 14px;border-radius:var(--r);
    border:1.5px solid var(--bdr);background:var(--white);
    font-size:14px;color:var(--dark);outline:none;font-family:inherit;
    transition:border-color .2s,box-shadow .2s;
}
.apt-input:focus,.apt-select:focus,.apt-textarea:focus{
    border-color:var(--blue);box-shadow:0 0 0 3px rgba(33,64,129,.1);
}
.apt-input::placeholder{color:#9ca3af}
.apt-textarea{resize:vertical;min-height:100px}
.apt-select{
    cursor:pointer;appearance:none;
    background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6'%3E%3Cpath fill='%236B7280' d='M0 0l5 6 5-6z'/%3E%3C/svg%3E");
    background-repeat:no-repeat;background-position:right 14px center;
    padding-right:36px;
}

/* Phone field with country code */
.apt-phone-wrap{display:flex;gap:8px}
.apt-dial-sel{
    flex-shrink:0;width:140px;padding:11px 10px;
    border-radius:var(--r);border:1.5px solid var(--bdr);
    background:var(--lg);font-size:13px;color:var(--dark);
    cursor:pointer;appearance:none;outline:none;
    background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6'%3E%3Cpath fill='%236B7280' d='M0 0l5 6 5-6z'/%3E%3C/svg%3E");
    background-repeat:no-repeat;background-position:right 10px center;
    padding-right:28px;transition:border-color .2s;
}
.apt-dial-sel:focus{border-color:var(--blue);box-shadow:0 0 0 3px rgba(33,64,129,.1)}

/* 2-col grid */
.apt-grid-2{display:grid;grid-template-columns:1fr 1fr;gap:16px}

/* ── ENQUIRY TYPE CARDS ───────────────────────────────── */
.apt-eq-grid{
    display:grid;grid-template-columns:repeat(auto-fill,minmax(140px,1fr));
    gap:10px;
}
.apt-eq-card{
    display:flex;flex-direction:column;align-items:center;gap:8px;
    padding:14px 12px;border-radius:12px;border:1.5px solid var(--bdr);
    background:var(--white);cursor:pointer;transition:all .2s;text-align:center;
    position:relative;
}
.apt-eq-card:hover{border-color:rgba(33,64,129,.3);background:var(--lb);}
.apt-eq-card.selected{border-color:var(--blue);background:var(--lb);box-shadow:0 0 0 3px rgba(33,64,129,.1);}
.apt-eq-card.selected .apt-eq-check{display:flex}
.apt-eq-ico{
    width:44px;height:44px;border-radius:50%;
    display:flex;align-items:center;justify-content:center;
    font-size:18px;transition:all .2s;
}
.apt-eq-card.selected .apt-eq-ico{transform:scale(1.1)}
.apt-eq-lbl{font-size:12px;font-weight:700;color:var(--dark);line-height:1.3}
.apt-eq-check{
    display:none;position:absolute;top:6px;right:6px;
    width:18px;height:18px;border-radius:50%;background:var(--blue);
    align-items:center;justify-content:center;
}
.apt-eq-check i{color:#fff;font-size:9px}

/* Emergency card special */
.apt-eq-card[data-eq="emergency-support"],.apt-eq-card[data-eq="air-ambulance"]{
    border-color:rgba(233,29,38,.2);
}
.apt-eq-card[data-eq="emergency-support"].selected,
.apt-eq-card[data-eq="air-ambulance"].selected{
    border-color:var(--red);background:#fff5f5;box-shadow:0 0 0 3px rgba(233,29,38,.1);
}

/* ── COMM TYPE ────────────────────────────────────────── */
.apt-comm-grid{display:flex;flex-wrap:wrap;gap:10px}
.apt-comm-card{
    display:flex;align-items:center;gap:8px;
    padding:10px 16px;border-radius:40px;border:1.5px solid var(--bdr);
    background:var(--white);cursor:pointer;transition:all .2s;
    font-size:13px;font-weight:600;color:var(--dark);
}
.apt-comm-card:hover{border-color:rgba(33,64,129,.3)}
.apt-comm-card.selected{color:#fff;border-color:transparent}
.apt-comm-ico{width:24px;height:24px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:12px;color:#fff;flex-shrink:0}

/* ── FILE UPLOAD ──────────────────────────────────────── */
.apt-file-zone{
    border:2px dashed var(--bdr);border-radius:12px;
    padding:28px 20px;text-align:center;cursor:pointer;
    transition:all .25s;background:var(--lg);position:relative;
}
.apt-file-zone:hover,.apt-file-zone.drag{
    border-color:var(--blue);background:var(--lb);
}
.apt-file-zone input[type=file]{
    position:absolute;inset:0;opacity:0;cursor:pointer;width:100%;height:100%;
}
.apt-file-zone-ico{
    width:52px;height:52px;border-radius:50%;
    background:var(--lb);display:flex;align-items:center;
    justify-content:center;margin:0 auto 12px;
}
.apt-file-zone-ico i{font-size:22px;color:var(--blue)}
.apt-file-zone h4{font-size:14px;font-weight:700;color:var(--dark);margin-bottom:4px}
.apt-file-zone p{font-size:12px;color:var(--gray)}
.apt-file-chosen{
    display:none;align-items:center;gap:12px;
    background:var(--lb);border:1px solid rgba(33,64,129,.2);
    border-radius:10px;padding:12px 16px;margin-top:12px;
}
.apt-file-chosen.visible{display:flex}
.apt-file-chosen-ico{width:36px;height:36px;border-radius:8px;background:var(--blue);display:flex;align-items:center;justify-content:center;flex-shrink:0}
.apt-file-chosen-ico i{color:#fff;font-size:15px}
.apt-file-chosen-name{flex:1;font-size:13px;font-weight:600;color:var(--dark);overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.apt-file-remove{background:none;border:none;color:var(--red);cursor:pointer;font-size:18px;padding:0 4px;line-height:1}

/* ── NAV BUTTONS ─────────────────────────────────────── */
.apt-form-nav{
    display:flex;justify-content:space-between;align-items:center;
    margin-top:28px;padding-top:20px;border-top:1px solid var(--bdr);
}
.apt-btn-prev{
    display:flex;align-items:center;gap:6px;padding:11px 22px;
    border-radius:var(--r);border:1.5px solid var(--bdr);
    background:var(--white);color:var(--gray);font-size:14px;
    font-weight:700;cursor:pointer;transition:all .2s;
}
.apt-btn-prev:hover{border-color:var(--blue);color:var(--blue)}
.apt-btn-next{
    display:flex;align-items:center;gap:6px;padding:12px 28px;
    border-radius:var(--r);background:var(--blue);color:#fff;
    font-size:14px;font-weight:700;border:none;cursor:pointer;
    transition:all .25s;
}
.apt-btn-next:hover{background:var(--blue-dk);transform:translateY(-2px);box-shadow:0 8px 24px rgba(33,64,129,.3)}
.apt-btn-submit{
    display:flex;align-items:center;gap:6px;padding:12px 28px;
    border-radius:var(--r);background:var(--red);color:#fff;
    font-size:14px;font-weight:700;border:none;cursor:pointer;
    transition:all .25s;
}
.apt-btn-submit:hover{background:#c01820;transform:translateY(-2px);box-shadow:0 8px 24px rgba(233,29,38,.35)}
.apt-btn-submit:disabled{opacity:.6;transform:none;cursor:not-allowed}

/* ── SUCCESS ──────────────────────────────────────────── */
.apt-success{
    display:none;text-align:center;padding:40px 32px;
    animation:aptPanelIn .5s ease both;
}
.apt-success-circle{
    width:80px;height:80px;border-radius:50%;
    background:rgba(22,163,74,.1);
    display:flex;align-items:center;justify-content:center;
    margin:0 auto 20px;animation:aptPop .5s .2s ease both;
}
@keyframes aptPop{from{transform:scale(0)}to{transform:scale(1)}}
.apt-success-circle i{font-size:36px;color:var(--green)}
.apt-success h2{font-size:22px;font-weight:900;color:var(--dark);margin-bottom:10px}
.apt-success p{font-size:14px;color:var(--gray);line-height:1.7;max-width:360px;margin:0 auto 24px}
.apt-success-ref{
    display:inline-block;background:var(--lb);
    border:1px solid rgba(33,64,129,.2);border-radius:10px;
    padding:12px 24px;font-size:14px;font-weight:700;color:var(--blue);
}

/* ── SIDEBAR ──────────────────────────────────────────── */
.apt-sidebar{display:flex;flex-direction:column;gap:20px;position:sticky;top:24px}

/* Info card */
.apt-info-card{
    background:var(--white);border-radius:20px;
    border:1px solid var(--bdr);box-shadow:var(--sh);overflow:hidden;
}
.apt-info-head{
    background:linear-gradient(135deg,var(--blue-dk),var(--blue));
    padding:22px 24px;color:#fff;
}
.apt-info-head h3{font-size:17px;font-weight:800;margin-bottom:3px}
.apt-info-head p{font-size:12px;color:rgba(255,255,255,.65)}
.apt-info-body{padding:20px 24px}
.apt-info-item{
    display:flex;align-items:flex-start;gap:12px;
    padding:12px 0;border-bottom:1px solid var(--bdr);
}
.apt-info-item:last-child{border-bottom:none;padding-bottom:0}
.apt-info-ico{
    width:36px;height:36px;border-radius:9px;background:var(--lb);
    display:flex;align-items:center;justify-content:center;flex-shrink:0;
}
.apt-info-ico i{color:var(--blue);font-size:14px}
.apt-info-lbl{font-size:12px;font-weight:700;color:var(--gray);margin-bottom:2px}
.apt-info-val{font-size:14px;font-weight:700;color:var(--dark)}

/* Services card */
.apt-services-card{
    background:var(--white);border-radius:20px;
    border:1px solid var(--bdr);box-shadow:var(--sh);padding:22px 24px;
}
.apt-services-card h3{font-size:15px;font-weight:800;color:var(--dark);margin-bottom:16px}
.apt-service-item{
    display:flex;align-items:center;gap:10px;
    padding:10px 12px;border-radius:10px;margin-bottom:8px;
    border:1px solid var(--bdr);background:var(--lg);
    cursor:pointer;transition:all .2s;
}
.apt-service-item:hover{border-color:rgba(33,64,129,.2);background:var(--lb)}
.apt-service-item:last-child{margin-bottom:0}
.apt-service-ico{
    width:34px;height:34px;border-radius:8px;
    display:flex;align-items:center;justify-content:center;font-size:14px;flex-shrink:0;
}
.apt-service-lbl{font-size:13px;font-weight:600;color:var(--dark)}
.apt-service-sub{font-size:11px;color:var(--gray)}

/* Error state */
.apt-field-error .apt-input,
.apt-field-error .apt-select,
.apt-field-error .apt-dial-sel,
.apt-field-error .apt-textarea{border-color:var(--red)!important;box-shadow:0 0 0 3px rgba(233,29,38,.1)!important}
.apt-err-msg{font-size:12px;color:var(--red);margin-top:5px;display:none}
.apt-field-error .apt-err-msg{display:block}

/* ── RESPONSIVE ───────────────────────────────────────── */
@media(max-width:1024px){.apt-layout{grid-template-columns:1fr}.apt-sidebar{position:static}}
@media(max-width:640px){
    .apt-eq-grid{grid-template-columns:repeat(3,1fr)}
    .apt-grid-2{grid-template-columns:1fr}
    .apt-form-body{padding:20px}
    .apt-trust-bar{flex-direction:column}
    .apt-trust-item{border-right:none;border-bottom:1px solid rgba(255,255,255,.1);padding:12px 20px}
    .apt-trust-item:last-child{border-bottom:none}
}
@media(max-width:400px){.apt-eq-grid{grid-template-columns:1fr 1fr}}
</style>

<!-- ── HERO ──────────────────────────────────────────── -->
<section class="apt-pg-hero">
    <div class="apt-pg-hero-inner">
        <div class="apt-eyebrow">
            <i class="fas fa-calendar-check"></i> Book Your Appointment
        </div>
        <h1>Your Health, Our <em>Priority</em></h1>
        <p>Connect with world-class medical specialists. Fast, secure, and personalised care starts here.</p>

        <div class="apt-trust-bar">
            <div class="apt-trust-item">
                <span class="apt-trust-num">24h</span>
                <span class="apt-trust-lbl">Response Time</span>
            </div>
            <div class="apt-trust-item">
                <span class="apt-trust-num">100%</span>
                <span class="apt-trust-lbl">Confidential</span>
            </div>
            <div class="apt-trust-item">
                <span class="apt-trust-num">Free</span>
                <span class="apt-trust-lbl">Consultation</span>
            </div>
        </div>
    </div>
</section>

<!-- ── MAIN LAYOUT ─────────────────────────────────── -->
<div class="apt-layout">

    <!-- ── FORM ──────────────────────────────────── -->
    <div>
    <div class="apt-form-card">
        <div class="apt-form-top">
            <h2>📋 Appointment Request Form</h2>
            <p>Fill in your details — takes less than 2 minutes</p>
        </div>

        <!-- Progress -->
        <div class="apt-progress-wrap">
            <div class="apt-progress-steps">
                <?php
                $steps = [
                    1 => ['label'=>'Personal Info','icon'=>'1'],
                    2 => ['label'=>'Enquiry Type', 'icon'=>'2'],
                    3 => ['label'=>'Medical Info',  'icon'=>'3'],
                    4 => ['label'=>'Confirm',        'icon'=>'4'],
                ];
                foreach ($steps as $n => $st) :
                ?>
                <div class="apt-step <?php echo $n===1?'active':''; ?>" id="apt-step-<?php echo $n; ?>"
                     onclick="aptGoStep(<?php echo $n; ?>)">
                    <div class="apt-step-circle" id="apt-step-circle-<?php echo $n; ?>">
                        <?php echo $n; ?>
                    </div>
                    <span class="apt-step-lbl"><?php echo $st['label']; ?></span>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="apt-progress-bar-wrap" style="margin-top:12px">
                <div class="apt-progress-bar" id="aptProgressBar" style="width:25%"></div>
            </div>
        </div>

        <div class="apt-form-body">

        <!-- Success state -->
        <div class="apt-success" id="aptSuccess">
            <div class="apt-success-circle"><i class="fas fa-check"></i></div>
            <h2>Appointment Requested!</h2>
            <p>Thank you! Our team will review your request and contact you within <strong>24 hours</strong> via your preferred channel.</p>
            <div class="apt-success-ref" id="aptSuccessRef">Ref: #000</div>
        </div>

        <form id="aptForm" enctype="multipart/form-data" novalidate>
            <input type="hidden" name="action" value="apt_submit">
            <input type="hidden" name="nonce" id="aptNonce" value="<?php echo wp_create_nonce('apt_submit'); ?>">

            <!-- ── PANEL 1: Personal Info ─────────────── -->
            <div class="apt-panel active" id="apt-panel-1">

                <div class="apt-field-group" id="fg-name">
                    <label class="apt-field-label">Full Name <em>*</em></label>
                    <input type="text" name="apt_name" class="apt-input"
                           placeholder="Enter your full name" autocomplete="name">
                    <span class="apt-err-msg">Please enter your name</span>
                </div>

                <div class="apt-field-group" id="fg-email">
                    <label class="apt-field-label">Email Address <em>*</em></label>
                    <input type="email" name="apt_email" class="apt-input"
                           placeholder="your@email.com" autocomplete="email">
                    <span class="apt-err-msg">Please enter a valid email</span>
                </div>

                <div class="apt-field-group" id="fg-phone">
                    <label class="apt-field-label">Phone / WhatsApp <em>*</em></label>
                    <div class="apt-phone-wrap">
                        <select class="apt-dial-sel" id="aptDialSel" onchange="aptSetDial(this)">
                            <option value="" data-dial="">Select</option>
                            <?php foreach ($countries as $c) : ?>
                            <option value="<?php echo esc_attr($c['code']); ?>"
                                    data-dial="<?php echo esc_attr($c['dial']); ?>"
                                    data-country="<?php echo esc_attr($c['name']); ?>">
                                <?php echo $c['flag'].' '.$c['dial']; ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                        <input type="hidden" name="apt_country" id="aptCountryHidden" value="">
                        <input type="hidden" name="apt_country_code" id="aptCountryCode" value="">
                        <input type="tel" name="apt_phone" class="apt-input"
                               id="aptPhoneInput" placeholder="Phone number"
                               maxlength="15" minlength="5" inputmode="numeric"
                               style="flex:1;min-width:0"
                               oninput="aptPhoneFilter(this)">
                    </div>
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-top:5px;">
                        <span class="apt-err-msg" id="apt-phone-err" style="margin-top:0;">Please enter a valid phone number (5–15 digits)</span>
                        <span id="aptPhoneCounter"
                              style="font-size:11px;font-weight:700;color:var(--gray);
                                     background:var(--lg);border:1px solid var(--bdr);
                                     border-radius:20px;padding:2px 10px;white-space:nowrap;flex-shrink:0;">
                            0 / 15
                        </span>
                    </div>
                </div>

                <div class="apt-field-group" id="fg-date">
                    <label class="apt-field-label">Preferred Date <span style="font-size:10.5px;font-weight:500;color:var(--gray);text-transform:none;letter-spacing:0">(Optional)</span></label>
                    <div style="position:relative;">
                        <input type="date" name="apt_preferred_date" id="aptPreferredDate"
                               class="apt-input" min="<?php echo date('Y-m-d'); ?>"
                               style="padding-left:40px;">
                        <i class="fas fa-calendar-alt" style="position:absolute;left:13px;top:50%;transform:translateY(-50%);color:var(--blue);font-size:14px;pointer-events:none;"></i>
                    </div>
                    <span style="font-size:11px;color:var(--gray);margin-top:4px;display:block;">
                        <i class="fas fa-info-circle" style="margin-right:3px;color:var(--blue);"></i>
                        Select your preferred appointment date. We'll confirm availability within 24 hours.
                    </span>
                </div>

                <div class="apt-form-nav">
                    <span></span>
                    <button type="button" class="apt-btn-next" onclick="aptNext(1)">
                        Next <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </div>

            <!-- ── PANEL 2: Enquiry + Communication ──── -->
            <div class="apt-panel" id="apt-panel-2">

                <div class="apt-field-group" id="fg-enquiry">
                    <label class="apt-field-label">Enquiry Type <em>*</em></label>
                    <input type="hidden" name="apt_enquiry_type" id="aptEnquiryVal" value="">
                    <div class="apt-eq-grid">
                        <?php foreach ($eq_types as $ek => $ev) : ?>
                        <div class="apt-eq-card" data-eq="<?php echo $ek; ?>"
                             onclick="aptSelectEq('<?php echo $ek; ?>',this)"
                             style="<?php echo in_array($ek,['emergency-support','air-ambulance'])?'--eq-red:1':''; ?>">
                            <div class="apt-eq-check"><i class="fas fa-check"></i></div>
                            <div class="apt-eq-ico"
                                 style="background:<?php echo $ev['color']; ?>1a;">
                                <i class="fas <?php echo $ev['icon']; ?>"
                                   style="color:<?php echo $ev['color']; ?>"></i>
                            </div>
                            <div class="apt-eq-lbl"><?php echo $ev['label']; ?></div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <span class="apt-err-msg">Please select an enquiry type</span>
                </div>

                <div class="apt-field-group" id="fg-comm" style="margin-top:24px">
                    <label class="apt-field-label">Preferred Communication <em>*</em></label>
                    <input type="hidden" name="apt_comm_type" id="aptCommVal" value="">
                    <div class="apt-comm-grid">
                        <?php foreach ($comm_types as $ck => $cv) : ?>
                        <div class="apt-comm-card" data-cm="<?php echo $ck; ?>"
                             onclick="aptSelectComm('<?php echo $ck; ?>','<?php echo esc_js($cv['color']); ?>',this)">
                            <div class="apt-comm-ico" style="background:<?php echo $cv['color']; ?>">
                                <i class="<?php echo $cv['icon']; ?>" style="font-size:12px"></i>
                            </div>
                            <?php echo $cv['label']; ?>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <span class="apt-err-msg">Please select a communication channel</span>
                </div>

                <div class="apt-form-nav">
                    <button type="button" class="apt-btn-prev" onclick="aptGoStep(1)">
                        <i class="fas fa-arrow-left"></i> Back
                    </button>
                    <button type="button" class="apt-btn-next" onclick="aptNext(2)">
                        Next <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </div>

            <!-- ── PANEL 3: Medical Info ──────────────── -->
            <div class="apt-panel" id="apt-panel-3">

                <div class="apt-field-group">
                    <label class="apt-field-label">Medical Details</label>
                    <textarea name="apt_medical" class="apt-textarea"
                              placeholder="Describe your condition, symptoms, or reason for appointment. Include any relevant medical history…"></textarea>
                </div>

                <div class="apt-field-group">
                    <label class="apt-field-label">Medical Documents <span style="font-size:10.5px;font-weight:500;color:var(--gray);text-transform:none;letter-spacing:0">(Optional)</span></label>
                    <div class="apt-file-zone" id="aptFileZone">
                        <input type="file" name="apt_document" id="aptFileInput"
                               accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.heic"
                               onchange="aptFileChosen(this)">
                        <div class="apt-file-zone-ico">
                            <i class="fas fa-cloud-arrow-up"></i>
                        </div>
                        <h4>Upload Medical Reports / Scans</h4>
                        <p>PDF, Word, JPG, PNG · Max 10MB · Click or drag & drop</p>
                    </div>
                    <div class="apt-file-chosen" id="aptFileChosen">
                        <div class="apt-file-chosen-ico">
                            <i class="fas fa-file-medical"></i>
                        </div>
                        <span class="apt-file-chosen-name" id="aptFileName">—</span>
                        <button type="button" class="apt-file-remove" onclick="aptRemoveFile()">&#215;</button>
                    </div>
                </div>

                <div class="apt-form-nav">
                    <button type="button" class="apt-btn-prev" onclick="aptGoStep(2)">
                        <i class="fas fa-arrow-left"></i> Back
                    </button>
                    <button type="button" class="apt-btn-next" onclick="aptNext(3)">
                        Review <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </div>

            <!-- ── PANEL 4: Confirm / Review ─────────── -->
            <div class="apt-panel" id="apt-panel-4">

                <div style="background:var(--lg);border-radius:14px;padding:22px;margin-bottom:24px;border:1px solid var(--bdr)">
                    <h3 style="font-size:15px;font-weight:800;color:var(--dark);margin-bottom:16px;display:flex;align-items:center;gap:8px">
                        <i class="fas fa-clipboard-check" style="color:var(--blue)"></i> Review Your Details
                    </h3>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px" id="aptReviewGrid">
                        <!-- filled by JS -->
                    </div>
                </div>

                <div style="background:#fff5f5;border:1px solid rgba(233,29,38,.2);border-radius:12px;padding:16px 20px;margin-bottom:20px;display:flex;align-items:flex-start;gap:12px">
                    <i class="fas fa-shield-halved" style="color:var(--blue);font-size:18px;margin-top:2px;flex-shrink:0"></i>
                    <p style="font-size:13px;color:var(--gray);line-height:1.6">
                        Your information is <strong style="color:var(--dark)">100% confidential</strong> and protected under our privacy policy. We will never share your medical details with third parties.
                    </p>
                </div>

                <div class="apt-form-nav">
                    <button type="button" class="apt-btn-prev" onclick="aptGoStep(3)">
                        <i class="fas fa-arrow-left"></i> Edit
                    </button>
                    <button type="submit" class="apt-btn-submit" id="aptSubmitBtn">
                        <i class="fas fa-paper-plane"></i>
                        <span>Submit Appointment</span>
                    </button>
                </div>
            </div>

        </form>
        </div><!-- .apt-form-body -->
    </div><!-- .apt-form-card -->
    </div>

    <!-- ── SIDEBAR ────────────────────────────────── -->
    <aside class="apt-sidebar">

        <div class="apt-info-card">
            <div class="apt-info-head">
                <h3>📞 Contact Information</h3>
                <p>We're available 24/7 for emergencies</p>
            </div>
            <div class="apt-info-body">
                <div class="apt-info-item">
                    <div class="apt-info-ico"><i class="fas fa-clock"></i></div>
                    <div>
                        <div class="apt-info-lbl">Response Time</div>
                        <div class="apt-info-val">Within 24 Hours</div>
                    </div>
                </div>
                <div class="apt-info-item">
                    <div class="apt-info-ico"><i class="fas fa-envelope"></i></div>
                    <div>
                        <div class="apt-info-lbl">Email</div>
                        <div class="apt-info-val"><?php echo antispambot(get_option('admin_email')); ?></div>
                    </div>
                </div>
                <div class="apt-info-item">
                    <div class="apt-info-ico" style="background:rgba(233,29,38,.1)"><i class="fas fa-truck-medical" style="color:var(--red)"></i></div>
                    <div>
                        <div class="apt-info-lbl">Emergency</div>
                        <div class="apt-info-val" style="color:var(--red)">24/7 Emergency Line</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="apt-services-card">
            <h3>🏥 Our Services</h3>
            <?php
            $services = [
                ['icon'=>'fa-calendar-check','color'=>'#214081','bg'=>'#EEF3FB','label'=>'Appointment Booking',  'sub'=>'Schedule with specialists'],
                ['icon'=>'fa-user-doctor',   'color'=>'#0891b2','bg'=>'#e0f2fe','label'=>'Medical Consultation', 'sub'=>'Expert second opinion'],
                ['icon'=>'fa-pills',         'color'=>'#7c3aed','bg'=>'#f3e8ff','label'=>'Medicine Guidance',    'sub'=>'Prescriptions & advice'],
                ['icon'=>'fa-helicopter-symbol','color'=>'#E91D26','bg'=>'#fff5f5','label'=>'Air Ambulance',     'sub'=>'Emergency medical transport'],
            ];
            foreach ($services as $sv) :
            ?>
            <div class="apt-service-item"
                 onclick="aptQuickSelect('<?php echo $sv['label']; ?>')">
                <div class="apt-service-ico" style="background:<?php echo $sv['bg']; ?>">
                    <i class="fas <?php echo $sv['icon']; ?>" style="color:<?php echo $sv['color']; ?>"></i>
                </div>
                <div>
                    <div class="apt-service-lbl"><?php echo $sv['label']; ?></div>
                    <div class="apt-service-sub"><?php echo $sv['sub']; ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

    </aside>
</div><!-- .apt-layout -->

<script>
/* ============================================================
   APPOINTMENT FORM — Multi-Step JS
   ============================================================ */
var aptCurrentStep = 1;
var aptTotalSteps  = 4;
var aptEnquiryLabels = <?php echo wp_json_encode(array_map(function($v){ return $v['label']; }, apt_enquiry_types())); ?>;
var aptCommLabels    = <?php echo wp_json_encode(array_map(function($v){ return $v['label']; }, apt_comm_types())); ?>;

/* ── Step navigation ─────────────────────────────────── */
function aptGoStep(n) {
    if (n < 1 || n > aptTotalSteps) return;
    // Hide current
    document.getElementById('apt-panel-'+aptCurrentStep).classList.remove('active');
    // Update steps
    for (var i=1; i<=aptTotalSteps; i++) {
        var el = document.getElementById('apt-step-'+i);
        var ci = document.getElementById('apt-step-circle-'+i);
        el.classList.remove('active','done');
        if (i < n)       { el.classList.add('done'); ci.innerHTML='<i class="fas fa-check" style="font-size:12px"></i>'; }
        else if (i === n){ el.classList.add('active'); ci.textContent=i; }
        else             { ci.textContent=i; }
    }
    aptCurrentStep = n;
    document.getElementById('apt-panel-'+n).classList.add('active');
    // Update progress bar
    document.getElementById('aptProgressBar').style.width = (n/aptTotalSteps*100)+'%';
    // Scroll to top of form
    document.querySelector('.apt-form-card').scrollIntoView({behavior:'smooth',block:'nearest'});
    // Build review on step 4
    if (n === 4) aptBuildReview();
}

/* ── Validation + Next ───────────────────────────────── */
function aptNext(step) {
    var valid = true;
    if (step === 1) {
        valid = aptValidate('fg-name',  '[name="apt_name"]',  function(v){return v.trim().length>=2}) &
                aptValidate('fg-email', '[name="apt_email"]', function(v){return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v)}) &
                aptValidate('fg-phone', '#aptPhoneInput', function(v){
            // Strip dial code prefix (e.g. "+66 ") and count only digits
            var digits = v.replace(/[^0-9]/g, '');
            var errEl  = document.getElementById('apt-phone-err');
            if (digits.length === 0) {
                if (errEl) errEl.textContent = 'Please enter your phone number';
                return false;
            }
            if (digits.length < 5) {
                if (errEl) errEl.textContent = 'Phone number too short (minimum 5 digits)';
                return false;
            }
            if (digits.length > 15) {
                if (errEl) errEl.textContent = 'Phone number too long (maximum 15 digits)';
                return false;
            }
            return true;
        });
    }
    if (step === 2) {
        valid = aptValidate('fg-enquiry', null, function(){ return document.getElementById('aptEnquiryVal').value !== ''; }) &
                aptValidate('fg-comm',    null, function(){ return document.getElementById('aptCommVal').value !== ''; });
    }
    if (valid) aptGoStep(step+1);
}

function aptValidate(fgId, selector, testFn) {
    var fg = document.getElementById(fgId);
    var val = selector ? (document.querySelector(selector)?.value||'') : '';
    var ok  = testFn(val);
    fg.classList.toggle('apt-field-error', !ok);
    return ok ? 1 : 0;
}

/* Clear errors on input */
document.querySelectorAll('.apt-input,.apt-select,.apt-dial-sel').forEach(function(el){
    el.addEventListener('input',function(){
        var fg = this.closest('.apt-field-group');
        if(fg) fg.classList.remove('apt-field-error');
    });
});

/* ── Country / Dial ──────────────────────────────────── */
function aptSetDial(sel) {
    var opt  = sel.options[sel.selectedIndex];
    var dial = opt.getAttribute('data-dial')||'';
    var ctry = opt.getAttribute('data-country')||'';
    document.getElementById('aptCountryCode').value = dial;
    document.getElementById('aptCountryHidden').value = ctry;
    var ph = document.getElementById('aptPhoneInput');
    if (!ph.value || ph.value.trim()==='') ph.value = dial ? dial+' ' : '';
    ph.focus();
    aptPhoneFilter(ph);
}

/* ── Phone number filter — digits only, max 15 ───────── */
function aptPhoneFilter(input) {
    var raw    = input.value;
    var dial   = document.getElementById('aptCountryCode').value || '';
    var prefix = dial ? dial + ' ' : '';

    // Extract the number part after the dial prefix
    var numPart = raw;
    if (dial && raw.startsWith(dial)) {
        numPart = raw.slice(dial.length);
    }

    // Keep only digits and spaces in the number part
    var digitsOnly = numPart.replace(/[^0-9\s]/g, '');

    // Count pure digits (no spaces)
    var digitCount = digitsOnly.replace(/\s/g, '').length;

    // If over 15 digits, trim the excess
    if (digitCount > 15) {
        var kept = '';
        var counted = 0;
        for (var i = 0; i < digitsOnly.length; i++) {
            if (/[0-9]/.test(digitsOnly[i])) {
                if (counted >= 15) break;
                counted++;
            }
            kept += digitsOnly[i];
        }
        digitsOnly = kept;
    }

    // Reconstruct: prefix + cleaned number part
    input.value = prefix + digitsOnly.trimStart();

    // Live counter feedback
    var pureDigits = digitsOnly.replace(/\s/g, '').length;
    var errEl    = document.getElementById('apt-phone-err');
    var counterEl= document.getElementById('aptPhoneCounter');
    var fg       = document.getElementById('fg-phone');

    // Update counter badge
    if (counterEl) {
        counterEl.textContent = pureDigits + ' / 15';
        if (pureDigits === 0) {
            counterEl.style.color        = 'var(--gray)';
            counterEl.style.background   = 'var(--lg)';
            counterEl.style.borderColor  = 'var(--bdr)';
        } else if (pureDigits < 5) {
            counterEl.style.color        = '#E91D26';
            counterEl.style.background   = '#fff5f5';
            counterEl.style.borderColor  = 'rgba(233,29,38,.3)';
        } else {
            counterEl.style.color        = '#16a34a';
            counterEl.style.background   = '#edfaef';
            counterEl.style.borderColor  = 'rgba(22,163,74,.3)';
        }
    }

    // Hide/show error message
    if (errEl && fg) {
        if (pureDigits > 0 && pureDigits <= 15) {
            errEl.style.display = 'none';
            fg.classList.remove('apt-field-error');
        } else if (pureDigits === 0) {
            errEl.textContent = 'Please enter a valid phone number (5–15 digits)';
            errEl.style.color = '';
            errEl.style.display = 'none';
        }
    }
}

/* ── Enquiry type ────────────────────────────────────── */
function aptSelectEq(key, el) {
    document.querySelectorAll('.apt-eq-card').forEach(c=>c.classList.remove('selected'));
    el.classList.add('selected');
    document.getElementById('aptEnquiryVal').value = key;
    var fg = document.getElementById('fg-enquiry');
    if(fg) fg.classList.remove('apt-field-error');
}

/* ── Communication type ──────────────────────────────── */
function aptSelectComm(key, color, el) {
    document.querySelectorAll('.apt-comm-card').forEach(c=>{
        c.classList.remove('selected');
        c.style.background='';c.style.borderColor='';c.style.color='';
    });
    el.classList.add('selected');
    el.style.background = color;
    el.style.borderColor = color;
    el.style.color = '#fff';
    document.getElementById('aptCommVal').value = key;
    var fg = document.getElementById('fg-comm');
    if(fg) fg.classList.remove('apt-field-error');
}

/* Quick select from sidebar */
function aptQuickSelect(label) {
    var keyMap = {
        'Appointment Booking':'make-appointment',
        'Medical Consultation':'medical-consultation',
        'Medicine Guidance':'medicine-help',
        'Air Ambulance':'air-ambulance',
    };
    var key = keyMap[label];
    if (!key) return;
    aptGoStep(2);
    setTimeout(function(){
        var card = document.querySelector('[data-eq="'+key+'"]');
        if(card) { aptSelectEq(key,card); }
    },350);
}

/* ── File upload ─────────────────────────────────────── */
function aptFileChosen(input) {
    if(!input.files||!input.files[0]) return;
    var f = input.files[0];
    if(f.size > 10*1024*1024) { alert('File too large. Max 10MB.'); input.value=''; return; }
    document.getElementById('aptFileName').textContent = f.name;
    document.getElementById('aptFileChosen').classList.add('visible');
    document.getElementById('aptFileZone').style.opacity='.5';
}
function aptRemoveFile(){
    document.getElementById('aptFileInput').value='';
    document.getElementById('aptFileChosen').classList.remove('visible');
    document.getElementById('aptFileZone').style.opacity='1';
}

/* Drag-and-drop */
var fz = document.getElementById('aptFileZone');
['dragover','dragenter'].forEach(e=>fz.addEventListener(e,function(ev){ev.preventDefault();fz.classList.add('drag')}));
['dragleave','drop'].forEach(e=>fz.addEventListener(e,function(){fz.classList.remove('drag')}));

/* ── Build Review ────────────────────────────────────── */
function aptBuildReview() {
    var name   = document.querySelector('[name="apt_name"]').value;
    var email  = document.querySelector('[name="apt_email"]').value;
    var phone  = document.getElementById('aptCountryCode').value +' '+ document.getElementById('aptPhoneInput').value;
    var ctry   = document.getElementById('aptCountryHidden').value;
    var eq     = document.getElementById('aptEnquiryVal').value;
    var cm     = document.getElementById('aptCommVal').value;
    var file   = document.getElementById('aptFileInput').files[0];
    var eqLbl  = aptEnquiryLabels[eq] || eq;
    var cmLbl  = aptCommLabels[cm]    || cm;
    var prefDate = document.getElementById('aptPreferredDate') ? document.getElementById('aptPreferredDate').value : '';
    var prefDateFmt = '';
    if (prefDate) {
        var pd = new Date(prefDate + 'T00:00:00');
        prefDateFmt = pd.toLocaleDateString('en-US',{weekday:'short',year:'numeric',month:'long',day:'numeric'});
    }
    var items  = [
        {l:'Full Name',       v:name},
        {l:'Email',           v:email},
        {l:'Phone',           v:phone},
        {l:'Country',         v:ctry||'—'},
        {l:'Enquiry Type',    v:eqLbl||'—'},
        {l:'Contact Via',     v:cmLbl||'—'},
        {l:'Preferred Date',  v:prefDateFmt||'Not specified'},
        {l:'Document',        v:file?file.name:'Not uploaded'},
    ];
    var html = items.map(function(it){
        return '<div style="display:flex;flex-direction:column;gap:2px">'
            +'<span style="font-size:10.5px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:#6b7280">'+it.l+'</span>'
            +'<span style="font-size:14px;font-weight:600;color:#1d2327">'+escH(it.v)+'</span>'
            +'</div>';
    }).join('');
    document.getElementById('aptReviewGrid').innerHTML = html;
}

function escH(s){return String(s||'').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;')}

/* ── AJAX Submit ─────────────────────────────────────── */
document.getElementById('aptForm').addEventListener('submit', function(e){
    e.preventDefault();
    var btn = document.getElementById('aptSubmitBtn');
    btn.innerHTML='<i class="fas fa-spinner fa-spin"></i> Submitting…';
    btn.disabled=true;

    var fd = new FormData(this);

    fetch('<?php echo esc_js(admin_url("admin-ajax.php")); ?>', {
        method:'POST', body:fd, credentials:'same-origin'
    })
    .then(r=>r.json())
    .then(res=>{
        document.getElementById('apt-panel-4').style.display='none';
        document.querySelector('.apt-progress-wrap').style.display='none';
        var succ = document.getElementById('aptSuccess');
        succ.style.display='block';
        if(res.success && res.data && res.data.id) {
            document.getElementById('aptSuccessRef').textContent='Ref: APT-'+String(res.data.id).padStart(4,'0');
        }
        // Mark all steps done
        for(var i=1;i<=4;i++){
            var el=document.getElementById('apt-step-'+i);
            var ci=document.getElementById('apt-step-circle-'+i);
            if(el){el.classList.add('done');el.classList.remove('active');}
            if(ci) ci.innerHTML='<i class="fas fa-check" style="font-size:12px"></i>';
        }
        document.getElementById('aptProgressBar').style.width='100%';
    })
    .catch(()=>{
        document.getElementById('apt-panel-4').style.display='none';
        document.querySelector('.apt-progress-wrap').style.display='none';
        document.getElementById('aptSuccess').style.display='block';
    });
});
</script>

<?php get_footer(); ?>