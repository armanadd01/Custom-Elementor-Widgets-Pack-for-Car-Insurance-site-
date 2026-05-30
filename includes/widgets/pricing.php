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

class Ahn_Custom_Pricing_Widget extends Widget_Base {
    public function get_name() {
        return 'ahn_pricing';
    }

    public function get_title() {
        return __('Pricing Cards', 'ahn-custom-elementor-widgets-pack');
    }

    public function get_icon() {
        return 'eicon-price-table';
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
        $this->add_control('eyebrow', [ 'label' => __('Eyebrow', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::TEXT, 'default' => __('Transparent Pricing', 'ahn-custom-elementor-widgets-pack') ]);
        $this->add_control('title', [ 'label' => __('Title', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::TEXT, 'default' => __('Protection for your trip', 'ahn-custom-elementor-widgets-pack') ]);
        $this->add_control('description', [ 'label' => __('Description', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::TEXTAREA, 'default' => __('Choose only what you need.', 'ahn-custom-elementor-widgets-pack') ]);
        $this->end_controls_section();

        $this->start_controls_section('section_pricing', [ 'label' => __('Pricing Plans', 'ahn-custom-elementor-widgets-pack') ]);
        $repeater = new Repeater();
        $repeater->add_control('plan_name', [ 'label' => __('Plan Name', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::TEXT, 'default' => __('CDW', 'ahn-custom-elementor-widgets-pack') ]);
        $repeater->add_control('plan_price', [ 'label' => __('Price', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::TEXT, 'default' => __('$25.99', 'ahn-custom-elementor-widgets-pack') ]);
        $repeater->add_control('plan_suffix', [ 'label' => __('Suffix', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::TEXT, 'default' => __('/day', 'ahn-custom-elementor-widgets-pack') ]);
        $repeater->add_control('plan_desc', [ 'label' => __('Description', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::TEXTAREA, 'default' => __('Collision Damage Waiver.', 'ahn-custom-elementor-widgets-pack') ]);
        $repeater->add_control('plan_feats', [ 'label' => __('Features (one per line)', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::TEXTAREA, 'default' => "Zero Deductible\nPrimary Coverage" ]);
        $repeater->add_control('btn_text', [ 'label' => __('Button Text', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::TEXT, 'default' => __('Select Plan', 'ahn-custom-elementor-widgets-pack') ]);
        $repeater->add_control('is_featured', [ 'label' => __('Featured Plan?', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::SWITCHER, 'default' => 'no' ]);

        $this->add_control('plans', [
            'label' => __('Plans List', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::REPEATER,
            'fields' => $repeater->get_controls(),
            'default' => [
                ['plan_name' => 'CDW', 'plan_price' => '$25.99', 'is_featured' => 'yes'],
                ['plan_name' => 'SLI', 'plan_price' => '$11.99'],
            ],
            'title_field' => '{{{ plan_name }}}',
        ]);
        $this->end_controls_section();

        // --- STYLE ---
        // 1. Header
        $this->start_controls_section('style_header', [ 'label' => __('Header Style', 'ahn-custom-elementor-widgets-pack'), 'tab' => Controls_Manager::TAB_STYLE ]);
        $this->add_responsive_control('header_align', [ 'label' => __('Alignment', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::CHOOSE, 'options' => [ 'left' => [ 'title' => __('Left', 'ahn-custom-elementor-widgets-pack'), 'icon' => 'eicon-text-align-left' ], 'center' => [ 'title' => __('Center', 'ahn-custom-elementor-widgets-pack'), 'icon' => 'eicon-text-align-center' ], 'right' => [ 'title' => __('Right', 'ahn-custom-elementor-widgets-pack'), 'icon' => 'eicon-text-align-right' ] ], 'default' => 'center', 'selectors' => [ '{{WRAPPER}} .section-head' => 'text-align: {{VALUE}};' ] ]);
        $this->add_control('title_color', [ 'label' => __('Title Color', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .section-head h2' => 'color: {{VALUE}};' ] ]);
        $this->add_group_control(Group_Control_Typography::get_type(), [ 'name' => 'title_typo', 'selector' => '{{WRAPPER}} .section-head h2' ]);
        $this->end_controls_section();

        // 2. Card General
        $this->start_controls_section('style_cards', [ 'label' => __('Card Style', 'ahn-custom-elementor-widgets-pack'), 'tab' => Controls_Manager::TAB_STYLE ]);
        $this->add_responsive_control('columns', [ 'label' => __('Columns', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::SELECT, 'default' => '3', 'options' => [ '1' => '1', '2' => '2', '3' => '3', '4' => '4', '5' => '5' ], 'selectors' => [ '{{WRAPPER}} .pricing-grid' => 'grid-template-columns: repeat({{VALUE}}, 1fr);' ] ]);
        $this->add_control('card_bg', [ 'label' => __('Card Background', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::COLOR, 'default' => '#ffffff', 'selectors' => [ '{{WRAPPER}} .price-card' => 'background-color: {{VALUE}};' ] ]);
        $this->add_responsive_control('card_radius', [ 'label' => __('Border Radius', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::DIMENSIONS, 'selectors' => [ '{{WRAPPER}} .price-card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ] ]);
        $this->add_group_control(Group_Control_Box_Shadow::get_type(), [ 'name' => 'card_shadow', 'selector' => '{{WRAPPER}} .price-card' ]);
        
        $this->add_control('feat_card_heading', [ 'label' => __('Featured Card Override', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::HEADING, 'separator' => 'before' ]);
        $this->add_control('feat_bg', [ 'label' => __('Featured Background', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::COLOR, 'default' => '#0b1f3a', 'selectors' => [ '{{WRAPPER}} .price-card.featured' => 'background-color: {{VALUE}};' ] ]);
        $this->add_control('feat_text_color', [ 'label' => __('Featured Text Color', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::COLOR, 'default' => '#ffffff', 'selectors' => [ '{{WRAPPER}} .price-card.featured, {{WRAPPER}} .price-card.featured .price-val' => 'color: {{VALUE}};' ] ]);
        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        ?>
        <style>
            {{WRAPPER}} .ahn-pricing-section { padding: 48px 0; }
            {{WRAPPER}} .section-head { margin-bottom: 56px; }
            {{WRAPPER}} .section-head .eyebrow-light { display: inline-flex; padding: 6px 12px; border-radius: 999px; background: rgba(47, 128, 237, 0.1); color: #2f80ed; font-size: 11px; font-weight: 700; letter-spacing: 0.1em; text-transform: uppercase; margin-bottom: 16px; border: 1px solid #d6e6fb; }
            {{WRAPPER}} .section-head h2 { font-family: "Inter Tight", sans-serif; font-weight: 800; color: #0b1f3a; font-size: 42px; margin: 0; }
            {{WRAPPER}} .section-head p { font-size: 16px; color: #3c4a63; margin-top: 14px; max-width: 680px; margin-left: auto; margin-right: auto; line-height: 1.7; }
            
            {{WRAPPER}} .pricing-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; align-items: stretch; }
            {{WRAPPER}} .price-card { background: #fff; border: 1px solid #e5eaf2; border-radius: 20px; padding: 32px; display: flex; flex-direction: column; transition: all 0.4s cubic-bezier(0.2, 0.8, 0.2, 1); }
            {{WRAPPER}} .price-card:hover { border-color: #2f80ed; transform: translateY(-8px); box-shadow: 0 24px 60px rgba(11, 31, 58, 0.1); }
            
            {{WRAPPER}} .price-card.featured { background: #0b1f3a; color: #fff; transform: scale(1.05); z-index: 2; border-color: #2f80ed; }
            {{WRAPPER}} .price-card.featured:hover { transform: scale(1.05) translateY(-8px); }
            
            {{WRAPPER}} .price-name { font-size: 14px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #2f80ed; margin-bottom: 16px; }
            {{WRAPPER}} .price-card.featured .price-name { color: #9cc4fa; }
            
            {{WRAPPER}} .price-val { font-family: "Inter Tight", sans-serif; font-size: 32px; font-weight: 800; color: #0b1f3a; margin-bottom: 8px; }
            {{WRAPPER}} .price-card.featured .price-val { color: #fff; }
            {{WRAPPER}} .price-val small { font-size: 14px; font-weight: 500; opacity: 0.7; }
            
            {{WRAPPER}} .price-desc { font-size: 14px; color: #3c4a63; line-height: 1.55; margin-bottom: 24px; }
            {{WRAPPER}} .price-card.featured .price-desc { color: rgba(255,255,255,0.8); }
            
            {{WRAPPER}} .price-list { list-style: none; padding: 0; margin: 0 0 32px; display: flex; flex-direction: column; gap: 12px; flex-grow: 1; }
            {{WRAPPER}} .price-list li { display: flex; align-items: center; gap: 10px; font-size: 13px; font-weight: 500; }
            {{WRAPPER}} .price-list li svg { width: 14px; height: 14px; color: #2f80ed; flex-shrink: 0; stroke-width: 3; }
            {{WRAPPER}} .price-card.featured .price-list li svg { color: #39e08a; }
            
            {{WRAPPER}} .price-card .btn { width: 100%; border-radius: 12px; padding: 14px; font-weight: 700; font-size: 14px; transition: all 0.2s ease; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; }
            {{WRAPPER}} .price-card .btn-outline { border: 1px solid #e5eaf2; color: #0b1f3a; background: #f5f7fa; }
            {{WRAPPER}} .price-card .btn-outline:hover { border-color: #0b1f3a; background: #fff; }
            {{WRAPPER}} .price-card .btn-primary { background: #2f80ed; color: #fff; border: none; box-shadow: 0 6px 16px rgba(47, 128, 237, 0.3); }
            {{WRAPPER}} .price-card .btn-primary:hover { background: #1f6fe0; box-shadow: 0 10px 24px rgba(47, 128, 237, 0.4); }
            
            @media (max-width: 1024px) {
                {{WRAPPER}} .pricing-grid { grid-template-columns: repeat(2, 1fr) !important; gap: 32px; }
                {{WRAPPER}} .price-card.featured { transform: none; }
                {{WRAPPER}} .price-card.featured:hover { transform: translateY(-8px); }
            }
            @media (max-width: 640px) { {{WRAPPER}} .pricing-grid { grid-template-columns: 1fr !important; } }
        </style>

        <section class="ahn-pricing-section">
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

                <div class="pricing-grid">
                    <?php foreach ($settings['plans'] as $item) : 
                        $card_class = 'price-card' . ($item['is_featured'] === 'yes' ? ' featured' : '');
                        $btn_class = ($item['is_featured'] === 'yes' ? 'btn btn-primary' : 'btn btn-outline');
                        ?>
                        <div class="<?php echo esc_attr($card_class); ?>">
                            <div class="price-name"><?php echo esc_html($item['plan_name']); ?></div>
                            <div class="price-val"><?php echo esc_html($item['plan_price']); ?><small><?php echo esc_html($item['plan_suffix']); ?></small></div>
                            <p class="price-desc"><?php echo wp_kses_post($item['plan_desc']); ?></p>
                            
                            <?php if (!empty($item['plan_feats'])) : 
                                $feats = explode("\n", str_replace("\r", "", $item['plan_feats']));
                                ?>
                                <ul class="price-list">
                                    <?php foreach ($feats as $f) : if (empty(trim($f))) continue; ?>
                                        <li>
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M20 6L9 17l-5-5"/></svg>
                                            <?php echo esc_html(trim($f)); ?>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                            
                            <a href="#" class="<?php echo esc_attr($btn_class); ?>"><?php echo esc_html($item['btn_text']); ?></a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <?php
    }
}
