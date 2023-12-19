<?php
use yii\helpers\Html;
?>
<li class="list-group-item">
	<ul class="list-unstyled d-flex">
		<li>
			<div class="comment-image">
					<?php
    if (isset($model->createdBy)) {
        echo Html::img($model->createdBy->getImageUrl(true), [
            'class' => 'img-responsive',
            'alt' => $model->createdBy,
            'height' => '50',
            'width' => '50'
        ]);
    }
    ?>
			</div>
		</li>
		<li class="ms-2">
			
		<?php
$object = $model->getModel();

?>
			<div id="<?= $model->id;?>" class="mic-info activity"><?= $model->content;?> <?= $object? $object->linkify():'';?> </div>
			<div class="mic-info">By  <?= $model->createdBy? $model->createdBy->linkify():'' ?> 
		<?php if(!$model->isMobile()){?>
			using mobile
<?php }?>	
	on <?= $model->created_on;?>  ( <?= Yii::$app->formatter->asRelativeTime($model->created_on, 'now');?> )</div>

		</li>
		
	</ul>

</li>