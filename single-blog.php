<?php get_header(); ?>

<!-- Blog Details Hero Section Begin -->
<section class="blog-hero-section set-bg" data-setbg="<?php echo get_template_directory_uri(); ?>/assents/img/blog/blog-details/blog-details-hero.jpg">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="bh-text">
                    <a href="https://www.youtube.com/watch?v=EzKkl64rRbM" class="play-btn video-popup"><i class="fa fa-play"></i></a>
                    <h2><?php the_title(); ?></h2>
                    <ul>
                        <li><span>By <strong><?php the_author(); ?></strong></span></li>
                        <li><?php echo get_the_date('jS M, Y'); ?></li>
                        <li><?php comments_number('No Comments', '1 Comment', '% Comments'); ?></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Blog Details Hero Section End -->

<div class="single-blog spad">
    <div class="container">
        <?php if(have_posts()) : while(have_posts()) : the_post(); 
            $title = get_the_title();
            $content = get_the_content();
            $date = get_the_date('jS M, Y');
            $categories = get_the_category();
            $category_name = !empty($categories) ? $categories[0]->name : '';
            $img = get_the_post_thumbnail_url(get_the_ID(), 'large');
            if(!$img) $img = get_template_directory_uri() . '/assents/img/blog-placeholder.jpg';
        ?>
        <section class="blog-details-section">
            <div class="row">
                <div class="col-lg-8 m-auto">
                    <div class="bd-text">
                        <!-- Blog Content -->
                        <div class="bd-title">
                            <h4><?php echo esc_html($title); ?></h4>
                        </div>
                        <p><?php echo wp_kses_post($content); ?></p>

                        <!-- Optional Quote Section (ACF) -->
                        <?php if(get_field('quote')): ?>
                            <div class="bd-quote">
                                <p><?php the_field('quote'); ?></p>
                                <span><?php the_field('quote_author'); ?></span>
                                <img src="<?php echo get_template_directory_uri(); ?>/assents/img/quote-left.png" alt="">
                            </div>
                        <?php endif; ?>

                        <!-- Featured Image -->
                        <div class="bd-more-pic">
                            <img src="<?php echo esc_url($img); ?>" alt="<?php echo esc_attr($title); ?>">
                        </div>

                        <!-- Blog Category & Share -->
                        <div class="bd-tag-share">
                            <div class="tag">
                                <a href="#"><?php echo esc_html($category_name); ?></a>
                            </div>
                            <div class="s-share">
                                <span>Share:</span>
                                <a href="#"><i class="fa fa-facebook"></i></a>
                                <a href="#"><i class="fa fa-twitter"></i></a>
                                <a href="#"><i class="fa fa-google-plus"></i></a>
                                <a href="#"><i class="fa fa-instagram"></i></a>
                            </div>
                        </div>

                        <!-- Comments Section -->
                        <div class="blog-comments">
                            <?php
                            // Ensure comments are open
                            if(comments_open() || get_comments_number()):
                                comments_template();
                            endif;
                            ?>
                        </div>

                    </div>
                </div>
            </div>
        </section>
        <?php endwhile; endif; ?>
    </div>
</div>

<?php get_footer(); ?>
