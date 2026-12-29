=== Tyche ===
Contributors: colorlib
Requires at least: 5.2
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.6.5
License: GNU General Public License v3
License URI: https://www.gnu.org/licenses/gpl-3.0.html
Tags: e-commerce, custom-logo, two-columns, left-sidebar, right-sidebar, custom-header, custom-menu, featured-images, threaded-comments, footer-widgets, sticky-post, theme-options

A classic WooCommerce theme with a front page slider, product carousels and a live mini-cart.

== Description ==

Tyche is a free WooCommerce theme with a full-width slider, product carousels,
category and sale widgets, and a live mini-cart in the header. Shop, product,
cart, checkout and account pages use WooCommerce templates.

Use the WordPress Customizer to configure the theme without a companion plugin.
Tyche supports the block editor through theme.json, block patterns and custom
block styles. Its fonts and icons are hosted locally, and the carousel respects
the visitor’s reduced motion preferences.

Free for personal and commercial use under the GPL.

== Upgrading from an earlier version ==

Before upgrading, back up your files and database and check any child theme
integrations with Owl Carousel, Epsilon, Kirki or custom WooCommerce templates.
The theme keeps your existing settings. To use the newer GitHub spacing, product
cards and typography, enable “Use updated storefront styles” under Appearance
→ Customize → Theme Options → General. This also applies to 1.6.x installations
that previously loaded those styles automatically.

Child themes can still register simple color rules and text repeaters. The
carousel supports basic navigation on Tyche's own sliders. Copies of the old
slider template, direct Epsilon calls and custom Owl Carousel extensions may
need changes. Test them on a copy of the site before updating the parent.

== Privacy ==

Fonts and icons are hosted locally. If you enable the advertising banner and
supply an ad slot, the ad loader contacts Google to display your ads.

== Translation ==
Theme can be translated directly on https://translate.wordpress.org/projects/wp-themes/tyche without relying on the .po file. All the translatable strings are pulled automatically. For more info please check this link https://make.wordpress.org/polyglots/handbook/tools/glotpress-translate-wordpress-org/

== License ==

Tyche WordPress theme, Copyright (C) 2017 Colorlib.
Tyche is distributed under the GNU General Public License v3. See LICENSE.
The bundled resources below retain their respective copyrights and licenses.

== Resources ==

= Theme code and templates =

* Underscores starter theme, including the skip link script, adapted for Tyche. Copyright 2012–2020 Automattic, Inc. GPL v2 or later. https://github.com/Automattic/_s
* WooCommerce templates, adapted for Tyche. Copyright WooThemes, Automattic and WooCommerce contributors. GPL v3. https://github.com/woocommerce/woocommerce/tree/trunk/plugins/woocommerce/templates
* TGM Plugin Activation 2.6.1, WordPress.org theme edition. Copyright 2011 Thomas Griffin. GPL v2 or later. https://tgmpluginactivation.com/
* Bootstrap navigation walker, adapted for Tyche. Copyright Edward McIntyre. GPL v2 or later. https://github.com/wp-bootstrap/wp-bootstrap-navwalker/tree/2.0.4
* Muscle Core breadcrumbs by Cristian Raiber, adapted for Tyche. Copyright Macho Themes. Distributed in Tyche under GPL v3. https://github.com/ColorlibHQ/tyche/blob/445f43200bf3ef95c993519e4b19a150ae6f74b5/inc/components/breadcrumbs/class-tyche-breadcrumbs.php

= Styles and scripts =

* Bootstrap 3.3.4 styles, adapted for Tyche. Copyright 2011–2015 Twitter, Inc. MIT. https://github.com/twbs/bootstrap/tree/v3.3.4
* Normalize.css, adapted for Tyche. Copyright Nicolas Gallagher and Jonathan Neal. MIT. https://github.com/necolas/normalize.css
* jQuery Zoom 1.7.20. Copyright 2015 Jack Moore. MIT. https://github.com/jackmoore/zoom
* jQuery SCSS Menu. Copyright Matheus Gomes. MIT. https://github.com/eumatheusgomes/menu
* AdSense Loader. Copyright Osvaldas Valutis. MIT. https://osvaldas.info/lazy-loading-responsive-adsense-ads/

= Fonts and icons =

* Karla. Copyright 2019 The Karla Project Authors. SIL Open Font License 1.1. https://github.com/googlefonts/karla
* Font Awesome Free 7.3.1. Copyright 2026 Fonticons, Inc. CSS under MIT, webfonts under SIL Open Font License 1.1. https://github.com/FortAwesome/Font-Awesome/tree/7.3.1

