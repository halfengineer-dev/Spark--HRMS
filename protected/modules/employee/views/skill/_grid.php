<?php
use app\components\grid\TGridView;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\bootstrap\Progress;
use app\models\User;
use yii\grid\GridView;
use yii\widgets\Pjax;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\employee\models\search\Skill $searchModel
 */

?>
<?php Pjax::begin(['id'=>'skill-pjax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
    <?php

    echo TGridView::widget([
        'id' => 'skill-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'columns' => [
            'id',
           /*  [
				'attribute' => 'employee_id',
				'format'=>'raw',
				'value' => function ($data) { return $data->getRelatedDataLink('employee_id');  },
				], */
            [
                'attribute' => 'skill_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('skill_id');
                }
            ],
            [
                'attribute' => 'level_id',
                'format' => 'raw',
                'value' => function ($model) {
                    return Progress::widget([
                        'percent' => ($model->level_id) * 10,
                        'label' => $model->level_id,
                        'barOptions' => [
                            'class' => $model->getProgressContext()
                        ]
                    ]);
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
                'class' => 'app\components\TActionColumn',
                'header' => '<a>Actions</a>'
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>
<script> 
