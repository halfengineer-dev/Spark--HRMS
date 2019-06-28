<?php
use app\assets\AppAsset;
use yii\helpers\Url;
use yii\helpers\Html;
use app\models\Page;
use yii\helpers\StringHelper;

AppAsset::register($this);
?>

<?php $this->beginPage()?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />
<?php $this->head()?>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>ProMIS.ONE - Site</title>
<meta name="keywords" content="Promis">
<meta name="description" content="Promis">
<meta name="author" content="ToXSL Technologies Pvt. Ltd" />
<!-- Set the viewport width to device width for mobile -->
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- Fav and touch icons -->

<link rel="shortcut icon" href="/themes/promis/img/favicon.png">


<!-- CSS -->

<!-- Bootstrap & FontAwesome & Entypo CSS -->

<link
	href="<?php echo $this->theme->getUrl('css/new/bootstrap.min.css')?>"
	rel="stylesheet" type="text/css">
<link
	href="<?php echo $this->theme->getUrl('css/font-awesome.min.css')?>"
	rel="stylesheet" type="text/css">
<link href="<?php echo $this->theme->getUrl('css/font-entypo.css')?>"
	rel="stylesheet" type="text/css">
<link href="<?php echo $this->theme->getUrl('css/fonts.css')?>"
	rel="stylesheet" type="text/css">



<!-- Plugin CSS -->

<link
	href="<?php echo $this->theme->getUrl('plugins/jquery-ui/jquery-ui.custom.min.css')?>"
	rel="stylesheet" type="text/css">
<link
	href="<?php echo $this->theme->getUrl('plugins/prettyPhoto-plugin/css/prettyPhoto.css')?>"
	rel="stylesheet" type="text/css">
<link
	href="<?php echo $this->theme->getUrl('plugins/isotope/css/isotope.css')?>"
	rel="stylesheet" type="text/css">
<link
	href="<?php echo $this->theme->getUrl('plugins/pnotify/css/jquery.pnotify.css')?>"
	rel="stylesheet" type="text/css">
<link
	href="<?php echo $this->theme->getUrl('plugins/google-code-prettify/prettify.css')?>"
	rel="stylesheet" type="text/css">
<link href="<?php echo $this->theme->getUrl('css/fonts.css')?>"
	rel="stylesheet" type="text/css">
<link
	href="<?php echo $this->theme->getUrl('plugins/mCustomScrollbar/jquery.mCustomScrollbar.css')?>"
	rel="stylesheet" type="text/css">
<link
	href="<?php echo $this->theme->getUrl('plugins/tagsInput/jquery.tagsinput.css')?>"
	rel="stylesheet" type="text/css">
<link
	href="<?php echo $this->theme->getUrl('plugins/bootstrap-switch/bootstrap-switch.css')?>"
	rel="stylesheet" type="text/css">
<link
	href="<?php echo $this->theme->getUrl('plugins/daterangepicker/daterangepicker-bs3.css')?>"
	rel="stylesheet" type="text/css">
<link
	href="<?php echo $this->theme->getUrl('plugins/bootstrap-timepicker/bootstrap-timepicker.min.css')?>"
	rel="stylesheet" type="text/css">
<link
	href="<?php echo $this->theme->getUrl('plugins/colorpicker/css/colorpicker.css')?>"
	rel="stylesheet" type="text/css">
<link
	href="<?php echo $this->theme->getUrl('plugins/layerslider/css/layerslider.css')?>"
	rel="stylesheet" type="text/css">
<link
	href="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/magnific-popup.min.css"
	rel="stylesheet" type="text/css">
<link rel="stylesheet"
	href="<?php echo $this->theme->getUrl('css/font-awesome.css')?>">
<!-- Specific CSS -->
<link href="<?php echo $this->theme->getUrl('css/new/animate.css')?>"
	rel="stylesheet" type="text/css">
<!-- Theme CSS -->
<link href="<?php echo $this->theme->getUrl('css/theme.min.css')?>"
	rel="stylesheet" type="text/css">
<link href="<?php echo $this->theme->getUrl('css/chrome.css')?>"

	rel="stylesheet" type="text/chrome">
<!-- chrome only css -->


<!-- Responsive CSS -->
<link
	href="<?php echo $this->theme->getUrl('css/theme-responsive.min.css')?>"
	rel="stylesheet" type="text/css">

<!-- for specific page in style css -->

<!-- for specific page responsive in style css -->


