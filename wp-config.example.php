<?php
/**
 * Пример конфигурации. На хостинге: скопируйте в wp-config.php и задайте DB_* в блоке else.
 * В Docker переменные WORDPRESS_DB_* и WORDPRESS_URL задаются в docker/docker-compose.yml.
 * Файл wp-config.php с паролями в репозиторий не коммитится.
 *
 * @package WordPress
 */

// ** Параметры базы данных ** //
// В Docker переменные WORDPRESS_DB_* задаются в docker/docker-compose.yml.
if ( getenv( 'WORDPRESS_DB_NAME' ) ) {
	define( 'DB_NAME', getenv( 'WORDPRESS_DB_NAME' ) );
	define( 'DB_USER', getenv( 'WORDPRESS_DB_USER' ) );
	define( 'DB_PASSWORD', getenv( 'WORDPRESS_DB_PASSWORD' ) !== false ? getenv( 'WORDPRESS_DB_PASSWORD' ) : '' );
	define( 'DB_HOST', getenv( 'WORDPRESS_DB_HOST' ) );
} else {
	define( 'DB_NAME', 'p500271_rusmoroz' );
	define( 'DB_USER', 'p500271_rusmoroz' );
	define( 'DB_PASSWORD', 'CHANGE_ME' );
	define( 'DB_HOST', 'p500271.mysql.ihc.ru' );
}

define( 'DB_CHARSET', 'utf8' );
define( 'DB_COLLATE', '' );

define( 'AUTH_KEY',         'впишите сюда уникальную фразу' );
define( 'SECURE_AUTH_KEY',  'впишите сюда уникальную фразу' );
define( 'LOGGED_IN_KEY',    'впишите сюда уникальную фразу' );
define( 'NONCE_KEY',        'впишите сюда уникальную фразу' );
define( 'AUTH_SALT',        'впишите сюда уникальную фразу' );
define( 'SECURE_AUTH_SALT', 'впишите сюда уникальную фразу' );
define( 'LOGGED_IN_SALT',   'впишите сюда уникальную фразу' );
define( 'NONCE_SALT',       'впишите сюда уникальную фразу' );

$table_prefix = 'wp_rusmoroz';

define( 'WP_DEBUG', false );

if ( getenv( 'WORDPRESS_URL' ) ) {
	define( 'WP_HOME', getenv( 'WORDPRESS_URL' ) );
	define( 'WP_SITEURL', getenv( 'WORDPRESS_URL' ) );
}

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

require_once ABSPATH . 'wp-settings.php';
define( 'FS_METHOD', 'direct' );
