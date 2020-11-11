<?php
use app\modules\comment\widgets\CommentsWidget;
use app\modules\workflow\widgets\UserAction;
use yii\helpers\HtmlPurifier;
/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\ClientFeedback */

/* $this->title = $model->label() .' : ' . $model->id; */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Client Feedbacks'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
	<div class="card">
        <div class="client-feedback-view">
        	<?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>
        </div>
	</div>

	<div class="card">
		<div class="card-body">
            <div class="row">
			<div class="col-sm-6">
				<p><strong>CONTENT : </strong><?php  echo HtmlPurifier::process($model->content);?></p>
			</div>
        <div class="col-sm-6">
                <?php

            echo \app\components\TDetailView::widget([
                    'id' => 'client-feedback-detail-view',
                    'model' => $model,
                    'options' => [
                        'class' => 'table table-bordered'
                    ],
                    'attributes' => [
                        'id',
                        [
                            'attribute' => 'project_id',
                            'format' => 'raw',
                            'value' => $model->getRelatedDataLink('project_id' , true)
                        ],
                        /*'content:html',*/
                       /*  [
            			'attribute' => 'state_id',
            			'format'=>'raw',
            			'value' => $model->getStateBadge(),], */
                        [
                            'attribute' => 'type_id',
                            'value' => $model->getType()
                        ],
                        [
                            'attribute' => 'created_by_id',
                            'format' => 'raw',
                            'value' => $model->getRelatedDataLink('created_by_id')
                        ],
                        'created_on:datetime'
                    ]
                ])?>
</div>
</div>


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
			<div class="client-feedback-panel">

<?php
$this->context->startPanel();
$this->context->addPanel('Files', 'files', 'File', $model);
$this->context->addPanel('Feeds', 'feeds', 'Feed', $model /* ,null,true */);

$this->context->endPanel();
?>
				</div>
		</div>
	</div>



<?php echo CommentsWidget::widget(['model'=>$model]); ?>
			</div>

