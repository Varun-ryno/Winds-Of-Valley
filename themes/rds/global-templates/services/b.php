<div class="container-fluid services-b-bg py-5">
    <div class="container py-lg-4 my-lg-2">
        <?php if (!empty($args['globals']['services']['heading'])) { ?>
            <div class="row">
                <div class="col-lg-12 text-center">
                    <span class="d-block text_36 sm_text_30 sm_line_height_40 line_height_41 text-capitalize color_secondary text_bold sm_text_xbold"><?php echo $args['globals']['services']['heading']; ?></span>
                </div>
            </div>
        <?php } ?>
        <div class="swiper rds_services_swiper_b py-5 px-lg-4">
            <div class="abc swiper-wrapper "> 
                <?php
                $servicesItems = $args['globals']['services']['items'];
                $count = count($servicesItems);
                $titleLengths = [];
                foreach ($servicesItems as $item) {
                        // Check if the 'title' key exists in the current array element
                    if (isset($item['title'])) {
                        $title = $item['title'];
                        $titleLengths[] = strlen($title);
                    }
                }
                $maxValue = max($titleLengths);
                $class = "min_h-360";
                if ($maxValue < 21) {
                    $class = 'min_h-360';
                } elseif ($maxValue >= 21 && $maxValue < 42) {
                    $class = 'min_h-360';
                } elseif ($maxValue >= 42) {
                    $class = 'min_h-360';
                }
                foreach ($servicesItems as $value) {
                    $item_description = $value['description'];
                    echo '<div class="swiper-slide white-bg true_white_bg border-rounded-10 services-b-shadow min_h-360  ' .
                    $args['globals']['services']['top_border_class'] ." ".$class .'">
                    <a href="' .$value['link'] .'" class="d-block no_hover_underline px-lg-2 h-100 service_block opacity-hover-1">
                    <div class="d-flex d-lg-block align-items-center py-lg-1 px-lg-0 px-4 py-3">
                    <div class="row py-lg-3 py-4">
                    <div class="col-8">
                    <span class="d-block color_secondary--imp pe-5 h5">' .$value['title'] .'</span>
                    </div>
                    <div class="col-4 text-end mt-2">
                    <i class="' .
                    $value['icon'] .
                    ' color_primary text_50 line_height_50"></i>
                    </div>
                    <div class="col-12 pt-1">
                    <p class="mb-0">'.$item_description.'</p>
                    </div> 

                    </div>
                    </div>
                    </a>
                    </div>';
                }
                ?> 
            </div>

        </div>
        <div class="container max_w_650">
            <div class="row justify-content-center align-items-center my-auto">
                <div class="col-md-1 col-2 p-0">
                    <div class="swiper-button-prev swiper_button_prev_services_b color_secondary position-relative">
                        <i class="icon-circle-chevron-left2 text_20 line_height_25 transform_lg color_secondary"></i>
                    </div>
                </div>
                <div class="col-md-1 col-2 p-0">
                    <?php if ($count > 3) { ?>
                        <div class="swiper-pagination swiper_pagination_service_b"></div>
                    <?php } ?>
                </div>
                <div class="col-md-1 col-2 p-0">
                    <div class="swiper-button-next swiper_button_next_services_b color_secondary position-relative float-end">
                        <i class="icon-circle-chevron-right2 text_20 line_height_25 transform_lg color_secondary"></i>
                    </div> 
                </div>
            </div>
        </div>
    </div>
    
</div>


<script>
    var numImage1 = jQuery('.abc .col-lg').length;
    if (numImage1 <= 3) {
        jQuery('.abc .row').addClass('justify-content-center');
    }
    jQuery(document).ready(function () {
        var CountSlider = "<?php echo $count; ?>";
        var loop = true;
        if (CountSlider > 4) {
            loop = true;
        }
        if (CountSlider < 4) {
            jQuery(".abc.swiper-wrapper").addClass("justify-content-center");
        }
        var swiper = new Swiper('.rds_services_swiper_b', {
            loop: loop,
            noSwiping: true,
            allowSlidePrev: true,
            allowSlideNext: true,
            autoplay: {enabled: true},
            navigation: {
                nextEl: ".swiper_button_next_services_b",
                prevEl: ".swiper_button_prev_services_b",
            },
            pagination: {
                el: ".swiper_pagination_service_b",
                clickable: true,

            },
            breakpoints: {
                640: {
                    slidesPerView: 1,
                    spaceBetween: 0,
                    noSwiping: true,
                    allowSlidePrev: true,
                    allowSlideNext: true,
                    autoplay: {
                        enabled: true,
                        delay: 8000
                    },
                },
                768: {
                    slidesPerView: 1,
                    spaceBetween: 0,
                    noSwiping: true,
                    allowSlidePrev: true,
                    allowSlideNext: true,
                    autoplay: {
                        enabled: true,
                        delay: 8000
                    },
                },
                992: {
                    slidesPerView: 3,
                    spaceBetween: 30,
                    noSwiping: true,
                    allowSlidePrev: true,
                    allowSlideNext: true,
                    autoplay: {
                        enabled: true,
                        delay: 8000
                    },
                } 
            }
        });

    });
</script>