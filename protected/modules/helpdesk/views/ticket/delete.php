<?php
use app\components\TActiveForm;
use app\modules\comment\widgets\CommentsWidget;
use yii\helpers\Html;
/* @var $this yii\web\View */
/* @var $model app\modules\helpdesk\models\Ticket */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Helpdesk'),
    'url' => [
        '/helpdesk'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Tickets'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
	<div class="card">
		<div class="ticket-view card-body">
            <h4 class="text-danger">Are you sure you want to delete this item? All related data is
                deleted</h4>
        
			<?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>
        </div>
	</div>
	<div class="card">
		<div class="card-body">
    <?php

echo \app\components\TDetailView::widget([
        'id' => 'ticket-detail-view',
        'model' => $model,
        'options' => [
            'class' => 'table table-bordered'
        ],
        'attributes' => [
            'id',
            /*'title',*/
            /*'description:html',*/
            [
                'attribute' => 'helpdesk_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('helpdesk_id')
            ],
            [
                'attribute' => 'type_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('type_id')
            ],
            /*[
			'attribute' => 'state_id',
			'format'=>'raw',
			'value' => $model->getStateBadge(),],*/
            'conclusion',
            'priority_id',
            'start_date:datetime',
            'end_date:datetime',
            'estimated_time:datetime',
            'actual_time:datetime',
            'created_on:datetime',
            [
                'attribute' => 'assign_to_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('assign_to_id')
            ],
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

    'id' => 'ticket-form',
    'options'=>[
        'class'=>'row'
    ]
]);?>
<div class="col-md-12">
<?php

echo $form->errorSummary($model);
?>
</div>

				<div
					class="col-md-12 mt-2 text-right">
			
        <?= Html::submitButton('Confirm', ['id'=> 'ticket-form-submit','class' =>'btn btn-success']) ?>
 </div>

    <?php TActiveForm::end(); ?>

		</div>
	</div>
	<div class="card">
		<div class="card-body">
			<div class="ticket-panel">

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
