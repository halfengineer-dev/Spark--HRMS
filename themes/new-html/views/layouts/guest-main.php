<?php
use app\assets\AppAsset;
use app\components\gdpr\Gdpr;
use app\modules\contact\widgets\ChatScript;
use app\modules\seo\widgets\LogWidget;
use yii\helpers\Html;
use yii\helpers\Url;

AppAsset::register($this);
?>
<?php

$this->beginPage()?>
<!DOCTYPE html>
<html lang="en">
<head>
      <?php

$this->head()?>
      <meta charset="utf-8" />
      <?=Html::csrfMetaTags()?>
      <title><?=Html::encode($this->title);?></title>

<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="shortcut icon"
	href="<?=$this->theme->getUrl('img/favicon.png')?>">
<link rel="stylesheet"
	href="<?php

echo $this->theme->getUrl('css/font-awesome.css')?>">
<link href="<?php

echo $this->theme->getUrl('css/style.css')?>"
	rel="stylesheet" type="text/css">
<script type="text/javascript"
	src="<?php

echo $this->theme->getUrl('js/custom.js')?>"></script>
</head>
<body id="login-page" data-active="login-page "
	data-smooth-scrolling="1">
      <?php

$this->beginBody()?>
      <!----------------- Header Start--------------------- -->
	<header>
		<nav class="navbar navbar-expand-md bg-white">
			<div class="container-fluid">
				<div class="logo">
					<a href="<?=Url::home();?>" class="navbar-brand"><img
						src="<?php

echo $this->theme->getUrl('img/logo.png')?>"
						class="img-fluid" alt="logo"> </a>
				</div>
				<button class="navbar-toggler" type="button" data-toggle="collapse"
					data-target="#collapsibleNavbar">
					<span class="navbar-toggler-icon"></span>
				</button>
				<div class="collapse navbar-collapse" id="collapsibleNavbar">
					<ul
						class="nav navbar-nav ml-auto text-sm-center text-xs-center align-items-center">
						<li class=""><a href="<?=Url::home();?>" class="mega-link"> <span
								class="menu-text">Home</span>
						</a></li>
                     <?php

if (! defined('ENABLE_ERP')) {
                        ?>
                     <li class=""><a
							href="<?=Url::toRoute('/features');?>" class="mega-link"> <span
								class="menu-text">Features</span></a></li>
						<li class=""><a href="<?=Url::toRoute('/site/pricing');?>"
							class="mega-link"> <span class="menu-text"> Pricing</span></a></li>
						<li class=""><a href="<?=Url::toRoute('/blog');?>"
							class="mega-link"> <span class="menu-text"> Blog</span></a></li>
						<li class=""><a href="<?=Url::toRoute('/site/contact');?>"
							class="mega-link"> <span class="menu-text">Contact Us</span></a></li>
                        <?php

}
                    ?>
                     <li class=""><a
							href="<?=Url::toRoute(Yii::$app->user->loginUrl);?>"
							class="mega-link"> <span class="btn-theme btn">Login</span>
						</a></li>
					</ul>
				</div>
			</div>
		</nav>
	</header>
	<!---------------- Header Ends ---------------------->
	<!----------------- body content start----------------->
	<div class="main_wrapper">
         <?=$content?>
        <?=Gdpr::widget();?>
	</div>
	<!-------------body wrapper end------------------->
	<!-------------------- Footer Start ------------------->
	<?php if(Yii::$app->controller->action->id != 'login'){?>
	<footer>
		<div class="container">
			<div class="row">
				<div class="col-sm-12">
					<div class="copyright text-center">
						<ul class="footer_bottom_ul">
							<li><a href="<?php

echo Url::toRoute([
        '/site/terms'
    ])?>"> Terms
									of services</a></li>
							<li><a href="<?php

echo Url::toRoute([
        '/site/about'
    ])?>"> About
									Us</a></li>
							<li><a href="<?php

echo Url::toRoute([
        '/site/privacy'
    ])?>">
									Privacy Policy</a></li>
						</ul>
						<ul class="social">
							<li><a href="<?=Yii::$app->params['twitter']?>" target="_blank"><i
									class="fa fa-twitter"></i></a></li>
							<li><a href="<?=Yii::$app->params['facebook']?>" target="_blank"><i
									class="fa fa-facebook"></i></a></li>
							<li><a href="<?=Yii::$app->params['youtube']?>" target="_blank"><i
									class="fa fa-youtube"></i></a></li>
						</ul>
						<div class="row">
							<div class="col-md-12 text-center">
								<p class="mb-0">&copy; 2016-<?php

echo date('Y')?>  <a
										target="_blank" href="<?=Url::home();?>"><?=Yii::$app->name?></a>
									| All Rights Reserved. Powered By <a target="_blank"
										href="<?=Yii::$app->params['companyUrl'];?>"><?=Yii::$app->params['company']?></a>
								</p>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</footer>
	<?php }else{?>
  	<footer>
		<div class="container">
			<div class="row">
				<div class="col-sm-12">
					<div class="copyright text-center">
						<ul class="footer_bottom_ul">
							<li><a href="<?php

echo Url::toRoute([
        '/site/terms'
    ])?>"> Terms
									of services</a></li>
							<li><a href="<?php

echo Url::toRoute([
        '/site/about'
    ])?>"> About
									Us</a></li>
							<li><a href="<?php

echo Url::toRoute([
        '/site/privacy'
    ])?>">
									Privacy Policy</a></li>
						</ul>
						<ul class="social">
							<li><a href="<?=Yii::$app->params['twitter']?>" target="_blank"><i
									class="fa fa-twitter"></i></a></li>
							<li><a href="<?=Yii::$app->params['facebook']?>" target="_blank"><i
									class="fa fa-facebook"></i></a></li>
							<li><a href="<?=Yii::$app->params['youtube']?>" target="_blank"><i
									class="fa fa-youtube"></i></a></li>
						</ul>
						<div class="row">
							<div class="col-md-12 text-center">
								<p class="mb-0">&copy; 2016-<?php

echo date('Y')?>  <a
										target="_blank" href="<?=Url::home();?>"><?=Yii::$app->name?></a>
									| All Rights Reserved. Powered By <a target="_blank"
										href="<?=Yii::$app->params['companyUrl'];?>"><?=Yii::$app->params['company']?></a>
								</p>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</footer>
  <?php }?>
	<!-- Footer END -->
	<!-- .vc_body END  -->
	<a id="back-top" href="#" data-action="backtop"
		class="back-top visible"> <i class="fa fa-angle-up"> </i>
	</a>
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
      <?php

echo ChatScript::widget([
        'visible' => (YII_ENV == 'prod')
    ]);
    ?>
      <?php

echo LogWidget::widget([
        'visible' => (YII_ENV == 'prod')
    ])?>
      <?php

$this->endBody()?>
   </body>
   <?php

$this->endPage()?>
</html>