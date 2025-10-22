<?php
if ($args["page_templates"]["career_page"]["position"]["wp_job_board"] == true) { ?>
    <div class="container-fluid" id="open_position">
        <div class="container pb-5">
            <div  class="row">
                <div class="col-lg-12">
                    <h4 class="mb-0 pb-4"><?php echo $args["page_templates"]["career_page"]["position"]["heading"]; ?></h4>
                    <?php echo do_shortcode("[wpjb_jobs_list]"); ?>
                </div>
            </div>
        </div>
    </div>
<?php } else { 
    $team_args = [
        "post_type" => "bc_position",
        "posts_per_page" => -1,
        "order" => "DESC",
        "post_status" => "publish",
    ];
    $query = new WP_Query($team_args);
    
    ?>
    <div class="container-fluid py-5" id="open_position">
        <div class="container py-lg-4">
            <div  class="row my-lg-2">
                <div class="col-lg-12 p-0">
                    <h4 class="mb-0 pb-4 color_secondary"><?php echo $args["page_templates"]["career_page"]["position"]["heading"]; ?></h4>
                </div>

                <div id="career_services_swiper" class="swiper swiper-container pb-5">
                    <div class="abc swiper-wrapper overflow-visible" style="justify-content:left!important;"> 
                    
                        <?php if ($query->have_posts()):
                            while ($query->have_posts()):
                                $query->the_post(); ?>
                            <div class="swiper-slide mb-lg-0 mb-4">
                                <div class="color_secondary_bg rounded-10 p-4">
                                    <div class="p-2">
                                        <h5 class="position_title true_white"><?php the_title(); ?></h5>
                                    <p class="text_bold true_white"><?php echo get_post_meta(get_the_ID(), "team_position", true); ?></p>
                                    <p class="h-auto p-alt"><?php if (get_post_meta(get_the_ID(), "team_custom_content", true)) {
                                        echo wp_trim_words(get_post_meta(get_the_ID(), "team_custom_content", true), 25, "...");
                                    } else {
                                        echo wp_trim_words(get_the_content(), 25, "...");
                                    } ?></p>
                                    <a href="<?php the_permalink(); ?>" class="btn btn-primary min_h_56 min_h_sm_56 min_w_167">
                                        View position 
                                    </a>
                                    </div>
                                </div>
                            </div>
                            <?php
                            endwhile;
                            wp_reset_query();
                        endif; ?>
                        
                    </div>
                    <div class="swiper-pagination   swiper-pagination-service "></div>
                </div>
            </div>
        </div>
    </div>
<?php } ?>

    <script>
    // Job Application js
    function viewPostionButtonClick(attr) {
        var jobTitle = jQuery(attr).siblings('.position_title').text();
        console.log(jobTitle);
        jQuery(".job-title").find('input:text').val(jobTitle);
    }

    jQuery(document).ready(function () {
        <?php if (isset($query) && $query): ?>
            var CountSlider = "<?php echo $query->found_posts; ?>";
            var loop = false;
            if (CountSlider > 3) {
                loop = true;
            }
            if (CountSlider < 3) {
                jQuery(".abc.swiper-wrapper").addClass("justify-content-center");
            }
        <?php else: ?>
            var CountSlider = 0; // Or any default value you want
        <?php endif; ?>

        var swiper = new Swiper("#career_services_swiper", {
            slidesPerView: 1,
            spaceBetween: 10,
            autoplay: {
                enabled: true,
                delay: 8000,
            },
            noSwiping: true,
            pagination: {
                el: ".swiper-pagination-service",
                clickable: true,
            },
            breakpoints: {
                640: {
                    slidesPerView: 2,
                    spaceBetween: 20,
                    autoplay: {
                        enabled: true,
                        delay: 8000,
                    },
                    noSwiping: true,
                },
                768: {
                    slidesPerView: 2,
                    spaceBetween: 30,
                    autoplay: {
                        enabled: true,
                        delay: 8000,
                    },
                    noSwiping: true,
                },
                1024: {
                    slidesPerView: 3,
                    spaceBetween: 30,
                    autoplay: {
                        enabled: true,
                        delay: 8000,
                    },
                    noSwiping: true,
                },
            },
        });
    });
</script>
