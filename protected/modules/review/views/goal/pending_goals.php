<?php
use app\components\grid\TGridView;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\Pjax;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\models\search\User $searchModel
 */

?>
<?php  Pjax::begin(["enablePushState"=>false,"enableReplaceState"=>false .(isset($tab)?$tab:""),'id' => 'user-pjax-grid']); ?>
    <?php

    echo TGridView::widget([
        'id' => 'goal-grid-view' . (isset($tab) ? $tab : ""),
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'columns' => [
            // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],

            'id',
            'profile.emp_code',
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
            /* ['attribute' => 'profile_file','filter'=>$searchModel->getFileOptions(),
			'value' => function ($data) { return $data->getFileOptions($data->profile_file);  },],*/
            /* 'tos',*/
            [
                'attribute' => 'role_id',
                'filter' => isset($searchModel) ? $searchModel->getRoleOptions() : null,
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
            'last_visit_time:datetime',
            /* 'last_action_time:datetime',*/
            /* 'last_password_change:datetime',*/
            /* 'login_error_count',*/
            /* 'activation_key',*/
            /* 'timezone',*/
            'created_on:datetime',
            /* 'updated_on:datetime',*/
            /* [
			'attribute' => 'created_by_id', 
			'format'=>'raw',
			'value' => function ($data) { return $data->getRelatedDataLink('created_by_id');  },],*/

            [
                'class' => 'app\components\TActionColumn',
                'header' => '<a>Actions</a>',
                'template' => "{add}",
                'buttons' => [
                    'add' => function ($url, $model, $key) {
                        return Html::a("<span class='fa fa-plus' title='add'></span> ", Url::toRoute([
                            '/review/goal/add',
                            'id' => $model->id
                        ]), [
                            'class' => 'btn btn-info'
                        ]);
                    }
                ]
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>

