<?php
/**
 * Table of Contents (TOC) Gutenberg Block
 *
 * @package SkillStudy_SEO
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class SkillStudy_SEO_TOC_Block {

    /**
     * Constructor to initialize hooks.
     */
    public function __construct() {
        add_action( 'init', array( $this, 'register_block' ) );
        
        // Add IDs to headings before content is rendered on frontend
        add_filter( 'the_content', array( $this, 'add_ids_to_headings' ), 15 );
    }

    /**
     * Registers the Gutenberg Block securely.
     */
    public function register_block() {
        if ( ! function_exists( 'register_block_type' ) ) {
            return;
        }

        register_block_type( 'skillstudy-seo/table-of-contents', array(
            'api_version'     => 2,
            'title'           => 'SkillStudy TOC',
            'icon'            => 'list-view',
            'category'        => 'design',
            'description'     => 'Automatically adds a Table of Contents based on your post headings.',
            'render_callback' => array( $this, 'render_toc_block' ),
        ) );

        add_action( 'enqueue_block_editor_assets', array( $this, 'enqueue_editor_assets' ) );
    }

    /**
     * Inline JS to render block in the editor safely.
     */
    public function enqueue_editor_assets() {
        // Register a dummy handle to attach our inline script with proper dependencies
        wp_register_script( 'ss-toc-editor-script', false, array( 'wp-blocks', 'wp-element' ), '1.0.0', true );
        wp_enqueue_script( 'ss-toc-editor-script' );

        $js_code = "
            wp.blocks.registerBlockType('skillstudy-seo/table-of-contents', {
                title: 'SkillStudy TOC',
                icon: 'list-view',
                category: 'design',
                edit: function() {
                    return wp.element.createElement(
                        'div',
                        { 
                            style: { 
                                padding: '20px', 
                                border: '1px solid #4F46E5', 
                                borderRadius: '8px', 
                                backgroundColor: '#1e293b', 
                                color: '#ffffff', 
                                fontWeight: '600' 
                            } 
                        },
                        '📖 SkillStudy SEO: Table of Contents (Will render automatically on frontend)'
                    );
                },
                save: function() { return null; } 
            });
        ";
        wp_add_inline_script( 'ss-toc-editor-script', $js_code );
    }

    /**
     * Add id attribute to h2, h3, h4 tags dynamically.
     */
    public function add_ids_to_headings( $content ) {
        // Only modify single posts/pages in the main loop
        if ( ! is_singular() || ! in_the_loop() || ! is_main_query() ) {
            return $content;
        }

        $pattern = '/<h([2-4])(.*?)>(.*?)<\/h[2-4]>/i';
        $content = preg_replace_callback( $pattern, function( $matches ) {
            $level = $matches[1];
            $attrs = $matches[2];
            $text  = $matches[3];

            if ( stripos( $attrs, 'id=' ) !== false ) {
                return $matches[0];
            }

            // Clean title for ID slug
            $slug = sanitize_title( wp_strip_all_tags( $text ) );
            if ( empty( $slug ) ) {
                $slug = 'heading-' . wp_rand( 100, 999 );
            }

            return sprintf( '<h%d%s id="%s">%s</h%d>', $level, $attrs, esc_attr( $slug ), $text, $level );
        }, $content );

        return $content;
    }

    /**
     * Render the TOC HTML on the frontend.
     */
    public function render_toc_block( $attributes, $content ) {
        global $post;
        if ( ! $post ) {
            return '';
        }

        $post_content = $post->post_content;
        $pattern = '/<h([2-4]).*?>(.*?)<\/h[2-4]>/i';
        
        if ( ! preg_match_all( $pattern, $post_content, $matches, PREG_SET_ORDER ) ) {
            return '<div class="skillstudy-toc-wrap" style="background:#1e293b; border:1px solid #4F46E5; border-radius:8px; padding:20px; margin-bottom:25px; color:#ffffff;">No headings found for Table of Contents.</div>';
        }

        $html  = '<div class="skillstudy-toc-wrap" style="background:#1e293b; border:1px solid #4F46E5; border-radius:8px; padding:25px; margin-bottom:30px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);">';
        $html .= '<h3 class="ss-toc-title" style="margin-top:0; font-size:20px; font-weight:600; color:#ffffff; margin-bottom:15px; border-bottom:1px solid rgba(255,255,255,0.1); padding-bottom:12px;">Table of Contents</h3>';
        $html .= '<ul style="list-style:none; padding-left:0; margin:0;">';

        foreach ( $matches as $match ) {
            $level = intval( $match[1] );
            $text  = wp_strip_all_tags( $match[2] );
            $slug  = sanitize_title( $text );
            
            if ( empty( $slug ) ) continue;

            // Indent h3 and h4 tags
            $padding = ( $level - 2 ) * 15; 
            
            $html .= sprintf(
                '<li style="margin-bottom:12px; padding-left:%dpx; line-height:1.5;"><a href="#%s" style="color:#e0e7ff; text-decoration:none; font-weight:500;">%s</a></li>',
                $padding,
                esc_attr( $slug ),
                esc_html( $text )
            );
        }

        $html .= '</ul></div>';

        // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        return $html; 
    }
}

new SkillStudy_SEO_TOC_Block();