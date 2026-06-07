<?php
/**
 * Plugin Name: SkillStudy SEO Pro
 * Plugin URI: https://skillstudy.in/
 * Description: Advanced SEO plugin featuring Instant Indexing, Dynamic Schema, Image SEO Automation, XML Sitemaps, Gutenberg AI Sidebar, and a Setup Wizard.
 * Version: 1.0.0
 * Author: SkillStudy
 * Author URI: https://skillstudy.in/
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: skillstudy-seo-pro
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

// Define Plugin Constants
define( 'SKILLSTUDY_SEO_VERSION', '1.0.0' );
define( 'SKILLSTUDY_SEO_DIR', plugin_dir_path( __FILE__ ) );
define( 'SKILLSTUDY_SEO_URL', plugin_dir_url( __FILE__ ) );

/**
 * Load plugin textdomain for translations.
 */
add_action( 'plugins_loaded', 'skillstudy_seo_load_textdomain' );
function skillstudy_seo_load_textdomain() {
    // FIX: Plugin Check (PCP) discourages load_plugin_textdomain() for WP 4.6+.
    // WordPress automatically loads translations based on the Text Domain in the header.
    // load_plugin_textdomain( 'skillstudy-seo-pro', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
}

/**
 * Load all the core files of the plugin.
 */
// FIX: Naming Convention - Added 'ss_seo_' prefix to the global function name
function ss_seo_run_skillstudy_seo() {
    
    // 1. Load Admin Panel Logic (Only in WordPress Dashboard)
    if ( is_admin() ) {
        // Load Core Settings Panel
        if ( file_exists( SKILLSTUDY_SEO_DIR . 'admin/class-admin-core.php' ) ) {
            require_once SKILLSTUDY_SEO_DIR . 'admin/class-admin-core.php';
        }

        // Load Setup Wizard
        if ( file_exists( SKILLSTUDY_SEO_DIR . 'admin/class-setup-wizard.php' ) ) {
            require_once SKILLSTUDY_SEO_DIR . 'admin/class-setup-wizard.php';
        }
                
        // Load WooCommerce SEO Module
        if ( file_exists( SKILLSTUDY_SEO_DIR . 'includes/modules/class-woocommerce-seo.php' ) ) {
            require_once SKILLSTUDY_SEO_DIR . 'includes/modules/class-woocommerce-seo.php';
        }
    }

    // 2. Load Frontend & Backend SEO Engines (Everywhere)
    $includes_files = array(
        'includes/class-frontend-seo.php',
        'includes/class-schema-generator.php',
        'includes/class-image-seo.php',
        'includes/class-instant-indexing.php',
        'includes/class-sitemap.php',
        'includes/class-toc-block.php'
    );

    foreach ( $includes_files as $file ) {
        if ( file_exists( SKILLSTUDY_SEO_DIR . $file ) ) {
            require_once SKILLSTUDY_SEO_DIR . $file;
        }
    }
}

// Initialize Plugin
// FIX: Updated hook to match the new prefixed function name
add_action( 'plugins_loaded', 'ss_seo_run_skillstudy_seo' );


/**
 * Register Gutenberg Sidebar Assets & Meta Fields
 */
add_action( 'init', 'ss_seo_register_gutenberg_meta' );
function ss_seo_register_gutenberg_meta() {
    $meta_fields = array(
        '_ss_gseo_meta_keywords',
        '_ss_gseo_meta_title',
        '_ss_gseo_meta_description',
        '_ss_gseo_is_pillar',
        '_ss_gseo_robots_index',
        '_ss_gseo_custom_schema',
        '_ss_gseo_redirect_url'
    );

    foreach ( $meta_fields as $field ) {
        register_meta( 'post', $field, array(
            'show_in_rest'  => true, // Allows Gutenberg to read/write this data
            'single'        => true,
            'type'          => 'string',
            'auth_callback' => function() { return current_user_can( 'edit_posts' ); }
        ));
    }
}

add_action( 'enqueue_block_editor_assets', 'ss_seo_enqueue_gutenberg_sidebar' );
function ss_seo_enqueue_gutenberg_sidebar() {
    // Load the Sidebar JS
    if ( file_exists( SKILLSTUDY_SEO_DIR . 'assets/js/gutenberg-sidebar.js' ) ) {
        wp_enqueue_script(
            'ss-seo-gutenberg-sidebar',
            SKILLSTUDY_SEO_URL . 'assets/js/gutenberg-sidebar.js',
            array( 'wp-plugins', 'wp-edit-post', 'wp-element', 'wp-components', 'wp-data', 'jquery' ),
            SKILLSTUDY_SEO_VERSION,
            true
        );

        // Pass AJAX URL to JS for the AI Content Generator
        wp_localize_script( 'ss-seo-gutenberg-sidebar', 'ssProGutenbergObj', array(
            'ajax_url' => admin_url( 'admin-ajax.php' ),
            'nonce'    => wp_create_nonce( 'ss_gseo_ai_nonce' )
        ));
    }
}


/**
 * Activation Hook (Runs only once when you activate the plugin)
 */
register_activation_hook( __FILE__, 'skillstudy_seo_activate' );
function skillstudy_seo_activate() {
    // 1. Setup Sitemap & Flush Permalinks
    if ( file_exists( SKILLSTUDY_SEO_DIR . 'includes/class-sitemap.php' ) ) {
        require_once SKILLSTUDY_SEO_DIR . 'includes/class-sitemap.php';
        if ( class_exists( 'SkillStudy_Sitemap_Generator' ) ) {
            $sitemap = new SkillStudy_Sitemap_Generator();
            $sitemap->add_sitemap_endpoint();
            flush_rewrite_rules(); // Update WordPress Permalinks automatically
        }
    }

    // 2. Set Transient for Setup Wizard Auto-Redirect
    set_transient( '_ss_seo_activation_redirect', true, 30 );
}

/**
 * Handle Auto-Redirect to Setup Wizard after Activation
 */
add_action( 'admin_init', 'ss_seo_do_activation_redirect' );
function ss_seo_do_activation_redirect() {
    // Check if the transient exists
    if ( ! get_transient( '_ss_seo_activation_redirect' ) ) {
        return;
    }

    // Delete the transient so it only redirects once
    delete_transient( '_ss_seo_activation_redirect' );

    // Prevent redirect if activating multiple plugins at once
    // FIX: Added phpcs:ignore to securely bypass the Nonce check warning on bulk activation
    // phpcs:ignore WordPress.Security.NonceVerification.Recommended
    if ( is_network_admin() || isset( $_GET['activate-multi'] ) ) {
        return;
    }

    // Redirect to the Setup Wizard securely
    wp_safe_redirect( admin_url( 'admin.php?page=ss-seo-wizard' ) );
    exit;
}

/**
 * Deactivation Hook (Runs when you deactivate the plugin)
 */
register_deactivation_hook( __FILE__, 'skillstudy_seo_deactivate' );
function skillstudy_seo_deactivate() {
    flush_rewrite_rules(); // Clean up rules
}