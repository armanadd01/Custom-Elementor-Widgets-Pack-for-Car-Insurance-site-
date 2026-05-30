<?php
if (!defined('ABSPATH')) {
    exit;
}

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Image_Size;
use Elementor\Repeater;
use Elementor\Widget_Base;

class Ahn_Custom_Elementor_Testimonials_Widget extends Widget_Base {
    public function get_name() {
        return 'ahn_custom_testimonials';
    }

    public function get_title() {
        return __('Dynamic Testimonials', 'ahn-custom-elementor-widgets-pack');
    }

    public function get_icon() {
        return 'eicon-testimonial';
    }

    public function get_categories() {
        return ['ahn-custom'];
    }

    public function get_keywords() {
        return ['testimonials', 'reviews', 'quotes', 'stars', 'ratings', 'dynamic', 'cpt'];
    }

    public function get_script_depends() {
        return ['ahn-custom-elementor-widgets-pack'];
    }

    public function get_style_depends() {
        return ['ahn-custom-elementor-widgets-pack'];
    }

    protected function register_controls() {
        // --- CONTENT: SECTION HEADER ---
        $this->start_controls_section('section_header', [ 'label' => __('Section Header', 'ahn-custom-elementor-widgets-pack') ]);

        $this->add_control('eyebrow_text', [ 'label' => __('Eyebrow Text', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::TEXT, 'default' => __('Testimonials', 'ahn-custom-elementor-widgets-pack') ]);
        $this->add_control('section_title', [ 'label' => __('Section Title', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::TEXT, 'default' => __('Trusted by thousands of drivers', 'ahn-custom-elementor-widgets-pack') ]);
        $this->add_control('section_description', [ 'label' => __('Section Description', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::TEXTAREA, 'default' => __('4.9/5 across 50,000+ verified reviews.', 'ahn-custom-elementor-widgets-pack') ]);

        $this->end_controls_section();

        // --- CONTENT: DATA SOURCE ---
        $this->start_controls_section('section_query', [ 'label' => __('Data Source & Query', 'ahn-custom-elementor-widgets-pack') ]);

        $this->add_control('data_source', [
            'label' => __('Select Data Source', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::SELECT,
            'options' => [
                'manual' => __('Manual (Repeater)', 'ahn-custom-elementor-widgets-pack'),
                'cpt'    => __('Testimonials CPT', 'ahn-custom-elementor-widgets-pack'),
            ],
            'default' => 'cpt',
        ]);

        $this->add_control('posts_per_page', [ 'label' => __('Total Items', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::NUMBER, 'default' => 6, 'condition' => [ 'data_source' => 'cpt' ] ]);
        $this->add_control('orderby', [ 'label' => __('Order By', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::SELECT, 'options' => [ 'date' => __('Date', 'ahn-custom-elementor-widgets-pack'), 'title' => __('Name', 'ahn-custom-elementor-widgets-pack'), 'rand' => __('Random', 'ahn-custom-elementor-widgets-pack'), 'menu_order' => __('Custom Order', 'ahn-custom-elementor-widgets-pack') ], 'default' => 'date', 'condition' => [ 'data_source' => 'cpt' ] ]);
        $this->add_control('order', [ 'label' => __('Order', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::SELECT, 'options' => [ 'DESC' => __('DESC', 'ahn-custom-elementor-widgets-pack'), 'ASC' => __('ASC', 'ahn-custom-elementor-widgets-pack') ], 'default' => 'DESC', 'condition' => [ 'data_source' => 'cpt' ] ]);

        // Manual Repeater
        $repeater = new Repeater();
        $repeater->add_control('author_name', [ 'label' => __('Name', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::TEXT, 'default' => __('John Doe', 'ahn-custom-elementor-widgets-pack') ]);
        $repeater->add_control('author_profession', [ 'label' => __('Profession', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::TEXT ]);
        $repeater->add_control('author_company', [ 'label' => __('Company', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::TEXT ]);
        $repeater->add_control('star_rating', [ 'label' => __('Rating', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::NUMBER, 'min' => 1, 'max' => 5, 'default' => 5 ]);
        $repeater->add_control('quote_text', [ 'label' => __('Testimonial', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::TEXTAREA, 'default' => __('Great experience!', 'ahn-custom-elementor-widgets-pack') ]);
        $repeater->add_control('review_source', [ 'label' => __('Review Source (e.g. Google)', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::TEXT ]);
        $repeater->add_control('source_logo', [ 'label' => __('Source Logo', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::MEDIA ]);
        $repeater->add_control('avatar_image', [ 'label' => __('Photo', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::MEDIA ]);

        $this->add_control('testimonial_cards', [ 'label' => __('Testimonials', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::REPEATER, 'fields' => $repeater->get_controls(), 'condition' => [ 'data_source' => 'manual' ] ]);

        $this->end_controls_section();

        // --- CONTENT: DISPLAY ---
        $this->start_controls_section('section_display', [ 'label' => __('Layout & Style', 'ahn-custom-elementor-widgets-pack') ]);
        $this->add_control('layout_style', [ 'label' => __('Layout', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::SELECT, 'options' => [ 'grid' => __('Grid', 'ahn-custom-elementor-widgets-pack'), 'carousel' => __('Carousel', 'ahn-custom-elementor-widgets-pack') ], 'default' => 'grid' ]);
        $this->add_responsive_control('columns', [ 'label' => __('Columns', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::SELECT, 'default' => '3', 'options' => [ '1' => '1', '2' => '2', '3' => '3', '4' => '4' ], 'condition' => [ 'layout_style' => 'grid' ] ]);
        $this->end_controls_section();

        // --- STYLE: SECTION ---
        $this->start_controls_section('style_section', [ 'label' => __('Section Style', 'ahn-custom-elementor-widgets-pack'), 'tab' => Controls_Manager::TAB_STYLE ]);
        
        $this->add_responsive_control('section_padding', [
            'label' => __('Padding', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', 'em', '%'],
            'selectors' => [ '{{WRAPPER}} .ahn-testimonials-v3' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
        ]);

        $this->add_group_control(Group_Control_Background::get_type(), [
            'name' => 'section_bg',
            'label' => __('Background', 'ahn-custom-elementor-widgets-pack'),
            'types' => ['classic', 'gradient'],
            'selector' => '{{WRAPPER}} .ahn-testimonials-v3',
        ]);

        $this->end_controls_section();

        // --- STYLE: CARD ---
        $this->start_controls_section('style_card', [ 'label' => __('Testimonial Card', 'ahn-custom-elementor-widgets-pack'), 'tab' => Controls_Manager::TAB_STYLE ]);

        $this->add_responsive_control('card_padding', [
            'label' => __('Padding', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', 'em', '%'],
            'default' => [ 'top' => 36, 'right' => 36, 'bottom' => 36, 'left' => 36, 'unit' => 'px' ],
            'selectors' => [ '{{WRAPPER}} .testi-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
        ]);

        $this->add_control('card_border_radius', [
            'label' => __('Border Radius', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', '%'],
            'default' => [ 'top' => 24, 'right' => 24, 'bottom' => 24, 'left' => 24, 'unit' => 'px' ],
            'selectors' => [ '{{WRAPPER}} .testi-card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
        ]);

        $this->start_controls_tabs('tabs_card_style');

        $this->start_controls_tab('tab_card_normal', [ 'label' => __('Normal', 'ahn-custom-elementor-widgets-pack') ]);

        $this->add_group_control(Group_Control_Background::get_type(), [
            'name' => 'card_bg',
            'label' => __('Background', 'ahn-custom-elementor-widgets-pack'),
            'types' => ['classic', 'gradient'],
            'selector' => '{{WRAPPER}} .testi-card',
        ]);

        $this->add_group_control(Group_Control_Border::get_type(), [
            'name' => 'card_border',
            'selector' => '{{WRAPPER}} .testi-card',
        ]);

        $this->add_group_control(Group_Control_Box_Shadow::get_type(), [
            'name' => 'card_box_shadow',
            'selector' => '{{WRAPPER}} .testi-card',
        ]);

        $this->end_controls_tab();

        $this->start_controls_tab('tab_card_hover', [ 'label' => __('Hover', 'ahn-custom-elementor-widgets-pack') ]);

        $this->add_group_control(Group_Control_Background::get_type(), [
            'name' => 'card_bg_hover',
            'label' => __('Background', 'ahn-custom-elementor-widgets-pack'),
            'types' => ['classic', 'gradient'],
            'selector' => '{{WRAPPER}} .testi-card:hover',
        ]);

        $this->add_group_control(Group_Control_Border::get_type(), [
            'name' => 'card_border_hover',
            'selector' => '{{WRAPPER}} .testi-card:hover',
        ]);

        $this->add_group_control(Group_Control_Box_Shadow::get_type(), [
            'name' => 'card_box_shadow_hover',
            'selector' => '{{WRAPPER}} .testi-card:hover',
        ]);

        $this->add_control('card_hover_animation', [
            'label' => __('Hover Animation', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::SELECT,
            'default' => 'move-up',
            'options' => [
                'none' => __('None', 'ahn-custom-elementor-widgets-pack'),
                'move-up' => __('Move Up', 'ahn-custom-elementor-widgets-pack'),
                'scale' => __('Scale', 'ahn-custom-elementor-widgets-pack'),
            ],
        ]);

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->end_controls_section();

        // --- STYLE: TYPOGRAPHY ---
        $this->start_controls_section('style_typo', [ 'label' => __('Typography & Colors', 'ahn-custom-elementor-widgets-pack'), 'tab' => Controls_Manager::TAB_STYLE ]);
        
        $this->add_control('header_heading', [ 'label' => __('Section Header', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::HEADING, 'separator' => 'before' ]);
        $this->add_control('title_color', [ 'label' => __('Title Color', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::COLOR, 'selectors' => ['{{WRAPPER}} .ahn-testimonials-v3 h2' => 'color: {{VALUE}};'] ]);
        $this->add_group_control(Group_Control_Typography::get_type(), [ 'name' => 'title_typo', 'selector' => '{{WRAPPER}} .ahn-testimonials-v3 h2' ]);
        
        $this->add_control('content_heading', [ 'label' => __('Testimonial Content', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::HEADING, 'separator' => 'before' ]);
        $this->add_control('name_color', [ 'label' => __('Name Color', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::COLOR, 'selectors' => ['{{WRAPPER}} .testi-name' => 'color: {{VALUE}};'] ]);
        $this->add_group_control(Group_Control_Typography::get_type(), [ 'name' => 'name_typo', 'selector' => '{{WRAPPER}} .testi-name' ]);
        
        $this->add_control('desc_color', [ 'label' => __('Description Color', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::COLOR, 'selectors' => ['{{WRAPPER}} .testi-desc' => 'color: {{VALUE}};'] ]);
        $this->add_group_control(Group_Control_Typography::get_type(), [ 'name' => 'desc_typo', 'selector' => '{{WRAPPER}} .testi-desc' ]);

        $this->add_control('quote_color', [ 'label' => __('Quote Color', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::COLOR, 'selectors' => ['{{WRAPPER}} .testi-quote' => 'color: {{VALUE}};'] ]);
        $this->add_group_control(Group_Control_Typography::get_type(), [ 'name' => 'quote_typo', 'selector' => '{{WRAPPER}} .testi-quote' ]);
        
        $this->add_control('stars_color', [ 'label' => __('Stars Color', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::COLOR, 'default' => '#ffc940', 'selectors' => ['{{WRAPPER}} .testi-stars' => 'color: {{VALUE}};'] ]);

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $source = $settings['data_source'];
        $layout = $settings['layout_style'];

        $testimonials = [];

        if ($source === 'cpt') {
            $query = new \WP_Query([
                'post_type' => 'testimonial',
                'posts_per_page' => $settings['posts_per_page'],
                'orderby' => $settings['orderby'],
                'order' => $settings['order'],
            ]);
            if ($query->have_posts()) {
                while ($query->have_posts()) {
                    $query->the_post();
                    $id = get_the_ID();
                    $testimonials[] = [
                        'name'    => get_the_title(),
                        'quote'   => get_the_content(),
                        'prof'    => get_post_meta($id, 'profession', true),
                        'comp'    => get_post_meta($id, 'company', true),
                        'loc'     => get_post_meta($id, 'location', true),
                        'rating'  => (int)get_post_meta($id, 'rating', true) ?: 5,
                        'avatar'  => get_the_post_thumbnail_url($id, 'thumbnail'),
                    ];
                }
                wp_reset_postdata();
            }
        } else {
            foreach ($settings['testimonial_cards'] as $card) {
                $testimonials[] = [
                    'name'    => $card['author_name'],
                    'quote'   => $card['quote_text'],
                    'prof'    => $card['author_profession'],
                    'comp'    => $card['author_company'],
                    'loc'     => '', // Manual doesn't have location yet
                    'rating'  => $card['star_rating'],
                    'avatar'  => !empty($card['avatar_image']['url']) ? $card['avatar_image']['url'] : '',
                ];
            }
        }

        if (empty($testimonials)) return;

        $wrap_class = "testi-grid columns-{$settings['columns']}";
        if ($layout === 'carousel') $wrap_class = "testi-carousel swiper-container";

        $card_classes = ['testi-card'];
        if (!empty($settings['card_hover_animation']) && $settings['card_hover_animation'] !== 'none') {
            $card_classes[] = 'ani-' . $settings['card_hover_animation'];
        }

        ?>
        <div class="ahn-testimonials-v3">
            <div class="section-head text-center" style="margin-bottom: 56px;">
                <?php if (!empty($settings['eyebrow_text'])) : ?><span class="eyebrow-light"><?php echo esc_html($settings['eyebrow_text']); ?></span><?php endif; ?>
                <?php if (!empty($settings['section_title'])) : ?><h2><?php echo esc_html($settings['section_title']); ?></h2><?php endif; ?>
                <?php if (!empty($settings['section_description'])) : ?><p><?php echo wp_kses_post($settings['section_description']); ?></p><?php endif; ?>
            </div>

            <div class="<?php echo esc_attr($wrap_class); ?>">
                <?php if ($layout === 'carousel') : ?><div class="swiper-wrapper"><?php endif; ?>
                
                <?php foreach ($testimonials as $t) : ?>
                    <div class="testi-item <?php echo $layout === 'carousel' ? 'swiper-slide' : ''; ?>">
                        <article class="<?php echo esc_attr(implode(' ', $card_classes)); ?>" itemscope itemtype="https://schema.org/Review">
                            <div class="testi-stars">
                                <?php echo str_repeat('★', $t['rating']) . str_repeat('☆', 5 - $t['rating']); ?>
                            </div>
                            <div class="testi-quote" itemprop="reviewBody">
                                <?php echo wp_kses_post($t['quote']); ?>
                            </div>
                            <div class="testi-foot">
                                <div class="testi-avatar">
                                    <?php if ($t['avatar']) : ?><img src="<?php echo esc_url($t['avatar']); ?>" alt=""><?php else : ?><div class="ph"></div><?php endif; ?>
                                </div>
                                <div class="testi-meta" itemprop="author" itemscope itemtype="https://schema.org/Person">
                                    <b class="testi-name" itemprop="name"><?php echo esc_html($t['name']); ?></b>
                                    <span class="testi-desc">
                                        <?php 
                                        $desc_parts = array_filter([$t['prof'], $t['comp'], $t['loc']]);
                                        echo esc_html(implode(' · ', $desc_parts)); 
                                        ?>
                                    </span>
                                </div>
                            </div>
                            <div style="display:none">
                                <span itemprop="itemReviewed" itemscope itemtype="https://schema.org/Service"><span itemprop="name">Car Rental Insurance</span></span>
                                <span itemprop="reviewRating" itemscope itemtype="https://schema.org/Rating"><meta itemprop="ratingValue" content="<?php echo $t['rating']; ?>"><meta itemprop="bestRating" content="5"></span>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>

                <?php if ($layout === 'carousel') : ?></div><div class="swiper-pagination"></div><?php endif; ?>
            </div>
        </div>

        <style>
            .ahn-testimonials-v3 { position: relative; }
            .ahn-testimonials-v3 h2 { font-family: "Inter Tight"; font-weight: 800; font-size: 42px; margin: 12px 0; color: #0b1f3a; }
            .ahn-testimonials-v3 .eyebrow-light { display: inline-block; padding: 6px 14px; background: rgba(47,128,237,0.1); color: #2f80ed; border-radius: 100px; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em; }
            .ahn-testimonials-v3 p { color: #6b7a91; font-size: 16px; max-width: 600px; margin: 0 auto; }

            .testi-grid { display: grid; gap: 24px; }
            .columns-1 { grid-template-columns: 1fr; } .columns-2 { grid-template-columns: repeat(2, 1fr); }
            .columns-3 { grid-template-columns: repeat(3, 1fr); } .columns-4 { grid-template-columns: repeat(4, 1fr); }

            .testi-card { 
                background: #fff; 
                border: 1px solid #eef1f6; 
                border-radius: 24px; 
                padding: 36px; 
                height: 100%; 
                display: flex; 
                flex-direction: column; 
                gap: 20px; 
                transition: transform 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94), 
                            box-shadow 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94), 
                            background-color 0.3s ease, 
                            border-color 0.3s ease;
                will-change: transform, box-shadow;
            }
            
            .testi-card.ani-move-up:hover { transform: translateY(-10px); }
            .testi-card.ani-scale:hover { transform: scale(1.03); }
            
            /* Default Hover Shadow if not overridden by Elementor */
            .testi-card:hover { box-shadow: 0 20px 50px rgba(11,31,58,0.08); border-color: #d6e6fb; }
            
            .testi-stars { color: #ffc940; font-size: 14px; letter-spacing: 2px; }
            .testi-quote { font-size: 16px; line-height: 1.6; color: #243b53; flex-grow: 1; font-style: italic; position: relative; padding-left: 30px; }
            .testi-quote::before { content: "\201C"; font-size: 64px; color: #2f80ed; opacity: 0.1; position: absolute; left: -5px; top: -15px; font-family: serif; line-height: 1; }
            .testi-foot { display: flex; align-items: center; gap: 14px; }
            .testi-avatar { width: 48px; height: 48px; border-radius: 50%; overflow: hidden; background: #f5f7fa; flex-shrink: 0; }
            .testi-avatar img { width: 100%; height: 100%; object-fit: cover; }
            .testi-avatar .ph { width: 100%; height: 100%; background: linear-gradient(135deg, #2f80ed, #1f6fe0); opacity: 0.1; }
            
            .testi-name { display: block; font-size: 15px; color: #0b1f3a; font-family: "Inter Tight"; font-weight: 700; }
            .testi-desc { font-size: 13px; color: #6b7a91; }

            .swiper-container { overflow: hidden; position: relative; padding-bottom: 40px; }
            .swiper-pagination { bottom: 0 !important; }

            @media (max-width: 1024px) { .testi-grid { grid-template-columns: repeat(2, 1fr); } }
            @media (max-width: 768px) { .testi-grid { grid-template-columns: 1fr; } .ahn-testimonials-v3 h2 { font-size: 32px; } }
        </style>
        <?php
    }
}
