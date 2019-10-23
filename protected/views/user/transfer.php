<?php
use app\base\TPageHeader;
use app\components\TActiveForm;
use yii\helpers\Html;
use app\models\User;
use app\components\Json2Table;
use yii\helpers\VarDumper;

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
    	<?=  TPageHeader::widget(); ?>
    </div>
		</div>
	</div>
	<div class="content-section clearfix panel">
		<header class="panel-heading">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
		<div class="panel-body">
	
 <?php
echo Json2Table::arrayToHtmlTableRecursive($data);
?>
</div>
		<div class="panel-body">
<?php
$form = TActiveForm::begin([
    'layout' => 'horizontal',
    'id' => 'user-form'
]);
?>
<?php echo $form->field($model, 'from_user')->dropDownList(User::getActiveUsers(), ['prompt' => '---SELECT---','disabled'=>'disabled']); ?>								

		
<?php echo $form->field($model, 'assign_to_id')->dropDownList(User::getActiveUsers(), ['prompt' => '---SELECT---']); ?>								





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