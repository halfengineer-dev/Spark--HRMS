<?php
use app\components\grid\TGridView;
use yii\widgets\Pjax;
use yii\helpers\Html;
use app\models\User;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\models\search\User $searchModel
 */

?>

<?php Pjax::begin(["enablePushState"=>false,"enableReplaceState"=>false,'id' => 'user-pjax-grid']); ?>

    <?php

    echo TGridView::widget([
        'id' => 'user-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'exportable' => User::isAdmin(),
        'columns' => [
            'id',
            [
                'attribute' => 'profile_file',
                'format' => 'raw',
                'value' => function ($data) {
                    return Html::img($data->getImageUrl(50), [
                        'class' => 'img-fluid',
                        'alt' => $data,
                        'width' => '50px'
                    ]);
                },
                'contentOptions' => [
                    'class' => 'text-center'
                ]
            ],
            'full_name',
            'email:email',
            /* 'password',*/
            /* 'date_of_birth:date',*/
            /* 'gender',*/
            /* 'about_me',*/
            /* 'contact_no',*/
            /* 'address',*/
            /* 'latitude',*/
            /* 'longitude',*/
            /* 'city',*/
            /* 'country',*/
            /* 'zipcode',*/
            /* 'language',*/
            
            /* 'tos',*/
           // 'role_id',
        		
        	[
                'attribute' => 'role_id',
                'filter' => $searchModel->getRoleOptions(),
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('role_id');
                }
            ],
            [
                'attribute' => 'state_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getStateOptions() : null,
                'value' => function ($data) {
                    return $data->getStateBadge();
                }
            ],
            [
                'attribute' => 'type_id',
                'header' => '<a>Department</a>',
                'filter' => isset($searchModel) ? $searchModel->getDepartmentOptions() : null,
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('type_id');
                }
            ],
            [
                'header' => 'Pending Tasks',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getPendingTasks()->count();
                },
                'contentOptions' => [
                    'class' => 'text-center'
                ]
            ],
            [
                'header' => 'User Status',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getPendingUserStatuses()->count();
                },
                'contentOptions' => [
                    'class' => 'text-center'
                ]
            ],
            [
                'attribute' => 'Project Status',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getStateOptions() : null,
                'value' => function ($data) {
                    return $data->getPendingProjectStatuses()->count();
                },
                'contentOptions' => [
                    'class' => 'text-center'
                ]
            ],
            /* 'last_visit_time:datetime',*/
            /* 'last_action_time:datetime',*/
            /* 'last_password_change:datetime',*/
            /* 'login_error_count',*/
            /* 'activation_key',*/
            /* 'timezone',*/
            'created_on:datetime',
            /* 'updated_on:datetime',*/
            /* [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('created_by_id');
                }
            ], */
            [
                'class' => 'app\components\grid\TActionColumn',
                'header' => '<a>Actions</a>'
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>


