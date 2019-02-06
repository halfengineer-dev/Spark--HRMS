<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
use app\models\Page;
use yii\helpers\Html;
?>
<section class="privacy-section">
	<div class="container page_content no-bg">
		<div class="row manage-table background">
			<div class="col-md-12">
				<div class="white_bg">
					<h2 class="title text-center">About Us</h2>
          <?php //echo PageWidget::widget(['title'=>'About'])?>
          					<?php
            $about = Page::find()->where([
                'title' => 'About Us'
            ])->one();
            if ($about) {
                echo $about->description;
            } else {
                echo "Info will be available soon.";
            }
            ?>
            What are you waiting for? Get in touch with us at <?=  Html::a('info@jipanel.com', null, ['href' => 'mailto:info@jipanel.com']);?>  to get the demo.</p>
				</div>
			</div>
		</div>
	</div>

</section>
