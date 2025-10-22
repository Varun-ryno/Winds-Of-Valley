<div class="col-lg-5 mt-lg-0 mt-0 mt-lg-4 px-lg-0 px-3">
    <div class=" flip_form_box">
        <div class="shadow-xl mx-auto d-block py-lg-5 pb-5 pt-4 hero_banner_form_background border_form home_form_e text-center px-4 max_476">
            <?php if (!empty($args["globals"]["hero"]["form_top_content"])) { ?>
                <div class="row no-gutters justify-content-center pt-1">
                    <?php echo $args["globals"]["hero"]["form_top_content"]; ?>
                </div>
            <?php } ?>
            <span class="d-block color_secondary my-3 my-lg-4 mx-lg-0 mx-3 text_30 line_height_35 text_xbold"><?php echo $args["globals"]["hero"]["form_subheading"]; ?></span>
            <span class="d-block text_17 mx-lg-4 px-lg-3 color_secondary mb-4 line_height_25 text_normal"><?php echo $args["globals"]["hero"]["form_description"]; ?></span>
            <span class="d-block mb-3 text_22 line_height_35 text_xbold color_secondary"><?php echo $args["globals"]["hero"]["form_button_title"]; ?></span>
            <?php
            $args["globals"]["hero"]["schedule_online"]["type"];
            if (
                    $args["globals"]["hero"]["schedule_online"][
                    "type"
                    ] != "url"
            ) {
                ?>
                <span id="schedule_online_button_hero"  class="btn-secondary select-btn"><?php
                    echo $args[
                    "globals"
                    ]["hero"]["schedule_online"][
                    "label"
                    ];
                    ?> <i class=" <?php
                    echo $args["globals"][
                    "hero"
                    ]["schedule_online"][
                    "icon_class"
                    ];
                    ?>  text_18 line_height_18 ms-2 d-none"></i></span>
                <?php } else { ?>
                <div class="dropdown">
                    <a class="btn-primary select-btn dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><?php
                        echo $args[
                        "globals"
                        ]["hero"]["schedule_online"]["label"];
                        ?> <i class=" <?php
                        echo $args[
                        "globals"
                        ]["hero"]["schedule_online"][
                        "icon_class"
                        ];
                        ?>   text_18 line_height_18 ms-2"></i>
                    </a>
                    <?php
                    if (!empty($args["globals"]["hero"]["form_dropdown_items"])) {
                        ?>
                        <div class="dropdown-menu bg-transparent border-0 text-center select-btn-custom" aria-labelledby="dropdownMenuButton" style="left: 50%; min-width: 19em;">
                            <div class="true_white_bg" style="position: relative; left: -50%;">
                                <?php foreach ($args["globals"]["hero"]["form_dropdown_items"] as $item) { ?>
                                    <a class="dropdown-item select-btn-drp" href="<?php echo $item['link'] ?>" target="<?php echo $item['text'] ? "_blank" : "_self" ?>"><?php echo $item['text'] ?></a>
                                <?php } ?>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            <?php }
            ?>
        </div>
    </div>
</div>
<script>
    jQuery(document).ready(function () {

        jQuery(".select-btn").click(function () {
            jQuery(".select-btn-custom").toggleClass("d-block");
        });

    });
</script>