<?php
use app\components\TActiveForm;
use yii\helpers\Url;
use yii\helpers\Html;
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
<div class="login_wrapper">
	<div class="container-fluid h-100 px-0">
		<div class="row flex-lg-row flex-column-reverse main-height">
			<div class="col-lg-8">
				<div class="login-left px-md-4">

					<div class="inner-content">
						<h2 class="title mb-4">
							<span class="wel-title">Welcome To</span> <br>All-In-One Project
							Management Information System
						</h2>
						<div class="bottom-content">
							<div class="content-bottom">
								<span class="icon-align"> <i class="fa fa-check"
									aria-hidden="true"></i></span>
								<div class="right-cont">
									<h4>How to Use</h4>
									<p class="style">Use your login email and password.</p>
								</div>
							</div>
							<div class="content-bottom">
								<span class="icon-align"> <i class="fa fa-unlock-alt"
									aria-hidden="true"></i>
								</span>
								<div class="right-cont">
									<h4>Suggestion</h4>
									<p class="style">Your PC login username and password should
										work. Make sure you have caps off.</p>
								</div>
							</div>
							<div class="content-bottom">
								<span class="icon-align"> <i class="fa fa-code-fork"
									aria-hidden="true"></i>
								</span>
								<div class="right-cont">
									<h4>Help</h4>
									<p class="style">
										If you need any help, please contact support team. You can try
										<a href="" target="_blank">IT Help Page</a> .
									</p>
								</div>
							</div>
						</div>
						<hr class="mt-4 mb-4">
						<ul class="login_left">

							<li><a
								href="<?php

        echo Url::toRoute([
            '/terms'
        ])?>"> Terms of services</a></li>
							<li><a
								href="<?php

        echo Url::toRoute([
            '/about'
        ])?>"> About Us</a></li>
							<li><a
								href="<?php

        echo Url::toRoute([
            '/privacy'
        ])?>"> Privacy Policy</a></li>
						</ul>
						<ul class="social_left text-center">
							<li><a href="<?=Yii::$app->params['twitter']?>" target="_blank"><i
									class="fa fa-twitter"></i></a></li>
							<li><a href="<?=Yii::$app->params['facebook']?>" target="_blank"><i
									class="fa fa-facebook"></i></a></li>
							<li><a href="<?=Yii::$app->params['youtube']?>" target="_blank"><i
									class="fa fa-youtube"></i></a></li>
						</ul>
					</div>
					<div class="image"></div>
				</div>
			</div>
			<div class="col-lg-4">
				<div class="login-right">
				<div class="row">
				<div class="col-lg-9 mx-auto">
					<h1 class="title">Login to ProMIS.ONE</h1>
					 <?php
						$form = TActiveForm::begin([
							'id' => 'login-form',
							'enableAjaxValidation' => false,
							'enableClientValidation' => false,

							'options' => [
								'class' => 'login-form mt-4'
							]
						]);
						?>


						<div class="row">
							<div class="col-md-12">
								<div class="form-group">
									<div class="position-relative">
									<?= $form->field ( $model, 'username', $fieldOptions1 )->textInput ( [ 'placeholder' => defined('ENABLE_LDAP')? 'Domain username':$model->getAttributeLabel ( 'email' ) ] )?>
									</div>
								</div>
								
								<div class="form-group">
									<div class="position-relative">
										<?= $form->field ( $model, 'password', $fieldOptions2 )->passwordInput ( [ 'placeholder' => defined('ENABLE_LDAP')? 'Domain password': $model->getAttributeLabel ( 'password' ) ] )?>
									</div>
								</div>
							</div>
							<div class="col-md-6">
								<div class="remember-me">
								<?php echo $form->field($model, 'rememberMe')->checkbox();?>
								</div>
							</div>
							<div class="col-md-6">
								<div class="forgot-password float-none float-md-right">

									<a class="forgot-password"
										href="<?php echo Url::toRoute(['user/recover'])?>">Forgot Password? </a>
								</div>
							</div>
							<div class="col-md-12">
							<?=Html::submitButton ( 'Login', [ 'class' => 'btn btn-block btn-yellow','id' => 'login','name' => 'login-button' ] )?>
								
							</div>
						</div>
					    <?php TActiveForm::end()?>
					</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
