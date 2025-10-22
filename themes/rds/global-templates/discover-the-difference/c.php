<?php
   //exaple how to set image sizewise
   // ['dektop', 'ipad', 'mobile']
   
   $img1x = [
       get_exist_image_url("value-prop", "value-prop-bg"),
       get_exist_image_url("value-prop", "value-prop-bg"),
       get_exist_image_url("value-prop", "m-value-prop-bg"),
   ];
   $img2x = [
       get_exist_image_url("value-prop", "value-prop-bg@2x"),
       get_exist_image_url("value-prop", "value-prop-bg@2x"),
       get_exist_image_url("value-prop", "m-value-prop-bg@2x"),
   ];
   $img3x = [
       get_exist_image_url("value-prop", "value-prop-bg@3x"),
       get_exist_image_url("value-prop", "value-prop-bg@3x"),
       get_exist_image_url("value-prop", "m-value-prop-bg@3x"),
   ];
   $img1x = Implode(",", $img1x);
   $img2x = Implode(",", $img2x);
   $img3x = Implode(",", $img3x);
   
   ?>
<?php
   echo do_shortcode(
       '[custom-bg-srcset class="value-prop-bg" img1x="' .
       $img1x .
       '" img2x="' .
       $img2x .
       '" img3x="' .
       $img3x .
       '" size1x="cover" size2x="cover" size3x="cover"]'
   );
   ?>
<div class="d-block">
   <div class="container-fluid py-5 value-prop-bg">
      <div class="container py-lg-4 px-lg-0 px-3">
         <div class="row justify-content-between py-lg-2">
            <div class="col-lg-7 max_sm_320 px-0 ml-lg-0 mx-auto">
               <span class="color_primary pe-lg-0 pe-5 d-block mb-2 text_22 line_height_25 sm_text_20 sm_line_height_25 text_xbold">
               <?php echo $args['globals']['discover_the_difference']['heading']; ?>
               </span>
               <span class="h4 color_secondary--imp d-block pb-lg-5 mb-lg-5 pb-lg-4">
               <?php echo $args['globals']['discover_the_difference']['subheading']; ?>
               </span>
            </div>
            <div class="col-lg-5 max_sm_320 px-0 ml-lg-0 mx-auto">
               <div class="d-lg-block d-none">
                  <?php echo $args['globals']['discover_the_difference']['description']; ?>
               </div>
               <div class="d-block mb-lg-5 mb-4">
                  <?php if (!empty($args['globals']['discover_the_difference']['button_text'])) { ?>
                  <a href="<?php echo $args['globals']['discover_the_difference']['button_link']; ?>" class="btn btn-secondary mt-lg-2 mt-5 min_w_250 min_h_56" name="<?php echo $args['globals']['discover_the_difference']['button_text'] ?>" style="border: 2px solid #FF4433 !important">
                  <?php echo $args['globals']['discover_the_difference']['button_text']; ?>
                  </a>
                  <?php } ?>
               </div>
            </div>
         </div>
         <div class="swiper rds_discover_c_swiper" id="rds_discover_c_swiper">
            <div class="swiper-wrapper">
               <?php
                  $discoverItems = $args['globals']['discover_the_difference']['items'];
                  $discoverItemsCount = count($discoverItems);
                  $i = 1;
                  foreach ($discoverItems as $value) {
                      $title = $value['title'];
                      $description = $value['description'];
                      $img = !empty($value['image'])?'<img src="'.$value['image'].'" alt="Image" style="width:100%">':"";
                      echo'<div class="swiper-slide h-lg-100 pb-lg-5 mb-lg-4 pe-lg-4 swiper-slide-active" role="group" aria-label="' . $i . ' / ' . $discoverItemsCount . '" >
                      <div class="card h-100">
                      '.$img.'
                      <div class="px-4 py-5">
                  
                      <h5 class="color_secondary">' . $title . '</h5> 
                      <p class="mb-0 color_secondary">' . $description . '</p> 
                  
                      </div>
                      </div>
                      </div>';
                      $i++;
                  }
                  ?>
            </div>
         </div>
         <div class="container max_w_650 pt-lg-0 pt-5">
            <div class="row justify-content-center align-items-center my-auto">
               <div class="col-md-1 col-2 p-0">
                  <div class="swiper-button-prev swiper-button-prev-discover-d position-relative">
                     <i class="icon-circle-chevron-left2 text_20 line_height_25 transform_lg color_secondary"></i>
                  </div>
               </div>
               <div class="col-md-1 col-2 p-0">
                  <div class="swiper-pagination swiper-pagination-discover-d"></div>
               </div>
               <div class="col-md-1 col-2 p-0">
                  <div class="swiper-button-next float-end swiper-button-next-discover-d position-relative">
                     <i class="icon-circle-chevron-right2 text_20 line_height_25 transform_lg color_secondary"></i>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
<script>
   jQuery(document).ready(function () {
       var swiper = new Swiper('#rds_discover_c_swiper', {
           loop: true,
           noSwiping: true,
           allowSlidePrev: true,
           allowSlideNext: true,
           autoplay: {enabled: true},
           navigation: {
               nextEl: ".swiper-button-next-discover-d",
               prevEl: ".swiper-button-prev-discover-d",
           },
           pagination: {
               el: ".swiper-pagination-discover-d",
               clickable: true,
   
           },
           breakpoints: {
               640: {
                   slidesPerView: 1,
                   spaceBetween: 0,
                   noSwiping: true,
                   allowSlidePrev: true,
                   allowSlideNext: true,
                   autoplay: {
                       enabled: true,
                       delay: 8000
                   },
               },
               768: {
                   slidesPerView: 1,
                   spaceBetween: 0,
                   noSwiping: true,
                   allowSlidePrev: true,
                   allowSlideNext: true,
                   autoplay: {
                       enabled: true,
                       delay: 8000
                   },
               },
               992: {
                   slidesPerView: 3,
                   spaceBetween: 0,
                   noSwiping: true,
                   allowSlidePrev: true,
                   allowSlideNext: true,
                   autoplay: {
                       enabled: true,
                       delay: 8000
                   },
               } 
           }
       });
       
   });
</script>