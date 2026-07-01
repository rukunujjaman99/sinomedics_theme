<?php  
// Template Name: Event Page
get_header();
?>


  
    <style>
     

        @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes float { 0%, 100% { transform: translateY(0px); } 50% { transform: translateY(-10px); } }

        .header-section { background: #FFFFFF; padding: 20px 0; border-bottom: 1px solid #E5E7EB; position: sticky; top: 0; z-index: 100; }
        .breadcrumb-item { font-size: 14px; color: #6B7280; }
        .breadcrumb-item a { color: #214081; text-decoration: none; transition: all 0.3s; }

        .hero-section { padding: 20px 0 20px; background: linear-gradient(135deg, #EEF3FB 0%, rgba(206, 217, 244, 0.3) 100%); position: relative; overflow: hidden; }
        .hero-section::before { content: ''; position: absolute; width: 400px; height: 400px; background: rgba(233, 29, 38, 0.05); border-radius: 50%; top: -100px; right: -100px; animation: float 6s ease-in-out infinite; }
        .hero-content { position: relative; z-index: 2; text-align: center; max-width: 700px; margin: 0 auto; animation: fadeInUp 0.8s ease-out; }
        .hero-title { font-family: 'Outfit', serif; font-size: 56px; font-weight: 700; color: #1B2436; margin-bottom: 20px; }
        .hero-title .highlight { color: #214081; }
        .hero-subtitle { font-size: 16px; color: #6B7280; margin-bottom: 40px; }

        .filter-bar { display: flex; justify-content: center; gap: 12px; flex-wrap: wrap; margin-bottom: 20px; animation: fadeInUp 0.8s ease-out 0.2s forwards; opacity: 0; }
        .filter-btn { padding: 10px 24px; background: #F9FAFB; border: 2px solid #E5E7EB; border-radius: 8px; color: #6B7280; font-weight: 600; font-size: 13px; cursor: pointer; transition: all 0.3s; text-transform: uppercase; }
        .filter-btn:hover { border-color: #214081; color: #214081; background: #EEF3FB; }
        .filter-btn.active { background: linear-gradient(135deg, #214081 0%, #162C60 100%); color: #FFFFFF; border-color: #214081; box-shadow: 0 8px 24px rgba(33, 64, 129, 0.2); }

        .section { padding: 80px 0; }
        .events-section { background: linear-gradient(180deg, #FFFFFF 0%, #F9FAFB 100%); }
        .events-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; margin-top: 60px; }

        .event-card { background: #FFFFFF; border: 1px solid #E5E7EB; border-radius: 16px; overflow: hidden; transition: all 0.3s; animation: fadeInUp 0.6s ease-out forwards; opacity: 0; cursor: pointer; box-shadow: 0 2px 8px rgba(0,0,0,0.04); }
        .event-card:nth-child(1) { animation-delay: 0s; }
        .event-card:nth-child(2) { animation-delay: 0.1s; }
        .event-card:nth-child(3) { animation-delay: 0.2s; }
        .event-card:nth-child(4) { animation-delay: 0.3s; }
        .event-card:nth-child(5) { animation-delay: 0.4s; }
        .event-card:nth-child(6) { animation-delay: 0.5s; }
        .event-card:hover { box-shadow: 0 20px 60px rgba(33, 64, 129, 0.15); border-color: #214081; transform: translateY(-12px); }

        .event-image { width: 100%; height: 100%; object-fit: cover; transition: all 0.5s; position: relative; }
        .event-card:hover .event-image { transform: scale(1.1); }
        .event-date-badge { position: absolute; top: 16px; right: 16px; background: linear-gradient(135deg, #E91D26 0%, #C01820 100%); color: #FFFFFF; padding: 8px 16px; border-radius: 8px; font-size: 13px; font-weight: 700; text-align: center; animation: fadeInUp 0.6s ease-out 0.3s forwards; opacity: 0; }
        .date-month { font-size: 11px; text-transform: uppercase; }
        .date-day { font-family: 'Outfit', serif; font-size: 20px; font-weight: 700; }
        .event-image-container { position: relative; overflow: hidden; background: #F9FAFB; }

        .event-content { padding: 24px; }
        .event-category { font-size: 11px; font-weight: 700; color: #214081; text-transform: uppercase; margin-bottom: 8px; }
        .event-title { font-family: 'Outfit', serif; font-size: 16px; font-weight: 700; color: #1B2436; margin-bottom: 8px; }
        .event-description { font-size: 13px; color: #6B7280; line-height: 1.6; margin-bottom: 16px; }
        .event-meta { display: flex; justify-content: space-between; align-items: center; padding-top: 16px; border-top: 1px solid #E5E7EB; font-size: 12px; }
        .event-location { color: #6B7280; display: flex; align-items: center; gap: 6px; }
        .event-arrow { color: #214081; font-weight: 700; transition: all 0.3s; }
        .event-card:hover .event-arrow { transform: translateX(4px); color: #E91D26; }

        @media (max-width: 1200px) { .events-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 768px) { .hero-title { font-size: 36px; } .events-grid { grid-template-columns: 1fr; } .filter-bar { flex-direction: column; } .filter-btn { width: 100%; } }
    </style>









    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title">Medical Events & <span class="highlight">Seminars</span></h1>
                <p class="hero-subtitle">Join us for educational conferences, webinars, and workshops with leading medical experts and healthcare professionals.</p>
            </div>
        </div>
    </section>

    <!-- Filter & Grid -->
    <section class="section events-section">
        <div class="container">
            <div class="filter-bar">
                <button class="filter-btn active" onclick="filterEvents('all')">All Events</button>
                <button class="filter-btn" onclick="filterEvents('conference')">Conferences</button>
                <button class="filter-btn" onclick="filterEvents('webinar')">Webinars</button>
                <button class="filter-btn" onclick="filterEvents('workshop')">Workshops</button>
                <button class="filter-btn" onclick="filterEvents('training')">Training</button>
            </div>

            <div class="events-grid">
                <!-- Event 1 -->
             <?php
/**
 * ============================================================
 *  Events — Dynamic Card Loop
 *  Paste where you want event cards to appear.
 * ============================================================
 */

$ev_query = new WP_Query( [
    'post_type'      => 'event',
    'post_status'    => 'publish',
    'posts_per_page' => -1,
    'orderby'        => 'meta_value',
    'meta_key'       => 'ev_start_date',
    'order'          => 'ASC',   // upcoming first
] );

if ( $ev_query->have_posts() ) :
    while ( $ev_query->have_posts() ) :
        $ev_query->the_post();
        $pid = get_the_ID();

        /* ── Meta ─────────────────────────────────────── */
        $ev_title      = get_the_title();
        $ev_category   = get_post_meta( $pid, 'ev_category',          true );
        $ev_short_desc = get_post_meta( $pid, 'ev_short_description',  true );
        $ev_start_date = get_post_meta( $pid, 'ev_start_date',         true );
        $ev_location   = get_post_meta( $pid, 'ev_location',           true );
        $ev_status     = get_post_meta( $pid, 'ev_status',             true );
        $ev_hero_img   = get_post_meta( $pid, 'ev_hero_image',         true );
        $ev_banner_img = get_post_meta( $pid, 'ev_banner_image',       true );

        /* ── Computed ──────────────────────────────────── */
        // Permalink
        $ev_link = esc_url( get_permalink( $pid ) );

        // Image: hero → banner → post thumbnail → placeholder
        $img_id  = $ev_hero_img ?: $ev_banner_img;
        $ev_img  = $img_id
                   ? esc_url( wp_get_attachment_image_url( (int) $img_id, 'medium_large' ) )
                   : '';

        // Date badge: month + day from ev_start_date
        $ev_month = '';
        $ev_day   = '';
        if ( $ev_start_date ) {
            $ts       = strtotime( $ev_start_date );
            $ev_month = date( 'M', $ts );   // "Jun"
            $ev_day   = date( 'j',  $ts );  // "15"
        }

        // Category: slug → readable label
        $cat_labels = [
            'conference' => 'Conference',
            'seminar'    => 'Seminar',
            'workshop'   => 'Workshop',
            'webinar'    => 'Webinar',
            'symposium'  => 'Symposium',
            'summit'     => 'Summit',
            'exhibition' => 'Exhibition',
            'other'      => 'Other',
        ];
        $ev_cat_label = $cat_labels[ $ev_category ] ?? ucfirst( $ev_category );
        $ev_cat_slug  = $ev_category ?: 'other';

        // Status badge color
        $status_colors = [
            'upcoming'  => '#2271b1',
            'ongoing'   => '#4CAF50',
            'completed' => '#6B7280',
            'cancelled' => '#E91D26',
            'postponed' => '#F59E0B',
        ];
        $status_color = $status_colors[ $ev_status ] ?? '#2271b1';
?>

<a class="event-card"
   href="<?php echo $ev_link; ?>"
   data-category="<?php echo esc_attr( $ev_cat_slug ); ?>"
   style="text-decoration:none; display:block; color:inherit;">

    <div class="event-image-container">

        <?php if ( $ev_img ) : ?>
        <img src="<?php echo $ev_img; ?>"
             alt="<?php echo esc_attr( $ev_title ); ?>"
             class="event-image">
        <?php else : ?>
        <div class="event-image"
             style="background:linear-gradient(135deg,#EEF3FB,#c9d7f0);
                    display:flex;align-items:center;justify-content:center;
                    width:100%;height:100%;">
            <i class="fas fa-calendar-alt" style="font-size:48px;color:#214081;opacity:.3;"></i>
        </div>
        <?php endif; ?>

        <?php if ( $ev_month && $ev_day ) : ?>
        <div class="event-date-badge">
            <div class="date-month"><?php echo esc_html( $ev_month ); ?></div>
            <div class="date-day"><?php echo esc_html( $ev_day ); ?></div>
        </div>
        <?php endif; ?>

        <?php if ( $ev_status ) : ?>
        <span style="position:absolute;top:12px;left:12px;
                     background: linear-gradient(135deg, #214081 0%, #162C60 100%);color:#fff;
                     font-size:11px;font-weight:700;padding:3px 10px;
                     border-radius:20px;text-transform:uppercase;letter-spacing:.5px;">
            <?php echo esc_html( ucfirst( $ev_status ) ); ?>
        </span>
        <?php endif; ?>

    </div>

    <div class="event-content">

        <?php if ( $ev_cat_label ) : ?>
        <p class="event-category"><?php echo esc_html( $ev_cat_label ); ?></p>
        <?php endif; ?>

        <h3 class="event-title"><?php echo esc_html( $ev_title ); ?></h3>

        <?php if ( $ev_short_desc ) : ?>
        <p class="event-description">
            <?php echo esc_html( wp_trim_words( $ev_short_desc, 18, '...' ) ); ?>
        </p>
        <?php endif; ?>

        <div class="event-meta">
            <?php if ( $ev_location ) : ?>
            <span class="event-location">
                <i class="fas fa-map-marker-alt"></i>
                <?php echo esc_html( $ev_location ); ?>
            </span>
            <?php endif; ?>
            <span class="event-arrow"><i class="fas fa-arrow-right"></i></span>
        </div>

    </div>

</a><!-- .event-card -->

<?php
    endwhile;
    wp_reset_postdata();
else :
?>
<p style="text-align:center;color:#6B7280;padding:40px 0;grid-column:1/-1;">
    No events found.
</p>
<?php endif; ?>

            </div>
        </div>
    </section>







<?php  get_footer(); ?>
<?php  wp_footer(); ?>