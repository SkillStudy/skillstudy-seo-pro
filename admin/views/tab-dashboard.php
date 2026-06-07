<?php
/**
 * Tab: Dashboard / Module Manager
 * Provides a high-level overview, Analytics, and On/Off switches for all major modules.
 *
 * @package SkillStudy_SEO
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Fetch live data for Analytics Panel
$ss_seo_redirects_list = get_option( 'ss_seo_redirects_list', array() );
$ss_seo_total_redirects = is_array( $ss_seo_redirects_list ) ? count( $ss_seo_redirects_list ) : 0;

// Future-proofing: Placeholders for 404 logs and API pings (can be connected to database later)
$ss_seo_total_404s = get_option( 'ss_seo_total_404_count', 0 ); 
$ss_seo_total_pings = get_option( 'ss_seo_total_api_pings', 0 );
?>
<div class="skillstudy-panel" id="dashboard" style="display:block;">
    
    <div class="ss-panel-header" style="margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h2 style="font-size: 24px; font-weight: 800; color: #1e293b; margin: 0 0 5px 0;">SkillStudy SEO Dashboard</h2>
            <p style="color: #64748b; font-size: 15px; margin: 0;">Welcome back! Monitor your site's SEO health and manage modules.</p>
        </div>
        <div style="background: #f1f5f9; padding: 10px 20px; border-radius: 8px; border: 1px solid #cbd5e1;">
            <strong style="color: #0f172a; font-size: 14px;">Site:</strong> 
            <span style="color: #2563eb; font-size: 14px; font-weight: 600;"><?php echo esc_url( home_url() ); ?></span>
        </div>
    </div>

    <div class="ss-stat-grid">
        <div class="ss-stat-card">
            <div class="ss-stat-icon blue"><span class="dashicons dashicons-external"></span></div>
            <div class="ss-stat-details">
                <h4>Active Redirects</h4>
                <span><?php echo esc_html( $ss_seo_total_redirects ); ?></span>
            </div>
        </div>
        
        <div class="ss-stat-card">
            <div class="ss-stat-icon orange"><span class="dashicons dashicons-warning"></span></div>
            <div class="ss-stat-details">
                <h4>404 Errors Caught</h4>
                <span><?php echo esc_html( $ss_seo_total_404s ); ?></span>
            </div>
        </div>

        <div class="ss-stat-card">
            <div class="ss-stat-icon green"><span class="dashicons dashicons-controls-forward"></span></div>
            <div class="ss-stat-details">
                <h4>Instant API Pings</h4>
                <span><?php echo esc_html( $ss_seo_total_pings ); ?></span>
            </div>
        </div>
    </div>
    
    <h3 style="font-size: 18px; font-weight: 700; color: #0f172a; margin-bottom: 20px; padding-bottom: 10px; border-bottom: 1px solid #e2e8f0;">Module Manager</h3>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 25px; margin-bottom: 30px;">
        
        <div class="ss-module-card">
            <div>
                <h3 style="margin: 0 0 5px 0; font-size: 16px; font-weight: 700; color: #0f172a;">Advanced Schema (JSON-LD)</h3>
                <p style="margin: 0; font-size: 13px; color: #64748b;">Enable rich snippets and Knowledge Graph.</p>
            </div>
            <label class="ss-switch">
                <input type="checkbox" name="ss_seo_enable_schema" value="yes" <?php checked( get_option('ss_seo_enable_schema'), 'yes' ); ?>>
                <span class="ss-slider"></span>
            </label>
        </div>

        <div class="ss-module-card">
            <div>
                <h3 style="margin: 0 0 5px 0; font-size: 16px; font-weight: 700; color: #0f172a;">XML Sitemap Index</h3>
                <p style="margin: 0; font-size: 13px; color: #64748b;">Fast indexing with custom sitemaps.</p>
            </div>
            <label class="ss-switch">
                <input type="checkbox" name="ss_seo_enable_sitemap" value="yes" <?php checked( get_option('ss_seo_enable_sitemap'), 'yes' ); ?>>
                <span class="ss-slider"></span>
            </label>
        </div>

        <div class="ss-module-card">
            <div>
                <h3 style="margin: 0 0 5px 0; font-size: 16px; font-weight: 700; color: #0f172a;">404 Monitor & Redirects</h3>
                <p style="margin: 0; font-size: 13px; color: #64748b;">Track broken links and redirect them safely.</p>
            </div>
            <label class="ss-switch">
                <input type="checkbox" name="ss_seo_404_monitor" value="yes" <?php checked( get_option('ss_seo_404_monitor'), 'yes' ); ?>>
                <span class="ss-slider"></span>
            </label>
        </div>

        <div class="ss-module-card">
            <div>
                <h3 style="margin: 0 0 5px 0; font-size: 16px; font-weight: 700; color: #0f172a;">Image SEO Automation</h3>
                <p style="margin: 0; font-size: 13px; color: #64748b;">Auto-add ALT tags and Title attributes.</p>
            </div>
            <label class="ss-switch">
                <input type="checkbox" name="ss_seo_module_image_seo" value="yes" <?php checked( get_option('ss_seo_module_image_seo'), 'yes' ); ?>>
                <span class="ss-slider"></span>
            </label>
        </div>

        <div class="ss-module-card">
            <div>
                <h3 style="margin: 0 0 5px 0; font-size: 16px; font-weight: 700; color: #0f172a;">Instant Indexing API</h3>
                <p style="margin: 0; font-size: 13px; color: #64748b;">Directly ping Google/Bing on post publish.</p>
            </div>
            <label class="ss-switch">
                <input type="checkbox" name="ss_seo_enable_instant_index" value="yes" <?php checked( get_option('ss_seo_enable_instant_index'), 'yes' ); ?>>
                <span class="ss-slider"></span>
            </label>
        </div>

        <div class="ss-module-card">
            <div>
                <h3 style="margin: 0 0 5px 0; font-size: 16px; font-weight: 700; color: #0f172a;">Local SEO Data</h3>
                <p style="margin: 0; font-size: 13px; color: #64748b;">Optimize for local search and maps.</p>
            </div>
            <label class="ss-switch">
                <input type="checkbox" name="ss_seo_enable_local_seo" value="yes" <?php checked( get_option('ss_seo_enable_local_seo'), 'yes' ); ?>>
                <span class="ss-slider"></span>
            </label>
        </div>

        <div class="ss-module-card">
            <div>
                <h3 style="margin: 0 0 5px 0; font-size: 16px; font-weight: 700; color: #0f172a;">WooCommerce SEO</h3>
                <p style="margin: 0; font-size: 13px; color: #64748b;">Advanced product schema and SEO.</p>
            </div>
            <label class="ss-switch">
                <input type="checkbox" name="ss_seo_wc_enable" value="yes" <?php checked( get_option('ss_seo_wc_enable'), 'yes' ); ?>>
                <span class="ss-slider"></span>
            </label>
        </div>
        
        <div class="ss-module-card">
            <div>
                <h3 style="margin: 0 0 5px 0; font-size: 16px; font-weight: 700; color: #0f172a;">Google Analytics</h3>
                <p style="margin: 0; font-size: 13px; color: #64748b;">Inject GA4 tracking code globally.</p>
            </div>
            <label class="ss-switch">
                <input type="checkbox" name="ss_seo_enable_analytics" value="yes" <?php checked( get_option('ss_seo_enable_analytics'), 'yes' ); ?>>
                <span class="ss-slider"></span>
            </label>
        </div>

    </div>

    <div style="text-align: right;">
        <button type="submit" class="ss-save-btn" style="background: #2563eb; color: #fff; padding: 12px 40px; font-size: 16px; font-weight: 600; border: none; border-radius: 8px; cursor: pointer; transition: all 0.2s; box-shadow: 0 4px 6px -1px rgba(37, 99, 235, 0.2);">
            Save Dashboard Settings
        </button>
    </div>

</div>