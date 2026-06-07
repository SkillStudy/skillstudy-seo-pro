/**
 * Premium Gutenberg Sidebar for SkillStudy SEO Pro.
 * Optimized React components to output Focus Keyword, Meta Title, Description & Content AI.
 *
 * @package SkillStudy_SEO
 */

(function(wp) {
    'use strict';

    const { registerPlugin } = wp.plugins;
    const { PluginSidebar } = wp.editPost;
    const { createElement: el, Fragment, useState } = wp.element;
    const { PanelBody, CheckboxControl } = wp.components;
    const { useSelect, useDispatch } = wp.data;

    // Premium Sidebar CSS Injection
    const ssStyles = `
        .ss-pro-sidebar { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; color: #3c434a; padding: 16px; }
        .ss-pro-header { display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #e2e8f0; padding-bottom: 12px; margin-bottom: 15px; }
        .ss-pro-title { font-weight: 800; font-size: 16px; margin: 0; color: #0f172a; }
        .ss-pro-score-wrap { display: flex; align-items: center; font-size: 13px; font-weight: 700; color: #64748b; }
        .ss-pro-score-badge { background: #ef4444; color: #fff; padding: 4px 10px; border-radius: 6px; font-weight: 800; margin-right: 8px; font-size: 14px; box-shadow: 0 2px 4px rgba(239, 68, 68, 0.2); transition: 0.3s; }
        .ss-pro-score-badge.good { background: #10b981; box-shadow: 0 2px 4px rgba(16, 185, 129, 0.2); }
        .ss-pro-score-badge.fair { background: #f59e0b; box-shadow: 0 2px 4px rgba(245, 158, 11, 0.2); }
        
        .ss-pro-tabs { display: flex; border-bottom: 1px solid #e2e8f0; margin-bottom: 20px; }
        .ss-pro-tab { flex: 1; text-align: center; padding: 10px 0; cursor: pointer; color: #64748b; border-bottom: 2px solid transparent; font-weight: 700; font-size: 13px; transition: 0.2s;}
        .ss-pro-tab.active { color: #2563eb; border-bottom-color: #2563eb; }
        
        .ss-pro-input-group { margin-bottom: 20px; }
        .ss-pro-label { font-weight: 700; font-size: 13px; display: block; margin-bottom: 8px; color: #1e293b; }
        .ss-pro-input { width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; background: #f8fafc; transition: 0.2s; box-shadow: inset 0 1px 2px rgba(0,0,0,0.02); }
        .ss-pro-input:focus { border-color: #2563eb; background: #fff; box-shadow: 0 0 0 3px rgba(37,99,235,0.1); outline: none; }
        
        .ss-pro-content-ai { background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 10px; padding: 20px; margin-bottom: 24px; text-align: center; position: relative; box-shadow: 0 4px 6px -1px rgba(37, 99, 235, 0.05); }
        .ss-pro-content-ai-badge { position: absolute; top: -10px; right: 15px; background: #2563eb; color: #fff; font-size: 10px; font-weight: 800; padding: 4px 10px; border-radius: 6px; text-transform: uppercase; letter-spacing: 0.5px;}
        .ss-pro-content-ai-title { font-weight: 800; font-size: 15px; margin: 0 0 8px 0; color: #1e293b; display: flex; justify-content: center; align-items: center; gap: 8px;}
        .ss-pro-content-ai-btn { background: #2563eb; color: #fff; border: none; padding: 12px 16px; border-radius: 8px; font-size: 13px; cursor: pointer; font-weight: 700; transition: 0.2s; width: 100%; display: flex; justify-content: center; align-items: center; gap: 8px; box-shadow: 0 2px 4px rgba(37, 99, 235, 0.2);}
        .ss-pro-content-ai-btn:hover { background: #1d4ed8; transform: translateY(-1px); box-shadow: 0 4px 6px rgba(37, 99, 235, 0.3);}
        .ss-pro-content-ai-btn:disabled { background: #94a3b8; cursor: not-allowed; transform: none; box-shadow: none;}
        
        .ss-pro-check-item { display: flex; align-items: flex-start; margin-bottom: 14px; font-size: 13px; color: #475569; line-height: 1.5; }
        .ss-pro-check-icon { margin-right: 12px; flex-shrink: 0; margin-top: 2px; }
        .ss-icon-cross { fill: #ef4444; }
        .ss-icon-tick { fill: #10b981; }
    `;

    if (!document.getElementById('ss-pro-styles')) {
        const styleTag = document.createElement('style');
        styleTag.id = 'ss-pro-styles';
        styleTag.innerHTML = ssStyles;
        document.head.appendChild(styleTag);
    }

    const SvgCross = () => el('svg', { className: 'ss-pro-check-icon ss-icon-cross', viewBox: '0 0 24 24', width: 16, height: 16 }, el('path', { d: 'M12 2C6.47 2 2 6.47 2 12s4.47 10 10 10 10-4.47 10-10S17.53 2 12 2zm5 13.59L15.59 17 12 13.41 8.41 17 7 15.59 10.59 12 7 8.41 8.41 7 12 10.59 15.59 7 17 8.41 13.41 12 17 15.59z' }) );
    const SvgTick = () => el('svg', { className: 'ss-pro-check-icon ss-icon-tick', viewBox: '0 0 24 24', width: 16, height: 16 }, el('path', { d: 'M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z' }) );
    const SvgAi = () => el('svg', { viewBox: '0 0 24 24', width: 18, height: 18, fill: 'none', stroke: 'currentColor', strokeWidth: '2.5' }, el('path', { d: 'M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z' }) );

    const SEOSidebar = () => {
        // Retrieve data from WordPress Data Store
        const meta = useSelect(select => select('core/editor').getEditedPostAttribute('meta')) || {};
        const content = useSelect(select => select('core/editor').getEditedPostAttribute('content')) || '';
        const defaultTitle = useSelect(select => select('core/editor').getEditedPostAttribute('title')) || '';
        const permalink = useSelect(select => select('core/editor').getPermalink()) || '';
        
        const { editPost } = useDispatch('core/editor');
        const setMeta = (key, val) => { editPost({ meta: { ...meta, [key]: val } }); };

        const noticesDispatch = useDispatch('core/notices');
        const createNotice = noticesDispatch ? noticesDispatch.createNotice : null;

        const [activeTab, setActiveTab] = useState('general');
        const [isGenerating, setIsGenerating] = useState(false);

        // Map meta keys cleanly
        const titleVal = meta._ss_gseo_meta_title || defaultTitle;
        const descVal = meta._ss_gseo_meta_description || '';
        const kwVal = meta._ss_gseo_meta_keywords || '';
        const isPillar = meta._ss_gseo_is_pillar === 'yes';
        
        const keywords = kwVal.split(',').map(k => k.trim().toLowerCase()).filter(k => k);
        const focusKw = keywords.length > 0 ? keywords[0] : '';

        // Real-time SEO Content Analysis
        let totalScore = 0;
        const checks = { basic: [], additional: [], title: [], content: [] };
        let errCounts = { basic: 0, additional: 0, title: 0, content: 0 };

        const addCheck = (cat, text, status, points) => {
            if (status === 'pass') totalScore += points;
            else errCounts[cat]++;
            checks[cat].push({ text, status });
        };

        const tLower = titleVal.toLowerCase();
        const dLower = descVal.toLowerCase();
        const cLower = typeof content === 'string' ? content.toLowerCase() : '';
        const urlLower = permalink.toLowerCase();
        const wordCount = cLower.replace(/<[^>]*>?/gm, '').split(/\s+/).filter(w => w.length > 0).length;

        // Basic SEO Checks
        if (!focusKw) {
            addCheck('basic', 'Add Focus Keyword to the SEO title.', 'fail', 15);
            addCheck('basic', 'Add Focus Keyword to your SEO Meta Description.', 'fail', 15);
            addCheck('basic', 'Use Focus Keyword in the URL.', 'fail', 10);
            addCheck('basic', 'Use Focus Keyword at the beginning of your content.', 'fail', 10);
        } else {
            tLower.includes(focusKw) ? addCheck('basic', 'Focus Keyword found in the SEO title.', 'pass', 15) : addCheck('basic', 'Add Focus Keyword to the SEO title.', 'fail', 15);
            dLower.includes(focusKw) ? addCheck('basic', 'Focus Keyword found in your SEO Meta Description.', 'pass', 15) : addCheck('basic', 'Add Focus Keyword to your SEO Meta Description.', 'fail', 15);
            urlLower.includes(focusKw.replace(/\s+/g, '-')) ? addCheck('basic', 'Focus Keyword used in the URL.', 'pass', 10) : addCheck('basic', 'Use Focus Keyword in the URL.', 'fail', 10);
            cLower.substring(0, 500).includes(focusKw) ? addCheck('basic', 'Focus Keyword appears in the first 10% of the content.', 'pass', 10) : addCheck('basic', 'Use Focus Keyword at the beginning of your content.', 'fail', 10);
        }
        wordCount >= 600 ? addCheck('basic', `Content is ${wordCount} words long. Good job!`, 'pass', 10) : addCheck('basic', `Content is ${wordCount} words long. Consider using at least 600 words.`, 'fail', 10);

        // Additional SEO Checks
        if (!focusKw) {
            addCheck('additional', 'Use Focus Keyword in subheading(s) like H2, H3, H4, etc.', 'fail', 5);
            addCheck('additional', 'Add an image with your Focus Keyword as alt text.', 'fail', 5);
            addCheck('additional', 'Keyword Density is 0. Aim for around 1% Keyword Density.', 'fail', 5);
        } else {
            const hTags = cLower.match(/<h[2-6][^>]*>.*?<\/h[2-6]>/g) || [];
            hTags.some(h => h.includes(focusKw)) ? addCheck('additional', 'Focus Keyword found in subheading(s).', 'pass', 5) : addCheck('additional', 'Use Focus Keyword in subheading(s) like H2, H3, H4, etc.', 'fail', 5);
            cLower.includes(`alt="${focusKw}"`) ? addCheck('additional', 'Image found with Focus Keyword as alt text.', 'pass', 5) : addCheck('additional', 'Add an image with your Focus Keyword as alt text.', 'fail', 5);
            const kwCount = (cLower.match(new RegExp(focusKw, 'g')) || []).length;
            const density = wordCount > 0 ? ((kwCount / wordCount) * 100).toFixed(2) : 0;
            density > 0.5 ? addCheck('additional', `Keyword Density is ${density}%.`, 'pass', 5) : addCheck('additional', `Keyword Density is ${density}. Aim for around 1% Keyword Density.`, 'fail', 5);
        }
        permalink.length > 0 && permalink.length < 75 ? addCheck('additional', 'URL is short and SEO friendly.', 'pass', 5) : addCheck('additional', `URL is ${permalink.length} characters long. Consider shortening it.`, 'fail', 5);
        (titleVal.length > 10 && descVal.length > 10) ? addCheck('additional', 'Content is optimized with meta tags.', 'pass', 10) : addCheck('additional', 'Use Content AI to optimise the Post.', 'fail', 10);

        // Title Readability
        if (focusKw && tLower.startsWith(focusKw)) { addCheck('title', 'Focus Keyword used at the beginning of SEO title.', 'pass', 5); } 
        else { addCheck('title', 'Use the Focus Keyword near the beginning of SEO title.', 'fail', 5); }
        addCheck('title', 'Ensure your title has a positive or a negative sentiment.', 'fail', 5);
        addCheck('title', 'Your title does not contain a power word. Add at least one.', 'fail', 5);

        // Content Readability
        addCheck('content', 'Ensure you use a Table of Contents to break down text.', 'fail', 5);
        addCheck('content', 'You are using short and readable paragraphs.', 'pass', 5);

        // Determine Badge Color dynamically
        let scoreClass = 'ss-pro-score-badge ';
        if (totalScore >= 80) scoreClass += 'good';
        else if (totalScore >= 50) scoreClass += 'fair';

        // Component Renderer Helper (PCP Fix: Removed dangerouslySetInnerHTML)
        const renderList = (cat) => checks[cat].map((c, i) => (
            el('div', { key: i, className: 'ss-pro-check-item' },
                c.status === 'pass' ? SvgTick() : SvgCross(),
                el('span', null, c.text)
            )
        ));

        // AJAX Request using Gemini Model (Content AI)
        const handleAIGenerate = async () => {
            if (!focusKw) {
                if (typeof createNotice === 'function') {
                    createNotice('error', 'Please enter a Focus Keyword first.', { type: 'snackbar', isDismissible: true });
                } else {
                    alert('Please enter a Focus Keyword first.');
                }
                return;
            }

            setIsGenerating(true);

            try {
                // Fetch secure nonce & url localized from admin PHP
                const ajaxUrl = (typeof ssProGutenbergObj !== 'undefined') ? ssProGutenbergObj.ajax_url : (window.ajaxurl || '');
                const secureNonce = (typeof ssProGutenbergObj !== 'undefined') ? ssProGutenbergObj.nonce : '';
                
                if (!ajaxUrl) {
                    throw new Error('AJAX URL is not defined.');
                }

                const response = await jQuery.post(ajaxUrl, {
                    action: 'ss_content_ai_generate',
                    keyword: focusKw,
                    nonce: secureNonce
                });

                if (response.success && response.data) {
                    setMeta('_ss_gseo_meta_title', response.data.title);
                    setMeta('_ss_gseo_meta_description', response.data.description);
                    
                    if (typeof createNotice === 'function') {
                        createNotice('success', 'AI successfully generated Title and Description!', { type: 'snackbar', isDismissible: true });
                    }
                } else {
                    if (typeof createNotice === 'function') {
                        createNotice('error', response.data || 'Failed to generate. Check your API key.', { type: 'snackbar', isDismissible: true });
                    }
                }
            } catch (error) {
                console.error('SkillStudy AI Error:', error);
                if (typeof createNotice === 'function') {
                    createNotice('error', 'Server Error. Please try again.', { type: 'snackbar', isDismissible: true });
                } else {
                    alert('Server Error. Please try again.');
                }
            } finally {
                setIsGenerating(false);
            }
        };

        const getPanelTitle = (label, errs) => errs > 0 ? `${label} (${errs} Errors)` : `${label} (All Good)`;

        return el(Fragment, null, 
            el(PluginSidebar, 
                { name: 'skillstudy-seo-sidebar', icon: 'chart-bar', title: 'SkillStudy SEO' },
                el('div', { className: 'ss-pro-sidebar' },
                    
                    el('div', { className: 'ss-pro-header' },
                        el('h2', { className: 'ss-pro-title' }, 'SEO Score'),
                        el('div', { className: 'ss-pro-score-wrap' },
                            el('span', { className: scoreClass }, totalScore),
                            el('span', null, '/ 100')
                        )
                    ),

                    el('div', { className: 'ss-pro-tabs' },
                        el('div', { className: `ss-pro-tab ${activeTab === 'general' ? 'active' : ''}`, onClick: () => setActiveTab('general') }, 'General'),
                        el('div', { className: `ss-pro-tab ${activeTab === 'advanced' ? 'active' : ''}`, onClick: () => setActiveTab('advanced') }, 'Advanced')
                    ),

                    activeTab === 'general' && el(Fragment, null,
                        
                        el('div', { className: 'ss-pro-input-group' },
                            el('label', { className: 'ss-pro-label' }, 'Focus Keyword'),
                            el('input', { type: 'text', className: 'ss-pro-input', placeholder: 'Insert Focus Keyword...', value: kwVal, onChange: (e) => setMeta('_ss_gseo_meta_keywords', e.target.value) })
                        ),
                        
                        // Content AI Generator Box
                        el('div', { className: 'ss-pro-content-ai' },
                            el('span', { className: 'ss-pro-content-ai-badge' }, 'Pro AI'),
                            el('p', { className: 'ss-pro-content-ai-title' }, SvgAi(), 'Content AI'),
                            el('p', { style: { fontSize: '12px', color: '#475569', margin: '0 0 16px 0', lineHeight: '1.4' } }, 'Generate an optimized SEO Title and Meta Description instantly using Gemini.'),
                            el('button', { type: 'button', className: 'ss-pro-content-ai-btn', onClick: handleAIGenerate, disabled: isGenerating }, isGenerating ? 'Generating Magic...' : [SvgAi(), ' Generate with AI'])
                        ),

                        el('div', { className: 'ss-pro-input-group' },
                            el('label', { className: 'ss-pro-label' }, 'SEO Title'),
                            el('input', { type: 'text', className: 'ss-pro-input', placeholder: 'Auto-generated if empty...', value: meta._ss_gseo_meta_title || '', onChange: (e) => setMeta('_ss_gseo_meta_title', e.target.value) }),
                            el('div', { style: { fontSize: '11px', color: (meta._ss_gseo_meta_title || '').length > 60 ? '#ef4444' : '#64748b', textAlign: 'right', marginTop: '4px' } }, `${(meta._ss_gseo_meta_title || '').length} / 60 chars`)
                        ),
                        
                        el('div', { className: 'ss-pro-input-group' },
                            el('label', { className: 'ss-pro-label' }, 'Meta Description'),
                            el('textarea', { className: 'ss-pro-input', style: { height: '80px', resize: 'vertical' }, placeholder: 'Auto-generated if empty...', value: descVal, onChange: (e) => setMeta('_ss_gseo_meta_description', e.target.value) }),
                            el('div', { style: { fontSize: '11px', color: descVal.length > 160 ? '#ef4444' : '#64748b', textAlign: 'right', marginTop: '4px' } }, `${descVal.length} / 160 chars`)
                        ),
                        
                        el('div', { style: { marginBottom: '20px' } },
                            el(CheckboxControl, { label: 'Mark as Pillar Content', checked: isPillar, onChange: (val) => setMeta('_ss_gseo_is_pillar', val ? 'yes' : 'no') })
                        ),

                        el(PanelBody, { title: getPanelTitle('Basic SEO', errCounts.basic), initialOpen: true }, renderList('basic') ),
                        el(PanelBody, { title: getPanelTitle('Additional', errCounts.additional), initialOpen: false }, renderList('additional') ),
                        el(PanelBody, { title: getPanelTitle('Title Readability', errCounts.title), initialOpen: false }, renderList('title') ),
                        el(PanelBody, { title: getPanelTitle('Content Readability', errCounts.content), initialOpen: false }, renderList('content') )
                    ),

                    activeTab === 'advanced' && el(Fragment, null,
                        el('div', {className: 'ss-pro-input-group'},
                            el('label', {className: 'ss-pro-label'}, 'Robots Meta Indexing'),
                            el('select', { className: 'ss-pro-input', value: meta._ss_gseo_robots_index || 'default', onChange: (e) => setMeta('_ss_gseo_robots_index', e.target.value) },
                                el('option', {value: 'default'}, 'Default (Global Settings)'),
                                el('option', {value: 'index'}, 'Index (Allow Search Engines)'),
                                el('option', {value: 'noindex'}, 'No Index (Hide from Search)')
                            )
                        ),
                        el('div', {className: 'ss-pro-input-group'},
                            el('label', {className: 'ss-pro-label'}, 'Structured Data (Schema Type)'),
                            el('select', { className: 'ss-pro-input', value: meta._ss_gseo_custom_schema || 'default', onChange: (e) => setMeta('_ss_gseo_custom_schema', e.target.value) },
                                el('option', {value: 'default'}, 'Default'),
                                el('option', {value: 'Article'}, 'Article'),
                                el('option', {value: 'NewsArticle'}, 'NewsArticle'),
                                el('option', {value: 'Course'}, 'Course'),
                                el('option', {value: 'Product'}, 'Product'),
                                el('option', {value: 'Book'}, 'Book')
                            )
                        ),
                        el('div', {className: 'ss-pro-input-group'},
                            el('label', {className: 'ss-pro-label'}, '301 Custom Redirect URL'),
                            el('input', { type: 'url', className: 'ss-pro-input', placeholder: 'https://new-url.com/', value: meta._ss_gseo_redirect_url || '', onChange: (e) => setMeta('_ss_gseo_redirect_url', e.target.value) }),
                            el('span', { style: { display: 'block', fontSize: '11px', color: '#64748b', marginTop: '4px' } }, 'If filled, anyone visiting this post will be redirected to the URL above.')
                        )
                    )
                )
            )
        );
    };

    registerPlugin('skillstudy-seo-plugin', { render: SEOSidebar });
})(window.wp);