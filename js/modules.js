jQuery(document).ready(function($) {

    var header = $(".header-main-section");
    var offset = header.offset().top; // Get the position of .header-main-section

    $(window).on("scroll", function () {
        if ($(window).scrollTop() > offset) {
            header.addClass("is-cb-white");
        } else {
            header.removeClass("is-cb-white");
        }
    });

    // Change the input type to 'tel'
    $('.wpforms-form .is_phone_number > input').attr('type', 'tel');

    // Add phone number validation
    $('.wpforms-form .is_phone_number > input').on('input', function() {
        var phoneInput = $(this);
        var phonePattern = /^[+]?[0-9]{1,4}[.-\s]?(\(?[0-9]{1,3}\)?[.-\s]?)?[0-9]{1,4}[.-\s]?[0-9]{1,4}[.-\s]?[0-9]{1,9}$/;
        
        if (!phonePattern.test(phoneInput.val())) {
            phoneInput[0].setCustomValidity('Please enter a valid phone number.');
        } else {
            phoneInput[0].setCustomValidity('');
        }
    });

    //animation
    // Select all elements with the 'animate__animated' class
    const elements = $('.animate__animated');

    // Initially hide all elements
    elements.css('opacity', 0); // Elements are invisible at first

    const observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                const $target = $(entry.target);
                const animationName = $target.data('animation');
                const delay = $target.data('delay') || 0; // Get delay from data-delay attribute or default to 0

                // Check if the animation class is already added, to prevent re-triggering
                if (!$target.hasClass(animationName)) {
                    // Apply the delay before adding the animation class
                    $target.css('animation-delay', delay + 's'); // Set the delay in seconds

                    // Add the animation class and make the element visible
                    $target
                        .addClass(animationName)  // Add the animation class
                        .css('opacity', 1);      // Make it visible
                }

                // Stop observing once the animation is triggered (prevent re-triggering)
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 }); // Trigger when 10% of the element is visible

    // Observe each .animate__animated class
    elements.each(function () {
        observer.observe(this);
    });
    
    // Hide Header Menu Popup when clicked
    $("#close-popup").on('click', function() {
        $(".header-menu-popup").fadeOut(500, function() {
            $(this).hide(); // Ensure the popup is hidden after fadeOut
        });
    });

    $('.header-menu-popup') .on('click', function() {
        $(this).fadeOut(300, function() {
            $(this).hide(); // Ensure the popup is hidden after fadeOut
        });
    });

    // open header popup mobile menu
    $(".header-hamburger-menu").on('click', function() {
        $(".header-menu-popup").hide().slideDown(300); // Slide down and fade in the popup
    });

    function startCounter($el) {
        let min = parseInt($el.attr("data-min")) || 0;
        let max = parseInt($el.attr("data-max")) || 0;
        let duration = parseFloat($el.attr("data-duration")) * 1000 || 2000; // Convert to milliseconds
        let prefix = $el.attr("data-prefix") || "";
        let suffix = $el.attr("data-suffix") || "";
        let stepTime = duration / (max - min);
        
        let current = min;
        let counter = setInterval(function () {
          if (current >= max) {
            clearInterval(counter);
            current = max; // Ensure it ends exactly at max
          }
          $el.text(prefix + current + suffix);
          current++;
        }, stepTime);
      }
  
    // Observe visibility
    let observerBox = new IntersectionObserver(
    function (entries) {
        entries.forEach((entry) => {
        if (entry.isIntersecting) {
            let $el = $(entry.target).find(".step-counter-data");
            if (!$el.data("counting")) {
            $el.data("counting", true); // Ensure it runs only once
            startCounter($el);
            }
        }
        });
    },
    { threshold: 0.5 } // Start counting when 50% visible
    );

    $(".step-counter-box").each(function () {
        observerBox.observe(this);
    });
});