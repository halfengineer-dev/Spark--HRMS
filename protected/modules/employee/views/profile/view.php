<?php

use app\components\TRichTextEditor;
use app\models\User;
use app\modules\comment\widgets\CommentsWidget;
use app\modules\employee\widgets\Probation;
use app\modules\workflow\widgets\UserAction;
use yii\bootstrap5\Alert;
use yii\helpers\Html;
use yii\helpers\Url;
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
    <?php
    echo Probation::widget([
        'model' => $model
    ]);
    ?>

    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-9">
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
                            [
                                'attribute' => 'probation_till',
                                'format' => 'raw',
                                'value' => function ($model) {
                                    return Yii::$app->formatter->asDate($model->probation_till) . (($model->probation_completed) ? '' : $model->getProbationComplete());
                                }
                            ],
                            'probation_completed:date',
                            'date_of_birth:date',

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
                    ]) ?>
                </div>

                <div class="col-md-3 pr0">
                    <div class="card profile-panel1">
                        <div class="card-body">
                            <a
                                href="<?= Url::toRoute(['/employee/profile/update-image', 'id' => $model->id]) ?>">
                                <?php
                                if (! empty($model->profileImage)) {
                                    echo Html::img($model->profileImage->absoluteUrl, [
                                        'width' => '100%'
                                    ]);
                                }
                                ?>

                            </a>
                            <?php if (User::hasDepartment("HR")) { ?>
                                <div class="text-center p-2">
                                    <a
                                        href="<?= Url::toRoute(['/employee/profile/update-image', 'id' => $model->id]) ?>"
                                        class="btn btn-info"> Upload Image </a>
                                </div>
                            <?php } ?>
                            <?php
                            $user = $model->user;
                            echo \app\components\TDetailView::widget([
                                'showToolbar' => false,
                                'model' => $model,
                                'columns' => 1,
                                'attributes' => [
                                    'full_name',
                                    [
                                        'attribute' => 'gender',
                                        'format' => 'raw',
                                        'value' => $model->genderType
                                    ],

                                    [
                                        'attribute' => 'role_id',
                                        'format' => 'raw',
                                        'value' => $user->getRelatedDataLink('role_id')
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
                                        'value' => $user->getRelatedDataLink('type_id')
                                    ],
                                    [
                                        'attribute' => 'type_id',
                                        'label' => 'Current Exp.',
                                        'format' => 'raw',
                                        'value' => $user->getCurrentExperience()
                                    ],
                                    [
                                        'attribute' => 'type_id',
                                        'label' => 'Total Exp.',
                                        'format' => 'raw',
                                        'value' => $user->getExperience()
                                    ],
                                    [
                                        'attribute' => 'state_id',
                                        'label' => 'Attendance',
                                        'format' => 'raw',
                                        'value' => $user->getAttendanceBadge()
                                    ],
                                    [
                                        'attribute' => 'state_id',
                                        'label' => 'Currently',
                                        'format' => 'raw',
                                        'value' => $user->getCurrentlyStatus()
                                    ],
                                    [
                                        'label' => 'Working Hours',
                                        'format' => 'raw',
                                        'value' => $model->getWorkingHours()
                                    ],
                                    [
                                        'label' => 'Active Bond',
                                        'format' => 'raw',
                                        'value' => ($model->activeBond) ? $model->activeBond->type : null,
                                        'visible' => ($model->activeBond)
                                    ],
                                    [
                                        'label' => 'Bond Valid till',
                                        'format' => 'date',
                                        'value' => ($model->activeBond) ? $model->activeBond->valid_till : null,
                                        'visible' => ($model->activeBond)
                                    ],
                                    [
                                        'attribute' => 'rating',
                                        'label' => 'Last Rating',
                                        'format' => 'text',
                                        'value' => $user->getLatestRating()
                                    ],
                                    'created_on:date'
                                ]
                            ]) ?>
                        </div>
                    </div>
                </div>
            </div>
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

                    $this->context->addPanel('Awards', 'activeAwards', 'Award', $model, null, User::hasAccess(5000, 'HR'));

                    $this->context->addPanel('Banks', 'banks', 'Bank', $model /* ,null,true */);

                    $this->context->addPanel('Call History', 'callHistory', 'Log', $model, null, false);
                    $this->context->addPanel('Documents', 'documents', 'Document', $model /* ,null,true */);
                    $this->context->addPanel('Educations', 'educations', 'Education', $model /* ,null,true */);
                    $this->context->addPanel('Families', 'families', 'Family', $model /* ,null,true */);
                    $this->context->addPanel('Fitnesses', 'fitnesses', 'Fitness', $model /* ,null,true */);
                    $this->context->addPanel('Gratuity', 'gratuity', 'Gratuity', $model /* ,null,true */);
                    $this->context->addPanel('HealthCards', 'healthCards', 'HealthCard', $model /* ,null,true */);

                    /* $this->context->addPanel('Investments', 'investments', 'Investment', $model, null, User::hasAccess(1000, 'HR')); */

                    $this->context->addPanel('Roasters', 'roasters', 'Roaster', $model /* ,null,true */);
                    $this->context->addPanel('References', 'references', 'Reference', $model /* ,null,true */);
                    $this->context->addPanel('Relieves', 'relieves', 'Relieve', $model /* ,null,true */);
                    $this->context->addPanel('Skills', 'skills', 'Skill', $model /* ,null,true */);
                    $this->context->addPanel('Bonus', 'bonus', 'Bonus', $model, null, User::hasAccess(5000, 'HR'));
                    $this->context->addPanel('Warnings', 'warnings', 'Warning', $model /* ,null,true */);
                    $this->context->addPanel('Gifts', 'gifts', 'Gift', $model /* ,null,true */);
                    $this->context->addPanel('Claims', 'claims', 'Claim', $model /* ,null,true */);
                    $this->context->addPanel('Fines', 'fines', 'Fine', $model /* ,null,true */);
                    $this->context->addPanel('Travel Requests', 'travels', 'Request', $model /* ,null,true */);

                    $this->context->addPanel('Packages', 'activePackages', 'Package', $model, null, User::hasAccess(5000, 'HR'));

                    $this->context->addPanel('WorkHistories', 'workHistories', 'WorkHistory', $model /* ,null,true */);
                    $this->context->addPanel('Access Card', 'accessCard', 'AccessCard', $model /* ,null,true */);
                    $this->context->addPanel('Vehicles', 'vehicles', 'Vehicle', $model);
                    $this->context->addPanel('WFH', 'hrisWfhRequests', 'WfhRequest', $model);
                    $this->context->addPanel('Vaccinations', 'vaccinations', 'Record', $model);
                    $this->context->addPanel('Bonds', 'bonds', 'Bond', $model, null, User::hasAccess(1000, 'HR'));
                    $this->context->addPanel('Attributes', 'attributes0', 'Attributes', $model /* ,null,true */);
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