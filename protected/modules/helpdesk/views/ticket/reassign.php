<?php
use yii\helpers\Html;
use yii\jui\Tabs;
use yii\grid\GridView;

use app\components\TActiveForm;
use app\models\User;
use kartik\time\TimePicker;

/* @var $this yii\web\View */
/* @var $model app\modules\helpdesk\models\Ticket */
/* @var $form yii\widgets\ActiveForm */

/* @var $this yii\web\View */
/* @var $searchModel app\modules\helpdesk\models\search\Ticket */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Helpdesks'), 'url' => ['/helpdesk']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Tickets'), 'url' => ['index']];
$this->params['breadcrumbs'][] = Yii::t('app', 'Index');;
?>
<div class="wrapper">
	<div class="user-index">
		<div class=" panel ">
			
				<div
					class="ticket-index">

<?=  \app\components\PageHeader::widget(); ?>


  </div>
			
		</div>
		<div class="panel panel-margin">
			<div class="panel-body">
				<div class="content-section clearfix">
				<div class="panel-body">

    <?php 
$form = TActiveForm::begin([
					// 'layout' => 'horizontal',
						'id'	=> 'ticket-form',
						]);
						
						
echo $form->errorSummary($model);	
?>





<div class="col-md-6">

	


		 <?php echo $form->field($model, 'helpdesk_id')->dropDownList($model->getHelpdeskOptions(), ['prompt' => '']) ?>
	 		


		<?php echo $form->field($model, 'assign_to_id')->dropDownList($model->getAssignToOptions(), ['prompt' => '']) ?>

	</div>
	

	   <div class="form-group">
		<div
			class="col-md-6 col-md-offset-3 bottom-admin-button btn-space-bottom text-right">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'ticket-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
	</div>

    <?php TActiveForm::end(); ?>

</div>
</div>
			</div>
		</div>
	</div>

</div>

<script>

	$(document).ready( function() {
		var dept_id = $("#ticket_helpdesk_id").val();
		if ( dept_id != 'undefined' && dept_id != '' ){
			getDeptUsers( dept_id );
		}
	});

	$("#ticket_helpdesk_id").change(function() {
		
		var dept_id = $(this).val();
		if ( dept_id != 'undefined' && dept_id != '' ){
			getDeptUsers( dept_id );
		}
		
	});

	function getDeptUsers ( dept_id) {

		$.ajax({
			url : "<?php echo Yii::app()->createUrl('department/users/'); ?>"+"/id/"+dept_id,
			type: "GET",
			success : function ( response ){
				
				 if( response.status == 'OK' ) {
					 	$('#Ticket_assign_to_id').html(response.options);
					 	var assign_id = "<?php echo $model->assign_to_id; ?>";
					 	if ( assign_id != 'undefined' && assign_id != '' ){
						 	$("#Ticket_assign_to_id").val( assign_id );
					 	}
				 }
			}
		});
		
	}

</script>
