<?php
if (!defined('ABSPATH')) {
    exit;
}

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use Elementor\Widget_Base;

class Ahn_Custom_Title_Widget extends Widget_Base {
    public function get_name() {
        return 'ahn_title';
    }

    public function get_title() {
        return __('Headline & Title', 'ahn-custom-elementor-widgets-pack');
    }

    public function get_icon() {
        return 'eicon-t-letter';
    }

    public function get_categories() {
        return ['ahn-custom'];
    }

    public function get_keywords() {
        return ['title', 'heading', 'hero', 'eyebrow', 'gradient', 'highlight'];
    }

    public function get_style_depends() {
        return ['ahn-custom-elementor-widgets-pack'];
    }

    protected function register_controls() {
        $this->start_controls_section('section_content', [ 'label' => __('Content', 'ahn-custom-elementor-widgets-pack') ]);

        $this->add_control('preset', [
            'label' => __('Style Preset', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::SELECT,
            'options' => [
                'hero' => __('Hero Headline (Large)', 'ahn-custom-elementor-widgets-pack'),
                'section' => __('Section Title (Standard)', 'ahn-custom-elementor-widgets-pack'),
                'badge' => __('Badge / Eyebrow Only', 'ahn-custom-elementor-widgets-pack'),
                'modern' => __('Modern Split Style', 'ahn-custom-elementor-widgets-pack'),
            ],
            'default' => 'section',
        ]);

        $this->add_control('eyebrow_text', [
            'label' => __('Eyebrow (Top Label)', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::TEXT,
            'default' => __('The Smart Way to Insure', 'ahn-custom-elementor-widgets-pack'),
        ]);

        $this->add_control('title', [
            'label' => __('Main Title', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::TEXTAREA,
            'default' => __('Rental car insurance,<br /><em>without the fine print.</em>', 'ahn-custom-elementor-widgets-pack'),
            'description' => __('Use &lt;br /&gt; for breaks and &lt;em&gt; for gradient/highlight text.', 'ahn-custom-elementor-widgets-pack'),
        ]);

        $this->add_control('title_tag', [
            'label' => __('HTML Tag', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::SELECT,
            'options' => [
                'h1' => 'H1',
                'h2' => 'H2',
                'h3' => 'H3',
                'h4' => 'H4',
                'h5' => 'H5',
                'h6' => 'H6',
                'p' => 'P',
                'div' => 'Div',
            ],
            'default' => 'h2',
        ]);

        $this->add_control('subtitle', [
            'label' => __('Description / Subtitle', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::WYSIWYG,
            'default' => __('Trusted by licensed rental car companies across the United States. Skip the upsell at the counter.', 'ahn-custom-elementor-widgets-pack'),
        ]);

        $this->add_responsive_control('align', [
            'label' => __('Alignment', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::CHOOSE,
            'options' => [
                'left' => [ 'title' => __('Left', 'ahn-custom-elementor-widgets-pack'), 'icon' => 'eicon-text-align-left' ],
                'center' => [ 'title' => __('Center', 'ahn-custom-elementor-widgets-pack'), 'icon' => 'eicon-text-align-center' ],
                'right' => [ 'title' => __('Right', 'ahn-custom-elementor-widgets-pack'), 'icon' => 'eicon-text-align-right' ],
            ],
            'default' => 'center',
            'selectors' => [ '{{WRAPPER}} .ahn-title-wrap' => 'text-align: {{VALUE}};' ],
        ]);

        $this->end_controls_section();

        // STYLE TAB
        $this->start_controls_section('style_eyebrow', [ 'label' => __('Eyebrow Style', 'ahn-custom-elementor-widgets-pack'), 'tab' => Controls_Manager::TAB_STYLE ]);

        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'eyebrow_typography',
            'selector' => '{{WRAPPER}} .ahn-eyebrow',
        ]);

        $this->add_control('eyebrow_color', [
            'label' => __('Color', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'default' => '#2f80ed',
            'selectors' => [ '{{WRAPPER}} .ahn-eyebrow' => 'color: {{VALUE}};' ],
        ]);

        $this->add_control('eyebrow_bg', [
            'label' => __('Background', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'default' => 'rgba(47, 128, 237, 0.1)',
            'selectors' => [ '{{WRAPPER}} .ahn-eyebrow' => 'background: {{VALUE}};' ],
        ]);

        $this->end_controls_section();

        $this->start_controls_section('style_title', [ 'label' => __('Title Style', 'ahn-custom-elementor-widgets-pack'), 'tab' => Controls_Manager::TAB_STYLE ]);

        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'title_typography',
            'selector' => '{{WRAPPER}} .ahn-main-title',
        ]);

        $this->add_control('title_color', [
            'label' => __('Color', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'default' => '#0b1f3a',
            'selectors' => [ '{{WRAPPER}} .ahn-main-title' => 'color: {{VALUE}};' ],
        ]);

        $this->add_control('gradient_start', [
            'label' => __('Highlight Gradient Start', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'default' => '#2f80ed',
            'selectors' => [ '{{WRAPPER}} .ahn-main-title em' => 'background-image: linear-gradient(120deg, {{VALUE}} 0%, {{gradient_end.VALUE}} 100%);' ],
        ]);

        $this->add_control('gradient_end', [
            'label' => __('Highlight Gradient End', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'default' => '#1f6fe0',
            'selectors' => [ '{{WRAPPER}} .ahn-main-title em' => 'background-image: linear-gradient(120deg, {{gradient_start.VALUE}} 0%, {{VALUE}} 100%);' ],
        ]);

        $this->end_controls_section();

        $this->start_controls_section('style_subtitle', [ 'label' => __('Description Style', 'ahn-custom-elementor-widgets-pack'), 'tab' => Controls_Manager::TAB_STYLE ]);

        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'sub_typography',
            'selector' => '{{WRAPPER}} .ahn-subtitle',
        ]);

        $this->add_control('sub_color', [
            'label' => __('Color', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'default' => '#3c4a63',
            'selectors' => [ '{{WRAPPER}} .ahn-subtitle' => 'color: {{VALUE}};' ],
        ]);

        $this->add_responsive_control('sub_max_width', [
            'label' => __('Max Width', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::SLIDER,
            'size_units' => ['px', '%'],
            'range' => [ 'px' => [ 'min' => 200, 'max' => 1200 ] ],
            'selectors' => [ '{{WRAPPER}} .ahn-subtitle' => 'max-width: {{SIZE}}{{UNIT}}; margin-left: auto; margin-right: auto;' ],
            'condition' => [ 'align' => 'center' ],
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $tag = $settings['title_tag'];
        
        ?>
        <style>
            {{WRAPPER}} .ahn-title-wrap { position: relative; }
            {{WRAPPER}} .ahn-eyebrow {
                display: inline-flex;
                padding: 6px 14px;
                border-radius: 100px;
                font-size: 12px;
                font-weight: 700;
                letter-spacing: 0.12em;
                text-transform: uppercase;
                margin-bottom: 16px;
                background: rgba(47, 128, 237, 0.1);
                color: #2f80ed;
                border: 1px solid rgba(47, 128, 237, 0.2);
            }
            {{WRAPPER}} .ahn-main-title {
                font-family: "Inter Tight", sans-serif;
                font-weight: 800;
                line-height: 1.1;
                letter-spacing: -0.03em;
                margin: 0 0 16px;
                color: #0b1f3a;
            }
            {{WRAPPER}} .preset-hero .ahn-main-title { font-size: clamp(38px, 6vw, 64px); }
            {{WRAPPER}} .preset-section .ahn-main-title { font-size: clamp(28px, 4vw, 42px); }
            
            {{WRAPPER}} .ahn-main-title em {
                font-style: normal;
                background-image: linear-gradient(120deg, #2f80ed 0%, #1f6fe0 100%);
                -webkit-background-clip: text;
                background-clip: text;
                -webkit-text-fill-color: transparent;
            }
            {{WRAPPER}} .ahn-subtitle {
                font-size: 16px;
                line-height: 1.7;
                color: #3c4a63;
                margin: 0;
            }
            {{WRAPPER}} .ahn-subtitle p { margin: 0; }
        </style>

        <div class="ahn-title-wrap preset-<?php echo esc_attr($settings['preset']); ?>">
            <?php if (!empty($settings['eyebrow_text'])) : ?>
                <span class="ahn-eyebrow"><?php echo esc_html($settings['eyebrow_text']); ?></span>
            <?php endif; ?>

            <?php if (!empty($settings['title'])) : ?>
                <<?php echo esc_html($tag); ?> class="ahn-main-title">
                    <?php echo wp_kses_post($settings['title']); ?>
                </<?php echo esc_html($tag); ?>>
            <?php endif; ?>

            <?php if (!empty($settings['subtitle'])) : ?>
                <div class="ahn-subtitle">
                    <?php echo wp_kses_post($settings['subtitle']); ?>
                </div>
            <?php endif; ?>
        </div>
        <?php
    }
}
