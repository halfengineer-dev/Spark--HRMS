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

echo $this->theme->getUrl('css/all.css')?>">
<link href="<?php

echo $this->theme->getUrl('css/style.css')?>"
	rel="stylesheet" type="text/css">
<script type="text/javascript"
	src="<?php

echo $this->theme->getUrl('js/custom.js')?>"></script>
<script type="text/javascript"
	src="<?php

echo $this->theme->getUrl('js/staticscript.js')?>"></script>
</head>
<body id="login-page" data-active="login-page "
	data-smooth-scrolling="1">
      <?php

$this->beginBody()?>
      <!----------------- Header Start--------------------- -->
	<header>

  <nav class="navbar navbar-expand-lg bg-white res-header">
  <div class="container-fluid">
  <div class="logo"> <a class="navbar-brand" href="<?=Url::home();?>"><img
						src="<?php

echo $this->theme->getUrl('img/logo.png')?>"
						class="img-fluid" alt="logo"> </a></div>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#collapsibleNavbar" aria-controls="collapsibleNavbar" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="collapsibleNavbar">


					<ul
						class="nav navbar-nav ms-auto text-sm-center text-xs-center align-items-center">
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
						<ul class="social d-flex justify-content-center align-items-center">
							<li><a href="<?=Yii::$app->params['twitter']?>" target="_blank">
							<svg xmlns="http://www.w3.org/2000/svg"  viewBox="0 0 50 50"><path d="M 6.9199219 6 L 21.136719 26.726562 L 6.2285156 44 L 9.40625 44 L 22.544922 28.777344 L 32.986328 44 L 43 44 L 28.123047 22.3125 L 42.203125 6 L 39.027344 6 L 26.716797 20.261719 L 16.933594 6 L 6.9199219 6 z"/></svg>
						</a></li>
							<li><a href="<?=Yii::$app->params['facebook']?>" target="_blank"><i
									class="fab fa-facebook"></i></a></li>
							<li><a href="<?=Yii::$app->params['youtube']?>" target="_blank"><i
									class="fab fa-youtube"></i></a></li>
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
						<ul class="social d-flex justify-content-center align-items-center">
							<li><a href="<?=Yii::$app->params['twitter']?>" target="_blank">
							<svg xmlns="http://www.w3.org/2000/svg"  viewBox="0 0 50 50"><path d="M 6.9199219 6 L 21.136719 26.726562 L 6.2285156 44 L 9.40625 44 L 22.544922 28.777344 L 32.986328 44 L 43 44 L 28.123047 22.3125 L 42.203125 6 L 39.027344 6 L 26.716797 20.261719 L 16.933594 6 L 6.9199219 6 z"/></svg>
						</a></li>
							<li><a href="<?=Yii::$app->params['facebook']?>" target="_blank"><i
									class="fab fa-facebook"></i></a></li>
							<li><a href="<?=Yii::$app->params['youtube']?>" target="_blank"><i
									class="fab fa-youtube"></i></a></li>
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