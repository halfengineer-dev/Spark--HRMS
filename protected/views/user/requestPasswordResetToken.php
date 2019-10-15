<?php
use yii\bootstrap\ActiveForm;
use yii\helpers\Html;
/* @var $this yii\web\View */
/* @var $form yii\bootstrap\ActiveForm */
/* @var $model \app\models\PasswordResetRequestForm */

// $this->title = 'Request password reset';
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Request passwordReset'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = \yii\helpers\Inflector::camel2words(Yii::$app->controller->action->id);
?>
<div class="box-header with-border">
    <?php if (Yii::$app->session->hasFlash('success')): ?>
<div class="alert alert-success">
    <?php echo Yii::$app->session->getFlash('success') ?>
</div>
<?php endif; ?>
<?php if (Yii::$app->session->hasFlash('error')): ?>
<div class="alert alert-danger">
    <?php echo Yii::$app->session->getFlash('error') ?>
</div>
<?php endif; ?>

<div class="container-fluid">
		<div class="row">
            <div class="col-sm-6 col-md-4 col-md-offset-4 col-sm-offset-3 py-100">
                <div class="login-box">
                    <div class="row">
                        <div class="col-sm-12 text-center">
                            <h4 id="profile-name" class="profile-name-card">Reset Password</h4>
                            <br>
                            <p>Please fill out your email. A link to reset password will be sent
                                there.</p>
                        <?php $form = ActiveForm::begin(['id' => 'request-password-reset-form']); ?>
                            <?= $form->field($model, 'email') ?>
                            <div class="form-group">
                                <?= Html::submitButton('Send', ['name'=>'send-button','class' => 'btn btn-primary btn-block btn-signin']) ?>
                </div>
            </div>

                    </div>
                </div>
            </div>
					</div>
	</div>
</div>
<?php ActiveForm::end(); ?>

	