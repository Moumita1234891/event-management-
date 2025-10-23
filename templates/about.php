<?php
//Template Name:About Us
?>

<?php
get_header();
?>


    <!-- Breadcrumb Section Begin -->
    <section class="breadcrumb-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="breadcrumb-text">
                        <h2>About Us</h2>
                        <div class="bt-option">
                            <a href="#">Home</a>
                            <span>About</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Breadcrumb Section End -->

    <!-- About Section Begin -->
    <!-- <section class="about-section spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-title">
                        <h2>Something About Us</h2>
                        <p class="f-para">There are several ways people can make money online. From selling products to advertising. In this article I am going to explain the concept of contextual advertising.</p>
                        <p>First I will explain what contextual advertising is. Contextual advertising means the advertising of products on a website according to the content the page is displaying. For example if the content of a website was information on a Ford truck then the advertisements would be for Ford trucks for sale, or Ford servicing etc. It picks up the words on the page and displays ads that are similar to those words. Then when someone either performs an action or clicks on your page you will get paid.</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-6">
                    <div class="about-pic">
                        <img src="<?php echo get_template_directory_uri();?>/assents/img/about-us.jpg" alt="">
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="about-text">
                        <h3>The 2019 Conference</h3>
                        <p>When I first got into the online advertising business, I was looking for the magical combination that would put my website into the top search engine rankings, catapult me to the forefront of the minds or individuals looking to buy my product, and generally make me rich beyond my wildest dreams! After succeeding in the business for this long, I’m able to look back on my old self with this kind of thinking and shake my head. </p>
                        <ul>
                            <li><span class="icon_check"></span> Write On Your Business Card</li>
                            <li><span class="icon_check"></span> Advertising Outdoors</li>
                            <li><span class="icon_check"></span> Effective Advertising Pointers</li>
                            <li><span class="icon_check"></span> Kook 2 Directory Add Url Free</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section> -->



     <section class="home-about-section spad">
        <div class="container">
            <div class="row">
               
                <?php
$args = array(
    'post_type' => 'about',
    'order-by'=>'DESC',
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
    <!-- About Section End -->

    <!-- Team Member Section Begin -->
  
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

    <!-- Story Section Begin -->
     <section class="story-section spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-title">
                    <h2>Our Story</h2>
                </div>
            </div>
        </div>
        <div class="row">
            <?php
            $args = array(
                'post_type' => 'story',
                'posts_per_page' => -1
                
            );
            $story_query = new WP_Query($args);

            if ($story_query->have_posts()) :
                $left = true;
                while ($story_query->have_posts()) : $story_query->the_post();
                    $year = get_post_meta(get_the_ID(), 'year', true);
                    ?>
                    <div class="col-lg-6 <?php echo $left ? 'story-left' : 'story-right'; ?>">
                        <div class="story-item">
                            <h2><?php echo esc_html($year); ?></h2>
                            <div class="si-text">
                                <h4><?php the_title(); ?></h4>
                                <p><?php the_content(); ?></p>
                            </div>
                        </div>
                    </div>
                    <?php
                    $left = !$left; // alternate left/right column
                endwhile;
                wp_reset_postdata();
            else :
                echo '<p>No stories added yet.</p>';
            endif;
            ?>
        </div>
    </div>
</section>

   
    <!-- Story Section End -->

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

    <!-- Testimonial Section Begin -->
    <section class="testimonial-section spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-title">
                        <h2>Testimonials</h2>
                        <p>Our customers are our biggest supporters. What do they think of us?</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="row">
                        <div class="testimonial-slider owl-carousel">
                            <div class="col-lg-6">
                                <div class="testimonial-item">
                                    <div class="ti-author">
                                        <div class="quote-pic">
                                            <img src="<?php echo get_template_directory_uri();?>/assents/img/quote.png" alt="">
                                        </div>
                                        <div class="ta-pic">
                                            <img src="<?php echo get_template_directory_uri();?>/assents/img/testimonial/testimonial-1.jpg" alt="">
                                        </div>
                                        <div class="ta-text">
                                            <h5>Emma Sandoval</h5>
                                            <span>Speaker Manager</span>
                                        </div>
                                    </div>
                                    <p>“First impression is made by logo or its absence. To know the importance of a logo just answer one question: How many big, leading and famous companies don’t have logos?”</p>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="testimonial-item">
                                    <div class="ti-author">
                                        <div class="quote-pic">
                                            <img src="<?php echo get_template_directory_uri();?>/assents/img/quote.png" alt="">
                                        </div>
                                        <div class="ta-pic">
                                            <img src="<?php echo get_template_directory_uri();?>/assents/img/testimonial/testimonial-2.jpg" alt="">
                                        </div>
                                        <div class="ta-text">
                                            <h5>John Smith</h5>
                                            <span>Speaker Manager</span>
                                        </div>
                                    </div>
                                    <p>“There is no denying the fact that the success of an advertisement lies mostly in the headline. The headline should attract the reader and make him read the rest of the advertisement.”</p>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="testimonial-item">
                                    <div class="ti-author">
                                        <div class="quote-pic">
                                            <img src="<?php echo get_template_directory_uri();?>/assents/img/quote.png" alt="">
                                        </div>
                                        <div class="ta-pic">
                                            <img src="<?php echo get_template_directory_uri();?>/assents/img/testimonial/testimonial-2.jpg" alt="">
                                        </div>
                                        <div class="ta-text">
                                            <h5>John Smith</h5>
                                            <span>Speaker Manager</span>
                                        </div>
                                    </div>
                                    <p>“There is no denying the fact that the success of an advertisement lies mostly in the headline. The headline should attract the reader and make him read the rest of the advertisement.”</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Testimonial Section End -->

    <!-- Newslatter Section Begin -->
  


     <section class="newslatter-section about-newslatter">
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
<?php
get_footer();
?>