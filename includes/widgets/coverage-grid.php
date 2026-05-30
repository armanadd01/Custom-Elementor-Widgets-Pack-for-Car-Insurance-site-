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

class Ahn_Custom_Coverage_Grid_Widget extends Widget_Base {
    public function get_name() {
        return 'ahn_coverage_grid';
    }

    public function get_title() {
        return __('Coverage Grid', 'ahn-custom-elementor-widgets-pack');
    }

    public function get_icon() {
        return 'eicon-gallery-grid';
    }

    public function get_categories() {
        return ['ahn-custom'];
    }

    public function get_keywords() {
        return ['coverage', 'grid', 'cards', 'insurance', 'plans', 'pricing'];
    }

    public function get_style_depends() {
        return ['ahn-custom-elementor-widgets-pack'];
    }

    protected function register_controls() {
        // --- CONTENT SECTION ---
        $this->start_controls_section('section_header', [
            'label' => __('Section Header', 'ahn-custom-elementor-widgets-pack'),
        ]);

        $this->add_control('eyebrow', [
            'label' => __('Eyebrow', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::TEXT,
            'default' => __('Plans & Pricing', 'ahn-custom-elementor-widgets-pack'),
        ]);

        $this->add_control('title', [
            'label' => __('Section Title', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::TEXT,
            'default' => __('Select your coverage', 'ahn-custom-elementor-widgets-pack'),
        ]);

        $this->add_control('description', [
            'label' => __('Description', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::TEXTAREA,
            'default' => __('Transparent pricing, comprehensive protection. All plans include 24/7 support and digital claims filing.', 'ahn-custom-elementor-widgets-pack'),
        ]);

        $this->end_controls_section();

        $this->start_controls_section('section_items', [
            'label' => __('Coverage Cards', 'ahn-custom-elementor-widgets-pack'),
        ]);

        $repeater = new Repeater();

        $repeater->add_control('is_featured', [
            'label' => __('Featured?', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::SWITCHER,
            'default' => 'no',
        ]);

        $repeater->add_control('image', [
            'label' => __('Card Image', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::MEDIA,
            'default' => [
                'url' => 'https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&w=800&q=80',
            ],
        ]);

        $repeater->add_control('tag', [
            'label' => __('Tag / Badge', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::TEXT,
            'default' => __('Primary', 'ahn-custom-elementor-widgets-pack'),
        ]);

        $repeater->add_control('item_title', [
            'label' => __('Title', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::TEXT,
            'default' => __('Collision Damage Waiver', 'ahn-custom-elementor-widgets-pack'),
        ]);

        $repeater->add_control('item_description', [
            'label' => __('Description', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::TEXTAREA,
            'default' => __('Covers your rental car for damage, theft, and vandalism.', 'ahn-custom-elementor-widgets-pack'),
        ]);

        $repeater->add_control('features', [
            'label' => __('Features (one per line)', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::TEXTAREA,
            'placeholder' => __("\$0 deductible options\nUp to $75,000 coverage", 'ahn-custom-elementor-widgets-pack'),
        ]);

        $repeater->add_control('price', [
            'label' => __('Price', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::TEXT,
            'default' => __('$8.99', 'ahn-custom-elementor-widgets-pack'),
        ]);

        $repeater->add_control('price_suffix', [
            'label' => __('Price Suffix', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::TEXT,
            'default' => __('/day', 'ahn-custom-elementor-widgets-pack'),
        ]);

        $repeater->add_control('cta_text', [
            'label' => __('Button Text', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::TEXT,
            'default' => __('Explore', 'ahn-custom-elementor-widgets-pack'),
        ]);

        $repeater->add_control('cta_link', [
            'label' => __('Button Link', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::URL,
            'default' => ['url' => '#'],
        ]);

        $this->add_control('items', [
            'label' => __('Cards List', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::REPEATER,
            'fields' => $repeater->get_controls(),
            'default' => [
                ['item_title' => 'Collision Damage Waiver', 'tag' => 'Primary', 'price' => '$8.99'],
                ['item_title' => 'Supplemental Liability', 'tag' => 'Legal', 'price' => '$11.50'],
                ['item_title' => 'Voyager Complete Bundle', 'tag' => 'All-in-One', 'price' => '$22.99', 'is_featured' => 'yes'],
            ],
            'title_field' => '{{{ item_title }}}',
        ]);

        $this->end_controls_section();

        // --- STYLE TABS ---

        // 1. Section Header Style
        $this->start_controls_section('style_header', [
            'label' => __('Section Header Styling', 'ahn-custom-elementor-widgets-pack'),
            'tab' => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_responsive_control('header_align', [
            'label' => __('Alignment', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::CHOOSE,
            'options' => [
                'left' => [ 'title' => __('Left', 'ahn-custom-elementor-widgets-pack'), 'icon' => 'eicon-text-align-left' ],
                'center' => [ 'title' => __('Center', 'ahn-custom-elementor-widgets-pack'), 'icon' => 'eicon-text-align-center' ],
                'right' => [ 'title' => __('Right', 'ahn-custom-elementor-widgets-pack'), 'icon' => 'eicon-text-align-right' ],
            ],
            'default' => 'left',
            'selectors' => [ '{{WRAPPER}} .section-head' => 'text-align: {{VALUE}};' ],
        ]);

        $this->add_control('title_heading', [ 'label' => __('Section Title', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::HEADING, 'separator' => 'before' ]);
        $this->add_group_control(Group_Control_Typography::get_type(), [ 'name' => 'title_typo', 'selector' => '{{WRAPPER}} .section-head h2' ]);
        $this->add_control('title_color', [ 'label' => __('Color', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .section-head h2' => 'color: {{VALUE}};' ] ]);

        $this->add_control('desc_heading', [ 'label' => __('Section Description', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::HEADING, 'separator' => 'before' ]);
        $this->add_group_control(Group_Control_Typography::get_type(), [ 'name' => 'desc_typo', 'selector' => '{{WRAPPER}} .section-head p' ]);
        $this->add_control('desc_color', [ 'label' => __('Color', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .section-head p' => 'color: {{VALUE}};' ] ]);

        $this->end_controls_section();

        // 2. Card Container Style
        $this->start_controls_section('style_card', [
            'label' => __('Card Overall Styling', 'ahn-custom-elementor-widgets-pack'),
            'tab' => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_control('card_bg_color', [
            'label' => __('Card Background', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'default' => '#ffffff',
            'selectors' => ['{{WRAPPER}} .cov-card' => 'background-color: {{VALUE}};'],
        ]);

        $this->add_responsive_control('card_radius', [
            'label' => __('Border Radius', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', '%'],
            'default' => [ 'top' => '20', 'right' => '20', 'bottom' => '20', 'left' => '20', 'unit' => 'px' ],
            'selectors' => [ '{{WRAPPER}} .cov-card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
        ]);

        $this->add_group_control(Group_Control_Box_Shadow::get_type(), [
            'name' => 'card_shadow',
            'selector' => '{{WRAPPER}} .cov-card',
        ]);

        $this->add_group_control(Group_Control_Border::get_type(), [
            'name' => 'card_border',
            'selector' => '{{WRAPPER}} .cov-card',
        ]);

        $this->end_controls_section();

        // 3. Elements Style (Tag, Title, Price, etc)
        $this->start_controls_section('style_elements', [
            'label' => __('Inner Elements Styling', 'ahn-custom-elementor-widgets-pack'),
            'tab' => Controls_Manager::TAB_STYLE,
        ]);

        // Tag
        $this->add_control('tag_style_heading', [ 'label' => __('Tag / Badge', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::HEADING ]);
        $this->add_control('tag_bg', [ 'label' => __('Background', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .cov-tag' => 'background-color: {{VALUE}};' ] ]);
        $this->add_control('tag_color', [ 'label' => __('Text Color', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .cov-tag' => 'color: {{VALUE}};' ] ]);
        $this->add_group_control(Group_Control_Typography::get_type(), [ 'name' => 'tag_typo', 'selector' => '{{WRAPPER}} .cov-tag' ]);

        // Title
        $this->add_control('item_title_style_heading', [ 'label' => __('Card Title', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::HEADING, 'separator' => 'before' ]);
        $this->add_control('item_title_color', [ 'label' => __('Color', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .cov-title' => 'color: {{VALUE}};' ] ]);
        $this->add_group_control(Group_Control_Typography::get_type(), [ 'name' => 'item_title_typo', 'selector' => '{{WRAPPER}} .cov-title' ]);

        // Price
        $this->add_control('price_style_heading', [ 'label' => __('Pricing', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::HEADING, 'separator' => 'before' ]);
        $this->add_control('price_color', [ 'label' => __('Price Color', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .cov-price' => 'color: {{VALUE}};' ] ]);
        $this->add_group_control(Group_Control_Typography::get_type(), [ 'name' => 'price_typo', 'selector' => '{{WRAPPER}} .cov-price' ]);

        // Features
        $this->add_control('feat_style_heading', [ 'label' => __('Features List', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::HEADING, 'separator' => 'before' ]);
        $this->add_control('feat_icon_color', [ 'label' => __('Icon Color', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .cov-detail svg' => 'color: {{VALUE}};' ] ]);
        $this->add_control('feat_text_color', [ 'label' => __('Text Color', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .cov-detail span' => 'color: {{VALUE}};' ] ]);
        $this->add_group_control(Group_Control_Typography::get_type(), [ 'name' => 'feat_typo', 'selector' => '{{WRAPPER}} .cov-detail span' ]);

        $this->end_controls_section();

        // 4. Button Style
        $this->start_controls_section('style_button', [
            'label' => __('Button Styling', 'ahn-custom-elementor-widgets-pack'),
            'tab' => Controls_Manager::TAB_STYLE,
        ]);

        $this->start_controls_tabs('tabs_button_style');

        $this->start_controls_tab('tab_button_normal', [ 'label' => __('Normal', 'ahn-custom-elementor-widgets-pack') ]);
        $this->add_control('btn_color', [ 'label' => __('Text Color', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .cov-cta' => 'color: {{VALUE}};' ] ]);
        $this->add_control('btn_bg', [ 'label' => __('Background Color', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .cov-cta' => 'background-color: {{VALUE}};' ] ]);
        $this->end_controls_tab();

        $this->start_controls_tab('tab_button_hover', [ 'label' => __('Hover', 'ahn-custom-elementor-widgets-pack') ]);
        $this->add_control('btn_color_hover', [ 'label' => __('Text Color', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .cov-card:hover .cov-cta' => 'color: {{VALUE}};' ] ]);
        $this->add_control('btn_bg_hover', [ 'label' => __('Background Color', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .cov-card:hover .cov-cta' => 'background-color: {{VALUE}};' ] ]);
        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_group_control(Group_Control_Typography::get_type(), [ 'name' => 'btn_typo', 'selector' => '{{WRAPPER}} .cov-cta', 'separator' => 'before' ]);
        
        $this->add_responsive_control('btn_radius', [
            'label' => __('Border Radius', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::DIMENSIONS,
            'selectors' => [ '{{WRAPPER}} .cov-cta' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        ?>
        <style>
            {{WRAPPER}} .coverages-section { padding: 48px 0; }
            {{WRAPPER}} .section-head { margin-bottom: 48px; }
            {{WRAPPER}} .section-head .eyebrow-light {
                display: inline-flex;
                padding: 6px 12px;
                border-radius: 999px;
                background: rgba(47, 128, 237, 0.1);
                color: #2f80ed;
                font-size: 11px;
                font-weight: 700;
                letter-spacing: 0.08em;
                text-transform: uppercase;
                margin-bottom: 14px;
            }
            {{WRAPPER}} .section-head h2 { font-family: "Inter Tight", sans-serif; font-weight: 800; color: #0b1f3a; font-size: 42px; margin: 0 0 12px; }
            {{WRAPPER}} .section-head p { font-size: 16px; color: #3c4a63; line-height: 1.7; max-width: 720px; margin: 0; }
            
            {{WRAPPER}} .coverages-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; }
            
            {{WRAPPER}} .cov-card { background: #fff; border: 1px solid #e5eaf2; border-radius: 20px; overflow: hidden; transition: all 0.3s ease; display: flex; flex-direction: column; }
            {{WRAPPER}} .cov-card:hover { transform: translateY(-8px); box-shadow: 0 24px 60px rgba(11, 31, 58, 0.12); }
            
            {{WRAPPER}} .cov-img { width: 100%; height: 200px; overflow: hidden; position: relative; }
            {{WRAPPER}} .cov-img .ph { width: 100%; height: 100%; background-size: cover; background-position: center; transition: transform 0.8s ease; }
            {{WRAPPER}} .cov-card:hover .ph { transform: scale(1.1); }
            
            {{WRAPPER}} .cov-body { padding: 28px; flex: 1; display: flex; flex-direction: column; }
            {{WRAPPER}} .cov-tag { display: inline-flex; background: rgba(47, 128, 237, 0.08); color: #2f80ed; font-size: 10px; font-weight: 700; padding: 4px 10px; border-radius: 6px; margin-bottom: 12px; width: fit-content; text-transform: uppercase; letter-spacing: 0.05em; }
            {{WRAPPER}} .cov-title { font-family: "Inter Tight", sans-serif; font-size: 22px; font-weight: 700; margin-bottom: 10px; color: #0b1f3a; }
            {{WRAPPER}} .cov-desc { font-size: 14px; color: #3c4a63; line-height: 1.6; margin-bottom: 20px; }
            
            {{WRAPPER}} .cov-details { margin: auto 0 24px; padding-top: 20px; border-top: 1px solid #eef1f6; display: flex; flex-direction: column; gap: 10px; }
            {{WRAPPER}} .cov-detail { display: flex; align-items: center; gap: 10px; font-size: 13.5px; color: #3c4a63; }
            {{WRAPPER}} .cov-detail svg { flex-shrink: 0; width: 16px; height: 16px; color: #39e08a; }
            
            {{WRAPPER}} .cov-foot { display: flex; align-items: center; justify-content: space-between; padding-top: 20px; border-top: 1px solid #eef1f6; }
            {{WRAPPER}} .cov-price { font-family: "Inter Tight", sans-serif; font-size: 24px; font-weight: 800; color: #0b1f3a; }
            {{WRAPPER}} .cov-price small { font-size: 13px; font-weight: 500; color: #6b7791; margin-left: 2px; }
            
            {{WRAPPER}} .cov-cta { display: inline-flex; align-items: center; gap: 6px; color: #2f80ed; font-weight: 600; font-size: 14px; padding: 8px 14px; border-radius: 10px; background: #f5f7fa; text-decoration: none; transition: all 0.2s ease; }
            {{WRAPPER}} .cov-card:hover .cov-cta { gap: 10px; background: #2f80ed; color: #fff; }
            
            @media (max-width: 1024px) { {{WRAPPER}} .coverages-grid { grid-template-columns: repeat(2, 1fr); } }
            @media (max-width: 768px) { {{WRAPPER}} .coverages-grid { grid-template-columns: 1fr; } {{WRAPPER}} .section-head h2 { font-size: 32px; } }
        </style>

        <section class="coverages-section">
            <div class="container">
                <div class="section-head">
                    <?php if (!empty($settings['eyebrow'])) : ?>
                        <span class="eyebrow-light"><?php echo esc_html($settings['eyebrow']); ?></span>
                    <?php endif; ?>
                    <?php if (!empty($settings['title'])) : ?>
                        <h2><?php echo esc_html($settings['title']); ?></h2>
                    <?php endif; ?>
                    <?php if (!empty($settings['description'])) : ?>
                        <p><?php echo wp_kses_post($settings['description']); ?></p>
                    <?php endif; ?>
                </div>

                <div class="coverages-grid">
                    <?php foreach ($settings['items'] as $item) : 
                        $card_class = 'cov-card' . ($item['is_featured'] === 'yes' ? ' featured' : '');
                        $img_url = !empty($item['image']['url']) ? esc_url($item['image']['url']) : '';
                        ?>
                        <div class="<?php echo esc_attr($card_class); ?>">
                            <div class="cov-img">
                                <div class="ph" style="background-image: url('<?php echo $img_url; ?>');"></div>
                            </div>
                            <div class="cov-body">
                                <?php if (!empty($item['tag'])) : ?>
                                    <span class="cov-tag"><?php echo esc_html($item['tag']); ?></span>
                                <?php endif; ?>
                                <h3 class="cov-title"><?php echo esc_html($item['item_title']); ?></h3>
                                <?php if (!empty($item['item_description'])) : ?>
                                    <p class="cov-desc"><?php echo wp_kses_post($item['item_description']); ?></p>
                                <?php endif; ?>

                                <?php if (!empty($item['features'])) : 
                                    $features = explode("\n", str_replace("\r", "", $item['features']));
                                    ?>
                                    <div class="cov-details">
                                        <?php foreach ($features as $feature) : if (empty(trim($feature))) continue; ?>
                                            <div class="cov-detail">
                                                <svg viewBox="0 0 24 24" fill="none">
                                                    <path d="M5 12l5 5 9-9" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" />
                                                </svg>
                                                <span><?php echo esc_html(trim($feature)); ?></span>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>

                                <div class="cov-foot">
                                    <div class="cov-price">
                                        <?php echo esc_html($item['price']); ?>
                                        <?php if (!empty($item['price_suffix'])) : ?>
                                            <small><?php echo esc_html($item['price_suffix']); ?></small>
                                        <?php endif; ?>
                                    </div>
                                    <?php if (!empty($item['cta_text'])) : ?>
                                        <a class="cov-cta" href="<?php echo esc_url($item['cta_link']['url']); ?>">
                                            <?php echo esc_html($item['cta_text']); ?>
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none">
                                                <path d="M5 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <?php
    }
}
