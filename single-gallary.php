
<?php get_header(); ?>

<section class="single-speaker-page spad">
    <div class="container">
        <?php
        if (have_posts()) :
            while (have_posts()) : the_post();
                $image = get_the_post_thumbnail_url(get_the_ID(), 'large');
        ?>
            <div class="row">
                <div class="col-lg-5">
                    <?php if($image): ?>
                        <img src="<?php echo esc_url($image); ?>" alt="<?php the_title(); ?>" class="img-fluid">
                    <?php endif; ?>
                </div>
                <div class="col-lg-7">
                    <h2><?php the_title(); ?></h2>
                    <span class="position">Speaker</span>
                    <div class="content">
                        <?php the_content(); ?>
                           
                    </div>
                </div>
                
            </div>
        <?php
            endwhile;
        endif;
        ?>
    </div>
</section>

<?php get_footer(); ?>
