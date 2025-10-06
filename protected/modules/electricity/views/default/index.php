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

                'header' => 'Meters'
            ],
            [
                'url' => Url::toRoute([
                    '/electricity/reading/index'
                ]),
                'data' => Reading::getUnits(),
                'header' => 'Today Reading'
            ],

            [
                'url' => Url::toRoute([
                    '/electricity/charges'
                ]),
                'data' => Reading::getUnitRate(),
                'header' => 'Charges'
            ],
         

            [
                'url' => Url::toRoute([
                    '/electricity/reading'
                ]),
                'color' => 'yellow',
                'data' => Reading::getUnits() * Reading::getUnitRate(),
                'header' => 'Total Charges'
            ]
        ]
    ]);
    ?>

      </div>
	</div>

<div class="row">
    <!-- Daily Consumption Comparison -->
    <div class="col-md-6">
        <?= Highcharts::widget([
            'options' => [
                'credits' => ['enabled' => false],
                'chart' => ['type' => 'column'],
                'title' => ['text' => 'Daily Consumption Comparison'],
                'xAxis' => [
                    'categories' => array_map(fn($m) => $m->meter_number, $meters),
                    'title' => ['text' => 'Meters']
                ],
                'yAxis' => [
                    'title' => ['text' => 'Units Consumed'],
                    'min' => 0
                ],
                'legend' => [
                    'align' => 'center',
                    'verticalAlign' => 'bottom',
                    'layout' => 'horizontal'
                ],
                'tooltip' => [
                    'headerFormat' => '<b>{point.key}</b><br>',
                    'pointFormat' => '{series.name}: {point.y} units'
                ],
                'series' => [
                    [
                        'name' => 'Previous Day',
                        'color' => '#FF0000', // red
                        'data' => array_values($dailyPrevious)
                    ],
                    [
                        'name' => 'Current Day',
                        'color' => '#FFA500', // orange
                        'data' => array_values($dailyCurrent)
                    ]
                ]
            ]
        ]);?>
    </div>

    <!-- Monthly Consumption Trend -->
    <div class="col-md-6">
        <?= Highcharts::widget([
            'options' => [
                'credits' => ['enabled' => false],
                'chart' => ['type' => 'line'],
                'title' => ['text' => 'Monthly Consumption Trend'],
                'xAxis' => [
                    'categories' => array_map(fn($m) => $m->meter_number, $meters),
                    'title' => ['text' => 'Meters']
                ],
                'yAxis' => [
                    'title' => ['text' => 'Units Consumed'],
                    'min' => 0
                ],
                'legend' => [
                    'align' => 'center',
                    'verticalAlign' => 'bottom',
                    'layout' => 'horizontal'
                ],
                'tooltip' => [
                    'headerFormat' => '<b>{point.key}</b><br>',
                    'pointFormat' => '{series.name}: {point.y} units'
                ],
                'series' => [
                    [
                        'name' => 'Previous Month',
                        'color' => '#FF0000', // red
                        'data' => array_values($monthlyPrevious)
                    ],
                    [
                        'name' => 'Current Month',
                        'color' => '#FFA500', // orange
                        'data' => array_values($monthlyCurrent)
                    ]
                ]
            ]
        ]);?>
    </div>
</div>

	<div class="card">
		<div class="card-body"></div>
	</div>
</div>