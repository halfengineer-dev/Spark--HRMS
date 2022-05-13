<?php
use app\components\TActiveForm;
use app\modules\comment\widgets\CommentsWidget;
use yii\helpers\Html;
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
	<div class="card">
	
		<div class="client-status-view card-body">
             <h4 class="text-danger">Are you sure you want to delete this item? All related data is
                deleted</h4>
			<?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>

        </div>
	</div>
	<div class="card">
		<div class="card-body">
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
                'value' => $model->getRelatedDataLink('project_id',true)
            ],
            /*'content:html',*/
            [
                'attribute' => 'state_id',
                'format' => 'raw',
                'value' => $model->getStateBadge()
            ],
            [
                'attribute' => 'type_id',
                'value' => $model->getType()
            ],
            'created_on:datetime',
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('created_by_id')
            ]
        ]
    ])?>


<?php  echo $model->content;?>



<?php
$form = TActiveForm::begin([

    'id' => 'client-status-form'
]);

echo $form->errorSummary($model);
?>

	 <div class="form-group">
				<div
					class="col-md-12 mt-2 text-right">
			
        <?= Html::submitButton('Confirm', ['id'=> 'client-status-form-submit','class' =>'btn btn-success']) ?>
    </div>
			</div>

    <?php TActiveForm::end(); ?>

		</div>
	</div>



	<div class="card">
		<div class="card-body">
			<div class="client-status-panel">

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

