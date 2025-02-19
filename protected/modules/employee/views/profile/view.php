<?php
use app\modules\comment\widgets\CommentsWidget;
use app\modules\workflow\widgets\UserAction;
use yii\bootstrap5\Alert;
use app\models\User;
use app\components\profileimage\ProfileImage;
use yii\helpers\Html;
use app\components\TRichTextEditor;
/* @var $this yii\web\View */
/* @var $model app\modules\employee\models\Profile */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Employees'),
    'url' => [
        '/employee'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Profiles'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
	<div class="card">

		<div class="profile-view">
			<?php

echo \app\components\PageHeader::widget([
    'model' => $model
]);
?>
        </div>
	</div>
<?php
if (is_null($model->identity)) {
    echo Alert::widget([
        'options' => [
            'class' => 'alert-danger'
        ],
        'body' => "Kindly add Employee's Identity"
    ]);
}
?>
	<div class="card">
		<div class="card-body">
				
    <?php

    echo \app\components\TDetailView::widget([
        'id' => 'profile-detail-view',
        'model' => $model,
        'attributes' => [
            'id',
            // 'full_name',
            [
                'attribute' => 'designation_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('designation_id')
            ],
            'emp_code',
            'joining_date:date',
            'exit_date:date',
            'profile_image',
            'contact_no:clickToCall',
            'alternate_contact',
            'private_email:email',
            'date_of_birth:date',
            'probation_till:date',
            [
                'attribute' => 'gender_type_id',
                'value' => $model->getGenderType()
            ],
            [
                'attribute' => 'matrial_type_id',
                'value' => $model->getMatrialType()
            ],
            'notice_period_days',

          /*  'time_tracking_required:boolean',
            'working_in_night_shift:boolean',
            [
                'attribute' => 'working_hours',
                'value' => $model->getWorkingType()
            ],*/
            // 'resume_id',
            /*
             * [
             * 'attribute' => 'type_id',
             * 'value' => $model->getType(),
             * ],
             */
            /*
             * [
             * 'attribute' => 'state_id',
             * 'format'=>'raw',
             * 'value' => $model->getStateBadge(),],
             */
            'created_on:datetime',
            [
                'attribute' => 'company_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('company_id')
            ],
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('created_by_id')
            ]
        ]
    ])?>

<?php

echo TRichTextEditor::process($model->job_description);
?>

		</div>
		<div class="card">
			<div class="card-body">
    <?php
    if (isset($model->identity)) {
        echo Html::a('Update', $model->identity->getUrl('update'), [
            'class' => 'btn btn-warning float-right'
        ]);
        echo \app\components\TDetailView::widget([
            'id' => 'identity-detail-view',
            'model' => $model->identity,
            'showToolbar' => false,
            'attributes' => [
                // 'id',
                'adhaar_number',
                'contact_no',
                'passport_no',
                'pan_number',
                'epf_number',
                'esi_number',
            /* [
			'attribute' => 'type_id',
			'value' => $model->getType(),
			], */
         /*   [
			'attribute' => 'state_id',
			'format'=>'raw',
			'value' => $model->getStateBadge(),],*/
            'created_on:datetime',

                [
                    'attribute' => 'created_by_id',
                    'format' => 'raw',
                    'value' => $model->identity->getRelatedDataLink('created_by_id')
                ]
            ]
        ]);
    }
    ?>
    </div>
		</div>
  <?php

echo UserAction::widget([
    'model' => $model,
    'attribute' => 'state_id',
    'states' => $model->getStateOptions()
]);
?>

	<div class="card">
			<div class="card-body">
				<div class="profile-panel">

<?php
$this->context->startPanel();
$this->context->addPanel('Identities', 'identities', 'Identity', $model /* ,null,true */);
$this->context->addPanel('Addresses', 'addresses', 'Address', $model /* ,null,true */);
$this->context->addPanel('Attributes', 'attributes0', 'Attributes', $model /* ,null,true */);
if (User::hasAccess(5000, 'HR')) {
    $this->context->addPanel('Awards', 'awards', 'Award', $model /* ,null,true */);
} else {
    $this->context->addPanel('Awards', 'activeAwards', 'Award', $model, null, false);
}

$this->context->addPanel('Banks', 'banks', 'Bank', $model /* ,null,true */);
if (User::hasAccess(1000, 'HR')) {
    $this->context->addPanel('Bonds', 'bonds', 'Bond', $model /* ,null,true */);
} else {
    $this->context->addPanel('Bonds', 'bonds', 'Bond', $model, null, false);
}
$this->context->addPanel('Call History', 'callHistory', 'Log', $model, null, false);
$this->context->addPanel('Documents', 'documents', 'Document', $model /* ,null,true */);
$this->context->addPanel('Educations', 'educations', 'Education', $model /* ,null,true */);
$this->context->addPanel('Families', 'families', 'Family', $model /* ,null,true */);
$this->context->addPanel('Fitnesses', 'fitnesses', 'Fitness', $model /* ,null,true */);
$this->context->addPanel('Gratuity', 'gratuity', 'Gratuity', $model /* ,null,true */);
$this->context->addPanel('HealthCards', 'healthCards', 'HealthCard', $model /* ,null,true */);
if (User::hasAccess(1000, 'HR')) {
    $this->context->addPanel('Investments', 'investments', 'Investment', $model /* ,null,true */);
} else {
    $this->context->addPanel('Investments', 'investments', 'Investment', $model, null, false);
}
$this->context->addPanel('Roasters', 'roasters', 'Roaster', $model /* ,null,true */);
$this->context->addPanel('References', 'references', 'Reference', $model /* ,null,true */);
$this->context->addPanel('Relieves', 'relieves', 'Relieve', $model /* ,null,true */);
$this->context->addPanel('Skills', 'skills', 'Skill', $model /* ,null,true */);
$this->context->addPanel('Bonus', 'bonus', 'Bonus', $model, null, false);
$this->context->addPanel('Warnings', 'warnings', 'Warning', $model /* ,null,true */);
$this->context->addPanel('Gifts', 'gifts', 'Gift', $model /* ,null,true */);
$this->context->addPanel('Claims', 'claims', 'Claim', $model /* ,null,true */);
$this->context->addPanel('Fines', 'fines', 'Fine', $model /* ,null,true */);
if (User::hasAccess(5000, 'HR')) {
    $this->context->addPanel('Packages', 'packages', 'Package', $model /* ,null,true */);
} else {
    $this->context->addPanel('Packages', 'activePackages', 'Package', $model, null, false);
}
$this->context->addPanel('WorkHistories', 'workHistories', 'WorkHistory', $model /* ,null,true */);
$this->context->addPanel('Access Card', 'accessCard', 'AccessCard', $model /* ,null,true */);
$this->context->addPanel('Vehicles', 'vehicles', 'Vehicle', $model);
$this->context->addPanel('WFH', 'hrisWfhRequests', 'WfhRequest', $model);
$this->context->addPanel('Vaccinations', 'vaccinations', 'Record', $model);
$this->context->addPanel('Files', 'files', 'File', $model /* ,null,true */);

$this->context->addPanel('Emails In', 'EmailsIn', 'EmailQueue', $model, 'smtp' /* ,null,true */);
$this->context->addPanel('Emails Out', 'EmailsOut', 'EmailQueue', $model, 'smtp' /* ,null,true */);
$this->context->addPanel('Activities', 'feeds', 'Feed', $model /* ,null,true */);
$this->context->endPanel();
?>
				</div>
			</div>
		</div>

<?php

echo CommentsWidget::widget([
    'model' => $model
]);
?>

</div>
</div>