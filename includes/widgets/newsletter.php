<?php
if (!defined('ABSPATH')) {
    exit;
}

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Widget_Base;

class Ahn_Custom_Newsletter_Widget extends Widget_Base {
    public function get_name() {
        return 'ahn_newsletter';
    }

    public function get_title() {
        return __('Newsletter Signup', 'ahn-custom-elementor-widgets-pack');
    }

    public function get_icon() {
        return 'eicon-mail';
    }

    public function get_categories() {
        return ['ahn-custom'];
    }

    public function get_keywords() {
        return ['newsletter', 'subscribe', 'form', 'email', 'cta'];
    }

    public function get_style_depends() {
        return ['ahn-custom-elementor-widgets-pack'];
    }

    protected function register_controls() {
        // CONTENT SECTION
        $this->start_controls_section('section_content', [
            'label' => __('Content', 'ahn-custom-elementor-widgets-pack'),
        ]);

        $this->add_control('title', [
            'label' => __('Title', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::TEXT,
            'default' => __('Stay in the loop', 'ahn-custom-elementor-widgets-pack'),
        ]);

        $this->add_control('description', [
            'label' => __('Description', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::TEXTAREA,
            'default' => __('Get travel tips and exclusive discounts sent to your inbox.', 'ahn-custom-elementor-widgets-pack'),
        ]);

        $this->add_control('placeholder', [
            'label' => __('Input Placeholder', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::TEXT,
            'default' => __('Enter your email', 'ahn-custom-elementor-widgets-pack'),
        ]);

        $this->add_control('button_text', [
            'label' => __('Button Text', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::TEXT,
            'default' => __('Subscribe', 'ahn-custom-elementor-widgets-pack'),
        ]);

        $this->end_controls_section();

        // STYLE SECTION
        $this->start_controls_section('section_style', [
            'label' => __('Style', 'ahn-custom-elementor-widgets-pack'),
            'tab' => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_group_control(Group_Control_Background::get_type(), [
            'name' => 'background',
            'label' => __('Background', 'ahn-custom-elementor-widgets-pack'),
            'types' => ['classic', 'gradient'],
            'selector' => '{{WRAPPER}} .newsletter',
        ]);

        $this->add_control('btn_bg', [
            'label' => __('Button Color', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'default' => '#2f80ed',
            'selectors' => ['{{WRAPPER}} .news-form .btn' => 'background: {{VALUE}};'],
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        ?>
        <style>
            {{WRAPPER}} .ahn-newsletter-widget { padding: 48px 0; }
            {{WRAPPER}} .newsletter { 
                padding: 48px; border-radius: 24px; background: #0b1f3a; color: #fff; text-align: center;
                position: relative; overflow: hidden;
            }
            {{WRAPPER}} .section-head h2 { font-family: "Inter Tight", sans-serif; font-size: 32px; font-weight: 800; margin-bottom: 12px; color: #fff; }
            {{WRAPPER}} .section-head p { font-size: 16px; color: rgba(255,255,255,0.8); margin-bottom: 32px; }
            
            {{WRAPPER}} .news-form { display: flex; gap: 12px; max-width: 500px; margin: 0 auto; }
            {{WRAPPER}} .news-input { 
                flex: 1; padding: 14px 20px; border-radius: 12px; border: 1px solid rgba(255,255,255,0.2); 
                background: rgba(255,255,255,0.05); color: #fff; font-size: 14px;
            }
            {{WRAPPER}} .news-form .btn { padding: 14px 28px; border-radius: 12px; font-weight: 700; border: none; cursor: pointer; transition: all 0.3s ease; }
            
            @media (max-width: 640px) {
                {{WRAPPER}} .news-form { flex-direction: column; }
            }
        </style>
        <div class="ahn-newsletter-widget">
            <div class="newsletter">
                <div class="section-head">
                    <?php if (!empty($settings['title'])) : ?>
                        <h2><?php echo esc_html($settings['title']); ?></h2>
                    <?php endif; ?>
                    <?php if (!empty($settings['description'])) : ?>
                        <p><?php echo wp_kses_post($settings['description']); ?></p>
                    <?php endif; ?>
                </div>
                <form class="news-form" onsubmit="event.preventDefault(); alert('Subscription feature would be integrated here.');">
                    <input type="email" class="news-input" placeholder="<?php echo esc_attr($settings['placeholder']); ?>" required />
                    <button type="submit" class="btn btn-primary"><?php echo esc_html($settings['button_text']); ?></button>
                </form>
            </div>
        </div>
        <?php
    }
}
