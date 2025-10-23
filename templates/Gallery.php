<?php
//Template Name:Gallery
?>
<?php get_header();?>

  <section class="gallery">
    <!-- Replace with your actual images -->
    <div class="gallery-item"><img src="images/img1.jpg" alt="Event 1" /></div>
    <div class="gallery-item"><img src="images/img2.jpg" alt="Event 2" /></div>
    <div class="gallery-item"><img src="images/img3.jpg" alt="Event 3" /></div>
    <div class="gallery-item"><img src="images/img4.jpg" alt="Event 4" /></div>
    <div class="gallery-item"><img src="images/img5.jpg" alt="Event 5" /></div>
    <div class="gallery-item"><img src="images/img6.jpg" alt="Event 6" /></div>
  </section>

  <!-- Lightbox -->
  <div id="lightbox" class="lightbox">
    <span class="close">&times;</span>
    <img class="lightbox-img" src="" alt="Expanded Image" />
  </div>

 
<?php get_footer();?>