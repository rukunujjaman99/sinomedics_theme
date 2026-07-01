<?php 

// Template Name: Blog Details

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

        /* Article Header */
        .article-header {
            padding: 40px 0;
            background: linear-gradient(135deg, #EEF3FB 0%, rgba(206, 217, 244, 0.3) 100%);
            position: relative;
            overflow: hidden;
        }

        .article-header::before {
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

        .article-category {
            display: inline-block;
            background: #EEF3FB;
            color: #214081;
            padding: 8px 4px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 16px;
            animation: fadeInUp 0.8s ease-out;
        }

        .article-title {
            font-family: 'Outfit', serif;
            font-size: 38px;
            font-weight: 700;
            color: #1B2436;
            margin-bottom: 24px;
            line-height: 1.2;
            animation: fadeInUp 0.8s ease-out 0.1s forwards;
            opacity: 0;
        }

        .article-meta {
            display: flex;
            align-items: center;
            gap: 24px;
            flex-wrap: wrap;
            animation: fadeInUp 0.8s ease-out 0.2s forwards;
            opacity: 0;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            color: #6B7280;
        }

        .meta-item strong {
            color: #1B2436;
            font-weight: 600;
        }

        .author-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #214081;
            color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }

        /* Article Container */
        .article-section {
            padding: 80px 0;
            background-color: #FFFFFF;
        }

        .article-container {
            display: grid;
            grid-template-columns: 1fr 300px;
            gap: 60px;
        }

        /* Article Content */
        .article-content {
            animation: slideInLeft 0.8s ease-out;
        }

        .article-image {
            width: 100%;
            height: 400px;
            border-radius: 16px;
            overflow: hidden;
            margin-bottom: 40px;
            box-shadow: 0 12px 40px rgba(0,0,0,0.10);
        }

        .article-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .article-body {
            font-size: 15px;
            line-height: 1.8;
            color: #6B7280;
        }

        .article-body h2 {
            font-family: 'Outfit', serif;
            font-size: 28px;
            font-weight: 700;
            color: #1B2436;
            margin: 40px 0 20px;
        }

        .article-body h3 {
            font-family: 'Outfit', serif;
            font-size: 22px;
            font-weight: 700;
            color: #1B2436;
            margin: 30px 0 16px;
        }

        .article-body p {
            margin-bottom: 20px;
        }

        .article-body ul, .article-body ol {
            margin-left: 20px;
            margin-bottom: 20px;
        }

        .article-body li {
            margin-bottom: 10px;
        }

        .article-body strong {
            color: #214081;
            font-weight: 600;
        }

        .highlight-box {
            background: #EEF3FB;
            border-left: 4px solid #214081;
            padding: 20px;
            margin: 30px 0;
            border-radius: 8px;
        }

        .highlight-box p {
            margin-bottom: 0;
            color: #214081;
            font-weight: 500;
        }

        /* Article Footer */
        .article-footer {
            margin-top: 60px;
            padding-top: 30px;
            border-top: 1px solid #E5E7EB;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
            animation: fadeInUp 0.6s ease-out 0.2s forwards;
            opacity: 0;
        }

        .article-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .article-tag {
            display: inline-block;
            background: #F9FAFB;
            border: 1px solid #E5E7EB;
            color: #6B7280;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 13px;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none;
        }

        .article-tag:hover {
            background: #214081;
            color: #FFFFFF;
            border-color: #214081;
        }

        .share-buttons {
            display: flex;
            gap: 12px;
        }

        .share-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #F9FAFB;
            border: 1px solid #E5E7EB;
            color: #6B7280;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none;
        }

        .share-btn:hover {
            background: #214081;
            color: #FFFFFF;
            border-color: #214081;
        }

        /* Comments Section */
        .comments-section {
            margin-top: 60px;
            padding-top: 40px;
            border-top: 1px solid #E5E7EB;
            animation: fadeInUp 0.6s ease-out 0.3s forwards;
            opacity: 0;
        }

        .comments-title {
            font-family: 'Outfit', serif;
            font-size: 24px;
            font-weight: 700;
            color: #1B2436;
            margin-bottom: 30px;
        }

        .comment {
            display: flex;
            gap: 16px;
            margin-bottom: 24px;
            padding: 20px;
            background: #F9FAFB;
            border-radius: 12px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .comment:hover {
            box-shadow: 0 4px 16px rgba(0,0,0,0.08);
        }

        .comment-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: #214081;
            color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            flex-shrink: 0;
        }

        .comment-content {
            flex: 1;
        }

        .comment-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 8px;
        }

        .comment-author {
            font-weight: 600;
            color: #1B2436;
        }

        .comment-date {
            font-size: 13px;
            color: #6B7280;
        }

        .comment-text {
            font-size: 14px;
            color: #6B7280;
            line-height: 1.6;
        }

        /* Comment Form */
        .comment-form {
            margin-top: 40px;
            padding: 30px;
            background: #F9FAFB;
            border-radius: 12px;
            animation: fadeInUp 0.6s ease-out 0.4s forwards;
            opacity: 0;
        }

        .form-title {
            font-family: 'Outfit', serif;
            font-size: 20px;
            font-weight: 700;
            color: #1B2436;
            margin-bottom: 24px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            font-weight: 600;
            color: #1B2436;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .form-control {
            border: 1px solid #E5E7EB;
            border-radius: 8px;
            padding: 12px 16px;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            width: 100%;
        }

        .form-control:focus {
            border-color: #214081;
            box-shadow: 0 0 0 3px rgba(33, 64, 129, 0.1);
            outline: none;
        }

        textarea.form-control {
            resize: vertical;
            min-height: 120px;
        }

        .btn-submit {
            background-color: #214081;
            color: #FFFFFF;
            border: none;
            padding: 14px 40px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            font-family: 'Poppins', sans-serif;
        }

        .btn-submit:hover {
            background-color: #162C60;
            transform: translateY(-2px);
        }

        /* Sidebar */
        .sidebar {
            animation: slideInRight 0.8s ease-out;
        }

        .sidebar-widget {
            background: #F9FAFB;
            border: 1px solid #E5E7EB;
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 24px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .sidebar-widget:hover {
            box-shadow: 0 4px 16px rgba(0,0,0,0.08);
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
        }

        .widget-title i {
            color: #214081;
        }

        .related-post {
            margin-bottom: 16px;
            padding-bottom: 16px;
            border-bottom: 1px solid #E5E7EB;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .related-post:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .related-post:hover {
            transform: translateX(4px);
        }

        .related-title {
            font-size: 13px;
            font-weight: 600;
            color: #214081;
            text-decoration: none;
            line-height: 1.4;
            display: block;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .related-title:hover {
            color: #E91D26;
        }

        .related-date {
            font-size: 12px;
            color: #6B7280;
            margin-top: 4px;
        }

        .cta-box {
            background: linear-gradient(135deg, #EEF3FB 0%, rgba(206, 217, 244, 0.3) 100%);
            border: 1px solid #214081;
            border-radius: 12px;
            padding: 24px;
            text-align: center;
        }

        .cta-title {
            font-family: 'Outfit', serif;
            font-size: 16px;
            font-weight: 700;
            color: #1B2436;
            margin-bottom: 12px;
        }

        .cta-text {
            font-size: 13px;
            color: #6B7280;
            margin-bottom: 16px;
        }

        .cta-btn {
            display: inline-block;
            background: #214081;
            color: #FFFFFF;
            padding: 10px 20px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .cta-btn:hover {
            background: #162C60;
            transform: translateY(-2px);
        }

        /* Table of Contents */
        .toc {
            background: #F9FAFB;
            border: 1px solid #E5E7EB;
            border-radius: 12px;
            padding: 20px;
        }

        .toc-title {
            font-weight: 700;
            color: #1B2436;
            margin-bottom: 12px;
            font-size: 14px;
        }

        .toc-list {
            list-style: none;
            padding: 0;
        }

        .toc-list li {
            margin-bottom: 8px;
        }

        .toc-list a {
            color: #214081;
            text-decoration: none;
            font-size: 13px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .toc-list a:hover {
            color: #E91D26;
            padding-left: 4px;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .article-container {
                grid-template-columns: 1fr;
            }

            .article-title {
                font-size: 36px;
            }
        }

        @media (max-width: 768px) {
            .article-header {
                padding: 40px 0;
            }

            .article-title {
                font-size: 28px;
            }

            .article-meta {
                flex-direction: column;
                align-items: flex-start;
            }

            .article-footer {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>




<!-- Header -->
    <!--<div class="header-section">-->
    <!--    <div class="container">-->
    <!--        <nav class="breadcrumb">-->
    <!--            <span class="breadcrumb-item"><a href="#home">Home</a></span>-->
    <!--            <span class="breadcrumb-item"><a href="blog-list.html">Blog</a></span>-->
    <!--            <span class="breadcrumb-item active">Article</span>-->
    <!--        </nav>-->
    <!--    </div>-->
    <!--</div>-->

    <!-- Article Header -->
  <section class="article-header">
    <div class="container">

        <!-- Category -->

        <?php
        $categories = get_the_category();

        if (!empty($categories)) :
        ?>
            <span class="article-category">
                <?php echo esc_html($categories[0]->name); ?>
            </span>
        <?php endif; ?>

        <!-- Title -->

        <h1 class="article-title">
            <?php the_title(); ?>
        </h1>

        <div class="article-meta">

            <!-- Author -->

       

            <!-- Date -->

            <div class="meta-item">

                <i class="fas fa-calendar"></i>

                <strong>
                    <?php echo get_the_date('F d, Y'); ?>
                </strong>

            </div>

            <!-- Reading Time -->

            <?php

            $content = get_post_field(
                'post_content',
                get_the_ID()
            );

            $word_count = str_word_count(
                wp_strip_all_tags($content)
            );

            $reading_time = ceil($word_count / 200);

            ?>

            <div class="meta-item">

                <i class="fas fa-clock"></i>

                <strong>
                    <?php echo esc_html($reading_time); ?> min read
                </strong>

            </div>

        </div>

    </div>
</section>

    <!-- Article Section -->
    <section class="article-section">
        <div class="container">
            <div class="article-container">
                <!-- Main Content -->
            <div class="article-content">

    <!-- Featured Image -->

    <?php if(has_post_thumbnail()) : ?>

        <div class="article-image">

            <?php the_post_thumbnail('full', array(
                'class' => 'img-fluid',
                'alt'   => get_the_title()
            )); ?>

        </div>

    <?php endif; ?>

    <!-- Article Body -->

    <div class="article-body">

        <?php the_content(); ?>

    </div>

    <!-- Article Footer -->

    <div class="article-footer">

        <!-- Tags -->

        <div class="article-tags">

            <?php

            $tags = get_the_tags();

            if($tags) :

                foreach($tags as $tag) :

            ?>

                <a href="<?php echo esc_url(get_tag_link($tag->term_id)); ?>"
                   class="article-tag">

                    #<?php echo esc_html($tag->name); ?>

                </a>

            <?php

                endforeach;

            endif;

            ?>

        </div>

        <!-- Share Buttons -->

        <div class="share-buttons">

            <a href="https://www.facebook.com/sharer/sharer.php?u=<?php the_permalink(); ?>"
               target="_blank"
               class="share-btn">

                <i class="fab fa-facebook-f"></i>

            </a>

            <a href="https://twitter.com/intent/tweet?url=<?php the_permalink(); ?>&text=<?php the_title(); ?>"
               target="_blank"
               class="share-btn">

                <i class="fab fa-twitter"></i>

            </a>

            <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php the_permalink(); ?>"
               target="_blank"
               class="share-btn">

                <i class="fab fa-linkedin-in"></i>

            </a>

            <a href="javascript:void(0);"
               onclick="navigator.clipboard.writeText('<?php the_permalink(); ?>')"
               class="share-btn">

                <i class="fas fa-link"></i>

            </a>

        </div>

    </div>

    <!-- Comments Section -->

    <div class="comments-section">

        <h3 class="comments-title">

            <i class="fas fa-comments"></i>

            Comments (<?php echo get_comments_number(); ?>)

        </h3>

        <?php

        $comments = get_comments(array(
            'post_id' => get_the_ID(),
            'status'  => 'approve'
        ));

        if($comments) :

            foreach($comments as $comment) :

        ?>

            <div class="comment">

                <div class="comment-avatar">

                    <?php

                    echo strtoupper(
                        substr($comment->comment_author,0,1)
                    );

                    ?>

                </div>

                <div class="comment-content">

                    <div class="comment-header">

                        <span class="comment-author">

                            <?php echo esc_html($comment->comment_author); ?>

                        </span>

                        <span class="comment-date">

                            <?php echo human_time_diff(
                                strtotime($comment->comment_date),
                                current_time('timestamp')
                            ); ?>

                            ago

                        </span>

                    </div>

                    <p class="comment-text">

                        <?php echo esc_html($comment->comment_content); ?>

                    </p>

                </div>

            </div>

        <?php

            endforeach;

        else :

        ?>

            <p>No comments yet.</p>

        <?php endif; ?>

    </div>

    <!-- Comment Form -->

    <div class="comment-form">

        <h4 class="form-title">

            Leave a Comment

        </h4>

        <?php

        comment_form(array(

            'title_reply'          => '',

            'comment_notes_before' => '',

            'comment_notes_after'  => '',

            'class_form'           => 'custom-comment-form',

            'class_submit'         => 'btn-submit',

            'label_submit'         => 'Post Comment',

            'comment_field'        => '

                <div class="form-group">

                    <label class="form-label">

                        Comment

                    </label>

                    <textarea id="comment"
                              name="comment"
                              class="form-control"
                              required></textarea>

                </div>
            ',

            'fields' => array(

                'author' => '

                    <div class="form-group">

                        <label class="form-label">

                            Name

                        </label>

                        <input type="text"
                               name="author"
                               class="form-control"
                               required>

                    </div>
                ',

                'email' => '

                    <div class="form-group">

                        <label class="form-label">

                            Email

                        </label>

                        <input type="email"
                               name="email"
                               class="form-control"
                               required>

                    </div>
                '

            )

        ));

        ?>

    </div>

</div>

                <!-- Sidebar -->
              <div class="sidebar">

    <!-- Table of Contents -->

    <div class="sidebar-widget">

        <div class="toc">

            <div class="toc-title">

                Table of Contents

            </div>

            <ul class="toc-list">

                <?php

                global $post;

                $content = $post->post_content;

                preg_match_all('/<h2.*?>(.*?)<\/h2>/i', $content, $matches);

                if(!empty($matches[1])) :

                    foreach($matches[1] as $heading) :

                        $slug = sanitize_title(strip_tags($heading));
                ?>

                    <li>

                        <a href="#<?php echo esc_attr($slug); ?>">

                            <?php echo esc_html(strip_tags($heading)); ?>

                        </a>

                    </li>

                <?php

                    endforeach;

                endif;

                ?>

            </ul>

        </div>

    </div>


    <!-- Related Posts -->

    <div class="sidebar-widget">

        <div class="widget-title">

            <i class="fas fa-fire"></i>

            Related Articles

        </div>

        <?php

        $categories = wp_get_post_categories(get_the_ID());

        $related = new WP_Query(array(

            'post_type'      => 'post',
            'posts_per_page' => 4,
            'post__not_in'   => array(get_the_ID()),
            'category__in'   => $categories

        ));

        if($related->have_posts()) :

            while($related->have_posts()) :

            $related->the_post();

        ?>

            <div class="related-post">

                <a href="<?php the_permalink(); ?>"
                   class="related-title">

                    <?php the_title(); ?>

                </a>

                <div class="related-date">

                    <?php echo get_the_date('F d, Y'); ?>

                </div>

            </div>

        <?php

            endwhile;

            wp_reset_postdata();

        endif;

        ?>

    </div>


    <!-- CTA Box -->


</div>
            </div>
        </div>
    </section>

    
    <script>
        // Smooth scroll for TOC links
        document.querySelectorAll('.toc-list a').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const targetId = this.getAttribute('href').substring(1);
                const targetElement = document.querySelector(`[id="${targetId}"]`);
                if (targetElement) {
                    targetElement.scrollIntoView({ behavior: 'smooth' });
                }
            });
        });

        // Comment form submission
        const commentForm = document.getElementById('commentForm');
        if (commentForm) {
            commentForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const name = this.querySelector('input[placeholder="Your name"]').value;
                const email = this.querySelector('input[placeholder="your@email.com"]').value;
                const text = this.querySelector('textarea').value;

                // Create new comment element
                const commentHTML = `
                    <div class="comment" style="animation: fadeInUp 0.6s ease-out;">
                        <div class="comment-avatar">${name.charAt(0).toUpperCase()}${name.split(' ')[1]?.charAt(0).toUpperCase() || ''}</div>
                        <div class="comment-content">
                            <div class="comment-header">
                                <span class="comment-author">${name}</span>
                                <span class="comment-date">just now</span>
                            </div>
                            <p class="comment-text">${text}</p>
                        </div>
                    </div>
                `;

                const commentsSection = document.querySelector('.comments-section');
                commentsSection.insertAdjacentHTML('afterbegin', commentHTML);

                // Reset form
                this.reset();
                
                // Show success message
                const successMsg = document.createElement('div');
                successMsg.style.cssText = 'background: #f1f5f0; border: 2px solid #4CAF50; color: #2d5f2e; padding: 16px; border-radius: 8px; margin-bottom: 20px; animation: fadeInUp 0.3s ease-out;';
                successMsg.innerHTML = '<i class="fas fa-check-circle"></i> Thank you! Your comment has been posted.';
                this.parentElement.insertBefore(successMsg, this);

                setTimeout(() => successMsg.remove(), 3000);
            });
        }

        // Share button functionality
        document.querySelectorAll('.share-btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const title = document.querySelector('.article-title').textContent;
                const url = window.location.href;

                if (this.querySelector('i').classList.contains('fa-link')) {
                    // Copy to clipboard
                    navigator.clipboard.writeText(url);
                    alert('Link copied to clipboard!');
                } else {
                    alert('Share: ' + title);
                }
            });
        });

        // Tag functionality
        document.querySelectorAll('.article-tag').forEach(tag => {
            tag.addEventListener('click', function(e) {
                e.preventDefault();
                alert('Filtering by: ' + this.textContent);
            });
        });
    </script>




<?php get_footer(); ?>



<?php wp_footer(); ?>