<?php
if (function_exists("get_promotion_query")) {
    $category_name = $args["category_taxonomy"];
    $current_date = date("m/d/Y");
    if (empty($category_name) || in_array("all", $category_name)) {
        query_posts([
            "post_type" => "bc_promotions",
            "posts_per_page" => "3",
            // "paged" => $paged,
            "order" => "DESC",
            "post_status" => "publish",
            "meta_query" => [
                "relation" => "AND",
                [
                    "key" => "promotion_landing_page_setting",
                    "value" => "0",
                ],
                [
                    "key" => "promotion_expiry_date1",
                    "value" => $current_date,
                    "compare" => ">=",
                ],
            ],
            "meta_value" => $current_date,
            "meta_compare" => ">=",
        ]);
    } else {
        $abc = query_posts([
            "post_type" => "bc_promotions",
            "posts_per_page" => "3",
            //  "paged" => $paged,
            "order" => "DESC",
            "post_status" => "publish",
            "meta_query" => [
                "relation" => "AND",
                [
                    "key" => "promotion_landing_page_setting",
                    "value" => "0",
                ],
                [
                    "key" => "promotion_expiry_date1",
                    "value" => $current_date,
                    "compare" => ">=",
                ],
            ],
            "tax_query" => [
                [
                    "taxonomy" => "bc_promotion_category",
                    "field" => "name",
                    "terms" => $category_name,
                    "operator" => "IN",
                ],
            ],
        ]);
    }

    if (have_posts()) {
        ?>
        <div class="sidebar_coupon pt-lg-5  pb-lg-4 px-lg-0 px-2 mx-lg-0 mx-1  order-lg-2 order-2">
            <span class="font_default text_semibold text_28 line_height_33 text-center d-block pb-lg-3 sm_text_26 pb-4 sm_line_height_31 color_secondary"><?php
                echo $args[
                "page_templates"
                ]["subpage"]["sidebar"]["promotion"]["heading"];
                ?></span>
            <div class="swiper pb-5 pb-lg-5 coupon-swiper">
                <div class="swiper-wrapper pb-5">
                    <?php
                    while (have_posts()):
                        the_post();
                        $promotion_type = get_post_meta(
                                get_the_ID(),
                                "promotion_type",
                                true
                        );
                        $noexpiry = get_post_meta(
                                get_the_ID(),
                                "promotion_noexpiry",
                                true
                        );
                        $colorCode = get_post_meta(
                                get_the_ID(),
                                "promotion_color",
                                true
                        );
                        $date = get_post_meta(
                                get_the_ID(),
                                "promotion_expiry_date1",
                                true
                        );
                        if (
                                strtotime($date) >= strtotime(current_time("m/d/Y")) ||
                                $noexpiry == 1
                        ) {

                            $title = get_post_meta(
                                    get_the_ID(),
                                    "promotion_title1",
                                    true
                            );
                            $color = get_post_meta(
                                    get_the_ID(),
                                    "promotion_color",
                                    true
                            );
                            $subheading = get_post_meta(
                                    get_the_ID(),
                                    "promotion_subheading",
                                    true
                            );
                            $heading = get_post_meta(
                                    get_the_ID(),
                                    "promotion_heading",
                                    true
                            );
                            $footer_heading = get_post_meta(
                                    get_the_ID(),
                                    "promotion_footer_heading",
                                    true
                            );
                            $requestButtonLink = get_post_meta(
                                    $post->ID,
                                    "request_button_link",
                                    true
                            );
                            $open_new_tab = get_post_meta(
                                    get_the_ID(),
                                    "promotion_open_new_tab",
                                    true
                            );
                            $requestButtonTitle = get_post_meta(
                                    $post->ID,
                                    "request_button_title",
                                    true
                            );
                            ?>
                            <div class="swiper-slide coupon_name-box h-auto color_secondary_bg coupons-border-sidebar coupons-border-top" style="background-color: <?php echo $color; ?>;">
                                <div class="pb-0 p-4 px-lg-4 h-100">
                                    <div class="px-2">
                                        <div class="row my-auto align-items-center">
                                            <div class="col-lg-9 col-9">
                                                <span class="d-block text_18 line_height_35 sm_text_16 sm_line_height_24 text-uppercase text_xbold coupon-subtitle color_primary"><?php echo $heading; ?></span>
                                            </div>
                                            <div class="col-lg-3 col-3 pe-lg-3 pe-0 text-end float-lg-end">
                                                <img class="d-lg-block d-none float-lg-end" src="<?php
                                                echo get_exist_image_url(
                                                        "promotion",
                                                        "percentage-icon"
                                                );
                                                ?>" width="40" height="42" alt="Icon">
                                                <img class="d-lg-none d-block" src="<?php
                                                echo get_exist_image_url(
                                                        "promotion",
                                                        "percentage-icon"
                                                );
                                                ?>" width="52" height="52" alt="Icon">
                                            </div>
                                        </div>


                                        <span class="coupon_subtitle d-block text_30 line_height_35 sm_text_22 sm_line_height_32 color_secondary text-capitalize pt-lg-4 text_xbold pt-2 coupons-title-var-d"><?php echo $title; ?></span>
                                        <span class="d-block text_17 line_height_22 sm_text_16 sm_line_height_20 mt-3 color_secondary"><?php echo $subheading; ?></span>
                                        <span class="d-block mt-lg-3 mt-3 more-info-text text_14 line_height_20"><?php echo $footer_heading; ?></span>

                                    </div>
                                </div>
                                <div class="color_secondary_bg mt-n1 px-4 py-lg-3 py-3 coupons-border-bottom coupons-border-sidebar">
                                    <div class="row p-0 mx-0 my-auto align-items-center">
                                        <div class="col-6 p-0 m-0">

                                            <span class="text_16 line_height_20 sm_text_14 sm_line_height_20 true_white true_white text_medium"><?php
                                                $timestamp = strtotime($date); // Convert to a timestamp
                                                $formattedDate = date('F j, Y', $timestamp); // Format the date
                                                if ($noexpiry != 1) {
                                                    echo "Expires " . $formattedDate;
                                                }
                                                ?>
                                            </span>

                                        </div>
                                        <div class="col-6 text-end p-0 m-0">
                                            <a data-bs-toggle="<?php echo empty($requestButtonLink) ? "modal" : ""; ?>" data-bs-target="<?php echo empty($requestButtonLink) ? "#sidebar_request_coupon_form" : ""; ?>" 
                                            <?php
                                            echo empty(
                                                    $requestButtonLink
                                            ) ? 'onclick="couponButtonClick(this);"' : 'href="' .
                                                    $requestButtonLink .
                                                    '"';
                                            ?>
                                            <?php
                                            echo empty($requestButtonTitle) ? 'aria-label="Request Service"' : 'aria-label="' . $requestButtonTitle . '"';
                                            ?>
                                               class="btn btn-secondary-alt reedem-btn request_service_button cursor-pointer" style="border: 2px solid white !important;"
                                               <?php echo $open_new_tab == 1 ? 'target="_blank"' : ""; ?>>

                                                <?php
                                                echo empty($requestButtonTitle) ? "Request Service" : $requestButtonTitle;
                                                ?> 

                                            </a>
                                        </div>
                                    </div>

                                </div>
                            </div>  
                            <?php
                        }
                    endwhile;
                    ?>
                </div>
            </div>

            <div class="swiper-pagination coupon-pagination pagination-variation-a position-relative pb-3"></div>

            <div class="text-center see_all_button mb-4 pb-2">
                <a href="<?php
                echo get_home_url() .
                $args["page_templates"]["subpage"]["sidebar"]["promotion"][
                "button_link"
                ];
                ?>" class="btn btn-secondary min_w_250 min_h_56" style="border: 2px solid #FF4433 !important"><?php
                   echo $args[
                   "page_templates"
                   ]["subpage"]["sidebar"]["promotion"][
                   "button_text"
                   ];
                   ?> <i class="icon-chevron-right text_18 line_height_18 ms-2  d-lg-inline-block d-none"></i></a>
            </div>
        </div>
        <div class="modal fade request_form px-lg-0 px-0 pt-5 pt-md-0 bb" id="sidebar_request_coupon_form" tabindex="-1" role="dialog" data-bs-backdrop="false" data-bs-keyboard="false" aria-labelledby="requestcoupon_Label" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered px-lg-0 px-2 promotion-d" role="document">
                <div class="modal-content border-0 rounded-0 text-center">
                    <div class="modal-header border-0 p-0">
                        <button type="button" class="close coupon-popup-close position-absolute bg-transparent border-0 pb-0 px-0" data-bs-dismiss="modal" aria-label="Close" style="opacity:1; z-index: 999; color:#fff ;">
                            <i class="icon-xmark1 text_30 line_height_26"></i>
                        </button>
                    </div>
                    <div class="modal-body p-lg-4 p-2 w-100 my-auto mx-auto coupons">
                        <div class="border-dashed-7 pt-lg-4 pb-lg-4 py-4 footer_form_A ui_kit_footer_form elementor-popupform">
                            <h3 class="px-lg-0 px-4 color_secondary"><?php
                                echo $args[
                                "page_templates"
                                ]["subpage"]["sidebar"]["promotion"][
                                "popup_form_heading"
                                ];
                                ?></h3>
                            <div class="my-md-0 mt-lg-4 mt-3 w-lg-260 mx-auto text-start text-lg-center d-flex align-items-center justify-content-center pb-4 px-lg-0 px-4">
                                <i class="icon-shield-check1 text_30 line_height_30 me-2 position-relative color_primary"></i>
                                <span class="font_alt_1 text_bold text_16 line_height_25 sm_text_16  sm_line_height_30 true_black"><?php
                                    echo $args[
                                    "page_templates"
                                    ]["subpage"]["sidebar"]["promotion"][
                                    "popup_form_subheading"
                                    ];
                                    ?></span>
                            </div>
                            <div class="px-lg-5 mx-lg-4 px-4">
                                <?php
                                $form_id = $args["page_templates"]["subpage"][
                                        "sidebar"
                                        ]["promotion"]["popup_gravity_form_id"];
                                echo do_shortcode(
                                        "[gravityforms id=" .
                                        $form_id .
                                        " ajax=true]"
                                );
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <script type="text/javascript">
            jQuery(document).ready(function () {
                jQuery(".coupon-popup-close").click(function () {

                    jQuery(this).closest("#sidebar_request_coupon_form").find("form .gfield_label").each(function (k, d) {
                        jQuery(d).attr("style", "");
                        jQuery(d).parent('li').children('label').show();
                        jQuery(d).parent('li').find('.validation_message').hide();
                        jQuery(d).parent('li').removeClass('gfield_error');
                        jQuery(d).parent('li').removeClass('gfield_error');
                        jQuery(d).parent('li').find('input').val('');
                        jQuery(d).parent('li').find('select').val('');
                        jQuery(d).parent('li').children('label').removeClass('float_label');
                        jQuery(d).parent("li").find(".gfield-choice-input").prop("checked", true);
                    });
                });

                var swiperSubpageB = new Swiper(".coupon-swiper", {
                    spaceBetween: 10,
                    slidesPerView: 1,
                    autoplay: {
                        delay: 8000,
                        disableOnInteraction: false,
                    },
                    loop: true,
                    pagination: {
                        el: ".coupon-pagination",
                        clickable: true,
                    },

                });

                var mySwiper = document.querySelector('.coupon-swiper').swiper
                document.querySelectorAll('.request_service_button').forEach(function (button) {
                    button.addEventListener('click', function () {
                        if (document.getElementById('sidebar_request_coupon_form').classList.contains('show')) {
                            mySwiper.autoplay.stop();
                        }
                    });
                });

                document.querySelector('.coupon-popup-close').addEventListener('click', function () {
                    if (!document.getElementById('sidebar_request_coupon_form').classList.contains('show')) {
                        mySwiper.autoplay.start();
                    }
                });
                jQuery(document).on('gform_post_render', function (event, form_id, current_page) {
                    var promotiontitleValue = jQuery("#input_9_10").val();
                    if (promotiontitleValue != "") {
                        setTimeout(function () {
                            console.log(promotiontitleValue)
                            jQuery('.bc-promotion-title').text(promotiontitleValue);
                        }, 500);
                    }
                });
            });
            function couponButtonClick(attr) {
                var CouponTitle = jQuery(attr).closest('.coupon_name-box').find('.coupon_title').text();
                var CouponsubTitle = jQuery(attr).closest('.coupon_name-box').find('.coupon_subtitle').text();
                var Couponsubheading = jQuery(attr).closest('.coupon_name-box').find('.coupon_sub_heading ').text();
                console.log(jQuery(attr).parent())
                console.log(CouponTitle + " " + CouponsubTitle + " " + Couponsubheading)
                jQuery(".coupon-name").find('input:text').val(CouponTitle + " " + CouponsubTitle + " " + Couponsubheading);
                jQuery(".bc-promotion-title").text(CouponTitle + " " + CouponsubTitle + " " + Couponsubheading);
            }
        </script>
        <?php
    }
    wp_reset_query();
}
?>
