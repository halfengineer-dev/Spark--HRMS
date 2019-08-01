<?php
use app\modules\pms\models\search\SkillProject;
use app\models\User;
use app\base\TBaseDashBox;
use yii\helpers\Url;
use yii\jui\ProgressBar;

?>

<div class=" panel ">
	<div class=" panel-body ">

		<div class=" row ">
				<div class="clearfix"></div>
		<?php if( $model->description != null || $model->conclusion != null){?>
		
			<div class="col-md-6">
					<p>
						<strong>CONCLUSION : </strong> <?php echo $model->conclusion; ?> </p>
					<hr />
				<p> <strong>DESCRIPTION : </strong> <?php echo $model->description; ?> </p>
					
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
            'title',
           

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
                'value' => $model->getRelatedDataLink('client_id'),
                'visible' => User::hasRole("Manager")
            ],
            
            /* 'description:html', */
            
            'is_public',
            //'is_archived:boolean',
            
            
          
         /*   [
                'attribute' => 'state_id',
                'format' => 'raw',
                'value' => $model->getStateBadge()
            ], */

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
            ],
        ]
    ])?>
  
				</div>

			</div>

		</div>
		</div>
		
		<div class="row mr0">
		<div class="col-md-12">
		<div class="panel">
			<div class="panel-body panel-default">
			
		
		<?php

echo TBaseDashBox::widget([
    'items' => [
        [
            'url' => $model->getUrl('tasks'),
            'data' => $model->getTotalTasks(),
            'header' => 'Total Tasks'
        ],
        [
            'url' => $model->getUrl('tasks'),
            'data' => $model->getPendingTasks(),
            'header' => 'Pending Tasks'
        ],
        [
            'url' => Url::toRoute([
                '/pms/timer/index'
            ]),

            'data' => $model->getTotalTime(),
            'header' => 'Total Hours'
        ],
        [
            'url' => Url::toRoute([
                '/pms/milestone/index'
            ]),

            'data' => $model->getMilestonesTotal(),
            'header' => 'Total'
        ],
        [
            'url' => Url::toRoute([
                '/pms/invoice/index'
            ]),

            'data' => $model->getPaidInvoices(),
            'header' => 'Paid'
        ],
        [
            'url' => Url::toRoute([
                '/pms/invoice/index'
            ]),

            'data' => $model->getInvoicesTotalExpected(),
            'header' => 'Expected'
        ]
    ]
]);
?>
		
	
	<div class="row mr0">
				<div class="col-md-4">
					<label>Progress (<?php echo $model->progress_id; ?>)</label>
                	 <?php
                echo ProgressBar::widget([
                    'clientOptions' => [
                        'value' => $model->progress_id + 1
                    ]
                ]);
                ?>
    			</div>
			
				<div class="col-md-4">
					<label>Performance (<?php echo $model->progress_id; ?>)</label>
					<div class="w3-light-grey">
                	 <?php

                echo ProgressBar::widget([
                    'clientOptions' => [
                        'value' => $model->progress_id + 1
                    ],
                    'options' => [
                        'class' => 'w3-blue'
                    ]
                ]);
                ?>
    			</div>
    			</div>
			</div>
			
		
	</div>
	</div>
	
	</div>
</div>
<br>
