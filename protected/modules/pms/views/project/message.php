<?php
use app\components\TActiveForm;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\pms\models\Project */

/* $this->title = Yii::t('app', 'Add'); */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Projects'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Add');
?>

<div class="wrapper">
	<div class="card">
		<div class="project-create">
			<?=  \app\components\PageHeader::widget(['title' =>'Send Message to Project Team ']); ?>
		</div>

	</div>

	<div class="content-section clearfix card">

		<div class="card-body">

    <?php
    $form = TActiveForm::begin([
       'id' => 'project-form',
       'options'=>[
       	'class'=>'row'
       ]
    ]);
?>
<div class="col-md-12">
<?php
    echo $form->errorSummary($model);
    ?></div>
<div class="col-md-12">

	
		 <?php echo $form->field($model, 'title')->textInput(['maxlength' => 128])->label("Subject") ?>
	 	 <?php echo  $form->field($model, 'description')->widget ( app\components\TRichTextEditor::className (), [ 'options' => [ 'rows' => 6 ],'preset' => 'basic' ] )->label("Message") ?>
 		
      
	</div>
			<div class="form-group">
				<div
					class="col-md-12  bottom-admin-button btn-space-bottom text-right">
        <?= Html::submitButton(Yii::t('app', 'Save') , ['id'=> 'project-form-submit','class' =>  'btn btn-success']) ?>
    </div>
			</div>

    <?php TActiveForm::end(); ?>

</div>
	</div>
</div>


