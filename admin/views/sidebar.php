<?php
/**
 * Admin Sidebar View
 * Handles the navigation menu and UI layout.
 *
 * @package SkillStudy_SEO
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Get the custom site logo from database using a prefixed variable name
$ss_seo_site_logo = get_option( 'ss_seo_site_logo', '' );
?>

<div class="ss-sidebar">
    <div class="ss-sidebar-logo">
        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 5px;">
            <?php if ( ! empty( $ss_seo_site_logo ) ) : ?>
                <img src="<?php echo esc_url( $ss_seo_site_logo ); ?>" alt="Site Logo" style="max-height: 32px; width: auto; object-fit: contain;">
            <?php else : ?>
                <svg class="ss-logo-icon" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg" style="color: #2563eb; width: 32px; height: 32px; flex-shrink: 0;">
                    <path d="M20 3L3 12L20 21L37 12L20 3Z" fill="currentColor"/>
                    <g stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 20L20 25.5L31 20"/>
                        <path d="M9 26L20 31.5L31 26"/>
                    </g>
                </svg>
            <?php endif; ?>
            <h1 style="margin: 0; font-size: 22px; font-weight: 600; color: #0f172a;">SkillStudy SEO</h1>
        </div>
        <span style="background: #2563eb; color: #fff; font-size: 10px; font-weight: 600; padding: 3px 8px; border-radius: 4px; text-transform: uppercase; letter-spacing: 0.5px; display: inline-block; margin-left: 38px;">Pro Edition</span>
    </div>

    <nav class="ss-sidebar-nav">
        <ul>
            <li><a href="#dashboard" class="ss-nav-tab active" data-target="dashboard"><span class="dashicons dashicons-dashboard"></span> Dashboard</a></li>
            <li><a href="#general" class="ss-nav-tab" data-target="general"><span class="dashicons dashicons-admin-generic"></span> General Settings</a></li>
            <li><a href="#analyzer" class="ss-nav-tab" data-target="analyzer"><span class="dashicons dashicons-search"></span> SEO Analyzer</a></li>
            <li><a href="#schema" class="ss-nav-tab" data-target="schema"><span class="dashicons dashicons-editor-code"></span> Advanced Schema</a></li>
            <li><a href="#sitemap" class="ss-nav-tab" data-target="sitemap"><span class="dashicons dashicons-networking"></span> XML Sitemap</a></li>
            <li><a href="#image-seo" class="ss-nav-tab" data-target="image-seo"><span class="dashicons dashicons-format-image"></span> Image SEO</a></li>
            <li><a href="#instant-index" class="ss-nav-tab" data-target="instant-index"><span class="dashicons dashicons-controls-forward"></span> Instant Indexing</a></li>
            <li><a href="#local-seo" class="ss-nav-tab" data-target="local-seo"><span class="dashicons dashicons-location"></span> Local SEO</a></li>
            <li><a href="#social" class="ss-nav-tab" data-target="social"><span class="dashicons dashicons-share"></span> Social SEO</a></li>
            <li><a href="#redirection" class="ss-nav-tab" data-target="redirection"><span class="dashicons dashicons-external"></span> Redirection</a></li>
            <li><a href="#ads" class="ss-nav-tab" data-target="ads"><span class="dashicons dashicons-money-alt"></span> Ads.txt</a></li>
            <li><a href="#tools" class="ss-nav-tab" data-target="tools"><span class="dashicons dashicons-admin-tools"></span> Tools & Database</a></li>
        </ul>
    </nav>

    <div class="ss-sidebar-footer" style="margin-top: auto; padding-top: 25px; border-top: 1px solid #e2e8f0; text-align: center;">
        <div style="margin-bottom: 8px;">
            <span style="font-size: 13px; font-weight: 600; color: #1e293b; background: #f1f5f9; padding: 4px 10px; border-radius: 6px;">Version 1.0.0</span>
        </div>
        <div style="margin-bottom: 15px;">
            <a href="https://skillstudy.in/plugins/skillstudy-seo/" target="_blank" style="font-size: 13px; color: #2563eb; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 4px; transition: color 0.2s;">
                Support & Documentation <span style="font-size: 16px;">&rarr;</span>
            </a>
        </div>
        <p style="margin: 0; font-size: 12px; color: #64748b; font-weight: 500; line-height: 1.6;">
            &copy; <?php echo esc_html( gmdate('Y') ); ?> SkillStudy.in<br>
            Developed by SkillStudy
        </p>
    </div>
</div>