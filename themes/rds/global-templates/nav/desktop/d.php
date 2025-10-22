<?php
/**
 * navigation A
 */

// Exit if accessed directly.
defined("ABSPATH") || exit();
$get_rds_template_data_array = rds_template();
$nav_class = "d-lg-block";
$template = basename(get_page_template());
if (
	$template == "rds-landing.php" &&
	!$get_rds_template_data_array["page_templates"]["landing_page"][
		"announcement_and_nav_toggle"
	]
) {
	$nav_class = "d-lg-none";
}
?>
<div class="nav_container_desktop nav_container_desktop_d d-xl-block d-none mt-lg-custom-n1_8">
<div class="">
    <div class="">
        <div class="pl-0 text-left pt-4 pt-lg-custom-0">
            <nav class="navbar navbar-expand-lg navbar-dark m-auto px-0 pb-0 pt-1 w-100">
                <div id="navbarSupportedContentDesktop" class="navbar-collapse collapse " style="">
                    <?php
                    $args = [
                    	"menu" => "main-menu",
                    	"depth" => 3,
                    	"theme_location" => "primary",
                    	"container" => false,
                    	"container_class" => "collapse navbar-collapse",
                    	"container_id" => "navbarSupportedContentDesktop",
                    	"menu_class" =>
                    		"navbar-nav my-auto m-auto ms-lg-custom-auto me-lg-custom-auto flex-wrap justify-content-start",
                    	"fallback_cb" =>
                    		"Bluecorona_WP_Bootstrap_Navwalker::fallback",
                    	"walker" => new Bluecorona_WP_Bootstrap_Navwalker(),
                    ];
                    wp_nav_menu($args);
                    ?>
                </div>
            </nav>
        </div>
    </div>
</div>
</div>
