<?php

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}
require_once(get_template_directory() . '/inc/custom-widget-function.php');

class RDS_Discover_The_Difference_Widget extends \Elementor\Widget_Base {

    use FileVariations;
    use FeatureJSONUpdate;
    use ImageUpload;

    public $allVariation;
    public $widgetPath;
    public $widgetPathFull;
    public $globalPath = false;
    private $min_width = 454;  // Minimum width in pixels
    private $min_height = 357; // Minimum height in pixels

    public function __construct($data = [], $args = null) {
        parent::__construct($data, $args);
        if ($data && is_numeric($data['id'])) {
            $this->globalPath = true;
        }
        $this->widgetPath = "discover-the-difference";
        $this->widgetPathFull = "/global-templates/" . $this->widgetPath . "/";
        $this->allVariation = $this->getFileVariations($this->widgetPath);
    }

    public function get_categories() {
        return ['rds-global-widgets'];
    }

    public function get_name() {
        return 'rds-discover-the-difference-widget';
    }

    public function get_title() {
        return 'Discover The Difference';
    }

    public function get_icon() {
        return 'eicon-custom';
    }

    public function get_image_src($settings, $widget_id, $imgName, $imgFolder) {
// Check if images need to be deleted
//        $this->delete_images_if_no_id($settings, $imgFolder, $imagesData);

        $url = [];
        if (isset($settings['image']['id']) && !empty($settings['image']['id'])) {
            $image_id = $settings['image']['id'];
            $image_meta = wp_get_attachment_metadata($image_id);
            if ($image_meta) {
                $originalWidth = $image_meta['width'];
                $originalHeight = $image_meta['height'];
                if ($originalWidth < $this->min_width || $originalHeight < $this->min_height) {
                    $this->modify_ele_data_to_null($widget_id, 'image');
                    if (is_admin()) {
                        echo "<script>
                                jQuery(document).ready(function() {
                                    alert('The image for the widget is smaller than the minimum required dimensions. Please upload an image that is at least {$this->min_width}x{$this->min_height}.');
                                });
                            </script>";
                    }
                    $url = [];
                } else {
// $args['image'] = (isset($settings['image']) && !empty($settings['image']['id'])) ? $this->custom_image_upload_actions($settings['image']['id'], $this->min_width, $this->min_height) : [];
                    $url['image'] = (isset($settings['image']) && !empty($settings['image']['id'])) ? $this->custom_image_upload_actions($settings['image']['id'], $this->min_width, $this->min_height, $imgFolder, $imgName) : [];
                }
            }
        }
        return $url;
    }

