<?php
use app\components\grid\TGridView;
use app\models\User;
use yii\widgets\Pjax;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\pms\models\search\Project $searchModel
 */

?>

<?php Pjax::begin(['enablePushState'=>false,'enableReplaceState'=>false , 'id'=>'project-pjax-grid-'.$tab]); ?>
    <?php

    echo TGridView::widget([
        'id' => 'project-grid-view-' . $tab,
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            'id',
            'title',

            [
                'attribute' => 'client_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getClient() : null,
                'value' => function ($data) {
                    return $data->client->name;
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
                'attribute' => 'priority_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getPriorityOptions() : null,
                'value' => function ($data) {
                    return $data->getPriorityBadge();
                }
            ],
            'conclusion',
            [
                'attribute' => 'manager_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('manager_id');
                }
            ],
            'planned_end_date:date',
            User::hasRankGreaterThan('1000') ? [
                'header' => '<a>Action</a>',
                'class' => 'app\components\grid\TActionColumn'
            ] : [
                'header' => '<a>Action</a>',
                'class' => 'app\components\grid\TActionColumn',
                'template' => '{view}'
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>


