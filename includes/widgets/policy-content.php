<?php
if (!defined('ABSPATH')) {
    exit;
}

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Widget_Base;

class Ahn_Custom_Policy_Content_Widget extends Widget_Base {
    public function get_name() {
        return 'ahn_policy_content';
    }

    public function get_title() {
        return __('Policy Content (Dynamic TOC)', 'ahn-custom-elementor-widgets-pack');
    }

    public function get_icon() {
        return 'eicon-document-file';
    }

    public function get_categories() {
        return ['ahn-custom'];
    }

    public function get_script_depends() {
        return ['ahn-custom-elementor-widgets-pack'];
    }

    public function get_style_depends() {
        return ['ahn-custom-elementor-widgets-pack'];
    }

    protected function register_controls() {
        // --- CONTENT SECTION ---
        $this->start_controls_section('section_content', [
            'label' => __('Content', 'ahn-custom-elementor-widgets-pack'),
        ]);

        $this->add_control('toc_title', [
            'label' => __('TOC Sidebar Title', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::TEXT,
            'default' => __('On this page', 'ahn-custom-elementor-widgets-pack'),
        ]);

        $this->add_control('content', [
            'label' => __('Main Policy Content', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::WYSIWYG,
            'default' => __('<h2>1. Introduction</h2><p>Welcome to our terms...</p><h2>2. Definitions</h2><p>Here are some terms...</p><h3>2.1 Sub-definition</h3><p>More details...</p>', 'ahn-custom-elementor-widgets-pack'),
            'description' => __('Automatic Table of Contents will be generated from H2 and H3 tags.', 'ahn-custom-elementor-widgets-pack'),
        ]);

        $this->end_controls_section();

        // --- CONTENT SECTION: FAQ ---
        $this->start_controls_section('section_faq', [
            'label' => __('Policy FAQ', 'ahn-custom-elementor-widgets-pack'),
        ]);

        $this->add_control('show_faq', [
            'label' => __('Show FAQ Section', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::SWITCHER,
            'default' => 'no',
        ]);

        $this->add_control('faq_title', [
            'label' => __('FAQ Section Title', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::TEXT,
            'default' => __('Privacy FAQ', 'ahn-custom-elementor-widgets-pack'),
            'condition' => ['show_faq' => 'yes'],
        ]);

        $faq_repeater = new \Elementor\Repeater();
        $faq_repeater->add_control('question', [ 'label' => __('Question', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::TEXT, 'default' => __('Question?', 'ahn-custom-elementor-widgets-pack') ]);
        $faq_repeater->add_control('answer', [ 'label' => __('Answer', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::TEXTAREA, 'default' => __('Answer goes here...', 'ahn-custom-elementor-widgets-pack') ]);

        $this->add_control('faq_items', [
            'label' => __('FAQ Items', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::REPEATER,
            'fields' => $faq_repeater->get_controls(),
            'default' => [
                [ 'question' => __('How can I request my data?', 'ahn-custom-elementor-widgets-pack'), 'answer' => __('You can request a data export through your account dashboard.', 'ahn-custom-elementor-widgets-pack') ]
            ],
            'title_field' => '{{{ question }}}',
            'condition' => ['show_faq' => 'yes'],
        ]);

        $this->end_controls_section();

        // --- CONTENT SECTION: CTA ---
        $this->start_controls_section('section_cta', [
            'label' => __('Policy CTA', 'ahn-custom-elementor-widgets-pack'),
        ]);

        $this->add_control('show_cta', [
            'label' => __('Show CTA Section', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::SWITCHER,
            'default' => 'no',
        ]);

        $this->add_control('cta_title', [
            'label' => __('CTA Title', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::TEXT,
            'default' => __('Manage Your Privacy', 'ahn-custom-elementor-widgets-pack'),
            'condition' => ['show_cta' => 'yes'],
        ]);

        $this->add_control('cta_description', [
            'label' => __('CTA Description', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::TEXTAREA,
            'default' => __('Have specific questions or want to exercise your data rights? Our dedicated privacy team is here to help you.', 'ahn-custom-elementor-widgets-pack'),
            'condition' => ['show_cta' => 'yes'],
        ]);

        $this->add_control('cta_btn_text', [
            'label' => __('Button Text', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::TEXT,
            'default' => __('Contact Privacy Team', 'ahn-custom-elementor-widgets-pack'),
            'condition' => ['show_cta' => 'yes'],
        ]);

        $this->add_control('cta_btn_link', [
            'label' => __('Button Link', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::URL,
            'placeholder' => __('https://your-link.com', 'ahn-custom-elementor-widgets-pack'),
            'condition' => ['show_cta' => 'yes'],
        ]);

        $this->add_control('show_print_btn', [
            'label' => __('Show Print Button', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::SWITCHER,
            'default' => 'yes',
            'condition' => ['show_cta' => 'yes'],
        ]);

        $this->add_control('print_btn_text', [
            'label' => __('Print Button Text', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::TEXT,
            'default' => __('Print Policy', 'ahn-custom-elementor-widgets-pack'),
            'condition' => [
                'show_cta' => 'yes',
                'show_print_btn' => 'yes',
            ],
        ]);

        $this->add_control('print_heading', [
            'label' => __('Print Heading (H1)', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::TEXT,
            'default' => __('Privacy Policy', 'ahn-custom-elementor-widgets-pack'),
            'condition' => [
                'show_cta' => 'yes',
                'show_print_btn' => 'yes',
            ],
        ]);

        $this->end_controls_section();

        // --- LAYOUT SECTION ---
        $this->start_controls_section('section_layout', [
            'label' => __('Layout', 'ahn-custom-elementor-widgets-pack'),
        ]);

        $this->add_responsive_control('sidebar_width', [
            'label' => __('Sidebar Width', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::SLIDER,
            'size_units' => ['px', '%'],
            'range' => [
                'px' => ['min' => 150, 'max' => 500],
                '%' => ['min' => 10, 'max' => 50],
            ],
            'default' => ['unit' => 'px', 'size' => 280],
            'selectors' => [
                '{{WRAPPER}} .ahn-policy-grid' => 'grid-template-columns: {{SIZE}}{{UNIT}} 1fr;',
            ],
        ]);

        $this->add_responsive_control('grid_gap', [
            'label' => __('Gap between Sidebar & Content', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::SLIDER,
            'size_units' => ['px'],
            'default' => ['size' => 64],
            'selectors' => [
                '{{WRAPPER}} .ahn-policy-grid' => 'gap: {{SIZE}}{{UNIT}};',
            ],
        ]);

        $this->add_control('sticky_sidebar', [
            'label' => __('Sticky Sidebar', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::SWITCHER,
            'label_on' => __('Yes', 'ahn-custom-elementor-widgets-pack'),
            'label_off' => __('No', 'ahn-custom-elementor-widgets-pack'),
            'return_value' => 'yes',
            'default' => 'yes',
        ]);

        $this->add_control('sticky_offset', [
            'label' => __('Sticky Offset (Top)', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::NUMBER,
            'default' => 100,
            'condition' => ['sticky_sidebar' => 'yes'],
            'selectors' => [
                '{{WRAPPER}} .ahn-policy-sidebar' => 'top: {{VALUE}}px;',
            ],
        ]);

        $this->end_controls_section();

        // --- STYLE SECTION - GENERAL ---
        $this->start_controls_section('section_style_general', [
            'label' => __('General Style', 'ahn-custom-elementor-widgets-pack'),
            'tab' => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_group_control(Group_Control_Background::get_type(), [
            'name' => 'container_bg',
            'selector' => '{{WRAPPER}} .ahn-policy-content-card',
        ]);

        $this->add_responsive_control('card_padding', [
            'label' => __('Content Padding', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', 'em', '%'],
            'default' => ['top' => 56, 'right' => 56, 'bottom' => 56, 'left' => 56, 'unit' => 'px'],
            'selectors' => ['{{WRAPPER}} .ahn-policy-content-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'],
        ]);

        $this->add_responsive_control('card_radius', [
            'label' => __('Border Radius', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::DIMENSIONS,
            'selectors' => ['{{WRAPPER}} .ahn-policy-content-card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'],
        ]);

        $this->add_group_control(Group_Control_Box_Shadow::get_type(), [
            'name' => 'card_shadow',
            'selector' => '{{WRAPPER}} .ahn-policy-content-card',
        ]);

        $this->add_group_control(Group_Control_Border::get_type(), [
            'name' => 'card_border',
            'selector' => '{{WRAPPER}} .ahn-policy-content-card',
        ]);

        $this->end_controls_section();

        // --- STYLE SECTION - SIDEBAR TOC ---
        $this->start_controls_section('section_style_toc', [
            'label' => __('Sidebar TOC', 'ahn-custom-elementor-widgets-pack'),
            'tab' => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_control('toc_sidebar_title_color', [
            'label' => __('Sidebar Title Color', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'default' => '#6b7791',
            'selectors' => ['{{WRAPPER}} .ahn-policy-nav-title' => 'color: {{VALUE}};'],
        ]);

        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'toc_sidebar_title_typo',
            'selector' => '{{WRAPPER}} .ahn-policy-nav-title',
        ]);

        $this->start_controls_tabs('tabs_toc_links');

        $this->start_controls_tab('tab_toc_normal', ['label' => __('Normal', 'ahn-custom-elementor-widgets-pack')]);
        $this->add_control('toc_color', [
            'label' => __('Color', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'default' => '#3c4a63',
            'selectors' => ['{{WRAPPER}} .ahn-policy-toc-link' => 'color: {{VALUE}};'],
        ]);
        $this->end_controls_tab();

        $this->start_controls_tab('tab_toc_active', ['label' => __('Active', 'ahn-custom-elementor-widgets-pack')]);
        $this->add_control('toc_color_active', [
            'label' => __('Color', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'default' => '#2f80ed',
            'selectors' => ['{{WRAPPER}} .ahn-policy-toc-link.active' => 'color: {{VALUE}};'],
        ]);
        $this->add_control('toc_bg_active', [
            'label' => __('Background', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'default' => '#ffffff',
            'selectors' => ['{{WRAPPER}} .ahn-policy-toc-link.active' => 'background: {{VALUE}};'],
        ]);
        $this->add_control('toc_border_active', [
            'label' => __('Indicator Color', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'default' => '#2f80ed',
            'selectors' => ['{{WRAPPER}} .ahn-policy-toc-link.active' => 'border-left-color: {{VALUE}};'],
        ]);
        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'toc_typo',
            'selector' => '{{WRAPPER}} .ahn-policy-toc-link',
        ]);

        $this->end_controls_section();

        // --- STYLE SECTION - CONTENT TYPOGRAPHY ---
        $this->start_controls_section('section_style_content_typo', [
            'label' => __('Content Typography', 'ahn-custom-elementor-widgets-pack'),
            'tab' => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_control('h2_color', [
            'label' => __('H2 Color', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'default' => '#0b1f3a',
            'selectors' => ['{{WRAPPER}} .ahn-policy-body h2' => 'color: {{VALUE}};'],
        ]);

        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'h2_typo',
            'selector' => '{{WRAPPER}} .ahn-policy-body h2',
        ]);

        $this->add_control('h3_color', [
            'label' => __('H3 Color', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'default' => '#0b1f3a',
            'selectors' => ['{{WRAPPER}} .ahn-policy-body h3' => 'color: {{VALUE}};'],
            'separator' => 'before',
        ]);

        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'h3_typo',
            'selector' => '{{WRAPPER}} .ahn-policy-body h3',
        ]);

        $this->add_control('p_color', [
            'label' => __('Paragraph Color', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'default' => '#3c4a63',
            'selectors' => ['{{WRAPPER}} .ahn-policy-body p, {{WRAPPER}} .ahn-policy-body li' => 'color: {{VALUE}};'],
            'separator' => 'before',
        ]);

        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'p_typo',
            'selector' => '{{WRAPPER}} .ahn-policy-body p, {{WRAPPER}} .ahn-policy-body li',
        ]);

        $this->end_controls_section();

        // --- STYLE SECTION - FAQ ---
        $this->start_controls_section('section_style_faq', [
            'label' => __('FAQ Style', 'ahn-custom-elementor-widgets-pack'),
            'tab' => Controls_Manager::TAB_STYLE,
            'condition' => ['show_faq' => 'yes'],
        ]);

        $this->add_control('faq_trigger_color', [
            'label' => __('Trigger Color', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'default' => '#0b1f3a',
            'selectors' => ['{{WRAPPER}} .faq-trigger' => 'color: {{VALUE}};'],
        ]);

        $this->add_control('faq_trigger_active_color', [
            'label' => __('Trigger Active Color', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'default' => '#2f80ed',
            'selectors' => ['{{WRAPPER}} .faq-item.is-open .faq-trigger' => 'color: {{VALUE}};'],
        ]);

        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'faq_trigger_typo',
            'selector' => '{{WRAPPER}} .faq-trigger',
        ]);

        $this->add_control('faq_answer_color', [
            'label' => __('Answer Color', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'default' => '#3c4a63',
            'selectors' => ['{{WRAPPER}} .faq-content' => 'color: {{VALUE}};'],
            'separator' => 'before',
        ]);

        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'faq_answer_typo',
            'selector' => '{{WRAPPER}} .faq-content',
        ]);

        $this->end_controls_section();

        // --- STYLE SECTION - CTA ---
        $this->start_controls_section('section_style_cta', [
            'label' => __('CTA Style', 'ahn-custom-elementor-widgets-pack'),
            'tab' => Controls_Manager::TAB_STYLE,
            'condition' => ['show_cta' => 'yes'],
        ]);

        $this->add_group_control(Group_Control_Background::get_type(), [
            'name' => 'cta_bg',
            'selector' => '{{WRAPPER}} .policy-cta',
        ]);

        $this->add_control('cta_title_color', [
            'label' => __('Title Color', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'default' => '#ffffff',
            'selectors' => ['{{WRAPPER}} .policy-cta h2' => 'color: {{VALUE}};'],
        ]);

        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'cta_title_typo',
            'selector' => '{{WRAPPER}} .policy-cta h2',
        ]);

        $this->add_control('cta_desc_color', [
            'label' => __('Description Color', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'default' => 'rgba(255,255,255,0.7)',
            'selectors' => ['{{WRAPPER}} .policy-cta p' => 'color: {{VALUE}};'],
        ]);

        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'cta_desc_typo',
            'selector' => '{{WRAPPER}} .policy-cta p',
        ]);

        $this->add_control('cta_btn_heading', [
            'label' => __('Button Style', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::HEADING,
            'separator' => 'before',
        ]);

        $this->add_control('cta_btn_color', [
            'label' => __('Button Color', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'default' => '#ffffff',
            'selectors' => ['{{WRAPPER}} .policy-cta .btn-primary' => 'color: {{VALUE}};'],
        ]);

        $this->add_control('cta_btn_bg', [
            'label' => __('Button Background', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'default' => '#2f80ed',
            'selectors' => ['{{WRAPPER}} .policy-cta .btn-primary' => 'background: {{VALUE}};'],
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $sticky_class = $settings['sticky_sidebar'] === 'yes' ? 'is-sticky' : '';
        
        ?>
        <style>
            {{WRAPPER}} .ahn-policy-container { position: relative; }
            
            /* Reading Progress Bar - Fixed at the very top */
            {{WRAPPER}} .ahn-policy-progress-container {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 4px;
                background: rgba(255,255,255,0.1);
                z-index: 99999;
                opacity: 0;
                visibility: hidden;
                transition: opacity 0.3s ease, visibility 0.3s ease;
            }
            {{WRAPPER}} .ahn-policy-progress-container.is-visible {
                opacity: 1;
                visibility: visible;
            }
            {{WRAPPER}} .ahn-policy-progress-bar {
                height: 100%;
                background: #2f80ed;
                width: 0%;
                transition: width 0.1s ease;
                box-shadow: 0 0 10px rgba(47, 128, 237, 0.5);
            }

            {{WRAPPER}} .ahn-policy-grid {
                display: grid;
                grid-template-columns: 280px 1fr;
                gap: 64px;
                align-items: start;
                width: 100%;
            }

            /* Sticky Sidebar Fix */
            {{WRAPPER}} .ahn-policy-sidebar {
                position: relative;
                width: 100%;
            }
            {{WRAPPER}}.is-sticky .ahn-policy-sidebar {
                position: sticky;
                top: 104px;
                max-height: calc(100vh - 140px);
                overflow-y: auto;
                overflow-x: hidden;
                padding-right: 12px;
                scrollbar-width: thin;
            }
            
            /* Scrollbar Styling */
            {{WRAPPER}}.is-sticky .ahn-policy-sidebar::-webkit-scrollbar { width: 4px; }
            {{WRAPPER}}.is-sticky .ahn-policy-sidebar::-webkit-scrollbar-thumb { background: #e5eaf2; border-radius: 10px; }

            {{WRAPPER}} .ahn-policy-nav-title {
                font-family: "Inter Tight", sans-serif;
                font-weight: 700;
                font-size: 14px;
                text-transform: uppercase;
                letter-spacing: 0.05em;
                color: #6b7791;
                margin-bottom: 20px;
                padding-left: 12px;
            }
            
            {{WRAPPER}} .ahn-policy-toc ul { list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 4px; }
            
            {{WRAPPER}} .ahn-policy-toc-link {
                display: block;
                padding: 10px 16px;
                border-radius: 10px;
                font-size: 14px;
                font-weight: 500;
                color: #3c4a63;
                transition: all 0.2s ease;
                border-left: 2px solid transparent;
                text-decoration: none;
                cursor: pointer;
            }
            {{WRAPPER}} .ahn-policy-toc-link:hover { background: #fff; color: #2f80ed; padding-left: 20px; }
            {{WRAPPER}} .ahn-policy-toc-link.active {
                background: #fff;
                color: #2f80ed;
                border-left-color: #2f80ed;
                font-weight: 600;
                box-shadow: 0 1px 2px rgba(11, 31, 58, 0.06);
            }
            {{WRAPPER}} .ahn-policy-toc-link.level-h3 { padding-left: 32px; font-size: 13px; opacity: 0.8; }
            {{WRAPPER}} .ahn-policy-toc-link.level-h3:hover { padding-left: 36px; }

            {{WRAPPER}} .ahn-policy-content-card {
                background: #ffffff;
                padding: 56px;
                border-radius: 24px;
                border: 1px solid #e5eaf2;
                box-shadow: 0 8px 24px rgba(11, 31, 58, 0.08), 0 2px 6px rgba(11, 31, 58, 0.05);
                width: 100%;
                max-width: 100%;
            }
            
            /* Policy Body Content Styles */
            {{WRAPPER}} .ahn-policy-body { width: 100%; }
            {{WRAPPER}} .ahn-policy-body h2 { font-size: 28px; font-weight: 700; margin: 0 0 24px; color: #0b1f3a; scroll-margin-top: 120px; }
            {{WRAPPER}} .ahn-policy-body h3 { font-size: 20px; font-weight: 600; margin: 32px 0 16px; color: #0b1f3a; scroll-margin-top: 120px; }
            {{WRAPPER}} .ahn-policy-body p { margin-bottom: 20px; line-height: 1.7; color: #3c4a63; font-size: 16px; }
            {{WRAPPER}} .ahn-policy-body ul, {{WRAPPER}} .ahn-policy-body ol { margin: 0 0 20px 20px; padding: 0; display: flex; flex-direction: column; gap: 12px; }
            {{WRAPPER}} .ahn-policy-body li { font-size: 15px; color: #3c4a63; line-height: 1.6; }
            {{WRAPPER}} .ahn-policy-body li strong { color: #0b1f3a; }

            /* Definition Cards Support */
            {{WRAPPER}} .definition-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px; margin: 24px 0; width: 100%; }
            {{WRAPPER}} .definition-card { background: #f5f7fa; padding: 20px; border-radius: 14px; border: 1px solid #eef1f6; }
            {{WRAPPER}} .definition-card h4 { font-family: "Inter Tight", sans-serif; font-weight: 700; font-size: 16px; margin-bottom: 8px; color: #2f80ed; }
            {{WRAPPER}} .definition-card p { font-size: 14px; margin-bottom: 0; }

            /* Notice Boxes Support */
            {{WRAPPER}} .legal-notice { background: #e8f1fe; border-left: 4px solid #2f80ed; padding: 24px; border-radius: 12px; margin: 32px 0; }
            {{WRAPPER}} .legal-notice p { margin-bottom: 0; font-weight: 500; color: #0b1f3a; }

            /* Print Specific Styles */
            @media print {
                header, footer, .header, .footer, 
                .ahn-policy-progress-container, 
                .ahn-policy-mobile-toggle, 
                .ahn-policy-sidebar, 
                .policy-cta,
                .page-hero,
                .breadcrumbs,
                .section-head,
                .elementor-location-header,
                .elementor-location-footer { display: none !important; }
                
                body { background: #fff !important; }
                .policy-section { padding: 0 !important; background: #fff !important; }
                .ahn-policy-grid { display: block !important; width: 100% !important; }
                .ahn-policy-content-card { 
                    border: none !important; 
                    box-shadow: none !important; 
                    padding: 0 !important; 
                    width: 100% !important;
                }
                .ahn-print-only-header { display: block !important; margin-bottom: 40px; border-bottom: 2px solid #0b1f3a; padding-bottom: 20px; }
                .ahn-print-only-header h1 { font-size: 32px; color: #0b1f3a; margin: 0; }
                
                /* Hide all other Elementor sections */
                .elementor-section:not(:has(.ahn-policy-container)) { display: none !important; }
            }
            .ahn-print-only-header { display: none; }

            /* FAQ Styles */
            {{WRAPPER}} .faq-list { margin-top: 32px; }
            {{WRAPPER}} .faq-item { border: 1px solid #e5eaf2; border-radius: 14px; margin-bottom: 12px; overflow: hidden; background: #fff; }
            {{WRAPPER}} .faq-trigger { width: 100%; text-align: left; padding: 18px 24px; display: flex; justify-content: space-between; align-items: center; font-weight: 700; font-size: 16px; transition: background 0.2s ease; cursor: pointer; background: transparent; border: none; font-family: inherit; }
            {{WRAPPER}} .faq-trigger:hover { background: #f5f7fa; }
            {{WRAPPER}} .faq-trigger svg { transition: transform 0.3s ease; }
            {{WRAPPER}} .faq-item.is-open .faq-trigger svg { transform: rotate(180deg); }
            {{WRAPPER}} .faq-content { display: none; padding: 0 24px 20px; color: #3c4a63; font-size: 15px; line-height: 1.6; }
            {{WRAPPER}} .faq-item.is-open .faq-content { display: block; }
            {{WRAPPER}} .faq-item.is-open .faq-trigger { background: #f5f7fa; color: #2f80ed; }

            /* CTA Styles */
            {{WRAPPER}} .policy-cta { margin-top: 64px; padding: 48px; background: #0b1f3a; border-radius: 24px; text-align: center; color: #fff; position: relative; overflow: hidden; }
            {{WRAPPER}} .policy-cta-bg { position: absolute; inset: 0; background: radial-gradient(circle at 70% 30%, rgba(47, 128, 237, 0.15) 0%, transparent 70%); }
            {{WRAPPER}} .policy-cta h2 { color: #fff; margin-bottom: 16px; font-size: 32px; font-weight: 800; position: relative; z-index: 1; }
            {{WRAPPER}} .policy-cta p { color: rgba(255, 255, 255, 0.7); margin-bottom: 32px; max-width: 600px; margin-left: auto; margin-right: auto; font-size: 16px; position: relative; z-index: 1; }
            {{WRAPPER}} .policy-cta-btns { display: flex; justify-content: center; gap: 16px; position: relative; z-index: 1; }
            {{WRAPPER}} .policy-cta-btns .btn { 
                display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 12px 24px; border-radius: 12px; font-weight: 600; font-size: 14px; transition: all 0.3s ease; text-decoration: none;
            }
            {{WRAPPER}} .policy-cta-btns .btn-primary { background: #2f80ed; color: #fff; border: none; }
            {{WRAPPER}} .policy-cta-btns .btn-primary:hover { background: #1f6fe0; transform: translateY(-2px); box-shadow: 0 10px 20px rgba(47, 128, 237, 0.3); }
            {{WRAPPER}} .policy-cta-btns .btn-outline { background: transparent; color: #fff; border: 1px solid rgba(255,255,255,0.3); }
            {{WRAPPER}} .policy-cta-btns .btn-outline:hover { border-color: #fff; background: rgba(255,255,255,0.05); transform: translateY(-2px); }

            {{WRAPPER}} .ahn-policy-mobile-toggle { display: none; margin-bottom: 20px; }
            {{WRAPPER}} .ahn-policy-toggle-btn {
                width: 100%;
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding: 14px 20px;
                background: #fff;
                border: 1px solid #e5eaf2;
                border-radius: 12px;
                font-family: "Inter Tight", sans-serif;
                font-weight: 700;
                font-size: 15px;
                color: #0b1f3a;
                box-shadow: 0 2px 8px rgba(11, 31, 58, 0.04);
                cursor: pointer;
            }
            {{WRAPPER}} .ahn-policy-toggle-btn svg { transition: transform 0.3s ease; }
            {{WRAPPER}} .ahn-policy-toggle-btn.is-active svg { transform: rotate(180deg); }

            /* Tablet & Mobile Overrides */
            @media (max-width: 1024px) {
                {{WRAPPER}} .ahn-policy-mobile-toggle { display: block; }
                {{WRAPPER}} .ahn-policy-grid { 
                    grid-template-columns: 100% !important; 
                    gap: 0 !important; 
                    display: block !important;
                }
                {{WRAPPER}} .ahn-policy-sidebar { 
                    display: none; 
                    position: static;
                    max-height: none;
                    margin-bottom: 32px;
                    background: #fff;
                    border: 1px solid #e5eaf2;
                    border-radius: 18px;
                    padding: 20px;
                    box-shadow: 0 12px 30px rgba(11, 31, 58, 0.08);
                    overflow: visible;
                    width: 100% !important;
                }
                {{WRAPPER}} .ahn-policy-sidebar.is-open { display: block; }
                {{WRAPPER}} .ahn-policy-nav-title { display: none; }
                {{WRAPPER}} .ahn-policy-content-card { 
                    padding: 32px; 
                    border-radius: 18px; 
                    width: 100% !important; 
                    max-width: 100% !important;
                }
                {{WRAPPER}} .definition-grid { grid-template-columns: 1fr; }
            }
            @media (max-width: 640px) {
                {{WRAPPER}} .ahn-policy-content-card { padding: 24px; }
            }
        </style>

        <div class="ahn-policy-container <?php echo esc_attr($sticky_class); ?>" id="ahn-policy-<?php echo esc_attr($this->get_id()); ?>">
            <!-- Reading Progress Bar -->
            <div class="ahn-policy-progress-container">
                <div class="ahn-policy-progress-bar"></div>
            </div>

            <!-- Mobile Toggle -->
            <div class="ahn-policy-mobile-toggle">
                <button type="button" class="ahn-policy-toggle-btn">
                    <span><?php echo esc_html($settings['toc_title']); ?></span>
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>
                </button>
            </div>

            <div class="ahn-policy-grid">
                <aside class="ahn-policy-sidebar">
                    <?php if (!empty($settings['toc_title'])) : ?>
                        <div class="ahn-policy-nav-title"><?php echo esc_html($settings['toc_title']); ?></div>
                    <?php endif; ?>
                    <nav class="ahn-policy-toc">
                        <ul class="ahn-toc-list">
                            <!-- Dynamic TOC generated by JS -->
                        </ul>
                    </nav>
                </aside>

                <article class="ahn-policy-content-card">
                    <div class="ahn-print-only-header">
                        <h1><?php echo esc_html($settings['print_heading']); ?></h1>
                    </div>
                    <div class="ahn-policy-body">
                        <?php echo wp_kses_post($settings['content']); ?>
                    </div>

                    <?php if ($settings['show_faq'] === 'yes' && !empty($settings['faq_items'])) : ?>
                        <div class="faq-list" id="faq">
                            <?php if (!empty($settings['faq_title'])) : ?>
                                <h2><?php echo esc_html($settings['faq_title']); ?></h2>
                            <?php endif; ?>
                            
                            <?php foreach ($settings['faq_items'] as $item) : ?>
                                <div class="faq-item">
                                    <button class="faq-trigger">
                                        <?php echo esc_html($item['question']); ?>
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                                    </button>
                                    <div class="faq-content">
                                        <?php echo wp_kses_post($item['answer']); ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </article>
            </div>

            <?php if ($settings['show_cta'] === 'yes') : ?>
                <div class="policy-cta">
                    <div class="policy-cta-bg"></div>
                    <?php if (!empty($settings['cta_title'])) : ?>
                        <h2><?php echo esc_html($settings['cta_title']); ?></h2>
                    <?php endif; ?>
                    <?php if (!empty($settings['cta_description'])) : ?>
                        <p><?php echo esc_html($settings['cta_description']); ?></p>
                    <?php endif; ?>
                    <div class="policy-cta-btns">
                        <?php if (!empty($settings['cta_btn_text']) && !empty($settings['cta_btn_link']['url'])) : ?>
                            <a href="<?php echo esc_url($settings['cta_btn_link']['url']); ?>" class="btn btn-primary" <?php echo $settings['cta_btn_link']['is_external'] ? 'target="_blank"' : ''; ?> <?php echo $settings['cta_btn_link']['nofollow'] ? 'rel="nofollow"' : ''; ?>>
                                <?php echo esc_html($settings['cta_btn_text']); ?>
                            </a>
                        <?php endif; ?>
                        <?php if ($settings['show_print_btn'] === 'yes') : ?>
                            <button class="btn btn-outline" onclick="window.print()">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                                <?php echo esc_html($settings['print_btn_text']); ?>
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
<?php
    }
}
