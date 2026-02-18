<?php
use miloschuman\highcharts\Highcharts;

/** @var array $months */
/** @var array $request_count */
/** @var array $expense_total */
/** @var array $booking_total */
/** @var array $accomodation_total */
/** @var array $event_total */
/** @var array $currency_data */
?>
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <?= Highcharts::widget([
                    'options' => [
                        'credits' => ['enabled' => false],
                        'title' => ['text' => Yii::t('app', 'Costs by Category')],
                        'chart' => ['type' => 'column'],
                        'xAxis' => [
                            'categories' => $months
                        ],
                        'yAxis' => [
                            'title' => ['text' => 'Amount']
                        ],
                        'series' => [
                            [
                                'name' => 'Expenses',
                                'data' => array_values($expense_total),
                                'color' => '#8884d8'
                            ],
                            [
                                'name' => 'Bookings',
                                'data' => array_values($booking_total),
                                'color' => '#82ca9d'
                            ],
                            [
                                'name' => 'Accommodations',
                                'data' => array_values($accomodation_total),
                                'color' => '#ffc658'
                            ],
                            [
                                'name' => 'Events',
                                'data' => array_values($event_total),
                                'color' => '#ff8042'
                            ],
                        ]
                    ]
                ]); ?>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <?= Highcharts::widget([
                    'options' => [
                        'credits' => ['enabled' => false],
                        'title' => ['text' => Yii::t('app', 'Spending by Currency')],
                        'chart' => ['type' => 'pie'],
                        'plotOptions' => [
                            'pie' => [
                                'allowPointSelect' => true,
                                'cursor' => 'pointer',
                                'dataLabels' => [
                                    'enabled' => true,
                                    'format' => '<b>{point.name}</b>: {point.percentage:.1f} %'
                                ]
                            ]
                        ],
                        'series' => [
                            [
                                'name' => 'Total Amount',
                                'colorByPoint' => true,
                                'data' => $currency_data
                            ]
                        ]
                    ]
                ]); ?>
            </div>
        </div>
    </div>
</div>