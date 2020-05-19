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
            //'skype_id',
            //'phone',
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
                'attribute' => 'company_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('company_id');
                }
            ],
            'created_on:datetime',

            [
                'class' => 'app\components\TActionColumn',
                'header' => '<a>Actions</a>'
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>

