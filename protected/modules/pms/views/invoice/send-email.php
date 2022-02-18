<?php
use app\components\TActiveForm;
use app\components\TRichTextEditor;
use yii\helpers\Html;

/* @var $this yii\web\View */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Relieves'),
    'url' => [
        'index'
    ]
];

$this->params['breadcrumbs'][] = [
    'label' => $model,
    'url' => [
        'view',
        'id' => $model->id
    ]
];

$this->params['breadcrumbs'][] = Yii::t('app', 'Send');
?>
<div class="wrapper">
	<div class=" card ">
		<div class="interview-update">
	<?=  \app\components\PageHeader::widget(['model' => $model]); ?>
	</div>
	</div>

	<div class="content-section clearfix card">
		<header class="card-header">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
		<div class="card-body">
			<div class="row  justify-content-center">
				<div class="col-md-6">
    <?php
    $form = TActiveForm::begin([
        'layout' => TActiveForm::LAYOUT_HORIZONTAL,
        'id' => 'user-exit-form',
        'options' => [
            'class' => 'row'
        ]
    ]);
    ?>
    <div class="col-md-12">

		<?php echo $form->field($reply, 'emailAccount')->dropDownList($reply->getEmailAccountList()) ?>
		<?php echo $form->field ( $reply, 'email' )->textInput ()?>
		<?php echo $form->field ( $reply, 'subject' )->textInput ()?>
		<?php echo  $form->field($reply, 'body')->widget ( TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ] ] );?>

	   <div class="form-group">
		<?= Html::submitButton(Yii::t('app', 'Send') , ['id'=> 'interview-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
					</div>
          

    <?php TActiveForm::end(); ?></div>


			</div>
		</div>
	</div>
</div>