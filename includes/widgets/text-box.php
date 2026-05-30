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

class Ahn_Custom_Text_Box_Widget extends Widget_Base {
    public function get_name() {
        return 'ahn_text_box';
    }

    public function get_title() {
        return __('Premium Text Box', 'ahn-custom-elementor-widgets-pack');
    }

    public function get_icon() {
        return 'eicon-text-area';
    }

    public function get_categories() {
        return ['ahn-custom'];
    }

    public function get_style_depends() {
        return ['ahn-custom-elementor-widgets-pack'];
    }

    protected function register_controls() {
        $this->start_controls_section('content', [ 'label' => __('Content', 'ahn-custom-elementor-widgets-pack') ]);

        $this->add_control('title', [
            'label' => __('Title', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::TEXT,
            'default' => __('Reliable Coverage', 'ahn-custom-elementor-widgets-pack'),
        ]);

        $this->add_control('description', [
            'label' => __('Description', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::WYSIWYG,
            'default' => __('A+ rated underwriters and transparent terms that mirror counter protection.', 'ahn-custom-elementor-widgets-pack'),
        ]);

        $this->add_control('footer_text', [
            'label' => __('Footer / Small Print', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::TEXT,
            'default' => '',
        ]);

        $this->add_control('style_preset', [
            'label' => __('Style Preset', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::SELECT,
            'options' => [
                'classic' => __('Standard Card', 'ahn-custom-elementor-widgets-pack'),
                'glass' => __('Glassmorphism', 'ahn-custom-elementor-widgets-pack'),
                'minimal' => __('Minimal Line', 'ahn-custom-elementor-widgets-pack'),
            ],
            'default' => 'classic',
        ]);

        $this->end_controls_section();

        // STYLE TAB
        $this->start_controls_section('style_box', [ 'label' => __('Box Style', 'ahn-custom-elementor-widgets-pack'), 'tab' => Controls_Manager::TAB_STYLE ]);

        $this->add_group_control(Group_Control_Background::get_type(), [
            'name' => 'background',
            'selector' => '{{WRAPPER}} .ahn-text-card',
        ]);

        $this->add_group_control(Group_Control_Border::get_type(), [
            'name' => 'border',
            'selector' => '{{WRAPPER}} .ahn-text-card',
        ]);

        $this->add_group_control(Group_Control_Box_Shadow::get_type(), [
            'name' => 'shadow',
            'selector' => '{{WRAPPER}} .ahn-text-card',
        ]);

        $this->add_responsive_control('padding', [
            'label' => __('Padding', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::DIMENSIONS,
            'default' => [ 'top' => '32', 'right' => '32', 'bottom' => '32', 'left' => '32', 'unit' => 'px' ],
            'selectors' => [ '{{WRAPPER}} .ahn-text-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
        ]);

        $this->add_control('glass_blur', [
            'label' => __('Glass Blur Intensity', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::SLIDER,
            'range' => [ 'px' => [ 'min' => 0, 'max' => 40 ] ],
            'default' => [ 'size' => 12 ],
            'selectors' => [ '{{WRAPPER}} .ahn-text-card.preset-glass' => 'backdrop-filter: blur({{SIZE}}px); -webkit-backdrop-filter: blur({{SIZE}}px);' ],
            'condition' => [ 'style_preset' => 'glass' ],
        ]);

        $this->end_controls_section();

        $this->start_controls_section('style_typography', [ 'label' => __('Typography', 'ahn-custom-elementor-widgets-pack'), 'tab' => Controls_Manager::TAB_STYLE ]);

        $this->add_control('title_head', [ 'label' => __('Title', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::HEADING ]);
        $this->add_group_control(Group_Control_Typography::get_type(), [ 'name' => 'title_typo', 'selector' => '{{WRAPPER}} .ahn-text-card h3' ]);
        $this->add_control('title_color', [ 'label' => __('Color', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .ahn-text-card h3' => 'color: {{VALUE}};' ] ]);

        $this->add_control('desc_head', [ 'label' => __('Description', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::HEADING, 'separator' => 'before' ]);
        $this->add_group_control(Group_Control_Typography::get_type(), [ 'name' => 'desc_typo', 'selector' => '{{WRAPPER}} .ahn-text-card-body' ]);
        $this->add_control('desc_color', [ 'label' => __('Color', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .ahn-text-card-body' => 'color: {{VALUE}};' ] ]);

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $preset = $settings['style_preset'];
        
        ?>
        <style>
            {{WRAPPER}} .ahn-text-card { border-radius: 20px; transition: all 0.3s ease; }
            {{WRAPPER}} .preset-classic { background: #fff; border: 1px solid #e5eaf2; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
            {{WRAPPER}} .preset-classic:hover { transform: translateY(-3px); box-shadow: 0 12px 36px rgba(11, 31, 58, 0.08); }
            
            {{WRAPPER}} .preset-glass { 
                background: rgba(255, 255, 255, 0.1); 
                border: 1px solid rgba(255, 255, 255, 0.2); 
                color: #fff;
            }
            {{WRAPPER}} .preset-glass h3 { color: #fff !important; }
            {{WRAPPER}} .preset-glass .ahn-text-card-body { color: rgba(255, 255, 255, 0.8) !important; }
            
            {{WRAPPER}} .preset-minimal { border-left: 3px solid #2f80ed; padding-left: 24px !important; border-radius: 0; }
            
            {{WRAPPER}} .ahn-text-card h3 { 
                font-family: "Inter Tight", sans-serif; 
                font-weight: 700; 
                font-size: 20px; 
                margin: 0 0 12px; 
                color: #0b1f3a;
            }
            {{WRAPPER}} .ahn-text-card-body { font-size: 15px; line-height: 1.6; color: #3c4a63; }
            {{WRAPPER}} .ahn-text-card-footer { font-size: 12px; color: #6b7791; margin-top: 16px; font-weight: 500; }
        </style>

        <div class="ahn-text-card preset-<?php echo esc_attr($preset); ?>">
            <?php if (!empty($settings['title'])) : ?>
                <h3><?php echo esc_html($settings['title']); ?></h3>
            <?php endif; ?>

            <div class="ahn-text-card-body">
                <?php echo wp_kses_post($settings['description']); ?>
            </div>

            <?php if (!empty($settings['footer_text'])) : ?>
                <div class="ahn-text-card-footer">
                    <?php echo esc_html($settings['footer_text']); ?>
                </div>
            <?php endif; ?>
        </div>
        <?php
    }
}
