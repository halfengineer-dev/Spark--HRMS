<?php
use app\components\TActiveForm;
use app\components\TGridView;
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
$this->params['breadcrumbs'][] = Yii::t('app', 'Milestone');
;
?>
<div class="wrapper">
	<div class="user-index">
		<div class=" panel ">

			<div class="task-index">
				<h3>
<?php echo Yii::t('app','Milestone Report').' : '. current( $dates ).' to '. end( $dates );?>
</h3>

			</div>

		</div>
		<div class="panel panel-margin">
			<div class="panel-body">
				<div class="content-section clearfix">
					<div class="row">
						<div class="col-md-4">
				 <?php
    $form = TActiveForm::begin([
        'id' => 'milestone-form',
        'method' => "GET"
    ]);

    ?>
<?php

echo DatePicker::widget([
    'name' => 'date',
    'value' => $date,
    'options' => [
        'class' => 'form-control'
    ],
    'clientOptions' => [
        'maxDate' => date('Y-m-d'),
        'changeMonth' => true,
        'changeYear' => true
    ]
]);
?>
</div>
						<div class="form-group">
							<div class="form-group">
								<div class="col-md-6">
        <?= Html::submitButton(Yii::t('app', 'Ok'), ['id'=> 'milestone-form-submit','class' =>  'btn btn-success' ]) ?>
    </div>
							</div>
 <?php TActiveForm::end(); ?>
</div>
						<div class="well pull-right extended-summary" style="width: 300px">
<?php if (isset ( $company_id )){ ?>
	Total Milestone Amount : <?php echo $model->getNewMilestones( $dates,$company_id); ?> ( USD ) <br>
	<?php } else {?>
	Total Milestone Amount : <?php echo  $model->getNewMilestones($dates); ?> (USD) <br>
	<?php } ?>
	</div>
						<ul class="nav nav-tabs">
							<li <?php if($duration == 'weekly'){?> class="active" <?php }?>><a
								href="<?=Url::to(['index', 'duration' => 'weekly'])?>">Weekly</a></li>
							<li <?php if($duration == 'monthly'){?> class="active" <?php }?>><a
								href="<?=Url::to(['index', 'duration' => 'monthly'])?>">Monthly</a></li>

						</ul>
    <?php Pjax::begin(['id'=>'milestone-pjax-grid']); ?>
    <?php

    echo TGridView::widget([
        'id' => 'milestone-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'tableOptions' => [
            'class' => 'table table-bordered'
        ],
        'columns' => [

            'id',
            'title',
            [
                'attribute' => 'project_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('project_id');
                }
            ],
            /* 'description:html',*/
             'planned_start_date:date',
            'planned_end_date:date',
            'actual_start_date:datetime',
            'actual_end_date:datetime',
            [
                'attribute' => 'state_id',
                'format' => 'raw',
                'filter' => isset($searchModel) ? $searchModel->getStateOptions() : null,
                'value' => function ($data) {
                    return $data->getStateBadge();
                }
            ],
            // 'currency_type',
            'amount',
            // 'created_on:datetime',
            // [
            // 'attribute' => 'created_by_id',
            // 'format' => 'raw',
            // 'value' => function ($data) {
            // return $data->getRelatedDataLink('created_by_id');
            // }
            // ],

            [
                'class' => 'app\components\TActionColumn',
                'header' => '<a>Actions</a>'
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>
</div>
<?php

echo Highcharts::widget([
    'options' => [
        'credits' => array(
            'enabled' => false
        ),

        'title' => [
            'text' => 'Milestone Report'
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
                'name' => 'New',
                'data' => array_values($data['new'])
            ],
            [
                'name' => 'Completed',
                'data' => array_values($data['completed'])
            ]
        ]
    ]
]);

?>
	
			</div>
			</div>
		</div>

	</div>