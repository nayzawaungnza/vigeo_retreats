// Write Your Js Here
jQuery(document).ready(function($){
    $('.vigeo-carousel').each(function(){
        var $carousel = $(this);
        var slideToShow = $carousel.data('slide-to-show') || 3;
        var showArrows = $carousel.data('arrows') || true;
        
        $carousel.slick({
            slidesToShow: slideToShow,
            slidesToScroll: 1,
            arrows: showArrows,
            dots: true,
            autoplay: true,
            autoplaySpeed: 3000,
            prevArrow: '<button type="button" class="slick-prev"><i class="fal fa-chevron-left"></i></button>',
            nextArrow: '<button type="button" class="slick-next"><i class="fal fa-chevron-right"></i></button>',
            responsive: [
                {
                    breakpoint: 992,
                    settings: {
                        slidesToShow: 2
                    }
                },
                {
                    breakpoint: 768,
                    settings: {
                        slidesToShow: 1
                    }
                }
            ]
        });
    });
});

// vigeo-retreats.js
(function($) {
    'use strict';

    // Initialize retreats slider
    function initRetreatsSlider() {
        $('.vigeo-blog-layout .vs-carousel').each(function() {
            var $carousel = $(this);
            
            // Get data attributes
            var slideToShow = parseInt($carousel.data('slide-to-show')) || 3;
            var slideToShowTablet = parseInt($carousel.data('slide-to-show-tablet')) || 2;
            var slideToShowMobile = parseInt($carousel.data('slide-to-show-mobile')) || 1;
            var showArrows = $carousel.data('arrows') === 'true' || true;
            
            // Destroy existing slick instance if any
            if ($carousel.hasClass('slick-initialized')) {
                $carousel.slick('unslick');
            }
            
            // Initialize slick slider
            $carousel.slick({
                slidesToShow: slideToShow,
                slidesToScroll: 2,
                arrows: showArrows,
                dots: true,
                infinite: true,
                autoplay: true,
                autoplaySpeed: 4000,
                pauseOnHover: true,
                speed: 600,
                prevArrow: '<button type="button" class="slick-prev"><i class="fas fa-chevron-left"></i></button>',
                nextArrow: '<button type="button" class="slick-next"><i class="fas fa-chevron-right"></i></button>',
                responsive: [
                    {
                        breakpoint: 1600,
                        settings: {
                            slidesToShow: slideToShow,
                            slidesToScroll: 2,
                            arrows: false,
                            dots: true
                        }
                    },
                    {
                        breakpoint: 1200,
                        settings: {
                            slidesToShow: slideToShow,
                            slidesToScroll: 2,
                            arrows: false,
                            dots: true
                        }
                    },
                    {
                        breakpoint: 992,
                        settings: {
                            slidesToShow: slideToShowTablet,
                            slidesToScroll: 2,
                            arrows: false,
                            dots: true
                        }
                    },
                    {
                        breakpoint: 576,
                        settings: {
                            slidesToShow: slideToShowMobile,
                            slidesToScroll: 2,
                            arrows: false,
                            dots: true
                        }
                    }
                ]
            });
        });
    }

    // Initialize on document ready
    $(document).ready(function() {
        initRetreatsSlider();
    });

    // Reinitialize on Elementor frontend load
    $(window).on('elementor/frontend/init', function() {
        elementorFrontend.hooks.addAction('frontend/element_ready/vigeoretreats.default', function() {
            initRetreatsSlider();
        });
    });

    // Also reinitialize when Elementor uses AJAX
    $(document).on('elementor/popup/show', function() {
        initRetreatsSlider();
    });

})(jQuery);
// Partner Showcase Slider
(function($) {
    'use strict';

    function initPartnerSlider() {
        $('.vigeo-partner-slider').each(function() {
            var $slider = $(this);
            
            // Get data attributes
            var slidesToShow = parseInt($slider.data('slides-to-show')) || 5;
            var slidesToShowTablet = parseInt($slider.data('slides-to-show-tablet')) || 3;
            var slidesToShowMobile = parseInt($slider.data('slides-to-show-mobile')) || 2;
            var autoplay = $slider.data('autoplay') === 'true';
            var autoplaySpeed = parseInt($slider.data('autoplay-speed')) || 3000;
            var infinite = $slider.data('infinite') === 'true';
            var dots = $slider.data('dots') === 'true';
            var arrows = $slider.data('arrows') === 'true';
            var pauseOnHover = $slider.data('pause-on-hover') === 'true';
            
            // Initialize slick slider
            $slider.find('.vigeo-partner-slider-track').slick({
                slidesToShow: slidesToShow,
                slidesToScroll: 1,
                autoplay: autoplay,
                autoplaySpeed: autoplaySpeed,
                infinite: infinite,
                dots: true,
                arrows: arrows,
                pauseOnHover: pauseOnHover,
                speed: 600,
                responsive: [
                    {
                        breakpoint: 992,
                        settings: {
                            slidesToShow: slidesToShowTablet,
                            slidesToScroll: 1
                        }
                    },
                    {
                        breakpoint: 576,
                        settings: {
                            slidesToShow: slidesToShowMobile,
                            slidesToScroll: 1,
                            arrows: false
                        }
                    }
                ]
            });
        });
    }

    // Initialize on document ready
    $(document).ready(function() {
        initPartnerSlider();
    });

    // Reinitialize on Elementor frontend load
    if (window.elementorFrontend) {
        $(window).on('elementor/frontend/init', function() {
            elementorFrontend.hooks.addAction('frontend/element_ready/vigeo_partner_showcase.default', function() {
                initPartnerSlider();
            });
        });
    }

})(jQuery);

