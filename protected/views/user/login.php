<?php

use app\components\TActiveForm;
use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $form yii\bootstrap\ActiveForm */
/* @var $model \app\models\LoginForm */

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
   <div class="box-header d-flex align-items-center align-content-center">
<div class="container-fluid">
   <div class="row pt-5 pb-5">
      <div class="col-md-10 offset-md-1 col-lg-8 offset-lg-2">
          <div class="row">
              <div class="col-md-12 col-lg-6 col-sm-12 col-xs-12 float-left">
                  <div class="login-bg">
                  
                    <h2> <span class="login-title">Welcome To</span> <br>All-In-One Project Management Information System</h2>
                     <div class="content-bottom">
                        <div class="content-bottom">
                           <h4>
                              <span class="icon-align"> <i class="fa fa-check"
                                 aria-hidden="true"></i></span><span> How to Use </span>
                           </h4>
                           <p class="style">Use your login email and password.</p>
                        </div>
                        <div class="content-bottom">
                           <h4>
                              <span class="icon-align"> <i class="fa fa-unlock-alt" aria-hidden="true"></i>
                              </span><span> Suggestion </span>
                           </h4>
                           <p class="style"><?php  if(defined('ENABLE_LDAP')) {?>Your PC login username and password should work.<?php }?>  Make sure you have caps off. </p>
                        </div>
                        <div class="content-bottom">
                           <h4>
                              <span class="icon-align"> <i class="fa fa-code-fork" aria-hidden="true"></i>
                              </span> <span> Help </span>
                           </h4>
                           <p class="style">If you need any help, please contact support team. <?php  if(defined('ENABLE_LDAP')) {?>  You can try <a href='http://192.168.10.24/help/content/more?id=8&title=promis' target='_blank'>IT Help Page</a> .<?php }?></p>
                        </div>
                     </div>
                  </div>
               </div>
              <div class="col-md-12 col-lg-6 col-sm-12 col-xs-12 float-right">
                <div class="login-box">
                  <h4 id="profile-name" class="profile-name-card">Login</h4>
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
                  <?= $form->field ( $model, 'username', $fieldOptions1 )->label ( false )->textInput ( [ 'placeholder' => defined('ENABLE_LDAP')? 'Domain username':$model->getAttributeLabel ( 'email' ) ] )?>
                  <?= $form->field ( $model, 'password', $fieldOptions2 )->label ( false )->passwordInput ( [ 'placeholder' => defined('ENABLE_LDAP')? 'Domain password': $model->getAttributeLabel ( 'password' ) ] )?>
                  <div class="row">
                     <div class="col-md-6 col-sm-6 col-xs-6">
                        <div id="remember" class="checkbox">
                           <?php echo $form->field($model, 'rememberMe')->checkbox();?>
                        </div>
                     </div>
                     <div class="col-md-6 col-sm-6 col-xs-6 text-right">
                        <a class="forgot-password"
                           href="<?php echo Url::toRoute(['user/recover'])?>">Forgot
                        Password? </a>
                     </div>
                  </div>
                  <?=Html::submitButton ( 'Login', [ 'class' => 'btn btn-block btn-signin','id' => 'login','name' => 'login-button' ] )?>
                  <h4 class="text-center dont-text"></h4>
                  <?php TActiveForm::end()?>
              </div>
               </div>
             
               
            </div>
         
      </div>
   </div>
</div>
</div><!-- /container -->