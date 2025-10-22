<?php
   $Ids = null;
   $title = $args["page_templates"]["blog"]["heading"];
   //$button_text = $args["page_templates"]["blog"]["button_text"];
   $postargs = [
       "post_type" => "post",
       "posts_per_page" => 3,
       "order" => "DESC",
       "post_status" => "publish",
   ];
   if (isset($atts["id"])) {
       $Ids = explode(",", $atts["id"]);
       $postIds = $Ids;
       $postargs["post__in"] = $postIds;
   }
   if (!empty($args["page_templates"]["blog"]["category_filter"]) && $args["page_templates"]["blog"]["category_filter"] != "all") {
       $postargs["category__in"] = array_keys($args["page_templates"]["blog"]["category_filter"]);
   }
   ?>
<div class="container-fluid order-lg-2 order-2 recent_post recent-post-b py-5">
   <div class="container py-lg-4 my-lg-2 max_1200">
      <div class="">
         <div class="row py-lg-2">
            <?php if (!empty($title)) { ?>
            <div class="col-lg-12">
               <h2 class="mb-0 mb-lg-0 pb-lg-2 px-lg-5"><?php echo $title; ?></h2>
            </div>
            <div class="col-lg-12">
               <div class="swiper home-blog-swiper-b px-lg-5">
                  <div class="swiper-wrapper pb-lg-0 pb-4">
                     <?php } ?>
                     <?php
                        $query = new WP_Query($postargs);
                        if ($query->have_posts()):
                            while ($query->have_posts()):
                                $query->the_post();
                                ?>
                     <div class="swiper-slide mb-4 pb-5 pt-0 h-auto">
                        <div class="border-0 rounded-0 p-0 position-relative h-100 blogs">
                           <a name="Keep reading blog" href="<?php echo get_permalink(); ?>" class="no_hover_underline no-underline opacity-hover-1">
                              <div class="blog_img_container mb-4"> <img class="blog_img  img-fluid d-none" alt="blog-thumbnail" width="350" height="200" src="<?php echo post_content_first_image(); ?>" > </div>
                              <div class="card-body px-0 py-0">
                                 <?php $category = get_the_category(get_the_ID()); ?>
                                 <span class="d-none color_secondary text_14 line_height_25 sm_text_14 sm_line_height_25 text_xbold mb-2">
                                 <?php echo date(get_option('date_format')); ?><?php
                                    if (!empty($category)) {
                                     foreach ($category as $cat) {
                                         if (!empty($cat) && $cat->slug != 'uncategorized') {
                                             echo " | " . $cat->name;
                                         }
                                     }
                                    }
                                    ?>
                                 </span>
                                 <span class="mb-3 d-block text-capitalize text_22 line_height_27 sm_text_18 sm_line_height_28 text_xbold color_secondary"> 
                                 <?php echo get_the_title(); ?>
                                 </span>  
                                 <p class="color_secondary">
                                    <?php
                                       $my_content = wp_strip_all_tags(get_the_excerpt());
                                       echo wp_trim_words($my_content, 25) . (!is_admin() ? "..." : "");
                                       ?>
                                 </p>
                              </div>
                              <span class="btn btn-secondary mb-3 position-absolute continue recent-btn" style="bottom: -60px; border: 2px solid #FF4433 !important;"> 
                              Read More 
                              </span>
                           </a>
                        </div>
                     </div>
                     <?php
                        endwhile;
                        wp_reset_query();
                        endif;
                        ?>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
   <div class="container max_w_600">
      <div class="row justify-content-center align-items-center my-auto">
         <div class="col-md-1 col-1 p-0">
            <div class="swiper-button-prev blog_recent_prev_b position-relative">
               <i class="icon-circle-chevron-left2 text_20 line_height_25 transform_lg color_secondary"></i>
            </div>
         </div>
         <div class="col-md-2 col-5 p-0">
            <div class="swiper-pagination blog-recent-pagination-b"></div>
         </div>
         <div class="col-md-1 col-1 p-0">
            <div class="swiper-button-next float-end blog_recent_next_b position-relative">
               <i class="icon-circle-chevron-right2 text_20 line_height_25 transform_lg color_secondary"></i>
            </div>
         </div>
      </div>
   </div>
</div>
<script type="text/javascript">
   jQuery(document).ready(function () {
   
   
       if (document.querySelectorAll('.home-blog-swiper-b .swiper-slide').length === 3) {
        const swiperWrapper = document.querySelector('.home-blog-swiper-b .swiper-wrapper');
        const slides = swiperWrapper.innerHTML; 
   swiperWrapper.innerHTML += slides; // Duplicate slides to allow looping
   }
   var swiper = new Swiper(".home-blog-swiper-b", {
   loop: true,
   pagination: {
       el: ".blog-recent-pagination-b",
       clickable: true,
   },
   navigation: {
       nextEl: ".blog_recent_next_b",
       prevEl: ".blog_recent_prev_b",
   },
   breakpoints: {
       767: {
           slidesPerView: 1,
           spaceBetween: 15,
           noSwiping: true,
           allowSlidePrev: true,
           allowSlideNext: true,
           autoplay: {
               enabled: true,
               delay: 5000
           },
       },
       992: {
           slidesPerView: 3,
           spaceBetween: 60,
           noSwiping: true,
           allowSlidePrev: true,
           allowSlideNext: true,
           autoplay: {
               enabled: true,
               delay: 5000
           },
       },
   },
   });
   })
</script>