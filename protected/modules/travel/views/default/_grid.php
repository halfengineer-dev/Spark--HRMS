<?php
use app\components\grid\TGridView;

/** @var yii\data\ArrayDataProvider $items */
?>
<div class="table-responsive">
    <?php

echo TGridView::widget([
        'dataProvider' => $items,
        'columns' => [
            [
                'attribute' => 'time',
                'label' => Yii::t('app', 'Month')
            ],
            [
                'attribute' => 'request_count',
                'label' => Yii::t('app', 'Travel Requests')
            ],
            [
                'attribute' => 'expense_total',
                'label' => Yii::t('app', 'Expenses'),
                'value' => function ($model) {
                    return number_format($model['expense_total'], 2);
                }
            ],
            [
                'attribute' => 'booking_total',
                'label' => Yii::t('app', 'Bookings'),
                'value' => function ($model) {
                    return number_format($model['booking_total'], 2);
                }
            ],
            [
                'attribute' => 'accomodation_total',
                'label' => Yii::t('app', 'Accommodations'),
                'value' => function ($model) {
                    return number_format($model['accomodation_total'], 2);
                }
            ],
            [
                'attribute' => 'event_total',
                'label' => Yii::t('app', 'Events'),
                'value' => function ($model) {
                    return number_format($model['event_total'], 2);
                }
            ],
            [
                'label' => Yii::t('app', 'Total Cost'),
                'headerOptions' => [
                    'style' => 'font-weight: bold; background-color: #f5f5f5;'
                ],
                'contentOptions' => [
                    'style' => 'font-weight: bold; background-color: #f5f5f5;'
                ],
                'value' => function ($model) {
                    return number_format($model['total_cost'], 2);
                }
            ]
        ]
    ]);
    ?>
</div>