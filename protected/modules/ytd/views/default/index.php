<?php
use app\components\TDashBox;
use yii\helpers\Url;
use miloschuman\highcharts\Highcharts;
use app\modules\ytd\models\Investment;
use app\modules\ytd\models\Tax;
?>
<div class="wrapper">
	<div class="card">
		<div class="card-body">
         <?php

        echo TDashBox::widget([
            'items' => [
                [
                    'url' => Url::toRoute([
                        '/index'
                    ]),
                    'data' => 0,
                    'header' => 'Deductions'
                ],
                [
                    'url' => Url::toRoute([
                        '/invoice/index'
                    ]),
                    'data' => 0,
                    'header' => 'Taxes'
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
            $data = Investment::monthly();
            echo Highcharts::widget([
                'options' => [
                    'credits' => [
                        'enabled' => false
                    ],
                    'title' => [
                        'text' => 'Monthly Deductions'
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
                            'name' => 'Count',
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
         <?php

        $searchModel = new \app\modules\ytd\models\search\Investment();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        // $dataProvider->pagination->pageSize = 5;
        echo $this->render('/investment/_grid', [
            'dataProvider' => $dataProvider,
            'searchModel' => $searchModel
        ]);
        ?>
      </div>
	</div>
</div>