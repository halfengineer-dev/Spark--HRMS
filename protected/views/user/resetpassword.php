<?php
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

// $this->title = 'Change Password';
$this->params['breadcrumbs'][] = $this->title;
?><br>
<br>
<br>
<br>
<?php if (Yii::$app->session->hasFlash('success')): ?>
<div class="alert alert-success">
    <?php echo Yii::$app->session->getFlash('success')?>
</div>
<?php endif; ?>
<?php if (Yii::$app->session->hasFlash('error')): ?>
<div class="alert alert-danger">
    <?php echo Yii::$app->session->getFlash('error')?>
</div>
<?php endif; ?>
<div class="container">
	<div class=" row justify-content-center">
	<div class="col-md-12">
    	<div class="login-box">
        	<h3> Change Password </h3>
        	<p>Please fill out the following fields to change password :</p>
         	 <?php
            
            $form = ActiveForm::begin([
                'id' => 'changepassword-form'
            ]);
            ?>
        	 <?=$form->field ($model, 'password', [ 'inputOptions' => [ 'placeholder' => '' ] ] )->passwordInput ()?>
        	  <div class="text-center">
                  <?=Html::submitButton ( 'Change password', [ 'class' => 'btn btn-theme' ] )?>
              </div>
        	 <?php ActiveForm::end(); ?>
    	</div>
	</div>
</div>
</div>