// JavaScript Document
jQuery(document).ready(function ($) {

});


$(document).ready(function () {
    $('#back_btn').click(function () {
        history.go(-1);
    });
});

$(".sub-menu-list > a").click(function (e) {
    e.preventDefault();
    $('.sub-menu-list').removeClass('active');
    $(".sub-menu-list > ul").slideUp(300)
    if ($(this).next("ul").is(":hidden")) {
        $(this).next("ul").slideDown(300)
        $(this).closest('.sub-menu-list').addClass('active');
    } else {
        $(this).next("ul").slideUp(300)
    }
});
// Sidebar toggle
$(document).ready(function () {

    var $slider = $(".slider"),
        $slideBGs = $(".slide__bg"),
        diff = 0,
        curSlide = 0,
        numOfSlides = $(".slide").length - 1,
        animating = false,
        animTime = 500,
        autoSlideTimeout,
        autoSlideDelay = 6000,
        $pagination = $(".slider-pagi");

    function createBullets() {
        for (var i = 0; i < numOfSlides + 1; i++) {
            var $li = $("<li class='slider-pagi__elem'></li>");
            $li.addClass("slider-pagi__elem-" + i).data("page", i);
            if (!i) $li.addClass("active");
            $pagination.append($li);
        }
    };

    createBullets();

    function manageControls() {
        $(".slider-control").removeClass("inactive");
        if (!curSlide) $(".slider-control.left").addClass("inactive");
        if (curSlide === numOfSlides) $(".slider-control.right").addClass("inactive");
    };

    function autoSlide() {
        autoSlideTimeout = setTimeout(function () {
            curSlide++;
            if (curSlide > numOfSlides) curSlide = 0;
            changeSlides();
        }, autoSlideDelay);
    };

    autoSlide();

    function changeSlides(instant) {
        if (!instant) {
            animating = true;
            manageControls();
            $slider.addClass("animating");
            $slider.css("top");
            $(".slide").removeClass("active");
            $(".slide-" + curSlide).addClass("active");
            setTimeout(function () {
                $slider.removeClass("animating");
                animating = false;
            }, animTime);
        }
        window.clearTimeout(autoSlideTimeout);
        $(".slider-pagi__elem").removeClass("active");
        $(".slider-pagi__elem-" + curSlide).addClass("active");
        $slider.css("transform", "translate3d(" + -curSlide * 100 + "%,0,0)");
        $slideBGs.css("transform", "translate3d(" + curSlide * 50 + "%,0,0)");
        diff = 0;
        autoSlide();
    }

    function navigateLeft() {
        if (animating) return;
        if (curSlide > 0) curSlide--;
        changeSlides();
    }

    function navigateRight() {
        if (animating) return;
        if (curSlide < numOfSlides) curSlide++;
        changeSlides();
    }


    $(document).on("click", ".slider-control", function () {
        if ($(this).hasClass("left")) {
            navigateLeft();
        } else {
            navigateRight();
        }
    });

    $(document).on("click", ".slider-pagi__elem", function () {
        curSlide = $(this).data("page");
        changeSlides();
    });

});

$(document).ready(function () {

    $('a.btn-gallery').on('click', function (event) {
        event.preventDefault();

        var gallery = $(this).attr('href');

        $(gallery).magnificPopup({
            delegate: 'a',
            type: 'image',
            gallery: {
                enabled: true
            }
        }).magnificPopup('open');
    });

});

$(document).ready(function () {

    function goToByScroll(dataslide) {
        if (dataslide == "home") {
            $('html,body').animate({ scrollTop: 0 }, 1500, 'easeInOutQuint');
        } else {
            $('html,body').animate({
                scrollTop: $('.slide-waypoint[data-waypoint="' + dataslide + '"]').offset().top
            }, 1500, 'easeInOutQuint');
        }
    }

});



$(document).ready(function () {
    function setHeight() {
        windowHeight = $(window).innerHeight() - 40;
        $('.main_wrapper').css('min-height', windowHeight);
    }
    setHeight();
    $(window).resize(function () {
        setHeight();
    });


    $(document).delegate('#stop-btn', 'click', function () {
        var id = $('#model-id').val();
        $.ajax({
            'url': "/pms/timer/stop/" + id,
            'success': function (response) {
                if (response.status == "OK") {

                    $("#timer-run").html(response.html);
                    location.reload();
                }

            },
            'error': function (data) {
                console.log('data' + data);
                // alert(data);
            }
        });
    });
});

$(document).ready(function () {

    changeActiveClass();
    $(".child-list").find('span').contents().unwrap();

    $(document).on('click', '.header-section .toggle-btn', function () {
        changeActiveClass();
    })

    function changeActiveClass() {
        if ($('body').hasClass('sidebar-collapsed')) {
            var menu = $('.side-navigation .menu-list.active');
            if (menu.length >= 1) {
                menu.removeClass('active');
                menu.addClass('inactive');
            }
        } else {
            var menu = $('.side-navigation .menu-list.inactive');
            if (menu.length >= 1) {
                menu.removeClass('inactive');
                menu.addClass('active');
            }
        }
    }
});

$(".apps-dd").click(function () {
    $('.dropdown-apps').toggleClass('toggled');
});
