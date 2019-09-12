<?php
use app\components\TGridView;
use yii\widgets\Pjax;
use yii\helpers\Html;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\pms\models\search\Task $searchModel
 */

?>
<?php Pjax::begin(['id'=>'task-pjax-grid-'.$tab]); ?>
    <?php

    echo TGridView::widget([
        'id' => 'task-grid-view-'.$tab,
        'dataProvider' => $dataProvider,
        // 'filterModel' => $searchModel,
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'columns' => [
            'id',
            'full_name',
            [
                'attribute' => 'Attendance',
                'value' => function ($data) {
                    return $data->isPresentToday();
                }
            ],
            [
                'header' => '<a>Action</a>',
                'class' => 'app\components\TActionColumn',
                'template' => '{send_reminder}',
                'buttons' => [
                    
                    'send_reminder' => function ($url, $model, $key) {
                    if ($model->isPresentToday() == "Present") {
                        return Html::a("<span class='fa fa-paper-plane' title='Send Reminder'></span> ", [
                            'report/reminder',
                            'id'=>$model->id
                           
                        ], [
                            'class' => 'btn btn-danger',
                            'style' => 'padding: 0px 5px;border-radius: 0;'
                        ]);
                    }
                    }
                    ]
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>


