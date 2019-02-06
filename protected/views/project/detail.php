<?php
use app\components\useraction\UserAction;
use app\models\Feed;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ListView;
use yii\widgets\Pjax;
?>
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
            /*
             * [
             * 'attribute' => 'manager_id',
             * 'format' => 'raw',
             * 'value' => $model->getRelatedDataLink('manager_id')
             * ],
             */
            
            /*
             * [
             * 'attribute' => 'client_id',
             * 'format' => 'raw',
             * 'value' => $model->getRelatedDataLink('client_id')
             * ],
             */
            'planned_start_date:date',
            'planned_end_date:date',
            [
                'attribute' => 'type_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('type_id')
            ],
            // 'actual_start_date:datetime',
            // 'actual_end_date:datetime',
            'conclusion',
            // 'company_id',
            /* 'progress_id', */
            // 'avg_rate',
            // 'total_time:datetime',
            /*
             * 'is_public:boolean',
             * 'is_archived:boolean',
             */
            'created_on:datetime',
            'updated_on:datetime',
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('created_by_id')
            ]
        ]
    ])?>
    <?php  echo $model->description;?>
	<div class=" row ">

<?php
echo UserAction::widget([
    'model' => $model,
    'attribute' => 'state_id',
    'states' => $model->getStateOptions(),
    'visible' => $model->isProjectOwner()

]);
?> 	
	</div>
		</div>


	</div>

</div>