<?php
use app\components\TActiveForm;
use app\models\User;
use kartik\time\TimePicker;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\ProjectStatus */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
                            <?php echo Yii::t("app","Project Status") ?>
                        </header>
<div class="card-body">

    <?php
    $form = TActiveForm::begin([
        // 'layout' => 'horizontal',
        'id' => 'project-status-form',
        'options' => [
            'class' => 'row'
        ]
    ]);
    ?>
    <div class="col-md-12">
            <?php
            echo $form->errorSummary($model);
            ?>
    </div>
	<div class="col-md-6">
		<div class="row">
			<div class="col-md-6">
	   <?php
    echo $form->field($model, 'work_time')->widget(TimePicker::className(), [
        'pluginOptions' => [
            'format' => 'yyyy-mm-dd',
            'todayHighlight' => true,
            'showMeridian' => false,
            'autoclose' => true,
            'startDate' => date('Y-m-d')
        ]
    ]);
    ?>
    </div>
			<div class="col-md-6">
     <?php
    echo $form->field($model, 'date')->widget(yii\jui\DatePicker::class, [
        // 'dateFormat' => 'php:Y-m-d',
        'options' => [
            'class' => 'form-control',
            'disabled' => true
        ],
        'clientOptions' => [
            // 'minDate' => 0,

            'changeMonth' => false,
            'changeYear' => false
        ]
    ])?>
    </div>
			<div class="col-md-6">
    	 <?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '---SELECT---'])  ?>
</div>
			<div class="col-md-6">
<?php if(User::isAdmin()){?>	 <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
     <?php }?></div>
		</div>
     <?php echo  $form->field($model, 'work_done')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'mini' ] ); //$form->field($model, 'work_done')->textarea(['rows' => 6]); ?>
	 </div>
	<div class="col-md-6">
		<div class="card task-conclusion">
			<h3>Guidelines:</h3>
			<div class="card-body">
				<ul>
				<?php
    if (! $model->getProjectCommits() && Yii::$app->user->identity->department->type_id != 0) {
        ?>
        <li>Please commit your code before submitting the status.</li>
				    <?php
    }
    ?>
					<li>Describe briefly the work which you performed in the project.</li>
					<li>Mention your Actual time of the performed task for this
						project.</li>
				</ul>
			</div>
		</div>


	</div>
	<div class="form-group col-md-12 text-right">
	 <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'project-status-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
 </div>
<?php TActiveForm::end(); ?>

</div>
