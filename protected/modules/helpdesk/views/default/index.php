<?php
use app\components\TDashBox;
use yii\helpers\Url;
use miloschuman\highcharts\Highcharts;
use app\modules\helpdesk\models\Ticket;
use app\modules\helpdesk\models\Type;
use app\modules\helpdesk\models\Permission;
?>

<div class="wrapper">
	<div class="panel">

		<div class="panel-body">
<?php
echo TDashBox::widget([
    'items' => [
        [
            'url' => Url::toRoute([
                'ticket/index'
            ]),

            'data' => Ticket::find()->where(['state_id' => Ticket::STATE_HOLD])->count(),  
            'header' => 'Pending Tickets'
        ],
        [
            'url' => Url::toRoute([
                'ticket/index'
            ]),
            
            'data' => Ticket::findActive()->count(),
            'header' => 'Tickets'
        ],
        [
            'url' => Url::toRoute([
                'permission/index'
            ]),

            'data' => Permission::find()->where(['state_id' => Permission::STATE_HOLD])->count(),
            'header' => 'Pending Permissions'
        ],
        [
            'url' => Url::toRoute([
                'permission/index'
            ]),
            
            'data' => Permission::findActive()->count(),
            'header' => 'Permissions'
        ],
       
    ]
]);
?>

</div>
	</div>


	<div class="panel">

		<div class="panel-body">
		
				<span class="tools pull-right"> </span>
			

			<div class="col-md-6">
<?php

$data = Ticket::monthly();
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
                'name' => Ticket::label(2),
                'data' => array_values($data)
            ]
        ]
    ]
]);
?>
	</div>



			<div class="col-md-6">
<?php
$data = Permission::monthly();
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
                'name' => Permission::label(2),
                'data' => array_values($data)
            ]
        ]
    ]
]);
?>

			</div>
		</div>

	</div>
	<div class="clearfix"></div>

	<div class="panel">
		<div class="panel-body">
<?php
$searchModel = new \app\modules\helpdesk\models\search\Ticket();
$dataProvider = $searchModel->search(Yii::$app->request->queryParams);
// $dataProvider->pagination->pageSize = 5;

echo $this->render('/ticket/_grid', [
    'dataProvider' => $dataProvider,
    'searchModel' => $searchModel
]);

?>



	</div>

	</div>

</div>