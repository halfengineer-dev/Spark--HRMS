<?php
use app\components\TActiveForm;
use app\modules\comment\widgets\CommentsWidget;
use yii\helpers\Html;
/* @var $this yii\web\View */
/* @var $model app\modules\qa\models\Request */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Qas'),
    'url' => [
        '/qa'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Requests'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
	<div class="card">
		<div class="text-center">
			  <h4 class="text-danger">Are you sure you want to delete this item? All related data is
                deleted</h4>
		</div>
		<div class="request-view card-body">
			<?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>
	</div>
	</div>
	<div class="card">
		<div class="card-body">
    <?php

    echo \app\components\TDetailView::widget([
        'id' => 'request-detail-view',
        'model' => $model,
        'options' => [
            'class' => 'table table-bordered'
        ],
        'attributes' => [
            'id',
            'title',
            /*'description:html',*/
            'build_path',
            'build_access:html',
            'platform_id',
            [
                'attribute' => 'test_plan_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('test_plan_id')
            ],
            'project_id',
            [
                'attribute' => 'type_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('type_id')
            ],
            [
                'attribute' => 'state_id',
                'format' => 'raw',
                'value' => $model->getStateBadge()
            ],
            'priority_id',
            'progress_id',
            'check_date:datetime',
            'start_date:datetime',
            'end_date:datetime',
            'estimated_time:datetime',
            'result:html',
            'created_on:datetime',
            'update_time:datetime',
            'assign_to_id',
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

    'id' => 'request-form'
]);
echo $form->errorSummary($model);
?>

	 <div class="form-group">
				<div
					class="col-md-12 mt-2 text-right">
			
        <?= Html::submitButton('Confirm', ['id'=> 'request-form-submit','class' =>'btn btn-success']) ?>
    </div>
			</div>

    <?php TActiveForm::end(); ?>

		</div>
	</div>
	<div class="card">
		<div class="card-body">
			<div class="request-panel">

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
