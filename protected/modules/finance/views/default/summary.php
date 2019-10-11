<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
use app\components\TDashBox;
use app\modules\finance\models\Expense;
use app\modules\finance\models\Income;
use app\modules\finance\models\Projection;
use miloschuman\highcharts\Highcharts;
use yii\helpers\Url;

/* @var $this yii\web\View */
// $this->title = Yii::t ( 'app', 'Dashboard' );
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Dashboard')
];
?>



<div class="wrapper">
	<div class="panel">
		<div class="panel-body">
<?php
echo TDashBox::widget([
    'items' => [
        [
            'url' => Url::toRoute([
                '/finance/expense/index'
            ]),

            'data' => Expense::find()->count(),
            'header' => Expense::label(2)
        ],
        [
            'url' => Url::toRoute([
                '/finance/income/index'
            ]),

            'data' => Income::find()->count(),
            'header' => Income::label(2)
        ],
        [
            'url' => Url::toRoute([
                '/finance/projection/index'
            ]),

            'data' => Projection::find()->count(),
            'header' => Projection::label(2)
        ]
    ]
]);
?>
	</div>
	</div>



	<div class="panel">

		<div class="panel-body">
			<div class="panel-heading">
				<span class="tools pull-right"> </span>
			</div>

	<?php
$data = Expense::monthly();
echo Highcharts::widget([
    'options' => [
        'credits' => array(
            'enabled' => false
        ),

        'title' => [
            'text' => 'Monthly Expenses'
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
                'name' => 'Expense',
                'data' => array_values($data)
            ]
        ]
    ]
]);
?>
	
		</div>

	</div>
	<div class="clearfix"></div>

	<div class="panel">
		<div class="panel-body">
				<?php
    $searchModel = new \app\modules\finance\models\search\Income();
    $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
    // $dataProvider->pagination->pageSize = 5;
    ?>
				<?php

    echo $this->render('/income/_grid', [
        'dataProvider' => $dataProvider,
        'searchModel' => $searchModel
    ]);

    ?>



	</div>

	</div>

</div>

