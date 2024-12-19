<?php
use app\modules\comment\widgets\CommentsWidget;
use app\modules\workflow\widgets\UserAction;
use yii\helpers\HtmlPurifier;
use app\components\TRichTextEditor;
/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\Agreement */

/* $this->title = $model->label() .' : ' . $model->title; */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Agreements'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
	<div class="card">
		<div class="agreement-view">
			<?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>
       </div>
	</div>

	<div class="card">
		<div class="card-body">

		
    <?php

    echo \app\components\TDetailView::widget([
        'id' => 'agreement-detail-view',
        'model' => $model,
        'attributes' => [
            'id',
            // 'title',
            /*
             * 'content:html',
             * 'is_scope:boolean',
             * 'is_terms:boolean',
             * 'is_confidential:boolean',
             * 'is_warranty:boolean',
             * 'is_liability:boolean',
             * 'is_parties:boolean',
             * 'is_mediation:boolean',
             * 'is_miscellaneous:boolean',
             * 'is_payment:boolean',
             * 'is_task:boolean',
             * 'is_deliverable:boolean',
             */

            [
                'attribute' => 'type_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('type_id', true)
            ],
            [
                'attribute' => 'project_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('project_id', true)
            ],
            [
                'attribute' => 'client_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('client_id')
            ],
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('created_by_id')
            ],
            'created_on:datetime'
        ]
    ])?>


		<?php

echo UserAction::widget([
    'model' => $model,
    'attribute' => 'state_id',
    'states' => $model->getStateOptions()
]);
?>

		</div>
	</div>
	<div class="card">
		<div class="card-body">
			<div class="agreement-panel">

		<?php  echo TRichTextEditor::process($model->content);?>
				</div>
		</div>
	</div>



	<div class="card">
		<div class="card-body">
			<div class="agreement-panel">

<?php
$this->context->startPanel();
$this->context->addPanel('Activities', 'feeds', 'Feed', $model /* ,null,true */);

$this->context->endPanel();
?>
				</div>
		</div>
	</div>

<?php echo CommentsWidget::widget(['model'=>$model]); ?>
			</div>


