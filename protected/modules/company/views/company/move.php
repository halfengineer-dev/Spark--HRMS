<?php

use yii\helpers\Html;
use app\components\TActiveForm;
use app\models\User;
use yii\helpers\ArrayHelper;

/* @var $this yii\web\View */
/* @var $model app\modules\announcement\models\Post */
/* @var $form yii\widgets\ActiveForm */

$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Companies'), 'url' => ['/company']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Companies'), 'url' => ['index']];
$this->params['breadcrumbs'][] = (string)$model;
?>


<div class="wrapper">
<div class="panel">
<header class="panel-heading">
   <span class="menu-icon"> <i class="fa fa-th-large"></i> </span>   
			  <?php echo "Move Users to : " . $model->title; ?>
                    </header>
                    </div>
<div class="panel-body">

    <?php 
$form = TActiveForm::begin([
					 //'layout' => 'horizontal',
						'id'	=> 'move-form',
						]);
						
						
echo $form->errorSummary($model);	
?>


<div class="col-md-4">

	    <?php echo $form->field($model, 'user_id')->checkboxList(ArrayHelper::map(User::findActive()->all(), 'id', 'full_name')) ?>
		   </div>
	   <div class="form-group">
		<div
			class="col-md-6 col-md-offset-3 bottom-admin-button btn-space-bottom text-right">
        <?= Html::submitButton(Yii::t('app', 'Save'), ['id'=> 'post-form-submit','class' =>  'btn btn-success']) ?>
    </div>
	</div>

    <?php TActiveForm::end(); ?>
</div>
</div>
