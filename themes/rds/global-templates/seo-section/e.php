<?php
$widget_id = isset($args['widget_id'])?$args['widget_id']:0;
if(isset($args["page_templates"]["homepage"])){
 $data = $args["page_templates"]["homepage"];   
}elseif(isset($args["page_templates"]["history_page"])){
 $data = $args["page_templates"]["history_page"];   
}elseif(isset($args["page_templates"]["about_us_page"])){
 $data = $args["page_templates"]["about_us_page"];   
}elseif(isset($args["page_templates"]["landing_page"])){
 $data = $args["page_templates"]["landing_page"];   
}
?>
<div class="d-block">
    <div class="container-fluid py-5 color_quaternary_bg">
        <div class="container max_900 py-lg-4">
            <div class="row align-items-center justify-content-center py-lg-2">
                <div class="col-lg-12 px-0 bc_homepage ">
                    <h1 class="text-lg-center pe-lg-0 pe-5 mb-4"><?php echo isset($data["seo_section"]["heading"]) ? $data["seo_section"]["heading"] : ''; ?></h1>
                    <h2 class="pb-lg-5 d-none"><?php echo isset($data["seo_section"]["subheading"]) ? $data["seo_section"]["subheading"] : ''; ?> </h2>
                    <p><?php echo isset($data["seo_section"]["before_read_more_content"]) ? $data["seo_section"]["before_read_more_content"] : ''; ?></p>
                    <div class="collapse bg-transparent border-0" id="read_more-<?= $widget_id;?>">
                        <p><?php echo isset($data["seo_section"]["after_read_more_content"]) ? $data["seo_section"]["after_read_more_content"] : ''; ?></p>
                    </div>
                    <?php if (isset($data["seo_section"]["after_read_more_content"]) && !empty($data["seo_section"]["after_read_more_content"])) {
                        echo do_shortcode('[bc-read-more id="read_more-'.$widget_id.'" background-color="" data-close-icon="icon-minus1" data-open-icon="icon-plus1"]');
                    } ?>                
                </div>
            </div>
        </div>
    </div>
</div>

