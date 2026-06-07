<?php
/**
 * Google Analytics Settings Tab
 *
 * @package SkillStudy_SEO
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Retrieve saved data from the database using unique prefixed variables
$ss_seo_opt_enable_analytics = get_option( 'ss_seo_enable_analytics', 'no' );
$ss_seo_opt_ga_tracking_id   = get_option( 'ss_seo_ga_tracking_id', '' );
?>

<div id="analytics" class="skillstudy-panel" style="display:none;">
    <div style="margin-bottom:30px;">
        <h2 style="font-size:28px; font-weight:800; margin:0 0 10px 0; color:#0f172a;">Google Analytics Integration</h2>
        <p style="color:#64748b; font-size:16px; margin:0;">Connect your website with Google Analytics to track visitors and traffic sources.</p>
    </div>

    <div class="ss-settings-row" style="background:#fff; border:1px solid #e2e8f0; padding:25px; border-radius:12px; margin-bottom: 20px;">
        <h4 style="margin:0 0 15px 0; font-size:16px; color:#0f172a; font-weight:700;">Enable Google Analytics</h4>
        <label style="display: flex; align-items: center; cursor: pointer;">
            <input type="checkbox" name="ss_seo_enable_analytics" value="yes" <?php checked( $ss_seo_opt_enable_analytics, 'yes' ); ?> style="margin-right: 10px; width: 18px !important; height: 18px !important;" />
            <span style="font-size: 15px; color: #1e293b; font-weight: 600;">Check this to enable tracking on your website.</span>
        </label>
    </div>

    <div class="ss-settings-row" style="background:#fff; border:1px solid #e2e8f0; padding:25px; border-radius:12px;">
        <h4 style="margin:0 0 15px 0; font-size:16px; color:#0f172a; font-weight:700;">Google Analytics Measurement ID</h4>
        <input type="text" name="ss_seo_ga_tracking_id" class="ss-input" value="<?php echo esc_attr( $ss_seo_opt_ga_tracking_id ); ?>" placeholder="e.g. G-XXXXXXXXXX" />
        <span class="skillstudy-help-text">Enter your Google Analytics 4 Measurement ID to start tracking.</span>
    </div>

    <div style="margin-top: 30px;">
        <button type="submit" class="ss-btn-equal ss-save-btn">Save Changes</button>
    </div>
</div>