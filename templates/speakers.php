<?php
//Template Name:speakers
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
                        <h2>Feature Speakers</h2>
                        <div class="bt-option">
                            <a href="#">Home</a>
                            <span>Our Speakers</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Breadcrumb Section End -->

    <!-- Speaker Section Begin -->
 <section class="speaker-section spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <div class="section-title">
                    <h2>Who’s speaking</h2>
                    <p>These are our communicators, you can see each person’s information</p>
                </div>
            </div>
        </div>

        <div class="row">
            <?php
            $args = array(
                'post_type'      => 'gallary',
                'posts_per_page' => 6,
                'order'          => 'DESC'
            );
            $team_query = new WP_Query($args);

            if ($team_query->have_posts()) :
                while ($team_query->have_posts()) : $team_query->the_post();
                    $image = get_the_post_thumbnail_url(get_the_ID(), 'large');
                    $permalink = get_permalink(get_the_ID());
            ?>
                <div class="col-sm-6">
                    <div class="speaker-item">
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="si-pic">
                                    <a href="<?php echo esc_url($permalink); ?>">
                                        <?php if($image): ?>
                                            <img src="<?php echo esc_url($image); ?>" alt="<?php the_title(); ?>">
                                        <?php endif; ?>
                                    </a>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="si-text">
                                    <div class="si-title">
                                        <h4>
                                            <a href="<?php echo esc_url($permalink); ?>">
                                                <?php the_title(); ?>
                                            </a>
                                        </h4>
                                        <span>Speaker</span>
                                    </div>
                                    <div class="si-social">
                                        <a href="#"><i class="fa fa-facebook"></i></a>
                                        <a href="#"><i class="fa fa-twitter"></i></a>
                                        <a href="#"><i class="fa fa-google-plus"></i></a>
                                    </div>
                                    <p><?php the_content(); ?></p>
                                </div>
                            </div>
                        </div>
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

        <div class="load-more text-center">
            <a href="#" class="primary-btn">Load More</a>
        </div>
    </div>
</section>

    <!-- Newslatter Section End -->

    <!-- Contact Section Begin -->
    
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
<?php
get_footer();
?>