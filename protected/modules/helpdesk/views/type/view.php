<?php
use app\base\BasePageHeader;
use app\modules\comment\widgets\CommentsWidget;
use app\modules\workflow\widgets\UserAction;
use yii\helpers\HtmlPurifier;

/* @var $this yii\web\View */
/* @var $model app\modules\helpdesk\models\Type */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Helpdesk'),
    'url' => [
        '/helpdesk'
    ]
];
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
			<?php echo BasePageHeader::widget(['model'=>$model]); ?>
       </div>
	</div>

	<div class="card">
		<div class="card-body">
            <div class="row">
			<div class="col-md-6">
    			<div class="card-header">
    				<h4>Description : </h4>
    			</div>
                <div class="card-body">
                <p> <?php  echo HtmlPurifier::process($model->description);?> </p>
    		  </div>
            </div>

			<div class="col-md-6">
    <?php

echo \app\components\TDetailView::widget([
        'id' => 'type-detail-view',
        'model' => $model,
        'options' => [
            'class' => 'table table-bordered table-striped'
        ],
        'attributes' => [
            'id',
            /*'title',*/
            /*'description:html',*/
            [
                'attribute' => 'manager_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('manager_id')
            ],
            [
                'attribute' => 'type_id',
                'value' => $model->type
            ],
            /*[
			'attribute' => 'state_id',
			'format'=>'raw',
			'value' => $model->getStateBadge(),],*/
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('created_by_id')
            ]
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
			<div class="type-panel">

<?php
$this->context->startPanel();
$this->context->addPanel('Permissions', 'permissions', 'Permission', $model /* ,null,true */);
$this->context->addPanel('Tickets', 'tickets', 'Ticket', $model /* ,null,true */);
$this->context->addPanel('TicketTypes', 'ticketTypes', 'TicketType', $model /* ,null,true */);
$this->context->addPanel('Feeds', 'feeds', 'Feed', $model /* ,null,true */);

$this->context->endPanel();
?>
				</div>
		</div>
	</div>

<?php echo CommentsWidget::widget(['model'=>$model]); ?>

</div>
