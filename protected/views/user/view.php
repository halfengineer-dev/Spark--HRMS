<?php
use app\base\BasePageHeader;
use app\models\User;
use app\modules\workflow\widgets\UserAction;
use yii\bootstrap4\Alert;
use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\models\User */

/* $this->title = $model->label() .' : ' . $model->id; */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Users'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>
<div class="wrapper">
	<div class="card">
      <?php
    echo BasePageHeader::widget([
        'model' => $model
    ]);
    ?>
   </div>
    	
	<?php
if (is_null($model->profile)) {
    echo Alert::widget([
        'options' => [
            'class' => 'alert-warning'
        ],
        'body' => "Kindly add User's Profile"
    ]);
}
?>
	<div class="user-view">
		<div class="row">
			<div class="col-md-9">
				<div class="card">
					<div class=" card-body profile-panel">
                  <?php
                $this->context->startPanel();

                if (User::isAdmin() || User::hasRankGreaterThan(9000) || User::hasAccess(5000, 'HR')) {
                    $this->context->addPanelUrl('Performance ', Url::toRoute([
                        'user/summary',
                        'id' => $model->id
                    ]));
                }
                $this->context->addPanelPage('Detail', $model, 'userProfile');
                if (User::isAdmin()) {
                    $this->context->addPanel('Appraisals', 'employeePackages', 'Package', $model);
                    $this->context->addPanel('Assets', 'logs', 'Log', $model, null, false);
                    $this->context->addPanel('Access Cards', 'accessCards', 'AccessCard', $model);
                    $this->context->addPanel('LoginHistories', 'loginHistories', 'LoginHistory', $model);
                }
                if (User::isAdmin() || User::hasDepartment("HR")) {
                    $this->context->addPanel('Goals', 'myReviewGoals', 'Goal', $model, null, false);
                }
                $this->context->addPanelUrl('Attendance [' . $model->getAttendanceRecordsUser()
                    ->count() . ']', Url::toRoute([
                    'attendance/record/record-user',
                    'id' => $model->id
                ]));

                $this->context->addPanel('Projects', 'pmsProjects', 'Project', $model);
                $this->context->addPanel('Tasks', 'tasks', 'Task', $model, null, false);
                $this->context->addPanel('Bugs', 'bugs', 'Task', $model, null, false);
                $this->context->addPanel('Vehicles', 'vehicles', 'Vehicle', $model);
                $this->context->addPanel('Project Status', 'pmsProjectStatuses', 'ProjectStatus', $model, null, false);
                $this->context->addPanel('User Status', 'userStatuses', 'UserStatus', $model);
                $this->context->addPanel('Project Feedback', 'pmsClientFeedbacks', 'ClientFeedback', $model, null, false);
                $this->context->addPanel('Leave Requests', 'attendanceLeaveRequests', 'LeaveRequest', $model);
                $this->context->addPanel('Documents', 'wikiDocuments', 'Document', $model);
                $this->context->addPanel('Files', 'userFiles', 'File', $model);
                $this->context->addPanel('Tickets', 'helpdeskTickets', 'Ticket', $model);
                if (User::isAdmin() || User::hasDepartment("HR") || User::hasRankGreaterThan(1000)) {
                    $this->context->addPanel('Monthly Feedbacks', 'feedbacks', 'Feedback', $model);
                }
                $this->context->addPanel('Skills', 'skills', 'Skill', $model);
                $this->context->addPanel('GitCommits', 'gitCommits', 'Commit', $model);

                if (Yii::$app->hasModule('payroll')) {
                    $this->context->addPanelUrl('Payslips', Url::toRoute([
                        'payroll/payslip/index',
                        'id' => $model->id
                    ]));
                }
                $this->context->addPanel('WFH', 'hrisWfhRequests', 'WfhRequest', $model);
                $this->context->addPanel('Vaccinations', 'vaccinations', 'Record', $model);
                $this->context->addPanel('Activities', 'myFeeds', 'Feed', $model);
                $this->context->endPanel();
                ?>
               </div>
				</div>
			</div>
			<div class="col-md-3 pr0">
				<div class="card profile-panel1">
					<div class="card-body">
					
                  <?php
                $fileModel = ($model->profile) ? $model->profile->getImageFile() : '';
                if ($fileModel) {
                    echo Html::img($fileModel->getImageUrl(250), [
                        'class' => 'img-fluid',
                        'alt' => $model,
                        'width' => '100%'
                    ]);
                } else {
                    echo Html::img($model->getImageUrl(250), [
                        'class' => 'img-fluid',
                        'alt' => $model,
                        'width' => '100%'
                    ]);
                }
                ?>
                  <?php
                echo \app\components\TDetailView::widget([
                    'showToolbar' => false,
                    'model' => $model,
                    'columns' => 1,
                    'attributes' => [
                        // 'id',
                        'full_name',
                        // 'email:email',
                        /*
                         * 'password',
                         * 'date_of_birth:date',
                         */
                        [
                            'attribute' => 'gender',
                            'format' => 'raw',
                            'value' => ($model->profile) ? $model->profile->genderType : 'Male'
                        ],
                        
                       /*   * 'about_me',
                         * 'contact_no',
                         * 'address',
                         * 'latitude',
                         * 'longitude',
                         * 'city',
                         * 'country',
                         * 'zipcode',
                         * 'language',
                         * 'profile_file',
                         * 'tos:boolean',
                         */

                        [
                            'attribute' => 'role_id',
                            'format' => 'raw',
                            'value' => $model->getRelatedDataLink('role_id')
                        ],

                        [
                            'attribute' => 'state_id',
                            'format' => 'raw',
                            'value' => $model->getStateBadge()
                        ],
                        [
                            'attribute' => 'type_id',
                            'label' => 'Department',
                            'format' => 'raw',
                            'value' => $model->getRelatedDataLink('type_id')
                        ],
                        [
                            'attribute' => 'type_id',
                            'label' => 'Current Experience',
                            'format' => 'raw',
                            'value' => $model->getCurrentExperience()
                        ],
                        [
                            'attribute' => 'type_id',
                            'label' => 'Total Experience',
                            'format' => 'raw',
                            'value' => $model->getExperience()
                        ],
                        [
                            'attribute' => 'state_id',
                            'label' => 'Attendance',
                            'format' => 'raw',
                            'value' => $model->getAttendanceBadge()
                        ],
                        [
                            'attribute' => 'state_id',
                            'label' => 'Currently',
                            'format' => 'raw',
                            'value' => $model->getCurrentlyStatus()
                        ],
                        [
                            'label' => 'Working Hours',
                            'format' => 'raw',
                            'value' => ($model->profile) ? $model->profile->getWorkingHours() : ''
                        ],
                        [
                            'label' => 'Active Bond',
                            'format' => 'raw',
                            'value' => ($model->profile && $model->profile->activeBond) ? $model->profile->activeBond->type : null,
                            'visible' => ($model->profile && $model->profile->activeBond)
                        ],
                        [
                            'label' => 'Bond Valid till',
                            'format' => 'date',
                            'value' => ($model->profile && $model->profile->activeBond) ? $model->profile->activeBond->valid_till : null,
                            'visible' => ($model->profile && $model->profile->activeBond)
                        ],
                        [
                            'attribute' => 'rating',
                            'label' => 'Last Rating',
                            'format' => 'text',
                            'value' => $model->getLatestRating()
                        ],
                        // 'last_visit_time:datetime',
                        // 'last_action_time:datetime',
                        // 'last_password_change:datetime',
                        // 'login_error_count',
                        /* 'activation_key', */
                        // 'timezone',
                        'created_on:date'
                        // 'updated_on:datetime'
                        /*
                     * [
                     * 'attribute' => 'created_by_id',
                     * 'format' => 'raw',
                     * 'value' => $model->getRelatedDataLink ( 'created_by_id' )
                     * ]
                     */
                    ]
                ])?>
               </div>
				</div>
			</div>
		</div>
	</div>
   <?php
echo UserAction::widget([
    'model' => $model,
    'attribute' => 'state_id',
    'states' => $model->getStateOptions(),
    'visible' => User::hasRankGreaterThan(5000)
]);
?>
   <?php echo  \app\modules\comment\widgets\CommentsWidget::widget(['model'=>$model]); ?>
</div>