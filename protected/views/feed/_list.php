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
		<?php 
		$object = $model->getModel();
		
		?>
			<div id="<?= $model->id;?>" class="mic-info activity"><?= $model->content;?> <?= $object? $object->linkify():'';?> </div>
			<div class="mic-info">By  <?= $model->createdBy? $model->createdBy->linkify():'' ?> 
			<?= Yii::$app->formatter->asRelativeTime($model->created_on, 'now');?></div>
		</div>
	</div>
</li>