<?php
/*
	Template Name: page
	Template Post Type: page
*/
?>

<?php get_header(); ?>

<div class="page__container container">
	<?php include ('parts/navigation.php') ?>
	<main class="page__main">
    <a class="page__backlink" id="back-page">Вернуться</a>
		<section class="page__head page-head">
			<h2 class="page-head__title"><?php the_title(); ?></h2>
			<p class="page-head__subtitle"><?php echo get_post_meta($post->ID, 'subtitle', true); ?></p>
		</section>
		<section class="page__raw-content raw-content">
			<h2 class="raw-content__title visually-hidden">Основной контент</h2>
      <?php while(have_posts()): the_post(); ?>
        <?php the_content(); ?>
      <?php endwhile; ?>
		</section>
	</main>
</div>

<?php get_footer();?>
