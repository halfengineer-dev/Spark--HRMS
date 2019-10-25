<?php

use app\components\useraction\UserAction;
use app\modules\comment\widgets\CommentsWidget;
use yii\helpers\Html;
use app\components\TActiveForm;
/* @var $this yii\web\View */
/* @var $model app\modules\employee\models\Profile */

$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Employees'), 'url' => ['/employee']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Profiles'), 'url' => ['index']];
$this->params['breadcrumbs'][] = (string)$model;
?>

<div class="wrapper">
	<div class=" panel ">
<div class="text-center">
		<h2>Are you sure you want to delete this item? All related data is deleted</h2></div>
		<div
			class="profile-view panel-body">
			<?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>



		</div>
	</div>
	<div class=" panel ">
		<div class=" panel-body ">
    <?php echo \app\components\TDetailView::widget([
    	'id'	=> 'profile-detail-view',
        'model' => $model,
        'options'=>['class'=>'table table-bordered'],
        'attributes' => [
            'id',
            'full_name',
            [
			'attribute' => 'designation_id',
			'format'=>'raw',
			'value' => $model->getRelatedDataLink('designation_id'),
			],
            'job_description:html',
            'joining_date:date',
            'emp_code',
            'profile_image',
            'contact_no',
            'private_email:email',
            'date_of_birth:date',
            [
			'attribute' => 'gender_type_id',
			'value' => $model->getGenderType(),
			],
            [
			'attribute' => 'matrial_type_id',
			'value' => $model->getMatrialType(),
			],
            'notice_period_days',
            'exit_date:date',
            'alternate_contact',
            'time_tracking_required',
            'working_in_night_shift:boolean',
            'working_hours',
            'resume_id',
            [
			'attribute' => 'type_id',
			'value' => $model->getType(),
			],
            /*[
			'attribute' => 'state_id',
			'format'=>'raw',
			'value' => $model->getStateBadge(),],*/
            'created_on:datetime',
            [
			'attribute' => 'company_id',
			'format'=>'raw',
			'value' => $model->getRelatedDataLink('company_id'),
			],
            [
			'attribute' => 'created_by_id',
			'format'=>'raw',
			'value' => $model->getRelatedDataLink('created_by_id'),
			],
        ],
    ]) ?>


<?php  ?>



<?php 
$form = TActiveForm::begin([
					
						'id'	=> 'profile-form',
						]);
						
						
echo $form->errorSummary($model);	
?>

	 <div class="form-group">
		<div
			class="col-md-6 col-md-offset-3 bottom-admin-button btn-space-bottom text-right">
			
        <?= Html::submitButton('Confirm', ['id'=> 'profile-form-submit','class' =>'btn btn-success']) ?>
    </div>
	</div>

    <?php TActiveForm::end(); ?>

		</div>
</div>
 


	<div class=" panel ">
				<div class=" panel-body ">
					<div
						class="profile-panel">

<?php
$this->context->startPanel();
	$this->context->addPanel('Addresses', 'addresses', 'Address',$model /*,null,true*/);
	$this->context->addPanel('Attributes0', 'attributes0', 'Attributes',$model /*,null,true*/);
	$this->context->addPanel('Awards', 'awards', 'Award',$model /*,null,true*/);
	$this->context->addPanel('Banks', 'banks', 'Bank',$model /*,null,true*/);
	$this->context->addPanel('Documents', 'documents', 'Document',$model /*,null,true*/);
	$this->context->addPanel('Educations', 'educations', 'Education',$model /*,null,true*/);
	$this->context->addPanel('Families', 'families', 'Family',$model /*,null,true*/);
	$this->context->addPanel('Fitnesses', 'fitnesses', 'Fitness',$model /*,null,true*/);
	$this->context->addPanel('HealthCards', 'healthCards', 'HealthCard',$model /*,null,true*/);
	$this->context->addPanel('Entities', 'entities', 'Identity',$model /*,null,true*/);
	$this->context->addPanel('References', 'references', 'Reference',$model /*,null,true*/);
	$this->context->addPanel('Relieves', 'relieves', 'Relieve',$model /*,null,true*/);
	$this->context->addPanel('Skills', 'skills', 'Skill',$model /*,null,true*/);
	$this->context->addPanel('Warnings', 'warnings', 'Warning',$model /*,null,true*/);
	$this->context->addPanel('WorkHistories', 'workHistories', 'WorkHistory',$model /*,null,true*/);
	$this->context->addPanel('Feeds', 'feeds', 'Feed',$model /*,null,true*/);

$this->context->endPanel();
?>
				</div>
				</div>
			</div>

	<div class=" panel ">
		<div class=" panel-body ">

<?php echo CommentsWidget::widget(['model'=>$model]); ?>
			</div>
	</div>
</div>
