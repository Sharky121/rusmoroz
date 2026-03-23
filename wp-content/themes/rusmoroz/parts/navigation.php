<?php
  $cats = get_categories([
	'taxonomy'     => 'category',
	'type'         => 'post',
	'child_of'     => 0,
	'parent'       => 0,
	'orderby'      => 'post_date',
	'order'        => 'ASC',
	'hide_empty'   => 1,
	'hierarchical' => 1,
	'exclude'      => '',
	'include'      => '',
	'number'       => 0,
	'pad_counts'   => false,
]);
?>

<nav class="page__product-aside products-nav">
  <h2 class="visually-hidden">Каталог продукции</h2>
  <p class="products-nav__title">Я ищу продукцию в категории:</p>
  <ul class="products-navs__list">
	  <?php foreach($cats as $cat): ?>
        <li class="products-nav__item">
			<?php if($cat->term_id === 5 || $cat->term_id === 6 || $cat->term_id === 19 || $cat->term_id === 20 || $cat->term_id === 2 || $cat->term_id === 22): ?>
          <a class="products-nav__link" href="/<?php echo $cat->slug ?>/<?php echo $cat->slug ?>"><?php echo $cat->name ?></a>
			<?php else: ?>
          <a class="products-nav__link" href="<?php echo get_category_link($cat->term_id) ?>"><?php echo $cat->name ?></a>
			<?php endif; ?>
        </li>
	  <?php endforeach; ?>
  </ul>
</nav>