// Team Carousel
(function($) {
    'use strict';

    function initTeamSlider() {
        $('.vigeo-team-carousel').each(function() {
            var $slider = $(this);
            
            var slidesToShow = parseInt($slider.data('slide-to-show')) || 4;
            var arrows = $slider.data('slick-arrows') === 'true';
            var autoplay = $slider.data('slick-autoplay') === 'true';
            var autoplaySpeed = parseInt($slider.data('slick-autoplay-speed')) || 3000;
            var infinite = $slider.data('slick-infinite') === 'true';
            var dots = $slider.data('slick-dots') === 'true';
            
            $slider.slick({
                slidesToShow: slidesToShow,
                slidesToScroll: 1,
                arrows: arrows,
                autoplay: autoplay,
                autoplaySpeed: autoplaySpeed,
                infinite: infinite,
                dots: true,
                speed: 600,
                responsive: [
                    {
                        breakpoint: 992,
                        settings: {
                            slidesToShow: Math.min(slidesToShow, 3)
                        }
                    },
                    {
                        breakpoint: 768,
                        settings: {
                            slidesToShow: Math.min(slidesToShow, 2)
                        }
                    },
                    {
                        breakpoint: 576,
                        settings: {
                            slidesToShow: 1,
                            arrows: false
                        }
                    }
                ]
            });
        });
    }

    $(document).ready(function() {
        initTeamSlider();
    });

    if (window.elementorFrontend) {
        $(window).on('elementor/frontend/init', function() {
            elementorFrontend.hooks.addAction('frontend/element_ready/vigeoteammember.default', function() {
                initTeamSlider();
            });
        });
    }

})(jQuery);
// Testimonial Slider
(function($) {
    'use strict';

    function initTestimonialSlider() {
        $('.vigeo-testi-slider').each(function() {
            var $slider = $(this);
            
            var slidesToShow = parseInt($slider.data('slide-to-show')) || 3;
            var autoplay = $slider.data('autoplay') === 'true';
            var autoplaySpeed = parseInt($slider.data('autoplay-speed')) || 3000;
            var infinite = $slider.data('infinite') === 'true';
            var dots = $slider.data('dots') === 'true';
            var arrows = $slider.data('arrows') === 'true';
            
            $slider.slick({
                slidesToShow: slidesToShow,
                slidesToScroll: 1,
                centerMode: true,
                centerPadding: '0px',
                autoplay: autoplay,
                autoplaySpeed: autoplaySpeed,
                infinite: true,
                dots: true,
                arrows: arrows,
                speed: 600,
                responsive: [
                    {
                        breakpoint: 992,
                        settings: {
                            slidesToShow: Math.min(slidesToShow, 2),
                            centerMode: true
                        }
                    },
                    {
                        breakpoint: 576,
                        settings: {
                            slidesToShow: 1,
                            centerMode: false,
                            arrows: false
                        }
                    }
                ]
            });
        });
    }

    $(document).ready(function() {
        initTestimonialSlider();
    });

    if (window.elementorFrontend) {
        $(window).on('elementor/frontend/init', function() {
            elementorFrontend.hooks.addAction('frontend/element_ready/vigeo_testimonial_slide.default', function() {
                initTestimonialSlider();
            });
        });
    }

})(jQuery);



