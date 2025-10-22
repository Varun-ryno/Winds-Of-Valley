<?php
$settings = get_query_var('financing_block');
$i = 0;
?>

<?php if (!empty($settings['financing_content_blocks'])) : ?>
    <div class="container-fluid py-lg-5 py-4 financing-blocks-section">
        <div class="container py-lg-4 py-3 my-lg-2">
            <div class="row">
                <?php foreach ($settings['financing_content_blocks'] as $item) :
                    $i++;
                    ?>
                    <div class="financing_blocks col-12 p-4 rounded-10" style="margin-bottom:40px; box-shadow: 0px 3px 10px 0px rgba(0, 0, 0, 0.16);">
                        <div class="row p-lg-3 m-0">
                            <div class="col-lg-auto col-12 px-0 ps-lg-0 pe-lg-3">
                                <?php if (!empty($item['item_icon'])) { ?>
                                    <div class="financing_icon color_primary_bg rounded-circle d-flex align-items-center justify-content-center mh-80 mw-80 mw-md-80">
                                         <i class="<?php echo esc_attr($item['item_icon']); ?> text_30 line_height_20 color_quaternary"></i>
                                    </div>
                                <?php
                                    } else {
                                $financing_placeholder_image = get_exist_image_url(
                                        "financing-page",
                                        "financier-".$i
                                );
                                ?>
                                <div class="financier-img d-inline-block p-3 p-lg-4">
                                    <img src="<?= $financing_placeholder_image; ?>" width="112" height="112" alt="Financing block"/>
                                </div>
                                <?php }
                                    ?>
                            </div>
                            <div class="col-lg col-12 ps-lg-4 mt-3 mt-lg-0 px-0">
                                <?php if (!empty($item['item_heading'])) : ?>
                                    <h3><?php echo esc_html($item['item_heading']); ?></h3>
                                <?php endif; ?>
                                <?php if (!empty($item['item_subheading'])) : ?>
                                    <h5 class="pb-3 mb-1"><?php echo esc_html($item['item_subheading']); ?></h5>
                                <?php endif; ?>
                                <?php if (!empty($item['item_content'])) : ?>
                                    <div class="pb-lg-1">
                                        <?php echo $item['item_content']; ?>
                                    </div>
                                <?php endif; ?>
                                <?php if (!empty($item['button_text']) && !empty($item['button_link'])) : ?>
                                    <a href="<?php echo esc_url($item['button_link']['url']); ?>" class="btn btn-secondary mw-176 mh-39" style="border: 2px solid #FF4433 !important">
                                        <?php echo esc_html($item['button_text']); ?>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
<?php endif; ?>
