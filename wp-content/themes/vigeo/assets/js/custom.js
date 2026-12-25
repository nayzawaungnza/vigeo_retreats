// Write Your Js Here
jQuery(document).ready(function($){

    $('.vigeo-destination-wrapper .vigeo-destination-body .hide-in-destination').remove();

});

jQuery(function($){

    $(document.body).on('added_to_cart', function(){

        $('.vigeo-cart img').attr(
            'src',
            '<?php echo esc_js( get_stylesheet_directory_uri() . "/assets/images/Vigeo_Cart_Active.svg" ); ?>'
        );

    });

});
jQuery(document).ready(function($){
    $('.vigeo-carousel').each(function(){
        var $carousel = $(this);
        var slideToShow = $carousel.data('slide-to-show') || 3;
        var showArrows = $carousel.data('arrows') || true;
        
        $carousel.slick({
            slidesToShow: slideToShow,
            slidesToScroll: 1,
            arrows: false,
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
                arrows: false,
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
                arrows: false,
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
                arrows: false,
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
            var autoplay = $slider.data('autoplay') ;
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
                arrows: false,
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
// Vigeo Retreat Filter - Simple version without AJAX pagination
(function($) {
    'use strict';

    // Initialize multiselect
    function initMultiselect() {
        $('.vigeo-multiselect').each(function() {
            var $wrapper = $(this);
            var $btn = $wrapper.find('.vigeo-multiselect-btn');
            var $text = $wrapper.find('.vigeo-text');
            var $all = $wrapper.find('.vigeo-all');
            var $items = $wrapper.find('input[type="checkbox"]').not('.vigeo-all');

            if (!$text.data('default-text')) {
                $text.data('default-text', $text.text());
            }

            $wrapper.find('input[type="checkbox"]').each(function() {
                $(this).closest('.vigeo-option')
                    .toggleClass('selected', $(this).is(':checked'));
            });

            var selected = [];
            $items.each(function() {
                if ($(this).is(':checked')) {
                    selected.push($(this).siblings('span').text());
                }
            });

            if (selected.length > 0) {
                if (selected.length <= 5) {
                    $text.text(selected.join(', '));
                } else {
                    $text.text(selected.length + ' Selected');
                }
            }

            $btn.off('click').on('click', function(e) {
                e.stopPropagation();
                $('.vigeo-multiselect').not($wrapper).removeClass('active');
                $wrapper.toggleClass('active');
            });

            $(document).off('click').on('click', function(e) {
                if (!$(e.target).closest($wrapper).length) {
                    $wrapper.removeClass('active');
                }
            });

            $all.off('change').on('change', function() {
                if ($(this).is(':checked')) {
                    $items.prop('checked', false);
                    $items.closest('.vigeo-option').removeClass('selected');
                    $(this).closest('.vigeo-option').addClass('selected');
                    $text.text('View All');
                } else {
                    $(this).closest('.vigeo-option').removeClass('selected');
                    $text.text($text.data('default-text') || 'Select options');
                }
            });

            $items.off('change').on('change', function() {
                $(this).closest('.vigeo-option')
                    .toggleClass('selected', $(this).is(':checked'));

                $all.prop('checked', false);
                $all.closest('.vigeo-option').removeClass('selected');

                var selected = [];
                $items.each(function() {
                    if ($(this).is(':checked')) {
                        selected.push($(this).siblings('span').text());
                    }
                });

                if (selected.length === 0) {
                    $text.text($text.data('default-text') || 'Select options');
                } else if (selected.length <= 5) {
                    $text.text(selected.join(', '));
                } else {
                    $text.text(selected.length + ' Selected');
                }
            });
        });
    }

    // ============== FORM SUBMIT (WITHOUT AJAX) ==============
    function initFilterForm() {
        $('.vigeo-retreat-filter form').each(function() {
            var $form = $(this);
            
            // Normal form submit - page reload
            $form.off('submit').on('submit', function(e) {
                // Let the form submit normally (page reload)
                return true;
            });
        });
    }

    // Initialize
    $(document).ready(function() {
        initMultiselect();
        initFilterForm();
    });

    // Reinitialize on Elementor frontend load
    if (window.elementorFrontend) {
        $(window).on('elementor/frontend/init', function() {
            elementorFrontend.hooks.addAction('frontend/element_ready/vigeo_retreat_filter.default', function() {
                setTimeout(function() {
                    initMultiselect();
                    initFilterForm();
                }, 500);
            });
        });
    }

})(jQuery);

jQuery(function ($) {

    function initVigeoDependentSelect(context) {

        var $form = context || $(document);

        $form.find('.vigeo-i-am').each(function () {

            var $iam = $(this);
            var $looking = $iam.closest('form').find('.vigeo-i-am-looking');

            if (!$looking.length) {
                return;
            }

            // Save original options only once
            if (!$looking.data('original-options')) {
                $looking.data('original-options', $looking.find('option').clone());
            }

            function updateOptions() {

                var allOptions = $looking.data('original-options');
                var selectedIndex = $iam.prop('selectedIndex');

                var allowed = [0];

                switch (selectedIndex) {

                    // Retreat Leader / Teacher / Coach
                    case 1:
                        allowed = [0, 1, 2, 3, 10];
                        break;

                    // Wellness Venue / Property Owner
                    case 2:
                        allowed = [0, 4, 5, 6, 10];
                        break;

                    // Individual Traveler / Seeker
                    case 3:
                        allowed = [0, 7, 8, 9, 10];
                        break;

                    // Other
                    case 4:
                        allowed = [0, 10];
                        break;

                    default:
                        allowed = [0];
                }

                $looking.empty();

                allOptions.each(function (index) {
                    if ($.inArray(index, allowed) !== -1) {
                        $looking.append($(this).clone());
                    }
                });

                // reset selection
                $looking.prop('selectedIndex', 0).trigger('change');
            }

            // remove duplicate events
            $iam.off('change.vigeoDependent');

            // bind
            $iam.on('change.vigeoDependent', updateOptions);

            // first load
            updateOptions();

        });

    }

    // Initial page load
    initVigeoDependentSelect();

    // Fluent Forms AJAX loaded
    $(document).on('fluentform_rendering_complete', function (e, form) {
        initVigeoDependentSelect($(form));
    });

    // Backup (if form is injected dynamically)
    $(document).ajaxComplete(function () {
        initVigeoDependentSelect();
    });

});

// Vigeo Collaborator JS in custom.js file
// Vigeo Collaborator JS in custom.js file
(function($) {
    'use strict';

    $(document).ready(function() {
        // Use event delegation for dynamically loaded buttons
        $(document).on('click', '.load-more-collaborators', function(e) {
            e.preventDefault();
            
            var $button = $(this);
            var currentPage = parseInt($button.data('page'));
            var maxPages = parseInt($button.data('maxpages'));
            var postPerPage = parseInt($button.data('post-per-page'));
            var category = $button.data('category');
            var column = $button.data('column');
            var widgetId = $button.data('widget-id');
            var nextPage = currentPage + 1;
            
            console.log('currentPage:', currentPage);
            console.log('post per page', postPerPage);
            console.log('maxPages:', maxPages);
            console.log('nextPage:', nextPage);
            
            // Disable button and show loading state
            $button.text('Loading...').prop('disabled', true);
            
            $.ajax({
                url: vigeo_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'vigeo_load_more_collaborators',
                    page: currentPage,
                    posts_per_page: postPerPage,
                    category: category,
                    column: column,
                    widget_id: widgetId,
                    nonce: vigeo_ajax.nonce
                },
                success: function(response) {
                    if (response && response.trim() !== '') {
                        // Append new items to the specific container
                        var container = $('#collaborators-container-' + widgetId);
                        container.append(response);
                        
                        // Update button
                        $button.data('page', nextPage);
                        
                        // Check if we've reached max pages
                        if (nextPage >= maxPages) {
                            $button.remove();
                        } else {
                            $button.text('See More').prop('disabled', false);
                        }
                    } else {
                        $button.remove();
                    }
                },
                error: function(xhr, status, error) {
                    console.log('AJAX Error:', status, error);
                    console.log('Response:', xhr.responseText);
                    $button.text('Error loading').prop('disabled', true);
                }
            });
        });
    });

})(jQuery);

jQuery(document).ready(function($){

    $('.venue_name_40, .venue_description_2000, .accommodation_2000, .dining_2000, .the_location_2000, .the_nearby_1000').each(function(){

        let input = $(this);

        // Get max length from class name
        let className = input.attr('class');

        let match = className.match(/_(\d+)/);

        if(!match){
            return;
        }

        let maxLength = parseInt(match[1]);

        // Add counter
        let counter = $('<div class="char-count"></div>');

        input.closest('.ff-el-input--content').append(counter);


        function updateCount(){

            let currentLength = input.val().length;
            let remaining = maxLength - currentLength;

            counter.text(
                remaining + ' characters remaining'
            );

        }


        updateCount();


        input.on('input', function(){

            updateCount();

        });


    });

});

jQuery(function ($) {

    // ============================================
    // 1. ROOM TYPE DROPDOWN TOGGLE (Event Delegation)
    // ============================================
    
    $(document).on('click', '.cart-select-btn', function(e) {
        e.preventDefault();
        e.stopPropagation();

        const $field = $(this).closest('.cart-select-field');
        
        // Close all other dropdowns
        $('.cart-select-field').not($field).removeClass('is-open');
        
        // Toggle current dropdown
        $field.toggleClass('is-open');
    });

    // ============================================
    // 2. CLICK OUTSIDE - CLOSE DROPDOWNS
    // ============================================
    
    $(document).on('click', function(e) {
        if (!$(e.target).closest('.cart-select-field').length) {
            $('.cart-select-field').removeClass('is-open');
        }
    });

    // ============================================
    // 3. ROOM TYPE SELECTION (Event Delegation)
    // ============================================
    
    $(document).on('change', '.vigeo-room_type-radio', function() {
        const $field = $(this).closest('.cart-select-field');
        const $option = $(this).closest('.cart-option');
        
        // Get selected text and price
        const selectedText = $option.find('.room-type-name').text().trim();
        const selectedPrice = $(this).data('price');
        const priceCurrencySymbol = $(this).data('price-currency-symbol');
        
        // Escape HTML to prevent XSS
        const safeText = $('<div>').text(selectedText).html();
        const safePrice = Number(selectedPrice).toLocaleString();
        
        // Update button text
        $field.find('.cart-text')
            .html(
                safeText +
                ' <span class="selected-price">(+' + priceCurrencySymbol + ''+
                safePrice +
                ')</span>'
            )
            .addClass('selected');
        
        // AUTO HIDE DROPDOWN AFTER SELECTION
        $field.removeClass('is-open');
        
        // Check if all room types are selected
        if (typeof validateRoomTypes === 'function') {
            setTimeout(validateRoomTypes, 50);
        }
    });

    // ============================================
    // 4. ADDITIONAL SERVICES HANDLER
    // ============================================
    
    $(document).on('change', '.service-checkbox', function() {
        const $checkbox = $(this);
        const $item = $checkbox.closest('.additional-service-item');
        const $actionText = $item.find('.action-text');
        
        if ($checkbox.is(':checked')) {
            $item.addClass('is-checked');
            $actionText.text('REMOVE');
        } else {
            $item.removeClass('is-checked');
            $actionText.text('ADD');
        }
    });

    // ============================================
    // 5. RESTORE UI FUNCTION
    // ============================================
    
    function vigeoRestoreCartAddonUI($) {
        // Restore room type selections
        $('.cart-select-field').each(function() {
            const $field = $(this);
            const $checked = $field.find('.vigeo-room_type-radio:checked');
            
            if ($checked.length) {
                const selectedText = $checked
                    .closest('.cart-option')
                    .find('.room-type-name')
                    .text()
                    .trim();
                
                const selectedPrice = $checked.data('price');
                
                const safeText = $('<div>').text(selectedText).html();
                const safePrice = Number(selectedPrice).toLocaleString();
                const safeCurrencySymbol = $checked.data('price-currency-symbol');
                
                $field.find('.cart-text')
    .html(
        safeText +
        ' <span class="selected-price">(+'
        + safeCurrencySymbol
        + safePrice
        + ')</span>'
    )
    .addClass('selected');
            }
        });
        
        // Restore additional services
        $('.service-checkbox:checked').each(function() {
            const $item = $(this).closest('.additional-service-item');
            $item.addClass('is-checked');
            $item.find('.action-text').text('REMOVE');
        });
        
        // Check if all room types are selected
        if (typeof validateRoomTypes === 'function') {
            setTimeout(validateRoomTypes, 100);
        }
    }

    // ============================================
    // 6. INITIALIZE
    // ============================================
    
    vigeoRestoreCartAddonUI($);

    // ============================================
    // 7. RE-RESTORE AFTER AJAX UPDATES
    // ============================================
    
    $(document.body).on('updated_cart_totals updated_wc_div', function() {
        vigeoRestoreCartAddonUI(jQuery);
    });

});
// jQuery(function ($) {

//     // Initialize room type select fields
//     $('.cart-select-field').each(function () {
//         const $field = $(this);
//         const $button = $field.find('.cart-select-btn');
//         const $dropdown = $field.find('.cart-select-dropdown');
//         const $text = $field.find('.cart-text');

//         /*
//          * Open / Close dropdown - Fixed to work with multiple fields
//          */
//         $button.on('click', function(e) {
//             e.preventDefault();
//             e.stopPropagation();

//             const $currentField = $(this).closest('.cart-select-field');
            
//             // Close all other dropdowns
//             $('.cart-select-field').not($currentField).removeClass('is-open');
            
//             // Toggle current dropdown
//             $currentField.toggleClass('is-open');
//         });
//     });

//     /*
//      * Select room type - Fixed to work with multiple products
//      */
//     $(document).on('change', '.vigeo-room_type-radio', function() {
//         const $radio = $(this);
//         const $field = $radio.closest('.cart-select-field');
//         const $option = $radio.closest('.cart-option');
        
//         // Get selected text and price
//         const selectedText = $option.find('.room-type-name').text().trim();
//         const selectedPrice = $radio.data('price');

//         // Update the display text
//         const safeText = $('<div>').text(selectedText).html();
//         const safePrice = Number(selectedPrice).toLocaleString();

//         $field.find('.cart-text')
//             .html(safeText + ' <span class="selected-price">(+$' + safePrice + ')</span>')
//             .addClass('selected');

//         // Close dropdown
//         $field.removeClass('is-open');
//     });

//     /*
//      * Click outside - Fixed to work with multiple fields
//      */
//     $(document).on('click', function(e) {
//         if (!$(e.target).closest('.cart-select-field').length) {
//             $('.cart-select-field').removeClass('is-open');
//         }
//     });

//     /*
//      * Restore room type selection on page load
//      */
//     $('.cart-select-field').each(function() {
//         const $field = $(this);
//         const $checked = $field.find('.vigeo-room_type-radio:checked');

//         if ($checked.length) {
//             const text = $checked.closest('.cart-option').find('.room-type-name').text().trim();
//             const price = $checked.data('price');

//             const safeText = $('<div>').text(text).html();
//             const safePrice = Number(price).toLocaleString();

//             $field.find('.cart-text')
//                 .html(safeText + ' <span class="selected-price">(+$' + safePrice + ')</span>')
//                 .addClass('selected');
//         }
//     });

//     /*
//      * Additional services - Fixed to work with multiple products
//      */
//     $(document).on('change', '.service-checkbox', function() {
//         const $checkbox = $(this);
//         const $item = $checkbox.closest('.additional-service-item');
//         const $actionText = $item.find('.action-text');

//         if ($checkbox.is(':checked')) {
//             $item.addClass('is-checked');
//             $actionText.text('REMOVE');
//         } else {
//             $item.removeClass('is-checked');
//             $actionText.text('ADD');
//         }
//     });

//     /*
//      * Restore additional services on page load
//      */
//     $('.service-checkbox:checked').each(function() {
//         const $item = $(this).closest('.additional-service-item');
//         $item.addClass('is-checked');
//         $item.find('.action-text').text('REMOVE');
//     });

//     /*
//      * Main restore function - Fixed for multiple products
//      */
//     function vigeoRestoreCartAddonUI($) {
//         // Restore room types for all products
//         $('.cart-select-field').each(function() {
//             const $field = $(this);
//             const $checked = $field.find('.vigeo-room_type-radio:checked');

//             if ($checked.length) {
//                 const selectedText = $checked.closest('.cart-option').find('.room-type-name').text().trim();
//                 const selectedPrice = $checked.data('price');

//                 const safeText = $('<div>').text(selectedText).html();
//                 const safePrice = Number(selectedPrice).toLocaleString();

//                 $field.find('.cart-text')
//                     .html(safeText + ' <span class="selected-price">(+$' + safePrice + ')</span>')
//                     .addClass('selected');
//             }
//         });

//         // Restore additional services for all products
//         $('.service-checkbox:checked').each(function() {
//             const $item = $(this).closest('.additional-service-item');
//             $item.addClass('is-checked');
//             $item.find('.action-text').text('REMOVE');
//         });
//     }

//     // Initial restore
//     vigeoRestoreCartAddonUI($);

//     // Restore on cart updates
//     $(document.body).on('updated_cart_totals updated_wc_div', function() {
//         vigeoRestoreCartAddonUI(jQuery);
//     });

// });

jQuery(document).ready(function($) {
    'use strict';
    
    // Save Button - Save billing fields to localStorage or session
    $('#billing-save-btn').on('click', function() {
        var billingData = {};
        console.log('click billing save btn');
        // Get all billing field values
        $('.woocommerce-billing-fields__field-wrapper input, .woocommerce-billing-fields__field-wrapper select').each(function() {
            var fieldName = $(this).attr('name');
            if (fieldName) {
                billingData[fieldName] = $(this).val();
            }
        });
        
        // Save to localStorage (or you can use sessionStorage)
        localStorage.setItem('billing_data', JSON.stringify(billingData));
        
        // Show success message
        showNotification('Billing information saved successfully!', 'success');
        
        console.log('Saved Data:', billingData);
    });
    
    // Reset Button - Reset all fields to empty or default values
    $('#billing-reset-btn').on('click', function() {
        // Reset all input fields
        $('.woocommerce-billing-fields__field-wrapper input, .woocommerce-billing-fields__field-wrapper select').each(function() {
            var fieldType = $(this).attr('type');
            var fieldName = $(this).attr('name');
            
            // Don't reset email field (keep it as is)
            if (fieldName === 'billing_email') {
                return;
            }
            
            if (fieldType === 'checkbox' || fieldType === 'radio') {
                $(this).prop('checked', false);
            } else if (fieldType === 'select-one' || $(this).is('select')) {
                $(this).val('').trigger('change');
            } else {
                $(this).val('');
            }
        });
        
        // Also reset select2 fields
        $('.woocommerce-billing-fields__field-wrapper select').each(function() {
            if ($(this).hasClass('select2-hidden-accessible')) {
                $(this).val('').trigger('change');
            }
        });
        
        // Show notification
        showNotification('All fields have been reset!', 'info');
    });
    
    // Auto-load saved data on page load
    function loadSavedBillingData() {
        var savedData = localStorage.getItem('billing_data');
        if (savedData) {
            var billingData = JSON.parse(savedData);
            
            $.each(billingData, function(fieldName, fieldValue) {
                var field = $('[name="' + fieldName + '"]');
                if (field.length) {
                    if (field.is('select')) {
                        field.val(fieldValue).trigger('change');
                    } else if (field.attr('type') === 'checkbox' || field.attr('type') === 'radio') {
                        if (fieldValue) {
                            field.prop('checked', true);
                        }
                    } else {
                        field.val(fieldValue);
                    }
                }
            });
        }
    }
    
    // Load saved data if exists
    loadSavedBillingData();
    
    // Notification function
    function showNotification(message, type) {
        var noticeClass = 'woocommerce-info';
        var icon = 'ℹ️';
        
        if (type === 'success') {
            noticeClass = 'woocommerce-message';
            icon = '✅';
        } else if (type === 'error') {
            noticeClass = 'woocommerce-error';
            icon = '❌';
        } else if (type === 'info') {
            noticeClass = 'woocommerce-info';
            icon = 'ℹ️';
        }
        
        // Remove existing notices
        $('.billing-notice').remove();
        
        // Create notice
        var notice = $('<div class="billing-notice ' + noticeClass + '" style="margin-bottom: 15px; padding: 12px 20px;">' + icon + ' ' + message + '</div>');
        
        // Insert before billing actions
        $('.billing-actions').before(notice);
        
        // Auto-hide after 3 seconds
        setTimeout(function() {
            notice.fadeOut(500, function() {
                $(this).remove();
            });
        }, 3000);
    }
});
// Save to server (for logged in users)
$('#billing-save-btn').on('click', function() {
    var billingData = {};
    
    $('.woocommerce-billing-fields__field-wrapper input, .woocommerce-billing-fields__field-wrapper select').each(function() {
        var fieldName = $(this).attr('name');
        if (fieldName) {
            billingData[fieldName] = $(this).val();
        }
    });
    
    // AJAX request to save
    $.ajax({
        url: ajaxurl, // or your custom endpoint
        type: 'POST',
        data: {
            action: 'save_billing_data',
            billing_data: billingData,
            security: '<?php echo wp_create_nonce("save_billing_nonce"); ?>'
        },
        success: function(response) {
            if (response.success) {
                showNotification('Billing information saved successfully!', 'success');
            } else {
                showNotification('Error saving data!', 'error');
            }
        },
        error: function() {
            showNotification('Error saving data!', 'error');
        }
    });
});