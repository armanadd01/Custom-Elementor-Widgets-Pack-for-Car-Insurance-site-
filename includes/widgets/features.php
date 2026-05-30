<?php
if (!defined('ABSPATH')) {
    exit;
}

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use Elementor\Widget_Base;

class Ahn_Custom_Features_Widget extends Widget_Base {
    public function get_name() {
        return 'ahn_features';
    }

    public function get_title() {
        return __('Features Grid', 'ahn-custom-elementor-widgets-pack');
    }

    public function get_icon() {
        return 'eicon-grid';
    }

    public function get_categories() {
        return ['ahn-custom'];
    }

    public function get_keywords() {
        return ['features', 'grid', 'benefits', 'cards'];
    }

    public function get_style_depends() {
        return ['ahn-custom-elementor-widgets-pack'];
    }

    protected function register_controls() {
        // CONTENT SECTION
        $this->start_controls_section('section_header', [
            'label' => __('Section Header', 'ahn-custom-elementor-widgets-pack'),
        ]);

        $this->add_control('eyebrow', [
            'label' => __('Eyebrow', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::TEXT,
            'default' => __('Benefits', 'ahn-custom-elementor-widgets-pack'),
        ]);

        $this->add_control('title', [
            'label' => __('Title', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::TEXT,
            'default' => __('Why smart travelers choose Voyager', 'ahn-custom-elementor-widgets-pack'),
        ]);

        $this->end_controls_section();

        $this->start_controls_section('section_features', [
            'label' => __('Features', 'ahn-custom-elementor-widgets-pack'),
        ]);

        $repeater = new Repeater();

        $repeater->add_control('item_title', [
            'label' => __('Title', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::TEXT,
            'default' => __('Time Savings', 'ahn-custom-elementor-widgets-pack'),
        ]);

        $repeater->add_control('item_description', [
            'label' => __('Description', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::TEXTAREA,
            'default' => __('Don\'t waste 20 minutes listening to a sales pitch. Be the first one out of the lot.', 'ahn-custom-elementor-widgets-pack'),
        ]);

        $repeater->add_control('item_icon', [
            'label' => __('Icon', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::ICONS,
            'default' => [
                'value' => 'fas fa-clock',
                'library' => 'fa-solid',
            ],
        ]);

        $this->add_control('features', [
            'label' => __('Features List', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::REPEATER,
            'fields' => $repeater->get_controls(),
            'default' => [
                ['item_title' => 'Time Savings'],
                ['item_title' => 'Massive Savings'],
                ['item_title' => 'Premium Backing'],
            ],
            'title_field' => '{{{ item_title }}}',
        ]);

        $this->end_controls_section();

        // STYLE SECTION
        $this->start_controls_section('section_style', [
            'label' => __('Style', 'ahn-custom-elementor-widgets-pack'),
            'tab' => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_responsive_control('columns', [
            'label' => __('Columns', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::SELECT,
            'default' => '3',
            'options' => [
                '1' => '1',
                '2' => '2',
                '3' => '3',
                '4' => '4',
            ],
            'selectors' => ['{{WRAPPER}} .feat-grid' => 'grid-template-columns: repeat({{VALUE}}, 1fr);'],
        ]);

        $this->add_control('card_bg', [
            'label' => __('Card Background', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'default' => '#ffffff',
            'selectors' => ['{{WRAPPER}} .feat-card' => 'background: {{VALUE}};'],
        ]);

        $this->add_control('icon_color', [
            'label' => __('Icon Color', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'default' => '#2f80ed',
            'selectors' => ['{{WRAPPER}} .feat-icon' => 'color: {{VALUE}};'],
        ]);

        $this->add_control('icon_bg', [
            'label' => __('Icon Background', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'default' => '#e8f1fe',
            'selectors' => ['{{WRAPPER}} .feat-icon' => 'background: {{VALUE}};'],
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        ?>
        <style>
            {{WRAPPER}} .ahn-features-widget { padding: 48px 0; }
            {{WRAPPER}} .section-head { text-align: center; margin-bottom: 48px; }
            {{WRAPPER}} .section-head .eyebrow-light { display: inline-block; font-size: 12px; font-weight: 700; letter-spacing: 0.16em; text-transform: uppercase; color: #2f80ed; margin-bottom: 16px; }
            {{WRAPPER}} .section-head h2 { font-family: "Inter Tight", sans-serif; font-size: 36px; font-weight: 800; color: #102a43; line-height: 1.12; margin: 0; }
            
            {{WRAPPER}} .feat-grid { display: grid; gap: 24px; }
            {{WRAPPER}} .feat-card { background: #fff; border: 1px solid #e5eaf2; border-radius: 20px; padding: 32px; transition: all 0.3s ease; text-align: center; }
            {{WRAPPER}} .feat-card:hover { transform: translateY(-5px); box-shadow: 0 12px 36px rgba(47, 128, 237, 0.1); }
            
            {{WRAPPER}} .feat-icon { width: 56px; height: 56px; border-radius: 14px; background: rgba(47, 128, 237, 0.1); color: #2f80ed; display: grid; place-items: center; margin: 0 auto 20px; font-size: 24px; transition: all 0.3s ease; }
            {{WRAPPER}} .feat-card:hover .feat-icon { background: #2f80ed; color: #fff; transform: rotate(-5deg); }
            
            {{WRAPPER}} .feat-card h3 { font-family: "Inter Tight", sans-serif; font-size: 20px; font-weight: 700; color: #102a43; margin-bottom: 12px; }
            {{WRAPPER}} .feat-card p { font-size: 14.5px; color: #6b7a91; line-height: 1.6; margin: 0; }
            
            @media (max-width: 1024px) { {{WRAPPER}} .feat-grid { grid-template-columns: repeat(2, 1fr) !important; } }
            @media (max-width: 768px) { {{WRAPPER}} .feat-grid { grid-template-columns: 1fr !important; } }
        </style>
        <div class="ahn-features-widget">
            <?php if (!empty($settings['title'])) : ?>
                <div class="section-head">
                    <?php if (!empty($settings['eyebrow'])) : ?>
                        <span class="eyebrow-light"><?php echo esc_html($settings['eyebrow']); ?></span>
                    <?php endif; ?>
                    <h2><?php echo esc_html($settings['title']); ?></h2>
                </div>
            <?php endif; ?>

            <div class="feat-grid">
                <?php foreach ($settings['features'] as $item) : ?>
                    <div class="feat-card">
                        <div class="feat-icon">
                            <?php \Elementor\Icons_Manager::render_icon($item['item_icon'], ['aria-hidden' => 'true']); ?>
                        </div>
                        <h3><?php echo esc_html($item['item_title']); ?></h3>
                        <p><?php echo wp_kses_post($item['item_description']); ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php
    }
}
