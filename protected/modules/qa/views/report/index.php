<?php
use miloschuman\highcharts\Highcharts;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\pms\models\search\Task */
/* @var $dataProvider yii\data\ActiveDataProvider */

/* $this->title = Yii::t('app', 'Index'); */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Qas'),
    'url' => [
        '/qa'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Report'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Test Request');
;
?>
<div class="wrapper">
	<div class="user-index">
		<div class=" panel ">

			<div class="task-index panel-body">
				<h3>
<?php echo Yii::t('app','Test Request');?>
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
            'text' => 'Test Request'
        ],
        'chart' => [
            'type' => 'spline'
        ],
        'xAxis' => [
            'categories' => array_values($months)
        ],
        'yAxis' => [
            'title' => [
                'text' => 'No. of test Request'
            ]
        ],
        'series' => [
            [
                'name' => 'Pass',
                'data' => array_values($pass)
            ],

            [
                'name' => 'Fail',
                'data' => array_values($fail)
            ],
            [
                'name' => 'Closed',
                'data' => array_values($closed)
            ]
        ]
    ]
]);

?>
	
			</div>
		</div>
	</div>

</div>