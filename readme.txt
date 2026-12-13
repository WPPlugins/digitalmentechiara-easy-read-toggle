=== DigitalmenteChiara Easy Read Toggle ===
Contributors: digitalmentechiara
Donate link: https://ko-fi.com/digitalmentechiara
Tags: accessibility, easy read, easy to read, elementor, oxygen
Requires at least: 5.8
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 2.4.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

An accessible toggle that swaps the standard article for an Easy-to-Read version.

== Description ==

Below each post's editor, the plugin adds a section where you write the Easy Read version (headings and paragraphs).

On the frontend, an accessible toggle (role="switch", keyboard operable) appears below the article: turning it on replaces the standard text with the Easy Read version.

Compatibility:

* Automatic on any theme/builder that calls `the_content` (classic themes, Elementor's "Post Content" widget, Oxygen's "Content" element).
* For builders or layouts that don't route through `the_content`, use the `[easy_read_toggle]` shortcode or the "DigitalmenteChiara Easy Read Toggle" Elementor widget.

The plugin is free. If you find it useful, you can support my work with a coffee: https://ko-fi.com/digitalmentechiara

Elementor and Oxygen are trademarks of their respective owners. This plugin is not affiliated with or endorsed by either.

== Installation ==

1. Upload the plugin files to `/wp-content/plugins/easy-read-toggle`, or install directly through the WordPress plugins screen.
2. Activate the plugin through the 'Plugins' screen in WordPress.
3. A welcome screen explains where to find everything; from there go to Settings > DigitalmenteChiara Easy Read Toggle — pick which post types should get the feature.
4. Edit a post of that type: below the normal content editor you'll find an "Easy Read" box. Write the Easy-to-Read version there.
5. Publish/update the post. The toggle appears automatically on the frontend; if your builder doesn't render `the_content`, use the `[easy_read_toggle]` shortcode or the Elementor widget instead.

== Frequently Asked Questions ==

= Does this work with Elementor and Oxygen? =

Yes. It's automatic wherever your theme/builder renders the normal post content (Elementor's "Post Content" widget, Oxygen's "Content" element, classic themes). For layouts that don't route through it, use the `[easy_read_toggle]` shortcode or the Elementor widget.

= Is the Easy Read text indexed by search engines? =

No. The page HTML only contains the standard article. The Easy Read text is fetched when a reader turns the toggle on, from an endpoint that answers with `X-Robots-Tag: noindex, nofollow`. This needs JavaScript, like the toggle itself.

= What happens if I enable it on a post but don't write the Easy Read text yet? =

A "coming soon" notice is shown instead of the toggle, so readers know a simpler version is on the way.

== Settings ==

Settings > DigitalmenteChiara Easy Read Toggle: active post types, auto-insertion on/off, toggle labels.

== Translations ==

Translated via translate.wordpress.org once approved (Italian translation submitted there).

== Changelog ==

= 2.4.0 =
The Easy Read text is no longer printed in the page HTML: it is loaded only when a reader turns the toggle on, through a REST endpoint sent with "X-Robots-Tag: noindex". Search engines only see the standard article.

= 2.3.1 =
Tested up to WordPress 7.2. No code changes.

= 2.3.0 =
After activation the plugin now opens a short welcome screen that explains where to find the settings, the Easy Read box in the editor and the toggle on the site, with a button to the settings page.

= 2.2.1 =
The "Support this plugin" box on the settings page is now more prominent: it sits right below the instructions and has a button.

= 2.2.0 =
Added a discreet "Buy me a coffee" support link (Ko-fi) in the settings page and in the plugin's row on the Plugins screen. The plugin stays free. Also: with a table of contents built from the article's headings (e.g. the Oxygen/Breakdance Table of Contents element), switching the toggle now updates it to the headings of the version being shown.

= 2.1.1 =
Tested up to WordPress 7.1.5. No code changes.

= 2.1.0 =
Renamed to DigitalmenteChiara Easy Read Toggle (slug: digitalmentechiara-easy-read-toggle) for directory distinctiveness. Removed the arbitrary Custom CSS field. Dropped bundled translation files and the load_plugin_textdomain() call (handled by WordPress core / translate.wordpress.org).

= 2.0.1 =
Fix: Text Domain header/strings now match the wp.org-assigned slug (dc-easy-read-toggle).

= 2.0.0 =
Replaced the classic TinyMCE editor in the Easy Read box with a native block editor (Paragraph/Heading/List/Quote blocks, same as the main content editor) - sidesteps a WP core TinyMCE crash affecting a second classic editor on the same screen.

= 1.0.5 =
Attempted fix for a WP core TinyMCE focus-restore crash (superseded by 2.0.1's rewrite).

= 1.0.4 =
Renamed to DC Easy Read Toggle for directory uniqueness.

= 1.0.3 =
Plugin Check fixes: input sanitization, unprefixed variable, readme tested-up-to.

= 1.0.2 =
Italian translation, pending notice styling and position fixes, activation redirect, admin list status column.

= 1.0.0 =
First release.
