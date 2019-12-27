<?php
use app\components\useraction\UserAction;
use app\modules\comment\widgets\CommentsWidget;
/* @var $this yii\web\View */
/* @var $model app\modules\todo\models\Task */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'TODO'),
    'url' => [
        '/todo/task'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Tasks'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
	<div class="vd_content-section clearfix">

		<div class=" panel widget light-widget ">
			
              <?=  \app\components\PageHeader::widget(['model' => $model]); ?> 
          </div>
          <div class="panel">
			<div class="driver-view panel-body">
    <?php

echo \app\components\TDetailView::widget([
        'id' => 'task-detail-view',
        'model' => $model,
        'options' => [
            'class' => 'table table-bordered'
        ],
        'attributes' => [
            'id',
            'title',
            [
                'attribute' => 'category_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('category_id')
            ],
            'end_date:datetime',
            'created_on:datetime',
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('created_by_id')
            ]
        ]
    ])?>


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
				<div class="task-panel student-view">

<?php
$this->context->startPanel();
$this->context->addPanel('Feeds', 'feeds', 'Feed', $model);

$this->context->endPanel();
?>
				</div>
			</div>
		</div>

<?php echo CommentsWidget::widget(['model'=>$model]); ?>
			
	</div>
	</div>