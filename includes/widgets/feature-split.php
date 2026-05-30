<?php
if (!defined('ABSPATH')) {
    exit;
}

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use Elementor\Widget_Base;

class Ahn_Custom_Elementor_Feature_Split_Widget extends Widget_Base {
    public function get_name() {
        return 'ahn_custom_feature_split';
    }

    public function get_title() {
        return __('Feature Split', 'ahn-custom-elementor-widgets-pack');
    }

    public function get_icon() {
        return 'eicon-image-before-after';
    }

    public function get_categories() {
        return ['ahn-custom'];
    }

    public function get_keywords() {
        return ['feature', 'split', 'image', 'section', 'content'];
    }

    public function get_script_depends() {
        return [];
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
                'default' => __('Why Voyager', 'ahn-custom-elementor-widgets-pack'),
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
                'default' => __('Drive confidently with car rental insurance built around you.', 'ahn-custom-elementor-widgets-pack'),
            ]
        );

        $this->add_control(
            'description',
            [
                'label' => __('Description', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::WYSIWYG,
                'default' => __('Skip the high-pressure pitch at the rental counter. Buy the right policy in 90 seconds, show your digital certificate, and hit the road — your coverage activates the moment you sign for the car.', 'ahn-custom-elementor-widgets-pack'),
            ]
        );

        $this->add_control(
            'image_alignment',
            [
                'label' => __('Image alignment', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'right' => __('Right', 'ahn-custom-elementor-widgets-pack'),
                    'left' => __('Left', 'ahn-custom-elementor-widgets-pack'),
                ],
                'default' => 'left',
            ]
        );

        $this->add_control(
            'image',
            [
                'label' => __('Image', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => '',
                ],
            ]
        );

        $repeater = new Repeater();
        $repeater->add_control(
            'item_icon',
            [
                'label' => __('Icon', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'check' => __('Check', 'ahn-custom-elementor-widgets-pack'),
                    'shield' => __('Shield', 'ahn-custom-elementor-widgets-pack'),
                    'star' => __('Star', 'ahn-custom-elementor-widgets-pack'),
                    'bolt' => __('Bolt', 'ahn-custom-elementor-widgets-pack'),
                ],
                'default' => 'check',
            ]
        );

        $repeater->add_control(
            'item_title',
            [
                'label' => __('Title', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::TEXT,
                'default' => __('Same-day binding', 'ahn-custom-elementor-widgets-pack'),
            ]
        );

        $repeater->add_control(
            'item_description',
            [
                'label' => __('Description', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::WYSIWYG,
                'default' => __('Coverage starts the second you sign — even at the counter.', 'ahn-custom-elementor-widgets-pack'),
            ]
        );

        $this->add_control(
            'features',
            [
                'label' => __('Feature items', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'item_icon' => 'check',
                        'item_title' => __('Same-day binding', 'ahn-custom-elementor-widgets-pack'),
                        'item_description' => __('Coverage starts the second you sign — even at the counter.', 'ahn-custom-elementor-widgets-pack'),
                    ],
                    [
                        'item_icon' => 'check',
                        'item_title' => __('Up to 60% cheaper', 'ahn-custom-elementor-widgets-pack'),
                        'item_description' => __('Real prices, fixed daily rates, no airport markup.', 'ahn-custom-elementor-widgets-pack'),
                    ],
                    [
                        'item_icon' => 'check',
                        'item_title' => __('Cancel anytime', 'ahn-custom-elementor-widgets-pack'),
                        'item_description' => __('Full refund up to 1 hour before pickup, no questions.', 'ahn-custom-elementor-widgets-pack'),
                    ],
                ],
                'title_field' => '{{{ item_title }}}',
            ]
        );

        $this->add_control(
            'cta_text',
            [
                'label' => __('CTA text', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::TEXT,
                'default' => __('Explore Coverage', 'ahn-custom-elementor-widgets-pack'),
            ]
        );

        $this->add_control(
            'cta_url',
            [
                'label' => __('CTA URL', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::URL,
                'default' => [
                    'url' => '#',
                ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_style',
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
            'eyebrow_color',
            [
                'label' => __('Eyebrow color', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::COLOR,
                'default' => '#2f80ed',
                'selectors' => [
                    '{{WRAPPER}} .feature-split-eyebrow' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'title_color',
            [
                'label' => __('Title color', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::COLOR,
                'default' => '#102a43',
                'selectors' => [
                    '{{WRAPPER}} .feature-split-title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'title_typography',
                'selector' => '{{WRAPPER}} .feature-split-title',
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'description_typography',
                'selector' => '{{WRAPPER}} .feature-split-description',
            ]
        );

        $this->add_control(
            'description_color',
            [
                'label' => __('Description color', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::COLOR,
                'default' => '#334e68',
                'selectors' => [
                    '{{WRAPPER}} .feature-split-description' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'feature_text_color',
            [
                'label' => __('Feature item color', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::COLOR,
                'default' => '#243b53',
                'selectors' => [
                    '{{WRAPPER}} .feature-split-item-text' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'button_bg_color',
            [
                'label' => __('Button background', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::COLOR,
                'default' => '#2f80ed',
                'selectors' => [
                    '{{WRAPPER}} .feature-split-cta' => 'background: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'button_text_color',
            [
                'label' => __('Button text color', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .feature-split-cta' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'button_hover_bg_color',
            [
                'label' => __('Button hover background', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::COLOR,
                'default' => '#1f5cd8',
                'selectors' => [
                    '{{WRAPPER}} .feature-split-cta:hover' => 'background: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    private function get_feature_item_icon_svg($icon) {
        switch ($icon) {
            case 'shield':
                return '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 3l7 3v5.6c0 4.9-3.5 9.2-7 10-3.5-.8-7-5.1-7-10V6l7-3Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M8.5 11.5 11.5 14.5 15.5 10.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>';
            case 'star':
                return '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 2.5 14.4 8.8 21.2 9.6 16 14 17.4 20.6 12 17.3 6.6 20.6 8 14 2.8 9.6 9.6 8.8 12 2.5Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>';
            case 'bolt':
                return '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M13 2 5 14h5l-1 8 8-12h-5l1-8Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>';
            case 'check':
            default:
                return '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7 12l3 3 7-7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>';
        }
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $image_alignment = $settings['image_alignment'] ?? 'right';
        $image_url = !empty($settings['image']['url']) ? esc_url($settings['image']['url']) : '';
        ?>
        <style>
            {{WRAPPER}} .ahn-custom-feature-split-widget {
                padding: 48px 0;
            }

            {{WRAPPER}} .feature-split {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 40px;
                max-width: 1200px;
                margin: 0 auto;
                flex-wrap: wrap;
            }

            {{WRAPPER}} .feature-split--left {
                flex-direction: row;
            }

            {{WRAPPER}} .feature-split--right {
                flex-direction: row-reverse;
            }

            {{WRAPPER}} .feature-split-image {
                flex: 1 1 46%;
                min-height: 520px;
                background-size: cover;
                background-position: center;
                border-radius: 30px;
                box-shadow: 0 30px 60px rgba(11, 31, 58, 0.12);
                min-width: 320px;
            }

            {{WRAPPER}} .feature-split-content {
                flex: 1 1 46%;
                min-width: 320px;
                max-width: 560px;
            }

            {{WRAPPER}} .feature-split-eyebrow {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                padding: 10px 16px;
                border-radius: 999px;
                background: rgba(47, 128, 237, 0.1);
                font-size: 12px;
                font-weight: 700;
                letter-spacing: 0.16em;
                text-transform: uppercase;
                margin-bottom: 20px;
                color: #2f80ed;
            }

            {{WRAPPER}} .feature-split-title {
                font-family: "Inter Tight", system-ui, sans-serif;
                font-size: clamp(2.7rem, 4vw, 3.8rem);
                font-weight: 800;
                color: #102a43;
                line-height: 1.05;
                margin: 0;
            }

            {{WRAPPER}} .feature-split-description {
                margin: 24px 0 32px;
                color: #6b7a91;
                font-size: 1rem;
                line-height: 1.8;
                max-width: 620px;
            }

            {{WRAPPER}} .feature-split-list {
                list-style: none;
                margin: 0;
                padding: 0;
                display: grid;
                gap: 20px;
            }

            {{WRAPPER}} .feature-split-item {
                display: flex;
                gap: 16px;
                align-items: flex-start;
            }

            {{WRAPPER}} .feature-split-item-icon {
                width: 44px;
                height: 44px;
                min-width: 44px;
                display: grid;
                place-items: center;
                border-radius: 16px;
                background: rgba(47, 128, 237, 0.12);
                color: #2f80ed;
            }

            {{WRAPPER}} .feature-split-item-content {
                display: grid;
                gap: 6px;
            }

            {{WRAPPER}} .feature-split-item-title {
                display: block;
                font-size: 15px;
                font-weight: 700;
                color: #102a43;
                line-height: 1.3;
            }

            {{WRAPPER}} .feature-split-item-description {
                display: block;
                color: #6b7a91;
                font-size: 0.96rem;
                line-height: 1.72;
            }

            {{WRAPPER}} .feature-split-cta {
                display: inline-flex;
                align-items: center;
                gap: 10px;
                padding: 16px 24px;
                border-radius: 999px;
                background: #2f80ed;
                color: #fff;
                font-size: 0.95rem;
                font-weight: 700;
                text-decoration: none;
                transition:
                    transform 0.25s ease,
                    background 0.2s ease;
            }

            {{WRAPPER}} .feature-split-cta:hover {
                transform: translateY(-2px);
                background: #1f5cd8;
            }

            {{WRAPPER}} .feature-split-cta svg {
                width: 18px;
                height: 18px;
                stroke: currentColor;
                stroke-width: 2;
                stroke-linecap: round;
                stroke-linejoin: round;
            }
        </style>

        <div class="ahn-custom-feature-split-widget">
            <div class="feature-split feature-split--<?php echo esc_attr($image_alignment); ?>">
                <div class="feature-split-image" style="background-image: url('<?php echo $image_url; ?>');"></div>
                <div class="feature-split-content">
                    <?php if (!empty($settings['eyebrow'])) : ?>
                        <span class="feature-split-eyebrow"><?php echo esc_html($settings['eyebrow']); ?></span>
                    <?php endif; ?>

                    <?php if (!empty($settings['title'])) :
                        $title_tag = in_array($settings['title_tag'], ['h1','h2','h3','h4','h5','h6','p','span'], true) ? $settings['title_tag'] : 'h2'; ?>
                        <<?php echo esc_html($title_tag); ?> class="feature-split-title"><?php echo esc_html($settings['title']); ?></<?php echo esc_html($title_tag); ?>>
                    <?php endif; ?>

                    <?php if (!empty($settings['description'])) : ?>
                        <div class="feature-split-description"><?php echo wp_kses_post($settings['description']); ?></div>
                    <?php endif; ?>

                    <?php if (!empty($settings['features'])) : ?>
                        <ul class="feature-split-list">
                            <?php foreach ($settings['features'] as $feature) : ?>
                                <li class="feature-split-item">
                                    <span class="feature-split-item-icon"><?php echo $this->get_feature_item_icon_svg($feature['item_icon'] ?? 'check'); ?></span>
                                    <span class="feature-split-item-content">
                                        <span class="feature-split-item-title"><?php echo esc_html($feature['item_title'] ?? $feature['item_text'] ?? ''); ?></span>
                                        <?php if (!empty($feature['item_description'])) : ?>
                                            <div class="feature-split-item-description"><?php echo wp_kses_post($feature['item_description']); ?></div>
                                        <?php endif; ?>
                                    </span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>

                    <?php if (!empty($settings['cta_text'])) : ?>
                        <a class="feature-split-cta" href="<?php echo esc_url($settings['cta_url']['url']); ?>">
                            <?php echo esc_html($settings['cta_text']); ?>
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php
    }
}
