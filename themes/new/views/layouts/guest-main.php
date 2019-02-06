<?php
use app\assets\AppAsset;
use app\models\User;
use yii\helpers\Html;
use yii\helpers\Url;
use app\models\Contact;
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
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head()?>


<link rel="shortcut icon"
	href="<?= $this->theme->getUrl('img/favicon.ico')?>" type="image/png">


<link rel="stylesheet"
	href="<?php echo $this->theme->getUrl('common-css/font-awesome.css')?>">
<link rel="stylesheet"
	href="<?php echo $this->theme->getUrl('common-css/pe-icon-7-stroke.css')?>">

<link rel="stylesheet"
	href="<?php echo $this->theme->getUrl('front-style/plugins/animate-css/animate.min.css')?>">
<link rel="stylesheet"
	href="<?php echo $this->theme->getUrl('front-style/plugins/flexslider/flexslider.css')?>">


<!-- Theme CSS -->
<link id="theme-style" rel="stylesheet"
	href="<?php echo $this->theme->getUrl('front-style/css/styles.css')?>">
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
							class="<?php echo ( \Yii::$app->controller->id == 'site' && \Yii::$app->controller->action->id == 'case' ) ? 'active' : null; ?> nav-item"><a
							href="<?=Url::to(['/blog']);?>">Blog</a></li>
						
						<li
							class="<?php echo ( \Yii::$app->controller->id == 'site' && \Yii::$app->controller->action->id == 'contact' ) ? 'active' : null; ?> nav-item"><a
							href="<?=Url::to(['/contactus']);?>">Contact Us</a></li>

                            <?php   if(User::isGuest()){?>
						<li class="nav-item nav-item-cta last"><a
							href="<?php echo Url::to(['/user/signup']);?>"><button
									type="button" class="btn btn-success">SIGNUP</button></a></li>
						<li class="nav-item nav-item-cta last"><a
							href="<?php echo Url::to(['/user/login']);?>"><button
									type="button" class="btn btn-success">LOGIN</button></a></li>

						<?php
                            } else {
                                ?>
							<li><a class="btn btn-success"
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
	<div class="container">
		<script async
			src="//pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
		<!-- jisro.com -->
		<ins class="adsbygoogle" style="display: block"
			data-ad-client="ca-pub-9362046175667477" data-ad-slot="6140484055"
			data-ad-format="auto"></ins>
		<script>
(adsbygoogle = window.adsbygoogle || []).push({});
</script>
	</div>
	
	<div class="main_wrapper">
                 <?= $content?>
                 <?= Gdpr::widget()?>
    </div>
    
    <div class="container">
		<script async
			src="//pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
		<!-- jisro side1 -->
		<ins class="adsbygoogle"
			style="display: inline-block; width: 728px; height: 90px"
			data-ad-client="ca-pub-9362046175667477" data-ad-slot="8440356096"></ins>
		<script>
(adsbygoogle = window.adsbygoogle || []).push({});
</script>
	</div>
	<!--body wrapper end-->

	<footer>
		<div class="hk_footer_wrapper section-padding">
			<div class="container">
				<div class="row">

					<div class="col-md-4 col-sm-4 col-xs-12">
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
							<ul class="footer-socials list-inline">
								<li><a class="tooltips facbook" data-toggle="tooltip"
									data-placement="top" title="" data-original-title="Facebook"
									href="https://www.facebook.com/Jipanel-502309263280600/"
									target="_blank"><i class="fa fa-facebook"></i></a></li>
								<li><a class="tooltips google" data-toggle="tooltip"
									data-placement="top" title="" data-original-title="google"
									href="https://plus.google.com/u/0/106825193792852979877/posts"
									target="_blank"><i class="fa fa-google-plus"></i></a></li>

							</ul>
						</div>
					</div>

					<div class="col-md-4 col-sm-4">
						<div class="hk_footer_widgets">
							<div class="hk_widget_title headline ">
								<h4>Quick Links</h4>
							</div>
							<div class="hk_footer_links q-links">
								<ul>
									<li><a href="<?php echo Url::to(['/terms']);?>">Terms of
											services</a></li>
									<li><a href="<?php echo Url::to(['/aboutus']);?>">About Us</a></li>
									<li><a href="<?php echo Url::to(['/privacy']);?>">Privacy
											Policy</a></li>

								</ul>
							</div>
						</div>
					</div>

					<div class="col-md-4 col-sm-4">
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
												<div class="col-md-3">
									  <?php
                
                echo Html::img($blog->imageUrl, []);
                ?>
									 </div>
												<div class="col-md-9">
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


				</div>
			</div>
		</div>
		<div class="container">
			<div class="row">
				<div class="col-md-12">
					<div class="hk_tiny_footer">
						<p>&copy; 2014 - <?php echo date('Y')?> <a
								href="<?= Url::home();?>"> jiPanel</a> . All Rights Reserved. A
							Product of <a target="_blank"
								href="<?= Yii::$app->params['companyUrl'];?>"><?= Yii::$app->params['company']?></a>
						</p>

					</div>
				</div>
			</div>
		</div>
	</footer>
	<!-- Javascript -->


	<script type="text/javascript"
		src="<?php echo $this->theme->getUrl('front-style/plugins/flexslider/jquery.flexslider-min.js')?>"></script>
	<script type="text/javascript"
		src="<?php echo $this->theme->getUrl('front-style/js/main.js')?>"></script>


	<!--[if !IE]>-->

	<!--<![endif]-->
    <?php $this->endBody()?>
 

</body>
<?php $this->endPage()?>
</html>