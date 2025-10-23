<?php get_header();?>
<!-- Hero Section Begin -->
<?php

$schedules = get_posts(array(
    'post_type'      => 'hero_section',
    'posts_per_page' => 1
));

if ($schedules):
    foreach ($schedules as $schedule):
        setup_postdata($schedule);

      
        $hero_date        = get_field('hero_date', $schedule->ID);
        $hero_location    = get_field('hero_location', $schedule->ID);
        $hero_title       = get_field('hero_title', $schedule->ID);
        $hero_btn_text    = get_field('hero_button_text', $schedule->ID);
        $hero_btn_link    = get_field('hero_button_link', $schedule->ID);
        $hero_bg_image    = get_field('hero_background', $schedule->ID);
        $hero_right_image = get_field('hero_right_image', $schedule->ID);

      
        $hero_bg_url    = $hero_bg_image ? wp_get_attachment_url($hero_bg_image) : get_template_directory_uri() . '/assents/img/hero.jpg';
        $hero_right_url = $hero_right_image ? wp_get_attachment_url($hero_right_image) : get_template_directory_uri() . '/assents/img/hero-right.png';
?>

<!--  Hero Section Begin -->
<section class="hero-section set-bg" data-setbg="<?php echo esc_url($hero_bg_url); ?>">
    <div class="container">
        <div class="row">
            <div class="col-lg-7">
                <div class="hero-text">
                    <?php if ($hero_date || $hero_location): ?>
                        <span>
                            <?php echo esc_html($hero_date); ?>
                            <?php if ($hero_date && $hero_location) echo ', '; ?>
                            <?php echo esc_html($hero_location); ?>
                        </span>
                    <?php endif; ?>

                    <?php if ($hero_title): ?>
                        <h2><?php echo wp_kses_post($hero_title); ?></h2>
                    <?php endif; ?>

                    <?php if ($hero_btn_text && $hero_btn_link): ?>
                      <a href="<?php echo get_permalink($schedule->ID); ?>" class="primary-btn">
   Buy Ticket
</a>

                    <?php endif; ?>
                </div>
            </div>

            <div class="col-lg-5">
                <img src="<?php echo esc_url($hero_right_url); ?>" alt="Hero Image">
            </div>
        </div>
    </div>
</section>
<!--  Hero Section End -->

<?php
    endforeach;
    wp_reset_postdata();
endif;
?>




    <!-- Counter Section Begin -->
    <section class="counter-section bg-gradient">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <div class="counter-text">
                        <span>Conference Date</span>
                        <h3>Count Every Second <br />Until the Event</h3>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="cd-timer" id="countdown">
                        <div class="cd-item">
                            <span>40</span>
                            <p>Days</p>
                        </div>
                        <div class="cd-item">
                            <span>18</span>
                            <p>Hours</p>
                        </div>
                        <div class="cd-item">
                            <span>46</span>
                            <p>Minutes</p>
                        </div>
                        <div class="cd-item">
                            <span>32</span>
                            <p>Seconds</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Counter Section End -->

    <!-- Home About Section Begin -->
    <section class="home-about-section spad">
        <div class="container">
            <div class="row">
               
                <?php
$args = array(
    'post_type' => 'about',
    'posts_per_page' => 1
);
$about_query = new WP_Query($args);

if ($about_query->have_posts()) :
    while ($about_query->have_posts()) : $about_query->the_post();
        $right_image = get_the_post_thumbnail_url(get_the_ID(), 'large');
        ?>
        <div class="row">
            <div class="col-lg-6">
                <div class="ha-pic">
                    <?php if ($right_image) : ?>
                        <img src="<?php echo esc_url($right_image); ?>" alt="">
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="ha-text">
                    <h2><?php the_title(); ?></h2>
                    <?php the_content(); ?>
                    <a href="#" class="ha-btn">Discover Now</a>
                </div>
            </div>
        </div>
        <?php
    endwhile;
    wp_reset_postdata();
endif;
?>

            </div>
        </div>
    </section>
    <!--...galary....-->
    
