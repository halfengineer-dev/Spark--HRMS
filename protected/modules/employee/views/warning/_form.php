<?php
use app\components\TActiveForm;
use app\models\User;
use yii\helpers\Html;
use yii\helpers\Url;
use app\modules\employee\models\search\Template;
use app\components\grid\TGridView;

/* @var $this yii\web\View */
/* @var $model app\modules\employee\models\Warning */
/* @var $form yii\widgets\ActiveForm */
?>
<header class="card-header">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
<div class="card-body">

    <?php
    $form = TActiveForm::begin([
        // 'layout' => 'horizontal',
        'id' => 'warning-form',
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

	<div class="col-md-8">
 <?php echo $form->field($model, 'employee_id')->dropDownList($model->getEmployeeOptions(), ['prompt' => '', 'disabled' => true]) ?>
      <?php echo $form->field($model, 'type_id')->dropDownList($model->getTypeOptions(),['disabled' => true]) ?>
 
<?php //echo $form->field($model, 'title')->textInput(['maxlength' => 256]) ?>
 <?php echo  $form->field($model, 'content')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'content')->textarea(['rows' => 6]); ?>
</div>
	<div class="col-md-4">
     
		 <?php

echo $form->field($model, 'end_date')->widget(yii\jui\DatePicker::class, [
    // 'dateFormat' => 'php:Y-m-d',
    'options' => [
        'class' => 'form-control'
    ],
    'clientOptions' => [
        'minDate' => date('Y-m-d'),
        'maxDate' => date('Y-m-d', strtotime('+328 days')),
        'changeMonth' => true,
        'changeYear' => true
    ],
    'options' => [
        'readonly' => 'readonly'
    ]
])?>
		 <?php //echo $form->field($model, 'employee_id')->dropDownList($model->getEmployeeOptions(), ['prompt' => '']) ?>
     	 		
<?php if(User::isAdmin()){?>
	 <?php echo $form->field($model, 'state_id')->dropDownList($model->getStateOptions()) ?>
	 <?php }?>	
	 
		<h2>Templates</h2><?php

echo Html::a("+Add", Url::toRoute([
    'template/add'
]), [
    'class' => 'btn btn-primary'
]);
$searchModel = new Template();
$dataProvider = $searchModel->search(Yii::$app->request->queryParams);
$dataProvider->query->andWhere([
    'r.type_id' => 5
]);

$uId = ($model->isNewRecord) ? $model->employee_id : $model->id;
echo TGridView::widget([
    'dataProvider' => $dataProvider,
    'filterModel' => $searchModel,
    'showToolbar' => false,
    'enableRowClick' => false,
    'columns' => [
        // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],

        // 'id',
        'title',
        [
            'attribute' => 'created_by_id',
            'format' => 'raw',
            'value' => function ($data) {
                return $data->getRelatedDataLink('created_by_id');
            }
        ],
        [

            'class' => 'yii\grid\ActionColumn',
            'header' => 'Actions',
            'headerOptions' => [
                'style' => 'color:#337ab7'
            ],
            'template' => '{view}',
            'buttons' => [
                'view' => function ($url, $model) {
                    return Html::a('<span class="fa fa-edit"></span>', $url, [
                        'title' => Yii::t('app', 'view'),
                        'class' => 'btn btn-info  p-1'
                    ]);
                }
            ],
            'urlCreator' => function ($action, $model, $key, $index) use ($uId) {
                if ($action === 'view') {
                    $url = Url::toRoute([
                        '/' . $this->context->route,
                        'id' => $uId,
                        't' => $model->id
                    ]);
                    return $url;
                }
            }
        ]
    ]
]);
?>
	</div>
		 <?php /*echo  $form->field($model, 'remark')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] ); //$form->field($model, 'remark')->textarea(['rows' => 6]); */ ?>
	 		
<div class="form-group col-md-12 text-right">
	 <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'warning-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
<?php TActiveForm::end(); ?>

</div>