<!-- Custom CSS -->
<link href="<?php echo $this->theme->getUrl('css/custom.css')?>"
	rel="stylesheet" type="text/css">

<script type="text/javascript" src='https://promis.one/assets/ee010479/jquery.js'></script>


<!-- Head SCRIPTS -->
<script type="text/javascript"
	src="<?php echo $this->theme->getUrl('js/modernizr.js')?>"></script>
<script type="text/javascript"
	src="<?php echo $this->theme->getUrl('js/mobile-detect.min.js')?>"></script>
<script type="text/javascript"
	src="<?php echo $this->theme->getUrl('js/mobile-detect-modernizr.js')?>"></script>

<script type="text/javascript"
	src="<?php echo $this->theme->getUrl('js/custom.js')?>"></script>
<!-- HTML5 shim and Respond.js IE8 support of HTML5 elements and media queries -->
<!--[if lt IE 9]>
      <script type="text/javascript" src="js/html5shiv.js"></script>
      <script type="text/javascript" src="js/respond.min.js"></script>     
    <![endif]-->

</head>

<body id="login-page"
	class="middle-layout no-nav-left no-nav-right  nav-top-fixed background-login     responsive remove-navbar front-layout   clearfix"
	data-active="login-page " data-smooth-scrolling="1">     
<?php $this->beginBody()?>
<div class="vd_body">

		<!-- Header Start -->
		<header class="header-2" id="header">
			<div class="vd_top-menu-wrapper vd_bg-white light-top-menu">
				<div class="container">
					<div class="vd_top-nav vd_nav-width  no-padd col-sm-4  ">
						<div class="vd_panel-header">
							<div class="logo">
								<a href="<?= Url::home();?>"> ProMIS.<span>ONE</span>

								</a>
							</div>
							<!-- logo -->
							<div class="vd_panel-menu visible-sm visible-xs">
								<span class="menu visible-xs" data-action="submenu"> <i
									class="fa fa-bars"></i>
								</span>
							</div>
							<!-- vd_panel-menu -->
						</div>
						<!-- vd_panel-header -->

					</div>
					<div class="vd_container">
						<div class="row">
							<div class="col-sm-12 col-xs-12">
								<div class="vd_mega-menu-wrapper horizontal-menu">
									<div class="vd_mega-menu">
										<ul class="mega-ul nav custom-nav">
											<li class=""><a href="<?= Url::home();?>" class="mega-link">
													<span class="menu-text">Home</span>
											</a></li>
											<li class=""><a href="<?= Url::toRoute('/features');?>"
												class="mega-link"> <span class="menu-text">Features</span></a></li>
											<li class=""><a href="<?= Url::toRoute('/site/pricing');?>"
												class="mega-link"> <span class="menu-text"> Pricing</span></a></li>
											<li class=""><a href="<?= Url::toRoute('/blog');?>"
												class="mega-link"> <span class="menu-text"> Blog</span></a></li>
											<li class=""><a href="<?= Url::toRoute('/site/demo');?>"
												class="mega-link"> <span class="menu-text"> Demo</span></a></li>
											<li class=""><a
												href="<?= Url::toRoute(Yii::$app->user->loginUrl);?>"
												class="mega-link"> <span class="menu-text">Login</span>
											</a></li>
										</ul>
										<!-- Head menu search form ends -->
									</div>
								</div>
							</div>



						</div>
					</div>
				</div>
				<!-- container -->
			</div>
			<!-- vd_primary-menu-wrapper -->

		</header>
		<!-- Header Ends -->


		<!-- body content start-->
		<div class="main_wrapper">
                 <?= $content?>
        </div>
		<!--body wrapper end-->

			<!-- Footer Start -->
		<footer class="footer-2" id="footer">
			<div class="container">
				<div class="row">
					<div class=" col-sm-4 single-footer-widget">
						<div class="single-footer-widget">
							<div class="logo">
								<a href="/promis-one-1066/" class=""> ProMIS.<span>ONE</span>

								</a>
							</div>
							
							<div class="hk_footer">
<?php
    $about = Page::findActive()->where([
        'type_id' => Page::TYPE_ABOUT_US
    ])->one();
    
    ?>
                           
							<p class="logo-para">
								<?php
                        if ($about != null)
                            echo strip_tags(StringHelper::truncate($about->description, 330, '...'));?><a class="read-more" href="<?php
        echo Url::toRoute([
            '/site/about'
        ])?>"> Read more..</a>
							</p>
