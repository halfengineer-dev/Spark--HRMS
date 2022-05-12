<?php
use app\components\TActiveForm;
use app\modules\comment\widgets\CommentsWidget;
use yii\helpers\Html;
/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\ProjectStatus */

/* $this->title = $model->label() .' : ' . $model->id; */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Project Statuses'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
	<div class="card">
		<div class="project-status-view card-body">
            <h4 class="text-red">Are you sure you want to delete this item? All related data is
                deleted</h4>
			<?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>
       </div>
	</div>
	<div class="card">
		<div class="card-body">
    <?php

echo \app\components\TDetailView::widget([
        'id' => 'project-status-detail-view',
        'model' => $model,
        'options' => [
            'class' => 'table table-bordered'
        ],
        'attributes' => [
            'id',
            'date:date',
            'release_info:html',
            'work_done:html',
            'work_pending:html',
            'work_time:datetime',
            'rate',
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
            'created_on:datetime',
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('created_by_id')
            ]
        ]
    ])?>

<?php
$form = TActiveForm::begin([

    'id' => 'project-status-form',
    'options'=>[
        'class'=>'row'
    ]
]);
?>
<div class="col-md-12">
<?php
echo $form->errorSummary($model);
?>
</div>

	 <div class="col-md-12 mt-2 text-center">
			
        <?= Html::submitButton('Confirm', ['id'=> 'project-status-form-submit','class' =>'btn btn-success']) ?>
    </div>
			
    <?php TActiveForm::end(); ?>

		</div>
	</div>

	<div class="card">
		<div class="card-body">
			<div class="project-status-panel">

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
