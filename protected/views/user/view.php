<?php
use app\base\BasePageHeader;
use app\models\User;
use app\modules\workflow\widgets\UserAction;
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
	<div class="panel">
<?php

echo BasePageHeader::widget([
    'model' => $model
]);
?>
</div>

	<div class="widget light-widget ">
		<div class="user-view">
			<div class="row">
				<div class="col-md-3 pr0">
					<div class="panel profile-panel1">
						<div class="panel-body">
							<div class="profileimage">
                        
    
                <?php
                echo Html::img($model->getImageUrl(), [
                    'class' => 'img-responsive',
                    'alt' => $model,
                    'width' => '100%'
                ])?>
                   <!--  <p>
                    <?=Html::a('Download image ', $model->imageUrl, ['class' => 'btn btn-warning'])?>
                </p> -->
             <?php

            echo \app\components\TDetailView::widget([
                'model' => $model,

                'options' => [
                    'class' => 'table border-0 table-striped'
                ],
                'attributes' => [
                    // 'id',
                    // 'full_name',
                    // 'email:email',
                    /*
                     * 'password',
                     * 'date_of_birth:date',
                     * 'gender',
                     * 'about_me',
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
				<div class="col-md-9">
					<div class="panel">
						<div class=" panel-body profile-panel">
<?php
$this->context->startPanel();
$this->context->addPanelPage('Profile', $model, 'userProfile');
$this->context->addPanelUrl('Details', Url::toRoute([
    '/employee/identity/index',
    'id' => $model->id
]));
if (User::isAdmin()) {
    $this->context->addPanelUrl('Family', Url::toRoute([
        '/employee/family/index',
        'id' => $model->id
    ]));
    $this->context->addPanelUrl('Address', Url::toRoute([
        '/employee/address/index',
        'id' => $model->id
    ]));
    $this->context->addPanelUrl('Education', Url::toRoute([
        '/employee/education/index',
        'id' => $model->id
    ]));
    $this->context->addPanelUrl('Attributes', Url::toRoute([
        '/employee/attributes/index',
        'id' => $model->id
    ]));
    $this->context->addPanelUrl('Fitness', Url::toRoute([
        '/employee/fitness/index',
        'id' => $model->id
    ]));
    $this->context->addPanelUrl('Bank Details', Url::toRoute([
        '/employee/bank/index',
        'id' => $model->id
    ]));
    $this->context->addPanelUrl('Work History', Url::toRoute([
        '/employee/work-history/index',
        'id' => $model->id
    ]));
    $this->context->addPanelUrl('References', Url::toRoute([
        '/employee/reference/index',
        'id' => $model->id
    ]));
    $this->context->addPanelUrl('Achievements', Url::toRoute([
        '/employee/award/index',
        'id' => $model->id
    ]));
    $this->context->addPanelUrl('Warning', Url::toRoute([
        '/employee/warning/index',
        'id' => $model->id
    ]));
    $this->context->addPanelUrl('Review Feedbacks', Url::toRoute([
        '/review/feedback/index',
        'id' => $model->id
    ]));
    $this->context->addPanelPage('Login History', $model, 'loginHistory');
    $this->context->addPanelPage('Performance', $model, 'userPerformance');
    $this->context->addPanelUrl('Salary History', Url::toRoute([
        '/employee/package/index',
        'id' => $model->id
    ]));
    $this->context->addPanelUrl('Exit Application', Url::toRoute([
        '/employee/relieve/index',
        'id' => $model->id
    ]));
}
$this->context->addPanelPage('Attendance', $model, 'userAttendance');
$this->context->addPanelPage('Projects', $model, 'userProject');
$this->context->addPanelPage('Tasks', $model, 'userTask');
$this->context->addPanel('Project Status', 'PmsProjectStatuses', 'ProjectStatus', $model);
$this->context->addPanelUrl('User Status', Url::toRoute([
    'user-status/index',
    'id' => $model->id
]));
$this->context->addPanelPage('Project Feedback', $model, 'projectFeedback');
$this->context->addPanelPage('Leave Requests', $model, 'userLeaves');
$this->context->addPanelPage('Documents', $model, 'userDocument');
$this->context->addPanelPage('Files', $model, 'userFile');
$this->context->addPanelPage('Tickets', $model, 'userTicket');
$this->context->addPanelUrl('User Skills', Url::toRoute([
    '/employee/skill/index',
    'id' => $model->id
]));
$this->context->addPanel('Feeds', 'feeds', 'Feed', $model);
$this->context->endPanel();
?>
				</div>
					</div>


				</div>



			</div>


		</div>
	</div>

	<div class=" panel ">
		<div class="row">
			<div class="col-sm-12">
								<?php

        echo UserAction::widget([
            'model' => $model,
            'attribute' => 'state_id',
            'states' => $model->getStateOptions(),
            'visible' => User::isAdmin()
        ]);
        ?>
				</div>
		</div>
	</div>

	<div class=" panel ">

				<?php echo  \app\modules\comment\widgets\CommentsWidget::widget(['model'=>$model]); ?>


			</div>
</div>

