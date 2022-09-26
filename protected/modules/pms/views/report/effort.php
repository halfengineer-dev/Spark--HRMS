<?php
use app\components\TActiveForm;
use app\modules\company\models\Company;
use miloschuman\highcharts\Highcharts;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\jui\DatePicker;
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
$dates = array_keys($data['a']);
?>
<div class="wrapper">
	<div class="card">
		<header class="card-header"> <?php echo Yii::t('app','Project Status Report').' : '. current( $dates ).' to '. end( $dates );?> </header>
		<div class="task-index card-body">
           
            <?php
            TActiveForm::begin([
                'id' => 'effort-form',
                'options' => [
                    'class' => 'row'
                ],
                'method' => "GET",
                'action' => Url::to([
                    'effort',
                    'id' => $id,
                    'duration' => $duration,
                    'company_id' => $company_id,
                    'client' => $client
                ])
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
				<label>Client&nbsp;&nbsp;</label>
               <?php
            echo Html::dropDownList('client', Html::encode($client), [
                '0' => 'Not Inhouse',
                '1' => 'Inhouse'
            ], [
                'prompt' => '---Select Client---',
                'class' => 'form-control'
            ]);
            ?>
            </div>
			<div class="col-sm-3">
				<label>Month&nbsp;&nbsp;</label> <br>
               <?php
            echo DatePicker::widget([
                'id' => 'effort-form-date',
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
			<div class="col-sm-2">
               <?= Html::submitButton(Yii::t('app', 'Ok'), ['id'=> 'effort-form-submit','class' =>  'btn btn-success mt-20' ]) ?>
            </div>

		

              <?php TActiveForm::end(); ?>
               <ul class="nav nav-tabs">
				<li <?php if($duration == '1'){?> class="active" <?php }?>><a
					href="<?=Url::to(['effort', 'id'=>$id, 'duration' => '1','company_id'=> $company_id])?>">Daily</a></li>
				<li <?php if($duration == '7'){?> class="active" <?php }?>><a
					href="<?=Url::to(['effort', 'id'=>$id, 'duration' => '7','company_id'=> $company_id])?>">Weekly</a></li>
				<li <?php if($duration == '30'){?> class="active" <?php }?>><a
					href="<?=Url::to(['effort', 'id'=>$id,  'duration' => '30','company_id'=> $company_id])?>">Monthly</a></li>
				<li <?php if($duration == '365'){?> class="active" <?php }?>><a
					href="<?=Url::to(['effort', 'id'=>$id,  'duration' => '365','company_id'=> $company_id])?>">Yearly</a></li>

			</ul>

			<div class='row'>
				<div class="col-sm-3">
			All : <?php echo array_sum($data['a'])?>
			</div>
				<div class="col-sm-3">
			Maintanance : <?php echo array_sum($data['m'])?>
			</div>
				<div class="col-sm-3">
			Dev : <?php echo array_sum($data['d'])?>
			</div>
				<div class="col-sm-3">
			Cost : <?php echo array_sum($data['cost'])?>
			</div>
			</div>
            <?php

            $series = [
                [
                    'name' => 'All',
                    'data' => array_values($data['a'])
                ],
                [
                    'name' => 'Maintanance',
                    'data' => array_values($data['m'])
                ],
                [
                    'name' => 'Dev',
                    'data' => array_values($data['d'])
                ]
            ];
            if (User::isAdmin()) {
                $series[] = [
                    'name' => 'Cost',
                    'data' => array_values($data['cost'])
                ];
            }

            echo Highcharts::widget([
                'id' => 'effort-chart',
                'options' => [
                    'credits' => array(
                        'enabled' => false
                    ),

                    'title' => [
                        'text' => 'Project Status Report'
                    ],
                    'chart' => [
                        'type' => 'spline'
                    ],
                    'xAxis' => [
                        'categories' => $dates
                    ],
                    'yAxis' => [
                        'title' => [
                            'text' => 'Hours'
                        ]
                    ],
                    'series' => $series
                ]
            ]);

            ?>
  
		</div>
	</div>
</div>
