<?php
$get_alt_text = rds_alt_text();
$alt1 = "";
$alt2 = "";
$alt3 = "";
$alt4 = "";
$alt5 = "";
$alt6 = "";

if (is_array($get_alt_text)) {
    foreach ($get_alt_text as $value) {
        if (in_array("affiliate-logo-1-gray.webp", $value)) {
            $alt1 = 'alt="' . $value[3] . '"';
        }
        if (in_array("affiliate-logo-2-gray.webp", $value)) {
            $alt2 = 'alt="' . $value[3] . '"';
        }
        if (in_array("affiliate-logo-3-gray.webp", $value)) {
            $alt3 = 'alt="' . $value[3] . '"';
        }
        if (in_array("affiliate-logo-4-gray.webp", $value)) {
            $alt4 = 'alt="' . $value[3] . '"';
        }
        if (in_array("affiliate-logo-5-gray.webp", $value)) {
            $alt5 = 'alt="' . $value[3] . '"';
        }
        if (in_array("affiliate-logo-6-gray.webp", $value)) {
            $alt6 = 'alt="' . $value[3] . '"';
        }
    }
}
?>
<div class="d-block">
    <div class="container-fluid text-center py-5 my-lg-4">
        <div class="container px-lg-3 px-0 py-lg-1 my-lg-1">
            <div class="col-lg-12 text-center">
                <span class="d-block h2 mb-0"><?php echo $args['globals']['affiliation']['title']; ?></span>
            </div>
            <div class="row align-items-center justify-content-center position-relative">
                <div class="col-sm-12 col-lg-11 px-lg-4 px-4 mx-auto ">
                    <div class="swiper affiliation-swiper-d py-4 my-lg-3">
                        <div class="swiper-wrapper align-items-center">
                            <?php
                            $Count = $args['globals']['affiliation']['count'];
                            $i = 1;

                            $media_dir = get_stylesheet_directory_uri() . '/img/affiliation/';
                            while ($Count >= $i) {
                                $alt = "alt" . $i;
                                $logo = get_exist_image_url("affiliation", "affiliation-" . $i . "");
                                $logo2x = get_exist_image_url("affiliation", "affiliation-" . $i . "@2x");
                                $logo3x = get_exist_image_url("affiliation", "affiliation-" . $i . "@3x");
                                $alt = $$alt;
                                ?>

                                <div class="swiper-slide text-center h-auto">
                                    <img src="<?php echo $logo; ?>" class="img-fluid" width="160" height="160"  srcset="<?php echo $logo; ?> 1x, <?php echo $logo2x; ?> 2x, <?php echo $logo3x; ?> 3x," />
                                </div>
                                <?php
                                $i++;
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container max_w_650">
            <div class="row justify-content-center align-items-center my-auto">
                <div class="col-md-1 col-2 p-0">
                    <div class="swiper-button-prev position-relative affiliation_prev_d color_secondary position-relative">
                        <i class="icon-circle-chevron-left2 text_20 line_height_25 transform_lg color_secondary"></i>
                    </div>
                </div>
                <div class="col-md-2 col-3 p-0">
                    <div class="swiper-pagination swiper-pagination-affiliation-d "></div>
                </div>
                <div class="col-md-1 col-2 p-0">
                    <div class="swiper-button-next float-end position-relative affiliation_next_d color_secondary">
                        <i class="icon-circle-chevron-right2 text_20 line_height_25 transform_lg color_secondary"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
    jQuery(document).ready(function () {
        var variation = "<?php echo $args['globals']['affiliation']['variation'] ?>";
        var count = "<?php echo $args['globals']['affiliation']['count'] ?>";
        var slidesPerView = {a: 4, b: 5, c: 6, d: 5};
        if (count <= slidesPerView[variation]) {
            slidesPerView[variation] = count;
        }
        const wrapper = document.querySelector('.affiliation-swiper-d .swiper-wrapper');
        const slides = wrapper.querySelectorAll('.swiper-slide');
        perGroup = 1;
        if (slides.length <= count) {
            slides.forEach(slide => {
                clone = slide.cloneNode(true);
                wrapper.appendChild(clone);
            });
            perGroup = 2;
        }
        var affiliactionSlider = new Swiper(".affiliation-swiper-d", {
            spaceBetween: 30,
            slidesPerView: 1,
            slidesPerGroup: perGroup,
            loop: true,
            navigation: {
                nextEl: ".affiliation_next_d",
                prevEl: ".affiliation_prev_d"
            },
            pagination: {
                el: ".swiper-pagination-affiliation-d",
                clickable: true,

            },
            breakpoints: {
                767: {
                    slidesPerView: 1,
                    spaceBetween: 15,
                    autoplay: {
                        enabled: true,
                        delay: 5000
                    }
                },
                992: {
                    slidesPerView: slidesPerView[variation],
                    spaceBetween: 60
                },
            },
        });
    })
</script>