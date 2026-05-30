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

class Ahn_Custom_Basic_Marquee_Widget extends Widget_Base {
    public function get_name() {
        return 'ahn_basic_marquee';
    }

    public function get_title() {
        return __('Logo Marquee', 'ahn-custom-elementor-widgets-pack');
    }

    public function get_icon() {
        return 'eicon-slider-album';
    }

    public function get_categories() {
        return ['ahn-custom'];
    }

    public function get_style_depends() {
        return ['ahn-custom-elementor-widgets-pack'];
    }

    protected function register_controls() {
        // --- CONTENT ---
        $this->start_controls_section('section_content', [ 'label' => __('Content', 'ahn-custom-elementor-widgets-pack') ]);

        $this->add_control('eyebrow', [ 'label' => __('Eyebrow', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::TEXT, 'default' => __('Verified Network', 'ahn-custom-elementor-widgets-pack') ]);
        $this->add_control('title', [ 'label' => __('Title', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::TEXTAREA, 'default' => __('Accepted by <em>1,200+</em> rental partners', 'ahn-custom-elementor-widgets-pack') ]);
        $this->add_control('subtitle', [ 'label' => __('Subtitle', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::TEXTAREA, 'default' => __('Our coverage is recognized wherever your journey takes you', 'ahn-custom-elementor-widgets-pack') ]);

        $repeater = new Repeater();
        $repeater->add_control('logo_name', [ 'label' => __('Partner Name', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::TEXT, 'default' => __('Partner', 'ahn-custom-elementor-widgets-pack') ]);
        $repeater->add_control('logo_image', [ 'label' => __('Logo Image', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::MEDIA ]);

        $this->add_control('logos', [
            'label' => __('Logos List', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::REPEATER,
            'fields' => $repeater->get_controls(),
            'default' => [
                ['logo_name' => 'Hertz'],
                ['logo_name' => 'Enterprise'],
                ['logo_name' => 'Budget'],
            ],
            'title_field' => '{{{ logo_name }}}',
        ]);

        $this->end_controls_section();

        // --- STYLE ---
        // 1. Section
        $this->start_controls_section('style_section', [ 'label' => __('Section Style', 'ahn-custom-elementor-widgets-pack'), 'tab' => Controls_Manager::TAB_STYLE ]);
        $this->add_group_control(Group_Control_Background::get_type(), [ 'name' => 'section_bg', 'selector' => '{{WRAPPER}} .partners-marquee-section' ]);
        $this->add_responsive_control('section_padding', [ 'label' => __('Padding', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::DIMENSIONS, 'selectors' => [ '{{WRAPPER}} .partners-marquee-section' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ] ]);
        $this->end_controls_section();

        // 2. Header
        $this->start_controls_section('style_header', [ 'label' => __('Header Style', 'ahn-custom-elementor-widgets-pack'), 'tab' => Controls_Manager::TAB_STYLE ]);
        $this->add_control('title_color', [ 'label' => __('Title Color', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .partners-title' => 'color: {{VALUE}};' ] ]);
        $this->add_group_control(Group_Control_Typography::get_type(), [ 'name' => 'title_typo', 'selector' => '{{WRAPPER}} .partners-title' ]);
        $this->end_controls_section();

        // 3. Marquee Track
        $this->start_controls_section('style_marquee', [ 'label' => __('Marquee & Cards', 'ahn-custom-elementor-widgets-pack'), 'tab' => Controls_Manager::TAB_STYLE ]);
        $this->add_control('duration', [ 'label' => __('Scroll Duration (s)', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::NUMBER, 'default' => 30 ]);
        $this->add_control('gap', [ 'label' => __('Gap', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::SLIDER, 'default' => ['size' => 20, 'unit' => 'px'], 'selectors' => [ '{{WRAPPER}} .partners-row' => 'gap: {{SIZE}}{{UNIT}};' ] ]);
        
        $this->add_control('card_bg', [ 'label' => __('Card Background', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::COLOR, 'default' => '#ffffff', 'selectors' => [ '{{WRAPPER}} .partner-card' => 'background-color: {{VALUE}};' ], 'separator' => 'before' ]);
        $this->add_responsive_control('card_radius', [ 'label' => __('Border Radius', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::DIMENSIONS, 'selectors' => [ '{{WRAPPER}} .partner-card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ] ]);
        $this->add_group_control(Group_Control_Box_Shadow::get_type(), [ 'name' => 'card_shadow', 'selector' => '{{WRAPPER}} .partner-card' ]);
        
        $this->add_control('grayscale', [ 'label' => __('Grayscale Logos?', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::SWITCHER, 'default' => 'no' ]);
        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $grayscale_class = $settings['grayscale'] === 'yes' ? 'is-grayscale' : '';
        
        ?>
        <style>
            {{WRAPPER}} .partners-marquee-section { padding: 80px 0; background: #f5f7fa; overflow: hidden; position: relative; }
            {{WRAPPER}} .partners-head { text-align: center; margin-bottom: 52px; }
            {{WRAPPER}} .partners-eyebrow { display: inline-flex; align-items: center; gap: 6px; background: rgba(47, 128, 237, 0.1); color: #2f80ed; font-size: 11px; font-weight: 700; letter-spacing: 0.15em; text-transform: uppercase; padding: 6px 16px; border-radius: 100px; margin-bottom: 18px; }
            {{WRAPPER}} .partners-title { font-family: "Inter Tight", sans-serif; font-size: 36px; font-weight: 800; color: #0b1f3a; margin: 0; }
            {{WRAPPER}} .partners-title em { font-style: normal; color: #2f80ed; }
            {{WRAPPER}} .partners-sub { margin-top: 12px; font-size: 15px; color: #6b7791; max-width: 600px; margin-left: auto; margin-right: auto; line-height: 1.6; }
            
            {{WRAPPER}} .partners-track { position: relative; width: 100%; }
            {{WRAPPER}} .partners-row { display: flex; gap: 20px; animation: marquee-scroll <?php echo esc_attr($settings['duration']); ?>s linear infinite; width: max-content; padding: 10px 0; }
            {{WRAPPER}} .partners-row:hover { animation-play-state: paused; }
            
            @keyframes marquee-scroll { from { transform: translateX(0); } to { transform: translateX(-50%); } }
            
            {{WRAPPER}} .partner-card { background: #fff; border: 1px solid #eef1f6; border-radius: 20px; padding: 24px 36px; display: flex; flex-direction: column; align-items: center; gap: 10px; min-width: 170px; transition: all 0.3s ease; box-shadow: 0 2px 8px rgba(0,0,0,0.04); }
            {{WRAPPER}} .partner-card:hover { transform: translateY(-5px); box-shadow: 0 12px 36px rgba(11, 31, 58, 0.08); border-color: rgba(47, 128, 237, 0.2); }
            
            {{WRAPPER}} .is-grayscale .partner-card img { filter: grayscale(1); opacity: 0.7; transition: all 0.3s ease; }
            {{WRAPPER}} .is-grayscale .partner-card:hover img { filter: grayscale(0); opacity: 1; }
            
            {{WRAPPER}} .partner-name { font-weight: 700; color: #3c4a63; font-size: 15px; white-space: nowrap; }
            
            @media (max-width: 768px) { {{WRAPPER}} .partners-title { font-size: 28px; } }
        </style>

        <section class="partners-marquee-section">
            <div class="container">
                <div class="partners-head">
                    <?php if (!empty($settings['eyebrow'])) : ?>
                        <div class="partners-eyebrow"><?php echo esc_html($settings['eyebrow']); ?></div>
                    <?php endif; ?>
                    <h2 class="partners-title"><?php echo wp_kses_post($settings['title']); ?></h2>
                    <?php if (!empty($settings['subtitle'])) : ?>
                        <div class="partners-sub"><?php echo wp_kses_post($settings['subtitle']); ?></div>
                    <?php endif; ?>
                </div>

                <div class="partners-track <?php echo esc_attr($grayscale_class); ?>">
                    <div class="partners-row">
                        <?php 
                        $logos = $settings['logos'];
                        // Loop twice for seamless marquee
                        for ($i=0; $i<2; $i++) :
                            foreach ($logos as $logo) : ?>
                                <div class="partner-card">
                                    <?php if (!empty($logo['logo_image']['url'])) : ?>
                                        <img src="<?php echo esc_url($logo['logo_image']['url']); ?>" alt="<?php echo esc_attr($logo['logo_name']); ?>" style="max-height: 32px; width: auto;">
                                    <?php else : ?>
                                        <div class="partner-name"><?php echo esc_html($logo['logo_name']); ?></div>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach;
                        endfor; ?>
                    </div>
                </div>
            </div>
        </section>
        <?php
    }
}
