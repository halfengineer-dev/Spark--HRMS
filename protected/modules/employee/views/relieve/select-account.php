<?php
use app\components\TActiveForm;
use yii\helpers\Html;
use app\modules\employee\models\Relieve;
use app\modules\employee\models\Template;

/* @var $this yii\web\View */

$this->params['breadcrumbs'][] = [
    'label' => $model,
    'url' => [
        'view',
        'id' => $model->id
    ]
];

$this->params['breadcrumbs'][] = Yii::t('app', 'Send');
?>
<div class="wrapper">
	<div class="card">
		<div class="interview-update">
	<?=  \app\components\PageHeader::widget(['model' => $model]); ?>
	</div>
	</div>


	<div class="content-section clearfix card">
		<header class="card-header">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
		<div class="card-body">

    <?php
    $form = TActiveForm::begin([
        'id' => 'exit-form',
        'options' => [
            'class' => 'row'
        ]
    ]);
    ?>
    <div class="col-md-6 offset-md-3">
        <?php echo $form->field($reply, 'emailAccount')->dropDownList($reply->getEmailList()) ?>
        
        <?php echo $form->field($reply, 'template_id')->dropDownList(Template::getTypeOptions(),['prompt' => ''])->label('Template Type')?>
 <div class="form-group text-center">
         <?= Html::submitButton(Yii::t('app', 'Next') , ['id'=> 'interview-form-submit', 'btn btn-success' ]) ?>
    </div>
			</div>
 
		

    <?php TActiveForm::end(); ?>

</div>
	</div>
</div>