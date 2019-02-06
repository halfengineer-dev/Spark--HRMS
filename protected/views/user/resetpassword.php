<?php
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

// $this->title = 'Change Password';
$this->params['breadcrumbs'][] = $this->title;
?><br>
<br>
<br>
<br>

<section class="login-section">
	<div class="container">
		<div class="card card-container">
			<h3 id="profile-name" class="profile-name-card">Change Password</h3>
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

			
<?php if ($show): ?>			
			<span id="reauth-email" class="reauth-email"></span>
			<p>Please fill out the following fields to change password :</p>
    <?php
    $form = ActiveForm::begin([
        'id' => 'changepassword-form',
        'options' => [
            'class' => 'form-horizontal'
        ]
    ]);
    ?>
	<div class="col-md-12">
         <?=$form->field ( $model, 'password', [ 'inputOptions' => [ 'placeholder' => '' ] ] )->label ()->passwordInput ()?>
           <?=$form->field ( $model, 'confirm_password', [ 'inputOptions' => [ 'placeholder' => '' ] ] )->label ()->passwordInput ()?>
    </div>	
    <?=Html::submitButton ( 'Change password', [ 'class' => 'btn btn-success btn-block' ] )?>
    <?php ActiveForm::end(); ?>
    <?php endif; ?>
</div>
	</div>
</section>