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

class Ahn_Custom_Button_Widget extends Widget_Base {
    public function get_name() {
        return 'ahn_button';
    }

    public function get_title() {
        return __('Button', 'ahn-custom-elementor-widgets-pack');
    }

    public function get_icon() {
        return 'eicon-button';
    }

    public function get_categories() {
        return ['ahn-custom'];
    }

    public function get_keywords() {
        return ['button', 'cta', 'call to action', 'link', 'minimal', 'glass'];
    }

    public function get_style_depends() {
        return ['ahn-custom-elementor-widgets-pack'];
    }

    protected function register_controls() {
        $this->start_controls_section('content', [ 'label' => __('Content', 'ahn-custom-elementor-widgets-pack') ]);

        $this->add_control('text', [
            'label' => __('Button Text', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::TEXT,
            'default' => __('Explore Now', 'ahn-custom-elementor-widgets-pack'),
        ]);

        $this->add_control('link', [
            'label' => __('Link', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::URL,
            'default' => [ 'url' => '#' ],
        ]);

        $this->add_control('button_type', [
            'label' => __('Style Preset', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::SELECT,
            'options' => [
                'primary' => __('Primary (Solid)', 'ahn-custom-elementor-widgets-pack'),
                'outline' => __('Outline', 'ahn-custom-elementor-widgets-pack'),
                'on-dark-outline' => __('On Dark Outline', 'ahn-custom-elementor-widgets-pack'),
                'ghost' => __('Ghost (Minimal)', 'ahn-custom-elementor-widgets-pack'),
                'glass' => __('Glassmorphism', 'ahn-custom-elementor-widgets-pack'),
                'gradient' => __('Gradient', 'ahn-custom-elementor-widgets-pack'),
            ],
            'default' => 'primary',
        ]);

        $this->add_control('size', [
            'label' => __('Size', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::SELECT,
            'options' => [
                'sm' => __('Small', 'ahn-custom-elementor-widgets-pack'),
                'md' => __('Medium', 'ahn-custom-elementor-widgets-pack'),
                'lg' => __('Large', 'ahn-custom-elementor-widgets-pack'),
                'xl' => __('Extra Large', 'ahn-custom-elementor-widgets-pack'),
            ],
            'default' => 'md',
        ]);

        $this->add_control('icon', [
            'label' => __('Icon', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::ICONS,
        ]);

        $this->add_control('icon_position', [
            'label' => __('Icon Position', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::SELECT,
            'options' => [
                'left' => __('Left', 'ahn-custom-elementor-widgets-pack'),
                'right' => __('Right', 'ahn-custom-elementor-widgets-pack'),
            ],
            'default' => 'right',
            'condition' => [ 'icon[value]!' => '' ],
        ]);

        $this->add_responsive_control('align', [
            'label' => __('Alignment', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::CHOOSE,
            'options' => [
                'left' => [ 'title' => __('Left', 'ahn-custom-elementor-widgets-pack'), 'icon' => 'eicon-text-align-left' ],
                'center' => [ 'title' => __('Center', 'ahn-custom-elementor-widgets-pack'), 'icon' => 'eicon-text-align-center' ],
                'right' => [ 'title' => __('Right', 'ahn-custom-elementor-widgets-pack'), 'icon' => 'eicon-text-align-right' ],
                'justify' => [ 'title' => __('Justified', 'ahn-custom-elementor-widgets-pack'), 'icon' => 'eicon-text-align-justify' ],
            ],
            'default' => 'left',
            'selectors' => [ '{{WRAPPER}}' => 'text-align: {{VALUE}};' ],
        ]);

        $this->end_controls_section();

        // STYLE TAB
        $this->start_controls_section('style_general', [ 'label' => __('General Style', 'ahn-custom-elementor-widgets-pack'), 'tab' => Controls_Manager::TAB_STYLE ]);

        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'typography',
            'selector' => '{{WRAPPER}} .btn-v2',
        ]);

        $this->start_controls_tabs('tabs_button_style');

        $this->start_controls_tab('tab_button_normal', [ 'label' => __('Normal', 'ahn-custom-elementor-widgets-pack') ]);

        $this->add_control('btn_color', [
            'label' => __('Text Color', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'selectors' => [ '{{WRAPPER}} .btn-v2' => 'color: {{VALUE}};' ],
        ]);

        $this->add_group_control(Group_Control_Background::get_type(), [
            'name' => 'btn_background',
            'label' => __('Background', 'ahn-custom-elementor-widgets-pack'),
            'selector' => '{{WRAPPER}} .btn-v2',
        ]);

        $this->add_group_control(Group_Control_Box_Shadow::get_type(), [
            'name' => 'btn_shadow',
            'selector' => '{{WRAPPER}} .btn-v2',
        ]);

        $this->end_controls_tab();

        $this->start_controls_tab('tab_button_hover', [ 'label' => __('Hover', 'ahn-custom-elementor-widgets-pack') ]);

        $this->add_control('btn_color_hover', [
            'label' => __('Text Color', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'selectors' => [ '{{WRAPPER}} .btn-v2:hover' => 'color: {{VALUE}};' ],
        ]);

        $this->add_group_control(Group_Control_Background::get_type(), [
            'name' => 'btn_background_hover',
            'label' => __('Background', 'ahn-custom-elementor-widgets-pack'),
            'selector' => '{{WRAPPER}} .btn-v2:hover',
        ]);

        $this->add_group_control(Group_Control_Box_Shadow::get_type(), [
            'name' => 'btn_shadow_hover',
            'selector' => '{{WRAPPER}} .btn-v2:hover',
        ]);

        $this->add_control('hover_transition', [
            'label' => __('Hover Animation', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::SELECT,
            'options' => [
                'none' => __('None', 'ahn-custom-elementor-widgets-pack'),
                'lift' => __('Lift Up', 'ahn-custom-elementor-widgets-pack'),
                'scale' => __('Scale Up', 'ahn-custom-elementor-widgets-pack'),
                'glow' => __('Glow', 'ahn-custom-elementor-widgets-pack'),
            ],
            'default' => 'lift',
        ]);

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_group_control(Group_Control_Border::get_type(), [
            'name' => 'border',
            'selector' => '{{WRAPPER}} .btn-v2',
            'separator' => 'before',
        ]);

        $this->add_responsive_control('border_radius', [
            'label' => __('Border Radius', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', '%'],
            'selectors' => [ '{{WRAPPER}} .btn-v2' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
        ]);

        $this->add_responsive_control('btn_padding', [
            'label' => __('Padding', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', 'em'],
            'selectors' => [ '{{WRAPPER}} .btn-v2' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        
        $classes = [
            'btn-v2',
            'btn-' . $settings['button_type'],
            'btn-' . $settings['size'],
            'hover-' . $settings['hover_transition'],
        ];

        $this->add_render_attribute('button', [
            'class' => $classes,
            'href' => esc_url($settings['link']['url']),
        ]);

        if ($settings['link']['is_external']) {
            $this->add_render_attribute('button', 'target', '_blank');
        }

        if ($settings['link']['nofollow']) {
            $this->add_render_attribute('button', 'rel', 'nofollow');
        }

        $icon_html = '';
        if (!empty($settings['icon']['value'])) {
            ob_start();
            \Elementor\Icons_Manager::render_icon($settings['icon'], ['aria-hidden' => 'true', 'class' => 'btn-icon']);
            $icon_html = ob_get_clean();
        }

        ?>
        <style>
            {{WRAPPER}} .btn-v2 {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 8px;
                font-weight: 600;
                transition: all 0.25s cubic-bezier(0.2, 0.8, 0.2, 1);
                text-decoration: none;
                cursor: pointer;
                white-space: nowrap;
                position: relative;
                overflow: hidden;
            }
            {{WRAPPER}} .btn-primary { background: #2f80ed; color: #fff; border-radius: 12px; box-shadow: 0 6px 18px rgba(47, 128, 237, 0.3); }
            {{WRAPPER}} .btn-primary:hover { background: #1f6fe0; }
            
            {{WRAPPER}} .btn-outline { background: transparent; border: 1px solid #e5eaf2; color: #0b1f3a; border-radius: 12px; }
            {{WRAPPER}} .btn-outline:hover { border-color: #0b1f3a; }
            
            {{WRAPPER}} .btn-glass { 
                background: rgba(255, 255, 255, 0.1); 
                backdrop-filter: blur(12px) saturate(180%); 
                -webkit-backdrop-filter: blur(12px) saturate(180%);
                border: 1px solid rgba(255, 255, 255, 0.2);
                color: #fff;
                border-radius: 14px;
            }
            {{WRAPPER}} .btn-glass:hover { background: rgba(255, 255, 255, 0.18); border-color: rgba(255, 255, 255, 0.3); }
            
            {{WRAPPER}} .btn-sm { padding: 10px 18px; font-size: 13px; }
            {{WRAPPER}} .btn-md { padding: 14px 24px; font-size: 14.5px; }
            {{WRAPPER}} .btn-lg { padding: 18px 32px; font-size: 16px; }
            {{WRAPPER}} .btn-xl { padding: 22px 42px; font-size: 18px; font-family: "Inter Tight", sans-serif; font-weight: 700; }
            
            {{WRAPPER}} .hover-lift:hover { transform: translateY(-3px); }
            {{WRAPPER}} .hover-scale:hover { transform: scale(1.05); }
            {{WRAPPER}} .hover-glow:hover { box-shadow: 0 0 20px rgba(47, 128, 237, 0.5); }
            
            {{WRAPPER}} .btn-icon svg { width: 1.2em; height: 1.2em; fill: currentColor; }
        </style>

        <a <?php echo $this->get_render_attribute_string('button'); ?>>
            <?php if ($settings['icon_position'] === 'left') echo $icon_html; ?>
            <span><?php echo esc_html($settings['text']); ?></span>
            <?php if ($settings['icon_position'] === 'right') echo $icon_html; ?>
        </a>
        <?php
    }
}
