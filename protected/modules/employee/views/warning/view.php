<?php
use app\modules\comment\widgets\CommentsWidget;
use app\modules\workflow\widgets\UserAction;
use app\models\User;
/* @var $this yii\web\View */
/* @var $model app\modules\employee\models\Warning */

/* $this->title = $model->label() .' : ' . $model->title; */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Warnings'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
	<div class="card">
		<div class="warning-view">
						<?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>
			</div>
	</div>

	<div class="card">
		<div class="card-body">
    <?php

    echo \app\components\TDetailView::widget([
        'id' => 'warning-detail-view',
        'model' => $model,
        'attributes' => [
            'id',
            'title',
            // 'content:html',
            [
                'attribute' => 'employee_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('employee_id')
            ],
            'end_date:date',
            [
                'attribute' => 'type_id',
                'value' => $model->getType()
            ],
           /* [
			'attribute' => 'state_id',
			'format'=>'raw',
			'value' => $model->getStateBadge(),],*/
           // 'remark:html',
            'created_on:datetime',
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('created_by_id')
            ]
        ]
    ])?>


<?php  echo $model->content;?>


	

		</div>
	</div>

    <?php

    echo UserAction::widget([
        'model' => $model,
        'attribute' => 'state_id',
        'states' => $model->getStateOptions()
    ]);
    ?>
<?php if(User::hasAccess(1000,'HR')){?>
	<div class="card">
		<div class="card-body">
			<div class="warning-panel">

<?php
    $this->context->startPanel();
    $this->context->addPanel('Similar', 'similar', 'Warning', $model, null, false);
    $this->context->addPanel('Activities', 'feeds', 'Feed', $model /* ,null,true */);
    $this->context->endPanel();
    ?>
				</div>
		</div>
	</div>
<?php }?>

<?php echo CommentsWidget::widget(['model'=>$model]); ?>

</div>
