<?php
if (!defined('ABSPATH')) {
    exit;
}

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use Elementor\Widget_Base;

class Ahn_Custom_Stats_Widget extends Widget_Base {
    public function get_name() {
        return 'ahn_stats';
    }

    public function get_title() {
        return __('Statistics Row', 'ahn-custom-elementor-widgets-pack');
    }

    public function get_icon() {
        return 'eicon-counter';
    }

    public function get_categories() {
        return ['ahn-custom'];
    }

    public function get_keywords() {
        return ['stats', 'counter', 'numbers', 'achievements'];
    }

    public function get_style_depends() {
        return ['ahn-custom-elementor-widgets-pack'];
    }

    protected function register_controls() {
        $this->start_controls_section('section_stats', [
            'label' => __('Statistics', 'ahn-custom-elementor-widgets-pack'),
        ]);

        $repeater = new Repeater();

        $repeater->add_control('stat_num', [
            'label' => __('Number', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::TEXT,
            'default' => '50k+',
        ]);

        $repeater->add_control('stat_label', [
            'label' => __('Label', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::TEXT,
            'default' => 'Happy Drivers',
        ]);

        $this->add_control('stats', [
            'label' => __('Stats List', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::REPEATER,
            'fields' => $repeater->get_controls(),
            'default' => [
                ['stat_num' => '50k+', 'stat_label' => 'Happy Drivers'],
                ['stat_num' => '1.2k+', 'stat_label' => 'Partner Locations'],
                ['stat_num' => '$2M+', 'stat_label' => 'Claims Paid'],
                ['stat_num' => '4.9/5', 'stat_label' => 'Customer Rating'],
            ],
            'title_field' => '{{{ stat_label }}}',
        ]);

        $this->end_controls_section();

        // STYLE SECTION
        $this->start_controls_section('section_style', [
            'label' => __('Style', 'ahn-custom-elementor-widgets-pack'),
            'tab' => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_responsive_control('gap', [
            'label' => __('Gap between items', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::SLIDER,
            'default' => ['size' => 80, 'unit' => 'px'],
            'selectors' => ['{{WRAPPER}} .stats-row' => 'gap: {{SIZE}}{{UNIT}};'],
        ]);

        $this->add_control('num_color', [
            'label' => __('Number Color', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'default' => '#2f80ed',
            'selectors' => ['{{WRAPPER}} .stat-num' => 'color: {{VALUE}};'],
        ]);

        $this->add_control('label_color', [
            'label' => __('Label Color', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'default' => '#6b7791',
            'selectors' => ['{{WRAPPER}} .stat-label' => 'color: {{VALUE}};'],
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        ?>
        <style>
            {{WRAPPER}} .ahn-stats-widget { padding: 24px 0; }
            {{WRAPPER}} .stats-row { display: flex; align-items: center; justify-content: center; flex-wrap: wrap; }
            {{WRAPPER}} .stat-item { text-align: center; }
            {{WRAPPER}} .stat-num { font-family: "Inter Tight", sans-serif; font-size: 30px; font-weight: 800; color: #2f80ed; letter-spacing: -0.04em; line-height: 1; margin-bottom: 8px; }
            {{WRAPPER}} .stat-label { font-size: 12px; color: #6b7791; font-weight: 500; text-transform: uppercase; letter-spacing: 0.05em; }
        </style>
        <div class="ahn-stats-widget">
            <div class="stats-row">
                <?php foreach ($settings['stats'] as $item) : ?>
                    <div class="stat-item">
                        <div class="stat-num"><?php echo esc_html($item['stat_num']); ?></div>
                        <div class="stat-label"><?php echo esc_html($item['stat_label']); ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php
    }
}
