<?php
/**
 * Image SEO Automation Class.
 * Automatically adds missing ALT and Title attributes to images dynamically.
 *
 * @package SkillStudy_SEO
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class SkillStudy_Image_SEO {

    public function __construct() {
        // Check if the Image SEO module is enabled globally
        if ( get_option( 'ss_seo_module_image_seo', 'no' ) === 'yes' ) {
            // Hook into the post content
            add_filter( 'the_content', array( $this, 'add_image_attributes' ), 100 );
            
            // Hook into the featured image (post thumbnail)
            add_filter( 'post_thumbnail_html', array( $this, 'add_thumbnail_attributes' ), 100, 5 );
        }
    }

    /**
     * Parse content and replace image tags
     */
    public function add_image_attributes( $content ) {
        if ( empty( $content ) ) {
            return $content;
        }

        // Find all img tags in the content and process them
        $content = preg_replace_callback( '/<img[^>]+>/i', array( $this, 'process_image_tag' ), $content );
        return $content;
    }

    /**
     * Process featured images
     */
    public function add_thumbnail_attributes( $html, $post_id, $post_thumbnail_id, $size, $attr ) {
        if ( empty( $html ) ) {
            return $html;
        }
        return $this->process_image_tag( array( $html ) );
    }

    /**
     * Add missing attributes to a single image tag
     */
    private function process_image_tag( $matches ) {
        $img_tag = $matches[0];

        $auto_alt   = get_option( 'ss_seo_image_auto_alt', 'yes' );
        $auto_title = get_option( 'ss_seo_image_auto_title', 'no' );

        // Process ALT attribute
        if ( $auto_alt === 'yes' ) {
            // Check if alt is missing or empty
            if ( false === stripos( $img_tag, 'alt=' ) || preg_match( '/alt=["\']\s*["\']/i', $img_tag ) ) {
                $alt_text = $this->generate_attribute_text( 'alt', $img_tag );
                
                if ( false === stripos( $img_tag, 'alt=' ) ) {
                    // Add missing alt attribute safely
                    $img_tag = str_replace( '<img', '<img alt="' . esc_attr( $alt_text ) . '"', $img_tag );
                } else {
                    // Fill empty alt attribute safely
                    $img_tag = preg_replace( '/alt=["\']\s*["\']/i', 'alt="' . esc_attr( $alt_text ) . '"', $img_tag );
                }
            }
        }

        // Process Title attribute
        if ( $auto_title === 'yes' ) {
            // Check if title is missing or empty
            if ( false === stripos( $img_tag, 'title=' ) || preg_match( '/title=["\']\s*["\']/i', $img_tag ) ) {
                $title_text = $this->generate_attribute_text( 'title', $img_tag );
                
                if ( false === stripos( $img_tag, 'title=' ) ) {
                    // Add missing title attribute safely
                    $img_tag = str_replace( '<img', '<img title="' . esc_attr( $title_text ) . '"', $img_tag );
                } else {
                    // Fill empty title attribute safely
                    $img_tag = preg_replace( '/title=["\']\s*["\']/i', 'title="' . esc_attr( $title_text ) . '"', $img_tag );
                }
            }
        }

        return $img_tag;
    }

    /**
     * Generate appropriate text based on user settings
     */
    private function generate_attribute_text( $type, $img_tag ) {
        // Secure the dynamic option key
        $allowed_types = array( 'alt', 'title' );
        if ( ! in_array( $type, $allowed_types, true ) ) {
            $type = 'alt'; // Fallback
        }

        $format = get_option( 'ss_seo_image_' . $type . '_format', 'post_title' );
        
        if ( $format === 'post_title' ) {
            // Strip tags to ensure no HTML breaks the attribute quotes
            return wp_strip_all_tags( get_the_title() );
            
        } elseif ( $format === 'site_name' ) {
            return wp_strip_all_tags( get_bloginfo( 'name' ) );
            
        } elseif ( $format === 'file_name' ) {
            // Extract image file name from src attribute safely
            if ( preg_match( '/src=["\'](.*?)["\']/i', $img_tag, $src_matches ) ) {
                $file = basename( sanitize_url( $src_matches[1] ) );
                $file_name = pathinfo( $file, PATHINFO_FILENAME );
                
                // Clean up the file name (convert hyphens and underscores to spaces)
                $clean_name = str_replace( array( '-', '_' ), ' ', $file_name );
                return ucwords( sanitize_text_field( $clean_name ) );
            }
        }
        
        // Default fallback
        return wp_strip_all_tags( get_the_title() );
    }
}

new SkillStudy_Image_SEO();