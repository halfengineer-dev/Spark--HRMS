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
 * @var app\modules\pms\models\search\Timer $searchModel
 */

?>
<?php Pjax::begin(['id'=>'timer-pjax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
    <?php
    echo TGridView::widget([
        'id' => 'timer-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            'id',
            [
                'attribute' => 'work_time',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->workTime;
                }
            ],
            [
                'attribute' => 'task_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('task_id', true);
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
            'created_on:datetime',
            'stopped_on:datetime',
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('created_by_id');
                }
            ],

            [
                'class' => 'app\components\grid\TActionColumn',
                'header' => '<a>Actions</a>'
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>

