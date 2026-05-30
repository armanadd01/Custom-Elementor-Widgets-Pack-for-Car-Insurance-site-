<?php
if (!defined('ABSPATH')) {
    exit;
}

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use Elementor\Widget_Base;

class Ahn_Custom_Tabs_Widget extends Widget_Base {
    public function get_name() {
        return 'ahn_tabs';
    }

    public function get_title() {
        return __('Tabs', 'ahn-custom-elementor-widgets-pack');
    }

    public function get_icon() {
        return 'eicon-tabs';
    }

    public function get_categories() {
        return ['ahn-custom'];
    }

    public function get_keywords() {
        return ['tabs', 'tabbed content', 'switcher', 'panel'];
    }

    public function get_script_depends() {
        return ['ahn-custom-elementor-widgets-pack'];
    }

    public function get_style_depends() {
        return ['ahn-custom-elementor-widgets-pack'];
    }

    protected function register_controls() {
        $this->start_controls_section('section_tabs', [ 'label' => __('Tabs', 'ahn-custom-elementor-widgets-pack') ]);

        $repeater = new Repeater();

        $repeater->add_control('tab_title', [
            'label' => __('Tab title', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::TEXT,
            'default' => __('Tab', 'ahn-custom-elementor-widgets-pack'),
        ]);

        $repeater->add_control('tab_content', [
            'label' => __('Tab content', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::WYSIWYG,
            'default' => __('Tab content goes here.', 'ahn-custom-elementor-widgets-pack'),
        ]);

        $this->add_control('tabs', [
            'label' => __('Tabs', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::REPEATER,
            'fields' => $repeater->get_controls(),
            'default' => [
                [ 'tab_title' => __('All', 'ahn-custom-elementor-widgets-pack'), 'tab_content' => __('All content displayed here.', 'ahn-custom-elementor-widgets-pack') ],
                [ 'tab_title' => __('Coverage 101', 'ahn-custom-elementor-widgets-pack'), 'tab_content' => __('Coverage 101 content.', 'ahn-custom-elementor-widgets-pack') ],
                [ 'tab_title' => __('Travel Tips', 'ahn-custom-elementor-widgets-pack'), 'tab_content' => __('Travel tips here.', 'ahn-custom-elementor-widgets-pack') ],
            ],
            'title_field' => '{{{ tab_title }}}',
        ]);

        $this->end_controls_section();

        $this->start_controls_section('style', [ 'label' => __('Style', 'ahn-custom-elementor-widgets-pack'), 'tab' => Controls_Manager::TAB_STYLE ]);

        $this->add_control('tabs_alignment', [
            'label' => __('Tabs Alignment', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::SELECT,
            'options' => [
                'center' => __('Center', 'ahn-custom-elementor-widgets-pack'),
                'left' => __('Left', 'ahn-custom-elementor-widgets-pack'),
                'right' => __('Right', 'ahn-custom-elementor-widgets-pack'),
            ],
            'default' => 'center',
            'selectors' => [ '{{WRAPPER}} .ahn-tabs-nav' => 'justify-content: {{VALUE}};' ],
        ]);

        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'tab_typography',
            'selector' => '{{WRAPPER}} .ahn-tabs-nav button',
        ]);

        $this->add_control('active_text_color', [
            'label' => __('Active Text Color', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'default' => '#ffffff',
            'selectors' => [ '{{WRAPPER}} .ahn-tabs-nav button.active' => 'color: {{VALUE}};' ],
        ]);

        $this->add_control('inactive_text_color', [
            'label' => __('Inactive Text Color', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'default' => '#6b7a91',
            'selectors' => [ '{{WRAPPER}} .ahn-tabs-nav button' => 'color: {{VALUE}};' ],
        ]);

        $this->add_control('hover_text_color', [
            'label' => __('Hover Text Color', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'default' => '#0b1f3a',
            'selectors' => [ '{{WRAPPER}} .ahn-tabs-nav button:hover' => 'color: {{VALUE}};' ],
        ]);

        $this->add_control('active_bg', [
            'label' => __('Active Background', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'default' => '#0b1f3a',
            'selectors' => [ '{{WRAPPER}} .ahn-tabs-nav button.active' => 'background: {{VALUE}}; border-color: {{VALUE}};' ],
        ]);

        $this->add_control('inactive_bg', [
            'label' => __('Inactive Background', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'default' => '#ffffff',
            'selectors' => [ '{{WRAPPER}} .ahn-tabs-nav button' => 'background: {{VALUE}};' ],
        ]);

        $this->add_control('border_color', [
            'label' => __('Border Color', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'default' => '#e5eaf2',
            'selectors' => [ '{{WRAPPER}} .ahn-tabs-nav button' => 'border-color: {{VALUE}};' ],
        ]);

        $this->add_control('hover_border_color', [
            'label' => __('Hover Border Color', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'default' => '#6b7a91',
            'selectors' => [ '{{WRAPPER}} .ahn-tabs-nav button:hover' => 'border-color: {{VALUE}};' ],
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        ?>
        <style>
            {{WRAPPER}} .ahn-tabs-widget {
                display: flex;
                flex-direction: column;
                gap: 24px;
            }

            {{WRAPPER}} .ahn-tabs-nav {
                display: flex;
                gap: 8px;
                flex-wrap: wrap;
                margin-bottom: 36px;
            }

            {{WRAPPER}} .ahn-tab-button {
                padding: 8px 16px;
                border-radius: 999px;
                font-size: 13px;
                font-weight: 500;
                background: #fff;
                border: 1px solid #e5eaf2;
                color: #6b7a91;
                cursor: pointer;
                transition: all 0.15s ease;
            }

            {{WRAPPER}} .ahn-tab-button:hover {
                border-color: #6b7a91;
                color: #0b1f3a;
            }

            {{WRAPPER}} .ahn-tab-button.active {
                background: #0b1f3a;
                color: #fff;
                border-color: #0b1f3a;
            }

            {{WRAPPER}} .ahn-tabs-content {
                min-height: 100px;
            }

            {{WRAPPER}} .ahn-tab-panel {
                display: none;
                padding: 24px;
                background: #fff;
                border-radius: 18px;
                border: 1px solid #e5eaf2;
            }

            {{WRAPPER}} .ahn-tab-panel.active {
                display: block;
                animation: ahnFadeIn 0.3s ease;
            }

            @keyframes ahnFadeIn {
                from {
                    opacity: 0;
                    transform: translateY(10px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
        </style>

        <div class="ahn-tabs-widget">
            <?php if (!empty($settings['tabs'])) : ?>
                <div class="ahn-tabs-nav">
                    <?php foreach ($settings['tabs'] as $index => $item) : ?>
                        <button type="button" class="ahn-tab-button <?php echo $index === 0 ? 'active' : ''; ?>" data-tab="tab-<?php echo esc_attr($index); ?>"><?php echo esc_html($item['tab_title']); ?></button>
                    <?php endforeach; ?>
                </div>
                <div class="ahn-tabs-content">
                    <?php foreach ($settings['tabs'] as $index => $item) : ?>
                        <div id="tab-<?php echo esc_attr($index); ?>" class="ahn-tab-panel <?php echo $index === 0 ? 'active' : ''; ?>">
                            <?php echo wp_kses_post($item['tab_content']); ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
        <?php
    }
}
