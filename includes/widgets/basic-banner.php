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

class Ahn_Custom_Basic_Banner_Widget extends Widget_Base {
    public function get_name() {
        return 'ahn_basic_banner';
    }

    public function get_title() {
        return __('Basic Banner', 'ahn-custom-elementor-widgets-pack');
    }

    public function get_icon() {
        return 'eicon-banner';
    }

    public function get_categories() {
        return ['ahn-custom'];
    }

    public function get_keywords() {
        return ['banner', 'hero', 'page title', 'header'];
    }

    public function get_style_depends() {
        return ['ahn-custom-elementor-widgets-pack'];
    }

    protected function register_controls() {
        // --- CONTENT SECTION ---
        $this->start_controls_section('section_content', [
            'label' => __('Content', 'ahn-custom-elementor-widgets-pack'),
        ]);

        $this->add_control('eyebrow', [
            'label' => __('Eyebrow Text', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::TEXT,
            'default' => __('The Smart Way to Insure', 'ahn-custom-elementor-widgets-pack'),
        ]);

        $this->add_control('title', [
            'label' => __('Title', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::TEXTAREA,
            'default' => __('How Rental Car Insurance<br /><em>Actually Works.</em>', 'ahn-custom-elementor-widgets-pack'),
            'description' => __('Use &lt;br /&gt; for line breaks and &lt;em&gt; for highlighted text.', 'ahn-custom-elementor-widgets-pack'),
        ]);

        $this->add_control('subtitle', [
            'label' => __('Subtitle', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::TEXTAREA,
            'default' => __('Skip the high-pressure pitch at the counter. Get full protection in minutes and save up to 60% compared to rental agency prices.', 'ahn-custom-elementor-widgets-pack'),
        ]);

        $this->add_control('hr_1', ['type' => Controls_Manager::DIVIDER]);

        $this->add_control('btn1_text', [
            'label' => __('Button 1 Text', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::TEXT,
            'default' => __('Get a Quote in 90s', 'ahn-custom-elementor-widgets-pack'),
        ]);

        $this->add_control('btn1_link', [
            'label' => __('Button 1 Link', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::URL,
            'default' => ['url' => '#'],
        ]);

        $this->add_control('hr_2', ['type' => Controls_Manager::DIVIDER]);

        $this->add_control('btn2_text', [
            'label' => __('Button 2 Text', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::TEXT,
            'default' => __('See the Process', 'ahn-custom-elementor-widgets-pack'),
        ]);

        $this->add_control('btn2_link', [
            'label' => __('Button 2 Link', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::URL,
            'default' => ['url' => '#'],
        ]);

        $this->end_controls_section();

        // --- STYLE SECTION - GENERAL ---
        $this->start_controls_section('section_style_general', [
            'label' => __('General Style', 'ahn-custom-elementor-widgets-pack'),
            'tab' => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_responsive_control('align', [
            'label' => __('Alignment', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::CHOOSE,
            'options' => [
                'left' => ['title' => __('Left', 'ahn-custom-elementor-widgets-pack'), 'icon' => 'eicon-text-align-left'],
                'center' => ['title' => __('Center', 'ahn-custom-elementor-widgets-pack'), 'icon' => 'eicon-text-align-center'],
                'right' => ['title' => __('Right', 'ahn-custom-elementor-widgets-pack'), 'icon' => 'eicon-text-align-right'],
            ],
            'default' => 'center',
            'selectors' => [
                '{{WRAPPER}} .ahn-hero-inner' => 'text-align: {{VALUE}};',
                '{{WRAPPER}} .btns' => 'justify-content: {{VALUE}} === "center" ? "center" : ({{VALUE}} === "right" ? "flex-end" : "flex-start");',
            ],
        ]);

        $this->add_responsive_control('padding', [
            'label' => __('Padding', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', 'em', '%'],
            'default' => ['top' => 100, 'bottom' => 140, 'left' => 0, 'right' => 0, 'unit' => 'px', 'isLinked' => false],
            'selectors' => ['{{WRAPPER}} .ahn-hero' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'],
        ]);

        $this->add_responsive_control('content_max_width', [
            'label' => __('Content Max Width', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::SLIDER,
            'size_units' => ['px', '%'],
            'range' => ['px' => ['min' => 200, 'max' => 1200]],
            'default' => ['unit' => 'px', 'size' => 800],
            'selectors' => ['{{WRAPPER}} .ahn-hero-inner' => 'max-width: {{SIZE}}{{UNIT}};'],
        ]);

        $this->end_controls_section();

        // --- STYLE SECTION - BACKGROUND ---
        $this->start_controls_section('section_style_bg', [
            'label' => __('Background & Effects', 'ahn-custom-elementor-widgets-pack'),
            'tab' => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_group_control(Group_Control_Background::get_type(), [
            'name' => 'section_bg',
            'label' => __('Section Background', 'ahn-custom-elementor-widgets-pack'),
            'types' => ['classic', 'gradient'],
            'selector' => '{{WRAPPER}} .ahn-hero',
        ]);

        $this->add_control('show_grid', [
            'label' => __('Show Grid Pattern', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::SWITCHER,
            'label_on' => __('Show', 'ahn-custom-elementor-widgets-pack'),
            'label_off' => __('Hide', 'ahn-custom-elementor-widgets-pack'),
            'return_value' => 'yes',
            'default' => 'yes',
        ]);

        $this->add_control('grid_color', [
            'label' => __('Grid Color', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'default' => 'rgba(255, 255, 255, 0.05)',
            'selectors' => [
                '{{WRAPPER}} .ahn-hero-bg::after' => 'background-image: linear-gradient({{VALUE}} 1px, transparent 1px), linear-gradient(90deg, {{VALUE}} 1px, transparent 1px);',
            ],
            'condition' => ['show_grid' => 'yes'],
        ]);

        $this->add_control('grid_size', [
            'label' => __('Grid Size', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::SLIDER,
            'size_units' => ['px'],
            'range' => [
                'px' => [
                    'min' => 10,
                    'max' => 200,
                ],
            ],
            'default' => [
                'size' => 56,
            ],
            'selectors' => [
                '{{WRAPPER}} .ahn-hero-bg::after' => 'background-size: {{SIZE}}{{UNIT}} {{SIZE}}{{UNIT}};',
            ],
            'condition' => ['show_grid' => 'yes'],
        ]);

        $this->add_control('grid_opacity', [
            'label' => __('Grid Opacity', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::SLIDER,
            'range' => [
                'px' => [
                    'min' => 0,
                    'max' => 1,
                    'step' => 0.1,
                ],
            ],
            'default' => [
                'size' => 0.6,
            ],
            'selectors' => [
                '{{WRAPPER}} .ahn-hero-bg::after' => 'opacity: {{SIZE}};',
            ],
            'condition' => ['show_grid' => 'yes'],
        ]);

        $this->add_control('show_glow', [
            'label' => __('Show Glow Effect', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::SWITCHER,
            'label_on' => __('Show', 'ahn-custom-elementor-widgets-pack'),
            'label_off' => __('Hide', 'ahn-custom-elementor-widgets-pack'),
            'return_value' => 'yes',
            'default' => 'yes',
        ]);

        $this->add_control('glow_color', [
            'label' => __('Glow Color', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'default' => 'rgba(47, 128, 237, 0.3)',
            'selectors' => ['{{WRAPPER}} .ahn-hero-glow' => 'background: radial-gradient(circle, {{VALUE}} 0%, rgba(47, 128, 237, 0) 70%);'],
            'condition' => ['show_glow' => 'yes'],
        ]);

        $this->end_controls_section();

        // --- STYLE SECTION - EYEBROW ---
        $this->start_controls_section('section_style_eyebrow', [
            'label' => __('Eyebrow', 'ahn-custom-elementor-widgets-pack'),
            'tab' => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'eyebrow_typography',
            'selector' => '{{WRAPPER}} .eyebrow',
        ]);

        $this->add_control('eyebrow_color', [
            'label' => __('Text Color', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'default' => 'rgba(255, 255, 255, 0.88)',
            'selectors' => ['{{WRAPPER}} .eyebrow' => 'color: {{VALUE}};'],
        ]);

        $this->add_control('eyebrow_bg', [
            'label' => __('Background Color', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'default' => 'rgba(255, 255, 255, 0.08)',
            'selectors' => ['{{WRAPPER}} .eyebrow' => 'background: {{VALUE}};'],
        ]);

        $this->add_group_control(Group_Control_Border::get_type(), [
            'name' => 'eyebrow_border',
            'selector' => '{{WRAPPER}} .eyebrow',
        ]);

        $this->add_control('eyebrow_blur', [
            'label' => __('Blur (Backdrop Filter)', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::SLIDER,
            'range' => ['px' => ['min' => 0, 'max' => 20]],
            'default' => ['size' => 8],
            'selectors' => ['{{WRAPPER}} .eyebrow' => 'backdrop-filter: blur({{SIZE}}px); -webkit-backdrop-filter: blur({{SIZE}}px);'],
        ]);

        $this->end_controls_section();

        // --- STYLE SECTION - TITLE ---
        $this->start_controls_section('section_style_title', [
            'label' => __('Title', 'ahn-custom-elementor-widgets-pack'),
            'tab' => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'title_typography',
            'selector' => '{{WRAPPER}} .ahn-hero h1',
        ]);

        $this->add_control('title_color', [
            'label' => __('Text Color', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'default' => '#fff',
            'selectors' => ['{{WRAPPER}} .ahn-hero h1' => 'color: {{VALUE}};'],
        ]);

        $this->add_control('highlight_color', [
            'label' => __('Highlight (em) Gradient Start', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'default' => '#fff',
            'selectors' => ['{{WRAPPER}} .ahn-hero h1 em' => 'background-image: linear-gradient(120deg, {{VALUE}} 0%, #9cc4fa 50%, #5aa0f5 100%);'],
        ]);

        $this->add_control('highlight_color_end', [
            'label' => __('Highlight (em) Gradient End', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'default' => '#5aa0f5',
            'selectors' => ['{{WRAPPER}} .ahn-hero h1 em' => 'background-image: linear-gradient(120deg, #fff 0%, #9cc4fa 50%, {{VALUE}} 100%);'],
        ]);

        $this->end_controls_section();

        // --- STYLE SECTION - SUBTITLE ---
        $this->start_controls_section('section_style_subtitle', [
            'label' => __('Subtitle', 'ahn-custom-elementor-widgets-pack'),
            'tab' => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'subtitle_typography',
            'selector' => '{{WRAPPER}} .hero-sub',
        ]);

        $this->add_control('subtitle_color', [
            'label' => __('Text Color', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'default' => 'rgba(255, 255, 255, 0.78)',
            'selectors' => ['{{WRAPPER}} .hero-sub' => 'color: {{VALUE}};'],
        ]);

        $this->end_controls_section();

        // --- STYLE SECTION - BUTTONS ---
        $this->start_controls_section('section_style_buttons', [
            'label' => __('Buttons', 'ahn-custom-elementor-widgets-pack'),
            'tab' => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_control('btn1_heading', [
            'label' => __('Button 1 Style', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::HEADING,
        ]);

        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'btn1_typography',
            'selector' => '{{WRAPPER}} .btn-1',
        ]);

        $this->add_control('btn1_bg', [
            'label' => __('Background Color', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'default' => '#2f80ed',
            'selectors' => ['{{WRAPPER}} .btn-1' => 'background: {{VALUE}};'],
        ]);

        $this->add_control('btn1_color', [
            'label' => __('Text Color', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'default' => '#fff',
            'selectors' => ['{{WRAPPER}} .btn-1' => 'color: {{VALUE}};'],
        ]);

        $this->add_group_control(Group_Control_Border::get_type(), [
            'name' => 'btn1_border',
            'selector' => '{{WRAPPER}} .btn-1',
        ]);

        $this->add_control('btn1_radius', [
            'label' => __('Border Radius', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', '%'],
            'selectors' => ['{{WRAPPER}} .btn-1' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'],
        ]);

        $this->add_group_control(Group_Control_Box_Shadow::get_type(), [
            'name' => 'btn1_shadow',
            'selector' => '{{WRAPPER}} .btn-1',
        ]);

        $this->add_control('hr_btn', ['type' => Controls_Manager::DIVIDER]);

        $this->add_control('btn2_heading', [
            'label' => __('Button 2 Style', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::HEADING,
        ]);

        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'btn2_typography',
            'selector' => '{{WRAPPER}} .btn-2',
        ]);

        $this->add_control('btn2_bg', [
            'label' => __('Background Color', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'default' => 'transparent',
            'selectors' => ['{{WRAPPER}} .btn-2' => 'background: {{VALUE}};'],
        ]);

        $this->add_control('btn2_color', [
            'label' => __('Text Color', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'default' => '#fff',
            'selectors' => ['{{WRAPPER}} .btn-2' => 'color: {{VALUE}};'],
        ]);

        $this->add_group_control(Group_Control_Border::get_type(), [
            'name' => 'btn2_border',
            'selector' => '{{WRAPPER}} .btn-2',
        ]);

        $this->add_control('btn2_radius', [
            'label' => __('Border Radius', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', '%'],
            'selectors' => ['{{WRAPPER}} .btn-2' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'],
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $align = $settings['align'];
        $flex_align = 'center';
        if ($align === 'left') $flex_align = 'flex-start';
        if ($align === 'right') $flex_align = 'flex-end';
        ?>
        <style>
            {{WRAPPER}} .ahn-hero {
                position: relative;
                overflow: hidden;
                background: #0b1f3a;
                color: #fff;
            }
            {{WRAPPER}} .ahn-hero-bg {
                position: absolute;
                inset: 0;
                pointer-events: none;
            }
            {{WRAPPER}} .ahn-hero-bg::after {
                content: "";
                position: absolute;
                inset: 0;
                mask-image: radial-gradient(ellipse at center, black 30%, transparent 75%);
                -webkit-mask-image: radial-gradient(ellipse at center, black 30%, transparent 75%);
            }
            {{WRAPPER}} .ahn-hero-glow {
                position: absolute;
                pointer-events: none;
                width: 600px;
                height: 600px;
                border-radius: 50%;
                top: -150px;
                right: -100px;
                filter: blur(40px);
            }
            {{WRAPPER}} .ahn-hero-inner {
                position: relative;
                margin: 0 auto;
            }
            {{WRAPPER}} .eyebrow {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                padding: 7px 13px;
                border-radius: 999px;
                font-size: 12px;
                font-weight: 500;
                letter-spacing: 0.01em;
                margin-bottom: 24px;
                border: 1px solid rgba(255, 255, 255, 0.16);
            }
            {{WRAPPER}} .ahn-hero h1 {
                font-size: 64px;
                line-height: 1.02;
                margin: 0 0 24px;
                letter-spacing: -0.035em;
                font-weight: 800;
                font-family: "Inter Tight", sans-serif;
            }
            {{WRAPPER}} .ahn-hero h1 em {
                font-style: normal;
                -webkit-background-clip: text;
                background-clip: text;
                -webkit-text-fill-color: transparent;
            }
            {{WRAPPER}} .hero-sub {
                font-size: 19px;
                line-height: 1.6;
                margin-bottom: 40px;
            }
            {{WRAPPER}} .btns {
                display: flex;
                gap: 16px;
                justify-content: <?php echo $flex_align; ?>;
            }
            {{WRAPPER}} .btn-banner {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 8px;
                padding: 16px 24px;
                border-radius: 14px;
                font-weight: 600;
                font-size: 15px;
                transition: all 0.2s ease;
                white-space: nowrap;
                text-decoration: none;
                font-family: "Inter", sans-serif;
            }
            {{WRAPPER}} .btn-banner:hover {
                transform: translateY(-2px);
            }
            @media (max-width: 1024px) {
                {{WRAPPER}} .ahn-hero h1 { font-size: 48px; }
            }
            @media (max-width: 640px) {
                {{WRAPPER}} .ahn-hero h1 { font-size: 38px; }
                {{WRAPPER}} .btns { flex-direction: column; align-items: stretch; }
            }
        </style>

        <section class="ahn-hero">
            <div class="ahn-hero-bg" aria-hidden="true"></div>
            <?php if ('yes' === $settings['show_glow']) : ?>
                <div class="ahn-hero-glow" aria-hidden="true"></div>
            <?php endif; ?>
            
            <div class="container ahn-hero-inner">
                <?php if (!empty($settings['eyebrow'])) : ?>
                    <span class="eyebrow"><?php echo esc_html($settings['eyebrow']); ?></span>
                <?php endif; ?>

                <?php if (!empty($settings['title'])) : ?>
                    <h1><?php echo wp_kses_post($settings['title']); ?></h1>
                <?php endif; ?>
                
                <?php if (!empty($settings['subtitle'])) : ?>
                    <p class="hero-sub"><?php echo wp_kses_post($settings['subtitle']); ?></p>
                <?php endif; ?>

                <div class="btns">
                    <?php if (!empty($settings['btn1_text'])) : ?>
                        <a class="btn-banner btn-1" href="<?php echo esc_url($settings['btn1_link']['url']); ?>">
                            <?php echo esc_html($settings['btn1_text']); ?>
                        </a>
                    <?php endif; ?>

                    <?php if (!empty($settings['btn2_text'])) : ?>
                        <a class="btn-banner btn-2" href="<?php echo esc_url($settings['btn2_link']['url']); ?>">
                            <?php echo esc_html($settings['btn2_text']); ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </section>
        <?php
    }
}
