<?php
$get_alt_text = RDS_ALT_DATA;
$footer_logo_alt = "";
if (is_array($get_alt_text)) {
    foreach ($get_alt_text as $value) {
        if (in_array("careers-banner.webp", $value)) {
            $career_banner_alt = 'alt="' . $value[3] . '"';
        }

        if (in_array("m-careers-banner.webp", $value)) {
            $career_mobile_banner_alt = 'alt="' . $value[3] . '"';
        }
    }
}
?> 
<!-- carrer banner starts -->
<div class="container-fluid px-0 py-lg-5 color_quaternary_bg pb-4">
        <div class="row mx-lg-0 mx-0 py-4 pe-lg-0 pe-3 me-lg-0 me-1 my-2">
            <div class="col-lg-7 ps-lg-0 px-0 pe-lg-3 mt-lg-0 mt-2  pb-lg-0 pb-3 mb-lg-0 mb-1">
                <div class="mh-lg-502 rounded-30 shadow-md-alt overflow-hidden">
                    <img src="<?php echo get_exist_image_url("careers", "careers-banner"); ?>" srcset="<?php echo get_exist_image_url("careers", "careers-banner"); ?> 1x, <?php echo get_exist_image_url(
     "careers",
     "careers-banner@2x"
 ); ?> 2x, <?php echo get_exist_image_url("careers", "careers-banner@3x"); ?> 3x" width="1075" height="502" <?php echo $career_banner_alt; ?> class="img-fluid mh-lg-502 mw-lg-100 object-fit d-lg-block d-none">
                    <img src="<?php echo get_exist_image_url("careers", "m-careers-banner"); ?>" srcset="<?php echo get_exist_image_url("careers", "m-careers-banner"); ?> 1x, <?php echo get_exist_image_url(
     "careers",
     "m-careers-banner@2x"
 ); ?> 2x, <?php echo get_exist_image_url("careers", "m-careers-banner@2x"); ?> 3x"  width="1075" height="502" <?php echo $career_mobile_banner_alt; ?> class="img-fluid mh-lg-502 mw-lg-100 object-fit d-lg-none d-block">
                </div>
            </div>
            <div class="col-lg-5 pt-lg-0 pt-sm-4 pt-3 pb-3 position-relative carrer_banner_content">
                <div class="mw-lg-445 pt-lg-5 pt-4">
                    <span class="text_40 line_height_50 text_xbold true_black d-block pt-lg-5 mb-3"><?php the_title(); ?></span>
                    <p> 
                                 <?php
                                 $content = $args["page_templates"]["career_page"]["banner"]["content"];
                                 $charLimit = 464;
                                 if (strlen(strip_tags($content)) > $charLimit) {
                                     $trimmedContent = substr(strip_tags($content), 0, $charLimit);
                                     echo $trimmedContent . "...";
                                 } else {
                                     echo $content;
                                 }
                                 ?>
                    </p>
                    <div class="mb-lg-4">
                        <?php if (!empty($args["page_templates"]["career_page"]["banner"]["button_text"])) { ?>
                        <button onclick="scrollSmoothTo('open_position')" class="btn btn-primary min_w_250 min_h_56 min_h_sm_56"><?php echo $args["page_templates"]["career_page"]["banner"]["button_text"]; ?> <i class="icon-chevron-right1 ms-2"></i> </button>
                    <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- carrer banner ends -->

    <script>
        function scrollSmoothTo(elementId) {
            var offset = <?php echo wp_is_mobile() ? 80 : 220; ?>;

            jQuery("html, body").animate({
            scrollTop: jQuery('#open_position').offset().top - offset
            }, 500);

            }
            //Job Application js
            function viewPostionButtonClick(attr) {
            var jobTitle = jQuery(attr).siblings('.position_title').text();
            console.log(jobTitle);
            jQuery(".job-title").find('input:text').val(jobTitle);
        }
    </script> 