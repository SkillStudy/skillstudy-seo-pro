<?php
/**
 * Tab: SEO Tools & Database
 *
 * @package SkillStudy_SEO
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>

<div class="skillstudy-panel" id="tools" style="display:none;">
    
    <div class="ss-panel-header" style="margin-bottom: 30px;">
        <h2 style="font-size: 24px; font-weight: 600; color: var(--ss-secondary); margin: 0 0 5px 0;">SEO Tools & Database</h2>
        <p style="color: var(--ss-text-muted); font-size: 15px; margin: 0;">Manage your robots.txt, export/import settings, and reset the plugin to factory defaults.</p>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
        
        <!-- Robots.txt Editor -->
        <div class="ss-clean-card" style="grid-column: span 2; background: #fff; padding: 30px; border-radius: 12px; border: 1px solid var(--ss-border-light); box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02);">
            <h3 style="font-size: 18px; font-weight: 600; margin-top: 0; margin-bottom: 15px; color: var(--ss-secondary);">Robots.txt Editor</h3>
            <p style="font-size: 13px; color: var(--ss-text-muted); margin-bottom: 15px; line-height: 1.5;">Directly edit your virtual robots.txt file to control which pages search engines are allowed to crawl.</p>
            <textarea name="ss_seo_robots_txt" class="ss-input" style="height: 200px; font-family: monospace; font-size: 13px; background: #f8fafc; resize: vertical;" placeholder="User-agent: *&#10;Disallow: /wp-admin/&#10;Allow: /wp-admin/admin-ajax.php"><?php echo esc_textarea( get_option('ss_seo_robots_txt', '') ); ?></textarea>
        </div>

        <!-- Import / Export Settings -->
        <div class="ss-clean-card" style="background: #fff; padding: 30px; border-radius: 12px; border: 1px solid var(--ss-border-light); box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02);">
            <h3 style="font-size: 18px; font-weight: 600; margin-top: 0; margin-bottom: 10px; color: var(--ss-secondary);">Backup & Restore</h3>
            <p style="font-size: 13px; color: var(--ss-text-muted); margin-bottom: 20px;">Export your current SEO settings as a JSON file or import settings.</p>
            
            <div style="display: flex; gap: 15px;">
                <button type="button" id="ss-export-btn" class="button-secondary">Export Settings</button>
                <label for="ss-import-file" class="button-secondary" style="margin:0;">Import Settings</label>
                <input type="file" id="ss-import-file" accept=".json" style="display:none;">
            </div>
            <div id="ss-import-notice" style="font-size: 13px; color: var(--ss-success); display: none; margin-top: 10px;"></div>
        </div>

        <!-- Factory Reset Settings -->
        <div class="ss-clean-card" style="background: #fff; padding: 30px; border-radius: 12px; border: 1px solid #fde68a; box-shadow: 0 4px 6px -1px rgba(245, 158, 11, 0.05);">
            <h3 style="font-size: 18px; font-weight: 600; margin-top: 0; margin-bottom: 10px; color: #d97706;">System Reset</h3>
            <p style="font-size: 13px; color: var(--ss-text-muted); margin-bottom: 20px;">Permanently delete all SEO settings. This cannot be undone.</p>
            
            <button type="button" id="ss-reset-all-btn" class="ss-factory-reset-btn" style="background: #f59e0b; color: #fff; padding: 12px 24px; border: none; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; transition: 0.2s; box-shadow: 0 2px 4px rgba(245, 158, 11, 0.2);">Reset All Settings</button>
        </div>

    </div>
    
    <!-- Save Button -->
    <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid var(--ss-border-light);">
        <button type="submit" class="ss-btn-equal ss-save-btn">Save Tools Settings</button>
    </div>

</div>