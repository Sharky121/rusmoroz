<?php
  /*
  Template Name: single
  Template Post Type: post, page, product
  */
?>

<?php get_header(); ?>

<div class="page__container container">
	<?php include ('parts/navigation.php') ?>
  <main class="page__main product-page">
    <div class="product-page__container container">
      <a class="page__backlink" id="back-page">Вернуться</a>
      <section class="page__head page-head">
        <h2 class="page-head__title"><?php the_title(); ?></h2>
        <p class="page-head__subtitle"><?php echo get_post_meta($post->ID, 'subtitle', true); ?></p>
      </section>
      <section class="product-page__products products">
        <h2 class="visually-hidden">Список продукции</h2>
	      <?php while(have_posts()): the_post(); ?>
		      <?php the_content(); ?>
	      <?php endwhile; ?>
      </section>
    </div>
  </main>
</div>

<?php get_footer();?>