</div>
						</div>
					</div>
								<div class="col-md-2">
				<div class="hk_footer_widgets">
							<div class="hk_widget_title headline ">
								<h4>Quick Links</h4>
							</div>
							<div class="hk_footer">
								<ul>
									<li><a href="<?php
        echo Url::toRoute([
            '/site/terms'
        ])?>"> > Terms of services</a></li>
									<li><a href="<?php
        echo Url::toRoute([
            '/site/about'
        ])?>"> > About Us</a></li>
									<li><a href="<?php
        echo Url::toRoute([
            '/site/privacy'
        ])?>"> > Privacy Policy</a></li>

								</ul>
							</div>
						</div>
							
</div>
						<div class="col-md-3">
						<div class="hk_footer_widgets">
							<div class="hk_widget_title headline ">
								<h4>Recent Blog</h4>
							</div>
							<div class="hk_footer_links hk_footer">
								<ul>
		<?php
        $recent = \app\modules\blog\models\Post::findActive()->orderBy('id desc')
            ->limit(3)
            ->all();
        
        if ($recent) {
            foreach ($recent as $blog) {
                ?>
								
									<li><a href="<?php echo $blog->url;?>">
											<div class="row">
												<div class="col-md-3 pr0">
													<div class="post-img-1">
														<?php
                
                                        echo Html::img($blog->imageUrl, [
                                            'class' => 'media-object'
                                        ]);
                                        ?>


													</div>
												</div>
												<div class="col-md-9">
													<p class="para-sub"><?php
                
                echo $blog->title;
                ?>
</p>
												</div>
											</div>
									</a></li>
						<?php
            }
        }
        ?>

								</ul>
							</div>
						</div>
							
						</div>
						<div class="col-md-3">
							<div class="widget">
								<h4>Subscribe to our newsletter</h4>
								<p class="para-subscribe">You can trust us. we only send offers,
									not a single spam.</p>
							</div>
							<div class="d-flex relativediv">
								<input class="form-control" name="EMAIL"
									placeholder="Email address" type="email">
								<button class="genric-btn btn">Subscribe</button>
							</div>
						</div>
						</div>
						
								<div class="row">
									<div class="col-12">
										<!-- Social -->
										
										<!-- End Social -->
										<!-- Copyright -->
										
											<div class="copyright text-center">
											<ul class="social">
											<li><a href="<?= Yii::$app->params['twitter']?>"><i class="fa fa-twitter"></i></a></li>
											<li><a href="<?= Yii::$app->params['facebook']?>"><i class="fa fa-facebook"></i></a></li>
											<li><a href="<?= Yii::$app->params['youtube']?>"><i class="fa fa-youtube"></i></a></li>
										</ul>
											</div>
											<div class="row text-center">
                                					<p>&copy; 2016-<?php echo date('Y')?>  <a target="_blank"
                                							href="<?= Url::home();?>"><?= Yii::$app->name ?></a> | All Rights
                                						Reserved. Powered By <a target="_blank"
                                							href="<?= Yii::$app->params['companyUrl'];?>"><?= Yii::$app->params['company']?></a>
                                					</p>
                                			</div>										
										<!--/ End Copyright -->
									</div>
								</div>
							</div>
						</div>
						

				</div>
			</div>



				
		</footer>
		<!-- Footer END -->

	</div>
	<!-- .vc_body END  -->
	<a id="back-top" href="#" data-action="backtop"
		class="vd_back-top visible"> <i class="fa  fa-angle-up"> </i>
	</a>


	<!--
