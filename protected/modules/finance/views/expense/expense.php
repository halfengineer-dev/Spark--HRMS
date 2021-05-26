<?php
use app\base\BasePageHeader;
use app\models\File;
use app\modules\comment\widgets\CommentsWidget;
use app\modules\workflow\widgets\UserAction;
use app\components\TActiveForm;
use yii\helpers\Html;
use app\modules\finance\models\Vendor;
/* @var $this yii\web\View */
/* @var $model app\modules\finance\models\Expense */

/* $this->title = $model->label() .' : ' . $model->title; */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Expenses'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>
<div class="wrapper">
	<div class="card">
		<div class="expense-view">
         <?php echo BasePageHeader::widget(['title'=> 'Vendors']); ?>
      </div>
	</div>
	<div class="card">
		<div class="card-body">

			<div class="transaction">

    <?php $form = TActiveForm::begin(); ?>
      <div class="col-md-6 offset-md-3">
    <?php
    echo $form->field($model, 'id')->label('Vendors')->dropDownList(Vendor::listData(Vendor::findActive()->all()))?>
    </div>
        <div class="form-group text-center">
            <?= Html::submitButton('Submit', ['class' => 'btn btn-primary']) ?>
        </div>
    <?php TActiveForm::end(); ?>

			</div>
			<!-- transaction -->
		</div>
	</div>

    <?php
    echo UserAction::widget([
        'model' => $model,
        'attribute' => 'state_id',
        'states' => $model->getStateOptions()
    ]);
    ?>
   <div class="card">
		<div class="card-body">
			<div class="expense-panel">
            <?php
            $this->context->startPanel();
            $this->context->addPanel('Feeds', 'feeds', 'Feed', $model /* ,null,true */);
            $this->context->endPanel();
            ?>
         </div>
		</div>
	</div>
         <?php echo CommentsWidget::widget(['model'=>$model]); ?>
      
</div>