// Vigeo Retreat Filter - Multiselect + AJAX
(function($) {
    'use strict';
$('.vigeo-multiselect').each(function () {

    var $wrapper = $(this);
    var $btn = $wrapper.find('.vigeo-multiselect-btn');
    var $text = $wrapper.find('.vigeo-text');
    var $all = $wrapper.find('.vigeo-all');
    var $items = $wrapper.find('input[type="checkbox"]').not('.vigeo-all');

    // Store default button text
    var defaultText = $text.text();

    // ----------------------------
    // Initialize selected classes
    // ----------------------------
    $wrapper.find('input[type="checkbox"]').each(function () {
        $(this).closest('.vigeo-option')
            .toggleClass('selected', $(this).is(':checked'));
    });

    // ----------------------------
    // Initialize button text
    // ----------------------------
    var selected = [];

    $items.each(function () {
        if ($(this).is(':checked')) {
            selected.push($(this).siblings('span').text());
        }
    });

    if (selected.length > 0) {

        if (selected.length <= 2) {
            $text.text(selected.join(', '));
        } else {
            $text.text(selected.length + ' Selected');
        }

    }

    // ----------------------------
    // Toggle dropdown
    // ----------------------------
    $btn.on('click', function (e) {
        e.stopPropagation();

        $('.vigeo-multiselect').not($wrapper).removeClass('active');
        $wrapper.toggleClass('active');
    });

    // ----------------------------
    // Close dropdown
    // ----------------------------
    $(document).on('click', function (e) {
        if (!$(e.target).closest($wrapper).length) {
            $wrapper.removeClass('active');
        }
    });

    // ----------------------------
    // View All
    // ----------------------------
    $all.on('change', function () {

        if ($(this).is(':checked')) {

            // Uncheck all items
            $items.prop('checked', false);
            $items.closest('.vigeo-option').removeClass('selected');

            // Select View All
            $(this).closest('.vigeo-option').addClass('selected');

            $text.text('View All');

        } else {

            $(this).closest('.vigeo-option').removeClass('selected');
            $text.text(defaultText);

        }

    });

    // ----------------------------
    // Multiple select
    // ----------------------------
    $items.on('change', function () {

        // Toggle selected class
        $(this).closest('.vigeo-option')
            .toggleClass('selected', $(this).is(':checked'));

        // Uncheck View All
        $all.prop('checked', false);
        $all.closest('.vigeo-option').removeClass('selected');

        var selected = [];

        $items.each(function () {

            if ($(this).is(':checked')) {
                selected.push($(this).siblings('span').text());
            }

        });

        if (selected.length === 0) {

            $text.text(defaultText);

        } else if (selected.length <= 2) {

            $text.text(selected.join(', '));

        } else {

            $text.text(selected.length + ' Selected');

        }

    });

});

    // ============== AJAX FILTER ==============
    function initAjaxFilter() {
        $('.vigeo-retreat-filter form').each(function() {
            var $form = $(this);
            var $section = $form.closest('.vigeo-blog-layout');
            var $results = $section.find('.vigeo-retreat-results');
            var widgetId = $section.data('widget-id');
            var postPerPage = $section.data('post-per-page') || 6;
            var isAjax = $form.data('ajax') === 'true';
            var isFiltering = false;

            if (!isAjax) return;

            // Handle form submit
            $form.on('submit', function(e) {
                e.preventDefault();
                
                if (isFiltering) return;
                isFiltering = true;
                
                // Show loader
                $results.addClass('vigeo-loading');
                $results.html('<div class="vigeo-loader"></div>');
                
                // Get selected values from all multiselect fields
                var country = [];
                $form.find('.vigeo-multiselect input[name="country[]"]:checked').each(function() {
                    country.push($(this).val());
                });

                var retreatType = [];
                $form.find('.vigeo-multiselect input[name="retreat_type[]"]:checked').each(function() {
                    retreatType.push($(this).val());
                });

                var duration = [];
                $form.find('.vigeo-multiselect input[name="duration[]"]:checked').each(function() {
                    duration.push($(this).val());
                });
                
                // Prepare data
                var data = {
                    action: 'vigeo_retreat_filter',
                    widget_id: widgetId,
                    posts_per_page: postPerPage,
                    paged: 1,
                    country: country,
                    retreat_type: retreatType,
                    duration: duration,
                    nonce: vigeoAjax.nonce
                };

                // AJAX request
                $.ajax({
                    url: vigeoAjax.ajaxurl,
                    type: 'POST',
                    data: data,
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            $results.removeClass('vigeo-loading');
                            $results.html(response.data.html);
                            
                            // Update pagination
                            if (response.data.pagination) {
                                $results.find('.vigeo-pagination-wrap').html(response.data.pagination);
                            }
                            
                            // Reinitialize multiselect after AJAX
                            reinitMultiselect();
                            
                            // Trigger custom event
                            $(document).trigger('vigeo:filter:loaded', [response]);
                        } else {
                            $results.removeClass('vigeo-loading');
                            $results.html('<p class="vigeo-retreat-empty">' + response.data.message + '</p>');
                        }
                        isFiltering = false;
                    },
                    error: function() {
                        $results.removeClass('vigeo-loading');
                        $results.html('<p class="vigeo-retreat-empty">Something went wrong. Please try again.</p>');
                        isFiltering = false;
                    }
                });
            });

            // Handle reset
            $form.find('.vigeo-filter-reset').on('click', function(e) {
                e.preventDefault();
                $form.find('input[type="checkbox"]').prop('checked', false);
                $form.find('.vigeo-multiselect .vigeo-text').each(function() {
                    var $wrapper = $(this).closest('.vigeo-multiselect');
                    var defaultText = $wrapper.find('.vigeo-multiselect-btn .vigeo-text').data('default-text') || 'Select options';
                    $(this).text(defaultText);
                });
                $form.submit();
            });
        });
    }

    // Reinitialize Multiselect after AJAX
    function reinitMultiselect() {
        $('.vigeo-multiselect').each(function() {

            var $wrapper = $(this);
            var $btn = $wrapper.find('.vigeo-multiselect-btn');
            var $text = $wrapper.find('.vigeo-text');
            var $all = $wrapper.find('.vigeo-all');
            var $items = $wrapper.find('input[name="country[]"]');

            // Store default text
            if (!$text.data('default-text')) {
                $text.data('default-text', $text.text());
            }

            // Toggle dropdown
            $btn.on('click', function(e) {
                e.stopPropagation();

                $('.vigeo-multiselect').not($wrapper).removeClass('active');
                $wrapper.toggleClass('active');
            });

            // Close when click outside
            $(document).on('click', function(e) {
                if (!$(e.target).closest($wrapper).length) {
                    $wrapper.removeClass('active');
                }
            });

            // View All
            $all.on('change', function() {

                if ($(this).is(':checked')) {
                    $items.prop('checked', false);
                    $text.text('View All');
                }

            });

            // Multiple select
            $items.on('change', function() {

                $all.prop('checked', false);

                var selected = [];

                $items.each(function() {

                    if ($(this).is(':checked')) {
                        selected.push($(this).siblings('span').text());
                    }

                });

                if (selected.length === 0) {

                    $text.text($text.data('default-text') || 'Select options');
                    $all.prop('checked', true);

                } else if (selected.length <= 2) {

                    $text.text(selected.join(', '));

                } else {

                    $text.text(selected.length + ' Selected');

                }

            });

        });
    }

    // AJAX Pagination
    function initAjaxPagination() {
        $(document).on('click', '.vigeo-pagination-wrap a.page-numbers', function(e) {
            e.preventDefault();
            
            var $link = $(this);
            var $section = $link.closest('.vigeo-blog-layout');
            var $results = $section.find('.vigeo-retreat-results');
            var $form = $section.find('.vigeo-filter-form');
            var widgetId = $section.data('widget-id');
            var postPerPage = $section.data('post-per-page') || 6;
            var isAjax = $form.data('ajax') === 'true';
            
            if (!isAjax) return;
            
            // Get page number from link
            var url = $link.attr('href');
            var page = 1;
            if (url) {
                var match = url.match(/\/page\/(\d+)/);
                if (match) {
                    page = parseInt(match[1]);
                }
            }
            
            // Get selected values from all multiselect fields
            var country = [];
            $form.find('.vigeo-multiselect input[name="country[]"]:checked').each(function() {
                country.push($(this).val());
            });

            var retreatType = [];
            $form.find('.vigeo-multiselect input[name="retreat_type[]"]:checked').each(function() {
                retreatType.push($(this).val());
            });

            var duration = [];
            $form.find('.vigeo-multiselect input[name="duration[]"]:checked').each(function() {
                duration.push($(this).val());
            });
            
            // Show loader
            $results.addClass('vigeo-loading');
            $results.html('<div class="vigeo-loader"></div>');
            
            // Prepare data
            var data = {
                action: 'vigeo_retreat_filter',
                widget_id: widgetId,
                posts_per_page: postPerPage,
                paged: page,
                country: country,
                retreat_type: retreatType,
                duration: duration,
                nonce: vigeoAjax.nonce
            };

            // AJAX request
            $.ajax({
                url: vigeoAjax.ajaxurl,
                type: 'POST',
                data: data,
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        $results.removeClass('vigeo-loading');
                        $results.html(response.data.html);
                        reinitMultiselect();
                        $('html, body').animate({
                            scrollTop: $section.offset().top - 100
                        }, 300);
                    } else {
                        $results.removeClass('vigeo-loading');
                        $results.html('<p class="vigeo-retreat-empty">' + response.data.message + '</p>');
                    }
                },
                error: function() {
                    $results.removeClass('vigeo-loading');
                    $results.html('<p class="vigeo-retreat-empty">Something went wrong. Please try again.</p>');
                }
            });
        });
    }

    // Initialize
    $(document).ready(function() {
        initAjaxFilter();
        initAjaxPagination();
    });

    // Reinitialize on Elementor frontend load
    if (window.elementorFrontend) {
        $(window).on('elementor/frontend/init', function() {
            elementorFrontend.hooks.addAction('frontend/element_ready/vigeo_retreat_filter.default', function() {
                setTimeout(function() {
                    initAjaxFilter();
                    initAjaxPagination();
                }, 500);
            });
        });
    }

})(jQuery);




