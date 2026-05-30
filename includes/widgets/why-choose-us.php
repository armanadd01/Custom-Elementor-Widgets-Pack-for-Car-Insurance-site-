<?php
if (!defined('ABSPATH')) {
    exit;
}

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use Elementor\Widget_Base;

class Ahn_Custom_Elementor_Why_Choose_Us_Widget extends Widget_Base {
    public function get_name() {
        return 'ahn_custom_why_choose_us';
    }

    public function get_title() {
        return __('Why Choose Us', 'ahn-custom-elementor-widgets-pack');
    }

    public function get_icon() {
        return 'eicon-check';
    }

    public function get_categories() {
        return ['ahn-custom'];
    }

    public function get_keywords() {
        return ['why choose us', 'features', 'benefits', 'cards', 'insurance'];
    }

    public function get_style_depends() {
        return ['ahn-custom-elementor-widgets-pack'];
    }

    public function get_script_depends() {
        return ['ahn-custom-elementor-widgets-pack'];
    }

    protected function register_controls() {
        // Section Header
        $this->start_controls_section(
            'section_header',
            [
                'label' => __('Section Header', 'ahn-custom-elementor-widgets-pack'),
            ]
        );

        $this->add_control(
            'eyebrow_text',
            [
                'label' => __('Eyebrow Text', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::TEXT,
                'default' => __('Why choose us', 'ahn-custom-elementor-widgets-pack'),
            ]
        );

        $this->add_control(
            'section_title',
            [
                'label' => __('Section Title', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::TEXT,
                'default' => __('Built for drivers, priced for travelers', 'ahn-custom-elementor-widgets-pack'),
            ]
        );

        $this->add_control(
            'section_description',
            [
                'label' => __('Section Description', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::TEXTAREA,
                'default' => __('The protection you\'d buy from the counter, with none of the markup, paperwork, or pressure.', 'ahn-custom-elementor-widgets-pack'),
            ]
        );

        $this->end_controls_section();

        // Why Cards
        $this->start_controls_section(
            'section_cards',
            [
                'label' => __('Why Choose Us Cards', 'ahn-custom-elementor-widgets-pack'),
            ]
        );

        $repeater = new Repeater();

        $repeater->add_control(
            'card_icon_type',
            [
                'label' => __('Icon Type', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::SELECT,
                'default' => 'svg',
                'options' => [
                    'svg' => __('SVG Path', 'ahn-custom-elementor-widgets-pack'),
                    'image' => __('Image Upload', 'ahn-custom-elementor-widgets-pack'),
                ],
            ]
        );

        $repeater->add_control(
            'card_icon_svg',
            [
                'label' => __('Icon SVG Path', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::TEXTAREA,
                'default' => '',
                'description' => __('Paste the SVG path (d attribute) for the icon', 'ahn-custom-elementor-widgets-pack'),
                'condition' => [
                    'card_icon_type' => 'svg',
                ],
            ]
        );

        $repeater->add_control(
            'card_icon_image',
            [
                'label' => __('Upload Icon Image', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => '',
                ],
                'condition' => [
                    'card_icon_type' => 'image',
                ],
            ]
        );

        $repeater->add_control(
            'card_title',
            [
                'label' => __('Card Title', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::TEXT,
                'default' => __('Card Title', 'ahn-custom-elementor-widgets-pack'),
            ]
        );

        $repeater->add_control(
            'card_description',
            [
                'label' => __('Card Description', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::TEXTAREA,
                'default' => __('Card description goes here', 'ahn-custom-elementor-widgets-pack'),
            ]
        );

        $this->add_control(
            'why_cards',
            [
                'label' => __('Cards', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'card_icon_svg' => 'M12 2.5 4 5v6.2c0 4.6 3.2 8.6 8 10.3 4.8-1.7 8-5.7 8-10.3V5l-8-2.5Z',
                        'card_title' => __('Reliable Coverage', 'ahn-custom-elementor-widgets-pack'),
                        'card_description' => __('A+ rated underwriters, transparent terms, and protection that mirrors what\'s offered at the counter.', 'ahn-custom-elementor-widgets-pack'),
                    ],
                    [
                        'card_icon_svg' => 'M3 7.5h18M3 7.5l3-3h12l3 3M5 7.5v11a1.5 1.5 0 0 0 1.5 1.5h11A1.5 1.5 0 0 0 19 18.5v-11M9 12h6',
                        'card_title' => __('Affordable Pricing', 'ahn-custom-elementor-widgets-pack'),
                        'card_description' => __('From $3.25/day. Lock daily rates upfront — no airport surcharges, no surprise fees.', 'ahn-custom-elementor-widgets-pack'),
                    ],
                    [
                        'card_icon_svg' => 'M13 3 4 14h7l-1 7 9-11h-7l1-7Z',
                        'card_title' => __('Fast Claims', 'ahn-custom-elementor-widgets-pack'),
                        'card_description' => __('File from your phone in under 3 minutes. 92% of claims paid within 48 hours.', 'ahn-custom-elementor-widgets-pack'),
                    ],
                    [
                        'card_icon_svg' => 'M21 11.5a8.5 8.5 0 1 0-3.6 6.95L21 19l-1-3.4A8.5 8.5 0 0 0 21 11.5Z',
                        'card_title' => __('24/7 Support', 'ahn-custom-elementor-widgets-pack'),
                        'card_description' => __('Real humans on the line — not bots. Average pickup under 40 seconds, any timezone.', 'ahn-custom-elementor-widgets-pack'),
                    ],
                ],
                'title_field' => '{{{ card_title }}}',
            ]
        );

        $this->add_responsive_control(
            'columns',
            [
                'label' => __('Columns', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::SELECT,
                'default' => '4',
                'tablet_default' => '2',
                'mobile_default' => '1',
                'options' => [
                    '1' => '1',
                    '2' => '2',
                    '3' => '3',
                    '4' => '4',
                ],
                'selectors' => [
                    '{{WRAPPER}} .why-grid' => 'grid-template-columns: repeat({{VALUE}}, 1fr);',
                ],
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control(
            'grid_gap',
            [
                'label' => __('Grid Gap', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'range' => [
                    'px' => [ 'min' => 0, 'max' => 100 ],
                ],
                'default' => [ 'size' => 18 ],
                'selectors' => [
                    '{{WRAPPER}} .why-grid' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Section Background
        $this->start_controls_section(
            'style_section_background',
            [
                'label' => __('Section Background', 'ahn-custom-elementor-widgets-pack'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name' => 'section_background',
                'label' => __('Background', 'ahn-custom-elementor-widgets-pack'),
                'types' => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .ahn-custom-why-choose-us-widget',
            ]
        );

        $this->end_controls_section();

        // Style Section - Header Colors
        $this->start_controls_section(
            'style_header_colors',
            [
                'label' => __('Header Colors', 'ahn-custom-elementor-widgets-pack'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'eyebrow_color',
            [
                'label' => __('Eyebrow Color', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::COLOR,
                'default' => '#2f80ed',
                'selectors' => [
                    '{{WRAPPER}} .section-head .eyebrow-light' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'title_color',
            [
                'label' => __('Title Color', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::COLOR,
                'default' => '#102a43',
                'selectors' => [
                    '{{WRAPPER}} .section-head h2' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'description_color',
            [
                'label' => __('Description Color', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::COLOR,
                'default' => '#6b7a91',
                'selectors' => [
                    '{{WRAPPER}} .section-head p' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Header Typography
        $this->start_controls_section(
            'style_header_typography',
            [
                'label' => __('Header Typography', 'ahn-custom-elementor-widgets-pack'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'eyebrow_typography',
                'label' => __('Eyebrow Typography', 'ahn-custom-elementor-widgets-pack'),
                'selector' => '{{WRAPPER}} .section-head .eyebrow-light',
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'title_typography',
                'label' => __('Title Typography', 'ahn-custom-elementor-widgets-pack'),
                'selector' => '{{WRAPPER}} .section-head h2',
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'description_typography',
                'label' => __('Description Typography', 'ahn-custom-elementor-widgets-pack'),
                'selector' => '{{WRAPPER}} .section-head p',
            ]
        );

        $this->end_controls_section();

        // Style Section - Cards
        $this->start_controls_section(
            'style_cards',
            [
                'label' => __('Cards Style', 'ahn-custom-elementor-widgets-pack'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'card_background_color',
            [
                'label' => __('Card Background Color', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .why-card' => 'background-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'card_border',
                'label' => __('Card Border', 'ahn-custom-elementor-widgets-pack'),
                'selector' => '{{WRAPPER}} .why-card',
            ]
        );

        $this->add_control(
            'card_border_radius',
            [
                'label' => __('Border Radius', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::SLIDER,
                'default' => [
                    'size' => 18,
                    'unit' => 'px',
                ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 50,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .why-card' => 'border-radius: {{SIZE}}{{UNIT}}',
                ],
            ]
        );

        $this->add_control(
            'card_padding',
            [
                'label' => __('Card Padding', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::SLIDER,
                'default' => [
                    'size' => 28,
                    'unit' => 'px',
                ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 60,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .why-card' => 'padding: {{SIZE}}{{UNIT}}',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Icon
        $this->start_controls_section(
            'style_icon',
            [
                'label' => __('Icon Style', 'ahn-custom-elementor-widgets-pack'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'icon_background_color',
            [
                'label' => __('Icon Background Color', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::COLOR,
                'default' => 'rgba(47, 128, 237, 0.1)',
                'selectors' => [
                    '{{WRAPPER}} .why-icon' => 'background-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'icon_color',
            [
                'label' => __('Icon Color', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::COLOR,
                'default' => '#2f80ed',
                'selectors' => [
                    '{{WRAPPER}} .why-icon' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'icon_size',
            [
                'label' => __('Icon Size', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::SLIDER,
                'default' => [
                    'size' => 48,
                    'unit' => 'px',
                ],
                'range' => [
                    'px' => [
                        'min' => 24,
                        'max' => 80,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .why-icon' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}}',
                ],
            ]
        );

        $this->add_control(
            'icon_border_radius',
            [
                'label' => __('Icon Border Radius', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::SLIDER,
                'default' => [
                    'size' => 12,
                    'unit' => 'px',
                ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 50,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .why-icon' => 'border-radius: {{SIZE}}{{UNIT}}',
                ],
            ]
        );

        $this->add_control(
            'icon_hover_background',
            [
                'label' => __('Icon Hover Background', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::COLOR,
                'default' => '#2f80ed',
                'selectors' => [
                    '{{WRAPPER}} .why-card:hover .why-icon' => 'background-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'icon_hover_color',
            [
                'label' => __('Icon Hover Color', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .why-card:hover .why-icon' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Card Typography
        $this->start_controls_section(
            'style_card_typography',
            [
                'label' => __('Card Typography', 'ahn-custom-elementor-widgets-pack'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'card_title_color',
            [
                'label' => __('Card Title Color', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::COLOR,
                'default' => '#102a43',
                'selectors' => [
                    '{{WRAPPER}} .why-card h3' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'card_description_color',
            [
                'label' => __('Card Description Color', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::COLOR,
                'default' => '#6b7a91',
                'selectors' => [
                    '{{WRAPPER}} .why-card p' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'card_title_typography',
                'label' => __('Card Title Typography', 'ahn-custom-elementor-widgets-pack'),
                'selector' => '{{WRAPPER}} .why-card h3',
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'card_description_typography',
                'label' => __('Card Description Typography', 'ahn-custom-elementor-widgets-pack'),
                'selector' => '{{WRAPPER}} .why-card p',
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        ?>
        <style>
            {{WRAPPER}} .why { padding: 48px 0; }
            {{WRAPPER}} .section-head { text-align: center; margin-bottom: 48px; }
            {{WRAPPER}} .section-head .eyebrow-light { 
                display: inline-block; font-size: 12px; font-weight: 700; letter-spacing: 0.16em; 
                text-transform: uppercase; color: #2f80ed; margin-bottom: 16px; 
            }
            {{WRAPPER}} .section-head h2 { 
                font-family: "Inter Tight", sans-serif; font-size: 36px; font-weight: 800; 
                color: #102a43; letter-spacing: -0.035em; line-height: 1.12; margin: 0 0 12px; 
            }
            {{WRAPPER}} .section-head p { 
                font-size: 15px; color: #6b7a91; line-height: 1.7; max-width: 680px; margin: 0 auto; 
            }
            
            {{WRAPPER}} .why-grid { 
                display: grid; 
                align-items: stretch;
            }
            
            {{WRAPPER}} .why-card { 
                background: #fff; border: 1px solid #e7eff7; border-radius: 18px; padding: 28px; 
                transition: all 0.3s ease; display: flex; flex-direction: column; height: 100%;
            }
            {{WRAPPER}} .why-card:hover { transform: translateY(-5px); box-shadow: 0 12px 36px rgba(47, 128, 237, 0.14); border-color: transparent; }
            
            {{WRAPPER}} .why-icon { 
                width: 48px; height: 48px; border-radius: 12px; background: rgba(47, 128, 237, 0.1); 
                color: #2f80ed; display: grid; place-items: center; margin-bottom: 18px; 
                transition: all 0.3s ease; 
            }
            {{WRAPPER}} .why-card:hover .why-icon { background: #2f80ed; color: #fff; transform: rotate(-6deg) scale(1.05); }
            
            {{WRAPPER}} .why-card h3 { font-family: "Inter Tight", sans-serif; font-size: 18px; font-weight: 700; color: #102a43; margin: 0 0 8px; letter-spacing: -0.02em; }
            {{WRAPPER}} .why-card p { font-size: 14px; color: #6b7a91; line-height: 1.6; margin: 0; }
            
            @media (max-width: 767px) {
                {{WRAPPER}} .section-head h2 { font-size: 28px; }
                {{WRAPPER}} .section-head { text-align: center !important; }
            }
        </style>

        <div class="ahn-custom-why-choose-us-widget">
            <section class="why">
                <div class="container">
                    <div class="section-head">
                        <span class="eyebrow-light"><?php echo esc_html($settings['eyebrow_text']); ?></span>
                        <h2><?php echo esc_html($settings['section_title']); ?></h2>
                        <p><?php echo esc_html($settings['section_description']); ?></p>
                    </div>
                    <div class="why-grid">
                        <?php
                        if (!empty($settings['why_cards'])) {
                            foreach ($settings['why_cards'] as $card) {
                                ?>
                                <div class="why-card">
                                    <div class="why-icon">
                                        <?php if (!empty($card['card_icon_image']['url']) && $card['card_icon_type'] === 'image') : ?>
                                            <img src="<?php echo esc_url($card['card_icon_image']['url']); ?>" alt="<?php echo esc_attr($card['card_title']); ?>" style="width: 100%; height: 100%; object-fit: contain;">
                                        <?php elseif (!empty($card['card_icon_svg'])) : ?>
                                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none">
                                                <path
                                                    d="<?php echo esc_attr($card['card_icon_svg']); ?>"
                                                    stroke="currentColor"
                                                    stroke-width="1.8"
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                />
                                            </svg>
                                        <?php endif; ?>
                                    </div>
                                    <h3><?php echo esc_html($card['card_title']); ?></h3>
                                    <p><?php echo esc_html($card['card_description']); ?></p>
                                </div>
                                <?php
                            }
                        }
                        ?>
                    </div>
                </div>
            </section>
        </div>
        <?php
    }

    protected function content_template() {
        ?>
        <div class="ahn-custom-why-choose-us-widget">
            <section class="why">
                <div class="container">
                    <div class="section-head">
                        <span class="eyebrow-light">{{{ settings.eyebrow_text }}}</span>
                        <h2>{{{ settings.section_title }}}</h2>
                        <p>{{{ settings.section_description }}}</p>
                    </div>
                    <div class="why-grid">
                        <# _.each( settings.why_cards, function( card ) { #>
                            <div class="why-card">
                                <div class="why-icon">
                                    <# if ( card.card_icon_type === 'image' && card.card_icon_image.url ) { #>
                                        <img src="{{{ card.card_icon_image.url }}}" alt="{{{ card.card_title }}}">
                                    <# } else if ( card.card_icon_svg ) { #>
                                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none">
                                            <path
                                                d="{{{ card.card_icon_svg }}}"
                                                stroke="currentColor"
                                                stroke-width="1.8"
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                            />
                                        </svg>
                                    <# } #>
                                </div>
                                <h3>{{{ card.card_title }}}</h3>
                                <p>{{{ card.card_description }}}</p>
                            </div>
                        <# } ); #>
                    </div>
                </div>
            </section>
        </div>
        <?php
    }
}
