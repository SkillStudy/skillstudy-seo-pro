<?php
/**
 * Schema Generator Class.
 * Outputs dynamic JSON-LD Schema Markup (Organization, Article, LocalBusiness).
 *
 * @package SkillStudy_SEO
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class SkillStudy_Schema_Generator {

    public function __construct() {
        add_action( 'wp_head', array( $this, 'output_schema' ), 10 );
    }

    /**
     * Main function to output all active schemas in <head>
     */
    public function output_schema() {
        // Check if schema module is enabled globally
        if ( get_option( 'ss_seo_enable_schema', 'yes' ) !== 'yes' ) {
            return;
        }

        $schemas = array();

        // 1. Organization Schema (Loads everywhere to build Knowledge Graph)
        $schemas[] = $this->generate_organization_schema();

        // 2. Local Business Schema (If enabled in Local SEO Tab)
        if ( get_option( 'ss_seo_enable_local_seo', 'no' ) === 'yes' ) {
            $local_schema = $this->generate_local_business_schema();
            if ( ! empty( $local_schema ) ) {
                $schemas[] = $local_schema;
            }
        }

        // 3. Article / NewsArticle Schema (Only on Single Posts)
        if ( is_singular( 'post' ) ) {
            $article_schema = $this->generate_article_schema();
            if ( ! empty( $article_schema ) ) {
                $schemas[] = $article_schema;
            }
        }

        // Output the JSON-LD payload securely
        if ( ! empty( $schemas ) ) {
            echo "\n\n";
            echo '<script type="application/ld+json">';
            echo wp_json_encode( $schemas, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE );
            echo "</script>\n";
            echo "\n\n";
        }
    }

    /**
     * Generates Organization Schema with Social Profiles
     */
    private function generate_organization_schema() {
        $site_url  = home_url( '/' );
        $site_name = get_option( 'ss_seo_site_name', get_bloginfo( 'name' ) );
        $logo_url  = get_option( 'ss_seo_site_logo', '' );

        $schema = array(
            '@context' => 'https://schema.org',
            '@type'    => 'Organization',
            '@id'      => esc_url( $site_url ) . '#organization',
            'name'     => esc_attr( $site_name ),
            'url'      => esc_url( $site_url ),
        );

        if ( ! empty( $logo_url ) ) {
            $schema['logo'] = array(
                '@type' => 'ImageObject',
                'url'   => esc_url( $logo_url )
            );
            $schema['image'] = esc_url( $logo_url );
        }

        // Map Social Profiles
        $socials = array(
            get_option( 'ss_seo_social_facebook', '' ),
            get_option( 'ss_seo_social_twitter', '' ),
            get_option( 'ss_seo_social_instagram', '' ),
            get_option( 'ss_seo_social_linkedin', '' ),
            get_option( 'ss_seo_social_youtube', '' )
        );
        $socials = array_filter( $socials ); 
        
        if ( ! empty( $socials ) ) {
            // Ensure all social URLs are safely escaped
            $schema['sameAs'] = array_map( 'esc_url_raw', array_values( $socials ) );
        }

        return $schema;
    }

    /**
     * Generates LocalBusiness Schema based on Local SEO Settings
     */
    private function generate_local_business_schema() {
        $name    = get_option( 'ss_seo_local_name', get_bloginfo( 'name' ) );
        $phone   = get_option( 'ss_seo_local_phone', '' );
        $address = get_option( 'ss_seo_local_address', '' );

        $schema = array(
            '@context' => 'https://schema.org',
            '@type'    => 'LocalBusiness',
            '@id'      => esc_url( home_url( '/#localbusiness' ) ),
            'name'     => esc_attr( $name ),
            'url'      => esc_url( home_url( '/' ) ),
        );

        if ( ! empty( $phone ) ) {
            $schema['telephone'] = esc_attr( $phone );
        }

        if ( ! empty( $address ) ) {
            $schema['address'] = array(
                '@type'         => 'PostalAddress',
                'streetAddress' => wp_strip_all_tags( $address )
            );
        }

        return $schema;
    }

    /**
     * Generates Article or NewsArticle Schema for Single Posts
     */
    private function generate_article_schema() {
        global $post;
        
        // Ensure $post is a valid WordPress post object to prevent fatal errors
        if ( ! is_a( $post, 'WP_Post' ) ) {
            return array();
        }
        
        $schema_type = get_option( 'ss_seo_default_post_schema', 'Article' );
        $news_cats   = get_option( 'ss_seo_news_categories', '' );
        
        // Dynamically switch to NewsArticle if post belongs to specified categories
        if ( $schema_type !== 'NewsArticle' && ! empty( $news_cats ) ) {
            $news_cats_array = array_map( 'trim', explode( ',', $news_cats ) );
            if ( has_category( $news_cats_array, $post->ID ) ) {
                $schema_type = 'NewsArticle';
            }
        }

        $schema = array(
            '@context'         => 'https://schema.org',
            '@type'            => esc_attr( $schema_type ),
            'mainEntityOfPage' => array(
                '@type' => 'WebPage',
                '@id'   => esc_url( get_permalink( $post->ID ) )
            ),
            'headline'         => esc_attr( get_the_title( $post->ID ) ),
            'datePublished'    => esc_attr( get_the_date( 'c', $post->ID ) ),
            'dateModified'     => esc_attr( get_the_modified_date( 'c', $post->ID ) ),
            'author'           => array(
                '@type' => 'Person',
                'name'  => esc_attr( get_the_author_meta( 'display_name', $post->post_author ) ),
                'url'   => esc_url( get_author_posts_url( $post->post_author ) )
            ),
            'publisher'        => array(
                '@id' => esc_url( home_url( '/#organization' ) )
            )
        );

        if ( has_post_thumbnail( $post->ID ) ) {
            $schema['image'] = array(
                esc_url( get_the_post_thumbnail_url( $post->ID, 'full' ) )
            );
        }

        return $schema;
    }
}

new SkillStudy_Schema_Generator();