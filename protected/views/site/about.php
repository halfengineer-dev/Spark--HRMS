<?php
use app\models\Page;
use yii\helpers\HtmlPurifier;

/* @var $this yii\web\View */
/*
 * $this->title = 'About';
 * $this->params ['breadcrumbs'] [] = $this->title;
 */
?>
<section class="inner-section background-banner  clearfix slide-waypoint">
	<div id="heading">
		<div class="container">
			<div class="row">
				<div class="col-md-12">
					<h2 class="h1 font-size-44 bottomline">
						<strong>About </strong> <span class="font-light">Us</span>
					</h2>
				</div>
			</div>
		</div>
	</div>
	<div class="site-about">
		<div class="container">
			<div class="row other-wrapper ">
				<div class="col-sm-12">
            	<?php
            $about = Page::findActive()->andWhere([
                'type_id' => Page::TYPE_ABOUT_US
            ])
                ->orderBy('id desc')
                ->one();
            if ($about) {
                echo HtmlPurifier::process($about->description);
            } else {
                echo "<div class='empty'><p>Info will be available soon</p></div>";
            }
            ?>
    		</div>
			</div>
		</div>
	</div>
</section>