<?php
use app\components\TActiveForm;
use app\modules\comment\widgets\CommentsWidget;
use yii\helpers\Html;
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
		<div class="type-view card-body">
            <h4 class="text-danger">Are you sure you want to delete this item? All related data is
                deleted</h4>
			<?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>
       </div>
	</div>
	<div class="card">
		<div class="card-body">
    <?php

echo \app\components\TDetailView::widget([
        'id' => 'type-detail-view',
        'model' => $model,
        'options' => [
            'class' => 'table table-bordered'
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
                'value' => $model->getType()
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
<?php  echo $model->description;?>
<?php
$form = TActiveForm::begin([

    'id' => 'type-form',
    'options'=>[
        'class'=>'row'
    ]
]);
?>
<div class="col-md-12">
<?php
echo $form->errorSummary($model);
?></div>

	
				<div
					class="col-md-12 mt-2 text-right">
			
        <?= Html::submitButton('Confirm', ['id'=> 'type-form-submit','class' =>'btn btn-success']) ?>
    </div>
		

    <?php TActiveForm::end(); ?>

		</div>
	</div>
	<div class="card">
		<div class="card-body">
			<div class="type-panel">

<?php
$this->context->startPanel();
$this->context->addPanel('Permissions', 'permissions', 'Permission', $model /* ,null,true */);
$this->context->addPanel('Tickets', 'tickets', 'Ticket', $model /* ,null,true */);
$this->context->addPanel('TicketTypes', 'ticketTypes', 'TicketType', $model /* ,null,true */);
$this->context->addPanel('Activities', 'feeds', 'Feed', $model /* ,null,true */);

$this->context->endPanel();
?>
				</div>
		</div>
	</div>


<?php echo CommentsWidget::widget(['model'=>$model]); ?>

</div>
