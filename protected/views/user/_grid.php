<?php
use app\components\MassAction;
use app\components\grid\TGridView;
use app\models\User;
use yii\helpers\Url;
use yii\widgets\Pjax;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\models\search\User $searchModel
 */

?>

<?php

if (User::isAdmin()) {
    echo MassAction::widget([
        'url' => Url::toRoute([
            'user/mass'
        ]),
        'grid_id' => 'user-grid-view',
        'pjax_grid_id' => 'user-pjax-grid'
    ]);
}
?>

<?php Pjax::begin(["enablePushState"=>false,"enableReplaceState"=>false,'id' => 'user-pjax-grid']); ?>

    <?php

    echo TGridView::widget([
        'id' => 'user-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'columns' => [
            // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],
            [
                'name' => 'check',
                'class' => 'yii\grid\CheckboxColumn',
                'visible' => User::isAdmin()
            ],
            'id',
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
                }
            ],
            [
                'header' => 'User Status',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getPendingUserStatuses()->count();
                }
            ],
            [
                'attribute' => 'Project Status',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getStateOptions() : null,
                'value' => function ($data) {
                    return $data->getPendingProjectStatuses()->count();
                }
            ],
            /* 'last_visit_time:datetime',*/
            /* 'last_action_time:datetime',*/
            /* 'last_password_change:datetime',*/
            /* 'login_error_count',*/
            /* 'activation_key',*/
            /* 'timezone',*/
            'created_on:datetime',
            /* 'updated_on:datetime',*/
                              /*   [ 
										'attribute' => 'created_by_id',
										'format' => 'raw',
						                 'value' => function ($data) {
											return $data->getRelatedDataLink ( 'created_by_id' );
										} 
								], */
								
								[
                'class' => 'app\components\TActionColumn',
                'template' => '{view} {update} {delete}',
                'header' => '<a>Actions</a>'
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>


