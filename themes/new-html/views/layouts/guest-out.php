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
<meta name="viewport"
	content="width=device-width,initial-scale=1,maximum-scale=1">
<meta charset="<?= Yii::$app->charset ?>" />
	<?= Html::csrfMetaTags()?>
	<title><?= Html::encode($this->title) ?></title>
	<?php $this->head()?>
	<link rel="shortcut icon"
	href="<?= $this->theme->getUrl('img/favicon.png')?>" type="image/png">
<link rel="stylesheet"
	href="<?php echo $this->theme->getUrl('css/font-awesome.css')?>">
<link id="theme-style" rel="stylesheet"
	href="<?php echo $this->theme->getUrl('assets/css/styles.css')?>">
</head>
<body class="home-page">
	<?php $this->beginBody()?>
	<!-- ******HEADER****** -->
	<header id="header" class="header">
		<div class="container">
			<h1 class="logo float-left">
				<a href="<?= Url::home();?>"><h3><?= Yii::$app->name ?></h3> </a>
			</h1>
			<nav id="main-nav" class="main-nav navbar-right" role="navigation">
				<div class="navbar-header">
					<button class="navbar-toggle" type="button" data-bs-toggle="collapse"
						data-bs-target="#navbar-collapse">
						<span class="sr-only">Toggle navigation</span> <span
							class="icon-bar"></span> <span class="icon-bar"></span> <span
							class="icon-bar"></span>
					</button>
				</div>
			</nav>
		</div>
	</header>
	<!--//header-->
	<!-- body content start-->
	<div class="main_wrapper">
		<div class="container-fluid">
		<?= $content?>
	</div>
	</div>
	<!--body wrapper end-->

	<footer>
		<div class="container">
			<div class="row">
				<div class="col-md-12">
					<div class="hk_tiny_footer">
						<p>&copy; 2016-<?php echo date('Y')?>  <?= Yii::$app->name ?> <a
								target="_blank" href="<?= Yii::$app->params['companyUrl'];?>"><?= Yii::$app->params['company']?></a>
							| All Rights Reserved
						</p>
					</div>
				</div>
			</div>
		</div>
	</footer>
<?php $this->endBody()?>

</body>

</html><?php $this->endPage()?>