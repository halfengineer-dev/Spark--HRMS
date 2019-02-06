<?php
use app\assets\AppAsset;
use app\models\User;
use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this \yii\web\View */
/* @var $content string */

$this->title = yii::$app->name;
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
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head()?>


<link rel="shortcut icon"
	href="<?= $this->theme->getUrl('img/favicon.ico')?>" type="image/png">

<!-- Global CSS -->
<link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro"
	rel="stylesheet">
<!-- Plugins CSS -->
<link rel="stylesheet"
	href="<?php echo $this->theme->getUrl('css/font-awesome.css')?>">
<link rel="stylesheet"
	href="<?php echo $this->theme->getUrl('css/pe-icon-7-stroke.css')?>">
<link rel="stylesheet"
	href="<?php echo $this->theme->getUrl('assets/plugins/animate-css/animate.min.css')?>">
<link rel="stylesheet"
	href="<?php echo $this->theme->getUrl('assets/plugins/flexslider/flexslider.css')?>">


<!-- Theme CSS -->
<link id="theme-style" rel="stylesheet"
	href="<?php echo $this->theme->getUrl('assets/css/styles.css')?>">
<!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
<!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->

</head>
<body class="home-page">
<?php $this->beginBody()?>
<!-- * Facebook Like button script starts -->

	<!-- ******HEADER****** -->
	<header id="header" class="header">
		<div class="container">
			<h1 class="logo pull-left">
				<a href="<?= Url::home();?>"> <img
					src="<?= $this->theme->getUrl('img/new.png');?>" width="130px"
					alt="jipanel">
				</a>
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
							class="<?php echo ( \Yii::$app->controller->id == 'site' && \Yii::$app->controller->action->id == 'features' ) ? 'active' : null; ?> nav-item"><a
							href="<?=Url::to(['/features']);?>">Features</a></li>
						<li
							class="<?php echo ( \Yii::$app->controller->id == 'site' && \Yii::$app->controller->action->id == 'pricing' ) ? 'active' : null; ?> nav-item"><a
							href="<?=Url::to(['/pricing']);?>">Pricing</a></li>

						<li
							class="<?php echo ( \Yii::$app->controller->id == 'site' && \Yii::$app->controller->action->id == 'contact' ) ? 'active' : null; ?> nav-item"><a
							href="<?=Url::to(['/contactus']);?>">Contact Us</a></li>

                            <?php   if(User::isGuest()){?>
						<li class="nav-item nav-item-cta last"><a
							href="<?php echo Url::to(['user/signup']);?>"><button
									type="button" class="btn btn-cta btn-cta-primary">SignUp</button></a></li>
						<li class="nav-item nav-item-cta last"><a
							href="<?php echo Url::to(['user/login']);?>"><button
									type="button" class="btn btn-cta btn-cta-primary">Login</button></a></li>

						<?php
                            } else {
                                ?>
							<li><a class="btn btn-cta btn-cta-primary"
							href="<?php echo Url::to(['/dashboard']);?>">Dashboard</a></li>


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



	<!-- body content start-->
	<div class="main_wrapper">
                 <?= $content?>
        </div>
	<!--body wrapper end-->

	<footer>
		<div class="hk_footer_wrapper hk_section_padding">
			<div class="container">
				<div class="row">
					<div class="col-md-3 col-sm-4 col-xs-12">
						<div class="hk_about_us_wrapper">
							<div class="hk_footer_logo">
								<img class="hk_svg"
									src="<?= $this->theme->getUrl('img/new.png');?>" alt="jipanel"
									style="width: 120px;">
							</div>
							<div class="hk_about_us">
								<p>jiPanel is a project management portal for today's complex
									workplace, especially for organizations.</p>
								<a href="<?php echo Url::to(['/aboutus']);?>"
									class="hk_read_more">Read More</a>
							</div>
						</div>
					</div>
					<div class="col-md-4 col-sm-4 col-xs-12 col-md-offset-2">
						<div class="hk_footer_widgets">
							<div class="hk_widget_title headline ">
								<h4>Quick Links</h4>
							</div>
							<div class="hk_footer_links q-links">
								<ul>
									<li><a href="<?php echo Url::to(['/terms']);?>">Terms of
											services</a></li>
									<li><a href="<?php echo Url::to(['/aboutus']);?>">About Us</a></li>
									<li><a href="<?php echo Url::to(['/privacy']);?>">privacy
											Policy</a></li>

								</ul>
							</div>
						</div>
					</div>
					<div class="col-md-2 col-sm-4 col-xs-12 col-md-offset-1">
						<div class="hk_footer_widgets hk_footer_social">
							<div class="hk_widget_title headline ">
								<h4>Contact With Us</h4>
							</div>
							<div class="hk_footer_links hk_social">
								<ul>
									<li><a href="tel:9569227788"><span class="fa fa-phone"></span>
											<p>+91-9569227788</p></a></li>
									<li><a href="maitlto:info@jihrm.com"><span
											class="fa fa-envelope-o"></span>
											<p>info@jiPanel.com</p></a></li>
									<li><a href="https://www.facebook.com/" target="_blank"><span
											class="fa fa-facebook"></span>
											<p>facebook</p></a></li>

									<li><a href="#" target="_blank"><span
											class="fa  fa-google-plus"></span>
											<p>google+</p></a></li>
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
								href="<?= Yii::$app->params['companyUrl'];?>"><?= Yii::$app->params['company']?></a>
							| All Rights Reserved
						</p>
					</div>
				</div>
			</div>
		</div>
	</footer>
	<!-- Javascript -->
	<script type="text/javascript"
		src="<?php echo $this->theme->getUrl('assets/plugins/jquery-1.12.3.min.js')?>"></script>


	<script type="text/javascript"
		src="<?php echo $this->theme->getUrl('assets/plugins/flexslider/jquery.flexslider-min.js')?>"></script>
	<script type="text/javascript"
		src="<?php echo $this->theme->getUrl('assets/js/main.js')?>"></script>


	<!--[if !IE]>-->

	<!--<![endif]-->
    <?php $this->endBody()?>
    	<script>
    	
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
</script>

</body>
<?php $this->endPage()?>
</html>