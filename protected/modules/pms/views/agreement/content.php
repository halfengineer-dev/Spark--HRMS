<?php
use app\components\TActiveForm;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\Agreement */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Agreements'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => $model->title,
    'url' => [
        'view',
        'id' => $model->id
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Update');
?>
<div class="wrapper">
	<div class=" panel ">
		<div class="agreement-update">
	<?=  \app\components\PageHeader::widget(['model' => $model]); ?>
	</div>
	</div>


	<div class="content-section clearfix panel">
	 <?php
$form = TActiveForm::begin([
    'id' => 'agreement-form'
]);

echo $form->errorSummary($model);
?>  
    <div class="col-md-12">
    <?php

echo $form->field($model, 'content')->widget(app\components\TRichTextEditor::className(), [
        'options' => [
            'rows' => 12
        ],
        'preset' => 'basic',
        'clientOptions' => [
            'allowedContent' => true,
            'fullPage' => true,
            'extraPlugins' => 'docprops'
        ]
    ]);
    ?>
    </div>
		<div class="form-group">
			<div
				class="col-md-6 col-md-offset-3 bottom-admin-button btn-space-bottom text-right">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Next') : Yii::t('app', 'Save'), ['id'=> 'agreement-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
		</div>
    <?php TActiveForm::end(); ?>
	</div>
</div>

