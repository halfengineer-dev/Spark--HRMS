<?php
use app\components\TDashBox;
use app\models\Feed;
use app\modules\workflow\widgets\UserAction;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\jui\ProgressBar;
use yii\widgets\ListView;
use yii\widgets\Pjax;
use app\base\TBaseDashBox;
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
		
		<div class="col-sm-6">
			
		<div class="row">
		<div class="col-md-12">
		
		<?php

echo TBaseDashBox::widget([
    'items' => [
        [
            'url' => $model->getUrl('tasks'),
            'data' => $model->getTotalTasks(),
            'header' => 'Tasks'
        ],
        [
            'url' => $model->getUrl('tasks'),
            'data' => $model->getPendingTasks(),
            'header' => 'Tasks'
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
			



		</div>

	</div>
<div class="row">
				<div class="col-md-12">
					<label>Progress (<?php echo $model->progress_id; ?>)</label>
                	 <?php
                echo ProgressBar::widget([
                    'clientOptions' => [
                        'value' => $model->progress_id + 1
                    ]
                ]);
                ?>
    			</div>
			</div>
			<br>
			<div class="row">
				<div class="col-md-12">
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
<div class="panel">

	
<?php
echo UserAction::widget([
    'model' => $model,
    'attribute' => 'state_id',
    'states' => $model->getStateOptions(),
    'visible' => $model->isOwner()
]);
?> 	
	</div>


