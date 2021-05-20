<?php
use app\components\TDashBox;
use yii\helpers\Url;
use miloschuman\highcharts\Highcharts;
use app\modules\meal\models\Consumer;
use app\modules\meal\models\Record;
?>
<div class="wrapper">
	<div class="card">
		<div class="card-body">
         <?php

        echo TDashBox::widget([
            'items' => [
                [
                    'url' => Url::toRoute([
                        '/meal/record/index'
                    ]),
                    'data' => Record::findActive()->count(),
                    'header' => 'Records'
                ],
                [
                    'url' => Url::toRoute([
                        '/meal/consumer/index'
                    ]),
                    'data' => Consumer::findActive()->count(),
                    'header' => 'Consumers'
                ],
                [
                    'url' => Url::toRoute([
                        '/meal/record/consumer'
                    ]),
                    'data' => Record::getConsumer(Consumer::STATE_IN) ? Record::getConsumer(Consumer::STATE_IN) : 0,
                    'header' => 'Consuming Meal'
                ],
                [
                    'url' => Url::toRoute([
                        '/meal/record/index'
                    ]),
                    'data' => Record::getConsumer(Consumer::STATE_OUT) ? Record::getConsumer(Consumer::STATE_OUT) : 0,
                    'header' => 'Consumed Meal',
                    'color' => 'yellow'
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

            $data = Consumer::monthly();
            echo Highcharts::widget([
                'options' => [
                    'credits' => [
                        'enabled' => false
                    ],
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
                            'name' => 'Consumers',
                            'data' => array_values($data)
                        ]
                    ]
                ]
            ]);
            ?>
            </div>
				<div class="col-md-6">
               <?php

            $data = Record::monthly();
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
                                    'name' => 'Records',
                                    'color' => '#f25022',
                                    'y' => (int) Record::findActive()->count(),
                                    'selected' => true
                                ],
                                [
                                    'name' => 'Consumers',
                                    'color' => '#337ab7',
                                    'y' => (int) Consumer::findActive()->count(),
                                    'selected' => true
                                ],
                                [
                                    'name' => 'Consuming Meal',
                                    'color' => '#1fae66',
                                    'y' => (int) Record::getConsumer(Consumer::STATE_IN),
                                    'selected' => true
                                ],
                                [
                                    'name' => 'Consumed Meal',
                                    'color' => '#f8d347',
                                    'y' => (int) Record::getConsumer(Consumer::STATE_OUT),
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
		<div class="card-body">
         <?php
        $searchModel = new \app\modules\meal\models\search\Consumer();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        // $dataProvider->pagination->pageSize = 5;
        echo $this->render('/consumer/_grid', [
            'dataProvider' => $dataProvider,
            'searchModel' => $searchModel
        ]);
        ?>
      </div>
	</div>
</div>
