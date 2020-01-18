<?php
use app\base\BasePageHeader;
use app\components\TActiveForm;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\Task */
/* @var $form yii\widgets\ActiveForm */

/* @var $this yii\web\View */
/* @var $searchModel app\modules\pms\models\search\Task */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'pms'),
    'url' => [
        '/pms'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Task'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Reassign');
;
?>
<div class="wrapper">
        <div class="card">

			<div class="task-index">

<?php echo  BasePageHeader::widget(['model'=>$model]); ?>


  </div>

		</div>
		<div class="card ">
			<div class="content-section clearfix">
					<div class="card-body">

    <?php
    $form = TActiveForm::begin([
        // 'layout' => 'horizontal',
        'id' => 'ticket-form',
        'options'=>[
            'class'=>'row'
        ]
    ]);

   // echo $form->errorSummary($model);
    ?>

    <div class="col-md-6 offset-md-3">
        <?php echo $form->field($model, 'assign_to_id')->dropDownList($model->getAssignToOptions(),['disabled' => 'disabled']) ?>
        <?php echo $form->field($model, 'assign_to_id')->dropDownList($model->getAssignToOptions()) ?>
        <div class="form-group text-center">
    <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'ticket-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
 </div>
    </div>

		

	


    <?php TActiveForm::end(); ?>

</div>
</div>
			
</div>
</div>

