<?php
/**
 * Tab: Redirection
 *
 * @package SkillStudy_SEO
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Get saved redirects list (simple array approach) using unique prefixed variables
$ss_seo_redirects = get_option( 'ss_seo_redirects_list', array() );
?>

<div class="skillstudy-panel" id="redirection" style="display:none;">
    
    <div class="ss-panel-header" style="margin-bottom: 30px;">
        <h2 style="font-size: 24px; font-weight: 600; color: var(--ss-secondary); margin: 0 0 5px 0;">Redirection</h2>
        <p style="color: var(--ss-text-muted); font-size: 15px; margin: 0;">Easily redirect broken URLs and manage 404 error logs to preserve your SEO ranking.</p>
    </div>

    <div style="display: grid; grid-template-columns: 1fr; gap: 30px;">

        <div class="ss-clean-card" style="background: #fff; padding: 30px; border-radius: 12px; border: 1px solid var(--ss-border-light); box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02);">
            <h3 style="font-size: 18px; font-weight: 600; margin-top: 0; margin-bottom: 10px; color: var(--ss-secondary);">404 Management Suite</h3>
            <p style="font-size: 13px; color: var(--ss-text-muted); margin-bottom: 25px; border-bottom: 1px solid var(--ss-border-light); padding-bottom: 15px;">Never lose a visitor to a broken link again. Track and safely redirect 404 errors.</p>

            <div style="display: flex; align-items: flex-start; justify-content: space-between; margin-bottom: 20px;">
                <div>
                    <label for="ss_seo_404_monitor" style="font-size: 15px; font-weight: 600; color: var(--ss-secondary); display: block; margin-bottom: 4px;">Enable 404 Monitor</label>
                    <span style="font-size: 13px; color: var(--ss-text-muted);">Keep a log of URLs where visitors or search engines hit a "Page Not Found" error.</span>
                </div>
                <input type="checkbox" name="ss_seo_404_monitor" id="ss_seo_404_monitor" value="yes" <?php checked( get_option('ss_seo_404_monitor'), 'yes' ); ?>>
            </div>

            <div style="display: flex; align-items: flex-start; justify-content: space-between;">
                <div>
                    <label for="ss_seo_404_to_home" style="font-size: 15px; font-weight: 600; color: var(--ss-secondary); display: block; margin-bottom: 4px;">Auto-Redirect 404s to Homepage</label>
                    <span style="font-size: 13px; color: var(--ss-text-muted);">Instead of showing a dead error page, safely forward lost visitors directly to your homepage (SEO friendly 301 redirect).</span>
                </div>
                <input type="checkbox" name="ss_seo_404_to_home" id="ss_seo_404_to_home" value="yes" <?php checked( get_option('ss_seo_404_to_home'), 'yes' ); ?>>
            </div>
        </div>

        <div class="ss-clean-card" style="background:#fff; border:1px solid var(--ss-border-light); padding:30px; border-radius:12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02);">
            <h3 style="font-size: 18px; font-weight: 600; margin-top: 0; margin-bottom: 15px; color: var(--ss-secondary);">Add New Redirect</h3>
            <div style="display:flex; gap:15px; flex-wrap:wrap;">
                <input type="text" name="ss_new_source" class="ss-input" style="flex:1;" placeholder="Source URL (e.g., /old-post/)" />
                <input type="text" name="ss_new_target" class="ss-input" style="flex:1;" placeholder="Destination URL (e.g., /new-post/)" />
                <button type="button" class="ss-btn-equal ss-save-btn" style="width:140px !important;">Add Redirect</button>
            </div>
            <span class="skillstudy-help-text" style="margin-top: 10px;">Use relative paths (e.g., /old-url/) for the source URL.</span>
        </div>

        <div class="ss-clean-card" style="background:#fff; border:1px solid var(--ss-border-light); border-radius:12px; overflow:hidden; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02);">
            <table style="width:100%; border-collapse:collapse;">
                <thead>
                    <tr style="background:#f8fafc; border-bottom:1px solid var(--ss-border-light);">
                        <th style="padding:15px; text-align:left; color:#64748b; font-size:13px; font-weight:600;">Source URL</th>
                        <th style="padding:15px; text-align:left; color:#64748b; font-size:13px; font-weight:600;">Destination URL</th>
                        <th style="padding:15px; text-align:center; color:#64748b; font-size:13px; font-weight:600;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ( empty( $ss_seo_redirects ) ) : ?>
                        <tr><td colspan="3" style="padding:30px; text-align:center; color:#94a3b8; font-weight:500;">No redirects found yet.</td></tr>
                    <?php else : foreach ( $ss_seo_redirects as $ss_seo_key => $ss_seo_row ) : ?>
                        <tr style="border-bottom:1px solid var(--ss-border-light);">
                            <td style="padding:15px; font-family:monospace; color: var(--ss-secondary);"><?php echo esc_html( $ss_seo_row['source'] ); ?></td>
                            <td style="padding:15px; font-family:monospace; color: var(--ss-secondary);"><?php echo esc_html( $ss_seo_row['target'] ); ?></td>
                            <td style="padding:15px; text-align:center;">
                                <button type="button" style="background:none; border:none; color:#ef4444; cursor:pointer; font-weight:600;">Delete</button>
                            </td>
                        </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>

    </div>

    <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid var(--ss-border-light);">
        <button type="submit" class="ss-btn-equal ss-save-btn">Save Redirection Settings</button>
    </div>

</div>