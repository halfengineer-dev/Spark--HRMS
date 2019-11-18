<?php
use app\components\Json2Table;
use app\components\PageHeader;
use app\components\TActiveForm;
use app\models\User;
use yii\helpers\Html;

// $this->title = 'Change Password';
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Change Password'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = \yii\helpers\Inflector::camel2words(Yii::$app->controller->action->id);
?>

<div class="wrapper">
	<div class="user-create">
		<div class="panel">
			<div class="panel-body">
    	<?=  PageHeader::widget(['title' => 'Transfering Work of '.$user->full_name]); ?>
    </div>
		</div>
	</div>
	<div class="content-section clearfix panel">
		<header class="panel-heading">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
		<div class="panel-body">
	<h4>Pending :</h4>
 <?php
echo Json2Table::arrayToHtmlTableRecursive($data);
?>
</div>
		<div class="panel-body">
<?php
$form = TActiveForm::begin([
    // 'layout' => 'horizontal',
    'id' => 'user-form'
]);
?>
<div class="col-md-6">
<?php echo $form->field($model, 'from_user')->dropDownList(User::getActiveUsers(), ['prompt' => '---SELECT---','disabled'=>'disabled']); ?>								
</div>
			<div class="col-md-6">		
<?php echo $form->field($model, 'assign_to_id')->dropDownList(User::getActiveUsers(), ['prompt' => '---SELECT---']); ?>								
</div>




			<div class="form-group">
				<div
					class="col-md-6 col-md-offset-3 bottom-admin-button btn-space-bottom text-right">
        <?= Html::submitButton(Yii::t('app', 'Save'), ['id'=> 'profile-form-submit','class' => 'btn btn-success']) ?>
    </div>
			</div>

    <?php TActiveForm::end(); ?>

</div>
	</div>
</div>