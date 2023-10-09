<?php
use app\components\TActiveForm;
use kartik\select2\Select2;
use yii\helpers\Html;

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

        'id' => 'payment-form',
        'options' => [
            'class' => 'row'
        ]
    ]);
    ?>
    <div class="col-md-12">

<?php echo $form->field($payment, 'transaction_type_id')->checkboxList($payment->getTransactionTypeOptions()) ?>

<?php
echo $form->field($payment, 'terms')
    ->widget(app\components\TRichTextEditor::className(), [
    'options' => [
        'rows' => 6
    ],
    'preset' => 'basic'
]);
?>

	   <div class="form-group text-center">
		<?= Html::submitButton(Yii::t('app', 'Update and Download') , ['id'=> 'invoice-update-form-submit','class' => 'btn btn-success']) ?>
    </div>
					</div>
    <?php TActiveForm::end(); ?></div>

			</div>
		</div>
	</div>
</div>