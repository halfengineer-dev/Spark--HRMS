<?php
?>

<div class=" panel ">
	<div class=" panel-body ">
	<div class=" row ">
		<div class="col-md-12">
		<div class="clearfix"></div>
		<?php if( $model->description != null ){?>
		
			<div class="col-md-6">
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
            'class' => 'table table-bordered'
        ],
        'attributes' => [
             'id',
             'title',
            /* 'description:html', */
            [
                'attribute' => 'client_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('client_id')
            ],
            'is_public',
            'is_archived:boolean',
            'planned_start_date:date',
            'planned_end_date:date',
            'actual_start_date:date',
            'actual_end_date:date',
            'conclusion:html',
            [
                'attribute' => 'type_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('type_id')
            ],
           [
                'attribute' => 'state_id',
                'format' => 'raw',
                'value' => $model->getStateBadge()
            ], 
            [
                'attribute' => 'company_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('company_id')
            ],
            'progress_id',
          //  'avg_rate',
            //'total_time:datetime',
            'lead_id',
           // 'old_project_id',
            [
                'attribute' => 'manager_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('manager_id')
            ],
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

