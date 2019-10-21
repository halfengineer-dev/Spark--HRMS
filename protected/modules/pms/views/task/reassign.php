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
$this->params['breadcrumbs'][] = Yii::t('app', 'Index');
;
?>
<div class="wrapper">
	<div class="user-index">
		<div class=" panel ">

			<div class="ticket-index">

<?php echo  BasePageHeader::widget(['model'=>$model]); ?>


  </div>

		</div>
		<div class="panel panel-margin">
			<div class="panel-body">
				<div class="content-section clearfix">
					<div class="panel-body">

    <?php
    $form = TActiveForm::begin([
        // 'layout' => 'horizontal',
        'id' => 'ticket-form'
    ]);

    echo $form->errorSummary($model);
    ?>





<div class="col-md-6">
		<?php echo $form->field($model, 'assign_to_id')->dropDownList($model->getAssignToOptions(),['disabled' => 'disabled']) ?>


		<?php echo $form->field($model, 'assign_to_id')->dropDownList($model->getAssignToOptions()) ?>

	</div>


						<div class="form-group">
							<div
								class="col-md-6 col-md-offset-3 bottom-admin-button btn-space-bottom text-right">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'ticket-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
						</div>

    <?php TActiveForm::end(); ?>

</div>
				</div>
			</div>
		</div>
	</div>

</div>

