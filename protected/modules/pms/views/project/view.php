<?php
use app\modules\comment\widgets\CommentsWidget;
use app\modules\pms\models\Project;
use app\modules\pms\models\Team;
use app\models\User;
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
$this->context->addPanelPage('Details', $model, 'detail');
$this->context->addPanelPage('Activities', $model, 'home');
$this->context->addPanelUrl('Tasks',$model->getUrl('tasks'));
$this->context->addPanelPage('Teams('.Team::getTeamUsers ( $model->id , $count = true).')',$model,'team-members');
$this->context->addPanel('Files', 'files', 'File', $model, null, true);
if(User::hasRole('Manager')){
    $this->context->addPanel('Agreements', 'agreements', 'Agreement', $model, null, true);
}
if(User::hasRole('Manager')){ 
    $this->context->addPanel('ClientFeedbacks', 'clientFeedbacks', 'ClientFeedback', $model, null, true);
}
if(User::hasRole('Manager')){
   $this->context->addPanel('ClientStatuses', 'clientStatuses', 'ClientStatus', $model, null, true);
}
if(User::hasRole('Manager')){
    $this->context->addPanel('Invoices', 'invoices', 'Invoice', $model, null, true);
}
if(User::hasRole('Manager')){
    $this->context->addPanel('Milestones', 'milestones', 'Milestone', $model, null, true);
}
$this->context->addPanel('Platforms', 'projectPlatforms', 'ProjectPlatform', $model, null, true);

$this->context->addPanel('TestRequests', 'testRequests', 'Request', $model, null, true);
$this->context->addPanel('Status', 'projectStatuses', 'ProjectStatus', $model, null, true);
$this->context->addPanelPage('ReleaseSheets('.$model->getLastReleases().')',$model, '_release');

if(User::hasRole('Manager')){
    $this->context->addPanel('Skills', 'skillProjects', 'SkillProject', $model, null, true);
}

$this->context->endPanel();
?>
				</div>
		</div>
	</div>

	<div class=" panel ">


<?php echo CommentsWidget::widget(['model'=>$model]); ?>

	</div>
</div>
