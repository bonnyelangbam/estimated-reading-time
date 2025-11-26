=== Estimated Reading Time ===
Contributors: bonnyelangbam
Tags: reading time, content enhancer, post stats, user engagement, reading duration
Requires at least: 5.8
Tested up to: 6.7
Requires PHP: 7.0
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Display estimated reading time on your blog posts to improve user engagement and content transparency.

== Description ==

Estimated Reading Time automatically calculates how long it takes to read your blog posts and displays the information at the top of each post. This simple yet powerful plugin helps improve user engagement by setting clear expectations for your readers.

**Key Features:**

* Automatic reading time calculation based on word count
* Customizable reading speed (words per minute)
* Editable label text
* Optional clock icon display
* Choose which post types display reading time
* Lightweight and performance-optimized
* Translation-ready
* No external dependencies

**How It Works:**

The plugin counts the words in your post content and divides by an average reading speed (default: 200 words per minute). The result is displayed at the top of your content in a clean, non-intrusive format.

**Settings:**

Access settings under **Settings > Reading Time** to customize:

* Label text (e.g., "Reading Time:", "Estimated Read:", etc.)
* Words per minute speed (adjust for your audience)
* Show/hide clock icon
* Select post types to display reading time

**Perfect For:**

* Bloggers who want to improve user experience
* Content marketers tracking engagement metrics
* News sites and magazines
* Educational content creators
* Any WordPress site with long-form content

== Installation ==

1. Upload the plugin files to the `/wp-content/plugins/estimated-reading-time` directory, or install the plugin through the WordPress plugins screen directly.
2. Activate the plugin through the 'Plugins' screen in WordPress.
3. Go to Settings > Reading Time to configure the plugin.
4. Customize your reading speed and label preferences.
5. Visit any post to see the reading time displayed.

== Frequently Asked Questions ==

= How is reading time calculated? =

The plugin strips HTML tags from your content, counts the words, and divides by your configured reading speed (default: 200 words per minute). The result is rounded up to the nearest minute.

= Can I change the reading speed? =

Yes! Go to Settings > Reading Time and adjust the "Words Per Minute" value. The average adult reads 200-250 words per minute.

= Can I customize the label text? =

Absolutely. You can change "Reading Time:" to any text you prefer in the plugin settings.

= Which post types are supported? =

By default, the plugin displays on standard posts. You can select additional post types (pages, custom post types) in the settings.

= Does it work with page builders? =

Yes, the plugin works with Gutenberg, Classic Editor, Elementor, and other page builders as it processes the final rendered content.

= Will this slow down my site? =

No. The plugin is lightweight and only performs a simple word count calculation. It has minimal impact on performance.

= Can I translate the plugin? =

Yes, the plugin is translation-ready and includes a text domain for all translatable strings.

= Does it support RTL languages? =

Yes, the plugin respects WordPress RTL settings and works with right-to-left languages.

== Screenshots ==

1. Reading time displayed at the top of a blog post
2. Plugin settings page with customization options
3. Settings link in the plugins admin screen

== Changelog ==

= 1.0.0 =
* Initial release
* Reading time calculation based on word count
* Customizable label and reading speed
* Settings page for configuration
* Optional clock icon display
* Post type selection
* Translation-ready

== Upgrade Notice ==

= 1.0.0 =
Initial release of Estimated Reading Time plugin.

== Privacy Policy ==

This plugin does not collect, store, or transmit any user data. All calculations are performed locally on your server.
