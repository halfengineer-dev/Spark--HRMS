<?php
use yii\helpers\Html;
?>
<li class="list-group-item">
	<div class="row  mr0">
		<div class="pull-left">
			<div class="comment-image">
					<?php
if (isset($model->createdBy)) {
    echo Html::img($model->createdBy->getImageUrl(), [
        'class' => 'img-responsive',
        'alt' => $model->createdBy,
        'height' => '50',
        'width' => '50'
    ]);
}
?>
			</div>
		</div>
		<div class="rightcoment">
			<div class="mic-info activity"><?= $model->content;?> <?= $model->getModel()->linkify();?> </div>
			<div class="mic-info"><?= ($model->createdBy != null) ?  "By " . $model->createdBy->linkify() : ''?> 
			<?= Yii::$app->formatter->asRelativeTime($model->created_on, 'now');?></div>
		</div>
	</div>
</li>