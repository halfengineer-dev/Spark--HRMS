<?php
use miloschuman\highcharts\Highcharts;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\pms\models\search\Task */
/* @var $dataProvider yii\data\ActiveDataProvider */

/* $this->title = Yii::t('app', 'Index'); */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Helpdesk'),
    'url' => [
        '/helpdesk'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Report'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Ticket');
;
?>
<div class="wrapper">
	<div class="user-index">
		<div class=" panel ">

			<div class="task-index panel-body">
				<h3>
<?php echo Yii::t('app','Ticket');?>
</h3>

			</div>

		</div>
		<div class="panel panel-margin">
			<div class="panel-body">

<?php

echo Highcharts::widget([
    'options' => [
        'credits' => array(
            'enabled' => false
        ),

        'title' => [
            'text' => 'Ticket'
        ],
        'chart' => [
            'type' => 'spline'
        ],
        'xAxis' => [
            'categories' => array_keys($data)
        ],
        'yAxis' => [
            'title' => [
                'text' => 'No. of Tickets'
            ]
        ],
        'series' => [
            [
                'name' => 'New',
                'data' => array_values($new)
            ],

            [
                'name' => 'Fixed',
                'data' => array_values($fixed)
            ],
            [
                'name' => 'InProgress',
                'data' => array_values($Inprogress)
            ]
        ]
    ]
]);

?>
	
			</div>
		</div>
	</div>

</div>