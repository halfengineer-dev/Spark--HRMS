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
 * @var app\modules\qa\models\search\Issue $searchModel
 */

?>
<?php
Pjax::begin([
    'id' => 'issue-pjax-grid',
    'enablePushState' => false,
    'enableReplaceState' => false
]);
?>
    <?php

    echo TGridView::widget([
        'id' => 'issue-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            'id',
            'title',
            'url:url',
            /*'steps_to_reproduce:html',*/
            /* 'description:html', */
            /*
             * ['attribute' => 'type_id','filter'=>isset($searchModel)?$searchModel->getTypeOptions():null,
             * 'value' => function ($data) { return $data->getType(); },],
             */
            [
                'attribute' => 'state_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getStateOptions() : null,
                'value' => function ($data) {
                    return $data->getStateBadge();
                }
            ],
            [
                'attribute' => 'test_request_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('test_request_id');
                }
            ],
            [
                'attribute' => 'frequency',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getFrequencyOptions() : null,
                'value' => function ($data) {
                    return $data->getFrequency();
                }
            ],
            [
                'attribute' => 'priority_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getPriorityOptions() : null,
                'value' => function ($data) {
                    return $data->getPriority();
                }
            ],
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('created_by_id');
                }
            ],
            'created_on:datetime',

            [
                'class' => 'app\components\grid\TActionColumn',
                'header' => '<a>Actions</a>'
            ]
        ]
    ]);
    ?>
<?php

Pjax::end();
?>