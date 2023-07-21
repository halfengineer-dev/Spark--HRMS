<?php
use app\components\TActiveForm;
use app\models\User;
use app\models\search\UserStatus as UserStatusSearch;
use kartik\range\RangeInput;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\review\models\Feedback */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
      <?php echo strtoupper(Yii::$app->controller->action->id); ?>
 </header>
<div class="card-body">

    <?php
    $form = TActiveForm::begin([
        'id' => 'feedback-form'
    ]);
    ?>
    <div class="row">
		<div class="col-md-12">
    <?php  echo $form->errorSummary($model);?>
    </div>
	</div>
	<div class="row">
		<div class="col-lg-3">
    		 <?php echo $form->field($model,'goal_id')->dropDownList($model->getGoalOptions(),['prompt' => '','disabled' => 'disabled'])->label('Review Goal') ?>
    	</div>
		<div class="col-lg-3">
    		 <?php echo $form->field($model,'manager_id')->dropDownList($model->goal->getManagerOptions(),['prompt' => '','disabled' => 'disabled'])->label('Manager') ?>
    	</div>
		<div class="col-lg-3">
    		<?php echo $form->field($model,'department_id')->dropDownList($model->getDepartmentOptions(),['prompt' => '','disabled' => 'disabled'])->label('Department') ?>
    	</div>
		<div class="col-lg-3">
    		  <?php if(User::isAdmin()){?>     <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions(), ['prompt' => '']) ?>
    		  <?php }?>	
    	</div>
	</div>
	<div class="row mt-4">

		<div class="col-md-8">
        
  <?php echo  $form->field($model, 'comment')->textarea(['rows' => 6]);  ?>
                      
                     
  <?php echo $form->field($model,'others')->textarea(['rows' => 6]);  ?>
         
  <?php echo $form->field($model,'training_required')->textarea(['rows' => 6]);  ?>
    

    </div>

		<div class="col-md-4">
				
		<?php echo $form->field($model,'performance')->dropDownList($model->getPerformanceOptions(), ['prompt' => '']) ?>
		<?php echo $form->field($model,'workload')->dropDownList($model->getWorkloadOptions(), ['prompt' => '']) ?>
			
	   <?php echo $form->field($model,'skill')->dropDownList($model->getSkillOptions(), ['prompt' => '']) ?>
			
	   <?php echo $form->field($model,'hardwork')->dropDownList($model->getHardWorkOptions(), ['prompt' => '']) ?>
			
	   <?php echo $form->field($model,'communication')->dropDownList($model->getCommunicationOptions(), ['prompt' => '']) ?>
		
      <?php echo $form->field($model,'punctuality')->dropDownList($model->getPunctualityOptions(), ['prompt' => '','disabled' => (User::hasDepartment('HR') && User::hasRankGreaterThan(5000)) ? false : true]) ?>
	  <?php echo $form->field($model,'manegerial_ability')->dropDownList($model->getManegerialAbilityOptions(), ['prompt' => '']) ?>
		
	 <?php echo $form->field($model,'attitude')->dropDownList($model->getAttitudeOptions(), ['prompt' => '']) ?>
			
	</div>


	</div>
	<div class="row">
		<div class="col-lg-12">
		 <?php
$start_date = ($model->created_on) ? date('Y-m-01', strtotime($model->created_on)) : '';
$end_date = ($start_date) ? date('Y-m-d', strtotime('+1 month', strtotime($start_date))) : '';
$searchModel = new UserStatusSearch();
$dataProvider = $searchModel->search(Yii::$app->request->queryParams);
$dataProvider->query->andWhere([
    't.created_by_id' => $model->goal->user->id
]);
if ($start_date && $end_date) {
    $dataProvider->query->andFilterWhere([
        'between',
        'DATE(t.date)',
        $start_date,
        $end_date
    ]);
}
?>
        <?php
        echo $this->render('@app/views/user-status/learn_today', [
            'dataProvider' => $dataProvider,
            'searchModel' => $searchModel
        ]);
        ?>
				</div>


		<div class="form-group col-lg-12  text-right">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'feedback-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
	</div>
    <?php TActiveForm::end(); ?>

</div>
