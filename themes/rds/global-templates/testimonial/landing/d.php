<?php 
$widget_id = 32453;
$category_name = $args['category_taxonomy'];
if (empty($category_name) || in_array('all', $category_name)) {
    $testimonial = array(
        'post_type'      => 'bc_testimonials',
        'posts_per_page' => 5,
        'order'          => 'DESC',
        'meta_query'     => array(
            array(
                'key'     => 'testimonial_landing_page',
                'value'   => '1', 
                'compare' => '=',
                'type'    => 'NUMERIC',
            ),
        ),
        'post_status'    => 'publish',
        
    );
} else {
    $testimonial = array(
        'post_type'      => 'bc_testimonials',
        'posts_per_page' => 5,
        'order'          => 'DESC',
        'meta_query'     => array(
            array(
                'key'     => 'testimonial_landing_page',
                'value'   => '1', 
                'compare' => '=',
                'type'    => 'NUMERIC',
            ),
        ),
        'post_status'    => 'publish',
        'tax_query' => [
            'relation' => 'OR', 
            [
                'taxonomy' => 'bc_testimonial_category',
                'field'    => 'name',
                'terms' => $category_name,
                'operator' => 'IN', 
            ],
        ],
    );
}

// $testimonial = array('post_type' => 'bc_testimonials', 'posts_per_page' => 5, 'order' => 'DESC', 'post_status' => 'publish');
$query = new WP_Query($testimonial);
if ($query->have_posts()) {

	?>
            <!-- use this order class order-7 order-lg-7-->
           <div class="d-block px-0 overflow-hidden">
        <div class="container-fluid py-5 px-lg-3 px-3">
            <div class="container px-0 py-lg-4 my-lg-2 position-relative">
                <div class="row">
                    <div class="col-lg-12 px-0 px-lg-3">
                        <h5 class="d-none"><?php
                            echo $args[
                            "globals"
                            ]["testimonial"]["heading"];
                            ?></h5>
                        <span class="text-center h2 text-center d-block px-lg-5 mx-lg-4 mx-5 mb-lg-3 mb-1"><?php
                    echo $args[
                        "globals"
                    ]["testimonial"]["subheading"];
                ?></span>
                        <div class="row">
                            <div class="col-lg-12 mx-auto pt-2 position-relative">
                                <div class="px-lg-2 mx-lg-1 mx-2">
                                    <div class="swiper review-swiper-d-<?php echo $widget_id ?> pt-3 pb-5 px-lg-5 testimonials-elementor-widget-slider-d ">
                                        <div class="swiper-wrapper align-items-center">
                                            <?php
                                            while (
                                            $query->have_posts()
                                            ):

                                                $query->the_post();
                                                $name = get_post_meta(
                                                        get_the_ID(),
                                                        "testimonial_name",
                                                        true
                                                );
                                                $city = get_post_meta(
                                                        get_the_id(),
                                                        "testimonial_city",
                                                        true
                                                );
                                                $state = get_post_meta(
                                                        get_the_id(),
                                                        "testimonial_state",
                                                        true
                                                );
                                                $message = get_post_meta(
                                                        get_the_ID(),
                                                        "testimonial_message",
                                                        true
                                                );
                                                ?>
                                                <div class="swiper-slide shadow position-relative review-card-border min_h_378 bg-white py-5 px-4">
                                                    <div class="slide-icon align-items-center justify-content-center mx-lg-2 mt-lg-4 pt-lg-2">
                                                        <i class="icon-star1 sm_text_15 sm_line_height_15 text_22 line_height_22 stars_color mx-1"></i>
                                                        <i class="icon-star1 sm_text_15 sm_line_height_15 text_22 line_height_22 stars_color mx-1"></i>
                                                        <i class="icon-star1 sm_text_15 sm_line_height_15 text_22 line_height_22 stars_color mx-1"></i>
                                                        <i class="icon-star1 sm_text_15 sm_line_height_15 text_22 line_height_22 stars_color mx-1"></i>
                                                        <i class="icon-star1 sm_text_15 sm_line_height_15 text_22 line_height_22 stars_color mx-1"></i>
                                                    </div>
                                                    <p class="mb-0 mx-lg-3 text_17 line_height_28 color_secondary">
                                                        <?php
                                                        $my_content = wp_strip_all_tags(
                                                                $message
                                                        );
                                                        echo wp_trim_words(
                                                                $my_content,
                                                                56
                                                        );
                                                        ?>
                                                    </p>
                                                    <span class="d-block mt-3 mx-lg-3 text_16 line_height_30 color_secondary text_xbold"><?php echo $name; ?></span>
                                                </div>
                                            <?php endwhile;
                                            ?>  
                                        </div>
                                    </div>
                                </div>
                                
                            </div>
                        </div>

                         <div class="container max_w_700">
                    <div class="row justify-content-center align-items-center my-auto">
                        <div class="col-md-1 col-2 p-0">
                            <div class="swiper-button-prev review_prev_d position-relative">
                                <i class="icon-circle-chevron-left2 text_20 line_height_25 transform_lg color_secondary"></i>
                            </div>
                        </div>
                        <div class="col-md-1 col-2 p-0">
                            <div class="swiper-pagination swiper-landing-pagination-review-d review-pagination-d-<?php echo $widget_id ?>"></div>
                        </div>
                        <div class="col-md-1 col-2 p-0">
                            <div class="swiper-button-next float-end review_next_d position-relative">
                                <i class="icon-circle-chevron-right2 text_20 line_height_25 transform_lg color_secondary"></i>
                            </div>
                        </div>
                    </div>
                </div>

                        <div class="text-center pt-4 pb-lg-0 pb-4 mb-3 mb-lg-0">
                            <?php
                            if (!empty($args["globals"]["testimonial"]["button_text"])):
                                ?>
                                <a href="<?php echo $args["globals"]["testimonial"]["button_link"];
                                ?>" class="btn btn-primary" target="<?php
                                   echo isset(
                                           $args["globals"]["testimonial"]["is_external"]
                                   ) ? $args["globals"]["testimonial"]["is_external"] : false;
                                   ?>"><?php
                                       echo $args["globals"]["testimonial"][
                                       "button_text"
                                       ];
                                       ?></a> <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script type="text/javascript">
        jQuery(document).ready(function () {
            var swiper = new Swiper(".review-swiper-d-<?php echo $widget_id ?>", {
                loop: true,
                pagination: {
                    el: ".review-pagination-d-<?php echo $widget_id ?>",
                    clickable: true
                },
                navigation: {
                    nextEl: ".review_next_d",
                    prevEl: ".review_prev_d"
                },
                breakpoints: {
                    767: {
                        slidesPerView: 1,
                        spaceBetween: 15,
                        noSwiping: true,
                        allowSlidePrev: true,
                        allowSlideNext: true,
                        autoplay: {
                            enabled: true,
                            delay: 5000
                        },
                    },
                    992: {
                        slidesPerView: 2,
                        spaceBetween: 60,
                        noSwiping: true,
                        allowSlidePrev: true,
                        allowSlideNext: true,
                        autoplay: {
                            enabled: true,
                            delay: 5000
                        },
                    },
                },
            });
        })
    </script>
    <?php
}
