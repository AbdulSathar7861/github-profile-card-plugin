<?php
/**
 * Plugin Name: Dynamic GitHub Profile Card
 * Description: A secure plugin to display GitHub user statistics via shortcode.
 * Version: 1.0
 * Author: [Your Name]
 */

// Block direct access for security
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Fetch and display GitHub data
 */
function display_github_profile_card( $atts ) {
    // 1. Set default username
    $args = shortcode_atts( array(
        'user' => 'github', // Default user
    ), $atts );

    $username = sanitize_text_field( $args['user'] );
    $transient_key = 'gh_card_' . $username;

    // 2. Performance: Check if data is already saved (Caching)
    $data = get_transient( $transient_key );

    if ( false === $data ) {
        $url = "https://api.github.com/users/" . $username;
        $response = wp_remote_get( $url, array( 'user-agent' => 'WordPress' ) );

        if ( is_wp_error( $response ) ) {
            return 'Unable to load profile.';
        }

        $data = json_decode( wp_remote_retrieve_body( $response ) );
        // Cache for 12 hours to stay within API limits
        set_transient( $transient_key, $data, 12 * HOUR_IN_SECONDS );
    }

    // 3. Security: Escape data before outputting HTML
    ob_start(); ?>
    <div class="gh-card" style="border:1px solid #ddd; border-radius:10px; padding:20px; max-width:320px; font-family:Arial, sans-serif; background:#fff;">
        <img src="<?php echo esc_url( $data->avatar_url ); ?>" alt="Avatar" style="width:80px; border-radius:50%; margin-bottom:15px;">
        <h3 style="margin:0;"><?php echo esc_html( $data->name ); ?></h3>
        <p style="color:#666; font-size:14px;"><?php echo esc_html( $data->bio ); ?></p>
        <hr style="border:0; border-top:1px solid #eee; margin:15px 0;">
        <div style="display:flex; justify-content:space-between; font-size:13px;">
            <span><strong>Repos:</strong> <?php echo esc_html( $data->public_repos ); ?></span>
            <span><strong>Followers:</strong> <?php echo esc_html( $data->followers ); ?></span>
        </div>
        <a href="<?php echo esc_url( $data->html_url ); ?>" target="_blank" style="display:block; text-align:center; background:#24292e; color:#fff; padding:8px; margin-top:15px; text-decoration:none; border-radius:5px;">Follow on GitHub</a>
    </div>
    <?php
    return ob_get_clean();
}

// Register the shortcode [github_card user="your-username"]
add_shortcode( 'github_card', 'display_github_profile_card' );