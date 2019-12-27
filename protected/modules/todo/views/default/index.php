<?php
use app\components\TDashBox;
use app\modules\todo\models\Category;
use app\modules\todo\models\Task;
use miloschuman\highcharts\Highcharts;
use yii\helpers\Url;
use app\base\TBaseDashBox;
?>

<div class="wrapper">
	<div class="panel">

		<div class="panel-body pb-0">
<?php
echo TBaseDashBox::widget([
    'items' => [
        [
            'url' => Url::toRoute([
                'task/index'
            ]),

            'data' => Task::find()->count(),
            'header' => 'Tasks'
        ],
        [
            'url' => Url::toRoute([
                'category/index'
            ]),

            'data' => Category::find()->count(),
            'header' => 'Category'
        ]
    ]
]);
?>

</div>
	</div>


	<div class="panel">

		<div class="panel-body">
			<div class="row">

				<div class="col-md-12">
<?php

$data = Task::monthly();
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
                'name' => 'Tasks',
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
	<div class="clearfix"></div>

	<div class="panel">
		<div class="panel-body">
<?php
$searchModel = new \app\modules\todo\models\search\Task();
$dataProvider = $searchModel->search(Yii::$app->request->queryParams);
// $dataProvider->pagination->pageSize = 5;

echo $this->render('/task/_grid', [
    'dataProvider' => $dataProvider,
    'searchModel' => $searchModel
]);

?>



	</div>

	</div>

</div>