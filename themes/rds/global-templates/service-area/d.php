<div class="d-block">
  <?php
//exaple how to set image sizewise
// ['dektop', 'ipad', 'mobile']

$img1x = [
    get_exist_image_url("service-area", "service-area-bg"),
    get_exist_image_url("service-area", "service-area-bg"),
    get_exist_image_url("service-area", "m-service-area-bg"),
];
$img2x = [
    get_exist_image_url("service-area", "service-area-bg@2x"),
    get_exist_image_url("service-area", "service-area-bg@2x"),
    get_exist_image_url("service-area", "m-service-area-bg@2x"),
];
$img3x = [
    get_exist_image_url("service-area", "service-area-bg@3x"),
    get_exist_image_url("service-area", "service-area-bg@3x"),
    get_exist_image_url("service-area", "m-service-area-bg@3x"),
];
$img1x = Implode(",", $img1x);
$img2x = Implode(",", $img2x);
$img3x = Implode(",", $img3x);

?>
<?php
echo do_shortcode(
        '[custom-bg-srcset class="service-area" img1x="' .
        $img1x .
        '" img2x="' .
        $img2x .
        '" img3x="' .
        $img3x .
        '" size1x="cover" size2x="cover" size3x="cover"]'
);
?> 
   
    <div class="container-fluid proudly_serving_area service-area py-5 mh-sm-680">
        <div class="container py-lg-4 my-lg-2 px-lg-3 px-0">
            <div class="row align-item-lg-center py-lg-2">
                <div class="col-lg-6 text-start text-sm-start pe-sm-0">
                    <div class="d-block pe-xl-4 me-xl-5 max_sm_318 mx-sm-0 mx-auto">
                        <?php
                        $heading = $args['globals']['service_area']['heading'];
                        if ($heading != strip_tags($heading)) {
                            // is HTML
                            ?>
                             <span class="text_32 line_height_40 sm_text_28 sm_line_height_38 pt-sm-0 pt-4 mb-sm-3 mb-0 color_secondary text_xbold me-lg-4 me-4"><?php echo $heading; ?> </span><?php } else {// not HTML
                            ?>
                            <span class="d-block h2 pt-sm-0 pt-4 mb-sm-3 mb-0 text_xbold me-lg-4 me-4"><?php echo $heading; ?> </span><?php }
                        ?>
                        <?php
                        $subheading = $args['globals']['service_area']['subheading'];
                        if ($subheading != strip_tags($subheading)) {
                            // is HTML
                            ?>
                            <div class="border-bottom-tertiary h4-alt mb-2 d-none"><?php echo $subheading; ?> </div><?php } else {// not HTML
                            ?>
                            <h4 class="border-bottom-tertiary h4-alt pb-2 d-none"><?php echo $subheading; ?></h4>
                            <?php
                        }

                        $description_html_allowed = $args['globals']['service_area']['description_html_allowed'];
                        if ($description_html_allowed != strip_tags($description_html_allowed)) {
                            // is HTML
                            ?>
                            <span class="color_secondary d-block mb-3 mb-lg-4"><?php echo $description_html_allowed; ?> </span><?php } else {// not HTML
                            ?>
                            <span class="color_secondary d-block mb-3 mb-lg-4"><?php echo $description_html_allowed; ?></span>
                        <?php }
                        ?>

                        <div class="">
                            <a href="<?php echo $args['globals']['service_area']['button_link']; ?>" class="btn btn-primary min_w_250 min_h_56" ><?php echo $args['globals']['service_area']['button_text']; ?> </i>
                            </a>
                        </div>
                    </div>
                </div>
                <?php
                $locations_description = $args['globals']['service_area']['locations_description'];
                if (!empty($locations_description)) {
                    $locations_heading = $args['globals']['service_area']['locations_heading'];
                    ?>
                    <div class="col-lg-6 mt-lg-0 mt-4">
                        <div class="true_white_bg p-4 city-list-bg">
                            <div class="px-lg-2 py-lg-3">
                                <?php echo!empty($locations_heading) ? ' <span class="d-block mb-2 h5 ">' . $locations_heading . '</span>' : ""; ?>
                                <div class="d-block w-100 color_primary_bg mb-4" style="padding-top: 0.13rem;"></div>
                                <?php echo $locations_description; ?>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
</div> 