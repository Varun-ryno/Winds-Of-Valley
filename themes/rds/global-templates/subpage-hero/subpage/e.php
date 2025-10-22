<?php
//exaple how to set image sizewise
// ['dektop', 'ipad', 'mobile']

$img1x = [
    get_exist_image_url("subpage-hero", "subpage-banner"),
    get_exist_image_url("subpage-hero", "subpage-banner"),
    get_exist_image_url("subpage-hero", "subpage-banner"),
];

$img2x = [
    get_exist_image_url("subpage-hero", "subpage-banner@2x"),
    get_exist_image_url("subpage-hero", "subpage-banner@2x"),
    get_exist_image_url("subpage-hero", "subpage-banner@2x"),
];

$img3x = [
    get_exist_image_url("subpage-hero", "subpage-banner@3x"),
    get_exist_image_url("subpage-hero", "subpage-banner@3x"),
    get_exist_image_url("subpage-hero", "subpage-banner@3x"),
];

$img1x = Implode(",", $img1x);
$img2x = Implode(",", $img2x);
$img3x = Implode(",", $img3x);
$heading = get_post_meta($post->ID, "banner_heading", true);
$subheading = get_post_meta($post->ID, "banner_subheading", true);
$buttontext = get_post_meta($post->ID, "banner_buttontext", true);
$buttonlink = get_post_meta($post->ID, "banner_buttonlink", true);
?>
<?php
echo do_shortcode(
        '[custom-bg-srcset class="subpage_banner" img1x="' .
        $img1x .
        '" img2x="' .
        $img2x .
        '" img3x="' .
        $img3x .
        '" size1x="cover" size2x="cover" size3x="cover"]'
);
?>
<div class="container-fluid subpage_banner py-5">
    <div class="container px-0 py-lg-1">
        <div class="row py-2 py-lg-4 mt-lg-1">
            <div class="col-lg-12 py-3 py-lg-3">
                <?php
                $i = 0;
                $services_prmotion_id = get_post_meta(get_the_ID(), "rds_promotion_id", true);
                global $post;
                if (isset($post)) {
                    $get_slug = $post->post_name;
                    $the_query = new WP_Query([
                        "post_type" => "bc_promotions",
                        "post_status" => "publish",
                        "tax_query" => [[
                        "taxonomy" => "bc_promotion_category",
                        "field" => "slug",
                        "terms" => $get_slug
                            ]]
                    ]);
                    if (empty($the_query->post)) {
                        $get_slug = get_page($post->post_parent)->post_name;
                    }
                }
                if (!empty($services_prmotion_id)) {
                    $get_id = [
                        "post_type" => "bc_promotions",
                        "post_status" => "publish",
                        "p" => $services_prmotion_id
                    ];
                    $loop = new WP_Query($get_id);
                    if ($loop->have_posts()) {
                        while ($loop->have_posts()): $loop->the_post();
                            $noexpiry = get_post_meta(get_the_ID(), "promotion_noexpiry", true);
                            $date = get_post_meta(get_the_ID(), "promotion_expiry_date1", true);
                            $requestButtonTitle = get_post_meta(get_the_ID(), "request_button_title", true);
                            if (strtotime($date) >= strtotime(current_time("m/d/Y")) || $noexpiry == 1) {
                                $i++;
                                ?>
                                <span class="d-block display1 coupon_title"><?php echo get_post_meta(get_the_ID(), "promotion_title1", true); ?></span>
                                <span class="d-block display2 coupon_subtitle"><?php echo get_post_meta(get_the_ID(), "promotion_heading", true); ?></span>
                                <span class="d-block display2 coupon_subtitle2"><?php echo get_post_meta(get_the_ID(), "promotion_subheading", true); ?></span>
                                <a data-bs-toggle="<?php echo empty($requestButtonLink) ? "modal" : ""; ?>" data-bs-target="<?php echo empty($requestButtonLink) ? "#request_coupon_form" : ""; ?>" 
                                <?php echo empty($requestButtonLink) ? 'onclick="couponButtonClick(this);"' : 'href="' . $requestButtonLink . '"'; ?>
                                <?php echo empty($requestButtonTitle) ? 'aria-label="Request Service"' : 'aria-label="' . $requestButtonTitle . '"'; ?>
                                   class="btn btn-secondary mw-180 mh-56 reedem-btn request_service_button true_white cursor-pointer"
                                   <?php echo $open_new_tab == 1 ? 'target="_blank"' : ""; ?>>
                                       <?php
                                       echo empty($requestButtonTitle) ? "Request Service" : $requestButtonTitle;
                                       ?> 
                                </a>   
                                <?php
                            }
                        endwhile;
                        wp_reset_postdata();
                    }
                }
                if ($i == 0) {
                    $get_id = [
                        "post_type" => "bc_promotions",
                        "post_status" => "publish",
                        "orderby" => "modified"
                    ];
                    $loop = new WP_Query($get_id);
                    while ($loop->have_posts()): $loop->the_post();
                        $terms = wp_get_post_terms($loop->post->ID, ["bc_promotion_category"]);
                        foreach ($terms as $term):
                            $noexpiry = get_post_meta(get_the_ID(), "promotion_noexpiry", true);
                            $date = get_post_meta(get_the_ID(), "promotion_expiry_date1", true);
                            $requestButtonTitle = get_post_meta(get_the_ID(), "request_button_title", true);
                            if ($get_slug == $term->slug && $i == 0 && get_post_meta(get_the_ID(), "promotion_show_banner_setting", true) == true && (strtotime($date) >= strtotime(current_time("m/d/Y")) || $noexpiry == 1)) {
                                ?>
                                <span class="d-block display1 coupon_title"><?php echo get_post_meta(get_the_ID(), "promotion_title1", true); ?></span>
                                <span class="d-block display2 coupon_subtitle"><?php echo get_post_meta(get_the_ID(), "promotion_heading", true); ?></span>
                                <span class="d-block display2 coupon_subtitle2"><?php echo get_post_meta(get_the_ID(), "promotion_subheading", true); ?></span>
                                <a data-bs-toggle="<?php echo empty($requestButtonLink) ? "modal" : ""; ?>" data-bs-target="<?php echo empty($requestButtonLink) ? "#request_coupon_form" : ""; ?>" 
                                <?php echo empty($requestButtonLink) ? 'onclick="couponButtonClick(this);"' : 'href="' . $requestButtonLink . '"'; ?>
                                <?php echo empty($requestButtonTitle) ? 'aria-label="Request Service"' : 'aria-label="' . $requestButtonTitle . '"'; ?>
                                   class="btn btn-secondary mw-180 mh-56 reedem-btn request_service_button true_white cursor-pointer"
                                   <?php echo $open_new_tab == 1 ? 'target="_blank"' : ""; ?>>
                                       <?php
                                       echo empty($requestButtonTitle) ? "Request Service" : $requestButtonTitle;
                                       ?> 
                                </a>    
                                <?php
                                $i++;
                            }
                        endforeach;
                    endwhile;
                    wp_reset_postdata();
                }
                if ($i == 0) {
                    ?>
                    <span class="d-block display1"><?php echo $args["page_templates"]["subpage"]["banner"]["heading"]; ?></span>
                    <span class="d-block display2"><?php echo $args["page_templates"]["subpage"]["banner"]["subheading"]; ?></span>
                    <?php if (!empty($args["page_templates"]["subpage"]["banner"]["button_text"])) { ?>
                        <a href="<?php echo get_home_url() . $args["page_templates"]["subpage"]["banner"]["button_link"]; ?>" class="btn btn-secondary min_w_250 min_h_56 mt-3" style="border: 2px solid #FF4433 !important"><?php echo $args["page_templates"]["subpage"]["banner"]["button_text"]; ?> </a>
                    <?php } ?>
                <?php } ?>
            </div>
        </div>
    </div>
</div>