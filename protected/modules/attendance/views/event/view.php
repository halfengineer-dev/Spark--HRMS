<?php
use app\modules\comment\widgets\CommentsWidget;

use app\base\BasePageHeader;
use app\models\User;
use app\modules\workflow\widgets\UserAction;

/* @var $this yii\web\View */
/* @var $model app\modules\attendance\models\Event */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Attendances'),
    'url' => [
        '/attendance'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Events'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
	<div class="card">
		<div class="event-view">
					<?php echo  BasePageHeader::widget(['model'=>$model]); ?>
		</div>
	</div>

	<div class="card">
		<div class="card-body">
    <?php

echo \app\components\TDetailView::widget([
        'id' => 'event-detail-view',
        'model' => $model,
        'attributes' => [
            'id',
            [
                'attribute' => 'type_id',
                'value' => $model->getType()
            ],
            'date:date',
            'time:time',
            [
                'attribute' => 'machine_event_id',
                'format' => 'raw',
                'value' => $model->machineEvent
            ],
            
            [
                'attribute' => 'user_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('user_id')
            ],
            'created_on:datetime',
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('created_by_id')
            ]
        ]
    ])?>


<?php  ?>

		

	
</div>
	</div>
    <?php if (User::isAdmin() || User::hasDepartment('HR')) { ?>
        <div class="card">
            <?php
            echo UserAction::widget([
                'model' => $model,
                'attribute' => 'state_id',
                'states' => $model->getStateOptions()
            ]);
            ?>
        </div>
    <?php } ?>

	<div class="card">
		<div class="card-body">
			<div class="event-panel">

<?php
$this->context->startPanel();
$this->context->addPanel('Previous', 'previousevents', 'Event', $model, null, false);
$this->context->addPanel('Activities', 'feeds', 'Feed', $model /* ,null,true */);
$this->context->endPanel();
?>
				</div>
		</div>
	</div>

<?php echo CommentsWidget::widget(['model'=>$model]); ?>
		
</div>
