<?php
use app\models\User;

?>

<div class="card">
	<div class="card-body">

		<div class="row">
		<?php if( $model->description != null || $model->conclusion != null){?>
		
			<div class="col-md-6">
                <div class="card-header">
                    <h4>Conclusion</h4>
                </div>
                <div class="card-body">
                    <?php echo $model->conclusion; ?>
                </div>
				
				<hr />
                <div class="card-header"><h4>Description</h4></div>
                <div class="card-body">
                    <?php echo $model->description; ?> 
                </div>
				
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
                'class' => "table table-striped table-bordered detail-view"
            ],
            'attributes' => [
                'id',
                // 'title',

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
                [
                    'attribute' => 'client_id',
                    'format' => 'raw',
                    'value' => $model->getRelatedDataLink('client_id', true),
                    'visible' => User::hasRole("Manager")
                ],
            
            /* 'description:html', */
            
            'is_public',
                [
                    'attribute' => 'git_enabled',
                    'format' => 'raw',
                    'value' => (isset($model->git_enabled) && $model->git_enabled == 1) ? 'True' : 'False'
                ],
                [
                    'attribute' => 'time_tracker_required',
                    'format' => 'raw',
                    'value' => (isset($model->time_tracker_required) && $model->time_tracker_required == 1) ? 'True' : 'False'
                ],
                // 'is_archived:boolean',

                /*
                 * [
                 * 'attribute' => 'state_id',
                 * 'format' => 'raw',
                 * 'value' => $model->getStateBadge()
                 * ],
                 */

                // 'progress_id',
                // 'avg_rate',
                // 'total_time:datetime',
                // 'lead_id',
                // 'old_project_id',

                'created_on:datetime',
                [
                    'attribute' => 'created_by_id',
                    'format' => 'raw',
                    'value' => $model->getRelatedDataLink('created_by_id')
                ],
                [
                    'attribute' => 'skills',
                    'format' => 'raw',
                    'value' => $model->getskills()
                ]
            ]
        ])?>

			</div>
		</div>
	</div>
	<br>
</div>
