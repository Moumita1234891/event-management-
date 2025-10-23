<?php get_header(); ?>

<section class="single-venue-page spad">
    <div class="container">
        <?php
        if(have_posts()) :
            while(have_posts()) : the_post();
                $image = get_the_post_thumbnail_url(get_the_ID(), 'large');
                $location = get_post_meta(get_the_ID(), 'venue_location', true);
                $capacity = get_post_meta(get_the_ID(), 'venue_capacity', true);
        ?>
        <div class="row">
            <div class="col-lg-6 mb-4">
                <?php if($image): ?>
                    <img src="<?php echo esc_url($image); ?>" alt="<?php the_title(); ?>" class="img-fluid rounded shadow">
                <?php endif; ?>
            </div>

            <div class="col-lg-6">
                <h1 class="mb-3"><?php the_title(); ?></h1>
                <?php if($location): ?>
                    <p><strong>Location:</strong> <?php echo esc_html($location); ?></p>
                <?php endif; ?>
                <?php if($capacity): ?>
                    <p><strong>Capacity:</strong> <?php echo esc_html($capacity); ?> people</p>
                <?php endif; ?>
                
                <div class="venue-content mt-4">
                    <?php the_content(); ?>
                </div>

                <div class="mt-4">
                    <h5>Share This Venue:</h5>
                    <div class="mi-social-inner d-flex gap-3 mt-2">
                        <a href="#" class="social-btn facebook"><i class="fa fa-facebook-f"></i></a>
                        <a href="#" class="social-btn instagram"><i class="fa fa-instagram"></i></a>
                        <a href="#" class="social-btn twitter"><i class="fa fa-twitter"></i></a>
                        <!-- <a href="#" class="social-btn linkedin"><i class="fa fa-linkedin-in"></i></a> -->
                    </div>
                </div>
            </div>
        </div>

        <?php if(get_post_gallery(get_the_ID())): ?>
            <div class="venue-gallery mt-5">
                <h4>Gallery</h4>
                <?php echo get_post_gallery(get_the_ID(), false); ?>
            </div>
        <?php endif; ?>

        <?php
            endwhile;
        endif;
        ?>
    </div>
</section>

<style>
.single-venue-page h1 {
    font-size: 2.5rem;
    font-weight: 700;
}
.single-venue-page .venue-content p {
    font-size: 1.1rem;
    line-height: 1.8;
}

/* Social Buttons Styling */
.mi-social-inner {
    display: flex;
}
.social-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 45px;
    height: 45px;
    border-radius: 50%;
    color: #fff;
    font-size: 18px;
    transition: all 0.3s ease;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}
.social-btn.facebook { background: #3b5998; }
.social-btn.instagram { background: #e1306c; }
.social-btn.twitter { background: #1da1f2; }
.social-btn.linkedin { background: #0077b5; }

.social-btn:hover {
    transform: translateY(-4px) scale(1.1);
    box-shadow: 0 6px 12px rgba(0,0,0,0.2);
    text-decoration: none;
}

/* Gallery Images */
.venue-gallery img {
    max-width: 100%;
    border-radius: 8px;
    margin-bottom: 15px;
}
.single-venue-img {
    width: 100%;       
    max-width: 600px;  
    height: auto;      
}
.col-lg-6.mb-4 img {
    width: 100%;
    height: auto;
}

</style>

<?php get_footer(); ?>
