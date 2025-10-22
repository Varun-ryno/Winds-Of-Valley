<?php
$get_alt_text = RDS_ALT_DATA;
$alt = "";
$get_rds_template_data_array = RDS_TEMPLATE_DATA;
foreach ($get_alt_text as $value) {
    if (in_array("404-img-1.webp", $value)) {
        $alt = 'alt="' . $value[3] . '"';
    }
}
?>    
<div class="container-fluid py-5">
    <div class="container py-lg-4">
        <div class="row py-lg-2">
            <div class="col-lg-12 text-center">
                <span class="d-block color_secondary page-not-found-title mb-lg-4 mb-4">404</span>
                <span class="d-block h1">Oops! Page Not Found</span>
                <a href="<?php echo get_home_url(); ?>" class="btn btn-primary my-4 min_w_250 min_h_56 min_h_sm_56" name="Return to Home">Return home</a>
            </div>
        </div>
    </div>
</div>

<?php
if ($get_rds_template_data_array["globals"]["affiliation"]["variation"]) {
    get_template_part("global-templates/affiliation/" . $get_rds_template_data_array["globals"]["affiliation"]["variation"], null, $get_rds_template_data_array);
}
?>