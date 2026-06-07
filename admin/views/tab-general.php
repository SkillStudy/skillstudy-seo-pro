<?php
/**
 * Tab: General Settings
 * Handles Site Identity, Alternate Name, Description, Keywords, and Logo.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<div class="skillstudy-panel" id="general" style="display:none;">
    
    <div class="ss-panel-header" style="margin-bottom: 30px;">
        <h2 style="font-size: 24px; font-weight: 600; color: var(--ss-secondary); margin: 0 0 5px 0;">General SEO Settings</h2>
        <p style="color: var(--ss-text-muted); font-size: 15px; margin: 0;">Define how your website appears in search engines globally.</p>
    </div>

    <!-- Site Identity Section -->
    <div class="ss-clean-card" style="background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02); border: 1px solid var(--ss-border-light); margin-bottom: 30px;">
        <h3 style="margin-top: 0; font-size: 18px; font-weight: 600; color: var(--ss-secondary); margin-bottom: 20px; border-bottom: 1px solid var(--ss-border-light); padding-bottom: 10px;">Site Identity</h3>
        
        <div style="display: flex; gap: 20px; flex-wrap: wrap; margin-bottom: 20px;">
            <div style="flex: 1; min-width: 250px;">
                <label style="font-weight: 600; color: var(--ss-secondary); font-size: 14px; display: block; margin-bottom: 8px;">Website Name</label>
                <input type="text" name="ss_seo_site_name" class="ss-input" value="<?php echo esc_attr( get_option('ss_seo_site_name') ); ?>" placeholder="e.g. SkillStudy" />
                <p class="skillstudy-help-text">Your main brand name.</p>
            </div>
            
            <div style="flex: 1; min-width: 250px;">
                <label style="font-weight: 600; color: var(--ss-secondary); font-size: 14px; display: block; margin-bottom: 8px;">Alternate Website Name</label>
                <input type="text" name="ss_seo_schema_alt_name" class="ss-input" value="<?php echo esc_attr( get_option('ss_seo_schema_alt_name') ); ?>" placeholder="e.g. SkillStudy.in" />
                <p class="skillstudy-help-text">An acronym or alternate name Google can use.</p>
            </div>
        </div>

        <div style="margin-bottom: 20px;">
            <label style="font-weight: 600; color: var(--ss-secondary); font-size: 14px; display: block; margin-bottom: 8px;">Global Meta Description</label>
            <textarea name="ss_seo_global_description" class="ss-input" rows="3" placeholder="Write a catchy description about your website..."><?php echo esc_textarea( get_option('ss_seo_global_description') ); ?></textarea>
            <p class="skillstudy-help-text">This will be used for your homepage and as a fallback for pages without a description.</p>
        </div>

        <div>
            <label style="font-weight: 600; color: var(--ss-secondary); font-size: 14px; display: block; margin-bottom: 8px;">Global Keywords (Optional)</label>
            <input type="text" name="ss_seo_global_keywords" class="ss-input" value="<?php echo esc_attr( get_option('ss_seo_global_keywords') ); ?>" placeholder="education, online learning, skill study" />
            <p class="skillstudy-help-text">Comma separated keywords (Note: Google mostly ignores meta keywords now, but Bing still uses them).</p>
        </div>
    </div>

    <!-- Website Logo Section -->
    <div class="ss-clean-card" style="background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02); border: 1px solid var(--ss-border-light); margin-bottom: 30px;">
        <h3 style="margin-top: 0; font-size: 18px; font-weight: 600; color: var(--ss-secondary); margin-bottom: 20px; border-bottom: 1px solid var(--ss-border-light); padding-bottom: 10px;">Organization Logo</h3>
        <p style="color: var(--ss-text-muted); font-size: 14px; margin-bottom: 15px;">Upload your website logo. This is crucial for Google's Knowledge Graph and Schema Markup.</p>
        
        <div style="display: flex; gap: 10px; align-items: center;">
            <input type="url" id="ss_seo_site_logo_input" name="ss_seo_site_logo" class="ss-input" value="<?php echo esc_url( get_option('ss_seo_site_logo') ); ?>" placeholder="https://yourwebsite.com/logo.png" style="flex: 1;" />
            <button type="button" id="ss_upload_logo_btn" class="button-secondary" style="height: 46px; margin: 0;">Upload from Library</button>
        </div>
        
        <!-- Logo Preview -->
        <?php if ( get_option('ss_seo_site_logo') ) : ?>
            <div style="margin-top: 15px; padding: 10px; border: 1px dashed var(--ss-border-light); border-radius: 8px; display: inline-block; background: #f8fafc;">
                <img src="<?php echo esc_url( get_option('ss_seo_site_logo') ); ?>" style="max-height: 60px; height: auto;" alt="Site Logo Preview" />
            </div>
        <?php endif; ?>
    </div>

    <!-- Save Button -->
    <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid var(--ss-border-light);">
        <button type="submit" class="ss-btn-equal ss-save-btn">Save General Settings</button>
    </div>

</div>

<!-- Media Uploader Script for Logo -->
<script>
jQuery(document).ready(function($){
    $('#ss_upload_logo_btn').click(function(e) {
        e.preventDefault();
        var custom_uploader = wp.media({
            title: 'Select Website Logo',
            button: { text: 'Use this logo' },
            multiple: false
        }).on('select', function() {
            var attachment = custom_uploader.state().get('selection').first().toJSON();
            $('#ss_seo_site_logo_input').val(attachment.url);
        }).open();
    });
});
</script>