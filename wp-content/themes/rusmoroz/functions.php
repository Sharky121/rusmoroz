<?php

  remove_action( 'wp_head', 'wp_generator' );
  remove_action('wp_head','wlwmanifest_link');
  remove_action('wp_head','rsd_link');
  remove_action('wp_head','feed_links_extra', 3);
  remove_action('wp_head', 'wp_resource_hints', 2 );
  remove_action('wp_head', 'rest_output_link_wp_head', 10);
  remove_action('wp_head', 'print_emoji_detection_script', 7);
  remove_action('wp_print_styles', 'print_emoji_styles');
  remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
  remove_action( 'wp_head', 'wp_oembed_add_host_js' );

  function webapptiv_remove_block_library_css() {
    wp_dequeue_style( 'wp-block-library' );
  }

  function register_styles() {
    wp_enqueue_style( 'custom_style', get_stylesheet_directory_uri() . '/public/main.css' );
  }

  function add_custom_scripts() {
	wp_enqueue_script('yandex-map', 'https://api-maps.yandex.ru/2.1/?apikey=1698e7be-37fc-4195-ab91-0522406d0335&lang=ru_RU', false, null, true);
    wp_enqueue_script('custom_script', get_stylesheet_directory_uri() . '/public/bundle.js', false, null, true);
  }

  add_action('wp_enqueue_scripts', 'webapptiv_remove_block_library_css');
  add_filter('show_admin_bar', '__return_false');

  add_action('wp_enqueue_scripts', 'register_styles', 25);
  add_action('wp_enqueue_scripts', 'add_custom_scripts', 25);

add_theme_support( 'post-thumbnails', array( 'post' ) );

if (function_exists('acf_add_local_field_group')):
	acf_add_local_field_group(array(
		'key' => 'group_635dbafe28830',
		'title' => 'Миниатюры рубрик',
		'fields' => array(
			array(
				'key' => 'field_635dbb610157b',
				'label' => 'cat-image',
				'name' => 'cat-image',
				'aria-label' => '',
				'type' => 'image',
				'instructions' => '',
				'required' => 0,
				'conditional_logic' => 0,
				'wrapper' => array(
					'width' => '',
					'class' => '',
					'id' => '',
				),
				'return_format' => 'array',
				'library' => 'all',
				'min_width' => '',
				'min_height' => '',
				'min_size' => '',
				'max_width' => '',
				'max_height' => '',
				'max_size' => '',
				'mime_types' => '',
				'preview_size' => 'medium',
			),
		),
		'location' => array(
			array(
				array(
					'param' => 'taxonomy',
					'operator' => '==',
					'value' => 'category',
				),
			),
		),
		'menu_order' => 0,
		'position' => 'normal',
		'style' => 'default',
		'label_placement' => 'top',
		'instruction_placement' => 'label',
		'hide_on_screen' => '',
		'active' => true,
		'description' => '',
		'show_in_rest' => 0,
	));
endif;
