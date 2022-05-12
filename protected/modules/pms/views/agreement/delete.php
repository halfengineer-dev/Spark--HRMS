<?php
use app\components\TActiveForm;
use app\modules\comment\widgets\CommentsWidget;
use yii\helpers\Html;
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
		<div class="agreement-view card-body">
            <h4 class="text-danger">Are you sure you want to delete this item? All related data is
                deleted</h4>
			<?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>
     </div>
	</div>
	<div class="card">
		<div class="card-body">
    <?php

    echo \app\components\TDetailView::widget([
        'id' => 'agreement-detail-view',
        'model' => $model,
        'options' => [
            'class' => 'table table-bordered'
        ],
        'attributes' => [
            'id',
            'title',
            /*'content:html',*/
            'is_scope:boolean',
            'is_terms:boolean',
            'is_confidential:boolean',
            'is_warranty:boolean',
            'is_liability:boolean',
            'is_parties:boolean',
            'is_mediation:boolean',
            'is_miscellaneous:boolean',
            'is_payment:boolean',
            'is_task:boolean',
            'is_deliverable:boolean',
            [
                'attribute' => 'state_id',
                'format' => 'raw',
                'value' => $model->getStateBadge()
            ],
            [
                'attribute' => 'type_id',
                'value' => $model->getType()
            ],
            [
                'attribute' => 'project_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('project_id',true)
            ],
            'client_id',
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('created_by_id')
            ],
            'created_on:datetime'
        ]
    ])?>


<?php  echo $model->content;?>

<?php
$form = TActiveForm::begin([

    'id' => 'agreement-form'
]);

echo $form->errorSummary($model);
?>

	<div
					class="col-md-12 mt-2 text-right">
			
        <?= Html::submitButton('Confirm', ['id'=> 'agreement-form-submit','class' =>'btn btn-success']) ?>
    </div>
		

    <?php TActiveForm::end(); ?>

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
