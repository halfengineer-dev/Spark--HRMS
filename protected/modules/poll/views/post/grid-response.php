<?php
use app\components\grid\TGridView;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\poll\models\search\Response $searchModel
 */

?>
    <?php
    echo TGridView::widget([ 
        'id' => 'response-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'exportable' => true,
        'layout' => '{summary}{items}{pager}',
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'columns' => [
            [
                'attribute' => 'answer',
                'value' => function ($data) {
                    return $data->getQuestionResponse($data->question_id, $data->answer);
                }
            ],
            [
                'attribute' => 'question_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('question_id');
                }
            ],
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('created_by_id');
                }
            ]
        ]
    ]);
    ?>


