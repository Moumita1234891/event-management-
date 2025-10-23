<?php
// Custom Post Type: Events
function events() {
    $labels = array(
        'name'  => 'Events',
       );
    $args = array(
        'labels'      => $labels,
        'public'      => true,
        'supports'    => array('title', 'editor', 'thumbnail', 'excerpt','comments') 
      
    );
    register_post_type('events', $args);
}
add_action('init', 'events');

// Custom Post Type: Venues
function venues() {
    $labels = array(
        'name'   => 'Venues',
     
    );
    $args = array(
        'labels'      => $labels,
        'public'      => true,
        'supports'    => array('title', 'editor', 'thumbnail', 'excerpt','comments') 
       
    );
    register_post_type('venues', $args);
}
add_action('init', 'venues');

// Header Footer Menus
function Menus(){
    register_nav_menus(
        array(
            'primary-menu' => 'Top Menu',
            'footer-menu'  => 'Footer Menu'
        )
    );
}
add_action('init','Menus');

// Header Logo
function mytheme_custom_logo_setup() {
    add_theme_support('custom-logo', array(
        'height'      => 100,
        'width'       => 400,
        'flex-height' => true,
        'flex-width'  => true,
    ));
}
add_action('after_setup_theme', 'mytheme_custom_logo_setup');








//for add image in post
add_theme_support('post-thumbnails');




//Custom Post Type: hero_section
function hero_section() {
    $labels = array(
        'name'  => 'hero_section',
       );
    $args = array(
        'labels'      => $labels,
        'public'      => true,
        'supports'    => array('title', 'editor', 'thumbnail', 'excerpt','comments') 
      
    );
    register_post_type('hero_section', $args);
}
add_action('init', 'hero_section');



//Custom Post Type: about
function about() {
    $labels = array(
        'name'  => 'about',
       );
    $args = array(
        'labels'      => $labels,
        'public'      => true,
        'supports'    => array('title', 'editor', 'thumbnail', 'excerpt','comments') 
      
    );
    register_post_type('about', $args);
}
add_action('init', 'about');


//Custom Post Type: gallary
function gallary() {
    $labels = array(
        'name'  => 'gallary',
       );
    $args = array(
        'labels'      => $labels,
        'public'      => true,
        'supports'    => array('title', 'editor', 'thumbnail', 'excerpt','comments') 
      
    );
    register_post_type('gallary', $args);
}
add_action('init', 'gallary');



//Custom Post Type: Schedule
function Schedule() {
    $labels = array(
        'name'  => 'Schedule',
       );
    $args = array(
        'labels'      => $labels,
        'public'      => true,
        'supports'    => array('title', 'editor', 'thumbnail', 'excerpt','comments') 
      
    );
    register_post_type('Schedule', $args);
}
add_action('init', 'Schedule');

//Custom Post Type: ticket
function ticket() {
    $labels = array(
        'name'  => 'ticket',
       );
    $args = array(
        'labels'      => $labels,
        'public'      => true,
        'supports'    => array('title', 'editor', 'thumbnail', 'excerpt','comments') 
      
    );
    register_post_type('ticket', $args);
}
add_action('init', 'ticket');




// Custom Post Type: blog
function blog() {
    $labels = array(
        'name' => 'Blog',
    );

    $args = array(
        'labels'       => $labels,
        'public'       => true,
        'supports'     => array('title', 'editor', 'thumbnail', 'excerpt', 'comments'), // comments included
        'has_archive'  => true,
        'show_in_rest' => true, // Gutenberg support
    );

    register_post_type('blog', $args);
}
add_action('init', 'blog');

// Automatically allow comments for Blog CPT posts
function blog_default_comments( $data , $postarr ) {
    if( $data['post_type'] === 'blog' && $data['post_status'] === 'publish' ) {
        $data['comment_status'] = 'open';
        $data['ping_status']    = 'open';
    }
    return $data;
}
add_filter( 'wp_insert_post_data', 'blog_default_comments', 10, 2 );



//Custom Post Type: contact
function contact() {
    $labels = array(
        'name'  => 'contact',
       );
    $args = array(
        'labels'      => $labels,
        'public'      => true,
        'supports'    => array('title', 'editor', 'thumbnail', 'excerpt','comments') 
      
    );
    register_post_type('contact', $args);
}
add_action('init', 'contact');



// function blog_open_comments_old_posts() {
//     $args = array(
//         'post_type' => 'blog',
//         'post_status' => 'publish',
//         'numberposts' => -1
//     );

//     $posts = get_posts($args);

//     foreach($posts as $post) {
//         if($post->comment_status != 'open'){
//             wp_update_post(array(
//                 'ID' => $post->ID,
//                 'comment_status' => 'open'
//             ));
//         }
//     }
// }
// add_action('init', 'blog_open_comments_old_posts');


//Custom Post Type: story
function story() {
    $labels = array(
        'name'  => 'story',
       );
    $args = array(
        'labels'      => $labels,
        'public'      => true,
        'supports'    => array('title', 'editor', 'thumbnail', 'excerpt','comments') 
      
    );
    register_post_type('story', $args);
}
add_action('init', 'story');

?>