Tyche combines the upstream styles with the version 4 compatibility rules.
The modified font subsets are named Tyche Icons and Tyche Brands. They use
the same SIL Open Font License 1.1 as the original fonts. Additional glyphs
can load from the complete local fonts. The source repository includes the
rebuild instructions in .github/build-icon-subset.py.

The full MIT and SIL Open Font License 1.1 terms for the resources above
are included in assets/vendors/fontawesome7/LICENSE.txt.

= Images =

* The logo, layout illustrations, image placeholders, product placeholder and screenshot composition are by Colorlib. GPL v3. https://github.com/ColorlibHQ/tyche
* The banner and hero images are also used in screenshot.png. The photos listed below are available under CC0. https://pxhere.com/en/license
* assets/images/banner.jpg — https://pxhere.com/en/photo/849323
* assets/images/hero.jpg — https://pxhere.com/en/photo/761299
* Additional screenshot photo — https://pxhere.com/en/photo/609722
* Additional screenshot photo — https://pxhere.com/en/photo/1634252
* Additional screenshot photo — https://pxhere.com/en/photo/708775
* Additional screenshot photo — https://pxhere.com/en/photo/639769

== Changelog ==

= 1.6.5 =
* Let the visible, translated coupon link text name the classic checkout button for screen readers and speech control.
* Fix keyboard focus on the skip link, label the quantity buttons, respect product quantity limits and improve menu, breadcrumb and sorting contrast.
* Keep the Place order button within the checkout panel on small screens and improve payment text contrast.
* Reuse the same local Karla font file for regular and bold text.
* Preserve child theme color settings and text repeaters. Keep the original slider script handles and navigation events available to child themes.
* Keep the optional Colorlib Showcase submission screen separate from the WordPress.org theme.
* Keep the classic storefront appearance by default. The updated spacing, buttons, product cards and typography can be previewed in the Customizer.
* Keep slider images stored as URLs or attachment IDs, honor hidden search fields and avoid adding a demo hero to unconfigured sites without Kirki.
* Respect WooCommerce registration, image sizes and catalog visibility. Preserve child color schemes and asset dependencies.
* Bring the native Customizer, locally hosted fonts and icons, accessible carousels, block editor support and current WooCommerce templates to the directory edition.

= 1.6.3 =
* Security: removed the legacy About screen, one of whose handlers let a logged-out visitor change the front page and posts page settings. Setup now lives in Appearance > Customize > Set up Tyche
* Fixed shop, category and product pages printing an unmatched closing </main></div>

= 1.6.2 =
* Fixed the social links menu showing blank icons: brand icons such as Facebook, Twitter and YouTube were being drawn from the solid icon font, which does not contain them
* Fixed the default share icon, shown for links that are not a known network, missing from the bundled icon subset
* Fixed every icon disappearing when the complete Font Awesome is enabled with the tyche_full_fontawesome filter
* Fixed the About screen caching a failed WordPress.org plugin lookup for 30 minutes and printing PHP warnings until it expired
* Stopped recommending KB Support, which WordPress.org closed for a security issue

= 1.6.1 =
* Removed the bundled Epsilon framework and the Kirki dependency; the customizer now runs on core WordPress APIs, so the theme needs no plugins
* Removed the colour-coded categories option, which came with the Epsilon framework
* Replaced Owl Carousel with a dependency-free carousel that honours prefers-reduced-motion
* Added theme.json, block patterns and block styles for the block editor
* Added a native Recommended Actions panel with live-checked setup steps
* Dropped six WooCommerce template overrides that were frozen at WooCommerce 3.3
* Self-hosted the webfonts and updated to Font Awesome 7
* Fixed the welcome screen loading translations before init
* Fixed the products widget rendering two cart icons
* Fixed slider and banner images stored as URLs not rendering after upgrade
* Versioned every theme asset with the theme version so updates reach browsers

= 1.6.0 =
* Feature requests #28

= 1.5.0 =
* Maintenance update

= 1.1.2 =
* See the milestone on GitHub: https://github.com/ColorlibHQ/tyche/milestone/1?closed=1

= 1.1.1 =
* Fixed security issue

= 1.1.0 =
* Fixed Tyche icons
* Added settings for number of columns and products per page
* Added control to disable product zoom on hover
* Added real time update of minicart
* Added option to translate slider text
* Updated WooCommerce files
* Fixed: hide out of stock products
