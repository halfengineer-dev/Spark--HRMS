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
<div class="container">
	<div class="site-changepassword">


		<div class="page-head">
			<h3>
				<strong> change password </strong>
			</h3>


		</div>
		<br>

		<p>Please fill out the following fields to change password :</p>
		<br>
   
    <?php
    
    $form = ActiveForm::begin([
        'id' => 'changepassword-form',
        'options' => [
            'class' => 'form-horizontal'
        ],
        'fieldConfig' => [
            'template' => "{label}\n<div class=\"col-lg-3\">
                        {input}</div>\n<div class=\"col-lg-5\">
                        {error}</div>",
            'labelOptions' => [
                'class' => 'col-lg-2 control-label'
            ]
        ]
    ]);
    ?>
				
				
         <?=$form->field ( $model, 'password', [ 'inputOptions' => [ 'placeholder' => '' ] ] )->passwordInput ()?>
          
      
        
       
        <div class="clearfix">
			<div class="col-lg-offset-3 col-lg-2">
                <?=Html::submitButton ( 'Change password', [ 'class' => 'btn btn-primary' ] )?>
            </div>
		</div>
    <?php ActiveForm::end(); ?>
</div>
</div>