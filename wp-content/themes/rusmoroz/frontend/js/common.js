import { Fancybox } from "@fancyapps/ui";
import Swiper from 'swiper/bundle';
import 'swiper/css/bundle';
import {menuToggleHandler} from './menu-toggle-handler';

const metaBlogInfo = document.querySelector('meta[name="blog-info"]').content;
const hamburgerMenuElement = document.querySelector('#hamburger-menu');
const closeMenuElement = document.querySelector('#close-mobile-nav');
const backLinkElement = document.querySelector('#back-page');
const mapContainerElement = document.querySelector('#map');

const MAP_CENTER = [54.625854, 39.698834];

Fancybox.bind("[data-fancybox]", {});

if (hamburgerMenuElement) {
  hamburgerMenuElement.addEventListener('click', menuToggleHandler);
}

if (closeMenuElement) {
  closeMenuElement.addEventListener('click', menuToggleHandler);
}

if (backLinkElement) {
  backLinkElement.addEventListener('click', (evt) => {
    evt.preventDefault();

    history.back();
  });
}

const mapInit = () => {
  const myMap = new ymaps.Map(mapContainerElement, {
    center: MAP_CENTER,
    zoom: 15,
  });

  const placemark = new ymaps.Placemark(MAP_CENTER, {
    hintContent: 'Русский мороз',
    balloonContent: 'г. Рязань, ул. Весенняя, д. 1А'
  }, {
    iconLayout: 'default#image',
    iconImageHref: `${metaBlogInfo}/public/images/pin.png`,
    iconImageSize: [30, 43],
    iconImageOffset: [-15, -43],
  });

  myMap.geoObjects.add(placemark);
}

if (mapContainerElement) {
  ymaps.ready(mapInit);
}

const swiper = new Swiper(".partners-swiper", {
  slidesPerView: 6,
  spaceBetween: 30,
  loop: true,
  dynamicBullets: true,
  autoplay: {
    delay: 1000,
  },
});
