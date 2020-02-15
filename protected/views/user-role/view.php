<?php
use app\modules\comment\widgets\CommentsWidget;
use app\base\BasePageHeader;
use app\modules\workflow\widgets\UserAction;
/* @var $this yii\web\View */
/* @var $model app\models\UserRole */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'User Roles'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
	<div class="card">

		<div class="user-role-view">
			<?php echo  BasePageHeader::widget(['model'=>$model]); ?>
        </div>
	</div>

	<div class="card">
		<div class="card-body">
    <?php

echo \app\components\TDetailView::widget([
        'id' => 'user-role-detail-view',
        'model' => $model,
        'options' => [
            'class' => 'table table-bordered'
        ],
        'attributes' => [
            'id',
            'title',
            'rank_id',
            [
                'attribute' => 'state_id',
                'format' => 'raw',
                'value' => $model->getStateBadge()
            ],
            'created_on:datetime'
        ]
    ])?>


<?php  ?>



		</div>
	</div>

        <?php

echo UserAction::widget([
    'model' => $model,
    'attribute' => 'state_id',
    'states' => $model->getStateOptions()
]);
?>


	<div class="card">
        <div class="card-body">
    		<div class="user-role-panel">
                <?php
                $this->context->startPanel();
                $this->context->addPanel('Users', 'users', 'User', $model /* ,null,true */);
                $this->context->addPanel('Feeds', 'feeds', 'Feed', $model /* ,null,true */);

                $this->context->endPanel();
                ?>
    	</div>
        </div>
	</div>


<?php echo CommentsWidget::widget(['model'=>$model]); ?>

</div>
