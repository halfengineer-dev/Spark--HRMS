<?php

use app\modules\comment\widgets\CommentsWidget;
use app\modules\workflow\widgets\UserAction;
use yii\helpers\Url;
/* @var $this yii\web\View */
/* @var $model app\modules\attendance\models\LeaveRequest */

/* $this->title = $model->label() .' : ' . $model->id; */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Leave Requests'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
	<div class=" panel ">

		<?php $title = "Leave Request By : ".$model->createdBy->full_name ;?>
		<div class="leave-request-view panel-body">
			<?php echo  \app\components\PageHeader::widget(['title'=>$title]); ?>
		</div>
	</div>

	<div class=" panel ">
		<div class="panel-body">

			<div class="col-md-6">
                <div class="panel-heading">
                    <h4>Description :</h4>
                </div>
                <div class="panel-body">
                <p>
                    <?php  echo $model->description;?>
                </p>
			 </div>
		</div>

			<div class="col-md-6">	
    <?php
    
    echo \app\components\TDetailView::widget([
        'id' => 'leave-request-detail-view',
        'model' => $model,
        'options' => [
            'class' => 'table table-bordered'
        ],
        'attributes' => [
            'id',
            'start_date:html',
            /* 'end_date:datetime', */
            'is_halfday:boolean',
            'is_shortleave:boolean',
            [
                'attribute' => 'type_id',
                'value' => $model->getType()
            ],
            /*'description:html',*/
            [
                'attribute' => 'state_id',
                'format' => 'raw',
                'value' => $model->getStateBadge()
            ],
            'created_on:datetime',
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('created_by_id')
            ]
        ]
    ])?>
</div>
</div>
</div>
<div class="panel">


		<?php

echo UserAction::widget([
    'model' => $model,
    'attribute' => 'state_id',
    'states' => $model->getStateOptions()
]);
?>

	</div>



	<div class=" panel ">
		<div class=" panel-body ">
			<div class="leave-request-panel">

<?php
$this->context->startPanel();
$this->context->addPanel('Feeds', 'feeds', 'Feed', $model /*,null,true*/);
$this->context->addPanelUrl('Leaves - Last 30 days',Url::toRoute(['leave-request/monthwise-leave','id'=>$model->id,"month"=>1]));
$this->context->addPanelUrl('Leaves - Last 12 months',Url::toRoute(['leave-request/monthwise-leave','id'=>$model->id,"month"=>6]));
$this->context->addPanelUrl('Attendance - Last 30 days',Url::toRoute(['leave-request/monthwise-attendance','id'=>$model->created_by_id,"month"=>1]));
$this->context->addPanelUrl('Attendance - Last 12 months',Url::toRoute(['leave-request/monthwise-attendance','id'=>$model->created_by_id,"month"=>12]));
$this->context->endPanel();
?>
				</div>
		</div>
	</div>

	<div class=" panel ">
		<?php echo CommentsWidget::widget(['model'=>$model]); ?>
	</div>
</div>
