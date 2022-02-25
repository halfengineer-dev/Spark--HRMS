<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
use app\base\TBaseDashBox;
use app\modules\finance\models\Expense;
use app\modules\finance\models\Income;
use app\modules\finance\models\Projection;
use miloschuman\highcharts\Highcharts;
use yii\helpers\Url;
use app\modules\finance\models\Transaction;
use app\base\TDashboard;

/* @var $this yii\web\View */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Dashboard')
];
?>



<div class="wrapper">
	<div class="card">
		<div class="card-body pb-0">
<?php
echo TBaseDashBox::widget([
    'items' => [
        [
            'url' => Url::toRoute([
                '/finance/expense/index'
            ]),
            'data' => Expense::find()->where([
                'in',
                'state_id',
                [
                    Expense::STATE_UNPAID
                ]
            ])->sum('amount'),
            'header' => 'Pending Expenses'
        ],
        [
            'url' => Url::toRoute([
                '/finance/transaction/index'
            ]),
            'data' => Transaction::find()->where([
                'in',
                'state_id',
                [
                    Transaction::STATE_NEW,
                    Transaction::STATE_PENDING
                ]
            ])->sum('amount'),
            'header' => 'Pending Transactions'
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

	<div class="card">
		<div class="card-body">
			Welcome <strong>
                    <?php echo Yii::$app->user->identity->full_name; ?>
							</strong>


		</div>
	</div>

	<div class="card">

		<div class="card-body">


			<div class="row">
				<div class="col-md-12">
						<?php

    $expense = Expense::monthly(null, null, 'due_date');
    $income = Income::monthly(null, null, 'day');
    $projection_expense = Projection::monthly(Projection::STATE_ACTIVE, 'expense');
    $projection_income = Projection::monthly(Projection::STATE_ACTIVE, 'income');
    echo Highcharts::widget([
        'options' => [
            'credits' => array(
                'enabled' => false
            ),

            'title' => [
                'text' => 'Monthly Summary'
            ],
            'chart' => [
                'type' => 'spline'
            ],
            'xAxis' => [
                'categories' => array_keys($expense)
            ],
            'yAxis' => [
                'title' => [
                    'text' => 'Count'
                ]
            ],
            'series' => [
                [
                    'name' => 'Expense',
                    'data' => array_values($expense),
                    'color' => 'red'
                ],
                [
                    'name' => 'Income',
                    'data' => array_values($income),
                    'color' => 'green'
                ],
                [
                    'name' => 'Projection Expense',
                    'data' => array_values($projection_expense),
                    'dashStyle' => 'Dot',
                    'color' => 'red'
                ],
                [
                    'name' => 'Projection Income',
                    'data' => array_values($projection_income),
                    'dashStyle' => 'Dot',
                    'color' => 'green'
                ]
            ]
        ]
    ]);
    ?>
	</div>
			</div>
		</div>

	</div>
	<div class="card">
		<div class="card-body">
				<?php
    $searchModel = new \app\modules\company\models\search\Company();
    $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
    // $dataProvider->pagination->pageSize = 5;
    ?>
				<?php

    echo $this->render('/default/_grid', [
        'dataProvider' => $dataProvider,
        'searchModel' => $searchModel
    ]);

    ?>



	</div>

	</div>
	<div class="card">
		<div class="card-body">
 <?php
echo TDashboard::widget([
    'items' => [
        [
            'label' => 'Recent Activities',
            'url' => Url::toRoute([
                '/feed/module',
                'id' => $this->context->module->id
            ])
        ]
    ]
]);
?>

      </div>
	</div>
</div>