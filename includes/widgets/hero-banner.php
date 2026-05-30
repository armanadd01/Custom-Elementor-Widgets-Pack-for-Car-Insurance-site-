<?php
if (!defined('ABSPATH')) {
    exit;
}

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Widget_Base;

class Ahn_Custom_Hero_Banner_Widget extends Widget_Base {
    public function get_name() {
        return 'ahn_hero_banner';
    }

    public function get_title() {
        return __('Hero Banner', 'ahn-custom-elementor-widgets-pack');
    }

    public function get_icon() {
        return 'eicon-banner';
    }

    public function get_categories() {
        return ['ahn-custom'];
    }

    public function get_keywords() {
        return ['hero', 'banner', 'heading', 'cta', 'hero section'];
    }

    public function get_style_depends() {
        return ['ahn-custom-elementor-widgets-pack'];
    }

    protected function register_controls() {
        $this->start_controls_section('content', [ 'label' => __('Content', 'ahn-custom-elementor-widgets-pack') ]);

        $this->add_control('eyebrows', [
            'label' => __('Eyebrows', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::REPEATER,
            'fields' => [
                [
                    'name' => 'text',
                    'label' => __('Eyebrow Text', 'ahn-custom-elementor-widgets-pack'),
                    'type' => Controls_Manager::TEXT,
                    'default' => __('Licensed in all 50 states', 'ahn-custom-elementor-widgets-pack'),
                ],
                [
                    'name' => 'style',
                    'label' => __('Style', 'ahn-custom-elementor-widgets-pack'),
                    'type' => Controls_Manager::SELECT,
                    'options' => [
                        'default' => __('Default', 'ahn-custom-elementor-widgets-pack'),
                        'ghost' => __('Ghost', 'ahn-custom-elementor-widgets-pack'),
                    ],
                    'default' => 'default',
                ],
                [
                    'name' => 'show_dot',
                    'label' => __('Show Dot', 'ahn-custom-elementor-widgets-pack'),
                    'type' => Controls_Manager::SWITCHER,
                    'default' => 'yes',
                ],
            ],
            'default' => [
                [ 'text' => __('Licensed in all 50 states', 'ahn-custom-elementor-widgets-pack'), 'style' => 'default', 'show_dot' => 'yes' ],
                [ 'text' => __('NAIC #84112', 'ahn-custom-elementor-widgets-pack'), 'style' => 'ghost', 'show_dot' => 'no' ],
            ],
            'title_field' => '{{{ text }}}',
        ]);

        $this->add_control('title', [
            'label' => __('Title', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::TEXTAREA,
            'default' => __('Rental car insurance,<br /><em>without the fine print.</em>', 'ahn-custom-elementor-widgets-pack'),
        ]);

        $this->add_control('gradient_title', [
            'label' => __('Gradient Title Text', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::SWITCHER,
            'default' => 'yes',
        ]);

        $this->add_control('description', [
            'label' => __('Description', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::TEXTAREA,
            'default' => __('Trusted by licensed rental car companies across the United States. Skip the upsell at the counter — get the same coverage for up to <strong>60% less</strong>, in under two minutes.', 'ahn-custom-elementor-widgets-pack'),
        ]);

        $this->add_control('show_features', [
            'label' => __('Show Features List', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::SWITCHER,
            'default' => 'yes',
        ]);

        $repeater = new Repeater();

        $repeater->add_control('feature_text', [
            'label' => __('Feature Text', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::TEXT,
            'default' => __('Same-day binding', 'ahn-custom-elementor-widgets-pack'),
        ]);

        $this->add_control('features', [
            'label' => __('Features', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::REPEATER,
            'fields' => $repeater->get_controls(),
            'default' => [
                [ 'feature_text' => __('Same-day binding', 'ahn-custom-elementor-widgets-pack') ],
                [ 'feature_text' => __('$0 deductible options', 'ahn-custom-elementor-widgets-pack') ],
                [ 'feature_text' => __('Cancel anytime', 'ahn-custom-elementor-widgets-pack') ],
                [ 'feature_text' => __('24/7 claims support', 'ahn-custom-elementor-widgets-pack') ],
            ],
            'title_field' => '{{{ feature_text }}}',
            'condition' => [ 'show_features' => 'yes' ],
        ]);

        $this->add_control('primary_button_text', [
            'label' => __('Primary button text', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::TEXT,
            'default' => __('Get Quote', 'ahn-custom-elementor-widgets-pack'),
        ]);

        $this->add_control('primary_button_link', [
            'label' => __('Primary button link', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::URL,
            'default' => [ 'url' => '#' ],
        ]);

        $this->add_control('show_primary_arrow', [
            'label' => __('Show Primary Button Arrow', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::SWITCHER,
            'default' => 'yes',
        ]);

        $this->add_control('secondary_button_text', [
            'label' => __('Secondary button text', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::TEXT,
            'default' => __('Learn More', 'ahn-custom-elementor-widgets-pack'),
        ]);

        $this->add_control('secondary_button_link', [
            'label' => __('Secondary button link', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::URL,
            'default' => [ 'url' => '#' ],
        ]);

        $this->add_control('hero_image', [
            'label' => __('Hero image', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::MEDIA,
            'default' => [ 'url' => '' ],
        ]);

        $this->add_control('layout', [
            'label' => __('Layout', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::SELECT,
            'options' => [
                'left' => __('Image Left', 'ahn-custom-elementor-widgets-pack'),
                'right' => __('Image Right', 'ahn-custom-elementor-widgets-pack'),
            ],
            'default' => 'right',
        ]);

        $this->end_controls_section();

        $this->start_controls_section('style', [ 'label' => __('Style', 'ahn-custom-elementor-widgets-pack'), 'tab' => Controls_Manager::TAB_STYLE ]);

        $this->add_control('background', [
            'label' => __('Background', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'default' => '#f7fbff',
            'selectors' => [ '{{WRAPPER}} .ahn-hero-banner' => 'background-color: {{VALUE}};' ],
        ]);

        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'title_typography',
            'selector' => '{{WRAPPER}} .ahn-hero-banner h2',
        ]);

        $this->add_control('title_color', [
            'label' => __('Title color', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'default' => '#102a43',
            'selectors' => [ '{{WRAPPER}} .ahn-hero-banner h2' => 'color: {{VALUE}};' ],
        ]);

        $this->add_control('description_color', [
            'label' => __('Description color', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'default' => '#6b7a91',
            'selectors' => [ '{{WRAPPER}} .ahn-hero-banner p' => 'color: {{VALUE}};' ],
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $hero_image = !empty($settings['hero_image']['url']) ? esc_url($settings['hero_image']['url']) : '';
        $layout = $settings['layout'];
        $gradient_title = $settings['gradient_title'] === 'yes';
        $show_features = $settings['show_features'] === 'yes';
        $show_arrow = $settings['show_primary_arrow'] === 'yes';
        ?>
        <style>
            {{WRAPPER}} .ahn-hero-banner {
                position: relative;
                overflow: hidden;
                background: linear-gradient(135deg, #0b1f3a 0%, #1a4a8c 100%);
                color: #fff;
                padding: 120px 0;
            }

            {{WRAPPER}} .ahn-hero-banner::before {
                content: "";
                position: absolute;
                inset: 0;
                background:
                    radial-gradient(50% 80% at 20% 100%, rgba(47, 128, 237, 0.45), transparent 60%),
                    radial-gradient(40% 60% at 80% 0%, rgba(120, 180, 255, 0.3), transparent 60%);
                pointer-events: none;
            }

            {{WRAPPER}} .ahn-hero-banner-inner {
                position: relative;
                z-index: 1;
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 64px;
                align-items: center;
                max-width: 1200px;
                margin: 0 auto;
                padding: 0 24px;
            }

            {{WRAPPER}} .ahn-hero-banner-inner.layout-right {
                grid-template-columns: 1fr 1fr;
            }

            {{WRAPPER}} .ahn-hero-banner-inner.layout-left {
                grid-template-columns: 1fr 1fr;
            }

            {{WRAPPER}} .ahn-hero-banner-inner.layout-left .ahn-hero-banner-copy {
                order: 2;
            }

            {{WRAPPER}} .ahn-hero-banner-inner.layout-left .ahn-hero-banner-image {
                order: 1;
            }

            {{WRAPPER}} .ahn-hero-banner-copy {
                display: flex;
                flex-direction: column;
                gap: 20px;
            }

            {{WRAPPER}} .ahn-hero-eyebrows {
                display: flex;
                flex-wrap: wrap;
                gap: 8px;
                margin-bottom: 8px;
            }

            {{WRAPPER}} .ahn-hero-eyebrow {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                padding: 7px 13px;
                border-radius: 999px;
                background: rgba(255, 255, 255, 0.08);
                border: 1px solid rgba(255, 255, 255, 0.16);
                font-size: 12px;
                font-weight: 500;
                letter-spacing: 0.01em;
                backdrop-filter: blur(8px);
                -webkit-backdrop-filter: blur(8px);
                color: rgba(255, 255, 255, 0.88);
            }

            {{WRAPPER}} .ahn-hero-eyebrow .dot {
                width: 6px;
                height: 6px;
                border-radius: 50%;
                background: #39e08a;
                box-shadow: 0 0 0 4px rgba(57, 224, 138, 0.18);
                animation: pulse 2.4s ease-in-out infinite;
            }

            {{WRAPPER}} .ahn-hero-eyebrow.eyebrow--ghost {
                background: rgba(255, 255, 255, 0.04);
                color: rgba(255, 255, 255, 0.72);
            }

            @keyframes pulse {
                0%, 100% { box-shadow: 0 0 0 0 rgba(57, 224, 138, 0.35); }
                50% { box-shadow: 0 0 0 6px rgba(57, 224, 138, 0); }
            }

            {{WRAPPER}} h1 {
                font-family: "Inter Tight", system-ui, sans-serif;
                font-size: 64px;
                font-weight: 800;
                color: #fff;
                line-height: 1.02;
                letter-spacing: -0.035em;
                margin: 0;
            }

            {{WRAPPER}} h1.gradient-text em {
                font-style: normal;
                background: linear-gradient(120deg, #fff 0%, #9cc4fa 50%, #5aa0f5 100%);
                -webkit-background-clip: text;
                background-clip: text;
                -webkit-text-fill-color: transparent;
            }

            {{WRAPPER}} p {
                font-size: 17px;
                color: rgba(255, 255, 255, 0.78);
                line-height: 1.6;
                max-width: 540px;
                margin: 0;
            }

            {{WRAPPER}} p strong {
                color: #fff;
                font-weight: 600;
            }

            {{WRAPPER}} .ahn-hero-feats {
                list-style: none;
                padding: 0;
                margin: 24px 0 0;
                display: flex;
                flex-wrap: wrap;
                gap: 18px 22px;
            }

            {{WRAPPER}} .ahn-hero-feats li {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                font-size: 13px;
                color: rgba(255, 255, 255, 0.85);
                font-weight: 500;
            }

            {{WRAPPER}} .ahn-hero-feats li svg {
                flex-shrink: 0;
                color: #39e08a;
            }

            {{WRAPPER}} .ahn-hero-banner-ctas {
                display: flex;
                gap: 12px;
                margin-top: 24px;
            }

            {{WRAPPER}} .ahn-hero-banner-image {
                aspect-ratio: 4/5;
                border-radius: 20px;
                background-size: cover;
                background-position: center;
            }

            @media (max-width: 1024px) {
                {{WRAPPER}} .ahn-hero-banner-inner {
                    grid-template-columns: 1fr;
                    gap: 36px;
                }

                {{WRAPPER}} .ahn-hero-banner-inner.layout-left .ahn-hero-banner-copy {
                    order: 0;
                }

                {{WRAPPER}} .ahn-hero-banner-inner.layout-left .ahn-hero-banner-image {
                    order: 0;
                }

                {{WRAPPER}} h1 {
                    font-size: 48px;
                }
            }

            @media (max-width: 768px) {
                {{WRAPPER}} .ahn-hero-banner {
                    padding: 80px 0;
                }

                {{WRAPPER}} h1 {
                    font-size: 36px;
                }

                {{WRAPPER}} p {
                    font-size: 15px;
                }

                {{WRAPPER}} .ahn-hero-feats {
                    gap: 12px 16px;
                }

                {{WRAPPER}} .ahn-hero-banner-ctas {
                    flex-direction: column;
                }
            }
        </style>

        <section class="ahn-hero-banner">
            <div class="ahn-hero-banner-inner <?php echo $layout === 'right' ? 'layout-right' : 'layout-left'; ?>">
                <div class="ahn-hero-banner-copy">
                    <?php if (!empty($settings['eyebrows'])) : ?>
                        <div class="ahn-hero-eyebrows">
                            <?php foreach ($settings['eyebrows'] as $eyebrow) : ?>
                                <span class="ahn-hero-eyebrow eyebrow--<?php echo esc_attr($eyebrow['style']); ?>">
                                    <?php if ($eyebrow['show_dot'] === 'yes') : ?><span class="dot"></span><?php endif; ?>
                                    <?php echo esc_html($eyebrow['text']); ?>
                                </span>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($settings['title'])) : ?>
                        <h1 class="<?php echo $gradient_title ? 'gradient-text' : ''; ?>">
                            <?php echo wp_kses_post($settings['title']); ?>
                        </h1>
                    <?php endif; ?>
                    <?php if (!empty($settings['description'])) : ?>
                        <p><?php echo wp_kses_post($settings['description']); ?></p>
                    <?php endif; ?>
                    <?php if ($show_features && !empty($settings['features'])) : ?>
                        <ul class="ahn-hero-feats" aria-label="Included with every policy">
                            <?php foreach ($settings['features'] as $feature) : ?>
                                <li>
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                                        <path d="M5 12.5l4.5 4.5L19 7.5" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    <?php echo esc_html($feature['feature_text']); ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                    <div class="ahn-hero-banner-ctas">
                        <a class="btn btn-primary btn-lg" href="<?php echo esc_url($settings['primary_button_link']['url']); ?>">
                            <?php echo esc_html($settings['primary_button_text']); ?>
                            <?php if ($show_arrow) : ?>
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none">
                                    <path d="M5 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            <?php endif; ?>
                        </a>
                        <a class="btn btn-on-dark-outline btn-lg" href="<?php echo esc_url($settings['secondary_button_link']['url']); ?>"><?php echo esc_html($settings['secondary_button_text']); ?></a>
                    </div>
                </div>
                <?php if ($hero_image) : ?>
                    <div class="ahn-hero-banner-image" style="background-image: url('<?php echo $hero_image; ?>');"></div>
                <?php endif; ?>
            </div>
        </section>
        <?php
    }
}
