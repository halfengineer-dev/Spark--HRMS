<?php
use app\components\TActiveForm;
use app\modules\comment\widgets\CommentsWidget;
use yii\helpers\Html;
/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\Project */

/* $this->title = $model->label() .' : ' . $model->title; */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Projects'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
	<div class=" panel ">
		<div class="text-center">
			<h2>Are you sure you want to delete this item? All related data is
				deleted</h2>
		</div>
		<div class="project-view panel-body">
			<?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>
     </div>
	</div>
	<div class=" panel ">
		<div class=" panel-body ">
    <?php

    echo \app\components\TDetailView::widget([
        'id' => 'project-detail-view',
        'model' => $model,
        'options' => [
            'class' => 'table table-bordered'
        ],
        'attributes' => [
            'id',
            'title',
            /*'description:html',*/
            [
                'attribute' => 'client_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('client_id')
            ],
            'is_public',
            'is_archived:boolean',
            'planned_start_date:date',
            'planned_end_date:date',
            'actual_start_date:datetime',
            'actual_end_date:datetime',
            'conclusion:html',
            [
                'attribute' => 'type_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('type_id')
            ],
            [
                'attribute' => 'state_id',
                'format' => 'raw',
                'value' => $model->getStateBadge()
            ],
            [
                'attribute' => 'company_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('company_id')
            ],
            'progress_id',
            'avg_rate',
            'total_time:datetime',
            'lead_id',
            'old_project_id',
            'manager_id',
            'created_on:datetime',
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('created_by_id')
            ]
        ]
    ])?>


<?php  echo $model->description;?>



<?php
$form = TActiveForm::begin([

    'id' => 'project-form'
]);

echo $form->errorSummary($model);
?>

	 <div class="form-group">
				<div
					class="col-md-6 col-md-offset-3 bottom-admin-button btn-space-bottom text-right">
			
        <?= Html::submitButton('Confirm', ['id'=> 'project-form-submit','class' =>'btn btn-success']) ?>
    </div>
			</div>

    <?php TActiveForm::end(); ?>

		</div>
	</div>

	<div class=" panel ">
		<div class=" panel-body ">
			<div class="project-panel">

<?php
$this->context->startPanel();
$this->context->addPanel('Agreements', 'agreements', 'Agreement', $model /* ,null,true */);
$this->context->addPanel('ClientFeedbacks', 'clientFeedbacks', 'ClientFeedback', $model /* ,null,true */);
$this->context->addPanel('ClientStatuses', 'clientStatuses', 'ClientStatus', $model /* ,null,true */);
$this->context->addPanel('Invoices', 'invoices', 'Invoice', $model /* ,null,true */);
$this->context->addPanel('Milestones', 'milestones', 'Milestone', $model /* ,null,true */);
$this->context->addPanel('ProjectPlatforms', 'projectPlatforms', 'ProjectPlatform', $model /* ,null,true */);
$this->context->addPanel('ProjectStatuses', 'projectStatuses', 'ProjectStatus', $model /* ,null,true */);
$this->context->addPanel('ReleaseSheetItems', 'releaseSheetItems', 'ReleaseSheetItem', $model /* ,null,true */);
$this->context->addPanel('SkillProjects', 'skillProjects', 'SkillProject', $model /* ,null,true */);
$this->context->addPanel('Tasks', 'tasks', 'Task', $model /* ,null,true */);
$this->context->addPanel('Teams', 'teams', 'Team', $model /* ,null,true */);
$this->context->addPanel('Feeds', 'feeds', 'Feed', $model /* ,null,true */);

$this->context->endPanel();
?>
				</div>
		</div>
	</div>

	<div class=" panel ">
		<div class=" panel-body ">

<?php echo CommentsWidget::widget(['model'=>$model]); ?>
			</div>
	</div>
</div>
