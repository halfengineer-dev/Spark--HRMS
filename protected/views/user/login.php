<?php
use app\components\TActiveForm;
use yii\helpers\Url;
use yii\helpers\Html;
?>
<link rel="stylesheet" href="<?php echo $this->theme->getUrl('css/login.css')?>">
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
	<div class="container h-100">
		<div class="row flex-lg-row flex-column-reverse main-height">
			<div class="col-lg-6">
				<div class="login-left">
					<div class="inner-content">
						<h2 class="title mb-4">
							<span class="wel-title">Welcome To</span> ProMIS.ONE</h2>
							<div class="vediobox">
							<iframe width="100%" height="100%" src="https://www.youtube.com/embed/yAoLSRbwxL8?si=NyGmGLFETrKA3Kmu" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
						</div>
					</div>
					<div class="image"></div>
				</div>
			</div>
			<div class="col-lg-5 offset-lg-1">
				<div class="login-right">
				<div class="row">
				<div class="col-lg-12 mx-auto">
					<div class="innerdiv p-lg-5 p-md-5 p-sm-5 p-3">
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
							<div class="col-md-12 mb-3">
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
							<div class="col-6">
								<div class="remember-me">
								<?php echo $form->field($model, 'rememberMe')->checkbox();?>
								</div>
							</div>
							<div class="col-6 text-end">
								<div class="forgot-password">
									<a href="<?php echo Url::toRoute(['user/recover'])?>">Forgot Password? </a>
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
			<div class="col-md-12 mt-5">
			<div class="bottom-content row">
			<div class="col-md-4 mb-3">
					<div class="card card-body mb-0 h-100">
							<div class="content-bottom d-flex justify-content-start align-items-center h-100">
								<span class="icon-align"> <i class="fa fa-check"
									aria-hidden="true"></i></span>
								<div class="right-cont">
									<h4>How to Use</h4>
									<p class="style">Use your login email and password.</p>
								</div>
							</div>
					</div>
					</div>
					<div class="col-md-4 mb-3">
					<div class="card card-body mb-0 h-100">
							<div class="content-bottom d-flex justify-content-start align-items-center h-100">
								<span class="icon-align"> <i class="fa fa-unlock-alt"
									aria-hidden="true"></i>
								</span>
								<div class="right-cont">
									<h4>Suggestion</h4>
									<p class="style">Your PC login username and password should
										work. Make sure you have caps off.</p>
								</div>
							</div>
					</div>
					</div>
					<div class="col-md-4 mb-3">
					<div class="card card-body mb-0 h-100">
							<div class="content-bottom d-flex justify-content-start align-items-center h-100">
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
					</div>
					</div>
			</div>
		</div>
	</div>
</div>
