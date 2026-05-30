<?php
if (!defined('ABSPATH')) {
    exit;
}

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Repeater;
use Elementor\Widget_Base;

class Ahn_Custom_Steps_Widget extends Widget_Base {
    public function get_name() {
        return 'ahn_steps';
    }

    public function get_title() {
        return __('Steps / Process', 'ahn-custom-elementor-widgets-pack');
    }

    public function get_icon() {
        return 'eicon-ordered-list';
    }

    public function get_categories() {
        return ['ahn-custom'];
    }

    public function get_style_depends() {
        return ['ahn-custom-elementor-widgets-pack'];
    }

    protected function register_controls() {
        // --- CONTENT ---
        $this->start_controls_section('section_header', [ 'label' => __('Widget Header', 'ahn-custom-elementor-widgets-pack') ]);

        $this->add_control('eyebrow', [ 'label' => __('Eyebrow', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::TEXT, 'default' => __('Simple Process', 'ahn-custom-elementor-widgets-pack') ]);
        $this->add_control('title', [ 'label' => __('Title', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::TEXT, 'default' => __('Four steps to peace of mind', 'ahn-custom-elementor-widgets-pack') ]);
        $this->add_control('description', [ 'label' => __('Description', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::TEXTAREA, 'default' => __('We\'ve stripped away the complexity.', 'ahn-custom-elementor-widgets-pack') ]);

        $this->end_controls_section();

        $this->start_controls_section('section_steps', [ 'label' => __('Steps', 'ahn-custom-elementor-widgets-pack') ]);

        $repeater = new Repeater();
        $repeater->add_control('num', [ 'label' => __('Number', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::TEXT, 'default' => '01' ]);
        $repeater->add_control('step_title', [ 'label' => __('Title', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::TEXT, 'default' => __('Visit Our Website', 'ahn-custom-elementor-widgets-pack') ]);
        $repeater->add_control('step_desc', [ 'label' => __('Description', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::TEXTAREA, 'default' => __('Start by heading to VoyagerCover.com', 'ahn-custom-elementor-widgets-pack') ]);

        $this->add_control('steps', [
            'label' => __('Steps List', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::REPEATER,
            'fields' => $repeater->get_controls(),
            'default' => [
                ['num' => '01', 'step_title' => 'Visit Website'],
                ['num' => '02', 'step_title' => 'Choose Plan'],
                ['num' => '03', 'step_title' => 'Buy Online'],
                ['num' => '04', 'step_title' => 'Drive Away'],
            ],
            'title_field' => '{{{ step_title }}}',
        ]);

        $this->end_controls_section();

        // --- STYLE ---
        // 1. Section
        $this->start_controls_section('style_section', [ 'label' => __('Section Style', 'ahn-custom-elementor-widgets-pack'), 'tab' => Controls_Manager::TAB_STYLE ]);
        $this->add_group_control(Group_Control_Background::get_type(), [ 'name' => 'section_bg', 'selector' => '{{WRAPPER}} .ahn-steps-section' ]);
        $this->add_responsive_control('section_padding', [ 'label' => __('Padding', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::DIMENSIONS, 'selectors' => [ '{{WRAPPER}} .ahn-steps-section' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ] ]);
        $this->end_controls_section();

        // 2. Header
        $this->start_controls_section('style_header', [ 'label' => __('Header Style', 'ahn-custom-elementor-widgets-pack'), 'tab' => Controls_Manager::TAB_STYLE ]);
        $this->add_responsive_control('header_align', [ 'label' => __('Alignment', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::CHOOSE, 'options' => [ 'left' => [ 'title' => __('Left', 'ahn-custom-elementor-widgets-pack'), 'icon' => 'eicon-text-align-left' ], 'center' => [ 'title' => __('Center', 'ahn-custom-elementor-widgets-pack'), 'icon' => 'eicon-text-align-center' ], 'right' => [ 'title' => __('Right', 'ahn-custom-elementor-widgets-pack'), 'icon' => 'eicon-text-align-right' ] ], 'default' => 'center', 'selectors' => [ '{{WRAPPER}} .section-head' => 'text-align: {{VALUE}};' ] ]);
        $this->add_control('title_color', [ 'label' => __('Title Color', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .section-head h2' => 'color: {{VALUE}};' ] ]);
        $this->add_group_control(Group_Control_Typography::get_type(), [ 'name' => 'title_typo', 'selector' => '{{WRAPPER}} .section-head h2' ]);
        $this->end_controls_section();

        // 3. Step Items
        $this->start_controls_section('style_steps', [ 'label' => __('Step Card Style', 'ahn-custom-elementor-widgets-pack'), 'tab' => Controls_Manager::TAB_STYLE ]);
        
        $this->add_responsive_control('columns', [ 
            'label' => __('Columns', 'ahn-custom-elementor-widgets-pack'), 
            'type' => Controls_Manager::SELECT, 
            'default' => '4', 
            'tablet_default' => '2',
            'mobile_default' => '1',
            'options' => [ '1' => '1', '2' => '2', '3' => '3', '4' => '4' ], 
            'selectors' => [ '{{WRAPPER}} .steps-grid' => 'grid-template-columns: repeat({{VALUE}}, 1fr);' ] 
        ]);

        $this->add_responsive_control('gap', [
            'label' => __('Gap', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'range' => [ 'px' => [ 'min' => 0, 'max' => 100 ] ],
            'default' => [ 'size' => 24 ],
            'selectors' => [ '{{WRAPPER}} .steps-grid' => 'gap: {{SIZE}}{{UNIT}};' ],
        ]);
        
        $this->add_control('num_style_heading', [ 'label' => __('Step Numbers', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::HEADING, 'separator' => 'before' ]);
        $this->add_control('num_color', [ 'label' => __('Number Color', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::COLOR, 'default' => '#2f80ed', 'selectors' => [ '{{WRAPPER}} .step-num' => 'color: {{VALUE}}; border-color: {{VALUE}};' ] ]);
        $this->add_control('num_bg_hover', [ 'label' => __('Hover Background', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::COLOR, 'default' => '#2f80ed', 'selectors' => [ '{{WRAPPER}} .step-card:hover .step-num' => 'background: {{VALUE}}; color: #fff; border-color: {{VALUE}};' ] ]);
        
        $this->add_control('card_style_heading', [ 'label' => __('Title & Description', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::HEADING, 'separator' => 'before' ]);
        $this->add_control('step_title_color', [ 'label' => __('Title Color', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .step-card h3' => 'color: {{VALUE}};' ] ]);
        $this->add_group_control(Group_Control_Typography::get_type(), [ 'name' => 'step_title_typo', 'selector' => '{{WRAPPER}} .step-card h3' ]);
        $this->add_control('step_desc_color', [ 'label' => __('Description Color', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .step-card p' => 'color: {{VALUE}};' ] ]);
        $this->add_group_control(Group_Control_Typography::get_type(), [ 'name' => 'step_desc_typo', 'selector' => '{{WRAPPER}} .step-card p' ]);

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        ?>
        <style>
            {{WRAPPER}} .ahn-steps-section { padding: 48px 0; }
            {{WRAPPER}} .section-head { margin-bottom: 56px; }
            {{WRAPPER}} .section-head .eyebrow-light { display: inline-flex; padding: 6px 12px; border-radius: 999px; background: rgba(47, 128, 237, 0.1); color: #2f80ed; font-size: 11px; font-weight: 700; letter-spacing: 0.1em; text-transform: uppercase; margin-bottom: 16px; border: 1px solid #d6e6fb; }
            {{WRAPPER}} .section-head h2 { font-family: "Inter Tight", sans-serif; font-weight: 800; color: #0b1f3a; font-size: 42px; margin: 0; }
            {{WRAPPER}} .section-head p { font-size: 16px; color: #3c4a63; margin-top: 14px; max-width: 680px; margin-left: auto; margin-right: auto; line-height: 1.7; }
            
            {{WRAPPER}} .steps-grid { display: grid; position: relative; z-index: 1; }
            
            /* The connecting line */
            {{WRAPPER}} .steps-grid::after { 
                content: ""; 
                position: absolute; 
                top: 24px; /* Center with 48px circles */
                left: 10%; 
                right: 10%; 
                height: 2px; 
                background: #e5eaf2; 
                z-index: -1; 
                transition: all 0.3s ease;
            }
            
            {{WRAPPER}} .step-card { text-align: center; transition: all 0.3s ease; position: relative; }
            {{WRAPPER}} .step-num { 
                width: 48px; height: 48px; border-radius: 50%; background: #fff; 
                border: 2px solid #2f80ed; color: #2f80ed; display: grid; place-items: center; 
                margin: 0 auto 24px; font-weight: 800; font-size: 18px; 
                box-shadow: 0 0 0 8px #fff; position: relative; z-index: 2;
                transition: all 0.3s ease; 
            }
            {{WRAPPER}} .step-card:hover .step-num { transform: scale(1.1); background: #2f80ed; color: #fff; border-color: #2f80ed; }
            
            {{WRAPPER}} .step-card h3 { font-family: "Inter Tight", sans-serif; font-size: 20px; font-weight: 700; color: #0b1f3a; margin: 0 0 12px; }
            {{WRAPPER}} .step-card p { font-size: 15px; color: #3c4a63; line-height: 1.6; margin: 0; }
            
            /* Responsive adjustments */
            @media (max-width: 1024px) {
                {{WRAPPER}} .section-head h2 { font-size: 32px; }
            }
            
            @media (max-width: 767px) {
                {{WRAPPER}} .steps-grid::after { display: none; }
                {{WRAPPER}} .section-head { text-align: center !important; }
            }
        </style>

        <section class="ahn-steps-section">
            <div class="container">
                <div class="section-head">
                    <?php if (!empty($settings['eyebrow'])) : ?>
                        <span class="eyebrow-light"><?php echo esc_html($settings['eyebrow']); ?></span>
                    <?php endif; ?>
                    <?php if (!empty($settings['title'])) : ?>
                        <h2><?php echo esc_html($settings['title']); ?></h2>
                    <?php endif; ?>
                    <?php if (!empty($settings['description'])) : ?>
                        <p><?php echo wp_kses_post($settings['description']); ?></p>
                    <?php endif; ?>
                </div>

                <div class="steps-grid">
                    <?php foreach ($settings['steps'] as $item) : ?>
                        <div class="step-card">
                            <div class="step-num"><?php echo esc_html($item['num']); ?></div>
                            <h3><?php echo esc_html($item['step_title']); ?></h3>
                            <p><?php echo wp_kses_post($item['step_desc']); ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <?php
    }
}
