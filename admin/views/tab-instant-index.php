<?php
/**
 * Tab: APIs & Instant Indexing
 * Real API integration settings for Google, Bing, and Gemini AI.
 *
 * @package SkillStudy_SEO
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>

<div class="skillstudy-panel" id="instant-index" style="display:none;">
    
    <div class="ss-panel-header" style="margin-bottom: 30px;">
        <h2 style="font-size: 24px; font-weight: 600; color: var(--ss-secondary); margin: 0 0 5px 0;">APIs & Instant Indexing</h2>
        <p style="color: var(--ss-text-muted); font-size: 15px; margin: 0;">Configure official APIs for Instant Indexing (Google & Bing) and AI Content Generation (Gemini).</p>
    </div>

    <!-- Enable Indexing Toggle -->
    <div class="ss-clean-card" style="background: #fff; padding: 25px 30px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02); border: 1px solid var(--ss-border-light); margin-bottom: 30px;">
        <div class="ss-toggle-row" style="display: flex; align-items: center; justify-content: space-between;">
            <div>
                <label style="font-weight: 600; color: var(--ss-secondary); font-size: 16px; display: block; margin-bottom: 4px;">Enable Instant Indexing via API</label>
                <span style="font-size: 13px; color: var(--ss-text-muted);">Turn this on to automatically notify search engines when posts are created, updated, or deleted.</span>
            </div>
            <div>
                <input type="checkbox" name="ss_seo_enable_instant_index" value="yes" <?php checked( get_option('ss_seo_enable_instant_index'), 'yes' ); ?>>
            </div>
        </div>
    </div>

    <div style="display: flex; gap: 20px; margin-bottom: 30px; flex-wrap: wrap;">
        <!-- Google Service Account JSON -->
        <div class="ss-clean-card" style="flex: 2; min-width: 400px; background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02); border: 1px solid var(--ss-border-light);">
            <div style="display: flex; align-items: center; margin-bottom: 15px; gap: 10px;">
                <svg style="width:24px; height:24px;" viewBox="0 0 24 24"><path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/><path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/><path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/><path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/></svg>
                <h3 style="margin: 0; font-size: 18px; font-weight: 600; color: var(--ss-secondary);">Google Service Account JSON</h3>
            </div>
            <p style="color: var(--ss-text-muted); font-size: 14px; margin-bottom: 15px;">Paste the exact content of your Google Cloud Service Account JSON file here.</p>
            
            <textarea name="ss_seo_google_json_key" class="ss-input" style="font-family: monospace; font-size: 13px; resize: vertical;" rows="8" placeholder='{
  "type": "service_account",
  "project_id": "your-project-id",
  "private_key": "-----BEGIN PRIVATE KEY-----\n...\n-----END PRIVATE KEY-----\n",
  "client_email": "your-service-account@your-project-id.iam.gserviceaccount.com"
}'><?php echo esc_textarea( get_option('ss_seo_google_json_key') ); ?></textarea>
        </div>

        <!-- Bing API Key -->
        <div class="ss-clean-card" style="flex: 1; min-width: 300px; background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02); border: 1px solid var(--ss-border-light);">
            <div style="display: flex; align-items: center; margin-bottom: 15px; gap: 10px;">
                <span class="dashicons dashicons-search" style="color: #00809d; font-size: 24px; width: 24px; height: 24px;"></span>
                <h3 style="margin: 0; font-size: 18px; font-weight: 600; color: var(--ss-secondary);">Bing Webmaster API</h3>
            </div>
            <p style="color: var(--ss-text-muted); font-size: 14px; margin-bottom: 15px;">Get this from Bing Webmaster Tools -> Settings -> API Access.</p>
            
            <input type="text" name="ss_seo_bing_api_key" class="ss-input" value="<?php echo esc_attr( get_option('ss_seo_bing_api_key') ); ?>" placeholder="Enter 32-character API Key" />
        </div>
    </div>

    <!-- NEW: Gemini AI API Key Section -->
    <div class="ss-clean-card" style="background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02); border: 1px solid var(--ss-border-light); margin-bottom: 30px;">
        <div style="display: flex; align-items: center; margin-bottom: 15px; gap: 10px;">
            <span class="dashicons dashicons-superhero" style="color: #4F46E5; font-size: 24px; width: 24px; height: 24px;"></span>
            <h3 style="margin: 0; font-size: 18px; font-weight: 600; color: var(--ss-secondary);">Google Gemini API (AI Writer)</h3>
        </div>
        <p style="color: var(--ss-text-muted); font-size: 14px; margin-bottom: 15px;">Configure your Gemini API key to power the AI content generation tools directly inside your Gutenberg post editor.</p>
        
        <input type="password" name="ss_seo_gemini_api_key" class="ss-input" value="<?php echo esc_attr( get_option('ss_seo_gemini_api_key') ); ?>" placeholder="Enter your Gemini API Key (e.g. AIzaSy...)" />
        <span class="skillstudy-help-text" style="margin-top: 10px;">Your API key is securely stored in the WordPress database and is never shared.</span>
    </div>

    <!-- Auto-Submit Post Types -->
    <div class="ss-clean-card" style="background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02); border: 1px solid var(--ss-border-light); margin-bottom: 30px;">
        <h3 style="margin-top: 0; font-size: 18px; font-weight: 600; color: var(--ss-secondary); margin-bottom: 15px; border-bottom: 1px solid var(--ss-border-light); padding-bottom: 10px;">Auto-Submit Post Types</h3>
        <p style="color: var(--ss-text-muted); font-size: 14px; margin-bottom: 20px;">Selected post types will be automatically sent to the Indexing API upon publishing or updating.</p>
        
        <div style="display: flex; gap: 30px;">
            <label style="display: flex; align-items: center; font-size: 15px; font-weight: 600; color: var(--ss-secondary); cursor: pointer;">
                <input type="checkbox" name="ss_seo_index_posts" value="yes" <?php checked( get_option('ss_seo_index_posts', 'yes'), 'yes' ); ?>>
                Posts
            </label>
            <label style="display: flex; align-items: center; font-size: 15px; font-weight: 600; color: var(--ss-secondary); cursor: pointer;">
                <input type="checkbox" name="ss_seo_index_pages" value="yes" <?php checked( get_option('ss_seo_index_pages', 'yes'), 'yes' ); ?>>
                Pages
            </label>
        </div>
    </div>

    <!-- Save Button -->
    <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid var(--ss-border-light);">
        <button type="submit" class="ss-btn-equal ss-save-btn">Save API Settings</button>
    </div>

</div>