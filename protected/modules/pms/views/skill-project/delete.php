<?php
use app\components\TActiveForm;
use app\modules\comment\widgets\CommentsWidget;
use yii\helpers\Html;
/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\SkillProject */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Pms'),
    'url' => [
        '/pms'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Skill Projects'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
	<div class="card">
	<div class="skill-project-view card-body">
              <h4 class="text-danger">Are you sure you want to delete this item? All related data is
                deleted</h4>
			<?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>
       </div>
	</div>
	<div class="card">
		<div class="card-body">
    <?php

echo \app\components\TDetailView::widget([
        'id' => 'skill-project-detail-view',
        'model' => $model,
        'options' => [
            'class' => 'table table-bordered'
        ],
        'attributes' => [
            'id',
            [
                'attribute' => 'project_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('project_id',true)
            ],
            [
                'attribute' => 'skill_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('skill_id')
            ],
            'skill_level',
            'created_on:datetime',
            'created_by_id'
        ]
    ])?>
<?php
$form = TActiveForm::begin([

    'id' => 'skill-project-form'
]);

echo $form->errorSummary($model);
?>

				<div
					class="col-md-12 mt-2 text-right">
			
        <?= Html::submitButton('Confirm', ['id'=> 'skill-project-form-submit','class' =>'btn btn-success']) ?>
    </div>
			

    <?php TActiveForm::end(); ?>

		</div>
	</div>
	<div class="card">
		<div class="card-body">
			<div class="skill-project-panel">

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
