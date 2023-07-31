<?php
use app\components\grid\TGridView;
use app\models\User;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\Pjax;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\review\models\search\Feedback $searchModel
 */

?>
<?php Pjax::begin(['id'=>'feedback-pjax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
    <?php
    echo TGridView::widget([
        'id' => 'feedback-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [

            'id',
            'month_year:date',
            [
                'attribute' => 'goal_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('goal_id');
                }
            ],
            /* 'comment:html',*/
            /* 'performance',*/
            /* 'skill',*/
            /* 'hardwork',*/
            /* 'workload',*/
            /* 'training_ability',*/
            /* 'attitude',*/
            /* 'communication',*/
            /* 'punctuality',*/
            /* 'manegerial_ability',*/
            /* 'others:html',*/
            /* 'training_required:html',*/
            /* 'data:html',*/
             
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
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getTypeOptions() : null,
                'value' => function ($data) {
                    return $data->type;
                }
            ],
            
           /*  [
                'attribute' => 'manager_id',
                'value' => function ($data) {
                    return $data->getManager();
                }
            ],  */
            [
                'attribute' => 'department_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->goal->user->department;
                }
            ],
            [
                'attribute' => 'rating',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getOverallRate();
                }
            ],
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('created_by_id');
                }
            ],
            [
                'attribute' => 'updated_on',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getCreatedDate();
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
