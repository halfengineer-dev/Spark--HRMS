<?php
use app\components\useraction\UserAction;
use app\modules\comment\widgets\CommentsWidget;
use yii\helpers\HtmlPurifier;
use app\base\BasePageHeader;

/* @var $this yii\web\View */
/* @var $model app\models\Notice */

/* $this->title = $model->label() .' : ' . $model->title; */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Notices'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

	<div class=" panel ">

		<div class="notice-view panel-body">
			<?php echo  BasePageHeader::widget(['model'=>$model]); ?>



		</div>
	</div>

	<div class=" panel ">
		<div class=" panel-body ">
		
			<div class="col-md-6">
		<?php  echo HtmlPurifier::process($model->content);?>
		</div>
		
		<div class="col-md-6">
    <?php
    
    echo \app\components\TDetailView::widget([
        'id' => 'notice-detail-view',
        'model' => $model,
        'options' => [
            'class' => 'table table-bordered'
        ],
        'attributes' => [
            'id',
            // 'title',
            /* 'content:html', */
            [
                'attribute' => 'type_id',
                'value' => $model->getType()
            ],
            'model_type',
            'model_id',
            /* [
                'attribute' => 'state_id',
                'format' => 'raw',
                'value' => $model->getStateBadge()
            ], */
           
            'created_on:datetime',
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('created_by_id')
            ]
        ]
    ])?>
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
<?php
$this->context->startPanel();
	$this->context->addPanel('Feeds', 'feeds', 'Feed',$model);

$this->context->endPanel();
?>
				</div>
				</div>
	<div class=" panel ">
		<div class=" panel-body ">

<?php echo CommentsWidget::widget(['model'=>$model]); ?>
			</div>
	</div>

