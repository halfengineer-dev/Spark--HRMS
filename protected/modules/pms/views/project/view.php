<?php
use app\base\BasePageHeader;
use app\models\User;
use app\modules\comment\widgets\CommentsWidget;
use app\modules\pms\models\Project;
use app\modules\pms\widgets\Release;
use yii\helpers\Url;
use app\modules\pms\widgets\Report;
use app\modules\pms\widgets\Hold;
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
	<div class="card">
		<div class="project-view">
			<?php

echo BasePageHeader::widget([
    'model' => $model
]);
?>
        </div>
	</div>
	<div class="row">
		<div class="col-md-12">

 			<?php

    echo Hold::widget([
        'project' => $model
    ]);
    ?>
		   	<?php

    echo Report::widget([
        'project' => $model
    ]);
    ?>
		  	<?php

    echo Release::widget([
        'project' => $model
    ]);
    ?>
           </div>
	</div>


	<div class="card">
		<div class="card-body">
			<div class="project-panel">

                        <?php
                        $this->context->startPanel();

                        $this->context->addPanelPage('Activities', $model, '_home');
                        $this->context->addPanelPage('Details', $model, '_detail');
                        $this->context->addPanelUrl('Tasks', Url::toRoute([
                            'task/project',
                            'id' => $model->id
                        ]));

                        $this->context->addPanelUrl('Team Memebrs', Url::toRoute([
                            'team/project',
                            'id' => $model->id
                        ]));
                        $this->context->addPanelUrl('Platforms', Url::toRoute([
                            'project-platform/index',
                            'id' => $model->id
                        ]));
                        $this->context->addPanelUrl('Files', Url::toRoute([
                            '/file/index',
                            'id' => $model->id
                        ]));

                        $this->context->addPanelUrl('Milestones', Url::toRoute([
                            'milestone/index',
                            'id' => $model->id
                        ]));

                        if (User::hasRankGreaterThan(9000)) {

                            if ($model->track_budget) {
                                $this->context->addPanelUrl('Invoices', Url::toRoute([
                                    'invoice/index',
                                    'id' => $model->id
                                ]));

                                $this->context->addPanelUrl('Agreements', Url::toRoute([
                                    'agreement/index',
                                    'id' => $model->id
                                ]));
                                $this->context->addPanelUrl('Reports', Url::toRoute([
                                    'project-report/index',
                                    'ProjectReport[project_id]' => $model->id
                                ]));
                                $this->context->addPanelUrl('Client Feedbacks', Url::toRoute([
                                    'client-feedback/index',
                                    'id' => $model->id
                                ]));
                                $this->context->addPanelUrl('Client Status', Url::toRoute([
                                    'client-status/index',
                                    'id' => $model->id
                                ]));
                            }
                        }

                        $this->context->addPanelUrl('TestRequests', Url::toRoute([
                            '/qa/request/project',
                            'id' => $model->id
                        ]));
                        $this->context->addPanelUrl('Project Status', Url::toRoute([
                            'project-status/project',
                            'id' => $model->id
                        ]));
                        $this->context->addPanelUrl('ReleaseSheets', Url::toRoute([
                            'release-sheet-item/project',
                            'id' => $model->id
                        ]));
                        if (isset($model->git_enabled) && $model->git_enabled) {
                            $this->context->addPanelUrl('GIT Events', Url::toRoute([
                                '/gitlab/event/index',
                                'id' => $model->id
                            ]));
                        }
                        if (User::hasRankGreaterThan('1000')) {
                            $this->context->addPanelUrl('Skills', Url::toRoute([
                                'skill-project/index',
                                'id' => $model->id
                            ]));
                        }

                        $this->context->addPanelUrl('Meetings', Url::toRoute([
                            '/pms/meeting/project/',
                            'id' => $model->id
                        ]));

                        if (User::isAdmin() || User::hasRankGreaterThan(9000)) {
                            $this->context->addPanelUrl('Chat Rooms', Url::toRoute([
                                '/pms/project-room/room',
                                'id' => $model->id
                            ]));
                        }

                        if (User::hasRankGreaterThan(9000)) {
                            $this->context->addPanelPage('Performance', $model, '_performance');
                        }
                        $this->context->endPanel();
                        ?>
			</div>
		</div>
	</div>
	<!-- comment start here -->

<?php

echo CommentsWidget::widget([
    'model' => $model
]);
?>


	<!-- comment end here -->
</div>