<div class="sidbar-financing text-center py-lg-3 py-3 order-lg-3 order-3 mx-lg-0 mx-3 px-lg-0 px-2">
    <div class="py-3">
            <img src="<?php echo get_exist_image_url("fullwidth-cta", "hand-holding-home"); ?>" <?php echo @$financing_svg_alt; ?>  class="mx-auto mb-3" width="100" height="106" >
        <span class="text_28 line_height_38 text_xbold color_primary font_default text-none d-block my-3"><?php echo $args[
        	"page_templates"
        ]["subpage"]["sidebar"]["financing"]["heading"]; ?></span>
        <span class="p-alt px-4 pb-lg-4 pb-4 d-block"><?php echo $args[
        	"page_templates"
        ]["subpage"]["sidebar"]["financing"]["subheading"]; ?> </span>
        <a href="<?php echo get_home_url() .
        	$args["page_templates"]["subpage"]["sidebar"]["financing"][
        		"button_link"
        	]; ?>" class="btn btn-primary min_w_250 min_h_56"><?php echo $args[
	"page_templates"
]["subpage"]["sidebar"]["financing"]["button_text"]; ?></a>
    </div>
</div>