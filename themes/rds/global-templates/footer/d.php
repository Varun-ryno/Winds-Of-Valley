<?php
$get_alt_text = RDS_ALT_DATA;
$footer_logo_alt = "";
$footer_mobile_logo_alt = "";
$copyright_svg_alt = "";
foreach ($get_alt_text as $value) {
    if (in_array("footer-logo.webp", $value)) {
        $footer_logo_alt = 'alt="' . $value[3] . '"';
    }

    if (in_array("m-footer-logo.webp", $value)) {
        $footer_mobile_logo_alt = 'alt="' . $value[3] . '"';
    }

    if (in_array("bc-logo.svg", $value)) {
        $copyright_svg_alt = 'alt="' . $value[3] . '"';
    }
}
$address = $args["globals"]["footer"]["data"]['address'];
$state = $args["globals"]["footer"]["data"]['state'];
$city = $args["globals"]["footer"]["data"]['city'];
$zip = $args["globals"]["footer"]["data"]['zip'];
?> 
<footer class="overflow-hidden footer-d">
    <div class="container-fluid py-lg-0 py-5">
        <div class="container py-lg-4">
            <div class="row py-lg-2">
                <div class="col-sm-12 col-lg-4 mx-auto text-center">
                    <div class="text-center">
                        <a class="d-inline-block pb-1 opacity-hover-1" href="<?php echo get_home_url();?>">
                            <img loading="eager" fetchpriority="high" src="<?php
                            echo get_exist_image_url(
                                    "footer",
                                    "footer-logo"
                            );
                            ?>" srcset="<?php
                                 echo get_exist_image_url(
                                         "footer",
                                         "footer-logo"
                                 );
                                 ?> 1x, <?php
                                 echo get_exist_image_url(
                                         "footer",
                                         "footer-logo@2x"
                                 );
                                 ?> 2x, <?php
                                 echo get_exist_image_url(
                                         "footer",
                                         "footer-logo@3x"
                                 );
                                 ?> 3x"  width="210" height="138" class="d-lg-block d-none img-fluid w-auto" style="max-width: 210px" <?php echo $footer_logo_alt; ?>>
                            <img loading="eager" fetchpriority="high" src="<?php
                            echo get_exist_image_url(
                                    "footer",
                                    "m-footer-logo"
                            );
                            ?>" srcset="<?php
                                 echo get_exist_image_url(
                                         "footer",
                                         "m-footer-logo"
                                 );
                                 ?> 1x, <?php
                                 echo get_exist_image_url(
                                         "footer",
                                         "m-footer-logo@2x"
                                 );
                                 ?> 2x, <?php
                                 echo get_exist_image_url(
                                         "footer",
                                         "m-footer-logo@3x"
                                 );
                                 ?> 3x" width="175" height="127" class="d-lg-none d-block img-fluid w-auto" style="max-width: 175px" <?php echo $footer_mobile_logo_alt; ?>>
                        </a>
                    </div>
                    <?php
// $phoneNum = $args['site_info']['phone'];
// $phoneNumber = preg_replace('/\D/', '', $phoneNum);
// $formatedPhone = substr($phoneNumber, 0, 6) . '-' . substr($phoneNumber, 6);
                    ?>
                    <div class="text-center">
                        <a href="tel: <?php
                        echo $args["site_info"]["country_code"] .
                        $args["site_info"][
                        "phone"
                        ];
                        ?> ?>" class="footer_call_hover footer_phone_number position-relative my-3 my-lg-2 d-inline-block"><?php
                               echo $args[
                               "site_info"
                               ]["country_code"] . $args["site_info"]["phone"];
                               ?></a>
                        <p class="footer_add text_16 line_height_30 font_default text-capitalize text-center">
                            <?php echo $address ?><br>
                            <?php echo $city; ?> <?php echo $state; ?> <?php echo $zip; ?>
                        </p>
                    </div>
                    <div class="text-center d-none justify-content-center">
                        <?php
                        $socialItems = $args["site_info"]["social_media"]["items"];
                        foreach ($socialItems as $value) {
                            echo '<a target="_blank" class="social_media_icons  no_hover_underline   mx-2  sm_text_20 sm_line_height_25 opacity-hover-1" >
                     <i class="' .
                            $value["icon_class"] .
                            '"></i> 
                     </a>';
                        }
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
    if (
            $enable_service_areas["enable"] == true &&
            is_page($page_ids_to_show_service_areas)
    ) {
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
    <div class="container-fluid m-0 p-0 d-lg-none fixed-bottom color_primary_bg" style="position: fixed;">
        <div class="container p-0 btn color_primary_bg">
            <div class="row no-gutters">
                <div class="col-12 schedule_service text-center">
                    <a data-toggle="modal" href="#" data-target="#form-A" class="py-3 d-flex align-items-center text-uppercase justify-content-center color_primary_bg true_white no_hover_underline mh-65"><i class="icon-calendar-plus3 me-2 text_18 line_height_18"></i>Schedule Service today <i class="icon-chevron-right2 ms-2 text_18 line_height_18"></i></a>
                </div>
            </div>
        </div>
    </div>
    <script type="text/javascript">
        jQuery(document).ready(function ($) {
            var windowHeight = $(window).height();
            $("body").on("click touchend", "#userwayAccessibilityIcon", function () {
                $style = $("iframe.uwif.userway_p3").attr("style")
                $("iframe.uwif.userway_p3").attr("style", $style + " position:relative; height:" + windowHeight + "px !important")
            });
        });
    </script>
</footer>