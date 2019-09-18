<?php
use app\modules\comment\widgets\CommentsWidget;
use app\modules\pms\models\Project;
use app\modules\pms\models\Team;
use app\models\User;
use yii\helpers\Url;
use app\base\BasePageHeader;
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
			<?php echo  BasePageHeader::widget(['model'=>$model]); ?>



		</div>
	</div>
	<div class="row">
		<div class="col-sm-12"></div>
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
                        $this->context->addPanelPage('Activities', $model, '_home');
                        $this->context->addPanelPage('Details', $model, '_detail');
                        $this->context->addPanelUrl('Tasks',Url::toRoute(['task/index','id'=>$model->id]));
                        $this->context->addPanelUrl('Bugs',Url::toRoute(['task/issue','id'=>$model->id]));
                        $this->context->addPanelUrl('Teams',Url::toRoute(['team/index','id'=>$model->id]));
                        $this->context->addPanel('Files', 'files', 'File', $model, null, true);
                        if(User::hasDepartment('Project Coordinator')){
                            $this->context->addPanelUrl('Agreements',Url::toRoute(['agreement/index','id'=>$model->id]));
                        }
                        if(User::hasDepartment('Project Coordinator')){
                            $this->context->addPanelUrl('Client Feedback',Url::toRoute(['client-feedback/index','id'=>$model->id]));
                        }
                        if(User::hasDepartment('Project Coordinator')){
                            $this->context->addPanelUrl('Client Status',Url::toRoute(['client-status/index','id'=>$model->id]));
                        }
                        if(User::hasDepartment('Project Coordinator')){
                            $this->context->addPanelUrl('Invoices',Url::toRoute(['invoice/index','id'=>$model->id]));
                        }
                        if(User::hasDepartment('Project Coordinator')){
                            $this->context->addPanelUrl('Milestones',Url::toRoute(['milestone/index','id'=>$model->id]));
                        }
                        $this->context->addPanelUrl('Platforms',Url::toRoute(['project-platform/index','id'=>$model->id]));
                        $this->context->addPanelUrl('TestRequests',Url::toRoute(['/qa/request/index','id'=>$model->id]));
                        $this->context->addPanelUrl('Project Status',Url::toRoute(['project-status/index','id'=>$model->id]));
                        $this->context->addPanelUrl('ReleaseSheets',Url::toRoute(['release-sheet-item/index','id'=>$model->id]));
                        $this->context->addPanelUrl('GIT',Url::toRoute(['/gitlab/event/index','id'=>$model->id]));
                        if(User::hasRole('Manager')){
                            $this->context->addPanelUrl('Skills',Url::toRoute(['skill-project/index','id'=>$model->id]));
                        }
                        
                        $this->context->endPanel();
?>
				</div>
		</div>
	</div>
<div class="wrapper">
	<div class=" panel ">

<?php echo CommentsWidget::widget(['model'=>$model]); ?>

	</div>
</div>