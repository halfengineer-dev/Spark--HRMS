<?php
use app\modules\comment\widgets\CommentsWidget;
use app\modules\workflow\widgets\UserAction;
/* @var $this yii\web\View */
/* @var $model app\modules\poll\models\Response */

/* $this->title = $model->label() .' : ' . $model->id; */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Responses'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
	<div class="card">

		<div class="response-view">
			<?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>

        </div>
	</div>

	<div class="card">
		<div class="card-body">
    <?php
    
echo \app\components\TDetailView::widget([
        'id' => 'response-detail-view',
        'model' => $model,
        'options' => [
            'class' => 'table table-bordered'
        ],
        'attributes' => [
            'id',
            
            [
                'attribute' => 'answer',
                'format' => 'raw',
                'value' => $model->getQuestionResponse($model->question_id, $model->answer)
            ],
           /*  [
			'attribute' => 'state_id',
			'format'=>'raw',
			'value' => $model->getStateBadge(),],
            [
			'attribute' => 'type_id',
			'value' => $model->getType(),
			], */
            'created_on:datetime',
           /*  [
			'attribute' => 'question_id',
			'format'=>'raw',
			'value' => $model->getRelatedDataLink('question_id'),
			], */
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('created_by_id')
            ]
        ]
    ])?>


<?php  ?>




		</div>
	</div>

        <?php

echo UserAction::widget([
    'model' => $model,
    'attribute' => 'state_id',
    'states' => $model->getStateOptions()
]);
?>

	<div class="card">
		<div class="card-body">
			<div class="response-panel">

<?php
$this->context->startPanel();
$this->context->addPanel('Feeds', 'feeds', 'Feed', $model /*,null,true*/);

$this->context->endPanel();
?>
				</div>
		</div>
	</div>



<?php echo CommentsWidget::widget(['model'=>$model]); ?>

</div>
