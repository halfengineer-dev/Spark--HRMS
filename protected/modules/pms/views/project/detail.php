<?php
use app\components\TDashBox;
use app\models\Feed;
use app\modules\workflow\widgets\UserAction;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ListView;
use yii\widgets\Pjax;
use yii\jui\ProgressBar;
?>
<div class=" panel ">
	<div class=" panel-body ">		   
<?php

echo TDashBox::widget([
    'items' => [
        [
            'url' => $model->getUrl('tasks'),
            
            'data' => $model->getPendingTasks(),
            'header' => 'Tasks'
        ],
        [
            'url' => Url::toRoute([
                '/pms/invoice/index'
            ]),
            
            'data' => $model->getPendingInvoices(),
            'header' => 'Invoice'
        ],
        [
            'url' => Url::toRoute([
                '/pms/invoice/index'
            ]),
            
            'data' => $model->getPendingInvoices(),
            'header' => 'Invoice'
        ]
    ]
]);
?>		</div>
</div>
<div class=" panel ">
	<div class=" panel-body ">
		<div class="col-md-6 admin-comments">
			<div class="activity-table">
				<ul class="list-group">
					<?php
    Pjax::begin([
        'id' => 'feed-list-view-project',
        'enablePushState' => false,
        'enableReplaceState' => false
    ]);
    echo ListView::widget([
        'dataProvider' => Feed::getRecentFeeds($model->id, true),
        'layout' => "{summary}\n\n{items}",
        'itemView' => '//feed/_list'
    ]);
    Pjax::end();
    ?>	
				</ul>
			</div>
			<br /> <span><?=Html::a('Show More ... ', Url::toRoute('/feed/more'), ['class' => 'btn btn-success']);?></span>

		</div>

		<div class="col-md-6">
			<div class=" row ">
    <?php
    
    echo \app\components\TDetailView::widget([
        'id' => 'project-detail-view',
        'model' => $model,
        'options' => [
            'class' => 'table table-bordered'
        ],
        'attributes' => [
            // 'id',
            // 'title',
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
            'actual_start_date:datetime',
            'actual_end_date:datetime',
            'conclusion:html',
            [
                'attribute' => 'type_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('type_id')
            ],
            /* [
                'attribute' => 'state_id',
                'format' => 'raw',
                'value' => $model->getStateBadge()
            ], */
            [
                'attribute' => 'company_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('company_id')
            ],
            'progress_id',
            'avg_rate',
            'total_time:datetime',
            'lead_id',
            'old_project_id',
            [
                'attribute' => 'manager_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('manager_id')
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
			<div class="row">
				<div class="col-md-12">
                	 <?php
                
                        echo $model->description;
                     ?>
    			</div>
    		</div>
    		<div class="row">
				<div class="col-md-12">
				<label>Progress (<?php echo $model->progress_id; ?>)</label>
                	 <?php
                	 echo ProgressBar::widget([
                	     'clientOptions' => [
                	         'value' => $model->progress_id +1
        
                	     ],
                	 ]);
                     ?>
    			</div>
    		</div>
    			<div class="row">
				<div class="col-md-12">
				<label>Performance (<?php echo $model->progress_id; ?>)</label>
                	 <?php
                
                	 echo ProgressBar::widget([
                	     'clientOptions' => [
                	         'value' => $model->progress_id +1
                	     ],
                	 ]);
                     ?>
    			</div>
    		</div>
    		


		</div>
		<div class=" row ">
	
<?php
echo UserAction::widget([
    'model' => $model,
    'attribute' => 'state_id',
    'states' => $model->getStateOptions(),
    'visible' => $model->isOwner()
]);
?> 	
	</div>

	</div>

</div>