/**
 * SkillStudy SEO Pro - Main Admin JavaScript
 *
 * @package SkillStudy_SEO
 */

jQuery(document).ready(function($) {
    'use strict';

    /* ==========================================================================
       1. Tab Switching Navigation
       ========================================================================== */
    function ssSwitchTab(targetTab) {
        // Hide all panels
        $('.skillstudy-panel').hide();
        // Remove active class from all tabs
        $('.ss-nav-tab').removeClass('active');
        
        // Show target panel
        $('#' + targetTab).fadeIn(300);
        // Add active class to current tab
        $('.ss-nav-tab[data-target="' + targetTab + '"]').addClass('active');
        
        // Scroll content area back to the top cleanly
        $('.skillstudy-content').scrollTop(0);
        
        // Update URL hash without jumping
        if(history.pushState) {
            history.pushState(null, null, '#' + targetTab);
        } else {
            window.location.hash = targetTab;
        }
    }

    // Handle Tab Clicks
    $('.ss-nav-tab').on('click', function(e) {
        e.preventDefault();
        var targetTab = $(this).data('target');
        ssSwitchTab(targetTab);
    });

    // Handle Direct URL Access to specific tabs
    if (window.location.hash) {
        var hashTab = window.location.hash.substring(1);
        if ($('#' + hashTab).length) {
            ssSwitchTab(hashTab);
        }
    }

    /* ==========================================================================
       2. Toast Notification System (Smart Opposite Corners Positioning)
       ========================================================================== */
    function ssShowToast(message, type = 'success', $btn = null) {
        var toast = $('#ss-toast');
        
        if (toast.length === 0) {
            toast = $('<div id="ss-toast"></div>');
        }

        // SMART PLACEMENT LOGIC: Guarantee placement in opposite corners on the same line
        if ($btn && $btn.length) {
            var $parent = $btn.parent();
            
            // Apply flexbox alignment only for Save and Reset buttons
            if ($btn.hasClass('ss-save-btn') || $btn.hasClass('ss-factory-reset-btn')) {
                $parent.css({
                    'display': 'flex',
                    'align-items': 'center',
                    'justify-content': 'space-between',
                    'width': '100%'
                });

                var btnOffset = $btn.offset().left;
                var screenCenter = $(window).width() / 2;

                if (btnOffset > screenCenter) {
                    // Dashboard tab: Button is on the right, Toast goes to the left
                    toast.insertBefore($btn);
                    toast.css({'margin': '0'});
                } else {
                    // General tabs: Button is on the left, Toast goes to the right
                    toast.insertAfter($btn);
                    toast.css({'margin': '0'});
                }
            } else {
                // Default placement for Analyzer button
                toast.insertAfter($btn);
                toast.css({'margin-left': '15px', 'margin-top': '0', 'margin-bottom': '0'});
            }
        } else {
            $('#ss-seo-settings-form').append(toast);
        }

        // Set message and color
        toast.text(message)
             .removeClass('success error')
             .addClass(type)
             .addClass('show');

        // Clear existing timeout to prevent overlapping hides
        if (window.ssToastTimeout) {
            clearTimeout(window.ssToastTimeout);
        }

        window.ssToastTimeout = setTimeout(function() {
            toast.removeClass('show');
        }, 3000);
    }

    /* ==========================================================================
       3. General Form Submission (AJAX Saving)
       ========================================================================== */
    $('.ss-save-btn').on('click', function(e) {
        e.preventDefault();
        
        var $btn = $(this);
        var originalText = $btn.text();
        var $form = $('#ss-seo-settings-form');
        
        $btn.text('Saving...').prop('disabled', true);
        
        var formData = $form.serialize();
        
        $.ajax({
            url: ssSeoObj.ajax_url,
            type: 'POST',
            data: formData,
            success: function(response) {
                if (response.success) {
                    ssShowToast(response.data || 'Settings saved successfully!', 'success', $btn);
                } else {
                    ssShowToast(response.data || 'Failed to save settings.', 'error', $btn);
                }
            },
            error: function() {
                ssShowToast('Server error occurred.', 'error', $btn);
            },
            complete: function() {
                $btn.text(originalText).prop('disabled', false);
            }
        });
    });

    /* ==========================================================================
       4. SEO Analyzer Execution (With PageSpeed Style Ring)
       ========================================================================== */
    $('#ss-run-analyzer').on('click', function(e) {
        e.preventDefault();
        
        var $btn = $(this);
        var $resultsContainer = $('#ss-analyzer-results');
        var $scoreCircle = $('#ss-score-circle');
        
        $btn.text('Scanning Site...').prop('disabled', true);
        $resultsContainer.html('<p style="color: #64748b; font-weight: 600;">Analyzing your homepage. This may take a few seconds...</p>');
        $scoreCircle.text('--').css('background', 'radial-gradient(closest-side, #ffffff 79%, transparent 80% 100%), conic-gradient(#e2e8f0 100%, #e2e8f0 0)');
        
        $.ajax({
            url: ssSeoObj.ajax_url,
            type: 'POST',
            data: {
                action: 'ss_seo_analyze_site',
                nonce: ssSeoObj.nonce
            },
            success: function(response) {
                if (response.success) {
                    var data = response.data;
                    var score = data.score;
                    var results = data.results;
                    
                    var scoreColor = score >= 80 ? '#10b981' : (score >= 50 ? '#f97316' : '#ef4444');
                    $scoreCircle.text(score).css('color', scoreColor);
                    
                    // LIGHTHOUSE/PAGESPEED STYLE DYNAMIC COLORED RING
                    var gradient = 'radial-gradient(closest-side, #ffffff 79%, transparent 80% 100%), conic-gradient(' + scoreColor + ' ' + score + '%, #e2e8f0 0)';
                    $scoreCircle.css('background', gradient);
                    
                    var html = '<ul style="list-style: none; padding: 0; margin: 0;">';
                    $.each(results, function(index, item) {
                        var icon = item.status === 'pass' ? '<span class="dashicons dashicons-yes-alt" style="color:#10b981;"></span>' : '<span class="dashicons dashicons-dismiss" style="color:#ef4444;"></span>';
                        html += '<li style="padding: 15px; border-bottom: 1px solid #e2e8f0; display: flex; align-items: flex-start; gap: 15px;">';
                        html += '<div style="margin-top: 2px;">' + icon + '</div>';
                        html += '<div>';
                        html += '<strong style="display: block; color: #0f172a; margin-bottom: 4px;">' + item.title + '</strong>';
                        html += '<span style="color: #64748b; font-size: 13px;">' + item.desc + '</span>';
                        html += '</div>';
                        html += '</li>';
                    });
                    html += '</ul>';
                    
                    $resultsContainer.html(html);
                    ssShowToast('Analysis complete!', 'success', $btn);
                } else {
                    $resultsContainer.html('<p style="color: #ef4444; font-weight: 600;">Error: ' + response.data + '</p>');
                    ssShowToast('Analysis failed.', 'error', $btn);
                }
            },
            error: function() {
                $resultsContainer.html('<p style="color: #ef4444; font-weight: 600;">Server error. Ensure your site is publicly accessible.</p>');
                ssShowToast('Server error.', 'error', $btn);
            },
            complete: function() {
                $btn.text('Run Live SEO Scan').prop('disabled', false);
            }
        });
    });

    /* ==========================================================================
       5. Media Uploader (For Site Logo)
       ========================================================================== */
    $('.ss-upload-logo-btn').on('click', function(e) {
        e.preventDefault();
        var button = $(this);
        var targetInput = button.siblings('input[type="url"]');
        var imagePreview = button.siblings('img.ss-logo-preview');

        var customUploader = wp.media({
            title: 'Select Site Logo',
            button: { text: 'Use this image' },
            multiple: false
        }).on('select', function() {
            var attachment = customUploader.state().get('selection').first().toJSON();
            targetInput.val(attachment.url);
            if (imagePreview.length) {
                imagePreview.attr('src', attachment.url).show();
            }
        }).open();
    });

    /* ==========================================================================
       6. System Reset (Factory Reset)
       ========================================================================== */
    $('.ss-factory-reset-btn').on('click', function(e) {
        e.preventDefault();
        var $btn = $(this);
        
        if (confirm('Are you sure you want to delete all settings? This cannot be undone!')) {
            $.ajax({
                url: ssSeoObj.ajax_url,
                type: 'POST',
                data: {
                    action: 'ss_seo_factory_reset',
                    nonce: ssSeoObj.nonce
                },
                success: function(response) {
                    if (response.success) {
                        ssShowToast('System reset successful!', 'success', $btn);
                        setTimeout(function() { location.reload(); }, 1500);
                    } else {
                        ssShowToast('Reset failed.', 'error', $btn);
                    }
                }
            });
        }
    });

});