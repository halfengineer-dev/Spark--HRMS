<?php
use app\components\TRichTextEditor;
use app\components\useraction\UserAction;
use app\models\User;
use app\modules\comment\widgets\CommentsWidget;
use app\modules\meal\models\Consumer;
use app\modules\meal\models\Record as MealRecord;
use miloschuman\highcharts\Highcharts;
use yii\helpers\Url;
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
$data1 = $model->FeedbackData();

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
                ],
                [
                    'attribute' => 'Average Feedback',
                    'format' => 'raw',
                    'value' => $model->getRatings($data1['average'])
                ]
            ]
        ])?>
         <?php

        echo TRichTextEditor::process($model->description);

        ?>
</div>
				<div class="col-md-4">

					<?php

    if ($model->state_id == MealRecord::STATE_ACTIVE) {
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
    } else {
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
                    'text' => 'Feedbacks'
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
                                'name' => 'Excellent',
                                'color' => '#1fae66',
                                'y' => $data1['positive']
                                // 'selected' => true
                            ],
                            [
                                'name' => 'Average',
                                'color' => '#f0ad4e',
                                'y' => $data1['meadium']
                                // 'selected' => true
                            ],
                            [
                                'name' => 'Poor',
                                'color' => '#cc3f3f',
                                'y' => $data1['negative']
                                // 'selected' => true
                            ]
                        ]
                    ]
                ]
            ]
        ]);
    }
    ?>
					</div>
			</div>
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
            $this->context->addPanelUrl('Feedback [' . $model->getFeedbacks()
                ->count() . ']', Url::toRoute([
                'feedback/index',
                'id' => $model->id
            ]));
            // $this->context->addPanel('Feedback', 'feedback', 'Feedback', $model /* , null, false */);
            $this->context->addPanel('Activities', 'feeds', 'Feed', $model /* ,null,true */);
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