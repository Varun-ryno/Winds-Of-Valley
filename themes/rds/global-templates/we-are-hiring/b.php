
<div class="d-block">
    <div class="container-fluid py-4 py-lg-5 px-0">
        <div class="container">
            <div class="row align-items-center justify-content-between">
                <div class="col-sm-12 col-lg-auto  text-center text-lg-start">
                    <img src="<?php echo get_exist_image_url("careers","career-icon"); ?>" srcset="<?php echo get_exist_image_url("careers","career-icon"); ?> 1x, <?php echo get_exist_image_url("careers","career-icon@2x"); ?> 2x, <?php echo get_exist_image_url("careers","career-icon@3x"); ?> 3x" class="img-fluid" width="110" height="90">
                </div>
                <div class="col-sm-12 col-lg-6 text-center py-lg-0 py-4">
                    <h3>
                        <?php echo $args["page_templates"]["homepage"]["we_are_hiring"]["heading"]; ?>
                        <span class="color_primary d-block d-lg-inline-block">
                            <?php echo $args["page_templates"]["homepage"]["we_are_hiring"]["subheading"]; ?>
                        </span>
                    </h3>
                </div>
                <div class="col-sm-12 col-lg-auto text-center text-lg-end">
                    <?php if (
                    	!empty(
                    		$args["page_templates"]["homepage"][
                    			"we_are_hiring"
                    		]["button_text"]
                    	)
                    ) { ?>
                        <a href="<?php echo get_home_url() . $args["page_templates"]["homepage"]["we_are_hiring"]["button_link"]; ?>" class="btn btn-secondary mw-250 mh-50" style="border: 2px solid #FF4433 !important">
                            <?php echo $args["page_templates"]["homepage"]["we_are_hiring"]["button_text"]; ?>
                        </a>
                   <?php } ?>
                    
                </div>
            </div>
        </div>
    </div>
</div>