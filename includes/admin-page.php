<?php
// Add admin menu
add_action('admin_menu', 'cf_register_admin_page');

function cf_register_admin_page() {
    add_menu_page(
        'Custom Form',          // Page title
        'Custom Form',          // Menu title
        'manage_options',       // Capability
        'cf_form_settings',     // Slug
        'cf_render_admin_page', // Callback
        'dashicons-feedback',   // Icon
        25
    );

    add_submenu_page(
        'cf_form_settings',
        'Form Messages',
        'Messages',
        'manage_options',
        'cf_form_messages',
        'cf_render_messages_page'
    );
}

// Settings Page
function cf_render_admin_page() {
    if (isset($_POST['cf_save_email'])) {
        update_option('cf_admin_email', sanitize_email($_POST['cf_admin_email']));
        echo '<div class="updated"><p>Email saved!</p></div>';
    }

    $email = get_option('cf_admin_email', get_bloginfo('admin_email')); ?>

    <div class="wrap">
        <h1>Custom Form Settings</h1>
        <form method="post">
            <label for="cf_admin_email"><strong>Admin Email:</strong></label><br>
            <input type="email" name="cf_admin_email" value="<?php echo esc_attr($email); ?>" required>
            <input type="submit" name="cf_save_email" class="button button-primary" value="Save">
        </form>
    </div>
<?php }

// Messages Page
function cf_render_messages_page() {
    global $wpdb;
    $table = $wpdb->prefix . 'cf_messages';
    $messages = $wpdb->get_results("SELECT * FROM $table ORDER BY created_at DESC"); ?>

    <div class="wrap">
        <h1>Form Messages</h1>
        <table class="widefat fixed striped">
            <thead>
                <tr>
                    <th>ID</th><th>Name</th><th>Email</th><th>Message</th><th>Date</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($messages): foreach ($messages as $msg): ?>
                <tr>
                    <td><?php echo $msg->id; ?></td>
                    <td><?php echo esc_html($msg->name); ?></td>
                    <td><?php echo esc_html($msg->email); ?></td>
                    <td><?php echo esc_html($msg->message); ?></td>
                    <td><?php echo $msg->created_at; ?></td>
                </tr>
            <?php endforeach; else: ?>
                <tr><td colspan="5">No messages found.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
<?php }
