<?php
/**
 * Plugin Name: Custom Elementor Widgets Pack
 * Description: Adds a custom Elementor widget pack for the AHN Custom site, including a partners marquee and coverage card grid.
 * Version: 2.5.7
 * Author: CarrentalInsurance -WP via Arman Habib
 * Text Domain: ahn-custom-elementor-widgets-pack
 */

if (!defined('ABSPATH')) {
    exit;
}

final class Ahn_Custom_Elementor_Widgets_Pack {
    const VERSION = '2.5.7';    const MINIMUM_ELEMENTOR_VERSION = '3.0.0';
    const MINIMUM_PHP_VERSION = '7.4';

    public function __construct() {
        add_action('init', [ $this, 'i18n' ]);
        add_action('plugins_loaded', [ $this, 'init' ]);
    }

    public function i18n() {
        load_plugin_textdomain(
            'ahn-custom-elementor-widgets-pack',
            false,
            dirname(plugin_basename(__FILE__)) . '/languages'
        );
    }

    public function init() {
        // LOAD CPTs EARLY
        require_once __DIR__ . '/includes/cpts.php';

        if (!did_action('elementor/loaded')) {
            add_action('admin_notices', [ $this, 'admin_notice_missing_main_plugin' ]);
            return;
        }

        add_action('elementor/elements/categories_registered', [ $this, 'add_widget_category' ]);
        add_action('elementor/widgets/widgets_registered', [ $this, 'init_widgets' ]);
        add_action('elementor/frontend/after_register_styles', [ $this, 'register_styles' ]);
        add_action('elementor/frontend/after_register_scripts', [ $this, 'register_scripts' ]);
    }

    public function register_styles() {
        wp_register_style(
            'ahn-custom-elementor-widgets-pack',
            plugins_url('assets/css/ahn-custom-elements-pack.css', __FILE__),
            [],
            self::VERSION
        );
    }

    public function register_scripts() {
        wp_register_script(
            'ahn-custom-elementor-widgets-pack',
            plugins_url('assets/js/ahn-custom-elements-pack.js', __FILE__),
            [],
            self::VERSION,
            true
        );
    }

    public function init_widgets() {
        require_once __DIR__ . '/includes/widgets/partners-marquee.php';
        require_once __DIR__ . '/includes/widgets/coverage-cards.php';
        require_once __DIR__ . '/includes/widgets/feature-split.php';
        require_once __DIR__ . '/includes/widgets/why-choose-us.php';
        require_once __DIR__ . '/includes/widgets/testimonials.php';
        require_once __DIR__ . '/includes/widgets/blog.php';
        
        // Reusable components
        require_once __DIR__ . '/includes/widgets/button.php';
        require_once __DIR__ . '/includes/widgets/heading.php';
        require_once __DIR__ . '/includes/widgets/counter.php';
        require_once __DIR__ . '/includes/widgets/hero-banner.php';
        require_once __DIR__ . '/includes/widgets/accordion.php';
        require_once __DIR__ . '/includes/widgets/tabs.php';
        require_once __DIR__ . '/includes/widgets/text-box.php';
        require_once __DIR__ . '/includes/widgets/image-box.php';
        require_once __DIR__ . '/includes/widgets/cta.php';
        require_once __DIR__ . '/includes/widgets/carousel.php';
        require_once __DIR__ . '/includes/widgets/faq.php';
        require_once __DIR__ . '/includes/widgets/title.php';
        require_once __DIR__ . '/includes/widgets/basic-banner.php';
        require_once __DIR__ . '/includes/widgets/coverage-grid.php';
        require_once __DIR__ . '/includes/widgets/comparison-table.php';
        require_once __DIR__ . '/includes/widgets/steps.php';
        require_once __DIR__ . '/includes/widgets/workflow.php';
        require_once __DIR__ . '/includes/widgets/features.php';
        require_once __DIR__ . '/includes/widgets/pricing.php';
        require_once __DIR__ . '/includes/widgets/basic-marquee.php';
        require_once __DIR__ . '/includes/widgets/stats.php';
        require_once __DIR__ . '/includes/widgets/newsletter.php';
        require_once __DIR__ . '/includes/widgets/policy-content.php';

        \Elementor\Plugin::instance()->widgets_manager->register_widget_type(
            new Ahn_Custom_Elementor_Partners_Marquee_Widget()
        );

        \Elementor\Plugin::instance()->widgets_manager->register_widget_type(
            new Ahn_Custom_Elementor_Coverage_Cards_Widget()
        );

        \Elementor\Plugin::instance()->widgets_manager->register_widget_type(
            new Ahn_Custom_Elementor_Feature_Split_Widget()
        );

        \Elementor\Plugin::instance()->widgets_manager->register_widget_type(
            new Ahn_Custom_Elementor_Why_Choose_Us_Widget()
        );

        \Elementor\Plugin::instance()->widgets_manager->register_widget_type(
            new Ahn_Custom_Elementor_Testimonials_Widget()
        );

        \Elementor\Plugin::instance()->widgets_manager->register_widget_type(
            new Ahn_Custom_Elementor_Blog_Widget()
        );

        // Register reusable components
        \Elementor\Plugin::instance()->widgets_manager->register_widget_type(
            new Ahn_Custom_Button_Widget()
        );

        \Elementor\Plugin::instance()->widgets_manager->register_widget_type(
            new Ahn_Custom_Heading_Widget()
        );

        \Elementor\Plugin::instance()->widgets_manager->register_widget_type(
            new Ahn_Custom_Counter_Widget()
        );

        \Elementor\Plugin::instance()->widgets_manager->register_widget_type(
            new Ahn_Custom_Hero_Banner_Widget()
        );

        \Elementor\Plugin::instance()->widgets_manager->register_widget_type(
            new Ahn_Custom_Accordion_Widget()
        );

        \Elementor\Plugin::instance()->widgets_manager->register_widget_type(
            new Ahn_Custom_Tabs_Widget()
        );

        \Elementor\Plugin::instance()->widgets_manager->register_widget_type(
            new Ahn_Custom_Text_Box_Widget()
        );

        \Elementor\Plugin::instance()->widgets_manager->register_widget_type(
            new Ahn_Custom_Image_Box_Widget()
        );

        \Elementor\Plugin::instance()->widgets_manager->register_widget_type(
            new Ahn_Custom_CTA_Widget()
        );

        \Elementor\Plugin::instance()->widgets_manager->register_widget_type(
            new Ahn_Custom_Carousel_Widget()
        );

        \Elementor\Plugin::instance()->widgets_manager->register_widget_type(
            new Ahn_Custom_FAQ_Widget()
        );

        \Elementor\Plugin::instance()->widgets_manager->register_widget_type(
            new Ahn_Custom_Title_Widget()
        );

        \Elementor\Plugin::instance()->widgets_manager->register_widget_type(
            new Ahn_Custom_Basic_Banner_Widget()
        );

        \Elementor\Plugin::instance()->widgets_manager->register_widget_type(
            new Ahn_Custom_Coverage_Grid_Widget()
        );

        \Elementor\Plugin::instance()->widgets_manager->register_widget_type(
            new Ahn_Custom_Comparison_Table_Widget()
        );

        \Elementor\Plugin::instance()->widgets_manager->register_widget_type(
            new Ahn_Custom_Steps_Widget()
        );

        \Elementor\Plugin::instance()->widgets_manager->register_widget_type(
            new Ahn_Custom_Workflow_Widget()
        );

        \Elementor\Plugin::instance()->widgets_manager->register_widget_type(
            new Ahn_Custom_Features_Widget()
        );

        \Elementor\Plugin::instance()->widgets_manager->register_widget_type(
            new Ahn_Custom_Pricing_Widget()
        );

        \Elementor\Plugin::instance()->widgets_manager->register_widget_type(
            new Ahn_Custom_Basic_Marquee_Widget()
        );

        \Elementor\Plugin::instance()->widgets_manager->register_widget_type(
            new Ahn_Custom_Stats_Widget()
        );

        \Elementor\Plugin::instance()->widgets_manager->register_widget_type(
            new Ahn_Custom_Newsletter_Widget()
        );

        \Elementor\Plugin::instance()->widgets_manager->register_widget_type(
            new Ahn_Custom_Policy_Content_Widget()
        );
    }

