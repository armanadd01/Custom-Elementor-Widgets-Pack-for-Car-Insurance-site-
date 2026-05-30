<?php
if (!defined('ABSPATH')) {
    exit;
}

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use Elementor\Widget_Base;

class Ahn_Custom_Elementor_Coverage_Cards_Widget extends Widget_Base {
    public function get_name() {
        return 'ahn_custom_coverage_cards';
    }

    public function get_title() {
        return __('Coverage Cards', 'ahn-custom-elementor-widgets-pack');
    }

    public function get_icon() {
        return 'eicon-gallery-grid';
    }

    public function get_categories() {
        return ['ahn-custom'];
    }

    public function get_keywords() {
        return ['coverage', 'cards', 'grid', 'insurance', 'features'];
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
            'section_title_tag',
            [
                'label' => __('Section title HTML tag', 'ahn-custom-elementor-widgets-pack'),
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
            'section_title',
            [
                'label' => __('Section title', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::TEXT,
                'default' => __('Pick the protection that fits your trip', 'ahn-custom-elementor-widgets-pack'),
            ]
        );

        $this->add_control(
            'section_description',
            [
                'label' => __('Section description', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::WYSIWYG,
                'default' => __('Five focused plans, no upsells, no asterisks. Buy only what you need — change or cancel any time before pickup.', 'ahn-custom-elementor-widgets-pack'),
            ]
        );

        $repeater = new Repeater();

        $repeater->add_control(
            'card_size',
            [
                'label' => __('Card width', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::SELECT,
                'default' => 'default',
                'options' => [
                    'default' => __('Standard', 'ahn-custom-elementor-widgets-pack'),
                    'wide' => __('Wide', 'ahn-custom-elementor-widgets-pack'),
                ],
            ]
        );

        $repeater->add_control(
            'card_tag',
            [
                'label' => __('Badge label', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::TEXT,
                'default' => __('Most popular', 'ahn-custom-elementor-widgets-pack'),
            ]
        );

        $repeater->add_control(
            'card_image',
            [
                'label' => __('Background image', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => 'https://images.unsplash.com/photo-1493238792000-8113da705763?auto=format&fit=crop&w=1200&q=80',
                ],
            ]
        );

        $repeater->add_control(
            'card_title',
            [
                'label' => __('Card title', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::TEXT,
                'default' => __('Collision Damage Waiver', 'ahn-custom-elementor-widgets-pack'),
            ]
        );

        $repeater->add_control(
            'card_description',
            [
                'label' => __('Description', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::WYSIWYG,
                'default' => __('Covers collision, theft and loss of use up to $75,000.', 'ahn-custom-elementor-widgets-pack'),
            ]
        );

        $repeater->add_control(
            'card_price',
            [
                'label' => __('Price', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::TEXT,
                'default' => __('$8.99', 'ahn-custom-elementor-widgets-pack'),
            ]
        );

        $repeater->add_control(
            'card_price_suffix',
            [
                'label' => __('Price suffix', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::TEXT,
                'default' => __('/day', 'ahn-custom-elementor-widgets-pack'),
            ]
        );

        $repeater->add_control(
            'card_cta_text',
            [
                'label' => __('Button text', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::TEXT,
                'default' => __('Explore', 'ahn-custom-elementor-widgets-pack'),
            ]
        );

        $repeater->add_control(
            'card_cta_url',
            [
                'label' => __('Button URL', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::URL,
                'default' => [
                    'url' => '#',
                ],
            ]
        );

        $this->add_control(
            'coverage_cards',
            [
                'label' => __('Coverage cards', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'card_size' => 'default',
                        'card_tag' => __('Most popular', 'ahn-custom-elementor-widgets-pack'),
                        'card_image' => [
                            'url' => 'https://images.unsplash.com/photo-1493238792000-8113da705763?auto=format&fit=crop&w=1200&q=80',
                        ],
                        'card_title' => __('Collision Damage Waiver', 'ahn-custom-elementor-widgets-pack'),
                        'card_description' => __('Covers collision, theft and loss of use up to $75,000.', 'ahn-custom-elementor-widgets-pack'),
                        'card_price' => __('$8.99', 'ahn-custom-elementor-widgets-pack'),
                        'card_price_suffix' => __('/day', 'ahn-custom-elementor-widgets-pack'),
                        'card_cta_text' => __('Explore', 'ahn-custom-elementor-widgets-pack'),
                        'card_cta_url' => [ 'url' => '#' ],
                    ],
                    [
                        'card_size' => 'default',
                        'card_tag' => __('Liability', 'ahn-custom-elementor-widgets-pack'),
                        'card_image' => [
                            'url' => 'https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?auto=format&fit=crop&w=1200&q=80',
                        ],
                        'card_title' => __('Supplemental Liability', 'ahn-custom-elementor-widgets-pack'),
                        'card_description' => __('Up to $1M of third-party injury & property protection.', 'ahn-custom-elementor-widgets-pack'),
                        'card_price' => __('$11.50', 'ahn-custom-elementor-widgets-pack'),
                        'card_price_suffix' => __('/day', 'ahn-custom-elementor-widgets-pack'),
                        'card_cta_text' => __('Explore', 'ahn-custom-elementor-widgets-pack'),
                        'card_cta_url' => [ 'url' => '#' ],
                    ],
                    [
                        'card_size' => 'default',
                        'card_tag' => __('Personal', 'ahn-custom-elementor-widgets-pack'),
                        'card_image' => [
                            'url' => 'https://images.unsplash.com/photo-1542362567-b07e54358753?auto=format&fit=crop&w=1200&q=80',
                        ],
                        'card_title' => __('Personal Effects', 'ahn-custom-elementor-widgets-pack'),
                        'card_description' => __('Replace luggage, electronics & valuables in the car.', 'ahn-custom-elementor-widgets-pack'),
                        'card_price' => __('$3.25', 'ahn-custom-elementor-widgets-pack'),
                        'card_price_suffix' => __('/day', 'ahn-custom-elementor-widgets-pack'),
                        'card_cta_text' => __('Explore', 'ahn-custom-elementor-widgets-pack'),
                        'card_cta_url' => [ 'url' => '#' ],
                    ],
                    [
                        'card_size' => 'wide',
                        'card_tag' => __('Travel', 'ahn-custom-elementor-widgets-pack'),
                        'card_image' => [
                            'url' => 'https://images.unsplash.com/photo-1519642918688-7e43b19245d8?auto=format&fit=crop&w=1600&q=80',
                        ],
                        'card_title' => __('Roadside Assistance Plus', 'ahn-custom-elementor-widgets-pack'),
                        'card_description' => __('24/7 towing, lockout, jumpstart and flat-tire service — included on every plan.', 'ahn-custom-elementor-widgets-pack'),
                        'card_price' => __('$4.50', 'ahn-custom-elementor-widgets-pack'),
                        'card_price_suffix' => __('/day', 'ahn-custom-elementor-widgets-pack'),
                        'card_cta_text' => __('Explore', 'ahn-custom-elementor-widgets-pack'),
                        'card_cta_url' => [ 'url' => '#' ],
                    ],
                    [
                        'card_size' => 'wide',
                        'card_tag' => __('All-in-one', 'ahn-custom-elementor-widgets-pack'),
                        'card_image' => [
                            'url' => 'https://images.unsplash.com/photo-1449965408869-eaa3f722e40d?auto=format&fit=crop&w=1600&q=80',
                        ],
                        'card_title' => __('AHN Custom Complete Bundle', 'ahn-custom-elementor-widgets-pack'),
                        'card_description' => __('CDW + Liability + Personal Effects + Roadside in one click.', 'ahn-custom-elementor-widgets-pack'),
                        'card_price' => __('$22.99', 'ahn-custom-elementor-widgets-pack'),
                        'card_price_suffix' => __('/day', 'ahn-custom-elementor-widgets-pack'),
                        'card_cta_text' => __('Explore', 'ahn-custom-elementor-widgets-pack'),
                        'card_cta_url' => [ 'url' => '#' ],
                    ],
                ],
                'title_field' => '{{{ card_title }}}',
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

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'section_title_typography',
                'selector' => '{{WRAPPER}} .coverage-section-title',
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'section_description_typography',
                'selector' => '{{WRAPPER}} .coverage-section-description',
            ]
        );

        $this->add_control(
            'card_bg_color',
            [
                'label' => __('Card overlay background', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::COLOR,
                'default' => 'rgba(11, 31, 58, 0.64)',
                'selectors' => [
                    '{{WRAPPER}} .ahn-custom-coverage-card__content' => 'background: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'title_color',
            [
                'label' => __('Title color', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .ahn-custom-coverage-card__title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'card_title_typography',
                'selector' => '{{WRAPPER}} .ahn-custom-coverage-card__title',
            ]
        );

        $this->add_control(
            'description_color',
            [
                'label' => __('Description color', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::COLOR,
                'default' => 'rgba(255,255,255,0.78)',
                'selectors' => [
                    '{{WRAPPER}} .ahn-custom-coverage-card__description' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'price_color',
            [
                'label' => __('Price color', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .ahn-custom-coverage-card__price' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'cta_bg_color',
            [
                'label' => __('Button background', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .ahn-custom-coverage-card__cta' => 'background: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'cta_text_color',
            [
                'label' => __('Button text color', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::COLOR,
                'default' => '#102a43',
                'selectors' => [
                    '{{WRAPPER}} .ahn-custom-coverage-card__cta' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'cta_hover_bg',
            [
                'label' => __('Button hover background', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::COLOR,
                'default' => '#2f80ed',
                'selectors' => [
                    '{{WRAPPER}} .ahn-custom-coverage-card__cta:hover' => 'background: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'cta_hover_color',
            [
                'label' => __('Button hover text', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .ahn-custom-coverage-card__cta:hover' => 'color: {{VALUE}};',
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
                    'size' => 18,
                    'unit' => 'px',
                ],
                'selectors' => [
                    '{{WRAPPER}} .ahn-custom-coverage-card' => 'border-radius: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .ahn-custom-coverage-card__image' => 'border-radius: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        ?>
        <style>
            {{WRAPPER}} .ahn-custom-coverage-cards-widget {
                --bg: #f7fbff;
                --ink: #102a43;
                --ink-2: #243b53;
                --ink-3: #6b7a91;
                --blue: #2f80ed;
                --blue-soft: rgba(47, 128, 237, 0.1);
                --white: #ffffff;
                --line-2: #e7eff7;
                margin: 0 auto;
                padding: 28px 0;
            }

            {{WRAPPER}} .coverage-section-head {
                max-width: 720px;
                margin-bottom: 28px;
            }

            {{WRAPPER}} .coverage-section-title {
                font-size: 32px;
                font-weight: 800;
                color: var(--ink);
                margin: 0 0 12px;
            }

            {{WRAPPER}} .coverage-section-description {
                color: var(--ink-3);
                font-size: 15px;
                line-height: 1.7;
                margin: 0;
            }

            {{WRAPPER}} .ahn-custom-coverage-grid {
                display: grid;
                grid-template-columns: repeat(6, minmax(0, 1fr));
                gap: 18px;
            }

            {{WRAPPER}} .ahn-custom-coverage-card {
                grid-column: span 2;
                position: relative;
                overflow: hidden;
                border-radius: 18px;
                aspect-ratio: 4 / 5;
                min-height: 340px;
                color: #fff;
                cursor: default;
                transition:
                    transform 0.35s ease,
                    box-shadow 0.35s ease;
                box-shadow: 0 20px 60px rgba(11, 31, 58, 0.12);
            }

            {{WRAPPER}} .ahn-custom-coverage-card--wide {
                grid-column: span 3;
            }

            {{WRAPPER}} .ahn-custom-coverage-card:hover {
                transform: translateY(-3px);
                box-shadow: 0 30px 80px rgba(11, 31, 58, 0.18);
            }

            {{WRAPPER}} .ahn-custom-coverage-card__image {
                position: absolute;
                inset: 0;
                background-size: cover;
                background-position: center;
                transition: transform 0.8s cubic-bezier(0.2, 0.7, 0.2, 1);
            }

            {{WRAPPER}} .ahn-custom-coverage-card:hover .ahn-custom-coverage-card__image {
                transform: scale(1.06);
            }

            {{WRAPPER}} .ahn-custom-coverage-card__image::after {
                content: "";
                position: absolute;
                inset: 0;
                background: linear-gradient(
                    180deg,
                    rgba(11, 31, 58, 0) 35%,
                    rgba(11, 31, 58, 0.85) 100%
                );
            }

            {{WRAPPER}} .ahn-custom-coverage-card:hover .ahn-custom-coverage-card__image::after {
                background: linear-gradient(
                    180deg,
                    rgba(47, 128, 237, 0.1) 0%,
                    rgba(11, 31, 58, 0.92) 100%
                );
            }

            {{WRAPPER}} .ahn-custom-coverage-card__content {
                position: absolute;
                inset: auto 22px 22px 22px;
                display: flex;
                flex-direction: column;
                gap: 10px;
                background: rgba(11, 31, 58, 0.64);
                border-radius: 18px;
                padding: 18px;
            }

            {{WRAPPER}} .ahn-custom-coverage-card__tag {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                padding: 5px 10px;
                border-radius: 999px;
                background: rgba(255, 255, 255, 0.14);
                border: 1px solid rgba(255, 255, 255, 0.22);
                font-size: 11px;
                font-weight: 600;
                letter-spacing: 0.04em;
                width: fit-content;
                color: #fff;
            }

            {{WRAPPER}} .ahn-custom-coverage-card__title {
                font-size: 22px;
                font-weight: 700;
                font-family: "Inter Tight", system-ui, sans-serif;
                line-height: 1.15;
                margin: 0;
            }

            {{WRAPPER}} .ahn-custom-coverage-card__description {
                font-size: 13px;
                color: rgba(255, 255, 255, 0.78);
                line-height: 1.5;
                margin: 0;
            }

            {{WRAPPER}} .ahn-custom-coverage-card__foot {
                display: flex;
                align-items: flex-end;
                justify-content: space-between;
                margin-top: auto;
                gap: 14px;
                flex-wrap: wrap;
            }

            {{WRAPPER}} .ahn-custom-coverage-card__price {
                font-family: "Inter Tight", sans-serif;
                font-weight: 700;
                font-size: 22px;
            }

            {{WRAPPER}} .ahn-custom-coverage-card__price small {
                font-size: 12px;
                font-weight: 500;
                color: rgba(255, 255, 255, 0.7);
                margin-left: 2px;
            }

            {{WRAPPER}} .ahn-custom-coverage-card__cta {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                padding: 8px 14px;
                border-radius: 10px;
                font-size: 13px;
                font-weight: 600;
                background: #ffffff;
                color: var(--ink);
                transition:
                    gap 0.2s ease,
                    background 0.2s ease,
                    color 0.2s ease;
                text-decoration: none;
            }

            {{WRAPPER}} .ahn-custom-coverage-card:hover .ahn-custom-coverage-card__cta {
                gap: 10px;
                background: var(--blue);
                color: #fff;
            }

            @media (max-width: 1024px) {
                {{WRAPPER}} .ahn-custom-coverage-grid {
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                }
                {{WRAPPER}} .ahn-custom-coverage-card--wide {
                    grid-column: span 2;
                }
            }
        </style>

        <div class="ahn-custom-coverage-cards-widget">
            <?php if (!empty($settings['section_title']) || !empty($settings['section_description'])) : ?>
                <div class="coverage-section-head">
                    <?php if (!empty($settings['section_title'])) :
                        $section_title_tag = in_array($settings['section_title_tag'], ['h1','h2','h3','h4','h5','h6','p','span'], true) ? $settings['section_title_tag'] : 'h2'; ?>
                        <<?php echo esc_html($section_title_tag); ?> class="coverage-section-title"><?php echo esc_html($settings['section_title']); ?></<?php echo esc_html($section_title_tag); ?>>
                    <?php endif; ?>
                    <?php if (!empty($settings['section_description'])) : ?>
                        <div class="coverage-section-description"><?php echo wp_kses_post($settings['section_description']); ?></div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <div class="ahn-custom-coverage-grid">
                <?php foreach (!empty($settings['coverage_cards']) ? $settings['coverage_cards'] : [] as $card) : ?>
                    <?php $card_class = 'ahn-custom-coverage-card'; ?>
                    <?php if (!empty($card['card_size']) && $card['card_size'] === 'wide') { $card_class .= ' ahn-custom-coverage-card--wide'; } ?>
                    <?php $background_image = !empty($card['card_image']['url']) ? esc_url($card['card_image']['url']) : ''; ?>
                    <article class="<?php echo esc_attr($card_class); ?>">
                        <div class="ahn-custom-coverage-card__image" style="background-image: url('<?php echo $background_image; ?>');"></div>
                        <div class="ahn-custom-coverage-card__content">
                            <?php if (!empty($card['card_tag'])) : ?>
                                <span class="ahn-custom-coverage-card__tag"><?php echo esc_html($card['card_tag']); ?></span>
                            <?php endif; ?>
                            <?php if (!empty($card['card_title'])) : ?>
                                <h3 class="ahn-custom-coverage-card__title"><?php echo esc_html($card['card_title']); ?></h3>
                            <?php endif; ?>
                            <?php if (!empty($card['card_description'])) : ?>
                                <div class="ahn-custom-coverage-card__description"><?php echo wp_kses_post($card['card_description']); ?></div>
                            <?php endif; ?>
                            <div class="ahn-custom-coverage-card__foot">
                                <?php if (!empty($card['card_price'])) : ?>
                                    <div class="ahn-custom-coverage-card__price"><?php echo esc_html($card['card_price']); ?><?php if (!empty($card['card_price_suffix'])) : ?><small><?php echo esc_html($card['card_price_suffix']); ?></small><?php endif; ?></div>
                                <?php endif; ?>
                                <?php if (!empty($card['card_cta_text'])) : ?>
                                    <a class="ahn-custom-coverage-card__cta" href="<?php echo esc_url($card['card_cta_url']['url']); ?>"><?php echo esc_html($card['card_cta_text']); ?></a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
        <?php
    }
}


