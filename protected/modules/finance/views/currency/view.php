<?php
use app\modules\comment\widgets\CommentsWidget;
use app\modules\workflow\widgets\UserAction;
use app\base\BasePageHeader;
use app\modules\finance\models\CurrencyLog;
use miloschuman\highcharts\Highcharts;
use yii\helpers\VarDumper;
/* @var $this yii\web\View */
/* @var $model app\modules\finance\models\Currency */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Finances'),
    'url' => [
        '/finance'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Currencies'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
	<div class="card">

		<div class="currency-view">
			<?php echo BasePageHeader::widget(['model'=>$model]); ?>

        </div>
	</div>

	<div class="card">
		<div class="card-body">
			<div class="row">
				<div class="col-md-4">	
    <?php

    echo \app\components\TDetailView::widget([
        'id' => 'currency-detail-view',
        'model' => $model,
        'options' => [
            'class' => 'table table-bordered'
        ],
        'attributes' => [
            'id',
            'name',
            'symbol',
            'currentRate',
            /*'ex_rate',
            [
			'attribute' => 'state_id',
			'format'=>'raw',
			'value' => $model->getStateBadge(),],*/
            [
                'attribute' => 'type_id',
                'value' => $model->getType()
            ],
            'created_on:datetime'
        ]
    ])?>


<?php  ?>
		</div>
				<div class="col-md-8">	<?php
    $rate = CurrencyLog::monthlyData($model->id);

    echo Highcharts::widget([
        'options' => [
            'credits' => array(
                'enabled' => false
            ),

            'title' => [
                'text' => 'Yealy Summary'
            ],
            'chart' => [
                'type' => 'spline'
            ],
            'xAxis' => [
                'categories' => array_keys($rate)
            ],
            'yAxis' => [
                'title' => [
                    'text' => 'Count'
                ]
            ],
            'series' => [
                [
                    'name' => 'ExRate',
                    'data' => array_values($rate)
                ]
            ]
        ]
    ]);
    ?>		

	</div>

			</div>
		</div>
		<div class="panel">
		<?php

echo UserAction::widget([
    'model' => $model,
    'attribute' => 'state_id',
    'states' => $model->getStateOptions()
]);
?>


	</div>



		<div class="card">
			<div class="card-body">
				<div class="currency-panel">

<?php
$this->context->startPanel();
$this->context->addPanel('CurrencyLogs', 'currencyLogs', 'CurrencyLog', $model, null, false);
$this->context->addPanel('BankSummaries', 'bankSummaries', 'BankSummary', $model, null, false);
$this->context->addPanel('Expenses', 'expenses', 'Expense', $model, null, false);
$this->context->addPanel('Incomes', 'incomes', 'Income', $model, null, false);
$this->context->addPanel('Projections', 'projections', 'Projection', $model, null, false);
$this->context->addPanel('Feeds', 'feeds', 'Feed', $model, null, false);

$this->context->endPanel();
?>
				</div>
			</div>
		</div>


<?php echo CommentsWidget::widget(['model'=>$model]); ?>

</div>