<?php
/**
 * Tab: Schema Markup
 * Handles Global Schema settings and News Category Mapping.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<div class="skillstudy-panel" id="schema" style="display:none;">
    
    <div class="ss-panel-header" style="margin-bottom: 30px;">
        <h2 style="font-size: 24px; font-weight: 800; color: #1e293b; margin: 0 0 5px 0;">Advanced Schema Markup (JSON-LD)</h2>
        <p style="color: #64748b; font-size: 15px; margin: 0;">Generate structured data to help Google understand your content and show Rich Snippets.</p>
    </div>

    <!-- Master Switch Card -->
    <div class="ss-clean-card" style="background: #fff; padding: 25px 30px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; margin-bottom: 30px;">
        <div class="ss-toggle-row" style="display: flex; align-items: center; justify-content: space-between;">
            <div>
                <label style="font-weight: 800; color: #0f172a; font-size: 16px; display: block; margin-bottom: 4px;">Enable Global Schema Markup</label>
                <span style="font-size: 13px; color: #64748b;">Automatically output JSON-LD schema for Organization, Website, and Posts.</span>
            </div>
            <div>
                <input type="checkbox" name="ss_seo_enable_schema" value="yes" <?php checked( get_option('ss_seo_enable_schema'), 'yes' ); ?> style="width: 22px; height: 22px; cursor: pointer;">
            </div>
        </div>
    </div>

    <!-- Article & News Schema Settings -->
    <div class="ss-clean-card" style="background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; margin-bottom: 30px;">
        <h3 style="margin-top: 0; font-size: 18px; font-weight: 700; color: #0f172a; margin-bottom: 20px; border-bottom: 1px solid #f1f5f9; padding-bottom: 10px;">Post Schema Configuration</h3>
        
        <div style="margin-bottom: 25px;">
            <label style="font-weight: 700; color: #1e293b; font-size: 14px; display: block; margin-bottom: 8px;">Default Schema Type for Posts</label>
            <select name="ss_seo_default_post_schema" style="width: 100%; max-width: 400px; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; background: #f8fafc; cursor: pointer;">
                <option value="Article" <?php selected( get_option('ss_seo_default_post_schema', 'Article'), 'Article' ); ?>>Article (Default)</option>
                <option value="BlogPosting" <?php selected( get_option('ss_seo_default_post_schema'), 'BlogPosting' ); ?>>BlogPosting</option>
                <option value="NewsArticle" <?php selected( get_option('ss_seo_default_post_schema'), 'NewsArticle' ); ?>>NewsArticle</option>
            </select>
            <p style="font-size: 12px; color: #64748b; margin-top: 5px;">This schema will be applied to all standard blog posts.</p>
        </div>

        <div style="background: #f8fafc; padding: 20px; border-radius: 8px; border: 1px solid #e2e8f0;">
            <label style="font-weight: 700; color: #2563eb; font-size: 15px; display: block; margin-bottom: 8px;">📰 Dynamic News Category Mapping</label>
            <p style="font-size: 13px; color: #475569; margin-bottom: 12px; line-height: 1.5;">Force posts in specific categories to ALWAYS output <strong>NewsArticle</strong> schema, regardless of the default setting above. Perfect for getting into Google Top Stories.</p>
            
            <input type="text" name="ss_seo_news_categories" value="<?php echo esc_attr( get_option('ss_seo_news_categories') ); ?>" placeholder="e.g. breaking-news, local-samachar, updates" style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; background: #fff;" />
            <p style="font-size: 12px; color: #64748b; margin-top: 8px; font-style: italic;">* Enter category slugs separated by commas (without spaces).</p>
        </div>
    </div>

    <!-- Save Button -->
    <div>
        <button type="submit" class="ss-save-btn" style="background: #2563eb; color: #fff; padding: 12px 30px; font-size: 16px; font-weight: 600; border: none; border-radius: 8px; cursor: pointer; transition: all 0.2s;">
            Save Schema Settings
        </button>
    </div>

</div>