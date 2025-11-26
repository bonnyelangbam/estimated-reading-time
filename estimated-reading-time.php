<?php
/**
 * Plugin Name: Estimated Reading Time
 * Plugin URI:  https://bonnyelangbam.com/plugins/estimated-reading-time
 * Description: Calculates and displays the estimated reading time at the top of each blog post. Customize words-per-minute and label through settings.
 * Version:     1.0.0
 * Author:      Bonny Elangbam
 * Author URI:  https://profiles.wordpress.org/bonnyelangbam
 * License:     GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: estimated-reading-time
 * Domain Path: /languages
 * Requires at least: 5.8
 * Requires PHP: 7.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('ERT_VERSION', '1.0.0');
define('ERT_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('ERT_PLUGIN_URL', plugin_dir_url(__FILE__));

/**
 * Default plugin options
 *
 * @since 1.0.0
 * @return array Default settings
 */
function ert_default_options()
{
    return array(
        'label' => __('Reading Time:', 'estimated-reading-time'),
        'wpm' => 200,
        'display_icon' => true,
        'post_types' => array('post'),
    );
}

/**
 * Register plugin settings
 *
 * @since 1.0.0
 */
function ert_register_settings()
{
    register_setting('ert_settings_group', 'ert_settings', 'ert_sanitize_settings');
}
add_action('admin_init', 'ert_register_settings');

/**
 * Sanitize and validate settings
 *
 * @since 1.0.0
 * @param array $input Raw input from settings form
 * @return array Sanitized settings
 */
function ert_sanitize_settings($input)
{
    $new_input = array();

    if (isset($input['label'])) {
        $new_input['label'] = sanitize_text_field($input['label']);
    }

    if (isset($input['wpm'])) {
        $new_input['wpm'] = absint($input['wpm']);
        if ($new_input['wpm'] <= 0) {
            $new_input['wpm'] = 200;
        }
    }

    $new_input['display_icon'] = isset($input['display_icon']) ? true : false;

    if (isset($input['post_types']) && is_array($input['post_types'])) {
        $new_input['post_types'] = array_map('sanitize_text_field', $input['post_types']);
    } else {
        $new_input['post_types'] = array('post');
    }

    return $new_input;
}

/**
 * Add settings page to WordPress admin
 *
 * @since 1.0.0
 */
function ert_add_settings_page()
{
    add_options_page(
        __('Estimated Reading Time Settings', 'estimated-reading-time'),
        __('Reading Time', 'estimated-reading-time'),
        'manage_options',
        'estimated-reading-time',
        'ert_render_settings_page'
    );
}
add_action('admin_menu', 'ert_add_settings_page');

/**
 * Render settings page
 *
 * @since 1.0.0
 */
function ert_render_settings_page()
{
    if (!current_user_can('manage_options')) {
        return;
    }

    $options = get_option('ert_settings', ert_default_options());
    $post_types = get_post_types(array('public' => true), 'objects');
    ?>
    <div class="wrap">
        <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
        <form method="post" action="options.php">
            <?php settings_fields('ert_settings_group'); ?>
            <table class="form-table">
                <tr valign="top">
                    <th scope="row">
                        <label for="ert_label"><?php esc_html_e('Label', 'estimated-reading-time'); ?></label>
                    </th>
                    <td>
                        <input type="text" id="ert_label" name="ert_settings[label]"
                            value="<?php echo esc_attr($options['label']); ?>" class="regular-text" />
                        <p class="description">
                            <?php esc_html_e('Text displayed before the reading time.', 'estimated-reading-time'); ?>
                        </p>
                    </td>
                </tr>
                <tr valign="top">
                    <th scope="row">
                        <label for="ert_wpm"><?php esc_html_e('Words Per Minute', 'estimated-reading-time'); ?></label>
                    </th>
                    <td>
                        <input type="number" id="ert_wpm" min="1" max="1000" name="ert_settings[wpm]"
                            value="<?php echo esc_attr($options['wpm']); ?>" class="small-text" />
                        <p class="description">
                            <?php esc_html_e('Average reading speed (default: 200 WPM).', 'estimated-reading-time'); ?>
                        </p>
                    </td>
                </tr>
                <tr valign="top">
                    <th scope="row">
                        <?php esc_html_e('Display Icon', 'estimated-reading-time'); ?>
                    </th>
                    <td>
                        <label>
                            <input type="checkbox" name="ert_settings[display_icon]" value="1" <?php checked($options['display_icon'], true); ?> />
                            <?php esc_html_e('Show clock icon before reading time', 'estimated-reading-time'); ?>
                        </label>
                    </td>
                </tr>
                <tr valign="top">
                    <th scope="row">
                        <?php esc_html_e('Post Types', 'estimated-reading-time'); ?>
                    </th>
                    <td>
                        <?php foreach ($post_types as $post_type): ?>
                            <label style="display: block; margin-bottom: 5px;">
                                <input type="checkbox" name="ert_settings[post_types][]"
                                    value="<?php echo esc_attr($post_type->name); ?>" <?php checked(in_array($post_type->name, $options['post_types']), true); ?> />
                                <?php echo esc_html($post_type->label); ?>
                            </label>
                        <?php endforeach; ?>
                        <p class="description">
                            <?php esc_html_e('Select which post types should display reading time.', 'estimated-reading-time'); ?>
                        </p>
                    </td>
                </tr>
            </table>
            <?php submit_button(); ?>
        </form>
    </div>
    <?php
}

