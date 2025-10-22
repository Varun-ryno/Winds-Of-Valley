<?php
$get_rds_template_data_array = rds_template();
require_once "type_A_navwalker.php";
$searchForm = isset($attrs["search_form"]) ? $attrs["search_form"] : "false";
$closeIconClass = isset($attrs["close_icon_class"]) && !in_array($attrs["close_icon_class"], [null, false, ""]) ? $attrs["close_icon_class"] : "icon-xmark";

$dropdown_icon_up = !empty($attrs["dropdown_icon_up"]) ? $attrs["dropdown_icon_up"] : "icon-chevron-up1";
$dropdown_icon_down = !empty($attrs["dropdown_icon_down"]) ? $attrs["dropdown_icon_down"] : "icon-chevron-down1";

$button_class = "";
$template = basename(get_page_template());

if (
        $template === "rds-landing.php" &&
        isset($args["page_templates"]["landing_page"]["announcement_and_nav_toggle"]) &&
        $args["page_templates"]["landing_page"]["announcement_and_nav_toggle"] === false
) {
    $button_class = "d-none";
}
?>

<div class="container-fluid bc_nav_container_mobile d-xl-none d-block ui_kit_mobile_nav mobile_nav_type_A">
    <div class="level-3-background"></div>
    <div class="container px-0">
        <nav class="navbar navbar-expand-lg m-auto d-table w-100 p-0">
            <div id="navbarSupportedContent" class="navbar-collapse collapse" 
                 data-dropdown_icon_up="<?php echo $dropdown_icon_up; ?>" 
                 data-dropdown_icon_down="<?php echo $dropdown_icon_down; ?>">

                <div class="pb-3 nav-header">
                    <div class="row row-eq-height align-items-center pt-3">
                        <!-- Close Button -->
                        <div class="col-2 ps-0 text-end align-self-center">
                            <button class="navbar-toggler pe-0 <?php echo $button_class; ?>" 
                                    data-bs-target="#navbarSupportedContent" data-bs-toggle="collapse"
                                    aria-controls="navbarSupportedContent" aria-expanded="false" 
                                    aria-label="Toggle navigation" type="button">
                                <i class="icon-xmark1 close_icon true_black text_24 line_height_normal"></i>
                            </button>
                        </div>

                        <!-- Logo -->
                        <div class="col-8 text-center px-0">
                            <a href="<?php echo get_site_url(); ?>">
                                <img loading="eager" fetchpriority="high" width="200" height="40" 
                                     class="w-auto img-fluid" style="max-width: 200px"
                                     src="<?php echo get_stylesheet_directory_uri(); ?>/img/header/m-header-logo.webp"
                                     srcset="<?php echo get_stylesheet_directory_uri(); ?>/img/header/m-header-logo.webp 1x,
                                     <?php echo get_stylesheet_directory_uri(); ?>/img/header/m-header-logo@2x.webp 2x,
                                     <?php echo get_stylesheet_directory_uri(); ?>/img/header/m-header-logo@3x.webp 3x"
                                     alt="site mobile logo">
                            </a>
                        </div>

                        <!-- Phone Icon -->
                        <div class="col-2 text-center">
                            <div class="d-flex h-100 align-items-center phone-icon no_hover_underline">
                                <a class="d-flex align-items-center justify-content-center w_40 h_40 rounded-circle no_hover_underline color_primary_bg"
                                   data-bs-toggle="modal" href="#" data-bs-target="#cta-a">
                                    <i class="true_white icon-phone-flip text_20 line_height_20" style="rotate:90deg;"></i>
                                </a>
                            </div>
                        </div>

                        <!-- Search Form -->
                        <?php if ($searchForm === "true") { ?>
                            <div class="col-12">
                                <div class="nav-search">
                                    <?php require_once "type_A_search.php"; ?>
                                </div>
                            </div>
                        <?php } elseif (!in_array($searchForm, ["true", "false"])) { ?>
                            <div class="col-12">
                                <div class="nav-search">
                                    <?php get_search_form($searchForm); ?>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
                <!-- Level 3 Navigation -->
                <div class="py-3 nav-header-level-3">
                    <button class="navbar-toggler p-0 py-2 close-level-3" type="button">
                        <i class="icon-chevron-left2 me-2 text_21"></i> Back
                    </button>
                </div>

                <!-- Menu -->
                <?php
                $args = [
                    "menu" => "mobile-main-menu",
                    "icon_down" => $dropdown_icon_down,
                    "depth" => 3,
                    "theme_location" => "primary",
                    "container" => false,
                    "menu_class" => "navbar-nav m-auto px-3",
                    "fallback_cb" => "Bluecorona_Type_A_Navwalker::fallback",
                    "walker" => new Bluecorona_Type_A_Navwalker(),
                ];
                wp_nav_menu($args);
                ?>

                <!-- Mobile Buttons (Announcements) -->
                <div class="mobile_buttons m-nav-var-b pt-4 px-3 mobile_buttons_b">
                    <?php
                    $announcement = $get_rds_template_data_array["globals"]["announcement"];

                    if ($announcement["left"]["type"] === "link") {
                        $left = $announcement["left"];
                        ?>
                        <a href="<?php echo get_home_url() . $left["url"]; ?>" 
                           class="color_primary_bg rounded-50 text-none sm_text_18 text_bold d-flex w-100 align-items-center announcment_bar_text justify-content-start me-auto py-3 px-4 mb-3" 
                           style="font-weight: 700 !important;">
                            <i class="<?php echo $left["icon_class"]; ?> text_16 line_height_16 me-2"></i>
                            <?php echo $left["text"]; ?>
                            <i class="icon-chevron-right1 ms-auto text_15 line_height_15"></i>
                        </a>
                    <?php } else { ?>
                        <!-- Collapsible Announcement -->
                        <div class="color_secondary_bg mb-2 " id="accordionExample1">
                            <div class="accordion-item border-0 rounded-0 m-header-b-acc">
                                <h2 class="accordion-header border-0" id="headingOne">
                                    <button class="color_primary_bg rounded-50 text-none sm_text_18 text_bold d-flex w-100 align-items-center announcment_bar_text justify-content-start me-auto py-3 px-4 mb-3 border-0 rounded-50 text-none collapsed" 
                                            data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne"
                                            style="font-weight: 700 !important;">
                                        <i class="<?php echo $announcement["left"]["icon_class"]; ?> text_16 line_height_16 me-2"></i>
                                        <?php echo $announcement["left"]["text"]; ?>
                                        <i class="icon-chevron-right1 ms-auto text_15 line_height_15 icon_right"></i>
                                    </button>
                                </h2>
                                <div id="collapseOne" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                    <div class="accordion-body color_quaternary_bg">
                                        <?php echo $announcement["left"]["tooltip_text"]; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                    <?php if ($announcement["middle"]["text"]) { ?>
                        <?php
                        if (
                                $get_rds_template_data_array["globals"]["announcement"]["desktop_schedule_online_button"]["enabled"] === true
                        ) {
                            $buttonData = $get_rds_template_data_array["globals"]["announcement"]["desktop_schedule_online_button"];

                            if ($buttonData["type"] !== "url") {
                                ?>
                                <span
                                    id="schedule_online_button_desktop"
                                    class="color_primary_bg rounded-50 text-none sm_text_18 text_bold d-flex w-100 align-items-center announcment_bar_text justify-content-start me-auto py-3 px-4 mb-3"
                                    style="font-weight: 700 !important;"
                                    >
                                    <i class="<?php echo $buttonData["icon_class"]; ?> text_16 line_height_16 me-2"></i>
                                    <?php echo $buttonData["label"]; ?>
                                    <i class="icon-chevron-right1 ms-auto"></i>
                                </span>
                            <?php } else { ?>
                                <a
                                    class="color_primary_bg rounded-50 text-none sm_text_18 text_bold d-flex w-100 align-items-center announcment_bar_text justify-content-start me-auto py-3 px-4 mb-3"
                                    href="<?php echo get_home_url() . $buttonData["url"]; ?>"
                                    >
                                    <i class="<?php echo $buttonData["icon_class"]; ?> text_16 line_height_16 me-1 px-1"></i>
                                    <?php echo $buttonData["label"]; ?>
                                    <i class="icon-chevron-right1 ms-auto"></i>
                                </a>
                                <?php
                            }
                        }
                    }
                    if ($announcement["right"]["text"]) {
                        ?>
                        <a href="<?php echo get_home_url() . $announcement["right"]["url"]; ?>" 
                           class="color_primary_bg rounded-50 text-none sm_text_18 text_bold d-flex w-100 align-items-center announcment_bar_text justify-content-start me-auto py-3 px-4 mb-3">
                            <i class="<?php echo $announcement["right"]["icon_class"]; ?> text_16 line_height_16 me-1 pl-2"></i>
                            <span class="no_hover_underline d-flex align-items-center w-100">
                                <?php echo $announcement["right"]["text"]; ?>
                                <i class="icon-chevron-right1 ms-auto text_15 line_height_15"></i>
                            </span>
                        </a>
                    <?php } ?>
                </div>
            </div>
        </nav>
    </div>
</div>

<script type="text/javascript">
    var dropdown_icon_up = '<?php echo $dropdown_icon_up; ?>';
    var dropdown_icon_down = '<?php echo $dropdown_icon_down; ?>';
</script>
