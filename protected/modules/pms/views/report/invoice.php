<?php
use app\components\TActiveForm;
use app\modules\company\models\Company;
use app\modules\pms\models\Invoice;
use miloschuman\highcharts\Highcharts;
use yii\bootstrap\Html;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;
use yii\jui\DatePicker;
use yii\widgets\ListView;
use app\models\Feed;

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
$this->params['breadcrumbs'][] = Yii::t('app', 'Invoice');
;
?>
<div class="wrapper">
	<div class="card">
		<header class="card-header"> <?php echo Yii::t('app','Invoice Report').' : '. current( $dates ).' to '. end( $dates );?> </header>
		<div class="task-index card-body">
			<div>
							 <?php
        TActiveForm::begin([
            'method' => "GET",
            'action' => Url::to([
                '/pms/report/invoice'
            ])
        ]);
        ?>
        <div class="row">
					<div class="col-sm-3">
						<label>Company&nbsp;&nbsp;</label>
            <?php
            echo Html::dropDownList('company_id', Html::encode($company_id), ArrayHelper::map(Company::findActive()->all(), 'id', 'title'), [
                'prompt' => '---Select Company---',
                'class' => 'form-control'
            ]);
            ?>
        </div>
					<div class="col-sm-3">
						<div class="">

							<label>Start Date&nbsp;&nbsp;</label> <br>
            <?php

            echo DatePicker::widget([
                'id' => 'picker' . time(),
                'name' => 'date',
                'attribute' => 'date',
                'value' => $date,
                // 'dateFormat' => 'yyyy-MM',
                'options' => [
                    'autoclose' => true,
                    'endDate' => date("Y-m-d"),
                    'minViewMode' => 'months'
                ],
                'clientOptions' => [
                    'maxDate' => 'yyyy-MM',
                    'changeYear' => true
                ]
            ]);
            ?>
           </div>
					</div>
					<div class="col-sm-2">
                        <?php

                        echo Html::submitButton(Yii::t('app', 'Ok'), [
                            'id' => 'my-submit-form-submit',
                            'class' => 'btn btn-success mt-4'
                        ]);
                        ?>  
                    </div>
<?php TActiveForm::end(); ?>
         <div class="col-sm-4">
						<div class="well extended-summary pull-right">

    Total Paid Amount : <?php echo Invoice::totalPaidonDays( $dates,$company_id); ?> ( USD ) <br>

						</div>
					</div>
				</div>
			</div>
 <h5> Data of: <?php echo $date . ' to ' . date('Y-m-d'); ?> </h5>
			<ul class="nav nav-tabs">
				<li <?php if($duration == '7'){?> class="active" <?php }?>><a
					href="<?=Url::to(['invoice', 'duration' => '7','company_id'=> $company_id])?>">Weekly</a></li>
				<li <?php if($duration == '30'){?> class="active" <?php }?>><a
					href="<?=Url::to(['invoice', 'duration' => '30','company_id'=> $company_id])?>">Monthly</a></li>
				<li <?php if($duration == '365'){?> class="active" <?php }?>><a
					href="<?=Url::to(['invoice', 'duration' => '365','company_id'=> $company_id])?>">Yearly</a></li>
			</ul>
			<div class='row'>
				<div class="col-md-12">
				<?php

    echo Highcharts::widget([
        'id' => 'Highcharts-' . time(),
        'options' => [
            'credits' => array(
                'enabled' => false
            ),

            'title' => [
                'text' => 'Invoice Report'
            ],
            'chart' => [
                'type' => 'spline'
            ],
            'xAxis' => [
                'categories' => array_values($dates)
            ],
            'yAxis' => [
                'title' => [
                    'text' => 'Amount (USD)'
                ]
            ],
            'series' => [
                [
                    'name' => 'Paid',
                    'data' => array_values($data['paid'])
                ],
                [
                    'name' => 'Expected',
                    'data' => array_values($data['expected'])
                ]
            ]
        ]
    ]);

    ?>
				</div>
			</div>
				
		<?php echo $this->render('/invoice/_grid', ['dataProvider' => $dataProvider, 'searchModel' => $searchModel]); ?>
				

	
			</div>
	</div>

	<div class="card">
<?php
echo ListView::widget([
    'dataProvider' => Feed::getRecentFeedsWhere([
        'model_type' => Invoice::class
    ]),
    'layout' => "{summary}\n\n{items}",
    'itemView' => '//feed/_list'
]);
?>
</div>
</div>
