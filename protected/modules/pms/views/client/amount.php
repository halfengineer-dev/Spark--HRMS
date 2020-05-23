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
            'id',
            'name',
            'email',
            'phone',
            'country',
            [
                'attribute' => 'Projects',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getProjects()->count();
                }
            ],
            [
                'attribute' => 'Spend amount ($)',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getTotalSpend();
                }
            ],
            [
                'header' => '<a>Last Payment Date</a>',
                'value' => function ($data) {
                    $invoice = $data->getLastPaymentDate();
                    return $invoice ? $invoice->paid_on : '';
                }
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>

