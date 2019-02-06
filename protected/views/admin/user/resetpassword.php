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
<section class="login-section">

	<div class="container">
		<div class="card card-container">
			<h3 id="profile-name" class="profile-name-card">Change Password</h3>
<span id="reauth-email" class="reauth-email"></span>
		<p>Please fill out the following fields to change password :</p>
	
   
    <?php
    
    $form = ActiveForm::begin([
        'id' => 'changepassword-form',
        'options' => [
            'class' => 'form-horizontal',
        ]
       
      
    ]);
    ?>
				
			<div class="col-md-12">
         <?=$form->field ( $model, 'password', [ 'inputOptions' => [ 'placeholder' => $model->getAttributeLabel ( 'password' )] ] )->passwordInput ()->label ( false )?>
          
      </div>	
        
       
      
                <?=Html::submitButton ( 'Change password', [ 'class' => 'btn btn-success btn-block' ] )?>
       
    <?php ActiveForm::end(); ?>
</div>
</div>
</section>