<?php
use app\components\grid\TGridView;
use yii\widgets\Pjax;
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
        'id' => 'client-grid-view-' . $tab,
        'dataProvider' => $dataProvider,
        // 'filterModel' => $searchModel,
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'columns' => [
            'country',
            'count',
            [
                'attribute' => 'total_paid_amount ($)',
                'format' => 'raw',
                'value' => function ($data) {
                    return '$' . $data->total_paid_country;
                }
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>


