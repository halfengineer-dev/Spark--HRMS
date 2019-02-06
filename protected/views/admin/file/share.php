<?php
use app\components\TActiveForm;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\File */

/* $this->title = Yii::t('app', 'Add'); */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Files'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Add');
?>

<div class="wrapper">
	<div class="panel">

		<div class="file-create">
	<?=  \app\components\PageHeader::widget(); ?>
</div>

	</div>

<?php if (Yii::$app->session->hasFlash('success')): ?>
   	<div class="box-header with-border">
		<div class="alert alert-info">
		    <?php echo Yii::$app->session->getFlash('success') ?>
		</div>
	</div>
<?php endif; ?>

	<div class="content-section clearfix panel">
		<header class="panel-heading">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
		<div class="panel-body">

    <?php
    $form = TActiveForm::begin([
        'layout' => 'horizontal',
        'id' => 'file-form'
    ]);
    ?>
	<?php echo $form->field($model, 'filedata',['enableAjaxValidation' => false])->fileInput(['multiple' => 'multiple']); ?>
	<div class="form-group">
				<div
					class="col-md-6 col-md-offset-3 bottom-admin-button btn-space-bottom text-right">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Save') : Yii::t('app', 'Update'), ['id'=> 'file-form-submit','class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
			</div>
    <?php TActiveForm::end(); ?>
	</div>
	</div>

	<div class="panel panel-margin">
		<div class="panel-body">
			<div class="content-section clearfix">
				<header class="panel-heading head-border">   <?php echo strtoupper(Yii::$app->controller->action->id); ?> </header>
		<?php echo $this->render('_share', ['dataProvider' => $dataProvider, 'searchModel' => $searchModel]); ?>
			</div>
		</div>
	</div>











</div>














