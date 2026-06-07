<?php
/**
 * Tab: SEO Analyzer
 * Front-end UI for the 12-Point SEO Audit tool.
 *
 * @package SkillStudy_SEO
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<div class="skillstudy-panel" id="analyzer" style="display:none;">
    
    <div class="ss-panel-header" style="margin-bottom: 30px;">
        <h2 style="font-size: 24px; font-weight: 800; color: #1e293b; margin: 0 0 5px 0;">12-Point SEO Analyzer</h2>
        <p style="color: #64748b; font-size: 15px; margin: 0;">Run a complete real-time audit of your homepage to find critical SEO issues.</p>
    </div>

    <div class="ss-clean-card" style="background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; text-align: center; margin-bottom: 30px;">
        <div id="ss-score-circle" style="width: 120px; height: 120px; border-radius: 50%; background: #f1f5f9; border: 8px solid #cbd5e1; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px auto; font-size: 32px; font-weight: 800; color: #64748b; transition: all 0.5s;">
            --
        </div>
        <h3 style="font-size: 20px; font-weight: 700; color: #0f172a; margin-bottom: 10px;">Audit Your Homepage</h3>
        <p style="color: #64748b; font-size: 14px; margin-bottom: 20px;">Click the button below to fetch your site and check 12 critical SEO ranking factors.</p>
        
        <!-- FIX: Changed ID to match admin.js -->
        <button type="button" id="ss-run-analyzer" style="background: #10b981; color: #fff; padding: 14px 40px; font-size: 16px; font-weight: 700; border: none; border-radius: 8px; cursor: pointer; box-shadow: 0 4px 6px -1px rgba(16, 185, 129, 0.3); transition: all 0.2s;">
            Run SEO Audit Now
        </button>
    </div>

    <!-- FIX: Changed ID to match admin.js -->
    <div id="ss-analyzer-results" style="display: grid; grid-template-columns: 1fr; gap: 15px;">
        <!-- Results will be injected here via AJAX -->
    </div>

</div>

<style>
.ss-audit-item { background: #fff; padding: 20px; border-radius: 8px; border-left: 5px solid #cbd5e1; box-shadow: 0 2px 4px rgba(0,0,0,0.02); display: flex; align-items: flex-start; gap: 15px; }
.ss-audit-item.pass { border-left-color: #10b981; }
.ss-audit-item.fail { border-left-color: #ef4444; }
.ss-audit-icon { font-size: 20px; margin-top: 2px; }
.ss-audit-item.pass .ss-audit-icon { color: #10b981; }
.ss-audit-item.fail .ss-audit-icon { color: #ef4444; }
.ss-audit-content h4 { margin: 0 0 5px 0; font-size: 16px; color: #1e293b; }
.ss-audit-content p { margin: 0; font-size: 13px; color: #64748b; }
</style>