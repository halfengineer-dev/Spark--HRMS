<?php
use app\components\TActiveForm;
use app\components\TRichTextEditor;
use yii\helpers\Html;
use yii\helpers\Url;
use app\modules\employee\models\search\Template as TemplateSearch;
use app\components\grid\TGridView;

/* @var $this yii\web\View */

?>
<div class="wrapper">
	<div class="content-section clearfix card">
		<header class="card-header">
                            <?php echo strtoupper('Update Description'); ?>
                        </header>
		<div class="card-body">
			<div class="row justify-content-center">
				<div class="col-md-6">
    <?php
    $form = TActiveForm::begin([

        'id' => 'invoice-update-form',
        'options' => [
            'class' => 'row'
        ]
    ]);
    ?>
    <div class="col-md-12">

		<?php

echo $form->field($model, 'content')->widget(app\components\TRichTextEditor::className(), [
    'options' => [
        'rows' => 12
    ],
    'preset' => 'basic'
])?>

	   <div class="form-group text-center">
		<?= Html::submitButton(Yii::t('app', 'Update and Download') , ['id'=> 'invoice-update-form-submit','class' => 'btn btn-success']) ?>
    </div>
					</div>
    <?php TActiveForm::end(); ?></div>

			</div>
		</div>
	</div>
</div>