<?php
use app\modules\comment\widgets\CommentsWidget;
use app\modules\overtime\models\Employee;
use app\modules\pms\models\Task;
use app\modules\workflow\widgets\UserAction;
use yii\helpers\Url;
use app\modules\overtime\widgets\InvitationWidget;
use app\models\User;
/* @var $this yii\web\View */
/* @var $model app\modules\overtime\models\Employee */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Overtimes'),
    'url' => [
        '/overtime'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Employees'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>
<?php
echo InvitationWidget::widget([
    'model' => $model->record
]);
?>
<div class="wrapper">
	<div class="card">
		<div class="employee-view">
         <?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>
      </div>
	</div>
	<div class="card">
		<div class="card-body">
         <?php

        echo \app\components\TDetailView::widget([
            'id' => 'employee-detail-view',
            'model' => $model,
            'attributes' => [
                'id',
                [
                    'attribute' => 'record_id',
                    'format' => 'raw',
                    'value' => $model->getRelatedDataLink('record_id', true)
                ],
                [
                    'attribute' => 'user_id',
                    'format' => 'raw',
                    'value' => $model->getRelatedDataLink('user_id')
                ],
                [
                    'label' => 'Pending Tasks Count',
                    'format' => 'raw',
                    'value' => function ($data) {
                        return Employee::getPendingTaskCount($data->user_id);
                    }
                ],
                'in_time:datetime',
                'out_time:datetime',
                'is_payable:boolean',
            /*[
			'attribute' => 'state_id',
			'format'=>'raw',
			'value' => $model->getStateBadge(),],*/
//             [
//                     'attribute' => 'type_id',
//                     'value' => $model->getType()
//                 ],
                [
                    'attribute' => 'duration_type',
                    'value' => $model->getDurationType()
                ],
                'created_on:datetime',
                [
                    'attribute' => 'created_by_id',
                    'format' => 'raw',
                    'value' => $model->getRelatedDataLink('created_by_id')
                ]
            ]
        ])?>
         <?= Task::getMyTasksFormatted($model->user_id) ?>
         <?php

        echo UserAction::widget([
            'model' => $model,
            'attribute' => 'state_id',
            'states' => $model->getStateOptions(),
            'visible' => ! $model->user->isSelf() && User::hasRankGreaterThan(5000)
        ]);
        ?>
      </div>
	</div>
	<div class="card">
		<div class="card-body">
			<div class="employee-panel">
            <?php
            $this->context->startPanel();
            $this->context->addPanelUrl('Last Month Saturdays [' . $model->getWorkingSaturdaysRecords()
                ->count() . ']', Url::toRoute([
                'employee/get-last-overtime-days',
                'id' => $model->id
            ]));
            $this->context->addPanelUrl('Team Members [' . $model->getTeamUsers()
                ->count() . ']', Url::toRoute([
                'employee/get-team-users',
                'id' => $model->id
            ]));
            $this->context->addPanelUrl('Previous [' . $model->getPreviousRecords()
                ->count() . ']', Url::toRoute([
                'employee/get-previous-days',
                'id' => $model->id
            ]));
            $this->context->addPanel('Feeds', 'feeds', 'Feed', $model /* ,null,true */);
            $this->context->endPanel();
            ?>
         </div>
		</div>
	</div>
      <?php echo CommentsWidget::widget(['model'=>$model]); ?>
</div>