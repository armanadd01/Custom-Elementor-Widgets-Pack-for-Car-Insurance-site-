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

class Ahn_Custom_Comparison_Table_Widget extends Widget_Base {
    public function get_name() {
        return 'ahn_comparison_table';
    }

    public function get_title() {
        return __('Comparison Table', 'ahn-custom-elementor-widgets-pack');
    }

    public function get_icon() {
        return 'eicon-table';
    }

    public function get_categories() {
        return ['ahn-custom'];
    }

    public function get_keywords() {
        return ['comparison', 'table', 'pricing', 'features', 'coverage', 'dynamic'];
    }

    public function get_style_depends() {
        return ['ahn-custom-elementor-widgets-pack'];
    }

    protected function register_controls() {
        // --- CONTENT SECTION ---
        $this->start_controls_section('section_header', [
            'label' => __('Widget Header', 'ahn-custom-elementor-widgets-pack'),
        ]);

        $this->add_control('title', [
            'label' => __('Title', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::TEXT,
            'default' => __('Detailed Coverage Comparison', 'ahn-custom-elementor-widgets-pack'),
        ]);

        $this->add_control('description', [
            'label' => __('Description', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::TEXTAREA,
            'default' => __('Compare the plans side-by-side to find the right balance of protection, convenience, and value.', 'ahn-custom-elementor-widgets-pack'),
        ]);

        $this->end_controls_section();

        $this->start_controls_section('section_columns', [
            'label' => __('Columns Configuration', 'ahn-custom-elementor-widgets-pack'),
        ]);

        $col_repeater = new Repeater();
        $col_repeater->add_control('col_label', [
            'label' => __('Column Label', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::TEXT,
            'default' => __('Column', 'ahn-custom-elementor-widgets-pack'),
        ]);

        $this->add_control('columns', [
            'label' => __('Table Columns', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::REPEATER,
            'fields' => $col_repeater->get_controls(),
            'default' => [
                ['col_label' => __('Feature', 'ahn-custom-elementor-widgets-pack')],
                ['col_label' => __('CDW', 'ahn-custom-elementor-widgets-pack')],
                ['col_label' => __('Liability', 'ahn-custom-elementor-widgets-pack')],
                ['col_label' => __('Personal', 'ahn-custom-elementor-widgets-pack')],
                ['col_label' => __('Roadside', 'ahn-custom-elementor-widgets-pack')],
                ['col_label' => __('Complete', 'ahn-custom-elementor-widgets-pack')],
            ],
            'title_field' => '{{{ col_label }}}',
        ]);

        $this->add_control('featured_col_index', [
            'label' => __('Featured Column Index (1-based)', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::NUMBER,
            'default' => 6,
            'description' => __('Highlight a specific column (e.g., 6 for the last column).', 'ahn-custom-elementor-widgets-pack'),
        ]);

        $this->end_controls_section();

        $this->start_controls_section('section_rows', [
            'label' => __('Table Rows Data', 'ahn-custom-elementor-widgets-pack'),
        ]);

        $row_repeater = new Repeater();
        $row_repeater->add_control('row_label', [
            'label' => __('Feature Name (First Column)', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::TEXT,
            'default' => __('Collision Coverage', 'ahn-custom-elementor-widgets-pack'),
        ]);

        $row_repeater->add_control('cell_values', [
            'label' => __('Values for other columns', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::TEXTAREA,
            'placeholder' => __("Value 2\nValue 3\nValue 4\n...", 'ahn-custom-elementor-widgets-pack'),
            'description' => __('Enter one value per line for each column after the first one. Use "✓" for a checkmark.', 'ahn-custom-elementor-widgets-pack'),
            'default' => "✓\n-\n-\n-\n✓",
        ]);

        $this->add_control('rows', [
            'label' => __('Table Rows', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::REPEATER,
            'fields' => $row_repeater->get_controls(),
            'default' => [
                [ 'row_label' => 'Collision Coverage', 'cell_values' => "✓\n-\n-\n-\n✓" ],
                [ 'row_label' => 'Theft Coverage', 'cell_values' => "✓\n-\n-\n-\n✓" ],
                [ 'row_label' => 'Max Limit', 'cell_values' => "$75,000\n$1M\n$2,500\nUnlimited\nFull" ],
            ],
            'title_field' => '{{{ row_label }}}',
        ]);

        $this->end_controls_section();

        // --- STYLE TABS ---

        // 1. Overall Section Styling
        $this->start_controls_section('style_section_container', [
            'label' => __('Overall Section Style', 'ahn-custom-elementor-widgets-pack'),
            'tab' => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_group_control(Group_Control_Background::get_type(), [
            'name' => 'section_bg',
            'label' => __('Background', 'ahn-custom-elementor-widgets-pack'),
            'types' => ['classic', 'gradient'],
            'selector' => '{{WRAPPER}} .comparison-section',
        ]);

        $this->add_responsive_control('section_padding', [
            'label' => __('Padding', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', 'em', '%'],
            'default' => [ 'top' => '48', 'right' => '0', 'bottom' => '48', 'left' => '0', 'unit' => 'px' ],
            'selectors' => [ '{{WRAPPER}} .comparison-section' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
        ]);

        $this->add_responsive_control('section_margin', [
            'label' => __('Margin', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', 'em', '%'],
            'selectors' => [ '{{WRAPPER}} .comparison-section' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
        ]);

        $this->add_group_control(Group_Control_Border::get_type(), [
            'name' => 'section_border',
            'selector' => '{{WRAPPER}} .comparison-section',
        ]);

        $this->add_control('section_radius', [
            'label' => __('Border Radius', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::SLIDER,
            'size_units' => ['px', '%'],
            'selectors' => [ '{{WRAPPER}} .comparison-section' => 'border-radius: {{SIZE}}{{UNIT}};' ],
        ]);

        $this->add_group_control(Group_Control_Box_Shadow::get_type(), [
            'name' => 'section_shadow',
            'selector' => '{{WRAPPER}} .comparison-section',
        ]);

        $this->end_controls_section();

        // 2. Widget Header Style
        $this->start_controls_section('style_header', [
            'label' => __('Widget Header Styling', 'ahn-custom-elementor-widgets-pack'),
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
            'default' => 'center',
            'selectors' => [ '{{WRAPPER}} .section-head' => 'text-align: {{VALUE}};' ],
        ]);

        $this->add_control('header_spacing', [
            'label' => __('Header Spacing (Bottom)', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::SLIDER,
            'size_units' => ['px'],
            'default' => ['size' => 48],
            'selectors' => [ '{{WRAPPER}} .section-head' => 'margin-bottom: {{SIZE}}{{UNIT}};' ],
        ]);

        $this->add_control('title_heading', [ 'label' => __('Title Settings', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::HEADING, 'separator' => 'before' ]);
        $this->add_group_control(Group_Control_Typography::get_type(), [ 'name' => 'title_typo', 'selector' => '{{WRAPPER}} .section-head h2' ]);
        $this->add_control('title_color', [ 'label' => __('Color', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .section-head h2' => 'color: {{VALUE}};' ] ]);

        $this->add_control('desc_heading', [ 'label' => __('Description Settings', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::HEADING, 'separator' => 'before' ]);
        $this->add_group_control(Group_Control_Typography::get_type(), [ 'name' => 'desc_typo', 'selector' => '{{WRAPPER}} .comparison-intro' ]);
        $this->add_control('desc_color', [ 'label' => __('Color', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .comparison-intro' => 'color: {{VALUE}};' ] ]);

        $this->end_controls_section();

        // 3. Table Header Style
        $this->start_controls_section('style_table_header', [
            'label' => __('Table Header Styling', 'ahn-custom-elementor-widgets-pack'),
            'tab' => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_group_control(Group_Control_Typography::get_type(), [ 'name' => 'th_typo', 'selector' => '{{WRAPPER}} .comparison-table th' ]);
        
        $this->add_control('th_bg_color', [
            'label' => __('Header Background', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'default' => '#0b1f3a',
            'selectors' => [ '{{WRAPPER}} .comparison-table th' => 'background-color: {{VALUE}};' ],
        ]);

        $this->add_control('th_text_color', [
            'label' => __('Header Text Color', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'default' => '#ffffff',
            'selectors' => [ '{{WRAPPER}} .comparison-table th' => 'color: {{VALUE}};' ],
        ]);

        $this->add_control('th_featured_bg', [
            'label' => __('Featured Column Header Background', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'default' => '#2f80ed',
            'selectors' => [ '{{WRAPPER}} .comparison-table th.featured-col' => 'background-color: {{VALUE}};' ],
        ]);

        $this->end_controls_section();

        // 4. Table Body Style
        $this->start_controls_section('style_table_body', [
            'label' => __('Table Body Styling', 'ahn-custom-elementor-widgets-pack'),
            'tab' => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_group_control(Group_Control_Typography::get_type(), [ 'name' => 'td_typo', 'selector' => '{{WRAPPER}} .comparison-table td' ]);

        $this->add_control('td_text_color', [
            'label' => __('Cell Text Color', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'default' => '#3c4a63',
            'selectors' => [ '{{WRAPPER}} .comparison-table td' => 'color: {{VALUE}};' ],
        ]);

        $this->add_control('check_color', [
            'label' => __('Checkmark Color', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'default' => '#39e08a',
            'selectors' => [ '{{WRAPPER}} .check' => 'color: {{VALUE}};' ],
        ]);

        $this->add_control('row_label_color', [
            'label' => __('Row Label Color (First Column)', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'default' => '#0b1f3a',
            'selectors' => [ '{{WRAPPER}} .row-label' => 'color: {{VALUE}};' ],
        ]);

        $this->add_control('featured_col_bg', [
            'label' => __('Featured Column Body Background', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::COLOR,
            'selectors' => [ '{{WRAPPER}} .comparison-table td.featured-col' => 'background-color: {{VALUE}};' ],
        ]);

        $this->add_control('table_wrap_heading', [ 'label' => __('Table Container Settings', 'ahn-custom-elementor-widgets-pack'), 'type' => Controls_Manager::HEADING, 'separator' => 'before' ]);
        
        $this->add_group_control(Group_Control_Border::get_type(), [
            'name' => 'table_wrap_border',
            'selector' => '{{WRAPPER}} .comparison-table-wrap',
        ]);

        $this->add_control('table_wrap_radius', [
            'label' => __('Border Radius', 'ahn-custom-elementor-widgets-pack'),
            'type' => Controls_Manager::SLIDER,
            'size_units' => ['px', '%'],
            'default' => [ 'size' => 20 ],
            'selectors' => [ '{{WRAPPER}} .comparison-table-wrap' => 'border-radius: {{SIZE}}{{UNIT}};' ],
        ]);

        $this->add_group_control(Group_Control_Box_Shadow::get_type(), [
            'name' => 'table_shadow',
            'selector' => '{{WRAPPER}} .comparison-table-wrap',
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $cols = $settings['columns'];
        $rows = $settings['rows'];
        $featured_index = (int)$settings['featured_col_index'];

        $render_val = function($val) {
            $val = trim($val);
            if ($val === '✓') {
                return '<span class="check">✓</span>';
            }
            return esc_html($val);
        };
        ?>
        <style>
            {{WRAPPER}} .comparison-section { position: relative; width: 100%; overflow: hidden; padding: 48px 0; }
            {{WRAPPER}} .section-head { margin-bottom: 48px; }
            {{WRAPPER}} .section-head h2 { font-family: "Inter Tight", sans-serif; font-weight: 800; color: #0b1f3a; font-size: 42px; margin: 0 0 12px; }
            {{WRAPPER}} .comparison-intro { font-size: 16px; color: #3c4a63; line-height: 1.7; max-width: 720px; margin: 0 auto; }
            
            {{WRAPPER}} .comparison-table-wrap { background: #fff; border: 1px solid #e5eaf2; overflow: hidden; border-radius: 20px; box-shadow: 0 8px 24px rgba(11, 31, 58, 0.08); }
            {{WRAPPER}} .comparison-table { width: 100%; border-collapse: collapse; text-align: left; }
            {{WRAPPER}} .comparison-table th { padding: 20px 24px; font-family: "Inter Tight", sans-serif; font-weight: 700; font-size: 15px; border-bottom: 1px solid rgba(255,255,255,0.1); background: #0b1f3a; color: #fff; }
            {{WRAPPER}} .comparison-table td { padding: 18px 24px; border-bottom: 1px solid #eef1f6; font-size: 14px; color: #3c4a63; }
            {{WRAPPER}} .comparison-table tr:last-child td { border-bottom: none; }
            {{WRAPPER}} .comparison-table tr:hover td { background-color: rgba(47, 128, 237, 0.02); }
            
            {{WRAPPER}} .comparison-table .row-label { font-weight: 700; color: #0b1f3a; }
            {{WRAPPER}} .comparison-table .check { color: #39e08a; font-weight: 800; font-size: 16px; }
            
            {{WRAPPER}} .comparison-table th.featured-col { background-color: #2f80ed; color: #fff; }
            {{WRAPPER}} .comparison-table td.featured-col { background-color: rgba(47, 128, 237, 0.04); font-weight: 600; }
            
            @media (max-width: 768px) {
                {{WRAPPER}} .comparison-table-wrap { overflow-x: auto; }
                {{WRAPPER}} .comparison-table { min-width: 800px; }
                {{WRAPPER}} .section-head h2 { font-size: 32px; }
            }
        </style>

        <div class="comparison-section">
            <div class="container">
                <div class="section-head">
                    <?php if (!empty($settings['title'])) : ?>
                        <h2><?php echo esc_html($settings['title']); ?></h2>
                    <?php endif; ?>
                    <?php if (!empty($settings['description'])) : ?>
                        <p class="comparison-intro"><?php echo wp_kses_post($settings['description']); ?></p>
                    <?php endif; ?>
                </div>

                <div class="comparison-table-wrap">
                    <table class="comparison-table">
                        <thead>
                            <tr>
                                <?php foreach ($cols as $index => $col) : 
                                    $th_class = ($index + 1 === $featured_index) ? 'featured-col' : '';
                                    ?>
                                    <th class="<?php echo esc_attr($th_class); ?>"><?php echo esc_html($col['col_label']); ?></th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($rows as $row) : ?>
                                <?php 
                                // Split the textarea values by line break
                                $values = preg_split('/\r\n|\r|\n/', $row['cell_values']);
                                ?>
                                <tr>
                                    <td class="<?php echo (1 === $featured_index) ? 'featured-col' : ''; ?>">
                                        <span class="row-label"><?php echo esc_html($row['row_label']); ?></span>
                                    </td>
                                    <?php 
                                    // Loop through columns starting from index 1 (since column 0 is the label)
                                    for ($i = 1; $i < count($cols); $i++) : 
                                        $cell_val = isset($values[$i - 1]) ? $values[$i - 1] : '-';
                                        $td_class = ($i + 1 === $featured_index) ? 'featured-col' : '';
                                        ?>
                                        <td class="<?php echo esc_attr($td_class); ?>">
                                            <?php echo $render_val($cell_val); ?>
                                        </td>
                                    <?php endfor; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php
    }
}
