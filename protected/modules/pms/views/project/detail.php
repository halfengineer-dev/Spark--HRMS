<?php
use app\modules\pms\models\search\SkillProject;

?>

<div class=" panel ">
	<div class=" panel-body ">
	<div class=" row ">
		<div class="col-md-12">
		<div class="clearfix"></div>
		<?php if( $model->description != null || $model->conclusion != null){?>
		
			<div class="col-md-6">
				<p>
					<strong>CONCLUSION : </strong> <?php echo $model->conclusion; ?> </p>
				<hr />
				<?php
				echo $model->description;
				?>
					
			</div>
		<div class="col-md-6">
			
		<?php }else{?>	
		
			<div class="col-md-12">
			
		<?php }?>
			
    <?php 

    echo \app\components\TDetailView::widget([
        'id' => 'project-detail-view',
        'model' => $model,
        'options' => [
            'class'=>"table table-striped table-bordered detail-view"
        ],
        'attributes' => [
             'id',
             'title',
             [
             'attribute' => 'client_id',
             'format' => 'raw',
             'value' => $model->getRelatedDataLink('client_id')
             ],
            [
                'attribute' => 'client_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('client_id')
            ],
            [
                'attribute' => 'type_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('type_id')
            ],
            'planned_start_date:date',
            'planned_end_date:date',
            'actual_start_date:date',
            'actual_end_date:date',
            [
                'attribute' => 'company_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('company_id')
            ],
            [
                'attribute' => 'manager_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('manager_id')
            ],
            /* 'description:html', */
            
           // 'is_public',
            //'is_archived:boolean',
            
            
          
           [
                'attribute' => 'state_id',
                'format' => 'raw',
                'value' => $model->getStateBadge()
            ], 
           
            'progress_id',
          //  'avg_rate',
            //'total_time:datetime',
            'lead_id',
           // 'old_project_id',
          
            [
                'attribute' => 'skills',
                'format' => 'raw',
                'value' => $model->getskills()
            ],
            'created_on:datetime',
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('created_by_id')
            ]
        ]
    ])?>
    </div>
		</div>

	</div>

</div>
</div>

