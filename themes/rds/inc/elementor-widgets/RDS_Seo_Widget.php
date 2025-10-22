<?php

//namespace Elementor;

if (!defined("ABSPATH")) {
    exit(); // Exit if accessed directly.
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Text_Shadow;
//use Elementor\Utils;
use Elementor\Icons_Manager;
use Elementor\Utils;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Text_Stroke;
use Elementor\Core\Kits\Documents\Tabs\Global_Colors;
use Elementor\Core\Kits\Documents\Tabs\Global_Typography;

/**
 * Elementor accordion widget.
 *
 * Elementor widget that displays a collapsible display of content in an
 * request service style, showing only one item at a time.
 *
 * @since 1.0.0
 */
require_once get_template_directory() . "/inc/custom-widget-function.php";

class RDS_Seo_Widget extends Widget_Base {

    use FileVariations;
    use FeatureJSONUpdate;

    private static $script_loaded = false;
    public $allVariation;
    public $widgetPath;
    public $widgetPathFull;
    public $variationVal;

    public function __construct($data = [], $args = null) {
        parent::__construct($data, $args);

        $this->widgetPath = "seo-section";  //Edit
        $this->widgetPathFull = "/global-templates/" . $this->widgetPath . "/";
        $this->allVariation = $this->getFileVariations($this->widgetPath);
    }

    /**
     * Get widget name.
     *
     * Retrieve seo widget name.
     *
     * @since 1.0.0
     * @access public
     *
     * @return string Widget name.
     */
    public function get_name() {
        return "rds-template-seo-widget";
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

    private $seo_array = "";
    private $seo = "";

    /**
     * Get widget title.
     *
     * Retrieve about widget title.
     *
     * @since 1.0.0
     * @access public
     *
     * @return string Widget title.
     */
    public function get_title() {
        return esc_html__("RDS SEO Widget", "polaris-rds");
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
        return ["rds-template-widgets"];
    }

    /**
     * Get widget icon.
     *
     * Retrieve about  widget icon.
     *
     * @since 1.0.0
     * @access public
     *
     * @return string Widget icon.
     */
    public function get_icon() {
        return "eicon-site-identity";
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
        return ["seo", "tabs", "toggle"];
    }

    /**
     * Register seo template  widget controls.
     *
     * Adds different input fields to allow the user to change and customize the widget settings.
     *
     * @since 3.1.0
     * @access protected
     */
    protected function register_controls() {
        $this->start_controls_section("rds_seo_widget", [
            "label" => esc_html__("Seo Template Widget", "polaris-rds"),
        ]);

        if (!empty($this->allVariation) && count($this->allVariation) > 1) {
            $template_id = get_current_elementor_template_id();
            // Initialize $defaultVariation
            $defaultVariation = isset($settings["seo_variation"]) ? sanitize_text_field($settings["seo_variation"]) : '';
            if ($template_id == 41084) {
                if (isset($args["page_templates"]["history_page"]["seo_section"])) {
                    $args["page_templates"]["history_page"]["seo_section"]["variation"] = $defaultVariation;
                }
            } elseif ($template_id == 40930) {
                if (isset($args["page_templates"]["landing_page"]["seo_section"])) {
                    $args["page_templates"]["landing_page"]["seo_section"]["variation"] = $defaultVariation;
                }
            } elseif ($template_id == 40758) {
                if (isset($args["page_templates"]["about_us_page"]["seo_section"])) {
                    $args["page_templates"]["about_us_page"]["seo_section"]["variation"] = $defaultVariation;
                }
            } elseif ($template_id == 39478) {
                if (isset($args["page_templates"]["homepage"]["seo_section"])) {
                    $args["page_templates"]["homepage"]["seo_section"]["variation"] = $defaultVariation;
                }
            } else {
                $args["page_templates"]["homepage"]["seo_section"]["variation"] = $defaultVariation;
            }
            $options = [];
            foreach ($this->allVariation as $key => $value) {
                $options[$key] = $value;
            }
            $this->add_control("seo_variation", [
                "label" => esc_html__("Variation", "polaris-rds"),
                "type" => Controls_Manager::SELECT,
                "default" => $defaultVariation,
                "options" => $options,
            ]);
        }
        $this->add_control(
                'seo_image',
                [
                    'label' => esc_html__('Choose Image', "polaris-rds"),
                    'type' => \Elementor\Controls_Manager::MEDIA,
                    'default' => [
                        'url' => \Elementor\Utils::get_placeholder_image_src(),
                    ],
                ]
        );
        $this->add_control("heading", [
            "label" => "Heading",
            "type" => \Elementor\Controls_Manager::TEXTAREA,
            "default" => esc_html__("Lorem Ipsum Gen", "polaris-rds"),
        ]);
        $this->add_control("subheading", [
            "label" => "Sub Heading",
            "type" => \Elementor\Controls_Manager::TEXTAREA,
            "default" => esc_html__("Lorem Ipsum Gen", "polaris-rds"),
        ]);

        $this->add_control("before_read_more_content", [
            "label" => "Description",
            "type" => \Elementor\Controls_Manager::WYSIWYG,
            "default" => esc_html__("<span></span>", "polaris-rds"),
        ]);
        $this->add_control("after_read_more_content", [
            "label" => "More description with Read more...",
            "type" => \Elementor\Controls_Manager::WYSIWYG,
            "default" => esc_html__("<span></span>", "polaris-rds"),
        ]);

        $this->end_controls_section();
    }

    /**
     * Render request widget output on the frontend.
     *
     * Written in PHP and used to generate the final HTML.
     *
     * @since 1.0.0
     * @access protected
     */
    protected function render() {
        $args = [];
        $settings = $this->get_settings();
        $template_id = get_current_elementor_template_id();
        $args['widget_id'] = $this->get_id();
        if ($template_id == 41084) {
            if (!empty($this->allVariation) && count($this->allVariation) > 1) {
                $args["page_templates"]["history_page"]["seo_section"]["variation"] = sanitize_text_field($settings["seo_variation"]);
            }
            $args['page_templates']['history_page']['seo_section']['image_url'] = sanitize_text_field($settings['seo_image']['url']);
            $args["page_templates"]["history_page"]["seo_section"]["heading"] = sanitize_text_field($settings["heading"]);
            $args["page_templates"]["history_page"]["seo_section"]["subheading"] = sanitize_text_field($settings["subheading"]);
            $args["page_templates"]["history_page"]["seo_section"]["before_read_more_content"] = $settings["before_read_more_content"];
            $args["page_templates"]["history_page"]["seo_section"]["after_read_more_content"] = $settings["after_read_more_content"];

            // SAVE TO SPEC
            $this->setFeatureJsonData($args);   //FIXED
            //RENDER VARIATION
            $variationVal = isset($settings["seo_variation"]) ? sanitize_text_field($settings["seo_variation"]) : 'a'; //FIXED
            get_template_part($this->widgetPathFull . $variationVal, null, $args); //FIXED
        } elseif ($template_id == 39478) {
            if (!empty($this->allVariation) && count($this->allVariation) > 1) {
                $args["page_templates"]["homepage"]["seo_section"]["variation"] = sanitize_text_field($settings["seo_variation"]);
            }
            $args['page_templates']['homepage']['seo_section']['image_url'] = sanitize_text_field($settings['seo_image']['url']);
            $args["page_templates"]["homepage"]["seo_section"]["heading"] = sanitize_text_field($settings["heading"]);
            $args["page_templates"]["homepage"]["seo_section"]["subheading"] = sanitize_text_field($settings["subheading"]);
            $args["page_templates"]["homepage"]["seo_section"]["before_read_more_content"] = $settings["before_read_more_content"];
            $args["page_templates"]["homepage"]["seo_section"]["after_read_more_content"] = $settings["after_read_more_content"];

            // SAVE TO SPEC
            $this->setFeatureJsonData($args);
            //RENDER VARIATION
            $variationVal = isset($settings["seo_variation"]) ? sanitize_text_field($settings["seo_variation"]) : 'a'; //FIXED
            get_template_part($this->widgetPathFull . $variationVal, null, $args); //FIXED
        } elseif ($template_id == 40758) {
            if (!empty($this->allVariation) && count($this->allVariation) > 1) {
                $args["page_templates"]["about_us_page"]["seo_section"]["variation"] = sanitize_text_field($settings["seo_variation"]);
            }
            $args['page_templates']['about_us_page']['seo_section']['image_url'] = sanitize_text_field($settings['seo_image']['url']);
            $args["page_templates"]["about_us_page"]["seo_section"]["heading"] = sanitize_text_field($settings["heading"]);
            $args["page_templates"]["about_us_page"]["seo_section"]["subheading"] = sanitize_text_field($settings["subheading"]);
            $args["page_templates"]["about_us_page"]["seo_section"]["before_read_more_content"] = $settings["before_read_more_content"];
            $args["page_templates"]["about_us_page"]["seo_section"]["after_read_more_content"] = $settings["after_read_more_content"];

            // SAVE TO SPEC
            $this->setFeatureJsonData($args);   //FIXED
            //RENDER VARIATION
            $variationVal = isset($settings["seo_variation"]) ? sanitize_text_field($settings["seo_variation"]) : 'a'; //FIXED
            get_template_part($this->widgetPathFull . $variationVal, null, $args); //FIXED
        } elseif ($template_id == 40930) {
            if (!empty($this->allVariation) && count($this->allVariation) > 1) {
                $args["page_templates"]["landing_page"]["seo_section"]["variation"] = sanitize_text_field($settings["seo_variation"]);
            }
            $args['page_templates']['landing_page']['seo_section']['image_url'] = sanitize_text_field($settings['seo_image']['url']);
            $args["page_templates"]["landing_page"]["seo_section"]["heading"] = sanitize_text_field($settings["heading"]);
            $args["page_templates"]["landing_page"]["seo_section"]["subheading"] = sanitize_text_field($settings["subheading"]);
            $args["page_templates"]["landing_page"]["seo_section"]["before_read_more_content"] = $settings["before_read_more_content"];
            $args["page_templates"]["landing_page"]["seo_section"]["after_read_more_content"] = $settings["after_read_more_content"];

            // SAVE TO SPEC
            $this->setFeatureJsonData($args);   //FIXED
            //RENDER VARIATION
            $variationVal = isset($settings["seo_variation"]) ? sanitize_text_field($settings["seo_variation"]) : 'a'; //FIXED
            get_template_part($this->widgetPathFull . $variationVal, null, $args); //FIXED
        } elseif ($template_id == 60786) {
            if (!empty($this->allVariation) && count($this->allVariation) > 1) {
                $args["page_templates"]["landing_page"]["seo_section"]["variation"] = sanitize_text_field($settings["seo_variation"]);
            }
            $args['page_templates']['landing_page']['seo_section']['image_url'] = sanitize_text_field($settings['seo_image']['url']);
            $args["page_templates"]["landing_page"]["seo_section"]["heading"] = sanitize_text_field($settings["heading"]);
            $args["page_templates"]["landing_page"]["seo_section"]["subheading"] = sanitize_text_field($settings["subheading"]);
            $args["page_templates"]["landing_page"]["seo_section"]["before_read_more_content"] = $settings["before_read_more_content"];
            $args["page_templates"]["landing_page"]["seo_section"]["after_read_more_content"] = $settings["after_read_more_content"];

            // SAVE TO SPEC
            $this->setFeatureJsonData($args);   //FIXED
            //RENDER VARIATION
            $variationVal = isset($settings["seo_variation"]) ? sanitize_text_field($settings["seo_variation"]) : 'a'; //FIXED
            get_template_part($this->widgetPathFull . $variationVal, null, $args); //FIXED
        } else {
            if (!empty($this->allVariation) && count($this->allVariation) > 1) {
                $args["page_templates"]["homepage"]["seo_section"]["variation"] = sanitize_text_field($settings["seo_variation"]);
            }
            $args['page_templates']['landing_page']['seo_section']['image_url'] = sanitize_text_field($settings['seo_image']['url']);
            $args["page_templates"]["landing_page"]["seo_section"]["heading"] = sanitize_text_field($settings["heading"]);
            $args["page_templates"]["landing_page"]["seo_section"]["subheading"] = sanitize_text_field($settings["subheading"]);
            $args["page_templates"]["landing_page"]["seo_section"]["before_read_more_content"] = $settings["before_read_more_content"];
            $args["page_templates"]["landing_page"]["seo_section"]["after_read_more_content"] = $settings["after_read_more_content"];

            // SAVE TO SPEC
            //$this->setFeatureJsonData($args);   //FIXED
            //RENDER VARIATION
            $variationVal = isset($settings["seo_variation"]) ? sanitize_text_field($settings["seo_variation"]) : 'a'; //FIXED
            set_query_var('settings', $settings);
            get_template_part($this->widgetPathFull . $variationVal, null, $args); //FIXED
        }
        if (!self::$script_loaded) {
            self::$script_loaded = true;
            ?>
            <script type="text/javascript" >
                jQuery(document).ready(function ($) {
                    $(".bc_toggle_content").on("click", function (e) {
                        e.preventDefault();
                        let $this = $(this);
                        let t = $($(this).data("toggle")), sT = $(this).closest(".bc_homepage"), scrollOffset = sT.attr("data-scroll-offset") || 300;
                        t.animate({height: "toggle"}, "slow");
                        sT.length && $("html, body").animate({scrollTop: sT.offset().top - scrollOffset}, 300);
                        if ($(this).find("i").hasClass($(this).data("open-icon"))) {
                            $(this).find("i").addClass($(this).data("close-icon"))
                            $(this).find("i").removeClass($(this).data("open-icon"))
                            $(this).children("span").html("read less")
                        } else {
                            $(this).find("i").removeClass($(this).data("close-icon"));
                            $(this).find("i").addClass($(this).data("open-icon"))
                            $(this).children("span").html("read more")
                        }
                    });
                    $(".bc_toggle_btn").on("click", function (e) {
                        e.preventDefault();
                        let sT = $(this).closest(".bc_homepage"), scrollOffset = sT.attr("data-scroll-offset") || 300;
                        $("html, body").animate({scrollTop: sT.offset().top - scrollOffset}, 300);
                        $(this).toggleClass("bc_toggle_btn_closed");
                    });
                });
            </script>
            <?php

        }
    }
}
