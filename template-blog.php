<?php 
// Template Name: Blog List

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

        @keyframes shimmer {
            0% {
                background-position: -1000px 0;
            }
            100% {
                background-position: 1000px 0;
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
            padding: 40px 0 40px;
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

        /* Blog Section */
        .blog-section {
            padding: 80px 0;
            background: linear-gradient(180deg, #FFFFFF 0%, #F9FAFB 100%);
        }

        .blog-container {
            display: grid;
            grid-template-columns: 1fr 300px;
            gap: 40px;
        }

        .blog-main {
            animation: slideInLeft 0.8s ease-out;
        }

        .filter-bar {
            margin-bottom: 40px;
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            animation: fadeInUp 0.6s ease-out 0.1s forwards;
            opacity: 0;
        }

        .filter-label {
            font-weight: 700;
            color: #1B2436;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .filter-btn {
            padding: 8px 14px;
            border: 1px solid #E5E7EB;
            background: #FFFFFF;
            color: #6B7280;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .filter-btn:hover {
            border-color: #214081;
            color: #214081;
            background: #EEF3FB;
            transform: translateY(-2px);
        }

        .filter-btn.active {
            background: #214081;
            color: #FFFFFF;
            border-color: #214081;
            box-shadow: 0 4px 12px rgba(33, 64, 129, 0.3);
        }

        /* Blog Grid */
        .blog-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
            margin-bottom: 60px;
        }

        /* Blog Card */
        .blog-card {
            background: #FFFFFF;
            border: 1px solid #E5E7EB;
            border-radius: 16px;
            overflow: hidden;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            animation: fadeInUp 0.6s ease-out forwards;
            opacity: 0;
            display: flex;
            flex-direction: column;
            height: 100%;
            cursor: pointer;
            position: relative;
        }

        .blog-card:nth-child(1) { animation-delay: 0s; }
        .blog-card:nth-child(2) { animation-delay: 0.1s; }
        .blog-card:nth-child(3) { animation-delay: 0.2s; }
        .blog-card:nth-child(4) { animation-delay: 0.3s; }
        .blog-card:nth-child(5) { animation-delay: 0.4s; }
        .blog-card:nth-child(6) { animation-delay: 0.5s; }
        .blog-card:nth-child(7) { animation-delay: 0.6s; }
        .blog-card:nth-child(8) { animation-delay: 0.7s; }
        .blog-card:nth-child(9) { animation-delay: 0.8s; }

        .blog-card:hover {
            box-shadow: 0 20px 50px rgba(33, 64, 129, 0.15);
            border-color: #214081;
            transform: translateY(-12px);
        }

        /* Image Container */
        .blog-image-container {
            position: relative;
            overflow: hidden;
            height: 220px;
            background: linear-gradient(135deg, #EEF3FB 0%, rgba(206, 217, 244, 0.3) 100%);
        }

        .blog-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .blog-card:hover .blog-image {
            transform: scale(1.15) rotate(2deg);
            filter: brightness(0.9);
        }

        /* Overlay */
        .blog-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(33, 64, 129, 0.8) 0%, rgba(233, 29, 38, 0.6) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .blog-card:hover .blog-overlay {
            opacity: 1;
        }

        .overlay-content {
            text-align: center;
            color: #FFFFFF;
        }

        .overlay-icon {
            font-size: 36px;
            margin-bottom: 12px;
            animation: slideInRight 0.3s ease-out;
        }

        .overlay-link {
            font-size: 14px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            animation: slideInRight 0.3s ease-out 0.1s forwards;
            opacity: 0;
        }

        /* Badge */
        .blog-badge {
            position: absolute;
            top: 16px;
            left: 16px;
            background: #214081;
            color: #FFFFFF;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            z-index: 2;
            animation: scaleIn 0.6s ease-out 0.2s forwards;
            opacity: 0;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .blog-badge.oncology { background: #E91D26; }
        .blog-badge.orthopedics { background: #00BFA5; }
        .blog-badge.cardiology { background: #FF9800; }
        .blog-badge.fertility { background: #9C27B0; }

        .blog-card:hover .blog-badge {
            transform: translateY(-4px);
        }

        /* Rating */
        .blog-rating {
            position: absolute;
            top: 16px;
            right: 16px;
            background: #FFFFFF;
            padding: 8px 12px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            color: #FF9800;
            display: flex;
            align-items: center;
            gap: 4px;
            z-index: 2;
            animation: scaleIn 0.6s ease-out 0.3s forwards;
            opacity: 0;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        /* Content */
        .blog-content {
            padding: 24px;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .blog-meta {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
            font-size: 12px;
            color: #6B7280;
            flex-wrap: wrap;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 4px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .blog-card:hover .meta-item {
            color: #214081;
        }

        .blog-title {
            font-family: 'Outfit', serif;
            font-size: 18px;
            font-weight: 700;
            color: #1B2436;
            margin-bottom: 12px;
            line-height: 1.4;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .blog-card:hover .blog-title {
            color: #214081;
        }

        .blog-excerpt {
            font-size: 13px;
            color: #6B7280;
            line-height: 1.5;
            margin-bottom: 16px;
            flex-grow: 1;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .blog-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 16px;
            border-top: 1px solid #E5E7EB;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .blog-card:hover .blog-footer {
            border-top-color: #214081;
        }

        .read-time {
            font-size: 12px;
            color: #6B7280;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .read-btn {
            background: linear-gradient(135deg, #214081 0%, #162C60 100%);
            color: #FFFFFF;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .read-btn:hover {
            background: linear-gradient(135deg, #162C60 0%, #214081 100%);
            transform: translateX(4px);
            box-shadow: 0 8px 20px rgba(33, 64, 129, 0.3);
        }

        /* Sidebar */
        .sidebar {
            position: sticky;
            top: 100px;
            animation: slideInRight 0.8s ease-out;
        }

        .sidebar-widget {
            background: #FFFFFF;
            border: 1px solid #E5E7EB;
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 24px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .sidebar-widget:hover {
            box-shadow: 0 12px 40px rgba(0,0,0,0.08);
            border-color: #214081;
        }

        .widget-title {
            font-family: 'Outfit', serif;
            font-size: 16px;
            font-weight: 700;
            color: #1B2436;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
            padding-bottom: 12px;
            border-bottom: 2px solid #EEF3FB;
        }

        .widget-title i {
            color: #214081;
            font-size: 18px;
        }

        .search-input {
            width: 100%;
            border: 2px solid #E5E7EB;
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 13px;
            font-family: 'Poppins', sans-serif;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .search-input:focus {
            border-color: #214081;
            box-shadow: 0 0 0 3px rgba(33, 64, 129, 0.1);
            outline: none;
        }

        .search-input::placeholder {
            color: #D1D5DB;
        }

        .filter-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            margin-bottom: 8px;
            cursor: pointer;
            border-radius: 8px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .filter-item:hover {
            background: rgba(33, 64, 129, 0.08);
        }

        .filter-item input {
            cursor: pointer;
            width: 18px;
            height: 18px;
            border-radius: 4px;
            border: 2px solid #E5E7EB;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            accent-color: #214081;
            flex-shrink: 0;
        }

        .filter-item input:checked {
            background: #214081;
            border-color: #214081;
            animation: scaleIn 0.3s ease-out;
        }

        .filter-text {
            font-size: 13px;
            color: #6B7280;
            font-weight: 500;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
        }

        .filter-item:hover .filter-text {
            color: #214081;
            font-weight: 600;
        }

        .tag-list {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .tag {
            display: inline-block;
            background: #F9FAFB;
            border: 1px solid #E5E7EB;
            color: #6B7280;
            padding: 8px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .tag:hover {
            background: #214081;
            color: #FFFFFF;
            border-color: #214081;
            transform: translateY(-3px);
            box-shadow: 0 4px 12px rgba(33, 64, 129, 0.2);
        }

        /* Pagination */
        .pagination-section {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            margin-top: 60px;
            animation: fadeInUp 0.6s ease-out 0.4s forwards;
            opacity: 0;
        }

        .page-link {
            border: 1px solid #E5E7EB;
            color: #214081;
            padding: 10px 12px;
            border-radius: 6px;
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            font-weight: 600;
            font-size: 13px;
            min-width: 40px;
            text-align: center;
            display: inline-block;
        }

        .page-link:hover {
            background: #214081;
            color: #FFFFFF;
            border-color: #214081;
            transform: translateY(-2px);
        }

        .page-link.active {
            background: #214081;
            color: #FFFFFF;
            border-color: #214081;
            box-shadow: 0 4px 12px rgba(33, 64, 129, 0.3);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            animation: fadeInUp 0.6s ease-out;
        }

        .empty-icon {
            font-size: 48px;
            color: #E5E7EB;
            margin-bottom: 16px;
        }

        .empty-text {
            font-size: 16px;
            color: #6B7280;
            margin-bottom: 8px;
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .blog-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .blog-container {
                grid-template-columns: 1fr;
            }

            .sidebar {
                position: relative;
                top: 0;
            }
        }

        @media (max-width: 992px) {
            .blog-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .blog-grid {
                grid-template-columns: 1fr;
            }

            .blog-container {
                grid-template-columns: 1fr;
            }

            .sidebar {
                position: relative;
                top: 0;
            }

            .filter-bar {
                flex-direction: column;
                align-items: stretch;
            }

            .filter-label {
                margin-bottom: 8px;
            }

            .filter-btn {
                flex: 1;
                justify-content: center;
            }

            .hero-title {
                font-size: 36px;
            }

            .blog-image-container {
                height: 250px;
            }

            .tag-list {
                gap: 6px;
            }

            .tag {
                padding: 6px 10px;
                font-size: 11px;
            }
        }
    </style>









   <!-- Header -->
 

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <h1 class="hero-title">Healthcare <span class="highlight">Insights</span></h1>
            <p class="hero-subtitle">Expert articles, medical news, and tips for navigating international healthcare.</p>
        </div>
    </section>

    <!-- Blog Section -->
    <section class="blog-section">
        <div class="container">
            <div class="blog-container">
                <!-- Main Content -->
                <div class="blog-main">
                    <!-- Filter Bar -->
              <div class="filter-bar">

    <span class="filter-label">Filter by:</span>

    <!-- All Articles -->

    <a href="<?php echo esc_url(get_permalink(get_option('page_for_posts'))); ?>"
       class="filter-btn <?php echo !is_category() ? 'active' : ''; ?>">

        <i class="fas fa-th"></i>
        All Articles

    </a>

    <?php

    $categories = get_categories(array(
        'hide_empty' => true,
        'orderby'    => 'name',
        'order'      => 'ASC'
    ));

    foreach($categories as $category) :

        $active = (is_category($category->term_id)) ? 'active' : '';

    ?>

        <a href="<?php echo esc_url(get_category_link($category->term_id)); ?>"
           class="filter-btn <?php echo $active; ?>">

            <i class="fas fa-folder"></i>

            <?php echo esc_html($category->name); ?>

        </a>

    <?php endforeach; ?>

</div>

            <!-- Blog Grid -->
       <div class="blog-grid" id="blogGrid">

<?php

$args = array(
    'post_type'      => 'post',
    'posts_per_page' => 6,
    'post_status'    => 'publish'
);

$blogs = new WP_Query($args);

if($blogs->have_posts()) :

while($blogs->have_posts()) : $blogs->the_post();

$categories = get_the_category();
$category_name = !empty($categories) ? $categories[0]->name : 'General';
$category_slug = !empty($categories) ? $categories[0]->slug : 'general';

/*
|--------------------------------------------------------------------------
| READ TIME CALCULATION
|--------------------------------------------------------------------------
*/
$content = get_post_field('post_content', get_the_ID());
$word_count = str_word_count(strip_tags($content));
$read_time = ceil($word_count / 200);

?>

    <div class="blog-card"
         data-category="<?php echo esc_attr($category_slug); ?>"
         onclick="window.location.href='<?php the_permalink(); ?>'">

        <div class="blog-image-container">

            <?php if(has_post_thumbnail()) : ?>

                <?php the_post_thumbnail(
                    'large',
                    array(
                        'class' => 'blog-image'
                    )
                ); ?>

            <?php else : ?>

                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/no-image.jpg"
                     alt="<?php the_title(); ?>"
                     class="blog-image">

            <?php endif; ?>

            <div class="blog-overlay">
                <div class="overlay-content">
                    <div class="overlay-icon">
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </div>
            </div>

            <span class="blog-badge <?php echo esc_attr($category_slug); ?>">
                <?php echo esc_html($category_name); ?>
            </span>

        </div>

        <div class="blog-content">

            <div class="blog-meta">

                <span class="meta-item">
                    <i class="fas fa-calendar"></i>
                    <?php echo get_the_date('M d, Y'); ?>
                </span>

                <span class="meta-item">
                    <i class="fas fa-user"></i>
                    <?php the_author(); ?>
                </span>

            </div>

            <h3 class="blog-title">
                <?php the_title(); ?>
            </h3>

            <p class="blog-excerpt">
                <?php echo wp_trim_words(get_the_excerpt(), 20, '...'); ?>
            </p>

            <div class="blog-footer">

                <span class="read-time">
                    <i class="fas fa-clock"></i>
                    <?php echo $read_time; ?> min
                </span>

                <a href="<?php the_permalink(); ?>"
                   class="read-btn"
                   onclick="event.stopPropagation();">
                    Read More
                </a>

            </div>

        </div>

    </div>

<?php

endwhile;
wp_reset_postdata();

endif;

?>

</div>

                    <!-- Pagination -->
                <div class="pagination-section">

<?php

$paged = max(1, get_query_var('paged'));

$total_pages = $blog_query->max_num_pages;

if($total_pages > 1) :

    for($i = 1; $i <= $total_pages; $i++) :

?>

    <a href="<?php echo esc_url(get_pagenum_link($i)); ?>"
       class="page-link <?php echo ($paged == $i) ? 'active' : ''; ?>">

        <?php echo $i; ?>

    </a>

<?php

    endfor;

    if($paged < $total_pages) :

?>

    <a href="<?php echo esc_url(get_pagenum_link($paged + 1)); ?>"
       class="page-link">

        Next

    </a>

<?php endif; endif; ?>

</div>
                </div>

                <!-- Sidebar -->
       <div class="sidebar">

    <!-- Search Widget -->
    <div class="sidebar-widget">

        <div class="widget-title">
            <i class="fas fa-search"></i> Search Articles
        </div>

        <form role="search"
              method="get"
              action="<?php echo esc_url(home_url('/')); ?>">

            <input type="text"
                   name="s"
                   class="search-input"
                   placeholder="Search blogs..."
                   value="<?php echo get_search_query(); ?>">

        </form>

    </div>

    <!-- Categories Widget -->
    <div class="sidebar-widget">

        <div class="widget-title">
            <i class="fas fa-folder"></i> Categories
        </div>

        <?php

        $categories = get_categories(array(
            'orderby' => 'count',
            'order'   => 'DESC',
            'hide_empty' => true
        ));

        foreach($categories as $category) :

        ?>

            <div class="filter-item">

                <input type="checkbox"
                       onclick="window.location.href='<?php echo esc_url(get_category_link($category->term_id)); ?>'">

                <label class="filter-text">

                    <?php echo esc_html($category->name); ?>

                    (<?php echo intval($category->count); ?>)

                </label>

            </div>

        <?php endforeach; ?>

    </div>

    <!-- Popular Tags Widget -->
    <div class="sidebar-widget">

        <div class="widget-title">
            <i class="fas fa-tags"></i> Popular Tags
        </div>

        <div class="tag-list">

            <?php

            $tags = get_tags(array(
                'orderby' => 'count',
                'order'   => 'DESC',
                'number'  => 15
            ));

            foreach($tags as $tag) :

            ?>

                <a href="<?php echo esc_url(get_tag_link($tag->term_id)); ?>"
                   class="tag">

                    <?php echo esc_html($tag->name); ?>

                </a>

            <?php endforeach; ?>

        </div>

    </div>

    <!-- Recent Posts Widget -->


</div>
            </div>
        </div>
    </section>

   
    
  

















<?php get_footer();  ?>

<?php wp_footer();  ?>