<section class="team-member-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <div class="section-title">
                  <h2>Who’s speaking</h2>
                  <p>These are our communicators, you can see each person’s information</p>
                </div>
            </div>
        </div>
    </div>
   
            <?php
            $args = array(
                'post_type'      => 'gallary',
                'posts_per_page' => -1,
            );
            $team_query = new WP_Query($args);

            if ($team_query->have_posts()) :
                while ($team_query->have_posts()) : $team_query->the_post();
                 
                    $image     = get_the_post_thumbnail_url(get_the_ID(), 'large');
            ?>
             

                <div class="member-item">
                        
                    <?php if($image): ?>
                        <img src="<?php echo esc_url($image); ?>" alt="<?php the_title(); ?>" class="member-item set-bg">
                    <?php endif; ?>
               <div class="mi-social">
                <div class="mi-social-inner bg-gradient">
                    <a href="#"><i class="fa fa-facebook"></i></a>
                    <a href="#"><i class="fa fa-instagram"></i></a>
                    <a href="#"><i class="fa fa-twitter"></i></a>
                    <a href="#"><i class="fa fa-linkedin"></i></a>
                </div>
            </div>
                    <div class="mi-text">
                        <h5><?php the_title(); ?></h5>
                        <span>Speaker</span>
                    </div>
               
            </div>
            <?php
                endwhile;
                wp_reset_postdata();
            else:
                echo '<p>No team members found.</p>';
            endif;
            ?>
        
    </div>
</section>


    <!-- Team Member Section End -->

    <!-- Schedule Section Begin -->
<section class="schedule-section spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-title">
                    <h2>Our Schedule</h2>
                    <p>Do not miss anything topic about the event</p>
                </div>
            </div>
        </div>

        <?php
        // Get all schedule posts
        $schedules = get_posts(array(
            'post_type' => 'schedule',
            'posts_per_page' => -1,
            'orderby' => 'meta_value_num',
            'meta_key' => 'day_number',
            'order' => 'ASC'
        ));

        $days = array(); 
        foreach($schedules as $post) {
            setup_postdata($post);
            $day_number = get_field('day_number'); // ACF field
            $date = get_field('date');

            if(!isset($days[$day_number])) $days[$day_number] = array();

            $days[$day_number][] = array(
                'title' => get_the_title(),
                'time' => get_field('time'),
                'location' => get_field('location'),
                'speaker_name' => get_field('speaker_name'),
                'speaker_email' => get_field('speaker_email'),
                'image' => get_field('image'), 
                'date' => $date
            );
        }
        wp_reset_postdata();
        ?>

        <div class="row">
            <div class="col-lg-12">
                <div class="schedule-tab">
                    <!-- Tabs -->
                    <ul class="nav nav-tabs" role="tablist">
                        <?php 
                        $active = 'active';
                        foreach($days as $day_number => $sessions): 
                            $first_date = $sessions[0]['date'];
                            $timestamp = strtotime($first_date);
                            $display_date = $timestamp ? date('M d, Y', $timestamp) : $first_date;
                        ?>
                            <li class="nav-item">
                                <a class="nav-link <?php echo $active; ?>" data-toggle="tab" href="#tabs-<?php echo $day_number; ?>" role="tab">
                                    <h5>Day <?php echo $day_number; ?></h5>
                                    <p><?php echo $display_date; ?></p>
                                </a>
                            </li>
                        <?php 
                            $active = '';
                        endforeach; 
                        ?>
                    </ul>

                    <!-- Tab Contents -->
                    <div class="tab-content">
                        <?php 
                        $active = 'active';
                        foreach($days as $day_number => $sessions): 
                        ?>
                            <div class="tab-pane <?php echo $active; ?>" id="tabs-<?php echo $day_number; ?>" role="tabpanel">
                                <?php foreach($sessions as $s): ?>
                                    <div class="st-content">
                                        <div class="container">
                                            <div class="row">
                                                <div class="col-lg-3">
                                                    <div class="sc-pic">
                                                        <?php if($s['image']): ?>
                                                            <img src="<?php echo esc_url($s['image']); ?>" alt="<?php echo esc_attr($s['title']); ?>">
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                                <div class="col-lg-5">
                                                    <div class="sc-text">
                                                        <h4><?php echo esc_html($s['title']); ?></h4>
                                                        <ul>
                                                            <li><i class="fa fa-user"></i> <?php echo esc_html($s['speaker_name']); ?></li>
                                                            <li><i class="fa fa-envelope"></i> <?php echo esc_html($s['speaker_email']); ?></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4">
                                                    <ul class="sc-widget">
                                                        <li><i class="fa fa-clock-o"></i> <?php echo esc_html($s['time']); ?></li>
                                                        <li><i class="fa fa-map-marker"></i> <?php echo esc_html($s['location']); ?></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                   
                                <?php endforeach; ?>
                            </div>
                        <?php 
                            $active = '';
                        endforeach; 
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


    <!-- Pricing Section Begin -->
    
