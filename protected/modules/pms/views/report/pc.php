<?php
use app\components\TActiveForm;
use app\components\grid\TGridView;
use app\modules\company\models\Company;
use yii\bootstrap5\Html;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;
use yii\jui\DatePicker;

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
$this->params['breadcrumbs'][] = Yii::t('app', 'PC');
;
?>
<div class="wrapper">
	<div class="card">
		<header class="card-header"> <?php echo Yii::t('app','PC Report').' : '. current( $dates ).' to '. end( $dates );?> </header>
		<div class="task-index card-body">
			<div class="mb-3">
							 <?php
        TActiveForm::begin([
            'method' => "GET",
            'action' => Url::to([
                'pc'
            ])
        ]);
        ?>
        <div class="row">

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
                            'class' => 'btn btn-success mt-3'
                        ]);
                        ?>  
                    </div>
					<?php TActiveForm::end(); ?>
         <div class="col-sm-4"></div>
				</div>
			</div>

			<ul class="nav nav-tabs">
				<li <?php if($duration == '1'){?> class="active" <?php }?>><a
					href="<?=Url::to(['pc', 'duration' => '1','company_id'=> $company_id])?>">Daily</a></li>
				<li <?php if($duration == '7'){?> class="active" <?php }?>><a
					href="<?=Url::to(['pc', 'duration' => '7','company_id'=> $company_id])?>">Weekly</a></li>
				<li <?php if($duration == '30'){?> class="active" <?php }?>><a
					href="<?=Url::to(['pc', 'duration' => '30','company_id'=> $company_id])?>">Monthly</a></li>

			</ul>

			<div class='row'>
				<div class="col-md-12">
				<?php
    echo TGridView::widget([
        'id' => 'export-grid-view',
        'dataProvider' => $series,
        'showFooter' => true,
        'footerRowOptions' => [
            'style' => 'font-weight:bold;color:#ff44ff;font-size:150%;text-align:center'
        ],
        'enableRowClick' => false,
        'columns' => [

            'id',
            [
                'header' => '<a>PC</a>',
                'format' => 'raw',
                'value' => 'name'
            ],

            [
                'class' => 'app\components\grid\TSumColumn',
                'header' => '<a>Projects</a>',
                'value' => 'projects',
                'contentOptions' => [
                    'class' => 'text-center'
                ]
            ],
            [
                'class' => 'app\components\grid\TSumColumn',
                'header' => '<a>Release</a>',
                'value' => 'releases',
                'contentOptions' => [
                    'class' => 'text-center'
                ]
            ],
            [
                'class' => 'app\components\grid\TSumColumn',
                'header' => '<a>TR</a>',
                'value' => 'TR',
                'contentOptions' => [
                    'class' => 'text-center'
                ]
            ],
            [
                'class' => 'app\components\grid\TSumColumn',
                'header' => '<a>New (USD)</a>',
                'value' => 'new',
                'contentOptions' => [
                    'class' => 'text-center'
                ]
            ],
            [
                'class' => 'app\components\grid\TSumColumn',
                'header' => '<a>Paid (USD)</a>',
                'value' => 'paid',
                'contentOptions' => [
                    'class' => 'text-center'
                ]
            ],
           /*  [
                'class' => 'app\components\grid\TSumColumn',
                'header' => '<a>New Tasks</a>',
                'value' => 'New (Count)'
            ], */
            [
                'class' => 'app\components\grid\TSumColumn',
                'header' => '<a>New (Hours)</a>',
                'value' => 'New (Hours)',
                'contentOptions' => [
                    'class' => 'text-center'
                ]
            ],
            /* [
                'class' => 'app\components\grid\TSumColumn',
                'header' => '<a>Completed </a>',
                'value' => 'Completed (Count)'
            ], */
            [
                'class' => 'app\components\grid\TSumColumn',
                'header' => '<a>Completed (Hours)</a>',
                'value' => 'Completed (Hours)',
                'contentOptions' => [
                    'class' => 'text-center'
                ]
            ],
            /*[
                'class' => 'app\components\grid\TSumColumn',
                'header' => '<a>Status</a>',
                'value' => 'Status (Count)'
            ],*/
            [
                'class' => 'app\components\grid\TSumColumn',
                'header' => '<a>Status (Hours)</a>',
                'value' => 'Status (Hours)',
                'contentOptions' => [
                    'class' => 'text-center'
                ]
            ],
            [
                'header' => '<a>Hourly</a>',
                'value' => 'hourly',
                'contentOptions' => [
                    'class' => 'text-center'
                ]
            ],
            [
                'class' => 'app\components\grid\TSumColumn',
                'header' => '<a>Pending (Hours)</a>',
                'value' => 'Pending (Hours)',
                'contentOptions' => [
                    'class' => 'text-center'
                ]
            ]
        ]
    ]);
    ?>
				</div>
			</div>


		</div>
	</div>
</div>
