<?php
/**
 * Tab: XML Sitemap
 * Handles Sitemap Index generation and disables default WP sitemaps.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<div class="skillstudy-panel" id="sitemap" style="display:none;">
    
    <div class="ss-panel-header" style="margin-bottom: 30px;">
        <h2 style="font-size: 24px; font-weight: 800; color: #1e293b; margin: 0 0 5px 0;">Advanced XML Sitemap Index</h2>
        <p style="color: #64748b; font-size: 15px; margin: 0;">Generate a professional Sitemap Index to help search engines crawl your site faster, while blocking basic WP sitemaps.</p>
    </div>

    <!-- Master Controls Section -->
    <div class="ss-clean-card" style="background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; margin-bottom: 30px;">
        <h3 style="margin-top: 0; font-size: 18px; font-weight: 700; color: #0f172a; margin-bottom: 20px; border-bottom: 1px solid #f1f5f9; padding-bottom: 10px;">Sitemap Master Controls</h3>
        
        <div class="ss-toggle-row" style="display: flex; align-items: center; justify-content: space-between; padding-bottom: 15px; border-bottom: 1px solid #f1f5f9;">
            <div style="padding-right: 20px;">
                <label style="font-weight: 700; color: #1e293b; font-size: 15px; display: block; margin-bottom: 4px;">Enable Custom Sitemap Index</label>
                <span style="font-size: 13px; color: #64748b;">Activate SkillStudy's advanced <code>sitemap_index.xml</code> generator.</span>
            </div>
            <div>
                <input type="checkbox" name="ss_seo_enable_sitemap" value="yes" <?php checked( get_option('ss_seo_enable_sitemap'), 'yes' ); ?> style="width: 20px; height: 20px; cursor: pointer;">
            </div>
        </div>

        <div class="ss-toggle-row" style="display: flex; align-items: center; justify-content: space-between; padding-top: 15px;">
            <div style="padding-right: 20px;">
                <label style="font-weight: 700; color: #dc2626; font-size: 15px; display: block; margin-bottom: 4px;">Block Default WordPress Sitemaps</label>
                <span style="font-size: 13px; color: #64748b;">Forcefully disable the core <code>/wp-sitemap.xml</code> to prevent duplicate crawling issues and SEO penalties.</span>
            </div>
            <div>
                <input type="checkbox" name="ss_seo_disable_wp_sitemap" value="yes" <?php checked( get_option('ss_seo_disable_wp_sitemap', 'yes'), 'yes' ); ?> style="width: 20px; height: 20px; cursor: pointer;">
            </div>
        </div>
    </div>

    <!-- Content to Include in Index -->
    <div class="ss-clean-card" style="background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; margin-bottom: 30px;">
        <h3 style="margin-top: 0; font-size: 18px; font-weight: 700; color: #0f172a; margin-bottom: 20px; border-bottom: 1px solid #f1f5f9; padding-bottom: 10px;">Include in Sitemap Index</h3>
        <p style="color: #64748b; font-size: 13px; margin-bottom: 20px;">Select which content types should have their own individual sitemaps inside the main Index file.</p>
        
        <div style="display: flex; gap: 30px; flex-wrap: wrap;">
            <!-- Posts -->
            <label style="display: flex; align-items: center; gap: 10px; font-size: 15px; font-weight: 600; cursor: pointer;">
                <input type="checkbox" name="ss_seo_index_posts" value="yes" <?php checked( get_option('ss_seo_index_posts', 'yes'), 'yes' ); ?> style="width: 18px; height: 18px;">
                Posts (post-sitemap.xml)
            </label>

            <!-- Pages -->
            <label style="display: flex; align-items: center; gap: 10px; font-size: 15px; font-weight: 600; cursor: pointer;">
                <input type="checkbox" name="ss_seo_index_pages" value="yes" <?php checked( get_option('ss_seo_index_pages', 'yes'), 'yes' ); ?> style="width: 18px; height: 18px;">
                Pages (page-sitemap.xml)
            </label>

            <!-- Categories -->
            <label style="display: flex; align-items: center; gap: 10px; font-size: 15px; font-weight: 600; cursor: pointer;">
                <input type="checkbox" name="ss_seo_index_categories" value="yes" <?php checked( get_option('ss_seo_index_categories', 'yes'), 'yes' ); ?> style="width: 18px; height: 18px;">
                Categories (category-sitemap.xml)
            </label>

            <!-- Tags -->
            <label style="display: flex; align-items: center; gap: 10px; font-size: 15px; font-weight: 600; cursor: pointer;">
                <input type="checkbox" name="ss_seo_index_tags" value="yes" <?php checked( get_option('ss_seo_index_tags', 'no'), 'yes' ); ?> style="width: 18px; height: 18px;">
                Tags (tag-sitemap.xml)
            </label>
        </div>
    </div>

    <!-- Ping Search Engines -->
    <div class="ss-clean-card" style="background: #f8fafc; padding: 25px; border-radius: 12px; border: 1px solid #cbd5e1; margin-bottom: 30px;">
        <div style="display: flex; align-items: center; gap: 15px;">
            <div>
                <input type="checkbox" name="ss_seo_ping_search_engines" value="yes" <?php checked( get_option('ss_seo_ping_search_engines', 'yes'), 'yes' ); ?> style="width: 20px; height: 20px; cursor: pointer;">
            </div>
            <div>
                <label style="font-weight: 700; color: #1e293b; font-size: 15px; display: block;">Auto-Ping Search Engines</label>
                <span style="font-size: 13px; color: #475569;">Automatically notify Google and Bing when your sitemap updates (e.g., when you publish a new post).</span>
            </div>
        </div>
    </div>

    <!-- Save Button -->
    <div>
        <button type="submit" class="ss-save-btn" style="background: #2563eb; color: #fff; padding: 12px 30px; font-size: 16px; font-weight: 600; border: none; border-radius: 8px; cursor: pointer; transition: all 0.2s;">
            Save Sitemap Settings
        </button>
    </div>

</div>