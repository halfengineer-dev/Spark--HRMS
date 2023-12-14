<?php
use app\base\TPageHeader;
use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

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
	<div class="user-index card">
		<?=  TPageHeader::widget(['title'=>'Change Password']); ?>
	</div>
	<div class="card">
		<header class="card-header"> Please fill out the following fields to
			change password</header>
		<div class="card-body">
			<div class="row">
				<div class="col-md-6 offset-md-3">
					<div class="site-changepassword">
                 <?php

                $form = ActiveForm::begin([
                    'id' => 'changepassword-form',
                    'enableAjaxValidation' => true,
                    'options' => [
                        'class' => 'form-horizontal'
                    ],
                    'fieldConfig' => [
                        'template' => "{label}
                                    {input}
                                    {error}",
                        'labelOptions' => [
                            'class' => 'control-label'
                        ]
                    ]
                ]);
                // 'action'=>['api/user/change-password'],

                ?>
        
             <?php //echo $form->field ( $model, 'oldPassword', [ 'inputOptions' => [ 'placeholder' => '','value' => '' ] ] )->label ()->passwordInput ()?>
            
            <?=$form->field ( $model, 'newPassword', [ 'inputOptions' => [ 'placeholder' => '','value' => '' ] ] )->label ()->passwordInput ()?>
         
        
        <?=$form->field ( $model, 'confirm_password', [ 'inputOptions' => [ 'placeholder' => '' ] ] )->label ()->passwordInput ()?>
       
        <div class="form-group text-center">
                 <?=Html::submitButton ( 'Change password', [ 'class' => 'btn btn-success tickt-btn','name' => 'changepassword-button' ] )?>
       </div>
    <?php ActiveForm::end(); ?>
    
            </div>

				</div>
			</div>
		</div>

	</div>
</div>