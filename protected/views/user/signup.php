 <?php
use app\components\TActiveForm;
use app\modules\social\components\TAuthChoice;
use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $form yii\bootstrap\ActiveForm */
/* @var $model \frontend\models\SignupForm */

// $this->title = 'Signup';
?>
<div class="container">
	<div class="card card-container">

		<h3 id="profile-name" class="profile-name-card">Sign Up</h3>
		
            	<?php
            
            $form = TActiveForm::begin([
                'id' => 'form-signup',
                
                'options' => [
                    
                    'class' => 'form-signin'
                
                ]
            ]);
            ?>
                <span id="reauth-email" class="reauth-email"></span>


<?=$form->field ( $model, 'full_name', [ 'template' => '{input}{error}' ] )->textInput ( [ 'maxlength' => true,'placeholder' => 'Full Name' ] )->label ( false )?>
<?=$form->field ( $model, 'email', [ 'template' => '{input}{error}' ] )->textInput ( [ 'maxlength' => true,'placeholder' => 'Email' ] )->label ( false )?>
<?=$form->field ( $model, 'password', [ 'template' => '{input}{error}' ] )->passwordInput ( [ 'maxlength' => true,'placeholder' => 'Password' ] )->label ( false )?>
<?=$form->field ( $model, 'confirm_password', [ 'template' => '{input}{error}' ] )->passwordInput ( [ 'maxlength' => true,'placeholder' => 'Confirm Password' ] )->label ( false )?>
<div class="form-group text-center">
                  <?= Html::submitButton('Accept terms and create an account', ['class' => 'btn btn-success btn-block', 'name' => 'signup-button'])?>
               </div>
               <div class="registration-view text-center">
						<a class="" href="<?php echo Url::toRoute(['/site/terms']);?>">Terms
							& Conditions</a>
					</div>
		<!-- /form -->
            	<?php TActiveForm::end(); ?>
            	<?//= TAuthChoice::widget() ?>
        </div>
	<!-- /card-container -->
</div>
<!-- /container -->