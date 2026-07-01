<?php
// Template Name: Packages Page

get_header();
?>

<style>
/* ── PACKAGE LIST PAGE ─────────────────────────────────── */
:root {
    --blue:      #214081;
    --blue-dark: #162C60;
    --red:       #E91D26;
    --light-blue:#EEF3FB;
    --light-gray:#F9FAFB;
    --white:     #ffffff;
    --dark:      #1B2436;
    --gray:      #6B7280;
    --border:    #E5E7EB;
    --radius:    16px;
    --shadow:    0 4px 24px rgba(33,64,129,.10);
    --shadow-lg: 0 16px 48px rgba(33,64,129,.18);
}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
body{background:var(--white);line-height:1.6}


.pkg-container{max-width:1240px;margin:0 auto;padding:0 24px}

/* ── HERO BANNER ── */
.pkg-hero{
    background:linear-gradient(135deg,var(--blue-dark) 0%,var(--blue) 60%,#2d5aa0 100%);
    padding:30px 0 40px;position:relative;overflow:hidden;
}
.pkg-hero::before{
    content:'';position:absolute;width:500px;height:500px;border-radius:50%;
    background:rgba(233,29,38,.08);top:-150px;right:-100px;pointer-events:none;
}
.pkg-hero::after{
    content:'';position:absolute;width:300px;height:300px;border-radius:50%;
    background:rgba(255,255,255,.04);bottom:-80px;left:-60px;pointer-events:none;
}
.pkg-hero-inner{position:relative;z-index:1;text-align:center;}
.pkg-hero-eyebrow{
    display:inline-flex;align-items:center;gap:8px;
    background:rgba(233,29,38,.15);border:1px solid rgba(233,29,38,.3);
    color:#ff6b6b;font-size:12px;font-weight:700;letter-spacing:1.5px;
    text-transform:uppercase;padding:6px 16px;border-radius:40px;margin-bottom:20px;
}
.pkg-hero h1{
    font-size:clamp(32px,5vw,36px);font-weight:900;color:#fff;
    line-height:1.1;margin-bottom:16px;letter-spacing:-.5px;
}
.pkg-hero h1 span{color:var(--red);}
.pkg-hero p{
    font-size:17px;color:rgba(255,255,255,.75);max-width:560px;
    margin:0 auto 16px;line-height:1.7;
}
.pkg-hero-stats{
    display:flex;gap:0;justify-content:center;
    background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.12);
    border-radius:12px;padding:0;max-width:560px;margin:0 auto;overflow:hidden;
}
.pkg-hero-stat{flex:1;padding:10px 24px;text-align:center;border-right:1px solid rgba(255,255,255,.1);}
.pkg-hero-stat:last-child{border-right:none;}
.pkg-hero-stat-num{font-size:28px;font-weight:900;color:#fff;display:block;}
.pkg-hero-stat-label{font-size:11px;color:rgba(255,255,255,.55);text-transform:uppercase;letter-spacing:.8px;font-weight:600;}

/* ── FILTER BAR ── */
.pkg-filter-wrap{
    background:var(--white);border-bottom:1px solid var(--border);
    position:sticky;top:0;z-index:100;box-shadow:0 2px 12px rgba(0,0,0,.06);
}
.pkg-filter{
    display:flex;align-items:center;gap:8px;padding:16px 0;
    overflow-x:auto;scrollbar-width:none;
}
.pkg-filter::-webkit-scrollbar{display:none;}
.pkg-filter-btn{
    white-space:nowrap;padding:8px 20px;border-radius:40px;
    border:1.5px solid var(--border);background:var(--white);
    color:var(--gray);font-size:13px;font-weight:600;cursor:pointer;
    transition:all .2s;flex-shrink:0;
}
.pkg-filter-btn:hover{border-color:var(--blue);color:var(--blue);}
.pkg-filter-btn.active{
    background:var(--blue);border-color:var(--blue);color:#fff;
}

/* ── GRID SECTION ── */
.pkg-section{padding:34px 0 80px;}
.pkg-section-top{
    display:flex;align-items:center;justify-content:space-between;
    margin-bottom:20px;flex-wrap:wrap;gap:12px;
}
.pkg-section-title{font-size:clamp(22px,3vw,30px);font-weight:800;color:var(--dark);}
.pkg-section-title span{color:var(--blue);}
.pkg-count{
    font-size:13px;color:var(--gray);
    background:var(--light-gray);padding:6px 14px;border-radius:40px;font-weight:600;
}

.pkg-grid{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(340px,1fr));
    gap:28px;
}

