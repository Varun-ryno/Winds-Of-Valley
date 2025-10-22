<?php

//namespace Elementor;

if (!defined("ABSPATH")) {
    exit(); // Exit if accessed directly.
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

/**
 * Elementor accordion widget.
 *
 * Elementor widget that displays a collapsible display of content in an
 * request service style, showing only one item at a time.
 *
 * @since 1.0.0
 */
require_once get_template_directory() . "/inc/custom-widget-function.php";

class RDS_Financing_Blocks extends Widget_Base {

    use FileVariations;
    use FeatureJSONUpdate;

    public $allVariation;
    public $widgetPath;
    public $widgetPathFull;
    public $globalPath = false;

    public function __construct($data = [], $args = null) {
        parent::__construct($data, $args);
        $this->widgetPath = "financing/block";
        $this->widgetPathFull = "/global-templates/" . $this->widgetPath . "/";
        $this->allVariation = $this->getFileVariations($this->widgetPath);
    }

    /**
     * Get widget name.
     *
     * Retrieve About Meet The Content widget name.
     *
     * @since 1.0.0
     * @access public
     *
     * @return string Widget name.
     */
    public function get_name() {
        return "rds-global-financing-blocks-widget";
    }

    /* Get RDS Spec File.
     *
     * Retrieve rds spec file from wp options.
     *
     * @since 1.0.0
     * @access public
     *
     * @return string Widget title.
     */

    private $financing_blocks_array = "";
    private $financing_blocks = "";

    /**
     * Get widget title.
     *
     * Retrieve About Meet The Content widget title.
     *
     * @since 1.0.0
     * @access public
     *
     * @return string Widget title.
     */
    public function get_title() {
        return esc_html__("Financing Blocks Widget", "rds-global-financing-blocks-widget");
    }

    /**
     * Get widget keywords.
     *
     * Retrieve the category the widget belongs to.
     *
     * @since 2.1.0
     * @access public
     *
     * @return array Widget category.
     */
    public function get_categories() {
        return ["rds-global-widgets"];
    }

    /**
     * Get widget icon.
     *
     * Retrieve Financing Blocks  widget icon.
     *
     * @since 1.0.0
     * @access public
     *
     * @return string Widget icon.
     */
    public function get_icon() {
        return "eicon-tabs";
    }

    /**
     * Get widget keywords.
     *
     * Retrieve the list of keywords the widget belongs to.
     *
     * @since 2.1.0
     * @access public
     *
     * @return array Widget keywords.
     */
    public function get_keywords() {
        return ["financing blocks widget ", "tabs", "toggle"];
    }

    /**
     * Register About Meet The Content widget controls.
     *
     * Adds different input fields to allow the user to change and customize the widget settings.
     *
     * @since 3.1.0
     * @access protected
     */
    protected function register_controls() {
        $this->start_controls_section("rds_global_financing_blocks_widget", [
            "label" => esc_html__("Financing Blocks Widget", "rds-global-financing-blocks-widget"),
        ]);
        $itemsArray = [
            [
                "item_icon" => "icon-bank",
                "item_heading" => "Finance Company Name",
                "item_subheading" => "Finance Deal or Description",
                "item_content" => "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Praesent urna quisque sapien ac sociis et ut praesent justo. Nisl a et vulputate neque, faucibus donec suspendisse. Laoreet laoreet consectetur est id. Enim ultricies aenean maecenas mattis lacus. Nisl montes, nunc lacus vitae mi gravida. Sit congue aenean eu vulputate ut eget.Adipiscing sed ultrices adipiscing cursus fames blandit sed amet. Scelerisque sollicitudin pretium vulputate sem egestas consequat. Tellus placerat quis sit sollicitudin augue aliquam, quis. Imperdiet dui sed eu tempus eget orci, diam. Nulla suspendisse sollicitudin et nulla quisque quis pulvinar. Vitae quis enim enim iaculis duis ut. Libero maecenas ornare nulla id diam nibh. Lacinia ut venenatis purus id.",
                "button_text" => "Learn More",
                "button_link" => "/learn-more/"
            ]
        ];
        if (!empty($this->allVariation) && count($this->allVariation) > 1) {
            $this->add_control("variation", [
                "label" => "Variation",
                "type" => \Elementor\Controls_Manager::SELECT,
                "default" => "a",
                "options" => $this->allVariation,
            ]);
        }


        $this->add_control("financing_content_blocks", [
            "label" => __("Financing Blocks", "rds-financing-block"),
            "type" => \Elementor\Controls_Manager::REPEATER,
            "fields" => [
                [
                    "name" => "item_icon",
                    "label" => __("Icon", "rds-financing-block"),
                    "type" => \Elementor\Controls_Manager::TEXT,
                    "default" => __("icon-bank", "rds-financing-block"),
                    "label_block" => true,
                ],
                [
                    "name" => "item_heading",
                    "label" => __("Heading", "rds-financing-block"),
                    "type" => \Elementor\Controls_Manager::TEXT,
                    "default" => __("Finance Company Name", "rds-financing-block"),
                    "label_block" => true,
                ],
                [
                    "name" => "item_subheading",
                    "label" => __("Sub Heading", "rds-financing-block"),
                    "type" => \Elementor\Controls_Manager::TEXT,
                    "default" => __("Finance Deal or Description", "rds-financing-block"),
                    "label_block" => true,
                ],
                [
                    "name" => "item_content",
                    "label" => __("Content", "rds-financing-block"),
                    "type" => \Elementor\Controls_Manager::WYSIWYG,
                    "default" => __("Lorem ipsum dolor sit amet, consectetur adipiscing elit. Praesent urna quisque sapien ac sociis et ut praesent justo. Nisl a et vulputate neque, faucibus donec suspendisse. Laoreet laoreet consectetur est id. Enim ultricies aenean maecenas mattis lacus. Nisl montes, nunc lacus vitae mi gravida. Sit congue aenean eu vulputate ut eget.Adipiscing sed ultrices adipiscing cursus fames blandit sed amet. Scelerisque sollicitudin pretium vulputate sem egestas consequat. Tellus placerat quis sit sollicitudin augue aliquam, quis. Imperdiet dui sed eu tempus eget orci, diam. Nulla suspendisse sollicitudin et nulla quisque quis pulvinar. Vitae quis enim enim iaculis duis ut. Libero maecenas ornare nulla id diam nibh. Lacinia ut venenatis purus id.", "rds-financing-block"),
                    "label_block" => true,
                ],
                [
                    "name" => "button_text",
                    "label" => __("Button Text", "rds-financing-block"),
                    "type" => \Elementor\Controls_Manager::TEXT,
                    "default" => __("Learn More", "rds-financing-block"),
                    "label_block" => true,
                ],
                [
                    "name" => "button_link",
                    "label" => __("Button Link", "rds-financing-block"),
                    "type" => \Elementor\Controls_Manager::URL,
                    'show_external' => false,
                    'default' => array(
                        'url' => "/learn-more/",
                        'is_external' => false,
                    )
                ],
            // Add more fields for each item property (e.g., content)
            ],
            "default" => $itemsArray,
            "icon_field" => "{{{ item_icon }}}",
            "title_field" => "{{{ item_heading }}}",
            "subheading_field" => "{{{ item_subheading }}}",
            "content_field" => "{{{ item_content }}}",
            "button_text_field" => "{{{ item_button_text }}}",
            "button_link_field" => "{{{ item_button_link }}}",
        ]);

        $this->end_controls_section();
    }

    /**
     * Render About Meet The Content widget output on the frontend.
     *
     * Written in PHP and used to generate the final HTML.
     *
     * @since 1.0.0
     * @access protected
     */
    protected function render() {
        //GET SETTINGS VALUE
        $settings = $this->get_settings();
        $this->setFeatureJsonData($args);
        //RENDER VARIATION
        $variationVal = isset($settings["variation"]) ? sanitize_text_field($settings["variation"]) : 'a';
        set_query_var('financing_block', $settings);
        get_template_part($this->widgetPathFull . $variationVal, null, $args);
    }
}