    protected function _register_controls() {
        global $rdsTemplateDataGlobal;
        $args = $rdsTemplateDataGlobal;

        $itemsArray = [
            [
                "item_icon" => "icon-users2",
                "item_title" => "Satisfaction Guaranteed",
                "item_description" => "Lorem ipsum dolor sit amet, morbi et consectetur adipiscing elit. Ac morbi consequat morbi mi ut. Amet feugiat.",
                "image" => ""
            ]
        ];

        $this->start_controls_section(
                'discover_the_diffrence',
                array(
                    'label' => __('Discover The Difference', 'rds-discover-the-difference-widget'),
                )
        );

        $this->add_control(
                'heading',
                array(
                    'label' => 'Heading',
                    'type' => \Elementor\Controls_Manager::TEXT,
                    'default' => 'What To Expect',
                )
        );

        // Subheading control
        $this->add_control(
                'subheading',
                array(
                    'label' => 'Subheading',
                    'type' => \Elementor\Controls_Manager::TEXT,
                    'default' => 'Discover the [ Insert Company Name ] Difference',
                )
        );
        $this->add_control(
                'description',
                array(
                    'label' => 'Description',
                    'type' => \Elementor\Controls_Manager::WYSIWYG,
                    'default' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vestibulum malesuada, felis quis maximus rutrum, massa quam bibendum tellus, quis tristique magna arcu ac augue.',
                    'condition' => [
                        'variation' => "c"
                    ]
                )
        );
        if (!empty($this->allVariation) && count($this->allVariation) > 1) {
            $defaultVariation = isset($args['globals']['discover_the_difference']['variation']) ? $args['globals']['discover_the_difference']['variation'] : "a";
            $this->add_control("variation", [
                "label" => "Variation",
                "type" => \Elementor\Controls_Manager::SELECT,
                "default" => $defaultVariation,
                "options" => $this->allVariation,
            ]);
        }

        $this->add_control(
                'accordion_items',
                array(
                    'label' => __('Items', 'rds-discover-the-difference-widget'),
                    'type' => \Elementor\Controls_Manager::REPEATER,
                    'fields' => array(
                        array(
                            'name' => 'item_icon',
                            'label' => __('Icon', 'rds-discover-the-difference-widget'),
                            'type' => \Elementor\Controls_Manager::TEXT,
                            'default' => 'icon-users2',
                            'label_block' => true,
                        ),
                        array(
                            'name' => 'item_title',
                            'label' => __('Title', 'rds-discover-the-difference-widget'),
                            'type' => \Elementor\Controls_Manager::TEXT,
                            'default' => 'Satisfaction Guaranteed',
                            'label_block' => true,
                        ),
                        array(
                            'name' => 'item_description',
                            'label' => __('Description', 'rds-discover-the-difference-widget'),
                            'type' => \Elementor\Controls_Manager::TEXTAREA,
                            'default' => 'Lorem ipsum dolor sit amet, morbi et consectetur adipiscing elit. Ac morbi consequat morbi mi ut. Amet feugiat',
                            'label_block' => true
                        ),
                        array(
                            'name' => 'item_image',
                            'label' => esc_html__('Choose Image', "rds-discover-the-difference-widget"),
                            'type' => \Elementor\Controls_Manager::MEDIA,
                            'dynamic' => [
                                'active' => true,
                            ],
                            'default' => [
                                'url' => '',
                            ],
                            'description' => sprintf(
                                    esc_html__('Upload an image with minimum dimensions of %d x %d pixels and maximum dimensions of %d x %d pixels', "rds-testimonial-widget"),
                                    $this->min_width,
                                    $this->min_height,
                                    $this->min_width * 3,
                                    $this->min_height * 3
                            )
                        )
                    ),
                    'default' => $itemsArray,
                    'icon_field' => '{{{ item_icon }}}', // Field to be used as the title in the editor
                    'title_field' => '{{{ item_title }}}',
                    'description_field' => '{{{ item_description }}}',
                    'image_field' => '{{{ item_image }}}'
                )
        );
        $this->add_control(
                'button_link',
                array(
                    'label' => 'Button Link',
                    'type' => \Elementor\Controls_Manager::TEXT,
                    'default' => '/about',
                )
        );

        $this->add_control(
                'button_text',
                array(
                    'label' => 'Button Text',
                    'type' => \Elementor\Controls_Manager::TEXT,
                    'default' => 'About us',
                )
        );
        $this->end_controls_section();
    }

    public function render() {
        $settings = $this->get_settings();
        $i = 0;
        if (!empty($settings) && is_array($settings)) {
            $button_link = isset($settings['button_link']) ? sanitize_text_field($settings['button_link']) : "";
            $items_Array = array();
            if (!empty($settings['accordion_items'])) {
                foreach ($settings['accordion_items'] as $item) {
                    $items_Array[$i]['icon'] = sanitize_text_field($item['item_icon']);
                    $items_Array[$i]['title'] = $item['item_title'];
                    $items_Array[$i]['description'] = $item['item_description'];
                    $index = $i + 1;
                    $imgName = 'value-prop-img-' . $index;
                    $items_Array[$i]['image'] = !empty($item['item_image']['url']) ? $item['item_image']['url'] : get_exist_image_url("value-prop", $imgName);

                    $i++;
                }
            }
            if (!empty($this->allVariation) && count($this->allVariation) > 1) {
                $args['globals']['discover_the_difference']['variation'] = sanitize_text_field($settings['variation']);
            }
            $args['globals']['discover_the_difference']['button_link'] = $button_link;
            $args['globals']['discover_the_difference']['description'] = $settings['description'];
            $args['globals']['discover_the_difference']['items'] = $items_Array;
            $args['globals']['discover_the_difference']['heading'] = $settings['heading'];
            $args['globals']['discover_the_difference']['subheading'] = $settings['subheading'];

            $args['globals']['discover_the_difference']['button_text'] = sanitize_text_field($settings['button_text']);
            // SAVE TO SPEC
            if ($this->globalPath) {
                $this->setFeatureJsonData($args);
            }
            // RENDER VARIATION
            $variationVal = isset($settings["variation"]) ? sanitize_text_field($settings["variation"]) : 'a';
            set_query_var('settings', $settings);
            get_template_part($this->widgetPathFull . $variationVal, null, $args);
        }
    }
}
