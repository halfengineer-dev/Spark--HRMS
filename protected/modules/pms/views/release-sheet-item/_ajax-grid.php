<?php
use app\components\grid\TGridView;
use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;
use app\models\User;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\pms\models\search\ReleaseSheetItem $searchModel
 */

?>

<?php
if (! empty($menu))
    echo Html::a($menu['label'], $menu['url'], $menu['htmlOptions']);
?>



<?php Pjax::begin(['id'=>'release-sheet-item-pjax-ajax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
    <?php

    echo TGridView::widget([
        'id' => 'release-sheet-item-ajax-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'showFooter' => true,
        'footerRowOptions' => [
            'style' => 'font-weight:bold;color:#ff44ff;font-size:150%'
        ],
        'columns' => [
            // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],

            'id',
            /* 'description:html',*/
            [
                'attribute' => 'project_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('project_id');
                }
            ],
            [
                'attribute' => 'manager',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->project->manager;
                }
            ],
            [
                'attribute' => 'status',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getProjectStateOptions() : null,
                'value' => function ($data) {
                    return $data->project->getState();
                }
            ],
            /* 'milestone_id',*/
            [
                'attribute' => 'platform_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getPlatformOptions() : null,
                'value' => function ($data) {
                    return $data->getRelatedDataLink('platform_id');
                }
            ],
            [
                'attribute' => 'type_id',
                'filter' => isset($searchModel) ? $searchModel->getTypeOptions() : null,
                'value' => function ($data) {
                    return $data->getType();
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
                'attribute' => 'testing_count',
                'value' => function ($data) {
                    return $data->getReleaseTestRequests()->count();
                }
            ],

            [
                'class' => 'app\components\grid\TSumColumn',
                'attribute' => 'Project Tasks',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getProjectTasksQuery()->count();
                }
            ],
            [
                'attribute' => 'mergeCount',
                'value' => function ($data) {
                    return $data->getMergeCount();
                }
            ],

            'comment:html',
            // [
            // 'label' => 'Release Date',
            // 'value' => function ($data) {
            // return $data->release_date;
            // }
            // ],
            [
                'label' => 'Last Release',
                'value' => function ($data) {
                    return $data->getLastRelease();
                }
            ],
            [
                'label' => 'Client Date',
                'format' => 'date',
                'value' => function ($data) {
                    return $data->client_date;
                },
                'visible' => User::hasRankGreaterThan(9000)
            ],
            [
                'class' => 'app\components\grid\TSumColumn',
                'label' => 'Work Done (Hr)',
                'value' => function ($data) {
                    return $data->getReleaseTime();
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

