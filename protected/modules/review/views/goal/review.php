<?php

use app\base\BasePageHeader;
use app\models\User;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\review\models\search\Goal */
/* @var $dataProvider yii\data\ActiveDataProvider */

/* $this->title = Yii::t('app', 'Index'); */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Reviews'),
    'url' => [
        '/review'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Goals'),
    'url' => [
        'review'
    ]
];

?>
<div class="wrapper">
<div class="card">
		<div class="goal-view">
			<?php echo  BasePageHeader::widget(['title'=>$model->user]); ?>
	</div>
	</div>
	<div class="card">
		<div class="card-body">
		<?php if (!User::isGuest())  echo \app\components\TToolButtons::widget(); ?>
			<div class="content-section">
				 <?php echo $output; ?>

			</div>
		</div>
	</div>
</div>

