<?php
/**
 * XML Sitemap Generator Class.
 * Generates a dynamic XML sitemap for the website and disables default WP sitemap if requested.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class SkillStudy_Sitemap_Generator {

    public function __construct() {
        // Disable default WP sitemap if the option is checked in settings
        if ( get_option( 'ss_seo_disable_wp_sitemap', 'no' ) === 'yes' ) {
            add_filter( 'wp_sitemaps_enabled', '__return_false' );
        }

        // Setup custom sitemap if enabled
        if ( get_option( 'ss_seo_enable_sitemap', 'yes' ) === 'yes' ) {
            add_action( 'init', array( $this, 'add_sitemap_endpoint' ) );
            add_filter( 'query_vars', array( $this, 'add_sitemap_query_var' ) );
            add_action( 'template_redirect', array( $this, 'render_sitemap' ) );
        }
    }

    /**
     * Add rewrite rule for sitemap.xml
     */
    public function add_sitemap_endpoint() {
        add_rewrite_rule( '^sitemap\.xml$', 'index.php?ss_sitemap=1', 'top' );
    }

    /**
     * Register custom query variable
     */
    public function add_sitemap_query_var( $vars ) {
        $vars[] = 'ss_sitemap';
        return $vars;
    }

    /**
     * Intercept request and render XML
     */
    public function render_sitemap() {
        if ( get_query_var( 'ss_sitemap' ) ) {
            $this->generate_xml_sitemap();
            exit;
        }
    }

    /**
     * Output the XML content
     */
    private function generate_xml_sitemap() {
        header( 'Content-Type: text/xml; charset=utf-8' );
        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        // 1. Add Homepage
        echo "\t<url>\n";
        echo "\t\t<loc>" . esc_url( home_url( '/' ) ) . "</loc>\n";
        echo "\t\t<changefreq>daily</changefreq>\n";
        echo "\t\t<priority>1.0</priority>\n";
        echo "\t</url>\n";

        // 2. Add Posts and Pages based on settings
        $index_posts = get_option( 'ss_seo_index_posts', 'yes' );
        $index_pages = get_option( 'ss_seo_index_pages', 'yes' );
        
        $post_types = array();
        if ( $index_posts === 'yes' ) {
            $post_types[] = 'post';
        }
        if ( $index_pages === 'yes' ) {
            $post_types[] = 'page';
        }

        if ( ! empty( $post_types ) ) {
            $args = array(
                'post_type'      => $post_types,
                'post_status'    => 'publish',
                'posts_per_page' => 1000,
                'orderby'        => 'modified',
                'order'          => 'DESC',
            );

            $query = new WP_Query( $args );

            if ( $query->have_posts() ) {
                while ( $query->have_posts() ) {
                    $query->the_post();
                    $modified_time = get_the_modified_time( 'c' );
                    
                    echo "\t<url>\n";
                    echo "\t\t<loc>" . esc_url( get_permalink() ) . "</loc>\n";
                    echo "\t\t<lastmod>" . esc_html( $modified_time ) . "</lastmod>\n";
                    echo "\t\t<changefreq>weekly</changefreq>\n";
                    echo "\t\t<priority>0.8</priority>\n";
                    echo "\t</url>\n";
                }
                wp_reset_postdata();
            }
        }

        echo '</urlset>';
    }
}

new SkillStudy_Sitemap_Generator();