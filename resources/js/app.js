import './fonts';
import 'bootstrap-icons/font/bootstrap-icons.css';
import 'bootstrap/js/dist/collapse';

import { initHeader } from './modules/header';
import { initCatalogFilter } from './modules/catalog-filter';
import { initGalleries } from './modules/gallery';
import { initHeroSlider } from './modules/hero-slider';
import { initReveal } from './modules/reveal';
import { initSmoothScroll } from './modules/smooth-scroll';
import { initWhatsappLead } from './modules/whatsapp-lead';

document.addEventListener('DOMContentLoaded', () => {
    initSmoothScroll();
    initHeader();
    initCatalogFilter();
    initGalleries();
    initHeroSlider();
    initReveal();
    initWhatsappLead();
});
