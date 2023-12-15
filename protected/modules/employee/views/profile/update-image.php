<?php
use app\modules\comment\widgets\CommentsWidget;
use app\modules\workflow\widgets\UserAction;
use yii\bootstrap5\Alert;
use app\models\User;
use app\components\profileimage\ProfileImage;
/* @var $this yii\web\View */
/* @var $model app\modules\employee\models\Profile */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Employees'),
    'url' => [
        '/employee'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Profiles'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
	<div class="card">

		<div class="profile-view">
			<?php

echo \app\components\PageHeader::widget([
    'model' => $model
]);
?>
        </div>
	</div>

	<div class="card">
		<div class="card-body">
			<div class="row">
				<div class="col-md-4">
					<div class="card card-profile-img">
						<div class="col-md-12">
            	<?= ProfileImage::widget(['model' =>$model,'uploadUrl' => ['/employee/profile/image-upload']]) ?>
            	<?= ProfileImage::widget(['model' =>$model,'uploadUrl' => ['/employee/profile/image-upload'],'isWebCam' => true]) ?>
         	    </div>
					</div>

				</div>
				<div class="col-md-8">
					<h4 class="ms-5">Guidelines</h4>
					<ol>
						<li class="py-2">Photograph must be a recent passport style colour
							picture.</li>
						<li class="py-2">Make sure that the picture is in colour, taken
							against a light-coloured, preferably white, background.</li>
						<li class="py-2">Look straight at the camera with a relaxed face.</li>
						<li class="py-2">If the picture is taken on a sunny day, have the
							sun behind you, or place yourself in the shade, so that you are
							not squinting and there are no harsh shadows.</li>
						<li class="py-2">If you have to use flash, ensure there's no
							"red-eye".</li>

						<li class="py-2">Caps, hats and glasses are not acceptable.
							Religious headwear is allowed but it must not cover your face.</li>
						<!--<li class="py-2">Allowed Photo Size – 3.5 cm x 4.5 cm.</li> -->
						<li class="py-2">Size of file should not be greater than 1mb.</li>
					</ol>
				</div>
			</div>
		</div>
		<div class="card">
			<div class="card-body">
				<div class="profile-panel">
                <?php
                $this->context->startPanel();
                if (User::hasAccess(5000, 'HR')) {
                    $this->context->addPanel('Files', 'files', 'File', $model /* ,null,true */);
                }
                $this->context->addPanel('Activities', 'feeds', 'Feed', $model /* ,null,true */);
                $this->context->endPanel();
                ?>
				</div>
			</div>
		</div>
	</div>
</div>