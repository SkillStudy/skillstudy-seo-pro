<?php
/**
 * Setup Wizard Class
 *
 * @package SkillStudy_SEO
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class SkillStudy_SEO_Setup_Wizard {

    /**
     * Initialize the class.
     */
    public function __construct() {
        add_action( 'admin_menu', array( $this, 'add_wizard_page' ) );
        add_action( 'admin_init', array( $this, 'wizard_init' ) );
    }

    /**
     * Add hidden submenu page for the wizard.
     */
    public function add_wizard_page() {
        add_submenu_page(
            null, // Hide from main menu
            'SkillStudy SEO Setup',
            'Setup Wizard',
            'manage_options',
            'ss-seo-wizard',
            array( $this, 'render_wizard' )
        );
    }

    /**
     * Handle form submissions and redirect before headers are sent.
     */
    public function wizard_init() {
        // FIX: Added phpcs:ignore to safely bypass Nonce warning for simple page check
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        if ( isset( $_GET['page'] ) && sanitize_text_field( wp_unslash( $_GET['page'] ) ) === 'ss-seo-wizard' ) {
            
            // Handle Form Submissions securely
            if ( isset( $_POST['ss_wizard_submit'] ) ) {
                // FIX: Strict Nonce Check added before processing any POST data
                if ( ! isset( $_POST['ss_wizard_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ss_wizard_nonce'] ) ), 'ss_wizard_save' ) ) {
                    wp_die( 'Security verification failed.' );
                }

                // FIX: Safely retrieve step with phpcs:ignore for GET parameter
                // phpcs:ignore WordPress.Security.NonceVerification.Recommended
                $step = isset( $_GET['step'] ) ? sanitize_text_field( wp_unslash( $_GET['step'] ) ) : 'welcome';
                
                if ( $step === 'site' ) {
                    $site_name = isset( $_POST['ss_seo_site_name'] ) ? sanitize_text_field( wp_unslash( $_POST['ss_seo_site_name'] ) ) : '';
                    $site_desc = isset( $_POST['ss_seo_global_description'] ) ? sanitize_textarea_field( wp_unslash( $_POST['ss_seo_global_description'] ) ) : '';
                    $site_logo = isset( $_POST['ss_seo_site_logo'] ) ? esc_url_raw( wp_unslash( $_POST['ss_seo_site_logo'] ) ) : '';

                    update_option( 'ss_seo_site_name', $site_name );
                    update_option( 'ss_seo_global_description', $site_desc );
                    update_option( 'ss_seo_site_logo', $site_logo );
                    
                    wp_safe_redirect( admin_url( 'admin.php?page=ss-seo-wizard&step=features' ) );
                    exit;
                }
                
                if ( $step === 'features' ) {
                    update_option( 'ss_seo_enable_sitemap', isset( $_POST['ss_seo_enable_sitemap'] ) ? 'yes' : 'no' );
                    update_option( 'ss_seo_enable_schema', isset( $_POST['ss_seo_enable_schema'] ) ? 'yes' : 'no' );
                    update_option( 'ss_seo_enable_local_seo', isset( $_POST['ss_seo_enable_local_seo'] ) ? 'yes' : 'no' );
                    
                    wp_safe_redirect( admin_url( 'admin.php?page=ss-seo-wizard&step=done' ) );
                    exit;
                }
            }
        }
    }

    /**
     * Render the Wizard UI.
     */
    public function render_wizard() {
        // FIX: Safely retrieve step with phpcs:ignore for GET parameter
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        $step = isset( $_GET['step'] ) ? sanitize_text_field( wp_unslash( $_GET['step'] ) ) : 'welcome';
        ?>
        <style>
            /* Hide Default WP Admin Elements for Full-screen Wizard */
            #adminmenumain, #wpadminbar, #wpfooter, .update-nag, .notice { display: none !important; }
            #wpcontent { margin-left: 0 !important; padding: 0 !important; background: #f1f5f9; min-height: 100vh; }
            html { padding-top: 0 !important; }

            /* Wizard Styles */
            .ss-wizard-wrap { display: flex; flex-direction: column; align-items: center; justify-content: center; min-height: 100vh; padding: 40px 20px; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; }
            .ss-wizard-header { text-align: center; margin-bottom: 30px; }
            .ss-wizard-header h1 { font-size: 32px; font-weight: 600; color: #0f172a; margin: 0 0 10px 0; letter-spacing: -0.5px; }
            .ss-wizard-header p { font-size: 16px; color: #334155; margin: 0; font-weight: 500; } /* Sharper color */
            
            .ss-wizard-box { background: #fff; width: 100%; max-width: 700px; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); overflow: hidden; border: 1px solid #e2e8f0; }
            .ss-wizard-steps { display: flex; background: #f8fafc; border-bottom: 1px solid #e2e8f0; padding: 0; margin: 0; list-style: none; }
            .ss-wizard-steps li { flex: 1; text-align: center; padding: 20px 10px; font-size: 14px; font-weight: 600; color: #64748b; position: relative; transition: all 0.2s ease; } /* Sharper inactive step */
            .ss-wizard-steps li.active { color: #2563eb; }
            .ss-wizard-steps li.active::after { content: ''; position: absolute; bottom: -1px; left: 0; width: 100%; height: 3px; background: #2563eb; }
            
            .ss-wizard-content { padding: 40px; }
            .ss-wizard-content h2 { font-size: 24px; font-weight: 600; color: #0f172a; margin: 0 0 15px 0; }
            .ss-wizard-content p { font-size: 15px; color: #1e293b; line-height: 1.6; margin: 0 0 25px 0; font-weight: 500; } /* Sharper body text */
            
            .ss-form-group { margin-bottom: 25px; }
            .ss-form-group label { display: block; font-weight: 600; color: #0f172a; margin-bottom: 8px; font-size: 14px; }
            .ss-form-group input[type="text"], .ss-form-group input[type="url"], .ss-form-group textarea { width: 100%; padding: 12px 16px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; color: #0f172a; background: #fff; box-shadow: 0 1px 2px rgba(0,0,0,0.02); transition: all 0.2s ease; font-weight: 500; }
            .ss-form-group input:focus, .ss-form-group textarea:focus { border-color: #2563eb; outline: none; box-shadow: 0 0 0 3px rgba(37,99,235,0.1); }
            
            .ss-toggle-row { display: flex; align-items: center; justify-content: space-between; padding: 15px 0; border-bottom: 1px solid #f1f5f9; }
            .ss-toggle-row:last-child { border-bottom: none; }
            .ss-toggle-row label { font-weight: 600; color: #0f172a; font-size: 15px; margin: 0; cursor: pointer;}
            .ss-toggle-row span { display: block; font-size: 13px; color: #334155; font-weight: 500; margin-top: 4px; } /* Sharper toggle text */
            
            .ss-wizard-actions { padding: 20px 40px; background: #f8fafc; border-top: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; }
            .ss-btn { display: inline-flex; align-items: center; justify-content: center; padding: 0 24px; height: 46px; border-radius: 8px; font-size: 15px; font-weight: 600; cursor: pointer; text-decoration: none; transition: all 0.2s ease; border: none; }
            .ss-btn-primary { background: #2563eb; color: #fff; box-shadow: 0 4px 6px rgba(37,99,235,0.2); }
            .ss-btn-primary:hover { background: #1d4ed8; color: #fff; transform: translateY(-1px); box-shadow: 0 6px 12px rgba(37,99,235,0.25); }
            .ss-btn-secondary { background: #f1f5f9; color: #1e293b; border: 1px solid #cbd5e1; } /* Sharper secondary button */
            .ss-btn-secondary:hover { background: #e2e8f0; color: #0f172a; }

            /* Custom Checkbox */
            input[type="checkbox"] { width: 24px; height: 24px; border: 2px solid #cbd5e1; border-radius: 6px; appearance: none; -webkit-appearance: none; outline: none; cursor: pointer; position: relative; background: #fff; transition: all 0.2s ease; margin: 0; vertical-align: middle; box-shadow: inset 0 2px 4px rgba(0,0,0,0.02); }
            input[type="checkbox"]:checked { background: #2563eb; border-color: #2563eb; }
            input[type="checkbox"]:checked::after { content: ''; position: absolute; left: 7px; top: 3px; width: 5px; height: 10px; border: solid white; border-width: 0 2.5px 2.5px 0; transform: rotate(45deg); }
        </style>

        <div class="ss-wizard-wrap">
            <div class="ss-wizard-header">
                <h1>SkillStudy SEO Pro</h1>
                <p>Quick Setup Wizard</p>
            </div>

            <div class="ss-wizard-box">
                <ul class="ss-wizard-steps">
                    <li class="<?php echo $step === 'welcome' ? 'active' : ''; ?>">1. Welcome</li>
                    <li class="<?php echo $step === 'site' ? 'active' : ''; ?>">2. Site Details</li>
                    <li class="<?php echo $step === 'features' ? 'active' : ''; ?>">3. Features</li>
                    <li class="<?php echo $step === 'done' ? 'active' : ''; ?>">4. Ready</li>
                </ul>

                <form method="post" action="">
                    <?php wp_nonce_field( 'ss_wizard_save', 'ss_wizard_nonce' ); ?>
                    
                    <?php if ( $step === 'welcome' ) : ?>
                        <div class="ss-wizard-content" style="text-align: center; padding: 60px 40px;">
                            <span class="dashicons dashicons-superhero" style="font-size: 60px; width: 60px; height: 60px; color: #2563eb; margin-bottom: 20px;"></span>
                            <h2>Welcome to Better SEO!</h2>
                            <p style="font-size: 16px; max-width: 500px; margin: 0 auto 30px;">Thank you for choosing SkillStudy SEO Pro. We'll help you configure the basic SEO settings for your website in just a few minutes so you can start ranking higher.</p>
                            <a href="<?php echo esc_url( admin_url( 'admin.php?page=ss-seo-wizard&step=site' ) ); ?>" class="ss-btn ss-btn-primary" style="font-size: 16px; height: 50px; padding: 0 40px;">Let's Get Started &rarr;</a>
                            <div style="margin-top: 20px;">
                                <a href="<?php echo esc_url( admin_url( 'admin.php?page=skillstudy-seo' ) ); ?>" style="color: #334155; font-size: 14px; text-decoration: none; font-weight: 600;">Skip to Dashboard</a>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if ( $step === 'site' ) : 
                        $site_name = get_option( 'ss_seo_site_name', get_bloginfo('name') );
                        $site_desc = get_option( 'ss_seo_global_description', get_bloginfo('description') );
                        $site_logo = get_option( 'ss_seo_site_logo', '' );
                    ?>
                        <div class="ss-wizard-content">
                            <h2>Basic Site Details</h2>
                            <p>Tell search engines what your website is about. This information is used in your Schema markup and global meta tags.</p>
                            
                            <div class="ss-form-group">
                                <label>Website Name</label>
                                <input type="text" name="ss_seo_site_name" value="<?php echo esc_attr( $site_name ); ?>" required />
                            </div>
                            <div class="ss-form-group">
                                <label>Website Description</label>
                                <textarea name="ss_seo_global_description" rows="3"><?php echo esc_textarea( $site_desc ); ?></textarea>
                            </div>
                            <div class="ss-form-group">
                                <label>Website Logo URL (For Rich Snippets)</label>
                                <input type="url" name="ss_seo_site_logo" value="<?php echo esc_attr( $site_logo ); ?>" placeholder="https://..." />
                            </div>
                        </div>
                        <div class="ss-wizard-actions">
                            <a href="<?php echo esc_url( admin_url( 'admin.php?page=ss-seo-wizard&step=welcome' ) ); ?>" class="ss-btn ss-btn-secondary">Back</a>
                            <button type="submit" name="ss_wizard_submit" class="ss-btn ss-btn-primary">Save and Continue</button>
                        </div>
                    <?php endif; ?>

                    <?php if ( $step === 'features' ) : 
                        $sitemap = get_option( 'ss_seo_enable_sitemap', 'yes' );
                        $schema  = get_option( 'ss_seo_enable_schema', 'yes' );
                        $local   = get_option( 'ss_seo_enable_local_seo', 'no' );
                    ?>
                        <div class="ss-wizard-content">
                            <h2>Activate SEO Modules</h2>
                            <p>Turn on the features you want to use. Don't worry, you can change these later from the main dashboard.</p>
                            
                            <div class="ss-toggle-row">
                                <div>
                                    <label for="ss_sitemap">XML Sitemaps</label>
                                    <span>Automatically generate sitemaps for Google and Bing.</span>
                                </div>
                                <input type="checkbox" id="ss_sitemap" name="ss_seo_enable_sitemap" value="yes" <?php checked( $sitemap, 'yes' ); ?> />
                            </div>
                            
                            <div class="ss-toggle-row">
                                <div>
                                    <label for="ss_schema">Rich Snippets (Schema)</label>
                                    <span>Help Google understand your content for better search results.</span>
                                </div>
                                <input type="checkbox" id="ss_schema" name="ss_seo_enable_schema" value="yes" <?php checked( $schema, 'yes' ); ?> />
                            </div>

                            <div class="ss-toggle-row">
                                <div>
                                    <label for="ss_local">Local SEO</label>
                                    <span>Optimize your business for local map pack and knowledge graph.</span>
                                </div>
                                <input type="checkbox" id="ss_local" name="ss_seo_enable_local_seo" value="yes" <?php checked( $local, 'yes' ); ?> />
                            </div>
                        </div>
                        <div class="ss-wizard-actions">
                            <a href="<?php echo esc_url( admin_url( 'admin.php?page=ss-seo-wizard&step=site' ) ); ?>" class="ss-btn ss-btn-secondary">Back</a>
                            <button type="submit" name="ss_wizard_submit" class="ss-btn ss-btn-primary">Save and Continue</button>
                        </div>
                    <?php endif; ?>

                    <?php if ( $step === 'done' ) : ?>
                        <div class="ss-wizard-content" style="text-align: center; padding: 60px 40px;">
                            <span class="dashicons dashicons-yes-alt" style="font-size: 70px; width: 70px; height: 70px; color: #10b981; margin-bottom: 20px;"></span>
                            <h2>You're All Set!</h2>
                            <p style="font-size: 16px; max-width: 500px; margin: 0 auto 30px;">Your website is now optimized with the core settings of SkillStudy SEO Pro. You can now tweak advanced settings from the dashboard.</p>
                            <a href="<?php echo esc_url( admin_url( 'admin.php?page=skillstudy-seo' ) ); ?>" class="ss-btn ss-btn-primary" style="font-size: 16px; height: 50px; padding: 0 40px;">Return to Dashboard</a>
                        </div>
                    <?php endif; ?>

                </form>
            </div>
        </div>
        <?php
    }
}

new SkillStudy_SEO_Setup_Wizard();