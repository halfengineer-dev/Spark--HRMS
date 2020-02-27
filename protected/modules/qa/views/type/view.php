<?php
use app\base\BasePageHeader;
use app\modules\comment\widgets\CommentsWidget;
use app\modules\workflow\widgets\UserAction;

/* @var $this yii\web\View */
/* @var $model app\modules\qa\models\Type */

/* $this->title = $model->label() .' : ' . $model->title; */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Types'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
	<div class="card">
        <div class="type-view">
			<?php echo  BasePageHeader::widget(['model'=>$model]); ?>
       </div>
	</div>

	<div class="card">
		<div class="card-body">
    <?php

echo \app\components\TDetailView::widget([
        'id' => 'type-detail-view',
        'model' => $model,
        'options' => [
            'class' => 'table table-bordered table-striped'
        ],
        'attributes' => [
            'id',
            'title',
            /*'description:html',*/
           /*  [
			'attribute' => 'state_id',
			'format'=>'raw',
			'value' => $model->getStateBadge(),], */
            'created_on:datetime'
        ]
    ])?>
     <?php  echo $model->description;?>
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
			<div class="type-panel">

<?php
$this->context->startPanel();
$this->context->addPanel('Requests', 'requests', 'Request', $model /* ,null,true */);
$this->context->addPanel('Feeds', 'feeds', 'Feed', $model /* ,null,true */);

$this->context->endPanel();
?>
				</div>
		</div>
	</div>

<?php echo CommentsWidget::widget(['model'=>$model]); ?>

</div>
