<?php
/**
 * Tab: Ads.txt Manager
 *
 * @package SkillStudy_SEO
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Retrieve saved ads.txt content from the database using a prefixed variable
$ss_seo_ads_content = get_option( 'ss_seo_ads_txt_content', '' );
?>

<div class="skillstudy-panel" id="ads" style="display:none;">
    
    <div class="ss-panel-header" style="margin-bottom: 30px;">
        <h2 style="font-size: 24px; font-weight: 600; color: var(--ss-secondary); margin: 0 0 5px 0;">Ads.txt Manager</h2>
        <p style="color: var(--ss-text-muted); font-size: 15px; margin: 0;">Manage your ads.txt file content directly from here for Google AdSense and other ad networks.</p>
    </div>

    <div class="ss-clean-card" style="background: #fff; padding: 30px; border-radius: 12px; border: 1px solid var(--ss-border-light); box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02);">
        <h3 style="font-size: 18px; font-weight: 600; margin-top: 0; margin-bottom: 15px; color: var(--ss-secondary);">Ads.txt Content</h3>
        
        <textarea name="ss_seo_ads_txt_content" class="ss-input" rows="12" style="font-family: monospace; font-size: 13px; background: #f8fafc; resize: vertical;" placeholder="google.com, pub-0000000000000000, DIRECT, f08c47fec0942fa0"><?php echo esc_textarea( $ss_seo_ads_content ); ?></textarea>
        
        <span class="skillstudy-help-text" style="display:block; margin-top:10px; color: var(--ss-text-muted); font-size:13px;">Paste your Google AdSense or other publisher IDs here. Each entry must be on a new line.</span>
    </div>

    <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid var(--ss-border-light);">
        <button type="submit" class="ss-btn-equal ss-save-btn">Save Ads Settings</button>
    </div>
    
</div>