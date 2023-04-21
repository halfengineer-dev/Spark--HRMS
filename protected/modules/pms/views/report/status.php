<?php
use miloschuman\highcharts\Highcharts;
use yii\grid\GridView;
use yii\helpers\Html;
use yii\helpers\Url;
use app\modules\finance\models\Currency;
use app\models\User;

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
$this->params['breadcrumbs'][] = Yii::t('app', 'Project Status');

?>
<div class="wrapper">
	<div class="card">
		<header class="card-header"> <?php echo Yii::t('app','Project Status Report') . '   ==>Total:' . $total;?> </header>
		<div class="task-index card-body">
           
          
			
					<?php
    echo Highcharts::widget([
        'id' => 'status_pie_chart' . $id,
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
                'text' => 'Project Status ratio'
            ],
            'tooltip' => [
                'pointFormat' => '{series.name}: <b>{point.y}</b>'
            ],
            'plotOptions' => [
                'pie' => [
                    'allowPointSelect' => true,
                    'cursor' => 'pointer',
                    'dataLabels' => [
                        'enabled' => true,
                        'format' => '<b>{point.name}</b>: {point.percentage:.1f} %'
                    ],

                    'showInLegend' => true
                ]
            ],

            'htmlOptions' => [
                'style' => 'min-width: 100%; height: 400px; margin: 0 auto'
            ],
            'series' => [
                [
                    'name' => 'Hours',
                    'colorByPoint' => true,
                    'data' => $data
                ]
            ]
        ]
    ]);
    ?>
  
		</div>
	</div>
	<div class="card">
		<header class="card-header"> <?php echo Yii::t('app','Project Status Report');?> </header>
		<div class="task-index card-body">
<?php
echo GridView::widget([
    'id' => 'status-grid',
    'dataProvider' => $dataProvider,
    'showFooter' => true,
    'footerRowOptions' => [
        'style' => 'font-weight:bold;color:#7744ff;font-size:130%'
    ],
    'columns' => array(
        'name',
        [
            'class' => 'app\components\grid\TSumColumn',
            'attribute' => 'time',
            'format' => 'raw',
            'value' => function ($data) {
                return $data['time'];
            }
        ],
        [
            'class' => 'app\components\grid\TSumColumn',
            'attribute' => 'Cost ( USD)',
            'format' => 'raw',
            'visible' => User::hasRankGreaterThan(10000),
            'value' => function ($data) {
                $currency_model = Currency::getByType('INR');
                return $currency_model->getExchanged($data['cost']);
            }
        ]
    )
]);
?>
  </div>
	</div>
</div>
