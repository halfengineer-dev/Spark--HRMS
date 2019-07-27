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


