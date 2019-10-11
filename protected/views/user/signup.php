
 <?php
use app\components\TActiveForm;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $form yii\bootstrap\ActiveForm */
/* @var $model \app\models\SignupForm */

// $this->title = 'Signup';
?>

<div class="container-fluid">
   <div class="row pt-50">
    <div class="col-md-10 col-md-offset-1">

      <div class="login-box">
        <div class="row">
            <div class="col-sm-4 col-xs-12 col-md-4 pull-right">
       
            <div class="login-wrapper">
               <h4 id="profile-name" class="profile-name-card"> Sign Up </h4>
               <br>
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
               <?=Html::submitButton ( 'Signup', [ 'class' => 'btn btn-lg btn-primary btn-block btn-signin','name' => 'signup-button' ] )?>
               <!-- /form -->
               <?php TActiveForm::end(); ?>
            </div>
         
      </div>
      <div class="col-sm-6 col-xs-12 col-md-6  pull-left">
         <div class="login-bg signup-bg">
            <div class="content-bottom">
               <div class="content-bottom">
                  <h4>
                     <span class="w-50"><i class="pe-icon pe-7s-network "></i></span> 
                     <span>Artificial Intelligence based Software </span>
                  </h4>
                  <p class="style"> Artificial Intelligence helps HRs to parse Projects of the candidates as per the qualifications and experience required for the vacancy. </p>
               </div>
               <div class="content-bottom">
                  <h4>
                     <span class="w-50"><i class="pe-icon pe-7s-paperclip"></i></span><span> Automatic Attachment Download </span>
                  </h4>
                  <p class="style"> Automatically downloads the attachment of the candidates along with Projects to save time and efforts of the HRs.
                  </p>
               </div>
               <div class="content-bottom">
                  <h4>
                     <span class="w-50"><i class="pe-icon pe-7s-check "></i></span>  
                     <span>Advanced Applicant Tracking </span>
                  </h4>
                  <p class="style">System that keeps track of all the applicants and sorts them for you on the basis of educational qualification, training, interview and many more factors.</p>
               </div>
            </div>
         </div>
      </div>
        </div>
      </div>

     
      
     
   </div>
 </div>
</div>