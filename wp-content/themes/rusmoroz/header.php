<!DOCTYPE html>
<html lang="ru">
<head>
  <title>Русский мороз</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, user-scalable=no">
  <meta name="format-detection" content="telephone=no">
  <meta name="blog-info" content="<?php bloginfo('template_url'); ?>">
  <link rel="stylesheet" href="<?php echo get_stylesheet_uri() ?>"/>
	<?php wp_head() ?>
</head>

<body class="page">
  <header class="page__header page-header">
    <div class="page-header__container container">
      <nav class="page-header__site-nav site-nav">
        <button class="site-nav__hamburger hamburger-menu" id="hamburger-menu">
          <div class="hamburger-menu__ico">
            <span class="hamburger-menu__line"></span>
          </div>
          <span class="hamburger-menu__text">Меню</span>
        </button>
        <a class="site-nav__logo logo" href="/">
          <img class="logo__img" src="<?php bloginfo('template_url'); ?>/public/images/logo.png" width="184" height="75" alt="Логотип Русмороз">
        </a>

        <div class="site-nav__menu site-menu" data-menu="site-menu">
          <div class="site-menu__wrapper">
            <button class="site-menu__close-menu" id="close-mobile-nav">Закрыть</button>
            <ul class="site-menu__list">
              <li class="site-menu__item">
                <a class="site-menu__link" href="/about">О компании</a>
              </li>
              <li class="site-menu__item">
                <a class="site-menu__link" href="/catalog">Каталог продукции</a>
              </li>
              <li class="site-menu__item">
                <a class="site-menu__link" href="/partners">Партнёрам</a>
              </li>
              <li class="site-menu__item">
                <a class="site-menu__link" href="/contacts">Контакты</a>
              </li>
            </ul>
            <a class="site-menu__address" href="">390029, г. Рязань, ул. Весенняя, 1А</a>
          </div>
        </div>

        <div class="site-nav__contacts header-contacts">
          <a class="header-contacts__phone" href="tel:+74912926536">
            <svg viewBox="0 0 1200 1200" width="34" height="34" aria-hidden="true" focusable="false">
              <use xlink:href="#ico-phone" x="0" y="0"></use>
            </svg>
            <span>+7 (4912) <b>92-65-36</b></span>
          </a>
          <a class="header-contacts__address" href="">г. Рязань, ул. Весенняя, 1А</a>
        </div>
      </nav>
    </div>
  </header>
