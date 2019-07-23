<?php
use app\base\TPageHeader;
use app\components\TActiveForm;
use yii\helpers\Html;
use app\models\User;

// $this->title = 'Change Password';
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Change Password'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = \yii\helpers\Inflector::camel2words(Yii::$app->controller->action->id);
?>
<div class="user-create">
	<div class="panel">
    	<?=  TPageHeader::widget(); ?>
    </div>
</div>
<div class="wrapper">
	<div class="content-section clearfix panel">
		<header class="panel-heading">
                            <?php echo strtoupper(Yii::$app->controller->action->id); ?>
                        </header>
		<div class="panel-body">

    <?php
    $form = TActiveForm::begin([
        'layout' => 'horizontal',
        'id' => 'user-form'
    ]);
    ?>
	
<div class="col-md-6">
				<div class="row">
					<div class="col-md-6">
							<?php echo $form->field($model, 'project')->checkbox(); ?>
							</div>
					<div class="col-md-6">
								 <?php echo isset( $project_count ) ? $project_count : 0;?>
							</div>
				</div>
				<div class="row">
					<div class="col-md-6">
						<?php echo $form->field($model, 'task')->checkbox(); ?>
							</div>
					<div class="col-md-6">
								 <?php echo isset( $task_count ) ? $task_count : 0;?>
							</div>
				</div>
				<div class="row">
					<div class="col-md-6">
							<?php echo $form->field($model, 'ticket')->checkbox(); ?>
							</div>
					<div class="col-md-6">
								 <?php echo isset( $testrequest_count ) ? $testrequest_count : 0;?>
							</div>
				</div>
				<div class="row">
					<div class="col-md-6">
							<?php echo $form->field($model, 'testrequest')->checkbox(); ?>
							</div>
					<div class="col-md-6">
								 <?php echo isset( $ticket_count ) ? $ticket_count : 0;?>
		
		</div>
				</div>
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