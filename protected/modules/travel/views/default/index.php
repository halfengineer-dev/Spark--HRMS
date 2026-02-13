<?php
use app\components\TDashBox;
use app\modules\travel\models\Expense;
use app\modules\travel\models\Request;
use app\modules\travel\models\Route;
use app\modules\travel\models\search\Request as RequestSearch;
use app\modules\travel\models\search\Route as RouteSearch;
use miloschuman\highcharts\Highcharts;
use yii\helpers\Url;
use app\modules\travel\models\Type;

$this->title = 'Travel Dashboard';

$year = date('Y');
$today = date('Y-m-d');

?>

<div class="wrapper">

	<!-- ===================== DASHBOARD CARDS ===================== -->
	<div class="card">
		<div class="card-body">
            <?php

            echo TDashBox::widget([
                'items' => [
                    [
                        'url' => Url::toRoute([
                            '/travel/type'
                        ]),
                        'data' => Type::find()->count(),
                        'header' => 'Total Types'
                    ],
                    [
                        'url' => Url::toRoute([
                            '/travel/request'
                        ]),
                        'data' => Request::find()->count(),
                        'header' => 'Total Requests'
                    ],
                    [
                        'url' => Url::toRoute([
                            '/travel/request',
                            'RequestSearch[state_id]' => Request::STATE_PENDING
                        ]),
                        'data' => Request::find()->where([
                            'state_id' => Request::STATE_PENDING
                        ])->count(),
                        'header' => 'Pending Requests',
                        'color' => 'orange'
                    ],
                    [
                        'url' => Url::toRoute([
                            '/travel/route',
                            'RouteSearch[state_id]' => Route::STATE_APPROVED
                        ]),
                        'data' => Route::find()->where([
                            'state_id' => Route::STATE_APPROVED
                        ])->count(),
                        'header' => 'Approved Tours'
                    ]
                ]
            ]);
            ?>
        </div>
	</div>


	<!-- ===================== CHARTS SECTION ===================== -->
	<div class="card">
		<div class="card-body">
			<div class="row">

				<!-- Monthly Requests -->
				<div class="col-md-6">
                    <?php
                    $yearlyData = Route::yearlyCount();

                    echo Highcharts::widget([
                        'options' => [
                            'credits' => [
                                'enabled' => false
                            ],
                            'chart' => [
                                'type' => 'column'
                            ],
                            'title' => [
                                'text' => 'Yearly Travel Tours'
                            ],
                            'xAxis' => [
                                'categories' => array_keys($yearlyData),
                                'title' => [
                                    'text' => 'Year'
                                ]
                            ],
                            'yAxis' => [
                                'min' => 0,
                                'title' => [
                                    'text' => 'Total Tours'
                                ]
                            ],
                            'series' => [
                                [
                                    'name' => 'Tours',
                                    'data' => array_values($yearlyData)
                                ]
                            ]
                        ]
                    ]);
                    ?>
                </div>

				<!-- Expense Pie Chart -->
				<div class="col-md-6">
                    <?php
                    $expenseData = Expense::yearlyByCurrency($year);

                    echo Highcharts::widget([
                        'options' => [
                            'credits' => [
                                'enabled' => false
                            ],
                            'chart' => [
                                'type' => 'pie'
                            ],
                            'title' => [
                                'text' => "Yearly Expenses by Currency ({$year})"
                            ],
                            'tooltip' => [
                                'pointFormat' => '<b>{point.y:.2f}</b>'
                            ],
                            'plotOptions' => [
                                'pie' => [
                                    'allowPointSelect' => true,
                                    'cursor' => 'pointer',
                                    'dataLabels' => [
                                        'enabled' => true,
                                        'format' => '{point.name}: {point.y:.2f}'
                                    ],
                                    'showInLegend' => true
                                ]
                            ],
                            'series' => [
                                [
                                    'name' => 'Total Amount',
                                    'colorByPoint' => true,
                                    'data' => $expenseData
                                ]
                            ]
                        ]
                    ]);
                    ?>
                </div>

			</div>

			<hr>
		</div>
	</div>


	<!-- ===================== PENDING REQUEST GRID ===================== -->
	<div class="card">
		<div class="card-body">
			<h4 class="mb-3">Pending Travel Requests</h4>
            <?php
            $searchModel = new RequestSearch();
            $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
            $dataProvider->query->andWhere([
                'state_id' => Request::STATE_PENDING
            ]);

            echo $this->render('/request/_grid', [
                'dataProvider' => $dataProvider,
                'searchModel' => $searchModel
            ]);
            ?>
        </div>
	</div>

	<!-- ===================== ONGOING TOURS GRID ===================== -->
	<div class="card">
		<div class="card-body">
			<h4 class="mb-3">Ongoing Travel Tours</h4>
            <?php
            $routeSearch = new RequestSearch();
            $routeProvider = $routeSearch->search(Yii::$app->request->queryParams);

            $routeProvider->query->andWhere([
                '<=',
                'travel_date',
                $today
            ])
                ->andWhere([
                'or',
                [
                    '>=',
                    'return_date',
                    $today
                ],
                [
                    'return_date' => null
                ]
            ])
                ->andWhere([
                'state_id' => Request::STATE_APPROVED
            ]);

            echo $this->render('/request/_grid', [
                'dataProvider' => $routeProvider,
                'searchModel' => $routeSearch
            ]);
            ?>
        </div>
	</div>

	<!-- ===================== ONGOING ROUTE GRID ===================== -->
	<div class="card">
		<div class="card-body">
			<h4 class="mb-3">Ongoing Travel Routes</h4>
            <?php
            $routeSearch = new RouteSearch();
            $routeProvider = $routeSearch->search(Yii::$app->request->queryParams);

            $routeProvider->query->andWhere([
                '<=',
                'departure_date',
                $today
            ])
                ->andWhere([
                'or',
                [
                    '>=',
                    'arrival_date',
                    $today
                ],
                [
                    'arrival_date' => null
                ]
            ])
                ->andWhere([
                'state_id' => Route::STATE_APPROVED
            ]);

            echo $this->render('/route/_grid', [
                'dataProvider' => $routeProvider,
                'searchModel' => $routeSearch
            ]);
            ?>
        </div>
	</div>






</div>
