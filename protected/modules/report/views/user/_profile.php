<?php
use app\components\grid\TGridView;
use app\models\User;
use yii\widgets\Pjax;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\models\search\User $searchModel
 */

?>
<?php Pjax::begin(['id' => 'user-pjax-grid-'.$tab,]); ?>

    <?php

    echo TGridView::widget([
        'id' => 'user-pjax-grid-'.$tab,
        'dataProvider' => $dataProvider,
        // 'filterModel' => $searchModel,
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
            [
                'attribute' => 'Emp ID',
                'value' => function ($data) {
                    return isset($data->profile) ? $data->profile->emp_code : "NA";
                }
            ],
            [
                'attribute' => 'Company',
                'value' => function ($data) {
                    return isset($data->profile) ? $data->profile->company->title : "NA";
                }
            ],
            [
                'attribute' => 'Department',
                'value' => function ($data) {
                    return isset($data->department) ? $data->department : "NA";
                }
            ],
            [
                'attribute' => 'Role',
                'value' => function ($data) {
                    return isset($data->role) ? $data->role : "NA";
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
                'attribute' => 'Current Salary',
                'value' => function ($data) {
                    return $data->lastSalary() != null ? $data->lastSalary()->gross : null;
                },
                'visible' => User::isAdmin()
            ],
            [
                'attribute' => 'CTC',
                'value' => function ($data) {
                    return $data->lastSalary() != null ? $data->lastSalary()->ctc : null;
                },
                'visible' => User::isAdmin()
            ],

            'created_on:datetime',
            [
                'class' => 'app\components\TActionColumn',
                'template' => '{view} {update} {delete}',
                'header' => '<a>Actions</a>',
                'visible' => User::isAdmin()
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>



