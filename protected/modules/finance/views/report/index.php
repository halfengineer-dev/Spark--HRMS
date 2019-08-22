<?php
use app\components\TActiveForm;
use app\components\TGridView;
use app\modules\finance\models\Expense;
use miloschuman\highcharts\Highcharts;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\jui\DatePicker;
use yii\widgets\Pjax;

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

			<div class="task-index panel-body">
				<h3>
<?php echo Yii::t('app', 'Summary Report'); ?> 
</h3>
			</div>

		</div>
		<div class="panel panel-margin">
			<div class="panel-body">
				<div class="row">
					<ul class="nav nav-tabs">
						<li <?php if($duration == 'yearly'){?> class="active" <?php }?>><a
							href="<?=Url::to(['index', 'duration' => 'yearly'])?>">Yearly</a></li>
						<li <?php if($duration == 'monthly'){?> class="active" <?php }?>><a
							href="<?=Url::to(['index', 'duration' => 'monthly'])?>">Monthly</a></li>

					</ul>
				</div>
				<div class="row">
            	 <?php
            $form = TActiveForm::begin([
                'id' => 'expense-form',
                'method' => "GET"
            ]);
            ?>
				<div class="col-md-4">
				<?php

    echo DatePicker::widget([
        'name' => 'year',
        'value' => $year,
        'dateFormat' => ($duration == 'yearly') ? 'yyyy' : 'yyyy-MM',
        'options' => [
            'autoclose' => true,
            'minViewMode' => '1'
        ],
        'clientOptions' => [
            'maxDate' => ($duration == 'yearly') ? 'yyyy' : 'yyyy-MM',
            'changeYear' => true,
            'changeMonth' => ($duration == 'yearly') ? false : true
        ]
    ]);
    ?>
				</div>
					<div class="col-md-6">
       				 <?= Html::submitButton(Yii::t('app', 'Ok'), ['id'=> 'expense-form-submit','class' =>  'btn btn-success' ]) ?>
    			</div>
				 <?php TActiveForm::end(); ?>
			</div>
	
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
                'text' => 'Data : ' . $title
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
				<div class="content-section clearfix">
				<?php Pjax::begin(['id'=>'expense-pjax-grid']); ?>
    <?php

    echo TGridView::widget([
        'id' => 'expense-grid-view',
        'dataProvider' => isset ($model ) ? $model->searchAmountYear($year) : $dataProvider,
        'filterModel' => $searchModel,
        'showFooter' => true,
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'columns' => [
            'id',
            // 'title',
            [
                'attribute' => 'type_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('type_id');
                },
                'footer' => '<b>Total Amount<b>'
            ],
            [
                'header' => '<a>Amount (USD)</a>',
                'attribute' => 'amount',
                'footer' => Expense::getTotalAmount($dataProvider->models, 'amount')
            ],
            [
                'header' => '<a>Paid (USD)</a>',
                'attribute' => 'sum',
                'value' => function ($data) {
                    return $data->getExpenseAmount(Expense::TYPE_YEARLY, Expense::STATE_PAID);
                }
            ],
            [
                'header' => '<a>UnPaid (USD)</a>',
                'attribute' => 'sumpaid',
                'value' => function ($data) {
                    return $data->getExpenseAmount(Expense::TYPE_YEARLY, Expense::STATE_UNPAID);
                }
            ]
        ]
    ]);
    ?>

<?php Pjax::end(); ?>
				</div>
			</div>
		</div>
	</div>

</div>