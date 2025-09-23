<?php
use app\components\TDashBox;
use yii\helpers\Url;
use miloschuman\highcharts\Highcharts;
use app\modules\electricity\models\Charges;
use app\modules\electricity\models\Reading;
use app\modules\electricity\models\Meter;
?>
<div class="wrapper">
	<div class="card">
		<div class="card-body">
         <?php
        echo TDashBox::widget([
            'items' => [
                [
                    'url' => Url::toRoute([
                        '/electricity/meter/index'
                    ]),
                    'data' => Meter::findActive()->count(),
                    'header' => 'Total Meter'
                ],
                [
                    'url' => Url::toRoute([
                        '/electricity/charges'
                    ]),
                    'data' => Charges::find()->where([
                        '<=',
                        'valid_from',
                        date('Y-m-d')
                    ])->
                    sum('unit_rate') ?: 0,
                    'header' => 'Today Charges'
                ],

                [
                    'url' => Url::toRoute([
                        '/electricity/reading/index'
                    ]),
                    'data' => Reading::find()->where([
                        'reading_date' => date('Y-m-d')
                    ])->sum('meter_reading') ?: 0,
                    'header' => 'Today Reading'
                ]
            ]
        ]);

        ?>
      </div>
	</div>
	<div class="card">
		<div class="card-body">
			<div class="row">
				<div class="col-md-6">
               <?php

            $data = Charges::daily();
            echo Highcharts::widget([
                'options' => [
                    'credits' => [
                        'enabled' => false
                    ],
                    'title' => [
                        'text' => 'Charges '
                    ],
                    'chart' => [
                        'type' => 'spline'
                    ],
                    'xAxis' => [
                        'categories' => array_keys($data)
                    ],
                    'yAxis' => [
                        'title' => [
                            'text' => 'Count'
                        ]
                    ],
                    'series' => [
                        [
                            'name' => 'Polls',
                            'data' => array_values($data)
                        ]
                    ]
                ]
            ]);
            $data = Reading::daily();

            echo Highcharts::widget([
                'options' => [
                    'credits' => [
                        'enabled' => false
                    ],
                    'title' => [
                        'text' => 'Reading '
                    ],
                    'chart' => [
                        'type' => 'spline'
                    ],
                    'xAxis' => [
                        'categories' => array_keys($data)
                    ],
                    'yAxis' => [
                        'title' => [
                            'text' => 'Count'
                        ]
                    ],
                    'series' => [
                        [
                            'name' => 'Polls',
                            'data' => array_values($data)
                        ]
                    ]
                ]
            ]);

            ?>
            </div>
				<div class="col-md-6">
               <?php

            $data = Reading::monthly();
            echo Highcharts::widget([
                'scripts' => [
                    'highcharts-3d',
                    'modules/exporting'
                ],
                'options' => [
                    'credits' => [
                        'enabled' => false
                    ],
                    'chart' => [
                        'plotBackgroundColor' => null,
                        'plotBorderWidth' => null,
                        'plotShadow' => false,
                        'type' => 'pie'
                    ],
                    'title' => [
                        'text' => 'Statistics'
                    ],
                    'tooltip' => [
                        'valueSuffix' => ''
                    ],
                    'plotOptions' => [
                        'pie' => [
                            'allowPointSelect' => true,
                            'cursor' => 'pointer',
                            'dataLabels' => [
                                'enabled' => true
                            ],
                            // 'format' => '<b>{point.name}</b>: {point.percentage:.1f} %'
                            'showInLegend' => true
                        ]
                    ],
                    'htmlOptions' => [
                        'style' => 'min-width: 100%; height: 400px; margin: 0 auto'
                    ],
                    'series' => [
                        [
                            'name' => 'Total Count',
                            'colorByPoint' => true,
                            'data' => [
                                [
                                    'name' => 'Reading',
                                    'color' => '#0096ff',
                                    'y' => $data,
                                    'selected' => true
                                ]
                            ]
                        ]
                    ]
                ]
            ]);
            $data = Charges::monthly();
            echo Highcharts::widget([
                'scripts' => [
                    'highcharts-3d',
                    'modules/exporting'
                ],
                'options' => [
                    'credits' => [
                        'enabled' => false
                    ],
                    'chart' => [
                        'plotBackgroundColor' => null,
                        'plotBorderWidth' => null,
                        'plotShadow' => false,
                        'type' => 'pie'
                    ],
                    'title' => [
                        'text' => 'Statistics'
                    ],
                    'tooltip' => [
                        'valueSuffix' => ''
                    ],
                    'plotOptions' => [
                        'pie' => [
                            'allowPointSelect' => true,
                            'cursor' => 'pointer',
                            'dataLabels' => [
                                'enabled' => true
                            ],
                            // 'format' => '<b>{point.name}</b>: {point.percentage:.1f} %'
                            'showInLegend' => true
                        ]
                    ],
                    'htmlOptions' => [
                        'style' => 'min-width: 100%; height: 400px; margin: 0 auto'
                    ],
                    'series' => [
                        [
                            'name' => 'Total Count',
                            'colorByPoint' => true,
                            'data' => [
                                [
                                    'name' => 'Charges',
                                    'color' => '#0096ff',
                                    'y' => $data,
                                    'selected' => true
                                ]
                            ]
                        ]
                    ]
                ]
            ]);
            ?>
            </div>
			</div>
		</div>
	</div>
	<div class="card">
		<div class="card-body"></div>
	</div>
</div>