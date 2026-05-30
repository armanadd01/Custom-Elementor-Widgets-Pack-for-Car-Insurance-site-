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

class Ahn_Custom_Workflow_Widget extends Widget_Base {
    public function get_name() {
        return 'ahn_workflow';
    }

    public function get_title() {
        return __('Detailed Workflow', 'ahn-custom-elementor-widgets-pack');
    }

    public function get_icon() {
        return 'eicon-column';
    }

    public function get_categories() {
        return ['ahn-custom'];
    }

    public function get_style_depends() {
        return ['ahn-custom-elementor-widgets-pack'];
    }

    protected function register_controls() {
        // --- CONTENT ---
        $this->start_controls_section('section_workflow', [ 'label' => __('Workflow Items', 'ahn-custom-elementor-widgets-pack') ]);

        $repeater = new Repeater();
        $repeater->add_control('title', [ 'label' => __('Title', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::TEXT, 'default' => __('Instant binding at the counter', 'ahn-custom-elementor-widgets-pack') ]);
        $repeater->add_control('desc', [ 'label' => __('Description', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::TEXTAREA, 'default' => __('Forgot to get insurance before leaving? No problem.', 'ahn-custom-elementor-widgets-pack') ]);
        $repeater->add_control('image', [ 'label' => __('Image', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => 'https://images.unsplash.com/photo-1449965408869-eaa3f722e40d?auto=format&fit=crop&w=1200&q=80' ] ]);
        $repeater->add_control('features', [ 'label' => __('Features (one per line)', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::TEXTAREA, 'default' => "No waiting periods\nDigital certificate\nAccepted widely" ]);
        $repeater->add_control('pos', [ 'label' => __('Image Position', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::SELECT, 'options' => [ 'left' => 'Left (Image Left)', 'right' => 'Right (Image Right)' ], 'default' => 'left' ]);

        $this->add_control('items', [
            'label' => __('Workflow Items', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::REPEATER,
            'fields' => $repeater->get_controls(),
            'default' => [
                ['title' => 'Instant binding', 'pos' => 'left'],
                ['title' => 'Total flexibility', 'pos' => 'right'],
            ],
            'title_field' => '{{{ title }}}',
        ]);

        $this->end_controls_section();

        // --- STYLE ---
        $this->start_controls_section('style_section', [ 'label' => __('Section Style', 'ahn-custom-elementor-widgets-pack'), 'tab' => Controls_Manager::TAB_STYLE ]);
        $this->add_group_control(Group_Control_Background::get_type(), [ 'name' => 'section_bg', 'selector' => '{{WRAPPER}} .ahn-workflow-section' ]);
        $this->add_responsive_control('section_padding', [ 'label' => __('Padding', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::DIMENSIONS, 'selectors' => [ '{{WRAPPER}} .ahn-workflow-section' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ] ]);
        $this->end_controls_section();

        $this->start_controls_section('style_item', [ 'label' => __('Workflow Item Style', 'ahn-custom-elementor-widgets-pack'), 'tab' => Controls_Manager::TAB_STYLE ]);
        $this->add_responsive_control('item_spacing', [ 'label' => __('Spacing Between Items', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::SLIDER, 'range' => ['px' => ['min' => 0, 'max' => 200]], 'default' => ['size' => 120, 'unit' => 'px'], 'selectors' => [ '{{WRAPPER}} .workflow-item' => 'margin-bottom: {{SIZE}}{{UNIT}};' ] ]);
        
        $this->add_control('title_color', [ 'label' => __('Title Color', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .workflow-content h2' => 'color: {{VALUE}};' ] ]);
        $this->add_group_control(Group_Control_Typography::get_type(), [ 'name' => 'title_typo', 'selector' => '{{WRAPPER}} .workflow-content h2' ]);
        
        $this->add_control('desc_color', [ 'label' => __('Description Color', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .workflow-content p' => 'color: {{VALUE}};' ] ]);
        $this->add_group_control(Group_Control_Typography::get_type(), [ 'name' => 'desc_typo', 'selector' => '{{WRAPPER}} .workflow-content p' ]);

        $this->add_control('image_radius', [ 'label' => __('Image Border Radius', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::SLIDER, 'range' => ['px' => ['min' => 0, 'max' => 100]], 'default' => ['size' => 24, 'unit' => 'px'], 'selectors' => [ '{{WRAPPER}} .workflow-image' => 'border-radius: {{SIZE}}{{UNIT}};' ] ]);
        $this->add_group_control(Group_Control_Box_Shadow::get_type(), [ 'name' => 'image_shadow', 'selector' => '{{WRAPPER}} .workflow-image' ]);

        $this->add_control('feat_icon_color', [ 'label' => __('Feature Icon Color', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::COLOR, 'default' => '#2f80ed', 'selectors' => [ '{{WRAPPER}} .workflow-list li svg' => 'color: {{VALUE}};' ], 'separator' => 'before' ]);
        $this->add_control('feat_text_color', [ 'label' => __('Feature Text Color', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .workflow-list li' => 'color: {{VALUE}};' ] ]);

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        ?>
        <style>
            {{WRAPPER}} .ahn-workflow-section { padding: 48px 0; }
            {{WRAPPER}} .workflow-item { display: grid; grid-template-columns: 1.1fr 0.9fr; gap: 80px; align-items: center; }
            
            /* Explicit positioning fix */
            {{WRAPPER}} .workflow-item.pos-left { grid-template-columns: 1.1fr 0.9fr; }
            {{WRAPPER}} .workflow-item.pos-left .workflow-image { order: 1; }
            {{WRAPPER}} .workflow-item.pos-left .workflow-content { order: 2; }
            
            {{WRAPPER}} .workflow-item.pos-right { grid-template-columns: 0.9fr 1.1fr; }
            {{WRAPPER}} .workflow-item.pos-right .workflow-image { order: 2; }
            {{WRAPPER}} .workflow-item.pos-right .workflow-content { order: 1; }
            
            {{WRAPPER}} .workflow-image { position: relative; aspect-ratio: 16/10; overflow: hidden; background: #0e2647; box-shadow: 0 24px 60px rgba(11, 31, 58, 0.18); border-radius: 24px; }
            {{WRAPPER}} .workflow-image .ph { width: 100%; height: 100%; background-size: cover; background-position: center; transition: transform 0.8s ease; }
            {{WRAPPER}} .workflow-item:hover .ph { transform: scale(1.05); }
            
            {{WRAPPER}} .workflow-content h2 { font-family: "Inter Tight", sans-serif; font-size: 36px; font-weight: 700; margin-bottom: 20px; line-height: 1.15; color: #0b1f3a; }
            {{WRAPPER}} .workflow-content p { font-size: 16px; margin-bottom: 24px; color: #3c4a63; line-height: 1.7; }
            
            {{WRAPPER}} .workflow-list { list-style: none; padding: 0; display: flex; flex-direction: column; gap: 16px; }
            {{WRAPPER}} .workflow-list li { display: flex; align-items: center; gap: 12px; font-weight: 500; color: #0b1f3a; font-size: 15px; }
            {{WRAPPER}} .workflow-list li svg { color: #2f80ed; flex-shrink: 0; }
            
            @media (max-width: 1024px) {
                {{WRAPPER}} .workflow-item { grid-template-columns: 1fr !important; gap: 40px; }
                {{WRAPPER}} .workflow-item .workflow-image { order: 1 !important; }
                {{WRAPPER}} .workflow-item .workflow-content { order: 2 !important; }
                {{WRAPPER}} .workflow-content h2 { font-size: 28px; }
            }
        </style>

        <section class="ahn-workflow-section">
            <div class="container">
                <?php foreach ($settings['items'] as $item) : 
                    $img_url = !empty($item['image']['url']) ? esc_url($item['image']['url']) : '';
                    ?>
                    <div class="workflow-item pos-<?php echo esc_attr($item['pos']); ?>">
                        <div class="workflow-image">
                            <div class="ph" style="background-image: url('<?php echo $img_url; ?>')"></div>
                        </div>
                        <div class="workflow-content">
                            <h2><?php echo esc_html($item['title']); ?></h2>
                            <p><?php echo wp_kses_post($item['desc']); ?></p>
                            <?php if (!empty($item['features'])) : 
                                $features = explode("\n", str_replace("\r", "", $item['features']));
                                ?>
                                <ul class="workflow-list">
                                    <?php foreach ($features as $feature) : if (empty(trim($feature))) continue; ?>
                                        <li>
                                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M20 6L9 17l-5-5"/>
                                            </svg> 
                                            <?php echo esc_html(trim($feature)); ?>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
        <?php
    }
}
