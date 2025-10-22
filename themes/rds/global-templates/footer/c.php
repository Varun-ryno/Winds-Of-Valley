<?php
$get_alt_text = RDS_ALT_DATA;
$footer_tem = json_decode(get_option("rds_template"), true);
$footer_logo_alt = "";
$footer_mobile_logo_alt = "";
$copyright_svg_alt = "";
if (is_array($get_alt_text)) {
    foreach ($get_alt_text as $value) {
        if (in_array("footer-logo.webp", $value)) {
            $footer_logo_alt = 'alt="' . $value[3] . '"';
        }

        if (in_array("mobile-footer-logo.webp", $value)) {
            $footer_mobile_logo_alt = 'alt="' . $value[3] . '"';
        }

        if (in_array("bc-logo.svg", $value)) {
            $copyright_svg_alt = 'alt="' . $value[3] . '"';
        }
    }
}
?>  
<footer class="overflow-hidden footer-c">
    <div class="container-fluid text-md-start pt-5 pt-lg-5 pb-5 pb-lg-5 mt-lg-4">
        <div class="container max_1200 pt-lg-0 pt-3">
            <div class="row">
                <div class="col-sm-12 col-lg pr-xl-2 pt-lg-2 text-lg-start text-center">
                    <a class="mt-1 d-inline-block opacity-hover-1" href="<?php echo get_home_url(); ?>">
                        <img src="<?php echo get_exist_image_url("footer", "footer-logo"); ?>" srcset="<?php echo get_exist_image_url("footer", "footer-logo"); ?> 1x, <?php echo get_exist_image_url("footer", "footer-logo@2x"); ?> 2x, <?php echo get_exist_image_url("footer", "footer-logo@3x"); ?> 3x" class="d-lg-block d-none img-fluid w-auto" style="max-width: 150px" <?php echo $footer_logo_alt; ?> width="150" height="110">
                        <img src="<?php echo get_exist_image_url("footer", "mobile-footer-logo"); ?>" srcset="<?php echo get_exist_image_url("footer", "mobile-footer-logo"); ?> 1x, <?php echo get_exist_image_url("footer", "mobile-footer-logo@2x"); ?> 2x, <?php echo get_exist_image_url("footer", "mobile-footer-logo@3x"); ?> 3x" class="d-lg-none d-block img-fluid w-auto" style="max-width: 175px" <?php echo $footer_mobile_logo_alt; ?> width="175" height="127">
                    </a>



                    <div class="mt-4">
                        <div class="d-block w-100">
                            <span class="h6 d-block color_primary--imp">Phone: </span>
                            <div class="d-flex justify-content-lg-start justify-content-center mt-2">
                                <i class="footer_phone_icon_color icon-circle-phone2 me-2 text_20 line_height_23"></i>
                                <a href="tel:<?php
                                echo $args["site_info"]["country_code"] . $args["site_info"]["phone"];
                                ?>" class="footer_phone_number text_medium"><?php
                                       echo $args["site_info"]["country_code"] . $args["site_info"]["phone"];
                                       ?>
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php
                    if (!empty($args["site_info"]["license_number"][0])) {
                        ?>
                        <div class="text_16 mt-3">
                            <div class="position-relative">
                                <span class="h6 d-block color_primary--imp">

                                    <?php
                                    if (count($args["site_info"]["license_number"]) > 1) {
                                        echo "Licenses: ";
                                    } else {
                                        echo "License: ";
                                    }
                                    ?>
                                </span>
                                <div class="d-flex justify-content-lg-start justify-content-center">
                                    <i class="footer_license_icon_color icon-id-card2 text_20 line_height_23 float-lg-start me-2 d-inline-block"></i> 
                                    <div>
                                        <span class="d-inline-block true_white cursor-default text_normal text_16 line_height_28 font_default">
                                            <?php
                                            foreach ($args["site_info"]["license_number"] as $value) {
                                                echo "" . $value . "<br>";
                                            }
                                            ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="order-lg-3 order-2 mt-lg-4 mt-3">
                            <span class="d-none mb-3 mb-lg-2 h8  pt-4 text-lg-start text-center mt-lg-0 mt-1"><?php
                                echo $args["site_info"]["heading"];
                                ?></span>
                            <div class="text-center text-lg-start d-flex justify-content-lg-start justify-content-center mb-lg-0 mb-3">
                                <?php
                                $socialItems = $args["site_info"]["social_media"]["items"];
                                foreach ($socialItems as $value) {
                                    echo '<a target="_blank" class=" social_media_icons no_hover_underline  sm_text_20 sm_line_height_25 no_hover_underline " title="' .
                                    $value["icon_class"] . '" href="' . $value["url"] . '"><i class="' . $value["icon_class"] . '"></i></a>';
                                }
                                ?>
                            </div>
                        </div>
                    <?php } ?>
                </div>
                <div class="col-sm-12 col-lg pt-lg-0 pt-3">
                    <div class="d-flex flex-column">
                        <div class="order-lg-1 order-1">
                            <?php
                            $address = $args["site_info"]["address"];
                            foreach ($address as $value) {
                                ?>
                                <span class="d-block mb-lg-2 mb-0 h6 color_primary--imp pb-1 text-center text-lg-start">
                                    <?php
                                    echo $value["address_heading"];
                                    ?>
                                </span>
                                <p class="true_white cursor-default  text_16 line_height_28 sm_line_height_25  font_default sm_text_16 text-center text-lg-start pe-xxl-5"> <?php
                                    echo $value["address"];
                                    ?><br> <?php
                                    echo $value["city"];
                                    ?> <?php echo $value["state"]; ?> <?php echo $value["zip"]; ?>
                                </p>
                            <?php }
                            ?>
                        </div>
                    </div>
                </div>
                <div class="col-sm-12 col-lg pt-lg-0 pt-3">
                    <div class="d-flex flex-column">
                        <div class="order-lg-1 order-1 text-center text-lg-start">
                            <?php if (!empty($args["globals"]["footer"]["data"]["phone_number_heading"])) { ?>
                                <h6 class="d-block mb-lg-0 mb-0 pb-1 h6 sm_line_height_30 text-center text-lg-start color_primary--imp">
                                    <?php echo $args["globals"]["footer"]["data"]["phone_number_heading"]; ?>
                                </h6>
                            <?php } ?>
                            <a href="tel:<?php echo $args["site_info"]["country_code"] . $args["site_info"]["phone"];
                            ?>" class=" sm_text_16 sm_line_height_30 text_medium text_18 line_height_25 true_white--imp text-decoration-none footer_call_hover"><?php
                                   echo $args["site_info"]["country_code"] . $args["site_info"]["phone"];
                                   ?></a>
                        </div>
                        <div class="order-lg-2 order-3">
                            <span class="d-block mb-2 h8 text_15  sm_text_18  sm_line_height_30 pt-4 text-lg-start text-center mb-2"><?php echo $args["site_info"]["hours_heading"]; ?></span>
                            <div class="mx-auto">
                                <div class="">
                                    <div class="">
                                        <p class="true_white cursor-default mb-0 text-lg-start text_14 line_height_20 sm_text_12 sm_line_height_18 text-center"><?php
                                            echo $args[
                                            "site_info"
                                            ]["week_days"];
                                            ?> <?php
                                            echo $args[
                                            "site_info"
                                            ]["weekday_hours"];
                                            ?>
                                        </p>
                                    </div>
                                </div>
                                <div class="">
                                    <div class="">
                                        <p class="true_white cursor-default true_white cursor-default mb-0 text-lg-start text_14 line_height_20 sm_text_12 sm_line_height_18 text-center"><?php
                                            echo $args[
                                            "site_info"
                                            ]["weekend_days"];
                                            ?> <?php
                                            echo $args[
                                            "site_info"
                                            ]["weekend_hours"];
                                            ?></p>   
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-12 col-lg pt-lg-0 pt-3 text-lg-start text-center">
                    <div class="ps-lg-4">
                        <h6 class="d-block mb-2 text_15  sm_text_18 color_primary--imp sm_line_height_30 font_default   ">
                            <?php
                            echo $args["globals"]["footer"]["data"]["footer_menu_1_heading"];
                            ?>
                        </h6>   
                        <?php
                        $name = $args["globals"]["footer"]["data"]["footer_menu_1_name"];
                        $menu = get_term_by("name", $name, "nav_menu");
                        $menu_items = wp_get_nav_menu_items($menu);
                        if (isset($menu_items) && !empty($menu_items)):
                            ?>
                            <ul class="list-unstyled text_14">
                                <?php
                                foreach (
                                        $menu_items
                                as $key => $value
                                ) {
                                    ?>
                                    <li class="footer_links pb-2 no_hover_underline">
                                        <a class="footer_links " target="<?php echo $value->target; ?>" href="<?php echo $value->url; ?>">
                                            <?php echo $value->post_title; ?>
                                        </a>
                                    </li>
                                <?php } ?>
                            </ul>
                        <?php endif;
                        ?>
                    </div>
                </div>
                <div class="col-sm-12 col-lg pt-lg-0 pt-3 text-lg-start text-center">
                    <div class="ps-lg-4">
                        <h6 class="d-block mb-2 color_primary--imp text_15  sm_text_18 sm_line_height_30 font_default">
                            <?php
                            echo $args["globals"]["footer"]["data"][
                            "footer_menu_2_heading"
                            ];
                            ?>
                        </h6>
                        <?php
                        $name = $args["globals"]["footer"]["data"][
                                "footer_menu_2_name"
                        ];
                        $menu = get_term_by("name", $name, "nav_menu");
                        $menu_items = wp_get_nav_menu_items($menu);
                        if (isset($menu_items) && !empty($menu_items)):
                            ?>
                            <ul class="list-unstyled text_14">
                                <?php
                                foreach (
                                        $menu_items
                                as $key => $value
                                ) {
                                    ?>
                                    <li class="footer_links pb-2 no_hover_underline">
                                        <a class="footer_links " target="<?php echo $value->target; ?>" href="<?php echo $value->url; ?>">
                                            <?php echo $value->post_title; ?>
                                        </a>
                                    </li>
                                <?php } ?>
                            </ul>
                        <?php endif;
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php
    $get_rds_template_data_array = rds_template();
    // check is service area is enabled
    $enable_service_areas = $get_rds_template_data_array["globals"]["footer"];
    // get service area pagelist on which we need to show
    $service_areas = $get_rds_template_data_array["globals"]["footer"]["service_areas"];
    $page_ids_to_show_service_areas = [];
    foreach ($service_areas as $value) {
        $get_pageids = $value["page_ids"];
        $page_ids_to_show_service_areas = array_merge(
                $page_ids_to_show_service_areas,
                $get_pageids
        );
    }
    if ($enable_service_areas["enable"] == true && is_page($page_ids_to_show_service_areas)) {
        get_template_part("page-templates/common/servicearea");
    }
    ?>
    <div class=" footer_copyright_bar text-center text-lg-center font_alt_1 mb-lg-0 mb-5 pt-1 pb-5 pt-lg-4 pb-lg-4">
        <div class="container py-lg-1 pb-3 cursor-default line_height_30 font_alt_1  text_normal text_16 px-lg-0 px-5 true_white sm_line_height_25">
            <div class="row mx-0">
                <div class="col-12 px-lg-0 px-3">
                    <i class="icon-copyright2 text_14 line_height_20"></i> <?php
                    echo date("Y");
                    ?> <?php
                    echo $args["site_info"]["copyright_title"];
                    if (!empty($args["site_info"]["privacy_policy_link"])) {
                        ?>
                         <a class="d-inline-block  a-alt text-decoration-underline footer_copyright_links true_white text_16 line_height_25 copyright_hover footer_custom_link " href="<?php
                        echo $args["site_info"]["privacy_policy_link"];
                        ?>">Privacy Policy</a>
                       <?php } ?> 
                       <?php if (!empty($args["site_info"]["disclaimer_text"])) { ?>
                        <span class="d-inline-block">&nbsp; | &nbsp;</span>
                        <span class="d-inline-block">
                            <a class="d-inline-block  a-alt text-decoration-underline footer_copyright_links true_white text_16 line_height_25 copyright_hover footer_custom_link"  href="#" data-bs-toggle="modal" data-bs-target="#disclaimer">Disclaimer</a>
                        </span>
                        <?php
                    }
