<?php
use app\components\TActiveForm;
use yii\helpers\Html;

?>
<div class="wrapper">
	<div class="user-index">
		<div class=" panel ">
			<header class="panel-heading head-border"> <?php echo Yii::t('app','User Status');?> </header>
			<div class="task-index panel-body">
				<div class="row">
									 <?php
        $form = TActiveForm::begin([
            'id' => 'userstatus-form',
            'method' => "GET",
            'enableAjaxValidation' => false,
            'enableClientValidation' => false
        ]);

        ?>
			<div class="col-md-4 col-md-offset-2">

<?php
echo $form->field($model, 'date')->widget(yii\jui\DatePicker::class, [
    // 'dateFormat' => 'php:Y-m-d',
    'options' => [
        'class' => 'form-control'
    ],
    'clientOptions' => [
        'maxDate' => date('Y-m-d'),
        'changeMonth' => true,
        'changeYear' => true
    ]
]);
?>
</div>

					<div class="col-md-4">
        <?= Html::submitButton(Yii::t('app', 'View'), ['id'=> 'userstatus-form-submit','class' =>  'btn btn-success mt-20' ]) ?>
    </div>
				
 <?php TActiveForm::end(); ?>


		</div>

			</div>

		</div>
	</div>
</div>
