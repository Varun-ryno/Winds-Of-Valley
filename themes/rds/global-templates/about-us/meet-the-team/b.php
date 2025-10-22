    <div class="d-block order-13 order-lg-13">
        <div class="container-fluid py-5 py-lg-5">
            <div class="container">
                <h3 class="pb-4"><?php echo $args["page_templates"][
                	"about_us_page"
                ]["meet_the_team"]["heading"]; ?></h3>
                <div class="row">
                    <?php
                    $team_args = [
                    	"post_type" => "bc_teams",
                    	"posts_per_page" => 3,
                    	"order" => "DESC",
                    	"post_status" => "publish",
                    ];
                    $query = new WP_Query($team_args);
                    if ($query->have_posts()):
                    	while ($query->have_posts()):

                    		$query->the_post();
                    		$image_full = get_the_post_thumbnail_url(
                    			get_the_ID(),
                    			"full"
                    		);
                    		if (empty($image_full)) {
                    			$image_full = get_site_url(
                    				null,
                    				"/wp-content/themes/rds-child/img/meet-the-team/team_placeholder.png"
                    			);
                    		}
                    		?>
                            <div class="col-lg-4 team_card [ is-collapsed ] border-0 mb-4">
                                <div class="card__inner [ js-expander ]">
                                    <div class="team_img"><img src="<?php echo $image_full; ?>" class="img-fluid w-100" alt="team image" width="350" height="220"></div>
                                    <div class="row pt-3 text-start">
                                        <div class="col-12">
                                            <h5 class="mb-0 d-inline-block"><?php the_title(); ?></h5>
                                            <a href="#" class="d-inline-block btn btn-secondary bio-btn text-uppercase float-end" style="border: 2px solid #FF4433 !important;">Bio</a>
                                            <span class="text_bold d-block"><?php echo get_post_meta(
                                                get_the_ID(),
                                                "team_position",
                                                true
                                            ); ?></span>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <?php
                    	endwhile;
                    	wp_reset_postdata();
                    endif;
                    ?> 
                </div>
            </div>
        </div>
    </div>