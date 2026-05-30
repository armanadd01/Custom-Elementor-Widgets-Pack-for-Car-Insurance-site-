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

class Ahn_Custom_CTA_Widget extends Widget_Base {
    public function get_name() {
        return 'ahn_cta';
    }

    public function get_title() {
        return __('Call to Action', 'ahn-custom-elementor-widgets-pack');
    }

    public function get_icon() {
        return 'eicon-call-to-action';
    }

    public function get_categories() {
        return ['ahn-custom'];
    }

    public function get_style_depends() {
        return ['ahn-custom-elementor-widgets-pack'];
    }

    protected function register_controls() {
        // --- CONTENT ---
        $this->start_controls_section('content', [ 'label' => __('Content', 'ahn-custom-elementor-widgets-pack') ]);

        $this->add_control('eyebrow', [ 'label' => __('Eyebrow Text', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::TEXT, 'default' => __('90 seconds · No credit card required', 'ahn-custom-elementor-widgets-pack') ]);
        $this->add_control('title', [ 'label' => __('Title', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::TEXTAREA, 'default' => __('Freedom to explore,<br />fully insured.', 'ahn-custom-elementor-widgets-pack') ]);
        $this->add_control('description', [ 'label' => __('Description', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::TEXTAREA, 'default' => __('Skip the counter line. Get protected in under two minutes.', 'ahn-custom-elementor-widgets-pack') ]);

        $this->add_control('btn1_text', [ 'label' => __('Primary Button', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::TEXT, 'default' => __('Get Started Now', 'ahn-custom-elementor-widgets-pack') ]);
        $this->add_control('btn1_link', [ 'label' => __('Primary Link', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::URL, 'default' => [ 'url' => '#' ] ]);

        $this->add_control('btn2_text', [ 'label' => __('Secondary Button', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::TEXT, 'default' => __('Talk to a Specialist', 'ahn-custom-elementor-widgets-pack') ]);
        $this->add_control('btn2_link', [ 'label' => __('Secondary Link', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::URL, 'default' => [ 'url' => '#' ] ]);

        $this->end_controls_section();

        // --- STYLE ---
        // 1. Box
        $this->start_controls_section('style_box', [ 'label' => __('Container Style', 'ahn-custom-elementor-widgets-pack'), 'tab' => Controls_Manager::TAB_STYLE ]);
        $this->add_group_control(Group_Control_Background::get_type(), [ 'name' => 'box_bg', 'selector' => '{{WRAPPER}} .ahn-cta-card' ]);
        $this->add_responsive_control('box_padding', [ 'label' => __('Padding', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::DIMENSIONS, 'default' => [ 'top' => '64', 'right' => '48', 'bottom' => '64', 'left' => '48', 'unit' => 'px' ], 'selectors' => [ '{{WRAPPER}} .ahn-cta-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ] ]);
        $this->add_responsive_control('box_radius', [ 'label' => __('Border Radius', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::DIMENSIONS, 'default' => [ 'top' => '24', 'right' => '24', 'bottom' => '24', 'left' => '24', 'unit' => 'px' ], 'selectors' => [ '{{WRAPPER}} .ahn-cta-card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ] ]);
        $this->end_controls_section();

        // 2. Buttons Style
        $this->start_controls_section('style_buttons', [ 'label' => __('Buttons Styling', 'ahn-custom-elementor-widgets-pack'), 'tab' => Controls_Manager::TAB_STYLE ]);
        
        $this->add_control('btn1_heading', [ 'label' => __('Primary Button', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::HEADING ]);
        $this->add_control('btn1_color', [ 'label' => __('Text Color', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .btn-primary' => 'color: {{VALUE}};' ] ]);
        $this->add_control('btn1_bg', [ 'label' => __('Background', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .btn-primary' => 'background-color: {{VALUE}};' ] ]);
        $this->add_group_control(Group_Control_Typography::get_type(), [ 'name' => 'btn1_typo', 'selector' => '{{WRAPPER}} .btn-primary' ]);

        $this->add_control('btn2_heading', [ 'label' => __('Secondary Button', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::HEADING, 'separator' => 'before' ]);
        $this->add_control('btn2_color', [ 'label' => __('Text Color', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .btn-outline' => 'color: {{VALUE}};' ] ]);
        $this->add_control('btn2_border_color', [ 'label' => __('Border Color', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .btn-outline' => 'border-color: {{VALUE}};' ] ]);
        $this->add_group_control(Group_Control_Typography::get_type(), [ 'name' => 'btn2_typo', 'selector' => '{{WRAPPER}} .btn-outline' ]);

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        ?>
        <style>
            {{WRAPPER}} .ahn-cta-card { 
                background: linear-gradient(135deg, #0b1f3a 0%, #1a4a8c 100%); 
                border-radius: 24px; text-align: center; color: #fff; padding: 64px 48px; position: relative; overflow: hidden;
            }
            {{WRAPPER}} .ahn-cta-card::before { content: ""; position: absolute; inset: 0; background: radial-gradient(circle at 20% 120%, rgba(47, 128, 237, 0.4), transparent 50%); pointer-events: none; }
            
            {{WRAPPER}} .ahn-cta-card .eyebrow { display: inline-flex; align-items: center; gap: 8px; font-size: 12px; font-weight: 600; letter-spacing: 0.08em; text-transform: uppercase; color: rgba(255,255,255,0.8); margin-bottom: 20px; }
            {{WRAPPER}} .ahn-cta-card .eyebrow::before { content: ""; width: 6px; height: 6px; border-radius: 50%; background: #39e08a; }
            
            {{WRAPPER}} .ahn-cta-card h2 { font-family: "Inter Tight", sans-serif; font-size: 42px; font-weight: 800; color: #fff; line-height: 1.1; margin: 0 0 16px; }
            {{WRAPPER}} .ahn-cta-card p { font-size: 18px; color: rgba(255,255,255,0.85); line-height: 1.6; max-width: 620px; margin: 0 auto 36px; }
            
            {{WRAPPER}} .cta-btns { display: flex; gap: 16px; justify-content: center; }
            {{WRAPPER}} .cta-btns .btn { 
                display: inline-flex; align-items: center; justify-content: center; padding: 16px 28px; border-radius: 14px; font-weight: 700; font-size: 15px; transition: all 0.3s ease; text-decoration: none;
            }
            {{WRAPPER}} .btn-primary { background: #2f80ed; color: #fff; box-shadow: 0 6px 18px rgba(47, 128, 237, 0.3); }
            {{WRAPPER}} .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 10px 24px rgba(47, 128, 237, 0.4); }
            
            {{WRAPPER}} .btn-outline { border: 1px solid rgba(255,255,255,0.3); color: #fff; }
            {{WRAPPER}} .btn-outline:hover { background: rgba(255,255,255,0.08); border-color: #fff; }
            
            @media (max-width: 768px) {
                {{WRAPPER}} .ahn-cta-card h2 { font-size: 32px; }
                {{WRAPPER}} .cta-btns { flex-direction: column; }
                {{WRAPPER}} .cta-btns .btn { width: 100%; }
            }
        </style>

        <div class="ahn-cta-card">
            <?php if (!empty($settings['eyebrow'])) : ?>
                <div class="eyebrow"><?php echo esc_html($settings['eyebrow']); ?></div>
            <?php endif; ?>

            <?php if (!empty($settings['title'])) : ?>
                <h2><?php echo wp_kses_post($settings['title']); ?></h2>
            <?php endif; ?>

            <?php if (!empty($settings['description'])) : ?>
                <p><?php echo wp_kses_post($settings['description']); ?></p>
            <?php endif; ?>

            <div class="cta-btns">
                <?php if (!empty($settings['btn1_text'])) : ?>
                    <a class="btn btn-primary" href="<?php echo esc_url($settings['btn1_link']['url']); ?>">
                        <?php echo esc_html($settings['btn1_text']); ?>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" style="margin-left: 8px;">
                            <path d="M5 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </a>
                <?php endif; ?>

                <?php if (!empty($settings['btn2_text'])) : ?>
                    <a class="btn btn-outline" href="<?php echo esc_url($settings['btn2_link']['url']); ?>">
                        <?php echo esc_html($settings['btn2_text']); ?>
                    </a>
                <?php endif; ?>
            </div>
        </div>
        <?php
    }
}
