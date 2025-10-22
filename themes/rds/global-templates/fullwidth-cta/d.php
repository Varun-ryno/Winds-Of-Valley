<?php
$get_alt_text = RDS_ALT_DATA;
$financing_home_svg_alt = "";
if (is_array($get_alt_text)) {
    foreach ($get_alt_text as $value) {
        if (in_array("financing-a-badge.webp", $value)) {
            $financing_home_svg_alt = 'alt="' . $value[3] . '"';
        }
        if (in_array("financing-a-badge.svg", $value)) {
            $financing_home_svg_alt = 'alt="' . $value[3] . '"';
        }
    }
}
?>
<div class="d-block fullwidth-cta-d">   
    <div class="container-fluid text-center px-lg-3 px-0 py-5">
        <div class="container py-lg-4 my-lg-2">
            <div class="row justify-content-center mb-lg-5 mb-1">
                <div class="col-lg-8">
                    <span class="d-block h2 mx-lg-0 mx-4 mb-lg-4 mb-2 text-none"><?php echo $args["globals"]["financing"]["heading"]; ?></span>
                    <p class="mb-lg-4 px-lg-0 px-3 color_secondary"> <?php echo $args["globals"]["financing"]["subheading"]; ?>
                    </p>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-12">
                    <div class="color_secondary_bg px-5 mb-lg-0 mb-3 box-border shadow py-lg-5 py-4 h-lg-486 max_1100 min_sm_h_681">
                        <div class="pb-2">
                        <div class="row py-lg-4">
                            <div class="col-lg-6 pb-lg-0 pb-2 text-center middle-separator">
                                <img src="<?php echo get_exist_image_url("fullwidth-cta", "hand-holding-home"); ?>" <?php echo @$financing_svg_alt; ?>  class="mx-auto mb-4 d-lg-block d-none" width="100" height="106" >
                                <img src="<?php echo get_exist_image_url("fullwidth-cta", "m-hand-holding-home"); ?>" <?php echo @$financing_svg_alt; ?>  class="mb-lg-4 mb-2 mx-auto d-lg-none d-block" width="66" height="70" >
                                <span class="d-block mb-lg-4 mb-2 mx-lg-5 h5-alt text-none">
                                    <?php echo $args["globals"]["financing"]["left"]["title"]; ?>
                                </span>
                                <?php echo $args["globals"]["financing"]["left"]["description"]; ?>
                            </div>
                            <div class="col-12 d-lg-none mb-4 ">
                                <div class="thin_line"></div>
                            </div>
                            <div class="col-lg-6 text-lg-start text-start">
                                <div class="px-lg-5 mx-lg-4">
                                    <span class="d-block letter_spacing_2 sm_letter_spacing_0 mb-lg-4 mb-2 text_20 line_height_22 sm_text_18 sm_line_height_28 text_xbold true_white">
                                        <?php echo $args["globals"]["financing"]["right"]["title"]; ?>
                                    </span>
                                    <?php echo $args["globals"]["financing"]["right"]["description"]; ?>
                                    <?php if (!empty($args["globals"]["financing"]["button_text"])) { ?>
                                        <a href="<?php echo $args["globals"]["financing"]["button_link"]; ?>" class="btn btn-primary min_w_250 min_h_56" style="border: 2px solid #FF4433  !important;">
                                            <?php
                                            echo $args["globals"]["financing"]["button_text"];
                                            ?>
                                        </a>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> 