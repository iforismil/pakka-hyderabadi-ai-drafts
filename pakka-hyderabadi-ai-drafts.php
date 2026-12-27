
<?php
/**
 * Plugin Name: PakkaHyderabadi AI Drafts
 * Plugin URI: https://pakkahyderabadi.com
 * Description: AI-assisted content research and draft management for WordPress.
 * Version: 1.0.0
 * Author: Ismail Ali
 * License: MIT
 * Text Domain: pakka-hyderabadi-ai-drafts
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'PH_AI_DRAFTS_VERSION', '1.0.0' );

define( 'PH_AI_DRAFTS_PATH', plugin_dir_path( __FILE__ ) );

define( 'PH_AI_DRAFTS_URL', plugin_dir_url( __FILE__ ) );

/**
 * Add plugin admin menu.
 */
function ph_ai_drafts_admin_menu() {

    add_menu_page(
        'PakkaHyderabadi AI Drafts',
        'AI Drafts',
        'manage_options',
        'ph-ai-drafts',
        'ph_ai_drafts_dashboard',
        'dashicons-edit-page',
        25
    );

}
add_action( 'admin_menu', 'ph_ai_drafts_admin_menu' );

/**
 * Display plugin dashboard.
 */
function ph_ai_drafts_dashboard() {

    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }

    ?>
    <div class="wrap">
        <h1>PakkaHyderabadi AI Drafts</h1>
        <p>Welcome to your AI-assisted WordPress content dashboard.</p>
        <p>Plugin is installed and ready for development.</p>
    </div>
    <?php

}
