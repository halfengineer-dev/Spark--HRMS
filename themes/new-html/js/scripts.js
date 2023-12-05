// common scripts
function createUrlWithParams(url) {
	var query = window.location.search.substring(1);
	var url = url + '?' + query;
	window.location = url;
}
(function () {
	"use strict";

	// Sidebar toggle

	jQuery('.menu-list > a').click(function () {

		var parent = jQuery(this).parent();
		var sub = parent.find('> ul');

		if (!jQuery('body').hasClass('sidebar-collapsed')) {
			if (sub.is(':visible')) {
				sub.slideUp(300, function () {
					parent.removeClass('nav-active');
					jQuery('.body-content').css({
						height: ''
					});
					adjustMainContentHeight();
				});
			} else {
				visibleSubMenuClose();
				parent.addClass('nav-active');
				sub.slideDown(300, function () {
					adjustMainContentHeight();
				});
			}
		}
		return false;
	});

	function visibleSubMenuClose() {

		jQuery('.menu-list').each(function () {
			var t = jQuery(this);
			if (t.hasClass('nav-active')) {
				t.find('> ul').slideUp(300, function () {
					t.removeClass('nav-active');
				});
			}
		});
	}




	function adjustMainContentHeight() {

		// Adjust main content height
		var docHeight = jQuery(document).height();
		if (docHeight > jQuery('.body-content').height())
			jQuery('.body-content').height(docHeight);
	}

	// add class mouse hover

	jQuery('.side-navigation > li').hover(function () {
		jQuery(this).addClass('nav-hover');
	}, function () {
		jQuery(this).removeClass('nav-hover');
	});

	function getCookie(cname) {
		var name = cname + "=";
		var decodedCookie = decodeURIComponent(document.cookie);
		var ca = decodedCookie.split(';');
		for (var i = 0; i < ca.length; i++) {
			var c = ca[i];
			while (c.charAt(0) == ' ') {
				c = c.substring(1);
			}
			if (c.indexOf(name) == 0) {
				return c.substring(name.length, c.length);
			}
		}
		return "";
	}

	// Toggle Menu

	jQuery('.toggle-btn').click(function () {

		var body = jQuery('body');

		var bodyposition = body.css('position');

		if (bodyposition != 'relative') {

			if (!body.hasClass('sidebar-collapsed')) {
				body.addClass('sidebar-collapsed');
				jQuery('.side-navigation ul').attr('style', '');

				$.ajax({
					url: base_url + "user/theme-param",
				})

			} else {
				body.removeClass('sidebar-collapsed chat-view');
				jQuery('.side-navigation li.active ul').css({
					display: 'block'
				});

				$.ajax({
					url: base_url + "user/theme-param",
				})

			}

		} else {

			if (body.hasClass('sidebar-open'))
				body.removeClass('sidebar-open');
			else
				body.addClass('sidebar-open');

			adjustMainContentHeight();
		}

		var owl = $("#news-feed").data("owlCarousel");
		owl.reinit();

	});

	searchform_reposition();

	jQuery(window).resize(function () {

		if (jQuery('body').css('position') == 'relative') {

			jQuery('body').removeClass('sidebar-collapsed');

		} else {

			jQuery('body').css({
				left: '',
				marginRight: ''
			});
		}

		searchform_reposition();

	});

	function searchform_reposition() {
		if (jQuery('.search-content').css('position') == 'relative') {
			jQuery('.search-content').insertBefore(
				'.sidebar-left-info .search-field');
		} else {
			jQuery('.search-content').insertAfter('.right-notification');
		}
	}

	// collapsible panel

	$('.panel .tools .t-collapse').click(function () {
		var el = $(this).parents(".panel").children(".panel-body");
		if ($(this).hasClass("fa-chevron-down")) {
			$(this).removeClass("fa-chevron-down").addClass("fa-chevron-up");
			el.slideUp(200);
		} else {
			$(this).removeClass("fa-chevron-up").addClass("fa-chevron-down");
			el.slideDown(200);
		}
	});

	// close panel
	$('.panel .tools .t-close').click(function () {
		$(this).parents(".panel").parent().remove();
	});

	// side widget close

	$('.side-w-close').on('click', function (ev) {
		ev.preventDefault();
		$(this).parents('.aside-widget').slideUp();
	});
	$('.info .add-people').on('click', function (ev) {
		ev.preventDefault();
		$(this).parents('.tab-pane').children('.aside-widget').slideDown();

	});

	// refresh panel

	$('.box-refresh')
		.on(
			'click',
			function (br) {
				br.preventDefault();
				$(
					"<div class='refresh-block'><span class='refresh-loader'><i class='fa fa-spinner fa-spin'></i></span></div>")
					.appendTo(
						$(this).parents('.tools').parents(
							'.panel-heading').parents(
								'.panel'));

				setTimeout(function () {
					$('.refresh-block').remove();
				}, 1000);

			});

})(jQuery);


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
			'url': "<?php echo Url::toRoute(['/pms/timer/stop'])?>/" + id,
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
$(".apps-dd").click(function () {
	$('.dropdown-apps').toggleClass('toggled');
});
