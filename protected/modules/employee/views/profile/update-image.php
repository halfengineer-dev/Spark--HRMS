<?php
use app\modules\comment\widgets\CommentsWidget;
use app\modules\workflow\widgets\UserAction;
use yii\bootstrap4\Alert;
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
			<div class="card card-profile-img">
				<div class="col-md-12">
            	<?= ProfileImage::widget(['model' =>$model,'uploadUrl' => ['/employee/profile/image-upload']]) ?>
            	<?= ProfileImage::widget(['model' =>$model,'uploadUrl' => ['/employee/profile/image-upload'],'isWebCam' => true]) ?>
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