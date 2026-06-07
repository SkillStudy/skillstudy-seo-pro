<?php
/**
 * Tab: Image SEO Automation
 * Automatically add missing ALT tags and Title attributes to images.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>

<div class="skillstudy-panel" id="image-seo" style="display:none;">
    
    <div class="ss-panel-header" style="margin-bottom: 30px;">
        <h2 style="font-size: 24px; font-weight: 800; color: #1e293b; margin: 0 0 5px 0;">Image SEO Automation</h2>
        <p style="color: #64748b; font-size: 15px; margin: 0;">Automatically optimize your images with ALT tags and Title attributes to boost image search traffic.</p>
    </div>

    <div class="ss-clean-card" style="background: #fff; padding: 25px 30px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; margin-bottom: 30px;">
        <div class="ss-toggle-row" style="display: flex; align-items: center; justify-content: space-between;">
            <div>
                <label style="font-weight: 800; color: #0f172a; font-size: 16px; display: block; margin-bottom: 4px;">Enable Image SEO Module</label>
                <span style="font-size: 13px; color: #64748b;">Activate automatic image optimization across your entire website.</span>
            </div>
            <div>
                <input type="checkbox" name="ss_seo_module_image_seo" value="yes" <?php checked( get_option('ss_seo_module_image_seo'), 'yes' ); ?> style="width: 22px; height: 22px; cursor: pointer;">
            </div>
        </div>
    </div>

    <div class="ss-clean-card" style="background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; margin-bottom: 30px;">
        <h3 style="margin-top: 0; font-size: 18px; font-weight: 700; color: #0f172a; margin-bottom: 20px; border-bottom: 1px solid #f1f5f9; padding-bottom: 10px;">Missing Attributes Automation</h3>
        
        <div style="display: flex; gap: 20px; flex-wrap: wrap; margin-bottom: 25px;">
            <div style="flex: 1; min-width: 250px; background: #f8fafc; padding: 20px; border-radius: 8px; border: 1px solid #cbd5e1;">
                <label style="display: flex; align-items: center; gap: 10px; font-size: 15px; font-weight: 700; color: #1e293b; cursor: pointer; margin-bottom: 8px;">
                    <input type="checkbox" name="ss_seo_image_auto_alt" value="yes" <?php checked( get_option('ss_seo_image_auto_alt', 'yes'), 'yes' ); ?> style="width: 18px; height: 18px;">
                    Auto-add missing ALT attributes
                </label>
                <p style="font-size: 13px; color: #64748b; margin: 0 0 12px 28px;">If an image has no ALT text, dynamically add it to pass SEO audits.</p>
                
                <div style="margin-left: 28px;">
                    <label style="font-size: 13px; font-weight: 600; color: #475569; display: block; margin-bottom: 5px;">ALT Format:</label>
                    <select name="ss_seo_image_alt_format" style="width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px;">
                        <option value="post_title" <?php selected( get_option('ss_seo_image_alt_format', 'post_title'), 'post_title' ); ?>>Use Post/Page Title</option>
                        <option value="site_name" <?php selected( get_option('ss_seo_image_alt_format'), 'site_name' ); ?>>Use Website Name</option>
                        <option value="file_name" <?php selected( get_option('ss_seo_image_alt_format'), 'file_name' ); ?>>Use Image File Name</option>
                    </select>
                </div>
            </div>

            <div style="flex: 1; min-width: 250px; background: #f8fafc; padding: 20px; border-radius: 8px; border: 1px solid #cbd5e1;">
                <label style="display: flex; align-items: center; gap: 10px; font-size: 15px; font-weight: 700; color: #1e293b; cursor: pointer; margin-bottom: 8px;">
                    <input type="checkbox" name="ss_seo_image_auto_title" value="yes" <?php checked( get_option('ss_seo_image_auto_title', 'no'), 'yes' ); ?> style="width: 18px; height: 18px;">
                    Auto-add missing Title attributes
                </label>
                <p style="font-size: 13px; color: #64748b; margin: 0 0 12px 28px;">Automatically add title attributes to images (shows text when hovered over).</p>
                
                <div style="margin-left: 28px;">
                    <label style="font-size: 13px; font-weight: 600; color: #475569; display: block; margin-bottom: 5px;">Title Format:</label>
                    <select name="ss_seo_image_title_format" style="width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px;">
                        <option value="post_title" <?php selected( get_option('ss_seo_image_title_format', 'post_title'), 'post_title' ); ?>>Use Post/Page Title</option>
                        <option value="file_name" <?php selected( get_option('ss_seo_image_title_format'), 'file_name' ); ?>>Use Image File Name</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <div>
        <button type="submit" class="ss-save-btn" style="background: #2563eb; color: #fff; padding: 12px 30px; font-size: 16px; font-weight: 600; border: none; border-radius: 8px; cursor: pointer; transition: all 0.2s;">
            Save Image SEO Settings
        </button>
    </div>

</div>