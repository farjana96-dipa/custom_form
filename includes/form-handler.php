<?php
// Shortcode: [custom_form]
function cf_render_form() {
    ob_start(); ?>

    <form method="post" action="">
        <input type="hidden" name="cf_form" value="1">
        <p>
            <input type="text" name="cf_name" placeholder="Your Name" required>
        </p>
        <p>
            <input type="email" name="cf_email" placeholder="Your Email" required>
        </p>
        <p>
            <textarea name="cf_message" placeholder="Your Message"></textarea>
        </p>
        <p>
            <button type="submit" name="cf_submit">Send</button>
        </p>
    </form>

    <?php return ob_get_clean();
}
add_shortcode('custom_form', 'cf_render_form');

// Handle submission
function cf_handle_submission() {
    if ( isset($_POST['cf_submit']) && isset($_POST['cf_form']) ) {
        global $wpdb;
        $table = $wpdb->prefix . 'cf_messages';

        $name    = sanitize_text_field($_POST['cf_name']);
        $email   = sanitize_email($_POST['cf_email']);
        $message = sanitize_textarea_field($_POST['cf_message']);

        $result = $wpdb->insert($table, [
            'name' => $name,
            'email' => $email,
            'message' => $message,
            'created_at' => current_time('mysql')
        ]);

        // Log error if failed
        if ($result === false) {
            error_log("CF Insert Failed: " . $wpdb->last_error);
        }

        // Send email
        $admin_email = get_option('cf_admin_email', get_bloginfo('admin_email'));
        $subject = "New Form Submission from $name";
        $body    = "Name: $name\nEmail: $email\nMessage: $message";
        wp_mail($admin_email, $subject, $body);
    }
}
add_action('init', 'cf_handle_submission');
