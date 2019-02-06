<?php
use app\components\TActiveForm;
use yii\helpers\Html;
use yii\helpers\Url;
use app\modules\social\components\TAuthChoice;

/* @var $this yii\web\View */
/* @var $form yii\bootstrap\ActiveForm */
/* @var $model \common\models\LoginForm */

// $this->title = 'Sign In';
?>
 

<?php

if (Yii::$app->session->hasFlash('success')) :
    ?>
<div class="alert alert-success">
    <?php
    
    echo Yii::$app->session->getFlash('success')?>
</div>

<?php endif;

?>
<section class="login-section">

	<div class="container">
		<div class="card card-container">

			<h3 id="profile-name" class="profile-name-card">Login</h3>
	
            
             <?php
            
            $form = TActiveForm::begin([
                'id' => 'login-form',
                'enableAjaxValidation' => false,
                'enableClientValidation' => false,
                
                'options' => [
                    'class' => 'form-signin'
                ]
            ]);
            
            $form->errorSummary($model);
            ?>

                <span id="reauth-email" class="reauth-email"></span>
                
                
                	 <?= $form->field ( $model, 'username' )->label ( false )->textInput ( [ 'placeholder' => $model->getAttributeLabel ( 'email' ) ] )?>
			<?= $form->field ( $model, 'password' )->label ( false )->passwordInput ( [ 'placeholder' => $model->getAttributeLabel ( 'password' ) ] )?>
                
            
                <div id="remember" class="checkbox">
			
                      <?php echo $form->field($model, 'rememberMe')->checkbox();?>
                    
		</div>
                <?=Html::submitButton ( 'Login', [ 'class' => 'btn btn-success btn-block','id' => 'login','name' => 'login-button' ] )?>
							<h4 class="text-center dont-text"></h4>



			<!-- /form -->
			<a class="forgot-password"
				href="<?php echo Url::toRoute(['user/recover'])?>">Forgot Password?
			</a>
       
            <?php TActiveForm::end()?>
            
          <div class="social-links"><?= TAuthChoice::widget() ?></div>
            
        </div>
		<!-- /card-container -->
	</div>
	<!-- /container -->
</section>