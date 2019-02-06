<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
/* @var $this yii\web\View */
use app\models\Page;

/* $this->params ['breadcrumbs'] [] = $this->title; */
?>
<section class="privacy-section">
	<div class="container page_content no-bg">
		<div class="row manage-table background">
			<div class="col-md-12">
				<div class="white_bg">
					<h2 class="title text-center">Terms of Services</h2>
					<?php //echo PageWidget::widget(['title'=>'Terms and Conditions'])?>
	<?php
$about = Page::find()->where([
    'title' => 'Terms of Services'
])->one();
if ($about) {
    echo $about->description;
} else {
    echo "Info will be available soon.";
}
?>
				</div>

			</div>
		</div>
	</div>
</section>