<?php
$widget_id = isset($args['widget_id']) ? $args['widget_id'] : 0;
$template_id = get_current_elementor_template_id();

if ($template_id == 60786) {
    ?>
    <div class="d-block">
        <div class="container-fluid pt-3 text-start pt-lg-5 mt-0">
            <div class="container py-lg-0 py-2 px-lg-3 px-0">
                <div class="row py-lg-0">
                    <div class="col-lg-4 bc_homepage">
                        <h1 class="text-lg-start text-center"><?php echo isset($args["page_templates"]["landing_page"]["landing_seo_section"]["heading"]) ? $args["page_templates"]["landing_page"]["landing_seo_section"]["heading"] : ''; ?></h1>
                        <h2 class="pb-lg-3 text-lg-start text-center"><?php echo isset($args["page_templates"]["landing_page"]["landing_seo_section"]["subheading"]) ? $args["page_templates"]["landing_page"]["landing_seo_section"]["subheading"] : ''; ?> </h2>
                    </div>
                    <div class="col-lg-8 bc_homepage">
                        <p><?php echo isset($args["page_templates"]["landing_page"]["landing_seo_section"]["before_read_more_content"]) ? $args["page_templates"]["landing_page"]["landing_seo_section"]["before_read_more_content"] : ''; ?></p>
                        <div class="collapse bg-transparent border-0" id="read_more-<?= $widget_id; ?>">;
                            <div class="bg-transparent border-0">
                                <p><?php echo isset($args["page_templates"]["landing_page"]["landing_seo_section"]["after_read_more_content"]) ? $args["page_templates"]["landing_page"]["landing_seo_section"]["after_read_more_content"] : ''; ?></p>
                            </div>
                        </div>
                        <?php
                        if (isset($args["page_templates"]["landing_page"]["landing_seo_section"]["after_read_more_content"]) && !empty($args["page_templates"]["landing_page"]["landing_seo_section"]["after_read_more_content"])) {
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
        <div class="container-fluid pt-3 text-start pt-lg-5 mt-0">
            <div class="container py-lg-0 py-2 px-lg-3 px-0">
                <div class="row py-lg-0">
                    <div class="col-lg-4 bc_homepage">
                        <h1 class="text-lg-start text-center"><?php echo isset($args["page_templates"]["landing_page"]["landing_seo_section"]["heading"]) ? $args["page_templates"]["landing_page"]["landing_seo_section"]["heading"] : ''; ?></h1>
                        <h2 class="pb-lg-3 text-lg-start text-center"><?php echo isset($args["page_templates"]["landing_page"]["landing_seo_section"]["subheading"]) ? $args["page_templates"]["landing_page"]["landing_seo_section"]["subheading"] : ''; ?> </h2>
                    </div>
                    <div class="col-lg-8 bc_homepage">
                        <p><?php echo isset($args["page_templates"]["landing_page"]["landing_seo_section"]["before_read_more_content"]) ? $args["page_templates"]["landing_page"]["landing_seo_section"]["before_read_more_content"] : ''; ?></p>
                        <div class="collapse bg-transparent border-0" id="read_more-<?= $widget_id; ?>">
                            <div class="bg-transparent border-0">
                                <p><?php echo isset($args["page_templates"]["landing_page"]["landing_seo_section"]["after_read_more_content"]) ? $args["page_templates"]["landing_page"]["landing_seo_section"]["after_read_more_content"] : ''; ?></p>
                            </div>
                        </div>
                        <?php
                        if (isset($args["page_templates"]["landing_page"]["landing_seo_section"]["after_read_more_content"]) && !empty($args["page_templates"]["landing_page"]["landing_seo_section"]["after_read_more_content"])) {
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