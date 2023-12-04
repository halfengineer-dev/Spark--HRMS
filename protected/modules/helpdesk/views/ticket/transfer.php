<?php
use app\components\TActiveForm;
use app\models\User;
use kartik\time\TimePicker;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\helpdesk\models\Ticket */
/* @var $form yii\widgets\ActiveForm */

/* @var $this yii\web\View */
/* @var $model app\modules\helpdesk\models\Ticket */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Helpdesk'),
    'url' => [
        '/helpdesk'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Tickets'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Add');

?>
<div class="wrapper">
	<div class="card">

		<div class="ticket-create">
	<?=  \app\components\PageHeader::widget(['title' => 'Ticket']); ?>
</div>

	</div>

	<div class="content-section clearfix card">
<header class="card-header">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="card-body">

    <?php
    $form = TActiveForm::begin([
        // 'layout' => 'horizontal',
        'id' => 'ticket-form',
        'options' => [
            'class' => 'row'
        ]
    ]);

    ?>

<div class="col-md-12">
  <?php
echo $form->errorSummary($model);
?>
</div>
	<div class="col-md-3">
	
 <?php echo $form->field($model, 'helpdesk_id')->dropDownList($model->getHelpdeskOptions(), ['prompt' => '']) ?>
	 
	 			</div>
	<div class="form-group col-md-12">
	 <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'ticket-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>


    <?php TActiveForm::end(); ?>

</div>
</div>
