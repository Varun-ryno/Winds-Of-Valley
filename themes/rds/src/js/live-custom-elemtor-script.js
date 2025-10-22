jQuery(document).ready(function ($) {
    $(".btn_clearzipcode").click(function () {
        $(this).closest(".zip_code_form_after_click").siblings(".header_middle_section").show();
        $(this).closest(".zip_code_form_after_click").hide();
        $(this).closest(".zip_code_form_after_click").siblings(".zip_code_form").show();
        $(this).closest(".zip_code_form_after_click").siblings(".zip_code_form").find(".pd_zipcode_form").show();
        $(this).closest(".zip_code_form_after_click").siblings(".zip_code_form").find("form").find("input").val("");
    });
    var referringURL = document.referrer;
    if (referringURL.indexOf("careers") === -1) {
        if ($.cookie('careers_results') != null) {
//            $.cookie('careers_results', null, {path: '/'});
        }
    }
    var digitPeriodRegExp = new RegExp('\\d|\\.');
    $('input[name="location_zip_code"]').on("keyup", function (event) {
        var input2 = $(this);
        var splitValue = input2.val().split('');
        var charactersToFilter = 0;
        var filteredSplitValue = splitValue.map(function (character) {
            if (!digitPeriodRegExp.test(character)) {
                charactersToFilter++;
                return '';
            }

            return character;
        });

        if (!charactersToFilter) {
            return;
        }

        input2.val(filteredSplitValue.join(''));

        /*
         * We need to keep track of the caret position, which is the `selectionStart`
         * property, otherwise if our caret is in the middle of the value, pressing an
         * invalid character would send our caret to the end of the value.
         */
        var charactersBeforeSelectionStart = filteredSplitValue.slice(0, input2.selectionStart);
        var filteredCharactersBeforeSelectionStart = charactersBeforeSelectionStart.filter(function (character) {
            return !character;
        });
        var totalFilteredCharactersBeforeSelectionStart = filteredCharactersBeforeSelectionStart.length;
        var newSelectionStart = input2.selectionStart - totalFilteredCharactersBeforeSelectionStart;
        $(this).prop('selectionStart', newSelectionStart);
        $(this).prop('selectionEnd', $(this).prop('selectionStart'));
    });

    $('.pd_zipcode_form').on('submit', function (e) {
        e.preventDefault();
        e.stopPropagation();
        var that = $(this);
        var url = pd_custom_elemetor_js.ajax_url;
        var type = that.attr('method');
        var formData = that.serializeArray();
        var zip_code = "";
        var zipCodeInput;
        $.each(formData, function (index, field) {
            if (field.name == "location_zip_code") {
                zip_code = field.value;
                zipCodeInput = field;
            }
        });

        $.ajax({
            url: url,
            type: type,
            data: {
                action: pd_custom_elemetor_js.action1,
                security: pd_custom_elemetor_js.security,
                data: {zip_code: zip_code}
            }, success: function (response) {
                site_data = response.data;
                totle_zip = 0;
                one_site_url = "";
                site_ids = new Array();
                ll = 0;
                query_sid = "";
                jQuery.each(site_data, function (i, d) {
                    totle_zip = i;
                    if (d.site_id != "") {
                        if (ll > 0) {
                            query_sid += "," + d.site_id;
                        }
                        site_ids[ll] = d.site_id;
                        one_site_url = d.site_url;
                        website_name = d.website_name;
                        ll++;
                    }
                });
                const queryString = '?site_ids=' + site_ids.join(',');
                if (response.success == true) {
//                    console.log(site_ids)
                    if (site_ids.length <= 1) {
                        redirectionSite = website_name;
                    } else {
                        redirectionSite = one_site_url + "/locations" + queryString;
                    }
                } else {
                    redirectionSite = "";
                }
                if (redirectionSite) {
                    window.open(
                            redirectionSite,
                            '_self'
                            );
                } else {
                    $('#LocationNotFoundModal').modal('show');
                }
            }, error: function (data) {
                $('#LocationNotFoundModal').modal('show');
            }
        });
    });
    if ($(".locations_div").length > 0) {
        $('html, body').animate({
            scrollTop: $('.locations_div').offset().top - 250
        }, 'slow', );
    }
    //Career Result
//    console.log($('.career_opportunities_in_your_state_select'))
    var site_url = window.location.origin;
    $('.career_opportunities_in_your_state_select').on('change', function (e) {
        e.preventDefault();
        e.stopPropagation();
        var that = $(this);
        jQuery('<span class="career-dropdown-loader"></span>').insertAfter(jQuery(this));
        var url = pd_custom_elemetor_js.ajax_url;
        var type = that.attr('method');
        var state = that.val();
        $.ajax({
            url: url,
            type: 'POST',
            data: {
                action: pd_custom_elemetor_js.action2,
                security: pd_custom_elemetor_js.security2,
                data: {state: state}
            }, success: function (response) {
                if ($.cookie('careers_results') != null) {
                    $.cookie('careers_results', null, {path: '/'});
                }
                if (response.results.length > 4) {
                    $.cookie('careers_results', encodeURIComponent(state), {expires: 1, path: '/'});
                } else {
                    $.cookie('careers_results', encodeURIComponent(JSON.stringify(response)), {expires: 1, path: '/'});
                }
                document.location.href = site_url + "/careers-results/";
            }, error: function (data) {
                $.cookie('careers_results', null, {path: '/'});
                document.location.href = site_url + "/careers-results/";
            }
        });
    });
    var html = "";
    var cookieValue;
    if ($.cookie('careers_results')) {
        isJSONStr = isJSONString(decodeURIComponent($.cookie('careers_results')));
        var setTme = 200;
        if (isJSONStr) {
            cookieValue = JSON.parse(decodeURIComponent($.cookie('careers_results')));
        } else {
            setTme = 2000;
            $.ajax({
                url: pd_custom_elemetor_js.ajax_url,
                type: 'POST',
                data: {
                    action: pd_custom_elemetor_js.action2,
                    security: pd_custom_elemetor_js.security2,
                    data: {state: decodeURIComponent($.cookie('careers_results'))}
                }, success: function (response) {
                    cookieValue = response;
                }
            });
        }
        setTimeout(function () {
            if (cookieValue) {
                $("#career_message").text(cookieValue.state);
                if (cookieValue.results != null && cookieValue.results.length > 0) {
                    btn_text = $(".career_result_button_text").text();
                    $(cookieValue.results).each(function (i, d) {
                        if (d.email !== "") {
                            display_email = "";
                        } else {
                            display_email = "d-none";
                        }
                        if (d.phone) {
                            display_phone = "";
                        } else {
                            display_phone = "d-none";
                        }
                        if (d.address_heading) {
                            display_address_heading = "";
                        } else {
                            display_address_heading = "d-none";
                        }
                        if (d.city == "" && d.state == "" && d.street == "") {
                            display_city = "d-none";
                        } else {
                            display_city = "";
                        }
                        var phone_html = "";
                        if (typeof d.phone === 'string' || d.phone instanceof String) {
                            phone_html = '<a name="Phone Number" aria-label="Phone Number" href="tel:' + d.phone + '" class="d-block h5 no_hover_underline text-decoration-none word-break-style">' + d.phone + '</a>';

                        } else {
                            phone = d.phone;
                            phone.forEach(function (element) {
                                phone_html += '<a name="Phone Number" aria-label="Phone Number" href="tel:' + element.number + '" class="d-block h5 no_hover_underline text-decoration-none word-break-style">' + element.number + '</a>';
                            });

                        }
                        html += '<div class="col-lg-4 col-md-6 pb-lg-4 pb-2"> <div class="careers-results-card min_h_374 h-100 px-4 py-4 mr-md-2 ' + display_address_heading + '"><span class="d-block h4">' + d.address_heading + '</span><span class="d-block w-100 bc_color_tertiary_bg h_1 mt-2"></span><div class="media mt-4 ' + display_city + '"><i class="icon-location-plus2 bc_color_1 bc_text_19 bc_line_height_22"></i><div class="media-body pl-2"> <span class="d-block h5">' + d.street + ' <br>' + d.city + ', ' + d.state + '</span></div></div><div class="media mb-1"><i class="icon-mobile-screen-button3 bc_color_1 bc_text_16 bc_line_height_28 position-relative top_n2 ' + display_phone + '"></i><div class="media-body pl-2 ">' + phone_html + '</div></div><div class="media mb-1 ' + display_email + '"><i class="icon-envelope1 bc_color_1 bc_text_16 bc_line_height_28 position-relative top_n2"></i><div class="media-body pl-2 "><a name="Mail" aria-label="Mail" href="mailto:' + d.email + '" class="d-block h5 no_hover_underline text-decoration-none word-break-style">' + d.email + '</a></div></div><a name="Application Link" target="_blank" aria-label="Application Link" href="' + d.application_url + '" class="text-decoration-none no_hover_underline mt-3 d-block"><button class="btn btn-secondary w_303 p-0 w_sm_265 max_w_lg_100">' + btn_text + '<i class="icon-square-arrow-up-right4 ml-2"></i> </button></a></div></div>';
                    });
                } else {
                    html = '<div class="col-12 d-block"><span class="d-block h3 bc_color_secondary">Sorry, no current opportunities available in ' + cookieValue.state + '. Check back later, or search again above.</span></div>';
                }
            } else {
                html = '<div class="col-12 d-block"><span class="d-block h3 bc_color_secondary">Sorry, no current opportunities available in Check back later, or search again above.</span></div>';
            }
            $(".careers-results").html(html);
            var developmentOpportunities = jQuery(".developmentOpportunities-mobile").html();
            if (developmentOpportunities !== "" && jQuery(".sidedar-links-widget").length > 0) {
                jQuery(developmentOpportunities).insertBefore(jQuery(".sidedar-links-widget"), developmentOpportunities);
                jQuery(".developmentOpportunities-mobile").closest(".elementor-section").addClass("d-lg-block d-none");
                jQuery(".developmentOpportunities-mobile").html("");
            }
            if ($(".careers-results").length > 0) {
                if (window.matchMedia("(max-width: 990px)").matches) {
                    $('html, body').animate({
                        scrollTop: $('.careers-results').offset().top - 200
                    }, 'slow');
                } else {
                    $('html, body').animate({
                        scrollTop: $('.careers-results').offset().top - 300
                    }, 'slow');
                }
            }
        }, setTme);
    }
    function isJSONString(str) {
        try {
            JSON.parse(str);
            return true;
        } catch (error) {
            return false;
        }
    }

    //Team Script Start
    $(".read_bio_btn").click(function () {
        var data_count = jQuery(this).attr("data-count");
        console.log(data_count)
        scroll_top = 200;
        if ($(this).closest(".read_team_bio_card").hasClass("is-collapsed")) {
            class_name = "content-box";
            $(this).closest(".read_team_bio_card").removeClass("is-collapsed");
            $(this).closest(".read_team_bio_card").addClass("is-expanded");
            jQuery('html,body').animate({
                scrollTop: $(this).closest(".read_team_bio_card").find("." + class_name).offset().top - scroll_top
            }, 1500);
            $(this).closest(".read_team_bio_card").siblings().addClass("is-inactive");
            $(this).closest(".read_team_bio_card").find(".read_bio_btn_a").hide();
        } else {
            class_name = "read_team_bio_box";
            jQuery('html,body').animate({
                scrollTop: $(this).closest(".read_team_bio_card").find("." + class_name).offset().top - scroll_top
            }, 1500);
            var id_to_Scroll = $(this).closest(".read_team_bio_card");
            setTimeout(function () {
                id_to_Scroll.addClass("is-collapsed");
                id_to_Scroll.removeClass("is-expanded");
            }, 1000);
            $(this).closest(".read_team_bio_card").siblings().removeClass("is-inactive");
            $(this).closest(".read_team_bio_card").find(".read_bio_btn_a").show();
        }
    });
    //TEam Script End
// Create a new webpMachine instance
    var webpMachine = new window.webpHero.WebpMachine();

// Apply the polyfill to the entire document
    webpMachine.polyfillDocument();
    
    const viewMoreBtn = $('#viewMoreBtn');
    let currentIndex = 0;
    const itemsPerPage = 12;
    function showItems() {
        const container = $('.webpunch-wrapper');
        const items = $('.webpunch-review-div');
        for (let i = currentIndex; i < currentIndex + itemsPerPage; i++) {
            if (items[i]) {
                console.log(items[i])
                $(items[i]).css('display', "");
            }
        }
        currentIndex += itemsPerPage;
        jQuery(".loader-wheel").hide();
        // Hide "View More" button if all items are visible
        if (currentIndex >= items.length) {
            viewMoreBtn.parent().hide();
        }
    }

    // Initial display of items
    showItems();
});
function setupSwiperWithSpeedReset(mySwiper) {
    if (mySwiper[0]) {
        mySwiper = mySwiper[0];
    }
    if (mySwiper) {
        mySwiper.on('touchStart', function () {
            // Custom logic to change the slider speed during mouse drag
            mySwiper.params.speed = 400; // Change speed to 10 milliseconds during drag
            mySwiper.update(); // Update Swiper with the new speed
        });

        mySwiper.on('touchEnd', function () {
            setTimeout(function () {
                mySwiper.params.speed = 2000; // Reset speed to its original value (500 milliseconds)
                mySwiper.update(); // Update Swiper with the original speed
            }, 2000); // Adjust the timeout value as needed (e.g., 2000 milliseconds = 2 seconds)
        });
        var normalSpeed = 2000;
        jQuery('.swiper-button-next').on('click', function () {
            mySwiper.params.speed = 400; // Change speed to 500ms for next slide
            mySwiper.update(); // Update the Swiper instance
            setTimeout(function () {
                mySwiper.params.speed = normalSpeed; // Reset speed to normal speed
                mySwiper.update(); // Update the Swiper instance
            }, 500); // Reset speed after 500ms
        });

        jQuery('.swiper-button-prev').on('click', function () {
            mySwiper.params.speed = 400; // Change speed to 500ms for previous slide
            mySwiper.update(); // Update the Swiper instance
            mySwiper.autoplay.start();
            setTimeout(function () {
                mySwiper.params.speed = normalSpeed; // Reset speed to normal speed
                mySwiper.update(); // Update the Swiper instance
            }, 500); // Reset speed after 500ms
        });
        mySwiper.params.autoplay.disableOnInteraction = false;
        mySwiper.update();
    }
}
//Webpunch Script Start
function getMoreReviews(page, api) {
    var get_results = true;
    jQuery.ajax({
        dataType: "json",
        url: pd_custom_elemetor_js.ajax_url,
        type: "POST",
        data: {
            action: pd_custom_elemetor_js.webpunchAction,
            security: pd_custom_elemetor_js.securityWebpunch,
            data: {page: page,
                api: api
            }
        },
        success: function (data) {
            get_results = data.data.show_btn;
            jQuery("#viewMoreBtn").attr('data-show-btn', get_results);
            jQuery("#viewMoreBtn").attr('data-stop-script', data.data.stop_webpunch_ajax);
            jQuery("#viewMoreBtn").attr('data-no_data', data.data.no_data);
            if (page == 1) {
                jQuery('.webpunch-wrapper').append(data.data.html);
            } else {
                jQuery('.webpunch-feddback-div:last').after(data.data.html);
            }
        }
    });
    return get_results;
}
//Webpunch Script End
