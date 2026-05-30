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

class Ahn_Custom_Counter_Widget extends Widget_Base {
    public function get_name() {
        return 'ahn_counter';
    }

    public function get_title() {
        return __('Premium Counter', 'ahn-custom-elementor-widgets-pack');
    }

    public function get_icon() {
        return 'eicon-counter';
    }

    public function get_categories() {
        return ['ahn-custom'];
    }

    public function get_keywords() {
        return ['counter', 'stats', 'numbers', 'achievements', 'metrics'];
    }

    public function get_script_depends() {
        return ['ahn-custom-elementor-widgets-pack'];
    }

    public function get_style_depends() {
        return ['ahn-custom-elementor-widgets-pack'];
    }

    protected function register_controls() {
        $this->start_controls_section('content', [ 'label' => __('Counter Data', 'ahn-custom-elementor-widgets-pack') ]);

        $this->add_control('preset', [
            'label' => __('Layout Style', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::SELECT,
            'options' => [
                'classic' => __('Classic Centered', 'ahn-custom-elementor-widgets-pack'),
                'card' => __('Modern Card', 'ahn-custom-elementor-widgets-pack'),
                'inline' => __('Inline (Icon Left)', 'ahn-custom-elementor-widgets-pack'),
            ],
            'default' => 'classic',
        ]);

        $this->add_control('starting_number', [
            'label' => __('Starting Number', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::NUMBER,
            'default' => 0,
        ]);

        $this->add_control('ending_number', [
            'label' => __('Ending Number', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::NUMBER,
            'default' => 50000,
        ]);

        $this->add_control('prefix', [
            'label' => __('Prefix', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::TEXT,
            'default' => '',
        ]);

        $this->add_control('suffix', [
            'label' => __('Suffix', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::TEXT,
            'default' => '+',
        ]);

        $this->add_control('duration', [
            'label' => __('Animation Duration (ms)', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::NUMBER,
            'default' => 2000,
            'min' => 100,
            'step' => 100,
        ]);

        $this->add_control('label', [
            'label' => __('Label', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::TEXT,
            'default' => __('Happy Drivers', 'ahn-custom-elementor-widgets-pack'),
        ]);

        $this->add_control('icon', [
            'label' => __('Icon (Optional)', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::ICONS,
        ]);

        $this->end_controls_section();

        // STYLE TAB
        $this->start_controls_section('style_number', [ 'label' => __('Number Style', 'ahn-custom-elementor-widgets-pack'), 'tab' => Controls_Manager::TAB_STYLE ]);

        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'num_typography',
            'selector' => '{{WRAPPER}} .ahn-counter-val',
        ]);

        $this->add_control('num_color', [
            'label' => __('Color', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'default' => '#0b1f3a',
            'selectors' => [ '{{WRAPPER}} .ahn-counter-val' => 'color: {{VALUE}};' ],
        ]);

        $this->add_control('gradient_text', [
            'label' => __('Gradient Number?', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::SWITCHER,
            'default' => 'no',
        ]);

        $this->add_control('grad_start', [
            'label' => __('Gradient Start', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'default' => '#2f80ed',
            'condition' => [ 'gradient_text' => 'yes' ],
            'selectors' => [ '{{WRAPPER}} .grad-on' => 'background-image: linear-gradient(135deg, {{VALUE}} 0%, {{grad_end.VALUE}} 100%);' ],
        ]);

        $this->add_control('grad_end', [
            'label' => __('Gradient End', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'default' => '#1f6fe0',
            'condition' => [ 'gradient_text' => 'yes' ],
            'selectors' => [ '{{WRAPPER}} .grad-on' => 'background-image: linear-gradient(135deg, {{grad_start.VALUE}} 0%, {{VALUE}} 100%);' ],
        ]);

        $this->end_controls_section();

        $this->start_controls_section('style_label', [ 'label' => __('Label Style', 'ahn-custom-elementor-widgets-pack'), 'tab' => Controls_Manager::TAB_STYLE ]);

        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'label_typography',
            'selector' => '{{WRAPPER}} .ahn-counter-label',
        ]);

        $this->add_control('label_color', [
            'label' => __('Color', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'default' => '#6b7791',
            'selectors' => [ '{{WRAPPER}} .ahn-counter-label' => 'color: {{VALUE}};' ],
        ]);

        $this->end_controls_section();

        $this->start_controls_section('style_box', [ 'label' => __('Card / Box Style', 'ahn-custom-elementor-widgets-pack'), 'tab' => Controls_Manager::TAB_STYLE ]);

        $this->add_group_control(Group_Control_Background::get_type(), [
            'name' => 'box_bg',
            'selector' => '{{WRAPPER}} .ahn-counter-card',
        ]);

        $this->add_group_control(Group_Control_Border::get_type(), [
            'name' => 'box_border',
            'selector' => '{{WRAPPER}} .ahn-counter-card',
        ]);

        $this->add_group_control(Group_Control_Box_Shadow::get_type(), [
            'name' => 'box_shadow',
            'selector' => '{{WRAPPER}} .ahn-counter-card',
        ]);

        $this->add_responsive_control('box_padding', [
            'label' => __('Padding', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::DIMENSIONS,
            'selectors' => [ '{{WRAPPER}} .ahn-counter-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $grad_class = $settings['gradient_text'] === 'yes' ? 'grad-on' : '';
        
        ?>
        <style>
            {{WRAPPER}} .ahn-counter-card { 
                display: flex; 
                flex-direction: column; 
                gap: 8px; 
                transition: all 0.3s ease;
            }
            {{WRAPPER}} .style-classic { text-align: center; align-items: center; }
            {{WRAPPER}} .style-card { 
                padding: 32px 24px; 
                background: #fff; 
                border-radius: 20px; 
                border: 1px solid #e5eaf2;
                text-align: center;
                align-items: center;
            }
            {{WRAPPER}} .style-card:hover { transform: translateY(-5px); box-shadow: 0 12px 36px rgba(11, 31, 58, 0.08); }
            
            {{WRAPPER}} .style-inline { flex-direction: row; align-items: center; gap: 16px; text-align: left; }
            
            {{WRAPPER}} .ahn-counter-val {
                font-family: "Inter Tight", sans-serif;
                font-weight: 800;
                font-size: 42px;
                line-height: 1;
                letter-spacing: -0.02em;
                color: #0b1f3a;
            }
            {{WRAPPER}} .grad-on {
                background-image: linear-gradient(135deg, #2f80ed 0%, #1f6fe0 100%);
                -webkit-background-clip: text;
                background-clip: text;
                -webkit-text-fill-color: transparent;
            }
            {{WRAPPER}} .ahn-counter-label {
                font-size: 14px;
                font-weight: 600;
                color: #6b7791;
                text-transform: uppercase;
                letter-spacing: 0.05em;
            }
            {{WRAPPER}} .ahn-counter-icon { font-size: 32px; color: #2f80ed; margin-bottom: 12px; }
            {{WRAPPER}} .style-inline .ahn-counter-icon { margin-bottom: 0; }
        </style>

        <div class="ahn-counter-card style-<?php echo esc_attr($settings['preset']); ?>">
            <?php if (!empty($settings['icon']['value'])) : ?>
                <div class="ahn-counter-icon">
                    <?php \Elementor\Icons_Manager::render_icon($settings['icon'], ['aria-hidden' => 'true']); ?>
                </div>
            <?php endif; ?>

            <div class="ahn-counter-body">
                <div class="ahn-counter-val <?php echo esc_attr($grad_class); ?>"
                     data-start="<?php echo esc_attr($settings['starting_number']); ?>"
                     data-end="<?php echo esc_attr($settings['ending_number']); ?>"
                     data-duration="<?php echo esc_attr($settings['duration']); ?>"
                     data-prefix="<?php echo esc_attr($settings['prefix']); ?>"
                     data-suffix="<?php echo esc_attr($settings['suffix']); ?>">
                    <?php echo esc_html($settings['prefix'] . $settings['ending_number'] . $settings['suffix']); ?>
                </div>
                <?php if (!empty($settings['label'])) : ?>
                    <div class="ahn-counter-label"><?php echo esc_html($settings['label']); ?></div>
                <?php endif; ?>
            </div>
        </div>

        <script>
        (function() {
            const counters = document.querySelectorAll('.ahn-counter-val');
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const target = entry.target;
                        const start = parseInt(target.dataset.start);
                        const end = parseInt(target.dataset.end);
                        const duration = parseInt(target.dataset.duration);
                        const prefix = target.dataset.prefix;
                        const suffix = target.dataset.suffix;
                        
                        let startTimestamp = null;
                        const step = (timestamp) => {
                            if (!startTimestamp) startTimestamp = timestamp;
                            const progress = Math.min((timestamp - startTimestamp) / duration, 1);
                            const currentVal = Math.floor(progress * (end - start) + start);
                            target.innerText = prefix + currentVal.toLocaleString() + suffix;
                            if (progress < 1) {
                                window.requestAnimationFrame(step);
                            }
                        };
                        window.requestAnimationFrame(step);
                        observer.unobserve(target);
                    }
                });
            }, { threshold: 0.5 });
            
            counters.forEach(c => observer.observe(c));
        })();
        </script>
        <?php
    }
}
