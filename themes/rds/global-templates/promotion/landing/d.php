<?php
$widget_id = $args["globals"]["promotion"]["widget_id"];
$category_name = is_array($args["category_taxonomy"]) ? $args["category_taxonomy"] : array($args["category_taxonomy"]);
$current_date = date("m/d/Y");
$paged = get_query_var("paged") ? get_query_var("paged") : -1;
if (empty($category_name) || in_array("all", $category_name)) {
    query_posts([
        "post_type" => "bc_promotions",
        "posts_per_page" => "6",
        "paged" => $paged,
        "order" => "DESC",
        "post_status" => "publish",
        "meta_query" => [
            "relation" => "AND",
            [
                "key" => "promotion_landing_page_setting",
                'value' => '1',
                'compare' => '=',
                'type' => 'NUMERIC',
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
        "posts_per_page" => "6",
        "paged" => $paged,
        "order" => "DESC",
        "post_status" => "publish",
        "meta_query" => [
            "relation" => "AND",
            [
                "key" => "promotion_landing_page_setting",
                'value' => '1',
                'compare' => '=',
                'type' => 'NUMERIC',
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
?>
<div class="d-block overflow-hidden">
    <div class="container-fluid py-lg-5 py-4 px-lg-3 px-0">
        <div class="container px-0 px-lg-3">
            <div class="row mx-0">
                <div class="homepage_coupon col-lg-12 px-0 px-0">
                    <h2 class="mb-0 text-center color_secondary">Save on Your Project Today</h2>

                    <div class="coupon_slider position-relative">
                        <div class="swiper px-lg-5 px-4 py-lg-5 pt-5 pb-4 home-coupon-swiper-<?php echo $widget_id ?> ">
                            <div class="swiper-wrapper pb-5">
                                <?php
                                if (have_posts()):
                                    while (have_posts()):
                                        the_post();
                                        $promotion_type = get_post_meta(get_the_ID(), "promotion_type", true);
                                        $noexpiry = get_post_meta(get_the_ID(), "promotion_noexpiry", true);
                                        $date = get_post_meta(get_the_ID(), "promotion_expiry_date1", true);
                                        $open_new_tab = get_post_meta(get_the_ID(), "promotion_open_new_tab", true);
                                        if (strtotime($date) >= strtotime(current_time("m/d/Y")) || $noexpiry == 1) {
                                            $title = get_post_meta(get_the_ID(), "promotion_title1", true);
                                            $color = get_post_meta(get_the_ID(), "promotion_color", true);
                                            $subheading = get_post_meta(get_the_ID(), "promotion_subheading", true);
                                            $heading = get_post_meta(get_the_ID(), "promotion_heading", true);
                                            $more_info = get_post_meta(get_the_ID(), "promotion_more_info", true);
                                            $footer_heading = get_post_meta(get_the_ID(), "promotion_footer_heading", true);
                                            $requestButtonLink = get_post_meta($post->ID, "request_button_link", true);
                                            $requestButtonTitle = get_post_meta($post->ID, "request_button_title", true);
                                            ?>
                                            <div class="swiper-slide coupon_name-box h-auto color_primary_bg coupons-shadow coupons-border-top" style="background-color: <?php echo $color; ?>;">
                                                <div class="pb-0 p-4 px-lg-4 h-100">
                                                    <div class="px-2">
                                                        <div class="row my-auto align-items-center">
                                                            <div class="col-lg-10 col-9 pt-2">
                                                                <span class="d-block text_18 line_height_20 mt-1 sm_text_16 sm_line_height_24 text-uppercase text_xbold coupon-subtitle color_primary"><?php echo $heading; ?></span>
                                                            </div>
                                                            <div class="col-lg-2 col-3 pe-lg-3 pe-0 text-end">
                                                                <img class="d-lg-block d-none" src="<?php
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


                                                        <span class="coupon_subtitle d-block text_30 line_height_35 sm_text_22 sm_line_height_32 text-capitalize pt-lg-4 text_xbold pt-2 coupons-title-var-d"><?php echo $title; ?></span>
                                                        <span class="d-block color_secondary text_17 line_height_22 sm_text_16 sm_line_height_20 mt-3 "><?php echo $subheading; ?></span>
                                                        <span class="d-block mt-lg-3 mt-3 more-info-text text_14 line_height_20"><?php echo $footer_heading; ?></span>


                                                    </div>
                                                </div>
                                                <div class="color_secondary_bg mt-n1 px-4 py-lg-3 py-3 coupons-border-bottom coupons-shadow">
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
                                                            <a data-bs-toggle="<?php echo empty($requestButtonLink) ? "modal" : ""; ?>" data-bs-target="<?php echo empty($requestButtonLink) ? "#landing_request_coupon_form" : ""; ?>" 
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
                                endif;
                                ?>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            <div class="container pt-lg-3 pt-5 max_w_700 p-0">
                <div class="row justify-content-center align-items-center my-auto">
                    <div class="col-md-1 col-2 p-0">
                        <div class="swiper-button-prev promotion_nav_prev-<?php echo $widget_id ?> promotion_nav_prev_d position-relative">
                            <i class="icon-circle-chevron-left2 text_20 line_height_25 transform_lg color_secondary"></i>
                        </div>
                    </div>
                    <div class="col-md-1 col-2 p-0">
                        <div class="swiper-pagination landing-coupon-pagination home-coupon-pagination-<?php echo $widget_id ?>"></div>
                    </div>
                    <div class="col-md-1 col-2 p-0">
                        <div class="swiper-button-next float-end .promotion_nav_next-<?php echo $widget_id ?> position-relative">
                            <i class="icon-circle-chevron-right2 text_20 line_height_25 transform_lg color_secondary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php wp_reset_query(); ?>
<div class="modal fade request_form px-lg-0 px-0 pt-5 pt-md-0 gg" id="landing_request_coupon_form" tabindex="-1" role="dialog" data-bs-backdrop="false" data-bs-keyboard="false" aria-labelledby="requestcoupon_Label" aria-hidden="true">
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
                        ]["landing_page"]["promotion"][
                        "popup_form_heading"
                        ];
                        ?></h3>
                    <div class="my-md-0 mt-lg-4 mt-3 w-lg-260 mx-auto text-start text-lg-center d-flex align-items-center justify-content-center pb-4 px-lg-0 px-4">
                        <i class="icon-shield-check1 text_30 line_height_30 me-2 position-relative color_primary"></i>
                        <span class="font_alt_1 text_bold text_16 line_height_25 sm_text_16  sm_line_height_30 true_black"><?php
                            echo $args[
                            "page_templates"
                            ]["landing_page"]["promotion"][
                            "popup_form_subheading"
                            ];
                            ?></span>
                    </div>
                    <div class="px-lg-5 mx-lg-4 px-4">
                        <?php
                        $form_id = $args["page_templates"]["landing_page"][
                                "promotion"
                                ]["popup_gravity_form_id"];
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
<script>
    jQuery(".promotionC_icon").click(function () {
        var text = jQuery(this).html().trim();
        currentText = jQuery(this).text();

        if (currentText == "More info ") {
            jQuery(this).html(text.replace('More info ', 'Less info '));
            if (jQuery('body').hasClass('elementor-editor-active')) {
                jQuery(this).find('i').toggleClass('icon-plus1 icon-minus1');
            }
        } else {
            jQuery(this).html(text.replace('Less info ', 'More info '));
            if (jQuery('body').hasClass('elementor-editor-active')) {
                jQuery(this).find('i').toggleClass('icon-minus1 icon-plus1');
            }
        }
    });
</script>
<script type="text/javascript">
    jQuery(document).ready(function () {
        var numImage = jQuery('.home-coupon-swiper-<?php echo $widget_id ?> .swiper-slide').length;

        if (numImage <= 2) {
            jQuery(".promotion_nav_next-<?php echo $widget_id ?>").hide();
            jQuery(".promotion_nav_prev-<?php echo $widget_id ?>").hide();
            jQuery('.home-coupon-swiper-<?php echo $widget_id ?> .swiper-wrapper').addClass('justify-content-center ps-lg-3');

        }
        new Swiper(".home-coupon-swiper-<?php echo $widget_id ?>", {
            spaceBetween: 30,
            slidesPerView: 1,
            autoplay: {
                delay: 8000,
                disableOnInteraction: false
            },
            loop: true,
            pagination: {
                el: ".home-coupon-pagination-<?php echo $widget_id ?>",
                clickable: true
            },
            navigation: {
                nextEl: ".promotion_nav_m_next-<?php echo $widget_id ?>",
                prevEl: ".promotion_nav_m_prev-<?php echo $widget_id ?>"
            },
            breakpoints: {
                640: {
                    slidesPerView: 1,
                    spaceBetween: 0,
                },
                768: {
                    slidesPerView: 1,
                    spaceBetween: 0,
                },
                992: {
                    slidesPerGroup: 1,
                    slidesPerView: 2,
                    spaceBetween: 65,
                    navigation: {
                        nextEl: ".promotion_nav_next-<?php echo $widget_id ?>",
                        prevEl: ".promotion_nav_prev-<?php echo $widget_id ?>"
                    },

                }
            }
        });
        var mySwiper = document.querySelector('.home-coupon-swiper-<?php echo $widget_id ?>').swiper
        document.querySelectorAll('.request_service_button').forEach(function (button) {
            button.addEventListener('click', function () {
                if (document.getElementById('request_coupon_form').classList.contains('show')) {
                    mySwiper.autoplay.stop();
                }
            });
        });

        document.querySelector('.coupon-popup-close').addEventListener('click', function () {
            if (!document.getElementById('request_coupon_form').classList.contains('show')) {
                mySwiper.autoplay.start();
            }
        });
        jQuery(".coupon-popup-close").click(function () {

            jQuery(this).closest("#landing_request_coupon_form").find("form .gfield_label").each(function (k, d) {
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
        jQuery(document).on('gform_post_render', function (event, form_id, current_page) {
            var promotiontitleValue = jQuery("#input_11_10").val();
            if (promotiontitleValue != "") {
                setTimeout(function () {
                    console.log(promotiontitleValue)
                    jQuery('.bc-promotion-title').text(promotiontitleValue);
                }, 500);
            }
        });
        setInterval(function () {
            var promotiontitleValue = jQuery(".gform_body form").find('.coupon-name').val();
            jQuery('.bc-promotion-title').text(promotiontitleValue);
        }, 500);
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