<?php
/**
 * Tab: Local SEO Settings
 * Optimize for local search results, map packs, and Knowledge Graph.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>

<div class="skillstudy-panel" id="local-seo" style="display:none;">
    
    <div class="ss-panel-header" style="margin-bottom: 30px;">
        <h2 style="font-size: 24px; font-weight: 800; color: #1e293b; margin: 0 0 5px 0;">Local SEO Settings</h2>
        <p style="color: #64748b; font-size: 15px; margin: 0;">Optimize your website for local search results, map packs, and Google Knowledge Graph.</p>
    </div>

    <div class="ss-clean-card" style="background: #fff; padding: 25px 30px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; margin-bottom: 30px;">
        <div class="ss-toggle-row" style="display: flex; align-items: center; justify-content: space-between;">
            <div>
                <label style="font-weight: 800; color: #0f172a; font-size: 16px; display: block; margin-bottom: 4px;">Enable Local SEO & Knowledge Graph</label>
                <span style="font-size: 13px; color: #64748b;">This will output Local Business schema on your website to help you rank in your specific geographical area.</span>
            </div>
            <div>
                <input type="checkbox" name="ss_seo_enable_local_seo" value="yes" <?php checked( get_option('ss_seo_enable_local_seo'), 'yes' ); ?> style="width: 22px; height: 22px; cursor: pointer;">
            </div>
        </div>
    </div>

    <div class="ss-clean-card" style="background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; margin-bottom: 30px;">
        
        <div style="display: flex; gap: 20px; flex-wrap: wrap; margin-bottom: 25px;">
            <div style="flex: 1; min-width: 250px;">
                <label style="font-weight: 700; color: #1e293b; font-size: 14px; display: block; margin-bottom: 8px;">Organization / Business Name</label>
                <input type="text" name="ss_seo_local_name" value="<?php echo esc_attr( get_option('ss_seo_local_name', get_bloginfo('name')) ); ?>" placeholder="SkillStudy" style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; background: #f8fafc;" />
                <p style="font-size: 12px; color: #64748b; margin-top: 5px;">The official name of your business as it should appear in Google Search.</p>
            </div>
            
            <div style="flex: 1; min-width: 250px;">
                <label style="font-weight: 700; color: #1e293b; font-size: 14px; display: block; margin-bottom: 8px;">Customer Service Phone</label>
                <input type="text" name="ss_seo_local_phone" value="<?php echo esc_attr( get_option('ss_seo_local_phone') ); ?>" placeholder="+91 XXXXXXXXXX" style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; background: #f8fafc;" />
                <p style="font-size: 12px; color: #64748b; margin-top: 5px;">Include your country code (e.g., +91). Leave blank if you don't offer phone support.</p>
            </div>
        </div>

        <div>
            <label style="font-weight: 700; color: #1e293b; font-size: 14px; display: block; margin-bottom: 8px;">Full Business Address</label>
            <textarea name="ss_seo_local_address" rows="4" placeholder="e.g., Main Market, Sawai Madhopur, Rajasthan, India" style="width: 100%; padding: 15px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; background: #f8fafc; resize: vertical;"><?php echo esc_textarea( get_option('ss_seo_local_address') ); ?></textarea>
            <p style="font-size: 12px; color: #64748b; margin-top: 5px;">Enter your complete physical address. This allows Google to connect your digital presence with your physical location.</p>
        </div>

    </div>

    <div>
        <button type="submit" class="ss-save-btn" style="background: #2563eb; color: #fff; padding: 12px 30px; font-size: 16px; font-weight: 600; border: none; border-radius: 8px; cursor: pointer; transition: all 0.2s;">
            Save Local SEO
        </button>
    </div>

</div>