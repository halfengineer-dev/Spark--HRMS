<?php
use app\components\TDashBox;
use yii\helpers\Url;
use miloschuman\highcharts\Highcharts;
use app\modules\overtime\models\Record;
use app\modules\overtime\models\Employee;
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
                        'record/index'
                    ]),
                    'data' => Record::find()->count(),
                    'header' => 'Total Records'
                ],
                [
                    'url' => Url::toRoute([
                        'record/get-invited-employees'
                    ]),
                    'data' => (Employee::getInvitedEmployees() != null) ? Employee::getInvitedEmployees()->count() : 0,
                    'header' => 'Invited Employees'
                ],
                [
                    'url' => Url::toRoute([
                        'record/get-requested-employees'
                    ]),
                    'data' => (Employee::getInvitedEmployees(Employee::TYPE_REQUESTED) != null) ? Employee::getInvitedEmployees(Employee::TYPE_REQUESTED)->count() : 0,
                    'header' => 'Requested Employees'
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

            $record = Record::monthly();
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
                        'categories' => array_keys($record)
                    ],
                    'yAxis' => [
                        'title' => [
                            'text' => 'Count'
                        ]
                    ],
                    'series' => [
                        [
                            'name' => 'Records',
                            'data' => array_values($record)
                        ]
                    ]
                ]
            ]);
            ?>
            </div>
				<div class="col-md-6">
               <?php

            $data = Employee::getEmployeesData();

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
                                    'name' => 'Invited Employees [' . $data['added'] . ']',
                                    'color' => '#0096ff',
                                    'y' => $data['added'],
                                    'selected' => true
                                ],
                                [
                                    'name' => 'Requested Employees [' . $data['requested'] . ']',
                                    'color' => 'green',
                                    'y' => $data['requested'],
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

        $searchModel = new \app\modules\overtime\models\search\Record();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        // $dataProvider->pagination->pageSize = 5;
        echo $this->render('/record/_grid', [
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