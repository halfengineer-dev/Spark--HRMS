<?php
   use app\assets\AppAsset;
   use yii\helpers\Url;
   use yii\helpers\Html;
   use app\models\Page;
   use yii\helpers\StringHelper;
   use app\components\gdpr\Gdpr;
   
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
      <?= Html::csrfMetaTags()?>
      <title><?= Html::encode($this->title); ?></title>
      <meta name="keywords" content="Promis">
      <meta name="description" content="Promis">
      <meta name="author" content="ToXSL Technologies Pvt. Ltd" />
      <!-- Set the viewport width to device width for mobile -->
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <link rel="shortcut icon" href="<?=$this->theme->getUrl ('img/favicon.png')?>">
      <link rel="stylesheet" href="<?php echo $this->theme->getUrl('css/font-awesome.css')?>">
      <link href="<?php echo $this->theme->getUrl('css/style.css')?>" rel="stylesheet" type="text/css">
      <link href="<?php echo $this->theme->getUrl('css/chrome.css')?>" rel="stylesheet" type="text/chrome">
      <link href="<?php echo $this->theme->getUrl('css/pe-icon-7-stroke.css')?>" rel="stylesheet" type="text/css">
      <script type="text/javascript" src="<?php echo $this->theme->getUrl('js/custom.js')?>"></script>
      <script type="text/javascript" src="<?php echo $this->theme->getUrl('js/jquery-migrate-3.0.0.min.js')?>"></script>
   </head>
   <body id="login-page" class="middle-layout no-nav-left no-nav-right  nav-top-fixed background-login     responsive remove-navbar front-layout   clearfix"
      data-active="login-page " data-smooth-scrolling="1">
      <?php $this->beginBody()?>
      <!-- Header Start -->
      <header class="header-2" id="header">
         <div class="top-menu-wrapper bg-white light-top-menu">
            <div class="container-fluid custom">
               <div class="header-container">
                  <div class="row">
                     <div class="top-nav nav-width  no-padd col-sm-4  ">
                        <div class="panel-header">
                           <div class="logo">
                              <a href="<?= Url::home();?>"> ProMIS.<span>ONE</span>
                              </a>
                           </div>
                        </div>
                        <!-- panel-header -->
                     </div>
                     <div class="mega-menu-wrapper horizontal-menu">
                        <!--Navbar-->
                        <nav class="navbar navbar-light light-blue lighten-4">
                           <!-- Navbar brand -->
                           <!-- Collapse button -->
                           <button class="navbar-toggler toggler-example" type="button"
                              data-toggle="collapse" data-target="#navbarSupportedContent1"
                              aria-controls="navbarSupportedContent1" aria-expanded="false"
                              aria-label="Toggle navigation">
                           <i class="fa fa-bars fa-1x"></i>
                           </button>
                           <!-- Collapsible content -->
                           <div class="collapse navbar-collapse"
                              id="navbarSupportedContent1">
                              <div class="mega-menu id=navbarSupportedContent1">
                                 <ul class="mega-ul nav custom-nav">
                                    <li class=""><a href="<?= Url::home();?>" class="mega-link">
                                       <span class="menu-text">Home</span>
                                       </a>
                                    </li>
                                    <li class=""><a href="<?= Url::toRoute('/features');?>"
                                       class="mega-link"> <span class="menu-text">Features</span></a></li>
                                    <li class=""><a href="<?= Url::toRoute('/site/pricing');?>"
                                       class="mega-link"> <span class="menu-text"> Pricing</span></a></li>
                                    <li class=""><a href="<?= Url::toRoute('/blog');?>"
                                       class="mega-link"> <span class="menu-text"> Blog</span></a></li>
                                    <li class=""><a href="<?= Url::toRoute('/contact-us');?>"
                                       class="mega-link"> <span class="menu-text">Contact Us</span></a></li>
                                    <li class=""><a
                                       href="<?= Url::toRoute(Yii::$app->user->loginUrl);?>"
                                       class="mega-link"> <span class="menu-text login">Login</span>
                                       </a>
                                    </li>
                                 </ul>
                                 <!-- Head menu search form ends -->
                              </div>
                           </div>
                        </nav>
                     </div>
                  </div>
               </div>
               <!-- container -->
            </div>
            <!-- primary-menu-wrapper -->
         </div>
      </header>
      <!-- Header Ends -->
      <!-- body content start-->
      <div class="main_wrapper">
         <?= $content?>
         <?= Gdpr::widget();?>
      </div>
      <!--body wrapper end-->
      <!-- Footer Start -->
      <footer class="footer-2" id="footer">
         <div class="container">
           
            <div class="row">
               <div class="col-sm-12">
                  <!-- Social -->
                  <!-- End Social -->
                  <!-- Copyright -->
                  <div class="copyright text-center">
                     <ul class="footer_bottom_ul">
                        <li><a href="<?php echo Url::toRoute(['/site/terms'])?>">
                           Terms of services</a>
                        </li>
                        <li><a href="<?php echo Url::toRoute(['/site/about'])?>"> About Us</a></li>
                        <li><a href="<?php echo Url::toRoute(['/site/privacy'])?>"> 
                           Privacy Policy</a>
                        </li>
                     </ul>
                     <ul class="social">
                        <li><a href="<?= Yii::$app->params['twitter']?>"><i
                           class="fa fa-twitter"></i></a></li>
                        <li><a href="<?= Yii::$app->params['facebook']?>"><i
                           class="fa fa-facebook"></i></a></li>
                        <li><a href="<?= Yii::$app->params['youtube']?>"><i
                           class="fa fa-youtube"></i></a></li>
                     </ul>
                      <div class="row text-center">
                     <p class="mb-0">&copy; 2016-<?php echo date('Y')?>  <a target="_blank"
                        href="<?= Url::home();?>"><?= Yii::$app->name ?></a> | All
                        Rights Reserved. Powered By <a target="_blank"
                           href="<?= Yii::$app->params['companyUrl'];?>"><?= Yii::$app->params['company']?></a>
                     </p>
             </div>
                  </div>
                  
                  <!--/ End Copyright -->
               </div>
            </div>
           
         </div>
      
      </footer>
      <!-- Footer END -->
      <!-- .vc_body END  -->
      <a id="back-top" href="#" data-action="backtop"	class="back-top visible"> <i class="fa fa-angle-up"> </i>
      </a>
      <!-- Javascript =============================================== -->
      <script type="text/javascript" 	src="<?php echo $this->theme->getUrl('js/custom.js')?>"></script>
      <script type="text/javascript">
         $(document).ready(function() {
          
          var $slider = $(".slider"),
              $slideBGs = $(".slide__bg"),
              diff = 0,
              curSlide = 0,
              numOfSlides = $(".slide").length-1,
              animating = false,
              animTime = 500,
              autoSlideTimeout,
              autoSlideDelay = 6000,
              $pagination = $(".slider-pagi");
          
          function createBullets() {
            for (var i = 0; i < numOfSlides+1; i++) {
              var $li = $("<li class='slider-pagi__elem'></li>");
              $li.addClass("slider-pagi__elem-"+i).data("page", i);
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
            autoSlideTimeout = setTimeout(function() {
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
              $(".slide-"+curSlide).addClass("active");
              setTimeout(function() {
                $slider.removeClass("animating");
                animating = false;
              }, animTime);
            }
            window.clearTimeout(autoSlideTimeout);
            $(".slider-pagi__elem").removeClass("active");
            $(".slider-pagi__elem-"+curSlide).addClass("active");
            $slider.css("transform", "translate3d("+ -curSlide*100 +"%,0,0)");
            $slideBGs.css("transform", "translate3d("+ curSlide*50 +"%,0,0)");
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
         
          
          $(document).on("click", ".slider-control", function() {
            if ($(this).hasClass("left")) {
              navigateLeft();
            } else {
              navigateRight();
            }
          });
          
          $(document).on("click", ".slider-pagi__elem", function() {
            curSlide = $(this).data("page");
            changeSlides();
          });
          
         });
      </script>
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
         	
         	
         			
         		function goToByScroll(dataslide) {
         			if (dataslide=="home"){
         				$('html,body').animate({scrollTop:0},1500, 'easeInOutQuint');	
         			} else {
         				$('html,body').animate({
         				   scrollTop: $('.slide-waypoint[data-waypoint="' + dataslide + '"]').offset().top
         				}, 1500, 'easeInOutQuint');				
         			}
         		}	
         
         });
         
         
      </script>
      <?php $this->endBody()?>
   </body>
   <?php $this->endPage()?>
</html>