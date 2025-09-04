<?php
use app\base\BasePageHeader;
use app\models\User;
use app\modules\comment\widgets\CommentsWidget;
use app\modules\pms\widgets\Hold;
use app\modules\pms\widgets\Release;
use app\modules\pms\widgets\Report;
use yii\helpers\Url;
use app\modules\pms\widgets\Execution;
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
$extra = '';
$extra .= '&nbsp;&nbsp;&nbsp;' . $model->getLockBadge() . '&nbsp;&nbsp;&nbsp;';
if ($model->getProjectPlatforms()->active()->count()) {

    // Get platform list as array
    $platforms = $model->getProjectPlatformsListArray();
    $count = count($platforms);

    $extra .= '&nbsp;&nbsp;&nbsp;Platforms: ';

    if ($count <= 3) {
        // Show all platforms if there are 3 or fewer (space-separated)
        $extra .= implode(' ', $platforms);
    } else {
        $id = 'platform-list-' . $model->id;
        $firstThree = array_slice($platforms, 0, 3);
        $fullList = implode(' ', $platforms);

        $extra .= "<span id='{$id}-preview'>" . implode(' ', $firstThree) . " 
            <a href='#' onclick='event.preventDefault();
            document.getElementById(\"{$id}-preview\").style.display=\"none\";
            document.getElementById(\"{$id}-full\").style.display=\"inline\";'>Read more</a></span>";

        $extra .= "<span id='{$id}-full' style='display:none;'>{$fullList} 
            <a href='#' onclick='event.preventDefault();
            document.getElementById(\"{$id}-full\").style.display=\"none\";
            document.getElementById(\"{$id}-preview\").style.display=\"inline\";'>Read less</a></span>";
    }

    // Billing info
    $m = $model->getMilestones()->one();
    if ($m) {
        $extra .= '&nbsp;&nbsp;&nbsp;Billing: ' . $m->getType();
    }
}


echo BasePageHeader::widget([
    'model' => $model,
    'extra' => $extra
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

<?php

echo Execution::widget([
    'project' => $model
]);
?>
           </div>
	</div>


	<div class="card">
		<div class="card-body">
			<div class="project-panel bg-primary">

                        <?php
                        $this->context->startPanel();

                        $this->context->addPanelPage('Activities', $model, '_home');
                        // $this->context->addPanelPage('Details', $model, '_detail');
                        $this->context->addPanelUrl('Tasks [' . $model->getTasksCount() . ']', Url::toRoute([
                            'task/project',
                            'id' => $model->id
                        ]));
                        if ($model->git_enabled) {
                            $this->context->addPanelUrl('Bugs [' . $model->getBugs()
                                ->Count() . ']', Url::toRoute([
                                'task/project',
                                'id' => $model->id,
                                'bugs' => 1
                            ]));
                        }
                        $this->context->addPanel('Timers', 'timers', 'Timer', $model /* ,null,true */);
                        $this->context->addPanelUrl('Team [' . $model->getTeams()
                            ->count() . ']', Url::toRoute([
                            'team/project',
                            'id' => $model->id
                        ]));
                        $this->context->addPanelUrl('Platform [' . $model->getProjectPlatforms()
                            ->count() . ']', Url::toRoute([
                            'project-platform/index',
                            'id' => $model->id
                        ]));
                        $this->context->addPanelUrl('Files [' . $model->getFiles()
                            ->count() . ']', Url::toRoute([
                            '/file/project',
                            'id' => $model->id
                        ]));

                        $this->context->addPanelUrl('Milestones [' . $model->getMilestones()
                            ->count() . ']', Url::toRoute([
                            'milestone/index',
                            'id' => $model->id
                        ]));

                        if (User::hasRankGreaterThan(9000)) {

                            if ($model->track_budget) {
                                $this->context->addPanelUrl('Invoices [' . $model->getInvoices()
                                    ->count() . ']', Url::toRoute([
                                    'invoice/index',
                                    'id' => $model->id
                                ]));

                                $this->context->addPanelUrl('Agreements [' . $model->getAgreements()
                                    ->count() . ']', Url::toRoute([
                                    'agreement/index',
                                    'id' => $model->id
                                ]));

                                $this->context->addPanelUrl('Client Feedback [' . $model->getClientFeedbacks()
                                    ->count() . ']', Url::toRoute([
                                    'client-feedback/index',
                                    'id' => $model->id
                                ]));
                                $this->context->addPanelUrl('Client Status [' . $model->getClientStatuses()
                                    ->count() . ']', Url::toRoute([
                                    'client-status/index',
                                    'id' => $model->id
                                ]));
                                $this->context->addPanelUrl('Reports [' . $model->getProjectReports()
                                    ->count() . ']', Url::toRoute([
                                    'project-report/index',
                                    'ProjectReport[project_id]' => $model->id
                                ]));
                                $this->context->addPanelUrl('Messages [' . $model->client->getMessages()
                                    ->count() . ']', Url::toRoute([
                                    '/calling/message/chat',
                                    'phone' => $model->client->phone
                                ]));
                            }
                        }
                        $this->context->addPanelUrl('TestRequests [' . $model->getTestRequests()
                            ->count() . ']', Url::toRoute([
                            '/qa/request/project',
                            'id' => $model->id
                        ]));
                        $this->context->addPanelUrl('Project Status [' . $model->getProjectStatuses()
                            ->count() . ']', Url::toRoute([
                            'project-status/project',
                            'id' => $model->id
                        ]));
                        $this->context->addPanelUrl('ReleaseSheets [' . $model->getReleaseSheetItems()
                            ->count() . ']', Url::toRoute([
                            'release-sheet-item/project',
                            'id' => $model->id
                        ]));
                        if (isset($model->git_enabled) && $model->git_enabled) {
                            $this->context->addPanelUrl('GIT Events[' . $model->getEvents()
                                ->count() . ']', Url::toRoute([
                                '/gitlab/event/index',
                                'id' => $model->id
                            ]));
                        }

                        $this->context->addPanelUrl('Skills [' . $model->getSkillProjects()
                            ->count() . ']', Url::toRoute([
                            'skill-project/index',
                            'id' => $model->id
                        ]));

                        $this->context->addPanelUrl('Meetings [' . $model->getMeetingsCount() . ']', Url::toRoute([
                            '/pms/meeting/project/',
                            'id' => $model->id
                        ]));

                        if (User::isAdmin() || User::hasRankGreaterThan(9000)) {
                            $this->context->addPanelUrl('Rooms[' . $model->getRooms()
                                ->count() . ']', Url::toRoute([
                                '/pms/project-room/room',
                                'id' => $model->id
                            ]));
                        }
                        $this->context->addPanel('Call History', 'callHistory', 'Log', $model, null, false);
                        $this->context->addPanel('Messages', 'messages', 'Message', $model);
                        $this->context->addPanelPage('Performance', $model, '_performance');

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