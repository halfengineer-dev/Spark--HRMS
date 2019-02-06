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
					<h2 class="title text-center">Privacy Policy</h2>
                    <?php //echo PageWidget::widget(['title'=>'privacy policy'])?>
                    <?php
                    $about = Page::find()->where([
                        'title' => 'Privacy Policy'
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
