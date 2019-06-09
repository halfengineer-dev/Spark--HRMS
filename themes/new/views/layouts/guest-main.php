<?php
use app\assets\AppAsset;
use app\models\User;
use yii\helpers\Html;
use yii\helpers\Url;
use app\modules\blog\models\Post;
use app\components\gdpr\Gdpr;

/* @var $this \yii\web\View */
/* @var $content string */

AppAsset::register($this);
?>
<?php $this->beginPage()?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
<meta name="viewport"
	content="width=device-width,initial-scale=1,maximum-scale=1">
<meta charset="<?= Yii::$app->charset ?>" />
    <?= Html::csrfMetaTags()?>
    <title> <?= Html::encode($this->title) ?></title>
    <?php $this->head()?>



<link rel="shortcut icon"
	href="<?= $this->theme->getUrl('img/favicon.ico')?>" type="image/png">

<!-- Plugins CSS -->
<link rel="stylesheet"
	href="<?php echo $this->theme->getUrl('css/font-awesome.css')?>">
<link rel="stylesheet"
	href="<?php echo $this->theme->getUrl('css/pe-icon-7-stroke.css')?>">
<link
	href="<?php echo $this->theme->getUrl('css/owl.carousel.min.css')?>"
	rel="stylesheet">

<!-- Theme CSS -->
<link id="theme-style" rel="stylesheet"
	href="<?php echo $this->theme->getUrl('assets/css/styles.css')?>">


