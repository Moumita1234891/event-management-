<?php get_header(); ?>

<style>
    .event-container {
        max-width: 1100px;
        margin: 30px auto;
        padding: 15px;
    }

    .event-container h1 {
        text-align: center;
        font-size: 28px;
        margin-bottom: 30px;
        color: #333;
    }

    .event-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr); 
        gap: 20px; 
    }

    .event-item {
        background: #f9f9f9;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        transition: 0.3s;
        text-align: center;
    }

    .event-item:hover {
        background: #f2f2f2;
        transform: translateY(-3px);
    }

    .event-item img {
        max-width: 100%;
        height: 200px;
        border-radius: 8px;
        margin-bottom: 15px;
    }

    .event-item h2 {
        margin: 0 0 10px 0;
        font-size: 20px;
    }

    .event-item h2 a {
        text-decoration: none;
        color: #0073aa;
        transition: 0.3s;
    }

    .event-item h2 a:hover {
        color: #005177;
    }

    .event-item p {
        color: #555;
        line-height: 1.6;
    }

    /* Mobile responsive */
    @media (max-width: 768px) {
        .event-grid {
            grid-template-columns: repeat(2, 1fr); 
        }
    }

    @media (max-width: 500px) {
        .event-grid {
            grid-template-columns: 1fr; 
        }
    }
</style>

<div class="event-container">
    <h1>Latest Events</h1>
    <div class="event-grid">
        <?php
        $args = array(
            'post_type'      => array('events', 'venues'), 
            'posts_per_page' => 6 
        );
        $all_posts = new WP_Query($args);

        if ( $all_posts->have_posts() ) :
            while ( $all_posts->have_posts() ) : $all_posts->the_post(); ?>
                
                <div class="event-item">
                    <?php if ( has_post_thumbnail() ) { ?>
    <a href="<?php the_permalink(); ?>">
        <?php the_post_thumbnail(); ?>
    </a>
<?php } ?>

                    
                    <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                    <?php the_excerpt(); ?>
                </div>

            <?php endwhile;
            wp_reset_postdata();
        else :
            echo '<p>No events or venues found.</p>';
        endif;
        ?>
    </div>
</div>

<?php get_footer(); ?>
