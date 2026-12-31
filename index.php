<?php get_header(); ?>
<main class="wrap posts">
  <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
    <article <?php post_class(); ?>>
      <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
      <?php is_singular() ? the_content() : the_excerpt(); ?>
    </article>
  <?php endwhile; else : ?>
    <p>Koi recipe nahi mili. Dusra naam search karein.</p>
  <?php endif; ?>
</main>
<?php get_footer(); ?>
