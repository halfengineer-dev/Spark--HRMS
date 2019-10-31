<?php
use app\base\BasePageHeader;
use app\models\User;
use app\modules\comment\widgets\CommentsWidget;
use app\modules\pms\models\Project;
use yii\helpers\Url;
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
                        $this->context->addPanelUrl('Tasks [' . $model->getTasksCount() . ']', Url::toRoute([
                            'task/project',
                            'id' => $model->id
                        ]));
                        $this->context->addPanelUrl('Bugs [' . $model->getIssues()
                            ->count() . ']', Url::toRoute([
                            'task/issue',
                            'id' => $model->id
                        ]));
                        $this->context->addPanelUrl('Teams [' . $model->getTeams()
                            ->count() . ']', Url::toRoute([
                            'team/index',
                            'id' => $model->id
                        ]));
                        $this->context->addPanelUrl('Files [' . $model->getFiles()
                            ->count() . ']', Url::toRoute([
                            '/file/index',
                            'id' => $model->id
                        ]));
                        if (User::hasDepartment('PC')) {
                            $this->context->addPanelUrl('Agreements [' . $model->getAgreements()
                                ->count() . ']', Url::toRoute([
                                'agreement/index',
                                'id' => $model->id
                            ]));
                        }
                        if (User::hasDepartment('PC')) {
                            $this->context->addPanelUrl('Client Feedback [' . $model->getClientFeedbacks()
                                ->count() . ']', Url::toRoute([
                                'client-feedback/index',
                                'id' => $model->id
                            ]));
                        }
                        if (User::hasDepartment('PC')) {
                            $this->context->addPanelUrl('Client Status [' . $model->getClientStatuses()
                                ->count() . ']', Url::toRoute([
                                'client-status/index',
                                'id' => $model->id
                            ]));
                        }
                        if (User::hasDepartment('PC')) {
                            $this->context->addPanelUrl('Invoices [' . $model->getInvoices()
                                ->count() . ']', Url::toRoute([
                                'invoice/index',
                                'id' => $model->id
                            ]));
                        }
                        if (User::hasDepartment('PC')) {
                            $this->context->addPanelUrl('Milestones [' . $model->getMilestones()
                                ->count() . ']', Url::toRoute([
                                'milestone/index',
                                'id' => $model->id
                            ]));
                        }
                        $this->context->addPanelUrl('Platforms [' . $model->getProjectPlatforms()
                            ->count() . ']', Url::toRoute([
                            'project-platform/index',
                            'id' => $model->id
                        ]));
                        $this->context->addPanelUrl('TestRequests [' . $model->getTestRequests()
                            ->count() . ']', Url::toRoute([
                            '/qa/request/index',
                            'id' => $model->id
                        ]));
                        $this->context->addPanelUrl('Project Status [' . $model->getProjectStatuses()
                            ->count() . ']', Url::toRoute([
                            'project-status/index',
                            'id' => $model->id
                        ]));
                        $this->context->addPanelUrl('ReleaseSheets [' . $model->getReleaseSheetItems()
                            ->count() . ']', Url::toRoute([
                            'release-sheet-item/project',
                            'id' => $model->id
                        ]));
                        $this->context->addPanelUrl('GIT [' . $model->getEvents()
                            ->count() . ']', Url::toRoute([
                            '/gitlab/event/index',
                            'id' => $model->id
                        ]));
                        if (User::hasRole('Manager')) {
                            $this->context->addPanelUrl('Skills [' . $model->getSkillProjects()
                                ->count() . ']', Url::toRoute([
                                'skill-project/index',
                                'id' => $model->id
                            ]));
                        }
                            $this->context->addPanelUrl('Milestone [' . $model->getMilestones()
                                ->count() . ']', Url::toRoute([
                                    'milestone/index',
                                    'id' => $model->id
                                ]));
                        $this->context->endPanel();
                        ?>
			</div>
		</div>
	</div>
	<!-- comment start here -->
	<div class="wrapper">
		<div class=" panel ">

<?php echo CommentsWidget::widget(['model'=>$model]); ?>

	</div>
	</div>
	<!-- comment end here -->
</div>