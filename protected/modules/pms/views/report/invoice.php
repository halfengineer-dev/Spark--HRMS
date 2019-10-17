<?php
use app\components\TActiveForm;
use app\components\TGridView;
use app\modules\company\models\Company;
use miloschuman\highcharts\Highcharts;
use yii\bootstrap\Html;
use yii\helpers\ArrayHelper;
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
$this->params['breadcrumbs'][] = Yii::t('app', 'Invoice');
;
?>
<div class="wrapper">
	<div class="user-index">
		<div class=" panel ">
			<header class="panel-heading head-border"> <?php echo Yii::t('app','Invoice Report').' : '. current( $dates ).' to '. end( $dates );?> </header>
			<div class="task-index panel-body">
				<div class="row">
							 <?php
        $form = TActiveForm::begin([
            'method' => "GET"
        ]);
        ?>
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

							<label>Month&nbsp;&nbsp;</label> <br>
            <?php

            echo DatePicker::widget([
                'name' => 'date',
                'attribute' => 'date',
                'value' => isset($_GET['date']) && $_GET['date'] != null ? $_GET['date'] : date('Y-m'),
                'dateFormat' => 'yyyy-MM',
                'options' => [
                    'autoclose' => true,
                    'endDate' => date("Y-m"),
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
                            'class' => 'btn btn-success mt-20'
                        ]);
                        ?>  
                    </div>
<?php TActiveForm::end(); ?>
         <div class="col-sm-4">
						<div class="well extended-summary pull-right">
<?php if (isset ( $company_id )){ ?>
    Total Paid Amount : <?php echo $model->last7DaysPaid( $dates,$company_id); ?> ( USD ) <br>
    <?php } else {?>
    Total Paid Amount : <?php echo  $model->last7DaysPaid($dates); ?> (USD) <br>
    <?php } ?>
    </div>
					</div>
				</div>


				<ul class="nav nav-tabs">
					<li <?php if($duration == 'weekly'){?> class="active" <?php }?>><a
						href="<?=Url::to(['invoice', 'duration' => 'weekly','id'=> $company_id])?>">Weekly</a></li>
					<li <?php if($duration == 'monthly'){?> class="active" <?php }?>><a
						href="<?=Url::to(['invoice', 'duration' => 'monthly','id'=> $company_id])?>">Monthly</a></li>

				</ul>

				<div class='row'>
				<?php

    echo Highcharts::widget([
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
<?php Pjax::begin(['id'=>'invoice-pjax-grid']); ?>
    <?php

    echo TGridView::widget([
        'id' => 'invoice-grid-view',
        'dataProvider' => $dataProvider,
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'columns' => [
            'id',
            [
                'attribute' => 'project_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('project_id');
                }
            ],
            [
                'attribute' => 'client_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('client_id');
                }
            ],
            'amountCurrency',
            'transaction',
            [
                'attribute' => 'type_id',
                'value' => function ($data) {
                    return $data->getType();
                }
            ],

            [
                'attribute' => 'state_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getStateBadge();
                }
            ],
            // [
            // 'attribute' => 'currency_type_id',
            // 'value' => function ($data) {
            // return $data->currency;
            // }
            // ],
            'invoiced_on:date',
            'paid_on:datetime',
            /* 'gst',*/
            
          
           
            /* 'description:html',*/
           
            /* 'milestone_id',*/
           
            /* 'company_id',*/
             'created_on:datetime',
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('created_by_id');
                }
            ],

            [
                'class' => 'app\components\TActionColumn',
                'header' => '<a>Actions</a>'
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>
	
	
			</div>
		</div>
	</div>
</div>