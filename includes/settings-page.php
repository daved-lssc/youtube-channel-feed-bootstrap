<?php
add_action('admin_menu', 'ytcfb_add_admin_menu');
add_action('admin_init', 'ytcfb_settings_init');

function ytcfb_add_admin_menu() {
    add_options_page('YouTube Feed Settings', 'YouTube Feed', 'manage_options', 'ytcfb_settings', 'ytcfb_options_page');
}

function ytcfb_settings_init() {
    register_setting('ytcfb_settings', 'ytcfb_options');

    add_settings_section('ytcfb_section', __('Feed Settings', 'ytcfb'), null, 'ytcfb_settings');

    add_settings_field('ytcfb_api_key', __('YouTube API Key', 'ytcfb'), 'ytcfb_api_key_render', 'ytcfb_settings', 'ytcfb_section');
    add_settings_field('ytcfb_feed_type', __('Feed Type', 'ytcfb'), 'ytcfb_feed_type_render', 'ytcfb_settings', 'ytcfb_section');
    add_settings_field('ytcfb_feed_id', __('Channel/Playlist ID', 'ytcfb'), 'ytcfb_feed_id_render', 'ytcfb_settings', 'ytcfb_section');
    add_settings_field('ytcfb_max_videos', __('Number of Videos', 'ytcfb'), 'ytcfb_max_videos_render', 'ytcfb_settings', 'ytcfb_section');
    add_settings_field('ytcfb_layout', __('Layout (grid/list)', 'ytcfb'), 'ytcfb_layout_render', 'ytcfb_settings', 'ytcfb_section');
}

function ytcfb_api_key_render() {
    $options = get_option('ytcfb_options');
    ?>
    <input type='text' name='ytcfb_options[ytcfb_api_key]' value='<?php echo esc_attr($options['ytcfb_api_key'] ?? ''); ?>'>
    <p class="description">Enter your YouTube Data API v3 key.</p>
    <?php
}

function ytcfb_feed_type_render() {
    $options = get_option('ytcfb_options');
    $type = $options['ytcfb_feed_type'] ?? 'channel';
    ?>
    <select name='ytcfb_options[ytcfb_feed_type]'>
        <option value='channel' <?php selected($type, 'channel'); ?>>Channel</option>
        <option value='playlist' <?php selected($type, 'playlist'); ?>>Playlist</option>
    </select>
    <?php
}

function ytcfb_feed_id_render() {
    $options = get_option('ytcfb_options');
    ?>
    <input type='text' name='ytcfb_options[ytcfb_feed_id]' value='<?php echo esc_attr($options['ytcfb_feed_id'] ?? ''); ?>'>
    <p class="description">Enter YouTube Channel ID or Playlist ID based on selected feed type.</p>
    <?php
}

function ytcfb_max_videos_render() {
    $options = get_option('ytcfb_options');
    ?>
    <input type='number' name='ytcfb_options[ytcfb_max_videos]' value='<?php echo esc_attr($options['ytcfb_max_videos'] ?? '4'); ?>' min='1' max='50'>
    <?php
}

function ytcfb_layout_render() {
    $options = get_option('ytcfb_options');
    $layout = $options['ytcfb_layout'] ?? 'grid';
    ?>
    <select name='ytcfb_options[ytcfb_layout]'>
        <option value='grid' <?php selected($layout, 'grid'); ?>>Grid</option>
        <option value='list' <?php selected($layout, 'list'); ?>>List</option>
    </select>
    <?php
}

function ytcfb_options_page() {
    ?>
    <form action='options.php' method='post'>
        <h2>YouTube Feed Settings</h2>
        <?php
        settings_fields('ytcfb_settings');
        do_settings_sections('ytcfb_settings');
        submit_button();
        ?>
    </form>
    <?php
}
