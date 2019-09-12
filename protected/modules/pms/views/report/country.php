<?php
use app\components\TGridView;
use yii\widgets\Pjax;
use app\models\User;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\pms\models\search\Project $searchModel
 */

?>
<?php Pjax::begin(['id'=>'client-pjax-grid-'.$tab]); ?>
    <?php

    echo TGridView::widget([
        'id' => 'client-grid-view-'.$tab,
        'dataProvider' => $dataProvider,
       // 'filterModel' => $searchModel,
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'columns' => [
          'country',
            [
                'attribute' => 'Count',
                'format' => 'raw',
                'value' => function ($data) {
                return $data->getTotalClients($data->country);
                }
            ],
        ]
    ]);
    ?>
<?php Pjax::end(); ?>


