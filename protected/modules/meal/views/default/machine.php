<?php
use app\components\TDashBox;
use app\modules\meal\models\Consumer;
use miloschuman\highcharts\Highcharts;
?>
<section
	class="info-section d-flex flex-column h-100 justify-content-center bg-white">
	<div class="container-fluid">
		<div class="card  shadow-none border-0 my-2">
			<div class="card-body px-2 py-4">
				<div class="dashboard-states mb-4">
					<div class="text-center mb-4">
						<h2>Welcome to Cafeteria</h2>
					</div>
		
         <?php
        $data = Consumer::today();
        echo TDashBox::widget([
            'items' => [
                [
                    'data' => $data['total'],
                    'color' => 'red',
                    'header' => 'Total Present'
                ],
                [
                    'data' => $data['in'],
                    'color' => 'bg-primary ',
                    'header' => 'Active Consumers'
                ],
                [
                    'data' => $data['completed'],
                    'color' => 'green',
                    'header' => 'Consumed'
                ],
                [
                    'data' => $data['pending'],
                    'color' => 'yellow',
                    'header' => 'Pending'
                ]
            ]
        ]);
        ?>
	</div>
				<div class="row">
					<div class="col-md-6">
						<div class="info-desc">
                       <?php  echo ($model) ? $model->description : '';?>
            	</div>
					</div>
					<div class="col-md-6">
               <?php
             echo Highcharts::widget([
                'scripts' => [
                    'highcharts-3d',
                    'modules/exporting'
                ],

                'options' => [
                    'credits' => array(
                        'enabled' => false
                    ),
                    'exporting' => [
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
                                    'name' => 'IN',
                                    'color' => '#21cb75',
                                    'y' => $data['in']
                                    // 'selected' => true
                                ],

                                [
                                    'name' => 'Availability',
                                    'color' => '#0096ff',
                                    'y' => $data['availability']
                                    // 'selected' => true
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
	</div>

</section>

