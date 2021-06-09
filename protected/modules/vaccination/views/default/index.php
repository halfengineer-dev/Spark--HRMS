<?php
use app\components\TDashBox;
use app\modules\vaccination\models\Record;
use miloschuman\highcharts\Highcharts;
use yii\helpers\Url;
use yii\helpers\VarDumper;
?>
<div class="wrapper">
	<div class="card">
		<div class="card-body">
         <?php

        echo TDashBox::widget([
            'items' => [
                [
                    'url' => Url::toRoute([
                        '/vaccination/record/index',
                        'Record[state_id]' => Record::STATE_ACTIVE
                    ]),
                    'data' => Record::findActive()->select('user_id')
                        ->groupBy('user_id')
                        ->count(),
                    'header' => 'Vaccinated'
                ],
                [
                    'url' => Url::toRoute([
                        '/vaccination/record/pending-users'
                    ]),
                    'data' => Record::getPendingUsers()['pending'],
                    'header' => 'Pending'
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

            $data = Record::monthly(null, null, 'day');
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
                            'name' => 'Vaccinated Records',
                            'data' => array_values($data)
                        ]
                    ]
                ]
            ]);
            ?>
            </div>
				<div class="col-md-6">
               <?php
               $data = Record::getPendingUsers();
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
                            'name' => 'Vaccination Record',
                            'colorByPoint' => true,
                            'data' => [
                                [
                                    'name' => 'Vaccinated',
                                    'color' => '#1fae66',
                                    'y' => $data['vaccinated'],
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

        $searchModel = new \app\modules\vaccination\models\search\Record();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        // $dataProvider->pagination->pageSize = 5;
        echo $this->render('/record/_grid', [
            'dataProvider' => $dataProvider,
            'searchModel' => $searchModel
        ]);
        ?>
      </div>
	</div>
</div>