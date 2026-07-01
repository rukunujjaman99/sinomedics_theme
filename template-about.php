<?php 
// Template name: About Page
get_header();

?>



   
    <style>
    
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

        @keyframes pulse {
            0%, 100% {
                opacity: 1;
            }
            50% {
                opacity: 0.7;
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

        @keyframes countUp {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        /* Header & Breadcrumb */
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

        /* Hero Section */
        .hero-section {
            padding: 60px 0;
            background: linear-gradient(135deg, #EEF3FB 0%, rgba(206, 217, 244, 0.3) 100%);
            position: relative;
            overflow: hidden;
        }

        .hero-title {
            font-family: 'Outfit', serif;
            font-size: 48px;
            font-weight: 700;
            color: #1B2436;
            margin-bottom: 16px;
            animation: fadeInUp 0.8s ease-out;
        }

        .hero-title .highlight {
            color: #214081;
        }

        .hero-subtitle {
            font-size: 16px;
            color: #6B7280;
            max-width: 600px;
            animation: fadeInUp 0.8s ease-out 0.2s forwards;
            opacity: 0;
        }

        /* Section Badge */
        .section-badge {
            display: inline-block;
            background-color: #EEF3FB;
            color: #214081;
            padding: 8px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 16px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .section-title {
            font-family: 'Outfit', serif;
            font-size: 42px;
            font-weight: 700;
            color: #1B2436;
            margin-bottom: 12px;
            text-align: center;
        }

        .section-title .highlight {
            color: #214081;
        }

        .section-subtitle {
            font-size: 16px;
            color: #6B7280;
            text-align: center;
            margin-bottom: 60px;
        }

        /* Mission & Vision Section */
        .mission-vision-section {
            padding: 80px 0;
            background-color: #FFFFFF;
        }

        .mission-vision-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
        }

        .mission-card, .vision-card {
            background: #FFFFFF;
            border: 1px solid #E5E7EB;
            border-radius: 16px;
            padding: 40px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            animation: fadeInUp 0.6s ease-out forwards;
            opacity: 0;
            position: relative;
            overflow: hidden;
        }

        .mission-card {
            animation-delay: 0s;
        }

        .vision-card {
            animation-delay: 0.2s;
        }

        .mission-card::before, .vision-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s ease;
        }

        .mission-card:hover::before, .vision-card:hover::before {
            left: 100%;
        }

        .mission-card:hover, .vision-card:hover {
            box-shadow: 0 12px 40px rgba(0,0,0,0.10);
            border-color: #214081;
            transform: translateY(-8px);
        }

        .card-icon {
            width: 70px;
            height: 70px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 36px;
            margin-bottom: 24px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            z-index: 1;
        }

        .mission-card .card-icon {
            background: #EEF3FB;
            color: #214081;
        }

        .vision-card .card-icon {
            background: #EEF3FB;
            color: #214081;
        }

        .mission-card:hover .card-icon, .vision-card:hover .card-icon {
            transform: scale(1.15) rotate(-5deg);
        }

        .card-title {
            font-family: 'Outfit', serif;
            font-size: 24px;
            font-weight: 700;
            color: #1B2436;
            margin-bottom: 16px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .mission-card:hover .card-title, .vision-card:hover .card-title {
            color: #214081;
        }

        .card-description {
            font-size: 15px;
            color: #6B7280;
            line-height: 1.8;
        }

        /* Why Choose Us Section */
        .why-choose-section {
            padding: 80px 0;
            background: linear-gradient(180deg, #FFFFFF 0%, #F9FAFB 100%);
        }

        .choose-cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 30px;
        }

        .choose-card {
            background: #FFFFFF;
            border: 1px solid #E5E7EB;
            border-radius: 16px;
            padding: 30px;
            text-align: center;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            animation: fadeInUp 0.6s ease-out forwards;
            opacity: 0;
            position: relative;
            overflow: hidden;
        }

        .choose-card:nth-child(1) { animation-delay: 0s; }
        .choose-card:nth-child(2) { animation-delay: 0.1s; }
        .choose-card:nth-child(3) { animation-delay: 0.2s; }
        .choose-card:nth-child(4) { animation-delay: 0.3s; }

        .choose-card:hover {
            box-shadow: 0 12px 40px rgba(0,0,0,0.10);
            border-color: #214081;
            transform: translateY(-12px);
        }

        .choose-icon {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            margin: 0 auto 20px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .choose-card:nth-child(1) .choose-icon {
            background: rgba(33, 64, 129, 0.1);
            color: #214081;
        }

        .choose-card:nth-child(2) .choose-icon {
            background: rgba(0, 191, 165, 0.1);
            color: #00BFA5;
        }

        .choose-card:nth-child(3) .choose-icon {
            background: rgba(255, 152, 0, 0.1);
            color: #FF9800;
        }

        .choose-card:nth-child(4) .choose-icon {
            background: rgba(233, 29, 38, 0.1);
            color: #E91D26;
        }

        .choose-card:hover .choose-icon {
            transform: scale(1.2) rotate(10deg);
        }

        .choose-title {
            font-family: 'Outfit', serif;
            font-size: 18px;
            font-weight: 700;
            color: #1B2436;
            margin-bottom: 12px;
        }

        .choose-text {
            font-size: 14px;
            color: #6B7280;
            line-height: 1.6;
        }

        /* Story Section */
        .story-section {
            padding: 80px 0;
            background-color: #FFFFFF;
        }

        .story-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
        }

        .story-images {
            position: relative;
            height: 400px;
            animation: slideInLeft 0.8s ease-out;
        }

        .story-image-main {
            position: absolute;
            width: 100%;
            height: 100%;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 12px 40px rgba(0,0,0,0.10);
            animation: fadeInUp 0.8s ease-out;
        }

        .story-image-main img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .story-badge {
            position: absolute;
            top: -20px;
            left: 20px;
            background: #214081;
            color: #FFFFFF;
            padding: 16px 20px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 16px;
            animation: scaleIn 0.6s ease-out 0.3s forwards;
            opacity: 0;
        }

        .story-badge span {
            display: block;
            font-size: 12px;
            font-weight: 500;
            margin-top: 4px;
            opacity: 0.9;
        }

        .story-content {
            animation: slideInRight 0.8s ease-out;
        }

        .story-text {
            font-size: 15px;
            color: #6B7280;
            line-height: 1.8;
            margin-bottom: 24px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
            margin-top: 40px;
        }

        .stat-card {
            background: #F9FAFB;
            border: 1px solid #E5E7EB;
            border-radius: 12px;
            padding: 24px;
            text-align: center;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            animation: scaleIn 0.6s ease-out forwards;
            opacity: 0;
        }

        .stat-card:nth-child(1) { animation-delay: 0.2s; }
        .stat-card:nth-child(2) { animation-delay: 0.3s; }
        .stat-card:nth-child(3) { animation-delay: 0.4s; }
        .stat-card:nth-child(4) { animation-delay: 0.5s; }

        .stat-card:hover {
            box-shadow: 0 12px 40px rgba(0,0,0,0.10);
            border-color: #214081;
            transform: translateY(-6px);
        }

        .stat-number {
            font-family: 'Outfit', serif;
            font-size: 32px;
            font-weight: 700;
            color: #214081;
            margin-bottom: 8px;
        }

        .stat-label {
            font-size: 14px;
            color: #6B7280;
            font-weight: 500;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .mission-vision-container {
                grid-template-columns: 1fr;
            }

            .choose-cards {
                grid-template-columns: repeat(2, 1fr);
            }

            .story-container {
                grid-template-columns: 1fr;
                gap: 40px;
            }

            .story-images {
                height: 300px;
            }

            .hero-title {
                font-size: 36px;
            }

            .section-title {
                font-size: 32px;
            }
        }

        @media (max-width: 768px) {
            .choose-cards {
                grid-template-columns: 1fr;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .hero-title {
                font-size: 28px;
            }

            .section-title {
                font-size: 28px;
            }

            .mission-card, .vision-card {
                padding: 30px;
            }
        }
    </style>

















   <!-- Hero Section -->
 <section class="hero-section">
    <div class="container">

        <h1 class="hero-title">
            <?php echo esc_html(get_theme_mod('about_hero_title', 'About')); ?>
            <span class="highlight">
                <?php echo esc_html(get_theme_mod('about_hero_highlight', 'Sinomedics')); ?>
            </span>
        </h1>

        <p class="hero-subtitle">
            <?php echo esc_html(get_theme_mod(
                'about_hero_subtitle',
                "China's leading bridge between international patients and world-class healthcare since 2009."
            )); ?>
        </p>

    </div>
</section>
    
      <!-- Story Section -->
 <section class="story-section">

    <div class="container">

        <div style="text-align:center; margin-bottom:60px;">

            <div class="section-badge">
                <i class="fas fa-book"></i>

                <?php echo esc_html(
                    get_theme_mod(
                        'story_badge',
                        'OUR STORY'
                    )
                ); ?>

            </div>

            <h2 class="section-title">

                <?php echo esc_html(
                    get_theme_mod(
                        'story_title',
                        'A Legacy of'
                    )
                ); ?>

                <span class="highlight">

                    <?php echo esc_html(
                        get_theme_mod(
                            'story_highlight',
                            'Trusted'
                        )
                    ); ?>

                </span>

                <?php echo esc_html(
                    get_theme_mod(
                        'story_title_last',
                        'Healthcare Bridging'
                    )
                ); ?>

            </h2>

        </div>

        <div class="story-container">

            <!-- IMAGE -->

            <div class="story-images">

                <div class="story-image-main">

                    <img
                        src="<?php echo esc_url(
                            get_theme_mod('story_image')
                        ); ?>"
                        alt="Story Image">

                </div>

                <div class="story-badge">

                    <?php echo esc_html(
                        get_theme_mod(
                            'story_years_number',
                            '15+'
                        )
                    ); ?>

                    <span>

                        <?php echo esc_html(
                            get_theme_mod(
                                'story_years_label',
                                'Years of Excellence'
                            )
                        ); ?>

                    </span>

                </div>

            </div>

            <!-- CONTENT -->

            <div class="story-content">

                <p class="story-text">

                    <?php echo wp_kses_post(
                        get_theme_mod('story_text_1')
                    ); ?>

                </p>

                <p class="story-text">

                    <?php echo wp_kses_post(
                        get_theme_mod('story_text_2')
                    ); ?>

                </p>

                <div class="stats-grid">

                    <?php for($i=1;$i<=4;$i++): ?>

                        <div class="stat-card">

                            <div class="stat-number">

                                <?php echo esc_html(
                                    get_theme_mod(
                                        "story_stat_{$i}_number"
                                    )
                                ); ?>

                            </div>

                            <div class="stat-label">

                                <?php echo esc_html(
                                    get_theme_mod(
                                        "story_stat_{$i}_label"
                                    )
                                ); ?>

                            </div>

                        </div>

                    <?php endfor; ?>

                </div>

            </div>

        </div>

    </div>

</section>
    
    
    

    <!-- Mission & Vision Section -->
<section class="mission-vision-section">

    <div class="container">

        <div style="text-align:center;margin-bottom:60px;">

            <div class="section-badge">
                <i class="fas fa-bullseye"></i>

                <?php echo esc_html(
                    get_theme_mod(
                        'mv_badge_text',
                        'OUR PURPOSE'
                    )
                ); ?>

            </div>

            <h2 class="section-title">

                <?php

                $title = get_theme_mod(
                    'mv_title',
                    'Mission & Vision'
                );

                $title_parts = explode('&',$title);

                if(count($title_parts) > 1){

                    echo esc_html(trim($title_parts[0]));
                    echo ' <span class="highlight">&</span> ';
                    echo esc_html(trim($title_parts[1]));

                }else{

                    echo esc_html($title);

                }

                ?>

            </h2>

        </div>

        <div class="mission-vision-container">

            <!-- Mission -->

            <div class="mission-card">

                <div class="card-icon">
                    <i class="fas fa-rocket"></i>
                </div>

                <h3 class="card-title">

                    <?php echo esc_html(
                        get_theme_mod(
                            'mission_title',
                            'Our Mission'
                        )
                    ); ?>

                </h3>

                <p class="card-description">

                    <?php echo wp_kses_post(
                        get_theme_mod(
                            'mission_description',
                            'Mission description here.'
                        )
                    ); ?>

                </p>

            </div>

            <!-- Vision -->

            <div class="vision-card">

                <div class="card-icon">
                    <i class="fas fa-eye"></i>
                </div>

                <h3 class="card-title">

                    <?php echo esc_html(
                        get_theme_mod(
                            'vision_title',
                            'Our Vision'
                        )
                    ); ?>

                </h3>

                <p class="card-description">

                    <?php echo wp_kses_post(
                        get_theme_mod(
                            'vision_description',
                            'Vision description here.'
                        )
                    ); ?>

                </p>

            </div>

        </div>

    </div>

</section>

    <!-- Why Choose Us Section -->
<section class="why-choose-section">
    <div class="container">

        <div style="text-align:center;margin-bottom:60px;">

            <div class="section-badge">
                <i class="fas fa-star"></i>
                <?php echo esc_html(get_theme_mod('why_choose_badge','WHY SINOMEDICS')); ?>
            </div>

            <h2 class="section-title">
                <?php echo esc_html(get_theme_mod('why_choose_title','Why Patients')); ?>
                <span class="highlight">
                    <?php echo esc_html(get_theme_mod('why_choose_highlight','Choose Us')); ?>
                </span>
            </h2>

        </div>

        <div class="choose-cards">

            <?php for($i=1;$i<=4;$i++) : ?>

                <div class="choose-card">

                    <div class="choose-icon">
                        <i class="<?php echo esc_attr(get_theme_mod("why_choose_icon_$i",'fas fa-star')); ?>"></i>
                    </div>

                    <h3 class="choose-title">
                        <?php echo esc_html(get_theme_mod("why_choose_card_title_$i")); ?>
                    </h3>

                    <p class="choose-text">
                        <?php echo esc_html(get_theme_mod("why_choose_card_desc_$i")); ?>
                    </p>

                </div>

            <?php endfor; ?>

        </div>

    </div>
</section>

  












<?php get_footer(); ?>


<?php wp_footer(); ?>