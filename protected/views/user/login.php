<?php
use app\components\TActiveForm;
use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $form yii\bootstrap\ActiveForm */
/* @var $model \common\models\LoginForm */

// $this->title = 'Sign In';
?>
 <?php

$fieldOptions1 = [
    'options' => [
        'class' => 'form-group has-feedback'
    ],
    
    'inputTemplate' => "{input}<span class='fa fa-envelope form-control-feedback'></span>"

];

$fieldOptions2 = [
    'options' => [
        'class' => 'form-group has-feedback'
    ],
    'inputTemplate' => "{input}<span class='fa fa-lock form-control-feedback'></span>"
];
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
<div class="container">
	<div class=" row login-box ">



		<div class="col-sm-5  col-xs-12  pull-right">


			<p id="profile-name" class="profile-name-card">Login</p>
			<br>
            
             <?php
            
            $form = TActiveForm::begin([
                'id' => 'login-form',
                'enableAjaxValidation' => false,
                'enableClientValidation' => false,
                
                'options' => [
                    'class' => 'form-signin'
                ]
            ]);
            ?>

                <span id="reauth-email" class="reauth-email"></span>
                
                
                     <?= $form->field ( $model, 'username', $fieldOptions1 )->label ( false )->textInput ( [ 'placeholder' => $model->getAttributeLabel ( 'email' ) ] )?>
            <?= $form->field ( $model, 'password', $fieldOptions2 )->label ( false )->passwordInput ( [ 'placeholder' => $model->getAttributeLabel ( 'password' ) ] )?>
           <div class="row">
				<div class="col-md-6">
					<div id="remember" class="checkbox">
                  <?php echo $form->field($model, 'rememberMe')->checkbox();?>
            </div>
				</div>
				<div class="col-md-6">
					<a class="forgot-password"
						href="<?php echo Url::toRoute(['user/recover'])?>">Forgot
						Password? </a>
				</div>
			</div>
                <?=Html::submitButton ( 'Login', [ 'class' => 'btn btn-lg btn-primary btn-block btn-signin','id' => 'login','name' => 'login-button' ] )?>
                            <h4 class="text-center dont-text"></h4>
    
            <?php TActiveForm::end()?></div>


		<div class="col-sm-6 col-sm-offset-1  col-xs-12  pull-left">
			<div class="login-bg signup-bg">
				<div class="content-bottom">
					<div class="content-bottom">
						<h4>
							<span class="icon-align"> <i class="fa fa-check"
								aria-hidden="true"></i></span><span> Fast implementation </span>
						</h4>
						<p class="style">Painless data migration from most platforms</p>
					</div>
					<div class="content-bottom">
						<h4>
							<span class="icon-align"> <i class="fa fa-unlock-alt" aria-hidden="true"></i>
							</span><span> Easy to use </span>
						</h4>
						<p class="style">Minimal training required, even for less savvy
							users</p>
					</div>
					<div class="content-bottom">
						<h4>
							<span class="icon-align"> <i class="fa fa-code-fork" aria-hidden="true"></i>
							</span> <span> Flexible </span>
						</h4>
						<p class="style">Most aspects of jiSchool are configurable to suit
							your needs</p>
					</div>
				</div>
			</div>
		</div>










	</div>






	<!-- /card-container -->
</div>
<!-- /container -->