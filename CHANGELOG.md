Tyche v1.6.5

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

Tyche v1.6.4 (GitHub edition only)

- Add Appearance → Share your site. Administrators can use a private code on the Colorlib form to submit, check or withdraw their site. WordPress sends nothing automatically.

Tyche v1.6.3

- Security: removed the legacy About screen. One of its handlers ran on every request
  without checking permissions, so a logged-out visitor could change which pages the
  site uses as its front page and posts page. Setup now lives only in Appearance >
  Customize > Set up Tyche.
- Fixed shop, category and product pages printing an unmatched closing </main></div>.

Tyche v1.6.2

- Fixed the social links menu showing blank icons. Font Awesome 7 keeps brand icons in
  a separate Brands face, and the menu asked the solid face for Facebook, Twitter,
  YouTube and the rest, which it does not contain.
- Fixed the default share icon, shown for links that are not a known network, missing
  from the bundled icon subset.
- Fixed every icon disappearing when the complete Font Awesome is enabled with the
  tyche_full_fontawesome filter: its webfonts sat one directory away from where its
  stylesheets look for them.
- Fixed the About screen caching a failed WordPress.org plugin lookup for 30 minutes and
  printing PHP warnings until it expired.
- Stopped recommending KB Support, which WordPress.org closed in April 2025 for a
  security issue.

Tyche v1.6.1

- Removed the bundled Epsilon framework (10,113 lines) and the Kirki dependency; the
  customizer now runs on core add_setting/add_control, so the theme needs no plugin.
- Removed Owl Carousel in favour of a dependency-free scroll-snap carousel that honours
  prefers-reduced-motion.
- Added theme.json, block patterns and block styles (hybrid block-theme support).
- Added a native Recommended Actions panel with live-checked setup steps.
- Dropped six stale WooCommerce template overrides frozen at WooCommerce 3.3.
- Fixed the welcome screen loading translations before init (_load_textdomain_just_in_time).
- Fixed the products widget rendering two cart icons.
- Fixed the customizer repeater emitting "Undefined array key" warnings.
- Every theme asset is now versioned with the theme version, so a release actually
  reaches browsers instead of being pinned by a CDN as immutable.

Tyche v1.6.0

- Added - Feature Requests #28

Tyche v1.5.0

- Update from wp chill

Tyche v1.1.2

- https://github.com/ColorlibHQ/tyche/milestone/1?closed=1

Tyche v1.1.1

- Fixed security issue

Tyche v1.1.0

- Fixed Tyche Icons ( https://github.com/puikinsh/tyche/issues/38 )
- Added settings for setting number of columns and products per page ( https://github.com/puikinsh/tyche/issues/39 )
- Added control to disable product zoom on hover ( https://github.com/puikinsh/tyche/issues/40 )
- Added real time update of minicart ( https://github.com/puikinsh/tyche/issues/41 )
- Added option to translate slider text ( https://github.com/puikinsh/tyche/issues/42 )
- Updated WooCommerce files ( https://github.com/puikinsh/tyche/issues/47 )
- Fixed : Hide out of stock products ( https://github.com/puikinsh/tyche/issues/46 )

Tyche v1.0.13

- https://themes.trac.wordpress.org/ticket/47201#comment:4

Tyche v1.0.12

- Added documentation section in customizer
- Fixed a few escapes
- Fixed deprecated Kirki warning (fields should not be added through the customize_register hook)
- Removed epsilon framework as a submodule dependency, added it as a normal library (stripped of what is not used)

Tyche v1.0.11

- Adsense was not initiated

Tyche v1.0.10

- Small issues

Tyche v1.0.8

- Update theme screenshot
- Frontpage now displays the static page if no sidebars are used

Tyche v1.0.7

- Updated welcome screen
- Added a notice in the frontend if user does not have widgets in the content area
- Removed documentation section
- Bug fixes

Tyche v1.0.6

- Bug Fixes

Tyche v1.0.5

- Bug Fixes
- https://themes.trac.wordpress.org/ticket/43404#comment:6

Tyche v1.0.4

- Bug fixes
- https://themes.trac.wordpress.org/ticket/43404#comment:3

Tyche v1.0.2

- Bug fixes ( https://github.com/puikinsh/tyche/pull/7 )
- Update theme screenshot

Tyche v1.0.2

- Bug fixes for mobile environments

Tyche v1.0.1

- Bug fixing found when creating the demo content

Tyche v1.0.0

- Release to w.org for theme review
