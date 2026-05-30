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

class Ahn_Custom_FAQ_Widget extends Widget_Base {
    public function get_name() {
        return 'ahn_faq';
    }

    public function get_title() {
        return __('Premium FAQ', 'ahn-custom-elementor-widgets-pack');
    }

    public function get_icon() {
        return 'eicon-help-o';
    }

    public function get_categories() {
        return ['ahn-custom'];
    }

    public function get_style_depends() {
        return ['ahn-custom-elementor-widgets-pack'];
    }

    protected function register_controls() {
        // --- CONTENT SECTION ---
        $this->start_controls_section('section_content', [ 'label' => __('Content', 'ahn-custom-elementor-widgets-pack') ]);

        $this->add_control('layout', [
            'label' => __('Layout Style', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::SELECT,
            'options' => [
                'standard' => __('Standard (Header Top)', 'ahn-custom-elementor-widgets-pack'),
                'grid' => __('Split (Header Left)', 'ahn-custom-elementor-widgets-pack'),
            ],
            'default' => 'grid',
        ]);

        $this->add_control('eyebrow', [
            'label' => __('Eyebrow Text', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::TEXT,
            'default' => __('Common Questions', 'ahn-custom-elementor-widgets-pack'),
        ]);

        $this->add_control('title', [
            'label' => __('Section Title', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::TEXT,
            'default' => __('Everything you need to know', 'ahn-custom-elementor-widgets-pack'),
        ]);

        $this->add_control('description', [
            'label' => __('Description', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::TEXTAREA,
            'default' => __('Transparent pricing, comprehensive protection. All plans include 24/7 support.', 'ahn-custom-elementor-widgets-pack'),
        ]);

        $repeater = new Repeater();
        $repeater->add_control('question', [ 'label' => __('Question', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::TEXT, 'default' => __('What is your refund policy?', 'ahn-custom-elementor-widgets-pack') ]);
        $repeater->add_control('answer', [ 'label' => __('Answer', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::WYSIWYG, 'default' => __('Your get a full refund if you cancel before your scheduled pickup.', 'ahn-custom-elementor-widgets-pack') ]);

        $this->add_control('faqs', [
            'label' => __('FAQ Items', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::REPEATER,
            'fields' => $repeater->get_controls(),
            'default' => [
                [ 'question' => __('What is your refund policy?', 'ahn-custom-elementor-widgets-pack') ],
                [ 'question' => __('How do I file a claim?', 'ahn-custom-elementor-widgets-pack') ],
            ],
            'title_field' => '{{{ question }}}',
        ]);

        $this->add_control('icon', [
            'label' => __('Normal Icon', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::ICONS,
            'default' => [
                'value' => 'fas fa-chevron-down',
                'library' => 'fa-solid',
            ],
        ]);

        $this->add_control('active_icon', [
            'label' => __('Active Icon', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::ICONS,
            'default' => [
                'value' => 'fas fa-chevron-up',
                'library' => 'fa-solid',
            ],
        ]);

        $this->end_controls_section();

        // --- STYLE TAB ---
        
        // 1. Section Header Style
        $this->start_controls_section('style_header', [ 'label' => __('Section Header Style', 'ahn-custom-elementor-widgets-pack'), 'tab' => Controls_Manager::TAB_STYLE ]);
        
        $this->add_responsive_control('header_align', [
            'label' => __('Alignment', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::CHOOSE,
            'options' => [
                'left' => [ 'title' => __('Left', 'ahn-custom-elementor-widgets-pack'), 'icon' => 'eicon-text-align-left' ],
                'center' => [ 'title' => __('Center', 'ahn-custom-elementor-widgets-pack'), 'icon' => 'eicon-text-align-center' ],
                'right' => [ 'title' => __('Right', 'ahn-custom-elementor-widgets-pack'), 'icon' => 'eicon-text-align-right' ],
            ],
            'default' => 'left',
            'selectors' => [ '{{WRAPPER}} .ahn-faq-head' => 'text-align: {{VALUE}};' ],
        ]);

        $this->add_responsive_control('header_spacing', [
            'label' => __('Header Bottom Spacing', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::SLIDER,
            'size_units' => ['px'],
            'range' => [ 'px' => [ 'min' => 0, 'max' => 150 ] ],
            'default' => [ 'size' => 48 ],
            'selectors' => [ '{{WRAPPER}} .ahn-faq-head' => 'margin-bottom: {{SIZE}}{{UNIT}};' ],
        ]);

        $this->add_control('title_color', [ 'label' => __('Title Color', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::COLOR, 'default' => '#0b1f3a', 'selectors' => [ '{{WRAPPER}} .ahn-faq-head h2' => 'color: {{VALUE}};' ] ]);
        $this->add_group_control(Group_Control_Typography::get_type(), [ 'name' => 'title_typo', 'selector' => '{{WRAPPER}} .ahn-faq-head h2' ]);
        
        $this->add_control('desc_color', [ 'label' => __('Description Color', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::COLOR, 'default' => '#3c4a63', 'selectors' => [ '{{WRAPPER}} .ahn-faq-head p' => 'color: {{VALUE}};' ], 'separator' => 'before' ]);
        $this->add_group_control(Group_Control_Typography::get_type(), [ 'name' => 'desc_typo', 'selector' => '{{WRAPPER}} .ahn-faq-head p' ]);

        $this->end_controls_section();

        // 2. FAQ Item Style
        $this->start_controls_section('style_items', [ 'label' => __('Accordion Item Style', 'ahn-custom-elementor-widgets-pack'), 'tab' => Controls_Manager::TAB_STYLE ]);

        $this->add_responsive_control('item_spacing', [
            'label' => __('Spacing Between Items', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::SLIDER,
            'default' => [ 'size' => 12 ],
            'selectors' => [ '{{WRAPPER}} .faq-item' => 'margin-bottom: {{SIZE}}{{UNIT}};' ],
        ]);

        $this->start_controls_tabs('tabs_item_style');

        $this->start_controls_tab('tab_item_normal', [ 'label' => __('Normal', 'ahn-custom-elementor-widgets-pack') ]);
        $this->add_control('item_bg', [ 'label' => __('Background', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::COLOR, 'default' => '#ffffff', 'selectors' => [ '{{WRAPPER}} .faq-item' => 'background-color: {{VALUE}};' ] ]);
        $this->add_group_control(Group_Control_Border::get_type(), [ 'name' => 'item_border', 'selector' => '{{WRAPPER}} .faq-item' ]);
        $this->end_controls_tab();

        $this->start_controls_tab('tab_item_active', [ 'label' => __('Active', 'ahn-custom-elementor-widgets-pack') ]);
        $this->add_control('item_bg_active', [ 'label' => __('Background', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .faq-item[open]' => 'background-color: {{VALUE}};' ] ]);
        $this->add_control('item_border_active', [ 'label' => __('Border Color', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::COLOR, 'default' => '#2f80ed', 'selectors' => [ '{{WRAPPER}} .faq-item[open]' => 'border-color: {{VALUE}};' ] ]);
        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_responsive_control('item_radius', [
            'label' => __('Border Radius', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::DIMENSIONS,
            'default' => [ 'top' => '14', 'right' => '14', 'bottom' => '14', 'left' => '14', 'unit' => 'px' ],
            'selectors' => [ '{{WRAPPER}} .faq-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
            'separator' => 'before',
        ]);

        $this->add_group_control(Group_Control_Box_Shadow::get_type(), [ 'name' => 'item_shadow', 'selector' => '{{WRAPPER}} .faq-item' ]);

        $this->end_controls_section();

        // 3. Question Styling
        $this->start_controls_section('style_question', [ 'label' => __('Question Style', 'ahn-custom-elementor-widgets-pack'), 'tab' => Controls_Manager::TAB_STYLE ]);
        
        $this->add_control('q_color', [ 'label' => __('Text Color', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::COLOR, 'default' => '#0b1f3a', 'selectors' => [ '{{WRAPPER}} .faq-q' => 'color: {{VALUE}};' ] ]);
        $this->add_group_control(Group_Control_Typography::get_type(), [ 'name' => 'q_typo', 'selector' => '{{WRAPPER}} .faq-q' ]);
        
        $this->add_control('icon_style_heading', [ 'label' => __('Icon Styling', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::HEADING, 'separator' => 'before' ]);
        $this->add_control('icon_color', [ 'label' => __('Icon Color', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::COLOR, 'default' => '#6b7791', 'selectors' => [ '{{WRAPPER}} .faq-q .chev' => 'color: {{VALUE}};' ] ]);
        $this->add_control('icon_bg', [ 'label' => __('Icon Background', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::COLOR, 'default' => '#f5f7fa', 'selectors' => [ '{{WRAPPER}} .faq-q .chev' => 'background-color: {{VALUE}};' ] ]);
        $this->add_control('icon_color_active', [ 'label' => __('Active Icon Color', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::COLOR, 'default' => '#ffffff', 'selectors' => [ '{{WRAPPER}} .faq-item[open] .faq-q .chev' => 'color: {{VALUE}};' ] ]);
        $this->add_control('icon_bg_active', [ 'label' => __('Active Icon Background', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::COLOR, 'default' => '#2f80ed', 'selectors' => [ '{{WRAPPER}} .faq-item[open] .faq-q .chev' => 'background-color: {{VALUE}};' ] ]);

        $this->end_controls_section();

        // 4. Answer Styling
        $this->start_controls_section('style_answer', [ 'label' => __('Answer Style', 'ahn-custom-elementor-widgets-pack'), 'tab' => Controls_Manager::TAB_STYLE ]);
        $this->add_control('a_color', [ 'label' => __('Text Color', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::COLOR, 'default' => '#3c4a63', 'selectors' => [ '{{WRAPPER}} .faq-a' => 'color: {{VALUE}};' ] ]);
        $this->add_group_control(Group_Control_Typography::get_type(), [ 'name' => 'a_typo', 'selector' => '{{WRAPPER}} .faq-a' ]);
        $this->add_responsive_control('a_padding', [ 'label' => __('Padding', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::DIMENSIONS, 'default' => [ 'top' => '0', 'right' => '24', 'bottom' => '24', 'left' => '24', 'unit' => 'px' ], 'selectors' => [ '{{WRAPPER}} .faq-a' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ] ]);
        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $wrap_class = 'ahn-faq-wrap layout-' . $settings['layout'];
        
        ?>
        <style>
            {{WRAPPER}} .ahn-faq-wrap.layout-grid { display: grid; grid-template-columns: 1.1fr 0.9fr; gap: 80px; align-items: start; }
            {{WRAPPER}} .ahn-faq-head .eyebrow-light {
                display: inline-flex;
                padding: 6px 12px;
                border-radius: 999px;
                background: rgba(47, 128, 237, 0.1);
                color: #2f80ed;
                font-size: 11px;
                font-weight: 700;
                letter-spacing: 0.1em;
                text-transform: uppercase;
                margin-bottom: 14px;
                border: 1px solid #d6e6fb;
            }
            {{WRAPPER}} .ahn-faq-head h2 { font-family: "Inter Tight", sans-serif; font-size: 42px; font-weight: 800; line-height: 1.1; margin: 0; color: #0b1f3a; letter-spacing: -0.02em; }
            {{WRAPPER}} .ahn-faq-head p { font-size: 16px; color: #3c4a63; line-height: 1.7; margin-top: 14px; }
            
            {{WRAPPER}} .faq-list { display: flex; flex-direction: column; }
            {{WRAPPER}} .faq-item { border: 1px solid #e5eaf2; border-radius: 14px; background: #fff; overflow: hidden; transition: all 0.3s cubic-bezier(0.2, 0.8, 0.2, 1); }
            {{WRAPPER}} .faq-item[open] { border-color: #2f80ed; box-shadow: 0 12px 36px rgba(47, 128, 237, 0.1); }
            
            {{WRAPPER}} .faq-q { 
                list-style: none; cursor: pointer; padding: 20px 24px; display: flex; align-items: center; justify-content: space-between; gap: 16px;
                font-family: "Inter Tight", sans-serif; font-weight: 600; font-size: 16px; color: #0b1f3a;
            }
            {{WRAPPER}} .faq-q::-webkit-details-marker { display: none; }
            
            {{WRAPPER}} .faq-q .chev { 
                width: 32px; height: 32px; border-radius: 50%; background: #f5f7fa; display: grid; place-items: center;
                transition: all 0.3s ease; font-size: 12px; color: #6b7791; flex-shrink: 0;
            }
            {{WRAPPER}} .faq-q .chev svg { width: 14px; height: 14px; fill: currentColor; }
            
            {{WRAPPER}} .faq-item[open] .faq-q .chev { background-color: #2f80ed; color: #fff; transform: rotate(0deg); }
            {{WRAPPER}} .faq-a { padding: 0 24px 24px; font-size: 15px; color: #3c4a63; line-height: 1.7; border-top: 0; }
            
            @media (max-width: 1024px) {
                {{WRAPPER}} .ahn-faq-wrap.layout-grid { grid-template-columns: 1fr; gap: 40px; }
                {{WRAPPER}} .ahn-faq-head h2 { font-size: 32px; }
            }
        </style>

        <div class="<?php echo esc_attr($wrap_class); ?>">
            <div class="ahn-faq-head">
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

            <div class="faq-list">
                <?php foreach ($settings['faqs'] as $index => $faq) : ?>
                    <details class="faq-item" <?php echo $index === 0 ? 'open' : ''; ?>>
                        <summary class="faq-q">
                            <span><?php echo esc_html($faq['question']); ?></span>
                            <span class="chev">
                                <span class="icon-normal"><?php \Elementor\Icons_Manager::render_icon($settings['icon'], ['aria-hidden' => 'true']); ?></span>
                                <span class="icon-active" style="display:none"><?php \Elementor\Icons_Manager::render_icon($settings['active_icon'], ['aria-hidden' => 'true']); ?></span>
                            </span>
                        </summary>
                        <div class="faq-a">
                            <?php echo wp_kses_post($faq['answer']); ?>
                        </div>
                    </details>
                <?php endforeach; ?>
            </div>
        </div>
        
        <script>
        (function() {
            const items = document.querySelectorAll('.faq-item');
            items.forEach(item => {
                const normal = item.querySelector('.icon-normal');
                const active = item.querySelector('.icon-active');
                
                const updateIcon = () => {
                    if (item.open) {
                        normal.style.display = 'none';
                        active.style.display = 'block';
                    } else {
                        normal.style.display = 'block';
                        active.style.display = 'none';
                    }
                };
                
                updateIcon(); // Initial state
                item.addEventListener('toggle', updateIcon);
            });
        })();
        </script>
        <?php
    }
}