<a class="back-top" href="#" id="back-top"> <i class="icon-chevron-up icon-white"> </i> </a> -->

	<!-- Javascript =============================================== -->

	<script type="text/javascript"
		src='<?php echo $this->theme->getUrl('plugins/jquery-ui/jquery-ui.custom.min.js')?>'></script>
	<script type="text/javascript"
		src="<?php echo $this->theme->getUrl('plugins/jquery-ui-touch-punch/jquery.ui.touch-punch.min.js')?>"></script>

	<script type="text/javascript"
		src="<?php echo $this->theme->getUrl('js/caroufredsel.js')?>"></script>
	<script type="text/javascript"
		src="<?php echo $this->theme->getUrl('js/plugins.js')?>"></script>

	<script type="text/javascript"
		src="<?php echo $this->theme->getUrl('plugins/breakpoints/breakpoints.js')?>"></script>
	<script type="text/javascript"
		src="<?php echo $this->theme->getUrl('plugins/dataTables/jquery.dataTables.min.js')?>"></script>
	<script type="text/javascript"
		src="<?php echo $this->theme->getUrl('plugins/prettyPhoto-plugin/js/jquery.prettyPhoto.js')?>"></script>

	<script type="text/javascript"
		src="<?php echo $this->theme->getUrl('plugins/mCustomScrollbar/jquery.mCustomScrollbar.concat.min.js')?>"></script>
	<script type="text/javascript"
		src="<?php echo $this->theme->getUrl('plugins/tagsInput/jquery.tagsinput.min.js')?>"></script>
	<script type="text/javascript"
		src="<?php echo $this->theme->getUrl('plugins/bootstrap-switch/bootstrap-switch.min.js')?>"></script>
	<script type="text/javascript"
		src="<?php echo $this->theme->getUrl('plugins/blockUI/jquery.blockUI.js')?>"></script>
	<script type="text/javascript"
		src="<?php echo $this->theme->getUrl('plugins/pnotify/js/jquery.pnotify.min.js')?>"></script>

	<script type="text/javascript"
		src="<?php echo $this->theme->getUrl('js/theme.js')?>"></script>
	<script type="text/javascript"
		src="<?php echo $this->theme->getUrl('js/custom.js')?>"></script>

	<!-- Specific Page Scripts Put Here -->
	<script type="text/javascript"
		src="<?php echo $this->theme->getUrl('plugins/stellar/jquery.stellar.js')?>"></script>
	<script type="text/javascript"
		src="<?php echo $this->theme->getUrl('plugins/waypoints/waypoints.min.js')?>"></script>
	<script type="text/javascript"
		src="<?php echo $this->theme->getUrl('plugins/jquery-easing/jquery.easing.1.3.js')?>"></script>

	<script
		src="<?php echo $this->theme->getUrl('plugins/layerslider/js/greensock.js')?>"
		type="text/javascript"></script>
	<!-- LayerSlider script files -->
	<script
		src="<?php echo $this->theme->getUrl('plugins/layerslider/js/layerslider.transitions.js')?>"
		type="text/javascript"></script>
	<script
		src="<?php echo $this->theme->getUrl('plugins/layerslider/js/layerslider.kreaturamedia.jquery.js')?>"
		type="text/javascript"></script>

	<script
		src="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/jquery.magnific-popup.min.js"
		type="text/javascript"></script>
	<script type="text/javascript">
$(document).ready(function() {

	$('a.btn-gallery').on('click', function(event) {
		event.preventDefault();
		
		var gallery = $(this).attr('href');
    
		$(gallery).magnificPopup({
      delegate: 'a',
			type:'image',
			gallery: {
				enabled: true
			}
		}).magnificPopup('open');
	});
	
});
</script>

	<script type="text/javascript">
