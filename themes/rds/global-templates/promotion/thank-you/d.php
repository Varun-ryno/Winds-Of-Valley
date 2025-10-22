<?php
if (function_exists("get_promotion_query")) {
    $query = get_promotion_query(1);
    if ($query->have_posts()) {
        while ($query->have_posts()):
            $query->the_post();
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

                <div class="col-lg-6 px-0 px-lg-3 coupon_name-box ">
                    <div class="coupons-shadow coupons-border-top p-4 px-lg-4 h-100">
                        <div class="px-2">
                            <div class="row my-auto align-items-center">
                                <div class="col-lg-10 col-9">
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
                                <a data-bs-toggle="<?php echo empty($requestButtonLink) ? "modal" : ""; ?>" data-bs-target="<?php echo empty($requestButtonLink) ? "#thank_you_request_coupon_form" : ""; ?>" 
                                <?php
                                echo empty(
                                        $requestButtonLink
                                ) ? 'onclick="couponButtonClickCvar(this);"' : 'href="' .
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
    }
}
?> 