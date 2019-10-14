<?php
?>
<div class="wrapper">

	<div class=" panel ">
		<div class=" panel-body about-body">
		<div class="row">
			<div class="col-sm-12">
			<h3 class="mb-20"><i class="fa fa-user"></i> About</h3></div>
		</div>
		
    <?php echo \app\components\TDetailView::widget([
    	'id'	=> 'user-detail-view',
        'model' => $model,
        'options'=>['class'=>'table table-bordered'],
        'attributes' => [
            'id',
            [
                'attribute' => 'emp_code',
                'label' => 'Employee ID',
                'format'=>'raw',
                'value' => isset($model->profile)?$model->profile->emp_code:"",
            ], 
            'full_name',
            'email:email',
            [
                'attribute' => 'company_id',
                'label' => 'Company',
                'format'=>'raw',
                'value' => isset($model->profile)?$model->profile->getRelatedDataLink('company_id'):"",
            ],
             [
			'attribute' => 'designation_id',
            'label' => 'Current Designation',
			'format'=>'raw',
                 'value' => isset($model->profile)?$model->profile->getRelatedDataLink('designation_id'):"",
			], 
            [
                'attribute' => 'working_in_night_shift',
                'format' => 'boolean',
                'label' => 'Is Night Shift',
                'value' => isset($model->profile)?$model->profile->working_in_night_shift:"",
            ],
            /* [
                'attribute' => 'job_description',
                'format'=>'raw',
                'value' => isset($model->profile)?$model->profile->job_description:"",
            ],  */
            [
			'attribute' => 'gender_type_id',
            'label' => 'Gender',
			'value' => isset($model->profile)?$model->profile->getGenderType():"",
			],
            [
                'attribute' => 'date_of_birth',
                'label' => 'DOB',
                'value' => isset($model->profile)?$model->profile->date_of_birth:"",
            ],
            [
			'attribute' => 'matrial_type_id',
            'label' => 'Marital Status	',
			'value' => isset($model->profile)?$model->profile->getMatrialType():"",
			], 
            [
                'attribute' => 'working_hours',
                 'value' => isset($model->profile)?$model->profile->getWorkingType():"",
            ], 
            [
			'attribute' => 'type_id',
			'value' => isset($model->profile)?$model->profile->getType():"",
			], 

            'last_visit_time:datetime',
            'last_password_change:datetime',
            'created_on:datetime',
             
        ],
    ]) ?>
</div>
</div>
</div>