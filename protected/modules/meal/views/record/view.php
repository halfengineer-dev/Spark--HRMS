<?php
use app\components\useraction\UserAction;
use app\modules\comment\widgets\CommentsWidget;
use yii\helpers\Url;
use app\models\User;
use miloschuman\highcharts\Highcharts;
use yii\bootstrap\Progress;
use app\modules\meal\models\Consumer;
use app\modules\attendance\models\Record;
/* @var $this yii\web\View */
/* @var $model app\modules\meal\models\Record */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Meals'),
    'url' => [
        '/meal'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Records'),
    'url' => [

        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;

$data = Consumer::today();
?>
<div class="wrapper">
	<div class="card">
		<div class="record-view">
         <?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>
      </div>
	</div>


	<div class="card">
		<div class="card-body">
			<div class="row">
				<div class="col-md-8">
          <?php

        echo \app\components\TDetailView::widget([
            'id' => 'record-detail-view',
            'model' => $model,
            'options' => [
                'class' => 'table table-bordered'
            ],
            'attributes' => [
                'id',
                'day:date',
                [
                    'attribute' => 'type_id',
                    'value' => $model->getType()
                ],
                'start_time:datetime',
                'end_time:datetime',
                'employees_present',
                'consumed',
                'created_on:datetime',
                [
                    'attribute' => 'created_by_id',
                    'format' => 'raw',
                    'value' => $model->getRelatedDataLink('created_by_id')
                ],
                [
                    'attribute' => 'Total Present',
                    'format' => 'raw',
                    'value' => $data['total']
                ],
                [
                    'attribute' => 'Completed',
                    'format' => 'raw',
                    'value' => $data['completed']
                ]
            ]
        ])?>
         <?php

        echo $model->description;

        ?>
</div>
				<div class="col-md-4">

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
                'text' => 'Statistics'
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
                    // 'format' => '<b>{point.name}</b>: {point.percentage:.1f} %'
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

                    'data' => [

                        [
                            'name' => 'IN',
                            'color' => '#21cb75',
                            'y' => $data['in']
                            // 'selected' => true
                        ],

                        [
                            'name' => 'Availability',
                            'color' => '#0096ff',
                            'y' => $data['availability']
                            // 'selected' => true
                        ]
                    ]
                ]
            ]
        ]
    ]);
    ?>
					</div>
			</div>

<?php if(User::hasDepartment("HR") || User::hasDepartment("Trainings")) {?>
<label class="mt-20">Progress </label>
					
     <?php
    
        $p = ($data['total'] == 0) ? 0 : $data['completed'] * 100 / $data['total'];
    
    echo Progress::widget([
        'percent' => $p,
        'label' => $data['completed'] . ' / ' . $data['total'],
        'barOptions' => [
            'class' => Consumer::getInStateCount()
        ]
    ]);
    ?>
              <?php }?>  
		</div>
	</div>
	
	
	

          <?php
        if (User::hasDepartment("HR") || User::hasDepartment("Trainings")) {
            echo UserAction::widget([
                'model' => $model,
                'attribute' => 'state_id',
                'states' => $model->getStateOptions()
            ]);
        }
        ?>	
        	
                
        <?php if (User::hasDepartment("HR") || User::hasDepartment("Trainings")) {?>
        <div class="card">

		<div class="card-body">
			<div class="record-panel">
            <?php

            $this->context->startPanel();
            $this->context->addPanelUrl('Consumers [' . $model->getConsumers()
                ->count() . ']', Url::toRoute([
                'consumer/list',
                'id' => $model->id
            ]));
            $this->context->addPanelUrl('Non-Consumers [' . $model->getNonConsumersCount() . ']', Url::toRoute([
                    'consumer/non-consumers',
                    'id' => $model->id
                ]));
            $this->context->addPanel('Feeds', 'feeds', 'Feed', $model /* ,null,true */);
            $this->context->endPanel();
            ?>
         </div>
		</div>
	</div>
	<?php }?>
      <?php

    echo CommentsWidget::widget([
        'model' => $model
    ]);
    ?>
</div>