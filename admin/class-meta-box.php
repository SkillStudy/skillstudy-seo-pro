<?php
/**
 * SEO Meta Box for Individual Posts/Pages.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class SkillStudy_SEO_Meta_Box {

    public function __construct() {
        add_action( 'add_meta_boxes', array( $this, 'add_seo_meta_box' ) );
        add_action( 'save_post', array( $this, 'save_seo_meta_data' ) );
    }

    /**
     * Add Meta Box to Posts and Pages
     */
    public function add_seo_meta_box() {
        $screens = array( 'post', 'page' );
        foreach ( $screens as $screen ) {
            add_meta_box(
                'ss_seo_post_meta_box',           // Unique ID
                'SkillStudy SEO - Post Settings', // Box Title
                array( $this, 'render_meta_box_html' ), // Content callback
                $screen,                          // Post type
                'normal',                         // Context (where it appears)
                'high'                            // Priority
            );
        }
    }

    /**
     * Render the Meta Box HTML
     */
    public function render_meta_box_html( $post ) {
        // Add a nonce field so we can check for it later.
        wp_nonce_field( 'ss_seo_save_meta_data', 'ss_seo_meta_nonce' );

        // Retrieve existing values from database
        $seo_title = get_post_meta( $post->ID, '_ss_seo_title', true );
        $seo_desc  = get_post_meta( $post->ID, '_ss_seo_description', true );
        $focus_kw  = get_post_meta( $post->ID, '_ss_seo_focus_keyword', true );
        $noindex   = get_post_meta( $post->ID, '_ss_seo_noindex', true );

        // Simple Premium UI for Meta Box
        echo '<style>
            .ss-mb-row { margin-bottom: 20px; }
            .ss-mb-label { display: block; font-weight: 700; color: #1e293b; margin-bottom: 5px; font-size: 14px; }
            .ss-mb-input { width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 14px; }
            .ss-mb-help { font-size: 12px; color: #64748b; margin-top: 4px; display: block; }
        </style>';

        echo '<div style="padding: 10px 0;">';

        // SEO Title
        echo '<div class="ss-mb-row">';
        echo '<label class="ss-mb-label" for="ss_seo_title">SEO Title</label>';
        echo '<input type="text" id="ss_seo_title" name="ss_seo_title" class="ss-mb-input" value="' . esc_attr( $seo_title ) . '" placeholder="Leave blank to use default post title" />';
        echo '<span class="ss-mb-help">Custom title for search engines. Keep it between 50-60 characters.</span>';
        echo '</div>';

        // SEO Description
        echo '<div class="ss-mb-row">';
        echo '<label class="ss-mb-label" for="ss_seo_description">Meta Description</label>';
        echo '<textarea id="ss_seo_description" name="ss_seo_description" class="ss-mb-input" rows="3" placeholder="Leave blank to auto-generate from content">' . esc_textarea( $seo_desc ) . '</textarea>';
        echo '<span class="ss-mb-help">Write a compelling description to increase CTR. Keep it around 150-160 characters.</span>';
        echo '</div>';

        // Focus Keyword
        echo '<div class="ss-mb-row">';
        echo '<label class="ss-mb-label" for="ss_seo_focus_keyword">Focus Keyword</label>';
        echo '<input type="text" id="ss_seo_focus_keyword" name="ss_seo_focus_keyword" class="ss-mb-input" value="' . esc_attr( $focus_kw ) . '" placeholder="e.g., WordPress SEO Plugin" />';
        echo '</div>';

        // Advanced: NoIndex
        echo '<div class="ss-mb-row">';
        echo '<label style="display:flex; align-items:center; font-weight:600; color:#ef4444; cursor:pointer;">';
        echo '<input type="checkbox" name="ss_seo_noindex" value="yes" ' . checked( $noindex, 'yes', false ) . ' style="margin-right:8px;" />';
        echo 'Hide this post from Search Engines (NoIndex)';
        echo '</label>';
        echo '</div>';

        echo '</div>';
    }

    /**
     * Save the Meta Box Data
     */
    public function save_seo_meta_data( $post_id ) {
        // 1. Check Nonce (Sanitized and unslashed for security)
        if ( ! isset( $_POST['ss_seo_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ss_seo_meta_nonce'] ) ), 'ss_seo_save_meta_data' ) ) {
            return;
        }
        // 2. Ignore Auto-Saves
        if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
            return;
        }
        // 3. Check User Permissions
        if ( ! current_user_can( 'edit_post', $post_id ) ) {
            return;
        }

        // 4. Save SEO Title
        if ( isset( $_POST['ss_seo_title'] ) ) {
            update_post_meta( $post_id, '_ss_seo_title', sanitize_text_field( wp_unslash( $_POST['ss_seo_title'] ) ) );
        }

        // 5. Save SEO Description
        if ( isset( $_POST['ss_seo_description'] ) ) {
            update_post_meta( $post_id, '_ss_seo_description', sanitize_textarea_field( wp_unslash( $_POST['ss_seo_description'] ) ) );
        }

        // 6. Save Focus Keyword
        if ( isset( $_POST['ss_seo_focus_keyword'] ) ) {
            update_post_meta( $post_id, '_ss_seo_focus_keyword', sanitize_text_field( wp_unslash( $_POST['ss_seo_focus_keyword'] ) ) );
        }

        // 7. Save NoIndex Checkbox (if unchecked, it won't be in $_POST)
        $noindex_value = isset( $_POST['ss_seo_noindex'] ) ? 'yes' : 'no';
        update_post_meta( $post_id, '_ss_seo_noindex', $noindex_value );
    }
}

new SkillStudy_SEO_Meta_Box();