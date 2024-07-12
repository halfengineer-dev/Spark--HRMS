<?php
use app\components\grid\TGridView;
use app\models\User;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\Pjax;
use app\modules\employee\models\Profile;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\employee\models\search\Profile $searchModel
 */

?>
<?php Pjax::begin(['id'=>'profile-pjax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
    <?php

    echo TGridView::widget([
        'id' => 'profile-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'exportable' => User::hasDepartment('HR'),
        'exportColumns' => Profile::getExportColumn(),
        'columns' => [
            'id',
            'full_name',
            [
                'attribute' => 'designation_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getDesignationOptions() : null,
                'value' => function ($data) {
                    return isset($data->currentPackage) ? $data->currentPackage->designation : '';
                }
            ],
            /* 'job_description:html',*/
            'joining_date:date',
            'exit_date:date',
            // 'emp_code',
            [
                'label' => 'Account Number',
                'format' => 'raw',
                'value' => function ($data) {
                    return isset($data->getActiveBank()->account) ? $data->getActiveBank()->account : '';
                }
            ],
            /* 'profile_image',*/
            'contact_no',
            /* 'private_email:email',*/
            'date_of_birth:date',
            [
                'attribute' => 'gender_type_id',
                'filter' => isset($searchModel) ? $searchModel->getGenderTypeOptions() : null,
                'value' => function ($data) {
                    return $data->getGenderType();
                }
            ],
            [
                'attribute' => 'matrial_type_id',
                'filter' => isset($searchModel) ? $searchModel->getMatrialTypeOptions() : null,
                'value' => function ($data) {
                    return $data->getMatrialType();
                }
            ],
            /* 'notice_period_days',*/

            /* 'alternate_contact',*/
            /* 'time_tracking_required',*/
            /* 'working_in_night_shift:boolean',*/
            /* 'working_hours',*/
            /* 'resume_id',*/
            /* ['attribute' => 'type_id','filter'=>isset($searchModel)?$searchModel->getTypeOptions():null,
			'value' => function ($data) { return $data->getType();  },],*/
             [
                'attribute' => 'state_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getStateOptions() : null,
                'value' => function ($data) {
                    return $data->getStateBadge();
                }
            ],
            'created_on:datetime',
            [
                'attribute' => 'company_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getCompanyOptions() : null,
                'value' => function ($data) {
                    return $data->getRelatedDataLink('company_id');
                }
            ],
            /* [
				'attribute' => 'created_by_id',
				'format'=>'raw',
				'value' => function ($data) { return $data->getRelatedDataLink('created_by_id');  },
				],*/

            [
                'class' => 'app\components\grid\TActionColumn',
                'header' => '<a>Actions</a>'
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>
