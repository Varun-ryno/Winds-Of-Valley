<?php
$template_id = get_current_elementor_template_id();
$widget_id = isset($args['widget_id']) ? $args['widget_id'] : 0;
if ($template_id == 41084) {
    ?>
    <div class="d-block">
        <div class="container-fluid py-5 text-center 1">
            <div class="container py-lg-4">
                <div class="row align-items-center py-lg-2">
                    <div class="col-lg-12 px-0 bc_homepage text-center">
                        <h1><?php echo isset($args["page_templates"]["history_page"]["seo_section"]["heading"]) ? $args["page_templates"]["history_page"]["seo_section"]["heading"] : ''; ?></h1>
                        <h2 class="pb-lg-3 mb-4"><?php echo isset($args["page_templates"]["history_page"]["seo_section"]["subheading"]) ? $args["page_templates"]["history_page"]["seo_section"]["subheading"] : ''; ?> </h2>
                        <p><?php echo isset($args["page_templates"]["history_page"]["seo_section"]["before_read_more_content"]) ? $args["page_templates"]["history_page"]["seo_section"]["before_read_more_content"] : ''; ?></p>
                        <div class="collapse bg-transparent border-0" id="read_more-<?= $widget_id; ?>">
                            <p><?php echo isset($args["page_templates"]["history_page"]["seo_section"]["after_read_more_content"]) ? $args["page_templates"]["history_page"]["seo_section"]["after_read_more_content"] : ''; ?></p>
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
} elseif ($template_id == 39478) {
    ?>
    <div class="d-block">
        <div class="container-fluid py-5 text-center 2">
            <div class="container py-lg-4">
                <div class="row align-items-center py-lg-2">
                    <div class="col-lg-12 px-0 bc_homepage text-center">
                        <h1><?php echo isset($args["page_templates"]["homepage"]["seo_section"]["heading"]) ? $args["page_templates"]["homepage"]["seo_section"]["heading"] : ''; ?></h1>
                        <h2 class="pb-lg-3 mb-4"><?php echo isset($args["page_templates"]["homepage"]["seo_section"]["subheading"]) ? $args["page_templates"]["homepage"]["seo_section"]["subheading"] : ''; ?> </h2>
                        <p><?php echo isset($args["page_templates"]["homepage"]["seo_section"]["before_read_more_content"]) ? $args["page_templates"]["homepage"]["seo_section"]["before_read_more_content"] : ''; ?></p>
                        <div class="collapse bg-transparent border-0" id="read_more">
                            <p><?php echo isset($args["page_templates"]["homepage"]["seo_section"]["after_read_more_content"]) ? $args["page_templates"]["homepage"]["seo_section"]["after_read_more_content"] : ''; ?></p>
                        </div>
                        <?php
                        if (isset($args["page_templates"]["homepage"]["seo_section"]["after_read_more_content"]) && !empty($args["page_templates"]["homepage"]["seo_section"]["after_read_more_content"])) {
                            echo do_shortcode('[bc-read-more id="read_more" background-color="" data-close-icon="icon-minus1" data-open-icon="icon-plus1"]');
                        }
                        ?>                
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php
} elseif ($template_id == 40758) {
    ?>
    <div class="d-block">
        <div class="container-fluid py-5 text-center 3">
            <div class="container py-lg-4">
                <div class="row align-items-center py-lg-2">
                    <div class="col-lg-12 px-0 bc_homepage text-center">
                        <h1><?php echo isset($args["page_templates"]["about_us_page"]["seo_section"]["heading"]) ? $args["page_templates"]["about_us_page"]["seo_section"]["heading"] : ''; ?></h1>
                        <h2 class="pb-lg-3 mb-4"><?php echo isset($args["page_templates"]["about_us_page"]["seo_section"]["subheading"]) ? $args["page_templates"]["about_us_page"]["seo_section"]["subheading"] : ''; ?> </h2>
                        <p><?php echo isset($args["page_templates"]["about_us_page"]["seo_section"]["before_read_more_content"]) ? $args["page_templates"]["about_us_page"]["seo_section"]["before_read_more_content"] : ''; ?></p>
                        <div class="collapse bg-transparent border-0" id="read_more">
                            <p><?php echo isset($args["page_templates"]["about_us_page"]["seo_section"]["after_read_more_content"]) ? $args["page_templates"]["about_us_page"]["seo_section"]["after_read_more_content"] : ''; ?></p>
                        </div>
                        <?php
                        if (isset($args["page_templates"]["about_us_page"]["seo_section"]["after_read_more_content"]) && !empty($args["page_templates"]["about_us_page"]["seo_section"]["after_read_more_content"])) {
                            echo do_shortcode('[bc-read-more id="read_more" background-color="" data-close-icon="icon-minus1" data-open-icon="icon-plus1"]');
                        }
                        ?>                
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php
} elseif ($template_id == 40930) {
    ?>
    <div class="d-block">
        <div class="container-fluid py-5 text-center 4">
            <div class="container py-lg-4">
                <div class="row align-items-center py-lg-2">
                    <div class="col-lg-12 px-0 bc_homepage text-center">
                        <h1><?php echo isset($args["page_templates"]["landing_page"]["seo_section"]["heading"]) ? $args["page_templates"]["landing_page"]["seo_section"]["heading"] : ''; ?></h1>
                        <h2 class="pb-lg-3 mb-4"><?php echo isset($args["page_templates"]["landing_page"]["seo_section"]["subheading"]) ? $args["page_templates"]["landing_page"]["seo_section"]["subheading"] : ''; ?> </h2>
                        <p><?php echo isset($args["page_templates"]["landing_page"]["seo_section"]["before_read_more_content"]) ? $args["page_templates"]["landing_page"]["seo_section"]["before_read_more_content"] : ''; ?></p>
                        <div class="collapse bg-transparent border-0" id="read_more">
                            <p><?php echo isset($args["page_templates"]["landing_page"]["seo_section"]["after_read_more_content"]) ? $args["page_templates"]["landing_page"]["seo_section"]["after_read_more_content"] : ''; ?></p>
                        </div>
                        <?php
                        if (isset($args["page_templates"]["landing_page"]["seo_section"]["after_read_more_content"]) && !empty($args["page_templates"]["landing_page"]["seo_section"]["after_read_more_content"])) {
                            echo do_shortcode('[bc-read-more id="read_more" background-color="" data-close-icon="icon-minus1" data-open-icon="icon-plus1"]');
                        }
                        ?>                
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php
} elseif ($template_id == 60786) {
    ?>
    <div class="d-block">
        <div class="container-fluid py-5 text-center 5">
            <div class="container py-lg-4">
                <div class="row align-items-center py-lg-2">
                    <div class="col-lg-12 px-0 bc_homepage text-center">
                        <h1><?php echo isset($args["page_templates"]["landing_page"]["seo_section"]["heading"]) ? $args["page_templates"]["landing_page"]["seo_section"]["heading"] : ''; ?></h1>
                        <h2 class="pb-lg-3 mb-4"><?php echo isset($args["page_templates"]["landing_page"]["seo_section"]["subheading"]) ? $args["page_templates"]["landing_page"]["seo_section"]["subheading"] : ''; ?> </h2>
                        <p><?php echo isset($args["page_templates"]["landing_page"]["seo_section"]["before_read_more_content"]) ? $args["page_templates"]["landing_page"]["seo_section"]["before_read_more_content"] : ''; ?></p>
                        <div class="collapse bg-transparent border-0" id="read_more">
                            <p><?php echo isset($args["page_templates"]["landing_page"]["seo_section"]["after_read_more_content"]) ? $args["page_templates"]["landing_page"]["seo_section"]["after_read_more_content"] : ''; ?></p>
                        </div>
                        <?php
                        if (isset($args["page_templates"]["landing_page"]["seo_section2"]["after_read_more_content"]) && !empty($args["page_templates"]["landing_page"]["seo_section"]["after_read_more_content"])) {
                            echo do_shortcode('[bc-read-more id="read_more" background-color="" data-close-icon="icon-minus1" data-open-icon="icon-plus1"]');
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
        <div class="container-fluid py-5 6">
            <div class="container py-lg-4">
                <div class="row align-items-center py-lg-2">
                    <div class="col-lg-12 px-0 bc_homepage">
                        <h1 class="mb-3 pb-lg-1"><?php echo isset($args["page_templates"]["landing_page"]["seo_section"]["heading"]) ? $args["page_templates"]["landing_page"]["seo_section"]["heading"] : ''; ?></h1>
                        <h2 class="mb-4 pb-lg-3"><?php echo isset($args["page_templates"]["landing_page"]["seo_section"]["subheading"]) ? $args["page_templates"]["landing_page"]["seo_section"]["subheading"] : ''; ?> </h2>
                        <p><?php echo isset($args["page_templates"]["landing_page"]["seo_section"]["before_read_more_content"]) ? $args["page_templates"]["landing_page"]["seo_section"]["before_read_more_content"] : ''; ?></p>
                        <div class="collapse bg-transparent border-0" id="read_more">
                            <p><?php echo isset($args["page_templates"]["landing_page"]["seo_section"]["after_read_more_content"]) ? $args["page_templates"]["landing_page"]["seo_section"]["after_read_more_content"] : ''; ?></p>
                        </div>
                        <div class="text-center">
                            <?php
                            if (isset($args["page_templates"]["landing_page"]["seo_section"]["after_read_more_content"]) && !empty($args["page_templates"]["landing_page"]["seo_section"]["after_read_more_content"])) {
                                echo do_shortcode('[bc-read-more id="read_more" background-color="" data-close-icon="icon-minus1" data-open-icon="icon-plus1"]');
                            }
                            ?>  
                        </div>              
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php
}
?>
