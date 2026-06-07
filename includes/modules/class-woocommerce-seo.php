<?php
/**
 * WooCommerce SEO Module.
 * Automatically injects Product, Book, or Course Schema and removes default WooCommerce schema duplicates.
 * Optimized for Google Search Console Warning-Free indexing.
 *
 * @package SkillStudy_SEO
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'SkillStudy_SEO_WooCommerce' ) ) {

    class SkillStudy_SEO_WooCommerce {

        /**
         * Constructor.
         */
        public function __construct() {
            // Check if WooCommerce SEO module is enabled in admin settings
            if ( 'yes' !== get_option( 'ss_seo_wc_enable', 'no' ) ) {
                return;
            }

            // Output custom schema
            add_action( 'wp_head', array( $this, 'output_product_schema' ), 10 );
            
            // Disable default WooCommerce schema to prevent duplicates in Google Search Console
            add_filter( 'woocommerce_structured_data_product', '__return_empty_array' );
        }

        /**
         * Outputs the custom Schema for products based on user settings and Meta Box.
         */
        public function output_product_schema() {
            // Proceed only if WooCommerce is active and it's a single product page
            if ( ! class_exists( 'WooCommerce' ) || ! function_exists( 'is_product' ) || ! is_product() ) {
                return;
            }

            global $product;
            if ( ! is_a( $product, 'WC_Product' ) ) {
                return;
            }

            $post_id   = $product->get_id();
            $site_name = get_option( 'ss_seo_site_name', get_bloginfo( 'name' ) );

            // Sync with Custom Schema Override from SEO Meta Box
            $custom_schema = get_post_meta( $post_id, '_ss_seo_custom_schema', true );

            // Default to Product, but allow Book or Course overrides
            $schema_type = ( ! empty( $custom_schema ) && 'default' !== $custom_schema ) ? $custom_schema : 'Product';

            $raw_description = $product->get_short_description() ? $product->get_short_description() : $product->get_description();
            $description     = wp_trim_words( wp_strip_all_tags( strip_shortcodes( $raw_description ) ), 40, '...' );
            
            // Prevent Google Search Console Missing SKU Warning
            $sku = $product->get_sku();
            if ( empty( $sku ) ) {
                $sku = 'SKU-' . $post_id; 
            }

            // Safe Price Fetching (Prevents empty price errors in GSC)
            $price = $product->get_price();
            if ( empty( $price ) ) {
                $price = '0.00';
            }

            // Build Base Schema
            $schema = array(
                '@context'    => 'https://schema.org/',
                '@type'       => sanitize_text_field( $schema_type ),
                'name'        => wp_strip_all_tags( $product->get_name() ),
                'description' => empty( $description ) ? wp_strip_all_tags( $product->get_name() ) : esc_html( $description ),
                'url'         => esc_url( get_permalink( $post_id ) ),
                'sku'         => esc_html( $sku ),
                'brand'       => array(
                    '@type' => 'Brand',
                    'name'  => esc_html( $site_name )
                ),
                'offers'      => array(
                    '@type'           => 'Offer',
                    'priceCurrency'   => get_woocommerce_currency(),
                    'price'           => esc_attr( $price ),
                    'priceValidUntil' => gmdate( 'Y-12-31', strtotime( '+1 year' ) ), // GSC Requirement
                    'itemCondition'   => 'https://schema.org/NewCondition',
                    'availability'    => $product->is_in_stock() ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
                    'url'             => esc_url( get_permalink( $post_id ) ),
                    'seller'          => array(
                        '@type' => 'Organization',
                        'name'  => esc_html( $site_name ),
                    ),
                ),
            );

            // Add Product Image
            $image_id = $product->get_image_id();
            if ( $image_id ) {
                $image_url = wp_get_attachment_url( $image_id );
                if ( $image_url ) {
                    $schema['image'] = array( esc_url_raw( $image_url ) );
                }
            }

            // Add Aggregate Ratings (Stars in Search Results)
            $rating_count = $product->get_review_count();
            $rating_value = $product->get_average_rating();
            
            if ( $rating_count > 0 && $rating_value > 0 ) {
                $schema['aggregateRating'] = array(
                    '@type'       => 'AggregateRating',
                    'ratingValue' => esc_html( $rating_value ),
                    'reviewCount' => esc_html( $rating_count ),
                );
            }

            // Add Specific Properties for 'Book' (E-books / Study Materials)
            if ( 'Book' === $schema_type ) {
                $schema['author'] = array(
                    '@type' => 'Organization',
                    'name'  => esc_html( $site_name ),
                );
                $schema['bookFormat'] = 'https://schema.org/EBook';
            }

            // Add Specific Properties for 'Course'
            if ( 'Course' === $schema_type ) {
                $schema['provider'] = array(
                    '@type'  => 'Organization',
                    'name'   => esc_html( $site_name ),
                    'sameAs' => esc_url( home_url( '/' ) ),
                );
            }

            // Output the schema
            echo "\n\n";
            echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
            echo "\n\n";
        }
    }

    new SkillStudy_SEO_WooCommerce();
}