<?php
   $heading = $args["globals"]["in_content_cta"]["heading"];
   $title_class = $args["globals"]["in_content_cta"]["title_class"];
   $button_class = $args["globals"]["in_content_cta"]["button_class"];
   $buttonText = $args["globals"]["in_content_cta"]["button_text"];
   $buttonLink = $args["globals"]["in_content_cta"]["button_link"];
   $phone_number = !empty($args["globals"]["in_content_cta"]["phone"])
	? $args["globals"]["in_content_cta"]["phone"]
	: $args["site_info"]["phone"];
   $telLink = $args["site_info"]["country_code"] . $phone_number;
   $target = $args["globals"]["in_content_cta"]["target"] == "true" ? "_blank" : "_self";
   $schedule_id = "";
   if (isset($args["globals"]["in_content_cta"]["id"]) && !empty($args["globals"]["in_content_cta"]["id"]) && ($args["globals"]["in_content_cta"]["id"] == "service_titan" || $args["globals"]["in_content_cta"]["id"] == "schedule_engine")) {
       $href = "javascript:void(0)";
       $schedule_id = $args["globals"]["in_content_cta"]["id"];
       $target = "_self";
       if ($schedule_id == "schedule_engine") {
           $id = "schedule_cta_schedule_engine";
       } elseif ($schedule_id == "service_titan") {
           $id = "schedule_cta_service_titan";
       }
   } elseif (isset($args["globals"]["in_content_cta"]["button_link"]) && empty($args["globals"]["in_content_cta"]["id"])) {
       $id = "";
       $href = get_home_url() . $buttonLink;
   } else {
       $schedule_id = $args["globals"]["in_content_cta"]["id"];
       if ($schedule_id == "service_titan" || $schedule_id == "schedule_engine") {
           $href = "javascript:void(0)";
           if ($schedule_id == "schedule_engine") {
               $id = "schedule_cta_schedule_engine";
           } elseif ($schedule_id == "service_titan") {
               $id = "schedule_cta_service_titan";
           }
       } else {
           $id = "";
           $href = get_home_url() . $buttonLink;
       }
   }
   if ($schedule_id == "schedule_engine") {
       add_action("wp_footer", function () {
   ?>
<script type="text/javascript">
   jQuery(".schedule_cta_schedule_engine").click(function () {
       console.log("schedule_engine");
       if (typeof ScheduleEngine !== "undefined" && ScheduleEngine) {
           ScheduleEngine.show();
       }
   });
</script>
<?php
   });
   } elseif ($schedule_id == "service_titan") {
   add_action("wp_footer", function () {
   ?>
<script type="text/javascript">
   jQuery(".schedule_cta_service_titan").click(function () {
       console.log("service_titan");
       if (typeof STWidgetManager !== "undefined" && STWidgetManager) {
           STWidgetManager("ws-open");
       }
   });
</script>
<?php
});
}
$classes = get_body_class();
     $width_class="w-100";
     $btn_width_class="max_w_420";
     $col_left_fullwidth_class="col-lg-9";
     $col_right_fullwidth_class="col-lg-3";
if (!in_array('elementor-page-40551', $classes)) {
    $width_class="max_w_730";
    $btn_width_class="";
    $col_left_fullwidth_class="col-lg-7";
    $col_right_fullwidth_class="col-lg-5";
}
$telephone_class = $args["globals"]["in_content_cta"]["telephone_class"];
$icon_class = $args["globals"]["in_content_cta"]["icon_class"];
$counteyCode = $args["site_info"]["country_code"];
$backgroungImage = get_exist_image_url("in-content-cta", "in-content-bg");
$content = $args['globals']['in_content_cta']['content'];
 echo '<span  class="'.$width_class.' d-block no_hover_underline my-4">
   <div class="row m-0">
   
       <div class="'.$col_left_fullwidth_class.' order-lg-1 order-2 color_secondary_bg p-lg-3 p-4 cta-c-left-radius cta-c-top-radius">
           <div class="px-lg-1 py-1 px-5">
           <span class="h5 mb-2 true_white--imp d-block">Contact Us Today!</span>
           <span class="true_white--imp mb-3 d-block">'.$content.'</span>
           <div class="row '.$btn_width_class.'">
               <div class="col-lg-6 mb-lg-0 mb-3">
                   <a id="" class="' . $id . ' no_hover_underline cta_link btn-primary min_w_186 min_h_56 min_w_sm_100" href="' . $href . '" target="' . $target . '">
                   ' . $buttonText . '
                   </a>
               </div>
               <div class="col-lg-6">
                   <a style="border:2px solid #FF4433 !important;" class="cta_call_link cta_link btn-secondary min_w_186 min_h_56 min_w_sm_100 no_hover_underline ' . $telephone_class . ' " href="tel:' . $counteyCode . $telLink . '">' . $telLink . '
                   </a>
               </div>
           </div>
           </div>
       </div>
       <div class="'.$col_right_fullwidth_class.' order-lg-2 order-1 got-an-emergency cta-c-right-radius min_h_sm_250 cta-c-bottom-radius"></div>
   </div>
</span>
';