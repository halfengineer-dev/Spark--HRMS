<?php
use app\models\User;
use app\modules\comment\widgets\CommentsWidget;
use app\modules\poll\models\Response;
use app\modules\workflow\widgets\UserAction;
use miloschuman\highcharts\Highcharts;
use app\base\BasePageHeader;
/* @var $this yii\web\View */
/* @var $model app\modules\poll\models\Post */

/* $this->title = $model->label() .' : ' . $model->id; */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Posts'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
	<div class=" panel ">

		<div class="post-view panel-body">
			<?php echo BasePageHeader::widget(['model'=>$model]); ?>



		</div>
	</div>

	<div class=" panel ">
		<div class=" panel-body ">
			<div class="col-md-6">
    <?php
    
    echo \app\components\TDetailView::widget([
        'id' => 'post-detail-view',
        'model' => $model,
        'options' => [
            'class' => 'table table-bordered'
        ],
        'attributes' => [
            'id',
            'question',
            'option_1',
            'option_2',
            'option_3',
            'option_4',
            'option_5',
            /* [
                'attribute' => 'state_id',
                'format' => 'raw',
                'value' => $model->getStateBadge()
            ], */
            [
                'attribute' => 'type_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('type_id')
            ],
            'created_on:datetime',
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('created_by_id'),
                'visible' => User::isAdmin()
            ]
        ]
    ])?>
</div>
			<div class="col-md-6">
<?php

$response = Response::getQuestionOptions($model->id);

$result = [];
foreach ($response as $key => $data) {
    $result[] = [
        'name' => $data,
        'y' => Response::calculatePercentage($model->id, $key),
        'colorByPoint' => true
    ];
}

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
                
                'data' => $result
            ]
        ]
    ]
]);
?></div>
<?php  ?>


		<?php

echo UserAction::widget([
    'model' => $model,
    'attribute' => 'state_id',
    'states' => $model->getStateOptions()
]);
?>

		</div>
	</div>



	<div class=" panel ">
		<div class=" panel-body ">
			<div class="post-panel">

<?php
$this->context->startPanel();
$this->context->addPanel('Users', 'users', 'PollUser', $model /*,null,true*/);
$this->context->addPanel('Responses', 'responses', 'Response', $model /*,null,true*/);
$this->context->addPanel('Feeds', 'feeds', 'Feed', $model /*,null,true*/);

$this->context->endPanel();
?>
				</div>
		</div>
	</div>

	<div class=" panel ">
		<div class=" panel-body ">

<?php echo CommentsWidget::widget(['model'=>$model]); ?>
			</div>
	</div>
</div>