/**
 * Calculate and display reading time
 *
 * @since 1.0.0
 * @param string $content Post content
 * @return string Modified content with reading time
 */
function ert_add_reading_time($content)
{
    if (!is_singular() || !in_the_loop() || !is_main_query()) {
        return $content;
    }

    $options = get_option('ert_settings', ert_default_options());

    // Check if current post type is enabled
    if (!in_array(get_post_type(), $options['post_types'])) {
        return $content;
    }

    $label = esc_html($options['label']);
    $wpm = absint($options['wpm']) > 0 ? absint($options['wpm']) : 200;

    // Strip all tags and count words
    $text = wp_strip_all_tags($content);
    $word_count = str_word_count($text);
    $minutes = max(1, ceil($word_count / $wpm));

    // Build icon HTML
    $icon = '';
    if ($options['display_icon']) {
        $icon = '<span class="ert-icon" aria-hidden="true">&#128337;</span> ';
    }

    // Translatable minute/minutes
    $time_text = sprintf(
        _n('%d minute', '%d minutes', $minutes, 'estimated-reading-time'),
        $minutes
    );

    $reading_time = sprintf('%s %s%s', $label, $icon, $time_text);

    $output = sprintf(
        '<div class="ert-reading-time" style="font-style: italic; margin-bottom: 1.5em; color: #666;">%s</div>',
        wp_kses_post($reading_time)
    );

    return $output . $content;
}
add_filter('the_content', 'ert_add_reading_time', 5);


/**
 * Activation hook
 *
 * @since 1.0.0
 */
function ert_activate()
{
    if (false === get_option('ert_settings')) {
        add_option('ert_settings', ert_default_options());
    }
}
register_activation_hook(__FILE__, 'ert_activate');

/**
 * Load plugin text domain for translations
 *
 * @since 1.0.0
 */
function ert_load_textdomain()
{
    load_plugin_textdomain(
        'estimated-reading-time',
        false,
        dirname(plugin_basename(__FILE__)) . '/languages'
    );
}
add_action('plugins_loaded', 'ert_load_textdomain');

/**
 * Add settings link to plugins page
 *
 * @since 1.0.0
 * @param array $links Existing plugin action links
 * @return array Modified links
 */
function ert_add_settings_link($links)
{
    $settings_link = sprintf(
        '<a href="%s">%s</a>',
        admin_url('options-general.php?page=estimated-reading-time'),
        __('Settings', 'estimated-reading-time')
    );
    array_unshift($links, $settings_link);
    return $links;
}
add_filter('plugin_action_links_' . plugin_basename(__FILE__), 'ert_add_settings_link');

/**
 * Add plugin row meta links (View details, Support, etc.)
 *
 * @since 1.0.0
 * @param array  $links Array of existing meta links
 * @param string $file  Path to the plugin file
 * @return array Modified links array
 */
function ert_plugin_row_meta($links, $file)
{
    if (plugin_basename(__FILE__) === $file) {
        $row_meta = array(
            'details' => '<a href="' . esc_url('https://bonnyelangbam.com/plugins/estimated-reading-time/') . '" target="_blank" aria-label="' . esc_attr__('View plugin details', 'estimated-reading-time') . '">' . esc_html__('View details', 'estimated-reading-time') . '</a>',
            'support' => '<a href="' . esc_url('https://bonnyelangbam.com/support/') . '" target="_blank" aria-label="' . esc_attr__('Get support', 'estimated-reading-time') . '">' . esc_html__('Support', 'estimated-reading-time') . '</a>',
            'donate' => '<a href="' . esc_url('https://bonnyelangbam.com/donate/') . '" target="_blank" aria-label="' . esc_attr__('Donate to support development', 'estimated-reading-time') . '" style="color: #d63638; font-weight: 600;">' . esc_html__('Donate', 'estimated-reading-time') . '</a>',
        );
        return array_merge($links, $row_meta);
    }
    return $links;
}
add_filter('plugin_row_meta', 'ert_plugin_row_meta', 10, 2);
