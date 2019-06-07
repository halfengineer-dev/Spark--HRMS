<?php
use app\components\TGridView;
use app\models\User;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\Pjax;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\pms\models\search\ReleaseSheet $searchModel
 */

?>
<?php 
if(isset($model)){
    $searchModel = new \app\modules\pms\models\search\ReleaseSheet();
    $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
    echo Html::a('Add',[
        'release-sheet/add',
        'id' => $model->id
    ], [
        'class' => 'glyphicon glyphicon-plus'
    ]);
}

?>
<?php Pjax::begin(['id'=>'release-sheet-pjax-grid']); ?>
    <?php

echo TGridView::widget([
        'id' => 'release-sheet-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'columns' => [
          
            [
                'attribute' => 'id',
                'filter' =>false
               
            ],
            [
                'attribute' => 'date',
                'filter' =>false
                ],
            [
                'attribute' => 'type_id',
                'filter' =>false,
                //'filter' => isset($searchModel) ? $searchModel->getTypeOptions() : null,
                'value' => function ($data) {
                    return $data->type;
                }
            ],
            [
                'attribute' => 'state_id',
                'format' => 'raw',
                'filter' =>false,
               // 'filter' => isset($searchModel) ? $searchModel->getStateOptions() : null,
                'value' => function ($data) {
                    return $data->getStateBadge();
                }
            ],
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'filter' =>false,
                'value' => function ($data) {
                    return $data->getRelatedDataLink('created_by_id');
                }
            ],

            [
                'class' => 'app\components\TActionColumn',
                'header' => '<a>Actions</a>',
                 'template' => '{view}',
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>

