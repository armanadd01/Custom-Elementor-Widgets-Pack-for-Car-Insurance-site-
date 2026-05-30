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

class Ahn_Custom_Carousel_Widget extends Widget_Base {
    public function get_name() {
        return 'ahn_carousel';
    }

    public function get_title() {
        return __('Carousel', 'ahn-custom-elementor-widgets-pack');
    }

    public function get_icon() {
        return 'eicon-slider-album';
    }

    public function get_categories() {
        return ['ahn-custom'];
    }

    public function get_keywords() {
        return ['carousel', 'slider', 'gallery', 'slider'];
    }

    public function get_script_depends() {
        return ['ahn-custom-elementor-widgets-pack'];
    }

    public function get_style_depends() {
        return ['ahn-custom-elementor-widgets-pack'];
    }

    protected function register_controls() {
        $this->start_controls_section('section_content', [ 'label' => __('Carousel Items', 'ahn-custom-elementor-widgets-pack') ]);

        $repeater = new Repeater();

        $repeater->add_control('image', [
            'label' => __('Image', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::MEDIA,
            'default' => [ 'url' => '' ],
        ]);

        $repeater->add_control('title', [
            'label' => __('Title', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::TEXT,
            'default' => __('Slide Title', 'ahn-custom-elementor-widgets-pack'),
        ]);

        $repeater->add_control('description', [
            'label' => __('Description', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::TEXTAREA,
            'default' => __('Slide description goes here.', 'ahn-custom-elementor-widgets-pack'),
        ]);

        $repeater->add_control('link', [
            'label' => __('Link (optional)', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::URL,
            'default' => [ 'url' => '#' ],
        ]);

        $this->add_control('slides', [
            'label' => __('Slides', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::REPEATER,
            'fields' => $repeater->get_controls(),
            'default' => [
                [ 'title' => __('Slide 1', 'ahn-custom-elementor-widgets-pack'), 'description' => __('First slide content.', 'ahn-custom-elementor-widgets-pack') ],
                [ 'title' => __('Slide 2', 'ahn-custom-elementor-widgets-pack'), 'description' => __('Second slide content.', 'ahn-custom-elementor-widgets-pack') ],
                [ 'title' => __('Slide 3', 'ahn-custom-elementor-widgets-pack'), 'description' => __('Third slide content.', 'ahn-custom-elementor-widgets-pack') ],
            ],
            'title_field' => '{{{ title }}}',
        ]);

        $this->add_control('show_arrows', [
            'label' => __('Show Navigation Arrows', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::SWITCHER,
            'default' => 'yes',
        ]);

        $this->add_control('show_dots', [
            'label' => __('Show Navigation Dots', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::SWITCHER,
            'default' => 'yes',
        ]);

        $this->add_control('autoplay', [
            'label' => __('Autoplay', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::SWITCHER,
            'default' => 'yes',
        ]);

        $this->add_control('autoplay_speed', [
            'label' => __('Autoplay Speed (ms)', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::NUMBER,
            'default' => 5000,
            'condition' => [ 'autoplay' => 'yes' ],
        ]);

        $this->end_controls_section();

        $this->start_controls_section('style', [ 'label' => __('Style', 'ahn-custom-elementor-widgets-pack'), 'tab' => Controls_Manager::TAB_STYLE ]);

        $this->add_control('slide_height', [
            'label' => __('Slide Height', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::SLIDER,
            'range' => [ 'px' => [ 'min' => 200, 'max' => 800 ] ],
            'default' => [ 'size' => 400, 'unit' => 'px' ],
            'selectors' => [ '{{WRAPPER}} .ahn-carousel-slide' => 'height: {{SIZE}}{{UNIT}};' ],
        ]);

        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'title_typography',
            'selector' => '{{WRAPPER}} .ahn-carousel-slide-title',
        ]);

        $this->add_control('title_color', [
            'label' => __('Title Color', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'default' => '#ffffff',
            'selectors' => [ '{{WRAPPER}} .ahn-carousel-slide-title' => 'color: {{VALUE}};' ],
        ]);

        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'description_typography',
            'selector' => '{{WRAPPER}} .ahn-carousel-slide-description',
        ]);

        $this->add_control('description_color', [
            'label' => __('Description Color', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'default' => '#ffffff',
            'selectors' => [ '{{WRAPPER}} .ahn-carousel-slide-description' => 'color: {{VALUE}};' ],
        ]);

        $this->add_control('overlay_color', [
            'label' => __('Overlay Color', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'default' => 'rgba(0, 0, 0, 0.4)',
            'selectors' => [ '{{WRAPPER}} .ahn-carousel-slide-overlay' => 'background: {{VALUE}};' ],
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $widget_id = 'ahn-carousel-' . $this->get_id();
        $show_arrows = $settings['show_arrows'] === 'yes';
        $show_dots = $settings['show_dots'] === 'yes';
        $autoplay = $settings['autoplay'] === 'yes';
        $autoplay_speed = $settings['autoplay_speed'];
        ?>
        <style>
            {{WRAPPER}} .ahn-carousel-widget {
                position: relative;
                overflow: hidden;
                width: 100%;
            }

            {{WRAPPER}} .ahn-carousel-track {
                display: flex;
                transition: transform 0.5s ease-in-out;
                width: 100%;
            }

            {{WRAPPER}} .ahn-carousel-slide {
                flex: 0 0 100%;
                width: 100%;
                position: relative;
                overflow: hidden;
                display: flex;
                align-items: center;
                justify-content: center;
                text-align: center;
                color: #fff;
            }

            {{WRAPPER}} .ahn-carousel-slide-image {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background-size: cover;
                background-position: center;
                z-index: 1;
            }

            {{WRAPPER}} .ahn-carousel-slide-overlay {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.4);
                z-index: 2;
            }

            {{WRAPPER}} .ahn-carousel-slide-content {
                position: relative;
                z-index: 3;
                padding: 40px;
                max-width: 800px;
            }

            {{WRAPPER}} .ahn-carousel-slide-title {
                font-family: "Inter Tight", sans-serif;
                font-size: 32px;
                font-weight: 800;
                margin-bottom: 15px;
            }

            {{WRAPPER}} .ahn-carousel-slide-description {
                font-size: 16px;
                line-height: 1.6;
            }

            {{WRAPPER}} .ahn-carousel-arrow {
                position: absolute;
                top: 50%;
                transform: translateY(-50%);
                background: rgba(255, 255, 255, 0.2);
                border: none;
                width: 44px;
                height: 44px;
                border-radius: 50%;
                color: #fff;
                display: flex;
                align-items: center;
                justify-content: center;
                cursor: pointer;
                z-index: 10;
                transition: background 0.3s ease;
                backdrop-filter: blur(4px);
            }

            {{WRAPPER}} .ahn-carousel-arrow:hover {
                background: rgba(255, 255, 255, 0.4);
            }

            {{WRAPPER}} .ahn-carousel-arrow-prev { left: 20px; }
            {{WRAPPER}} .ahn-carousel-arrow-next { right: 20px; }

            {{WRAPPER}} .ahn-carousel-dots {
                position: absolute;
                bottom: 20px;
                left: 50%;
                transform: translateX(-50%);
                display: flex;
                gap: 10px;
                z-index: 10;
            }

            {{WRAPPER}} .ahn-carousel-dot {
                width: 10px;
                height: 10px;
                border-radius: 50%;
                background: rgba(255, 255, 255, 0.4);
                border: none;
                padding: 0;
                cursor: pointer;
                transition: all 0.3s ease;
            }

            {{WRAPPER}} .ahn-carousel-dot.active {
                background: #fff;
                transform: scale(1.2);
            }
        </style>

        <div class="ahn-carousel-widget" id="<?php echo esc_attr($widget_id); ?>" data-autoplay="<?php echo $autoplay ? 'true' : 'false'; ?>" data-autoplay-speed="<?php echo esc_attr($autoplay_speed); ?>">
            <div class="ahn-carousel-track">
                <?php if (!empty($settings['slides'])) : ?>
                    <?php foreach ($settings['slides'] as $index => $slide) : ?>
                        <div class="ahn-carousel-slide <?php echo $index === 0 ? 'active' : ''; ?>">
                            <?php $image_url = !empty($slide['image']['url']) ? esc_url($slide['image']['url']) : ''; ?>
                            <?php if ($image_url) : ?>
                                <div class="ahn-carousel-slide-image" style="background-image: url('<?php echo $image_url; ?>');"></div>
                            <?php endif; ?>
                            <div class="ahn-carousel-slide-overlay"></div>
                            <div class="ahn-carousel-slide-content">
                                <?php if (!empty($slide['title'])) : ?>
                                    <h3 class="ahn-carousel-slide-title"><?php echo esc_html($slide['title']); ?></h3>
                                <?php endif; ?>
                                <?php if (!empty($slide['description'])) : ?>
                                    <p class="ahn-carousel-slide-description"><?php echo esc_html($slide['description']); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            <?php if ($show_arrows) : ?>
                <button class="ahn-carousel-arrow ahn-carousel-arrow-prev" aria-label="Previous slide">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M15 18l-6-6 6-6"/>
                    </svg>
                </button>
                <button class="ahn-carousel-arrow ahn-carousel-arrow-next" aria-label="Next slide">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 18l6-6-6-6"/>
                    </svg>
                </button>
            <?php endif; ?>
            <?php if ($show_dots) : ?>
                <div class="ahn-carousel-dots">
                    <?php if (!empty($settings['slides'])) : ?>
                        <?php foreach ($settings['slides'] as $index => $slide) : ?>
                            <button class="ahn-carousel-dot <?php echo $index === 0 ? 'active' : ''; ?>" data-slide="<?php echo esc_attr($index); ?>" aria-label="Go to slide <?php echo $index + 1; ?>"></button>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
        <?php
    }
}
