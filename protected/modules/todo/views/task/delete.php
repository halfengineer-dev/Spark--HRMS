<?php
use app\components\TActiveForm;
use app\modules\comment\widgets\CommentsWidget;
use yii\helpers\Html;
/* @var $this yii\web\View */
/* @var $model app\modules\todo\models\Task */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'TODO'),
    'url' => [
        '/todo'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Tasks'),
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
		<div class="task-view card-body">
			<?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>



		</div>
	</div>
	<div class="card">
		<div class="card-body ">
    <?php

echo \app\components\TDetailView::widget([
        'id' => 'task-detail-view',
        'model' => $model,
        'options' => [
            'class' => 'table table-bordered'
        ],
        'attributes' => [
            'id',
            [
                'attribute' => 'category_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('category_id')
            ],
            'end_date:datetime',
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


<?php  ?>



<?php
$form = TActiveForm::begin([

    'id' => 'task-form'
]);

echo $form->errorSummary($model);
?>

	 <div class="form-group">
				<div
					class="col-md-12 mt-2 text-right">
			
        <?= Html::submitButton('Confirm', ['id'=> 'task-form-submit','class' =>'btn btn-success']) ?>
    </div>
			</div>

    <?php TActiveForm::end(); ?>

		</div>
	</div>



	<div class="card">
		<div class="card-body ">
			<div class="task-panel">

<?php
$this->context->startPanel();
$this->context->addPanel('Activities', 'feeds', 'Feed', $model);

$this->context->endPanel();
?>
				</div>
		</div>
	</div>



<?php echo CommentsWidget::widget(['model'=>$model]); ?>

</div>
