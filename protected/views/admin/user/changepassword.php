<?php
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

// $this->title = 'Change Password';
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Change Password'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = \yii\helpers\Inflector::camel2words(Yii::$app->controller->action->id);
?>

<div class="wrapper">
	<div class="panel panel-info">
		<div class="panel-heading"> Please fill out the following fields to
			change password </div>
			
			<div class="panel-body">
		<div class="col-md-6 col-md-offset-3">

			<div class="site-changepassword">

				<br />

	
  
    <?php
    
    $form = ActiveForm::begin([
        'id' => 'changepassword-form',
        'enableAjaxValidation' => true,
       /*  'options' => [
            'class' => 'form-horizontal'
        ], */
        'fieldConfig' => [
            'template' => "{label}\n<div class=\"col-lg-7\">
                        {input}</div>\n<div class=\"col-md-6 col-md-offset-4\">
                        {error}</div>",
            'labelOptions' => [
                'class' => 'col-lg-12 control-label'
            ]
        ]
    
    ]);
    // 'action'=>['api/user/change-password'],
    
    ?>
        
     <?php //echo$form->field ( $model, 'oldPassword', [ 'inputOptions' => [ 'placeholder' => '','value' => '' ] ] )->label ()->passwordInput ()?>
            
            <?=$form->field ( $model, 'newPassword', [ 'inputOptions' => [ 'placeholder' => '','value' => '' ] ] )->label ()->passwordInput ()?>
         
       
        <?=$form->field ( $model, 'confirm_password', [ 'inputOptions' => [ 'placeholder' => '' ] ] )->label ()->passwordInput ()?>
       
        <div class="form-group">
					<div class="col-md-6 col-md-offset-2">
					      <?=Html::submitButton ( 'Change password', [ 'class' => 'btn btn-success tickt-btn','name' => 'changepassword-button' ] )?>
                
            </div>
				</div>
    <?php ActiveForm::end(); ?>
    <div class="gap-20"></div>
			</div>

		</div>
	</div>
</div>
</div>