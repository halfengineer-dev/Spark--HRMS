<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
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
        'dataProvider' => Feed::getRecentFeeds(),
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
