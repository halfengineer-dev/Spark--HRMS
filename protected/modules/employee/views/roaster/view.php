<?php
use app\components\useraction\UserAction;
use app\models\User;
use app\modules\comment\widgets\CommentsWidget;
/* @var $this yii\web\View */
/* @var $model app\modules\employee\models\Roaster */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Employees'),
    'url' => [
        '/employee'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Roasters'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
	<div class="card">
		<div class="roaster-view">
			<?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>
	</div>
	</div>

	<div class="card">
		<div class="card-body">
    <?php

    echo \app\components\TDetailView::widget([
        'id' => 'roaster-detail-view',
        'model' => $model,
        'attributes' => [
            'id',
            [
                'attribute' => 'user_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('user_id');
                }
            ],
            'start_time:time',
            'end_time:time',
            'lunch_start_time:time',
            'lunch_end_time:time',
            'working_in_night_shift:boolean',
            'time_tracking_required:boolean',
            'working_hours',
            'leaves_allowed',
            'effective_from_date:date',
            'effective_till_date:date',
            'no_saturday_working',
            'is_payable:boolean',
            'is_on_site:boolean',
            'is_status_required:boolean',
            'is_attendance_required:boolean',
            /*[
                'attribute' => 'type_id',
                'value' => $model->getType()
            ],*/
            /*[
                'attribute' => 'state_id',
                'format' => 'raw',
                'value' => $model->getStateBadge()
            ],*/
            'created_on:datetime',
            [
                'attribute' => 'manager_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('manager_id')
            ],
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('created_by_id')
            ]
        ]
    ])?>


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
			<div class="roaster-panel">

<?php
    $this->context->startPanel();
    $this->context->addPanel('Roasters', 'previous', 'Roaster', $model, null, false);
    $this->context->addPanel('Activities', 'feeds', 'Feed', $model /* ,null,true */);
    $this->context->endPanel();
    ?>
				</div>
		</div>
	</div>
<?php }?>


<?php echo CommentsWidget::widget(['model'=>$model]); ?>

</div>
