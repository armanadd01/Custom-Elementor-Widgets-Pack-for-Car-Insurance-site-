<?php
if (!defined('ABSPATH')) {
    exit;
}

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Repeater;
use Elementor\Widget_Base;

class Ahn_Custom_Accordion_Widget extends Widget_Base {
    public function get_name() {
        return 'ahn_accordion';
    }

    public function get_title() {
        return __('Premium Accordion', 'ahn-custom-elementor-widgets-pack');
    }

    public function get_icon() {
        return 'eicon-accordion';
    }

    public function get_categories() {
        return ['ahn-custom'];
    }

    public function get_style_depends() {
        return ['ahn-custom-elementor-widgets-pack'];
    }

    protected function register_controls() {
        $this->start_controls_section('section_content', [ 'label' => __('Items', 'ahn-custom-elementor-widgets-pack') ]);

        $repeater = new Repeater();

        $repeater->add_control('title', [
            'label' => __('Title', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::TEXT,
            'default' => __('Accordion Title', 'ahn-custom-elementor-widgets-pack'),
        ]);

        $repeater->add_control('content', [
            'label' => __('Content', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::WYSIWYG,
            'default' => __('Accordion content goes here.', 'ahn-custom-elementor-widgets-pack'),
        ]);

        $this->add_control('items', [
            'label' => __('Accordion Items', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::REPEATER,
            'fields' => $repeater->get_controls(),
            'default' => [
                [ 'title' => __('What is your refund policy?', 'ahn-custom-elementor-widgets-pack') ],
                [ 'title' => __('Are there any vehicle exclusions?', 'ahn-custom-elementor-widgets-pack') ],
            ],
            'title_field' => '{{{ title }}}',
        ]);

        $this->add_control('exclusive', [
            'label' => __('Close others when opening', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::SWITCHER,
            'default' => 'yes',
        ]);

        $this->end_controls_section();

        // STYLE TAB
        $this->start_controls_section('style_item', [ 'label' => __('Item Style', 'ahn-custom-elementor-widgets-pack'), 'tab' => Controls_Manager::TAB_STYLE ]);

        $this->add_control('item_spacing', [
            'label' => __('Spacing Between Items', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::SLIDER,
            'selectors' => [ '{{WRAPPER}} .ahn-acc-item' => 'margin-bottom: {{SIZE}}{{UNIT}};' ],
        ]);

        $this->add_group_control(Group_Control_Border::get_type(), [
            'name' => 'item_border',
            'selector' => '{{WRAPPER}} .ahn-acc-item',
        ]);

        $this->add_responsive_control('item_radius', [
            'label' => __('Border Radius', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::DIMENSIONS,
            'selectors' => [ '{{WRAPPER}} .ahn-acc-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
        ]);

        $this->end_controls_section();

        $this->start_controls_section('style_title', [ 'label' => __('Title Style', 'ahn-custom-elementor-widgets-pack'), 'tab' => Controls_Manager::TAB_STYLE ]);

        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'title_typography',
            'selector' => '{{WRAPPER}} .ahn-acc-summary',
        ]);

        $this->start_controls_tabs('tabs_title_style');

        $this->start_controls_tab('tab_title_normal', [ 'label' => __('Normal', 'ahn-custom-elementor-widgets-pack') ]);
        $this->add_control('title_color', [ 'label' => __('Color', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .ahn-acc-summary' => 'color: {{VALUE}};' ] ]);
        $this->add_control('title_bg', [ 'label' => __('Background', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .ahn-acc-summary' => 'background: {{VALUE}};' ] ]);
        $this->end_controls_tab();

        $this->start_controls_tab('tab_title_active', [ 'label' => __('Active', 'ahn-custom-elementor-widgets-pack') ]);
        $this->add_control('title_color_active', [ 'label' => __('Color', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .ahn-acc-item[open] .ahn-acc-summary' => 'color: {{VALUE}};' ] ]);
        $this->add_control('title_bg_active', [ 'label' => __('Background', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .ahn-acc-item[open] .ahn-acc-summary' => 'background: {{VALUE}};' ] ]);
        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->end_controls_section();

        $this->start_controls_section('style_content', [ 'label' => __('Content Style', 'ahn-custom-elementor-widgets-pack'), 'tab' => Controls_Manager::TAB_STYLE ]);

        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'content_typography',
            'selector' => '{{WRAPPER}} .ahn-acc-content',
        ]);

        $this->add_control('content_color', [
            'label' => __('Color', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'default' => '#3c4a63',
            'selectors' => [ '{{WRAPPER}} .ahn-acc-content' => 'color: {{VALUE}};' ],
        ]);

        $this->add_responsive_control('content_padding', [
            'label' => __('Padding', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::DIMENSIONS,
            'selectors' => [ '{{WRAPPER}} .ahn-acc-content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $exclusive = $settings['exclusive'] === 'yes' ? 'exclusive' : '';
        
        ?>
        <style>
            {{WRAPPER}} .ahn-acc-item { border: 1px solid #e5eaf2; border-radius: 14px; background: #fff; overflow: hidden; margin-bottom: 12px; }
            {{WRAPPER}} .ahn-acc-item[open] { border-color: #2f80ed; box-shadow: 0 8px 24px rgba(47, 128, 237, 0.08); }
            
            {{WRAPPER}} .ahn-acc-summary { 
                padding: 18px 24px; 
                font-family: "Inter Tight", sans-serif; 
                font-weight: 600; 
                font-size: 16px; 
                cursor: pointer; 
                list-style: none; 
                display: flex; 
                align-items: center; 
                justify-content: space-between;
                color: #0b1f3a;
            }
            {{WRAPPER}} .ahn-acc-summary::-webkit-details-marker { display: none; }
            {{WRAPPER}} .ahn-acc-summary::after { 
                content: ""; 
                width: 14px; height: 14px; 
                border-right: 2px solid currentColor; 
                border-bottom: 2px solid currentColor; 
                transform: rotate(45deg); 
                margin-bottom: 4px;
                transition: transform 0.3s ease;
            }
            {{WRAPPER}} .ahn-acc-item[open] .ahn-acc-summary::after { transform: rotate(-135deg); margin-bottom: -4px; }
            
            {{WRAPPER}} .ahn-acc-content { padding: 0 24px 24px; font-size: 15px; color: #3c4a63; line-height: 1.6; }
        </style>

        <div class="ahn-accordion-wrap <?php echo esc_attr($exclusive); ?>">
            <?php foreach ($settings['items'] as $index => $item) : ?>
                <details class="ahn-acc-item" <?php echo $index === 0 ? 'open' : ''; ?>>
                    <summary class="ahn-acc-summary"><?php echo esc_html($item['title']); ?></summary>
                    <div class="ahn-acc-content">
                        <?php echo wp_kses_post($item['content']); ?>
                    </div>
                </details>
            <?php endforeach; ?>
        </div>

        <?php if ($settings['exclusive'] === 'yes') : ?>
        <script>
        (function() {
            const items = document.querySelectorAll('.ahn-accordion-wrap.exclusive .ahn-acc-item');
            items.forEach(item => {
                item.addEventListener('toggle', () => {
                    if (item.open) {
                        items.forEach(other => {
                            if (other !== item) other.open = false;
                        });
                    }
                });
            });
        })();
        </script>
        <?php endif; ?>
        <?php
    }
}
