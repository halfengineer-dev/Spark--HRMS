<?php
use yii\helpers\Html;
use app\components\TActiveForm;
use app\models\User;
use kartik\select2\Select2;
use yii\helpers\Url;
/* @var $this yii\web\View */
/* @var $model app\modules\hris\models\WfhRequest */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
   <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="card-body">

    <?php
    $form = TActiveForm::begin([
        // 'layout' => 'horizontal',
        'enableClientValidation' => false,
        'id' => 'device-form',
        'options' => [
            'class' => 'row'
        ]
    ]);

    ?>

<div class="col-md-6">
		<div class="row">
			<div class="col-md-12">
<?php
$data = User::listData(User::findActive()->orderBy('full_name ASC')->all());
echo $form->field($model, 'user_id')->widget(Select2::classname(), [
    'data' => $data,
    'options' => [
        'placeholder' => 'Select User ...',
        'id' => 'user-id',
        'disabled' =>  (isset(\Yii::$app->request->queryParams['id'])) ? true : false
    ],
    'pluginOptions' => [
        'allowClear' => true
    ]
]);
?>	
</div>

			<div class="col-md-6">
</div>

		</div>	
<?php echo  $form->field($model, 'description')->widget ( app\components\TRichTextEditor::className (), [ 'options' => ['id' => 'user-desc', 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'description')->textarea(['rows' => 6]);  ?> 		
</div>

	<div class="col-md-6">
	 		
     <?php echo $form->field($model, 'alternate_contact')->textInput(['maxlength' => 20]) ?>
     
 <?php echo $form->field($model, 'address')->textInput(['maxlength' => 255]) ?>
  
  <?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(), ['prompt' => '']) ?>
  <?php echo $form->field($model, 'is_required')->checkbox(['id' => 'assets-required'])->label('Are assets required?');?>
	     
    <?php if(User::isAdmin()){?>    
 <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
      <?php }?>      
	 		
</div>

	<div class="form-group col-md-12 text-right">
	
 <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'device-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
</div>

    <?php TActiveForm::end(); ?>

</div>
<script>
$( "#user-id" ).change(function() {
   var user = $( "#user-id option:selected" ).val();
   
	$.ajax({
				url  : '<?php echo Url::toRoute(['wfh-request/user?id='])?>'+user, 
				type: 'GET',
				dataType: 'json', // added data type
			    success: function(response) {
        		$('#user-desc').val(response.abc);
          }
		     });
	});

	$('#assets-required').click(function() {
        if (! $(this).prop("checked")) {
            $("#user-desc").val('');
        } else {
     	  var user = $( "#user-id option:selected" ).val();
	$.ajax({
				url  : '<?php echo Url::toRoute(['wfh-request/user?id='])?>'+user, 
				type: 'GET',
				dataType: 'json', // added data type
			    success: function(response) {
        		$('#user-desc').val(response.abc);
        		descp = response.abc;
          }
		     });
        }
    });
</script>


