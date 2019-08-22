<?php
use app\components\TActiveForm;
use yii\helpers\Html;

?>
<div class="wrapper">
	<div class="user-index">
		<div class=" panel ">

			<div class="task-index panel-body">
				<h3>
<?php echo Yii::t('app','User Status');?>
</h3>

			</div>

		</div>
		<div class="panel panel-margin">
			<div class="panel">
				<div class="panel-body">

					<div class="row">
									 <?php
        $form = TActiveForm::begin([
            'id' => 'userstatus-form',
            'method' => "GET"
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
        <?= Html::submitButton(Yii::t('app', 'View'), ['id'=> 'userstatus-form-submit','class' =>  'btn btn-success' ]) ?>
    </div>
				
 <?php TActiveForm::end(); ?>


		</div>



				</div>
			</div>


		</div>
	</div>
</div>
