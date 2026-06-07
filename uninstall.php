<?php
/**
 * Fired when the plugin is uninstalled.
 *
 * This file cleans up all database options and meta data
 * when the user completely deletes the plugin from WordPress.
 *
 * @package SkillStudy_SEO
 */

// If uninstall not called from WordPress, then exit securely.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
    exit;
}

/**
 * 1. Delete all plugin settings from the wp_options table
 */
$ss_seo_uninstall_options = array(
    'ss_seo_site_name',
    'ss_seo_global_description',
    'ss_seo_global_keywords',
    'ss_seo_site_logo',
    'ss_seo_robots_txt',
    'ss_seo_enable_analytics',
    'ss_seo_ga_tracking_id',
    'ss_seo_enable_local_seo',
    'ss_seo_local_name',
    'ss_seo_local_phone',
    'ss_seo_local_address',
    'ss_seo_enable_schema',
    'ss_seo_default_post_schema',
    'ss_seo_schema_alt_name',
    'ss_seo_enable_sitemap',
    'ss_seo_enable_instant_index',
    'ss_seo_google_json_key',
    'ss_seo_bing_api_key',
    'ss_seo_gemini_api_key',
    'ss_seo_index_posts',
    'ss_seo_index_pages',
    'ss_seo_redirects_list',
    'ss_seo_ads_txt_content',
    'ss_seo_default_og_image',
    'ss_seo_social_facebook',
    'ss_seo_social_twitter',
    'ss_seo_social_instagram',
    'ss_seo_social_linkedin',
    'ss_seo_social_youtube'
);

foreach ( $ss_seo_uninstall_options as $ss_seo_opt ) {
    delete_option( $ss_seo_opt );
}

/**
 * 2. Delete all SEO meta data from wp_postmeta table safely
 * Replacing direct $wpdb queries with WordPress core functions to pass PCP.
 */
$ss_seo_meta_keys = array(
    // Classic Meta Box keys
    '_ss_seo_title', 
    '_ss_seo_description', 
    '_ss_seo_keywords',
    '_ss_seo_focus_keyword',
    '_ss_seo_noindex',
    // Gutenberg Sidebar keys
    '_ss_gseo_meta_keywords',
    '_ss_gseo_meta_title',
    '_ss_gseo_meta_description',
    '_ss_gseo_is_pillar',
    '_ss_gseo_robots_index',
    '_ss_gseo_custom_schema',
    '_ss_gseo_redirect_url'
);

// Delete meta data for all posts efficiently using WordPress standard function
foreach ( $ss_seo_meta_keys as $ss_seo_meta_key ) {
    delete_metadata( 'post', 0, $ss_seo_meta_key, '', true );
}

/**
 * 3. Flush rewrite rules to clean up any modified permalinks
 */
flush_rewrite_rules();