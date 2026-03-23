<?php
	/*
	Template Name: catalog
	Template Post Type: page
	*/
?>

<?php
$args = array(
	'posts_per_page' => 5,
	'orderby' => 'comment_count'
);
$q = new WP_Query( $args );
$currentPage = (get_query_var("paged")) ? get_query_var("paged") : 1;
	$args = array(
		'posts_per_page' => 20,
		"paged"          => $currentPage,
	);
	$query = new WP_Query( $args );
?>

<?php get_header();?>

<div class="page__container container">
	<?php include ('parts/navigation.php') ?>
	<main class="page__main product-page">
		<div class="product-page__container container">
			<a class="page__backlink" id="back-page">Вернуться</a>
			<section class="page__head page-head">
				<h2 class="page-head__title"><?php the_title(); ?></h2>
				<p class="page-head__subtitle"><?php echo get_post_meta($post->ID, 'subtitle', true); ?></p>
			</section>
			<section class="product-page__products products--category">
				<h2 class="visually-hidden">Список продукции</h2>

				<ul class="products__list products__list--category">
					<?php if ($query->have_posts()) : ?>
						<?php while ($query->have_posts() ) : $query->the_post(); ?>
							<li class="products__item product product--category">
                <div class="product__image">
                  <img src="<?php the_post_thumbnail_url() ?>" alt="product">
                </div>
								<h3 class="product__title"><?php the_title(); ?></h3>
								<a class="product__btn btn btn--primary" href="<?php the_permalink(); ?>">Подробнее о товаре</a>
							</li>
						<?php endwhile; ?>
					<?php endif; ?>
				</ul>
			</section>
		</div>

    <!-- НЕ СТИЛИЗОВАНО -->
    <section class="page__paginate paginate">
      <h2 class="visually-hidden">Пагинация</h2>
		  <?php echo paginate_links([
			"base"      => str_replace(999999999, "%#%", get_pagenum_link(999999999)),
			"format"    => "",
			"current"   => max(1, $currentPage),
			"total"     => $query->max_num_pages,
			'mid_size' => 1,
			'end_size' => 1,
			'prev_next' => true,
			'prev_text' => __(
				'<svg viewBox="0 0 24 24" width="35" height="35" aria-hidden="true" focusable="false">
              <use xlink:href="#ico-arrow" x="0" y="0"></use>
            </svg>'),
			'next_text' => __(
				'<svg viewBox="0 0 24 24" width="35" height="35" aria-hidden="true" focusable="false">
              <use xlink:href="#ico-arrow" x="0" y="0"></use>
            </svg>'),
		]); ?>
    </section>
	</main>
</div>

<?php get_footer();?>
