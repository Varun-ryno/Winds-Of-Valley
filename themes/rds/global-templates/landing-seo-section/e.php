<?php
$post_id = get_the_ID();
$meta = get_post_meta($post_id);
$widget_id = isset($args['widget_id'])?$args['widget_id']:0;
if (isset($meta["_elementor_template_type"], $meta["_elementor_edit_mode"])) {
    if (isset($meta["_elementor_data"])) {
        $elementorData = $meta["_elementor_data"][0] ?? null;
        if ($elementorData) {
            $array_data = json_decode($elementorData, true);
            if (isset($array_data[0]["elements"][0]["elements"][0]["settings"]["template_id"])) {
                $template_id = $array_data[0]["elements"][0]["elements"][0]["settings"]["template_id"];

                if ($template_id == 40758) {
                    $image_placeholder_image = get_exist_image_url("about-page", "about-img");
                    $image_placeholder_image2x = get_exist_image_url("about-page", "about-img@2x");
                    $image_placeholder_image3x = get_exist_image_url("about-page", "about-img@3x");

                    // Constructing image HTML
                    $a = '<img src="' . $image_placeholder_image . '" srcset="' . $image_placeholder_image . ' 1x, ' . $image_placeholder_image2x . ' 2x, ' . $image_placeholder_image3x . ' 3x" class="img-fluid float-lg-start me-lg-5 pb-lg-0 pb-4 d-lg-inline-block d-none" width="540" height="534" alt="landing_page Image">
                    <img src="' . $image_placeholder_image . '" srcset="' . $image_placeholder_image . ' 1x, ' . $image_placeholder_image2x . ' 2x, ' . $image_placeholder_image3x . ' 3x"  class="img-fluid float-lg-start me-lg-5 pb-lg-0 pb-4 d-inline-block d-lg-none" width="540" height="534" alt="landing_page Image">';
                }
            }
        }
    }
}
?>
<?php 
if(isset($args["page_templates"]["landing_page"])){
 $data = $args["page_templates"]["landing_page"];   
}elseif(isset($args["page_templates"]["history_page"])){
 $data = $args["page_templates"]["history_page"];   
}elseif(isset($args["page_templates"]["about_us_page"])){
 $data = $args["page_templates"]["about_us_page"];   
}elseif(isset($args["page_templates"]["landing_page"])){
 $data = $args["page_templates"]["landing_page"];   
}
?>
<div class="d-block">
    <div class="container-fluid py-5 text-start">
        <div class="container py-lg-4">
            <div class="row py-lg-2">
                <div class="col-lg-12 px-0 bc_landing_page seosection-bc text-md-left position-relative">
                    <?php
                    $postId = isset($_GET['post']) ? $_GET['post'] : null;
                    if ($postId == 40758) {
                        ?>
                        <img src="<?php echo get_exist_image_url("about-page", "about-img"); ?>" srcset="<?php echo get_exist_image_url("about-page", "about-img"); ?> 1x, <?php echo get_exist_image_url("about-page", "about-img@2x"); ?> 2x, <?php echo get_exist_image_url("about-page", "about-img@3x"); ?> 3x" class="img-fluid float-lg-start me-lg-5 mb-5 pb-lg-5 pb-4 ddd" width="510" height="584" alt="landing_page Image">
                        <?php
                    } elseif (!empty($data['landing_seo_section']['image_url'])) {
                        ?>
                        <img src="<?php echo $data['landing_seo_section']['image_url']; ?>" class="img-fluid float-lg-start me-lg-5 mb-4 mb-lg-5 pb-lg-5 pb-4 ddd" width="510" height="584" alt="landing_page Image">
                        
                        <?php
                    } else {
                        ?>
                        <img src="<?php echo get_exist_image_url("seo-section", "seo-img"); ?>" srcset="<?php echo get_exist_image_url("seo-section", "seo-img"); ?> 1x, <?php echo get_exist_image_url("seo-section", "seo-img@2x"); ?> 2x, <?php echo get_exist_image_url("seo-section", "seo-img@3x"); ?> 3x" class="img-fluid float-lg-start me-lg-5 pb-lg-0 pb-4" width="540" height="534" alt="landing_page Image">
                        <?php
                    }
                    ?>
                    <span class="text-lg-start line_height_22 text-start d-block text_bold color_secondary"><?php echo isset($args["page_templates"]["landing_page"]["landing_seo_section"]["heading"]) ? $args["page_templates"]["landing_page"]["landing_seo_section"]["heading"] : ''; ?></span>
                    <h2 class="pb-lg-4 text-lg-start text-start d-none"><?php echo isset($args["page_templates"]["landing_page"]["landing_seo_section"]["subheading"]) ? $args["page_templates"]["landing_page"]["landing_seo_section"]["subheading"] : ''; ?> </h2>
                    <p><?php echo isset($args["page_templates"]["landing_page"]["landing_seo_section"]["before_read_more_content"]) ? $args["page_templates"]["landing_page"]["landing_seo_section"]["before_read_more_content"] : ''; ?></p>
                    <div class="collapse bg-transparent border-0" id="read_more-<?= $widget_id; ?>">
                        <div class=" bg-transparent border-0">
                            <p><?php echo isset($args["page_templates"]["landing_page"]["landing_seo_section"]["after_read_more_content"]) ? $args["page_templates"]["landing_page"]["landing_seo_section"]["after_read_more_content"] : ''; ?></p>
                        </div>
                    </div>
                    <?php
                    if (isset($args["page_templates"]["landing_page"]["landing_seo_section"]["after_read_more_content"]) && !empty($args["page_templates"]["landing_page"]["landing_seo_section"]["after_read_more_content"])) {
                        echo do_shortcode('[bc-read-more id="read_more-'.$widget_id.'" background-color="" data-close-icon="icon-minus1" data-open-icon="icon-plus1"]');
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>