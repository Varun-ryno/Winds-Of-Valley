<div class="d-block">
    <div class="container-fluid overflow-hidden px-lg-3 px-0 py-lg-5 text-center request-form-c" id="request_service">
        <div class="container px-lg-3 px-0 max_1200">
            <div class="row align-items-center justify-content-center py-lg-2">
                <div class="col-lg-12 max_1200 color_tertiary_bg elementor-requestformA py-5">
                    <div class="px-lg-5 px-3 mx-lg-5 py-lg-4 my-lg-2">
                        <span class="mb-lg-4 d-block h2"><?php echo $args[
                        	"globals"
                        ]["request_service"]["heading"]; ?></span>
                        <div class="banner-form mt-lg-5 mt-5">  <?php
                        $form_id =
                        	$args["globals"]["request_service"][
                        		"gravity_form_id"
                        	];
                        echo do_shortcode(
                        	"[gravityforms id=" . $form_id . " ajax=true]"
                        );
                        ?> </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
