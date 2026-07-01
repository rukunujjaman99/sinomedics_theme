<?php 

// Template Name: Patient Stories Page



get_header();

?>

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

        /* Hero Section */
        .hero-section {
            padding: 10px 0px;
            background: linear-gradient(135deg, #EEF3FB 0%, rgba(206, 217, 244, 0.3) 100%);
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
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

        .hero-content {
            position: relative;
            z-index: 2;
            text-align: center;
            max-width: 700px;
            margin: 0 auto;
            animation: fadeInUp 0.8s ease-out;
        }

        .hero-title {
            font-family: 'Outfit', serif;
            font-size: 56px;
            font-weight: 700;
            color: #1B2436;
            margin-bottom: 10px;
            line-height: 1.2;
        }

        .hero-title .highlight {
            color: #214081;
        }

        .hero-subtitle {
            font-size: 16px;
            color: #6B7280;
            margin-bottom: 10px;
            line-height: 1.8;
        }

        /* Filter Bar */
        .filter-bar {
            display: flex;
            justify-content: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 20px;
            animation: fadeInUp 0.8s ease-out 0.2s forwards;
            opacity: 0;
        }

        .filter-btn {
            padding: 10px 24px;
            background: #F9FAFB;
            border: 2px solid #E5E7EB;
            border-radius: 8px;
            color: #6B7280;
            font-weight: 600;
            font-size: 13px;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .filter-btn:hover {
            border-color: #214081;
            color: #214081;
            background: #EEF3FB;
        }

        .filter-btn.active {
            background: linear-gradient(135deg, #214081 0%, #162C60 100%);
            color: #FFFFFF;
            border-color: #214081;
            box-shadow: 0 8px 24px rgba(33, 64, 129, 0.2);
        }

        /* Section */
        .section {
            padding: 80px 0;
        }

        /* Patient Stories Grid */
        .stories-section {
            background: linear-gradient(180deg, #FFFFFF 0%, #F9FAFB 100%);
        }

        .stories-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
            margin-top: 60px;
        }

        .story-card {
            background: #FFFFFF;
            border: 1px solid #E5E7EB;
            border-radius: 16px;
            overflow: hidden;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            animation: fadeInUp 0.6s ease-out forwards;
            opacity: 0;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
            cursor: pointer;
            display: flex;
            flex-direction: column;
        }

        .story-card:nth-child(1) { animation-delay: 0s; }
        .story-card:nth-child(2) { animation-delay: 0.1s; }
        .story-card:nth-child(3) { animation-delay: 0.2s; }
        .story-card:nth-child(4) { animation-delay: 0.3s; }
        .story-card:nth-child(5) { animation-delay: 0.4s; }
        .story-card:nth-child(6) { animation-delay: 0.5s; }
        .story-card:nth-child(7) { animation-delay: 0.6s; }
        .story-card:nth-child(8) { animation-delay: 0.7s; }
        .story-card:nth-child(9) { animation-delay: 0.8s; }

        .story-card:hover {
            box-shadow: 0 20px 60px rgba(33, 64, 129, 0.15);
            border-color: #214081;
            transform: translateY(-12px);
        }

        .story-image-container {
            position: relative;
            height: 250px;
            overflow: hidden;
            background: #F9FAFB;
        }

        .story-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .story-card:hover .story-image {
            transform: scale(1.1);
        }

        .story-badge {
            position: absolute;
            top: 16px;
            right: 16px;
            background: linear-gradient(135deg, #214081 0%, #162C60 100%);
            color: #FFFFFF;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            animation: scaleIn 0.6s ease-out 0.3s forwards;
            opacity: 0;
        }

        .story-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(33, 64, 129, 0.7);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .story-card:hover .story-overlay {
            opacity: 1;
        }

        .overlay-icon {
            width: 70px;
            height: 70px;
            background: rgba(233, 29, 38, 0.9);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #FFFFFF;
            font-size: 32px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .story-card:hover .overlay-icon {
            transform: scale(1.15);
            background: #E91D26;
        }

        /* Story Content */
        .story-content {
            padding: 24px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .story-patient-name {
            font-family: 'Outfit', serif;
            font-size: 18px;
            font-weight: 700;
            color: #1B2436;
            margin-bottom: 8px;
        }

        .story-condition {
            font-size: 13px;
            font-weight: 600;
            color: #214081;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 12px;
        }

        .story-quote {
            font-size: 14px;
            color: #6B7280;
            line-height: 1.6;
            margin-bottom: 16px;
            flex-grow: 1;
            font-style: italic;
        }

        .story-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 16px;
            border-top: 1px solid #E5E7EB;
        }

        .story-rating {
            display: flex;
            gap: 4px;
            color: #FFB81C;
            font-size: 12px;
        }

        .story-arrow {
            color: #214081;
            font-size: 14px;
            font-weight: 700;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .story-card:hover .story-arrow {
            transform: translateX(4px);
            color: #E91D26;
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .stories-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .hero-title {
                font-size: 36px;
            }

            .stories-grid {
                grid-template-columns: 1fr;
            }

            .filter-bar {
                flex-direction: column;
            }

            .filter-btn {
                width: 100%;
            }
        }
    </style>



    <!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="hero-content">

            <h1 class="hero-title">
                <?php echo esc_html(get_theme_mod('patient_stories_hero_title', 'Patient Success')); ?>
                <span class="highlight">
                    <?php echo esc_html(get_theme_mod('patient_stories_hero_highlight', 'Stories')); ?>
                </span>
            </h1>

            <p class="hero-subtitle">
                <?php echo esc_html(get_theme_mod(
                    'patient_stories_hero_subtitle',
                    'Inspiring tales of transformation and healing. Real patients sharing their journey to better health through world-class medical care at Sinemedics.'
                )); ?>
            </p>

        </div>
    </div>
</section>
    <!-- Filter Bar -->
    <section class="section stories-section">
        <div class="container">
        <?php
/**
 * ============================================================
 *  Patient Stories — Filter Bar + Cards
 *  Filtered by ps_treatment meta field
 *
 *  HOW TO USE:
 *  Paste this entire file's content into your listing page template
 *  where you want the filter bar + cards to appear.
 * ============================================================
 */
 
/* ── Helper: treatment string → URL-safe slug ─────────────── */
if ( ! function_exists( 'ps_treatment_slug' ) ) {
    function ps_treatment_slug( $str ) {
        return strtolower( preg_replace( '/[^a-z0-9]+/i', '-', trim( $str ) ) );
    }
}
 
/* ── Collect unique treatments for filter buttons ──────────── */
$ps_all = new WP_Query( [
    'post_type'      => 'patient_story',
    'post_status'    => 'publish',
    'posts_per_page' => -1,
    'fields'         => 'ids',
] );
 
$ps_treatments = [];
if ( ! is_wp_error( $ps_all ) && $ps_all->have_posts() ) {
    foreach ( $ps_all->posts as $id ) {
        $t = trim( get_post_meta( $id, 'ps_treatment', true ) );
        if ( $t && ! in_array( $t, $ps_treatments, true ) ) {
            $ps_treatments[] = $t;
        }
    }
    sort( $ps_treatments );
}
wp_reset_postdata();
?>
 
 
<!-- ============================================================
     FILTER BAR
     ============================================================ -->
<div class="filter-bar">
    <button class="filter-btn active" onclick="filterStories('all', this)">All Stories</button>
    <?php foreach ( $ps_treatments as $treatment ) : ?>
    <button class="filter-btn" onclick="filterStories('<?php echo esc_js( ps_treatment_slug( $treatment ) ); ?>', this)">
        <?php echo esc_html( $treatment ); ?>
    </button>
    <?php endforeach; ?>
</div>

            <!-- Stories Grid -->
            <div class="stories-grid">
                <!-- Story 1 -->
      <?php
/**
 * ============================================================
 *  Patient Stories — Dynamic Cards Loop (taxonomy-aware)
 *  Paste below the filter bar in your listing page template.
 * ============================================================
 */

$ps_query = new WP_Query( [
    'post_type'      => 'patient_story',
    'post_status'    => 'publish',
    'posts_per_page' => -1,
    'orderby'        => 'date',
    'order'          => 'DESC',
] );

if ( $ps_query->have_posts() ) :
    while ( $ps_query->have_posts() ) :
        $ps_query->the_post();
        $pid = get_the_ID();

        /* ── Meta ───────────────────────────────────────── */
        $ps_name        = get_post_meta( $pid, 'ps_patient_name',   true );
        $ps_condition   = get_post_meta( $pid, 'ps_condition',      true );
        $ps_short_quote = get_post_meta( $pid, 'ps_short_quote',    true );
        $ps_rating      = (int) get_post_meta( $pid, 'ps_rating',   true );
        $ps_featured    = get_post_meta( $pid, 'ps_featured_image', true );
        $ps_treatment   = get_post_meta( $pid, 'ps_treatment',      true );

        /* ── Computed ───────────────────────────────────── */
        $ps_name      = $ps_name ?: get_the_title();
        $ps_img_url   = $ps_featured
                        ? esc_url( wp_get_attachment_image_url( (int) $ps_featured, 'medium_large' ) )
                        : '';
        $ps_permalink = get_permalink();
        $ps_rating    = ( $ps_rating >= 1 && $ps_rating <= 5 ) ? $ps_rating : 5;

        // Badge: treatment → condition → fallback
        $ps_badge = $ps_treatment ?: $ps_condition ?: 'Patient Story';

        // ── Taxonomy categories for data-category ────────
        // Collect all story_category slugs for this post
        $ps_terms = get_the_terms( $pid, 'story_category' );
        if ( ! is_wp_error( $ps_terms ) && ! empty( $ps_terms ) ) {
            $ps_cat_slugs  = implode( ' ', wp_list_pluck( $ps_terms, 'slug' ) );
            $ps_badge_term = $ps_terms[0]->name;   // first term as badge label
        } else {
            // Fallback: generate slug from treatment/condition
            $ps_cat_slugs  = strtolower( preg_replace( '/\s+/', '-', $ps_badge ) );
            $ps_badge_term = $ps_badge;
        }
?>

<div class="story-card"
     data-category="<?php echo esc_attr( $ps_cat_slugs ); ?>"
     onclick="window.location.href='<?php echo esc_js( $ps_permalink ); ?>'">

    <div class="story-image-container">
        <?php if ( $ps_img_url ) : ?>
        <img src="<?php echo $ps_img_url; ?>"
             alt="<?php echo esc_attr( $ps_name ); ?>"
             class="story-image">
        <?php else : ?>
        <div class="story-image"
             style="background:linear-gradient(135deg,#EEF3FB 0%,#c9d7f0 100%);
                    display:flex;align-items:center;justify-content:center;
                    width:100%;height:100%;">
            <i class="fas fa-user-circle" style="font-size:64px;color:#214081;opacity:.4;"></i>
        </div>
        <?php endif; ?>

        <span class="story-badge"><?php echo esc_html( $ps_badge_term ); ?></span>

        <div class="story-overlay">
            <div class="overlay-icon"><i class="fas fa-arrow-right"></i></div>
        </div>
    </div>

    <div class="story-content">
        <h3 class="story-patient-name"><?php echo esc_html( $ps_name ); ?></h3>

        <?php if ( $ps_condition ) : ?>
        <p class="story-condition"><?php echo esc_html( $ps_condition ); ?></p>
        <?php endif; ?>

        <?php if ( $ps_short_quote ) : ?>
        <p class="story-quote">"<?php echo esc_html( wp_trim_words( $ps_short_quote, 20, '...' ) ); ?>"</p>
        <?php endif; ?>

        <div class="story-meta">
            <div class="story-rating">
                <?php for ( $s = 1; $s <= 5; $s++ ) : ?>
                <i class="<?php echo $s <= $ps_rating ? 'fas' : 'far'; ?> fa-star"></i>
                <?php endfor; ?>
            </div>
            <span class="story-arrow"><i class="fas fa-arrow-right"></i></span>
        </div>
    </div>

</div>

<?php
    endwhile;
    wp_reset_postdata();
else :
?>
<p class="ps-no-stories">No patient stories found.</p>
<?php endif; ?>



 <!--============================================================-->
 <!--  filterStories() — works with data-category on each card-->
 <!--  Supports multi-category cards (space-separated slugs)-->
 <!--  ============================================================ *-->
 
 <script>
function filterStories( slug, btn ) {
    /* Active button state */
    document.querySelectorAll('.filter-btn').forEach(function(b){ b.classList.remove('active'); });
    if (btn) btn.classList.add('active');

    var cards   = document.querySelectorAll('.story-card');
    var visible = 0;

    cards.forEach(function(card) {
        var match = slug === 'all' || card.getAttribute('data-category') === slug;
        if (match) {
            card.style.display   = '';
            card.style.opacity   = '0';
            card.style.transform = 'translateY(16px)';
            setTimeout(function(){
                card.style.transition = 'opacity .25s ease, transform .25s ease';
                card.style.opacity    = '1';
                card.style.transform  = 'translateY(0)';
            }, 20);
            visible++;
        } else {
            card.style.transition = 'opacity .2s ease';
            card.style.opacity    = '0';
            setTimeout(function(){ card.style.display = 'none'; }, 200);
        }
    });

    /* Empty state */
    var noMsg = document.querySelector('.ps-no-results');
    if (visible === 0) {
        if (!noMsg) {
            var msg = document.createElement('p');
            msg.className   = 'ps-no-results';
            msg.textContent = 'No stories found for this treatment.';
            msg.style.cssText = 'text-align:center;color:#6B7280;padding:40px 0;grid-column:1/-1;';
            var grid = document.querySelector('.stories-grid');
            if (grid) grid.appendChild(msg);
        }
    } else if (noMsg) {
        noMsg.remove();
    }
}
</script>




                
            </div>
        </div>
    </section>


<?php get_footer(); ?>
