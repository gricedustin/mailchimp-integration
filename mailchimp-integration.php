<?php
/**
 * Plugin Name: Sharikov Ministries
 * Plugin URI: 
 * Description: A WordPress plugin for Sharikov Ministries with Mailchimp API integration, dynamic tag management, challenge form shortcode, and language-based automation. Includes configurable challenge interest groups, additional tags, form entry tracking, and comprehensive settings management.
 * Version: 1.11.0
 * Author: Dustin Grice
 * Author URI: https://simplewebhelp.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: sharikov-ministries
 * Requires at least: 5.0
 * Requires PHP: 7.2
 */

// If this file is called directly, abort.
if (!defined('WPINC')) {
    die;
}

// Define plugin constants
define('SHARIKOV_MINISTRIES_VERSION', '1.10.0');
define('SHARIKOV_MINISTRIES_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('SHARIKOV_MINISTRIES_PLUGIN_URL', plugin_dir_url(__FILE__));

// Add menu items to WordPress admin
function sharikov_ministries_add_admin_menu() {
    add_menu_page(
        __('Sharikov Ministries', 'sharikov-ministries'),
        __('Sharikov Ministries', 'sharikov-ministries'),
        'manage_options',
        'sharikov-ministries',
        'sharikov_ministries_settings_page',
        'dashicons-groups',
        2
    );
    
    add_submenu_page(
        'sharikov-ministries',
        __('Settings', 'sharikov-ministries'),
        __('Settings', 'sharikov-ministries'),
        'manage_options',
        'sharikov-ministries',
        'sharikov_ministries_settings_page'
    );

    add_submenu_page(
        'sharikov-ministries',
        __('Documentation', 'sharikov-ministries'),
        __('Documentation', 'sharikov-ministries'),
        'manage_options',
        'sharikov-ministries-documentation',
        'sharikov_ministries_documentation_page'
    );

    add_submenu_page(
        'sharikov-ministries',
        __('Versions', 'sharikov-ministries'),
        __('Versions', 'sharikov-ministries'),
        'manage_options',
        'sharikov-ministries-versions',
        'sharikov_ministries_versions_page'
    );

    add_submenu_page(
        'sharikov-ministries',
        __('Entries', 'sharikov-ministries'),
        __('Entries', 'sharikov-ministries'),
        'manage_options',
        'sharikov-ministries-entries',
        'sharikov_ministries_entries_page'
    );
}
add_action('admin_menu', 'sharikov_ministries_add_admin_menu');

// Register settings
function sharikov_ministries_register_settings() {
    register_setting('sharikov_ministries_options', 'sharikov_ministries_settings');
    // Note: sharikov_ministries_languages is NOT registered here because it's handled by a separate form
    // to prevent it from being overwritten when the main settings form is submitted
    
    add_settings_section(
        'sharikov_ministries_mailchimp_section',
        __('Mailchimp API Settings', 'sharikov-ministries'),
        'sharikov_ministries_mailchimp_section_callback',
        'sharikov_ministries'
    );

    add_settings_field(
        'mailchimp_api_key',
        __('Mailchimp API Key', 'sharikov-ministries'),
        'sharikov_ministries_mailchimp_api_key_callback',
        'sharikov_ministries',
        'sharikov_ministries_mailchimp_section'
    );

    add_settings_field(
        'mailchimp_list_id',
        __('Mailchimp Audience ID', 'sharikov-ministries'),
        'sharikov_ministries_mailchimp_list_id_callback',
        'sharikov_ministries',
        'sharikov_ministries_mailchimp_section'
    );

    add_settings_field(
        'mailchimp_debug_mode',
        __('Debug Mode', 'sharikov-ministries'),
        'sharikov_ministries_mailchimp_debug_mode_callback',
        'sharikov_ministries',
        'sharikov_ministries_mailchimp_section'
    );

    add_settings_section(
        'sharikov_ministries_form_section',
        __('Form Settings', 'sharikov-ministries'),
        'sharikov_ministries_form_section_callback',
        'sharikov_ministries'
    );

    add_settings_field(
        'success_page',
        __('Success Page', 'sharikov-ministries'),
        'sharikov_ministries_success_page_callback',
        'sharikov_ministries',
        'sharikov_ministries_form_section'
    );

    add_settings_field(
        'sms_optin_enabled',
        __('Enable SMS Opt-In', 'sharikov-ministries'),
        'sharikov_ministries_sms_optin_enabled_callback',
        'sharikov_ministries',
        'sharikov_ministries_form_section'
    );

    add_settings_field(
        'sms_optin_text',
        __('SMS Opt-In Text', 'sharikov-ministries'),
        'sharikov_ministries_sms_optin_text_callback',
        'sharikov_ministries',
        'sharikov_ministries_form_section'
    );

    add_settings_field(
        'sms_consent_message_enabled',
        __('Send SMS Consent Message', 'sharikov-ministries'),
        'sharikov_ministries_sms_consent_message_enabled_callback',
        'sharikov_ministries',
        'sharikov_ministries_form_section'
    );

    add_settings_field(
        'sms_consent_message_text',
        __('SMS Consent Message Text', 'sharikov-ministries'),
        'sharikov_ministries_sms_consent_message_text_callback',
        'sharikov_ministries',
        'sharikov_ministries_form_section'
    );

    add_settings_section(
        'sharikov_ministries_languages_section',
        __('Language Settings', 'sharikov-ministries'),
        'sharikov_ministries_languages_section_callback',
        'sharikov_ministries'
    );
}
add_action('admin_init', 'sharikov_ministries_register_settings');

// Mailchimp section callback
function sharikov_ministries_mailchimp_section_callback() {
    echo '<p>' . __('Configure your Mailchimp API connection. You can find your API key in your Mailchimp account under Account &gt; Extras &gt; API keys.', 'sharikov-ministries') . '</p>';
}

// Mailchimp API key callback
function sharikov_ministries_mailchimp_api_key_callback() {
    $options = get_option('sharikov_ministries_settings');
    $api_key = isset($options['mailchimp_api_key']) ? $options['mailchimp_api_key'] : '';
    ?>
    <input type="password" name="sharikov_ministries_settings[mailchimp_api_key]" value="<?php echo esc_attr($api_key); ?>" class="regular-text">
    <p class="description"><?php _e('Enter your Mailchimp API key (format: xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx-us1)', 'sharikov-ministries'); ?></p>
    <?php
}

// Mailchimp List ID callback
function sharikov_ministries_mailchimp_list_id_callback() {
    $options = get_option('sharikov_ministries_settings');
    $list_id = isset($options['mailchimp_list_id']) ? $options['mailchimp_list_id'] : '';
    ?>
    <input type="text" name="sharikov_ministries_settings[mailchimp_list_id]" value="<?php echo esc_attr($list_id); ?>" class="regular-text">
    <p class="description"><?php _e('Enter your Mailchimp Audience ID (required for phone number support). You can find this in Mailchimp under Audience &gt; Settings &gt; Audience name and defaults.', 'sharikov-ministries'); ?></p>
    <?php
}

// Mailchimp debug mode callback
function sharikov_ministries_mailchimp_debug_mode_callback() {
    $options = get_option('sharikov_ministries_settings');
    $debug_mode = isset($options['mailchimp_debug_mode']) ? $options['mailchimp_debug_mode'] : '0';
    ?>
    <label>
        <input type="checkbox" name="sharikov_ministries_settings[mailchimp_debug_mode]" value="1" <?php checked('1', $debug_mode); ?>>
        <?php _e('Enable debug mode to display Mailchimp API request/response data on the front end (administrators only)', 'sharikov-ministries'); ?>
    </label>
    <p class="description"><?php _e('When enabled, all data sent to and received from Mailchimp will be displayed on the front end of the website after form submission. Debug information is only visible to administrators.', 'sharikov-ministries'); ?></p>
    <?php
}


// Form section callback
function sharikov_ministries_form_section_callback() {
    echo '<p>' . __('Configure the challenge form settings.', 'sharikov-ministries') . '</p>';
}

// Success page callback
function sharikov_ministries_success_page_callback() {
    $options = get_option('sharikov_ministries_settings');
    $success_page = isset($options['success_page']) ? $options['success_page'] : '';
    ?>
    <?php
    wp_dropdown_pages([
        'name' => 'sharikov_ministries_settings[success_page]',
        'selected' => $success_page,
        'show_option_none' => __('-- Select Page --', 'sharikov-ministries'),
        'option_none_value' => '0',
        'class' => 'regular-text'
    ]);
    ?>
    <p class="description"><?php _e('Select the page where users will be redirected after successfully submitting the challenge form.', 'sharikov-ministries'); ?></p>
    <?php
}

// SMS opt-in enabled callback
function sharikov_ministries_sms_optin_enabled_callback() {
    $options = get_option('sharikov_ministries_settings');
    $enabled = isset($options['sms_optin_enabled']) ? $options['sms_optin_enabled'] : '0';
    ?>
    <label>
        <input type="checkbox" name="sharikov_ministries_settings[sms_optin_enabled]" value="1" <?php checked('1', $enabled); ?>>
        <?php _e('Enable SMS opt-in checkbox on the challenge form', 'sharikov-ministries'); ?>
    </label>
    <p class="description"><?php _e('When enabled, users will see an SMS opt-in checkbox on the challenge form. When disabled, the SMS opt-in option will be hidden.', 'sharikov-ministries'); ?></p>
    <?php
}

// SMS opt-in text callback
function sharikov_ministries_sms_optin_text_callback() {
    $options = get_option('sharikov_ministries_settings');
    $sms_optin_text = isset($options['sms_optin_text']) ? $options['sms_optin_text'] : __('By checking this box, you consent to receive SMS marketing messages. Message and data rates may apply. Reply STOP to opt out.', 'sharikov-ministries');
    
    echo '<textarea name="sharikov_ministries_settings[sms_optin_text]" rows="3" cols="50" class="large-text">' . esc_textarea($sms_optin_text) . '</textarea>';
    echo '<p class="description">' . __('This text will appear below the SMS opt-in checkbox on the challenge form. You can customize the consent message and opt-out instructions.', 'sharikov-ministries') . '</p>';
}

// SMS consent message enabled callback
function sharikov_ministries_sms_consent_message_enabled_callback() {
    $options = get_option('sharikov_ministries_settings');
    $enabled = isset($options['sms_consent_message_enabled']) ? $options['sms_consent_message_enabled'] : '0';
    ?>
    <label>
        <input type="checkbox" name="sharikov_ministries_settings[sms_consent_message_enabled]" value="1" <?php checked('1', $enabled); ?>>
        <?php _e('Send an SMS consent message when a user opts in to SMS marketing', 'sharikov-ministries'); ?>
    </label>
    <p class="description"><?php _e('When enabled, an SMS message will be sent to users who check the SMS opt-in box. This helps verify consent and can update consent fields in Mailchimp.', 'sharikov-ministries'); ?></p>
    <?php
}

// SMS consent message text callback
function sharikov_ministries_sms_consent_message_text_callback() {
    $options = get_option('sharikov_ministries_settings');
    $message_text = isset($options['sms_consent_message_text']) ? $options['sms_consent_message_text'] : __('Thank you for signing up! Reply YES to confirm your subscription to receive SMS messages from us.', 'sharikov-ministries');
    
    echo '<textarea name="sharikov_ministries_settings[sms_consent_message_text]" rows="3" cols="50" class="large-text">' . esc_textarea($message_text) . '</textarea>';
    echo '<p class="description">' . __('The SMS message that will be sent to users who opt in. Keep it concise (SMS has character limits).', 'sharikov-ministries') . '</p>';
}

// Languages section callback
function sharikov_ministries_languages_section_callback() {
    echo '<p>' . __('Configure languages and their associated Mailchimp Tag IDs. Each language should be mapped to a Mailchimp Tag ID that will be applied to contacts when they submit the form.', 'sharikov-ministries') . '</p>';
}

// Settings page with tabs
function sharikov_ministries_settings_page() {
    if (!current_user_can('manage_options')) {
        return;
    }
    
    $active_tab = isset($_GET['tab']) ? sanitize_text_field($_GET['tab']) : 'settings';
    ?>
    <div class="wrap">
        <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
        
        <nav class="nav-tab-wrapper">
            <a href="<?php echo esc_url(admin_url('admin.php?page=sharikov-ministries&tab=settings')); ?>" 
               class="nav-tab <?php echo $active_tab === 'settings' ? 'nav-tab-active' : ''; ?>">
                <?php _e('Settings', 'sharikov-ministries'); ?>
            </a>
            <a href="<?php echo esc_url(admin_url('admin.php?page=sharikov-ministries-documentation')); ?>" 
               class="nav-tab <?php echo $active_tab === 'documentation' ? 'nav-tab-active' : ''; ?>">
                <?php _e('Documentation', 'sharikov-ministries'); ?>
            </a>
            <a href="<?php echo esc_url(admin_url('admin.php?page=sharikov-ministries-versions')); ?>" 
               class="nav-tab <?php echo $active_tab === 'versions' ? 'nav-tab-active' : ''; ?>">
                <?php _e('Versions', 'sharikov-ministries'); ?>
            </a>
            <a href="<?php echo esc_url(admin_url('admin.php?page=sharikov-ministries-entries')); ?>" 
               class="nav-tab <?php echo $active_tab === 'entries' ? 'nav-tab-active' : ''; ?>">
                <?php _e('Entries', 'sharikov-ministries'); ?>
            </a>
        </nav>

        <div class="tab-content" style="margin-top: 20px;">
            <?php if ($active_tab === 'settings'): ?>
                <form method="post" action="options.php">
                    <?php
                    settings_fields('sharikov_ministries_options');
                    ?>
                    
                    <div class="card" style="max-width: 100%; margin-bottom: 20px; padding: 20px; background: #fff; border: 1px solid #ccd0d4; box-shadow: 0 1px 1px rgba(0,0,0,.04);">
                        <h2 style="margin-top: 0; padding-bottom: 10px; border-bottom: 1px solid #eee;">
                            <span class="dashicons dashicons-admin-settings" style="margin-right: 5px;"></span>
                            <?php _e('Plugin Settings', 'sharikov-ministries'); ?>
                        </h2>
                        <?php
                        do_settings_sections('sharikov_ministries');
                        submit_button();
                        ?>
                    </div>
                </form>

                <div class="card" style="max-width: 100%; margin-bottom: 20px; padding: 20px; background: #fff; border: 1px solid #ccd0d4; box-shadow: 0 1px 1px rgba(0,0,0,.04);">
                    <h2 style="margin-top: 0; padding-bottom: 10px; border-bottom: 1px solid #eee;">
                        <span class="dashicons dashicons-translation" style="margin-right: 5px;"></span>
                        <?php _e('Language & Automation Settings', 'sharikov-ministries'); ?>
                    </h2>
                    <?php sharikov_ministries_render_languages_settings(); ?>
                </div>

                <div class="card" style="max-width: 100%; margin-bottom: 20px; padding: 20px; background: #fff; border: 1px solid #ccd0d4; box-shadow: 0 1px 1px rgba(0,0,0,.04);">
                    <h2 style="margin-top: 0; padding-bottom: 10px; border-bottom: 1px solid #eee;">
                        <span class="dashicons dashicons-groups" style="margin-right: 5px;"></span>
                        <?php _e('Challenge Interest Groups', 'sharikov-ministries'); ?>
                    </h2>
                    <?php sharikov_ministries_render_challenge_interest_groups_settings(); ?>
                </div>

                <div class="card" style="max-width: 100%; margin-bottom: 20px; padding: 20px; background: #fff; border: 1px solid #ccd0d4; box-shadow: 0 1px 1px rgba(0,0,0,.04);">
                    <h2 style="margin-top: 0; padding-bottom: 10px; border-bottom: 1px solid #eee;">
                        <span class="dashicons dashicons-tag" style="margin-right: 5px;"></span>
                        <?php _e('Additional Tags to Assign to Every New User', 'sharikov-ministries'); ?>
                    </h2>
                    <?php sharikov_ministries_render_additional_tags_settings(); ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <?php
}

// Documentation page
function sharikov_ministries_documentation_page() {
    if (!current_user_can('manage_options')) {
        return;
    }
    
    $active_tab = 'documentation';
    ?>
    <div class="wrap">
        <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
        
        <nav class="nav-tab-wrapper">
            <a href="<?php echo esc_url(admin_url('admin.php?page=sharikov-ministries&tab=settings')); ?>" 
               class="nav-tab">
                <?php _e('Settings', 'sharikov-ministries'); ?>
            </a>
            <a href="<?php echo esc_url(admin_url('admin.php?page=sharikov-ministries-documentation')); ?>" 
               class="nav-tab nav-tab-active">
                <?php _e('Documentation', 'sharikov-ministries'); ?>
            </a>
            <a href="<?php echo esc_url(admin_url('admin.php?page=sharikov-ministries-versions')); ?>" 
               class="nav-tab">
                <?php _e('Versions', 'sharikov-ministries'); ?>
            </a>
            <a href="<?php echo esc_url(admin_url('admin.php?page=sharikov-ministries-entries')); ?>" 
               class="nav-tab">
                <?php _e('Entries', 'sharikov-ministries'); ?>
            </a>
        </nav>

        <div class="tab-content" style="margin-top: 20px;">
            <div class="card" style="max-width: 100%; margin-bottom: 20px; padding: 20px; background: #fff; border: 1px solid #ccd0d4; box-shadow: 0 1px 1px rgba(0,0,0,.04);">
                <h2 style="margin-top: 0; padding-bottom: 10px; border-bottom: 1px solid #eee;">
                    <span class="dashicons dashicons-book" style="margin-right: 5px;"></span>
                    <?php _e('Documentation', 'sharikov-ministries'); ?>
                </h2>
                <div style="margin-top: 15px;">
                    <h3><?php _e('Getting Started', 'sharikov-ministries'); ?></h3>
                    <p><?php _e('Welcome to Sharikov Ministries plugin. This plugin integrates with Mailchimp to collect challenge form submissions and automatically enroll users into language-specific email automation workflows.', 'sharikov-ministries'); ?></p>
                    
                    <h3><?php _e('Features', 'sharikov-ministries'); ?></h3>
                    <ul>
                        <li><?php _e('Mailchimp API integration for subscriber management', 'sharikov-ministries'); ?></li>
                        <li><?php _e('Dynamic tag management system - configure all tags from settings', 'sharikov-ministries'); ?></li>
                        <li><?php _e('Language-based tag assignment with configurable mappings', 'sharikov-ministries'); ?></li>
                        <li><?php _e('Challenge interest groups - create custom checkbox groups with tag mappings', 'sharikov-ministries'); ?></li>
                        <li><?php _e('Additional tags - configure tags applied to every new user', 'sharikov-ministries'); ?></li>
                        <li><?php _e('Challenge form shortcode with phone number field', 'sharikov-ministries'); ?></li>
                        <li><?php _e('Form entry tracking with IP, location, browser info, and all tags applied', 'sharikov-ministries'); ?></li>
                        <li><?php _e('CSV export functionality for all entries', 'sharikov-ministries'); ?></li>
                        <li><?php _e('Mailchimp debug mode for troubleshooting API issues', 'sharikov-ministries'); ?></li>
                        <li><?php _e('Version tracking and changelog', 'sharikov-ministries'); ?></li>
                    </ul>
                    
                    <h3><?php _e('Setup Instructions', 'sharikov-ministries'); ?></h3>
                    
                    <h4><?php _e('Step 1: Get Your Mailchimp API Key', 'sharikov-ministries'); ?></h4>
                    <ol>
                        <li><?php _e('Log in to your Mailchimp account', 'sharikov-ministries'); ?></li>
                        <li><?php _e('Navigate to Account &gt; Extras &gt; API keys', 'sharikov-ministries'); ?></li>
                        <li><?php _e('Create a new API key or copy an existing one', 'sharikov-ministries'); ?></li>
                        <li><?php _e('The API key format should be: xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx-us1', 'sharikov-ministries'); ?></li>
                    </ol>
                    
                    <h4><?php _e('Step 2: Get Your Mailchimp Tag IDs', 'sharikov-ministries'); ?></h4>
                    <ol>
                        <li><?php _e('In Mailchimp, go to Audience &gt; Manage contacts &gt; Tags', 'sharikov-ministries'); ?></li>
                        <li><?php _e('Create a tag for each language (or use existing tags)', 'sharikov-ministries'); ?></li>
                        <li><?php _e('The tag name is what you will enter in the settings (e.g., "English", "Spanish")', 'sharikov-ministries'); ?></li>
                        <li><?php _e('Tags are case-sensitive, so make sure the tag name matches exactly', 'sharikov-ministries'); ?></li>
                    </ol>
                    
                    <h4><?php _e('Step 3: Configure Plugin Settings', 'sharikov-ministries'); ?></h4>
                    <ol>
                        <li><?php _e('Go to Sharikov Ministries &gt; Settings in WordPress admin', 'sharikov-ministries'); ?></li>
                        <li><?php _e('Enter your Mailchimp API Key', 'sharikov-ministries'); ?></li>
                        <li><?php _e('Select the Success Page from the dropdown (the page users will be redirected to after form submission)', 'sharikov-ministries'); ?></li>
                        <li><?php _e('Click "Save Changes"', 'sharikov-ministries'); ?></li>
                    </ol>
                    
                    <h4><?php _e('Step 4: Configure Languages', 'sharikov-ministries'); ?></h4>
                    <ol>
                        <li><?php _e('In the "Language & Automation Settings" section, click "Add Language"', 'sharikov-ministries'); ?></li>
                        <li><?php _e('Enter the Language Name (e.g., "English", "Spanish", "French")', 'sharikov-ministries'); ?></li>
                        <li><?php _e('Select or enter the Mailchimp Tag Name for that language', 'sharikov-ministries'); ?></li>
                        <li><?php _e('Repeat for each language you want to support', 'sharikov-ministries'); ?></li>
                        <li><?php _e('Click "Save Languages"', 'sharikov-ministries'); ?></li>
                    </ol>
                    
                    <h4><?php _e('Step 5: Configure Challenge Interest Groups', 'sharikov-ministries'); ?></h4>
                    <ol>
                        <li><?php _e('In the "Challenge Interest Groups" section, click "Add Interest Group"', 'sharikov-ministries'); ?></li>
                        <li><?php _e('Enter the Group Label (e.g., "I am interested in taking this challenge via")', 'sharikov-ministries'); ?></li>
                        <li><?php _e('Enter the Group Name (internal identifier, e.g., "challenge_interests")', 'sharikov-ministries'); ?></li>
                        <li><?php _e('Click "Add Option" for each checkbox option you want to display', 'sharikov-ministries'); ?></li>
                        <li><?php _e('For each option, enter the Option Label and select/enter the Mailchimp Tag Name', 'sharikov-ministries'); ?></li>
                        <li><?php _e('Click "Save Interest Groups"', 'sharikov-ministries'); ?></li>
                    </ol>
                    
                    <h4><?php _e('Step 6: Configure Additional Tags', 'sharikov-ministries'); ?></h4>
                    <ol>
                        <li><?php _e('In the "Additional Tags to Assign to Every New User" section, click "Add Tag"', 'sharikov-ministries'); ?></li>
                        <li><?php _e('Select or enter the Mailchimp Tag Name that should be applied to all new users', 'sharikov-ministries'); ?></li>
                        <li><?php _e('Repeat for each tag you want to apply to every submission', 'sharikov-ministries'); ?></li>
                        <li><?php _e('Click "Save Additional Tags"', 'sharikov-ministries'); ?></li>
                    </ol>
                    
                    <h3><?php _e('Using the Challenge Form', 'sharikov-ministries'); ?></h3>
                    
                    <h4><?php _e('Adding the Form to a Page', 'sharikov-ministries'); ?></h4>
                    <p><?php _e('To display the challenge form on any page or post, use the following shortcode:', 'sharikov-ministries'); ?></p>
                    <pre style="background: #f5f5f5; padding: 15px; border: 1px solid #ddd; border-radius: 4px; overflow-x: auto;"><code>[sharikov-ministries-challenge-form]</code></pre>
                    
                    <h4><?php _e('How the Form Works', 'sharikov-ministries'); ?></h4>
                    <ol>
                        <li><?php _e('User enters their name, email, and selects a language', 'sharikov-ministries'); ?></li>
                        <li><?php _e('Upon submission, the contact is created/updated in Mailchimp with their name and email', 'sharikov-ministries'); ?></li>
                        <li><?php _e('The Mailchimp tag for the selected language is applied to the contact', 'sharikov-ministries'); ?></li>
                        <li><?php _e('The user is redirected to the success page configured in settings', 'sharikov-ministries'); ?></li>
                    </ol>
                    
                    <h4><?php _e('Form Fields', 'sharikov-ministries'); ?></h4>
                    <ul>
                        <li><strong><?php _e('Name:', 'sharikov-ministries'); ?></strong> <?php _e('Required field. User\'s full name (split into first and last name in Mailchimp)', 'sharikov-ministries'); ?></li>
                        <li><strong><?php _e('Email:', 'sharikov-ministries'); ?></strong> <?php _e('Required field. User\'s email address (must be valid email format)', 'sharikov-ministries'); ?></li>
                        <li><strong><?php _e('Phone:', 'sharikov-ministries'); ?></strong> <?php _e('Optional field. User\'s phone number (sent to Mailchimp as PHONE merge field)', 'sharikov-ministries'); ?></li>
                        <li><strong><?php _e('Challenge Interest Groups:', 'sharikov-ministries'); ?></strong> <?php _e('Checkbox groups configured in settings. Each selected option applies its configured Mailchimp tag', 'sharikov-ministries'); ?></li>
                        <li><strong><?php _e('Language:', 'sharikov-ministries'); ?></strong> <?php _e('Required dropdown. Populated from the languages you configured in settings. Each language is tied to a Mailchimp tag that will be applied to the contact', 'sharikov-ministries'); ?></li>
                    </ul>
                    
                    <h3><?php _e('What Happens When a User Submits the Form', 'sharikov-ministries'); ?></h3>
                    <ol>
                        <li><?php _e('The form validates that all required fields are filled', 'sharikov-ministries'); ?></li>
                        <li><?php _e('The contact is created or updated in Mailchimp with their name, email, and phone (if provided)', 'sharikov-ministries'); ?></li>
                        <li><?php _e('The Mailchimp tag associated with the selected language is applied to the contact', 'sharikov-ministries'); ?></li>
                        <li><?php _e('All additional tags configured in settings are applied to the contact', 'sharikov-ministries'); ?></li>
                        <li><?php _e('Tags for any selected challenge interest options are applied to the contact', 'sharikov-ministries'); ?></li>
                        <li><?php _e('The form submission is logged in the Entries page with all metadata and tags applied', 'sharikov-ministries'); ?></li>
                        <li><?php _e('The user is redirected to the success page configured in settings (unless debug mode is enabled)', 'sharikov-ministries'); ?></li>
                    </ol>
                    
                    <h3><?php _e('Managing Tags Dynamically', 'sharikov-ministries'); ?></h3>
                    <p><?php _e('All tags are now managed dynamically from the settings page. This allows you to:', 'sharikov-ministries'); ?></p>
                    <ul>
                        <li><?php _e('Add, edit, or remove challenge interest groups without code changes', 'sharikov-ministries'); ?></li>
                        <li><?php _e('Configure tag mappings for each checkbox option', 'sharikov-ministries'); ?></li>
                        <li><?php _e('Manage additional tags that are applied to every new user', 'sharikov-ministries'); ?></li>
                        <li><?php _e('View all tags applied to each entry in the Entries page', 'sharikov-ministries'); ?></li>
                        <li><?php _e('Export all entry data including tags to CSV', 'sharikov-ministries'); ?></li>
                    </ul>
                    
                    <h3><?php _e('Troubleshooting', 'sharikov-ministries'); ?></h3>
                    
                    <h4><?php _e('Form Not Submitting', 'sharikov-ministries'); ?></h4>
                    <ul>
                        <li><?php _e('Check that all required fields are filled', 'sharikov-ministries'); ?></li>
                        <li><?php _e('Verify the email address is in a valid format', 'sharikov-ministries'); ?></li>
                        <li><?php _e('Check WordPress error logs for any PHP errors', 'sharikov-ministries'); ?></li>
                    </ul>
                    
                    <h4><?php _e('Contacts Not Added to Mailchimp', 'sharikov-ministries'); ?></h4>
                    <ul>
                        <li><?php _e('Verify your Mailchimp API Key is correct and active', 'sharikov-ministries'); ?></li>
                        <li><?php _e('Ensure your API key has permission to add contacts', 'sharikov-ministries'); ?></li>
                        <li><?php _e('Check WordPress error logs for Mailchimp API errors', 'sharikov-ministries'); ?></li>
                    </ul>
                    
                    <h4><?php _e('Tags Not Applied', 'sharikov-ministries'); ?></h4>
                    <ul>
                        <li><?php _e('Verify the tag name is correct for each language (tags are case-sensitive)', 'sharikov-ministries'); ?></li>
                        <li><?php _e('Ensure the tag exists in your Mailchimp audience', 'sharikov-ministries'); ?></li>
                        <li><?php _e('Verify the contact was successfully added to Mailchimp first', 'sharikov-ministries'); ?></li>
                        <li><?php _e('Check WordPress error logs for tag application errors', 'sharikov-ministries'); ?></li>
                    </ul>
                    
                    <h4><?php _e('Redirect Not Working', 'sharikov-ministries'); ?></h4>
                    <ul>
                        <li><?php _e('Ensure the success page is selected in Settings and the page exists and is published', 'sharikov-ministries'); ?></li>
                        <li><?php _e('Check that the page is published and accessible', 'sharikov-ministries'); ?></li>
                        <li><?php _e('Verify there are no JavaScript errors preventing the redirect', 'sharikov-ministries'); ?></li>
                    </ul>
                    
                    <h3><?php _e('Important Notes', 'sharikov-ministries'); ?></h3>
                    <ul>
                        <li><?php _e('Contacts are created/updated in your default Mailchimp audience', 'sharikov-ministries'); ?></li>
                        <li><?php _e('The Mailchimp tag for the selected language is automatically applied to the contact', 'sharikov-ministries'); ?></li>
                        <li><?php _e('All additional tags configured in settings are applied to every new user', 'sharikov-ministries'); ?></li>
                        <li><?php _e('Tags for selected challenge interest options are applied based on your configuration', 'sharikov-ministries'); ?></li>
                        <li><?php _e('If a contact already exists in Mailchimp, their information will be updated and all tags will be added', 'sharikov-ministries'); ?></li>
                        <li><?php _e('Tag names are case-sensitive - make sure they match exactly in Mailchimp', 'sharikov-ministries'); ?></li>
                        <li><?php _e('You can select existing tags from a dropdown or enter custom tag names', 'sharikov-ministries'); ?></li>
                        <li><?php _e('All tags applied to each submission are tracked and displayed in the Entries page', 'sharikov-ministries'); ?></li>
                        <li><?php _e('The form uses WordPress nonces for security', 'sharikov-ministries'); ?></li>
                        <li><?php _e('Enable debug mode in settings to see all Mailchimp API requests and responses on the frontend', 'sharikov-ministries'); ?></li>
                    </ul>
                    
                    <h3><?php _e('Support', 'sharikov-ministries'); ?></h3>
                    <p><?php _e('For additional support or questions, please check the error logs in WordPress or contact your developer.', 'sharikov-ministries'); ?></p>
                </div>
            </div>
        </div>
    </div>
    <?php
}

// Versions page
function sharikov_ministries_versions_page() {
    if (!current_user_can('manage_options')) {
        return;
    }
    
    $active_tab = 'versions';
    
    // Define changelog
    $changelog = sharikov_ministries_get_changelog();
    ?>
    <div class="wrap">
        <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
        
        <nav class="nav-tab-wrapper">
            <a href="<?php echo esc_url(admin_url('admin.php?page=sharikov-ministries&tab=settings')); ?>" 
               class="nav-tab">
                <?php _e('Settings', 'sharikov-ministries'); ?>
            </a>
            <a href="<?php echo esc_url(admin_url('admin.php?page=sharikov-ministries-documentation')); ?>" 
               class="nav-tab">
                <?php _e('Documentation', 'sharikov-ministries'); ?>
            </a>
            <a href="<?php echo esc_url(admin_url('admin.php?page=sharikov-ministries-versions')); ?>" 
               class="nav-tab nav-tab-active">
                <?php _e('Versions', 'sharikov-ministries'); ?>
            </a>
            <a href="<?php echo esc_url(admin_url('admin.php?page=sharikov-ministries-entries')); ?>" 
               class="nav-tab">
                <?php _e('Entries', 'sharikov-ministries'); ?>
            </a>
        </nav>

        <div class="tab-content" style="margin-top: 20px;">
            <div class="card" style="max-width: 100%; margin-bottom: 20px; padding: 20px; background: #fff; border: 1px solid #ccd0d4; box-shadow: 0 1px 1px rgba(0,0,0,.04);">
                <h2 style="margin-top: 0; padding-bottom: 10px; border-bottom: 1px solid #eee;">
                    <span class="dashicons dashicons-update" style="margin-right: 5px;"></span>
                    <?php _e('Version History', 'sharikov-ministries'); ?>
                </h2>
                <div style="margin-top: 15px;">
                    <?php if (!empty($changelog)): ?>
                        <?php foreach ($changelog as $entry): ?>
                            <h3><?php echo esc_html('Version ' . $entry['version']); ?> - <?php echo esc_html($entry['date']); ?></h3>
                            <ul>
                                <?php foreach ($entry['changes'] as $change): ?>
                                    <li><?php echo esc_html($change); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p><?php _e('No version history available yet.', 'sharikov-ministries'); ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <?php
}

// Render languages settings
function sharikov_ministries_render_languages_settings() {
    if (isset($_POST['sharikov_ministries_save_languages']) && current_user_can('manage_options')) {
        check_admin_referer('sharikov_ministries_languages_nonce');
        
        $languages = [];
        if (isset($_POST['languages']) && is_array($_POST['languages'])) {
            foreach ($_POST['languages'] as $lang) {
                $name = sanitize_text_field($lang['name'] ?? '');
                // Check if custom tag was entered, otherwise use dropdown value
                $tag_id = '';
                if (!empty($lang['tag_id_custom'])) {
                    $tag_id = sanitize_text_field($lang['tag_id_custom']);
                } elseif (!empty($lang['tag_id']) && $lang['tag_id'] !== '__custom__') {
                    $tag_id = sanitize_text_field($lang['tag_id']);
                }
                
                if (!empty($name) && !empty($tag_id)) {
                    $languages[] = [
                        'name' => $name,
                        'tag_id' => $tag_id
                    ];
                }
            }
        }
        update_option('sharikov_ministries_languages', $languages);
        echo '<div class="notice notice-success is-dismissible"><p>' . __('Languages saved successfully.', 'sharikov-ministries') . '</p></div>';
    }
    
    $languages = get_option('sharikov_ministries_languages', []);
    
    // Try to fetch existing tags from Mailchimp
    $existing_tags = [];
    $options = get_option('sharikov_ministries_settings');
    $api_key = isset($options['mailchimp_api_key']) ? $options['mailchimp_api_key'] : '';
    
    if (!empty($api_key)) {
        $lists = sharikov_ministries_mailchimp_api_request('lists?count=1', 'GET');
        if (!is_wp_error($lists) && !empty($lists['lists'])) {
            $list_id = $lists['lists'][0]['id'];
            $existing_tags = sharikov_ministries_mailchimp_get_existing_tags($list_id);
            sort($existing_tags);
        }
    }
    ?>
    
    <?php if (!empty($existing_tags)): ?>
        <div class="notice notice-info" style="margin-bottom: 20px;">
            <h3><?php _e('Existing Mailchimp Tags', 'sharikov-ministries'); ?></h3>
            <p><?php _e('The following tags are currently in use in your Mailchimp audience. Use these exact tag names (case-sensitive) when configuring languages:', 'sharikov-ministries'); ?></p>
            <p style="font-family: monospace; background: #f0f0f0; padding: 10px; border-radius: 4px;">
                <?php echo esc_html(implode(', ', $existing_tags)); ?>
            </p>
            <p class="description"><?php _e('Note: If a tag doesn\'t exist in Mailchimp, it will be created automatically when first applied to a contact. However, it\'s recommended to create tags in Mailchimp first for better organization.', 'sharikov-ministries'); ?></p>
        </div>
    <?php elseif (!empty($api_key)): ?>
        <div class="notice notice-warning" style="margin-bottom: 20px;">
            <p><?php _e('Could not retrieve existing tags from Mailchimp. Make sure your API key is valid and you have at least one contact in your audience with tags.', 'sharikov-ministries'); ?></p>
        </div>
    <?php else: ?>
        <div class="notice notice-info" style="margin-bottom: 20px;">
            <p><?php _e('Enter your Mailchimp API key in the settings above to see existing tags from your Mailchimp audience.', 'sharikov-ministries'); ?></p>
        </div>
    <?php endif; ?>
    
    <form method="post" action="<?php echo esc_url(admin_url('admin.php?page=sharikov-ministries&tab=settings')); ?>">
        <?php wp_nonce_field('sharikov_ministries_languages_nonce'); ?>
        <div id="languages-container">
            <?php if (!empty($languages)): ?>
                <?php foreach ($languages as $index => $lang): ?>
                    <div class="language-row" style="margin-bottom: 15px; padding: 15px; background: #f9f9f9; border: 1px solid #ddd; border-radius: 4px;">
                        <label style="display: block; margin-bottom: 5px;">
                            <strong><?php _e('Language Name:', 'sharikov-ministries'); ?></strong>
                            <input type="text" name="languages[<?php echo esc_attr($index); ?>][name]" value="<?php echo esc_attr($lang['name']); ?>" class="regular-text" required>
                        </label>
                        <label style="display: block; margin-top: 10px;">
                            <strong><?php _e('Mailchimp Tag Name:', 'sharikov-ministries'); ?></strong>
                            <?php 
                            $current_tag = $lang['tag_id'] ?? $lang['workflow_id'] ?? '';
                            $is_custom_tag = !empty($current_tag) && !in_array($current_tag, $existing_tags);
                            ?>
                            <?php if (!empty($existing_tags)): ?>
                                <select name="languages[<?php echo esc_attr($index); ?>][tag_id]" class="mailchimp-tag-select regular-text" style="width: 100%; max-width: 400px;" <?php echo $is_custom_tag ? '' : 'required'; ?>>
                                    <option value=""><?php _e('-- Select a tag --', 'sharikov-ministries'); ?></option>
                                    <?php foreach ($existing_tags as $tag): ?>
                                        <option value="<?php echo esc_attr($tag); ?>" <?php selected($current_tag, $tag); ?>>
                                            <?php echo esc_html($tag); ?>
                                        </option>
                                    <?php endforeach; ?>
                                    <option value="__custom__" <?php selected($is_custom_tag, true); ?>><?php _e('-- Enter custom tag name --', 'sharikov-ministries'); ?></option>
                                </select>
                                <input type="text" name="languages[<?php echo esc_attr($index); ?>][tag_id_custom]" value="<?php echo esc_attr($is_custom_tag ? $current_tag : ''); ?>" class="mailchimp-tag-custom regular-text" style="width: 100%; max-width: 400px; margin-top: 5px; <?php echo $is_custom_tag ? '' : 'display: none;'; ?>" placeholder="<?php _e('Enter tag name manually', 'sharikov-ministries'); ?>" <?php echo $is_custom_tag ? 'required' : ''; ?>>
                            <?php else: ?>
                                <input type="text" name="languages[<?php echo esc_attr($index); ?>][tag_id]" value="<?php echo esc_attr($current_tag); ?>" class="regular-text" required>
                            <?php endif; ?>
                            <p class="description"><?php _e('Select an existing tag from the dropdown, or choose "Enter custom tag name" to manually enter a tag. The tag will be applied to the contact when they submit the form.', 'sharikov-ministries'); ?></p>
                        </label>
                        <button type="button" class="button remove-language" style="margin-top: 10px;"><?php _e('Remove', 'sharikov-ministries'); ?></button>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <button type="button" id="add-language" class="button" style="margin-top: 15px;"><?php _e('Add Language', 'sharikov-ministries'); ?></button>
        <p class="submit">
            <input type="submit" name="sharikov_ministries_save_languages" class="button button-primary" value="<?php _e('Save Languages', 'sharikov-ministries'); ?>">
        </p>
    </form>
    <script>
    jQuery(document).ready(function($) {
        var languageIndex = <?php echo count($languages); ?>;
        var existingTags = <?php echo json_encode($existing_tags); ?>;
        
        // Handle dropdown change for existing rows
        $(document).on('change', '.mailchimp-tag-select', function() {
            var $select = $(this);
            var $customInput = $select.siblings('.mailchimp-tag-custom');
            
            if ($select.val() === '__custom__') {
                $customInput.show().prop('required', true);
                $select.prop('required', false);
            } else if ($select.val()) {
                $customInput.hide().prop('required', false).val('');
                $select.prop('required', true);
            }
        });
        
        $('#add-language').on('click', function() {
            var tagSelectHtml = '';
            if (existingTags.length > 0) {
                tagSelectHtml = '<select name="languages[' + languageIndex + '][tag_id]" class="mailchimp-tag-select regular-text" style="width: 100%; max-width: 400px;" required>' +
                    '<option value=""><?php _e('-- Select a tag --', 'sharikov-ministries'); ?></option>';
                for (var i = 0; i < existingTags.length; i++) {
                    tagSelectHtml += '<option value="' + existingTags[i] + '">' + existingTags[i] + '</option>';
                }
                tagSelectHtml += '<option value="__custom__"><?php _e('-- Enter custom tag name --', 'sharikov-ministries'); ?></option>' +
                    '</select>' +
                    '<input type="text" name="languages[' + languageIndex + '][tag_id_custom]" value="" class="mailchimp-tag-custom regular-text" style="width: 100%; max-width: 400px; margin-top: 5px; display: none;" placeholder="<?php _e('Enter tag name manually', 'sharikov-ministries'); ?>">';
            } else {
                tagSelectHtml = '<input type="text" name="languages[' + languageIndex + '][tag_id]" value="" class="regular-text" required>';
            }
            
            var html = '<div class="language-row" style="margin-bottom: 15px; padding: 15px; background: #f9f9f9; border: 1px solid #ddd; border-radius: 4px;">' +
                '<label style="display: block; margin-bottom: 5px;">' +
                '<strong><?php _e('Language Name:', 'sharikov-ministries'); ?></strong>' +
                '<input type="text" name="languages[' + languageIndex + '][name]" value="" class="regular-text" required>' +
                '</label>' +
                '<label style="display: block; margin-top: 10px;">' +
                '<strong><?php _e('Mailchimp Tag Name:', 'sharikov-ministries'); ?></strong>' +
                tagSelectHtml +
                '<p class="description"><?php _e('Select an existing tag from the dropdown, or choose "Enter custom tag name" to manually enter a tag. The tag will be applied to the contact when they submit the form.', 'sharikov-ministries'); ?></p>' +
                '</label>' +
                '<button type="button" class="button remove-language" style="margin-top: 10px;"><?php _e('Remove', 'sharikov-ministries'); ?></button>' +
                '</div>';
            $('#languages-container').append(html);
            languageIndex++;
        });
        
        $(document).on('click', '.remove-language', function() {
            $(this).closest('.language-row').remove();
        });
    });
    </script>
    <?php
}

// Render challenge interest groups settings
function sharikov_ministries_render_challenge_interest_groups_settings() {
    if (isset($_POST['sharikov_ministries_save_interest_groups']) && current_user_can('manage_options')) {
        check_admin_referer('sharikov_ministries_interest_groups_nonce');
        
        $interest_groups = [];
        if (isset($_POST['interest_groups']) && is_array($_POST['interest_groups'])) {
            foreach ($_POST['interest_groups'] as $group) {
                $label = sanitize_text_field($group['label'] ?? '');
                $name = sanitize_text_field($group['name'] ?? '');
                $hide_group_frontend = !empty($group['hide_group_frontend']) ? 1 : 0;
                $options = [];
                
                if (!empty($label) && !empty($name) && isset($group['options']) && is_array($group['options'])) {
                    foreach ($group['options'] as $option) {
                        $option_label = sanitize_text_field($option['label'] ?? '');
                        // Check if custom tag was entered, otherwise use dropdown value
                        $option_tag = '';
                        if (!empty($option['tag_custom'])) {
                            $option_tag = sanitize_text_field($option['tag_custom']);
                        } elseif (!empty($option['tag']) && $option['tag'] !== '__custom__') {
                            $option_tag = sanitize_text_field($option['tag']);
                        }
                        $hide_front_end = !empty($option['hide_front_end']) ? 1 : 0;
                        $auto_check = !empty($option['auto_check']) ? 1 : 0;
                        $auto_check_lock = !empty($option['auto_check_lock']) ? 1 : 0;
                        
                        if (!empty($option_label) && !empty($option_tag)) {
                            $options[] = [
                                'label' => $option_label,
                                'tag' => $option_tag,
                                'hide_front_end' => $hide_front_end,
                                'auto_check' => $auto_check,
                                'auto_check_lock' => $auto_check_lock,
                            ];
                        }
                    }
                    
                    if (!empty($options)) {
                        $interest_groups[] = [
                            'label' => $label,
                            'name' => $name,
                            'options' => $options,
                            'hide_group_frontend' => $hide_group_frontend,
                        ];
                    }
                }
            }
        }
        update_option('sharikov_ministries_interest_groups', $interest_groups);
        echo '<div class="notice notice-success is-dismissible"><p>' . __('Challenge interest groups saved successfully.', 'sharikov-ministries') . '</p></div>';
    }
    
    $interest_groups = get_option('sharikov_ministries_interest_groups', []);
    
    // Get existing tags from Mailchimp for dropdown
    $existing_tags = [];
    $options = get_option('sharikov_ministries_settings');
    $api_key = isset($options['mailchimp_api_key']) ? $options['mailchimp_api_key'] : '';
    
    if (!empty($api_key)) {
        $lists = sharikov_ministries_mailchimp_api_request('lists?count=1', 'GET');
        if (!is_wp_error($lists) && !empty($lists['lists'])) {
            $list_id = $lists['lists'][0]['id'];
            $existing_tags = sharikov_ministries_mailchimp_get_existing_tags($list_id);
            sort($existing_tags);
        }
    }
    ?>
    
    <form method="post" action="<?php echo esc_url(admin_url('admin.php?page=sharikov-ministries&tab=settings')); ?>">
        <?php wp_nonce_field('sharikov_ministries_interest_groups_nonce'); ?>
        <div id="interest-groups-container">
            <?php if (!empty($interest_groups)): ?>
                <?php foreach ($interest_groups as $group_index => $group): ?>
                    <div class="interest-group-row" style="margin-bottom: 30px; padding: 20px; background: #f9f9f9; border: 1px solid #ddd; border-radius: 4px;">
                        <label style="display: block; margin-bottom: 10px;">
                            <strong><?php _e('Group Label:', 'sharikov-ministries'); ?></strong>
                            <input type="text" name="interest_groups[<?php echo esc_attr($group_index); ?>][label]" value="<?php echo esc_attr($group['label']); ?>" class="regular-text" required>
                        </label>
                        <label style="display: block; margin-top: 10px; margin-bottom: 10px;">
                            <strong><?php _e('Group Name (Internal):', 'sharikov-ministries'); ?></strong>
                            <input type="text" name="interest_groups[<?php echo esc_attr($group_index); ?>][name]" value="<?php echo esc_attr($group['name']); ?>" class="regular-text" required>
                            <p class="description"><?php _e('Internal identifier (e.g., challenge_interests, future_challenge_interests)', 'sharikov-ministries'); ?></p>
                        </label>
                        <label style="display: block; margin-top: 5px;">
                            <input type="checkbox" name="interest_groups[<?php echo esc_attr($group_index); ?>][hide_group_frontend]" value="1" <?php checked(!empty($group['hide_group_frontend'])); ?>>
                            <?php _e('Hide entire Group from Front End', 'sharikov-ministries'); ?>
                        </label>
                        
                        <div class="options-container" style="margin-top: 15px;">
                            <strong><?php _e('Options:', 'sharikov-ministries'); ?></strong>
                            <?php foreach ($group['options'] as $option_index => $option): ?>
                                <div class="option-row" style="margin-top: 10px; padding: 10px; background: #fff; border: 1px solid #ccc; border-radius: 4px;">
                                    <label style="display: block; margin-bottom: 5px;">
                                        <strong><?php _e('Option Label:', 'sharikov-ministries'); ?></strong>
                                        <input type="text" name="interest_groups[<?php echo esc_attr($group_index); ?>][options][<?php echo esc_attr($option_index); ?>][label]" value="<?php echo esc_attr($option['label']); ?>" class="regular-text" required>
                                    </label>
                                    <label style="display: block; margin-top: 10px;">
                                        <strong><?php _e('Mailchimp Tag Name:', 'sharikov-ministries'); ?></strong>
                                        <?php 
                                        $current_tag = $option['tag'] ?? '';
                                        $is_custom_tag = !empty($current_tag) && !in_array($current_tag, $existing_tags);
                                        ?>
                                        <?php if (!empty($existing_tags)): ?>
                                            <select name="interest_groups[<?php echo esc_attr($group_index); ?>][options][<?php echo esc_attr($option_index); ?>][tag]" class="mailchimp-tag-select regular-text" style="width: 100%; max-width: 400px;" <?php echo $is_custom_tag ? '' : 'required'; ?>>
                                                <option value=""><?php _e('-- Select a tag --', 'sharikov-ministries'); ?></option>
                                                <?php foreach ($existing_tags as $tag): ?>
                                                    <option value="<?php echo esc_attr($tag); ?>" <?php selected($current_tag, $tag); ?>>
                                                        <?php echo esc_html($tag); ?>
                                                    </option>
                                                <?php endforeach; ?>
                                                <option value="__custom__" <?php selected($is_custom_tag, true); ?>><?php _e('-- Enter custom tag name --', 'sharikov-ministries'); ?></option>
                                            </select>
                                            <input type="text" name="interest_groups[<?php echo esc_attr($group_index); ?>][options][<?php echo esc_attr($option_index); ?>][tag_custom]" value="<?php echo esc_attr($is_custom_tag ? $current_tag : ''); ?>" class="mailchimp-tag-custom regular-text" style="width: 100%; max-width: 400px; margin-top: 5px; <?php echo $is_custom_tag ? '' : 'display: none;'; ?>" placeholder="<?php _e('Enter tag name manually', 'sharikov-ministries'); ?>" <?php echo $is_custom_tag ? 'required' : ''; ?>>
                                        <?php else: ?>
                                            <input type="text" name="interest_groups[<?php echo esc_attr($group_index); ?>][options][<?php echo esc_attr($option_index); ?>][tag]" value="<?php echo esc_attr($current_tag); ?>" class="regular-text" required>
                                        <?php endif; ?>
                                    </label>
                                    <label style="display: block; margin-top: 8px;">
                                        <input type="checkbox" name="interest_groups[<?php echo esc_attr($group_index); ?>][options][<?php echo esc_attr($option_index); ?>][hide_front_end]" value="1" <?php checked(!empty($option['hide_front_end'])); ?>>
                                        <?php _e('Hide from Front End', 'sharikov-ministries'); ?>
                                    </label>
                                    <label style="display: block; margin-top: 4px;">
                                        <input type="checkbox" name="interest_groups[<?php echo esc_attr($group_index); ?>][options][<?php echo esc_attr($option_index); ?>][auto_check]" value="1" <?php checked(!empty($option['auto_check'])); ?>>
                                        <?php _e('Auto-Check by Default', 'sharikov-ministries'); ?>
                                    </label>
                                    <label style="display: block; margin-top: 4px;">
                                        <input type="checkbox" name="interest_groups[<?php echo esc_attr($group_index); ?>][options][<?php echo esc_attr($option_index); ?>][auto_check_lock]" value="1" <?php checked(!empty($option['auto_check_lock'])); ?>>
                                        <?php _e('Auto-Check by Default and Do Not Allow Uncheck', 'sharikov-ministries'); ?>
                                    </label>
                                    <button type="button" class="button remove-option" style="margin-top: 10px;"><?php _e('Remove Option', 'sharikov-ministries'); ?></button>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <button type="button" class="button add-option" data-group-index="<?php echo esc_attr($group_index); ?>" style="margin-top: 10px;"><?php _e('Add Option', 'sharikov-ministries'); ?></button>
                        <button type="button" class="button remove-group" style="margin-top: 10px; margin-left: 10px;"><?php _e('Remove Group', 'sharikov-ministries'); ?></button>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <button type="button" id="add-interest-group" class="button" style="margin-top: 15px;"><?php _e('Add Interest Group', 'sharikov-ministries'); ?></button>
        <p class="submit">
            <input type="submit" name="sharikov_ministries_save_interest_groups" class="button button-primary" value="<?php _e('Save Interest Groups', 'sharikov-ministries'); ?>">
        </p>
    </form>
    
    <script>
    jQuery(document).ready(function($) {
        var groupIndex = <?php echo count($interest_groups); ?>;
        var optionIndices = {};
        <?php foreach ($interest_groups as $idx => $group): ?>
            optionIndices[<?php echo $idx; ?>] = <?php echo count($group['options']); ?>;
        <?php endforeach; ?>
        
        $('#add-interest-group').on('click', function() {
            var html = '<div class="interest-group-row" style="margin-bottom: 30px; padding: 20px; background: #f9f9f9; border: 1px solid #ddd; border-radius: 4px;">' +
                '<label style="display: block; margin-bottom: 10px;">' +
                '<strong><?php _e('Group Label:', 'sharikov-ministries'); ?></strong>' +
                '<input type="text" name="interest_groups[' + groupIndex + '][label]" value="" class="regular-text" required>' +
                '</label>' +
                '<label style="display: block; margin-top: 10px; margin-bottom: 10px;">' +
                '<strong><?php _e('Group Name (Internal):', 'sharikov-ministries'); ?></strong>' +
                '<input type="text" name="interest_groups[' + groupIndex + '][name]" value="" class="regular-text" required>' +
                '<p class="description"><?php _e('Internal identifier (e.g., challenge_interests, future_challenge_interests)', 'sharikov-ministries'); ?></p>' +
                '</label>' +
                '<label style="display: block; margin-top: 5px;">' +
                '<input type="checkbox" name="interest_groups[' + groupIndex + '][hide_group_frontend]" value="1">' +
                '<?php _e('Hide entire Group from Front End', 'sharikov-ministries'); ?>' +
                '</label>' +
                '<div class="options-container" style="margin-top: 15px;">' +
                '<strong><?php _e('Options:', 'sharikov-ministries'); ?></strong>' +
                '</div>' +
                '<button type="button" class="button add-option" data-group-index="' + groupIndex + '" style="margin-top: 10px;"><?php _e('Add Option', 'sharikov-ministries'); ?></button>' +
                '<button type="button" class="button remove-group" style="margin-top: 10px; margin-left: 10px;"><?php _e('Remove Group', 'sharikov-ministries'); ?></button>' +
                '</div>';
            $('#interest-groups-container').append(html);
            optionIndices[groupIndex] = 0;
            groupIndex++;
        });
        
        $(document).on('click', '.remove-group', function() {
            $(this).closest('.interest-group-row').remove();
        });
        
        $(document).on('click', '.add-option', function() {
            var $group = $(this).closest('.interest-group-row');
            var groupIdx = $(this).data('group-index');
            var optionIdx = optionIndices[groupIdx] || 0;
            var $container = $group.find('.options-container');
            
            var html = '<div class="option-row" style="margin-top: 10px; padding: 10px; background: #fff; border: 1px solid #ccc; border-radius: 4px;">' +
                '<label style="display: block; margin-bottom: 5px;">' +
                '<strong><?php _e('Option Label:', 'sharikov-ministries'); ?></strong>' +
                '<input type="text" name="interest_groups[' + groupIdx + '][options][' + optionIdx + '][label]" value="" class="regular-text" required>' +
                '</label>' +
                '<label style="display: block; margin-top: 10px;">' +
                '<strong><?php _e('Mailchimp Tag Name:', 'sharikov-ministries'); ?></strong>' +
                '<input type="text" name="interest_groups[' + groupIdx + '][options][' + optionIdx + '][tag]" value="" class="regular-text" required>' +
                '</label>' +
                '<label style="display: block; margin-top: 8px;">' +
                '<input type="checkbox" name="interest_groups[' + groupIdx + '][options][' + optionIdx + '][hide_front_end]" value="1">' +
                '<?php _e('Hide from Front End', 'sharikov-ministries'); ?>' +
                '</label>' +
                '<label style="display: block; margin-top: 4px;">' +
                '<input type="checkbox" name="interest_groups[' + groupIdx + '][options][' + optionIdx + '][auto_check]" value="1">' +
                '<?php _e('Auto-Check by Default', 'sharikov-ministries'); ?>' +
                '</label>' +
                '<label style="display: block; margin-top: 4px;">' +
                '<input type="checkbox" name="interest_groups[' + groupIdx + '][options][' + optionIdx + '][auto_check_lock]" value="1">' +
                '<?php _e('Auto-Check by Default and Do Not Allow Uncheck', 'sharikov-ministries'); ?>' +
                '</label>' +
                '<button type="button" class="button remove-option" style="margin-top: 10px;"><?php _e('Remove Option', 'sharikov-ministries'); ?></button>' +
                '</div>';
            $container.append(html);
            optionIndices[groupIdx] = optionIdx + 1;
        });
        
        $(document).on('click', '.remove-option', function() {
            $(this).closest('.option-row').remove();
        });
        
        // Handle dropdown change for tag selection
        $(document).on('change', '.mailchimp-tag-select', function() {
            var $select = $(this);
            var $customInput = $select.siblings('.mailchimp-tag-custom');
            
            if ($select.val() === '__custom__') {
                $customInput.show().prop('required', true);
                $select.prop('required', false);
            } else if ($select.val()) {
                $customInput.hide().prop('required', false).val('');
                $select.prop('required', true);
            }
        });
    });
    </script>
    <?php
}

// Render additional tags settings
function sharikov_ministries_render_additional_tags_settings() {
    if (isset($_POST['sharikov_ministries_save_additional_tags']) && current_user_can('manage_options')) {
        check_admin_referer('sharikov_ministries_additional_tags_nonce');
        
        $additional_tags = [];
        if (isset($_POST['additional_tags']) && is_array($_POST['additional_tags'])) {
            foreach ($_POST['additional_tags'] as $tag) {
                // Check if custom tag was entered, otherwise use dropdown value
                $tag_name = '';
                if (!empty($tag['tag_name_custom'])) {
                    $tag_name = sanitize_text_field($tag['tag_name_custom']);
                } elseif (!empty($tag['tag_name']) && $tag['tag_name'] !== '__custom__') {
                    $tag_name = sanitize_text_field($tag['tag_name']);
                }
                
                if (!empty($tag_name)) {
                    $additional_tags[] = [
                        'tag_name' => $tag_name
                    ];
                }
            }
        }
        update_option('sharikov_ministries_additional_tags', $additional_tags);
        echo '<div class="notice notice-success is-dismissible"><p>' . __('Additional tags saved successfully.', 'sharikov-ministries') . '</p></div>';
    }
    
    $additional_tags = get_option('sharikov_ministries_additional_tags', []);
    
    // Get existing tags from Mailchimp for dropdown
    $existing_tags = [];
    $options = get_option('sharikov_ministries_settings');
    $api_key = isset($options['mailchimp_api_key']) ? $options['mailchimp_api_key'] : '';
    
    if (!empty($api_key)) {
        $lists = sharikov_ministries_mailchimp_api_request('lists?count=1', 'GET');
        if (!is_wp_error($lists) && !empty($lists['lists'])) {
            $list_id = $lists['lists'][0]['id'];
            $existing_tags = sharikov_ministries_mailchimp_get_existing_tags($list_id);
            sort($existing_tags);
        }
    }
    ?>
    
    <form method="post" action="<?php echo esc_url(admin_url('admin.php?page=sharikov-ministries&tab=settings')); ?>">
        <?php wp_nonce_field('sharikov_ministries_additional_tags_nonce'); ?>
        <p class="description"><?php _e('These tags will be applied to every new user who submits the challenge form.', 'sharikov-ministries'); ?></p>
        <div id="additional-tags-container">
            <?php if (!empty($additional_tags)): ?>
                <?php foreach ($additional_tags as $index => $tag): ?>
                    <div class="additional-tag-row" style="margin-bottom: 15px; padding: 15px; background: #f9f9f9; border: 1px solid #ddd; border-radius: 4px;">
                        <label style="display: block;">
                            <strong><?php _e('Tag Name:', 'sharikov-ministries'); ?></strong>
                            <?php 
                            $current_tag = $tag['tag_name'] ?? '';
                            $is_custom_tag = !empty($current_tag) && !in_array($current_tag, $existing_tags);
                            ?>
                            <?php if (!empty($existing_tags)): ?>
                                <select name="additional_tags[<?php echo esc_attr($index); ?>][tag_name]" class="mailchimp-tag-select regular-text" style="width: 100%; max-width: 400px;" <?php echo $is_custom_tag ? '' : 'required'; ?>>
                                    <option value=""><?php _e('-- Select a tag --', 'sharikov-ministries'); ?></option>
                                    <?php foreach ($existing_tags as $tag_option): ?>
                                        <option value="<?php echo esc_attr($tag_option); ?>" <?php selected($current_tag, $tag_option); ?>>
                                            <?php echo esc_html($tag_option); ?>
                                        </option>
                                    <?php endforeach; ?>
                                    <option value="__custom__" <?php selected($is_custom_tag, true); ?>><?php _e('-- Enter custom tag name --', 'sharikov-ministries'); ?></option>
                                </select>
                                <input type="text" name="additional_tags[<?php echo esc_attr($index); ?>][tag_name_custom]" value="<?php echo esc_attr($is_custom_tag ? $current_tag : ''); ?>" class="mailchimp-tag-custom regular-text" style="width: 100%; max-width: 400px; margin-top: 5px; <?php echo $is_custom_tag ? '' : 'display: none;'; ?>" placeholder="<?php _e('Enter tag name manually', 'sharikov-ministries'); ?>" <?php echo $is_custom_tag ? 'required' : ''; ?>>
                            <?php else: ?>
                                <input type="text" name="additional_tags[<?php echo esc_attr($index); ?>][tag_name]" value="<?php echo esc_attr($current_tag); ?>" class="regular-text" required>
                            <?php endif; ?>
                        </label>
                        <button type="button" class="button remove-additional-tag" style="margin-top: 10px;"><?php _e('Remove', 'sharikov-ministries'); ?></button>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <button type="button" id="add-additional-tag" class="button" style="margin-top: 15px;"><?php _e('Add Tag', 'sharikov-ministries'); ?></button>
        <p class="submit">
            <input type="submit" name="sharikov_ministries_save_additional_tags" class="button button-primary" value="<?php _e('Save Additional Tags', 'sharikov-ministries'); ?>">
        </p>
    </form>
    
    <script>
    jQuery(document).ready(function($) {
        var tagIndex = <?php echo count($additional_tags); ?>;
        
        $('#add-additional-tag').on('click', function() {
            var html = '<div class="additional-tag-row" style="margin-bottom: 15px; padding: 15px; background: #f9f9f9; border: 1px solid #ddd; border-radius: 4px;">' +
                '<label style="display: block;">' +
                '<strong><?php _e('Tag Name:', 'sharikov-ministries'); ?></strong>' +
                '<input type="text" name="additional_tags[' + tagIndex + '][tag_name]" value="" class="regular-text" required>' +
                '</label>' +
                '<button type="button" class="button remove-additional-tag" style="margin-top: 10px;"><?php _e('Remove', 'sharikov-ministries'); ?></button>' +
                '</div>';
            $('#additional-tags-container').append(html);
            tagIndex++;
        });
        
        $(document).on('click', '.remove-additional-tag', function() {
            $(this).closest('.additional-tag-row').remove();
        });
        
        // Handle dropdown change for tag selection
        $(document).on('change', '.mailchimp-tag-select', function() {
            var $select = $(this);
            var $customInput = $select.siblings('.mailchimp-tag-custom');
            
            if ($select.val() === '__custom__') {
                $customInput.show().prop('required', true);
                $select.prop('required', false);
            } else if ($select.val()) {
                $customInput.hide().prop('required', false).val('');
                $select.prop('required', true);
            }
        });
    });
    </script>
    <?php
}

// Mailchimp API helper functions
function sharikov_ministries_get_mailchimp_data_center($api_key) {
    // Mailchimp API key format: xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx-us1
    // Data center is the last part after the final dash
    $parts = explode('-', $api_key);
    return !empty($parts) ? end($parts) : '';
}

function sharikov_ministries_mailchimp_api_request($endpoint, $method = 'GET', $data = []) {
    $options = get_option('sharikov_ministries_settings');
    $api_key = isset($options['mailchimp_api_key']) ? $options['mailchimp_api_key'] : '';
    $debug_mode = isset($options['mailchimp_debug_mode']) ? $options['mailchimp_debug_mode'] : '0';
    
    if (empty($api_key)) {
        return new WP_Error('no_api_key', __('Mailchimp API key is not configured.', 'sharikov-ministries'));
    }
    
    $data_center = sharikov_ministries_get_mailchimp_data_center($api_key);
    if (empty($data_center)) {
        return new WP_Error('invalid_api_key', __('Invalid Mailchimp API key format.', 'sharikov-ministries'));
    }
    
    $url = 'https://' . $data_center . '.api.mailchimp.com/3.0/' . ltrim($endpoint, '/');
    
    $args = [
        'method' => $method,
        'headers' => [
            'Authorization' => 'Basic ' . base64_encode('user:' . $api_key),
            'Content-Type' => 'application/json',
        ],
        'timeout' => 30,
    ];
    
    if (!empty($data) && in_array($method, ['POST', 'PUT', 'PATCH'])) {
        $args['body'] = json_encode($data);
    }
    
    // Store debug data if debug mode is enabled
    $debug_data = null;
    if ($debug_mode === '1') {
        $debug_data = [
            'endpoint' => $endpoint,
            'method' => $method,
            'url' => $url,
            'request_data' => $data,
            'request_headers' => [
                'Authorization' => 'Basic [REDACTED]',
                'Content-Type' => 'application/json',
            ],
            'timestamp' => current_time('mysql'),
        ];
    }
    
    $response = wp_remote_request($url, $args);
    
    if (is_wp_error($response)) {
        if ($debug_mode === '1' && $debug_data) {
            $debug_data['response_error'] = $response->get_error_message();
            sharikov_ministries_store_debug_data($debug_data);
        }
        return $response;
    }
    
    $body = wp_remote_retrieve_body($response);
    $code = wp_remote_retrieve_response_code($response);
    $response_headers = wp_remote_retrieve_headers($response);
    
    $decoded = json_decode($body, true);
    
    // Store debug data if debug mode is enabled
    if ($debug_mode === '1' && $debug_data) {
        $debug_data['response_code'] = $code;
        $debug_data['response_body'] = $decoded;
        $debug_data['response_headers'] = $response_headers->getAll();
        sharikov_ministries_store_debug_data($debug_data);
    }
    
    if ($code >= 200 && $code < 300) {
        return $decoded;
    } else {
        // Enhanced error message extraction
        $error_message = __('Unknown Mailchimp API error.', 'sharikov-ministries');
        if (isset($decoded['detail'])) {
            $error_message = $decoded['detail'];
        } elseif (isset($decoded['title'])) {
            $error_message = $decoded['title'];
        } elseif (isset($decoded['message'])) {
            $error_message = $decoded['message'];
        } elseif (!empty($body)) {
            // If we can't decode JSON, use raw body
            $error_message = $body;
        }
        
        // Log full error details if debug mode is enabled
        $options = get_option('sharikov_ministries_settings');
        $debug_mode = isset($options['mailchimp_debug_mode']) ? $options['mailchimp_debug_mode'] : '0';
        if ($debug_mode === '1') {
            error_log('Mailchimp API Error Details:');
            error_log('  Status Code: ' . $code);
            error_log('  Error Message: ' . $error_message);
            error_log('  Full Response: ' . json_encode($decoded, JSON_PRETTY_PRINT));
            error_log('  Raw Response Body: ' . $body);
        }
        
        return new WP_Error('mailchimp_api_error', $error_message, ['code' => $code, 'response' => $decoded, 'raw_body' => $body]);
    }
}

// Store debug data for frontend display
function sharikov_ministries_store_debug_data($debug_data) {
    // Get debug ID from POST or use a static variable to track it during the request
    static $debug_id = null;
    
    if ($debug_id === null) {
        $debug_id = isset($_POST['sharikov_ministries_debug_id']) ? sanitize_text_field($_POST['sharikov_ministries_debug_id']) : '';
        
        if (empty($debug_id) && isset($_POST['sharikov_ministries_form_submit'])) {
            // Generate a unique ID for this form submission
            $debug_id = 'debug_' . time() . '_' . wp_generate_password(8, false);
        }
    }
    
    if (empty($debug_id)) {
        return; // Can't store without an ID
    }
    
    $debug_key = 'sharikov_ministries_debug_' . $debug_id;
    $existing_debug = get_transient($debug_key);
    
    if ($existing_debug === false) {
        $existing_debug = [];
    }
    
    $existing_debug[] = $debug_data;
    set_transient($debug_key, $existing_debug, 300); // Store for 5 minutes
}

// Get debug data for current form submission
function sharikov_ministries_get_debug_data() {
    // First try to get debug_id from POST
    $debug_id = isset($_POST['sharikov_ministries_debug_id']) ? sanitize_text_field($_POST['sharikov_ministries_debug_id']) : '';
    
    // If not in POST, try to get it from the transient we stored during form submission
    if (empty($debug_id)) {
        $debug_id = get_transient('sharikov_ministries_current_debug_id');
        if ($debug_id) {
            // Clear the transient after retrieving
            delete_transient('sharikov_ministries_current_debug_id');
        }
    }
    
    // Fallback: try to find the most recent debug data by searching transients
    if (empty($debug_id) && isset($_POST['sharikov_ministries_form_submit'])) {
        global $wpdb;
        $transient_prefix = '_transient_sharikov_ministries_debug_';
        $transients = $wpdb->get_results(
            $wpdb->prepare(
                "SELECT option_name FROM {$wpdb->options} 
                WHERE option_name LIKE %s 
                ORDER BY option_id DESC 
                LIMIT 1",
                $transient_prefix . '%'
            )
        );
        
        if (!empty($transients)) {
            $transient_name = $transients[0]->option_name;
            // Extract debug_id from transient name (remove prefix)
            $debug_id = str_replace($transient_prefix, '', $transient_name);
        }
    }
    
    if (empty($debug_id)) {
        return [];
    }
    
    $debug_key = 'sharikov_ministries_debug_' . $debug_id;
    $debug_data = get_transient($debug_key);
    
    // Clear debug data after retrieving
    if ($debug_data !== false) {
        delete_transient($debug_key);
    }
    
    return $debug_data !== false ? $debug_data : [];
}

// Get existing tags from Mailchimp list by checking members
// Note: Mailchimp doesn't have a direct "list all tags" endpoint
// We check a sample of members to see what tags are in use
function sharikov_ministries_mailchimp_get_existing_tags($list_id) {
    $existing_tags = [];
    
    // Get a sample of members (first 100) to check their tags
    $members = sharikov_ministries_mailchimp_api_request("lists/{$list_id}/members?count=100&status=subscribed", 'GET');
    
    if (!is_wp_error($members) && !empty($members['members'])) {
        foreach ($members['members'] as $member) {
            if (!empty($member['tags']) && is_array($member['tags'])) {
                foreach ($member['tags'] as $tag) {
                    if (isset($tag['name'])) {
                        $existing_tags[$tag['name']] = true;
                    }
                }
            }
        }
    }
    
    return array_keys($existing_tags);
}

// Check if a tag exists in Mailchimp list
function sharikov_ministries_mailchimp_tag_exists($list_id, $tag_name) {
    $existing_tags = sharikov_ministries_mailchimp_get_existing_tags($list_id);
    return in_array($tag_name, $existing_tags, true);
}

// Format phone number to E.164 format (required by Mailchimp for SMS)
function sharikov_ministries_format_phone_e164($phone) {
    // Remove all non-digit characters except +
    $phone = preg_replace('/[^\d+]/', '', $phone);
    
    // If it doesn't start with +, assume US number and add +1
    if (!preg_match('/^\+/', $phone)) {
        // Remove leading 1 if present
        if (substr($phone, 0, 1) === '1' && strlen($phone) === 11) {
            $phone = substr($phone, 1);
        }
        // Add +1 for US numbers
        $phone = '+1' . $phone;
    }
    
    return $phone;
}

// Send SMS message to a Mailchimp contact
// Note: Mailchimp's SMS API may require SMS Marketing to be enabled and approved in your account
// The actual endpoint may vary based on Mailchimp's API version and SMS feature availability
function sharikov_ministries_send_sms_message($list_id, $subscriber_hash, $phone_number, $message) {
    // Mailchimp SMS API endpoint for sending messages
    // Note: Mailchimp may require SMS Marketing to be enabled and approved in your account
    $sms_data = [
        'to_number' => $phone_number,
        'message' => sanitize_text_field($message),
    ];
    
    // Try to send via Mailchimp's SMS API
    // Mailchimp's SMS API endpoint structure may vary
    // Common endpoints might be:
    // - lists/{list_id}/members/{subscriber_hash}/sms
    // - sms/send
    // - campaigns/{campaign_id}/sms
    $result = sharikov_ministries_mailchimp_api_request("lists/{$list_id}/members/{$subscriber_hash}/sms", 'POST', $sms_data);
    
    // If that endpoint doesn't work, try alternative endpoints
    if (is_wp_error($result)) {
        // Try alternative endpoint structure
        $result = sharikov_ministries_mailchimp_api_request("sms/send", 'POST', [
            'list_id' => $list_id,
            'subscriber_hash' => $subscriber_hash,
            'to_number' => $phone_number,
            'message' => sanitize_text_field($message),
        ]);
        
        // If still failing, log for debugging
        if (is_wp_error($result)) {
            error_log('Mailchimp SMS API: Primary endpoint failed. Error: ' . $result->get_error_message());
            error_log('SMS message attempted: "' . $message . '" to ' . $phone_number);
            error_log('Note: Mailchimp SMS may require SMS Marketing to be enabled and approved in your account.');
            error_log('Note: You may need to set up SMS campaigns in Mailchimp instead of sending individual messages via API.');
        }
    }
    
    return $result;
}

// Add contact to Mailchimp and apply tag
// Returns array with 'result' (WP_Error or success data) and 'tags_applied' (array of all tags applied)
// Uses the new /marketing/contacts endpoint for proper phone number support
function sharikov_ministries_add_to_mailchimp_with_tag($email, $name, $tag_id, $phone = '', $challenge_interests = [], $sms_optin = false) {
    // Debug: Log phone number at function entry
    $options = get_option('sharikov_ministries_settings');
    $debug_mode = isset($options['mailchimp_debug_mode']) ? $options['mailchimp_debug_mode'] : '0';
    if ($debug_mode === '1') {
        error_log('sharikov_ministries_add_to_mailchimp_with_tag - Phone Number Debug:');
        error_log('  Phone parameter received: ' . var_export($phone, true));
        error_log('  Phone empty check: ' . (empty($phone) ? 'YES (empty)' : 'NO (has value)'));
        error_log('  SMS opt-in parameter: ' . ($sms_optin ? 'YES' : 'NO'));
    }
    
    // Split name into first and last name
    $name_parts = explode(' ', $name, 2);
    $first_name = $name_parts[0];
    $last_name = isset($name_parts[1]) ? $name_parts[1] : '';
    
    // Get the list ID from settings, or fall back to getting the first list
    $list_id = isset($options['mailchimp_list_id']) && !empty($options['mailchimp_list_id']) 
        ? sanitize_text_field($options['mailchimp_list_id']) 
        : '';
    
    // If no list ID in settings, get the default audience/list
    if (empty($list_id)) {
        $lists = sharikov_ministries_mailchimp_api_request('lists?count=1', 'GET');
        
        if (is_wp_error($lists) || empty($lists['lists'])) {
            return new WP_Error('no_lists', __('Could not retrieve Mailchimp lists. Please ensure your API key is valid or set the Audience ID in settings.', 'sharikov-ministries'));
        }
        
        $list_id = $lists['lists'][0]['id'];
        
        if ($debug_mode === '1') {
            error_log('  No list ID in settings - using first list from API: ' . $list_id);
        }
    } else {
        if ($debug_mode === '1') {
            error_log('  Using list ID from settings: ' . $list_id);
        }
    }
    
    // Validate tag name - warn if it looks like a numeric ID
    if (is_numeric($tag_id)) {
        error_log('Warning: Tag name "' . $tag_id . '" appears to be a numeric ID. Mailchimp tag names should be descriptive text (e.g., "English", "Spanish").');
    }
    
    // Verify the tag exists before applying it
    // Note: Mailchimp will auto-create tags if they don't exist
    // We check existing tags from members to see if this tag is already in use
    $tag_exists = sharikov_ministries_mailchimp_tag_exists($list_id, $tag_id);
    
    if (!$tag_exists) {
        error_log('Warning: Tag "' . $tag_id . '" was not found in existing tags. Mailchimp will create it automatically when applied. Make sure the tag name matches exactly (case-sensitive) with an existing tag in Mailchimp.');
    }
    
    // Build contact data for /marketing/contacts endpoint
    $contact_data = [
        'list_ids' => [$list_id],
        'email_address' => sanitize_email($email),
        'merge_fields' => [
            'FNAME' => $first_name,
            'LNAME' => $last_name,
        ],
    ];
    
    // Format phone number if provided (needed for SMS)
    $formatted_phone = '';
    if (!empty($phone)) {
        // Format phone number to E.164 format (required by Mailchimp for SMS)
        $formatted_phone = sharikov_ministries_format_phone_e164($phone);
        
        if ($debug_mode === '1') {
            error_log('  Phone number formatting:');
            error_log('    Original phone: ' . var_export($phone, true));
            error_log('    Formatted phone (E.164): ' . var_export($formatted_phone, true));
        }
        
        // Add phone number to contact data
        $contact_data['phone_number'] = $formatted_phone;
        
        // Also add to merge_fields PHONE if it exists as a merge field (keep original format)
        $contact_data['merge_fields']['PHONE'] = sanitize_text_field($phone);
        
        // Set SMS marketing consent if user explicitly opted in
        // This is REQUIRED for phone numbers to be saved properly
        if ($sms_optin) {
            $contact_data['sms_marketing_consent'] = [
                'marketing_permission' => true,
                'marketing_permission_timestamp' => gmdate('c'), // ISO 8601 format
                'marketing_permission_source' => 'Sharikov Ministries challenge form SMS opt-in checkbox'
            ];
            
            if ($debug_mode === '1') {
                error_log('  SMS marketing consent added (user opted in)');
            }
        } else {
            // Even if not opted in, we can still save the phone number
            // but without marketing consent, they won't receive SMS marketing
            if ($debug_mode === '1') {
                error_log('  SMS marketing consent NOT added (user did not opt in)');
            }
        }
        
        if ($debug_mode === '1') {
            error_log('  Phone number added to contact_data:');
            error_log('    phone_number: ' . var_export($contact_data['phone_number'], true));
            error_log('    merge_fields[PHONE]: ' . var_export($contact_data['merge_fields']['PHONE'], true));
            error_log('    sms_marketing_consent: ' . (isset($contact_data['sms_marketing_consent']) ? json_encode($contact_data['sms_marketing_consent'], JSON_PRETTY_PRINT) : 'NOT SET'));
        }
    } else {
        if ($debug_mode === '1') {
            error_log('  Phone number is EMPTY - not adding to contact_data');
        }
    }
    
    if ($debug_mode === '1') {
        error_log('  Sending contact data to Mailchimp API:');
        error_log('    Endpoint: marketing/contacts');
        error_log('    Method: POST');
        error_log('    Contact data (full): ' . json_encode($contact_data, JSON_PRETTY_PRINT));
    }
    
    // Try the new /marketing/contacts endpoint first
    $result = sharikov_ministries_mailchimp_api_request('marketing/contacts', 'POST', $contact_data);
    
    // If we get a 404, the endpoint might not be available - fall back to older endpoint
    $use_fallback = false;
    if (is_wp_error($result)) {
        $error_data = $result->get_error_data();
        $error_code = isset($error_data['code']) ? $error_data['code'] : 0;
        
        if ($debug_mode === '1') {
            error_log('  Mailchimp API returned ERROR: ' . $result->get_error_message());
            error_log('    Error code: ' . $error_code);
            error_log('    Error data: ' . json_encode($error_data, JSON_PRETTY_PRINT));
        }
        
        // If 404, try fallback to older endpoint
        if ($error_code === 404) {
            if ($debug_mode === '1') {
                error_log('  Received 404 error - /marketing/contacts endpoint not available. Trying fallback to /lists/{list_id}/members endpoint.');
            }
            $use_fallback = true;
        } else {
            // For other errors, return immediately
            return ['result' => $result, 'tags_applied' => []];
        }
    }
    
    // Fallback to older endpoint if needed
    if ($use_fallback) {
        if ($debug_mode === '1') {
            error_log('  Using fallback endpoint: lists/{list_id}/members');
        }
        
        // Build payload for older endpoint
        $fallback_subscriber_hash = md5(strtolower($email));
        $fallback_data = [
            'email_address' => sanitize_email($email),
            'status' => 'subscribed',
            'merge_fields' => [
                'FNAME' => $first_name,
                'LNAME' => $last_name,
            ],
        ];
        
        // Add phone number to merge fields if provided
        if (!empty($phone)) {
            $fallback_data['merge_fields']['PHONE'] = sanitize_text_field($phone);
        }
        
        // For the older endpoint, we need to use PUT to create/update
        $result = sharikov_ministries_mailchimp_api_request("lists/{$list_id}/members/{$fallback_subscriber_hash}", 'PUT', $fallback_data);
        
        // After adding contact via older endpoint, add SMS phone number separately if provided
        if (!is_wp_error($result) && !empty($formatted_phone) && $sms_optin) {
            if ($debug_mode === '1') {
                error_log('  Adding SMS phone number via separate endpoint: lists/{list_id}/members/{subscriber_hash}/sms');
            }
            
            $sms_data = [
                'phone_number' => $formatted_phone,
                'marketing_permission' => true,
                'marketing_permission_timestamp' => gmdate('c'),
                'marketing_permission_source' => 'Sharikov Ministries challenge form SMS opt-in checkbox'
            ];
            
            $sms_result = sharikov_ministries_mailchimp_api_request("lists/{$list_id}/members/{$fallback_subscriber_hash}/sms", 'POST', $sms_data);
            
            if (is_wp_error($sms_result) && $debug_mode === '1') {
                error_log('  Failed to add SMS phone number: ' . $sms_result->get_error_message());
            } elseif ($debug_mode === '1') {
                error_log('  SMS phone number added successfully');
            }
        }
    }
    
    if ($debug_mode === '1') {
        if (is_wp_error($result)) {
            error_log('  Mailchimp API returned ERROR (after fallback attempt): ' . $result->get_error_message());
        } else {
            error_log('  Mailchimp API response received:');
            error_log('    Response has phone_number: ' . (isset($result['phone_number']) ? 'YES (' . var_export($result['phone_number'], true) . ')' : 'NO'));
            error_log('    Response has sms_marketing_consent: ' . (isset($result['sms_marketing_consent']) ? 'YES' : 'NO'));
            if (isset($result['sms_marketing_consent'])) {
                error_log('    sms_marketing_consent: ' . json_encode($result['sms_marketing_consent'], JSON_PRETTY_PRINT));
            }
            error_log('    Response has merge_fields: ' . (isset($result['merge_fields']) ? 'YES' : 'NO'));
            if (isset($result['merge_fields']['PHONE'])) {
                error_log('    Response merge_fields[PHONE]: ' . var_export($result['merge_fields']['PHONE'], true));
            }
            error_log('    Full response (phone-related fields): ' . json_encode([
                'phone_number' => $result['phone_number'] ?? 'NOT SET',
                'sms_marketing_consent' => $result['sms_marketing_consent'] ?? 'NOT SET',
                'merge_fields' => $result['merge_fields'] ?? 'NOT SET',
            ], JSON_PRETTY_PRINT));
        }
    }
    
    if (is_wp_error($result)) {
        return ['result' => $result, 'tags_applied' => []];
    }
    
    // Get the contact's subscriber hash for tag operations
    $subscriber_hash = md5(strtolower($email));
    
    // Send SMS consent message if enabled and user opted in
    if ($sms_optin && !empty($phone) && !empty($formatted_phone)) {
        $consent_message_enabled = isset($options['sms_consent_message_enabled']) ? $options['sms_consent_message_enabled'] : '0';
        
        if ($consent_message_enabled === '1') {
            $consent_message = isset($options['sms_consent_message_text']) && !empty($options['sms_consent_message_text']) 
                ? $options['sms_consent_message_text'] 
                : __('Thank you for signing up! Reply YES to confirm your subscription to receive SMS messages from us.', 'sharikov-ministries');
            
            // Send SMS message via Mailchimp API
            $sms_result = sharikov_ministries_send_sms_message($list_id, $subscriber_hash, $formatted_phone, $consent_message);
            
            if (is_wp_error($sms_result)) {
                error_log('Mailchimp SMS consent message failed: ' . $sms_result->get_error_message());
            }
        }
    }
    
    // Track all tags that will be applied
    $all_tags_applied = [];
    
    // Build initial tags array: language tag + additional tags
    $initial_tags = [
        [
            'name' => $tag_id,
            'status' => 'active'
        ]
    ];
    $all_tags_applied[] = $tag_id;
    
    // Add additional tags from settings
    $additional_tags = sharikov_ministries_get_additional_tags();
    foreach ($additional_tags as $additional_tag) {
        $initial_tags[] = [
            'name' => $additional_tag,
            'status' => 'active'
        ];
        $all_tags_applied[] = $additional_tag;
    }
    
    // Apply initial tags
    $tag_data = [
        'tags' => $initial_tags
    ];
    
    $tag_result = sharikov_ministries_mailchimp_api_request("lists/{$list_id}/members/{$subscriber_hash}/tags", 'POST', $tag_data);
    
    if (is_wp_error($tag_result)) {
        // Log but don't fail - contact is added, tag might not apply
        error_log('Mailchimp tag application failed: ' . $tag_result->get_error_message());
        error_log('Contact added but tag may not have been applied. Tag name: ' . $tag_id);
        return ['result' => new WP_Error('tag_apply_failed', __('Contact added to Mailchimp, but tag could not be applied. Tag name: ', 'sharikov-ministries') . $tag_id), 'tags_applied' => $all_tags_applied];
    }
    
    // Apply challenge interest tags if any are selected
    if (!empty($challenge_interests)) {
        $interest_tags = [];
        
        foreach ($challenge_interests as $interest_label) {
            // Get the tag from settings
            $interest_tag = sharikov_ministries_get_interest_tag($interest_label);
            
            if (!empty($interest_tag)) {
                $interest_tags[] = [
                    'name' => $interest_tag,
                    'status' => 'active'
                ];
                $all_tags_applied[] = $interest_tag;
            }
        }
        
        if (!empty($interest_tags)) {
            $interest_tag_data = [
                'tags' => $interest_tags
            ];
            
            $interest_tag_result = sharikov_ministries_mailchimp_api_request("lists/{$list_id}/members/{$subscriber_hash}/tags", 'POST', $interest_tag_data);
            
            if (is_wp_error($interest_tag_result)) {
                // Log but don't fail - main tag is applied
                error_log('Mailchimp challenge interest tag application failed: ' . $interest_tag_result->get_error_message());
            }
        }
    }
    
    // Return result with all tags applied
    return ['result' => $result, 'tags_applied' => $all_tags_applied];
}

// Get challenge interest checkbox groups (from settings)
function sharikov_ministries_get_challenge_interests() {
    $interest_groups = get_option('sharikov_ministries_interest_groups', []);
    
    // If no groups configured, return empty array
    if (empty($interest_groups)) {
        return [];
    }
    
    // Normalize stored format to include visibility and auto-check flags
    $form_groups = [];
    foreach ($interest_groups as $group) {
        $options = [];
        if (isset($group['options']) && is_array($group['options'])) {
            foreach ($group['options'] as $option) {
                $options[] = [
                    'label' => $option['label'] ?? '',
                    'tag' => $option['tag'] ?? '',
                    'hide_front_end' => !empty($option['hide_front_end']),
                    'auto_check' => !empty($option['auto_check']),
                    'auto_check_lock' => !empty($option['auto_check_lock']),
                ];
            }
        }
        $form_groups[] = [
            'label' => $group['label'],
            'name' => $group['name'],
            'options' => $options,
            'hide_group_frontend' => !empty($group['hide_group_frontend']),
        ];
    }
    
    return $form_groups;
}

// Get tag for a challenge interest option
function sharikov_ministries_get_interest_tag($interest_label) {
    $interest_groups = get_option('sharikov_ministries_interest_groups', []);
    
    foreach ($interest_groups as $group) {
        foreach ($group['options'] as $option) {
            if ($option['label'] === $interest_label) {
                return $option['tag'];
            }
        }
    }
    
    return '';
}

// Get additional tags to apply to all users
function sharikov_ministries_get_additional_tags() {
    $additional_tags = get_option('sharikov_ministries_additional_tags', []);
    $tags = [];
    
    foreach ($additional_tags as $tag_data) {
        if (!empty($tag_data['tag_name'])) {
            $tags[] = $tag_data['tag_name'];
        }
    }
    
    return $tags;
}

// Challenge form shortcode
function sharikov_ministries_challenge_form_shortcode($atts) {
    // Handle form submission
    if (isset($_POST['sharikov_ministries_form_submit']) && wp_verify_nonce($_POST['sharikov_ministries_form_nonce'], 'sharikov_ministries_form')) {
        $name = sanitize_text_field($_POST['sharikov_ministries_name'] ?? '');
        $email = sanitize_email($_POST['sharikov_ministries_email'] ?? '');
        $phone = sanitize_text_field($_POST['sharikov_ministries_phone'] ?? '');
        $sms_optin = isset($_POST['sharikov_ministries_sms_optin']) && $_POST['sharikov_ministries_sms_optin'] === '1';
        $language = sanitize_text_field($_POST['sharikov_ministries_language'] ?? '');
        
        // Debug: Log phone number data at form submission
        $options = get_option('sharikov_ministries_settings');
        $debug_mode = isset($options['mailchimp_debug_mode']) ? $options['mailchimp_debug_mode'] : '0';
        if ($debug_mode === '1') {
            error_log('Sharikov Ministries Form Submission - Phone Number Debug:');
            error_log('  Raw phone from POST: ' . var_export($_POST['sharikov_ministries_phone'] ?? 'NOT SET', true));
            error_log('  Sanitized phone: ' . var_export($phone, true));
            error_log('  Phone empty check: ' . (empty($phone) ? 'YES (empty)' : 'NO (has value)'));
            error_log('  SMS opt-in: ' . ($sms_optin ? 'YES' : 'NO'));
        }
        
        // Get selected challenge interests
        $challenge_interests = [];
        $interest_groups = sharikov_ministries_get_challenge_interests();
        foreach ($interest_groups as $group) {
            if (isset($_POST[$group['name']]) && is_array($_POST[$group['name']])) {
                foreach ($_POST[$group['name']] as $value) {
                    $challenge_interests[] = sanitize_text_field($value);
                }
            }
        }
        // Ensure auto-locked interests are always included even if not posted
        foreach ($interest_groups as $group) {
            if (!isset($group['options']) || !is_array($group['options'])) {
                continue;
            }
            foreach ($group['options'] as $option) {
                if ((!empty($option['auto_check_lock']) || !empty($option['auto_check'])) && !empty($option['label'])) {
                    if (!in_array($option['label'], $challenge_interests, true)) {
                        $challenge_interests[] = $option['label'];
                    }
                }
            }
        }
        
        if (empty($name) || empty($email) || empty($language)) {
            $error_message = __('Please fill in all required fields.', 'sharikov-ministries');
        } else {
            // Get tag ID for selected language
            $languages = get_option('sharikov_ministries_languages', []);
            $tag_id = '';
            
            foreach ($languages as $lang) {
                if ($lang['name'] === $language) {
                    // Support both old workflow_id and new tag_id for backward compatibility
                    $tag_id = $lang['tag_id'] ?? $lang['workflow_id'] ?? '';
                    break;
                }
            }
            
            if (empty($tag_id)) {
                $error_message = __('Invalid language selection.', 'sharikov-ministries');
            } else {
                // Add to Mailchimp with tag and challenge interest tags
                $mailchimp_result = sharikov_ministries_add_to_mailchimp_with_tag($email, $name, $tag_id, $phone, $challenge_interests, $sms_optin);
                
                $result = is_array($mailchimp_result) ? $mailchimp_result['result'] : $mailchimp_result;
                $tags_applied = is_array($mailchimp_result) && isset($mailchimp_result['tags_applied']) ? $mailchimp_result['tags_applied'] : [];
                
                if (is_wp_error($result)) {
                    $error_message = __('Error submitting form. Please try again later.', 'sharikov-ministries');
                    error_log('Mailchimp error: ' . $result->get_error_message());
                } else {
                    // Save entry with all metadata including all tags applied
                    sharikov_ministries_save_entry($name, $email, $phone, $language, $tag_id, $challenge_interests, $tags_applied);
                    
                    // Check if debug mode is enabled and user is administrator
                    $options = get_option('sharikov_ministries_settings');
                    $debug_mode = isset($options['mailchimp_debug_mode']) ? $options['mailchimp_debug_mode'] : '0';
                    $is_admin = current_user_can('manage_options');
                    
                    // Store debug_id for later retrieval if debug mode is enabled
                    if ($debug_mode === '1' && $is_admin) {
                        $debug_id = isset($_POST['sharikov_ministries_debug_id']) ? sanitize_text_field($_POST['sharikov_ministries_debug_id']) : '';
                        if (!empty($debug_id)) {
                            // Store the debug_id in a transient so we can retrieve it even if POST is cleared
                            set_transient('sharikov_ministries_current_debug_id', $debug_id, 60);
                        }
                    }
                    
                    // If debug mode is enabled AND user is administrator, don't redirect - show debug info instead
                    if ($debug_mode === '1' && $is_admin) {
                        // Debug mode enabled for admin - show success message and debug info will be displayed below
                        $success_message = __('Form submitted successfully! Debug information is displayed below.', 'sharikov-ministries');
                    } else {
                        // Success - redirect to selected success page (or show success message if no redirect page)
                        $success_page = isset($options['success_page']) ? intval($options['success_page']) : 0;
                        
                        if ($success_page > 0) {
                            $redirect_url = get_permalink($success_page);
                            if ($redirect_url) {
                                wp_safe_redirect($redirect_url);
                                exit;
                            }
                        }
                        
                        // Fallback if no page selected or page doesn't exist
                        $error_message = __('Form submitted successfully, but redirect page is not configured. Please contact the administrator.', 'sharikov-ministries');
                    }
                }
            }
        }
    }
    
    // Track whether the form was submitted (for default checkbox states)
    $form_submitted = isset($_POST['sharikov_ministries_form_submit']);
    
    // Get languages for dropdown
    $languages = get_option('sharikov_ministries_languages', []);
    
    ob_start();
    ?>
    <div class="sharikov-ministries-challenge-form" style="max-width: 600px; margin: 20px auto; padding: 30px; background: #fff; border: 1px solid #ddd; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
        <?php if (isset($error_message)): ?>
            <div class="sharikov-ministries-error" style="padding: 15px; margin-bottom: 20px; background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; border-radius: 4px;">
                <?php echo esc_html($error_message); ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($success_message)): ?>
            <div class="sharikov-ministries-success" style="padding: 15px; margin-bottom: 20px; background: #d4edda; color: #155724; border: 1px solid #c3e6cb; border-radius: 4px;">
                <?php echo esc_html($success_message); ?>
            </div>
        <?php endif; ?>
        
        <form method="post" action="">
            <?php wp_nonce_field('sharikov_ministries_form', 'sharikov_ministries_form_nonce'); ?>
            <?php
            // Generate unique debug ID for this form submission if debug mode is enabled
            $options = get_option('sharikov_ministries_settings');
            $debug_mode = isset($options['mailchimp_debug_mode']) ? $options['mailchimp_debug_mode'] : '0';
            if ($debug_mode === '1') {
                $debug_id = isset($_POST['sharikov_ministries_debug_id']) ? sanitize_text_field($_POST['sharikov_ministries_debug_id']) : 'debug_' . time() . '_' . wp_generate_password(8, false);
                echo '<input type="hidden" name="sharikov_ministries_debug_id" value="' . esc_attr($debug_id) . '">';
            }
            ?>
            
            <div style="margin-bottom: 20px;">
                <label for="sharikov_ministries_name" style="display: block; margin-bottom: 8px; font-weight: bold;">
                    <?php _e('Name:', 'sharikov-ministries'); ?> <span style="color: red;">*</span>
                </label>
                <input type="text" id="sharikov_ministries_name" name="sharikov_ministries_name" 
                       value="<?php echo isset($_POST['sharikov_ministries_name']) ? esc_attr($_POST['sharikov_ministries_name']) : ''; ?>" 
                       required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 4px; font-size: 16px;">
            </div>
            
            <div style="margin-bottom: 20px;">
                <label for="sharikov_ministries_email" style="display: block; margin-bottom: 8px; font-weight: bold;">
                    <?php _e('Email:', 'sharikov-ministries'); ?> <span style="color: red;">*</span>
                </label>
                <input type="email" id="sharikov_ministries_email" name="sharikov_ministries_email" 
                       value="<?php echo isset($_POST['sharikov_ministries_email']) ? esc_attr($_POST['sharikov_ministries_email']) : ''; ?>" 
                       required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 4px; font-size: 16px;">
            </div>
            
            <div style="margin-bottom: 20px;">
                <label for="sharikov_ministries_phone" style="display: block; margin-bottom: 8px; font-weight: bold;">
                    <?php _e('Phone:', 'sharikov-ministries'); ?>
                </label>
                <input type="tel" id="sharikov_ministries_phone" name="sharikov_ministries_phone" 
                       value="<?php echo isset($_POST['sharikov_ministries_phone']) ? esc_attr($_POST['sharikov_ministries_phone']) : ''; ?>" 
                       style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 4px; font-size: 16px;">
            </div>
            
            <?php
            // Check if SMS opt-in is enabled
            $options = get_option('sharikov_ministries_settings');
            $sms_optin_enabled = isset($options['sms_optin_enabled']) ? $options['sms_optin_enabled'] : '0';
            
            if ($sms_optin_enabled === '1'):
            ?>
            <div style="margin-bottom: 20px;">
                <label style="display: flex; align-items: flex-start; cursor: pointer;">
                    <input type="checkbox" 
                           id="sharikov_ministries_sms_optin" 
                           name="sharikov_ministries_sms_optin" 
                           value="1"
                           <?php 
                           // Default to checked, but respect user's choice if form was previously submitted
                           $is_checked = true; // Default checked
                           if (isset($_POST['sharikov_ministries_form_submit'])) {
                               // Form was submitted, use the POST value
                               $is_checked = isset($_POST['sharikov_ministries_sms_optin']) && $_POST['sharikov_ministries_sms_optin'] === '1';
                           }
                           checked($is_checked); 
                           ?>
                           style="margin-right: 8px; margin-top: 3px; width: 18px; height: 18px; flex-shrink: 0;">
                    <span>
                        <strong><?php _e('I agree to receive SMS text messages', 'sharikov-ministries'); ?></strong>
                        <br>
                        <small style="color: #666; font-size: 13px;">
                            <?php 
                            $sms_optin_text = isset($options['sms_optin_text']) && !empty($options['sms_optin_text']) 
                                ? $options['sms_optin_text'] 
                                : __('By checking this box, you consent to receive SMS marketing messages. Message and data rates may apply. Reply STOP to opt out.', 'sharikov-ministries');
                            echo esc_html($sms_optin_text); 
                            ?>
                        </small>
                    </span>
                </label>
            </div>
            <?php endif; ?>
            
            <?php 
            // Display challenge interest checkbox groups
            $interest_groups = sharikov_ministries_get_challenge_interests();
            foreach ($interest_groups as $group): 
                if (!empty($group['hide_group_frontend'])) {
                    continue;
                }
            ?>
                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 10px; font-weight: bold;">
                        <?php echo esc_html($group['label']); ?>
                    </label>
                    <div style="display: flex; flex-direction: column; gap: 10px;">
                        <?php foreach ($group['options'] as $option): ?>
                            <?php
                            $value = $option['label'];
                            $label = $option['label'];
                            
                            // Skip options hidden from front end
                            if (empty($value) || !empty($option['hide_front_end'])) {
                                continue;
                            }
                            
                            // Determine checked state
                            $user_checked = isset($_POST[$group['name']]) && is_array($_POST[$group['name']]) && in_array($value, $_POST[$group['name']]);
                            $is_auto_check = !empty($option['auto_check']);
                            $is_auto_locked = !empty($option['auto_check_lock']);
                            
                            // If auto-locked, always treat as checked; if form submitted, use user selection; otherwise check if auto-check is enabled
                            if ($is_auto_locked) {
                                $should_be_checked = true;
                            } elseif ($form_submitted) {
                                $should_be_checked = $user_checked; // Respect user's selection after form submit
                            } else {
                                $should_be_checked = $is_auto_check; // Auto-check on initial load if enabled
                            }
                            ?>
                            <label style="display: flex; align-items: center; cursor: pointer;">
                                <input type="checkbox" 
                                       name="<?php echo esc_attr($group['name']); ?>[]" 
                                       value="<?php echo esc_attr($value); ?>"
                                       <?php checked($should_be_checked); ?>
                                       <?php echo $is_auto_locked ? ' data-auto-lock="1"' : ''; ?>
                                       style="margin-right: 8px; width: 18px; height: 18px;">
                                <span><?php echo esc_html($label); ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
            
            <div style="margin-bottom: 20px;">
                <label for="sharikov_ministries_language" style="display: block; margin-bottom: 8px; font-weight: bold;">
                    <?php _e('Language:', 'sharikov-ministries'); ?> <span style="color: red;">*</span>
                </label>
                <select id="sharikov_ministries_language" name="sharikov_ministries_language" 
                        required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 4px; font-size: 16px;">
                    <option value=""><?php _e('-- Select Language --', 'sharikov-ministries'); ?></option>
                    <?php foreach ($languages as $lang): ?>
                        <option value="<?php echo esc_attr($lang['name']); ?>" 
                                <?php selected(isset($_POST['sharikov_ministries_language']) && $_POST['sharikov_ministries_language'] === $lang['name']); ?>>
                            <?php echo esc_html($lang['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div>
                <button type="submit" name="sharikov_ministries_form_submit" 
                        style="width: 100%; padding: 15px; background: #0073aa; color: #fff; border: none; border-radius: 4px; font-size: 16px; font-weight: bold; cursor: pointer;">
                    <?php _e('Sign me up!', 'sharikov-ministries'); ?>
                </button>
            </div>
        </form>
        <script>
        (function() {
            var container = document.querySelector('.sharikov-ministries-challenge-form');
            if (!container) {
                return;
            }

            var lockedCheckboxes = container.querySelectorAll('input[type="checkbox"][data-auto-lock="1"]');
            lockedCheckboxes.forEach(function(cb) {
                // Ensure they start checked
                cb.checked = true;

                // Prevent user from unchecking or toggling
                cb.addEventListener('click', function(e) {
                    cb.checked = true;
                    e.preventDefault();
                    e.stopPropagation();
                });

                cb.addEventListener('change', function() {
                    cb.checked = true;
                });
            });
        })();
        </script>
        <?php
        // Display debug info if debug mode is enabled, form was submitted, and user is an administrator
        $options = get_option('sharikov_ministries_settings');
        $debug_mode = isset($options['mailchimp_debug_mode']) ? $options['mailchimp_debug_mode'] : '0';
        $is_admin = current_user_can('manage_options');
        
        if ($debug_mode === '1' && isset($_POST['sharikov_ministries_form_submit']) && $is_admin) {
            $debug_info = sharikov_ministries_get_debug_data();
            
            // Debug: Log what we found
            $debug_id_from_post = isset($_POST['sharikov_ministries_debug_id']) ? sanitize_text_field($_POST['sharikov_ministries_debug_id']) : 'NOT IN POST';
            error_log('Debug Info Retrieval:');
            error_log('  Debug ID from POST: ' . $debug_id_from_post);
            error_log('  Debug info count: ' . count($debug_info));
            error_log('  Is admin: ' . ($is_admin ? 'YES' : 'NO'));
            error_log('  Debug mode: ' . ($debug_mode === '1' ? 'ENABLED' : 'DISABLED'));
            
            if (!empty($debug_info)) {
                ?>
                <div class="sharikov-ministries-debug-info" style="margin-top: 30px; padding: 20px; background: #f8f9fa; border: 2px solid #0073aa; border-radius: 4px;">
                    <h3 style="margin-top: 0; color: #0073aa;">
                        <span class="dashicons dashicons-info" style="vertical-align: middle;"></span>
                        <?php _e('Mailchimp API Debug Information', 'sharikov-ministries'); ?>
                    </h3>
                    
                    <?php
                    // Display phone number summary
                    $phone_from_post = isset($_POST['sharikov_ministries_phone']) ? sanitize_text_field($_POST['sharikov_ministries_phone']) : '';
                    $sms_optin_from_post = isset($_POST['sharikov_ministries_sms_optin']) && $_POST['sharikov_ministries_sms_optin'] === '1';
                    ?>
                    <div style="margin-bottom: 20px; padding: 15px; background: #fff; border: 1px solid #ddd; border-radius: 4px;">
                        <h4 style="margin-top: 0; color: #333;"><?php _e('Phone Number Summary', 'sharikov-ministries'); ?></h4>
                        <ul style="margin: 10px 0 0 0; padding-left: 20px;">
                            <li><strong><?php _e('Phone from form:', 'sharikov-ministries'); ?></strong> <?php echo !empty($phone_from_post) ? esc_html($phone_from_post) : '<span style="color: #d63638;">NOT PROVIDED</span>'; ?></li>
                            <li><strong><?php _e('SMS Opt-in checked:', 'sharikov-ministries'); ?></strong> <?php echo $sms_optin_from_post ? '<span style="color: #28a745;">YES</span>' : '<span style="color: #666;">NO</span>'; ?></li>
                            <?php
                            // Check if phone was found in any API response
                            $phone_found_in_response = false;
                            $phone_value_in_response = '';
                            $phone_in_merge_fields = false;
                            $phone_merge_field_value = '';
                            $sms_consent_found = false;
                            foreach ($debug_info as $debug) {
                                // Check for phone_number (new endpoint)
                                if (isset($debug['response_body']['phone_number']) && !empty($debug['response_body']['phone_number'])) {
                                    $phone_found_in_response = true;
                                    $phone_value_in_response = $debug['response_body']['phone_number'];
                                }
                                // Check for sms_phone_number (legacy endpoint)
                                if (!$phone_found_in_response && isset($debug['response_body']['sms_phone_number']) && !empty($debug['response_body']['sms_phone_number'])) {
                                    $phone_found_in_response = true;
                                    $phone_value_in_response = $debug['response_body']['sms_phone_number'];
                                }
                                if (isset($debug['response_body']['merge_fields']['PHONE']) && !empty($debug['response_body']['merge_fields']['PHONE'])) {
                                    $phone_in_merge_fields = true;
                                    $phone_merge_field_value = $debug['response_body']['merge_fields']['PHONE'];
                                }
                                if (isset($debug['response_body']['sms_marketing_consent'])) {
                                    $sms_consent_found = true;
                                }
                            }
                            ?>
                            <li><strong><?php _e('Phone in Mailchimp response (phone_number):', 'sharikov-ministries'); ?></strong> 
                                <?php if ($phone_found_in_response): ?>
                                    <span style="color: #28a745;">YES</span> (<?php echo esc_html($phone_value_in_response); ?>)
                                <?php else: ?>
                                    <span style="color: #d63638;">NO - Phone number was not returned in API response</span>
                                <?php endif; ?>
                            </li>
                            <li><strong><?php _e('SMS Marketing Consent in response:', 'sharikov-ministries'); ?></strong> 
                                <?php if ($sms_consent_found): ?>
                                    <span style="color: #28a745;">YES</span>
                                <?php else: ?>
                                    <span style="color: #d63638;">NO</span>
                                <?php endif; ?>
                            </li>
                            <li><strong><?php _e('Phone in Mailchimp response (merge_fields[PHONE]):', 'sharikov-ministries'); ?></strong> 
                                <?php if ($phone_in_merge_fields): ?>
                                    <span style="color: #28a745;">YES</span> (<?php echo esc_html($phone_merge_field_value); ?>)
                                <?php else: ?>
                                    <span style="color: #d63638;">NO</span>
                                <?php endif; ?>
                            </li>
                        </ul>
                        <p style="margin: 10px 0 0 0; padding: 10px; background: #e7f3ff; border-left: 4px solid #0073aa; border-radius: 3px; font-size: 13px;">
                            <strong><?php _e('Note:', 'sharikov-ministries'); ?></strong> <?php _e('Additional detailed phone number debugging information is logged to WordPress error logs. Check your debug.log file for step-by-step phone number processing details.', 'sharikov-ministries'); ?>
                        </p>
                    </div>
                    
                    <?php foreach ($debug_info as $index => $debug): ?>
                        <div style="margin-bottom: 25px; padding: 15px; background: #fff; border: 1px solid #ddd; border-radius: 4px;">
                            <h4 style="margin-top: 0; color: #333;">
                                <?php _e('API Request', 'sharikov-ministries'); ?> #<?php echo ($index + 1); ?>
                                <small style="color: #666; font-weight: normal;">
                                    (<?php echo esc_html($debug['timestamp']); ?>)
                                </small>
                            </h4>
                            
                            <div style="margin-bottom: 15px;">
                                <strong><?php _e('Endpoint:', 'sharikov-ministries'); ?></strong>
                                <code style="display: block; padding: 8px; background: #f5f5f5; border-radius: 3px; margin-top: 5px;">
                                    <?php echo esc_html($debug['endpoint']); ?>
                                </code>
                            </div>
                            
                            <div style="margin-bottom: 15px;">
                                <strong><?php _e('Method:', 'sharikov-ministries'); ?></strong>
                                <code style="padding: 4px 8px; background: #e7f3ff; border-radius: 3px; margin-left: 10px;">
                                    <?php echo esc_html($debug['method']); ?>
                                </code>
                            </div>
                            
                            <div style="margin-bottom: 15px;">
                                <strong><?php _e('Full URL:', 'sharikov-ministries'); ?></strong>
                                <code style="display: block; padding: 8px; background: #f5f5f5; border-radius: 3px; margin-top: 5px; word-break: break-all;">
                                    <?php echo esc_html($debug['url']); ?>
                                </code>
                            </div>
                            
                            <?php if (!empty($debug['request_data'])): ?>
                                <div style="margin-bottom: 15px;">
                                    <strong><?php _e('Request Data Sent:', 'sharikov-ministries'); ?></strong>
                                    <pre style="padding: 10px; background: #f5f5f5; border: 1px solid #ddd; border-radius: 3px; overflow-x: auto; font-size: 12px; margin-top: 5px;"><?php echo esc_html(json_encode($debug['request_data'], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)); ?></pre>
                            <?php 
                            // Highlight phone number fields in request data
                            if (isset($debug['request_data']['phone_number']) || isset($debug['request_data']['sms_phone_number']) || isset($debug['request_data']['merge_fields']['PHONE']) || isset($debug['request_data']['sms_marketing_consent'])): 
                            ?>
                                <div style="margin-top: 10px; padding: 10px; background: #e7f3ff; border-left: 4px solid #0073aa; border-radius: 3px;">
                                    <strong><?php _e('Phone Number in Request:', 'sharikov-ministries'); ?></strong>
                                    <ul style="margin: 5px 0 0 0; padding-left: 20px;">
                                        <?php if (isset($debug['request_data']['phone_number'])): ?>
                                            <li><strong>phone_number:</strong> <?php echo esc_html($debug['request_data']['phone_number']); ?></li>
                                        <?php elseif (isset($debug['request_data']['sms_phone_number'])): ?>
                                            <li><strong>sms_phone_number:</strong> <?php echo esc_html($debug['request_data']['sms_phone_number']); ?></li>
                                        <?php else: ?>
                                            <li><strong>phone_number:</strong> <span style="color: #d63638;">NOT SET</span></li>
                                        <?php endif; ?>
                                        <?php if (isset($debug['request_data']['sms_marketing_consent'])): ?>
                                            <li><strong>sms_marketing_consent:</strong> 
                                                <?php 
                                                $consent = $debug['request_data']['sms_marketing_consent'];
                                                if (isset($consent['marketing_permission']) && $consent['marketing_permission'] === true) {
                                                    echo '<span style="color: #28a745;">YES (opted in)</span>';
                                                    if (isset($consent['marketing_permission_source'])) {
                                                        echo ' - Source: ' . esc_html($consent['marketing_permission_source']);
                                                    }
                                                } else {
                                                    echo '<span style="color: #666;">NO (not opted in)</span>';
                                                }
                                                ?>
                                            </li>
                                        <?php else: ?>
                                            <li><strong>sms_marketing_consent:</strong> <span style="color: #d63638;">NOT SET</span></li>
                                        <?php endif; ?>
                                        <?php if (isset($debug['request_data']['merge_fields']['PHONE'])): ?>
                                            <li><strong>merge_fields[PHONE]:</strong> <?php echo esc_html($debug['request_data']['merge_fields']['PHONE']); ?></li>
                                        <?php else: ?>
                                            <li><strong>merge_fields[PHONE]:</strong> <span style="color: #d63638;">NOT SET</span></li>
                                        <?php endif; ?>
                                    </ul>
                                </div>
                            <?php endif; ?>
                                </div>
                            <?php endif; ?>
                            
                            <?php if (!empty($debug['request_headers'])): ?>
                                <div style="margin-bottom: 15px;">
                                    <strong><?php _e('Request Headers:', 'sharikov-ministries'); ?></strong>
                                    <pre style="padding: 10px; background: #f5f5f5; border: 1px solid #ddd; border-radius: 3px; overflow-x: auto; font-size: 12px; margin-top: 5px;"><?php echo esc_html(json_encode($debug['request_headers'], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)); ?></pre>
                                </div>
                            <?php endif; ?>
                            
                            <?php if (isset($debug['response_error'])): ?>
                                <div style="margin-bottom: 15px; padding: 10px; background: #fff3cd; border: 1px solid #ffc107; border-radius: 3px;">
                                    <strong style="color: #856404;"><?php _e('Response Error:', 'sharikov-ministries'); ?></strong>
                                    <div style="margin-top: 5px; color: #856404;">
                                        <?php echo esc_html($debug['response_error']); ?>
                                    </div>
                                </div>
                            <?php else: ?>
                                <div style="margin-bottom: 15px;">
                                    <strong><?php _e('Response Code:', 'sharikov-ministries'); ?></strong>
                                    <code style="padding: 4px 8px; background: <?php echo (isset($debug['response_code']) && $debug['response_code'] >= 200 && $debug['response_code'] < 300) ? '#d4edda' : '#f8d7da'; ?>; border-radius: 3px; margin-left: 10px;">
                                        <?php echo isset($debug['response_code']) ? esc_html($debug['response_code']) : 'N/A'; ?>
                                    </code>
                                </div>
                                
                                <?php if (!empty($debug['response_headers'])): ?>
                                    <div style="margin-bottom: 15px;">
                                        <strong><?php _e('Response Headers:', 'sharikov-ministries'); ?></strong>
                                        <pre style="padding: 10px; background: #f5f5f5; border: 1px solid #ddd; border-radius: 3px; overflow-x: auto; font-size: 12px; margin-top: 5px;"><?php echo esc_html(json_encode($debug['response_headers'], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)); ?></pre>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if (!empty($debug['response_body'])): ?>
                                    <div style="margin-bottom: 15px;">
                                        <strong><?php _e('Response Body Received:', 'sharikov-ministries'); ?></strong>
                                        <pre style="padding: 10px; background: #f5f5f5; border: 1px solid #ddd; border-radius: 3px; overflow-x: auto; font-size: 12px; margin-top: 5px; max-height: 400px; overflow-y: auto;"><?php echo esc_html(json_encode($debug['response_body'], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)); ?></pre>
                                        <?php 
                                        // Highlight phone number fields in response
                                        $has_phone_in_response = false;
                                        $phone_fields_found = [];
                                        
                                        if (isset($debug['response_body']['phone_number']) && !empty($debug['response_body']['phone_number'])) {
                                            $has_phone_in_response = true;
                                            $phone_fields_found[] = 'phone_number';
                                        }
                                        if (isset($debug['response_body']['sms_marketing_consent'])) {
                                            $phone_fields_found[] = 'sms_marketing_consent';
                                        }
                                        if (isset($debug['response_body']['merge_fields']['PHONE']) && !empty($debug['response_body']['merge_fields']['PHONE'])) {
                                            $has_phone_in_response = true;
                                            $phone_fields_found[] = 'merge_fields[PHONE]';
                                        }
                                        
                                        if ($has_phone_in_response || !empty($phone_fields_found)): 
                                        ?>
                                            <div style="margin-top: 10px; padding: 10px; background: <?php echo $has_phone_in_response ? '#d4edda' : '#fff3cd'; ?>; border-left: 4px solid <?php echo $has_phone_in_response ? '#28a745' : '#ffc107'; ?>; border-radius: 3px;">
                                                <strong><?php _e('Phone Number in Response:', 'sharikov-ministries'); ?></strong>
                                                <ul style="margin: 5px 0 0 0; padding-left: 20px;">
                                                    <?php if (isset($debug['response_body']['phone_number'])): ?>
                                                        <li><strong>phone_number:</strong> <?php echo !empty($debug['response_body']['phone_number']) ? esc_html($debug['response_body']['phone_number']) : '<span style="color: #d63638;">SET BUT EMPTY</span>'; ?></li>
                                                    <?php else: ?>
                                                        <li><strong>phone_number:</strong> <span style="color: #d63638;">NOT SET</span></li>
                                                    <?php endif; ?>
                                                    <?php if (isset($debug['response_body']['sms_marketing_consent'])): ?>
                                                        <li><strong>sms_marketing_consent:</strong> 
                                                            <?php 
                                                            $consent = $debug['response_body']['sms_marketing_consent'];
                                                            if (isset($consent['marketing_permission']) && $consent['marketing_permission'] === true) {
                                                                echo '<span style="color: #28a745;">YES (opted in)</span>';
                                                            } else {
                                                                echo '<span style="color: #666;">NO (not opted in)</span>';
                                                            }
                                                            ?>
                                                        </li>
                                                    <?php else: ?>
                                                        <li><strong>sms_marketing_consent:</strong> <span style="color: #d63638;">NOT SET</span></li>
                                                    <?php endif; ?>
                                                    <?php if (isset($debug['response_body']['merge_fields']['PHONE'])): ?>
                                                        <li><strong>merge_fields[PHONE]:</strong> <?php echo !empty($debug['response_body']['merge_fields']['PHONE']) ? esc_html($debug['response_body']['merge_fields']['PHONE']) : '<span style="color: #d63638;">SET BUT EMPTY</span>'; ?></li>
                                                    <?php else: ?>
                                                        <li><strong>merge_fields[PHONE]:</strong> <span style="color: #d63638;">NOT SET</span></li>
                                                    <?php endif; ?>
                                                </ul>
                                            </div>
                                        <?php elseif (strpos($debug['endpoint'], 'marketing/contacts') !== false || strpos($debug['endpoint'], '/members/') !== false): ?>
                                            <div style="margin-top: 10px; padding: 10px; background: #fff3cd; border-left: 4px solid #ffc107; border-radius: 3px;">
                                                <strong style="color: #856404;"><?php _e('Warning: Phone Number Not Found in Response', 'sharikov-ministries'); ?></strong>
                                                <p style="margin: 5px 0 0 0; color: #856404; font-size: 13px;">
                                                    <?php _e('This is a contact creation/update endpoint, but no phone number fields were found in the response. Check if the phone number was included in the request data above.', 'sharikov-ministries'); ?>
                                                </p>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
                <?php
            } else {
                // Debug mode is enabled but no debug data was found
                ?>
                <div class="sharikov-ministries-debug-info" style="margin-top: 30px; padding: 20px; background: #fff3cd; border: 2px solid #ffc107; border-radius: 4px;">
                    <h3 style="margin-top: 0; color: #856404;">
                        <span class="dashicons dashicons-warning" style="vertical-align: middle;"></span>
                        <?php _e('Debug Mode Enabled - No Debug Data Found', 'sharikov-ministries'); ?>
                    </h3>
                    <p style="color: #856404;">
                        <?php _e('Debug mode is enabled, but no API request/response data was captured. This could mean:', 'sharikov-ministries'); ?>
                    </p>
                    <ul style="color: #856404; margin-left: 20px;">
                        <li><?php _e('No API calls were made during form submission', 'sharikov-ministries'); ?></li>
                        <li><?php _e('The debug ID was not properly matched between storage and retrieval', 'sharikov-ministries'); ?></li>
                        <li><?php _e('The debug data expired (transients are cleared after 5 minutes)', 'sharikov-ministries'); ?></li>
                    </ul>
                    <p style="color: #856404; margin-top: 15px;">
                        <strong><?php _e('Debug ID from form:', 'sharikov-ministries'); ?></strong> 
                        <?php echo isset($_POST['sharikov_ministries_debug_id']) ? esc_html(sanitize_text_field($_POST['sharikov_ministries_debug_id'])) : __('Not found in POST data', 'sharikov-ministries'); ?>
                    </p>
                    <p style="color: #856404; margin-top: 10px; font-size: 13px;">
                        <?php _e('Check your WordPress error logs (debug.log) for detailed API request/response information.', 'sharikov-ministries'); ?>
                    </p>
                </div>
                <?php
            }
        }
        ?>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('sharikov-ministries-challenge-form', 'sharikov_ministries_challenge_form_shortcode');

// Get IP address
function sharikov_ministries_get_ip_address() {
    $ip_keys = ['HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'HTTP_X_FORWARDED', 'HTTP_X_CLUSTER_CLIENT_IP', 'HTTP_FORWARDED_FOR', 'HTTP_FORWARDED', 'REMOTE_ADDR'];
    
    foreach ($ip_keys as $key) {
        if (array_key_exists($key, $_SERVER) === true) {
            foreach (explode(',', $_SERVER[$key]) as $ip) {
                $ip = trim($ip);
                if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) !== false) {
                    return $ip;
                }
            }
        }
    }
    
    return isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : 'Unknown';
}

// Get IP location (cached)
function sharikov_ministries_get_ip_location($ip) {
    if (empty($ip) || $ip === 'Unknown') {
        return 'Unknown';
    }
    
    // Check cache first
    $cache_key = 'sharikov_ministries_ip_' . md5($ip);
    $cached = get_transient($cache_key);
    
    if ($cached !== false) {
        return $cached;
    }
    
    // Try to get location from IP
    $location = 'Unknown';
    
    // Use ipapi.co (free tier: 1000 requests/day)
    $response = wp_remote_get('https://ipapi.co/' . $ip . '/json/', [
        'timeout' => 5,
        'user-agent' => 'WordPress/Sharikov-Ministries'
    ]);
    
    if (!is_wp_error($response) && wp_remote_retrieve_response_code($response) === 200) {
        $body = wp_remote_retrieve_body($response);
        $data = json_decode($body, true);
        
        if (isset($data['city']) && isset($data['region'])) {
            $location = $data['city'] . ', ' . $data['region'] . ', ' . ($data['country_name'] ?? '');
        } elseif (isset($data['country_name'])) {
            $location = $data['country_name'];
        }
    }
    
    // Cache for 30 days
    set_transient($cache_key, $location, 30 * DAY_IN_SECONDS);
    
    return $location;
}

// Get browser info
function sharikov_ministries_get_browser_info() {
    $user_agent = isset($_SERVER['HTTP_USER_AGENT']) ? $_SERVER['HTTP_USER_AGENT'] : '';
    
    if (empty($user_agent)) {
        return 'Unknown';
    }
    
    $browser_info = [];
    
    // Detect browser
    if (preg_match('/MSIE|Trident/i', $user_agent)) {
        $browser_info[] = 'Internet Explorer';
    } elseif (preg_match('/Edge/i', $user_agent)) {
        $browser_info[] = 'Microsoft Edge';
    } elseif (preg_match('/Chrome/i', $user_agent)) {
        $browser_info[] = 'Chrome';
    } elseif (preg_match('/Safari/i', $user_agent)) {
        $browser_info[] = 'Safari';
    } elseif (preg_match('/Firefox/i', $user_agent)) {
        $browser_info[] = 'Firefox';
    } elseif (preg_match('/Opera|OPR/i', $user_agent)) {
        $browser_info[] = 'Opera';
    } else {
        $browser_info[] = 'Unknown Browser';
    }
    
    // Detect OS
    if (preg_match('/Windows/i', $user_agent)) {
        $browser_info[] = 'Windows';
    } elseif (preg_match('/Mac/i', $user_agent)) {
        $browser_info[] = 'macOS';
    } elseif (preg_match('/Linux/i', $user_agent)) {
        $browser_info[] = 'Linux';
    } elseif (preg_match('/Android/i', $user_agent)) {
        $browser_info[] = 'Android';
    } elseif (preg_match('/iPhone|iPad|iPod/i', $user_agent)) {
        $browser_info[] = 'iOS';
    }
    
    return implode(' on ', $browser_info);
}

// Save form entry
function sharikov_ministries_save_entry($name, $email, $phone, $language, $tag_id, $challenge_interests = [], $tags_applied = []) {
    $ip = sharikov_ministries_get_ip_address();
    $location = sharikov_ministries_get_ip_location($ip);
    $browser = sharikov_ministries_get_browser_info();
    $user_agent = isset($_SERVER['HTTP_USER_AGENT']) ? $_SERVER['HTTP_USER_AGENT'] : '';
    $referrer = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '';
    $page_url = isset($_SERVER['REQUEST_URI']) ? home_url($_SERVER['REQUEST_URI']) : '';
    
    $entry = [
        'id' => uniqid('entry_', true),
        'timestamp' => current_time('mysql'),
        'name' => $name,
        'email' => $email,
        'phone' => $phone,
        'language' => $language,
        'tag_id' => $tag_id,
        'challenge_interests' => $challenge_interests,
        'tags_applied' => $tags_applied, // All tags applied to Mailchimp
        'ip' => $ip,
        'location' => $location,
        'browser' => $browser,
        'user_agent' => $user_agent,
        'referrer' => $referrer,
        'page_url' => $page_url,
    ];
    
    $entries = get_option('sharikov_ministries_entries', []);
    array_unshift($entries, $entry); // Add to beginning
    
    // Keep only last 1000 entries
    $entries = array_slice($entries, 0, 1000);
    
    update_option('sharikov_ministries_entries', $entries);
}

// Export entries to CSV
function sharikov_ministries_export_entries_csv() {
    if (!current_user_can('manage_options')) {
        wp_die(__('You do not have permission to export entries.', 'sharikov-ministries'));
    }
    
    if (!isset($_GET['_wpnonce']) || !wp_verify_nonce($_GET['_wpnonce'], 'export_entries_csv')) {
        wp_die(__('Security check failed.', 'sharikov-ministries'));
    }
    
    $entries = get_option('sharikov_ministries_entries', []);
    
    // Set headers for CSV download
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=sharikov-ministries-entries-' . date('Y-m-d-His') . '.csv');
    header('Pragma: no-cache');
    header('Expires: 0');
    
    // Open output stream
    $output = fopen('php://output', 'w');
    
    // Add BOM for UTF-8
    fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
    
    // Add CSV headers
    fputcsv($output, [
        __('Date/Time', 'sharikov-ministries'),
        __('Name', 'sharikov-ministries'),
        __('Email', 'sharikov-ministries'),
        __('Phone', 'sharikov-ministries'),
        __('Language', 'sharikov-ministries'),
        __('Tag ID', 'sharikov-ministries'),
        __('Challenge Interests', 'sharikov-ministries'),
        __('Tags Applied', 'sharikov-ministries'),
        __('IP Address', 'sharikov-ministries'),
        __('Location', 'sharikov-ministries'),
        __('Browser', 'sharikov-ministries'),
        __('Referrer', 'sharikov-ministries'),
        __('Page URL', 'sharikov-ministries'),
        __('User Agent', 'sharikov-ministries'),
    ]);
    
    // Add entries
    foreach ($entries as $entry) {
        $challenge_interests_str = '';
        if (!empty($entry['challenge_interests']) && is_array($entry['challenge_interests'])) {
            $challenge_interests_str = implode(', ', $entry['challenge_interests']);
        }
        
        $tags_applied_str = '';
        if (!empty($entry['tags_applied']) && is_array($entry['tags_applied'])) {
            $tags_applied_str = implode(', ', $entry['tags_applied']);
        }
        
        fputcsv($output, [
            $entry['timestamp'],
            $entry['name'],
            $entry['email'],
            $entry['phone'] ?? '',
            $entry['language'],
            $entry['tag_id'] ?? $entry['workflow_id'] ?? '',
            $challenge_interests_str,
            $tags_applied_str,
            $entry['ip'],
            $entry['location'],
            $entry['browser'],
            !empty($entry['referrer']) ? $entry['referrer'] : __('Direct', 'sharikov-ministries'),
            $entry['page_url'],
            $entry['user_agent'],
        ]);
    }
    
    fclose($output);
    exit;
}

// Entries page
function sharikov_ministries_entries_page() {
    if (!current_user_can('manage_options')) {
        return;
    }
    
    // Handle CSV export
    if (isset($_GET['export_csv']) && isset($_GET['_wpnonce'])) {
        sharikov_ministries_export_entries_csv();
        return;
    }
    
    // Handle entry deletion
    if (isset($_GET['delete_entry']) && isset($_GET['_wpnonce']) && wp_verify_nonce($_GET['_wpnonce'], 'delete_entry')) {
        $entry_id = sanitize_text_field($_GET['delete_entry']);
        $entries = get_option('sharikov_ministries_entries', []);
        $entries = array_filter($entries, function($entry) use ($entry_id) {
            return $entry['id'] !== $entry_id;
        });
        $entries = array_values($entries); // Re-index array
        update_option('sharikov_ministries_entries', $entries);
        echo '<div class="notice notice-success is-dismissible"><p>' . __('Entry deleted successfully.', 'sharikov-ministries') . '</p></div>';
    }
    
    $all_entries = get_option('sharikov_ministries_entries', []);
    
    // Pagination setup
    $per_page = 250;
    $current_page = isset($_GET['paged']) ? max(1, intval($_GET['paged'])) : 1;
    $total_entries = count($all_entries);
    $total_pages = ceil($total_entries / $per_page);
    $offset = ($current_page - 1) * $per_page;
    
    // Get entries for current page
    $entries = array_slice($all_entries, $offset, $per_page);
    
    $active_tab = 'entries';
    ?>
    <div class="wrap">
        <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
        
        <nav class="nav-tab-wrapper">
            <a href="<?php echo esc_url(admin_url('admin.php?page=sharikov-ministries&tab=settings')); ?>" 
               class="nav-tab">
                <?php _e('Settings', 'sharikov-ministries'); ?>
            </a>
            <a href="<?php echo esc_url(admin_url('admin.php?page=sharikov-ministries-documentation')); ?>" 
               class="nav-tab">
                <?php _e('Documentation', 'sharikov-ministries'); ?>
            </a>
            <a href="<?php echo esc_url(admin_url('admin.php?page=sharikov-ministries-versions')); ?>" 
               class="nav-tab">
                <?php _e('Versions', 'sharikov-ministries'); ?>
            </a>
            <a href="<?php echo esc_url(admin_url('admin.php?page=sharikov-ministries-entries')); ?>" 
               class="nav-tab nav-tab-active">
                <?php _e('Entries', 'sharikov-ministries'); ?>
            </a>
        </nav>

        <div class="tab-content" style="margin-top: 20px;">
            <div class="card" style="max-width: 100%; margin-bottom: 20px; padding: 20px; background: #fff; border: 1px solid #ccd0d4; box-shadow: 0 1px 1px rgba(0,0,0,.04);">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                    <h2 style="margin: 0; padding-bottom: 10px; border-bottom: 1px solid #eee; flex: 1;">
                        <span class="dashicons dashicons-list-view" style="margin-right: 5px;"></span>
                        <?php _e('Form Entries', 'sharikov-ministries'); ?>
                        <span style="font-size: 14px; font-weight: normal; color: #666; margin-left: 10px;">
                            (<?php echo $total_entries; ?> <?php _e('total entries', 'sharikov-ministries'); ?>)
                        </span>
                    </h2>
                    <div>
                        <a href="<?php echo esc_url(wp_nonce_url(admin_url('admin.php?page=sharikov-ministries-entries&export_csv=1'), 'export_entries_csv')); ?>" 
                           class="button button-primary">
                            <span class="dashicons dashicons-download" style="vertical-align: middle; margin-top: 3px;"></span>
                            <?php _e('Export to CSV', 'sharikov-ministries'); ?>
                        </a>
                    </div>
                </div>
                
                <?php if (empty($entries)): ?>
                    <p><?php _e('No entries yet. Form submissions will appear here.', 'sharikov-ministries'); ?></p>
                <?php else: ?>
                    <table class="wp-list-table widefat fixed striped" style="margin-top: 20px;">
                        <thead>
                            <tr>
                                <th style="width: 150px;"><?php _e('Date/Time', 'sharikov-ministries'); ?></th>
                                <th style="width: 150px;"><?php _e('Name', 'sharikov-ministries'); ?></th>
                                <th style="width: 200px;"><?php _e('Email', 'sharikov-ministries'); ?></th>
                                <th style="width: 130px;"><?php _e('Phone', 'sharikov-ministries'); ?></th>
                                <th style="width: 120px;"><?php _e('Language', 'sharikov-ministries'); ?></th>
                                <th style="width: 250px;"><?php _e('Tags Applied', 'sharikov-ministries'); ?></th>
                                <th style="width: 120px;"><?php _e('IP Address', 'sharikov-ministries'); ?></th>
                                <th style="width: 200px;"><?php _e('Location', 'sharikov-ministries'); ?></th>
                                <th style="width: 150px;"><?php _e('Browser', 'sharikov-ministries'); ?></th>
                                <th style="width: 80px;"><?php _e('Actions', 'sharikov-ministries'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($entries as $entry): ?>
                                <tr>
                                    <td>
                                        <?php 
                                        $timestamp = strtotime($entry['timestamp']);
                                        $time_ago = human_time_diff($timestamp, current_time('timestamp'));
                                        echo esc_html(date_i18n('M j, Y g:i A', $timestamp));
                                        ?>
                                        <br><small style="color: #666;"><?php echo esc_html($time_ago . ' ago'); ?></small>
                                    </td>
                                    <td><?php echo esc_html($entry['name']); ?></td>
                                    <td><?php echo esc_html($entry['email']); ?></td>
                                    <td><?php echo esc_html($entry['phone'] ?? ''); ?></td>
                                    <td><?php echo esc_html($entry['language']); ?></td>
                                    <td>
                                        <?php 
                                        $tags_applied = $entry['tags_applied'] ?? [];
                                        if (!empty($tags_applied) && is_array($tags_applied)) {
                                            echo '<span style="font-size: 11px; line-height: 1.4;">' . esc_html(implode(', ', $tags_applied)) . '</span>';
                                        } else {
                                            echo '<span style="color: #999;">—</span>';
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <code><?php echo esc_html($entry['ip']); ?></code>
                                    </td>
                                    <td>
                                        <?php echo esc_html($entry['location']); ?>
                                    </td>
                                    <td>
                                        <?php echo esc_html($entry['browser']); ?>
                                    </td>
                                    <td>
                                        <a href="<?php echo esc_url(wp_nonce_url(admin_url('admin.php?page=sharikov-ministries-entries&delete_entry=' . $entry['id']), 'delete_entry')); ?>" 
                                           class="button button-small" 
                                           onclick="return confirm('<?php _e('Are you sure you want to delete this entry?', 'sharikov-ministries'); ?>');">
                                            <?php _e('Delete', 'sharikov-ministries'); ?>
                                        </a>
                                    </td>
                                </tr>
                                <tr class="entry-details" style="display: none;">
                                    <td colspan="10" style="background: #f9f9f9; padding: 15px;">
                                        <strong><?php _e('Additional Information:', 'sharikov-ministries'); ?></strong><br>
                                        <strong><?php _e('Tag ID:', 'sharikov-ministries'); ?></strong> <?php echo esc_html($entry['tag_id'] ?? $entry['workflow_id'] ?? ''); ?><br>
                                        <?php if (!empty($entry['phone'])): ?>
                                            <strong><?php _e('Phone:', 'sharikov-ministries'); ?></strong> <?php echo esc_html($entry['phone']); ?><br>
                                        <?php endif; ?>
                                        <?php if (!empty($entry['challenge_interests']) && is_array($entry['challenge_interests'])): ?>
                                            <strong><?php _e('Challenge Interests:', 'sharikov-ministries'); ?></strong> 
                                            <?php 
                                            $interest_tags = [];
                                            // Get configured languages to check if interest is a language
                                            $languages = get_option('sharikov_ministries_languages', []);
                                            $language_names = array_column($languages, 'name');
                                            
                                            foreach ($entry['challenge_interests'] as $interest) {
                                                // If interest matches a configured language, use "Language: [name]" format
                                                // Otherwise use "Challenge - [name]" format
                                                if (in_array($interest, $language_names)) {
                                                    $interest_tags[] = 'Language: ' . $interest;
                                                } else {
                                                    $interest_tags[] = 'Challenge - ' . $interest;
                                                }
                                            }
                                            echo esc_html(implode(', ', $interest_tags)); 
                                            ?><br>
                                        <?php endif; ?>
                                        <strong><?php _e('Referrer:', 'sharikov-ministries'); ?></strong> <?php echo !empty($entry['referrer']) ? esc_html($entry['referrer']) : __('Direct', 'sharikov-ministries'); ?><br>
                                        <strong><?php _e('Page URL:', 'sharikov-ministries'); ?></strong> <?php echo esc_html($entry['page_url']); ?><br>
                                        <?php if (!empty($entry['user_agent'])): ?>
                                            <strong><?php _e('User Agent:', 'sharikov-ministries'); ?></strong> 
                                            <code style="font-size: 11px;"><?php echo esc_html($entry['user_agent']); ?></code>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    
                    <script>
                    jQuery(document).ready(function($) {
                        $('tbody tr').on('click', function(e) {
                            if (!$(e.target).is('a, button')) {
                                $(this).next('.entry-details').toggle();
                            }
                        });
                    });
                    </script>
                    
                    <?php if ($total_pages > 1): ?>
                        <div class="tablenav bottom" style="margin-top: 20px;">
                            <div class="tablenav-pages">
                                <?php
                                $page_links = paginate_links([
                                    'base' => add_query_arg('paged', '%#%'),
                                    'format' => '',
                                    'prev_text' => __('&laquo;'),
                                    'next_text' => __('&raquo;'),
                                    'total' => $total_pages,
                                    'current' => $current_page,
                                    'type' => 'plain',
                                ]);
                                
                                if ($page_links) {
                                    echo '<span class="displaying-num">' . sprintf(
                                        __('Displaying %d-%d of %d entries', 'sharikov-ministries'),
                                        $offset + 1,
                                        min($offset + $per_page, $total_entries),
                                        $total_entries
                                    ) . '</span>';
                                    echo $page_links;
                                }
                                ?>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php
}

// Get changelog
function sharikov_ministries_get_changelog() {
    return [
        [
            'version' => '1.11.0',
            'date' => 'December 30, 2025',
            'changes' => [
                __('Added "Auto-Check by Default" checkbox option for Challenge Interest options (allows unchecking, unlike the locked option)', 'sharikov-ministries'),
                __('Updated Mailchimp API integration to use /marketing/contacts endpoint with proper SMS marketing consent support', 'sharikov-ministries'),
                __('Added fallback mechanism to automatically use older /lists endpoint if /marketing/contacts returns 404 error', 'sharikov-ministries'),
                __('Enhanced debug mode to only display debug information for administrators on the frontend', 'sharikov-ministries'),
                __('Improved debug data retrieval with multiple fallback methods for better reliability', 'sharikov-ministries'),
                __('Added helpful error messages when debug data cannot be retrieved', 'sharikov-ministries'),
                __('Made SMS opt-in checkbox checked by default on the frontend form', 'sharikov-ministries'),
                __('Updated Entries tab pagination to display 250 records per page (increased from 25)', 'sharikov-ministries'),
                __('Enhanced error logging for Mailchimp API requests with detailed phone number and SMS consent debugging', 'sharikov-ministries'),
            ]
        ],
        [
            'version' => '1.10.0',
            'date' => 'December 15, 2025',
            'changes' => [
                __('Added "Hide entire Group from Front End" setting for Challenge Interest Groups', 'sharikov-ministries'),
                __('Added per-option "Hide from Front End" setting under Mailchimp Tag Name for Challenge Interest options', 'sharikov-ministries'),
                __('Added per-option "Auto-Check by Default and Do Not Allow Uncheck" behavior for Challenge Interest options', 'sharikov-ministries'),
                __('Updated challenge form rendering and submission logic to always apply auto-locked interests and prevent unchecking on the front end', 'sharikov-ministries'),
                __('Confirmed Mailchimp integration upserts existing contacts and always applies configured tags, even when the subscriber already exists', 'sharikov-ministries'),
            ]
        ],
        [
            'version' => '1.9.0',
            'date' => 'December 14, 2025',
            'changes' => [
                __('Added "Enable SMS Opt-In" checkbox setting to control SMS opt-in visibility on form', 'sharikov-ministries'),
                __('Added SMS consent message settings (enable/disable and customizable message text)', 'sharikov-ministries'),
                __('Implemented automatic SMS consent message sending when users opt in to SMS marketing', 'sharikov-ministries'),
                __('Improved phone number formatting to E.164 format (required by Mailchimp for SMS)', 'sharikov-ministries'),
                __('Added fallback SMS phone number update via PATCH request if initial PUT fails', 'sharikov-ministries'),
                __('Enhanced SMS phone number handling with better error logging and debugging', 'sharikov-ministries'),
            ]
        ],
        [
            'version' => '1.8.0',
            'date' => 'December 13, 2025',
            'changes' => [
                __('Moved all tag management to dynamic settings page', 'sharikov-ministries'),
                __('Added Challenge Interest Groups settings section for managing checkbox groups and tag mappings', 'sharikov-ministries'),
                __('Added Additional Tags settings section for tags applied to every new user', 'sharikov-ministries'),
                __('All tags are now fully dynamic and configurable from settings', 'sharikov-ministries'),
                __('Added "Tags Applied" column to entries page showing all tags sent to Mailchimp', 'sharikov-ministries'),
                __('Updated CSV export to include all tags applied to each entry', 'sharikov-ministries'),
                __('Improved tag tracking and storage for better entry management', 'sharikov-ministries'),
            ]
        ],
        [
            'version' => '1.7.0',
            'date' => 'December 13, 2025',
            'changes' => [
                __('Added phone number field to challenge form', 'sharikov-ministries'),
                __('Phone number is sent to Mailchimp and stored with form entries', 'sharikov-ministries'),
                __('Added challenge interest checkbox groups (Email, SMS Text (US Only), Viber, WhatsApp)', 'sharikov-ministries'),
                __('Automatic tag application for selected challenge interests', 'sharikov-ministries'),
                __('Changed tag format from "21 Day Challenge" to "Challenge"', 'sharikov-ministries'),
                __('Added "Challenge Starting 01/01/2026" tag to all submissions', 'sharikov-ministries'),
                __('Added "Challenge Starting 01/01/2026 HOLD" tag to all submissions', 'sharikov-ministries'),
                __('Language-based tags formatted as "Language: [name]" instead of "Challenge - [name]"', 'sharikov-ministries'),
                __('Moved language field to last position in form', 'sharikov-ministries'),
                __('Changed submit button text to "Sign me up!"', 'sharikov-ministries'),
                __('Updated SMS Text option to "SMS Text (US Only)"', 'sharikov-ministries'),
            ]
        ],
        [
            'version' => '1.6.0',
            'date' => 'December 13, 2025',
            'changes' => [
                __('Added dropdown selector for Mailchimp tags in language settings', 'sharikov-ministries'),
                __('Automatically fetches and displays existing tags from Mailchimp audience', 'sharikov-ministries'),
                __('Added option to manually enter custom tag names if tag doesn\'t exist in list', 'sharikov-ministries'),
                __('Improved tag validation to prevent creating tags with numeric IDs', 'sharikov-ministries'),
                __('Added warning system for tags that don\'t exist in Mailchimp', 'sharikov-ministries'),
            ]
        ],
        [
            'version' => '1.5.0',
            'date' => 'December 13, 2025',
            'changes' => [
                __('Added debug mode setting to display Mailchimp API request/response data on front end', 'sharikov-ministries'),
                __('Debug mode shows all data sent to and received from Mailchimp API', 'sharikov-ministries'),
                __('Debug information displayed after form submission when debug mode is enabled', 'sharikov-ministries'),
            ]
        ],
        [
            'version' => '1.4.0',
            'date' => 'December 12, 2025',
            'changes' => [
                __('Changed Mailchimp integration from workflow-based to tag-based system', 'sharikov-ministries'),
                __('Removed Mailchimp List ID requirement - now uses default audience automatically', 'sharikov-ministries'),
                __('Updated language settings to use Mailchimp Tag IDs instead of Workflow IDs', 'sharikov-ministries'),
                __('Contacts are now created and tags are applied directly (simpler workflow)', 'sharikov-ministries'),
            ]
        ],
        [
            'version' => '1.3.0',
            'date' => 'December 12, 2025',
            'changes' => [
                __('Added pagination support for entries (25 per page)', 'sharikov-ministries'),
                __('Added CSV export functionality with all entry data', 'sharikov-ministries'),
            ]
        ],
        [
            'version' => '1.2.0',
            'date' => 'December 12, 2025',
            'changes' => [
                __('Added Entries page to track all form submissions', 'sharikov-ministries'),
                __('Added IP address tracking with geolocation (cached)', 'sharikov-ministries'),
                __('Added browser and device information tracking', 'sharikov-ministries'),
                __('Added human-readable timestamps (e.g., "1 hour ago")', 'sharikov-ministries'),
                __('Added entry deletion functionality', 'sharikov-ministries'),
                __('Added detailed entry information view', 'sharikov-ministries'),
            ]
        ],
        [
            'version' => '1.1.0',
            'date' => 'December 12, 2025',
            'changes' => [
                __('Added Mailchimp API integration', 'sharikov-ministries'),
                __('Added language settings with automation workflow mapping', 'sharikov-ministries'),
                __('Added challenge form shortcode', 'sharikov-ministries'),
                __('Added form submission handling with Mailchimp automation triggers', 'sharikov-ministries'),
            ]
        ],
        [
            'version' => '1.0.0',
            'date' => 'December 12, 2025',
            'changes' => [
                __('Initial release', 'sharikov-ministries'),
                __('Added settings page', 'sharikov-ministries'),
                __('Added documentation page', 'sharikov-ministries'),
                __('Added versions page', 'sharikov-ministries'),
            ]
        ]
    ];
}