$(document).ready(function() {
	
	"use strict";
	
	var options = { 
		type: "POST",
		url:  $("#contact-form-widget").attr('action'),
		dataType: "json",
		success: function(data) {
			if (data.response == "success") {
				$("#contact-form-result div").addClass('hidden');
				$("#contact-form-result #success").removeClass('hidden');						
			} else if (data.response == "error") {
				$("#contact-form-result div").addClass('hidden');
				$("#contact-form-result #error").removeClass('hidden');	
				$("#contact-form-result #error").append(data.message);				
			} else if (data.response == "empty") {
				$("#contact-form-result div").addClass('hidden');
				$("#contact-form-result #empty").removeClass('hidden');						
			} else if (data.response == "unexpected") {
				$("#contact-form-result div").addClass('hidden');
				$("#contact-form-result #unexpected").removeClass('hidden');						
			}	
			$("#contact-form-widget").find('#contact-form-submit #spin').remove();
			$("#contact-form-widget").find('#contact-form-submit').removeClass('disabled').removeAttr('disabled').blur();	 

			$("#contact-form-widget").fadeOut(500, function(){
				$('#contact-form-result').fadeIn(500);
			});										
		},
		error: function() {
				$("#contact-form-result div").addClass('hidden');
				$("#contact-form-result #unexpected").removeClass('hidden');	
		}
	}; 	
	
	$("#contact-form-widget").validate({
		submitHandler: function(form) {			
			$(form).find('#contact-form-submit').prepend('<i id="spin" class="fa fa-spinner fa-spin mgr-10"></i>').addClass('disabled').attr('disabled');			
			$(form).ajaxSubmit(options);			
		},
		success: function(form){	
		}
	});	
	
	
	   $(".vd_testimonial .vd_carousel").carouFredSel({
			prev:{
				button : function()
				{
					return $(this).parent().parent().children('.vd_carousel-control').children('a:first-child')
				}
			},
			next:{
				button : function()
				{
					return $(this).parent().parent().children('.vd_carousel-control').children('a:last-child')
				}
			},		
			scroll: {
				fx: "crossfade",
				onBefore: function(){
						var target = "#front-1-clients";
						$(target).css("transition","all .5s ease-in-out 0s");				
					if ($(target).hasClass("vd_bg-soft-yellow")){						
						$(target).removeClass("vd_bg-soft-yellow");
						$(target).addClass("vd_bg-soft-red");		
					} else
					if ($(target).hasClass("vd_bg-soft-red")){						
						$(target).removeClass("vd_bg-soft-red");
						$(target).addClass("vd_bg-soft-blue");		
					} else
					if ($(target).hasClass("vd_bg-soft-blue")){						
						$(target).removeClass("vd_bg-soft-blue");
						$(target).addClass("vd_bg-soft-green");		
					} else
					if ($(target).hasClass("vd_bg-soft-green")){						
						$(target).removeClass("vd_bg-soft-green");
						$(target).addClass("vd_bg-soft-yellow");		
					} 					
				}
			},
			width: "auto",
			height: "responsive",
			responsive: true
			
		});
		
	    var slide = $('.slide-waypoint');		
		
		//Setup waypoints plugin
		slide.waypoint(function(direction) {
	//  		alert('Direction example triggered scrolling ' + direction);
			//cache the variable of the data-waypoint attribute associated with each slide
			var dataslide = $(this).attr('data-waypoint');
	
	
	
			//If the user scrolls up change the navigation link that has the same data-waypoint attribute as the slide to active and 
			//remove the active class from the previous navigation link 
/*			if (direction === 'down') {	
				resetActive();
				$('.vc_primary-menu  ul li a[data-waypoint="' + dataslide + '"]').parent().addClass('active');		
			}
			else {
				resetActive();
				$('.vc_primary-menu  ul li a[data-waypoint="' + dataslide + '"]').parent().prev().addClass('active');						
			}
			*/
	
		},{offset:0});		
		


		$(".feature-item, .vd_gallery .gallery-item").css("opacity",0);	
		
		
		$("#front-1-services").waypoint(function () {	
			$(".feature-1").delay().queue(function () {
				$('.feature-1').addClass("animated fadeInRightBig");				
			});	
			$(".feature-3").delay(200).queue(function () {
				$('.feature-3').addClass("animated fadeInRightBig");				
			});	
			$(".feature-5").delay(400).queue(function () {
				$('.feature-5').addClass("animated fadeInRightBig");				
			});	
			$(".feature-2").delay(600).queue(function () {
				$('.feature-2').addClass("animated fadeInRightBig");				
			});	
			$(".feature-4").delay(800).queue(function () {
				$('.feature-4').addClass("animated fadeInRightBig");				
			});	
			$(".feature-6").delay(1000).queue(function () {
				$('.feature-6').addClass("animated fadeInRightBig");				
			});																			
		
		}, 	{ offset: 600	});
			
		
		
		//Create a function that will be passed a slide number and then will scroll to that slide using jquerys animate. The Jquery
		//easing plugin is also used, so we passed in the easing method of 'easeInOutQuint' which is available throught the plugin.
		function goToByScroll(dataslide) {
			if (dataslide=="home"){
				$('html,body').animate({scrollTop:0},1500, 'easeInOutQuint');	
			} else {
				$('html,body').animate({
				   scrollTop: $('.slide-waypoint[data-waypoint="' + dataslide + '"]').offset().top
				}, 1500, 'easeInOutQuint');				
			}
		}	

		
		$('.vd_top-menu-wrapper .horizontal-menu .nav > li >  a[data-waypoint]').click(function (e) {		
			e.preventDefault();
			
			var dataslide = $(this).attr('data-waypoint');
			goToByScroll(dataslide);		
		});		
		
		jQuery("#layerslider").layerSlider({
			responsive: false,
			responsiveUnder: 1280,
			layersContainer: 1280,
			skin: 'noskin',
			hoverPrevNext: false,
			skinsPath: 'plugins/layerslider/skins/'
		});		
});


</script>


<?php $this->endBody()?>
</body>
<?php $this->endPage()?>
</html>
