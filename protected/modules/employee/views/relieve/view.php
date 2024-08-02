<?php
use app\modules\comment\widgets\CommentsWidget;
use app\modules\workflow\widgets\UserAction;
use app\modules\employee\widgets\UserExit;
use app\models\User;
use yii\helpers\Url;
/* @var $this yii\web\View */
/* @var $model app\modules\employee\models\Relieve */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Employees'),
    'url' => [
        '/employee'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Relieves'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>
<div class="wrapper">
	<div class="card">
		<div class="relieve-view">
         <?php

        echo \app\components\PageHeader::widget([
            'model' => $model
        ]);
        ?>
      </div>
	</div>
	<?php echo UserExit::widget(['model' => $model]); ?>
	<div class="card">
		<div class="card-body">
         <?php
        echo \app\components\TDetailView::widget([
            'id' => 'relieve-detail-view',
            'model' => $model,
            'attributes' => [
                'id',
                // 'title',
                [
                    'attribute' => 'employee_id',
                    'format' => 'raw',
                    'value' => $model->getRelatedDataLink('employee_id', true)
                ],
                'submit_date:date',
                'reason:html',
                [
                    'attribute' => 'joining_date',
                    'value' => $model->employee->joining_date
                ],
                'last_working_date:date',
                'settlement_date:date',
                'settlement_amount',
                'settlement_mode',
                'reference_no',
                'clearance_list',
                'notice_served_days',
                [
                    'attribute' => 'type_id',
                    'value' => $model->getType()
                ],
                    /* [
                    'attribute' => 'state_id',
                    'format'=>'raw',
                    'value' => $model->getStateBadge(),], */
                    'conclusion:html',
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
			<div class="relieve-panel">
            <?php
    $this->context->startPanel();
    $this->context->addPanel('Salary', 'salary', 'SalarySheet', $model /* ,null,true */);
    $this->context->addPanel('Documents', 'documents', 'Document', $model->employee /* ,null,true */);
    $this->context->addPanel('Files', 'files', 'File', $model /* ,null,true */);
    $this->context->addPanel('Emails In', 'EmailsIn', 'EmailQueue', $model->employee, 'smtp' /* ,null,true */);
    $this->context->addPanel('Emails Out', 'EmailsOut', 'EmailQueue', $model->employee, 'smtp' /* ,null,true */);
    $this->context->addPanel('Activities', 'feeds', 'Feed', $model /* ,null,true */);
    $this->context->endPanel();
    ?>
         </div>
		</div>
	</div>
	<?php }?>
   <?php

echo CommentsWidget::widget([
    'model' => $model
]);
?>
</div>