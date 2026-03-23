<?php
  /*
    Template Name: category
  */

  $category = get_queried_object();
  $query = new WP_Query();

  $subcategories = get_terms(array(
    'taxonomy' => 'category',
    'hide_empty' => false,
    'parent' => $category->term_id,
    'order' => 'DESC'
  ) );
?>

<?php get_header();?>

<div class="page__container container">
	<?php include ('parts/navigation.php') ?>
  <main class="page__main product-page">
    <a class="page__backlink" id="back-page">Вернуться</a>
    <!-- MAIN HEADER -->
    <section class="page__head page-head">
      <h2 class="page-head__title"><?php echo $category->name; ?></h2>
      <p class="page-head__subtitle"><?php echo get_post_meta($post->ID, 'subtitle', true); ?></p>
    </section>

    <!-- PRODUCTS -->
    <section class="product-page__products products">
      <ul class="products__list products__list--category">
        <?php foreach($subcategories as $term) { ?>
          <?php $image = get_field('cat-image', $term); ?>
          <li class="products__item product product--category">
	          <?php if ($image): ?>
              <div class="product__image">
                <img src="<?php echo $image['url'] ?>" alt="product">
              </div>
            <?php endif; ?>
            <h3 class="product__title"><?php echo $term->name; ?></h3>
            <a class="product__btn btn btn--primary" href="/<?php echo $term->slug ?>/<?php echo $term->slug ?>">Подробнее о товаре</a>
          </li>
        <?php } ?>
      </ul>
    </section>
  </main>
</div>

<?php get_footer();?>
