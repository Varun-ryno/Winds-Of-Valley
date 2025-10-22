<?php
$get_alt_text = RDS_ALT_DATA;
$header_logo_alt = "";
$header_mobile_logo_alt = "";
$header_mobile_cta_alt = "";
if (!empty($get_alt_text)) {
    foreach ($get_alt_text as $value) {
        if (in_array("header-logo.webp", $value)) {
            $header_logo_alt = 'alt="' . $value[3] . '"';
        }

        if (in_array("m-header-logo.webp", $value)) {
            $header_mobile_logo_alt = 'alt="' . $value[3] . '"';
        }

        if (in_array("m-menu-cta-logo.webp", $value)) {
            $header_mobile_cta_alt = 'alt="' . $value[3] . '"';
        }
    }
}
$announcement_class = "d-lg-block";
$phone_number = !empty($args["globals"]["header"]["phone_number"]) ? $args["globals"]["header"]["phone_number"] : $args["site_info"]["phone"];
?>

<!-- Header Deafult Starts -->
<div class="container-fluid d-none d-lg-block hide-on-touch header-d py-2">
    <div class="container max_1800">
        <div class="row align-items-center my-auto">
            <div class="col-lg-2 col-sm-4 col-12 mr-0 align-self-center ps-0 order-custom-1 col-lg-custom-4">
                <a href="<?php echo get_home_url(); ?>" class="d-inline-block opacity-hover-1">
                    <img loading="eager" fetchpriority="high" src="<?php echo get_exist_image_url("header", "header-logo"); ?>"  srcset="<?php echo get_exist_image_url("header", "header-logo"); ?> 1x, <?php echo get_exist_image_url("header", "header-logo@2x"); ?> 2x, <?php echo get_exist_image_url("header", "header-logo@3x"); ?> 3x" <?php echo $header_logo_alt; ?> class="branding_logo img-fluid w-auto position-relative top_custom_1" style="max-width: 260px; max-height: 130px;" width="294" height="59">            
                </a>
            </div>
            <div class="col-lg-6 order-custom-3 col-lg-custom-12">
                <!-- Desktop Navigations Starts -->
                <?php get_template_part("global-templates/nav/desktop/d"); ?>
                <!-- Desktop Navigations Ends -->
            </div>
            <div class="col-lg-4 ps-0 text-end pt-lg-custom-0 order-custom-2 col-lg-custom-8">
                <div class="d-lg-flex align-items-center justify-content-end font_default mt-1">
                    <span class="px-0 py-2 me-3 mb-0 call_today color_primary text_10s ">
                        <?php echo $args["globals"]["header"]["call_text"]; ?> 
                        <a href="tel: <?php echo $args["site_info"]["country_code"] . $phone_number; ?>" class="d-block phone_number text_20 mt-2">
                            <?php echo $args["site_info"]["country_code"] . $phone_number; ?>
                        </a> 
                    </span>

                    <?php
                    if ($args["globals"]["desktop_schedule_online_button"]["enabled"]) {
                        if ($args["globals"]["desktop_schedule_online_button"]["type"] != "url") {
                            ?>
                            <span id="schedule_online_button_desktop" class="btn btn-secondary w-100 mb-3 text-start mw-150 mh-43 " ><i class="<?php
                                echo $args["globals"]["desktop_schedule_online_button"]["icon_class"];
                                ?>"></i><?php ?></span>
                            <?php } else { ?>
                            <a  class="btn btn-primary mw-180 mh-56 "  href="<?php echo esc_url($args["globals"]["desktop_schedule_online_button"]["url"]); ?>"><i class="<?php echo $args["globals"]["desktop_schedule_online_button"]["icon_class"]; ?>"></i><?php echo $args["globals"]["desktop_schedule_online_button"]["label"]; ?></a>
                            <?php
                        }
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Header Deafult Ends -->
<!-- Mobile Header Starts -->

<?php
if ($args["globals"]["announcement"]['middle']['enabled']) {
    ?>
    <div class="container-fluid color_secondary_bg py-2 d-lg-none">
        <span class="container p-0 m-0">
            <div class="row p-0 m-0">
                <div class="col-12 text-center p-0 m-0">
                    <span class="d-block text_16 line_height_20 true_white text-capitalize text_default text_medium">                        <?php
                        if ($args["globals"]["announcement"]["middle"]["enabled_star_rating"] == true) {
                            ?>
                            <i class="<?php echo $args["globals"]["announcement"]["middle"]["icon_class"]; ?> text_16 line_height_16 me-1 stars_color"></i>
                            <i class="<?php echo $args["globals"]["announcement"]["middle"]["icon_class"]; ?> text_16 line_height_16 me-1 stars_color"></i>
                            <i class="<?php echo $args["globals"]["announcement"]["middle"]["icon_class"]; ?> text_16 line_height_16 me-1 stars_color"></i>
                            <i class="<?php echo $args["globals"]["announcement"]["middle"]["icon_class"]; ?> text_16 line_height_16 me-1 stars_color"></i>
                            <i class="<?php echo $args["globals"]["announcement"]["middle"]["icon_class"]; ?> text_16 line_height_16 me-1 stars_color"></i>
                            <?php
                        }
                        echo $args["globals"]["announcement"]["middle"]["text"];
                        ?>
                    </span>
                </div>
            </div>
        </span>
    </div>
<?php } ?>
<div class="container-fluid ui_kit_mobile_header mobile_header_type_A d-lg-none show-on-touch px-0 overflow-hidden m-header-d">
    <div class="container-fluid">
        <div class="row row-eq-height no-gutters align-items-center">

            <div class="col-2 ps-0 text-center  align-self-center">
                <button aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation" class="navbar-toggler pe-0 d-inline-flex align-items-center <?php echo $announcement_class ?>" data-bs-target="#navbarSupportedContent" data-bs-toggle="collapse" type="button">
                    <i class="icon-bars2 color_secondary navbar-toggler-icon icon-bars2 text_24 line_height_normal"></i>
                </button>
            </div>
            <div class="col-8 text-center px-0">
                <a href="<?php echo get_home_url(); ?>" class="d-block">
                    <img loading="eager" fetchpriority="high" width="200" height="40" class="img-fluid w-auto" style="max-width: 200px " 
                         src="<?php echo get_exist_image_url("header", "m-header-logo"); ?>" srcset="<?php echo get_exist_image_url("header", "m-header-logo"); ?> 1x, <?php echo get_exist_image_url("header", "m-header-logo@2x"); ?> 2x, <?php echo get_exist_image_url("header", "m-header-logo@3x"); ?> 3x"  <?php echo $header_mobile_logo_alt; ?>>
                </a>
            </div>
            <div class="col-2 text-center px-0">
                <div class="d-flex h-100 align-items-center phone-icon no_hover_underline ">
                    <a data-bs-toggle="modal" href="#" data-bs-target="#cta-a"  class="d-flex align-items-center justify-content-center w_40 h_40 rounded-circle no_hover_underline color_primary_bg">
                        <i class="true_white icon-phone-flip  text_20 line_height_20" style="rotate:90deg;"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade mobile_popup_form_background_color  border-0 " id="cta-a" tabindex="-1" role="dialog" aria-labelledby="cta-a" aria-hidden="true" style="z-index:111111 !important;">
    <div class="modal-dialog mt-0" role="document">
        <div class="modal-content border-0 position-absolute mt-md-0">
            <button type="button" class="close p-0 bg-transparent border-0" data-bs-dismiss="modal" aria-label="Close" style="z-index: 9; position: absolute; right: 20px; top: 20px;">
                <i class="apply-conditional-color icon-xmark  close_icon text_24 line_height_24  " data-dark-color="true_black" data-light-color="true_white"></i>
            </button>
            <div class="modal-body px-2 mobile_popup_form_background_color text-center border-0">
                <img loading="eager" fetchpriority="high" src="<?php echo get_exist_image_url('header', 'm-menu-cta-logo'); ?>" srcset="<?php echo get_exist_image_url('header', 'm-menu-cta-logo'); ?> 1x,<?php echo get_exist_image_url('header', 'm-menu-cta-logo@2x'); ?> 2x, <?php echo get_exist_image_url('header', 'm-menu-cta-logo@3x'); ?> 3x" class="mb-4 w-auto h-auto" <?php echo $header_mobile_cta_alt; ?> width="191" height="39"> 
                <div class="text-start">
                    <a href="tel:<?php echo $args["site_info"]["country_code"] . $phone_number; ?>" class="nav-btns d-block color_secondary true_white_bg opacity-hover-1 no_hover_underline w-100 text-capitalize mb-3 text_semibold" style="font-weight: 600 !important"><i class="icon-phone me-2"></i> <span class="text_semibold"><?php echo $args["site_info"]["country_code"] . $phone_number; ?></span> <i class="icon-chevron-right2 float-end mt-1"></i>
                    </a>
                    <?php
                    $footerItems = $args["globals"]["ctas"];
                    $i = 0;
                    foreach ($footerItems as $key => $value) {
                        if ($value["enabled"] == true) {
                            if ($value["type"] == "url" || $value["type"] == "sms") {
                                echo '<a href="' . get_home_url() . $value["type"] . '" class="nav-btns d-block color_secondary true_white_bg opacity-hover-1 no_hover_underline w-100 text-capitalize mb-3 text_semibold" style="font-weight: 600 !important" id="rds_footer_element_' .
                                $i . '">
                             <i class="' . $value["icon_class"] . ' me-2"></i> ' .
                                $value["label"] . '  <i class="icon-chevron-right2 float-end mt-1"></i>
                             </a>';
                            } else {
                                echo '<span id="rds_footer_element_' . $i . '" class="nav-btns a d-block color_secondary true_white_bg opacity-hover-1 no_hover_underline w-100 text-capitalize mb-3 text_semibold" style="font-weight: 600 !important">
                             <i class="' . $value["icon_class"] . ' me-2"></i> ' .
                                $value["label"] . '  <i class="icon-chevron-right2 float-end mt-1"></i>
                             </span>';
                            }
                        }
                        $i++;
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php get_template_part("global-templates/nav/mobile/b"); ?>
<!-- Mobile Header Ends --> 