<div class="container-fluid py-lg-80 py-40 finance_page_form px-0">
    <div class="container request-form-c">
        <div class="row">
            <div class="col-lg-12 banner-form py-lg-80 px-lg-80 py-40 px-40 max_1200 color_tertiary_bg">
                <h4 class="pb-4 mb-0 text-center"><?php echo $args[
                	"page_templates"
                ]["finance_page"]["gravity_form_heading"]; ?></h4> 
                <?php
                $form_id =
                	$args["page_templates"]["finance_page"]["gravity_form_id"];
                echo do_shortcode(
                	"[gravityforms id=" . $form_id . " ajax=true]"
                );
                ?>
            </div>
        </div>
    </div>
</div>