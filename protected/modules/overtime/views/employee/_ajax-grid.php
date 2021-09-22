<?php
use app\components\grid\TGridView;
use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;
use yii\helpers\Url;
use app\modules\overtime\models\Employee;
use app\models\User;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\overtime\models\search\Employee $searchModel
 */

?>


<?php
if (! empty($menu))

    echo Html::a($menu['label'], Url::toRoute([
        'record/select-employees',
        'id' => $id
    ]), $menu['htmlOptions']);

?>



<?php Pjax::begin(['id'=>'employee-pjax-ajax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
    <?php

    echo TGridView::widget([
        'id' => 'employee-ajax-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'columns' => [
            // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],

            'id',
            [
                'attribute' => 'user_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('user_id');
                }
            ],
            [
                'label' => 'Pending Tasks Count',
                'format' => 'raw',
                'value' => function ($data) {
                    return Employee::getPendingTaskCount($data->user_id);
                }
            ],
            /* 'in_time:datetime',*/
            /* 'out_time:datetime',*/
            [
                'attribute' => 'state_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getStateOptions() : null,
                'value' => function ($data) {
                    return $data->getStateBadge();
                }
            ],
            [
                'attribute' => 'is_payable',
                'format' => 'boolean',
                'value' => function ($data) {
                    return $data->is_payable;
                },
                'visible' => User::hasRankGreaterThan(10000)
            ],
            [
                'attribute' => 'duration_type',
                'filter' => isset($searchModel) ? $searchModel->getDurationTypeOptions() : null,
                'value' => function ($data) {
                return $data->getDurationType();
                }
            ],
            /* 'created_on:datetime',*/
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('created_by_id');
                }
            ],

            [
                'class' => 'app\components\TActionColumn',
                'header' => '<a>Actions</a>'
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>

