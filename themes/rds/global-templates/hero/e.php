<?php
//exaple how to set image sizewise
// ['dektop', 'ipad', 'mobile']

$img1x = [
    get_exist_image_url("hero", "home-banner"),
    get_exist_image_url("hero", "home-banner"),
    get_exist_image_url("hero", "m-home-banner"),
];
$img2x = [
    get_exist_image_url("hero", "home-banner@2x"),
    get_exist_image_url("hero", "home-banner@2x"),
    get_exist_image_url("hero", "m-home-banner@2x"),
];
$img3x = [
    get_exist_image_url("hero", "home-banner@3x"),
    get_exist_image_url("hero", "home-banner@3x"),
    get_exist_image_url("hero", "m-home-banner@3x"),
];
$img1x = Implode(",", $img1x);
$img2x = Implode(",", $img2x);
$img3x = Implode(",", $img3x);

$heading_tag = isset($args["globals"]["hero"]["heading_tag"]) ? $args["globals"]["hero"]["heading_tag"] : "span";
$subheading_tag = isset($args["globals"]["hero"]["subheading_tag"]) ? $args["globals"]["hero"]["subheading_tag"] : "span";
?>
<?php
echo do_shortcode(
        '[custom-bg-srcset class="home_banner" img1x="' .
        $img1x .
        '" img2x="' .
        $img2x .
        '" img3x="' .
        $img3x .
        '" size1x="cover" size2x="cover" size3x="cover"]'
);
?>

<div class="container-fluid py-lg-5 pt-5 pb-3 home_banner home-banner-e px-lg-3 px-0" style="background-position: top !important;">
    <div class="position-relative my-lg-4 py-lg-5 pt-4 mt-0">
        <div class="container pb-0 pt-4 pt-lg-0 mt-lg-0 mt-5">

            <div class="row pb-lg-0 pb-2 align-items-lg-center">
                <div class="col-md-7 px-lg-3 px-3 position-relative top_lg_4">
                    <span class="true_white mb-lg-0 mb-2 font_default text_20 line_height_35 sm_text_16 sm_line_height_22 d-block text_xbold letter_spacing_2 pe-lg-0 pe-4"><?php
                        echo $args["globals"]["hero"]["heading"];
                        ?></span>
                    <span class="font_default mb-lg-3 mb-2 text_70 line_height_80 text_xbold sm_text_36 sm_line_height_42 true_white d-block"><?php
                        echo $args["globals"]["hero"][
                        "subheading"
                        ];
                        ?></span>
                    <span class="true_white d-block text_24 line_height_34 sm_text_16 sm_line_height_26 text_semibold pb-lg-3 mb-lg-1 pb-2"><?php
                        echo $args[
                        "globals"
                        ]["hero"]["footer_text"];
                        ?></span>
                    <?php if (!empty($args["globals"]["hero"]["button_text"])) { ?>
                        <a href="<?php
                        echo get_home_url() .
                        $args["globals"]["hero"]["button_link"];
                        ?>" class="btn btn-primary mw-227 mh-53">
                            <?php echo $args["globals"]["hero"]["button_text"]; ?> 
                        </a>
                    <?php } ?>
                </div>
                <?php
                $formVariationVal = isset($args["globals"]["hero"]["form_variation"]) ? sanitize_text_field($args["globals"]["hero"]["form_variation"]) : 'a';
                get_template_part("global-templates/form/hero/desktop/" . $formVariationVal, null, $args);
                ?>
            </div>
        </div>
    </div>
</div>
