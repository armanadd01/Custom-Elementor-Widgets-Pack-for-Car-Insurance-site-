<?php
if (!defined('ABSPATH')) {
    exit;
}

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Widget_Base;

class Ahn_Custom_Heading_Widget extends Widget_Base {
    public function get_name() {
        return 'ahn_heading';
    }

    public function get_title() {
        return __('Heading', 'ahn-custom-elementor-widgets-pack');
    }

    public function get_icon() {
        return 'eicon-heading';
    }

    public function get_categories() {
        return ['ahn-custom'];
    }

    public function get_keywords() {
        return ['heading', 'title', 'h1', 'h2', 'h3', 'text'];
    }

    public function get_style_depends() {
        return ['ahn-custom-elementor-widgets-pack'];
    }

    protected function register_controls() {
        $this->start_controls_section('content', [ 'label' => __('Content', 'ahn-custom-elementor-widgets-pack') ]);

        $this->add_control('eyebrow', [
            'label' => __('Eyebrow Text', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::TEXT,
            'default' => '',
        ]);

        $this->add_control('eyebrow_style', [
            'label' => __('Eyebrow Style', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::SELECT,
            'options' => [
                'light' => __('Light', 'ahn-custom-elementor-widgets-pack'),
                'default' => __('Default', 'ahn-custom-elementor-widgets-pack'),
                'ghost' => __('Ghost', 'ahn-custom-elementor-widgets-pack'),
            ],
            'default' => 'light',
            'condition' => [ 'eyebrow!' => '' ],
        ]);

        $this->add_control('show_eyebrow_dot', [
            'label' => __('Show Eyebrow Dot', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::SWITCHER,
            'default' => 'no',
            'condition' => [ 'eyebrow!' => '' ],
        ]);

        $this->add_control('eyebrow_backdrop_blur', [
            'label' => __('Eyebrow Backdrop Blur', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::SWITCHER,
            'default' => 'no',
            'condition' => [ 'eyebrow!' => '' ],
        ]);

        $this->add_control('title', [
            'label' => __('Heading Text', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::TEXTAREA,
            'default' => __('Your Heading Here', 'ahn-custom-elementor-widgets-pack'),
        ]);

        $this->add_control('tag', [
            'label' => __('HTML Tag', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::SELECT,
            'options' => [
                'h1' => 'H1',
                'h2' => 'H2',
                'h3' => 'H3',
                'h4' => 'H4',
                'h5' => 'H5',
                'h6' => 'H6',
                'div' => 'Div',
                'span' => 'Span',
                'p' => 'Paragraph',
            ],
            'default' => 'h2',
        ]);

        $this->add_control('highlight', [
            'label' => __('Highlight Text', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::TEXT,
            'description' => __('Text to highlight in a different color', 'ahn-custom-elementor-widgets-pack'),
        ]);

        $this->add_responsive_control('align', [
            'label' => __('Alignment', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::CHOOSE,
            'options' => [
                'left' => [ 'title' => __('Left', 'ahn-custom-elementor-widgets-pack'), 'icon' => 'eicon-text-align-left' ],
                'center' => [ 'title' => __('Center', 'ahn-custom-elementor-widgets-pack'), 'icon' => 'eicon-text-align-center' ],
                'right' => [ 'title' => __('Right', 'ahn-custom-elementor-widgets-pack'), 'icon' => 'eicon-text-align-right' ],
            ],
            'default' => 'left',
            'selectors' => [ '{{WRAPPER}}' => 'text-align: {{VALUE}};' ],
        ]);

        $this->end_controls_section();

        $this->start_controls_section('style', [ 'label' => __('Style', 'ahn-custom-elementor-widgets-pack'), 'tab' => Controls_Manager::TAB_STYLE ]);

        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'typography',
            'selector' => '{{WRAPPER}} .ahn-heading',
        ]);

        $this->add_control('color', [
            'label' => __('Color', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'default' => '#102a43',
            'selectors' => [ '{{WRAPPER}} .ahn-heading' => 'color: {{VALUE}};' ],
        ]);

        $this->add_control('highlight_color', [
            'label' => __('Highlight Color', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'default' => '#2f80ed',
            'selectors' => [ '{{WRAPPER}} .ahn-heading-highlight' => 'color: {{VALUE}};' ],
        ]);

        $this->add_responsive_control('margin', [
            'label' => __('Margin', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', 'em', '%'],
            'selectors' => [ '{{WRAPPER}} .ahn-heading' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $tag = in_array($settings['tag'], ['h1','h2','h3','h4','h5','h6','div','span','p'], true) ? $settings['tag'] : 'h2';
        $title = $settings['title'];
        $highlight = !empty($settings['highlight']) ? $settings['highlight'] : '';
        $eyebrow_style = $settings['eyebrow_style'];
        $show_dot = $settings['show_eyebrow_dot'] === 'yes';
        $backdrop_blur = $settings['eyebrow_backdrop_blur'] === 'yes';

        if (!empty($highlight)) {
            $title = str_replace($highlight, '<span class="ahn-heading-highlight">' . esc_html($highlight) . '</span>', $title);
        }
        ?>
        <style>
            {{WRAPPER}} .ahn-heading-widget .section-head {
                margin-bottom: 24px;
            }

            {{WRAPPER}} .eyebrow-light {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                padding: 6px 12px;
                border-radius: 999px;
                background: rgba(47, 128, 237, 0.1);
                color: #2f80ed;
                font-size: 12px;
                font-weight: 600;
                letter-spacing: 0.02em;
                border: 1px solid #d6e6fb;
                margin-bottom: 12px;
            }

            {{WRAPPER}} .eyebrow-default {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                font-size: 12px;
                font-weight: 600;
                letter-spacing: 0.06em;
                text-transform: uppercase;
                color: #243b53;
                margin-bottom: 12px;
            }

            {{WRAPPER}} .eyebrow-ghost {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                padding: 7px 13px;
                border-radius: 999px;
                background: rgba(255, 255, 255, 0.04);
                border: 1px solid rgba(255, 255, 255, 0.16);
                font-size: 12px;
                font-weight: 500;
                letter-spacing: 0.01em;
                color: rgba(255, 255, 255, 0.72);
                margin-bottom: 12px;
            }

            {{WRAPPER}} .eyebrow-blur {
                backdrop-filter: blur(8px);
                -webkit-backdrop-filter: blur(8px);
            }

            {{WRAPPER}} .dot {
                width: 6px;
                height: 6px;
                border-radius: 50%;
                background: #2f80ed;
                box-shadow: 0 0 12px #2f80ed;
            }

            {{WRAPPER}} .ahn-heading {
                font-family: "Inter Tight", system-ui, sans-serif;
                font-weight: 800;
                color: #102a43;
                line-height: 1.1;
                letter-spacing: -0.02em;
                margin: 0;
            }

            {{WRAPPER}} h1.ahn-heading { font-size: 56px; }
            {{WRAPPER}} h2.ahn-heading { font-size: 48px; }
            {{WRAPPER}} h3.ahn-heading { font-size: 36px; }
            {{WRAPPER}} h4.ahn-heading { font-size: 28px; }
            {{WRAPPER}} h5.ahn-heading { font-size: 24px; }
            {{WRAPPER}} h6.ahn-heading { font-size: 20px; }

            {{WRAPPER}} .ahn-heading-highlight {
                color: #2f80ed;
            }

            @media (max-width: 768px) {
                {{WRAPPER}} h1.ahn-heading { font-size: 36px; }
                {{WRAPPER}} h2.ahn-heading { font-size: 32px; }
                {{WRAPPER}} h3.ahn-heading { font-size: 28px; }
                {{WRAPPER}} h4.ahn-heading { font-size: 24px; }
            }
        </style>
        <div class="section-head">
            <?php if (!empty($settings['eyebrow'])) : ?>
                <span class="eyebrow-<?php echo esc_attr($eyebrow_style); ?> <?php echo $backdrop_blur ? 'eyebrow-blur' : ''; ?>">
                    <?php if ($show_dot) : ?><span class="dot"></span><?php endif; ?>
                    <?php echo esc_html($settings['eyebrow']); ?>
                </span>
            <?php endif; ?>
            <<?php echo esc_html($tag); ?> class="ahn-heading">
                <?php echo wp_kses_post($title); ?>
            </<?php echo esc_html($tag); ?>>
        </div>
        <?php
    }
}
