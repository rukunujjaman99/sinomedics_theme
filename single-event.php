
<?php get_header(); ?>



   
    <style>
      

        @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes slideInLeft { from { opacity: 0; transform: translateX(-40px); } to { opacity: 1; transform: translateX(0); } }
        @keyframes slideInRight { from { opacity: 0; transform: translateX(40px); } to { opacity: 1; transform: translateX(0); } }
        @keyframes float { 0%, 100% { transform: translateY(0px); } 50% { transform: translateY(-10px); } }

        .header-section { background: #FFFFFF; padding: 20px 0; border-bottom: 1px solid #E5E7EB; position: sticky; top: 0; z-index: 100; }
        .breadcrumb-item { font-size: 14px; color: #6B7280; }
        .breadcrumb-item a { color: #214081; text-decoration: none; }

        .event-hero { padding: 60px 0; background: linear-gradient(135deg, #EEF3FB 0%, rgba(206, 217, 244, 0.3) 100%); position: relative; overflow: hidden; }
        .event-hero::before { content: ''; position: absolute; width: 400px; height: 400px; background: rgba(233, 29, 38, 0.05); border-radius: 50%; top: -100px; right: -100px; animation: float 6s ease-in-out infinite; }
        .event-hero-content { display: grid; grid-template-columns: 1fr 1fr; gap: 60px; align-items: center; position: relative; z-index: 2; }
        .event-info { animation: slideInLeft 0.8s ease-out; }

        .event-date-display { display: inline-block; background: linear-gradient(135deg, #E91D26 0%, #C01820 100%); color: #FFFFFF; padding: 12px 20px; border-radius: 8px; font-weight: 700; margin-bottom: 20px; }
        .event-title { font-family: 'Outfit', serif; font-size: 22px; font-weight: 700; color: #1B2436; margin-bottom: 16px; line-height: 1.2; }
        .event-category { font-size: 14px; font-weight: 700; color: #214081; text-transform: uppercase; margin-bottom: 24px; }
        .event-description { font-size: 15px; color: #6B7280; line-height: 1.8; margin-bottom: 30px; }

        .event-details { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-bottom: 30px; }
        .detail-item { background: #F9FAFB; border: 1px solid #E5E7EB; padding: 20px; border-radius: 12px; transition: all 0.3s; animation: fadeInUp 0.6s ease-out forwards; opacity: 0; }
        .detail-item:nth-child(1) { animation-delay: 0.1s; }
        .detail-item:nth-child(2) { animation-delay: 0.2s; }
        .detail-item:nth-child(3) { animation-delay: 0.3s; }
        .detail-item:nth-child(4) { animation-delay: 0.4s; }
        .detail-item:hover { background: #FFFFFF; border-color: #214081; box-shadow: 0 8px 20px rgba(33, 64, 129, 0.1); transform: translateY(-4px); }
        .detail-label { font-size: 11px; color: #6B7280; text-transform: uppercase; font-weight: 700; margin-bottom: 8px; }
        .detail-value { font-family: 'Outfit', serif; font-size: 14px; font-weight: 700; color: #214081; }

        .cta-btn { display: inline-flex; align-items: center; gap: 8px; background: linear-gradient(135deg, #214081 0%, #162C60 100%); color: #FFFFFF; padding: 14px 32px; border-radius: 8px; text-decoration: none; font-weight: 700; font-size: 14px; transition: all 0.3s; }
        .cta-btn:hover { transform: translateY(-3px); box-shadow: 0 15px 40px rgba(33, 64, 129, 0.3); color: #FFFFFF; }

        .event-image { animation: slideInRight 0.8s ease-out; }
        .event-image img { width: 100%; border-radius: 16px; box-shadow: 0 20px 60px rgba(33, 64, 129, 0.2); height: 400px; object-fit: cover; transition: all 0.5s; }
        .event-image:hover img { transform: scale(1.05); }

        .section { padding: 20px 0; }
        .section-title { font-family: 'Outfit', serif; font-size: 36px; font-weight: 700; color: #1B2436; margin-bottom: 12px; }
        .section-subtitle { font-size: 15px; color: #6B7280; margin-bottom: 40px; }

        .agenda-section { background: linear-gradient(180deg, #FFFFFF 0%, #F9FAFB 100%); }
        .agenda-item { background: #FFFFFF; border-left: 4px solid #214081; padding: 24px; margin-bottom: 16px; border-radius: 8px; animation: fadeInUp 0.6s ease-out forwards; opacity: 0; }
        .agenda-item:nth-child(1) { animation-delay: 0s; }
        .agenda-item:nth-child(2) { animation-delay: 0.1s; }
        .agenda-item:nth-child(3) { animation-delay: 0.2s; }
        .agenda-item:nth-child(4) { animation-delay: 0.3s; }
        .agenda-time { font-weight: 700; color: #E91D26; font-family: 'Outfit', serif; font-size: 14px; margin-bottom: 8px; }
        .agenda-title { font-weight: 700; color: #1B2436; margin-bottom: 4px; }
        .agenda-desc { font-size: 13px; color: #6B7280; }

        .speakers-section { background: #FFFFFF; }
        .speakers-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; margin-top: 50px; }
        .speaker-card { background: #F9FAFB; border: 1px solid #E5E7EB; border-radius: 16px; padding: 24px; text-align: center; transition: all 0.3s; animation: fadeInUp 0.6s ease-out forwards; opacity: 0; }
        .speaker-card:nth-child(1) { animation-delay: 0s; }
        .speaker-card:nth-child(2) { animation-delay: 0.1s; }
        .speaker-card:nth-child(3) { animation-delay: 0.2s; }
        .speaker-card:hover { box-shadow: 0 15px 40px rgba(33, 64, 129, 0.1); border-color: #214081; transform: translateY(-10px); }
        .speaker-image { width: 100px; height: 100px; border-radius: 50%; object-fit: cover; margin: 0 auto 16px; box-shadow: 0 8px 20px rgba(0,0,0,0.1); }
        .speaker-name { font-weight: 700; color: #1B2436; margin-bottom: 4px; }
        .speaker-title { font-size: 13px; color: #6B7280; }

        .registration-section { background: linear-gradient(135deg, #214081 0%, #162C60 100%); color: #FFFFFF; padding: 60px 0; border-radius: 16px; }
        .registration-content { text-align: center; animation: fadeInUp 0.8s ease-out; }
        .registration-title { font-family: 'Outfit', serif; font-size: 36px; font-weight: 700; margin-bottom: 16px; }
        .registration-btn { display: inline-flex; align-items: center; gap: 8px; background: #E91D26; color: #FFFFFF; padding: 16px 40px; border-radius: 8px; text-decoration: none; font-weight: 700; font-size: 14px; transition: all 0.3s; text-transform: uppercase; }
        .registration-btn:hover { background: #C01820; transform: translateY(-3px); color: #FFFFFF; }

        @media (max-width: 1200px) {
            .event-hero-content { grid-template-columns: 1fr; gap: 40px; }
            .speakers-grid { grid-template-columns: repeat(2, 1fr); }
            .event-details { grid-template-columns: 1fr; }
        }

        @media (max-width: 768px) {
            .event-title { font-size: 32px; }
            .speakers-grid { grid-template-columns: 1fr; }
        }
    </style>





<?php
/**
 * Single Event Template
 * File: single-event.php
 * Drop into your active theme folder.
 */

if ( ! function_exists( 'ev_img_url' ) ) {
    function ev_img_url( $id, $size = 'large' ) {
        if ( ! $id ) return '';
        return esc_url( wp_get_attachment_image_url( (int) $id, $size ) ?: '' );
    }
}



if ( have_posts() ) :
while ( have_posts() ) :
    the_post();
    $pid = get_the_ID();

    /* ── Pull all meta ─────────────────────────────── */
    $ev_title         = get_the_title();
    $ev_subtitle      = get_post_meta( $pid, 'ev_subtitle',           true );
    $ev_category      = get_post_meta( $pid, 'ev_category',           true );
    $ev_short_desc    = get_post_meta( $pid, 'ev_short_description',  true );
    $ev_start_date    = get_post_meta( $pid, 'ev_start_date',         true );
    $ev_end_date      = get_post_meta( $pid, 'ev_end_date',           true );
    $ev_time          = get_post_meta( $pid, 'ev_time',               true );
    $ev_duration      = get_post_meta( $pid, 'ev_duration',           true );
    $ev_status        = get_post_meta( $pid, 'ev_status',             true );
    $ev_location      = get_post_meta( $pid, 'ev_location',           true );
    $ev_map_url       = get_post_meta( $pid, 'ev_map_url',            true );

    $ev_attendees     = get_post_meta( $pid, 'ev_expected_attendees', true );
    $ev_speakers_cnt  = get_post_meta( $pid, 'ev_total_speakers',     true );
    $ev_sessions      = get_post_meta( $pid, 'ev_total_sessions',     true );
    $ev_cme           = get_post_meta( $pid, 'ev_cme_credit_hours',   true );

    $ev_hero_img      = get_post_meta( $pid, 'ev_hero_image',         true );
    $ev_banner_img    = get_post_meta( $pid, 'ev_banner_image',       true );
    $ev_video_url     = get_post_meta( $pid, 'ev_video_url',          true );

    $ev_reg_title     = get_post_meta( $pid, 'ev_reg_title',          true );
    $ev_reg_desc      = get_post_meta( $pid, 'ev_reg_description',    true );
    $ev_reg_btn_text  = get_post_meta( $pid, 'ev_reg_btn_text',       true );
    $ev_reg_url       = get_post_meta( $pid, 'ev_reg_url',            true );
    $ev_reg_shortcode = get_post_meta( $pid, 'ev_reg_shortcode',      true );
    $ev_reg_deadline  = get_post_meta( $pid, 'ev_reg_deadline',       true );
    $ev_ticket_price  = get_post_meta( $pid, 'ev_ticket_price',       true );

    $ev_agenda        = get_post_meta( $pid, 'ev_agenda',             true );
    $ev_speakers      = get_post_meta( $pid, 'ev_speakers',           true );
    $ev_gallery       = get_post_meta( $pid, 'ev_gallery',            true );
    $ev_brochure      = get_post_meta( $pid, 'ev_brochure',           true );
    $ev_presentation  = get_post_meta( $pid, 'ev_presentation',       true );

    if ( ! is_array( $ev_agenda ) )   $ev_agenda   = [];
    if ( ! is_array( $ev_speakers ) ) $ev_speakers = [];

    // Gallery: handle both array of ints AND comma-separated string (legacy)
    if ( ! is_array( $ev_gallery ) ) {
        // Maybe stored as comma-separated string — convert
        $ev_gallery = $ev_gallery ? array_filter( array_map( 'absint', explode( ',', (string) $ev_gallery ) ) ) : [];
    }
    $ev_gallery = array_values( array_filter( array_map( 'absint', (array) $ev_gallery ) ) );

    /* ── Computed ───────────────────────────────────── */
    // Date display: "June 15-17, 2024" or single date
    $ev_date_display = '';
    if ( $ev_start_date ) {
        $start_ts  = strtotime( $ev_start_date );
        $end_ts    = $ev_end_date ? strtotime( $ev_end_date ) : 0;
        if ( $end_ts && $ev_end_date !== $ev_start_date ) {
            // Same month/year → "June 15-17, 2024"
            if ( date('m Y', $start_ts) === date('m Y', $end_ts) ) {
                $ev_date_display = date('F j', $start_ts) . '-' . date('j, Y', $end_ts);
            } else {
                $ev_date_display = date('M j', $start_ts) . ' – ' . date('M j, Y', $end_ts);
            }
        } else {
            $ev_date_display = date('F j, Y', $start_ts);
        }
    }

    // Group agenda rows by day_title
    $ev_days = [];
    foreach ( $ev_agenda as $session ) {
        $day_key = trim( ($session['day_title'] ?? '') . '||' . ($session['agenda_date'] ?? '') );
        $ev_days[ $day_key ][] = $session;
    }

    // Hero image
    $ev_hero_img_url = ev_img_url( $ev_hero_img, 'large' );

    // Registration button defaults
    $ev_reg_btn_text = $ev_reg_btn_text ?: 'Register Now';
    $ev_reg_url      = $ev_reg_url      ?: '#registration';
    $ev_reg_title    = $ev_reg_title    ?: 'Ready to Join?';
?>


<?php /* ============================================================
   STEP 1 — HERO SECTION
   ============================================================ */ ?>
<section class="event-hero">
    <div class="container">
        <div class="event-hero-content">

            <!-- Event Info -->
            <div class="event-info">

                <?php if ( $ev_date_display ) : ?>
                <div class="event-date-display">
                    <i class="fas fa-calendar"></i> <?php echo esc_html( $ev_date_display ); ?>
                    <?php if ( $ev_status ) : ?>
                    <span style="margin-left:12px; background:#E91D26; color:#fff; font-size:11px; font-weight:700; padding:3px 10px; border-radius:20px; text-transform:uppercase; letter-spacing:.5px;">
                        <?php echo esc_html( ucfirst( $ev_status ) ); ?>
                    </span>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

                <h1 class="event-title"><?php echo esc_html( $ev_title ); ?></h1>

                <?php if ( $ev_subtitle ) : ?>
                <p class="event-subtitle" style="font-size:16px; color:#E91D26; font-weight:600; margin-bottom:8px;">
                    <?php echo esc_html( $ev_subtitle ); ?>
                </p>
                <?php endif; ?>

                <?php if ( $ev_category ) : ?>
                <p class="event-category"><?php echo esc_html( ucfirst( $ev_category ) ); ?></p>
                <?php endif; ?>

                <?php if ( $ev_short_desc ) : ?>
                <p class="event-description"><?php echo wp_kses_post( $ev_short_desc ); ?></p>
                <?php endif; ?>

                <!-- Detail Items -->
                <div class="event-details">
                    <?php if ( $ev_location ) : ?>
                    <div class="detail-item">
                        <div class="detail-label">
                            <i class="fas fa-map-marker-alt"></i> Location
                        </div>
                        <div class="detail-value">
                            <?php if ( $ev_map_url ) : ?>
                            <a href="<?php echo esc_url( $ev_map_url ); ?>" target="_blank" rel="noopener"
                               style="color:inherit; text-decoration:underline;">
                                <?php echo esc_html( $ev_location ); ?>
                            </a>
                            <?php else : ?>
                            <?php echo esc_html( $ev_location ); ?>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if ( $ev_attendees ) : ?>
                    <div class="detail-item">
                        <div class="detail-label"><i class="fas fa-users"></i> Expected Attendees</div>
                        <div class="detail-value"><?php echo esc_html( number_format( $ev_attendees ) ); ?>+ Professionals</div>
                    </div>
                    <?php endif; ?>

                    <?php if ( $ev_speakers_cnt ) : ?>
                    <div class="detail-item">
                        <div class="detail-label"><i class="fas fa-user-circle"></i> Speakers</div>
                        <div class="detail-value"><?php echo esc_html( $ev_speakers_cnt ); ?>+ Specialists</div>
                    </div>
                    <?php endif; ?>

                    <?php if ( $ev_duration ) : ?>
                    <div class="detail-item">
                        <div class="detail-label"><i class="fas fa-clock"></i> Duration</div>
                        <div class="detail-value"><?php echo esc_html( $ev_duration ); ?></div>
                    </div>
                    <?php endif; ?>

                    <?php if ( $ev_cme ) : ?>
                    <div class="detail-item">
                        <div class="detail-label"><i class="fas fa-certificate"></i> CME Credits</div>
                        <div class="detail-value"><?php echo esc_html( $ev_cme ); ?> Hours</div>
                    </div>
                    <?php endif; ?>

                    <?php if ( $ev_time ) : ?>
                    <div class="detail-item">
                        <div class="detail-label"><i class="fas fa-clock"></i> Start Time</div>
                        <div class="detail-value"><?php echo esc_html( date('g:i A', strtotime($ev_time)) ); ?></div>
                    </div>
                    <?php endif; ?>
                </div>

                <a href="<?php echo esc_url( $ev_reg_url ); ?>" class="cta-btn">
                    <i class="fas fa-ticket-alt"></i>
                    <?php echo esc_html( $ev_reg_btn_text ); ?>
                </a>

            </div>

            <!-- Hero Image -->
            <?php if ( $ev_hero_img_url ) : ?>
            <div class="event-image">
                <img src="<?php echo $ev_hero_img_url; ?>"
                     alt="<?php echo esc_attr( $ev_title ); ?>">
            </div>
            <?php endif; ?>

        </div>
    </div>
</section>


<?php /* ============================================================
   STEP 2 — AGENDA SECTION
   ============================================================ */ ?>
<?php if ( ! empty( $ev_agenda ) ) : ?>
<section class="section agenda-section">
    <div class="container">
        <h2 class="section-title">Event <span style="color: #214081;">Agenda</span></h2>
        <?php if ( $ev_sessions ) : ?>
        <p class="section-subtitle"><?php echo esc_html( $ev_sessions ); ?> sessions across <?php echo esc_html( $ev_duration ?: 'the event' ); ?></p>
        <?php else : ?>
        <p class="section-subtitle">Sessions and schedule for the event</p>
        <?php endif; ?>

        <div style="max-width: 900px; margin: 0 auto;">
            <?php foreach ( $ev_days as $day_key => $sessions ) :
                list( $day_title, $agenda_date ) = explode( '||', $day_key );

                // Day heading display
                $day_heading = $day_title;
                if ( $agenda_date ) {
                    $formatted_date = date( 'F j', strtotime( $agenda_date ) );
                    $day_heading = $day_title
                                   ? $day_title . ': ' . $formatted_date
                                   : $formatted_date;
                }
            ?>
            <?php if ( $day_heading ) : ?>
            <h3 style="font-weight:700; color:#1B2436; margin-top:40px; margin-bottom:20px;">
                <?php echo esc_html( $day_heading ); ?>
            </h3>
            <?php endif; ?>

            <?php foreach ( $sessions as $session ) :
                $s_time  = $session['session_time']        ?? '';
                $s_title = $session['session_title']       ?? '';
                $s_desc  = $session['session_description'] ?? '';
                $s_spkr  = $session['session_speaker']     ?? '';
                $s_loc   = $session['session_location']    ?? '';
            ?>
            <div class="agenda-item">
                <?php if ( $s_time ) : ?>
                <div class="agenda-time"><?php echo esc_html( $s_time ); ?></div>
                <?php endif; ?>

                <?php if ( $s_title ) : ?>
                <div class="agenda-title"><?php echo esc_html( $s_title ); ?></div>
                <?php endif; ?>

                <?php if ( $s_desc ) : ?>
                <div class="agenda-desc"><?php echo esc_html( $s_desc ); ?></div>
                <?php endif; ?>

                <?php if ( $s_spkr || $s_loc ) : ?>
                <div style="margin-top:8px; display:flex; gap:16px; flex-wrap:wrap;">
                    <?php if ( $s_spkr ) : ?>
                    <span style="font-size:13px; color:#214081; font-weight:600;">
                        <i class="fas fa-user" style="margin-right:4px;"></i><?php echo esc_html( $s_spkr ); ?>
                    </span>
                    <?php endif; ?>
                    <?php if ( $s_loc ) : ?>
                    <span style="font-size:13px; color:#6B7280;">
                        <i class="fas fa-map-marker-alt" style="margin-right:4px;"></i><?php echo esc_html( $s_loc ); ?>
                    </span>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>

            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>


<?php /* ============================================================
   STEP 3 — SPEAKERS SECTION
   ============================================================ */ ?>
<?php if ( ! empty( $ev_speakers ) ) : ?>
<section class="section speakers-section">
    <div class="container">
        <h2 class="section-title">Featured <span style="color: #214081;">Speakers</span></h2>
        <p class="section-subtitle">
            <?php echo esc_html( count($ev_speakers) ); ?> renowned specialist<?php echo count($ev_speakers) > 1 ? 's' : ''; ?> and medical expert<?php echo count($ev_speakers) > 1 ? 's' : ''; ?>
        </p>

        <div class="speakers-grid">
            <?php foreach ( $ev_speakers as $speaker ) :
                $sp_name   = $speaker['name']           ?? '';
                $sp_desig  = $speaker['designation']    ?? '';
                $sp_org    = $speaker['organization']   ?? '';
                $sp_spec   = $speaker['specialization'] ?? '';
                $sp_bio    = $speaker['bio']            ?? '';
                $sp_img    = ev_img_url( $speaker['image'] ?? 0, 'thumbnail' );
                $sp_li     = $speaker['linkedin']       ?? '';
                $sp_fb     = $speaker['facebook']       ?? '';
                $sp_tw     = $speaker['twitter']        ?? '';
            ?>
            <div class="speaker-card">

                <?php if ( $sp_img ) : ?>
                <img src="<?php echo $sp_img; ?>"
                     alt="<?php echo esc_attr( $sp_name ); ?>"
                     class="speaker-image">
                <?php else : ?>
                <div class="speaker-image"
                     style="background:linear-gradient(135deg,#EEF3FB,#c9d7f0);
                            display:flex; align-items:center; justify-content:center;
                            width:120px; height:120px; border-radius:50%; margin:0 auto 16px;">
                    <i class="fas fa-user-circle" style="font-size:48px; color:#214081; opacity:.5;"></i>
                </div>
                <?php endif; ?>

                <?php if ( $sp_name ) : ?>
                <h3 class="speaker-name"><?php echo esc_html( $sp_name ); ?></h3>
                <?php endif; ?>

                <?php if ( $sp_desig || $sp_org ) : ?>
                <p class="speaker-title">
                    <?php echo esc_html( $sp_desig ); ?>
                    <?php if ( $sp_desig && $sp_org ) : ?><br><?php endif; ?>
                    <?php echo esc_html( $sp_org ); ?>
                </p>
                <?php endif; ?>

                <?php if ( $sp_spec ) : ?>
                <p style="font-size:12px; color:#E91D26; font-weight:600; text-transform:uppercase; letter-spacing:.5px; margin-top:6px;">
                    <?php echo esc_html( $sp_spec ); ?>
                </p>
                <?php endif; ?>

                <?php if ( $sp_bio ) : ?>
                <p style="font-size:13px; color:#6B7280; line-height:1.6; margin-top:10px;">
                    <?php echo esc_html( wp_trim_words( $sp_bio, 20, '...' ) ); ?>
                </p>
                <?php endif; ?>

                <?php if ( $sp_li || $sp_fb || $sp_tw ) : ?>
                <div style="display:flex; gap:10px; justify-content:center; margin-top:12px;">
                    <?php if ( $sp_li ) : ?>
                    <a href="<?php echo esc_url( $sp_li ); ?>" target="_blank" rel="noopener"
                       style="width:32px;height:32px;border-radius:50%;background:#0077B5;color:#fff;display:flex;align-items:center;justify-content:center;font-size:14px;">
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                    <?php endif; ?>
                    <?php if ( $sp_fb ) : ?>
                    <a href="<?php echo esc_url( $sp_fb ); ?>" target="_blank" rel="noopener"
                       style="width:32px;height:32px;border-radius:50%;background:#1877F2;color:#fff;display:flex;align-items:center;justify-content:center;font-size:14px;">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <?php endif; ?>
                    <?php if ( $sp_tw ) : ?>
                    <a href="<?php echo esc_url( $sp_tw ); ?>" target="_blank" rel="noopener"
                       style="width:32px;height:32px;border-radius:50%;background:#000;color:#fff;display:flex;align-items:center;justify-content:center;font-size:14px;">
                        <i class="fab fa-x-twitter"></i>
                    </a>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>


<?php /* ============================================================
   STEP 4 — GALLERY SECTION
   ============================================================ */ ?>
<?php if ( ! empty( $ev_gallery ) ) : ?>
<section class="section">
    <div class="container">
        <h2 class="section-title">Event <span style="color: #214081;">Gallery</span></h2>
        <p class="section-subtitle">Photos and highlights from the event</p>

        <div style="display:grid; grid-template-columns:repeat(auto-fill,minmax(260px,1fr)); gap:16px; margin-top:48px;">
            <?php foreach ( $ev_gallery as $gid ) :
                $gid     = absint( $gid );
                if ( ! $gid ) continue;
                $g_thumb = wp_get_attachment_image_url( $gid, 'medium' );
                $g_full  = wp_get_attachment_image_url( $gid, 'large' );
                if ( ! $g_thumb ) continue; // attachment deleted from media library
            ?>
            <div style="position:relative;border-radius:12px;overflow:hidden;aspect-ratio:4/3;cursor:pointer;
                        box-shadow:0 4px 20px rgba(0,0,0,0.08);transition:transform .3s;"
                 onclick="window.open('<?php echo esc_url( $g_full ); ?>','_blank')"
                 onmouseover="this.style.transform='scale(1.03)'"
                 onmouseout="this.style.transform='scale(1)'">
                <img src="<?php echo esc_url( $g_thumb ); ?>"
                     alt="Event gallery image"
                     style="width:100%;height:100%;object-fit:cover;display:block;">
            </div>
            <?php endforeach; ?>
        </div>

        <?php if ( $ev_brochure || $ev_presentation ) : ?>
        <div style="display:flex;gap:16px;flex-wrap:wrap;margin-top:40px;justify-content:center;">
            <?php if ( $ev_brochure ) :
                $brochure_url = wp_get_attachment_url( $ev_brochure );
            ?>
            <a href="<?php echo esc_url( $brochure_url ); ?>" target="_blank" rel="noopener"
               style="display:inline-flex;align-items:center;gap:8px;background:#214081;color:#fff;
                      padding:12px 24px;border-radius:8px;font-weight:700;text-decoration:none;font-size:14px;">
                <i class="fas fa-file-pdf"></i> Download Brochure
            </a>
            <?php endif; ?>

            <?php if ( $ev_presentation ) :
                $pres_url = wp_get_attachment_url( $ev_presentation );
            ?>
            <a href="<?php echo esc_url( $pres_url ); ?>" target="_blank" rel="noopener"
               style="display:inline-flex;align-items:center;gap:8px;background:#E91D26;color:#fff;
                      padding:12px 24px;border-radius:8px;font-weight:700;text-decoration:none;font-size:14px;">
                <i class="fas fa-file-powerpoint"></i> Download Presentation
            </a>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>


<?php /* ============================================================
   STEP 5 — REGISTRATION SECTION
   ============================================================ */ ?>
<section class="section" id="registration">
    <div class="container">
        <div class="registration-section">
            <div class="registration-content">

                <h2 class="registration-title"><?php echo esc_html( $ev_reg_title ); ?></h2>

                <?php if ( $ev_reg_desc ) : ?>
                <p style="font-size:16px; margin-bottom:30px;">
                    <?php echo wp_kses_post( $ev_reg_desc ); ?>
                </p>
                <?php else : ?>
                <p style="font-size:16px; margin-bottom:30px;">
                    Secure your spot at this premier event
                </p>
                <?php endif; ?>

                <?php if ( $ev_ticket_price ) : ?>
                <p style="font-size:24px; font-weight:800; margin-bottom:20px; color:#214081;">
                    <?php echo esc_html( $ev_ticket_price ); ?>
                </p>
                <?php endif; ?>

                <?php if ( $ev_reg_deadline ) : ?>
                <p style="font-size:13px; margin-bottom:20px; opacity:.8;">
                    <i class="fas fa-clock" style="margin-right:6px;"></i>
                    Registration deadline: <?php echo esc_html( date('F j, Y', strtotime($ev_reg_deadline)) ); ?>
                </p>
                <?php endif; ?>

                <?php if ( $ev_reg_shortcode ) : ?>
                <div style="margin-bottom:24px;">
                    <?php echo do_shortcode( $ev_reg_shortcode ); ?>
                </div>
                <?php endif; ?>

                <a href="<?php echo esc_url( $ev_reg_url ); ?>" class="registration-btn">
                    <i class="fas fa-ticket-alt"></i>
                    <?php echo esc_html( $ev_reg_btn_text ); ?>
                </a>

            </div>
        </div>
    </div>
</section>

<?php
endwhile;
endif;

get_footer(); ?>