<section class="pricing-section set-bg spad" data-setbg="<?php echo get_template_directory_uri();?>/assents/img/pricing-bg.jpg">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-title">
                    <h2>Ticket Pricing</h2>
                    <p>Get your event ticket plan</p>
                </div>
            </div>
        </div>

     <div class="row justify-content-center">
    <?php
    // Fetch all ticket posts
    $tickets = get_posts(array(
        'post_type' => 'ticket',
        'posts_per_page' => -1,
        'orderby' => 'menu_order',
        'order' => 'ASC'
    ));

    foreach($tickets as $ticket):
        setup_postdata($ticket);

        $name = get_the_title($ticket->ID);
        $price = get_field('ticket_price', $ticket->ID);
        $top_rated = get_field('is_top_rated', $ticket->ID);
        $features_text = get_field('ticket_features', $ticket->ID);
        $features = !empty($features_text) ? array_map('trim', explode(',', $features_text)) : array();
    ?>
        <div class="col-lg-4 col-md-8">
            <div class="price-item <?php echo $top_rated ? 'top-rated' : ''; ?>">
                <?php if($top_rated): ?>
                    <div class="tr-tag">
                        <i class="fa fa-star"></i>
                    </div>
                <?php endif; ?>

                <h4><?php echo esc_html($name); ?></h4>
                <div class="pi-price">
                    <h2><?php echo esc_html($price); ?></h2>
                </div>

                <?php if(!empty($features)): ?>
                    <ul>
                        <?php foreach($features as $feature): ?>
                            <li><?php echo esc_html($feature); ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>

                <!-- Single ticket page link -->
                <a href="<?php echo get_permalink($ticket->ID); ?>" class="price-btn">
                    Get Ticket
                    <span class="arrow_right"></span>
                </a>
            </div>
        </div>
    <?php
    endforeach;
    wp_reset_postdata();
    ?>
</div>
 <!-- container -->
</section>

    <!-- Pricing Section End -->

    <!-- latest BLog Section Begin -->
    <section class="latest-blog spad">
        <div class="container">
            <div class="row">
              <div class="col-lg-12">
                    <div class="section-title">
                        <h2>Latest News</h2>
                        <p>Do not miss anything topic abput the event</p>
                    </div>
                </div>
            </div>
             
<div class="row">
<?php
$latest_posts = get_posts(array(
    'post_type' => 'blog',
    'posts_per_page' => 3,
    'orderby' => 'date',
    'order' => 'ASC'
));

if($latest_posts):
    foreach($latest_posts as $index => $post):
        $post_id = $post->ID;
         $category = get_field('blog_category', $post_id);
        $title = get_the_title($post_id);
        $link = get_permalink($post_id);
        $date = get_the_date('jS M, Y', $post_id);
        $img = get_the_post_thumbnail_url($post_id, 'large');

        // fallback image
        if(!$img) {
            $img = get_template_directory_uri() . '/assents/img/blog-placeholder.jpg';
        }

        $cats = get_the_category($post_id);
        $category = !empty($cats) ? $cats[0]->name : '';
