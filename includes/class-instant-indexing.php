<?php
/**
 * Instant Indexing API Class.
 * Automatically pings Google and Bing APIs when posts are created, updated, or deleted.
 *
 * @package SkillStudy_SEO
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class SkillStudy_Instant_Indexing {

    public function __construct() {
        // Run only if the module is enabled
        if ( get_option( 'ss_seo_enable_instant_index', 'no' ) === 'yes' ) {
            add_action( 'transition_post_status', array( $this, 'handle_post_status_transition' ), 10, 3 );
        }
    }

    /**
     * Hook into post status changes to trigger indexing pings.
     */
    public function handle_post_status_transition( $new_status, $old_status, $post ) {
        // 0. Safety check for valid post object
        if ( ! is_a( $post, 'WP_Post' ) ) {
            return;
        }

        // 1. Verify Post Types Allowed
        $index_posts = get_option( 'ss_seo_index_posts', 'yes' );
        $index_pages = get_option( 'ss_seo_index_pages', 'yes' );

        $allowed_types = array();
        if ( $index_posts === 'yes' ) {
            $allowed_types[] = 'post';
        }
        if ( $index_pages === 'yes' ) {
            $allowed_types[] = 'page';
        }

        if ( ! in_array( $post->post_type, $allowed_types, true ) ) {
            return;
        }

        // 2. Determine the API action (Update or Delete)
        $action = 'URL_UPDATED';
        if ( $new_status === 'trash' || $new_status === 'auto-draft' ) {
            $action = 'URL_DELETED';
        }

        // 3. Prevent triggering on drafts (unless moving from publish to draft)
        if ( $new_status !== 'publish' && $old_status !== 'publish' ) {
            return;
        }

        // 4. Get the URL securely for API transport
        $url = esc_url_raw( get_permalink( $post->ID ) );
        if ( empty( $url ) ) {
            return;
        }

        // 5. Fire background pings (Non-blocking)
        $this->ping_bing( $url );
        $this->ping_google( $url, $action );
        
        // 6. Increment Analytics Counter for Dashboard
        $current_pings = (int) get_option( 'ss_seo_total_api_pings', 0 );
        update_option( 'ss_seo_total_api_pings', $current_pings + 1 );
    }

    /**
     * Submit URL to Bing Webmaster Tools API
     */
    private function ping_bing( $url ) {
        $api_key = get_option( 'ss_seo_bing_api_key', '' );
        if ( empty( $api_key ) ) {
            return;
        }

        $site_url = esc_url_raw( home_url() );
        // Safely encode API key for URL parameter
        $endpoint = 'https://ssl.bing.com/webmaster/api.svc/json/SubmitUrlbatch?apikey=' . urlencode( sanitize_text_field( $api_key ) );

        $body = wp_json_encode( array(
            'siteUrl' => $site_url,
            'urlList' => array( $url )
        ) );

        wp_remote_post( $endpoint, array(
            'body'     => $body,
            'headers'  => array( 'Content-Type' => 'application/json; charset=utf-8' ),
            'timeout'  => 10,
            'blocking' => false // Run asynchronously so user doesn't wait
        ) );
    }

    /**
     * Submit URL to Google Indexing API via Service Account JSON
     */
    private function ping_google( $url, $action ) {
        $json_key = get_option( 'ss_seo_google_json_key', '' );
        if ( empty( $json_key ) ) {
            return;
        }

        $key_data = json_decode( $json_key, true );
        if ( ! $key_data || empty( $key_data['private_key'] ) || empty( $key_data['client_email'] ) ) {
            return;
        }

        $token = $this->get_google_access_token( $key_data );
        if ( ! $token ) {
            return;
        }

        $endpoint = 'https://indexing.googleapis.com/v3/urlNotifications:publish';
        $body = wp_json_encode( array(
            'url'  => $url,
            'type' => sanitize_text_field( $action )
        ) );

        wp_remote_post( $endpoint, array(
            'body'     => $body,
            'headers'  => array(
                'Content-Type'  => 'application/json',
                'Authorization' => 'Bearer ' . sanitize_text_field( $token )
            ),
            'timeout'  => 10,
            'blocking' => false
        ) );
    }

    /**
     * Generate OAuth2 Access Token for Google API using JWT
     */
    private function get_google_access_token( $key_data ) {
        $header = wp_json_encode( array( 'alg' => 'RS256', 'typ' => 'JWT' ) );
        $payload = wp_json_encode( array(
            'iss'   => sanitize_email( $key_data['client_email'] ),
            'scope' => 'https://www.googleapis.com/auth/indexing',
            'aud'   => 'https://oauth2.googleapis.com/token',
            'exp'   => time() + 3600,
            'iat'   => time()
        ) );

        $base64_header  = $this->base64url_encode( $header );
        $base64_payload = $this->base64url_encode( $payload );

        $signature = '';
        if ( ! openssl_sign( $base64_header . '.' . $base64_payload, $signature, $key_data['private_key'], 'SHA256' ) ) {
            return false;
        }
        
        $base64_signature = $this->base64url_encode( $signature );
        $jwt = $base64_header . '.' . $base64_payload . '.' . $base64_signature;

        $response = wp_remote_post( 'https://oauth2.googleapis.com/token', array(
            'body' => array(
                'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
                'assertion'  => $jwt
            ),
            'timeout' => 15
        ) );

        if ( is_wp_error( $response ) ) {
            return false;
        }

        $body = json_decode( wp_remote_retrieve_body( $response ), true );
        return isset( $body['access_token'] ) ? $body['access_token'] : false;
    }

    /**
     * Helper for JWT Base64 URL Encoding
     */
    private function base64url_encode( $data ) {
        return rtrim( strtr( base64_encode( $data ), '+/', '-_' ), '=' );
    }
}

new SkillStudy_Instant_Indexing();