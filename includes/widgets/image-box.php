<?php
if (!defined('ABSPATH')) {
    exit;
}

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Widget_Base;

class Ahn_Custom_Image_Box_Widget extends Widget_Base {
    public function get_name() {
        return 'ahn_image_box';
    }

    public function get_title() {
        return __('Premium Image Card', 'ahn-custom-elementor-widgets-pack');
    }

    public function get_icon() {
        return 'eicon-image-box';
    }

    public function get_categories() {
        return ['ahn-custom'];
    }

    public function get_style_depends() {
        return ['ahn-custom-elementor-widgets-pack'];
    }

    protected function register_controls() {
        $this->start_controls_section('content', [ 'label' => __('Content', 'ahn-custom-elementor-widgets-pack') ]);

        $this->add_control('image', [
            'label' => __('Choose Image', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::MEDIA,
            'default' => [
                'url' => 'https://images.unsplash.com/photo-1449965408869-eaa3f722e40d?auto=format&fit=crop&w=800&q=80',
            ],
        ]);

        $this->add_control('title', [
            'label' => __('Title', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::TEXT,
            'default' => __('Explore the Road', 'ahn-custom-elementor-widgets-pack'),
        ]);

        $this->add_control('description', [
            'label' => __('Description', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::TEXTAREA,
            'default' => __('Premium protection for every mile of your journey.', 'ahn-custom-elementor-widgets-pack'),
        ]);

        $this->add_control('layout', [
            'label' => __('Layout Style', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::SELECT,
            'options' => [
                'classic' => __('Classic (Image Top)', 'ahn-custom-elementor-widgets-pack'),
                'overlay' => __('Overlay (Text on Image)', 'ahn-custom-elementor-widgets-pack'),
                'side' => __('Side by Side', 'ahn-custom-elementor-widgets-pack'),
            ],
            'default' => 'classic',
        ]);

        $this->add_control('image_ratio', [
            'label' => __('Image Ratio', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::SELECT,
            'options' => [
                '1/1' => __('Square (1:1)', 'ahn-custom-elementor-widgets-pack'),
                '4/3' => __('Standard (4:3)', 'ahn-custom-elementor-widgets-pack'),
                '16/9' => __('Widescreen (16:9)', 'ahn-custom-elementor-widgets-pack'),
                '3/4' => __('Portrait (3:4)', 'ahn-custom-elementor-widgets-pack'),
            ],
            'default' => '16/9',
            'selectors' => [ '{{WRAPPER}} .ahn-img-container' => 'aspect-ratio: {{VALUE}};' ],
        ]);

        $this->end_controls_section();

        // STYLE TAB
        $this->start_controls_section('style_card', [ 'label' => __('Card Style', 'ahn-custom-elementor-widgets-pack'), 'tab' => Controls_Manager::TAB_STYLE ]);

        $this->add_group_control(Group_Control_Border::get_type(), [
            'name' => 'card_border',
            'selector' => '{{WRAPPER}} .ahn-image-card',
        ]);

        $this->add_responsive_control('card_radius', [
            'label' => __('Border Radius', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::DIMENSIONS,
            'default' => [ 'top' => '20', 'right' => '20', 'bottom' => '20', 'left' => '20', 'unit' => 'px' ],
            'selectors' => [ '{{WRAPPER}} .ahn-image-card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
        ]);

        $this->add_group_control(Group_Control_Box_Shadow::get_type(), [
            'name' => 'card_shadow',
            'selector' => '{{WRAPPER}} .ahn-image-card',
        ]);

        $this->add_control('hover_zoom', [
            'label' => __('Enable Hover Zoom', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::SWITCHER,
            'default' => 'yes',
        ]);

        $this->end_controls_section();

        $this->start_controls_section('style_content', [ 'label' => __('Content Style', 'ahn-custom-elementor-widgets-pack'), 'tab' => Controls_Manager::TAB_STYLE ]);

        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name' => 'title_typo',
            'selector' => '{{WRAPPER}} .ahn-image-card h3',
        ]);

        $this->add_control('title_color', [
            'label' => __('Title Color', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'default' => '#0b1f3a',
            'selectors' => [ '{{WRAPPER}} .ahn-image-card h3' => 'color: {{VALUE}};' ],
        ]);

        $this->add_control('desc_color', [
            'label' => __('Description Color', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'default' => '#3c4a63',
            'selectors' => [ '{{WRAPPER}} .ahn-image-card p' => 'color: {{VALUE}};' ],
        ]);

        $this->add_control('overlay_bg', [
            'label' => __('Overlay Background', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'default' => 'rgba(11, 31, 58, 0.7)',
            'selectors' => [ '{{WRAPPER}} .style-overlay .ahn-content-wrap' => 'background: {{VALUE}};' ],
            'condition' => [ 'layout' => 'overlay' ],
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $img_url = !empty($settings['image']['url']) ? esc_url($settings['image']['url']) : '';
        $zoom_class = $settings['hover_zoom'] === 'yes' ? 'enable-zoom' : '';
        
        ?>
        <style>
            {{WRAPPER}} .ahn-image-card { 
                position: relative; 
                overflow: hidden; 
                background: #fff; 
                transition: all 0.4s cubic-bezier(0.2, 0.8, 0.2, 1);
                border: 1px solid #e5eaf2;
            }
            {{WRAPPER}} .ahn-img-container { width: 100%; overflow: hidden; position: relative; }
            {{WRAPPER}} .ahn-img-container img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.8s ease; }
            
            {{WRAPPER}}.enable-zoom:hover .ahn-img-container img { transform: scale(1.08); }
            
            {{WRAPPER}} .ahn-content-wrap { padding: 24px; display: flex; flex-direction: column; gap: 10px; }
            
            {{WRAPPER}} .ahn-image-card h3 { 
                font-family: "Inter Tight", sans-serif; 
                font-weight: 700; 
                font-size: 20px; 
                margin: 0; 
                color: #0b1f3a;
            }
            {{WRAPPER}} .ahn-image-card p { font-size: 14.5px; line-height: 1.6; color: #3c4a63; margin: 0; }
            
            {{WRAPPER}} .style-overlay .ahn-content-wrap { 
                position: absolute; 
                inset: 20px; 
                top: auto; 
                background: rgba(11, 31, 58, 0.8); 
                backdrop-filter: blur(8px); 
                -webkit-backdrop-filter: blur(8px);
                border-radius: 16px; 
                color: #fff;
            }
            {{WRAPPER}} .style-overlay h3, {{WRAPPER}} .style-overlay p { color: #fff !important; }
            
            {{WRAPPER}} .style-side { display: flex; flex-direction: row; }
            {{WRAPPER}} .style-side .ahn-img-container { width: 40%; flex-shrink: 0; }
            {{WRAPPER}} .style-side .ahn-content-wrap { width: 60%; justify-content: center; }
            
            @media (max-width: 768px) {
                {{WRAPPER}} .style-side { flex-direction: column; }
                {{WRAPPER}} .style-side .ahn-img-container { width: 100%; }
                {{WRAPPER}} .style-side .ahn-content-wrap { width: 100%; }
            }
        </style>

        <div class="ahn-image-card style-<?php echo esc_attr($settings['layout']); ?> <?php echo esc_attr($zoom_class); ?>">
            <div class="ahn-img-container">
                <img src="<?php echo $img_url; ?>" alt="<?php echo esc_attr($settings['title']); ?>">
            </div>
            <div class="ahn-content-wrap">
                <?php if (!empty($settings['title'])) : ?>
                    <h3><?php echo esc_html($settings['title']); ?></h3>
                <?php endif; ?>
                <?php if (!empty($settings['description'])) : ?>
                    <p><?php echo esc_html($settings['description']); ?></p>
                <?php endif; ?>
            </div>
        </div>
        <?php
    }
}
