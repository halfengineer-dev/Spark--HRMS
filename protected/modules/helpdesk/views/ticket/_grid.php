<?php
use app\components\grid\TGridView;
use app\modules\comment\models\Comment;
use yii\widgets\Pjax;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\helpdesk\models\search\Ticket $searchModel
 */

?>
<?php Pjax::begin(['id'=>'ticket-pjax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
    <?php

    echo TGridView::widget([
        'id' => 'ticket-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            'id',
            'title',
            /* 'description:html',*/
            [
                'attribute' => 'helpdesk_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getHelpdeskOptions() : null,
                'value' => function ($data) {
                    return $data->getRelatedDataLink('helpdesk_id');
                }
            ],
            [
                'attribute' => 'type_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getTypeOptions() : null,
                'value' => function ($data) {
                    return $data->getRelatedDataLink('type_id');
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
            'conclusion',
            [
                'attribute' => 'priority_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getPriorityOptions() : null,
                'value' => function ($data) {
                    return $data->getPriority();
                }
            ],
            /* 'start_date:datetime',*/
            /* 'end_date:datetime',*/
            /* [
                'attribute' => 'estimated_time',
                'format' => 'raw',
                'value' => function ($data) {
                return Ticket::convert_seconds($data->estimated_time);
                }
                ],
                [
                    'attribute' => 'actual_time',
                    'format' => 'raw',
                    'value' => function ($data) {
                    return Ticket::convert_seconds($data->actual_time);
                    }
                    ], */
             [
                'attribute' => 'assign_to_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('assign_to_id');
                }
            ],
            [
                'attribute' => 'pending_on_id',
                'label' => 'Pending On',
                'format' => 'raw',
                'value' => function ($model) {
                    $lastComment = $model->lastComment;
                    if (! $lastComment) {
                        return $model->getRelatedDataLink('assign_to_id');
                    }
                    if ($lastComment->created_by_id == $model->created_by_id) {
                        return $model->getRelatedDataLink('assign_to_id');
                    }
                    return $model->getRelatedDataLink('created_by_id');
                }
            ],
            'created_on:datetime',
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('created_by_id');
                }
            ],
            [
                'attribute' => 'comment',
                'label' => 'Comment',
                'format' => 'raw',
                'value' => function ($data) {
                    return Comment::getLastComment($data);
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
