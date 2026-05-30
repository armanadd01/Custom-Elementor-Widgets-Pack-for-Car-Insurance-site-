<?php
if (!defined('ABSPATH')) {
    exit;
}

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use Elementor\Widget_Base;

class Ahn_Custom_Elementor_Blog_Widget extends Widget_Base {
    public function get_name() {
        return 'ahn_custom_blog';
    }

    public function get_title() {
        return __('Blog Section', 'ahn-custom-elementor-widgets-pack');
    }

    public function get_icon() {
        return 'eicon-posts-grid';
    }

    public function get_categories() {
        return ['ahn-custom'];
    }

    public function get_keywords() {
        return ['blog', 'posts', 'articles', 'news', 'content'];
    }

    public function get_script_depends() {
        return ['ahn-custom-elementor-widgets-pack'];
    }

    public function get_style_depends() {
        return ['ahn-custom-elementor-widgets-pack'];
    }

    protected function register_controls() {
        // SECTION HEADER
        $this->start_controls_section(
            'section_header',
            [
                'label' => __('Section Header', 'ahn-custom-elementor-widgets-pack'),
            ]
        );

        $this->add_control(
            'eyebrow_text',
            [
                'label' => __('Eyebrow text', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::TEXT,
                'default' => __('Blog', 'ahn-custom-elementor-widgets-pack'),
            ]
        );

        $this->add_control(
            'section_title',
            [
                'label' => __('Section title', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::TEXT,
                'default' => __('Latest insights & travel tips', 'ahn-custom-elementor-widgets-pack'),
            ]
        );

        $this->add_control(
            'section_subtitle',
            [
                'label' => __('Section subtitle', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::WYSIWYG,
                'default' => __('Practical reads from claims adjusters, frequent travelers and the people who write the policies.', 'ahn-custom-elementor-widgets-pack'),
            ]
        );

        $this->end_controls_section();

        // BLOG TABS
        $this->start_controls_section(
            'section_tabs',
            [
                'label' => __('Blog Tabs', 'ahn-custom-elementor-widgets-pack'),
            ]
        );

        $tabs_repeater = new Repeater();

        $tabs_repeater->add_control(
            'tab_label',
            [
                'label' => __('Tab label', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::TEXT,
                'default' => __('All', 'ahn-custom-elementor-widgets-pack'),
            ]
        );

        $tabs_repeater->add_control(
            'tab_category',
            [
                'label' => __('Category Slug (optional)', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::TEXT,
                'description' => __('Enter the category slug to filter posts. Leave empty for "All" posts.', 'ahn-custom-elementor-widgets-pack'),
                'default' => '',
            ]
        );

        $this->add_control(
            'blog_tabs',
            [
                'label' => __('Blog tabs', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::REPEATER,
                'fields' => $tabs_repeater->get_controls(),
                'default' => [
                    [ 'tab_label' => __('All', 'ahn-custom-elementor-widgets-pack'), 'tab_category' => '' ],
                    [ 'tab_label' => __('Coverage 101', 'ahn-custom-elementor-widgets-pack'), 'tab_category' => 'coverage-101' ],
                    [ 'tab_label' => __('Travel Tips', 'ahn-custom-elementor-widgets-pack'), 'tab_category' => 'travel-tips' ],
                    [ 'tab_label' => __('Claims', 'ahn-custom-elementor-widgets-pack'), 'tab_category' => 'claims' ],
                    [ 'tab_label' => __('Money & Saving', 'ahn-custom-elementor-widgets-pack'), 'tab_category' => 'money-saving' ],
                ],
                'title_field' => '{{{ tab_label }}}',
            ]
        );

        $this->end_controls_section();

        // BLOG QUERY SETTINGS
        $this->start_controls_section(
            'section_query',
            [
                'label' => __('Blog Query', 'ahn-custom-elementor-widgets-pack'),
            ]
        );

        $this->add_control(
            'posts_per_page',
            [
                'label' => __('Posts per page', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::NUMBER,
                'default' => 4,
                'min' => 1,
                'max' => 20,
            ]
        );

        $this->add_control(
            'blog_category',
            [
                'label' => __('Category', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::SELECT,
                'options' => $this->get_blog_categories(),
                'default' => '',
            ]
        );

        $this->add_control(
            'orderby',
            [
                'label' => __('Order by', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'date' => __('Date', 'ahn-custom-elementor-widgets-pack'),
                    'title' => __('Title', 'ahn-custom-elementor-widgets-pack'),
                    'popularity' => __('Popularity', 'ahn-custom-elementor-widgets-pack'),
                ],
                'default' => 'date',
            ]
        );

        $this->add_control(
            'order',
            [
                'label' => __('Order', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'DESC' => __('Descending', 'ahn-custom-elementor-widgets-pack'),
                    'ASC' => __('Ascending', 'ahn-custom-elementor-widgets-pack'),
                ],
                'default' => 'DESC',
            ]
        );

        $this->end_controls_section();

        // FEATURED CARDS (Optional manual override)
        $this->start_controls_section(
            'section_featured_cards',
            [
                'label' => __('Featured Cards Override (Optional)', 'ahn-custom-elementor-widgets-pack'),
                'description' => __('Leave empty to auto-use first post as featured. Fill these to override with specific post IDs.', 'ahn-custom-elementor-widgets-pack'),
            ]
        );

        $featured_repeater = new Repeater();

        $featured_repeater->add_control(
            'featured_post_id',
            [
                'label' => __('Post ID', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::NUMBER,
                'min' => 1,
            ]
        );

        $this->add_control(
            'featured_posts',
            [
                'label' => __('Featured posts', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::REPEATER,
                'fields' => $featured_repeater->get_controls(),
                'default' => [],
            ]
        );

        $this->end_controls_section();

        // STYLE SECTION
        $this->start_controls_section(
            'section_style',
            [
                'label' => __('Style', 'ahn-custom-elementor-widgets-pack'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'background_color',
            [
                'label' => __('Widget background', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::COLOR,
                'default' => '#f7fbff',
                'selectors' => [
                    '{{WRAPPER}} .ahn-custom-blog-widget' => 'background: {{VALUE}};',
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
                    '{{WRAPPER}} .blog-eyebrow' => 'color: {{VALUE}};',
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
                    '{{WRAPPER}} .blog-section-title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'subtitle_color',
            [
                'label' => __('Subtitle color', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::COLOR,
                'default' => '#6b7a91',
                'selectors' => [
                    '{{WRAPPER}} .blog-section-subtitle' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'tab_bg_color',
            [
                'label' => __('Tab background (inactive)', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .blog-tab' => 'background: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'tab_active_bg',
            [
                'label' => __('Tab background (active)', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::COLOR,
                'default' => '#102a43',
                'selectors' => [
                    '{{WRAPPER}} .blog-tab.active' => 'background: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'tab_text_color',
            [
                'label' => __('Tab text color (inactive)', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::COLOR,
                'default' => '#243b53',
                'selectors' => [
                    '{{WRAPPER}} .blog-tab' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'tab_active_text',
            [
                'label' => __('Tab text color (active)', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .blog-tab.active' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'card_bg_color',
            [
                'label' => __('Card background', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .blog-card' => 'background: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'card_category_bg',
            [
                'label' => __('Category badge background', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::COLOR,
                'default' => 'rgba(47, 128, 237, 0.1)',
                'selectors' => [
                    '{{WRAPPER}} .blog-cat' => 'background: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'card_category_text',
            [
                'label' => __('Category badge text', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::COLOR,
                'default' => '#2f80ed',
                'selectors' => [
                    '{{WRAPPER}} .blog-cat' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'card_title_color',
            [
                'label' => __('Card title color', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::COLOR,
                'default' => '#102a43',
                'selectors' => [
                    '{{WRAPPER}} .blog-title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'card_excerpt_color',
            [
                'label' => __('Card excerpt color', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::COLOR,
                'default' => '#243b53',
                'selectors' => [
                    '{{WRAPPER}} .blog-excerpt' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'card_link_color',
            [
                'label' => __('Card link color', 'ahn-custom-elementor-widgets-pack'),
                'type' => Controls_Manager::COLOR,
                'default' => '#2f80ed',
                'selectors' => [
                    '{{WRAPPER}} .blog-more' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    private function get_blog_categories() {
        $categories = get_categories( [
            'taxonomy' => 'category',
            'hide_empty' => true,
        ] );
        
        $options = [ '' => __('All Categories', 'ahn-custom-elementor-widgets-pack') ];
        foreach ( $categories as $category ) {
            $options[ $category->slug ] = $category->name;
        }
        
        return $options;
    }

    private function get_blog_posts() {
        $settings = $this->get_settings_for_display();
        
        $args = [
            'post_type' => 'post',
            'posts_per_page' => intval( $settings['posts_per_page'] ),
            'orderby' => $settings['orderby'],
            'order' => $settings['order'],
            'post_status' => 'publish',
        ];
        
        if ( !empty( $settings['blog_category'] ) ) {
            $args['category_name'] = $settings['blog_category'];
        }
        
        return new \WP_Query( $args );
    }

    private function get_featured_posts( $featured_post_ids ) {
        if ( empty( $featured_post_ids ) ) {
            return [];
        }
        
        $args = [
            'post_type' => 'post',
            'post__in' => $featured_post_ids,
            'posts_per_page' => -1,
            'orderby' => 'post__in',
        ];
        
        $query = new \WP_Query( $args );
        $featured = [];
        
        foreach ( $query->posts as $post ) {
            $featured[ $post->ID ] = $post;
        }
        
        return $featured;
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $query = $this->get_blog_posts();
        $posts = $query->posts;
        
        $featured_ids = [];
        if (!empty($settings['featured_posts'])) {
            foreach ($settings['featured_posts'] as $f) {
                if (!empty($f['featured_post_id'])) $featured_ids[] = $f['featured_post_id'];
            }
        }
        
        $featured_to_display = !empty($featured_ids) ? array_values($this->get_featured_posts($featured_ids)) : [];
        if (empty($featured_to_display) && !empty($posts)) {
            $featured_to_display = [array_shift($posts)];
        }
        ?>
        <style>
            {{WRAPPER}} .ahn-custom-blog-widget {
                --bg: #f7fbff;
                --line: #e7eff7;
                --ink: #102a43;
                --ink-2: #243b53;
                --ink-3: #6b7a91;
                --blue: #2f80ed;
                --blue-soft: rgba(47, 128, 237, 0.1);
                --blue-2: #2f80ed;
                --shadow-md:
                    0 12px 36px rgba(47, 128, 237, 0.14), 0 2px 6px rgba(11, 31, 58, 0.06);
                padding: 48px 0;
            }

            {{WRAPPER}} .container {
                max-width: 1200px;
                margin: 0 auto;
                padding: 0 20px;
            }

            {{WRAPPER}} .blog-section-head {
                text-align: center;
                max-width: 680px;
                margin: 0 auto 48px;
            }

            {{WRAPPER}} .blog-eyebrow {
                display: inline-flex;
                align-items: center;
                padding: 6px 12px;
                border-radius: 999px;
                background: var(--blue-soft);
                color: var(--blue-2);
                font-size: 12px;
                font-weight: 600;
                letter-spacing: 0.02em;
                border: 1px solid #d6e6fb;
                margin-bottom: 14px;
            }

            {{WRAPPER}} .blog-section-title {
                font-family: "Inter Tight", system-ui, sans-serif;
                font-size: 42px;
                font-weight: 800;
                color: var(--ink);
                letter-spacing: -0.035em;
                line-height: 1.08;
                margin: 0 0 12px;
            }

            {{WRAPPER}} .blog-section-subtitle {
                font-size: 16px;
                color: var(--ink-2);
                line-height: 1.7;
                margin: 0;
            }

            {{WRAPPER}} .blog-tabs {
                display: flex;
                justify-content: center;
                gap: 8px;
                flex-wrap: wrap;
                margin-bottom: 36px;
            }

            {{WRAPPER}} .blog-tab {
                padding: 8px 16px;
                border-radius: 999px;
                font-size: 13px;
                font-weight: 500;
                background: #fff;
                border: 1px solid var(--line);
                color: var(--ink-2);
                cursor: pointer;
                transition: all 0.15s ease;
            }

            {{WRAPPER}} .blog-tab:hover {
                border-color: var(--ink-2);
                color: var(--ink);
            }

            {{WRAPPER}} .blog-tab.active {
                background: var(--ink);
                color: #fff;
                border-color: var(--ink);
            }

            {{WRAPPER}} .blog-grid {
                display: grid;
                grid-template-columns: 1.4fr 1fr 1fr;
                grid-template-rows: 1fr 1fr;
                gap: 18px;
            }

            {{WRAPPER}} .blog-card {
                border-radius: 18px;
                overflow: hidden;
                background: #fff;
                border: 1px solid var(--line);
                display: flex;
                flex-direction: column;
                transition:
                    transform 0.25s ease,
                    box-shadow 0.25s ease,
                    border-color 0.2s ease;
            }

            {{WRAPPER}} .blog-card:hover {
                transform: translateY(-3px);
                box-shadow: var(--shadow-md);
                border-color: transparent;
            }

            {{WRAPPER}} .blog-card.feature {
                grid-row: span 2;
            }

            {{WRAPPER}} .blog-img {
                position: relative;
                aspect-ratio: 16/10;
                background: var(--ink);
            }

            {{WRAPPER}} .blog-card.feature .blog-img {
                aspect-ratio: 4/3;
            }

            {{WRAPPER}} .ph {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background-size: cover;
                background-position: center;
            }

            {{WRAPPER}} .blog-body {
                padding: 20px 22px 22px;
                display: flex;
                flex-direction: column;
                gap: 10px;
                flex: 1;
            }

            {{WRAPPER}} .blog-card.feature .blog-body {
                padding: 24px 28px 28px;
            }

            {{WRAPPER}} .blog-cat {
                display: inline-flex;
                align-items: center;
                padding: 4px 10px;
                border-radius: 999px;
                background: var(--blue-soft);
                color: var(--blue-2);
                font-size: 11px;
                font-weight: 600;
                letter-spacing: 0.04em;
                width: fit-content;
            }

            {{WRAPPER}} .blog-title {
                font-family: "Inter Tight";
                font-size: 18px;
                font-weight: 600;
                color: var(--ink);
                line-height: 1.25;
                margin: 0;
            }

            {{WRAPPER}} .blog-card.feature .blog-title {
                font-size: 26px;
            }

            {{WRAPPER}} .blog-excerpt {
                font-size: 13px;
                color: var(--ink-2);
                line-height: 1.55;
                margin: 0;
            }

            {{WRAPPER}} .blog-card.feature .blog-excerpt {
                font-size: 15px;
            }

            {{WRAPPER}} .blog-more {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                color: var(--blue-2);
                font-weight: 600;
                font-size: 13px;
                margin-top: auto;
                transition: gap 0.2s ease;
                text-decoration: none;
            }

            {{WRAPPER}} .blog-card:hover .blog-more {
                gap: 10px;
            }

            @media (max-width: 1024px) {
                {{WRAPPER}} .blog-grid {
                    grid-template-columns: 1fr 1fr;
                    grid-template-rows: auto;
                }

                {{WRAPPER}} .blog-card.feature {
                    grid-row: auto;
                    grid-column: span 2;
                }
            }

            @media (max-width: 768px) {
                {{WRAPPER}} .ahn-custom-blog-widget {
                    padding: 36px 0;
                }

                {{WRAPPER}} .blog-section-title {
                    font-size: 32px;
                }

                {{WRAPPER}} .blog-grid {
                    grid-template-columns: 1fr;
                }

                {{WRAPPER}} .blog-card.feature {
                    grid-column: auto;
                }

                {{WRAPPER}} .blog-tabs {
                    gap: 6px;
                }

                {{WRAPPER}} .blog-tab {
                    padding: 6px 12px;
                    font-size: 12px;
                }
            }

            @media (max-width: 480px) {
                {{WRAPPER}} .ahn-custom-blog-widget {
                    padding: 24px 0;
                }

                {{WRAPPER}} .blog-section-title {
                    font-size: 24px;
                }

                {{WRAPPER}} .blog-body {
                    padding: 16px 18px 18px;
                }

                {{WRAPPER}} .blog-card.feature .blog-body {
                    padding: 18px 20px 20px;
                }

                {{WRAPPER}} .blog-title {
                    font-size: 16px;
                }

                {{WRAPPER}} .blog-card.feature .blog-title {
                    font-size: 20px;
                }

                {{WRAPPER}} .blog-excerpt {
                    font-size: 12px;
                }
            }
        </style>

        <div class="ahn-custom-blog-widget">
            <?php if (!empty($settings['eyebrow_text']) || !empty($settings['section_title']) || !empty($settings['section_subtitle'])) : ?>
                <div class="blog-section-head">
                    <?php if (!empty($settings['eyebrow_text'])) : ?>
                        <span class="blog-eyebrow"><?php echo esc_html($settings['eyebrow_text']); ?></span>
                    <?php endif; ?>
                    <?php if (!empty($settings['section_title'])) : ?>
                        <h2 class="blog-section-title"><?php echo esc_html($settings['section_title']); ?></h2>
                    <?php endif; ?>
                    <?php if (!empty($settings['section_subtitle'])) : ?>
                        <p class="blog-section-subtitle"><?php echo wp_kses_post($settings['section_subtitle']); ?></p>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($settings['blog_tabs'])) : ?>
                <div class="blog-tabs" role="tablist">
                    <?php foreach ($settings['blog_tabs'] as $index => $tab) : ?>
                        <button class="blog-tab <?php echo $index === 0 ? 'active' : ''; ?>" 
                                role="tab" 
                                aria-selected="<?php echo $index === 0 ? 'true' : 'false'; ?>"
                                data-category="<?php echo esc_attr(!empty($tab['tab_category']) ? $tab['tab_category'] : 'all'); ?>">
                            <?php echo esc_html($tab['tab_label']); ?>
                        </button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($featured_to_display) || !empty($posts)) : ?>
                <div class="blog-grid">
                    <?php 
                    $all_posts = array_merge( $featured_to_display, $posts );
                    $post_count = 0;
                    
                    foreach ( $all_posts as $post ) : 
                        $post_count++;
                        $is_featured = $post_count === 1;
                        $card_class = 'blog-card';
                        if ($is_featured) {
                            $card_class .= ' feature';
                        }
                        
                        $image_id = get_post_thumbnail_id( $post->ID );
                        $image_url = wp_get_attachment_image_src( $image_id, 'large' );
                        $image_url = $image_url ? $image_url[0] : 'https://images.unsplash.com/photo-1502877338535-766e1452684a?auto=format&fit=crop&w=1400&q=80';
                        
                        $categories = wp_get_post_categories( $post->ID );
                        $category_name = '';
                        if ( !empty( $categories ) ) {
                            $category = get_category( $categories[0] );
                            $category_name = $category->name;
                        }
                        
                        $excerpt = wp_trim_words( get_the_excerpt( $post->ID ), 20, '...' );
                        
                        // Get category slug for filtering
                        $post_categories = wp_get_post_categories( $post->ID );
                        $category_slug = '';
                        if ( !empty( $post_categories ) ) {
                            $category = get_category( $post_categories[0] );
                            $category_slug = $category->slug;
                        }
                        ?>
                        <article class="<?php echo esc_attr($card_class); ?>" data-category="<?php echo esc_attr($category_slug); ?>">
                            <div class="blog-img">
                                <div class="ph" style="background-image: url('<?php echo esc_url($image_url); ?>');"></div>
                            </div>
                            <div class="blog-body">
                                <?php if (!empty($category_name)) : ?>
                                    <span class="blog-cat"><?php echo esc_html($category_name); ?></span>
                                <?php endif; ?>
                                <h3 class="blog-title"><?php echo esc_html($post->post_title); ?></h3>
                                <p class="blog-excerpt"><?php echo esc_html($excerpt); ?></p>
                                <a class="blog-more" href="<?php echo esc_url( get_permalink( $post->ID ) ); ?>">
                                    <?php echo esc_html( __('Read more', 'ahn-custom-elementor-widgets-pack') ); ?>
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none">
                                        <path d="M5 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
        <?php
    }
}
