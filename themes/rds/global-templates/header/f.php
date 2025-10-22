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
$dropdown_icon_up = "icon-chevron-up1";
$dropdown_icon_down = "icon-chevron-down1";
$announcement_class = "d-lg-block";
$phone_number = !empty($args["globals"]["header"]["phone_number"]) ? $args["globals"]["header"]["phone_number"] : $args["site_info"]["phone"];
?>

<!-- Header Deafult Starts -->
<div class="container-fluid d-none d-lg-block hide-on-touch">
    <div class="container py-2 max_1800">
        <div class="row py-1">
            <div class="col-lg-2 mr-0 align-self-center ps-0">
                <a href="<?php echo get_home_url(); ?>" class="d-inline-block opacity-hover-1">
                    <img loading="eager" fetchpriority="high" src="<?php echo get_exist_image_url("header", "header-logo"); ?>"  srcset="<?php echo get_exist_image_url("header", "header-logo"); ?> 1x, <?php echo get_exist_image_url("header", "header-logo@2x"); ?> 2x, <?php echo get_exist_image_url("header", "header-logo@3x"); ?> 3x" <?php echo $header_logo_alt; ?> class="branding_logo img-fluid w-auto position-relative top_custom_1" style="max-width: 260px; max-height: 130px;" width="294" height="59">            
                </a>
            </div>
            <div class="col-lg-10 ps-0 text-end">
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
                            <span id="schedule_online_button_desktop" class="btn btn-primary mw-150 mh-43 " ><i class="<?php
                                echo $args["globals"]["desktop_schedule_online_button"]["icon_class"];
                                ?>"></i><?php echo $args["globals"]["desktop_schedule_online_button"]["label"]; ?></span>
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
<div class="container-fluid ui_kit_mobile_header mobile_header_type_A d-lg-none show-on-touch px-0 overflow-hidden">
    <div class="container-fluid">
        <div class="row row-eq-height no-gutters align-items-center">
            <div class="col-8 text-left px-0 ps-4">
                <a href="<?php echo get_home_url(); ?>" class="d-block">
                    <img loading="eager" fetchpriority="high" width="200" height="40" class="w-auto img-fluid opacity-hover-1" style="max-width: 200px " 
                         src="<?php echo get_exist_image_url("header", "m-header-logo"); ?>" srcset="<?php echo get_exist_image_url("header", "m-header-logo"); ?> 1x, <?php echo get_exist_image_url("header", "m-header-logo@2x"); ?> 2x, <?php echo get_exist_image_url("header", "m-header-logo@3x"); ?> 3x"  <?php echo $header_mobile_logo_alt; ?>>
                </a>
            </div>
            <div class="col-2 text-center ps-0">
                <div class="d-flex h-100 align-items-center phone-icon no_hover_underline ">
                    <a data-bs-toggle="modal" href="#" data-bs-target="#cta-a"  class="d-flex align-items-center justify-content-center w_40 h_40 rounded-circle no_hover_underline color_primary_bg">
                        <i class="true_white icon-phone-flip  text_20 line_height_20" style="rotate:90deg;"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade mobile_popup_form_background_color  border-0 " id="cta-a" tabindex="-1" role="dialog" aria-labelledby="cta-a" aria-hidden="true">
    <div class="modal-dialog mt-0" role="document">
        <div class="modal-content border-0 position-absolute mt-md-0">
            <button type="button" class="close p-0 bg-transparent border-0" data-bs-dismiss="modal" aria-label="Close" style="z-index: 9; position: absolute; right: 20px; top: 20px;">
                <i class="apply-conditional-color icon-xmark  close_icon text_24 line_height_24  " data-dark-color="true_black" data-light-color="true_white"></i>
            </button>
            <div class="modal-body px-2 mobile_popup_form_background_color text-center border-0">
                <img loading="eager" fetchpriority="high" src="<?php echo get_exist_image_url('header', 'm-menu-cta-logo'); ?>" srcset="<?php echo get_exist_image_url('header', 'm-menu-cta-logo'); ?> 1x,<?php echo get_exist_image_url('header', 'm-menu-cta-logo@2x'); ?> 2x, <?php echo get_exist_image_url('header', 'm-menu-cta-logo@3x'); ?> 3x" class="mb-4 w-auto h-auto" <?php echo $header_mobile_cta_alt; ?> width="191" height="39"> 
                <div class="text-center">
                    <a href="tel:<?php echo $args["site_info"]["country_code"] . $phone_number; ?>" class=" btn-quaternary"><i class="icon-phone"></i> call | <?php echo $args["site_info"]["country_code"] . $phone_number; ?> <i class="icon-chevron-right2"></i>
                    </a>
                    <?php
                    $footerItems = $args["globals"]["ctas"];
                    $i = 0;
                    foreach ($footerItems as $key => $value) {
                        if ($value["enabled"] == true) {
                            if ($value["type"] == "url" || $value["type"] == "sms") {
                                echo '<a href="' . get_home_url() . $value["type"] . '" class=" btn-quaternary" id="rds_footer_element_' .
                                $i . '">
                             <i class="' . $value["icon_class"] . '"></i> ' .
                                $value["label"] . '  <i class="icon-chevron-right2"></i>
                             </a>';
                            } else {
                                echo '<span id="rds_footer_element_' . $i . '" class="btn btn-quaternary" >
                             <i class="' . $value["icon_class"] . '"></i> ' .
                                $value["label"] . '  <i class="icon-chevron-right2"></i>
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
<div id="navbarSupportedContent" class="d-none navbar-collapse collapse" data-dropdown_icon_up="<?php echo $dropdown_icon_up; ?>" data-dropdown_icon_down="<?php echo $dropdown_icon_down; ?>">      
</div>
<script type="text/javascript">
    var dropdown_icon_up = '<?php echo $dropdown_icon_up; ?>';
    var dropdown_icon_down = '<?php echo $dropdown_icon_down; ?>';

</script>