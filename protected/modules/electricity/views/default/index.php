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
                'data' => Reading::findActive()->count(),
                'header' => 'Today Reading'
            ],

            [
                'url' => Url::toRoute([
                    '/electricity/charges'
                ]),
                'data' => Reading::getUnitRate(),
                'header' => 'Charges'
            ]
        ]
    ]);
    ?>

      </div>
	</div>

	<div class="card">
		<div class="card-body">
			<div class="row">
				<div class="col-md-12">
               <?php

            $data = Reading::monthly();
            echo Highcharts::widget([
                'options' => [
                    'credits' => array(
                        'enabled' => false
                    ),
                    'title' => [
                        'text' => 'Monthly  '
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
                            'name' => 'readings',
                            'data' => array_values($data)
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
		<div class="card-body">
			<div class="row">
				<div class="col-md-12">
               <?php

            $data = Reading::daily();
            echo Highcharts::widget([
                'options' => [
                    'credits' => array(
                        'enabled' => false
                    ),
                    'title' => [
                        'text' => 'Daily  '
                    ],
                    'chart' => [
                        'type' => 'spline'
                    ],
                    'xAxis' => [
                        'categories' => array_keys($data)
                    ],
                    'yAxis' => [
                        'title' => [
                            'text' => 'Units Consumed'
                        ]
                    ],
                    'series' => [
                        [
                            'name' => 'readings',
                            'data' => array_values($data)
                        ]
                    ]
                ]
            ]);
            ?>
            </div>

			</div>
		</div>
	</div>
</div>