jQuery(function ($) {

    $('.cart-select-field').each(function () {

        const $field = $(this);

        const $button = $field.find('.cart-select-btn');
        const $dropdown = $field.find('.cart-select-dropdown');
        const $text = $field.find('.cart-text');

        /*
         * Open / Close dropdown
         */
        // $button.on('click', function (e) {

        //     e.preventDefault();
        //     e.stopPropagation();

        //     $('.cart-select-field')
        //         .not($field)
        //         .removeClass('is-open');

        //     $field.toggleClass('is-open');

        // });
        $(document).on(
'click',
'.cart-select-btn',
function(e){

    e.preventDefault();
    e.stopPropagation();

    const $field = $(this)
        .closest('.cart-select-field');


    $('.cart-select-field')
        .not($field)
        .removeClass('is-open');


    $field.toggleClass('is-open');

});


        /*
         * Select room type
         */
//         $dropdown.on(
//     'change',
//     'input[type="radio"]',
//     function () {

//         const selectedText = $(this)
//             .closest('.cart-option')
//             .find('.room-type-name')
//             .text()
//             .trim();

//         const selectedPrice = $(this)
//             .data('price');

//         $text.html(
//             selectedText +
//             ' <span class="selected-price">(+$' +
//             Number(selectedPrice).toLocaleString() +
//             ')</span>'
//         );

//         $text.addClass('selected');

//         $field.removeClass('is-open');

//     }
// );

//     });

$(document).on(
'change',
'.vigeo-room_type-radio',
function(){

    const $field = $(this)
        .closest('.cart-select-field');


    const selectedText = $(this)
        .closest('.cart-option')
        .find('.room-type-name')
        .text()
        .trim();


    const selectedPrice = $(this)
        .data('price');


    $field.find('.cart-text')
        .html(
            selectedText +
            ' <span class="selected-price">(+$' +
            Number(selectedPrice).toLocaleString() +
            ')</span>'
        )
        .addClass('selected');


    $field.removeClass('is-open');


});

    /*
     * Click outside
     */
    $(document).on('click', function (e) {

        if (
            !$(e.target).closest('.cart-select-field').length
        ) {

            $('.cart-select-field')
                .removeClass('is-open');

        }

    });

});
jQuery(function ($) {


$('.cart-select-field').each(function(){

    const $field = $(this);

    const $checked = $field.find(
        '.vigeo-room_type-radio:checked'
    );


    if($checked.length){

        const text = $checked
            .closest('.cart-option')
            .find('.room-type-name')
            .text()
            .trim();


        const price = $checked.data('price');


        $field.find('.cart-text')
            .html(
                text +
                ' <span class="selected-price">(+$' +
                Number(price).toLocaleString() +
                ')</span>'
            )
            .addClass('selected');

    }


});


});
jQuery(function ($) {

    $(document).on('change', '.service-checkbox', function () {

        const $checkbox = $(this);
        const $item = $checkbox.closest('.additional-service-item');
        const $actionText = $item.find('.action-text');

        if ($checkbox.is(':checked')) {

            // Add selected class
            $item.addClass('is-checked');

            // Change ADD → REMOVE
            $actionText.text('REMOVE');

        } else {

            // Remove selected class
            $item.removeClass('is-checked');

            // Change REMOVE → ADD
            $actionText.text('ADD');

        }

    });

});
jQuery(function ($){


$('.service-checkbox:checked').each(function(){

    const $item = $(this)
        .closest('.additional-service-item');


    $item.addClass('is-checked');


    $item.find('.action-text')
        .text('REMOVE');


});


});

function vigeoRestoreCartAddonUI($) {


    /*
     * Restore room type
     */
    $('.cart-select-field').each(function(){

        const $field = $(this);

        const $checked = $field.find(
            '.vigeo-room_type-radio:checked'
        );


        if($checked.length){

            const selectedText = $checked
                .closest('.cart-option')
                .find('.room-type-name')
                .text()
                .trim();


            const selectedPrice = $checked.data('price');


            $field.find('.cart-text')
                .html(
                    selectedText +
                    ' <span class="selected-price">(+$' +
                    Number(selectedPrice).toLocaleString() +
                    ')</span>'
                )
                .addClass('selected');

        }

    });



    /*
     * Restore additional services
     */
    $('.service-checkbox:checked').each(function(){

        const $item = $(this)
            .closest('.additional-service-item');


        $item.addClass('is-checked');


        $item.find('.action-text')
            .text('REMOVE');


    });


}
jQuery(function($){

    vigeoRestoreCartAddonUI($);

});
jQuery(document.body).on(
    'updated_cart_totals updated_wc_div',
    function(){

        vigeoRestoreCartAddonUI(jQuery);

    }
);