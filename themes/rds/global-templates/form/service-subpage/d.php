<div class="sidebar var-c-sidebar"><div class="shadow-lg d-lg-block d-none py-lg-3 mt-lg-2 px-4  border_form bg_form order-lg-1 order-1">
        <span class="d-block pb-lg-3 text-center font_default text_xbold color_secondary text_26 line_height_31"><?php
            echo $args["page_templates"]["service_subpage"]["sidebar"]["request_service"]["heading"];
            ?>
        </span>
        <span class="d-block text-center font_default text_bold color_secondary text_26 line_height_31"><?php
            echo $args["page_templates"]["service_subpage"]["sidebar"]["request_service"]["subheading"];
            ?>
        </span>
        <?php
        $form_id = $args["page_templates"]["service_subpage"]["sidebar"]["request_service"]["gravity_form_id"];
        echo do_shortcode("[gravityforms id=" . $form_id . " ajax=true]");
        ?> 
    </div>
</div>