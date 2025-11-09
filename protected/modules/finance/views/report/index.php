<?php
use app\components\TActiveForm;
use app\components\grid\TGridView;
use app\modules\company\models\Company;
use app\modules\finance\models\Expense;
use miloschuman\highcharts\Highcharts;
use yii\data\ArrayDataProvider;
use yii\helpers\ArrayHelper;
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
	<div class="card">
		<header class="card-header"> <?php echo Yii::t('app','Expenses Report');?> </header>
		<div class="task-index card-body">
			<ul class="nav nav-tabs">
				<li <?php if($duration == 'yearly'){?> class="active" <?php }?>><a
					href="<?=Url::to(['index', 'duration' => 'yearly','id'=> $company_id])?>">Yearly</a></li>
				<li <?php if($duration == 'monthly'){?> class="active" <?php }?>><a
					href="<?=Url::to(['index', 'duration' => 'monthly','id'=> $company_id])?>">Monthly</a></li>

			</ul>

			<div class="mt-20 mb-20">
            	 <?php
            $form = TActiveForm::begin([
                'id' => 'expense-form',
                'method' => "GET",
                'options' => [
                    'class' => 'row'
                ]
            ]);
            ?>
            <div class="col-sm-3">
					<label>Company</label>
            <?php

            echo Html::dropDownList('company_id', Html::encode($company_id), ArrayHelper::map(Company::findActive()->all(), 'id', 'title'), [
                'prompt' => '---Select Company---',

                'class' => 'form-control'
            ]);
            ?>
        </div>
				<div class="col-md-3">
					<label><?php echo ($duration == 'yearly')?'Year':'Month'?>&nbsp;&nbsp;</label>
					<br>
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
				<div class="col-md-2">
       				 <?= Html::submitButton(Yii::t('app', 'Ok'), ['id'=> 'expense-form-submit','class' =>  'btn btn-success mt-20' ]) ?>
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
				<div class="content-section">
				<?php Pjax::begin(['id'=>'expense-pjax-grid']); ?>
    <?php
    $dataProviderType = new ArrayDataProvider([
        'allModels' => $data
    ]);

    echo TGridView::widget([
        'id' => 'summary-grid-view',
        'dataProvider' => $dataProviderType,
        'enableRowClick' => false,
        'showFooter' => true,
        'footerRowOptions' => [
            'style' => 'font-weight:bold;color:#ff44ff;font-size:150%'
        ],
        'columns' => [
            [
                'header' => '<a>name</a>',
                'value' => 'name'
            ],
            [
                'class' => 'app\components\grid\TSumColumn',
                'header' => '<a>Expense (USD)</a>',
                'value' => 'y'
            ]
        ]
    ]);

    $dataProvider = $dataProvider;
    echo TGridView::widget([
        'id' => 'expense-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'showFooter' => true,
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
                'footer' => $dataProvider->query->sum('amount')
            ],
            [
                'header' => '<a>Paid (USD)</a>',
                'attribute' => 'sum',
                'value' => function ($data) use ($duration) {
                    return $data->getExpenseAmount($duration == 'yearly' ? Expense::TYPE_YEARLY : Expense::TYPE_MONTHLY, Expense::STATE_PAID);
                }
            ],
            [
                'header' => '<a>UnPaid (USD)</a>',
                'attribute' => 'sumpaid',
                'value' => function ($data) use ($duration) {
                    return $data->getExpenseAmount($duration == 'yearly' ? Expense::TYPE_YEARLY : Expense::TYPE_MONTHLY, Expense::STATE_UNPAID);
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
