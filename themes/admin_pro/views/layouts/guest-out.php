<?php
use app\assets\AppAsset;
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
<link
	href="<?php echo $this->theme->getUrl('https://fonts.googleapis.com/css?family=Roboto')?>"
	rel="stylesheet">
<link
	href="<?php echo $this->theme->getUrl('assets/plugins/bootstrap/css/bootstrap.min.css')?>"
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
					src="<?= $this->theme->getUrl('img/TMS.png');?>" width="100px"
					alt="TMS">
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
		src="<?php echo $this->theme->getUrl('assets/plugins/bootstrap/js/bootstrap.min.js')?>"></script>

	<script type="text/javascript"
		src="<?php echo $this->theme->getUrl('assets/plugins/jquery-inview/jquery.inview.min.js')?>"></script>
	<script type="text/javascript"
		src="<?php echo $this->theme->getUrl('assets/plugins/isMobile/isMobile.min.js')?>"></script>
	<script type="text/javascript"
		src="<?php echo $this->theme->getUrl('assets/plugins/back-to-top.js')?>"></script>
	<script type="text/javascript"
		src="<?php echo $this->theme->getUrl('assets/plugins/jquery-placeholder/jquery.placeholder.js')?>"></script>
	<script type="text/javascript"
		src="<?php echo $this->theme->getUrl('assets/plugins/FitVids/jquery.fitvids.js')?>"></script>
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
		    windowHeight = $(window).innerHeight() ;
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