//                            if (count($args["site_info"]["license_number"]) > 1) {
//                                echo "Licenses: " . implode(",", $args["site_info"]["license_number"]) . '.';
//                            } elseif (!empty($args["site_info"]["license_number"][0]) == 1) {
//                                echo "License: " . implode(",", $args["site_info"]["license_number"]) . '.';
//                            }

                    if ($args["site_info"]["bluecorona_branding"]) {
                        ?>
                        <span class="px-lg-0 px-3 d-block text_16 line_height_25 cursor-default footer_custom_linkpx-lg-0 px-3 d-block text_16 line_height_25 cursor-default footer_custom_link">Website Design and Marketing by&nbsp;
                            <a class="true_white--imp text-decoration-underline" target="_blank" href="<?php
                            echo $args["site_info"]["bluecorona_link"];
                            ?>"> 
                                RYNO Strategic Solutions
                            </a>
                        </span>
                    <?php } ?>  
                </div>
            </div>
        </div> 
    </div>
    <div class="container-fluid m-0 p-0 d-lg-none fixed-bottom color_primary_bg" style="position:fixed;">
        <div class="container p-0 color_primary_bg">
            <div class="row no-gutters">
                <div class="col-12 schedule_service text-center">
                    <a data-bs-toggle="modal" href="#" data-bs-target="#cta-a" class="py-3 d-flex align-items-center text-uppercase justify-content-center color_primary_bg true_white--imp no_hover_underline mh-65"><i  class="icon-calendar-plus3 me-2 text_18 line_height_18 "></i>Schedule Service today <i class="icon-chevron-right2 ms-2 text_18 line_height_18"></i></a>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade p-0" id="disclaimer" tabindex="-1" data-bs-backdrop="false" role="dialog" aria-labelledby="disclaimerLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
            <div class="modal-content rounded-0">
                <div class="modal-header border-0 text-end ms-auto pb-0">
                    <button type="button" class="close border-0 bg-transparent ms-auto" data-bs-dismiss="modal" aria-label="Close" style="opacity: 1;">
                        <span aria-hidden="true"><i class="icon-xmark1 true_black line_height_24 text_24"></i></span>
                    </button>
                </div>
                <div class="modal-body px-md-5 px-4 pb-5 col-md-10 offset-md-1 text-lg-start text-center">
                    <div id="disclaimerLabel" class="h1">Disclaimer</div>
                    <p class=""><?php
                        echo $args["site_info"][
                        "disclaimer_text"
                        ];
                        ?></p>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade p-0 mobile_cta" id="mobile-cta" tabindex="-1" role="dialog" aria-labelledby="mobilectaLabel" aria-hidden="true">
        <div class="modal-dialog  modal-xl m-0 border_form bg_form pt-lg-3 pb-lg-4  true_white_bg order-lg-1 order-1 h-100" role="document">
            <div class="modal-content rounded-0 border-0 true_white_bg">
                <div class="modal-header border-0 text-end ms-auto pb-0">
                    <button type="button" class="close border-0 bg-transparent ms-auto" data-bs-dismiss="modal" aria-label="Close" style="opacity: 1;">
                        <span aria-hidden="true"><i class="icon-xmark1 line_height_24 text_24"></i></span>
                    </button>
                </div>
                <div class="modal-body px-md-5 px-4 pb-5 col-md-10 offset-md-1 text-lg-start text-center">
                    <span class="d-block pt-lg-1 text-center font_default text_normal text_27 line_height_32"><?php
                        echo $args[
                        "globals"
                        ]["request_service"]["heading"];
                        ?></span>

                    <?php
                    echo do_shortcode(
                            "[gravityforms id=6 ajax=true]"
                    );
                    ?> 

                </div>
            </div>
        </div>
    </div>
    <script type="text/javascript">
        function couponBannerButtonClick(attr) {
            var CouponTitle = jQuery(attr).siblings('.coupon_title').text();
            var CouponsubTitle = jQuery(attr).siblings('.coupon_subtitle').text();
            var Couponsubheading = jQuery(attr).siblings('.coupon_subtitle2 ').text();
            console.log(CouponTitle + " " + CouponsubTitle + " " + Couponsubheading)
            jQuery(".coupon-name").find('input:text').val(CouponTitle + " " + CouponsubTitle + " " + Couponsubheading);
            jQuery(".bc-promotion-title").text(CouponTitle + " " + CouponsubTitle + " " + Couponsubheading);
        }
        jQuery(document).ready(function ($) {
            var windowHeight = $(window).height();
            $("body").on("click touchend", "#userwayAccessibilityIcon", function () {
                $style = $("iframe.uwif.userway_p3").attr("style")
                $("iframe.uwif.userway_p3").attr("style", $style + " position:relative; height:" + windowHeight + "px !important")
            });
        });
    </script>
</footer>