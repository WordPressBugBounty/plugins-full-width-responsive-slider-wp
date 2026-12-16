=== Full Width Slider – Responsive Hero, Banner & Image Slider ===
Contributors: nik00726
Tags: slider, full width slider, hero slider, banner slider, image slider
Requires at least: 6.0
Tested up to: 7.3
Requires PHP: 7.1
Stable tag: 1.2.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Fast full width slider for hero banners and header images. Gutenberg block, captions, swipe and autoplay. No jQuery, built for page speed.

== Description ==

**Full Width Slider** adds a fast, edge-to-edge **hero slider**, **banner slider** or **header image slider** to any page, post or theme template. Pick your images from the Media Library, set a height for desktop, tablet and phone, and drop the **Full Width Slider block** onto the page. It works with any theme, and with the shortcode in Elementor, Divi and other page builders.

**[Live Demo](https://blog.i13websolution.com/live-preview-full-width-slider-plugin/)** | **[Video Tutorial](https://www.youtube.com/watch?v=qnZqQAfV9NA)** | **[Full Width Slider Pro](https://www.i13websolution.com/product/wordpress-full-width-slider-plugin-pro/?utm_source=wordpress.org&utm_medium=readme&utm_campaign=fwrsw)**

https://www.youtube.com/watch?v=qnZqQAfV9NA

= Why Full Width Slider? =

* **Built for page speed.** Your hero slider is usually the largest thing on the page, so it decides how fast your site feels. The Modern engine needs no jQuery, loads the first image straight away with high priority and loads the other slides after the page. Slider heights are set in CSS, so the page never jumps while it loads.
* **Looks right on every screen.** Separate heights for desktop, tablet and phone, smooth touch swipe and arrows that never cover your captions on phones.
* **Ready in two minutes.** Click **Add 3 sample slides** to see the slider on your site straight away, then swap in your own images.
* **Works everywhere.** Gutenberg block with Full width alignment, a shortcode for the classic editor and page builders, and a line of PHP for theme templates. Includes style fixes for the Divi theme and Divi Builder.

= Features =

* **Gutenberg block** with Wide and Full width alignment
* **Shortcode** for the classic editor, Elementor, Divi, other page builders and theme files
* **Fast Modern engine**: no jQuery, first slide loads immediately, other slides load after the page, responsive images (srcset) where available
* **Slide or fade** transitions with adjustable speed and easing
* **Endless loop** in both directions
* **Touch swipe and mouse drag**, with a peek of the next slide while dragging
* **Autoplay** that pauses on hover, on keyboard focus, when the slider is scrolled out of view and when the browser tab is hidden
* **Title and description captions** on each slide
* **Clickable slides**: give any slide a link, optionally opening in a new tab
* **Stylish pager** with an autoplay countdown and a thumbnail preview on hover
* **Optional black stripe transition**
* **Separate heights** for desktop, tablet and phone
* **One-click sample slides**
* **Accessible**: keyboard arrows, labelled buttons, screen-reader slide announcements, respects "reduce motion"
* **Mass Add** many images at once from the Media Library
* Preview the slider in the admin before publishing
* Role capabilities, so you can decide who can manage the slider
* JPG, PNG, GIF and WebP images
* Translation ready
* No third-party ads in your dashboard

= Great for =

* **Homepage hero sliders** with your best photos and a short message
* **Header sliders** at the top of every page through your theme template
* **Banner sliders** for offers, events and announcements
* **WooCommerce shop banners**, landing pages and portfolios

= Upgrade to Full Width Slider Pro =

Need a different hero on every page, or slides that sell? **[Full Width Slider Pro](https://www.i13websolution.com/product/wordpress-full-width-slider-plugin-pro/?utm_source=wordpress.org&utm_medium=readme&utm_campaign=fwrsw)** adds:

* **Unlimited sliders**, each with its own images and settings
* **Call-to-action button** on any slide, with your own text, link and colours
* **Caption design**: 9 positions (each slide can override), boxed, gradient overlay or plain-text styles, text sizes and colours
* **Separate phone image** per slide, so mobile visitors get a crop made for their screen
* **Drag-and-drop slide order**, or random order on every visit
* **Build everything in the block**: create sliders, add, edit, reorder and remove images without leaving the editor
* **Elementor widget** and **Divi 4 and Divi 5 modules**
* **Arrows on phones** setting: bottom corners, middle of the sides, or hidden
* **WordPress Multisite** support
* One-time payment, no yearly fee. Your existing slider is imported automatically.

**[See Full Width Slider Pro](https://www.i13websolution.com/product/wordpress-full-width-slider-plugin-pro/?utm_source=wordpress.org&utm_medium=readme&utm_campaign=fwrsw)**

== Installation ==

1. In your WordPress admin go to **Plugins → Add New**, search for "Full Width Slider" and click **Install Now**, then **Activate**.
2. Go to **Full Width Slider → Manage Images** and click **Add New** or **Mass Add** to choose images, or **Add 3 sample slides** to try it first.
3. Go to **Full Width Slider → Slider Settings** to set heights, transition, autoplay and navigation.
4. Add the slider to a page:
   * **Block editor:** add the **Full Width Slider** block and set its alignment to **Full width**.
   * **Classic editor / page builders:** paste the shortcode `[fwrsw_print_responsive_full_width_slider_wp]`
   * **Theme template (PHP):** add the line below where the slider should appear.

`<?php echo do_shortcode( '[fwrsw_print_responsive_full_width_slider_wp]' ); ?>`

== Frequently Asked Questions ==

= Is Full Width Slider free? =

Yes. The free version gives you one full-featured slider with the fast Modern engine, captions, clickable slides, swipe, autoplay and the Gutenberg block. [Full Width Slider Pro](https://www.i13websolution.com/product/wordpress-full-width-slider-plugin-pro/?utm_source=wordpress.org&utm_medium=readme&utm_campaign=fwrsw) adds unlimited sliders, call-to-action buttons, caption design, phone images and Elementor and Divi modules.

= How do I make the slider go edge to edge? =

In the block editor, select the Full Width Slider block and choose **Full width** in the alignment toolbar. Your theme must support wide and full alignment (most block themes do). With the shortcode, place it in a full-width section or full-width page template of your theme or page builder.

= Does it work with Elementor, Divi and other page builders? =

Yes. Paste the shortcode into a shortcode or text module, ideally in a full-width section. The slider includes style fixes for the Divi theme and Divi Builder. [Full Width Slider Pro](https://www.i13websolution.com/product/wordpress-full-width-slider-plugin-pro/?utm_source=wordpress.org&utm_medium=readme&utm_campaign=fwrsw) adds a native Elementor widget and Divi 4 and Divi 5 modules where you pick the slider from a list.

= Will it slow down my site? =

No. The Modern engine needs no jQuery, loads only the first image straight away and loads the other slides after the page has finished loading. Heights are set in CSS, so the page does not shift while the slider loads.

= Can a slide link to another page? =

Yes. When adding or editing an image, fill in **Slide Link**. Visitors can click anywhere on that slide to go there. Tick **Open in a new tab** if you want. Dragging or swiping the slider never triggers the link by accident.

= Can I add a button to a slide? =

Call-to-action buttons, with your own text, link and colours, are part of [Full Width Slider Pro](https://www.i13websolution.com/product/wordpress-full-width-slider-plugin-pro/?utm_source=wordpress.org&utm_medium=readme&utm_campaign=fwrsw). In the free version you can make the whole slide clickable with a slide link.

= What image size should I use? =

Use wide images of at least 1920px wide (2560px for very large screens). Images are cropped to fill the slider, so keep the important part of the image near the centre.

= What is the difference between the Modern and Legacy engine? =

Modern is the new, faster engine and the default for new installs. Legacy is the original jQuery engine. Sites that updated from version 1.1.x stay on Legacy so nothing changes until you switch in **Slider Settings → Slider Engine**.

= How do I turn off the black stripe transition? =

Set **Show Black Stripe Transition** to **No** in Slider Settings. It works the same in both engines.

= Can I have a different slider on different pages? =

The free version has one slider. [Full Width Slider Pro](https://www.i13websolution.com/product/wordpress-full-width-slider-plugin-pro/?utm_source=wordpress.org&utm_medium=readme&utm_campaign=fwrsw) adds unlimited sliders, each with its own images and settings, and imports your existing slider automatically.

= The slider is lower on the page. Should the first image still load first? =

No. Select the block and turn on **Slider is below the fold** in the block settings. With the shortcode, use `[fwrsw_print_responsive_full_width_slider_wp lazy_first="1"]`.

= Copying the PHP code into my theme gives an "unexpected end" error. =

Make sure the quotes are straight quotes (`'`), not curly quotes (`‘ ’`). Some websites and editors convert them automatically. Copy the code from **Full Width Slider → Preview Slider** in your admin to be safe.

= My changes don't show on the site. =

Clear your caching plugin and any CDN or server cache after updating the plugin or changing settings. On Divi, also clear Divi's static CSS cache (**Divi → Theme Options → Builder → Advanced**).

== Screenshots ==

1. Slider settings
2. Manage images
3. Preview slider
4. Pro version: Manage Sliders
5. Slider on Front-end
6. Pro version: Block Editor SLider manage
7. Pro version: Divi module
8. Pro version: Elementor module

== Changelog ==

= 1.2.2 =

* Security hardening: All admin output is now escaped (esc_html, esc_attr, esc_url, esc_js, esc_textarea), including translated strings, notices, links and the slide edit form.

* Security fix: Resolved an unauthenticated Stored Cross-Site Scripting (XSS) issue.
* Security hardening: Every database query on the slides table now uses $wpdb->prepare() or $wpdb->delete(); search uses esc_like(), and sorting accepts only id, title or date in ascending or descending order.
* Security hardening: All request data is checked with isset() and unslashed before sanitizing; the Mass Add request checks its nonce before reading any input.
* Improved: Image deletion uses wp_delete_file(), remote images are downloaded with wp_safe_remote_get(), and dates use current_time().
* Improved: All scripts and styles have version numbers, so browsers load the latest files after updates.
* Improved: Admin redirects and the plugin-page check no longer use raw $_SERVER values.
* Improved: Text in the slide edit form shows quotes and apostrophes correctly instead of HTML entities.
* Tweak: Function names now use the plugin prefix (fwrsw_).
* Tweak: Translations load automatically from WordPress.org.
* Tweak: Added License header, matched "Requires PHP" (7.1) between the readme and plugin header, tested up to WordPress 7.2.

= 1.2.1 =

* Security fix: Resolved an unauthenticated Stored Cross-Site Scripting (XSS) issue (CVE-2026-136527, reported by Kuba via Wordfence) in the content cleanup filter. The filter now only processes the plugin's own output (signed with a per-request random marker), never touches comment blocks, and no longer decodes HTML entities inside already-escaped markup. All users should update immediately.

= 1.2.0 =

* New: Modern slider engine with no jQuery. The first slide loads immediately with high priority, the other slides load after the page, and responsive images (srcset) are used where available.
* New: Full Width Slider block for the block editor, with Wide and Full alignment.
* New: Endless loop in both directions, smooth touch swipe and mouse drag with snap-back.
* New: Autoplay pauses on hover, on keyboard focus, when off screen and when the browser tab is hidden.
* New: Keyboard navigation, accessible arrows and dots, screen-reader labels and "reduce motion" support.
* New: Per-slide link with optional new tab. Works in both engines; swiping never triggers it by accident.
* New: Redesigned pager with a frosted pill style; with Auto Slide on, the active item fills up as a countdown to the next slide.
* New: Thumbnail preview when hovering the pager, and the black stripe transition, now work with the Modern engine too.
* New: "Add 3 sample slides" button on an empty slider and a short getting-started notice after activation.
* New: Slider Engine setting. New installs use Modern; existing sites stay on Legacy until you switch.
* New: "lazy_first" shortcode option and block setting for sliders placed below the fold.
* Improved: Divi compatibility: captions, pager, arrows, transition easing and the black stripes keep their own look and timing on the Divi theme and Divi Builder.
* Improved: Transition speed and easing can no longer be overridden by theme or page-builder styles (both engines).
* Improved: Slider heights are set in CSS so the page no longer shifts while the slider loads.
* Improved: On phones the arrows sit in the bottom corners next to the pager, so they never cover the caption.
* Improved: Settings page grouped into sections with help text for every option.
* Improved: Black stripe transition is now off by default for new installs.
* Improved: Cleaner admin screens with a new header and menu icon; removed third-party ads, Facebook widget and donate button.
* Improved: Plugin files carry a version, so browsers load the new files after an update instead of a cached copy.
* Fixed: Legacy engine "fade" transition jumped straight to the next slide; it now fades the new slide in.
* Fixed: Mass Add and the single Add Image picker skipped JPG images.
* Fixed: Editing a slide added with Mass Add asked for an image again; saving a slide now keeps its image unless you pick a new one.
* Fixed: Mass Add could fail on MySQL strict mode.
* Fixed: PHP theme code in the readme used curly quotes that caused a PHP error when copied.


= 1.1.11 =

* Added webp image support
* Tested with WordPress 6.8


= 1.1.10 =

* Fixed E_Error – Too few arguments to function


= 1.1.9 =

* Make shortcode compatible with block editor
* Tested with WordPress 6.3


= 1.1.8 =

* Fixed Vulnerability
* Tested with WordPress 6.2


= 1.1.7 =

* Fixed page not refresh after mass images add
* Tested with WordPress 6.1


= 1.1.6 =

* Fixed image not showing in loader of mass image add. 


= 1.1.5 =

* Added Mass images adding functionality 
* Tested with WordPress 5.9


= 1.1.4 =

* Removed jQuery.noConflict()
* Tested with WordPress 5.5


= 1.1.3 =

* Tested with WordPress 5.3
* Fixed default value not set during plugin activation


= 1.1.2 =

* Improve code so that slider continue work when themes jquery in footer.
* Tested upto wordpress 5.2


= 1.1.1 =

* Added wordpress capebilities feature. So that admin can set permissions
* Tested upto wordpress 5.1


= 1.1 =

* Added new option in settings to show/hide black transition in slider
* Improve admin UI
* Tested with latest WordPress 5.0
* Bug fix for auto slide(not consistency in timing)


= 1.0 =

* Stable 1.0 first release


== Upgrade Notice ==

= 1.2.2 =

Security hardening across the admin screens (escaping, prepared queries, input checks). Recommended for all users.

= 1.2.1 =

Security fix for a Stored Cross-Site Scripting issue. Update immediately.

= 1.2.0 =

New fast Modern engine and a Gutenberg block. Existing sliders keep the Legacy look until you switch in Slider Settings. Clear your cache after updating.