</head>
<body class="home-page">
<?php $this->beginBody()?>
<!-- * Facebook Like button script starts -->

	<!-- ******HEADER****** -->
	<header id="header" class="header">
		<div class="container">
			<h1 class="logo pull-left">
				<a href="<?= Url::home();?>"><h3><?= Yii::$app->name ?></h3> </a>
			</h1>
			<!--//logo-->
			<nav id="main-nav" class="main-nav navbar-right" role="navigation">
				<div class="navbar-header">
					<button class="navbar-toggle" type="button" data-toggle="collapse"
						data-target="#navbar-collapse">
						<span class="sr-only">Toggle navigation</span> <span
							class="icon-bar"></span> <span class="icon-bar"></span> <span
							class="icon-bar"></span>
					</button>
					<!--//nav-toggle-->
				</div>
				<!--//navbar-header-->
				<div class="navbar-collapse collapse" id="navbar-collapse">
					<ul class="nav navbar-nav">
						<li
							class="<?php echo ( \Yii::$app->controller->id == 'site' && \Yii::$app->controller->action->id == 'index' ) ? 'active' : null; ?> nav-item"><a
							href="<?= Url::home();?>">Home</a></li>
						<li
							class="<?php echo ( \Yii::$app->controller->id == 'feature' && \Yii::$app->controller->action->id == 'index' ) ? 'active' : null; ?> nav-item"><a
							href="<?=Url::to(['/features']);?>">Features</a></li>

						<li
							class="<?php echo ( \Yii::$app->controller->id == 'site' && \Yii::$app->controller->action->id == 'pricing' ) ? 'active' : null; ?> nav-item"><a
							href="<?=Url::to(['/pricing']);?>">Pricing</a></li>

						<li
							class="<?php echo ( \Yii::$app->controller->id == 'content' && \Yii::$app->controller->action->id == 'index' ) ? 'active' : null; ?> nav-item"><a
							href="<?=Url::to(['/help']);?>">Help</a></li>

						<li
							class="<?php echo ( \Yii::$app->controller->id == 'blog' && \Yii::$app->controller->action->id == 'index' ) ? 'active' : null; ?> nav-item"><a
							href="<?=Url::to(['/blog']);?>">Blog</a></li>

						<li
							class="<?php echo ( \Yii::$app->controller->id == 'site' && \Yii::$app->controller->action->id == 'contact' ) ? 'active' : null; ?> nav-item"><a
							href="<?=Url::to(['/contact']);?>">Contact Us</a></li>


                            <?php   if(User::isGuest()){?>
						<li class="nav-item nav-item-cta last"><a
							href="<?php echo Url::to(['/user/signup']);?>"><button
									type="button" class="btn btn-cta btn-cta-primary">SignUp</button></a></li>
						<li class="nav-item nav-item-cta last"><a
							href="<?php echo Url::to(['/user/login']);?>"><button
									type="button" class="btn btn-cta btn-cta-primary">Login</button></a></li>

						<?php
                            } else {
                                ?>
							<li><a href="<?php echo Url::to(['/dashboard']);?>">Dashboard</a></li>


					<?php 	}?>


                        </ul>
					<!--//nav-->
				</div>
				<!--//navabr-collapse-->
			</nav>
			<!--//main-nav-->
		</div>
		<!--//container-->
	</header>
	<!--//header-->
            <?= Gdpr::widget();?>
	<!-- body content start-->
	<div class="main_wrapper">
                 <?= $content?>
        </div>
	<!--body wrapper end-->

	<footer>
		<div class="container">
			<div class="row">
				<div class="col-md-4 col-sm-3 col-xs-12">
					<div class="hk_about_us_wrapper">
						<div class="hk_footer_logo">
							<a href="<?= Url::home();?>">
								<h2 class="logo-promis">Promis.One</h2>
							</a>

						</div>
						<div class="hk_about_us">
							<p>
								promis.one allows organizations to manage their complete talent
								acquisition process within a single platform. <a
									href="<?php echo Url::to(['/aboutus']);?>" class="hk_read_more">Read
									More</a><br />
							</p>

						</div>

						<ul class="footer_social list-inline">

							<li><a href="https://www.facebook.com/jiTalent/" target="blank"><i
									class="fa fa-facebook"></i></a></li>
							<li><a href="https://plus.google.com/+Bemployable" target="blank"><i
									class="fa fa-google-plus"></i></a></li>
							<li><a href="https://twitter.com/jitalent" target="blank"><i
									class="fa fa-twitter"></i></a></li>
						</ul>
					</div>
				</div>

				<div class="col-md-4 col-sm-3">
					<div class="hk_footer_widgets">
						<div class="hk_widget_title headline ">
							<h4>Quick Links</h4>
						</div>
						<div class="hk_footer_links">
							<ul>
								<li><a href="<?php echo Url::to(['/terms']);?>">Terms of
										services</a></li>
								<li><a href="<?php echo Url::to(['/aboutus']);?>">About Us</a></li>
								<li><a href="<?php echo Url::to(['/privacy']);?>">Privacy Policy</a></li>

							</ul>
						</div>
					</div>
				</div>
				<div class="col-sm-4">
					<div class="main-title">
						<h3 class="form-panel">Newsletter</h3>
						<p class="para-form">Subscribe our newsletter for discount and
							coupon codes</p>
						<form>


							<input type="email" class="form-control" placeholder="Email">
							<button type="button" class="btn custom  btn-success">Subscribe</button>

						</form>
					</div>
				</div>

			</div>
		</div>

		<div class="hk_footer_wrapper hk_section_padding">
			<div class="container">
				<div class="row">


					<div class="col-md-4 col-sm-3">
						<div class="about-us">
							<div class="card text-center">
								<div class="card-header">About-Us</div>
								<div class="card-body">
									<h5 class="card-title">feature</h5>
									<p class="card-text">With supporting lead-in to additional content text below as a natural
										lead-in to additional content.</p>
										<h5 class="card-title">Detailes</h5>
									<p class="card-text">With supporting lead-in to additional content text below as a natural
										lead-in to additional content.</p>
										
										<img
							src="<?php
    echo $this->theme->getUrl('img/61247349_838319163200308_1561323768620515328_n.jpg')?>"
							alt="jiwebtech">
								<h5 class="card-title">Detailes</h5>
									<p class="card-text">With supporting lead-in to additional content text below as a natural
										lead-in to additional content.</p>
										<img
							src="<?php
    echo $this->theme->getUrl('img/img_1.png')?>"
							alt="jiwebtech" width="250px">
							<h5 class="card-title">feature</h5>
									<p class="card-text">With supporting lead-in to additional content text below as a natural
										lead-in to additional content.</p>
										<h5 class="card-title">Detailes</h5>
									<p class="card-text">With supporting lead-in to additional content text below as a natural
										lead-in to additional content.</p>
										
										<img
							src="<?php
    echo $this->theme->getUrl('img/61247349_838319163200308_1561323768620515328_n.jpg')?>"
							alt="jiwebtech">
								<h5 class="card-title">Detailes</h5>
									<p class="card-text">With supporting lead-in to additional content text below as a natural
										lead-in to additional content.</p>
										<img
							src="<?php
    echo $this->theme->getUrl('img/img_1.png')?>"
							alt="jiwebtech" width="250px">
										
							<div class="card-footer">End more</div>
								</div>
								
							</div>
						</div>
					</div>

					<div class="col-md-4 col-sm-3">
						<div class="hk_footer_widgets">
							<div class="hk_widget_title headline ">
								<h4>Recent Blog</h4>
							</div>
							<div class="hk_footer_links">
								<ul>
								<?php
        $recent = Post::findActive()->orderBy('id desc')
            ->limit(3)
            ->all();
        
        if ($recent) {
            ?>

<?php
            
            foreach ($recent as $blog) {
                ?>
								
									<li><a href="<?php echo $blog->url;?>">
											<div class="row">
												<div class="col-md-4">
													<div class="post-img">
									  <?php
                
                echo Html::img($blog->imageUrl, [
                    
                    'class' => 'img-responsive'
                ]);
                ?>
                </div>
												</div>
												<div class="col-md-8">
									 <?php
                
                echo $blog->title;
                ?>
									 </div>
											</div>
									</a></li>

								
								<?php
            }
        }
        ?></ul>
							</div>
						</div>
					</div>
					<div class="col-md-4 col-sm-3">
						<div class="hk_footer_widgets">
							<div class="hk_widget_title headline ">
								<h4>Contact Info</h4>
							</div>
							<div class="hk_footer_links">
								<ul>
									<li><span class=""></span><a href="#"> Promis.One </a></li>
									<li><a href="mailto:support@jiwebhosting.com"> <i
											class="fa circle fa-map-marker"></i> Promis.One Technologies LLP.
											C-127,Phase 8,<br> Industrial Area, Sector 72,
											Mohali, Punjab
									</a></li>

									<li><span class=""></span> <a href="tel:+91-9569227788"> <i
											class="fa  circle fa-phone"></i> +91-9569227788
									</a></li>

								</ul>
							</div>
						</div>
					</div>


				</div>
			</div>
		</div>
		<div class="container">
			<div class="row">
				<div class="col-md-12">
					<div class="hk_tiny_footer">
						<p>&copy; 2016-<?php echo date('Y')?>  <a target="_blank"
								href="<?= Url::home();?>"><?= Yii::$app->name ?></a> | All
							Rights Reserved. Powered By <a target="_blank"
								href="<?= Yii::$app->params['companyUrl'];?>"><?= Yii::$app->params['company']?></a>
						</p>
					</div>
				</div>
			</div>
		</div>
	</footer>
	<!-- Javascript -->
	<script
		src="<?php echo $this->theme->getUrl('js/owl.carousel.min.js')?>"></script>

	<!--[if !IE]>-->

	<!--<![endif]-->
    <?php $this->endBody()?>
    <!-- 	<script>
    	
	$(document).ready(function() {
		  function setHeight() {
		    windowHeight = $(window).innerHeight() -130;
		    $('.main_wrapper').css('min-height', windowHeight);
		  };
		  setHeight();
		  $(window).resize(function() {
		    setHeight();
		  });
	});
</script> -->

	<script type="text/javascript">
	
  $(".testimonials-wrapper.owl-carousel").owlCarousel({
    autoplay   : true,
    loop       : true,
    dots        : false,
    responsive : {

      0: {
        items:1
      },
      480: {
                 items:1
      },
      678: {
                items:1
      },
      992: {
                items :1
      },
      1160: {
                items: 2
      }
    }
  });
</script>

</body>
<?php $this->endPage()?>
</html>
