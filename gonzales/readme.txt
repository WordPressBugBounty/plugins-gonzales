=== Assets manager, dequeue scripts, dequeue styles for WordPress ===
Tags: dequeue script, dequeue style, pagespeed, speed, unload style, gonzales, assets clean, assets, assets cleanup, page speed optimizer, perfmatters, disable script, disable style, disable jquery, disable jquery-migrate, disable fonts
Contributors: themeisle
Requires at least: 5.6
Tested up to: 7.2
Requires PHP: 7.2
Stable tag: 2.2.6
License: GPLv2

Increase the speed of the pages by disabling unused scripts (.JS) and styles (.CSS). Make your website REACTIVE!

== Description ==
**Assets Manager is no longer under active development. We recommend using [Super Page Cache](https://wordpress.org/plugins/wp-cloudflare-page-cache/) as it includes all Assets Manager features plus powerful caching capabilities.**

In October 2025, Assets Manager was acquired by Super Page Cache. We're retiring Assets Manager in favor of Super Page Cache to ensure users have access to the same asset optimization features they're using now, plus additional caching capabilities for improved performance, compatibility, and a superior user experience.

You should know that, a lot of WordPress plugins developers forget performance when creating plugins. This means that a lot of them load self scripts/styles on every single post and or page of your site. This is not good, because it slows your site down.

That's why we created the WP Asset manager, with it, you can choose which scripts and styles should be loaded on the page, and which ones do not. One example of this would be with the Contact Form 7 plugin. With two clicks you can disable it everywhere except for on your contact page.

THIS PLUGIN’S BENEFITS INCLUDE

Decreases number of HTTP requests loaded (important for faster load)
Reduces the HTML code of the actual page (that’s even better if GZIP compression is enabled)
Makes source code easier to scan in case you’re a developer and want to search for something
Remove possible conflicts between plugins/theme (e.g. 2 JavaScript files that are loading from different plugins and they interfere one with another)
Better performance score if you test your URL on websites such as GTmetrix, PageSpeed Insights, Pingdom Website Speed Test
Google will love your website more as it would be faster and fast page load is nowadays a factor in search ranking
Your server access log files (e.g the Apache ones) will be easier to scan and would take less space on your server

We used some useful functions from plugins <strong>Asset Queue Manager</strong>, <strong>WP Asset CleanUp (Page Speed Optimizer)</strong>, <strong>Clearfy – disable unused features</strong>, <strong>wp disable</strong>, <strong>Disabler</strong>, <strong>Admin Tweaks</strong>

== Translations ==

* English - default, always included
* French - Thank you very much to user (kingteamdunet)
* Russian

If you want to help with the translation, please contact me through this site or through the contacts inside the plugin.

== Installation ==

1. Upload the plugin folder to the `/wp-content/plugins/` directory
2. Activate the plugin through the 'Plugins' menu in WordPress
3. The plugin settings can be accessed via the 'Settings' menu in the administration area (either your site administration for single-site installs).

== Screenshots ==
1. Control panel
2. Assets manager

== Frequently Asked Questions ==

= How to report a security issue? =
 
Plugin security is a core priority for us. If you identify a potential vulnerability, we ask that you disclose it responsibly.

== Changelog ==

#####   Version 2.2.6 (2026-12-17)

- Updated dependencies




#####   Version 2.2.5 (2026-11-16)

- Enhanced security
- Updated dependencies




#####   Version 2.2.4 (2026-10-20)

- Removed the promotional advertisement banners, dashboard widget, and admin notices that relied on a discontinued external service.
- Updated dependencies




#####   Version 2.2.3 (2026-05-25)

- Updated dependencies




#####   Version 2.2.2 (2026-05-15)

- Updated dependencies




#####   Version 2.2.1 (2026-01-13)

- Enhanced security and updated dependencies
- Updated newsletter




####   Version 2.2.0 (2025-10-20)

- Assets Manager was acquired by [Super Page Cache](https://wordpress.org/plugins/wp-cloudflare-page-cache/)
- Were retiring Assets Manager in favor of Super Page Cache to ensure users have access to the same asset optimization features theyre using now, plus additional caching capabilities for improved performance, compatibility, and a superior user experience.


= 2.1.9 (05.12.2024) =
* Added: Compatibility with Wordpress 6.7

= 2.1.8 (21.03.2024) =
* Added: Compatibility with Wordpress 6.5
* Added: Compatibility with php 8.3

= 2.1.7 (21.11.2023) =
* Added: Compatibility with Wordpress 6.4
* Added: Compatibility with php 8.2

= 2.1.6 (22.03.2023) =
* Fixed: Freemius framework conflict
* Added: Compatibility with Wordpress 6.2

= 2.1.4 (27.05.2022) =
* Compatibility with Wordpress 6.0

= 2.1.3 (21.03.2022) =
* Fixed: Compatibility with Disable admin notices plugin

= 2.1.2 (21.03.2022) =
* Compatibility with Wordpress 5.2 - 5.9.x
* Fixed: Minor bug

= 2.1.0 (21.12.2020) =
* Added: Compatibility with Wordpress 5.8
* Fixed: Minor bugs

= 2.0.7 (21.12.2020) =
* Disabled search by options for a single plugin.
* Fixed: duplicate templates and scripts error when rendering html views of Assets manager.

= 2.0.6 (15.12.2020) =
* Added: Subscribe form
* Fixed: Minor bug

= 2.0.5 (12.02.2020) =
* Fixed: Minor bug

= 2.0.4 (10.12.2019) =
* Fixed: Bug "[Warning message when open the Customize](https://wordpress.org/support/topic/warning-message-when-open-the-customize/)".
* Fixed: Conditional logic in the premium plugin didn't work in previous version due an error.
* Added: You can control asset requires. Now if you disabled asset and it required for which other asset, you will get prompt with warning.
* Added: If you click on the "requires" tag, you will be gone to the asset for which require the current asset.

= 2.0.3 (13.11.2019) =
* Fixed: Minor bugs. Comment head of mu plugin determined as main.

= 2.0.2 (13.11.2019) =
* Fixed: Minor bugs. Added an admin notice about great release.

= 2.0.1 (12.10.2019) =
* Fixed: The bug with save mode.
* Fixed: Some conditions (entire website) didn't work. It could be due save mode.
* Fixed: Critical a php error which related "Call to undefined function wp_scripts_get_suffix".

= 2.0.0 (03.10.2019) =
* The interface has become more compact and friendly.
* The speed and productivity of the editor is increased, it loads faster and does not freeze, as it was before.
* Extended conditional logic has been added, now you can create complex conditions for disabling assets.
* An additional mode has appeared to completely disable the plugin (you can disable not only scripts, but also stop executing plugin scripts).
* Known bugs in the previous version are fixed.

= 1.1.0 =
* Added: Compatibility with Wordpress 4.2 - 5.x
* Added: Multisite support
* Fixed: Minor bugs

= 1.0.7 =
* Fixed: Added compatibility with ithemes sync
* Fixed: Minor style fixes

= 1.0.6 =
* Fixed: Fixed a bug when the interface did not open on the frontend.

= 1.0.5 =
Great update:
* We completely changed the interface design. Now it is more convenient for visual inspection of resource files.
* Fixed: All errors that users have reported about
* Added: Multisite support
* Added: New logic disabled scripts and styles
* Added: You can exclude assets from optimizing for Autoptimize and Clearfy plugins.
* Added: You can exclude resource files for which you do not need to remove the query string.
* Added: You can see which plugin the style file belongs to and the js file.
= 1.0.4 =
* Fixed: Update core
* Fixed: Compatibility with others plugin

= 1.0.3 =
* Fixed: Compatibility with Clearfy plugin
* Fixed: The plugin interface did not work and the styles were not loaded due to security settings
* ADDED: Plugin options caching to reduce database queries for 90%. Clearfy became lighter and faster.
* ADDED: Compress and cache the plugin core files, to reduce the load on the admin panel

= 1.0.2 =
* Fixed: Core bugs
* Fixed: Problems with the fonts in the assets manager

= 1.0.0 =
* Plugin release