/* ── PACKAGE CARD ── */
.pkg-card{
    background:var(--white);border-radius:var(--radius);
    border:1px solid var(--border);overflow:hidden;
    box-shadow:var(--shadow);transition:all .3s cubic-bezier(.4,0,.2,1);
    display:flex;flex-direction:column;
    text-decoration:none;color:inherit;
}
.pkg-card:hover{
    transform:translateY(-8px);box-shadow:var(--shadow-lg);
    border-color:rgba(33,64,129,.2);
}
.pkg-card-img{
    position:relative;height:220px;overflow:hidden;background:var(--light-blue);
}
.pkg-card-img img{
    width:100%;height:100%;display:block;
    transition:transform .5s ease;
}
.pkg-card:hover .pkg-card-img img{transform:scale(1.06);}
.pkg-card-img-placeholder{
    width:100%;height:100%;display:flex;align-items:center;justify-content:center;
    background:linear-gradient(135deg,var(--light-blue),#d0ddf5);
}
.pkg-card-img-placeholder i{font-size:48px;color:var(--blue);opacity:.3;}

.pkg-card-badge{
    position:absolute;top:14px;left:14px;
    background:var(--red);color:#fff;
    font-size:11px;font-weight:700;letter-spacing:.5px;text-transform:uppercase;
    padding:4px 12px;border-radius:40px;
}
.pkg-card-date-badge{
    position:absolute;top:14px;right:14px;
    background:rgba(22,44,96,.85);backdrop-filter:blur(4px);
    color:#fff;font-size:11px;font-weight:600;
    padding:5px 10px;border-radius:8px;text-align:center;
    border:1px solid rgba(255,255,255,.15);
}

.pkg-card-body{padding:10px 20px;flex:1;display:flex;flex-direction:column;gap:10px;}

.pkg-card-hospital{
    display:flex;align-items:center;gap:6px;
    font-size:12px;font-weight:700;color:var(--blue);
    text-transform:uppercase;letter-spacing:.6px;
}
.pkg-card-hospital i{font-size:11px;}

.pkg-card-title{
    font-size:18px;font-weight:800;color:var(--dark);line-height:1.3;
}
.pkg-card-subtitle{font-size:13px;color:var(--gray);}
.pkg-card-desc{
    font-size:13.5px;color:var(--gray);line-height:1.65;
    display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;
}

.pkg-card-meta{
    display:flex;flex-wrap:wrap;gap:10px;margin-top:4px;
}
.pkg-card-meta-item{
    display:flex;align-items:center;gap:5px;
    font-size:12px;color:var(--gray);font-weight:500;
}
.pkg-card-meta-item i{color:var(--blue);font-size:11px;}

.pkg-card-footer{
    padding:16px 24px;border-top:1px solid var(--border);
    display:flex;align-items:center;justify-content:space-between;
    background:var(--light-gray);
}
.pkg-card-price{
    display:flex;flex-direction:column;
}
.pkg-card-price-label{font-size:10px;color:var(--gray);font-weight:600;text-transform:uppercase;letter-spacing:.5px;}
.pkg-card-price-value{font-size:22px;font-weight:900;color:var(--blue);}

.pkg-card-cta{
    display:flex;align-items:center;gap:8px;
    background:var(--blue);color:#fff;
    font-size:13px;font-weight:700;
    padding:10px 20px;border-radius:8px;
    transition:all .2s;white-space:nowrap;
    text-decoration:none;
}
.pkg-card-cta:hover{background:var(--blue-dark);}
.pkg-card-cta i{transition:transform .2s;}
.pkg-card:hover .pkg-card-cta i{transform:translateX(4px);}

/* ── EMPTY STATE ── */
.pkg-empty{
    text-align:center;padding:80px 24px;
    color:var(--gray);grid-column:1/-1;
}
.pkg-empty i{font-size:48px;color:var(--border);display:block;margin-bottom:16px;}

/* ── RESPONSIVE ── */
@media(max-width:768px){
    .pkg-grid{grid-template-columns:1fr;}
    .pkg-hero-stats{flex-direction:column;}
    .pkg-hero-stat{border-right:none;border-bottom:1px solid rgba(255,255,255,.1);}
    .pkg-hero-stat:last-child{border-bottom:none;}
}

/* ── ANIMATION ── */
@keyframes fadeUp{from{opacity:0;transform:translateY(24px)}to{opacity:1;transform:translateY(0)}}
.pkg-card{animation:fadeUp .5s ease both;}
.pkg-card:nth-child(1){animation-delay:.05s}
.pkg-card:nth-child(2){animation-delay:.10s}
.pkg-card:nth-child(3){animation-delay:.15s}
.pkg-card:nth-child(4){animation-delay:.20s}
.pkg-card:nth-child(5){animation-delay:.25s}
.pkg-card:nth-child(6){animation-delay:.30s}
</style>

<?php
/* ── Pull all packages ─────────────────────────────────── */
$pkg_query = new WP_Query([
    'post_type'      => 'package',
    'post_status'    => 'publish',
    'posts_per_page' => -1,
    'orderby'        => 'date',
    'order'          => 'DESC',
]);

$total   = $pkg_query->found_posts;
$hospitals = [];
if ( $pkg_query->have_posts() ) {
    $pkg_temp = $pkg_query->posts;
    foreach ( $pkg_temp as $p ) {
        $h = get_post_meta( $p->ID, 'pkg_hospital_name', true );
        if ( $h && ! in_array($h, $hospitals) ) $hospitals[] = $h;
    }
}
?>

<!-- HERO -->
<section class="pkg-hero">
    <div class="pkg-container">
        <div class="pkg-hero-inner">
            <div class="pkg-hero-eyebrow">
                <i class="fas fa-clipboard-list"></i> Medical Packages
            </div>
            <h1>Find the Right <span>Package</span> for Your Care</h1>
            <p>Explore our curated medical packages designed to deliver world-class treatment with complete transparency on cost and care.</p>

            <div class="pkg-hero-stats">
                <div class="pkg-hero-stat">
                    <span class="pkg-hero-stat-num"><?php echo $total; ?>+</span>
                    <span class="pkg-hero-stat-label">Packages</span>
                </div>
                <div class="pkg-hero-stat">
                    <span class="pkg-hero-stat-num"><?php echo count($hospitals); ?>+</span>
                    <span class="pkg-hero-stat-label">Hospitals</span>
                </div>
                <div class="pkg-hero-stat">
                    <span class="pkg-hero-stat-num">100%</span>
                    <span class="pkg-hero-stat-label">Transparent</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FILTER BAR -->
<?php if ( ! empty($hospitals) ) : ?>
<div class="pkg-filter-wrap">
    <div class="pkg-container">
        <div class="pkg-filter">
            <button class="pkg-filter-btn active" onclick="pkgFilter('all',this)">All Packages</button>
            <?php foreach ( $hospitals as $h ) : ?>
            <button class="pkg-filter-btn"
                    onclick="pkgFilter('<?php echo esc_js( sanitize_title($h) ); ?>',this)">
                <?php echo esc_html($h); ?>
            </button>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- GRID -->
<section class="pkg-section">
    <div class="pkg-container">

        <div class="pkg-section-top">
            <h2 class="pkg-section-title">Available <span>Packages</span></h2>
            <span class="pkg-count" id="pkgCount"><?php echo $total; ?> packages found</span>
        </div>

        <div class="pkg-grid" id="pkgGrid">
        <?php
        if ( $pkg_query->have_posts() ) :
            while ( $pkg_query->have_posts() ) :
                $pkg_query->the_post();
                $pid = get_the_ID();

                $subtitle   = get_post_meta($pid,'pkg_subtitle',true);
                $hospital   = get_post_meta($pid,'pkg_hospital_name',true);
                $short_desc = get_post_meta($pid,'pkg_short_description',true);
                $start_date = get_post_meta($pid,'pkg_start_date',true);
                $end_date   = get_post_meta($pid,'pkg_end_date',true);
                $price      = get_post_meta($pid,'pkg_price',true);
                $included   = get_post_meta($pid,'pkg_included',true);

                $thumb_url  = get_the_post_thumbnail_url($pid,'large');
                $permalink  = get_permalink($pid);
                $hosp_slug  = $hospital ? sanitize_title($hospital) : 'all';

                $included_count = is_array($included) ? count($included) : 0;

                $date_display = '';
                if ($start_date) {
                    $date_display = date('M j',strtotime($start_date));
                    if ($end_date && $end_date !== $start_date) {
                        $date_display .= ' – ' . date('M j, Y',strtotime($end_date));
                    } else {
                        $date_display .= ', ' . date('Y',strtotime($start_date));
                    }
                }
        ?>
        <a class="pkg-card"
           href="<?php echo esc_url($permalink); ?>"
           data-hospital="<?php echo esc_attr($hosp_slug); ?>">

            <div class="pkg-card-img">
                <?php if ($thumb_url) : ?>
                <img src="<?php echo esc_url($thumb_url); ?>" alt="<?php echo esc_attr(get_the_title()); ?>">
                <?php else : ?>
                <div class="pkg-card-img-placeholder">
                    <i class="fas fa-clipboard-list"></i>
                </div>
                <?php endif; ?>
                <?php if ($hospital) : ?>
                <span class="pkg-card-badge"><?php echo esc_html($hospital); ?></span>
                <?php endif; ?>
                <?php if ($date_display) : ?>
                <div class="pkg-card-date-badge">
                    <i class="fas fa-calendar-alt" style="font-size:9px;margin-right:4px;"></i>
                    <?php echo esc_html($date_display); ?>
                </div>
                <?php endif; ?>
            </div>

            <div class="pkg-card-body">
                <?php if ($hospital) : ?>
                <div class="pkg-card-hospital">
                    <i class="fas fa-hospital"></i>
                    <?php echo esc_html($hospital); ?>
                </div>
                <?php endif; ?>

                <div class="pkg-card-title"><?php the_title(); ?></div>
                <?php if ($subtitle) : ?>
                <div class="pkg-card-subtitle"><?php echo esc_html($subtitle); ?></div>
                <?php endif; ?>

           

                <div class="pkg-card-meta">
                  
                    <?php if ($date_display) : ?>
                    <span class="pkg-card-meta-item">
                        <i class="fas fa-clock"></i>
                        <?php echo esc_html($date_display); ?>
                    </span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="pkg-card-footer">
                <div class="pkg-card-price">
                    <?php if ($price) : ?>
                    <span class="pkg-card-price-label">Package Price</span>
                    <span class="pkg-card-price-value"><?php echo esc_html($price); ?></span>
                    <?php else : ?>
                    <span class="pkg-card-price-value" style="font-size:15px;color:var(--gray);">Contact for Price</span>
                    <?php endif; ?>
                </div>
                <span class="pkg-card-cta">
                    View Details <i class="fas fa-arrow-right"></i>
                </span>
            </div>

        </a>
        <?php
            endwhile;
            wp_reset_postdata();
        else :
        ?>
        <div class="pkg-empty">
            <i class="fas fa-box-open"></i>
            <p>No packages found. Check back soon.</p>
        </div>
        <?php endif; ?>
        </div>

    </div>
</section>

<script>
function pkgFilter(hosp, btn) {
    document.querySelectorAll('.pkg-filter-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');

    var cards   = document.querySelectorAll('.pkg-card');
    var visible = 0;

    cards.forEach(card => {
        var match = hosp === 'all' || card.getAttribute('data-hospital') === hosp;
        if (match) {
            card.style.display = '';
            card.style.opacity = '0';
            card.style.transform = 'translateY(16px)';
            setTimeout(() => {
                card.style.transition = 'opacity .25s ease, transform .25s ease';
                card.style.opacity    = '1';
                card.style.transform  = 'translateY(0)';
            }, 20);
            visible++;
        } else {
            card.style.transition = 'opacity .2s ease';
            card.style.opacity    = '0';
            setTimeout(() => card.style.display = 'none', 200);
        }
    });

    document.getElementById('pkgCount').textContent = visible + ' package' + (visible !== 1 ? 's' : '') + ' found';
}
</script>

<?php get_footer(); ?>