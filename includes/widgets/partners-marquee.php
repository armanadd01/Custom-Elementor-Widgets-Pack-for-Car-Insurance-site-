<?php
if (!defined('ABSPATH')) {
    exit;
}

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use Elementor\Widget_Base;

class Ahn_Custom_Elementor_Partners_Marquee_Widget extends Widget_Base {
    public function get_name() {
        return 'ahn_custom_partners_marquee';
    }

    public function get_title() {
        return __('Partners Marquee', 'ahn-custom-elementor-widgets-pack');
    }

    public function get_icon() {
        return 'eicon-slider-album';
    }

    public function get_categories() {
        return ['ahn-custom'];
    }

    public function get_keywords() {
        return ['partners', 'marquee', 'logos', 'carousel', 'track'];
    }

    public function get_script_depends() {
        return ['ahn-custom-elementor-widgets-pack'];
    }

    public function get_style_depends() {
        return ['ahn-custom-elementor-widgets-pack'];
    }

    protected function register_controls() {
        $this->start_controls_section(
            'section_content',
            [
                'label' => __('Content', 'ahn-custom-elementor-widgets-pack'),
            ]
        );

        $this->add_control(
            'eyebrow',
            [
                'label' => __('Eyebrow', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::TEXT,
                'default' => __('Verified Network', 'ahn-custom-elementor-widgets-pack'),
            ]
        );

        $this->add_control(
            'title_tag',
            [
                'label' => __('Title HTML tag', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'h1' => __('H1', 'ahn-custom-elementor-widgets-pack'),
                    'h2' => __('H2', 'ahn-custom-elementor-widgets-pack'),
                    'h3' => __('H3', 'ahn-custom-elementor-widgets-pack'),
                    'h4' => __('H4', 'ahn-custom-elementor-widgets-pack'),
                    'h5' => __('H5', 'ahn-custom-elementor-widgets-pack'),
                    'h6' => __('H6', 'ahn-custom-elementor-widgets-pack'),
                    'p' => __('Paragraph', 'ahn-custom-elementor-widgets-pack'),
                    'span' => __('Span', 'ahn-custom-elementor-widgets-pack'),
                ],
                'default' => 'h2',
            ]
        );

        $this->add_control(
            'title',
            [
                'label' => __('Title', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::TEXTAREA,
                'default' => __('Accepted by <em>1,200+</em> rental partners nationwide', 'ahn-custom-elementor-widgets-pack'),
            ]
        );

        $this->add_control(
            'subtitle',
            [
                'label' => __('Subtitle', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::WYSIWYG,
                'default' => __('Our coverage is recognized wherever your journey takes you', 'ahn-custom-elementor-widgets-pack'),
            ]
        );

        $repeater = new Repeater();

        $repeater->add_control(
            'partner_name',
            [
                'label' => __('Partner name', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::TEXT,
                'default' => __('Driveline', 'ahn-custom-elementor-widgets-pack'),
            ]
        );

        $repeater->add_control(
            'partner_icon_type',
            [
                'label' => __('Icon type', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::SELECT,
                'default' => 'default',
                'options' => [
                    'default' => __('Default icon', 'ahn-custom-elementor-widgets-pack'),
                    'custom' => __('Custom upload', 'ahn-custom-elementor-widgets-pack'),
                ],
            ]
        );

        $repeater->add_control(
            'partner_icon',
            [
                'label' => __('Icon style', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::SELECT,
                'default' => 'check-circle',
                'options' => [
                    'check-circle' => __('Check circle', 'ahn-custom-elementor-widgets-pack'),
                    'shield' => __('Shield', 'ahn-custom-elementor-widgets-pack'),
                    'hexagon' => __('Hexagon', 'ahn-custom-elementor-widgets-pack'),
                    'star' => __('Star', 'ahn-custom-elementor-widgets-pack'),
                ],
                'condition' => [
                    'partner_icon_type' => 'default',
                ],
            ]
        );

        $repeater->add_control(
            'partner_icon_custom',
            [
                'label' => __('Custom icon', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => '',
                ],
                'condition' => [
                    'partner_icon_type' => 'custom',
                ],
            ]
        );

        $repeater->add_control(
            'verified_text',
            [
                'label' => __('Verified label', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::TEXT,
                'default' => __('Verified', 'ahn-custom-elementor-widgets-pack'),
            ]
        );

        $this->add_control(
            'partners',
            [
                'label' => __('Partner cards', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'partner_name' => __('Driveline', 'ahn-custom-elementor-widgets-pack'),
                        'partner_icon_type' => 'default',
                        'partner_icon' => 'check-circle',
                        'verified_text' => __('Verified', 'ahn-custom-elementor-widgets-pack'),
                    ],
                    [
                        'partner_name' => __('Roadmark', 'ahn-custom-elementor-widgets-pack'),
                        'partner_icon_type' => 'default',
                        'partner_icon' => 'shield',
                        'verified_text' => __('Verified', 'ahn-custom-elementor-widgets-pack'),
                    ],
                    [
                        'partner_name' => __('Atlas Rentals', 'ahn-custom-elementor-widgets-pack'),
                        'partner_icon_type' => 'default',
                        'partner_icon' => 'hexagon',
                        'verified_text' => __('Verified', 'ahn-custom-elementor-widgets-pack'),
                    ],
                    [
                        'partner_name' => __('Beltway', 'ahn-custom-elementor-widgets-pack'),
                        'partner_icon_type' => 'default',
                        'partner_icon' => 'star',
                        'verified_text' => __('Verified', 'ahn-custom-elementor-widgets-pack'),
                    ],
                    [
                        'partner_name' => __('Northstar', 'ahn-custom-elementor-widgets-pack'),
                        'partner_icon_type' => 'default',
                        'partner_icon' => 'check-circle',
                        'verified_text' => __('Verified', 'ahn-custom-elementor-widgets-pack'),
                    ],
                ],
                'title_field' => '{{{ partner_name }}}',
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_marquee',
            [
                'label' => __('Marquee', 'ahn-custom-elementor-widgets-pack'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'speed',
            [
                'label' => __('Scroll duration', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::NUMBER,
                'default' => 32,
                'min' => 4,
                'max' => 120,
                'step' => 1,
                'suffix' => __('s', 'ahn-custom-elementor-widgets-pack'),
            ]
        );

        $this->add_control(
            'pause_on_hover',
            [
                'label' => __('Pause on hover', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => __('Yes', 'ahn-custom-elementor-widgets-pack'),
                'label_off' => __('No', 'ahn-custom-elementor-widgets-pack'),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'infinite_loop',
            [
                'label' => __('Infinite loop scroll', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => __('Enabled', 'ahn-custom-elementor-widgets-pack'),
                'label_off' => __('Disabled', 'ahn-custom-elementor-widgets-pack'),
                'return_value' => 'yes',
                'default' => 'yes',
                'description' => __('Enable continuous scrolling animation', 'ahn-custom-elementor-widgets-pack'),
            ]
        );

        $this->add_control(
            'show_stats',
            [
                'label' => __('Show stats row', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => __('Show', 'ahn-custom-elementor-widgets-pack'),
                'label_off' => __('Hide', 'ahn-custom-elementor-widgets-pack'),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $stats_repeater = new Repeater();
        $stats_repeater->add_control(
            'stat_number',
            [
                'label' => __('Number', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::TEXT,
                'default' => __('1,200+', 'ahn-custom-elementor-widgets-pack'),
            ]
        );

        $stats_repeater->add_control(
            'stat_label',
            [
                'label' => __('Label', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::TEXT,
                'default' => __('Partner locations', 'ahn-custom-elementor-widgets-pack'),
            ]
        );

        $this->add_control(
            'stats',
            [
                'label' => __('Statistics', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::REPEATER,
                'fields' => $stats_repeater->get_controls(),
                'default' => [
                    [
                        'stat_number' => __('1,200+', 'ahn-custom-elementor-widgets-pack'),
                        'stat_label' => __('Partner locations', 'ahn-custom-elementor-widgets-pack'),
                    ],
                    [
                        'stat_number' => __('50+', 'ahn-custom-elementor-widgets-pack'),
                        'stat_label' => __('States covered', 'ahn-custom-elementor-widgets-pack'),
                    ],
                    [
                        'stat_number' => __('98%', 'ahn-custom-elementor-widgets-pack'),
                        'stat_label' => __('Acceptance rate', 'ahn-custom-elementor-widgets-pack'),
                    ],
                ],
                'title_field' => '{{{ stat_label }}}',
                'condition' => [
                    'show_stats' => 'yes',
                ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_style_general',
            [
                'label' => __('Style', 'ahn-custom-elementor-widgets-pack'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'wrapper_bg_color',
            [
                'label' => __('Widget background', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::COLOR,
                'default' => '#f7fbff',
                'selectors' => [
                    '{{WRAPPER}}' => 'background: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'color_eyebrow',
            [
                'label' => __('Eyebrow color', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::COLOR,
                'default' => '#2f80ed',
                'selectors' => [
                    '{{WRAPPER}} .partners-eyebrow' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'color_title',
            [
                'label' => __('Title color', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::COLOR,
                'default' => '#102a43',
                'selectors' => [
                    '{{WRAPPER}} .partners-title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'title_typography',
                'selector' => '{{WRAPPER}} .partners-title',
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'subtitle_typography',
                'selector' => '{{WRAPPER}} .partners-sub',
            ]
        );

        $this->add_control(
            'color_subtitle',
            [
                'label' => __('Subtitle color', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::COLOR,
                'default' => '#6b7a91',
                'selectors' => [
                    '{{WRAPPER}} .partners-sub' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'color_card_bg',
            [
                'label' => __('Card background', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .partner-card' => 'background: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'color_card_border',
            [
                'label' => __('Card border', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::COLOR,
                'default' => '#e7eff7',
                'selectors' => [
                    '{{WRAPPER}} .partner-card' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'color_card_text',
            [
                'label' => __('Card text', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::COLOR,
                'default' => '#243b53',
                'selectors' => [
                    '{{WRAPPER}} .partner-name, {{WRAPPER}} .partner-verified' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'color_icon_bg',
            [
                'label' => __('Icon background', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::COLOR,
                'default' => '#ecf4ff',
                'selectors' => [
                    '{{WRAPPER}} .partner-icon' => 'background: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'color_icon',
            [
                'label' => __('Icon color', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::COLOR,
                'default' => '#2f80ed',
                'selectors' => [
                    '{{WRAPPER}} .partner-icon, {{WRAPPER}} .partner-icon svg' => 'color: {{VALUE}}; fill: currentColor; stroke: currentColor;',
                ],
            ]
        );

        $this->add_control(
            'color_icon_hover_bg',
            [
                'label' => __('Icon hover background', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::COLOR,
                'default' => '#2f80ed',
                'selectors' => [
                    '{{WRAPPER}} .partner-card:hover .partner-icon' => 'background: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'color_icon_hover',
            [
                'label' => __('Icon hover color', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .partner-card:hover .partner-icon, {{WRAPPER}} .partner-card:hover .partner-icon svg' => 'color: {{VALUE}}; fill: currentColor; stroke: currentColor;',
                ],
            ]
        );

        $this->add_control(
            'card_border_radius',
            [
                'label' => __('Card border radius', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 80,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'size' => 20,
                    'unit' => 'px',
                ],
                'selectors' => [
                    '{{WRAPPER}} .partner-card' => 'border-radius: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    private function get_partner_icon_svg($icon) {
        switch ($icon) {
            case 'shield':
                return '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M3 7.5h18M3 7.5l3-3h12l3 3M5 7.5v11a1.5 1.5 0 0 0 1.5 1.5h11A1.5 1.5 0 0 0 19 18.5v-11" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>';
            case 'hexagon':
                return '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.8"/><path d="M3.5 12h17M12 3.5c3 3 3 14 0 17M12 3.5c-3 3-3 14 0 17" stroke="currentColor" stroke-width="1.6"/></svg>';
            case 'star':
                return '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 2.5l2.6 6.4 6.9.5-5.3 4.5 1.7 6.7L12 17l-5.9 3.6 1.7-6.7-5.3-4.5 6.9-.5L12 2.5Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/></svg>';
            case 'check-circle':
            default:
                return '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.8"/><path d="M7 12l3 3 7-7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>';
        }
    }

    private function get_partner_icon_html($partner) {
        if (!empty($partner['partner_icon_type']) && $partner['partner_icon_type'] === 'custom' && !empty($partner['partner_icon_custom']['url'])) {
            $url = esc_url($partner['partner_icon_custom']['url']);
            return sprintf('<img src="%s" alt="%s" loading="lazy" />', $url, esc_attr($partner['partner_name']));
        }

        return $this->get_partner_icon_svg($partner['partner_icon'] ?? 'check-circle');
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $pause_class = $settings['pause_on_hover'] === 'yes' ? 'pause-on-hover' : '';
        $infinite_loop = $settings['infinite_loop'] === 'yes';
        $loop_class = $infinite_loop ? 'infinite-loop' : '';
        $title = wp_kses($settings['title'], [ 'em' => [] ]);
        
        $animation_style = '';
        if ($infinite_loop) {
            $animation_style = sprintf(
                'animation-duration: %fs; animation-iteration-count: infinite; animation-timing-function: linear;',
                floatval($settings['speed'])
            );
        } else {
            $animation_style = sprintf('animation-duration: %fs;', floatval($settings['speed']));
        }
        ?>
        <style>
            {{WRAPPER}} .ahn-custom-partners-marquee-widget {
                --bg: #f7fbff;
                --ink: #102a43;
                --ink-2: #243b53;
                --ink-3: #6b7a91;
                --blue: #2f80ed;
                --blue-soft: rgba(47, 128, 237, 0.1);
                --white: #ffffff;
                --line-2: #e7eff7;
                --blue-2: #2f80ed;
                margin: 0 auto;
                padding: 36px 0;
            }

            {{WRAPPER}} .partners-head {
                text-align: center;
                margin-bottom: 48px;
            }

            {{WRAPPER}} .partners-eyebrow {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                background: var(--blue-soft);
                color: var(--blue-2);
                font-size: 10.5px;
                font-weight: 700;
                letter-spacing: 0.16em;
                text-transform: uppercase;
                padding: 5px 14px 5px 10px;
                border-radius: 100px;
                border: 1px solid rgba(47, 128, 237, 0.22);
                margin-bottom: 18px;
            }

            {{WRAPPER}} .partners-title {
                font-family: "Inter Tight", system-ui, sans-serif;
                font-size: 36px;
                font-weight: 800;
                color: var(--ink);
                letter-spacing: -0.035em;
                line-height: 1.12;
                margin: 0;
            }

            {{WRAPPER}} .partners-title em {
                font-style: normal;
                color: var(--blue);
            }

            {{WRAPPER}} .partners-sub {
                margin-top: 12px;
                font-size: 15px;
                color: var(--ink-3);
                font-weight: 400;
                max-width: 680px;
                margin-left: auto;
                margin-right: auto;
            }

            {{WRAPPER}} .partners-track-wrap {
                position: relative;
                margin: 0 -40px;
            }

            {{WRAPPER}} .partners-track-wrap::before,
            {{WRAPPER}} .partners-track-wrap::after {
                content: "";
                position: absolute;
                top: 0;
                bottom: 0;
                width: 160px;
                z-index: 2;
                pointer-events: none;
            }

            {{WRAPPER}} .partners-track-wrap::before {
                left: 0;
                background: linear-gradient(90deg, var(--bg) 0%, transparent 100%);
            }

            {{WRAPPER}} .partners-track-wrap::after {
                right: 0;
                background: linear-gradient(270deg, var(--bg) 0%, transparent 100%);
            }

            {{WRAPPER}} .partners-track {
                display: flex;
                gap: 16px;
                padding: 10px 0 14px;
                animation: partners-scroll linear;
                width: max-content;
            }

            {{WRAPPER}} .partners-track.pause-on-hover:hover {
                animation-play-state: paused;
            }

            @keyframes partners-scroll {
                from {
                    transform: translateX(0);
                }
                to {
                    transform: translateX(-50%);
                }
            }

            {{WRAPPER}} .partner-card {
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 10px;
                background: var(--white);
                border: 1px solid var(--line-2);
                border-radius: 20px;
                padding: 26px 34px 22px;
                min-width: 170px;
                box-shadow:
                    0 2px 10px rgba(11, 31, 58, 0.05),
                    0 1px 2px rgba(11, 31, 58, 0.04);
                flex-shrink: 0;
                position: relative;
                overflow: hidden;
                transition:
                    box-shadow 0.28s ease,
                    transform 0.28s ease,
                    border-color 0.28s ease;
                cursor: default;
            }

            {{WRAPPER}} .partner-card::after {
                content: "";
                position: absolute;
                inset: 0;
                background: linear-gradient(
                    135deg,
                    rgba(47, 128, 237, 0.06) 0%,
                    transparent 60%
                );
                opacity: 0;
                transition: opacity 0.3s ease;
            }

            {{WRAPPER}} .partner-card:hover {
                box-shadow:
                    0 12px 36px rgba(47, 128, 237, 0.14),
                    0 2px 6px rgba(11, 31, 58, 0.06);
                transform: translateY(-5px);
                border-color: rgba(47, 128, 237, 0.28);
            }

            {{WRAPPER}} .partner-card:hover::after {
                opacity: 1;
            }

            {{WRAPPER}} .partner-icon {
                width: 48px;
                height: 48px;
                border-radius: 14px;
                background: var(--blue-soft);
                color: var(--blue-2);
                display: grid;
                place-items: center;
                flex-shrink: 0;
                position: relative;
                z-index: 1;
                transition:
                    background 0.28s ease,
                    color 0.28s ease,
                    transform 0.32s ease;
            }

            {{WRAPPER}} .partner-icon img {
                width: 100%;
                height: 100%;
                object-fit: contain;
                display: block;
            }

            {{WRAPPER}} .partner-card:hover .partner-icon {
                background: var(--blue);
                color: #fff;
                transform: scale(1.1) rotate(-5deg);
            }

            {{WRAPPER}} .partner-name {
                font-family: "Inter Tight", system-ui, sans-serif;
                font-weight: 700;
                font-size: 15.5px;
                color: var(--ink-2);
                letter-spacing: -0.02em;
                white-space: nowrap;
                position: relative;
                z-index: 1;
                transition: color 0.2s ease;
            }

            {{WRAPPER}} .partner-card:hover .partner-name {
                color: var(--ink);
            }

            {{WRAPPER}} .partner-verified {
                display: flex;
                align-items: center;
                gap: 3px;
                font-size: 10px;
                font-weight: 600;
                color: var(--blue-2);
                letter-spacing: 0.06em;
                text-transform: uppercase;
                position: relative;
                z-index: 1;
            }

            {{WRAPPER}} .partners-stats {
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 40px;
                margin-top: 52px;
                position: relative;
                flex-wrap: wrap;
            }

            {{WRAPPER}} .partners-stat {
                text-align: center;
            }

            {{WRAPPER}} .partners-stat-num {
                font-family: "Inter Tight", sans-serif;
                font-size: 30px;
                font-weight: 800;
                color: var(--ink);
                letter-spacing: -0.04em;
                line-height: 1;
            }

            {{WRAPPER}} .partners-stat-num em {
                font-style: normal;
                color: var(--blue);
            }

            {{WRAPPER}} .partners-stat-label {
                font-size: 12px;
                color: var(--ink-3);
                margin-top: 6px;
                font-weight: 500;
            }

            {{WRAPPER}} .partners-stat-divider {
                width: 1px;
                height: 40px;
                background: rgba(16, 42, 67, 0.08);
                flex-shrink: 0;
            }
        </style>

        <div class="ahn-custom-partners-marquee-widget">
            <div class="partners-head">
                <?php if (!empty($settings['eyebrow'])) : ?>
                    <div class="partners-eyebrow"><?php echo esc_html($settings['eyebrow']); ?></div>
                <?php endif; ?>
                <?php if (!empty($settings['title'])) :
                    $title_tag = in_array($settings['title_tag'], ['h1','h2','h3','h4','h5','h6','p','span'], true) ? $settings['title_tag'] : 'h2'; ?>
                    <<?php echo esc_html($title_tag); ?> class="partners-title"><?php echo $title; ?></<?php echo esc_html($title_tag); ?>>
                <?php endif; ?>
                <?php if (!empty($settings['subtitle'])) : ?>
                    <div class="partners-sub"><?php echo wp_kses_post($settings['subtitle']); ?></div>
                <?php endif; ?>
            </div>

            <div class="partners-track-wrap">
                <div class="partners-track <?php echo esc_attr($pause_class); ?> <?php echo esc_attr($loop_class); ?>" style="<?php echo esc_attr($animation_style); ?>">
                    <?php 
                    $partners = !empty($settings['partners']) ? $settings['partners'] : [];
                    // Render partners
                    foreach ($partners as $partner) : ?>
                        <div class="partner-card">
                            <div class="partner-icon"><?php echo $this->get_partner_icon_html($partner); ?></div>
                            <div class="partner-name"><?php echo esc_html($partner['partner_name']); ?></div>
                            <div class="partner-verified">
                                <svg width="10" height="10" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7 12l3 3 7-7" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                <?php echo esc_html($partner['verified_text']); ?>
                            </div>
                        </div>
                    <?php endforeach; 
                    
                    // Duplicate partners for seamless infinite loop
                    if ($infinite_loop && !empty($partners)) {
                        foreach ($partners as $partner) : ?>
                            <div class="partner-card">
                                <div class="partner-icon"><?php echo $this->get_partner_icon_html($partner); ?></div>
                                <div class="partner-name"><?php echo esc_html($partner['partner_name']); ?></div>
                                <div class="partner-verified">
                                    <svg width="10" height="10" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7 12l3 3 7-7" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    <?php echo esc_html($partner['verified_text']); ?>
                                </div>
                            </div>
                        <?php endforeach;
                    }
                    ?>
                </div>
            </div>

            <?php if ($settings['show_stats'] === 'yes' && !empty($settings['stats'])) : ?>
                <div class="partners-stats">
                    <?php foreach (!empty($settings['stats']) ? $settings['stats'] : [] as $index => $stat) : ?>
                        <?php if ($index > 0) : ?>
                            <div class="partners-stat-divider"></div>
                        <?php endif; ?>
                        <div class="partners-stat">
                            <div class="partners-stat-num"><?php echo wp_kses_post($stat['stat_number']); ?></div>
                            <div class="partners-stat-label"><?php echo esc_html($stat['stat_label']); ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
        <?php
    }
}


