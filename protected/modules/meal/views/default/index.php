<?php
use app\components\TDashBox;
use yii\helpers\Url;
use miloschuman\highcharts\Highcharts;
use app\modules\meal\models\Consumer;
use app\modules\meal\models\Record;
use app\base\TDashboard;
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
                    'data' => Consumer::getInStateCount(Consumer::STATE_IN),
                    'header' => 'IN '
                ],
                [
                    'url' => Url::toRoute([
                        '/meal/record/index'
                    ]),
                    'data' => Consumer::getInStateCount(),
                    'header' => 'Completed',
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

            $data = Consumer::daily();
            echo Highcharts::widget([
                'options' => [
                    'credits' => [
                        'enabled' => false
                    ],
                    'title' => [
                        'text' => 'Daily'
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

            $data = Consumer::today();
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
                            'name' => 'Todays Meal',
                            'colorByPoint' => true,
                            'data' => [

                                [
                                    'name' => 'Completed',
                                    'color' => '#1fae66',
                                    'y' => $data['completed'],
                                    'selected' => true
                                ],
                                [
                                    'name' => 'Pending',
                                    'color' => '#f8d347',
                                    'y' => $data['pending'],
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
        echo $this->render('/consumer/_grid', [
            'dataProvider' => $dataProvider,
            'searchModel' => $searchModel
        ]);
        ?>
      </div>
	</div>
	<div class="card">
		<div class="card-body">
 <?php
echo TDashboard::widget([
    'items' => [
        [
            'label' => 'Recent Activities',
            'url' => Url::toRoute([
                '/feed/module',
                'id' => $this->context->module->id
            ])
        ]
    ]
]);
?>

      </div>
	</div>
</div>
