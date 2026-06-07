<?php
/**
 * Tab: Social SEO
 * Handles Social Profiles (Knowledge Graph), Open Graph, and Twitter Cards.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<div class="skillstudy-panel" id="social" style="display:none;">
    
    <div class="ss-panel-header" style="margin-bottom: 30px;">
        <h2 style="font-size: 24px; font-weight: 800; color: #1e293b; margin: 0 0 5px 0;">Social SEO & Knowledge Graph</h2>
        <p style="color: #64748b; font-size: 15px; margin: 0;">Control how your site appears on social networks and help Google build your Organization Knowledge Panel.</p>
    </div>

    <div class="ss-clean-card" style="background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; margin-bottom: 30px;">
        <h3 style="margin-top: 0; font-size: 18px; font-weight: 700; color: #0f172a; margin-bottom: 15px; border-bottom: 1px solid #f1f5f9; padding-bottom: 10px;">Default Social Sharing Image</h3>
        <p style="color: #64748b; font-size: 14px; margin-bottom: 15px;">When a post/page doesn't have a featured image, this fallback image will be used when sharing on Facebook, Twitter, or WhatsApp. (Recommended size: 1200x630px)</p>
        
        <div style="display: flex; gap: 10px; align-items: center;">
            <input type="url" id="ss_seo_default_og_image_input" name="ss_seo_default_og_image" value="<?php echo esc_url( get_option('ss_seo_default_og_image') ); ?>" placeholder="https://..." style="flex: 1; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; background: #f8fafc;" />
            <button type="button" id="ss_upload_og_btn" class="button button-secondary" style="padding: 6px 20px; height: 42px; font-weight: 600;">Upload Image</button>
        </div>
    </div>

    <div style="display: flex; gap: 20px; margin-bottom: 30px; flex-wrap: wrap;">
        <div class="ss-clean-card" style="flex: 1; min-width: 300px; background: #fff; padding: 25px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border: 1px solid #e2e8f0;">
            <h3 style="margin-top: 0; font-size: 18px; font-weight: 700; color: #1877F2; margin-bottom: 15px;">Facebook Settings</h3>
            
            <label style="font-weight: 700; color: #1e293b; font-size: 14px; display: block; margin-bottom: 8px;">Facebook App ID (Optional)</label>
            <input type="text" name="ss_seo_fb_app_id" value="<?php echo esc_attr( get_option('ss_seo_fb_app_id') ); ?>" placeholder="e.g. 1234567890" style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; background: #f8fafc;" />
            <p style="font-size: 12px; color: #64748b; margin-top: 5px;">Required for advanced Facebook Insights.</p>
        </div>
        
        <div class="ss-clean-card" style="flex: 1; min-width: 300px; background: #fff; padding: 25px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border: 1px solid #e2e8f0;">
            <h3 style="margin-top: 0; font-size: 18px; font-weight: 700; color: #1DA1F2; margin-bottom: 15px;">Twitter Settings</h3>
            
            <label style="font-weight: 700; color: #1e293b; font-size: 14px; display: block; margin-bottom: 8px;">Default Twitter Card Type</label>
            <select name="ss_seo_twitter_card_type" style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; background: #f8fafc; cursor: pointer;">
                <option value="summary_large_image" <?php selected( get_option('ss_seo_twitter_card_type', 'summary_large_image'), 'summary_large_image' ); ?>>Summary with Large Image (Recommended)</option>
                <option value="summary" <?php selected( get_option('ss_seo_twitter_card_type'), 'summary' ); ?>>Summary Card (Small Image)</option>
            </select>
        </div>
    </div>

    <div class="ss-clean-card" style="background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; margin-bottom: 30px;">
        <h3 style="margin-top: 0; font-size: 18px; font-weight: 700; color: #0f172a; margin-bottom: 5px;">Social Profiles (Knowledge Graph)</h3>
        <p style="color: #64748b; font-size: 14px; margin-bottom: 20px;">Enter your social media URLs here. We will inject them into your JSON-LD Schema to help Google link them to your brand.</p>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
            <div>
                <label style="font-weight: 600; font-size: 13px; color: #475569; display: block; margin-bottom: 5px;">Facebook Page URL</label>
                <input type="url" name="ss_seo_social_facebook" value="<?php echo esc_url( get_option('ss_seo_social_facebook') ); ?>" placeholder="https://facebook.com/skillstudy" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 14px;" />
            </div>
            <div>
                <label style="font-weight: 600; font-size: 13px; color: #475569; display: block; margin-bottom: 5px;">Twitter Profile URL</label>
                <input type="url" name="ss_seo_social_twitter" value="<?php echo esc_url( get_option('ss_seo_social_twitter') ); ?>" placeholder="https://twitter.com/skillstudy" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 14px;" />
            </div>
            <div>
                <label style="font-weight: 600; font-size: 13px; color: #475569; display: block; margin-bottom: 5px;">Instagram Profile URL</label>
                <input type="url" name="ss_seo_social_instagram" value="<?php echo esc_url( get_option('ss_seo_social_instagram') ); ?>" placeholder="https://instagram.com/skillstudy" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 14px;" />
            </div>
            <div>
                <label style="font-weight: 600; font-size: 13px; color: #475569; display: block; margin-bottom: 5px;">LinkedIn Page URL</label>
                <input type="url" name="ss_seo_social_linkedin" value="<?php echo esc_url( get_option('ss_seo_social_linkedin') ); ?>" placeholder="https://linkedin.com/company/skillstudy" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 14px;" />
            </div>
            <div>
                <label style="font-weight: 600; font-size: 13px; color: #475569; display: block; margin-bottom: 5px;">YouTube Channel URL</label>
                <input type="url" name="ss_seo_social_youtube" value="<?php echo esc_url( get_option('ss_seo_social_youtube') ); ?>" placeholder="https://youtube.com/c/skillstudy" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 14px;" />
            </div>
        </div>
    </div>

    <div>
        <button type="submit" class="ss-save-btn" style="background: #2563eb; color: #fff; padding: 12px 30px; font-size: 16px; font-weight: 600; border: none; border-radius: 8px; cursor: pointer; transition: all 0.2s;">
            Save Social Settings
        </button>
    </div>

</div>

<script>
jQuery(document).ready(function($){
    $('#ss_upload_og_btn').click(function(e) {
        e.preventDefault();
        var custom_uploader = wp.media({
            title: 'Select Default Social Image',
            button: { text: 'Use this image' },
            multiple: false
        }).on('select', function() {
            var attachment = custom_uploader.state().get('selection').first().toJSON();
            $('#ss_seo_default_og_image_input').val(attachment.url);
        }).open();
    });
});
</script>