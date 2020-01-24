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
<div class="card">
<header class="card-header">
   <span class="menu-icon"> <i class="fa fa-th-large"></i> </span>   
			  <?php echo "Move Users to : " . $model->title; ?>
                    </header>
                    </div>
                    <div class="card">
<div class="card-body">

    <?php 
$form = TActiveForm::begin([
					 	'options'=>[
					 		'class'=>'row'
					 	],
						'id'	=> 'move-form',
						]);?>
						<div class="col-md-12">
						<?php echo $form->errorSummary($model);	?>
					</div>


<div class="col-md-4">

	    <?php echo $form->field($model, 'user_id')->checkboxList(User::getActiveUsers()) ?>
		   </div>
<div class="col-md-12 mt-2 text-right">
        <?= Html::submitButton(Yii::t('app', 'Save'), ['id'=> 'post-form-submit','class' =>  'btn btn-success']) ?>
    </div>
	

    <?php TActiveForm::end(); ?>
</div>
</div>
</div>
