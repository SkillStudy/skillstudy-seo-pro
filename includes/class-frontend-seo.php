<?php
/**
 * Frontend SEO Class.
 * Outputs Meta Tags, Open Graph, Twitter Cards, and Canonical URLs dynamically.
 *
 * @package SkillStudy_SEO
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class SkillStudy_Frontend_SEO {

    public function __construct() {
        // Take over the WordPress Title Tag
        add_filter( 'pre_get_document_title', array( $this, 'generate_dynamic_title' ), 999 );
        
        // Inject SEO Meta Tags into <head>
        add_action( 'wp_head', array( $this, 'output_seo_meta_tags' ), 1 );
    }

    /**
     * Generate Smart SEO Titles (Now with Meta Box Support)
     */
    public function generate_dynamic_title( $title ) {
        if ( is_singular() ) {
            global $post;
            
            // Ensure $post is a valid WordPress post object
            if ( is_a( $post, 'WP_Post' ) ) {
                // 1. Check if user entered a custom title in the Meta Box
                $custom_title = get_post_meta( $post->ID, '_ss_seo_title', true );
                if ( ! empty( $custom_title ) ) {
                    return $custom_title;
                }
            }
        }

        $site_name = get_option( 'ss_seo_site_name', get_bloginfo( 'name' ) );
        $separator = ' - ';

        if ( is_front_page() || is_home() ) {
            return $site_name . $separator . get_bloginfo( 'description' );
        } elseif ( is_singular() ) {
            return get_the_title() . $separator . $site_name;
        } elseif ( is_category() || is_tag() || is_tax() ) {
            return single_term_title( '', false ) . $separator . $site_name;
        }

        return $title; // Fallback
    }

    /**
     * Print Meta Tags in <head>
     */
    public function output_seo_meta_tags() {
        // 1. Basic Setup
        $site_name   = get_option( 'ss_seo_site_name', get_bloginfo( 'name' ) );
        $current_url = $this->get_current_url();
        $description = $this->get_dynamic_description();
        $image_url   = $this->get_dynamic_image();
        $title       = $this->generate_dynamic_title( '' );

        echo "\n<!-- SkillStudy SEO Pro Meta Tags -->\n";

        // Check for NoIndex setting from Meta Box
        if ( is_singular() ) {
            global $post;
            if ( is_a( $post, 'WP_Post' ) ) {
                $noindex = get_post_meta( $post->ID, '_ss_seo_noindex', true );
                if ( $noindex === 'yes' ) {
                    echo '<meta name="robots" content="noindex, nofollow" />' . "\n";
                } else {
                    echo '<meta name="robots" content="index, follow, max-image-preview:large" />' . "\n";
                }
            } else {
                echo '<meta name="robots" content="index, follow, max-image-preview:large" />' . "\n";
            }
        } else {
            echo '<meta name="robots" content="index, follow, max-image-preview:large" />' . "\n";
        }

        // 2. Standard Meta Tags
        if ( ! empty( $description ) ) {
            echo '<meta name="description" content="' . esc_attr( wp_strip_all_tags( $description ) ) . '" />' . "\n";
        }
        echo '<link rel="canonical" href="' . esc_url( $current_url ) . '" />' . "\n";

        // 3. Open Graph Tags (Facebook, WhatsApp, LinkedIn)
        echo '<meta property="og:locale" content="' . esc_attr( get_locale() ) . '" />' . "\n";
        echo '<meta property="og:type" content="' . ( is_singular() ? 'article' : 'website' ) . '" />' . "\n";
        echo '<meta property="og:title" content="' . esc_attr( $title ) . '" />' . "\n";
        if ( ! empty( $description ) ) {
            echo '<meta property="og:description" content="' . esc_attr( wp_strip_all_tags( $description ) ) . '" />' . "\n";
        }
        echo '<meta property="og:url" content="' . esc_url( $current_url ) . '" />' . "\n";
        echo '<meta property="og:site_name" content="' . esc_attr( $site_name ) . '" />' . "\n";
        if ( ! empty( $image_url ) ) {
            echo '<meta property="og:image" content="' . esc_url( $image_url ) . '" />' . "\n";
            echo '<meta property="og:image:secure_url" content="' . esc_url( $image_url ) . '" />' . "\n";
        }

        // 4. Twitter Cards
        $twitter_card = get_option( 'ss_seo_twitter_card_type', 'summary_large_image' );
        echo '<meta name="twitter:card" content="' . esc_attr( $twitter_card ) . '" />' . "\n";
        echo '<meta name="twitter:title" content="' . esc_attr( $title ) . '" />' . "\n";
        if ( ! empty( $description ) ) {
            echo '<meta name="twitter:description" content="' . esc_attr( wp_strip_all_tags( $description ) ) . '" />' . "\n";
        }
        if ( ! empty( $image_url ) ) {
            echo '<meta name="twitter:image" content="' . esc_url( $image_url ) . '" />' . "\n";
        }

        echo "<!-- /SkillStudy SEO Pro Meta Tags -->\n\n";
    }

    /**
     * Helper: Get dynamic description (Now with Meta Box Support)
     */
    private function get_dynamic_description() {
        if ( is_singular() ) {
            global $post;
            
            if ( is_a( $post, 'WP_Post' ) ) {
                // 1. Check if user entered a custom description in the Meta Box
                $custom_desc = get_post_meta( $post->ID, '_ss_seo_description', true );
                if ( ! empty( $custom_desc ) ) {
                    return $custom_desc;
                }

                // 2. Fallback to excerpt or content
                if ( ! empty( $post->post_excerpt ) ) {
                    return wp_strip_all_tags( $post->post_excerpt );
                } else {
                    $content = wp_strip_all_tags( strip_shortcodes( $post->post_content ) );
                    // Using WordPress native function instead of mb_substr for better compatibility
                    return wp_html_excerpt( $content, 155, '...' );
                }
            }
        }
        return get_option( 'ss_seo_global_description', get_bloginfo( 'description' ) );
    }

    /**
     * Helper: Get dynamic featured image or fallback OG image
     */
    private function get_dynamic_image() {
        if ( is_singular() && has_post_thumbnail() ) {
            return get_the_post_thumbnail_url( null, 'full' );
        }
        // Fallback to Default Social Image set in admin
        return get_option( 'ss_seo_default_og_image', '' );
    }

    /**
     * Helper: Get precise current URL
     */
    private function get_current_url() {
        if ( is_singular() ) {
            return get_permalink();
        } elseif ( is_category() || is_tag() || is_tax() ) {
            return get_term_link( get_queried_object() );
        }
        
        global $wp;
        return home_url( add_query_arg( array(), $wp->request ) );
    }
}

new SkillStudy_Frontend_SEO();