?>
    <?php if($index === 0): ?>
        <div class="col-lg-6">
            <div class="latest-item set-bg large-item" data-setbg="<?php echo esc_url($img); ?>">
                <?php if($category): ?><div class="li-tag"><?php echo esc_html($category); ?></div><?php endif; ?>
                <div class="li-text">
                    <h4><a href="<?php echo esc_url($link); ?>"><?php echo esc_html($title); ?></a></h4>
                    <span><i class="fa fa-clock-o"></i> <?php echo esc_html($date); ?></span>
                </div>
            </div>
        </div>
    <?php else: ?>
        <?php if($index === 1): ?><div class="col-lg-6"><?php endif; ?>
            <div class="latest-item set-bg" data-setbg="<?php echo esc_url($img); ?>">
                <?php if($category): ?><div class="li-tag"><?php echo esc_html($category); ?></div><?php endif; ?>
                <div class="li-text">
                    <h5><a href="<?php echo esc_url($link); ?>"><?php echo esc_html($title); ?></a></h5>
                    <span><i class="fa fa-clock-o"></i> <?php echo esc_html($date); ?></span>
                </div>
            </div>
        <?php if($index === count($latest_posts) - 1): ?></div><?php endif; ?>
    <?php endif; ?>
<?php endforeach; endif; ?>
</div>








            </div>
        </div>
    </section>
    <!-- latest BLog Section End -->

    <!-- Newslatter Section Begin -->
    <section class="newslatter-section">
        <div class="container">
            <div class="newslatter-inner set-bg" data-setbg="<?php echo get_template_directory_uri();?>/assents/img/newslatter-bg.jpg">
                <div class="ni-text">
                    <h3>Subscribe Newsletter</h3>
                    <p>Subscribe to our newsletter and don’t miss anything</p>
                </div>
                <!-- <form action="#" class="ni-form">
                    <input type="text" placeholder="Your email">
                    <button type="submit">Subscribe</button>
                </form> -->
                 <?php echo do_shortcode('[contact-form-7 id="8ecabab" title="Subscribe"]')?>

                 
            </div>
        </div>
    </section>
    <!-- Newslatter Section End -->

    <!-- Contact Section Begin -->
 <section class="contact-section spad">
    <div class="container">
        <div class="row">

            <!-- Contact Info Column -->
            <div class="col-lg-6">

                <?php
                $args = array(
                    'post_type'      => 'contact',
                    'posts_per_page' => 10
                );
                $loop = new WP_Query($args);

                if($loop->have_posts()) :
                    while($loop->have_posts()) : $loop->the_post();

                        // ACF fields
                        $section_title    = get_field('section_title');    
                        $section_subtitle = get_field('section_subtitle'); 
                        $address         = get_field('address');            

                        $phone         = get_field('phone');            

                        $email            = get_field('email');            
                        $website          = get_field('website');         
                        ?>

                        <!-- Section Title -->
                        <div class="section-title">
                            <h2><?php the_title();; ?></h2>
                            <p><?php the_content(); ?></p>
                        </div>

                        <!-- Contact Info -->
                        <div class="cs-text">
                            <div class="ct-address">
                                <span>Address:</span>
                                <p><?php echo esc_html($address); ?></p>
                            </div>
                            <ul>
                                <li>
                                    <span>Phone:</span>
                                    <?php echo esc_html($phone) ?>
                                </li>
                                <li>
                                    <span>Email:</span>
                                    <?php echo $email ? esc_html($email) : 'No email provided'; ?>
                                </li>
                            </ul>
                            <div class="ct-links">
                                <span>Website:</span>
                                <?php 
                                if($website) {
                                    echo '<p><a href="'.esc_url($website).'" target="_blank">'.esc_html($website).'</a></p>';
                                } else {
                                    echo '<p>No website provided</p>';
                                }
                                ?>
                            </div>
                            <div class="date">
                                <?php echo get_the_date('d M, Y'); ?>
                            </div>
                        </div>

                    <?php
                    endwhile;
                    wp_reset_postdata();
                else :
                    echo '<p>No contact information found.</p>';
                endif;
                ?>

            </div> <!-- End Contact Info Column -->

            <!-- Map Column -->
            <div class="col-lg-6">
                <div class="cs-map">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d52901.38789495531!2d-118.19465514866786!3d34.03523211493029!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x80c2cf71ad83ff9f%3A0x518b28657f4543b7!2sEast%20Los%20Angeles%2C%20CA%2C%20USA!5e0!3m2!1sen!2sbd!4v1579763856144!5m2!1sen!2sbd"
                        height="400" style="border:0;" allowfullscreen="">
                    </iframe>
                </div>
            </div> <!-- End Map Column -->

        </div> <!-- End Row -->
    </div> <!-- End Container -->
</section>

    <!-- Contact Section End -->
<?php get_footer();?>