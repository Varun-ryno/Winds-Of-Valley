<?php
$get_alt_text = RDS_ALT_DATA;
$alt_texts = [];

// Check if $get_alt_text is an array before iterating
if (is_array($get_alt_text)) {
    foreach ($get_alt_text as $value) {
        if (isset($value[0]) && isset($value[3])) {
            $image_filename = $value[0];
            $alt_texts[$image_filename] = 'alt="' . $value[3] . '"';
        }
    }
}

?>
<div class="container-fluid pb-lg-0 mb-lg-5 pt-5">
    <div class="row pb-lg-1">
        <div class="col-lg-12 text-center">
            <h4 class="mb-4 pb-2">Our Culture</h4>
            <div class="row">
                <?php for ($i = 1; $i <= 13; $i++) {
                    $alt_text = isset($alt_texts["careers-gallery-" . $i . ".webp"]) ? $alt_texts["careers-gallery-" . $i . ".webp"] : '';

                    $image_url = get_exist_image_url("careers", "careers-gallery-" . $i . "");
                    $image_url2x = get_exist_image_url("careers", "careers-gallery-" . $i . "@2x");
                    $image_url3x = get_exist_image_url("careers", "careers-gallery-" . $i . "@3x");
                ?>
                    <div class="col-lg-4 col-md-6 mb-32">
                        <img height="350" width="350" src="<?php echo $image_url; ?>" <?php echo $alt_text; ?> class="img-fluid w-350 h-350" srcset="<?php echo $image_url; ?> 1x, <?php echo $image_url2x; ?> 2x, <?php echo $image_url3x; ?> 3x">
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
</div>
