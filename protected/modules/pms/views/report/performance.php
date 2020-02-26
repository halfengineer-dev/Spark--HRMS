<?php
use app\components\TActiveForm;
use app\components\TGridView;
use app\models\User;
use app\modules\company\models\Company;
use app\modules\finance\models\Currency;
use dosamigos\datepicker\DatePicker;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\Pjax;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\pms\models\search\Project */
/* @var $dataProvider yii\data\ActiveDataProvider */

/* $this->title = Yii::t('app', 'Index'); */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Projects'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Report');
;
?>
<div class="wrapper">
	<div class="card">

		<header class="card-header head-border"> <?php echo Yii::t('app','Performance Report');?> </header>

		<div class="project-index card-body">

			<div class="mb-20">
		<?php
$form = TActiveForm::begin([
    'method' => "GET",
    'options' => [
        'class' => 'row'
    ]
]);
?>
     	
			<div class="col-sm-6">
					<label>Company</label>
            <?php
            echo Html::dropDownList('company_id', Html::encode($company_id), ArrayHelper::map(Company::findActive()->all(), 'id', 'title'), [
                'prompt' => '---Select Company---',
                'class' => 'form-control',
                'onchange' => 'this.form.submit()'
            ]);
            ?>
        </div>
				<div class="col-sm-3">
					<div class="">

						<label>Month&nbsp;&nbsp;</label> <br>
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
                            'class' => 'btn btn-success mt-20'
                        ]);
                        ?>  
                    </div>
<?php TActiveForm::end(); ?>
                 <ul class="nav nav-tabs">
					<li <?php if($duration == '30'){?> class="active" <?php }?>><a
						href="<?=Url::to(['performance', 'duration' => '30','company_id'=> $company_id])?>">Monthly</a></li>

					<li <?php if($duration == '90'){?> class="active" <?php }?>><a
						href="<?=Url::to(['performance', 'duration' => '90','company_id'=> $company_id])?>">Quaterly</a></li>
				</ul>
			</div>

			<div class="content-section clearfix">
		<?php Pjax::begin(["enablePushState"=>false,"enableReplaceState"=>false,'id'=>'project-pjax-grid']); ?>
    <?php

    echo TGridView::widget([
        'id' => 'project-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'headerRowOptions' => [
            'name' => 'Total Amount'
        ],
        'rowOptions' => function ($model, $index, $widget, $grid) {
            if ($model->getPerformance() < 50)
                return [
                    'data-id' => $model->id,
                    'style' => "cursor:pointer;",
                    'class' => 'lesshour',
                    'data-url' => $model->getUrl()
                ];
            else
                return [
                    'data-id' => $model->id,
                    'style' => "cursor:pointer;",
                    'class' => 'normal',
                    'data-url' => $model->getUrl()
                ];
        },
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'showFooter' => (! $client_id || User::hasRankGreaterThan(10000)),
        'footerRowOptions' => [
            'style' => 'font-weight:bold;color:#7744ff;font-size:150%'
        ],
        'columns' => [
            'id',
            'title',
            [
                'attribute' => 'manager_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getManagerOptions() : null,
                'value' => function ($data) {
                    return $data->getRelatedDataLink('manager_id');
                }
            ],

            [
                'attribute' => 'state_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getStateOptions() : null,
                'value' => function ($data) {
                    return $data->getStateBadge();
                }
            ],

            [
                'attribute' => 'company_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('company_id');
                }
            ],
            [
                'header' => '<a>Performance</a>',
                'value' => function ($data) {
                    return $data->getPerformance();
                }
            ],
            [
                'header' => '<a> Hours</a>',
                'value' => function ($data) use ($duration) {
                    return $data->getTotalTime($duration);
                }
            ],
            [
                'header' => '<a>Paid</a>',
                'filter' => false,
                'value' => function ($data) use ($duration) {
                    return $data->getPaidInvoiceAmmountWithDates($duration);
                }
            ],
            [
                'class' => 'app\components\TSumColumn',
                'header' => '<a>All (USD)</a>',
                'filter' => false,
                'visible' => (! $client_id),
                'value' => function ($data) {

                    return $data->getMilestonesTotal();
                }
            ],
            [
                'class' => 'app\components\TSumColumn',
                'header' => '<a>UnPaid (USD)</a>',
                'filter' => false,
                'visible' => (! $client_id),
                'value' => function ($data) {

                    return $data->getMilestonesTotal() - $data->getPaidInvoices();
                }
            ],
            [
                'class' => 'app\components\TSumColumn',
                'header' => '<a>Expected (USD)</a>',
                'filter' => false,
                'visible' => (! $client_id),
                'value' => function ($data) {

                    return $data->getPendingInvoices();
                }
            ],

            User::hasRankGreaterThan(9000) ? [
                'class' => 'app\components\TActionColumn',
                'header' => '<a>Actions</a>'
            ] : [
                'class' => 'app\components\TActionColumn',
                'template' => '{view}',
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


