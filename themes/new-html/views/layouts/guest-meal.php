<?php
use app\assets\MealAsset;
use yii\helpers\Html;

MealAsset::register($this);
?>
<?php $this->beginPage()?>
<!DOCTYPE html>
<html lang="en">
<head>
      <?php $this->head()?>
      <meta charset="utf-8" />
      <?= Html::csrfMetaTags()?>
      <title><?= Html::encode($this->title); ?></title>

<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="shortcut icon"
	href="<?=$this->theme->getUrl ('img/favicon.png')?>">
	
		<?php
$this->registerJsFile($this->theme->getUrl('js/staticscript.js'));
$this->registerJsFile($this->theme->getUrl('js/custom.js'));
?>

</head>
<body id="login-page" data-active="login-page "
	data-smooth-scrolling="1">
      <?php $this->beginBody()?>
	<!----------------- body content start----------------->
	<div class="main_wrapper">
         <?= $content?>
	</div>
	<!-------------body wrapper end------------------->
	<!-- .vc_body END  -->
      <?php $this->endBody()?>
   </body>
   <?php $this->endPage()?>
</html>