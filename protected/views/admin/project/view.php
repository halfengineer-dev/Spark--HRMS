<?php
use app\components\message\MessagesWidget;
use app\models\Project;
use app\modules\comment\widgets\CommentsWidget;

/* @var $this yii\web\View */
/* @var $model app\models\Project */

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

		<div class="project-view panel-body">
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
			<div class="project-panel">
		
<?php

$this->context->startPanel();
$this->context->addPanelPage('Recent Activities', $model, 'detail');
$this->context->addPanelPage('Project Details', $model, 'projectDetails');
$this->context->addPanel('Tasks', 'tasks', 'Task', $model, null, true, 'task');
$this->context->addPanel('Team', 'projectTeams', 'ProjectTeam', $model);
$this->context->addPanel('Invitations', 'ProjectInvitation', 'ProjectInvitation', $model, null, true, 'invitation');
$this->context->addPanel('Platforms', 'projectPlatforms', 'ProjectPlatform', $model, null, true, 'platform');
$this->context->addPanel('Files', 'files', 'File', $model);
$this->context->addPanel('Milestones', 'projectMilestones', 'ProjectMilestone', $model, null, true, 'milestones');
//$this->context->addPanel('Invoices', 'projectInvoices', 'ProjectInvoice', $model, null, true, 'invoice');
/* $this->context->addPanel('Skills', 'projectSkills', 'ProjectSkill', $model, null, true, 'add-skill'); */
$this->context->addPanel('Status', 'projectStatuses', 'ProjectStatus', $model, null, true, 'status');
/* $this->context->addPanelPage('Chat', $model, '_chat'); */
$this->context->endPanel();
?>
				</div>
		</div>
	</div>
	
	<div class=" panel ">
		<div class=" panel-body ">

<?php echo CommentsWidget::widget(['model'=>$model,'disabled' => false]); ?>
			</div>
	</div>
	
</div>
