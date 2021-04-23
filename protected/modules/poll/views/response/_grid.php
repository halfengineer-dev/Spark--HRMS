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
 * @var app\modules\poll\models\search\Response $searchModel
 */

?>
<?php Pjax::begin(['id'=>'response-pjax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
    <?php
    echo TGridView::widget([
        'id' => 'response-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'columns' => [
            'id',

            [
                'attribute' => 'answer',
                'value' => function ($data) {
                    return $data->getQuestionResponse($data->question_id, $data->answer);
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
            ],

            [
                'class' => 'app\components\TActionColumn',
                'header' => '<a>Actions</a>'
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>


