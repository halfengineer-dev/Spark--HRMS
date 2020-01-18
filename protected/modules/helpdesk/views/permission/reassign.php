<?php
use app\components\TActiveForm;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\helpdesk\models\Ticket */
/* @var $form yii\widgets\ActiveForm */

/* @var $this yii\web\View */
/* @var $searchModel app\modules\helpdesk\models\search\Ticket */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Helpdesk'),
    'url' => [
        '/helpdesk'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Permission'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Index');
;
?>
<div class="wrapper">
<div class="card">
			<div class="ticket-inde">
			<?=  \app\components\PageHeader::widget(['title' => 'Permission']); ?>
			 </div>

		</div>
		<div class="card ">
			<div class="card-body">
				<div class="content-section clearfix">
					<div class="card-body">

    <?php
    $form = TActiveForm::begin([
        // 'layout' => 'horizontal',
        'id' => 'ticket-form',
        'options'=>[
        	'class'=>'row'
        ]
    ]);?>
    <
<div class="col-md-12">
    <?php
	 echo $form->errorSummary($model);
    ?>
</div>

<div class="col-md-6">
<?php echo $form->field($model, 'helpdesk_id')->dropDownList($model->getHelpdeskOptions(),['disabled' => true]) ?>
<?php echo $form->field($model, 'assign_to_id')->dropDownList($model->getAssignToOptions()) ?>

</div>
<div class="form-group col-md-12">
	<?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'ticket-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
						</div>

    <?php TActiveForm::end(); ?>

</div>
				</div>
			</div>

	</div>



