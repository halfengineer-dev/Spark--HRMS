<?php
use app\components\PageWidget;
use app\models\Page;

/* @var $this yii\web\View */
/*
 * $this->title = 'About';
 * $this->params ['breadcrumbs'] [] = $this->title;
 */
?>
<section><div id="heading">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="heading-content">
                                <h1>Privacy Policy</h1>
                            </div>
                        </div>
                    </div>
                </div>
            </div></section>
<div class="site-about">
	<div class="container">
		<div class="row other-wrapper ">
	<?php echo PageWidget::widget(['title'=>'privacy policy'])?>
	<?php
$about = Page::find()->where([
    'type_id' => Page::TYPE_PRIVACY_POLICY
])->one();
if ($about) {
    echo $about->description;
} else {
    echo "Info will soon be available";
}
?>
</div>
	</div>
</div>