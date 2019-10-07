<?php
use app\modules\comment\widgets\CommentsWidget;
use app\modules\workflow\widgets\UserAction;
use yii\helpers\HtmlPurifier;
/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\ClientStatus */

/* $this->title = $model->label() .' : ' . $model->id; */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Client Statuses'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
	<div class=" panel ">

		<div class="client-status-view panel-body">
			<?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>



		</div>
	</div>

	<div class=" panel ">
		<div class=" panel-body ">
			<div class="row">
				<div class="col-md-6">
					<p>
						<strong>CONTENT : </strong><?php echo HtmlPurifier::process($model->content);?></p>
				</div>
				<div class="col-md-6">
		 <?php

echo \app\components\TDetailView::widget([
    'id' => 'client-status-detail-view',
    'model' => $model,
    'options' => [
        'class' => 'table table-bordered'
    ],
    'attributes' => [
        'id',
        'date:date',
        [
            'attribute' => 'project_id',
            'format' => 'raw',
            'value' => $model->getRelatedDataLink('project_id')
        ],
           
            /* [
			'attribute' => 'state_id',
			'format'=>'raw',
			'value' => $model->getStateBadge(),], */
//             [
// 			'attribute' => 'type_id',
// 			'value' => $model->getType(),
// 			],
            'created_on:datetime',
        [
            'attribute' => 'created_by_id',
            'format' => 'raw',
            'value' => $model->getRelatedDataLink('created_by_id')
        ]
    ]
])?>

		
		</div>
			</div>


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
			<div class="client-status-panel">

<?php
$this->context->startPanel();
$this->context->addPanel('Files', 'files', 'File', $model);
$this->context->addPanel('Feeds', 'feeds', 'Feed', $model /* ,null,true */
);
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
