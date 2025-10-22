<?php
$template_id = get_current_elementor_template_id();
$widget_id = isset($args['widget_id']) ? $args['widget_id'] : 0;
if ($template_id == 60786) {
    ?>
    <div class="d-block">
        <div class="container-fluid pt-5 pt-lg-2 text-center">
            <div class="container pt-lg-2 py-2">
                <div class="row align-items-center py-lg-2">
                    <div class="col-lg-12 px-0 bc_homepage text-center">
                        <h1><?php echo isset($args["page_templates"]["landing_page"]["landing_seo_section"]["heading"]) ? $args["page_templates"]["landing_page"]["landing_seo_section"]["heading"] : ''; ?></h1>
                        <h2 class="pb-lg-5"><?php echo isset($args["page_templates"]["landing_page"]["landing_seo_section"]["subheading"]) ? $args["page_templates"]["landing_page"]["landing_seo_section"]["subheading"] : ''; ?> </h2>
                        <p><?php echo isset($args["page_templates"]["landing_page"]["landing_seo_section"]["before_read_more_content"]) ? $args["page_templates"]["landing_page"]["landing_seo_section"]["before_read_more_content"] : ''; ?></p>
                        <div class="collapse bg-transparent border-0" id="read_more-<?= $widget_id ?>">
                            <p><?php echo isset($args["page_templates"]["landing_page"]["landing_seo_section"]["after_read_more_content"]) ? $args["page_templates"]["landing_page"]["landing_seo_section"]["after_read_more_content"] : ''; ?></p>
                        </div>
                        <?php
                        if (isset($args["page_templates"]["history_page"]["seo_section"]["after_read_more_content"]) && !empty($args["page_templates"]["history_page"]["seo_section"]["after_read_more_content"])) {
                            echo do_shortcode('[bc-read-more id="read_more-' . $widget_id . '" background-color="" data-close-icon="icon-minus1" data-open-icon="icon-plus1"]');
                        }
                        ?>                 
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php
} else {
    ?>
    <div class="d-block">
        <div class="container-fluid pt-5 pt-lg-2 text-center">
            <div class="container pt-lg-2 py-2">
                <div class="row align-items-center py-lg-2">
                    <div class="col-lg-12 px-0 bc_homepage text-center">
                        <h1><?php echo isset($args["page_templates"]["landing_page"]["landing_seo_section"]["heading"]) ? $args["page_templates"]["landing_page"]["landing_seo_section"]["heading"] : ''; ?></h1>
                        <h2 class="pb-lg-5"><?php echo isset($args["page_templates"]["landing_page"]["landing_seo_section2"]["subheading"]) ? $args["page_templates"]["landing_page"]["landing_seo_section"]["subheading"] : ''; ?> </h2>
                        <p><?php echo isset($args["page_templates"]["landing_page"]["landing_seo_section"]["before_read_more_content"]) ? $args["page_templates"]["landing_page"]["landing_seo_section"]["before_read_more_content"] : ''; ?></p>
                        <div class="collapse bg-transparent border-0" id="read_more<?= $widget_id; ?>">
                            <p><?php echo isset($args["page_templates"]["landing_page"]["landing_seo_section"]["after_read_more_content"]) ? $args["page_templates"]["landing_page"]["landing_seo_section"]["after_read_more_content"] : ''; ?></p>
                        </div>
                        <?php
                        if (isset($args["page_templates"]["history_page"]["seo_section"]["after_read_more_content"]) && !empty($args["page_templates"]["history_page"]["seo_section"]["after_read_more_content"])) {
                            echo do_shortcode('[bc-read-more id="read_more-' . $widget_id . '" background-color="" data-close-icon="icon-minus1" data-open-icon="icon-plus1"]');
                        }
                        ?>               
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php
}
?>
