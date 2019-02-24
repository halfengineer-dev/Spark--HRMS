<?php

use app\components\useraction\UserAction;
use app\modules\comment\widgets\CommentsWidget;
use app\modules\pms\models\Project;
/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\Project */

/*$this->title =  $model->label() .' : ' . $model->title; */
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Projects'), 'url' => ['index']];
$this->params['breadcrumbs'][] = (string)$model;
?>

<div class="wrapper">
	<div class=" panel ">

		<div
			class="project-view panel-body">
			<?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>



		</div>
	</div>
	<div class="row">
		<?php if($model->state_id == Project::STATE_HOLD){?>
		<div class="alert alert-danger"
			style="text-align: center; color: red;">
			<h3>ON HOLD</h3>
			<p>Please contact Business Team regarding this Project</p>
		</div> 
	<?php }?>
	<?php if($model->is_archived == Project::STATE_ARCHIVED) {?>
	  <div class="alert alert-danger"
			style="text-align: center; color: red;">
			<h3>ARCHIVED</h3>
			<p>Please contact Business Team regarding this Project</p>
			<p>Read Only.Please do not create anything.</p>
		</div>
	<?php }?>
	</div>
	<div class=" panel ">
		<div class=" panel-body ">
    <?php echo \app\components\TDetailView::widget([
    	'id'	=> 'project-detail-view',
        'model' => $model,
        'options'=>['class'=>'table table-bordered'],
        'attributes' => [
            'id',
            'title',
            /*'description:html',*/
            'client_id',
            [
			'attribute' => 'type_id',
			'format'=>'raw',
			'value' => $model->getRelatedDataLink('type_id'),
			],
            'is_public',
            'is_archived:boolean',
            'planned_start_date:date',
            'planned_end_date:date',
            'actual_start_date:datetime',
            'actual_end_date:datetime',
            'lead_id',
            'old_project_id',
            'conclusion:html',
            [
			'attribute' => 'state_id',
			'format'=>'raw',
			'value' => $model->getStateBadge(),],
            'company_id',
            'progress_id',
            'avg_rate',
            'total_time:datetime',
            'manager_id',
            'created_on:datetime',
            [
			'attribute' => 'created_by_id',
			'format'=>'raw',
			'value' => $model->getRelatedDataLink('created_by_id'),
			],
        ],
    ]) ?>


<?php  echo $model->description;?>


		<?php				echo UserAction::widget ( [
						'model' => $model,
						'attribute' => 'state_id',
						'states' => $model->getStateOptions ()
				] );
				?>

		</div>
</div>
 


	<div class=" panel ">
				<div class=" panel-body ">
					<div
						class="project-panel">

<?php
$this->context->startPanel();
	$this->context->addPanel('Agreements', 'agreements', 'Agreement',$model /*,null,true*/);
	$this->context->addPanel('ClientFeedbacks', 'clientFeedbacks', 'ClientFeedback',$model /*,null,true*/);
	$this->context->addPanel('ClientStatuses', 'clientStatuses', 'ClientStatus',$model /*,null,true*/);
	$this->context->addPanel('DevPlatforms', 'devPlatforms', 'DevPlatform',$model /*,null,true*/);
	$this->context->addPanel('Invoices', 'invoices', 'Invoice',$model /*,null,true*/);
	$this->context->addPanel('Milestones', 'milestones', 'Milestone',$model /*,null,true*/);
	$this->context->addPanel('ProjectStatuses', 'projectStatuses', 'ProjectStatus',$model /*,null,true*/);
	$this->context->addPanel('ReleaseSheetItems', 'releaseSheetItems', 'ReleaseSheetItem',$model /*,null,true*/);
	$this->context->addPanel('Tasks', 'tasks', 'Task',$model /*,null,true*/);
	$this->context->addPanel('Teams', 'teams', 'Team',$model /*,null,true*/);
	$this->context->addPanel('Feeds', 'feeds', 'Feed',$model /*,null,true*/);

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
