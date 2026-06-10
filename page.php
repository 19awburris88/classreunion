<?php get_header(); ?>
<main style="padding-top:var(--nav-height)">
  <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
    <div class="page-header">
      <h1><?php the_title(); ?></h1>
      <div class="red-line"></div>
    </div>
    <div class="section">
      <?php the_content(); ?>
    </div>
  <?php endwhile; endif; ?>
</main>
<?php get_footer(); ?>
