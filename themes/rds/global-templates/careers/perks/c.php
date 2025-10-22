<div class="container-fluid py-5">
    <div class="container pt-lg-4 my-lg-2">
        <div class="swiper carrer_icon_swiper">
            <div class="swiper-wrapper flex-lg-wrap ">
                <?php
                $iconItems =
                	$args["page_templates"]["career_page"]["perks"]["items"];
                foreach ($iconItems as $value) {
                	echo '<div class="swiper-slide col-lg-4 mb-lg-4 text-lg-start text-center pe-lg-4">
                    <div class="d-flex align-items-start  justify-content-lg-start justify-content-center">
                        <div class="carrer_icon_inner mw-50 text-start">
                            <i class="' .
                		$value["icon"] .
                		' text_28 line_height_30 color_primary"></i>
                        </div>
                        <div class="carrer_title text-start">
                            <h5 class="mb-0">' .
                		$value["heading"] .
                		'</h5>
                            <p  class="pe-3 pt-lg-3 pt-2">' .
                		$value["description"] .
                		' </p>
                        </div>
                    </div>
                </div>';
                }
                ?> 
            </div>
        </div>
        <div class="swiper-pagination carrer_icon_pagination pagination-variation-a position-relative d-lg-none"></div>
    </div>
</div>
<script>
jQuery(document).ready(function(){
    var swiperIconA = new Swiper(".carrer_icon_swiper", {
        spaceBetween: 10,
        autoplay: {
            delay: 5000,
            disableOnInteraction: false,
          },
        pagination: {
          el: ".carrer_icon_pagination",
          clickable: true,
        },
        breakpoints: {
          640: {
            slidesPerView: 1,
            spaceBetween: 10,
            noSwiping: false,
            allowSlidePrev: false,
            allowSlideNext: false,
            autoHeight:true,
          },
          768: {
            slidesPerView: 1,
            spaceBetween: 10,
            noSwiping: false,
            allowSlidePrev: true,
            allowSlideNext: true,
          },
          992: {
            slidesPerView: 6,
            spaceBetween: 0,
            noSwiping: true,
            allowSlidePrev: false,
            allowSlideNext: false,
          },
        },
    });
});
</script>
