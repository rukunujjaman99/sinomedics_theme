
 <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Poppins', sans-serif;
            color: #1B2436;
            background-color: #FFFFFF;
            line-height: 1.6;
            overflow-x: hidden;
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-40px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(40px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-10px);
            }
        }

        @keyframes scaleIn {
            from {
                opacity: 0;
                transform: scale(0.9);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        /* Header */
        .header-section {
            background-color: #FFFFFF;
            padding: 20px 0;
            border-bottom: 1px solid #E5E7EB;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 1px 3px rgba(0,0,0,0.08);
        }

        .breadcrumb {
            margin-bottom: 0;
        }

        .breadcrumb-item {
            font-size: 14px;
            color: #6B7280;
        }

        .breadcrumb-item a {
            color: #214081;
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .breadcrumb-item a:hover {
            color: #E91D26;
        }

        /* Story Hero */
        .story-hero {
            padding: 60px 0;
            background: linear-gradient(135deg, #EEF3FB 0%, rgba(206, 217, 244, 0.3) 100%);
            position: relative;
            overflow: hidden;
        }

        .story-hero::before {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            background: rgba(233, 29, 38, 0.05);
            border-radius: 50%;
            top: -100px;
            right: -100px;
            animation: float 6s ease-in-out infinite;
        }

        .story-hero-content {
            display: grid;
            grid-template-columns: 500px 1fr;
            gap: 60px;
            align-items: center;
            position: relative;
            z-index: 2;
        }

        /* Patient Image */
        .patient-image-wrapper {
            animation: slideInLeft 0.8s ease-out;
        }

        .patient-image {
            width: 100%;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(33, 64, 129, 0.2);
            height: 400px;
            object-fit: cover;
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .patient-image-wrapper:hover .patient-image {
            transform: scale(1.05);
            box-shadow: 0 30px 80px rgba(33, 64, 129, 0.3);
        }

        /* Patient Info */
        .patient-info {
            animation: slideInRight 0.8s ease-out;
        }

        .patient-name {
            font-family: 'Outfit', serif;
            font-size: 48px;
            font-weight: 700;
            color: #1B2436;
            margin-bottom: 12px;
        }

        .patient-condition {
            font-size: 16px;
            font-weight: 700;
            color: #214081;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 24px;
        }

        .patient-quote {
            font-size: 18px;
            color: #6B7280;
            line-height: 1.8;
            margin-bottom: 32px;
            padding: 24px;
            background: #F9FAFB;
            border-left: 4px solid #E91D26;
            border-radius: 8px;
            font-style: italic;
        }

        /* Patient Stats */
        .patient-stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 32px;
        }

        .stat-box {
            background: #F9FAFB;
            border: 1px solid #E5E7EB;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            animation: fadeInUp 0.6s ease-out forwards;
            opacity: 0;
        }

        .stat-box:nth-child(1) { animation-delay: 0.1s; }
        .stat-box:nth-child(2) { animation-delay: 0.2s; }
        .stat-box:nth-child(3) { animation-delay: 0.3s; }

        .stat-box:hover {
            background: #FFFFFF;
            border-color: #214081;
            box-shadow: 0 8px 20px rgba(33, 64, 129, 0.1);
            transform: translateY(-4px);
        }

        .stat-label {
            font-size: 12px;
            color: #6B7280 !important;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .stat-value {
            font-family: 'Outfit', serif;
            font-size: 18px;
            font-weight: 700;
            color: #214081;
        }

        /* Section */
        .section {
            padding: 80px 0;
        }

        .section-title {
            font-family: 'Outfit', serif;
            font-size: 36px;
            font-weight: 700;
            color: #1B2436;
            margin-bottom: 12px;
        }

        .section-title .highlight {
            color: #214081;
        }

        .section-subtitle {
            font-size: 15px;
            color: #6B7280;
            margin-bottom: 40px;
        }

        /* Story Content */
        .story-content-section {
            background: #FFFFFF;
        }

        .story-text {
            font-size: 15px;
            color: #6B7280;
            line-height: 1.8;
            margin-bottom: 24px;
        }

        .story-highlight {
            background: linear-gradient(120deg, #EEF3FB 0%, transparent 100%);
            padding: 24px;
            border-left: 4px solid #214081;
            border-radius: 8px;
            margin: 40px 0;
        }

        /* Timeline */
        .timeline-section {
            background: linear-gradient(180deg, #FFFFFF 0%, #F9FAFB 100%);
        }

        .timeline {
            position: relative;
            max-width: 900px;
            margin: 0 auto;
        }

        .timeline::before {
            content: '';
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            width: 3px;
            height: 100%;
            background: linear-gradient(180deg, #214081 0%, #E91D26 100%);
        }

        .timeline-item {
            margin-bottom: 50px;
            animation: fadeInUp 0.6s ease-out forwards;
            opacity: 0;
        }

        .timeline-item:nth-child(1) { animation-delay: 0s; }
        .timeline-item:nth-child(2) { animation-delay: 0.15s; }
        .timeline-item:nth-child(3) { animation-delay: 0.3s; }
        .timeline-item:nth-child(4) { animation-delay: 0.45s; }

        .timeline-item:nth-child(odd) {
            margin-left: 0;
            margin-right: auto;
            padding-right: 50%;
            text-align: right;
        }

        .timeline-item:nth-child(even) {
            margin-left: auto;
            margin-right: 0;
            padding-left: 50%;
            text-align: left;
        }

        .timeline-content {
            background: #FFFFFF;
            padding: 24px;
            border-radius: 12px;
            border: 2px solid #E5E7EB;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
        }

        .timeline-content:hover {
            border-color: #214081;
            box-shadow: 0 12px 30px rgba(33, 64, 129, 0.12);
            transform: translateY(-4px);
        }

        .timeline-item.active .timeline-content {
            border-color: #E91D26;
            background: linear-gradient(135deg, #FEF2F2 0%, #FFFFFF 100%);
            box-shadow: 0 15px 40px rgba(233, 29, 38, 0.15);
            transform: translateY(-6px);
        }

        .timeline-item.active .timeline-dot {
            background: #E91D26;
            border-color: #E91D26;
            box-shadow: 0 0 0 6px rgba(233, 29, 38, 0.2);
        }

        .timeline-details {
            animation: slideInLeft 0.3s ease-out;
        }

        .timeline-date {
            font-family: 'Outfit', serif;
            font-size: 16px;
            font-weight: 700;
            color: #214081;
            margin-bottom: 8px;
        }

        .timeline-title {
            font-family: 'Outfit', serif;
            font-size: 16px;
            font-weight: 700;
            color: #1B2436;
            margin-bottom: 8px;
        }

        .timeline-description {
            font-size: 14px;
            color: #6B7280;
            line-height: 1.6;
        }

        .timeline-dot {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            width: 20px;
            height: 20px;
            background: #FFFFFF;
            border: 4px solid #214081;
            border-radius: 50%;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .timeline-item:hover .timeline-dot {
            width: 28px;
            height: 28px;
            transform: translate(-50%, -50%) scale(1.2);
            border-color: #E91D26;
            box-shadow: 0 0 0 4px #E91D26, 0 0 0 8px rgba(233, 29, 38, 0.1);
        }

        /* Before/After */
        .before-after-section {
            background: linear-gradient(180deg, #F9FAFB 0%, #FFFFFF 100%);
        }

        .comparison-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            margin-top: 50px;
        }

        .comparison-item {
            text-align: center;
            animation: fadeInUp 0.6s ease-out forwards;
            opacity: 0;
        }

        .comparison-item:nth-child(1) { animation-delay: 0s; }
        .comparison-item:nth-child(2) { animation-delay: 0.2s; }

        .comparison-label {
            font-family: 'Outfit', serif;
            font-size: 20px;
            font-weight: 700;
            color: #1B2436;
            margin-bottom: 16px;
            padding: 16px;
            border-radius: 8px;
            background: linear-gradient(135deg, #EEF3FB 0%, #FFFFFF 100%);
        }

        .comparison-item:first-child .comparison-label {
            border-bottom: 4px solid #E91D26;
        }

        .comparison-item:last-child .comparison-label {
            border-bottom: 4px solid #4CAF50;
        }

        .comparison-list {
            list-style: none;
            text-align: left;
        }

        .comparison-item-text {
            padding: 12px;
            margin-bottom: 8px;
            background: #F9FAFB;
            border-radius: 8px;
            font-size: 14px;
            color: #6B7280;
            display: flex;
            align-items: flex-start;
            gap: 12px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .comparison-item-text:hover {
            background: #EEF3FB;
            transform: translateX(8px);
        }

        .comparison-item-text i {
            font-weight: 700;
            margin-top: 2px;
        }

        .comparison-item:first-child .comparison-item-text i {
            color: #E91D26;
        }

        .comparison-item:last-child .comparison-item-text i {
            color: #4CAF50;
        }

        /* Contact CTA */
        .contact-section {
            background: linear-gradient(135deg, #214081 0%, #162C60 100%);
            color: #FFFFFF;
            padding: 60px 0;
            border-radius: 16px;
            text-align: center;
            margin-top: 80px;
        }

        .contact-title {
            font-family: 'Outfit', serif;
            font-size: 36px;
            font-weight: 700;
            margin-bottom: 16px;
        }

        .contact-desc {
            font-size: 16px;
            margin-bottom: 30px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
            opacity: 0.9;
        }

        .contact-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #E91D26;
            color: #FFFFFF;
            padding: 14px 40px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 700;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .contact-btn:hover {
            background: #C01820;
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(233, 29, 38, 0.4);
            color: #FFFFFF;
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .story-hero-content {
                grid-template-columns: 1fr;
                gap: 40px;
            }

            .patient-image {
                height: 300px;
            }

            .comparison-container {
                grid-template-columns: 1fr;
            }

            .timeline::before {
                left: 0;
            }

            .timeline-item:nth-child(odd),
            .timeline-item:nth-child(even) {
                margin-left: 0;
                margin-right: 0;
                padding-left: 80px;
                padding-right: 0;
                text-align: left;
            }

            .timeline-dot {
                left: 22px;
            }
        }

        @media (max-width: 768px) {
            .patient-name {
                font-size: 32px;
            }

            .section-title {
                font-size: 28px;
            }

            .patient-stats {
                grid-template-columns: 1fr;
            }

            .timeline-item {
                padding-left: 60px !important;
            }

            .timeline-dot {
                left: 16px !important;
            }
        }
    </style>



<?php
/**
 * Single Patient Story Template
 * File: single-patient_story.php
 * Drop into your active theme folder.
 */

if ( ! function_exists( 'ps_img_url' ) ) {
    function ps_img_url( $id, $size = 'large' ) {
        if ( ! $id ) return '';
        $url = wp_get_attachment_image_url( (int) $id, $size );
        return $url ? esc_url( $url ) : '';
    }
}
if ( ! function_exists( 'ps_yt_id' ) ) {
    function ps_yt_id( $url ) {
        preg_match( '/(?:youtube\.com\/watch\?v=|youtu\.be\/)([A-Za-z0-9_-]{11})/', $url, $m );
        return $m[1] ?? '';
    }
}
if ( ! function_exists( 'ps_vm_id' ) ) {
    function ps_vm_id( $url ) {
        preg_match( '/vimeo\.com\/(\d+)/', $url, $m );
        return $m[1] ?? '';
    }
}

get_header();

if ( have_posts() ) :
    while ( have_posts() ) :
        the_post();
        $pid = get_the_ID();

        /* ── Pull all meta ──────────────────────────────── */
        $name         = get_post_meta( $pid, 'ps_patient_name',     true );
        $country      = get_post_meta( $pid, 'ps_patient_country',  true );
        $city         = get_post_meta( $pid, 'ps_patient_city',     true );
        $age          = get_post_meta( $pid, 'ps_patient_age',      true );
        $condition    = get_post_meta( $pid, 'ps_condition',        true );
        $treatment    = get_post_meta( $pid, 'ps_treatment',        true );
        $recovery     = get_post_meta( $pid, 'ps_recovery_time',    true );
        $rating       = (int) get_post_meta( $pid, 'ps_rating',     true );
        $short_quote  = get_post_meta( $pid, 'ps_short_quote',      true );
        $hero_desc    = get_post_meta( $pid, 'ps_hero_description', true );
        $featured_img = get_post_meta( $pid, 'ps_featured_image',   true );
        $testimonial  = get_post_meta( $pid, 'ps_full_testimonial', true );

        $journey   = get_post_meta( $pid, 'ps_journey',          true );
        $timeline  = get_post_meta( $pid, 'ps_timeline',         true );
        $before    = get_post_meta( $pid, 'ps_before_treatment', true );
        $after     = get_post_meta( $pid, 'ps_after_treatment',  true );
        $videos    = get_post_meta( $pid, 'ps_videos',           true );
        $gallery   = get_post_meta( $pid, 'ps_gallery',          true );
        $documents = get_post_meta( $pid, 'ps_documents',        true );

        if ( ! is_array( $journey ) )   $journey   = [];
        if ( ! is_array( $timeline ) )  $timeline  = [];
        if ( ! is_array( $before ) )    $before    = [];
        if ( ! is_array( $after ) )     $after     = [];
        if ( ! is_array( $videos ) )    $videos    = [];
        if ( ! is_array( $gallery ) )   $gallery   = [];
        if ( ! is_array( $documents ) ) $documents = [];

        /* ── Computed values ────────────────────────────── */
        $star_str     = $rating ? str_repeat( '⭐', min( 5, $rating ) ) . ' ' . $rating . '.0' : '';
        $location     = implode( ', ', array_filter( [ $city, $country ] ) );
        $hero_img_url = ps_img_url( $featured_img, 'large' );
        $patient_name = $name ?: get_the_title();

    ?>

    <!-- ================================================
         HERO
    ================================================= -->
    <section class="story-hero">
        <div class="container">
            <div class="story-hero-content">

                <!-- Patient Image -->
                <?php if ( $hero_img_url ) : ?>
                <div class="patient-image-wrapper">
                    <img src="<?php echo $hero_img_url; ?>"
                         alt="<?php echo esc_attr( $patient_name ); ?>"
                         class="patient-image">
                </div>
                <?php endif; ?>

                <!-- Patient Info -->
                <div class="patient-info">

                    <?php if ( $patient_name ) : ?>
                    <h1 class="patient-name"><?php echo esc_html( $patient_name ); ?></h1>
                    <?php endif; ?>

                    <?php if ( $condition ) : ?>
                    <p class="patient-condition">
                        <i class="fas fa-heart"></i> <?php echo esc_html( $condition ); ?>
                    </p>
                    <?php endif; ?>

                    <?php if ( $short_quote ) : ?>
                    <p class="patient-quote">
                        "<?php echo esc_html( $short_quote ); ?>"
                    </p>
                    <?php endif; ?>

                    <!-- Stats -->
                    <?php if ( $condition || $treatment || $recovery || $age ) : ?>
                    <div class="patient-stats">
                        <?php if ( $condition ) : ?>
                        <div class="stat-box">
                            <div class="stat-label">Condition</div>
                            <div class="stat-value"><?php echo esc_html( $condition ); ?></div>
                        </div>
                        <?php endif; ?>
                        <?php if ( $treatment ) : ?>
                        <div class="stat-box">
                            <div class="stat-label">Treatment</div>
                            <div class="stat-value"><?php echo esc_html( $treatment ); ?></div>
                        </div>
                        <?php endif; ?>
                        <?php if ( $recovery ) : ?>
                        <div class="stat-box">
                            <div class="stat-label">Recovery Time</div>
                            <div class="stat-value"><?php echo esc_html( $recovery ); ?></div>
                        </div>
                        <?php endif; ?>
                        <?php if ( $age ) : ?>
                        <div class="stat-box">
                            <div class="stat-label">Age</div>
                            <div class="stat-value"><?php echo esc_html( $age ); ?> yrs</div>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>

                    <?php if ( $star_str ) : ?>
                    <div style="display: flex; gap: 12px;">
                        <span style="display: inline-block; background: #EEF3FB; color: #214081; padding: 8px 16px; border-radius: 20px; font-size: 12px; font-weight: 700; text-transform: uppercase;">
                            <?php echo esc_html( $star_str ); ?>
                        </span>
                    </div>
                    <?php endif; ?>

                </div>
            </div>
        </div>
    </section>


    <!-- ================================================
         STORY CONTENT / JOURNEY
    ================================================= -->
    <?php if ( $hero_desc || ! empty( $journey ) ) : ?>
    <section class="section story-content-section">
        <div class="container">
            <div style="max-width: 800px;">
                <h2 class="section-title">The <span class="highlight">Journey</span></h2>

                <?php if ( $hero_desc ) :
                    $paras = array_filter( array_map( 'trim', explode( "\n\n", $hero_desc ) ) );
                    foreach ( $paras as $para ) : ?>
                <p class="story-text"><?php echo nl2br( esc_html( $para ) ); ?></p>
                    <?php endforeach;
                endif; ?>

                <?php foreach ( $journey as $step ) :
                    $s_heading = $step['heading']     ?? '';
                    $s_desc    = $step['description'] ?? '';
                    $s_img_url = ps_img_url( $step['image'] ?? 0 );
                ?>
                <div class="story-highlight">
                    <?php if ( $s_heading ) : ?>
                    <p><strong><?php echo esc_html( $s_heading ); ?></strong></p>
                    <?php endif; ?>
                    <?php if ( $s_desc ) : ?>
                    <p><?php echo nl2br( esc_html( $s_desc ) ); ?></p>
                    <?php endif; ?>
                    <?php if ( $s_img_url ) : ?>
                    <img src="<?php echo $s_img_url; ?>"
                         alt="<?php echo esc_attr( $s_heading ); ?>"
                         style="width:100%;max-width:400px;border-radius:10px;margin-top:16px;">
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>

            </div>
        </div>
    </section>
    <?php endif; ?>


    <!-- ================================================
         TIMELINE
    ================================================= -->
    <?php if ( ! empty( $timeline ) ) : ?>
    <section class="section timeline-section">
        <div class="container">
            <h2 class="section-title">Treatment <span class="highlight">Timeline</span></h2>
            <p class="section-subtitle">
                Key milestones in <?php echo esc_html( $patient_name ); ?>'s recovery journey — Click each milestone for details
            </p>

            <div class="timeline">
                <?php foreach ( $timeline as $event ) :
                    $t_date    = $event['date']  ?? '';
                    $t_title   = $event['title'] ?? '';
                    $t_desc    = $event['desc']  ?? '';
                    $lines     = array_values( array_filter( array_map( 'trim', explode( "\n", $t_desc ) ) ) );
                    $t_short   = $lines[0] ?? $t_desc;
                    $t_details = count( $lines ) > 1 ? array_slice( $lines, 1 ) : [];
                    if ( count( $lines ) <= 1 ) { $t_short = $t_desc; $t_details = []; }
                ?>
                <div class="timeline-item" onclick="toggleTimeline(this)">
                    <div class="timeline-content">
                        <?php if ( $t_date ) : ?>
                        <div class="timeline-date"><?php echo esc_html( $t_date ); ?></div>
                        <?php endif; ?>
                        <?php if ( $t_title ) : ?>
                        <div class="timeline-title"><?php echo esc_html( $t_title ); ?></div>
                        <?php endif; ?>
                        <?php if ( $t_short ) : ?>
                        <div class="timeline-description"><?php echo esc_html( $t_short ); ?></div>
                        <?php endif; ?>
                        <?php if ( ! empty( $t_details ) ) : ?>
                        <div class="timeline-details" style="display: none; margin-top: 16px; padding-top: 16px; border-top: 1px solid #E5E7EB;">
                            <?php foreach ( $t_details as $j => $line ) : ?>
                            <p style="font-size: 13px; color: #6B7280;<?php echo $j < count( $t_details ) - 1 ? ' margin-bottom: 8px;' : ''; ?>">
                                <i class="fas fa-check-circle" style="color: #4CAF50; margin-right: 8px;"></i>
                                <?php echo esc_html( $line ); ?>
                            </p>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="timeline-dot"></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>


    <!-- ================================================
         VIDEOS
    ================================================= -->
    <?php if ( ! empty( $videos ) ) : ?>
    <section class="section" style="background: linear-gradient(180deg, #FFFFFF 0%, #F9FAFB 100%);">
        <div class="container">
            <h2 class="section-title">Patient <span class="highlight">Videos</span></h2>
            <p class="section-subtitle">
                Watch <?php echo esc_html( $patient_name ); ?>'s story and treatment insights
            </p>

            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 40px; margin-top: 60px;">
                <?php foreach ( $videos as $i => $video ) :
                    $v_title   = $video['title']   ?? '';
                    $v_url     = $video['url']     ?? '';
                    $v_caption = $video['caption'] ?? '';
                    $v_label   = $v_title ?: $v_caption;
                    $yt_id     = ps_yt_id( $v_url );
                    $vm_id     = ps_vm_id( $v_url );

                    // Thumbnail
                    if ( $yt_id ) {
                        $v_thumb = 'https://img.youtube.com/vi/' . $yt_id . '/maxresdefault.jpg';
                    } elseif ( $hero_img_url ) {
                        $v_thumb = $hero_img_url;
                    } else {
                        $v_thumb = 'https://images.unsplash.com/photo-1576091160550-2173dba999ef?w=600&h=400&fit=crop';
                    }

                    // Embed URL for lightbox
                    if ( $yt_id ) {
                        $embed_url = 'https://www.youtube.com/embed/' . $yt_id . '?autoplay=1';
                        $onclick   = "psOpenVideo('" . esc_js( $embed_url ) . "')";
                    } elseif ( $vm_id ) {
                        $embed_url = 'https://player.vimeo.com/video/' . $vm_id . '?autoplay=1';
                        $onclick   = "psOpenVideo('" . esc_js( $embed_url ) . "')";
                    } elseif ( $v_url ) {
                        $onclick = "window.open('" . esc_js( $v_url ) . "','_blank')";
                    } else {
                        $onclick = '';
                    }

                    $anim = $i === 0
                        ? 'animation: fadeInUp 0.6s ease-out;'
                        : 'animation: fadeInUp 0.6s ease-out ' . ( $i * 0.2 ) . 's forwards; opacity: 0;';
                ?>
                <div style="position: relative; border-radius: 16px; overflow: hidden; height: 350px; cursor: pointer; <?php echo $anim; ?> box-shadow: 0 10px 40px rgba(0,0,0,0.08); transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);"
                     onmouseover="this.style.boxShadow='0 20px 60px rgba(33, 64, 129, 0.15)'; this.style.transform='translateY(-12px)'"
                     onmouseout="this.style.boxShadow='0 10px 40px rgba(0,0,0,0.08)'; this.style.transform='translateY(0)'"
                     <?php if ( $onclick ) : ?>onclick="<?php echo $onclick; ?>"<?php endif; ?>>

                    <img src="<?php echo esc_url( $v_thumb ); ?>"
                         alt="<?php echo esc_attr( $v_label ); ?>"
                         style="width: 100%; height: 100%; object-fit: cover;">

                    <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(33, 64, 129, 0.4); display: flex; align-items: center; justify-content: center; transition: all 0.3s;">
                        <div style="width: 80px; height: 80px; background: #E91D26; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 32px; transition: all 0.3s;">
                            <i class="fas fa-play"></i>
                        </div>
                    </div>

                    <?php if ( $v_label ) : ?>
                    <div style="position: absolute; bottom: 0; left: 0; right: 0; padding: 20px; background: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.8) 100%); color: white; font-weight: 700;">
                        <?php echo esc_html( $v_label ); ?>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Lightbox -->
    <div id="psLightbox"
         onclick="if(event.target===this)psCloseVideo()"
         style="display:none; position:fixed; inset:0; z-index:9999; background:rgba(0,0,0,0.92); align-items:center; justify-content:center; padding:24px;">
        <div style="position:relative; width:100%; max-width:960px; aspect-ratio:16/9; background:#000; border-radius:12px; overflow:hidden;">
            <button onclick="psCloseVideo()" style="position:absolute; top:-44px; right:0; background:none; border:none; color:white; font-size:36px; cursor:pointer; line-height:1; z-index:2;">&#215;</button>
            <div id="psLightboxContent" style="width:100%; height:100%; position:relative;"></div>
        </div>
    </div>
    <?php endif; ?>


    <!-- ================================================
         BEFORE / AFTER
    ================================================= -->
    <?php if ( ! empty( $before ) || ! empty( $after ) ) : ?>
    <section class="section before-after-section">
        <div class="container">
            <h2 class="section-title">Impact &amp; <span class="highlight">Results</span></h2>
            <p class="section-subtitle">
                The transformation in <?php echo esc_html( $patient_name ); ?>'s health and quality of life
            </p>

            <div class="comparison-container">

                <!-- Before -->
                <?php if ( ! empty( $before ) ) : ?>
                <div class="comparison-item">
                    <div class="comparison-label">Before Treatment</div>
                    <ul class="comparison-list">
                        <?php foreach ( $before as $b_item ) :
                            $b_title  = $b_item['title'] ?? '';
                            $b_desc   = $b_item['desc']  ?? '';
                            $b_img    = ps_img_url( $b_item['image'] ?? 0 );
                            $b_text   = trim( $b_title . ( $b_title && $b_desc ? ' — ' : '' ) . $b_desc );
                        ?>
                        <li class="comparison-item-text">
                            <i class="fas fa-times-circle"></i>
                            <span>
                                <?php if ( $b_img ) : ?>
                                <img src="<?php echo $b_img; ?>" alt="<?php echo esc_attr( $b_title ); ?>"
                                     style="width:100%; border-radius:8px; margin-bottom:6px; display:block;">
                                <?php endif; ?>
                                <?php echo esc_html( $b_text ); ?>
                            </span>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endif; ?>

                <!-- After -->
                <?php if ( ! empty( $after ) ) : ?>
                <div class="comparison-item">
                    <div class="comparison-label">After Treatment</div>
                    <ul class="comparison-list">
                        <?php foreach ( $after as $a_item ) :
                            $a_title  = $a_item['title'] ?? '';
                            $a_desc   = $a_item['desc']  ?? '';
                            $a_img    = ps_img_url( $a_item['image'] ?? 0 );
                            $a_text   = trim( $a_title . ( $a_title && $a_desc ? ' — ' : '' ) . $a_desc );
                        ?>
                        <li class="comparison-item-text">
                            <i class="fas fa-check-circle"></i>
                            <span>
                                <?php if ( $a_img ) : ?>
                                <img src="<?php echo $a_img; ?>" alt="<?php echo esc_attr( $a_title ); ?>"
                                     style="width:100%; border-radius:8px; margin-bottom:6px; display:block;">
                                <?php endif; ?>
                                <?php echo esc_html( $a_text ); ?>
                            </span>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endif; ?>

            </div>
        </div>
    </section>
    <?php endif; ?>


    <!-- ================================================
         GALLERY
    ================================================= -->
    <?php if ( ! empty( $gallery ) ) : ?>
    <section class="section">
        <div class="container">
            <h2 class="section-title">Photo <span class="highlight">Gallery</span></h2>
            <p class="section-subtitle">Pictures from the treatment and recovery journey</p>

            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 20px; margin-top: 48px;">
                <?php foreach ( $gallery as $g_item ) :
                    $g_thumb = ps_img_url( $g_item['image'] ?? 0, 'medium' );
                    $g_full  = ps_img_url( $g_item['image'] ?? 0, 'large' );
                    $g_cap   = $g_item['caption'] ?? '';
                    if ( ! $g_thumb ) continue;
                ?>
                <div style="position: relative; border-radius: 12px; overflow: hidden; aspect-ratio: 4/3; cursor: pointer; box-shadow: 0 10px 40px rgba(0,0,0,0.08); transition: transform 0.3s;"
                     onclick="window.open('<?php echo $g_full; ?>','_blank')"
                     onmouseover="this.style.transform='scale(1.03)'"
                     onmouseout="this.style.transform='scale(1)'">
                    <img src="<?php echo $g_thumb; ?>"
                         alt="<?php echo esc_attr( $g_cap ); ?>"
                         style="width: 100%; height: 100%; object-fit: cover; display: block;">
                    <?php if ( $g_cap ) : ?>
                    <div style="position: absolute; bottom: 0; left: 0; right: 0; padding: 14px 16px; background: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.75) 100%); color: white; font-size: 13px; font-weight: 600;">
                        <?php echo esc_html( $g_cap ); ?>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>


    <!-- ================================================
         DOCUMENTS
    ================================================= -->
    <?php if ( ! empty( $documents ) ) : ?>
    <section class="section">
        <div class="container">
            <h2 class="section-title">Medical <span class="highlight">Documents</span></h2>
            <p class="section-subtitle">Reports and records available for download</p>

            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 20px; margin-top: 48px;">
                <?php foreach ( $documents as $doc ) :
                    $d_title = $doc['title'] ?? '';
                    $d_file  = (int) ( $doc['file'] ?? 0 );
                    $d_note  = $doc['note']  ?? '';
                    $d_url   = $d_file ? wp_get_attachment_url( $d_file ) : '';
                    if ( ! $d_url ) continue;
                    $d_ext   = strtoupper( pathinfo( $d_url, PATHINFO_EXTENSION ) );
                    $d_icon  = $d_ext === 'PDF' ? 'fa-file-pdf' : ( in_array( $d_ext, [ 'DOC', 'DOCX' ] ) ? 'fa-file-word' : 'fa-file-alt' );
                ?>
                <div style="display: flex; align-items: center; gap: 16px; background: #F9FAFB; border: 1px solid #E5E7EB; border-radius: 12px; padding: 20px 24px; transition: all .25s;"
                     onmouseover="this.style.borderColor='#214081'; this.style.boxShadow='0 10px 40px rgba(0,0,0,0.08)'"
                     onmouseout="this.style.borderColor='#E5E7EB'; this.style.boxShadow='none'">
                    <a href="<?php echo esc_url( $d_url ); ?>" target="_blank" rel="noopener"
                       style="text-decoration: none; color: inherit; display: flex; align-items: center; gap: 16px; width: 100%;">
                        <div style="width: 48px; height: 48px; border-radius: 10px; background: #EEF3FB; display: flex; align-items: center; justify-content: center; color: #214081; font-size: 20px; flex-shrink: 0;">
                            <i class="fas <?php echo $d_icon; ?>"></i>
                        </div>
                        <div style="flex: 1; min-width: 0;">
                            <div style="font-weight: 700; font-size: 14px; color: #1B2436; margin-bottom: 4px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                <?php echo esc_html( $d_title ?: basename( $d_url ) ); ?>
                            </div>
                            <div style="font-size: 12px; color: #6B7280;">
                                <?php echo esc_html( $d_note ?: $d_ext . ' Document' ); ?>
                            </div>
                        </div>
                        <i class="fas fa-download" style="color: #214081; font-size: 18px; flex-shrink: 0;"></i>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>


    <!-- ================================================
         TESTIMONIAL
    ================================================= -->
    <?php if ( $testimonial ) : ?>
    <section class="section">
        <div class="container">
            <div style="background: linear-gradient(135deg, #EEF3FB 0%, #FFFFFF 100%); padding: 60px 40px; border-radius: 16px; border-left: 6px solid #E91D26; animation: fadeInUp 0.8s ease-out;">
                <h2 class="section-title" style="text-align: center; margin-bottom: 30px;">
                    <?php echo esc_html( $patient_name ); ?>'s Full <span class="highlight">Testimonial</span>
                </h2>
                <p style="font-size: 16px; color: #6B7280; line-height: 1.8; text-align: center; font-style: italic; max-width: 900px; margin: 0 auto;">
                    <?php
                    $t_parts = array_filter( array_map( 'trim', explode( "\n\n", $testimonial ) ) );
                    echo implode( '<br><br>', array_map( function( $p ) {
                        return nl2br( esc_html( $p ) );
                    }, $t_parts ) );
                    ?>
                </p>
                <p style="text-align: center; margin-top: 30px; font-weight: 700; color: #1B2436; font-size: 16px;">
                    - <?php echo esc_html( $patient_name ); ?><?php echo $location ? ', ' . esc_html( $location ) : ''; ?>
                </p>
            </div>
        </div>
    </section>
    <?php endif; ?>


    <!-- ================================================
         JAVASCRIPT
    ================================================= -->
    <?php if ( ! empty( $videos ) ) : ?>
    <script>
    function psOpenVideo(embedUrl) {
        var lb      = document.getElementById('psLightbox');
        var content = document.getElementById('psLightboxContent');
        content.innerHTML = '<iframe src="' + embedUrl + '" frameborder="0" allowfullscreen allow="autoplay" style="position:absolute;top:0;left:0;width:100%;height:100%;"></iframe>';
        lb.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }
    function psCloseVideo() {
        document.getElementById('psLightboxContent').innerHTML = '';
        document.getElementById('psLightbox').style.display   = 'none';
        document.body.style.overflow = '';
    }
    document.addEventListener('keydown', function(e) { if (e.key === 'Escape') psCloseVideo(); });
    </script>
    <?php endif; ?>

    <?php if ( ! empty( $timeline ) ) : ?>
    <script>
    function toggleTimeline(el) {
        var details = el.querySelector('.timeline-details');
        if ( ! details ) return;
        var isOpen = details.style.display !== 'none';
        document.querySelectorAll('.timeline-details').forEach(function(d) { d.style.display = 'none'; });
        document.querySelectorAll('.timeline-item').forEach(function(i) { i.classList.remove('active'); });
        if ( ! isOpen ) {
            details.style.display = 'block';
            el.classList.add('active');
        }
    }
    </script>
    <?php endif; ?>

    <?php
    endwhile;
endif;

get_footer();

?>