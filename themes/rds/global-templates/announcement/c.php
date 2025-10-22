<div class="container-fluid d-lg-block d-none p-0 py-xl-2 color_secondary_bg announcment-var-c">
    <!-- Hide this section if announcement bar is disabled-->
    <div class="container py-xl-1 my-xl-1">
        <div class="row justify-content-center text-center text-lg-start announcement_bar_text">
            <?php if ($args["globals"]["announcement"]["left"]["enabled"]) { ?>
                <div class="col-lg-2 text-start d-flex">
                    <?php if ($args["globals"]["announcement"]["left"]["type"] == "link") {?>
                        <a class="announcment_bar_text d-inline-flex align-items-center" title="
                           <?php echo $args["globals"]["announcement"]["left"]["title"]; ?>" href="
                           <?php echo get_home_url() . $args["globals"]["announcement"]["left"]["url"]; ?>" >
                            <i class="
                               <?php echo $args["globals"]["announcement"]["left"]["icon_class"]; ?> text_16 line_height_16 me-2 icon">
                            </i> 
                            <?php echo $args["globals"]["announcement"]["left"]["text"]; ?>
                        </a>
                    <?php } else { ?>
                        <span title="
                              <?php echo $args["globals"]["announcement"]["left"]["title"]; ?>" class=" d-inline-flex announcment_bar_text align-items-center tooltip-text position-relative" >
                            <i class="
                               <?php echo $args["globals"]["announcement"]["left"]["icon_class"]; ?> text_16 line_height_16 me-2 icon" >
                            </i> 
                             <?php echo $args["globals"]["announcement"]["left"]["text"]; ?>
                            <div class="tooltips p-4 text-center text-transform-none">
                                <span class="p d-inline-block tool_tip_text">
                                    <?php echo $args["globals"]["announcement"]["left"]["tooltip_text"]; ?>
                                </span>
                            </div>
                        </span>
                    <?php } ?> 
                </div>
            <?php } ?> 
            <div class="col-lg-7 text-center d-flex justify-content-center">
                <span class="announcment_bar_text d-inline-flex align-items-center">
                    <?php
                    if ($args["globals"]["announcement"]['middle']['enabled']) {
                        if ($args["globals"]["announcement"]["middle"]["enabled_star_rating"]) {
                            ?>
                            <i class="<?php echo $args["globals"]["announcement"]["middle"]["icon_class"]; ?> text_16 line_height_16 me-1 stars_color"></i>
                            <i class="<?php echo $args["globals"]["announcement"]["middle"]["icon_class"]; ?> text_16 line_height_16 me-1 stars_color"></i>
                            <i class="<?php echo $args["globals"]["announcement"]["middle"]["icon_class"]; ?> text_16 line_height_16 me-1 stars_color"></i>
                            <i class="<?php echo $args["globals"]["announcement"]["middle"]["icon_class"]; ?> text_16 line_height_16 me-1 stars_color"></i>
                            <i class="<?php echo $args["globals"]["announcement"]["middle"]["icon_class"]; ?> text_16 line_height_16 me-1 stars_color"></i>
                            <?php
                        }
                        echo $args["globals"]["announcement"]["middle"]["text"];
                        if (!empty($args["globals"]["announcement"]["middle"]["button_text"])) {
                            ?>
                            <a class="btn btn-primary ms-3" title="<?php
                            echo $args["globals"]["announcement"]["middle"]["title"];
                            ?>" href="<?php echo $args["globals"]["announcement"]["middle"]["url"]; ?>" ><?php
                                   echo $args["globals"]["announcement"]["middle"]["button_text"];
                                   ?> 
                                <img class="ms-3" src="<?php
                                echo get_exist_image_url("header", "percentage-icon");
                                ?>" width="22" height="22" alt="Icon" />
                            </a>
                        <?php } ?>
                    <?php } ?>
                </span>
            </div>
            <?php
            if ($args["globals"]["announcement"]['right']['enabled']) {
                ?>
              <div class="col-lg-2">
                <a class="announcment_bar_text h-32 px-1 position-relative  align-items-center justify-content-center  px-2 color_callbtn d-inline-flex" title="
                   <?php echo $args["globals"]["announcement"]["right"]["title"]; ?>" href="tel:<?php
                   echo $args["site_info"]["country_code"];
                   echo $args["site_info"]["phone"];
                   ?>">
                    <i class="
                       <?php echo $args["globals"]["announcement"]["right"]["icon_class"]; ?> text_16 line_height_16 me-1 icon" >
                    </i>
                    <span class="d-inline-flex me-1">
                        <?php echo $args["globals"]["announcement"]["right"]["text"]; ?>:
                    </span> 
                    <?php
                    echo $args["site_info"]["country_code"];
                    echo $args["site_info"]["phone"];
                    ?>
                </a>
                   </div>
            <?php } ?>
                 
                 
        </div>
    </div>
</div>