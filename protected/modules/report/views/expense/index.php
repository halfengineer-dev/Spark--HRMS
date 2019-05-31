<?php
use miloschuman\highcharts\Highcharts;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\pms\models\search\Task */
/* @var $dataProvider yii\data\ActiveDataProvider */

/* $this->title = Yii::t('app', 'Index'); */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Report'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Expense');
;
?>
<div class="wrapper">
	<div class="user-index">
		<div class=" panel ">

			<div class="task-index">
<h3>
<?php echo Yii::t('app', 'Summary Report'); ?> 
</h3>
  </div>

		</div>
		<div class="panel panel-margin">
			<div class="panel-body">
	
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
            'chart' => [
                'plotBackgroundColor' => null,
                'plotBorderWidth' => null,
                'plotShadow' => false,
                'type' => 'pie'
            ],
            'title' => [
                'text' => 'Data from : '. $year.'-01-01 to : '.$year.'-'.date('m-d')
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
                    'data' => $data
                ]
            ]
        ]
    ]);
    ?>
				<div class="content-section clearfix"></div>
			</div>
		</div>
	</div>

</div>