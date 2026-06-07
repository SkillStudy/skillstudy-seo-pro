<?php
/**
 * Admin Core Class.
 * Handles menu registration, enqueuing assets, saving settings, 12-Point Analyzer, and Tools/Database management.
 *
 * @package SkillStudy_SEO
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! class_exists( 'SkillStudy_SEO_Admin_Core' ) ) {

    class SkillStudy_SEO_Admin_Core {

        public function __construct() {
            add_action( 'admin_menu', array( $this, 'add_admin_menu' ) );
            add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_assets' ) );
            
            // Core Settings & Analyzer AJAX
            add_action( 'wp_ajax_ss_seo_save_settings', array( $this, 'ajax_save_settings' ) );
            add_action( 'wp_ajax_ss_seo_analyze_site', array( $this, 'ajax_analyze_site' ) );
            
            // Tools & Database AJAX
            add_action( 'wp_ajax_ss_seo_export_settings', array( $this, 'ajax_export_settings' ) );
            add_action( 'wp_ajax_ss_seo_import_settings', array( $this, 'ajax_import_settings' ) );
            add_action( 'wp_ajax_ss_seo_factory_reset', array( $this, 'ajax_factory_reset' ) );
        }

        public function add_admin_menu() {
            $svg_icon = 'data:image/svg+xml;base64,' . base64_encode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="#a7aaad" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>');
            add_menu_page( 'SkillStudy SEO Pro', 'SkillStudy SEO', 'manage_options', 'skillstudy-seo', array( $this, 'render_admin_page' ), $svg_icon, 2 );
        }

        public function enqueue_admin_assets( $hook ) {
            // FIX: Securely fetch and sanitize the page parameter using $hook instead of $_GET
            if ( strpos( $hook, 'skillstudy-seo' ) === false ) {
                return;
            }

            wp_enqueue_media(); // For logo and default image uploaders
            
            // Safe URL generation
            $base_url = plugin_dir_url( dirname( __FILE__ ) );
            
            $css_url = $base_url . 'assets/css/admin.css';
            $js_url  = $base_url . 'assets/js/admin.js';
            $version = time(); // Prevent caching during development
            
            wp_enqueue_style( 'ss-seo-admin-css', $css_url, array(), $version );
            wp_enqueue_script( 'ss-seo-admin-js', $js_url, array( 'jquery' ), $version, true );
            
            wp_localize_script( 'ss-seo-admin-js', 'ssSeoObj', array(
                'ajax_url' => admin_url( 'admin-ajax.php' ),
                'nonce'    => wp_create_nonce( 'ss_seo_secure_nonce' )
            ) );
        }

        private function get_registered_options() {
            // Register all options across all tabs
            return array(
                'text' => array(
                    'ss_seo_site_name', 'ss_seo_schema_alt_name', 'ss_seo_global_keywords',
                    'ss_seo_default_post_schema', 'ss_seo_news_categories', 'ss_seo_fb_app_id',
                    'ss_seo_twitter_card_type', 'ss_seo_bing_api_key', 'ss_seo_local_name', 
                    'ss_seo_local_phone', 'ss_seo_image_alt_format', 'ss_seo_image_title_format'
                ),
                'url' => array(
                    'ss_seo_site_logo', 'ss_seo_default_og_image', 'ss_seo_social_facebook', 
                    'ss_seo_social_twitter', 'ss_seo_social_instagram', 'ss_seo_social_linkedin', 
                    'ss_seo_social_youtube'
                ),
                'textarea' => array(
                    'ss_seo_global_description', 'ss_seo_robots_txt', 'ss_seo_ads_txt_content',
                    'ss_seo_google_json_key', 'ss_seo_local_address'
                ),
                'checkboxes' => array(
                    'ss_seo_enable_schema', 'ss_seo_enable_sitemap', 'ss_seo_disable_wp_sitemap',
                    'ss_seo_404_monitor', 'ss_seo_404_to_home', 'ss_seo_module_image_seo',
                    'ss_seo_enable_instant_index', 'ss_seo_enable_local_seo', 'ss_seo_wc_enable',
                    'ss_seo_enable_analytics', 'ss_seo_index_posts', 'ss_seo_index_pages',
                    'ss_seo_index_categories', 'ss_seo_index_tags', 'ss_seo_ping_search_engines',
                    'ss_seo_image_auto_alt', 'ss_seo_image_auto_title'
                )
            );
        }

        public function ajax_save_settings() {
            // FIX: Strict PCP Nonce & Permission check
            if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'ss_seo_secure_nonce' ) || ! current_user_can( 'manage_options' ) ) {
                wp_send_json_error( 'Security verification failed.' );
            }
            
            $options = $this->get_registered_options();
            
            foreach ( $options['text'] as $opt ) { 
                if ( isset( $_POST[ $opt ] ) ) {
                    update_option( $opt, sanitize_text_field( wp_unslash( $_POST[ $opt ] ) ) ); 
                }
            }
            foreach ( $options['url'] as $opt ) { 
                if ( isset( $_POST[ $opt ] ) ) {
                    update_option( $opt, esc_url_raw( wp_unslash( $_POST[ $opt ] ) ) ); 
                }
            }
            
            foreach ( $options['textarea'] as $opt ) { 
                if ( isset( $_POST[ $opt ] ) ) {
                    if ( $opt === 'ss_seo_google_json_key' ) {
                        // Allow JSON formatting to be preserved, but unslash it safely
                        // FIX: Added sanitize_textarea_field for PCP
                        update_option( $opt, sanitize_textarea_field( wp_unslash( $_POST[ $opt ] ) ) ); 
                    } else {
                        update_option( $opt, sanitize_textarea_field( wp_unslash( $_POST[ $opt ] ) ) ); 
                    }
                }
            }
            
            foreach ( $options['checkboxes'] as $opt ) { 
                update_option( $opt, isset( $_POST[ $opt ] ) ? 'yes' : 'no' ); 
            }
            
            wp_send_json_success( 'Settings saved successfully.' );
        }

        public function ajax_analyze_site() {
            // FIX: Strict PCP Nonce & Permission check
            if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'ss_seo_secure_nonce' ) || ! current_user_can( 'manage_options' ) ) {
                wp_send_json_error( 'Security error.' );
            }
            
            $url = add_query_arg( 'ss_nocache', time(), home_url() );
            $response = wp_remote_get( $url, array( 'timeout' => 30 ) );
            if ( is_wp_error( $response ) ) { 
                wp_send_json_error( 'Could not fetch your site. Ensure it is live.' ); 
                return; 
            }
            
            $html = wp_remote_retrieve_body( $response );
            $score = 100; 
            $results = array();

            if ( is_ssl() || strpos( home_url(), 'https://' ) === 0 ) { 
                $results[] = array('status'=>'pass', 'title'=>'1. SSL Certificate', 'desc'=>'Website is loading securely via HTTPS.'); 
            } else { 
                $score -= 10; $results[] = array('status'=>'fail', 'title'=>'1. Missing SSL', 'desc'=>'Website lacks HTTPS connection.'); 
            }
            
            if ( preg_match( '/<title[^>]*>(.*?)<\/title>/is', $html, $matches ) ) { 
                $clean_title = wp_strip_all_tags( html_entity_decode( $matches[1], ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );
                $clean_title = trim( preg_replace( '/[\r\n\t\s]+/', ' ', $clean_title ) ); 
                $title_len = mb_strlen( $clean_title, 'UTF-8' ); 
                if ( $title_len >= 10 && $title_len <= 70 ) { 
                    $results[] = array('status'=>'pass', 'title'=>'2. Title Tag', 'desc'=>"Perfect title length ({$title_len} chars)."); 
                } else { 
                    $score -= 5; $results[] = array('status'=>'fail', 'title'=>'2. Title Length', 'desc'=>"Title is {$title_len} chars. Keep it 10-70."); 
                } 
            } else { 
                $score -= 15; $results[] = array('status'=>'fail', 'title'=>'2. Missing Title', 'desc'=>'No <title> tag found.'); 
            }

            if ( preg_match( '/<meta[^>]*name=["\']description["\'][^>]*content=["\'](.*?)["\']/is', $html, $matches ) || preg_match( '/<meta[^>]*content=["\'](.*?)["\'][^>]*name=["\']description["\']/is', $html, $matches ) ) { 
                $clean_desc = wp_strip_all_tags( html_entity_decode( $matches[1], ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );
                $clean_desc = trim( preg_replace( '/[\r\n\t\s]+/', ' ', $clean_desc ) );
                $desc_len = mb_strlen( $clean_desc, 'UTF-8' );
                if ( $desc_len >= 50 && $desc_len <= 160 ) { 
                    $results[] = array('status'=>'pass', 'title'=>'3. Meta Description', 'desc'=>"Description is optimal ({$desc_len} chars)."); 
                } else { 
                    $score -= 5; $results[] = array('status'=>'fail', 'title'=>'3. Description Length', 'desc'=>"Description is {$desc_len} chars. Keep it 50-160."); 
                }
            } else { 
                $score -= 10; $results[] = array('status'=>'fail', 'title'=>'3. Missing Description', 'desc'=>'No meta description found.'); 
            }
            
            $h1_count = preg_match_all( '/<h1[^>]*>(.*?)<\/h1>/is', $html, $matches );
            if ( $h1_count === 1 ) { 
                $results[] = array('status'=>'pass', 'title'=>'4. H1 Heading', 'desc'=>'Exactly one H1 found.'); 
            } elseif ( $h1_count > 1 ) { 
                $score -= 5; $results[] = array('status'=>'fail', 'title'=>'4. Multiple H1s', 'desc'=>"Found {$h1_count} H1 tags. Use only one."); 
            } else { 
                $score -= 10; $results[] = array('status'=>'fail', 'title'=>'4. Missing H1', 'desc'=>'No H1 tag found.'); 
            }

            $h2_count = preg_match_all( '/<h2[^>]*>/is', $html, $matches );
            if ( $h2_count > 0 ) { 
                $results[] = array('status'=>'pass', 'title'=>'5. H2 Structure', 'desc'=>"Found {$h2_count} H2 tags."); 
            } else { 
                $score -= 5; $results[] = array('status'=>'fail', 'title'=>'5. Missing H2', 'desc'=>'Use H2 tags to structure content.'); 
            }
            
            $img_count = preg_match_all( '/<img[^>]+>/is', $html, $matches );
            if ( $img_count > 0 ) { 
                $missing_alts = 0; 
                foreach ( $matches[0] as $img ) { 
                    if ( stripos( $img, 'alt=' ) === false || preg_match( '/alt=["\']\s*["\']/', $img ) ) { 
                        $missing_alts++; 
                    } 
                } 
                if ( $missing_alts === 0 ) { 
                    $results[] = array('status'=>'pass', 'title'=>'6. Image ALTs', 'desc'=>'All images have ALT text.'); 
                } else { 
                    $score -= 5; $results[] = array('status'=>'fail', 'title'=>'6. Missing ALTs', 'desc'=>"{$missing_alts} images missing ALT text."); 
                } 
            } else { 
                $results[] = array('status'=>'pass', 'title'=>'6. Images', 'desc'=>'No images found to check.'); 
            }
            
            if ( stripos( $html, 'application/ld+json' ) !== false ) { 
                $results[] = array('status'=>'pass', 'title'=>'7. Schema Markup', 'desc'=>'JSON-LD data found.'); 
            } else { 
                $score -= 5; $results[] = array('status'=>'fail', 'title'=>'7. Missing Schema', 'desc'=>'No JSON-LD markup found.'); 
            }

            if ( stripos( $html, 'property="og:title"' ) !== false || stripos( $html, 'property=\'og:title\'' ) !== false ) { 
                $results[] = array('status'=>'pass', 'title'=>'8. Open Graph', 'desc'=>'Facebook Open Graph active.'); 
            } else { 
                $score -= 5; $results[] = array('status'=>'fail', 'title'=>'8. Missing Open Graph', 'desc'=>'No Open Graph tags found.'); 
            }

            if ( stripos( $html, 'name="twitter:card"' ) !== false || stripos( $html, 'name=\'twitter:card\'' ) !== false ) { 
                $results[] = array('status'=>'pass', 'title'=>'9. Twitter Cards', 'desc'=>'Twitter meta active.'); 
            } else { 
                $score -= 5; $results[] = array('status'=>'fail', 'title'=>'9. Missing Twitter Cards', 'desc'=>'Twitter meta missing.'); 
            }

            if ( stripos( $html, 'rel="canonical"' ) !== false || stripos( $html, "rel='canonical'" ) !== false ) { 
                $results[] = array('status'=>'pass', 'title'=>'10. Canonical Tag', 'desc'=>'Canonical URL is set.'); 
            } else { 
                $score -= 5; $results[] = array('status'=>'fail', 'title'=>'10. Missing Canonical', 'desc'=>'No Canonical tag found.'); 
            }

            if ( stripos( $html, 'name="viewport"' ) !== false || stripos( $html, "name='viewport'" ) !== false ) { 
                $results[] = array('status'=>'pass', 'title'=>'11. Viewport', 'desc'=>'Mobile viewport set.'); 
            } else { 
                $score -= 10; $results[] = array('status'=>'fail', 'title'=>'11. Missing Viewport', 'desc'=>'Not optimized for mobile.'); 
            }

            if ( stripos( $html, 'noindex' ) !== false ) { 
                $score -= 20; $results[] = array('status'=>'fail', 'title'=>'12. Indexability', 'desc'=>'WARNING: "noindex" tag found!'); 
            } else { 
                $results[] = array('status'=>'pass', 'title'=>'12. Indexability', 'desc'=>'Page is indexable.'); 
            }

            $score = max( 0, $score );
            wp_send_json_success( array( 'score' => $score, 'results' => $results ) );
        }

        /* ---------------------------------------------------------
         * Tools & Database AJAX Handlers
         * --------------------------------------------------------- */

        public function ajax_export_settings() {
            // Sanitizing and verifying the nonce
            $nonce = isset( $_GET['nonce'] ) ? sanitize_text_field( wp_unslash( $_GET['nonce'] ) ) : '';
            if ( empty( $nonce ) || ! wp_verify_nonce( $nonce, 'ss_seo_secure_nonce' ) ) {
                wp_die( 'Security verification failed.' );
            }
            if ( ! current_user_can( 'manage_options' ) ) {
                wp_die( 'Permission denied.' );
            }

            $options_map = $this->get_registered_options();
            $settings = array();
            
            foreach ( $options_map as $type => $keys ) {
                foreach ( $keys as $key ) {
                    $settings[$key] = get_option( $key );
                }
            }
            
            // Also export manual redirects list
            $settings['ss_seo_redirects_list'] = get_option( 'ss_seo_redirects_list', array() );

            header('Content-Type: application/json');
            // Using gmdate() to meet WordPress standards
            header('Content-Disposition: attachment; filename="skillstudy-seo-backup-' . gmdate('Y-m-d') . '.json"');
            echo wp_json_encode( $settings );
            wp_die();
        }

        public function ajax_import_settings() {
            // FIX: Strict PCP Nonce & Permission check
            if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'ss_seo_secure_nonce' ) || ! current_user_can( 'manage_options' ) ) {
                wp_send_json_error( 'Security verification failed.' );
            }

            // FIX: Sanitized Input for PCP
            $data = isset( $_POST['data'] ) ? sanitize_textarea_field( wp_unslash( $_POST['data'] ) ) : '';
            $settings = json_decode( $data, true );

            if ( is_array( $settings ) ) {
                foreach ( $settings as $key => $value ) {
                    // FIX: Sanitized Key and Value for PCP
                    update_option( sanitize_text_field( $key ), sanitize_textarea_field( $value ) );
                }
                wp_send_json_success( 'Settings imported successfully.' );
            } else {
                wp_send_json_error( 'Invalid JSON format. Please upload a valid backup file.' );
            }
        }

        public function ajax_factory_reset() {
            // FIX: Strict PCP Nonce & Permission check
            if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'ss_seo_secure_nonce' ) || ! current_user_can( 'manage_options' ) ) {
                wp_send_json_error( 'Security verification failed.' );
            }

            $options_map = $this->get_registered_options();
            
            foreach ( $options_map as $type => $keys ) {
                foreach ( $keys as $key ) {
                    delete_option( $key );
                }
            }
            
            // Delete redirects list
            delete_option( 'ss_seo_redirects_list' );

            wp_send_json_success( 'Reset successful.' );
        }

        /* ---------------------------------------------------------
         * Render Admin Page
         * --------------------------------------------------------- */

        public function render_admin_page() {
            if ( ! current_user_can( 'manage_options' ) ) return;
            
            $views_dir = plugin_dir_path( dirname( __FILE__ ) ) . 'admin/views/';
            
            echo '<div class="skillstudy-wrap">';

            // 1. Load Sidebar
            if ( file_exists( $views_dir . 'sidebar.php' ) ) {
                include $views_dir . 'sidebar.php';
            }

            echo '<div class="skillstudy-content">';
            echo '<form method="post" id="ss-seo-settings-form">';
            wp_nonce_field( 'ss_seo_secure_nonce', 'nonce' );
            echo '<input type="hidden" name="action" value="ss_seo_save_settings">';
            
            // 2. Explicitly load all 12 tabs in correct order
            $tabs = array(
                'tab-dashboard.php', 
                'tab-general.php', 
                'tab-analyzer.php', 
                'tab-schema.php', 
                'tab-sitemap.php', 
                'tab-image-seo.php', 
                'tab-instant-index.php', 
                'tab-local-seo.php', 
                'tab-social.php', 
                'tab-redirection.php', // New Redirection Tab
                'tab-ads.php',         // New Ads.txt Tab
                'tab-tools.php'        // Tools & Database Tab
            );
            
            foreach ( $tabs as $tab ) {
                if ( file_exists( $views_dir . $tab ) ) {
                    include $views_dir . $tab;
                }
            }
            
            echo '</form></div></div>'; 
        }
    }
}

if ( ! isset( $GLOBALS['skillstudy_seo_admin_core'] ) ) { 
    $GLOBALS['skillstudy_seo_admin_core'] = new SkillStudy_SEO_Admin_Core(); 
}