<?php
use app\models\User;
use app\modules\attendance\models\Record;
use app\modules\comment\widgets\CommentsWidget;
use app\modules\workflow\widgets\UserAction;
use yii\helpers\Url;
use app\modules\attendance\models\LeaveRequest;
use app\components\TRichTextEditor;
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
	<div class="card">

		<div class="leave-request-view">
            <?=  \app\components\PageHeader::widget(['model' => $model]); ?>
        </div>
	</div>
		<?php if(isset($model) && User::hasAccess(1000, 'HR')){?>
<div class="row bg-white mx-auto mb-20 p-2 summary-row">
		<div class="col-12 d-flex flex-wrap align-items-center">
			<h4 class="me-4">Summary :</h4>
			<?php
    $full_present = Record::getTotalPresentMonthDays($model->created_by_id, $model->created_on);
    $half_present = Record::getTotalPresentMonthDays($model->created_by_id, $model->created_on, true);
    $present = $full_present + ($half_present / 2);
    ?>
    		<h6 class="mb-0 me-5">
				<span class="text-danger ">Balance Leaves: </span> <small> <?= LeaveRequest::getBalanceLeaveDays($model);?></small>
			</h6>

			<h6 class="mb-0 me-5">
				<span class="text-success "> Present days : </span> <small><?= $present?></small>
			</h6>
			<h6 class="mb-0 me-5">
				<span class="text-info "> Half day : </span> <small><?= Record::getMonthSummary($model->created_by_id,Record::STATE_HALFDAY,$model->created_on)  ?></small>
			</h6>
			<h6 class="mb-0 me-5">
				<span class="text-info ">UnApproved Half day : </span> <small><?= Record::getMonthSummary($model->created_by_id,Record::STATE_UNAPPROVED_HD,$model->created_on)  ?></small>
			</h6>
			<h6 class="mb-0 me-5">
				<span class="text-info">Leave : </span> <small><?= Record::getMonthSummary($model->created_by_id,Record::STATE_LEAVE,$model->created_on)  ?></small>
			</h6>
			<h6 class="mb-0 me-5">
				<span class="text-info">Short Leave : </span> <small><?= Record::getMonthSummary($model->created_by_id,Record::STATE_SHORTLEAVE,$model->created_on)  ?></small>
			</h6>

			<h6 class="mb-0 me-5">
				<span class="text-danger">Absent Days :</span> <small><?= Record::getMonthSummary($model->created_by_id,Record::STATE_ABSENT,$model->created_on)  ?></small>
			</h6>
			<h6 class="mb-0 me-5">
				<span class="text-danger "> Sick days : </span> <small><?= Record::getMonthSickData($model->created_by_id,$model->created_on)  ?></small>
			</h6>

		</div>
	</div>
<?php }?>
	<div class="card">
		<div class="card-body">
			<div class="row">
				<div class="col-md-6">
					  <?php

    echo \app\components\TDetailView::widget([
        'id' => 'leave-request-detail-view',
        'model' => $model,
        'attributes' => [
            'id',
            'start_date:html',
                            /* 'end_date:datetime', */
                            'is_halfday:boolean',
                            /* 'is_shortleave:boolean', */
                            [
                'attribute' => 'type_id',
                'value' => $model->getType()
            ],
                            /*'description:html',*/
                            'created_on:datetime',
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('created_by_id')
            ]
        ]
    ])?>
    <div class="card-header">
						<h4>Description :</h4>
					</div>
					<div class="card-body">
						<p>
                    <?php  echo TRichTextEditor::process($model->description);?>
                </p>
					</div>
				</div>

				<div class="col-md-6">
					<iframe src="<?= Url::to(['/pms/calendar/index']) ?>"
						style="width: 100%; height: 600px; border: none;"
						title="Calendar View"> </iframe>
				</div>
			</div>
		</div>
	</div>
	<div class="card">


        <?php

        echo UserAction::widget([
            'model' => $model,
            'attribute' => 'state_id',
            'states' => $model->getStateOptions()
            // 'visible' => User::hasDepartment("HR") || User::hasRankGreaterThan(10000)
        ]);
        ?>

    </div>
    <?php if (User::hasRankGreaterThan(5000)) {?>
	<div class="card">
		<div class="card-body">
			<div class="leave-request-panel">

<?php

        $this->context->startPanel();
        $this->context->addPanelUrl('todo', Url::toRoute([
            '/pms/team/todo',
            'user' => $model->created_by_id
        ]));
        $this->context->addPanelUrl('todo', Url::toRoute([
            '/pms/calendar/my',
            'user' => $model->created_by_id
        ]));

        $this->context->addPanelUrl('Leaves - Last 30 days', Url::toRoute([
            'leave-request/monthwise-leave',
            'id' => $model->id,
            "month" => 1
        ]));
        $this->context->addPanelUrl('Leaves - Last 12 months', Url::toRoute([
            'leave-request/monthwise-leave',
            'id' => $model->id,
            "month" => 12
        ]));

        $this->context->addPanelUrl('Attendance - Last 30 days', Url::toRoute([
            'leave-request/monthwise-attendance',
            'id' => $model->created_by_id,
            "month" => 1
        ]));
        $this->context->addPanelUrl('Attendance - Last 12 months', Url::toRoute([
            'leave-request/monthwise-attendance',
            'id' => $model->created_by_id,
            "month" => 12
        ]));

        $this->context->addPanel('Team Leaves', 'teamLeaves', 'LeaveRequest', $model, null, false);

        $this->context->addPanelUrl('Sick Leaves - Last 30 days', Url::toRoute([
            'leave-request/sick-leave',
            'id' => $model->created_by_id,
            "month" => 1
        ]));
        $this->context->addPanelUrl('Sick Leaves - Last 12 months', Url::toRoute([
            'leave-request/sick-leave',
            'id' => $model->created_by_id,
            "month" => 12
        ]));
        $this->context->addPanel('Emails In', 'EmailsIn', 'EmailQueue', $model, 'smtp' /* ,null,true */);
        $this->context->addPanel('Activities', 'feeds', 'Feed', $model /* ,null,true */);
        $this->context->endPanel();

        ?>
                </div>
		</div>
	</div>
<?php }?>
   
        <?php echo CommentsWidget::widget(['model'=>$model]); ?>
  
</div>