    public function admin_notice_missing_main_plugin() {
        if (isset($_GET['activate'])) {
            unset($_GET['activate']);
        }

        $message = sprintf(
            esc_html__('"%1$s" requires "%2$s" to be installed and activated.', 'ahn-custom-elementor-widgets-pack'),
            '<strong>' . esc_html__('AHN Custom Elementor Widgets Pack', 'ahn-custom-elementor-widgets-pack') . '</strong>',
            '<strong>' . esc_html__('Elementor', 'ahn-custom-elementor-widgets-pack') . '</strong>'
        );

        printf('<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', $message);
    }

    public function admin_notice_minimum_elementor_version() {
        if (isset($_GET['activate'])) {
            unset($_GET['activate']);
        }

        $message = sprintf(
            esc_html__('"%1$s" requires "%2$s" version %3$s or greater.', 'ahn-custom-elementor-widgets-pack'),
            '<strong>' . esc_html__('AHN Custom Elementor Widgets Pack', 'ahn-custom-elementor-widgets-pack') . '</strong>',
            '<strong>' . esc_html__('Elementor', 'ahn-custom-elementor-widgets-pack') . '</strong>',
            self::MINIMUM_ELEMENTOR_VERSION
        );

        printf('<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', $message);
    }

    public function admin_notice_minimum_php_version() {
        if (isset($_GET['activate'])) {
            unset($_GET['activate']);
        }

        $message = sprintf(
            esc_html__('"%1$s" requires PHP version %2$s or greater.', 'ahn-custom-elementor-widgets-pack'),
            '<strong>' . esc_html__('AHN Custom Elementor Widgets Pack', 'ahn-custom-elementor-widgets-pack') . '</strong>',
            self::MINIMUM_PHP_VERSION
        );

        printf('<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', $message);
    }

    public function add_widget_category($elements_manager) {
        $elements_manager->add_category(
            'ahn-custom',
            [
                'title' => __('ahn-custom', 'ahn-custom-elementor-widgets-pack'),
                'icon' => 'fa fa-rocket',
            ]
        );
    }
}

new Ahn_Custom_Elementor_Widgets_Pack();
